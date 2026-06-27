<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Dealer;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $uid  = auth()->id();
        $from = $request->get('from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $to   = $request->get('to',   Carbon::now()->format('Y-m-d'));

        $base = Order::where('user_id', $uid)
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to);

        $stats = [
            'total_orders'   => (clone $base)->count(),
            'total_revenue'  => (clone $base)->sum('total'),
            'paid_revenue'   => (clone $base)->where('payment_status', 'paid')->sum('total'),
            'total_customers'=> Customer::where('user_id', $uid)->count(),
            'new_customers'  => Customer::where('user_id', $uid)
                ->whereDate('created_at', '>=', $from)
                ->whereDate('created_at', '<=', $to)->count(),
        ];

        // Orders by status
        $byStatus = (clone $base)
            ->selectRaw('status, COUNT(*) as count, SUM(total) as revenue')
            ->groupBy('status')
            ->orderByDesc('count')
            ->get();

        // Daily revenue
        $dailyRevenue = (clone $base)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as orders, SUM(total) as revenue')
            ->groupBy('date')->orderBy('date')->get();

        // Top products
        $topProducts = \App\Models\OrderItem::query()
            ->whereHas('order', fn ($q) => $q->where('user_id', $uid)
                ->whereDate('created_at', '>=', $from)
                ->whereDate('created_at', '<=', $to))
            ->selectRaw('product_name, SUM(quantity) as qty_sold, SUM(total) as revenue')
            ->groupBy('product_name')
            ->orderByDesc('revenue')
            ->limit(10)->get();

        // Top customers
        $topCustomers = Customer::where('user_id', $uid)
            ->withSum(['orders as total_spent' => fn ($q) => $q->whereDate('created_at', '>=', $from)
                ->whereDate('created_at', '<=', $to)], 'total')
            ->withCount(['orders as order_count' => fn ($q) => $q->whereDate('created_at', '>=', $from)
                ->whereDate('created_at', '<=', $to)])
            ->orderByDesc('total_spent')
            ->limit(10)->get();

        // Dealer performance
        $dealerPerf = Dealer::where('user_id', $uid)
            ->withCount(['orders as order_count' => fn ($q) => $q->whereDate('created_at', '>=', $from)
                ->whereDate('created_at', '<=', $to)])
            ->withSum(['orders as revenue' => fn ($q) => $q->whereDate('created_at', '>=', $from)
                ->whereDate('created_at', '<=', $to)], 'total')
            ->orderByDesc('revenue')
            ->get();

        // Low stock
        $lowStock = Product::where('user_id', $uid)
            ->where('stock', '<=', 5)->where('status', 'active')
            ->orderBy('stock')->limit(10)->get();

        return view('reports.index', compact(
            'stats', 'byStatus', 'dailyRevenue', 'topProducts',
            'topCustomers', 'dealerPerf', 'lowStock', 'from', 'to'
        ));
    }

    public function exportCsv(Request $request): Response
    {
        $uid  = auth()->id();
        $type = $request->get('type', 'orders');
        $from = $request->get('from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $to   = $request->get('to',   Carbon::now()->format('Y-m-d'));

        return match($type) {
            'customers' => $this->exportCustomersCsv($uid, $from, $to),
            'dealers'   => $this->exportDealersCsv($uid, $from, $to),
            'inventory' => $this->exportInventoryCsv($uid),
            default     => $this->exportOrdersCsv($uid, $from, $to),
        };
    }

    private function exportOrdersCsv(int $uid, string $from, string $to): Response
    {
        $orders = Order::with(['customer', 'items'])
            ->where('user_id', $uid)
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->latest()->get();

        $csv = "Order #,Date,Customer,Phone,City,Items,Total,Payment,Status\n";
        foreach ($orders as $o) {
            $csv .= implode(',', [
                $o->order_number,
                $o->created_at->format('d/m/Y'),
                '"' . ($o->customer->name ?? '') . '"',
                $o->customer->phone ?? '',
                $o->shipping_city ?? '',
                $o->items->count(),
                $o->total,
                strtoupper($o->payment_method),
                ucwords(str_replace('_', ' ', $o->status)),
            ]) . "\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="sales_report_' . date('Ymd') . '.csv"',
        ]);
    }

    private function exportCustomersCsv(int $uid, string $from, string $to): Response
    {
        $customers = Customer::where('user_id', $uid)
            ->withCount(['orders as order_count'])
            ->withSum(['orders as total_spent'], 'total')
            ->get();

        $csv = "Name,Phone,City,Orders,Total Spent\n";
        foreach ($customers as $c) {
            $csv .= implode(',', ['"' . $c->name . '"', $c->phone, $c->city, $c->order_count, $c->total_spent]) . "\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="customer_report_' . date('Ymd') . '.csv"',
        ]);
    }

    private function exportDealersCsv(int $uid, string $from, string $to): Response
    {
        $dealers = Dealer::where('user_id', $uid)
            ->withCount(['orders as order_count'])
            ->withSum(['orders as revenue'], 'total')
            ->get();

        $csv = "Dealer,Phone,City,Orders,Revenue\n";
        foreach ($dealers as $d) {
            $csv .= implode(',', ['"' . $d->name . '"', $d->phone, $d->city, $d->order_count, $d->revenue]) . "\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="dealer_report_' . date('Ymd') . '.csv"',
        ]);
    }

    private function exportInventoryCsv(int $uid): Response
    {
        $products = Product::where('user_id', $uid)->orderBy('stock')->get();

        $csv = "Name,SKU,Category,Price,Cost,Stock,Status\n";
        foreach ($products as $p) {
            $csv .= implode(',', [
                '"' . $p->name . '"',
                $p->sku ?? '',
                $p->category ?? '',
                $p->price,
                $p->cost_price ?? '',
                $p->stock,
                ucfirst($p->status),
            ]) . "\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="inventory_report_' . date('Ymd') . '.csv"',
        ]);
    }
}
