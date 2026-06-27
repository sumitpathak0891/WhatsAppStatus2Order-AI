@extends('layouts.admin')
@section('title', 'Reports')
@section('page-title', 'Reports & Analytics')

@section('content')

{{-- Date Range Filter --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <label class="form-label small fw-500 mb-1">From</label>
                <input type="date" name="from" value="{{ $from }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-500 mb-1">To</label>
                <input type="date" name="to" value="{{ $to }}" class="form-control">
            </div>
            <div class="col-md-3 pt-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-bar-chart me-1"></i>Generate Report
                </button>
            </div>
            <div class="col-md-3 pt-3 d-flex gap-2">
                <a href="{{ route('reports.index') }}?from={{ now()->startOfMonth()->format('Y-m-d') }}&to={{ now()->format('Y-m-d') }}"
                   class="btn btn-outline-secondary flex-fill btn-sm">This Month</a>
                <a href="{{ route('reports.index') }}?from={{ now()->subDays(30)->format('Y-m-d') }}&to={{ now()->format('Y-m-d') }}"
                   class="btn btn-outline-secondary flex-fill btn-sm">30 Days</a>
            </div>
        </form>
    </div>
</div>

{{-- Summary Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon mb-2" style="background:#eef2ff;color:#6366f1;"><i class="bi bi-bag-fill"></i></div>
            <div class="stat-label">Total Orders</div>
            <div class="stat-value mt-1">{{ number_format($stats['total_orders']) }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon mb-2" style="background:#f0fdf4;color:#22c55e;"><i class="bi bi-currency-rupee"></i></div>
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value mt-1" style="font-size:1.5rem;">₹{{ number_format($stats['total_revenue'], 0) }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon mb-2" style="background:#fdf4ff;color:#a855f7;"><i class="bi bi-people-fill"></i></div>
            <div class="stat-label">Total Customers</div>
            <div class="stat-value mt-1">{{ number_format($stats['total_customers']) }}</div>
            <div class="stat-change text-success">+{{ $stats['new_customers'] }} new</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon mb-2" style="background:#fff7ed;color:#f97316;"><i class="bi bi-cash-coin"></i></div>
            <div class="stat-label">Paid Revenue</div>
            <div class="stat-value mt-1" style="font-size:1.5rem;">₹{{ number_format($stats['paid_revenue'], 0) }}</div>
        </div>
    </div>
</div>

{{-- Export Buttons --}}
<div class="d-flex gap-2 mb-4 flex-wrap">
    <a href="{{ route('reports.export-csv') }}?type=orders&from={{ $from }}&to={{ $to }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-download me-1"></i>Sales CSV
    </a>
    <a href="{{ route('reports.export-csv') }}?type=customers&from={{ $from }}&to={{ $to }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-download me-1"></i>Customers CSV
    </a>
    <a href="{{ route('reports.export-csv') }}?type=dealers&from={{ $from }}&to={{ $to }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-download me-1"></i>Dealers CSV
    </a>
    <a href="{{ route('reports.export-csv') }}?type=inventory" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-download me-1"></i>Inventory CSV
    </a>
</div>

<div class="row g-4">

{{-- Orders by Status --}}
<div class="col-lg-6">
    <div class="card h-100">
        <div class="card-header"><i class="bi bi-pie-chart-fill me-2 text-primary"></i>Orders by Status</div>
        <div class="card-body p-0">
            @if($byStatus->isEmpty())
            <div class="text-center py-4 text-muted"><p>No data for this period.</p></div>
            @else
            @php
                $statusColors = ['pending'=>'warning','confirmed'=>'info','processing'=>'primary','packed'=>'secondary','shipped'=>'info','out_for_delivery'=>'warning','delivered'=>'success','cancelled'=>'danger','returned'=>'dark'];
            @endphp
            <table class="table mb-0">
                <thead><tr><th class="ps-4">Status</th><th>Orders</th><th>Revenue</th><th>%</th></tr></thead>
                <tbody>
                    @foreach($byStatus as $row)
                    @php $total = $byStatus->sum('count') ?: 1; $pct = round($row->count/$total*100); @endphp
                    <tr>
                        <td class="ps-4">
                            <span class="badge bg-{{ $statusColors[$row->status] ?? 'secondary' }}">
                                {{ ucwords(str_replace('_',' ',$row->status)) }}
                            </span>
                        </td>
                        <td class="fw-600">{{ $row->count }}</td>
                        <td>₹{{ number_format($row->revenue, 0) }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-fill" style="height:6px;">
                                    <div class="progress-bar bg-{{ $statusColors[$row->status] ?? 'secondary' }}" style="width:{{ $pct }}%"></div>
                                </div>
                                <span class="text-muted small" style="min-width:30px;">{{ $pct }}%</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>

{{-- Dealer Performance --}}
<div class="col-lg-6">
    <div class="card h-100">
        <div class="card-header"><i class="bi bi-shop-window me-2 text-secondary"></i>Dealer Performance</div>
        <div class="card-body p-0">
            @if($dealerPerf->isEmpty())
            <div class="text-center py-4 text-muted"><p>No dealers configured yet.</p></div>
            @else
            <table class="table mb-0">
                <thead><tr><th class="ps-4">Dealer</th><th>Orders</th><th>Revenue</th></tr></thead>
                <tbody>
                    @foreach($dealerPerf as $d)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-500">{{ $d->name }}</div>
                            <div class="text-muted" style="font-size:.75rem;">{{ $d->city }}</div>
                        </td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $d->order_count ?? 0 }}</span></td>
                        <td class="fw-600 text-success">₹{{ number_format($d->revenue ?? 0, 0) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>

{{-- Top Products --}}
<div class="col-lg-6">
    <div class="card">
        <div class="card-header"><i class="bi bi-trophy-fill me-2 text-warning"></i>Top Products</div>
        <div class="card-body p-0">
            @if($topProducts->isEmpty())
            <div class="text-center py-4 text-muted"><p>No product data for this period.</p></div>
            @else
            <table class="table mb-0">
                <thead><tr><th class="ps-4">#</th><th>Product</th><th>Qty</th><th>Revenue</th></tr></thead>
                <tbody>
                    @foreach($topProducts as $i => $p)
                    <tr>
                        <td class="ps-4 text-muted">{{ $i+1 }}</td>
                        <td class="fw-500">{{ $p->product_name }}</td>
                        <td><span class="badge bg-secondary-subtle text-secondary">{{ $p->qty_sold }}</span></td>
                        <td class="fw-600 text-success">₹{{ number_format($p->revenue, 0) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>

{{-- Top Customers --}}
<div class="col-lg-6">
    <div class="card">
        <div class="card-header"><i class="bi bi-star-fill me-2 text-warning"></i>Top Customers</div>
        <div class="card-body p-0">
            @if($topCustomers->isEmpty())
            <div class="text-center py-4 text-muted"><p>No customer data for this period.</p></div>
            @else
            <table class="table mb-0">
                <thead><tr><th class="ps-4">#</th><th>Customer</th><th>Orders</th><th>Spent</th></tr></thead>
                <tbody>
                    @foreach($topCustomers as $i => $c)
                    <tr>
                        <td class="ps-4 text-muted">{{ $i+1 }}</td>
                        <td>
                            <a href="{{ route('customers.show', $c) }}" class="fw-500 text-decoration-none text-dark">{{ $c->name }}</a>
                            <div class="text-muted" style="font-size:.75rem;">{{ $c->phone }}</div>
                        </td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $c->order_count ?? 0 }}</span></td>
                        <td class="fw-600 text-success">₹{{ number_format($c->total_spent ?? 0, 0) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>

{{-- Low Stock --}}
@if($lowStock->isNotEmpty())
<div class="col-12">
    <div class="card border-warning">
        <div class="card-header" style="background:#fffbeb;">
            <i class="bi bi-exclamation-triangle-fill me-2 text-warning"></i>Low Stock Alert
            <span class="badge bg-warning ms-1">{{ $lowStock->count() }} products</span>
        </div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead><tr><th class="ps-4">Product</th><th>Category</th><th>Price</th><th>Stock</th><th></th></tr></thead>
                <tbody>
                    @foreach($lowStock as $p)
                    <tr>
                        <td class="ps-4 fw-500">{{ $p->name }}</td>
                        <td class="text-muted">{{ $p->category ?? '—' }}</td>
                        <td>₹{{ number_format($p->price, 0) }}</td>
                        <td>
                            <span class="badge {{ $p->stock <= 0 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                {{ $p->stock }} left
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-light">
                                <i class="bi bi-pencil me-1"></i>Update Stock
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

</div>

@endsection
