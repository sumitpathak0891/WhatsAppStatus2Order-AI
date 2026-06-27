@extends('layouts.admin')

@section('title', $collection->name)
@section('page-title', 'Collection: ' . $collection->name)

@push('styles')
<style>
.qr-share-link { font-size:.78rem; word-break:break-all; }
.stat-mini { background:#f8f9fc; border-radius:8px; padding:.75rem; text-align:center; }
.stat-mini .val { font-size:1.4rem; font-weight:700; color:var(--primary); }
.stat-mini .lbl { font-size:.7rem; color:#6b7280; text-transform:uppercase; }
</style>
@endpush

@section('content')
<div class="content-area">

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="d-flex align-items-start justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <a href="{{ route('collections.index') }}" class="text-muted text-decoration-none small">
                <i class="bi bi-arrow-left me-1"></i> Collections
            </a>
            <h4 class="fw-bold mb-1 mt-1">{{ $collection->name }}</h4>
            <div class="d-flex gap-2 flex-wrap">
                {!! $collection->status_badge !!}
                <span class="badge bg-light text-muted border">{{ $collection->products_count }} products</span>
                <span class="badge bg-light text-muted border">Created {{ $collection->created_at->diffForHumans() }}</span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ $collection->public_url }}" target="_blank" class="btn btn-outline-success btn-sm">
                <i class="bi bi-eye me-1"></i> Preview
            </a>
            <a href="{{ route('collections.edit', $collection) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
        </div>
    </div>

    <div class="row g-4">

        {{-- Share Link Panel --}}
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">
                    <i class="bi bi-share-fill me-2 text-success"></i> Share Link
                </div>
                <div class="card-body">
                    <div class="row g-2 mb-3">
                        <div class="col-4"><div class="stat-mini"><div class="val">{{ number_format($collection->views) }}</div><div class="lbl">Views</div></div></div>
                        <div class="col-4"><div class="stat-mini"><div class="val">{{ number_format($collection->shares) }}</div><div class="lbl">Orders</div></div></div>
                        <div class="col-4"><div class="stat-mini"><div class="val">{{ $collection->products_count }}</div><div class="lbl">Products</div></div></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Public Collection URL</label>
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control qr-share-link" id="collectionUrl"
                                   value="{{ $collection->public_url }}" readonly>
                            <button class="btn btn-outline-secondary" type="button" onclick="copyUrl()">
                                <i class="bi bi-clipboard"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="https://wa.me/?text={{ urlencode('🛍️ ' . $collection->name . "\n\nBrowse & order here:\n" . $collection->public_url) }}"
                           target="_blank" class="btn btn-success btn-sm">
                            <i class="bi bi-whatsapp me-1"></i> Share on WhatsApp
                        </a>
                        <button class="btn btn-outline-danger btn-sm" onclick="confirmRegenerate()">
                            <i class="bi bi-arrow-clockwise me-1"></i> Regenerate Link
                        </button>
                    </div>

                    @if($collection->description)
                    <hr>
                    <p class="text-muted small mb-0">{{ $collection->description }}</p>
                    @endif
                </div>
            </div>

            {{-- WhatsApp Caption --}}
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-chat-quote me-2 text-primary"></i> WhatsApp Caption
                </div>
                <div class="card-body">
                    <textarea class="form-control form-control-sm" id="waCaption" rows="8" readonly style="font-size:.78rem;resize:none;">🛍️ {{ $collection->name }}

{{ $collection->description ?? 'Check out our exclusive collection!' }}

👇 Browse & Order Now:
{{ $collection->public_url }}

✅ Easy ordering
✅ Fast delivery
✅ Secure payment

_WhatsApp Status 2 Order_</textarea>
                    <button class="btn btn-outline-primary btn-sm w-100 mt-2" onclick="copyCaption()">
                        <i class="bi bi-clipboard me-1"></i> Copy Caption
                    </button>
                </div>
            </div>
        </div>

        {{-- Products Grid --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span>Products in this Collection</span>
                    <a href="{{ route('collections.edit', $collection) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil me-1"></i> Edit Products
                    </a>
                </div>
                <div class="card-body">
                    @if($collection->products->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-box-seam fs-2 d-block mb-2"></i>
                            <p>No products in this collection yet.</p>
                            <a href="{{ route('collections.edit', $collection) }}" class="btn btn-sm btn-primary">Add Products</a>
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($collection->products as $product)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-3 p-2 border rounded-2">
                                    @if($product->primaryImage)
                                        <img src="{{ $product->primaryImage->url }}" style="width:56px;height:56px;border-radius:8px;object-fit:cover;" alt="">
                                    @else
                                        <div style="width:56px;height:56px;border-radius:8px;background:#f3f4f6;display:flex;align-items:center;justify-content:center;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif
                                    <div class="flex-fill min-w-0">
                                        <div class="fw-semibold text-truncate" style="font-size:.875rem;">{{ $product->name }}</div>
                                        <div class="text-success fw-bold" style="font-size:.8rem;">₹{{ number_format($product->price, 0) }}</div>
                                    </div>
                                    <span class="badge bg-light text-muted border" style="font-size:.7rem;">#{{ $product->pivot->sort_order }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
function copyUrl() {
    const url = document.getElementById('collectionUrl').value;
    navigator.clipboard.writeText(url).then(() => {
        Swal.fire({ icon: 'success', title: 'Link Copied!', timer: 1200, showConfirmButton: false, toast: true, position: 'top-end' });
    });
}

function copyCaption() {
    const txt = document.getElementById('waCaption').value;
    navigator.clipboard.writeText(txt).then(() => {
        Swal.fire({ icon: 'success', title: 'Caption Copied!', timer: 1200, showConfirmButton: false, toast: true, position: 'top-end' });
    });
}

function confirmRegenerate() {
    Swal.fire({
        title: 'Regenerate Link?',
        text: 'The old link will stop working. Any WhatsApp Status posts with the old link will break.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'Yes, Regenerate',
    }).then(r => {
        if (!r.isConfirmed) return;
        fetch('{{ route('collections.regenerate-token', $collection) }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        }).then(r => r.json()).then(d => {
            document.getElementById('collectionUrl').value = d.url;
            Swal.fire({ icon: 'success', title: 'New link generated!', text: d.url, timer: 3000 });
        });
    });
}
</script>
@endpush
