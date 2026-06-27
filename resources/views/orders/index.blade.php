@extends('layouts.admin')
@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Total Orders</div>
            <div class="stat-value mt-1">{{ number_format($stats['total']) }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Pending</div>
            <div class="stat-value mt-1 text-warning">{{ number_format($stats['pending']) }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Today</div>
            <div class="stat-value mt-1 text-primary">{{ number_format($stats['today']) }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value mt-1 text-success" style="font-size:1.3rem;">₹{{ number_format($stats['revenue'], 0) }}</div>
        </div>
    </div>
</div>

{{-- Filters + Actions --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0"
                           placeholder="Order #, customer name or phone…">
                </div>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach(['pending','confirmed','processing','packed','shipped','out_for_delivery','delivered','cancelled'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucwords(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="from" value="{{ request('from') }}" class="form-control" placeholder="From date">
            </div>
            <div class="col-md-2">
                <input type="date" name="to" value="{{ request('to') }}" class="form-control" placeholder="To date">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('orders.index') }}" class="btn btn-light"><i class="bi bi-x"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-bag-fill me-2 text-primary"></i>Orders
            <span class="badge bg-light text-dark ms-1">{{ $orders->total() }}</span>
        </span>
        <div class="d-flex gap-2">
            <a href="{{ route('orders.export-csv') . '?' . http_build_query(request()->only('status','from','to')) }}"
               class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-download me-1"></i>Export CSV
            </a>
            <a href="{{ route('orders.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg me-1"></i>New Order
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        @if($orders->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
            <p class="mb-3">No orders found. Create your first order!</p>
            <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus me-1"></i>Create Order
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
                        <th>Dealer</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    @php
                        $sBadge = match($order->status) {
                            'delivered'        => 'success',
                            'shipped','out_for_delivery' => 'info',
                            'confirmed','processing','packed' => 'primary',
                            'cancelled','returned' => 'danger',
                            default => 'warning',
                        };
                        $pBadge = match($order->payment_status) {
                            'paid' => 'success', 'failed' => 'danger', default => 'warning'
                        };
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <a href="{{ route('orders.show', $order) }}" class="fw-600 text-primary text-decoration-none">
                                {{ $order->order_number }}
                            </a>
                        </td>
                        <td>
                            <div class="fw-500">{{ $order->customer->name ?? '—' }}</div>
                            <div class="text-muted" style="font-size:.75rem;">{{ $order->customer->phone ?? '' }}</div>
                        </td>
                        <td>{{ $order->items->count() }}</td>
                        <td class="fw-600">₹{{ number_format($order->total, 0) }}</td>
                        <td>
                            <span class="badge bg-{{ $pBadge }}-subtle text-{{ $pBadge }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $sBadge }}-subtle text-{{ $sBadge }}">
                                {{ ucwords(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $order->dealer?->name ?? '—' }}</td>
                        <td class="text-muted" style="font-size:.8rem;">{{ $order->created_at->format('d M, h:i A') }}</td>
                        <td>
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-light">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $orders->links() }}</div>
        @endif
    </div>
</div>

@endsection
