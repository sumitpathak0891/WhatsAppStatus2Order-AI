<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Confirmed! — {{ $order->order_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(135deg, #f0f4ff 0%, #faf5ff 100%); min-height: 100vh; }

        .success-hero {
            text-align: center;
            padding: 3rem 1rem 2rem;
        }
        .success-icon {
            width: 90px; height: 90px;
            background: linear-gradient(135deg, #25d366, #1ebe5d);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 32px rgba(37,211,102,.35);
            animation: pop .4s cubic-bezier(.175,.885,.32,1.275);
        }
        @keyframes pop { 0%{transform:scale(0);opacity:0} 100%{transform:scale(1);opacity:1} }

        .order-number-badge {
            background: #fff;
            border: 2px dashed #6366f1;
            border-radius: 12px;
            padding: .75rem 1.5rem;
            display: inline-block;
            font-family: monospace;
            font-size: 1.4rem;
            font-weight: 800;
            color: #6366f1;
            letter-spacing: .05em;
        }
        .tracking-badge {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            border-radius: 10px;
            padding: .6rem 1.25rem;
            display: inline-block;
            font-family: monospace;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .timeline { position: relative; padding-left: 1.75rem; }
        .timeline::before { content: ''; position: absolute; left: 11px; top: 8px; bottom: 8px; width: 2px; background: #e5e7eb; }
        .timeline-item { position: relative; padding-bottom: 1.25rem; }
        .timeline-item:last-child { padding-bottom: 0; }
        .timeline-dot {
            position: absolute;
            left: -1.75rem;
            top: 4px;
            width: 22px; height: 22px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .7rem;
            z-index: 1;
        }
        .timeline-dot.success { background: #dcfce7; color: #16a34a; }
        .timeline-dot.info    { background: #dbeafe; color: #2563eb; }
        .timeline-dot.warning { background: #fef9c3; color: #ca8a04; }
        .timeline-dot.error   { background: #fee2e2; color: #dc2626; }
        .timeline-dot.pending { background: #f3f4f6; color: #6b7280; }

        .btn-wa { background: #25d366; border: none; color: #fff; font-weight: 700; border-radius: 12px; padding: .9rem 2rem; }
        .btn-wa:hover { background: #1ebe5d; color: #fff; }

        .simulated-badge {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
            border-radius: 8px;
            padding: .4rem .75rem;
            font-size: .78rem;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
        }
    </style>
</head>
<body>

<div class="container" style="max-width:560px;padding-top:1rem;padding-bottom:3rem;">

    <div class="success-hero">
        <div class="success-icon">
            <i class="bi bi-check-lg text-white" style="font-size:2.2rem;"></i>
        </div>
        <h2 class="fw-bold mb-1" style="color:#111827;">Order Placed!</h2>
        <p class="text-muted mb-4">Your order has been received and our team is on it.</p>

        <div class="mb-3">
            <div class="text-muted small fw-semibold mb-1">ORDER NUMBER</div>
            <div class="order-number-badge">{{ $order->order_number }}</div>
        </div>

        @if($order->tracking_number)
        <div>
            <div class="text-muted small fw-semibold mb-1">TRACKING ID</div>
            <div class="tracking-badge">{{ $order->tracking_number }}</div>
        </div>
        @endif
    </div>

    {{-- Order Items --}}
    <div class="card mb-3">
        <div class="card-header fw-semibold"><i class="bi bi-bag me-2"></i>Your Order</div>
        <div class="card-body p-0">
            @foreach($order->items as $item)
            <div class="d-flex align-items-center gap-3 p-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                <div class="d-flex align-items-center justify-content-center bg-light rounded-2" style="width:44px;height:44px;flex-shrink:0;">
                    <i class="bi bi-box text-muted"></i>
                </div>
                <div class="flex-fill">
                    <div class="fw-semibold" style="font-size:.875rem;">{{ $item->product_name }}</div>
                    @if($item->color)<div class="text-muted small">Color: {{ $item->color }}</div>@endif
                    <div class="text-muted small">Qty: {{ $item->quantity }} × ₹{{ number_format($item->unit_price, 0) }}</div>
                </div>
                <div class="fw-bold text-success">₹{{ number_format($item->total, 0) }}</div>
            </div>
            @endforeach
            <div class="p-3 bg-light border-top d-flex justify-content-between fw-bold">
                <span>Total</span>
                <span class="text-success">₹{{ number_format($order->total, 0) }}</span>
            </div>
        </div>
    </div>

    {{-- Delivery Info --}}
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-6">
                    <div class="text-muted small fw-semibold mb-1">DELIVER TO</div>
                    <div class="fw-semibold">{{ $order->customer_name }}</div>
                    <div class="text-muted small">{{ $order->customer_phone }}</div>
                </div>
                <div class="col-6">
                    <div class="text-muted small fw-semibold mb-1">PAYMENT</div>
                    <div class="fw-semibold">{{ strtoupper($order->payment_method) }}</div>
                    <span class="badge bg-warning text-dark">Pending</span>
                </div>
                <div class="col-12">
                    <div class="text-muted small fw-semibold mb-1">ADDRESS</div>
                    <div class="small">
                        {{ $order->shipping_address }}<br>
                        {{ $order->shipping_city }}, {{ $order->shipping_state }} — {{ $order->shipping_pincode }}
                        @if($order->shipping_landmark)<br><span class="text-muted">Near {{ $order->shipping_landmark }}</span>@endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Automation Timeline --}}
    @if($order->events->isNotEmpty())
    <div class="card mb-3">
        <div class="card-header fw-semibold">
            <i class="bi bi-robot me-2 text-primary"></i>Automation Log
            <span class="simulated-badge ms-2">
                <i class="bi bi-info-circle"></i> Demo Mode — Real WhatsApp API optional
            </span>
        </div>
        <div class="card-body">
            <div class="timeline">
                @foreach($order->events as $event)
                <div class="timeline-item">
                    <div class="timeline-dot {{ $event->status ?? 'success' }}">
                        @php
                        $icon = match($event->event_type) {
                            'order_created'       => 'bi-bag-check',
                            'broker_notified'     => 'bi-person-check',
                            'vendor_notified'     => 'bi-shop',
                            'customer_notified'   => 'bi-whatsapp',
                            'tracking_generated'  => 'bi-truck',
                            'sheets_updated'      => 'bi-table',
                            'n8n_triggered'       => 'bi-diagram-3',
                            default               => 'bi-circle-fill',
                        };
                        @endphp
                        <i class="bi {{ $icon }}"></i>
                    </div>
                    <div class="fw-semibold" style="font-size:.875rem;">{{ $event->title }}</div>
                    @if($event->description)
                    <div class="text-muted small">{{ $event->description }}</div>
                    @endif
                    <div class="text-muted" style="font-size:.72rem;">{{ $event->created_at->format('h:i:s A') }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Actions --}}
    <div class="d-grid gap-2">
        @php
        $supportMsg = "Hi! I just placed order *{$order->order_number}*. Tracking: *" . ($order->tracking_number ?? 'Pending') . "*. I have a question about my order.";
        @endphp
        <a href="https://wa.me/?text={{ urlencode($supportMsg) }}" target="_blank" class="btn btn-wa">
            <i class="bi bi-whatsapp me-2"></i> Contact Support on WhatsApp
        </a>

        @if($order->collection)
        <a href="{{ route('collection.show', $order->collection->slug) }}"
           class="btn btn-outline-primary"
           style="border-radius:12px;font-weight:600;">
            <i class="bi bi-arrow-left me-1"></i> Back to {{ $order->collection->name }}
        </a>
        @endif

        <div class="text-center text-muted small mt-2">
            <i class="bi bi-clock me-1"></i> Expected delivery: 3–5 business days
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@if($order->events->isNotEmpty())
<script>
// Confetti animation for successful order
(function() {
    const colors = ['#6366f1','#8b5cf6','#25d366','#f59e0b','#ef4444','#3b82f6'];
    for (let i = 0; i < 60; i++) {
        const el = document.createElement('div');
        el.style.cssText = `
            position:fixed;
            top:-10px;
            left:${Math.random()*100}vw;
            width:8px;height:8px;
            background:${colors[Math.floor(Math.random()*colors.length)]};
            border-radius:${Math.random()>0.5?'50%':'2px'};
            animation:fall ${1.5+Math.random()*2}s ease-in ${Math.random()*0.5}s forwards;
            z-index:9999;
            pointer-events:none;
        `;
        document.body.appendChild(el);
    }

    const style = document.createElement('style');
    style.textContent = `@keyframes fall {
        0%{transform:translateY(0) rotate(0deg);opacity:1}
        100%{transform:translateY(100vh) rotate(720deg);opacity:0}
    }`;
    document.head.appendChild(style);

    setTimeout(() => document.querySelectorAll('[style*="fall"]').forEach(e=>e.remove()), 4000);
})();
</script>
@endif
</body>
</html>
