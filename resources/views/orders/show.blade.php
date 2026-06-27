@extends('layouts.admin')
@section('title', 'Order ' . $order->order_number)
@section('page-title', 'Order Details')

@push('styles')
<style>
    .timeline { position: relative; padding-left: 2rem; }
    .timeline::before { content:''; position:absolute; left:6px; top:0; bottom:0; width:2px; background:#e5e7eb; }
    .tl-item { position: relative; margin-bottom: 1.25rem; }
    .tl-dot { position:absolute; left:-2rem; top:2px; width:14px; height:14px; border-radius:50%; border:2px solid; background:#fff; }
    .tl-dot.done  { background:#22c55e; border-color:#22c55e; }
    .tl-dot.active{ background:#6366f1; border-color:#6366f1; animation: pulse 1.5s infinite; }
    .tl-dot.todo  { background:#fff; border-color:#d1d5db; }
    @keyframes pulse { 0%,100%{box-shadow:0 0 0 0 rgba(99,102,241,.4)} 50%{box-shadow:0 0 0 6px rgba(99,102,241,0)} }
    .info-pill { display:flex; justify-content:space-between; padding:.4rem 0; font-size:.875rem; border-bottom:1px solid #f3f4f6; }
    .info-pill:last-child { border-bottom:none; }
</style>
@endpush

@section('content')

@php
    $statusFlow = ['pending','confirmed','processing','packed','shipped','out_for_delivery','delivered'];
    $currentIdx = array_search($order->status, $statusFlow);
    $sBadge = match($order->status) {
        'delivered' => 'success',
        'shipped','out_for_delivery' => 'info',
        'confirmed','processing','packed' => 'primary',
        'cancelled','returned' => 'danger',
        default => 'warning',
    };
@endphp

<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
    <a href="{{ route('orders.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <div class="flex-grow-1">
        <h4 class="mb-0 fw-700">{{ $order->order_number }}</h4>
        <div class="text-muted small">{{ $order->created_at->format('d M Y, h:i A') }} · via {{ ucfirst($order->source) }}</div>
    </div>
    <span class="badge bg-{{ $sBadge }} fs-6 px-3 py-2">{{ ucwords(str_replace('_',' ',$order->status)) }}</span>

    {{-- Quick status update --}}
    <div class="dropdown">
        <button class="btn btn-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown">Update Status</button>
        <ul class="dropdown-menu dropdown-menu-end shadow">
            @foreach(['pending','confirmed','processing','packed','shipped','out_for_delivery','delivered','cancelled'] as $s)
            <li>
                <button class="dropdown-item {{ $order->status === $s ? 'active' : '' }}"
                        onclick="updateStatus('{{ $s }}')">
                    {{ ucwords(str_replace('_',' ',$s)) }}
                </button>
            </li>
            @endforeach
        </ul>
    </div>
</div>

<div class="row g-4">

{{-- Left --}}
<div class="col-lg-8">

    {{-- Order Progress --}}
    @if(!in_array($order->status, ['cancelled','returned']))
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-diagram-3-fill me-2 text-primary"></i>Order Progress</div>
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-between" style="overflow-x:auto;gap:.5rem;padding-bottom:.5rem;">
                @foreach($statusFlow as $i => $s)
                @php
                    $done   = $currentIdx !== false && $i < $currentIdx;
                    $active = $currentIdx !== false && $i === $currentIdx;
                    $color  = $done ? '#22c55e' : ($active ? '#6366f1' : '#d1d5db');
                @endphp
                <div class="text-center flex-fill" style="min-width:60px;">
                    <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center mb-1"
                         style="width:32px;height:32px;background:{{ $done||$active ? $color : '#f3f4f6' }};color:{{ $done||$active ? '#fff' : '#9ca3af' }};font-size:.8rem;">
                        @if($done)<i class="bi bi-check-lg"></i>@elseif($active)<i class="bi bi-circle-fill" style="font-size:.5rem;"></i>@else{{ $i+1 }}@endif
                    </div>
                    <div style="font-size:.62rem;color:{{ $done ? '#22c55e' : ($active ? '#6366f1' : '#9ca3af') }};font-weight:{{ $active ? '600' : '400' }};">
                        {{ ucwords(str_replace('_',' ',$s)) }}
                    </div>
                </div>
                @if($i < count($statusFlow)-1)
                <div style="height:2px;flex:1;background:{{ $currentIdx !== false && $i < $currentIdx ? '#22c55e' : '#e5e7eb' }};"></div>
                @endif
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Items --}}
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-box-seam-fill me-2 text-warning"></i>Order Items</div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead><tr><th class="ps-4">Product</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-500">{{ $item->product_name }}</div>
                            @if($item->product_sku)<div class="text-muted" style="font-size:.75rem;">SKU: {{ $item->product_sku }}</div>@endif
                            @if($item->color || $item->size)
                            <div class="text-muted" style="font-size:.75rem;">
                                @if($item->color) Color: {{ $item->color }} @endif
                                @if($item->size) · Size: {{ $item->size }} @endif
                            </div>
                            @endif
                        </td>
                        <td>₹{{ number_format($item->unit_price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td class="fw-600">₹{{ number_format($item->total, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr><td colspan="3" class="ps-4 text-end text-muted fw-500">Subtotal</td><td class="fw-600">₹{{ number_format($order->subtotal, 2) }}</td></tr>
                    @if($order->shipping_charge > 0)
                    <tr><td colspan="3" class="ps-4 text-end text-muted fw-500">Shipping</td><td>₹{{ number_format($order->shipping_charge, 2) }}</td></tr>
                    @endif
                    @if($order->discount > 0)
                    <tr><td colspan="3" class="ps-4 text-end text-muted fw-500">Discount</td><td class="text-success">−₹{{ number_format($order->discount, 2) }}</td></tr>
                    @endif
                    <tr class="fw-700 fs-6"><td colspan="3" class="ps-4 text-end">Total</td><td class="text-success">₹{{ number_format($order->total, 2) }}</td></tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Tracking --}}
    @if($order->tracking)
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-truck me-2 text-info"></i>Tracking — {{ $order->tracking->awb_code }}</span>
            <span class="badge bg-info-subtle text-info">{{ $order->tracking->courier_name }}</span>
        </div>
        <div class="card-body">
            @if($order->tracking->estimated_delivery)
            <p class="text-muted small mb-3">
                <i class="bi bi-calendar-check me-1"></i>
                Est. delivery: <strong>{{ $order->tracking->estimated_delivery->format('d M Y') }}</strong>
            </p>
            @endif

            @if($order->tracking->tracking_history)
            <div class="timeline">
                @foreach($order->tracking->tracking_history as $event)
                <div class="tl-item">
                    <div class="tl-dot done"></div>
                    <div class="fw-500 small">{{ $event['label'] ?? ucwords(str_replace('_',' ',$event['status'])) }}</div>
                    <div class="text-muted" style="font-size:.8rem;">{{ $event['description'] ?? '' }}</div>
                    <div class="text-muted" style="font-size:.72rem;">
                        {{ \Carbon\Carbon::parse($event['timestamp'])->format('d M Y, h:i A') }}
                        @if(!empty($event['location'])) · {{ $event['location'] }} @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- Notes --}}
    @if($order->notes)
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-chat-text me-2 text-secondary"></i>Notes</div>
        <div class="card-body"><p class="mb-0">{{ $order->notes }}</p></div>
    </div>
    @endif

</div>

{{-- Right --}}
<div class="col-lg-4">

    {{-- Customer --}}
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-person-fill me-2 text-primary"></i>Customer</div>
        <div class="card-body">
            <div class="fw-600 mb-1">{{ $order->customer->name }}</div>
            <div class="info-pill"><span class="text-muted">Phone</span><a href="tel:{{ $order->customer->phone }}" class="fw-500">{{ $order->customer->phone }}</a></div>
            @if($order->customer->email)
            <div class="info-pill"><span class="text-muted">Email</span><span>{{ $order->customer->email }}</span></div>
            @endif
            <div class="info-pill"><span class="text-muted">Orders</span><span>{{ $order->customer->orders->count() }}</span></div>
            <div class="mt-3 text-muted small">
                <i class="bi bi-geo-alt me-1"></i>
                {{ implode(', ', array_filter([$order->shipping_address, $order->shipping_city, $order->shipping_state, $order->shipping_pincode])) }}
            </div>
        </div>
    </div>

    {{-- Payment --}}
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-credit-card-fill me-2 text-success"></i>Payment</div>
        <div class="card-body">
            @php $pBadge = match($order->payment_status) { 'paid'=>'success','failed'=>'danger',default=>'warning' }; @endphp
            <div class="info-pill"><span class="text-muted">Method</span><span class="fw-500">{{ strtoupper($order->payment_method) }}</span></div>
            <div class="info-pill"><span class="text-muted">Status</span>
                <span class="badge bg-{{ $pBadge }}">{{ ucfirst($order->payment_status) }}</span>
            </div>
            <div class="info-pill"><span class="text-muted">Amount</span><span class="fw-700 text-success">₹{{ number_format($order->total, 2) }}</span></div>
        </div>
    </div>

    {{-- Dealer --}}
    @if($order->dealer)
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-shop-window me-2 text-secondary"></i>Dealer</div>
        <div class="card-body">
            <div class="fw-600 mb-1">{{ $order->dealer->name }}</div>
            <div class="info-pill"><span class="text-muted">Phone</span><span>{{ $order->dealer->phone }}</span></div>
            @if($order->dealer->city)<div class="info-pill"><span class="text-muted">City</span><span>{{ $order->dealer->city }}</span></div>@endif

            {{-- Notification Status --}}
            @if($order->dealerNotifications->isNotEmpty())
            @php $notif = $order->dealerNotifications->first(); @endphp
            <div class="mt-3 p-2 rounded {{ $notif->status === 'sent' ? 'bg-success-subtle' : 'bg-warning-subtle' }}" style="font-size:.78rem;">
                <i class="bi bi-whatsapp me-1"></i>
                WhatsApp: <strong>{{ ucfirst($notif->status) }}</strong>
                @if($notif->sent_at) · {{ $notif->sent_at->diffForHumans() }} @endif
            </div>
            @endif

            <button class="btn btn-sm btn-outline-success mt-2 w-100" onclick="notifyDealer()">
                <i class="bi bi-whatsapp me-1"></i> Send WhatsApp Notification
            </button>
        </div>
    </div>
    @endif

    {{-- Actions --}}
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-lightning-fill me-2 text-warning"></i>Actions</div>
        <div class="card-body d-grid gap-2">
            <button class="btn btn-outline-primary btn-sm" onclick="syncSheet()">
                <i class="bi bi-table me-1"></i> Sync to Google Sheets
            </button>
            <a href="{{ route('orders.export-csv') }}?order_id={{ $order->id }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-download me-1"></i> Download CSV
            </a>
        </div>
    </div>

</div>
</div>

@endsection

@push('scripts')
<script>
const ORDER_ID         = {{ $order->id }};
const STATUS_URL       = '{{ route("orders.update-status", $order) }}';
const NOTIFY_URL       = '{{ route("orders.notify-dealer", $order) }}';
const SYNC_URL         = '{{ route("orders.sync-sheet", $order) }}';
const CSRF             = '{{ csrf_token() }}';

async function updateStatus(status) {
    const res  = await fetch(STATUS_URL, {
        method: 'PATCH',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ status }),
    });
    const json = await res.json();
    if (json.success) {
        showToast(json.message, 'success');
        setTimeout(() => location.reload(), 800);
    } else {
        showToast(json.error || 'Update failed.', 'error');
    }
}

async function notifyDealer() {
    const res  = await fetch(NOTIFY_URL, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
    });
    const json = await res.json();
    showToast(json.message || (json.success ? 'Notified!' : json.error), json.success ? 'success' : 'error');
}

async function syncSheet() {
    const res  = await fetch(SYNC_URL, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
    });
    const json = await res.json();
    showToast(json.message, json.success ? 'success' : 'error');
}
</script>
@endpush
