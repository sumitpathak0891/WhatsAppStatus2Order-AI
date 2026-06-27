@extends('layouts.admin')
@section('title', 'Customers')
@section('page-title', 'Customers')

@section('content')

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Total Customers</div>
            <div class="stat-value mt-1">{{ number_format($stats['total']) }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">New This Month</div>
            <div class="stat-value mt-1 text-success">{{ number_format($stats['new_this_month']) }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-people-fill me-2 text-primary"></i>Customers
            <span class="badge bg-light text-dark ms-1">{{ $customers->total() }}</span>
        </span>
        <div class="d-flex gap-2">
            <a href="{{ route('customers.export-csv') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-download me-1"></i>Export CSV
            </a>
            <a href="{{ route('customers.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Add Customer
            </a>
        </div>
    </div>

    {{-- Search --}}
    <div class="card-body border-bottom py-3">
        <form method="GET" class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0"
                       placeholder="Search by name, phone, email or city…">
            </div>
            <button type="submit" class="btn btn-primary px-4">Search</button>
            @if(request('q'))<a href="{{ route('customers.index') }}" class="btn btn-light">Clear</a>@endif
        </form>
    </div>

    <div class="card-body p-0">
        @if($customers->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-people fs-1 d-block mb-3 opacity-25"></i>
            <p class="mb-3">No customers yet. They'll appear here when orders are placed.</p>
            <a href="{{ route('customers.create') }}" class="btn btn-primary btn-sm">Add Customer</a>
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Customer</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Orders</th>
                        <th>Total Spent</th>
                        <th>Joined</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-600">{{ $customer->name }}</div>
                            @if($customer->email)<div class="text-muted" style="font-size:.75rem;">{{ $customer->email }}</div>@endif
                        </td>
                        <td><a href="tel:{{ $customer->phone }}" class="text-dark text-decoration-none">{{ $customer->phone }}</a></td>
                        <td class="text-muted">{{ $customer->city ?? '—' }}</td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary">
                                {{ $customer->order_count ?? 0 }}
                            </span>
                        </td>
                        <td class="fw-600 text-success">₹{{ number_format($customer->total_spent ?? 0, 0) }}</td>
                        <td class="text-muted" style="font-size:.8rem;">{{ $customer->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-light">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $customers->links() }}</div>
        @endif
    </div>
</div>

@endsection
