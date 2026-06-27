<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Dealer;
use App\Models\Order;
use App\Models\Product;
use App\Services\GoogleSheetsService;
use App\Services\OrderService;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService        $orders,
        private readonly WhatsAppService     $whatsapp,
        private readonly GoogleSheetsService $sheets,
    ) {}

    public function index(Request $request): View
    {
        $uid   = auth()->id();
        $query = Order::with(['customer', 'items', 'dealer'])
            ->where('user_id', $uid);

        if ($q = $request->get('q')) {
            $query->where(function ($sq) use ($q) {
                $sq->where('order_number', 'like', "%{$q}%")
                   ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$q}%")
                       ->orWhere('phone', 'like', "%{$q}%"));
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($from = $request->get('from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->get('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $orders = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total'    => Order::where('user_id', $uid)->count(),
            'pending'  => Order::where('user_id', $uid)->where('status', 'pending')->count(),
            'today'    => Order::where('user_id', $uid)->whereDate('created_at', today())->count(),
            'revenue'  => Order::where('user_id', $uid)->where('payment_status', 'paid')->sum('total'),
        ];

        return view('orders.index', compact('orders', 'stats'));
    }

    public function create(): View
    {
        $uid      = auth()->id();
        $customers = Customer::where('user_id', $uid)->orderBy('name')->get();
        $products  = Product::where('user_id', $uid)->where('status', 'active')->orderBy('name')->get();
        $dealers   = Dealer::where('user_id', $uid)->where('is_active', true)->orderBy('name')->get();

        return view('orders.create', compact('customers', 'products', 'dealers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'items'            => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'payment_method'   => 'required|in:cod,upi,bank_transfer,online',
        ]);

        try {
            $data  = $request->all();
            $order = $this->orders->create($data, auth()->id());

            return redirect()
                ->route('orders.show', $order)
                ->with('success', "Order {$order->order_number} created successfully!");

        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Failed to create order: ' . $e->getMessage());
        }
    }

    public function show(Order $order): View
    {
        $this->authorizeOrder($order);
        $order->load(['customer', 'items.product', 'dealer', 'tracking', 'dealerNotifications.dealer', 'payment']);

        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $this->authorizeOrder($order);
        $request->validate(['status' => 'required|in:pending,confirmed,processing,packed,shipped,out_for_delivery,delivered,cancelled,returned']);

        try {
            $updated = $this->orders->updateStatus($order, $request->status, auth()->id());

            return response()->json([
                'success' => true,
                'status'  => $updated->status,
                'badge'   => $updated->status_badge,
                'message' => 'Status updated to ' . ucwords(str_replace('_', ' ', $updated->status)),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function notifyDealer(Order $order): JsonResponse
    {
        $this->authorizeOrder($order);

        if (! $order->dealer_id) {
            return response()->json(['success' => false, 'error' => 'No dealer assigned to this order.']);
        }

        $order->load(['dealer', 'items', 'customer']);
        $notification = $this->whatsapp->sendDealerNotification($order, $order->dealer, auth()->id());

        return response()->json([
            'success' => true,
            'status'  => $notification->status,
            'message' => 'Dealer notification sent' . ($notification->status === 'sent' ? '.' : ' (simulation).'),
        ]);
    }

    public function syncSheet(Order $order): JsonResponse
    {
        $this->authorizeOrder($order);
        $order->load(['customer', 'items', 'dealer']);

        $log = $this->sheets->syncOrder($order, auth()->id());

        return response()->json([
            'success' => $log->status === 'success',
            'message' => $log->status === 'success'
                ? 'Order synced to Google Sheets.'
                : 'Sync failed: ' . ($log->error_message ?? 'unknown error'),
        ]);
    }

    public function exportCsv(Request $request): Response
    {
        $uid    = auth()->id();
        $query  = Order::with(['customer', 'items'])
            ->where('user_id', $uid);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->get();

        $csv  = "Order #,Date,Customer,Phone,City,Items,Subtotal,Shipping,Total,Payment,Payment Status,Order Status,Source\n";
        foreach ($orders as $o) {
            $csv .= implode(',', [
                $o->order_number,
                $o->created_at->format('d/m/Y'),
                '"' . ($o->customer->name ?? '') . '"',
                $o->customer->phone ?? '',
                $o->shipping_city   ?? '',
                $o->items->count(),
                $o->subtotal,
                $o->shipping_charge,
                $o->total,
                strtoupper($o->payment_method),
                ucfirst($o->payment_status),
                ucwords(str_replace('_', ' ', $o->status)),
                $o->source,
            ]) . "\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="orders_' . date('Ymd') . '.csv"',
        ]);
    }

    public function autocompleteProducts(Request $request): JsonResponse
    {
        $q    = $request->get('q', '');
        $uid  = auth()->id();

        $products = Product::where('user_id', $uid)
            ->where('status', 'active')
            ->where(fn ($sq) => $sq->where('name', 'like', "%{$q}%")->orWhere('sku', 'like', "%{$q}%"))
            ->limit(10)
            ->get(['id', 'name', 'sku', 'price', 'stock', 'color', 'size']);

        return response()->json($products);
    }

    public function autocompleteCustomers(Request $request): JsonResponse
    {
        $q   = $request->get('q', '');
        $uid = auth()->id();

        $customers = Customer::where('user_id', $uid)
            ->where(fn ($sq) => $sq->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%"))
            ->limit(10)
            ->get(['id', 'name', 'phone', 'city', 'address', 'state', 'pincode']);

        return response()->json($customers);
    }

    private function authorizeOrder(Order $order): void
    {
        abort_if($order->user_id !== auth()->id(), 403);
    }
}
