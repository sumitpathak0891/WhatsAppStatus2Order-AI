@extends('layouts.admin')
@section('title', 'Add Product')
@section('page-title', 'Add Product')

@push('styles')
<style>
    .image-preview-grid { display: flex; flex-wrap: wrap; gap: .75rem; margin-top: .75rem; }
    .image-preview-item {
        position: relative; width: 100px; height: 100px;
        border-radius: 8px; overflow: hidden;
        border: 2px solid #e5e7eb;
    }
    .image-preview-item img { width: 100%; height: 100%; object-fit: cover; }
    .image-preview-remove {
        position: absolute; top: 4px; right: 4px;
        background: rgba(220,38,38,.85);
        color: #fff; border: none; border-radius: 50%;
        width: 22px; height: 22px;
        font-size: .7rem; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
    }
    .drop-zone {
        border: 2px dashed #d1d5db;
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        cursor: pointer;
        transition: border-color .2s, background .2s;
    }
    .drop-zone.drag-over {
        border-color: var(--primary);
        background: #f5f3ff;
    }
    .form-section-title {
        font-size: .7rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: .08em;
        color: #6b7280; margin-bottom: .75rem;
    }
</style>
@endpush

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('products.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
    <div>
        <h4 class="mb-0 fw-700">Add New Product</h4>
        <p class="text-muted mb-0" style="font-size:.82rem;">Fill in the details, upload images, then save</p>
    </div>
</div>

<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" id="productForm">
    @csrf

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
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="e.g. Banarasi Silk Saree - Red & Gold"
                               autofocus required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-500">Category</label>
                            <select name="category" class="form-select">
                                <option value="">Select Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Brand / Designer</label>
                            <input type="text" name="brand" value="{{ old('brand') }}"
                                   class="form-control" placeholder="e.g. Fabindia, Local Brand">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-500">Description</label>
                        <textarea name="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Describe your product — fabric, occasion, care instructions…">{{ old('description') }}</textarea>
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
                                <input type="number" name="price" value="{{ old('price') }}"
                                       class="form-control @error('price') is-invalid @enderror"
                                       step="0.01" min="0" placeholder="0.00" required>
                                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Cost Price (₹)</label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" name="cost_price" value="{{ old('cost_price') }}"
                                       class="form-control" step="0.01" min="0" placeholder="0.00">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Stock Quantity</label>
                            <input type="number" name="stock" value="{{ old('stock', 1) }}"
                                   class="form-control" min="0" placeholder="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">SKU</label>
                            <input type="text" name="sku" value="{{ old('sku') }}"
                                   class="form-control @error('sku') is-invalid @enderror"
                                   placeholder="e.g. SAR-RED-001">
                            @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Product Attributes --}}
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-sliders me-2 text-info"></i>Attributes
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-500">Color</label>
                            <input type="text" name="color" value="{{ old('color') }}"
                                   class="form-control" placeholder="Red, Blue…">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Size</label>
                            <input type="text" name="size" value="{{ old('size') }}"
                                   class="form-control" placeholder="S, M, L, XL, Free…">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Material</label>
                            <input type="text" name="material" value="{{ old('material') }}"
                                   class="form-control" placeholder="Silk, Cotton…">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Weight</label>
                            <input type="text" name="weight" value="{{ old('weight') }}"
                                   class="form-control" placeholder="500g, 1kg…">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Images --}}
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-images me-2 text-warning"></i>Product Images
                    <small class="text-muted ms-2">(up to 10, max 5 MB each)</small>
                </div>
                <div class="card-body">

                    <div class="drop-zone" id="dropZone" onclick="document.getElementById('imageInput').click()">
                        <i class="bi bi-cloud-upload fs-1 text-muted"></i>
                        <p class="mt-2 mb-1 fw-500">Click to select or drag & drop images</p>
                        <p class="text-muted small mb-0">JPEG, PNG, WebP — First image becomes the cover photo</p>
                    </div>

                    <input type="file" id="imageInput" name="images[]"
                           accept="image/jpeg,image/png,image/jpg,image/webp"
                           multiple class="d-none">

                    <div class="image-preview-grid" id="previewGrid"></div>

                    <div id="imageCount" class="mt-2 text-muted small" style="display:none;"></div>

                </div>
            </div>

        </div>

        {{-- Right Column --}}
        <div class="col-lg-4">

            {{-- Publish Card --}}
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-send-fill me-2 text-primary"></i>Publish
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-500">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" @selected(old('status','draft')==='draft')>Draft — not visible publicly</option>
                            <option value="active" @selected(old('status')==='active')>Active — visible on public page</option>
                            <option value="inactive" @selected(old('status')==='inactive')>Inactive — hidden temporarily</option>
                            <option value="out_of_stock" @selected(old('status')==='out_of_stock')>Out of Stock</option>
                        </select>
                        <div class="form-text">Set to <strong>Active</strong> to make the product buyable via WhatsApp.</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-lg me-1"></i> Save Product
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-light w-100 mt-2">Cancel</a>
                </div>
            </div>

            {{-- Tips --}}
            <div class="card border-0" style="background:#fef3c7;">
                <div class="card-body">
                    <h6 class="fw-700 mb-2" style="color:#92400e;">
                        <i class="bi bi-lightbulb-fill me-1" style="color:#f59e0b;"></i> Tips for More Sales
                    </h6>
                    <ul class="small mb-0" style="color:#78350f; padding-left:1.1rem;">
                        <li>Upload clear, well-lit photos</li>
                        <li>Add all sizes & colors available</li>
                        <li>Write a detailed description</li>
                        <li>Set correct stock quantity</li>
                        <li>Keep WhatsApp number updated in Settings</li>
                    </ul>
                </div>
            </div>

        </div>

    </div>
