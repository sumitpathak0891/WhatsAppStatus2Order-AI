@extends('layouts.admin')
@section('title', $dealer->name)
@section('page-title', 'Dealer Profile')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
    <a href="{{ route('dealers.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <div class="flex-grow-1">
        <h4 class="mb-0 fw-700">{{ $dealer->name }}</h4>
        <div class="text-muted small">{{ $dealer->city ?? '' }} {{ $dealer->state ? '· ' . $dealer->state : '' }}</div>
    </div>
    <span class="badge {{ $dealer->is_active ? 'bg-success' : 'bg-secondary' }} fs-6 px-3">{{ $dealer->is_active ? 'Active' : 'Inactive' }}</span>
    <a href="{{ route('dealers.edit', $dealer) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Total Orders</div>
            <div class="stat-value mt-1">{{ $stats['total_orders'] }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Pending</div>
            <div class="stat-value mt-1 text-warning">{{ $stats['pending_orders'] }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Delivered</div>
            <div class="stat-value mt-1 text-success">{{ $stats['delivered_orders'] }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value mt-1 text-success" style="font-size:1.3rem;">₹{{ number_format($stats['total_revenue'], 0) }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
<div class="col-lg-4">

    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-shop-window me-2 text-secondary"></i>Contact Info</div>
        <div class="card-body">
            @php $fields = [
                ['i'=>'bi-telephone','l'=>'Phone','v'=>$dealer->phone],
                ['i'=>'bi-whatsapp','l'=>'WhatsApp','v'=>$dealer->whatsapp_number],
                ['i'=>'bi-envelope','l'=>'Email','v'=>$dealer->email],
                ['i'=>'bi-geo-alt','l'=>'Address','v'=>$dealer->address],
                ['i'=>'bi-building','l'=>'City','v'=>$dealer->city],
                ['i'=>'bi-map','l'=>'State','v'=>$dealer->state],
                ['i'=>'bi-pin-map','l'=>'Pincode','v'=>$dealer->pincode],
                ['i'=>'bi-receipt','l'=>'GST','v'=>$dealer->gst_number],
            ]; @endphp
            @foreach($fields as $f)
            @if($f['v'])
            <div class="d-flex align-items-start gap-2 mb-2">
                <i class="bi {{ $f['i'] }} text-muted mt-1" style="font-size:.9rem;min-width:1rem;"></i>
                <div><div class="text-muted" style="font-size:.72rem;">{{ $f['l'] }}</div><div class="fw-500 small">{{ $f['v'] }}</div></div>
            </div>
            @endif
            @endforeach

            @if($dealer->whatsapp_number)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$dealer->whatsapp_number) }}"
               target="_blank" class="btn btn-success btn-sm w-100 mt-3">
                <i class="bi bi-whatsapp me-1"></i>Send WhatsApp
            </a>
            @endif
        </div>
    </div>

    @if($dealer->bank_account_number)
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-bank me-2 text-success"></i>Bank Details</div>
        <div class="card-body">
            @foreach([
                ['Account Holder', $dealer->bank_account_name],
                ['Account Number', $dealer->bank_account_number],
                ['IFSC Code',      $dealer->bank_ifsc],
                ['Bank Name',      $dealer->bank_name],
            ] as [$label, $val])
            @if($val)
            <div class="d-flex justify-content-between py-1 border-bottom" style="font-size:.85rem;">
                <span class="text-muted">{{ $label }}</span><span class="fw-500">{{ $val }}</span>
            </div>
            @endif
            @endforeach
        </div>
    </div>
    @endif

    @if($dealer->notes)
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-chat-text me-2"></i>Notes</div>
        <div class="card-body"><p class="mb-0 small">{{ $dealer->notes }}</p></div>
    </div>
    @endif

</div>

<div class="col-lg-8">

    {{-- Weekly Sales --}}
    @if($weeklySales->isNotEmpty())
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-bar-chart-fill me-2 text-primary"></i>Weekly Sales</div>
        <div class="card-body">
            <div class="d-flex align-items-end gap-2" style="height:100px;">
                @php $maxRev = $weeklySales->max('revenue') ?: 1; @endphp
                @foreach($weeklySales as $day)
                <div class="flex-fill text-center">
                    <div class="rounded-top mx-auto"
                         style="background:#6366f1;height:{{ max(4,($day->revenue/$maxRev)*90) }}px;opacity:.8;"
                         data-bs-toggle="tooltip" title="₹{{ number_format($day->revenue) }} ({{ $day->count }} orders)"></div>
                    <div class="mt-1 text-muted" style="font-size:.65rem;">{{ \Carbon\Carbon::parse($day->date)->format('D') }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Orders --}}
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-bag-fill me-2 text-primary"></i>Orders</span>
            <a href="{{ route('orders.create') }}?dealer_id={{ $dealer->id }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus me-1"></i>New Order
            </a>
        </div>
        <div class="card-body p-0">
            @if($orders->isEmpty())
            <div class="text-center py-4 text-muted"><p>No orders assigned to this dealer yet.</p></div>
            @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th class="ps-4">Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr></thead>
                    <tbody>
                        @foreach($orders as $order)
                        @php $sBadge = match($order->status) {
                            'delivered'=>'success','shipped','out_for_delivery'=>'info',
                            'confirmed','processing','packed'=>'primary',
                            'cancelled','returned'=>'danger',default=>'warning'
                        }; @endphp
                        <tr>
                            <td class="ps-4 fw-600 text-primary">{{ $order->order_number }}</td>
                            <td>{{ $order->customer->name ?? '—' }}</td>
                            <td class="fw-600">₹{{ number_format($order->total, 0) }}</td>
                            <td><span class="badge bg-{{ $sBadge }}-subtle text-{{ $sBadge }}">{{ ucwords(str_replace('_',' ',$order->status)) }}</span></td>
                            <td class="text-muted small">{{ $order->created_at->format('d M Y') }}</td>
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

@push('scripts')
<script>
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
</script>
@endpush
