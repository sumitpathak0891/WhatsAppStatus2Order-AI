@extends('layouts.admin')
@section('title', 'Products')
@section('page-title', 'Products')

@push('styles')
<style>
    .product-thumb {
        width: 48px; height: 48px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
    }
    .product-thumb-placeholder {
        width: 48px; height: 48px;
        border-radius: 8px;
        background: #f3f4f6;
        display: flex; align-items: center; justify-content: center;
        color: #9ca3af; font-size: 1.25rem;
        border: 1px solid #e5e7eb;
    }
    .product-name-link {
        font-weight: 600;
        color: #111827;
        text-decoration: none;
        font-size: .875rem;
    }
    .product-name-link:hover { color: var(--primary); }
    .product-category { font-size: .75rem; color: #6b7280; }
    .filter-bar { background: #fff; border-radius: 12px; padding: 1rem 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,.07); margin-bottom: 1.5rem; }
    .btn-wa { background: #25D366; color: #fff; border: none; }
    .btn-wa:hover { background: #1da851; color: #fff; }
    .analytics-mini { font-size: .72rem; color: #6b7280; line-height: 1.6; }
    .analytics-mini span { display: inline-flex; align-items: center; gap: 2px; margin-right: 4px; }
</style>
@endpush

@section('content')

{{-- Page Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="mb-0 fw-700">Product Catalog</h4>
        <p class="text-muted mb-0" style="font-size:.85rem;">Manage your WhatsApp status products</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Product
    </a>
</div>

{{-- Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#ede9fe;"><i class="bi bi-box-seam-fill" style="color:#6366f1;"></i></div>
                <div>
                    <div class="stat-label">Total</div>
                    <div class="stat-value" style="font-size:1.5rem;">{{ $stats['total'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#dcfce7;"><i class="bi bi-check-circle-fill" style="color:#16a34a;"></i></div>
                <div>
                    <div class="stat-label">Active</div>
                    <div class="stat-value" style="font-size:1.5rem;">{{ $stats['active'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#f1f5f9;"><i class="bi bi-pencil-square" style="color:#64748b;"></i></div>
                <div>
                    <div class="stat-label">Draft</div>
                    <div class="stat-value" style="font-size:1.5rem;">{{ $stats['draft'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#fef9c3;"><i class="bi bi-eye-fill" style="color:#ca8a04;"></i></div>
                <div>
                    <div class="stat-label">Total Views</div>
                    <div class="stat-value" style="font-size:1.5rem;">{{ number_format($stats['total_views']) }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter Bar --}}
<div class="filter-bar">
    <form method="GET" action="{{ route('products.index') }}" class="row g-2 align-items-end">
        <div class="col-12 col-md-4">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0" placeholder="Search name, SKU, brand…">
            </div>
        </div>
        <div class="col-6 col-md-3">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                @foreach(['active' => 'Active', 'draft' => 'Draft', 'inactive' => 'Inactive', 'out_of_stock' => 'Out of Stock'] as $val => $label)
                    <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-3">
            <select name="category" class="form-select form-select-sm">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-fill">Filter</button>
            @if(request()->hasAny(['search','status','category']))
                <a href="{{ route('products.index') }}" class="btn btn-light btn-sm"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>
</div>

{{-- Products Table --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-table me-2 text-muted"></i>Products
            <span class="badge bg-light text-dark ms-1">{{ $products->total() }}</span>
        </span>
        <span class="text-muted" style="font-size:.78rem;">
            Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ $products->total() }}
        </span>
    </div>

    @if($products->isEmpty())
        <div class="card-body text-center py-5">
            <i class="bi bi-box-seam" style="font-size:3rem;color:#d1d5db;"></i>
            <h6 class="mt-3 text-muted">No products yet</h6>
            <p class="text-muted small">Add your first product to get started.</p>
            <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Add Product</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="60"></th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Analytics</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>
                            @if($product->primaryImage)
                                <img src="{{ $product->primaryImage->thumbnail_url }}" alt="{{ $product->name }}" class="product-thumb">
                            @else
                                <div class="product-thumb-placeholder"><i class="bi bi-image"></i></div>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('products.edit', $product) }}" class="product-name-link">{{ $product->name }}</a>
                            @if($product->category)
                                <div class="product-category">{{ $product->category }}</div>
                            @endif
                            @if($product->sku)
                                <div class="product-category">SKU: {{ $product->sku }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="fw-600">₹{{ number_format($product->price, 0) }}</span>
                            @if($product->compare_price && $product->compare_price > $product->price)
                                <div class="text-muted text-decoration-line-through" style="font-size:.72rem;">₹{{ number_format($product->compare_price, 0) }}</div>
                            @endif
                        </td>
                        <td>{!! $product->stock_badge !!}</td>
                        <td>{!! $product->status_badge !!}</td>
                        <td>
                            <div class="analytics-mini">
                                <span title="Views"><i class="bi bi-eye"></i>{{ number_format($product->views) }}</span>
                                <span title="Shares"><i class="bi bi-share" style="color:#25D366;"></i>{{ number_format($product->share_count) }}</span>
                                <span title="WhatsApp Orders"><i class="bi bi-whatsapp" style="color:#25D366;"></i>{{ number_format($product->whatsapp_click_count) }}</span>
                                @if($product->views > 0 && $product->whatsapp_click_count > 0)
                                    <span title="Conversion" class="text-success">{{ round($product->whatsapp_click_count / $product->views * 100) }}%</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-light" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($product->status === 'active')
                                    <a href="{{ $product->public_url }}" target="_blank" class="btn btn-sm btn-light" title="Preview Public Page">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif
                                <a href="{{ route('products.share', $product) }}"
                                   class="btn btn-sm btn-wa" title="Share to WhatsApp Status">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                                <form id="del-{{ $product->id }}" method="POST" action="{{ route('products.destroy', $product) }}">
                                    @csrf @method('DELETE')
                                </form>
                                <button type="button"
                                        onclick="confirmDelete('del-{{ $product->id }}','Delete product?','This cannot be undone.')"
                                        class="btn btn-sm btn-light text-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
        <div class="card-footer bg-transparent border-0 pt-0 pb-3">
            {{ $products->links() }}
        </div>
        @endif
    @endif
</div>

@endsection