</form>

@endsection

@push('scripts')
<script>
const input      = document.getElementById('imageInput');
const dropZone   = document.getElementById('dropZone');
const previewGrid = document.getElementById('previewGrid');
const imageCount = document.getElementById('imageCount');
const MAX_FILES  = 10;

let selectedFiles = [];

// Drag & drop
['dragenter','dragover'].forEach(e => {
    dropZone.addEventListener(e, ev => { ev.preventDefault(); dropZone.classList.add('drag-over'); });
});
['dragleave','drop'].forEach(e => {
    dropZone.addEventListener(e, ev => { ev.preventDefault(); dropZone.classList.remove('drag-over'); });
});
dropZone.addEventListener('drop', ev => {
    ev.preventDefault();
    addFiles(Array.from(ev.dataTransfer.files));
});
input.addEventListener('change', () => {
    addFiles(Array.from(input.files));
    input.value = ''; // reset so same file can be re-added
});

function addFiles(files) {
    files.forEach(file => {
        if (selectedFiles.length >= MAX_FILES) return;
        if (! file.type.match(/image\/(jpeg|png|jpg|webp)/)) return;
        if (file.size > 5 * 1024 * 1024) {
            showToast(file.name + ' is over 5 MB — skipped.', 'error');
            return;
        }
        selectedFiles.push(file);
    });
    renderPreviews();
    syncInput();
}

function renderPreviews() {
    previewGrid.innerHTML = '';
    selectedFiles.forEach((file, idx) => {
        const reader = new FileReader();
        reader.onload = e => {
            const div = document.createElement('div');
            div.className = 'image-preview-item';
            div.innerHTML = `
                <img src="${e.target.result}" alt="">
                ${idx === 0 ? '<span style="position:absolute;bottom:4px;left:4px;background:rgba(99,102,241,.9);color:#fff;font-size:.6rem;padding:1px 5px;border-radius:4px;">Cover</span>' : ''}
                <button type="button" class="image-preview-remove" onclick="removeFile(${idx})">
                    <i class="bi bi-x"></i>
                </button>`;
            previewGrid.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
    if (selectedFiles.length > 0) {
        imageCount.style.display = 'block';
        imageCount.textContent = `${selectedFiles.length} image${selectedFiles.length > 1 ? 's' : ''} selected`;
    } else {
        imageCount.style.display = 'none';
    }
}

function removeFile(idx) {
    selectedFiles.splice(idx, 1);
    renderPreviews();
    syncInput();
}

function syncInput() {
    // Create a DataTransfer to sync the file input
    const dt = new DataTransfer();
    selectedFiles.forEach(f => dt.items.add(f));
    input.files = dt.files;
    // Re-name input so it submits correctly
}

// Override form submit to attach files from selectedFiles
document.getElementById('productForm').addEventListener('submit', function(e) {
    // Sync file input one last time
    const dt = new DataTransfer();
    selectedFiles.forEach(f => dt.items.add(f));
    input.files = dt.files;
});
</script>
@endpush
