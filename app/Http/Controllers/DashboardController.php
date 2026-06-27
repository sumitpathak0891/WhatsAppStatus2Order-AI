<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCollection;
use App\Models\WhatsAppLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $today = Carbon::today();

        $stats = [
            'today_orders'        => Order::where('user_id', $user->id)->whereDate('created_at', $today)->count(),
            'pending_orders'      => Order::where('user_id', $user->id)->where('status', 'pending')->count(),
            'total_orders'        => Order::where('user_id', $user->id)->count(),
            'total_products'      => Product::where('user_id', $user->id)->count(),
            'total_customers'     => Customer::where('user_id', $user->id)->count(),
            'total_collections'   => ProductCollection::where('user_id', $user->id)->count(),
            'active_collections'  => ProductCollection::where('user_id', $user->id)->where('status', 'active')->count(),
            'today_wa_sent'       => WhatsAppLog::where('user_id', $user->id)->whereDate('created_at', $today)->count(),
            'wa_status_orders'    => Order::where('user_id', $user->id)->where('source', 'whatsapp_status')->count(),
            'today_revenue'       => Order::where('user_id', $user->id)
                ->whereDate('created_at', $today)
                ->where('payment_status', 'paid')
                ->sum('total'),
            'month_revenue'       => Order::where('user_id', $user->id)
                ->whereMonth('created_at', $today->month)
                ->whereYear('created_at', $today->year)
                ->where('payment_status', 'paid')
                ->sum('total'),
        ];

        $recent_orders = Order::with(['customer', 'items'])
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        $weekly_sales = Order::where('user_id', $user->id)
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(total) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('dashboard', compact('stats', 'recent_orders', 'weekly_sales'));
    }
}
