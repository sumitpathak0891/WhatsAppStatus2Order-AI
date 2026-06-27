@php use Illuminate\Support\Facades\Storage; use Illuminate\Support\Str; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $collection->name }}</title>
    <meta name="description" content="{{ $collection->description ?? 'Browse our exclusive collection and order directly.' }}">
    <meta property="og:title" content="{{ $collection->name }}">
    <meta property="og:description" content="{{ $collection->description ?? 'Order directly from WhatsApp Status' }}">
    @if($collection->banner)
    <meta property="og:image" content="{{ Storage::disk('public')->url($collection->banner) }}">
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f4f4f8; }

        /* ── Hero ── */
        .collection-hero {
            position: relative;
            min-height: 200px;
            display: flex;
            align-items: flex-end;
            overflow: hidden;
        }
        .collection-hero .hero-bg {
            position: absolute; inset: 0;
            width: 100%; height: 100%; object-fit: cover;
        }
        .collection-hero .hero-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(to bottom, rgba(30,27,75,.45) 0%, rgba(30,27,75,.8) 100%);
        }
        .collection-hero.no-banner .hero-overlay {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 60%, #a855f7 100%);
            position: absolute; inset: 0;
        }
        .collection-hero .hero-content {
            position: relative; z-index: 2;
            width: 100%; padding: 2rem 1.25rem 2rem;
            color: #fff;
        }
        .hero-title { font-size: clamp(1.4rem, 5vw, 2.2rem); font-weight: 800; margin-bottom: .4rem; }
        .hero-desc { opacity: .9; font-size: .9rem; line-height: 1.5; max-width: 520px; }
        .hero-badges { display: flex; flex-wrap: wrap; gap: .4rem; margin-top: .9rem; }
        .hero-badge {
            background: rgba(255,255,255,.18);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 20px;
            padding: .28rem .75rem;
            font-size: .74rem; font-weight: 600; color: #fff;
            display: inline-flex; align-items: center; gap: .3rem;
        }

        /* ── Product cards ── */
        .product-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,.07);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        /* ── Main image ── */
        .main-img-wrap {
            position: relative;
            background: #f3f4f6;
            overflow: hidden;
        }
        .main-img-wrap img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            display: block;
            transition: opacity .2s;
        }
        @media (max-width: 576px) {
            .main-img-wrap img { height: 220px; }
        }
        .img-placeholder {
            width: 100%; height: 260px;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        }

        /* ── Thumbnail strip ── */
        .thumb-strip {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding: 8px 10px 10px;
            background: #fff;
            border-top: 1px solid #f3f4f6;
        }
        .thumb-strip .thumb {
            width: calc(25% - 5px);
            aspect-ratio: 1;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid transparent;
            cursor: pointer;
            transition: border-color .15s, transform .12s;
        }
        .thumb-strip .thumb:hover { transform: scale(1.04); }
        .thumb-strip .thumb.active { border-color: #6366f1; box-shadow: 0 0 0 1px #6366f1; }

        /* ── Badges on image ── */
        .badge-discount {
            position: absolute; top: 10px; left: 10px;
            background: #ef4444; color: #fff;
            font-size: .7rem; font-weight: 700;
            padding: .22rem .55rem; border-radius: 20px;
        }
        .badge-stock {
            position: absolute; top: 10px; right: 10px;
            font-size: .7rem; font-weight: 700;
            padding: .22rem .55rem; border-radius: 20px;
        }
        .img-counter {
            position: absolute; bottom: 10px; right: 10px;
            background: rgba(0,0,0,.55);
            color: #fff; font-size: .68rem; font-weight: 600;
            padding: .2rem .5rem; border-radius: 10px;
            display: flex; align-items: center; gap: 3px;
        }

        /* ── Card body ── */
        .product-card .card-body {
            padding: .85rem 1rem 1rem;
            flex: 1; display: flex; flex-direction: column;
        }
        .product-name {
            font-size: .9rem; font-weight: 700; line-height: 1.35; color: #111827;
            margin-bottom: .3rem;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .price-row { display: flex; align-items: baseline; gap: .45rem; margin-bottom: .45rem; }
        .price-now { font-size: 1.1rem; font-weight: 800; color: #16a34a; }
        .price-was { font-size: .8rem; color: #9ca3af; text-decoration: line-through; }
        .save-text { font-size: .72rem; color: #ef4444; font-weight: 600; }

        /* ── Variant pills ── */
        .variant-section { margin-bottom: .4rem; }
        .variant-label { font-size: .68rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: .05em; }
        .variant-pills { display: flex; flex-wrap: wrap; gap: .25rem; margin-top: .2rem; }
        .variant-pill {
            font-size: .7rem; background: #f3f4f6; color: #374151;
            border: 1px solid #e5e7eb; border-radius: 6px;
            padding: .12rem .4rem; font-weight: 500;
        }

        /* ── Order Now button ── */
        .btn-order {
            margin-top: auto;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none; color: #fff; font-weight: 700;
            border-radius: 10px; padding: .65rem 1rem;
            font-size: .9rem; width: 100%;
            transition: all .18s;
            display: flex; align-items: center; justify-content: center; gap: .4rem;
            text-decoration: none;
        }
        .btn-order:hover { background: linear-gradient(135deg, #4f46e5, #7c3aed); color: #fff; transform: translateY(-1px); }
        .btn-order.out-of-stock { background: #e5e7eb; color: #9ca3af; cursor: not-allowed; }

        /* ── Section header ── */
        .section-header {
            padding: 1.25rem 0 .75rem;
            display: flex; align-items: center; justify-content: space-between;
        }
        .section-header h2 { font-size: 1.05rem; font-weight: 700; color: #111827; margin: 0; }
        .products-count { font-size: .8rem; color: #6b7280; }

        /* ── Footer ── */
        .site-footer { text-align: center; padding: 2rem 1rem; color: #9ca3af; font-size: .76rem; }
        .site-footer a { color: #6366f1; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

{{-- Hero --}}
<div class="collection-hero {{ $collection->banner ? '' : 'no-banner' }}">
    @if($collection->banner)
    <img src="{{ Storage::disk('public')->url($collection->banner) }}" class="hero-bg" alt="">
    @endif
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="container">
            <div class="hero-title">{{ $collection->name }}</div>
            @if($collection->description)
            <div class="hero-desc">{{ $collection->description }}</div>
            @endif
            <div class="hero-badges">
                <span class="hero-badge"><i class="bi bi-box-seam"></i> {{ $collection->products->count() }} Products</span>
                <span class="hero-badge"><i class="bi bi-truck"></i> Fast Delivery</span>
                <span class="hero-badge"><i class="bi bi-shield-check"></i> Secure Order</span>
                <span class="hero-badge"><i class="bi bi-whatsapp"></i> WhatsApp Confirmed</span>
            </div>
        </div>
    </div>
</div>

<div class="container pb-5">

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mt-3">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($collection->products->isEmpty())
    <div class="text-center py-5 mt-4">
        <i class="bi bi-box-seam fs-1 text-muted d-block mb-3"></i>
        <h5 class="text-muted">No products available yet</h5>
        <p class="text-muted small">Check back soon.</p>
    </div>
    @else

    <div class="section-header">
        <h2><i class="bi bi-grid-3x3-gap-fill me-2 text-primary"></i>Available Products</h2>
        <span class="products-count">{{ $collection->products->count() }} item{{ $collection->products->count() !== 1 ? 's' : '' }}</span>
    </div>

    <div class="row g-3 g-md-4">
        @foreach($collection->products as $product)
        @php
            $images      = $product->images->sortBy('sort_order');
            $primaryImg  = $product->primaryImage ?? $images->first();
            $allImages   = $images->values();
            $hasMultiple = $allImages->count() > 1;
            $hasDiscount = $product->original_price && $product->original_price > $product->price;
            $discountPct = $hasDiscount ? round((($product->original_price - $product->price) / $product->original_price) * 100) : 0;
            $inStock     = !isset($product->stock) || $product->stock === null || $product->stock > 0;
            $colors      = $product->color ? array_map('trim', explode(',', $product->color)) : [];
            $sizes       = $product->size  ? array_map('trim', explode(',', $product->size))  : [];
            $pid         = $product->id;
        @endphp
        <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">

                {{-- Main image --}}
                <div class="main-img-wrap">
                    @if($allImages->count() > 0)
                        <img src="{{ $allImages->first()->url }}"
                             alt="{{ $product->name }}"
                             id="main-img-{{ $pid }}"
                             loading="lazy">
                    @else
                        <div class="img-placeholder">
                            <i class="bi bi-image fs-1 text-muted"></i>
                        </div>
                    @endif

                    @if($hasDiscount && $discountPct > 0)
                    <span class="badge-discount">{{ $discountPct }}% OFF</span>
                    @endif

                    <span class="badge-stock {{ $inStock ? 'bg-success text-white' : 'bg-danger text-white' }}">
                        {{ $inStock ? 'In Stock' : 'Out of Stock' }}
                    </span>

                    @if($hasMultiple)
                    <div class="img-counter">
                        <i class="bi bi-images" style="font-size:.6rem;"></i>
                        <span id="img-counter-{{ $pid }}">1</span>/{{ $allImages->count() }}
                    </div>
                    @endif
                </div>

                {{-- Thumbnail strip (only if multiple images) --}}
                @if($hasMultiple)
                <div class="thumb-strip" id="thumbs-{{ $pid }}">
                    @foreach($allImages as $idx => $img)
                    <img src="{{ $img->thumbnail_url }}"
                         class="thumb {{ $idx === 0 ? 'active' : '' }}"
                         data-full="{{ $img->url }}"
                         data-pid="{{ $pid }}"
                         data-idx="{{ $idx + 1 }}"
                         onclick="switchImage(this)"
                         alt="Photo {{ $idx + 1 }}">
                    @endforeach
                </div>
                @endif

                {{-- Card body --}}
                <div class="card-body">
                    <div class="product-name">{{ $product->name }}</div>

                    <div class="price-row">
                        <span class="price-now">₹{{ number_format($product->price, 0) }}</span>
                        @if($hasDiscount)
                        <span class="price-was">₹{{ number_format($product->original_price, 0) }}</span>
                        @endif
                    </div>
                    @if($hasDiscount)
                    <div class="save-text mb-2">Save ₹{{ number_format($product->original_price - $product->price, 0) }}</div>
                    @endif

                    @if(!empty($colors))
                    <div class="variant-section">
                        <div class="variant-label">Colors</div>
                        <div class="variant-pills">
                            @foreach($colors as $c)
                            <span class="variant-pill">{{ $c }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if(!empty($sizes))
                    <div class="variant-section">
                        <div class="variant-label">Sizes</div>
                        <div class="variant-pills">
                            @foreach($sizes as $s)
                            <span class="variant-pill">{{ $s }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <a href="{{ route('collection.checkout', ['slug' => $collection->slug, 'product_id' => $product->id]) }}"
                       class="btn-order mt-3 {{ !$inStock ? 'out-of-stock' : '' }}"
                       @if(!$inStock) onclick="return false;" aria-disabled="true" @endif>
                        <i class="bi bi-bag-check-fill"></i>
                        {{ $inStock ? 'Order Now' : 'Out of Stock' }}
                    </a>
                </div>

            </div>
        </div>
        @endforeach
    </div>

    @endif
</div>

<footer class="site-footer">
    <p class="mb-1"><i class="bi bi-whatsapp text-success me-1"></i>Powered by <a href="#">WS2Order AI</a> — WhatsApp Status to Orders</p>
    <p class="mb-0" style="font-size:.7rem;">Secure ordering. WhatsApp confirmation sent after every order.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function switchImage(thumb) {
    const pid     = thumb.dataset.pid;
    const fullSrc = thumb.dataset.full;
    const idx     = thumb.dataset.idx;

    // Update main image
    const mainImg = document.getElementById('main-img-' + pid);
    if (mainImg) {
        mainImg.style.opacity = '0.6';
        mainImg.src = fullSrc;
        mainImg.onload = function () { mainImg.style.opacity = '1'; };
    }

    // Update counter
    const counter = document.getElementById('img-counter-' + pid);
    if (counter) counter.textContent = idx;

    // Update active thumb
    const strip = document.getElementById('thumbs-' + pid);
    if (strip) {
        strip.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
        thumb.classList.add('active');
    }
}
</script>
</body>
</html>
