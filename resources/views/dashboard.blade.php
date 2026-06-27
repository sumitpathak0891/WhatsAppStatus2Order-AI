@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- ── Stat Cards ──────────────────────────────────── --}}
<div class="row g-4 mb-4">

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Today's Orders</div>
                    <div class="stat-value mt-1">{{ number_format($stats['today_orders']) }}</div>
                    <div class="stat-change text-success mt-1"><i class="bi bi-arrow-up-short"></i> Live</div>
                </div>
                <div class="stat-icon" style="background:#eef2ff;color:#6366f1;">
                    <i class="bi bi-bag-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Pending Orders</div>
                    <div class="stat-value mt-1 text-warning">{{ number_format($stats['pending_orders']) }}</div>
                    <div class="stat-change text-muted mt-1">Needs attention</div>
                </div>
                <div class="stat-icon" style="background:#fffbeb;color:#f59e0b;">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Today's Revenue</div>
                    <div class="stat-value mt-1">&#8377;{{ number_format($stats['today_revenue'], 2) }}</div>
                    <div class="stat-change text-muted mt-1">Month: &#8377;{{ number_format($stats['month_revenue'], 2) }}</div>
                </div>
                <div class="stat-icon" style="background:#f0fdf4;color:#22c55e;">
                    <i class="bi bi-currency-rupee"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Total Customers</div>
                    <div class="stat-value mt-1">{{ number_format($stats['total_customers']) }}</div>
                    <div class="stat-change text-muted mt-1">{{ $stats['total_products'] }} products</div>
                </div>
                <div class="stat-icon" style="background:#fdf4ff;color:#a855f7;">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ── Row 1b: Status2Order Stats ──────────────────── --}}
<div class="row g-4 mb-4">

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="border-left:4px solid #25d366;">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">WS Orders Today</div>
                    <div class="stat-value mt-1 text-success">{{ number_format($stats['today_orders']) }}</div>
                    <div class="stat-change mt-1"><span class="badge bg-success text-white" style="font-size:.65rem;">via WhatsApp Status</span></div>
                </div>
                <div class="stat-icon" style="background:#f0fdf4;color:#25d366;">
                    <i class="bi bi-whatsapp"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="border-left:4px solid #6366f1;">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Active Collections</div>
                    <div class="stat-value mt-1">{{ number_format($stats['active_collections']) }}</div>
                    <div class="stat-change text-muted mt-1">{{ $stats['total_collections'] }} total</div>
                </div>
                <div class="stat-icon" style="background:#eef2ff;color:#6366f1;">
                    <i class="bi bi-collection-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="border-left:4px solid #a855f7;">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">WS Messages Today</div>
                    <div class="stat-value mt-1">{{ number_format($stats['today_wa_sent']) }}</div>
                    <div class="stat-change text-muted mt-1">Auto-sent</div>
                </div>
                <div class="stat-icon" style="background:#fdf4ff;color:#a855f7;">
                    <i class="bi bi-chat-dots-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="border-left:4px solid #f59e0b;">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Status → Orders</div>
                    <div class="stat-value mt-1 text-warning">{{ number_format($stats['wa_status_orders']) }}</div>
                    <div class="stat-change text-muted mt-1">Automated conversions</div>
                </div>
                <div class="stat-icon" style="background:#fffbeb;color:#f59e0b;">
                    <i class="bi bi-lightning-fill"></i>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ── Row 2 ────────────────────────────────────────── --}}
<div class="row g-4 mb-4">

    {{-- Quick Actions --}}
    <div class="col-xl-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-lightning-fill text-warning me-2"></i>Quick Actions
            </div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Add New Product
                </a>
                <a href="{{ route('collections.create') }}" class="btn btn-success">
                    <i class="bi bi-collection-fill me-2"></i>New Collection
                </a>
                <a href="{{ route('collections.index') }}" class="btn btn-outline-success">
                    <i class="bi bi-whatsapp me-2"></i>Share Collections
                </a>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-bag me-2"></i>View All Orders
                </a>
                <a href="{{ route('settings.whatsapp') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-gear me-2"></i>WhatsApp Settings
                </a>
            </div>
        </div>
    </div>

    {{-- Weekly Sales Bar Chart --}}
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-bar-chart-fill text-primary me-2"></i>Weekly Sales</span>
                <span class="badge bg-light text-dark border">Last 7 days</span>
            </div>
            <div class="card-body">
                @if($weekly_sales->isEmpty())
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-bar-chart fs-1 d-block mb-2 opacity-25"></i>
                    <p class="mb-0">No sales data yet. Start by adding products!</p>
                </div>
                @else
                <div class="d-flex align-items-end gap-2" style="height:120px;">
                    @php $maxRev = $weekly_sales->max('revenue') ?: 1; @endphp
                    @foreach($weekly_sales as $day)
                    <div class="flex-fill text-center">
                        <div class="rounded-top"
                             style="background:#6366f1;height:{{ max(4, ($day->revenue / $maxRev) * 100) }}px;opacity:.8;"
                             data-bs-toggle="tooltip"
                             title="&#8377;{{ number_format($day->revenue) }} ({{ $day->count }} orders)"></div>
                        <div class="mt-1 text-muted" style="font-size:.65rem;">
                            {{ \Carbon\Carbon::parse($day->date)->format('D') }}
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

</div>

{{-- ── Recent Orders ───────────────────────────────── --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-clock-history me-2"></i>Recent Orders</span>
        <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body p-0">
        @if($recent_orders->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
            <p class="mb-3">No orders yet. Share your product link on WhatsApp Status to start!</p>
            <a href="#" class="btn btn-sm btn-primary">
                <i class="bi bi-plus me-1"></i>Add Your First Product
            </a>
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Order #</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recent_orders as $order)
                    <tr>
                        <td class="ps-4 fw-semibold text-primary">{{ $order->order_number }}</td>
                        <td>
                            <div class="fw-500">{{ $order->customer->name }}</div>
                            <div class="text-muted" style="font-size:.75rem;">{{ $order->customer->phone }}</div>
                        </td>
                        <td>{{ $order->items->count() }}</td>
                        <td class="fw-semibold">&#8377;{{ number_format($order->total, 2) }}</td>
                        <td>
                            @php
                                $pBadge = match($order->payment_status) {
                                    'paid' => 'success', 'failed' => 'danger', default => 'warning'
                                };
                            @endphp
                            <span class="badge bg-{{ $pBadge }}-subtle text-{{ $pBadge }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $order->status_badge }}-subtle text-{{ $order->status_badge }}">
                                {{ ucwords(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td class="text-muted" style="font-size:.8rem;">
                            {{ $order->created_at->format('d M, h:i A') }}
                        </td>
                        <td>
                            <a href="#" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-bs-toggle="tooltip"]')
        .forEach(el => new bootstrap.Tooltip(el));
</script>
@endpush
