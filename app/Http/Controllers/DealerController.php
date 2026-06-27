<?php

namespace App\Http\Controllers;

use App\Models\Dealer;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DealerController extends Controller
{
    public function index(Request $request): View
    {
        $uid   = auth()->id();
        $query = Dealer::withCount(['orders as total_orders' => fn ($q) => $q->where('user_id', $uid)])
            ->where('user_id', $uid);

        if ($q = $request->get('q')) {
            $query->where(fn ($sq) => $sq->where('name', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")
                ->orWhere('city', 'like', "%{$q}%"));
        }

        $dealers = $query->latest()->paginate(20)->withQueryString();

        return view('dealers.index', compact('dealers'));
    }

    public function create(): View
    {
        return view('dealers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:100',
            'phone'               => 'required|string|max:20',
            'whatsapp_number'     => 'nullable|string|max:20',
            'email'               => 'nullable|email|max:100',
            'address'             => 'nullable|string',
            'city'                => 'nullable|string|max:50',
            'state'               => 'nullable|string|max:50',
            'pincode'             => 'nullable|string|max:10',
            'gst_number'          => 'nullable|string|max:20',
            'bank_account_name'   => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:30',
            'bank_ifsc'           => 'nullable|string|max:15',
            'bank_name'           => 'nullable|string|max:100',
            'notes'               => 'nullable|string',
        ]);

        $dealer = Dealer::create(array_merge($validated, ['user_id' => auth()->id()]));

        return redirect()->route('dealers.show', $dealer)
            ->with('success', 'Dealer added successfully.');
    }

    public function show(Dealer $dealer): View
    {
        abort_if($dealer->user_id !== auth()->id(), 403);
        $uid = auth()->id();

        $orders = Order::with(['customer', 'items'])
            ->where('dealer_id', $dealer->id)
            ->where('user_id', $uid)
            ->latest()
            ->paginate(10);

        $weeklySales = Order::where('dealer_id', $dealer->id)
            ->where('user_id', $uid)
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(total) as revenue')
            ->groupBy('date')->orderBy('date')->get();

        $stats = [
            'total_orders'     => Order::where('dealer_id', $dealer->id)->where('user_id', $uid)->count(),
            'pending_orders'   => Order::where('dealer_id', $dealer->id)->where('user_id', $uid)->where('status', 'pending')->count(),
            'delivered_orders' => Order::where('dealer_id', $dealer->id)->where('user_id', $uid)->where('status', 'delivered')->count(),
            'total_revenue'    => Order::where('dealer_id', $dealer->id)->where('user_id', $uid)->sum('total'),
            'products_count'   => Product::where('dealer_id', $dealer->id)->where('user_id', $uid)->count(),
        ];

        return view('dealers.show', compact('dealer', 'orders', 'stats', 'weeklySales'));
    }

    public function edit(Dealer $dealer): View
    {
        abort_if($dealer->user_id !== auth()->id(), 403);
        return view('dealers.edit', compact('dealer'));
    }

    public function update(Request $request, Dealer $dealer): RedirectResponse
    {
        abort_if($dealer->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'name'                => 'required|string|max:100',
            'phone'               => 'required|string|max:20',
            'whatsapp_number'     => 'nullable|string|max:20',
            'email'               => 'nullable|email|max:100',
            'address'             => 'nullable|string',
            'city'                => 'nullable|string|max:50',
            'state'               => 'nullable|string|max:50',
            'pincode'             => 'nullable|string|max:10',
            'gst_number'          => 'nullable|string|max:20',
            'bank_account_name'   => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:30',
            'bank_ifsc'           => 'nullable|string|max:15',
            'bank_name'           => 'nullable|string|max:100',
            'notes'               => 'nullable|string',
        ]);

        $dealer->update($validated);

        return back()->with('success', 'Dealer updated.');
    }

    public function destroy(Dealer $dealer): RedirectResponse
    {
        abort_if($dealer->user_id !== auth()->id(), 403);
        $dealer->delete();

        return redirect()->route('dealers.index')->with('success', 'Dealer removed.');
    }

    public function toggleActive(Dealer $dealer): JsonResponse
    {
        abort_if($dealer->user_id !== auth()->id(), 403);
        $dealer->update(['is_active' => ! $dealer->is_active]);

        return response()->json([
            'success'   => true,
            'is_active' => $dealer->is_active,
            'label'     => $dealer->is_active ? 'Active' : 'Inactive',
        ]);
    }
}
