@extends('layouts.admin')

@section('title', 'Collections')
@section('page-title', 'Product Collections')

@section('content')
<div class="content-area">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Collections</h4>
            <p class="text-muted mb-0">Curate product lists and share as WhatsApp Status links</p>
        </div>
        <a href="{{ route('collections.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> New Collection
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($collections->isEmpty())
        <div class="card text-center py-5">
            <div class="card-body">
                <div style="width:80px;height:80px;background:#f3f4f6;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;">
                    <i class="bi bi-collection fs-1 text-muted"></i>
                </div>
                <h5 class="fw-semibold mb-2">No collections yet</h5>
                <p class="text-muted mb-4">Create your first collection to start converting WhatsApp Status viewers into orders.</p>
                <a href="{{ route('collections.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Create Collection
                </a>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($collections as $collection)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:40px;height:40px;background:var(--primary);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                                    <i class="bi bi-collection-fill text-white"></i>
                                </div>
                                <div>
                                    <h6 class="fw-semibold mb-0">{{ $collection->name }}</h6>
                                    <small class="text-muted">{{ $collection->products_count }} products</small>
                                </div>
                            </div>
                            {!! $collection->status_badge !!}
                        </div>

                        @if($collection->description)
                        <p class="text-muted small mb-3" style="line-height:1.4;">
                            {{ Str::limit($collection->description, 80) }}
                        </p>
                        @endif

                        <div class="row g-2 text-center mb-3">
                            <div class="col-6">
                                <div class="bg-light rounded p-2">
                                    <div class="fw-bold text-primary">{{ number_format($collection->views) }}</div>
                                    <div class="text-muted" style="font-size:.7rem;">Views</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light rounded p-2">
                                    <div class="fw-bold text-success">{{ number_format($collection->shares) }}</div>
                                    <div class="text-muted" style="font-size:.7rem;">Orders</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('collections.show', $collection) }}" class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="bi bi-eye me-1"></i> View
                            </a>
                            <a href="{{ $collection->public_url }}" target="_blank" class="btn btn-sm btn-outline-success flex-fill">
                                <i class="bi bi-link-45deg me-1"></i> Public
                            </a>
                            <a href="{{ route('collections.edit', $collection) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 pt-0">
                        <small class="text-muted d-flex align-items-center gap-1">
                            <i class="bi bi-calendar3"></i>
                            Created {{ $collection->created_at->diffForHumans() }}
                        </small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $collections->links() }}
        </div>
    @endif

</div>
@endsection
