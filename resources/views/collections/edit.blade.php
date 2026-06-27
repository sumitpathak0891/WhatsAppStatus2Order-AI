@extends('layouts.admin')
@use(Illuminate\Support\Facades\Storage)

@section('title', 'Edit Collection')
@section('page-title', 'Edit Collection')

@push('styles')
<style>
.product-card-check { cursor: pointer; }
.product-card-check input:checked ~ .product-card-inner { border-color: var(--primary); background: rgba(99,102,241,.04); }
.product-card-inner { border: 2px solid #e5e7eb; border-radius: 10px; padding: .75rem; transition: all .15s; }
.product-card-inner:hover { border-color: #a5b4fc; }
.product-img { width:56px;height:56px;border-radius:8px;object-fit:cover;background:#f3f4f6; }
</style>
@endpush

@section('content')
<div class="content-area">

    <div class="mb-4">
        <a href="{{ route('collections.show', $collection) }}" class="text-muted text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> {{ $collection->name }}
        </a>
    </div>

    @if($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form action="{{ route('collections.update', $collection) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="row g-4">
            <div class="col-lg-4 order-lg-2">
                <div class="card mb-3">
                    <div class="card-header">Details</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Collection Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $collection->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $collection->description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ old('status', $collection->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="draft" {{ old('status', $collection->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Banner Image <span class="text-muted fw-normal">(optional)</span></label>
                            @if($collection->banner)
                            <div class="mb-2">
                                <img src="{{ Storage::disk('public')->url($collection->banner) }}" alt="Current Banner" class="img-fluid rounded-2" style="max-height:120px;object-fit:cover;width:100%;">
                                <div class="form-text text-muted mt-1"><i class="bi bi-info-circle me-1"></i>Upload a new image to replace the current banner.</div>
                            </div>
                            @endif
                            <input type="file" name="banner" id="bannerInput" class="form-control @error('banner') is-invalid @enderror" accept="image/*">
                            @error('banner')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="mt-2 d-none" id="bannerPreviewWrap">
                                <img id="bannerPreview" src="" alt="New Banner Preview" class="img-fluid rounded-2" style="max-height:120px;object-fit:cover;width:100%;">
                            </div>
                            <div class="form-text">Recommended: 1200×400px. Max 4MB.</div>
                        </div>
                    </div>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i> Save Changes
                    </button>
                    <a href="{{ route('collections.show', $collection) }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </div>

            <div class="col-lg-8 order-lg-1">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <span>Select Products</span>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="text" id="productSearch" class="form-control form-control-sm" placeholder="Search..." style="width:160px;">
                            <span class="badge bg-primary" id="selectedCount">0 selected</span>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($products->isEmpty())
                            <div class="text-center py-4 text-muted">
                                No published products found.
                            </div>
                        @else
                        <div class="row g-2" id="productsGrid">
                            @foreach($products as $product)
                            <div class="col-md-6 product-item" data-name="{{ strtolower($product->name) }}">
                                <label class="product-card-check w-100">
                                    <input type="checkbox" name="product_ids[]" value="{{ $product->id }}"
                                           class="product-check visually-hidden"
                                           {{ in_array($product->id, old('product_ids', $selectedIds)) ? 'checked' : '' }}>
                                    <div class="product-card-inner d-flex align-items-center gap-2">
                                        @if($product->primaryImage)
                                            <img src="{{ $product->primaryImage->url }}" class="product-img" alt="">
                                        @else
                                            <div class="product-img d-flex align-items-center justify-content-center bg-light">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        @endif
                                        <div class="flex-fill min-w-0">
                                            <div class="fw-semibold text-truncate" style="font-size:.875rem;">{{ $product->name }}</div>
                                            <div class="text-success fw-bold" style="font-size:.8rem;">₹{{ number_format($product->price, 0) }}</div>
                                        </div>
                                        <i class="bi bi-check-circle-fill text-primary check-icon" style="{{ in_array($product->id, old('product_ids', $selectedIds)) ? '' : 'display:none;' }}"></i>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const checks = document.querySelectorAll('.product-check');
    const countBadge = document.getElementById('selectedCount');

    function updateCount() {
        const n = document.querySelectorAll('.product-check:checked').length;
        countBadge.textContent = n + ' selected';
    }

    checks.forEach(cb => {
        const icon = cb.closest('label').querySelector('.check-icon');
        cb.addEventListener('change', () => {
            if (icon) icon.style.display = cb.checked ? '' : 'none';
            updateCount();
        });
    });

    updateCount();

    document.getElementById('productSearch').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('.product-item').forEach(item => {
            item.style.display = item.dataset.name.includes(q) ? '' : 'none';
        });
    });

    // Banner preview
    const bannerInput = document.getElementById('bannerInput');
    if (bannerInput) {
        bannerInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('bannerPreview').src = e.target.result;
                document.getElementById('bannerPreviewWrap').classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
@endpush
