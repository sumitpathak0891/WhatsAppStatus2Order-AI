@extends('layouts.admin')
@section('title', $product->name)
@section('page-title', 'Product Overview')

@push('styles')
<style>
    .info-row { display:flex; justify-content:space-between; padding:.5rem 0; border-bottom:1px solid #f3f4f6; font-size:.875rem; }
    .info-row:last-child { border-bottom:none; }
    .info-label { color:#6b7280; font-weight:500; }
    .info-value { font-weight:600; color:#111827; text-align:right; max-width:60%; }
    .img-thumb { width:72px; height:72px; object-fit:cover; border-radius:8px; border:2px solid #e5e7eb; cursor:pointer; transition:.15s; }
    .img-thumb:hover, .img-thumb.primary-thumb { border-color:#6366f1; }
    .publish-action-btn { display:flex; align-items:center; gap:.6rem; padding:.65rem 1rem; border-radius:10px; font-size:.875rem; font-weight:500; text-decoration:none; width:100%; border:none; cursor:pointer; transition:.15s; }
    .publish-action-btn:hover { opacity:.9; transform:translateY(-1px); }
    .btn-wa-green { background:#25D366; color:#fff; }
    .btn-wa-green:hover { color:#fff; }
    .stat-box { text-align:center; background:#f8f9fc; border-radius:10px; padding:.75rem; }
    .stat-box .val { font-size:1.6rem; font-weight:700; line-height:1; }
    .stat-box .lbl { font-size:.7rem; color:#6b7280; font-weight:500; text-transform:uppercase; letter-spacing:.04em; margin-top:.2rem; }
</style>
@endpush

@section('content')

<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
    <a href="{{ route('products.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <div class="flex-grow-1">
        <h4 class="mb-0 fw-700">{{ $product->name }}</h4>
        <div class="d-flex align-items-center gap-2 mt-1">
            {!! $product->status_badge !!}
            @if($product->category)<span class="badge bg-light text-dark">{{ $product->category }}</span>@endif
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('products.share', $product) }}" class="btn btn-sm btn-wa-green" style="border-radius:8px;">
            <i class="bi bi-whatsapp me-1"></i>Share Status
        </a>
    </div>
</div>

<div class="row g-4">

    {{-- Left column --}}
    <div class="col-lg-8">

        {{-- Images --}}
        @if($product->images->count())
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-images me-2 text-warning"></i>Photos <span class="badge bg-light text-dark ms-1">{{ $product->images->count() }}</span></div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @foreach($product->images as $img)
                    <img src="{{ $img->thumbnail_url }}" alt="{{ $img->original_name }}"
                         class="img-thumb {{ $img->is_primary ? 'primary-thumb' : '' }}"
                         title="{{ $img->is_primary ? 'Cover photo' : $img->original_name }}">
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- Product details --}}
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-info-circle-fill me-2 text-primary"></i>Product Details</div>
            <div class="card-body">
                @if($product->description || $product->ai_description)
                <div class="mb-3 pb-3 border-bottom">
                    <p class="text-muted small fw-600 mb-1">Description</p>
                    <p class="mb-0 small" style="line-height:1.7;">{{ $product->ai_description ?: $product->description }}</p>
                </div>
                @endif

                <div class="row g-3 mb-3">
                    <div class="col-4">
                        <div class="stat-box">
                            <div class="val text-success">₹{{ number_format($product->price, 0) }}</div>
                            <div class="lbl">Selling Price</div>
                        </div>
                    </div>
                    @if($product->compare_price)
                    <div class="col-4">
                        <div class="stat-box">
                            <div class="val text-muted text-decoration-line-through" style="font-size:1.2rem;">₹{{ number_format($product->compare_price, 0) }}</div>
                            <div class="lbl">MRP / Compare</div>
                        </div>
                    </div>
                    @endif
                    @if($product->cost_price)
                    <div class="col-4">
                        <div class="stat-box">
                            <div class="val" style="font-size:1.2rem;color:#f97316;">₹{{ number_format($product->cost_price, 0) }}</div>
                            <div class="lbl">Cost Price</div>
                        </div>
                    </div>
                    @endif
                </div>

                @foreach([
                    ['Stock',    $product->stock_badge, true],
                    ['SKU',      $product->sku, false],
                    ['Brand',    $product->brand, false],
                    ['Color',    $product->color, false],
                    ['Size',     $product->size, false],
                    ['Material', $product->material, false],
                    ['Weight',   $product->weight, false],
                ] as [$label, $val, $isHtml])
                @if($val)
                <div class="info-row">
                    <span class="info-label">{{ $label }}</span>
                    <span class="info-value">@if($isHtml){!! $val !!}@else{{ $val }}@endif</span>
                </div>
                @endif
                @endforeach

                @if($product->ai_tags && count($product->ai_tags))
                <div class="mt-3">
                    <p class="text-muted small fw-600 mb-1">AI Tags</p>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($product->ai_tags as $tag)
                        <span class="badge" style="background:#ede9fe;color:#5b21b6;font-weight:500;">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>
        </div>

    </div>

    {{-- Right column --}}
    <div class="col-lg-4">

        {{-- ── Publish & Share Card ─────────────────────── --}}
        <div class="card mb-4" style="border:2px solid #e5e7eb;">
            <div class="card-header" style="background:linear-gradient(135deg,#1e1b4b,#312e81);color:#fff;border-radius:10px 10px 0 0;">
                <i class="bi bi-rocket-takeoff-fill me-2"></i>Publish & Share
            </div>
            <div class="card-body pb-3">

                {{-- Status indicator --}}
                @if($product->status === 'active')
                <div class="d-flex align-items-center gap-2 p-2 rounded mb-3" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:28px;height:28px;background:#22c55e;">
                        <i class="bi bi-check-lg text-white" style="font-size:.8rem;"></i>
                    </span>
                    <div>
                        <div class="fw-600 text-success small">Product is Live!</div>
                        <div class="text-muted" style="font-size:.72rem;">Customers can view & order</div>
                    </div>
                </div>
                @else
                <div class="d-flex align-items-center gap-2 p-2 rounded mb-3" style="background:#fefce8;border:1px solid #fde68a;">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:28px;height:28px;background:#f59e0b;">
                        <i class="bi bi-exclamation text-white" style="font-size:.9rem;"></i>
                    </span>
                    <div>
                        <div class="fw-600 text-warning small">{{ ucfirst($product->status) }}</div>
                        <div class="text-muted" style="font-size:.72rem;">Publish to make it live</div>
                    </div>
                </div>
                <button id="publishBtn" onclick="publishProduct()" class="publish-action-btn mb-3" style="background:#6366f1;color:#fff;">
                    <i class="bi bi-rocket-takeoff"></i>
                    <span>Publish Product</span>
                </button>
                @endif

                {{-- Public Link --}}
                <div class="mb-3">
                    <label class="text-muted small fw-600 mb-1">Product Link</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" id="publicLinkInput"
                               value="{{ $product->status === 'active' ? $product->public_url : '' }}"
                               placeholder="{{ $product->status !== 'active' ? 'Publish product first' : '' }}"
                               readonly style="font-size:.78rem;">
                        <button class="btn btn-outline-secondary" type="button" onclick="copyProductLink()">
                            <i class="bi bi-clipboard"></i>
                        </button>
                    </div>
                </div>

                {{-- Action buttons --}}
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('products.share', $product) }}" class="publish-action-btn btn-wa-green">
                        <i class="bi bi-whatsapp" style="font-size:1.1rem;"></i>
                        <span>Share to WhatsApp Status</span>
                        <i class="bi bi-chevron-right ms-auto small"></i>
                    </a>

                    @if($product->status === 'active')
                    <a href="{{ $product->public_url }}" target="_blank" class="publish-action-btn" style="background:#eff6ff;color:#2563eb;">
                        <i class="bi bi-eye" style="font-size:1.1rem;"></i>
                        <span>Preview Public Page</span>
                        <i class="bi bi-box-arrow-up-right ms-auto small"></i>
                    </a>
                    @endif

                    <button onclick="showQrModal()" class="publish-action-btn" style="background:#f5f3ff;color:#7c3aed;">
                        <i class="bi bi-qr-code" style="font-size:1.1rem;"></i>
                        <span>Generate QR Code</span>
                        <i class="bi bi-download ms-auto small"></i>
                    </button>

                    <button onclick="generateQuickCaption()" id="quickCaptionBtn" class="publish-action-btn" style="background:#fdf4ff;color:#a855f7;">
                        <i class="bi bi-robot" style="font-size:1.1rem;"></i>
                        <span>Generate Status Caption (AI)</span>
                        <i class="bi bi-sparkle ms-auto small"></i>
                    </button>
                </div>

                {{-- Quick AI caption result --}}
                <div id="quickCaptionResult" class="mt-3 d-none">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small fw-600">Generated Caption</span>
                        <button class="btn btn-xs btn-light border" onclick="copyQuickCaption()" style="font-size:.72rem;padding:2px 8px;">
                            <i class="bi bi-clipboard me-1"></i>Copy
                        </button>
                    </div>
                    <textarea id="quickCaptionText" class="form-control" rows="6" style="font-size:.78rem;line-height:1.6;resize:vertical;"></textarea>
                    <a href="{{ route('products.share', $product) }}" class="btn btn-sm btn-success w-100 mt-2">
                        <i class="bi bi-whatsapp me-1"></i>Open Full Share Page
                    </a>
                </div>

            </div>
        </div>

        {{-- Analytics --}}
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-bar-chart-fill me-2 text-secondary"></i>Analytics</div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="stat-box">
                            <div class="val" style="color:#6366f1;">{{ number_format($product->views) }}</div>
                            <div class="lbl"><i class="bi bi-eye me-1"></i>Views</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-box">
                            <div class="val" style="color:#25D366;">{{ number_format($product->share_count) }}</div>
                            <div class="lbl"><i class="bi bi-share me-1"></i>Shares</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-box">
                            <div class="val" style="color:#25D366;">{{ number_format($product->whatsapp_click_count) }}</div>
                            <div class="lbl"><i class="bi bi-whatsapp me-1"></i>WA Orders</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-box">
                            @php $conv = $product->views > 0 ? round($product->whatsapp_click_count / $product->views * 100, 1) : 0; @endphp
                            <div class="val text-success">{{ $conv }}%</div>
                            <div class="lbl"><i class="bi bi-arrow-up-right me-1"></i>Convert</div>
                        </div>
                    </div>
                </div>
                <div class="info-row mt-2">
                    <span class="info-label">Created</span>
                    <span class="info-value small">{{ $product->created_at->format('d M Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Updated</span>
                    <span class="info-value small">{{ $product->updated_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- QR Code Modal --}}
<div class="modal fade" id="qrModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content text-center">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-700 mx-auto"><i class="bi bi-qr-code me-2"></i>QR Code</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-2">
                <div id="qrCanvas" class="d-flex justify-content-center mb-3"></div>
                <p class="text-muted small mb-3" style="word-break:break-all;">{{ $product->public_url }}</p>
                <button onclick="downloadQr()" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-download me-1"></i>Download PNG
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
const PRODUCT_ID       = {{ $product->id }};
const PUBLISH_URL      = '{{ route("products.publish", $product) }}';
const SHARE_TRACK_URL  = '{{ route("products.share.track", $product) }}';
const AI_CAPTION_URL   = '{{ route("products.ai-caption", $product) }}';
const PUBLIC_URL       = '{{ $product->public_url }}';
const CSRF             = document.querySelector('meta[name="csrf-token"]').content;

async function publishProduct() {
    const btn = document.getElementById('publishBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Publishing…';

    try {
        const res  = await fetch(PUBLISH_URL, {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
        });
        const data = await res.json();
        if (data.success) {
            showToast('Product is now live! 🚀', 'success');
            setTimeout(() => location.reload(), 1200);
        } else {
            showToast('Failed to publish.', 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-rocket-takeoff me-2"></i>Publish Product';
        }
    } catch (e) {
        showToast('Error. Please try again.', 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-rocket-takeoff me-2"></i>Publish Product';
    }
}

function copyProductLink() {
    const val = document.getElementById('publicLinkInput').value;
    if (!val) { showToast('Publish the product first!', 'error'); return; }
    navigator.clipboard.writeText(val).then(() => showToast('Link copied!', 'success'));
}

async function generateQuickCaption() {
    const btn = document.getElementById('quickCaptionBtn');
    btn.disabled = true;
    btn.querySelector('span').textContent = 'Generating…';

    try {
        const res  = await fetch(AI_CAPTION_URL, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
        });
        const data = await res.json();
        if (data.success && data.captions) {
            document.getElementById('quickCaptionText').value = data.captions.sales || data.captions.long || '';
            document.getElementById('quickCaptionResult').classList.remove('d-none');
            showToast('Caption generated!', 'success');
        }
    } catch (e) {
        showToast('Could not generate. Check AI settings.', 'error');
    }

    btn.disabled = false;
    btn.querySelector('span').textContent = 'Generate Status Caption (AI)';
}

function copyQuickCaption() {
    const txt = document.getElementById('quickCaptionText').value;
    navigator.clipboard.writeText(txt).then(() => showToast('Caption copied!', 'success'));
}

let qrGenerated = false;
function showQrModal() {
    const modal = new bootstrap.Modal(document.getElementById('qrModal'));
    modal.show();
    if (!qrGenerated && PUBLIC_URL) {
        QRCode.toCanvas(document.createElement('canvas'), PUBLIC_URL, { width: 200, margin: 2 }, (err, canvas) => {
            if (!err) {
                document.getElementById('qrCanvas').innerHTML = '';
                document.getElementById('qrCanvas').appendChild(canvas);
                qrGenerated = true;
            }
        });
    }
}

function downloadQr() {
    const canvas = document.getElementById('qrCanvas').querySelector('canvas');
    if (!canvas) { showToast('QR not ready', 'error'); return; }
    const a = document.createElement('a');
    a.download = 'qr-{{ $product->slug }}.png';
    a.href = canvas.toDataURL('image/png');
    a.click();
}
</script>
@endpush
