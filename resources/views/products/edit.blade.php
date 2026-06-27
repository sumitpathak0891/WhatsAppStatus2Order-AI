@extends('layouts.admin')
@section('title', 'Edit: ' . $product->name)
@section('page-title', 'Edit Product')

@push('styles')
<style>
    .img-card {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        border: 2px solid #e5e7eb;
        cursor: grab;
        transition: box-shadow .15s;
        background: #f9fafb;
    }
    .img-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,.12); }
    .img-card.is-primary { border-color: #6366f1; }
    .img-card img { width: 100%; height: 120px; object-fit: cover; }
    .img-card-actions {
        position: absolute; bottom: 0; left: 0; right: 0;
        background: rgba(0,0,0,.55);
        display: flex; justify-content: center; gap: .35rem;
        padding: .35rem;
        opacity: 0; transition: opacity .15s;
    }
    .img-card:hover .img-card-actions { opacity: 1; }
    .primary-badge {
        position: absolute; top: 6px; left: 6px;
        background: #6366f1; color: #fff;
        font-size: .58rem; font-weight: 700;
        padding: 2px 6px; border-radius: 4px;
        letter-spacing: .04em;
    }
    .drop-zone {
        border: 2px dashed #d1d5db; border-radius: 12px;
        padding: 1.5rem; text-align: center;
        cursor: pointer; transition: border-color .2s, background .2s;
    }
    .drop-zone.drag-over { border-color: var(--primary); background: #f5f3ff; }
    .upload-spinner {
        display: none;
        width: 1.1rem; height: 1.1rem;
        border: 2px solid rgba(255,255,255,.4);
        border-top-color: #fff;
        border-radius: 50%;
        animation: spin .6s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    .link-copy-box {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: .65rem 1rem;
        font-size: .8rem;
        color: #374151;
        word-break: break-all;
    }
    /* AI Panel */
    .ai-panel { border: 1.5px solid #c4b5fd; }
    .ai-panel .card-header {
        background: linear-gradient(135deg,#f5f3ff,#ede9fe);
        border-bottom: 1px solid #c4b5fd;
    }
    .ai-result-box {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: .5rem .75rem;
        font-size: .78rem;
        color: #374151;
        max-height: 72px;
        overflow: hidden;
        line-height: 1.5;
        position: relative;
    }
    .ai-tag-pill {
        background: #ede9fe;
        color: #5b21b6;
        border-radius: 20px;
        padding: .15rem .5rem;
        font-size: .7rem;
        font-weight: 500;
        display: inline-block;
        margin: 2px;
    }
    #aiResults { display: none; }
    .ai-loading-dot {
        display: inline-block;
        width: .75rem; height: .75rem;
        border: 2px solid rgba(124,58,237,.25);
        border-top-color: #7c3aed;
        border-radius: 50%;
        animation: spin .6s linear infinite;
        vertical-align: middle;
        margin-right: 4px;
    }
</style>
@endpush

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('products.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
    <div class="flex-grow-1">
        <h4 class="mb-0 fw-700">{{ $product->name }}</h4>
        <p class="text-muted mb-0" style="font-size:.82rem;">
            Last updated {{ $product->updated_at->diffForHumans() }}
        </p>
    </div>
    @if($product->status === 'active')
    <a href="{{ $product->public_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
        <i class="bi bi-box-arrow-up-right me-1"></i> View Public Page
    </a>
    @endif
</div>

<form method="POST" action="{{ route('products.update', $product) }}" id="productForm">
    @csrf @method('PUT')

    <div class="row g-4">

        {{-- Left Column --}}
        <div class="col-lg-8">

            {{-- Basic Info --}}
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-tag-fill me-2 text-primary"></i>Basic Information
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label fw-500">Product Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}"
                               class="form-control @error('name') is-invalid @enderror"
                               required autofocus>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-500">Category</label>
                            <select name="category" class="form-select">
                                <option value="">Select Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}"
                                        @selected(old('category', $product->category) === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Brand / Designer</label>
                            <input type="text" name="brand" value="{{ old('brand', $product->brand) }}"
                                   class="form-control" placeholder="e.g. Fabindia, Local Brand">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-500">Description</label>
                        <textarea name="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                </div>
            </div>

            {{-- Pricing & Inventory --}}
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-currency-rupee me-2 text-success"></i>Pricing & Inventory
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-500">Selling Price (₹) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="price" value="{{ old('price', $product->price) }}"
                                       class="form-control @error('price') is-invalid @enderror"
                                       step="0.01" min="0" required>
                                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Cost Price (₹)</label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}"
                                       class="form-control" step="0.01" min="0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Stock Quantity</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                                   class="form-control" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">SKU</label>
                            <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                                   class="form-control @error('sku') is-invalid @enderror">
                            @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Attributes --}}
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-sliders me-2 text-info"></i>Attributes
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-500">Color</label>
                            <input type="text" name="color" value="{{ old('color', $product->color) }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Size</label>
                            <input type="text" name="size" value="{{ old('size', $product->size) }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Material</label>
                            <input type="text" name="material" value="{{ old('material', $product->material) }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Weight</label>
                            <input type="text" name="weight" value="{{ old('weight', $product->weight) }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Image Manager --}}
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-images me-2 text-warning"></i>Product Images</span>
                    <span class="badge bg-light text-dark" id="imgCountBadge">{{ $product->images->count() }} image(s)</span>
                </div>
                <div class="card-body">

                    {{-- Existing images --}}
                    <div class="row g-2 mb-3" id="imageGrid">
                        @foreach($product->images as $image)
                        <div class="col-4 col-md-3 col-lg-2" id="imgWrap_{{ $image->id }}">
                            <div class="img-card {{ $image->is_primary ? 'is-primary' : '' }}" data-id="{{ $image->id }}">
                                @if($image->is_primary)
                                    <span class="primary-badge">Cover</span>
                                @endif
                                <img src="{{ $image->thumbnail_url }}" alt="{{ $image->original_name }}">
                                <div class="img-card-actions">
                                    @if(!$image->is_primary)
                                    <button type="button" onclick="setPrimary({{ $image->id }})"
                                            class="btn btn-xs text-white" style="font-size:.65rem;padding:2px 6px;background:rgba(99,102,241,.8);border-radius:4px;"
                                            title="Set as Cover">
                                        <i class="bi bi-star-fill"></i>
                                    </button>
                                    @endif
                                    <button type="button" onclick="deleteImage({{ $image->id }})"
                                            class="btn btn-xs text-white" style="font-size:.65rem;padding:2px 6px;background:rgba(220,38,38,.8);border-radius:4px;"
                                            title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Upload more --}}
                    <div class="drop-zone" id="dropZone" onclick="document.getElementById('newImageInput').click()">
                        <i class="bi bi-cloud-upload fs-3 text-muted"></i>
                        <p class="mt-1 mb-0 small fw-500">Click or drag to upload more images</p>
                        <p class="text-muted" style="font-size:.72rem;">JPEG, PNG, WebP — max 5 MB each</p>
                    </div>
                    <input type="file" id="newImageInput" accept="image/jpeg,image/png,image/jpg,image/webp" multiple class="d-none">

                    <div id="uploadProgress" class="mt-2" style="display:none;">
                        <div class="progress" style="height:4px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                 id="uploadBar" style="width:0%"></div>
                        </div>
                        <p class="text-muted small mt-1" id="uploadStatus">Uploading…</p>
                    </div>

                </div>
            </div>

        </div>

        {{-- Right Column --}}
        <div class="col-lg-4">

            {{-- Publish --}}
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-send-fill me-2 text-primary"></i>Publish
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-500">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft"         @selected(old('status',$product->status)==='draft')>Draft</option>
                            <option value="active"        @selected(old('status',$product->status)==='active')>Active</option>
                            <option value="inactive"      @selected(old('status',$product->status)==='inactive')>Inactive</option>
                            <option value="out_of_stock"  @selected(old('status',$product->status)==='out_of_stock')>Out of Stock</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-lg me-1"></i> Save Changes
                    </button>
                    <button type="button"
                            onclick="confirmDelete('deleteProductForm','Delete this product?','All images will be removed. This cannot be undone.')"
                            class="btn btn-light text-danger w-100 mt-2">
                        <i class="bi bi-trash me-1"></i> Delete Product
                    </button>
                </div>
            </div>

            {{-- Stats --}}
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-bar-chart-fill me-2 text-secondary"></i>Analytics
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted small">Total Views</span>
                        <span class="fw-600">{{ number_format($product->views) }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted small">Total Orders</span>
                        <span class="fw-600">{{ $product->orderItems->count() ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted small">Created</span>
                        <span class="fw-600 small">{{ $product->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            {{-- AI Enhance Panel --}}
            <div class="card mb-4 ai-panel">
                <div class="card-header">
                    <i class="bi bi-stars me-2" style="color:#7c3aed;"></i>
                    <span class="fw-600" style="color:#4c1d95;">AI Smart Enhance</span>
                    @if($product->ai_description || $product->ai_tags)
                    <span class="badge ms-2" style="background:#7c3aed;font-size:.62rem;">Enhanced</span>
                    @endif
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        Auto-generate description, tags, FAQs, SEO text &amp; suggested price using Claude AI.
                    </p>

                    <button type="button" id="btnAiEnrich" onclick="runAiEnrich()"
                            class="btn btn-sm w-100 fw-600 mb-3"
                            style="background:#7c3aed;color:#fff;border:none;">
                        <i class="bi bi-stars me-1"></i> Generate with AI
                    </button>

                    {{-- Results section (hidden until enrichment runs) --}}
                    <div id="aiResults">
                        <hr class="my-2">

                        <div class="mb-2">
                            <p class="small fw-600 mb-1 text-muted">Description preview</p>
                            <div class="ai-result-box" id="aiDescPreview"></div>
                        </div>

                        <div class="mb-2">
                            <p class="small fw-600 mb-1 text-muted">SEO description</p>
                            <div class="ai-result-box" id="aiSeoPreview"></div>
                        </div>

                        <div class="mb-2">
                            <p class="small fw-600 mb-1 text-muted">Tags</p>
                            <div id="aiTagsPreview"></div>
                        </div>

                        <div class="mb-2">
                            <p class="small fw-600 mb-1 text-muted">
                                FAQs <span id="aiFaqCount" class="badge bg-light text-dark"></span>
                            </p>
                        </div>

                        <div class="mb-3">
                            <p class="small fw-600 mb-1 text-muted">Suggested price</p>
                            <span class="fw-700 text-success" id="aiPricePreview"></span>
                        </div>

                        <button type="button" id="btnAiApply" onclick="applyAiResults()"
                                class="btn btn-success btn-sm w-100 fw-600">
                            <i class="bi bi-check2-circle me-1"></i> Apply All to Product
                        </button>
                    </div>
                </div>
            </div>

            {{-- Share --}}
            @if($product->status === 'active')
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-share-fill me-2 text-success"></i>Share & Links
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-2">Public Product URL</p>
                    <div class="link-copy-box mb-2" id="publicLink">{{ $product->public_url }}</div>
                    <button class="btn btn-sm btn-outline-secondary w-100 mb-3"
                            onclick="copyLink('{{ $product->public_url }}')">
                        <i class="bi bi-clipboard me-1"></i> Copy Link
                    </button>

                    @if($product->whatsapp_link)
                    <a href="{{ $product->whatsapp_link }}" target="_blank"
                       class="btn btn-sm w-100" style="background:#25D366;color:#fff;">
                        <i class="bi bi-whatsapp me-1"></i> Test WhatsApp Link
                    </a>
                    @endif
                </div>
            </div>
            @endif

            {{-- Slug info --}}
            <div class="card border-0 bg-light">
                <div class="card-body py-2">
                    <p class="text-muted small mb-1"><strong>Slug:</strong> {{ $product->slug }}</p>
                    <p class="text-muted small mb-0"><strong>Token:</strong> {{ $product->public_token }}</p>
                </div>
            </div>

        </div>
    </div>
</form>

{{-- Delete form lives OUTSIDE the update form so _method=DELETE never contaminates the update submit --}}
<form method="POST" action="{{ route('products.destroy', $product) }}" id="deleteProductForm" style="display:none;">
    @csrf @method('DELETE')
</form>

@endsection

@push('scripts')
<script>
const PRODUCT_ID   = {{ $product->id }};
const UPLOAD_URL   = '{{ route('products.images.store', $product) }}';
const DELETE_BASE  = '{{ url('products/images') }}/';
const PRIMARY_BASE = '{{ url('products/images') }}/';
const CSRF         = '{{ csrf_token() }}';

// ── Drop zone ──────────────────────────────────────────────────────────────
const dropZone = document.getElementById('dropZone');
const fileInput = document.getElementById('newImageInput');

['dragenter','dragover'].forEach(e =>
    dropZone.addEventListener(e, ev => { ev.preventDefault(); dropZone.classList.add('drag-over'); }));
['dragleave','drop'].forEach(e =>
    dropZone.addEventListener(e, ev => { ev.preventDefault(); dropZone.classList.remove('drag-over'); }));
dropZone.addEventListener('drop', ev => {
    ev.preventDefault();
    uploadFiles(Array.from(ev.dataTransfer.files));
});
fileInput.addEventListener('change', () => {
    uploadFiles(Array.from(fileInput.files));
    fileInput.value = '';
});

// ── Upload ──────────────────────────────────────────────────────────────────
async function uploadFiles(files) {
    const validFiles = files.filter(f =>
        f.type.match(/image\/(jpeg|png|jpg|webp)/) && f.size <= 5 * 1024 * 1024);

    if (validFiles.length === 0) {
        showToast('No valid images selected (JPEG/PNG/WebP, max 5MB).', 'error');
        return;
    }

    const progress = document.getElementById('uploadProgress');
    const bar      = document.getElementById('uploadBar');
    const status   = document.getElementById('uploadStatus');
    progress.style.display = 'block';

    for (let i = 0; i < validFiles.length; i++) {
        const pct = Math.round(((i + 1) / validFiles.length) * 100);
        bar.style.width = pct + '%';
        status.textContent = `Uploading ${i + 1} of ${validFiles.length}…`;

        const fd = new FormData();
        fd.append('image', validFiles[i]);
        fd.append('_token', CSRF);

        try {
            const res = await fetch(UPLOAD_URL, { method: 'POST', body: fd });
            const json = await res.json();

            if (json.success) {
                appendImageCard(json.image);
                updateCount(1);
            } else {
                showToast('Upload failed for ' + validFiles[i].name, 'error');
            }
        } catch (err) {
            showToast('Network error during upload.', 'error');
        }
    }

    setTimeout(() => { progress.style.display = 'none'; bar.style.width = '0%'; }, 800);
    showToast(`${validFiles.length} image(s) uploaded!`, 'success');
}

function appendImageCard(img) {
    const grid = document.getElementById('imageGrid');
    const col  = document.createElement('div');
    col.className = 'col-4 col-md-3 col-lg-2';
    col.id = 'imgWrap_' + img.id;
    col.innerHTML = `
        <div class="img-card" data-id="${img.id}">
            <img src="${img.thumbnail_url}" alt="">
            <div class="img-card-actions">
                <button type="button" onclick="setPrimary(${img.id})"
                        class="btn btn-xs text-white" style="font-size:.65rem;padding:2px 6px;background:rgba(99,102,241,.8);border-radius:4px;">
                    <i class="bi bi-star-fill"></i>
                </button>
                <button type="button" onclick="deleteImage(${img.id})"
                        class="btn btn-xs text-white" style="font-size:.65rem;padding:2px 6px;background:rgba(220,38,38,.8);border-radius:4px;">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>`;
    grid.appendChild(col);
}

// ── Delete image ────────────────────────────────────────────────────────────
async function deleteImage(imageId) {
    const confirmed = await Swal.fire({
        title: 'Delete image?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'Delete',
    });
    if (!confirmed.isConfirmed) return;

    const res  = await fetch(DELETE_BASE + imageId, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
    });
    const json = await res.json();

    if (json.success) {
        document.getElementById('imgWrap_' + imageId)?.remove();
        updateCount(-1);
        showToast('Image deleted.', 'success');
    }
}

// ── Set primary ─────────────────────────────────────────────────────────────
async function setPrimary(imageId) {
    const res  = await fetch(PRIMARY_BASE + imageId + '/primary', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
    });
    const json = await res.json();

    if (json.success) {
        document.querySelectorAll('.img-card').forEach(c => {
            c.classList.remove('is-primary');
            c.querySelector('.primary-badge')?.remove();
        });
        const card = document.querySelector(`.img-card[data-id="${imageId}"]`);
        if (card) {
            card.classList.add('is-primary');
            const badge = document.createElement('span');
            badge.className = 'primary-badge';
            badge.textContent = 'Cover';
            card.prepend(badge);
        }
        showToast('Cover photo updated.', 'success');
    }
}

// ── Count badge ─────────────────────────────────────────────────────────────
function updateCount(delta) {
    const badge = document.getElementById('imgCountBadge');
    const cur = parseInt(badge.textContent) || 0;
    const next = Math.max(0, cur + delta);
    badge.textContent = next + ' image' + (next !== 1 ? 's' : '');
}

// ── Copy link ───────────────────────────────────────────────────────────────
function copyLink(url) {
    navigator.clipboard.writeText(url).then(() => showToast('Link copied!', 'success'));
}

// ── AI Enhance ───────────────────────────────────────────────────────────────
const AI_ENRICH_URL = '{{ route('products.ai.enrich', $product) }}';
const AI_APPLY_URL  = '{{ route('products.ai.apply',  $product) }}';
let aiPayload = null;

async function runAiEnrich() {
    const btn = document.getElementById('btnAiEnrich');
    btn.disabled = true;
    btn.innerHTML = '<span class="ai-loading-dot"></span> Generating…';
    document.getElementById('aiResults').style.display = 'none';
    aiPayload = null;

    try {
        const res  = await fetch(AI_ENRICH_URL, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
        });
        const json = await res.json();

        if (!json.success) {
            showToast(json.error || 'AI generation failed.', 'error');
            return;
        }

        aiPayload = json.data;
        renderAiResults(json.data);
        document.getElementById('aiResults').style.display = 'block';
        showToast('AI content generated! Review and apply below.', 'success');

    } catch (err) {
        showToast('Network error. Please try again.', 'error');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-stars me-1"></i> Regenerate';
    }
}

function renderAiResults(data) {
    document.getElementById('aiDescPreview').textContent = data.ai_description
        ? data.ai_description.substring(0, 160) + '…'
        : '(none)';

    document.getElementById('aiSeoPreview').textContent = data.seo_description || '(none)';

    const tagsEl = document.getElementById('aiTagsPreview');
    tagsEl.innerHTML = '';
    (data.ai_tags || []).forEach(tag => {
        const s = document.createElement('span');
        s.className = 'ai-tag-pill';
        s.textContent = tag;
        tagsEl.appendChild(s);
    });

    document.getElementById('aiFaqCount').textContent = (data.ai_faqs || []).length + ' generated';

    document.getElementById('aiPricePreview').textContent = data.ai_suggested_price
        ? '₹' + Number(data.ai_suggested_price).toLocaleString('en-IN')
        : '—';
}

async function applyAiResults() {
    if (!aiPayload) return;

    const btn = document.getElementById('btnAiApply');
    btn.disabled = true;
    btn.innerHTML = '<span class="ai-loading-dot"></span> Saving…';

    const body = new FormData();
    body.append('_token', CSRF);
    if (aiPayload.ai_description)    body.append('ai_description',    aiPayload.ai_description);
    if (aiPayload.seo_description)   body.append('seo_description',   aiPayload.seo_description);
    if (aiPayload.ai_tags)           body.append('ai_tags',           JSON.stringify(aiPayload.ai_tags));
    if (aiPayload.ai_faqs)           body.append('ai_faqs',           JSON.stringify(aiPayload.ai_faqs));
    if (aiPayload.ai_suggested_price !== null && aiPayload.ai_suggested_price !== undefined)
        body.append('ai_suggested_price', aiPayload.ai_suggested_price);

    try {
        const res  = await fetch(AI_APPLY_URL, { method: 'POST', body });
        const json = await res.json();

        if (json.success) {
            showToast('AI enhancements saved to product!', 'success');
            btn.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Applied!';
            btn.className = 'btn btn-outline-success btn-sm w-100 fw-600';
        } else {
            showToast(json.error || 'Failed to save.', 'error');
            btn.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Apply All to Product';
            btn.disabled = false;
        }
    } catch (err) {
        showToast('Network error. Please try again.', 'error');
        btn.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Apply All to Product';
        btn.disabled = false;
    }
}
</script>
@endpush
