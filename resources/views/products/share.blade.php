@extends('layouts.admin')
@section('title', 'Share: ' . $product->name)
@section('page-title', 'WhatsApp Status Publisher')

@push('styles')
<style>
.mode-tab {
    padding: .45rem 1rem; border-radius: 8px;
    font-size: .78rem; font-weight: 600; cursor: pointer;
    border: 1.5px solid #e5e7eb; background: #fff; color: #6b7280; transition: .15s;
    line-height: 1.4; text-align: center;
}
.mode-tab .limit-badge { display: block; font-size: .62rem; font-weight: 500; margin-top: 1px; color: inherit; opacity:.75; }
.mode-tab.active { border-color: #6366f1; background: #6366f1; color: #fff; }
.mode-tab:hover:not(.active) { border-color: #6366f1; color: #6366f1; }

.caption-textarea {
    width: 100%; border: 2px solid #e5e7eb; border-radius: 10px;
    padding: .75rem .9rem; font-size: .85rem; line-height: 1.7;
    resize: vertical; font-family: inherit; min-height: 160px; transition: border-color .15s;
}
.caption-textarea:focus { border-color: #6366f1; outline: none; box-shadow: 0 0 0 3px rgba(99,102,241,.1); }
.caption-textarea.warn  { border-color: #f59e0b; }
.caption-textarea.err   { border-color: #ef4444; }

.counter-pill {
    display: inline-flex; align-items: center; gap: .25rem;
    padding: 2px 8px; border-radius: 20px; font-size: .72rem; font-weight: 600;
    background: #f3f4f6; color: #374151; transition: .15s;
}
.counter-pill.ok   { background: #dcfce7; color: #166534; }
.counter-pill.warn { background: #fef9c3; color: #854d0e; }
.counter-pill.err  { background: #fee2e2; color: #991b1b; }

.fit-label { font-size: .75rem; font-weight: 600; }
.fit-label.ok   { color: #22c55e; }
.fit-label.warn { color: #f59e0b; }
.fit-label.err  { color: #ef4444; }
.fit-label.inf  { color: #6b7280; }

.ai-style-tab { padding:.28rem .65rem; border-radius:20px; font-size:.72rem; font-weight:500; cursor:pointer; border:1.5px solid #e5e7eb; background:#fff; color:#6b7280; white-space:nowrap; transition:.15s; }
.ai-style-tab.active { background:#7c3aed; color:#fff; border-color:#7c3aed; }
.ai-style-tab:hover:not(.active) { border-color:#7c3aed; color:#7c3aed; }

.action-btn {
    display: flex; align-items: center; justify-content: center; gap: .5rem;
    padding: .7rem 1rem; border-radius: 10px; font-size: .875rem; font-weight: 600;
    cursor: pointer; border: none; text-decoration: none; transition: .15s; width: 100%;
}
.action-btn:hover { opacity: .88; transform: translateY(-1px); }
.btn-wa-solid   { background: #25D366; color: #fff; }
.btn-wa-solid:hover { color: #fff; }
.btn-dl-solid   { background: #4f46e5; color: #fff; }
.btn-dl-solid:hover { color: #fff; }
.btn-lite       { background: #f3f4f6; color: #374151; }
.stat-pill { display:inline-flex; align-items:center; gap:.3rem; font-size:.73rem; font-weight:600; padding:.25rem .65rem; border-radius:20px; background:#f3f4f6; }
.qr-zone { background: #f5f3ff; border-radius: 12px; padding: 1rem; text-align: center; }
.step-guide { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: .8rem; }
.step-guide li { font-size: .78rem; color: #166534; line-height: 2; }
.step-num { display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px; background: #22c55e; color: #fff; border-radius: 50%; font-size: .65rem; font-weight: 700; margin-right: .35rem; }

@keyframes spin { to { transform: rotate(360deg); } }
.spin { animation: spin .7s linear infinite; display: inline-block; }
</style>
@endpush

@section('content')
<div class="content-area">

<div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
    <a href="{{ route('products.show', $product) }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
    <div class="flex-grow-1">
        <h4 class="mb-0 fw-bold"><i class="bi bi-whatsapp text-success me-2"></i>WhatsApp Status Publisher</h4>
        <div class="d-flex align-items-center gap-2 mt-1 text-muted small">
            <span>{{ Str::limit($product->name, 45) }}</span>
            <span>·</span>
            {!! $product->status_badge !!}
            <span>·</span>
            <span>₹{{ number_format($product->price, 0) }}</span>
        </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <span class="stat-pill"><i class="bi bi-eye" style="color:#6366f1;"></i>{{ number_format($product->views) }}</span>
        <span class="stat-pill"><i class="bi bi-share" style="color:#25D366;"></i><span id="shareCount">{{ number_format($product->share_count) }}</span></span>
    </div>
</div>

<div class="row g-4" style="max-width:1080px;">

    {{-- ── Left: Caption Editor ─────────────────────────────── --}}
    <div class="col-lg-7">

        {{-- Caption Mode Tabs --}}
        <div class="card mb-3">
            <div class="card-header d-flex align-items-center gap-2 flex-wrap">
                <span class="fw-semibold me-2">Caption Mode</span>
                <div class="d-flex gap-2 flex-wrap">
                    <button class="mode-tab active" data-mode="short" onclick="switchMode('short',this)">
                        Short
                        <span class="limit-badge">≤350 chars · 8 lines</span>
                    </button>
                    <button class="mode-tab" data-mode="medium" onclick="switchMode('medium',this)">
                        Medium
                        <span class="limit-badge">≤650 chars · 10 lines</span>
                    </button>
                    <button class="mode-tab" data-mode="marketing" onclick="switchMode('marketing',this)">
                        Marketing
                        <span class="limit-badge">No limit</span>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex gap-2" id="counterRow">
                        <span class="counter-pill ok" id="charPill"><i class="bi bi-type"></i><span id="charCount">0</span></span>
                        <span class="counter-pill ok" id="linePill"><i class="bi bi-list"></i><span id="lineCount">0</span></span>
                        <span class="fit-label ok" id="fitLabel">✓ Fits</span>
                    </div>
                    <button class="btn btn-sm btn-outline-secondary" onclick="resetCaption()" title="Reset to auto-generated">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </button>
                </div>

                <textarea class="caption-textarea" id="captionBox" oninput="onCaptionInput(this.value)">{{ $shortCaption }}</textarea>

                <div class="d-flex gap-2 mt-2 flex-wrap">
                    <button class="btn btn-sm btn-outline-primary" onclick="copyCaption()">
                        <i class="bi bi-clipboard me-1"></i>Copy
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="clearCaption()">
                        <i class="bi bi-x me-1"></i>Clear
                    </button>
                </div>
            </div>
        </div>

        {{-- AI Caption Generator --}}
        <div class="card mb-3">
            <div class="card-header fw-semibold">
                <i class="bi bi-robot me-2 text-purple" style="color:#7c3aed;"></i>AI Caption Generator
            </div>
            <div class="card-body">
                <div class="d-flex gap-2 flex-wrap mb-3" id="aiStyleTabs">
                    @foreach(['short' => 'Short', 'medium' => 'Medium', 'marketing' => 'Marketing', 'hindi' => 'Hindi', 'hinglish' => 'Hinglish', 'hashtags' => '#Hashtags'] as $k => $label)
                    <button class="ai-style-tab {{ $k === 'short' ? 'active' : '' }}" data-style="{{ $k }}" onclick="selectAiStyle('{{ $k }}',this)">{{ $label }}</button>
                    @endforeach
                </div>
                <button class="btn btn-sm btn-primary w-100" id="aiGenBtn" onclick="generateAiCaption()">
                    <i class="bi bi-stars me-1"></i>Generate with AI
                </button>
                <div id="aiResult" class="mt-2" style="display:none;"></div>
            </div>
        </div>

        {{-- Product Link --}}
        <div class="card">
            <div class="card-header fw-semibold"><i class="bi bi-link-45deg me-2"></i>Product Link</div>
            <div class="card-body">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" id="shortUrlBox"
                           value="{{ $shortUrl }}" readonly>
                    <button class="btn btn-outline-secondary" onclick="copyShortUrl()">
                        <i class="bi bi-clipboard"></i>
                    </button>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ $shortUrl }}" target="_blank" class="btn btn-sm btn-outline-primary flex-fill">
                        <i class="bi bi-eye me-1"></i>Preview
                    </a>
                    @if($sellerPhone)
                    <a href="https://wa.me/91{{ preg_replace('/\D/', '', $sellerPhone) }}?text={{ urlencode('Hi! I saw your WhatsApp Status and I want to order: ' . $product->name . '. Link: ' . $shortUrl) }}"
                       target="_blank" class="btn btn-sm btn-outline-success flex-fill">
                        <i class="bi bi-whatsapp me-1"></i>Buy via WhatsApp
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ── Right: Actions + QR + Guide ───────────────────── --}}
    <div class="col-lg-5">

        {{-- Share Actions --}}
        <div class="card mb-3">
            <div class="card-header fw-semibold"><i class="bi bi-share-fill me-2 text-success"></i>Publish to WhatsApp Status</div>
            <div class="card-body d-flex flex-column gap-2">
                <button class="action-btn btn-wa-solid" onclick="shareToWhatsApp()">
                    <i class="bi bi-whatsapp fs-5"></i>
                    Share to WhatsApp Status
                </button>
                <button class="action-btn btn-lite" style="display:none;" id="nativeShareBtn" onclick="nativeShare()">
                    <i class="bi bi-share fs-5"></i>
                    Share via Device
                </button>
                <button class="action-btn btn-lite" onclick="copyCaption()">
                    <i class="bi bi-clipboard"></i>
                    Copy Caption
                </button>
            </div>
        </div>

        {{-- QR Code --}}
        <div class="card mb-3">
            <div class="card-header fw-semibold"><i class="bi bi-qr-code me-2"></i>QR Code</div>
            <div class="card-body">
                <div class="qr-zone">
                    @php
                        try {
                            echo \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
                                ->size(180)->margin(1)->generate($shortUrl);
                        } catch (\Throwable $e) {
                            echo '<div class="text-muted small py-3">QR unavailable</div>';
                        }
                    @endphp
                </div>
                <div class="text-center mt-2">
                    <small class="text-muted">Scan to open product page</small>
                </div>
            </div>
        </div>

        {{-- Step Guide --}}
        <div class="card">
            <div class="card-header fw-semibold"><i class="bi bi-list-check me-2"></i>How to Post</div>
            <div class="card-body">
                <div class="step-guide">
                    <ol class="ps-0 mb-0" style="list-style:none;">
                        <li><span class="step-num">1</span>Choose a caption mode above</li>
                        <li><span class="step-num">2</span>Click <strong>Copy Caption</strong></li>
                        <li><span class="step-num">3</span>Click <strong>Share to WhatsApp Status</strong></li>
                        <li><span class="step-num">4</span>Paste caption and post your Status</li>
                        <li><span class="step-num">5</span>Customers click the link and order! 🎉</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

</div>
</div>
@endsection

@push('scripts')
<script>
// ── Caption data ──────────────────────────────────────────────────────────────
const captions = {
    short:     @json($shortCaption),
    medium:    @json($mediumCaption),
    marketing: @json($marketingCaption),
};

const limits = {
    short:     { chars: 350, lines: 8 },
    medium:    { chars: 650, lines: 10 },
    marketing: { chars: Infinity, lines: Infinity },
};

let currentMode     = 'short';
let currentCaption  = captions.short;
let currentAiStyle  = 'short';

// ── Mode switching ────────────────────────────────────────────────────────────
function switchMode(mode, btn) {
    currentMode = mode;
    document.querySelectorAll('.mode-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    currentCaption = captions[mode];
    document.getElementById('captionBox').value = currentCaption;
    onCaptionInput(currentCaption);

    const counterRow = document.getElementById('counterRow');
    counterRow.style.display = mode === 'marketing' ? 'none' : '';
}

// ── Caption counter ───────────────────────────────────────────────────────────
function onCaptionInput(val) {
    currentCaption = val;
    const lim  = limits[currentMode];
    if (!lim || lim.chars === Infinity) return;

    const chars = val.length;
    const lines = val.split('\n').length;

    const charOk  = chars <= lim.chars;
    const lineOk  = lines <= lim.lines;
    const allOk   = charOk && lineOk;

    const pill = (el, count, limit, ok) => {
        el.querySelector('span').textContent = count + ' / ' + limit;
        el.className = 'counter-pill ' + (ok ? 'ok' : count < limit * 0.9 ? 'warn' : 'err');
    };

    pill(document.getElementById('charPill'), chars, lim.chars, charOk);
    pill(document.getElementById('linePill'), lines, lim.lines, lineOk);

    const fitLabel = document.getElementById('fitLabel');
    fitLabel.className = 'fit-label ' + (allOk ? 'ok' : 'err');
    fitLabel.textContent = allOk ? '✓ Fits WhatsApp Status' : '✗ Too long';

    const ta = document.getElementById('captionBox');
    ta.classList.toggle('err', !allOk);
    ta.classList.toggle('warn', false);
}

function resetCaption() {
    const ta = document.getElementById('captionBox');
    ta.value = captions[currentMode];
    currentCaption = ta.value;
    onCaptionInput(ta.value);
}

function clearCaption() {
    document.getElementById('captionBox').value = '';
    currentCaption = '';
    onCaptionInput('');
}

// ── AI Generator ──────────────────────────────────────────────────────────────
function selectAiStyle(style, btn) {
    currentAiStyle = style;
    document.querySelectorAll('.ai-style-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
}

function generateAiCaption() {
    const btn = document.getElementById('aiGenBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spin">⏳</span> Generating…';
    document.getElementById('aiResult').style.display = 'none';

    fetch('{{ route('products.ai-caption', $product) }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
        body: JSON.stringify({ style: currentAiStyle }),
    })
    .then(r => r.json())
    .then(d => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-stars me-1"></i>Generate with AI';

        if (!d.success) {
            showAiError(d.message || 'AI generation failed. Check AI settings.');
            return;
        }

        const capts = d.captions || {};
        const text  = capts[currentAiStyle] || Object.values(capts)[0] || '';

        if (text) {
            const result = document.getElementById('aiResult');
            result.style.display = '';
            result.innerHTML = `
                <div class="border rounded-2 p-2 bg-light mb-2" style="font-size:.82rem;white-space:pre-wrap;">${escHtml(text)}</div>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-primary" onclick="applyAiCaption(${JSON.stringify(text)})">
                        <i class="bi bi-check me-1"></i>Use this
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="document.getElementById('aiResult').style.display='none'">
                        Dismiss
                    </button>
                </div>`;
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-stars me-1"></i>Generate with AI';
        showAiError('Network error. Please try again.');
    });
}

function applyAiCaption(text) {
    document.getElementById('captionBox').value = text;
    currentCaption = text;
    onCaptionInput(text);
    document.getElementById('aiResult').style.display = 'none';
}

function showAiError(msg) {
    const result = document.getElementById('aiResult');
    result.style.display = '';
    result.innerHTML = `<div class="alert alert-warning py-2 small mb-0">${msg}</div>`;
}

// ── Actions ───────────────────────────────────────────────────────────────────
function copyCaption() {
    const text = document.getElementById('captionBox').value;
    navigator.clipboard.writeText(text).then(() => {
        Swal.fire({ icon: 'success', title: 'Copied!', timer: 1200, showConfirmButton: false, toast: true, position: 'top-end' });
        trackShare();
    });
}

function copyShortUrl() {
    const url = document.getElementById('shortUrlBox').value;
    navigator.clipboard.writeText(url).then(() => {
        Swal.fire({ icon: 'success', title: 'Link Copied!', timer: 1200, showConfirmButton: false, toast: true, position: 'top-end' });
    });
}

function shareToWhatsApp() {
    const text = encodeURIComponent(document.getElementById('captionBox').value);
    window.open('https://wa.me/?text=' + text, '_blank');
    trackShare();
}

function nativeShare() {
    if (!navigator.share) return;
    navigator.share({
        title: '{{ addslashes($product->name) }}',
        text:  document.getElementById('captionBox').value,
        url:   '{{ $shortUrl }}',
    }).then(() => trackShare()).catch(() => {});
}

function trackShare() {
    fetch('{{ route('products.share.track', $product) }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
    })
    .then(r => r.json())
    .then(d => {
        if (d.share_count !== undefined) {
            document.getElementById('shareCount').textContent = d.share_count.toLocaleString();
        }
    })
    .catch(() => {});
}

// ── Utilities ─────────────────────────────────────────────────────────────────
function escHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

// ── Init ──────────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    onCaptionInput(document.getElementById('captionBox').value);

    if (navigator.share) {
        document.getElementById('nativeShareBtn').style.display = '';
    }
});
</script>
@endpush
