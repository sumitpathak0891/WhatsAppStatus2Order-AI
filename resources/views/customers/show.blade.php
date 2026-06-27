@extends('layouts.admin')
@section('title', $customer->name)
@section('page-title', 'Customer Profile')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('customers.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <h4 class="mb-0 fw-700">{{ $customer->name }}</h4>
</div>

<div class="row g-4">
<div class="col-lg-4">

    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-person-fill me-2 text-primary"></i>Profile</div>
        <div class="card-body">
            <div class="text-center mb-3">
                <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center fw-700 text-white mb-2"
                     style="width:60px;height:60px;background:#6366f1;font-size:1.5rem;">
                    {{ strtoupper(substr($customer->name,0,1)) }}
                </div>
                <div class="fw-700 fs-5">{{ $customer->name }}</div>
                <div class="text-muted small">Customer since {{ $customer->created_at->format('d M Y') }}</div>
            </div>

            @php $fields = [
                ['label'=>'Phone',      'value'=>$customer->phone,           'icon'=>'bi-telephone'],
                ['label'=>'WhatsApp',   'value'=>$customer->whatsapp_number, 'icon'=>'bi-whatsapp'],
                ['label'=>'Email',      'value'=>$customer->email,           'icon'=>'bi-envelope'],
                ['label'=>'Address',    'value'=>$customer->address,         'icon'=>'bi-geo-alt'],
                ['label'=>'City',       'value'=>$customer->city,            'icon'=>'bi-building'],
                ['label'=>'State',      'value'=>$customer->state,           'icon'=>'bi-map'],
                ['label'=>'Pincode',    'value'=>$customer->pincode,         'icon'=>'bi-pin-map'],
                ['label'=>'Landmark',   'value'=>$customer->landmark,        'icon'=>'bi-signpost'],
            ]; @endphp

            @foreach($fields as $f)
            @if($f['value'])
            <div class="d-flex align-items-start gap-2 mb-2">
                <i class="bi {{ $f['icon'] }} text-muted mt-1" style="font-size:.9rem;min-width:1rem;"></i>
                <div><div class="text-muted" style="font-size:.72rem;">{{ $f['label'] }}</div><div class="fw-500 small">{{ $f['value'] }}</div></div>
            </div>
            @endif
            @endforeach

            @if($customer->whatsapp_number)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$customer->whatsapp_number) }}"
               target="_blank" class="btn btn-success btn-sm w-100 mt-3">
                <i class="bi bi-whatsapp me-1"></i> Chat on WhatsApp
            </a>
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-bar-chart-fill me-2 text-secondary"></i>Summary</div>
        <div class="card-body">
            <div class="row g-2 text-center">
                <div class="col-6">
                    <div class="p-2 rounded" style="background:#f5f3ff;">
                        <div class="fw-700 fs-4" style="color:#6366f1;">{{ $stats['total_orders'] }}</div>
                        <div class="text-muted small">Orders</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-2 rounded" style="background:#f0fdf4;">
                        <div class="fw-700 fs-5 text-success">₹{{ number_format($stats['total_spent'], 0) }}</div>
                        <div class="text-muted small">Total Spent</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-2 rounded bg-light">
                        <div class="fw-600 text-warning">{{ $stats['pending_orders'] }}</div>
                        <div class="text-muted small">Pending</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-2 rounded bg-light">
                        <div class="fw-600 text-muted" style="font-size:.8rem;">
                            {{ $stats['last_order'] ? $stats['last_order']->created_at->format('d M') : '—' }}
                        </div>
                        <div class="text-muted small">Last Order</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="col-lg-8">
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-bag-fill me-2 text-primary"></i>Order History</span>
            <a href="{{ route('orders.create') }}?customer_id={{ $customer->id }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus me-1"></i>New Order
            </a>
        </div>
        <div class="card-body p-0">
            @if($orders->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-bag fs-1 d-block mb-2 opacity-25"></i>
                <p>No orders yet for this customer.</p>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th class="ps-4">Order #</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th></th></tr></thead>
                    <tbody>
                        @foreach($orders as $order)
                        @php
                            $sBadge = match($order->status) {
                                'delivered'=>'success','shipped','out_for_delivery'=>'info',
                                'confirmed','processing','packed'=>'primary',
                                'cancelled','returned'=>'danger',default=>'warning'
                            };
                            $pBadge = match($order->payment_status) {'paid'=>'success','failed'=>'danger',default=>'warning'};
                        @endphp
                        <tr>
                            <td class="ps-4 fw-600 text-primary">{{ $order->order_number }}</td>
                            <td>{{ $order->items->count() }}</td>
                            <td class="fw-600">₹{{ number_format($order->total, 0) }}</td>
                            <td><span class="badge bg-{{ $pBadge }}-subtle text-{{ $pBadge }}">{{ ucfirst($order->payment_status) }}</span></td>
                            <td><span class="badge bg-{{ $sBadge }}-subtle text-{{ $sBadge }}">{{ ucwords(str_replace('_',' ',$order->status)) }}</span></td>
                            <td class="text-muted" style="font-size:.8rem;">{{ $order->created_at->format('d M Y') }}</td>
                            <td><a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3">{{ $orders->links() }}</div>
            @endif
        </div>
    </div>
</div>
</div>

@endsection
