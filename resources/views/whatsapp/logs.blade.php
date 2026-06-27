@extends('layouts.admin')

@section('title', 'WhatsApp Automation Logs')
@section('page-title', 'WhatsApp Automation Logs')

@push('styles')
<style>
    /* ── WhatsApp bubble styles ─── */
    .wa-bubble-wrap {
        display: flex;
        flex-direction: column;
        margin-bottom: 1.25rem;
    }
    .wa-meta {
        display: flex;
        align-items: center;
        gap: .5rem;
        margin-bottom: .35rem;
        flex-wrap: wrap;
    }
    .wa-bubble {
        max-width: 640px;
        border-radius: 0 14px 14px 14px;
        padding: .75rem 1rem;
        position: relative;
        font-size: .875rem;
        line-height: 1.55;
        box-shadow: 0 1px 4px rgba(0,0,0,.1);
        white-space: pre-wrap;
        word-break: break-word;
    }
    .wa-bubble.sent     { background: #dcf8c6; color: #1a1a1a; }
    .wa-bubble.simulated{ background: #e8f4fd; color: #1a1a1a; }
    .wa-bubble.failed   { background: #fee2e2; color: #7f1d1d; }
    .wa-bubble-time {
        font-size: .7rem;
        color: #78716c;
        text-align: right;
        margin-top: .3rem;
    }

    /* Make *text* bold like WhatsApp */
    .wa-message-body b { font-weight: 700; }

    /* ── Filter tabs ─── */
    .filter-tabs { display: flex; gap: .4rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
    .filter-tab {
        padding: .4rem 1rem;
        border-radius: 20px;
        font-size: .82rem;
        font-weight: 600;
        border: 1.5px solid #e5e7eb;
        background: #fff;
        color: #6b7280;
        text-decoration: none;
        transition: all .15s;
    }
    .filter-tab:hover { border-color: #6366f1; color: #6366f1; }
    .filter-tab.active { background: #6366f1; border-color: #6366f1; color: #fff; }

    /* ── Recipient badge ─── */
    .recipient-type-badge {
        font-size: .7rem;
        font-weight: 700;
        padding: .2rem .55rem;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: .04em;
    }
    .recipient-broker   { background: #ede9fe; color: #5b21b6; }
    .recipient-vendor   { background: #d1fae5; color: #065f46; }
    .recipient-customer { background: #dbeafe; color: #1e40af; }

    /* ── Status badge ─── */
    .status-pill {
        font-size: .7rem;
        font-weight: 700;
        padding: .2rem .55rem;
        border-radius: 20px;
    }
    .status-sent      { background: #dcf8c6; color: #15803d; }
    .status-simulated { background: #fef3c7; color: #92400e; }
    .status-failed    { background: #fee2e2; color: #dc2626; }
    .status-delivered { background: #d1fae5; color: #065f46; }

    /* ── Empty state ─── */
    .empty-state { text-align: center; padding: 4rem 1rem; }
    .empty-state .empty-icon {
        width: 80px; height: 80px;
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.25rem;
    }
</style>
@endpush

@section('content')

{{-- ── Page Header ─── --}}
<div class="d-flex align-items-start justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h4 class="fw-bold mb-1" style="color:#111827;">
            <i class="bi bi-chat-dots-fill text-success me-2"></i>WhatsApp Automation Logs
        </h4>
        <p class="text-muted small mb-0">
            Every automated WhatsApp message sent by the system — broker notifications, vendor alerts, and customer confirmations.
        </p>
    </div>
    <a href="{{ route('settings.whatsapp') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-gear me-1"></i> WhatsApp Settings
    </a>
</div>

{{-- ── Filter Tabs ─── --}}
<div class="filter-tabs">
    <a href="{{ route('whatsapp.logs') }}" class="filter-tab {{ $type === 'all' ? 'active' : '' }}">
        <i class="bi bi-grid-3x3-gap me-1"></i>All Messages
    </a>
    <a href="{{ route('whatsapp.logs', ['type' => 'broker']) }}" class="filter-tab {{ $type === 'broker' ? 'active' : '' }}">
        <i class="bi bi-person-check me-1"></i>Broker
    </a>
    <a href="{{ route('whatsapp.logs', ['type' => 'vendor']) }}" class="filter-tab {{ $type === 'vendor' ? 'active' : '' }}">
        <i class="bi bi-shop me-1"></i>Vendor
    </a>
    <a href="{{ route('whatsapp.logs', ['type' => 'customer']) }}" class="filter-tab {{ $type === 'customer' ? 'active' : '' }}">
        <i class="bi bi-person me-1"></i>Customer
    </a>
</div>

{{-- ── Logs ─── --}}
@if($logs->isEmpty())
<div class="card">
    <div class="card-body empty-state">
        <div class="empty-icon">
            <i class="bi bi-chat-dots fs-2 text-muted"></i>
        </div>
        <h5 class="fw-bold text-muted mb-2">No messages yet</h5>
        <p class="text-muted small mb-4">
            Place a test order to see automation in action. The system will automatically<br>
            send notifications to you (broker), the vendor, and the customer.
        </p>
        <a href="{{ route('collections.index') }}" class="btn btn-primary">
            <i class="bi bi-collection me-1"></i> Go to Collections
        </a>
    </div>
</div>
@else

<div class="row">
    <div class="col-12">
        @foreach($logs as $log)
        @php
            $statusClass = match($log->status) {
                'sent'      => 'sent',
                'delivered' => 'sent',
                'simulated' => 'simulated',
                'failed'    => 'failed',
                default     => 'simulated',
            };
            $typeClass = 'recipient-' . ($log->recipient_type ?? 'broker');
            // Convert *text* to <b>text</b> like WhatsApp
            $msgHtml = e($log->message_body);
            $msgHtml = preg_replace('/\*([^*]+)\*/', '<b>$1</b>', $msgHtml);
        @endphp
        <div class="wa-bubble-wrap">
            {{-- Meta row: recipient + order + status --}}
            <div class="wa-meta">
                <i class="bi bi-whatsapp text-success" style="font-size:1.1rem;"></i>
                <span class="fw-semibold" style="font-size:.88rem;">{{ $log->recipient_name ?? 'Unknown' }}</span>
                <span class="text-muted small">{{ $log->recipient_phone }}</span>
                <span class="recipient-type-badge {{ $typeClass }}">{{ ucfirst($log->recipient_type ?? 'broker') }}</span>
                @if($log->order)
                <a href="{{ route('orders.show', $log->order) }}"
                   class="badge bg-light text-primary border text-decoration-none"
                   style="font-size:.72rem;">
                    <i class="bi bi-bag me-1"></i>{{ $log->order->order_number }}
                </a>
                @endif
                <span class="status-pill status-{{ $log->status }}">
                    {{ ucfirst($log->status) }}
                    @if($log->status === 'simulated')
                    <span class="text-muted fw-normal">(Demo Mode)</span>
                    @endif
                </span>
            </div>

            {{-- Message bubble --}}
            <div class="wa-bubble {{ $statusClass }}">
                <div class="wa-message-body">{!! $msgHtml !!}</div>
                <div class="wa-bubble-time">
                    {{ $log->created_at->format('d M Y, h:i A') }}
                    @if($log->provider)
                    · via {{ ucfirst($log->provider) }}
                    @endif
                    @if($log->status === 'sent' || $log->status === 'delivered')
                    <i class="bi bi-check2-all text-primary ms-1"></i>
                    @elseif($log->status === 'simulated')
                    <i class="bi bi-clock-history ms-1 text-warning"></i>
                    @elseif($log->status === 'failed')
                    <i class="bi bi-x-circle ms-1 text-danger"></i>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- ── Pagination ─── --}}
@if($logs->hasPages())
<div class="d-flex justify-content-center mt-3">
    {{ $logs->links() }}
</div>
@endif

{{-- ── Summary stats ─── --}}
<div class="card mt-4">
    <div class="card-body py-3">
        <div class="row g-3 text-center">
            <div class="col-4">
                <div class="fw-bold fs-5 text-success">{{ $logs->where('status', 'sent')->count() + $logs->where('status', 'delivered')->count() }}</div>
                <div class="text-muted small">Sent</div>
            </div>
            <div class="col-4">
                <div class="fw-bold fs-5 text-warning">{{ $logs->where('status', 'simulated')->count() }}</div>
                <div class="text-muted small">Simulated</div>
            </div>
            <div class="col-4">
                <div class="fw-bold fs-5 text-danger">{{ $logs->where('status', 'failed')->count() }}</div>
                <div class="text-muted small">Failed</div>
            </div>
        </div>
    </div>
</div>

@endif

@endsection
