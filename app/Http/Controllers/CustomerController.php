<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $uid   = auth()->id();
        $query = Customer::withCount(['orders as order_count' => fn ($q) => $q->where('user_id', $uid)])
            ->withSum(['orders as total_spent' => fn ($q) => $q->where('user_id', $uid)], 'total')
            ->where('user_id', $uid);

        if ($q = $request->get('q')) {
            $query->where(fn ($sq) => $sq->where('name', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->orWhere('city', 'like', "%{$q}%"));
        }

        $customers = $query->latest()->paginate(25)->withQueryString();

        $stats = [
            'total'    => Customer::where('user_id', $uid)->count(),
            'new_this_month' => Customer::where('user_id', $uid)
                ->whereMonth('created_at', now()->month)
                ->count(),
        ];

        return view('customers.index', compact('customers', 'stats'));
    }

    public function show(Customer $customer): View
    {
        abort_if($customer->user_id !== auth()->id(), 403);

        $orders = Order::with(['items'])
            ->where('customer_id', $customer->id)
            ->latest()
            ->paginate(10);

        $stats = [
            'total_orders'    => $orders->total(),
            'total_spent'     => Order::where('customer_id', $customer->id)->sum('total'),
            'last_order'      => Order::where('customer_id', $customer->id)->latest()->first(),
            'pending_orders'  => Order::where('customer_id', $customer->id)->where('status', 'pending')->count(),
        ];

        return view('customers.show', compact('customer', 'orders', 'stats'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:100',
            'phone'           => 'required|string|max:20|unique:customers,phone',
            'whatsapp_number' => 'nullable|string|max:20',
            'email'           => 'nullable|email|max:100',
            'address'         => 'nullable|string',
            'city'            => 'nullable|string|max:50',
            'state'           => 'nullable|string|max:50',
            'pincode'         => 'nullable|string|max:10',
            'landmark'        => 'nullable|string|max:100',
        ]);

        $customer = Customer::create(array_merge($validated, ['user_id' => auth()->id()]));

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Customer added successfully.');
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        abort_if($customer->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'name'            => 'required|string|max:100',
            'phone'           => 'required|string|max:20|unique:customers,phone,' . $customer->id,
            'whatsapp_number' => 'nullable|string|max:20',
            'email'           => 'nullable|email|max:100',
            'address'         => 'nullable|string',
            'city'            => 'nullable|string|max:50',
            'state'           => 'nullable|string|max:50',
            'pincode'         => 'nullable|string|max:10',
            'landmark'        => 'nullable|string|max:100',
        ]);

        $customer->update($validated);

        return back()->with('success', 'Customer updated.');
    }

    public function exportCsv(): Response
    {
        $uid       = auth()->id();
        $customers = Customer::where('user_id', $uid)
            ->withCount(['orders as order_count' => fn ($q) => $q->where('user_id', $uid)])
            ->withSum(['orders as total_spent' => fn ($q) => $q->where('user_id', $uid)], 'total')
            ->get();

        $csv = "Name,Phone,WhatsApp,Email,City,State,Pincode,Orders,Total Spent\n";
        foreach ($customers as $c) {
            $csv .= implode(',', [
                '"' . $c->name . '"',
                $c->phone ?? '',
                $c->whatsapp_number ?? '',
                $c->email ?? '',
                $c->city ?? '',
                $c->state ?? '',
                $c->pincode ?? '',
                $c->order_count ?? 0,
                number_format($c->total_spent ?? 0, 2),
            ]) . "\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="customers_' . date('Ymd') . '.csv"',
        ]);
    }

    public function autocomplete(Request $request): JsonResponse
    {
        $q   = $request->get('q', '');
        $uid = auth()->id();

        $customers = Customer::where('user_id', $uid)
            ->where(fn ($sq) => $sq->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%"))
            ->limit(8)
            ->get(['id', 'name', 'phone', 'city', 'address', 'state', 'pincode', 'landmark']);

        return response()->json($customers);
    }
}
