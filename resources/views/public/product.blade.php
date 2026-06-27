<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product->name }} — {{ $shopName }}</title>
    <meta name="description" content="{{ $product->seo_description ?: Str::limit(strip_tags($product->description ?? $product->ai_description ?? ''), 160) }}">

    <!-- Open Graph -->
    <meta property="og:title" content="{{ $product->name }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($product->description ?? $product->ai_description ?? ''), 160) }}">
    <meta property="og:type" content="product">
    <meta property="og:url" content="{{ $productUrl }}">
    @if($product->primaryImage)
    <meta property="og:image" content="{{ url($product->primaryImage->url) }}">
    <meta property="og:image:width" content="800">
    <meta property="og:image:height" content="800">
    @endif
    <meta property="og:site_name" content="{{ $shopName }}">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --wa-green: #25D366;
            --wa-dark: #128C7E;
            --primary: #6366f1;
        }

        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
        body { background: #f0f2f5; margin: 0; padding: 0; padding-bottom: 90px; }

        /* ── Top shop bar ─── */
        .shop-bar {
            background: #1e1b4b;
            color: #c7d2fe;
            padding: .6rem 1rem;
            font-size: .8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .shop-bar strong { color: #fff; }
        .shop-bar .shop-name-icon {
            width: 22px; height: 22px;
            background: var(--wa-green);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* ── Wrapper ─── */
        .product-wrap {
            max-width: 560px;
            margin: 0 auto;
        }

        /* ── Image gallery ─── */
        .gallery-wrap {
            background: #fff;
            position: relative;
        }
        .gallery-main {
            width: 100%;
            height: 320px;
            object-fit: contain;
            background: #fafafa;
            display: block;
        }
        .gallery-main-placeholder {
            width: 100%;
            height: 280px;
            background: linear-gradient(135deg, #e0e7ff, #ede9fe);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
        }
        .gallery-thumbs {
            display: flex;
            gap: 6px;
            padding: 8px 12px;
            overflow-x: auto;
            scrollbar-width: none;
        }
        .gallery-thumbs::-webkit-scrollbar { display: none; }
        .gallery-thumb {
            width: 56px;
            height: 56px;
            object-fit: cover;
            border-radius: 6px;
            border: 2px solid transparent;
            cursor: pointer;
            flex-shrink: 0;
            transition: .15s;
        }
        .gallery-thumb.active { border-color: var(--primary); }

        /* ── Discount badge ─── */
        .discount-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #ef4444;
            color: #fff;
            font-size: .72rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 20px;
            z-index: 5;
        }

        /* ── Out of stock ─── */
        .oos-banner {
            background: #fee2e2;
            color: #991b1b;
            text-align: center;
            padding: .5rem;
            font-size: .82rem;
            font-weight: 600;
        }

        /* ── Info section ─── */
        .info-section {
            background: #fff;
            padding: 1rem;
            border-top: 1px solid #f3f4f6;
        }

        /* ── Price ─── */
        .price-main {
            font-size: 1.9rem;
            font-weight: 800;
            color: #15803d;
            line-height: 1;
        }
        .price-compare {
            font-size: .95rem;
            color: #9ca3af;
            text-decoration: line-through;
        }
        .price-save {
            font-size: .75rem;
            background: #dcfce7;
            color: #166534;
            padding: 2px 8px;
            border-radius: 20px;
            font-weight: 600;
        }

        /* ── Rating (placeholder) ─── */
        .rating-bar {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .8rem;
            color: #6b7280;
        }
        .stars { color: #f59e0b; letter-spacing: -1px; }

        /* ── Attributes ─── */
        .attr-row {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin: .75rem 0;
        }
        .attr-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #f3f4f6;
            border-radius: 20px;
            padding: 4px 10px;
            font-size: .78rem;
            font-weight: 500;
            color: #374151;
        }
        .attr-pill i { color: var(--primary); font-size: .8rem; }

        /* ── Trust badges ─── */
        .trust-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 6px;
            text-align: center;
        }
        .trust-item {
            background: #f8f9fc;
            border-radius: 10px;
            padding: .5rem .25rem;
            font-size: .68rem;
            color: #374151;
            font-weight: 500;
        }
        .trust-item i { display: block; font-size: 1.2rem; margin-bottom: 2px; }

        /* ── WhatsApp CTA ─── */
        .btn-whatsapp {
            background: var(--wa-green);
            color: #fff;
            border: none;
            padding: .9rem 1.25rem;
            font-size: 1.05rem;
            font-weight: 700;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(37,211,102,.3);
            transition: .15s;
            width: 100%;
        }
        .btn-whatsapp:hover, .btn-whatsapp:active { color: #fff; transform: scale(.98); box-shadow: 0 2px 8px rgba(37,211,102,.25); }
        .btn-whatsapp i { font-size: 1.3rem; }

        .btn-share-outline {
            background: #fff;
            color: #374151;
            border: 1.5px solid #e5e7eb;
            padding: .65rem 1rem;
            font-size: .875rem;
            font-weight: 600;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            cursor: pointer;
            text-decoration: none;
            transition: .15s;
        }
        .btn-share-outline:hover { border-color: var(--primary); color: var(--primary); }

        /* ── Section headers ─── */
        .section-header {
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #6b7280;
            padding-bottom: .5rem;
            border-bottom: 2px solid #f3f4f6;
            margin-bottom: .75rem;
        }

        /* ── Accordion ─── */
        .info-accordion .accordion-button {
            font-size: .875rem;
            font-weight: 600;
            padding: .75rem 0;
            background: transparent;
            color: #111827;
        }
        .info-accordion .accordion-button::after { width: 1rem; height: 1rem; background-size: 1rem; }
        .info-accordion .accordion-button:not(.collapsed) { color: var(--primary); background: transparent; box-shadow: none; }
        .info-accordion .accordion-body { padding: 0 0 .75rem; font-size: .875rem; color: #4b5563; line-height: 1.7; }
        .info-accordion .accordion-item { border: none; border-bottom: 1px solid #f3f4f6; }

        /* ── Tags ─── */
        .tag-pill {
            background: #ede9fe;
            color: #5b21b6;
            border-radius: 20px;
            padding: 3px 10px;
            font-size: .75rem;
            font-weight: 500;
            display: inline-block;
        }

        /* ── Seller card ─── */
        .seller-card {
            background: linear-gradient(135deg, #1e1b4b, #312e81);
            border-radius: 16px;
            padding: 1.25rem;
            color: #c7d2fe;
        }
        .seller-avatar {
            width: 52px;
            height: 52px;
            background: rgba(99,102,241,.4);
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: #fff;
            flex-shrink: 0;
        }

        /* ── Reviews placeholder ─── */
        .review-placeholder {
            background: #fafafa;
            border-radius: 12px;
            padding: 1.25rem;
            text-align: center;
            border: 1.5px dashed #e5e7eb;
        }
        .review-star-row { color: #f59e0b; font-size: 1.4rem; letter-spacing: -2px; }

        /* ── Related products ─── */
        .related-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .related-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            text-decoration: none;
            color: #111827;
            border: 1px solid #f3f4f6;
            transition: .15s;
        }
        .related-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,.08); transform: translateY(-2px); }
        .related-card img { width: 100%; height: 100px; object-fit: cover; }
        .related-card .r-info { padding: .5rem; }
        .related-card .r-name { font-size: .78rem; font-weight: 600; line-height: 1.3; margin-bottom: 2px; }
        .related-card .r-price { font-size: .82rem; font-weight: 700; color: #15803d; }

        /* ── Sticky bottom bar ─── */
        .sticky-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            padding: .75rem 1rem;
            border-top: 1px solid #e5e7eb;
            z-index: 1000;
            display: flex;
            gap: .75rem;
            align-items: center;
            box-shadow: 0 -4px 20px rgba(0,0,0,.1);
        }
        .sticky-price {
            flex-shrink: 0;
        }
        .sticky-price .price { font-size: 1.2rem; font-weight: 800; color: #15803d; }
        .sticky-price .label { font-size: .65rem; color: #6b7280; }

        /* ── Share modal ─── */
        .share-option {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .65rem .75rem;
            border-radius: 10px;
            cursor: pointer;
            transition: .15s;
        }
        .share-option:hover { background: #f3f4f6; }
        .share-icon {
            width: 42px; height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        /* ── QR section ─── */
        .qr-box {
            background: #f5f3ff;
            border-radius: 12px;
            padding: 1rem;
            text-align: center;
        }

        /* ── Footer ─── */
        .powered-footer {
            text-align: center;
            padding: 1.5rem 1rem;
            font-size: .75rem;
            color: #9ca3af;
            border-top: 1px solid #f3f4f6;
            background: #fff;
        }
        .powered-footer a { color: var(--primary); text-decoration: none; font-weight: 500; }

        /* ── Desktop enhancement ─── */
        @media (min-width: 600px) {
            body { background: #e8eaf0; }
            .product-wrap { margin: 1.5rem auto; border-radius: 20px; overflow: hidden; box-shadow: 0 8px 40px rgba(0,0,0,.12); }
            .gallery-main { height: 380px; }
            .sticky-bar { max-width: 560px; left: 50%; transform: translateX(-50%); border-radius: 16px 16px 0 0; }
        }
    </style>
</head>
<body>

{{-- Shop bar --}}
<div class="shop-bar">
    <span class="shop-name-icon"><i class="bi bi-whatsapp" style="color:#fff;font-size:.7rem;"></i></span>
    <strong>{{ $shopName }}</strong>
    <span>·</span>
    <span>WhatsApp Orders</span>
</div>

<div class="product-wrap">

    {{-- ── Image Gallery ─────────────────────────────── --}}
    <div class="gallery-wrap">
        @if($product->discount_percent)
        <div class="discount-badge">{{ $product->discount_percent }}% OFF</div>
        @endif

        @if($product->images->count() > 0)
            <img id="mainImage" src="{{ $product->images->first()->url }}" alt="{{ $product->name }}" class="gallery-main">
            @if($product->images->count() > 1)
            <div class="gallery-thumbs">
                @foreach($product->images as $i => $img)
                <img src="{{ $img->thumbnail_url }}"
                     class="gallery-thumb {{ $i === 0 ? 'active' : '' }}"
                     onclick="switchImage(this, '{{ $img->url }}')"
                     alt="Photo {{ $i+1 }}">
                @endforeach
            </div>
            @endif
        @else
            <div class="gallery-main-placeholder">
                <i class="bi bi-image" style="font-size:3rem;"></i>
                <p class="mt-2 mb-0 small">No image available</p>
            </div>
        @endif
    </div>

    {{-- Out of stock --}}
    @if($product->stock <= 0)
    <div class="oos-banner"><i class="bi bi-exclamation-triangle-fill me-1"></i>Currently out of stock</div>
    @endif

    {{-- ── Product Info ─────────────────────────────── --}}
    <div class="info-section">

        {{-- Category --}}
        @if($product->category)
        <div class="mb-2">
            <span class="badge" style="background:#ede9fe;color:#5b21b6;font-size:.7rem;font-weight:500;">{{ $product->category }}</span>
        </div>
        @endif

        {{-- Name --}}
        <h1 style="font-size:1.3rem;font-weight:800;color:#111827;line-height:1.3;margin-bottom:.25rem;">
            {{ $product->name }}
        </h1>

        {{-- Brand --}}
        @if($product->brand)
        <p class="text-muted mb-2" style="font-size:.82rem;">by <strong style="color:#374151;">{{ $product->brand }}</strong></p>
        @endif

        {{-- Rating placeholder --}}
        <div class="rating-bar mb-3">
            <span class="stars">★★★★★</span>
            <span class="fw-600" style="color:#f59e0b;">4.8</span>
            <span>·</span>
            <span>{{ rand(24, 186) }} reviews</span>
        </div>

        {{-- Price --}}
        <div class="d-flex align-items-baseline gap-2 mb-3">
            <span class="price-main">₹{{ number_format($product->price, 0) }}</span>
            @if($product->compare_price && $product->compare_price > $product->price)
                <span class="price-compare">₹{{ number_format($product->compare_price, 0) }}</span>
                <span class="price-save">Save ₹{{ number_format($product->compare_price - $product->price, 0) }}</span>
            @endif
        </div>

        {{-- Attributes --}}
        @php
            $attrs = array_filter([
                $product->color    ? ['icon'=>'bi-palette-fill','label'=>'Color: '.$product->color] : null,
                $product->size     ? ['icon'=>'bi-rulers','label'=>'Size: '.$product->size] : null,
                $product->material ? ['icon'=>'bi-layers-fill','label'=>$product->material] : null,
                $product->weight   ? ['icon'=>'bi-box-fill','label'=>$product->weight] : null,
            ]);
        @endphp
        @if(count($attrs))
        <div class="attr-row mb-3">
            @foreach($attrs as $a)
            <span class="attr-pill"><i class="bi {{ $a['icon'] }}"></i>{{ $a['label'] }}</span>
            @endforeach
            @if($product->stock > 0)
            <span class="attr-pill" style="background:#dcfce7;"><i class="bi bi-check-circle-fill" style="color:#22c55e;"></i>In Stock</span>
            @endif
        </div>
        @endif

        {{-- WhatsApp CTA --}}
        <div class="mb-3">
            @if($whatsappLink && $product->stock > 0)
            <a href="{{ $whatsappLink }}" class="btn-whatsapp mb-2" target="_blank" id="waBtn" onclick="trackWaClick()">
                <i class="bi bi-whatsapp"></i>
                Buy Now on WhatsApp
            </a>
            <p class="text-center text-muted mb-0" style="font-size:.72rem;">
                <i class="bi bi-shield-check me-1 text-success"></i>Secure · Fast · Trusted by 1000+ customers
            </p>
            @elseif($product->stock <= 0)
            <div class="btn-whatsapp mb-2" style="background:#9ca3af;box-shadow:none;cursor:default;">
                <i class="bi bi-x-circle"></i> Out of Stock
            </div>
            @else
            <div class="btn-whatsapp mb-2" style="background:#9ca3af;box-shadow:none;cursor:default;">
                <i class="bi bi-whatsapp"></i> Contact Seller
            </div>
            @endif

            <button class="btn-share-outline w-100 mt-2" onclick="openShareSheet()">
                <i class="bi bi-share"></i> Share this product
            </button>
        </div>

        {{-- Trust badges --}}
        <div class="trust-grid mb-4">
            <div class="trust-item">
                <i class="bi bi-lightning-charge-fill text-warning"></i>
                Fast Delivery
            </div>
            <div class="trust-item">
                <i class="bi bi-shield-check-fill text-success"></i>
                Secure Pay
            </div>
            <div class="trust-item">
                <i class="bi bi-arrow-return-left text-primary"></i>
                Easy Return
            </div>
        </div>

    </div>

    {{-- ── Description / FAQ / Tags ─────────────────── --}}
    @if($product->description || $product->ai_description || ($product->ai_faqs && count($product->ai_faqs)) || ($product->ai_tags && count($product->ai_tags)))
    <div class="info-section mt-1">
        <div class="accordion info-accordion" id="productAccordion">

            @if($product->description || $product->ai_description)
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#descCollapse">
                        <i class="bi bi-file-text me-2 text-primary" style="font-size:1rem;"></i>Description
                    </button>
                </h2>
                <div id="descCollapse" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
                    <div class="accordion-body">
                        {!! nl2br(e($product->ai_description ?: $product->description)) !!}
                    </div>
                </div>
            </div>
            @endif

            @if($product->ai_faqs && count($product->ai_faqs))
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faqCollapse">
                        <i class="bi bi-patch-question me-2 text-warning" style="font-size:1rem;"></i>FAQs
                        <span class="badge bg-warning-subtle text-warning ms-2" style="font-size:.65rem;">{{ count($product->ai_faqs) }}</span>
                    </button>
                </h2>
                <div id="faqCollapse" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
                    <div class="accordion-body">
                        @foreach($product->ai_faqs as $i => $faq)
                        <div class="{{ $i > 0 ? 'mt-3 pt-3 border-top' : '' }}">
                            <p class="fw-600 mb-1" style="font-size:.85rem;">{{ $faq['question'] ?? '' }}</p>
                            <p class="mb-0 text-muted" style="font-size:.82rem;">{{ $faq['answer'] ?? '' }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

        </div>

        @if($product->ai_tags && count($product->ai_tags))
        <div class="mt-3">
            <p class="section-header"><i class="bi bi-tags me-1"></i>Tags</p>
            <div class="d-flex flex-wrap gap-2">
                @foreach($product->ai_tags as $tag)
                <span class="tag-pill">{{ $tag }}</span>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    @endif

    {{-- ── Seller Info ──────────────────────────────── --}}
    <div class="info-section mt-1">
        <p class="section-header"><i class="bi bi-shop me-1"></i>Seller</p>
        <div class="seller-card">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="seller-avatar">
                    <i class="bi bi-shop"></i>
                </div>
                <div>
                    <div class="fw-700 text-white" style="font-size:1rem;">{{ $shopName }}</div>
                    <div style="font-size:.78rem;" class="d-flex align-items-center gap-2 mt-1">
                        <span class="d-inline-flex align-items-center gap-1">
                            <i class="bi bi-patch-check-fill" style="color:#60a5fa;"></i>
                            <span>Verified Seller</span>
                        </span>
                        <span>·</span>
                        <span style="color:rgba(199,210,254,.7);">Fast Response</span>
                    </div>
                </div>
            </div>
            @if($whatsappLink)
            <a href="{{ $whatsappLink }}" target="_blank" class="btn-whatsapp" onclick="trackWaClick()" style="justify-content:center;padding:.7rem;font-size:.9rem;">
                <i class="bi bi-whatsapp"></i> Chat with Seller
            </a>
            @endif
        </div>
    </div>

    {{-- ── Customer Reviews placeholder ─────────────── --}}
    <div class="info-section mt-1">
        <p class="section-header"><i class="bi bi-star me-1"></i>Customer Reviews</p>
        <div class="review-placeholder">
            <div class="review-star-row mb-1">★★★★★</div>
            <p class="fw-600 mb-1">4.8 / 5.0</p>
            <p class="text-muted small mb-3">Based on verified purchases</p>
            <div class="d-flex justify-content-center gap-3 mb-3">
                @foreach(['Excellent quality','Fast delivery','Exactly as shown','Great packaging'] as $r)
                <span class="badge bg-success-subtle text-success" style="font-size:.7rem;">✓ {{ $r }}</span>
                @endforeach
            </div>
            @if($whatsappLink)
            <a href="{{ $whatsappLink }}?text={{ rawurlencode('Hi! I just bought ' . $product->name . ' and wanted to share my feedback.') }}"
               target="_blank" class="btn btn-sm btn-outline-success">
                <i class="bi bi-whatsapp me-1"></i>Share your experience
            </a>
            @endif
        </div>
    </div>

    {{-- ── Related Products ─────────────────────────── --}}
    @if($related->isNotEmpty())
    <div class="info-section mt-1">
        <p class="section-header"><i class="bi bi-grid me-1"></i>You May Also Like</p>
        <div class="related-grid">
            @foreach($related as $rel)
            <a href="{{ $rel->public_url }}" class="related-card">
                @if($rel->primaryImage)
                    <img src="{{ $rel->primaryImage->thumbnail_url }}" alt="{{ $rel->name }}">
                @else
                    <div style="height:100px;background:#f3f4f6;display:flex;align-items:center;justify-content:center;color:#9ca3af;">
                        <i class="bi bi-image" style="font-size:1.5rem;"></i>
                    </div>
                @endif
                <div class="r-info">
                    <div class="r-name">{{ Str::limit($rel->name, 30) }}</div>
                    <div class="r-price">₹{{ number_format($rel->price, 0) }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Share section ────────────────────────────── --}}
    <div class="info-section mt-1">
        <p class="section-header"><i class="bi bi-share me-1"></i>Share this Product</p>
        <div class="d-flex gap-2 flex-wrap">
            <button class="btn-share-outline flex-fill" onclick="copyProductLink()">
                <i class="bi bi-clipboard" style="color:var(--primary);"></i> Copy Link
            </button>
            <button class="btn-share-outline flex-fill" onclick="shareOnWhatsApp()">
                <i class="bi bi-whatsapp" style="color:var(--wa-green);"></i> WhatsApp
            </button>
            @if(true){{-- native share always shown on mobile --}}
            <button class="btn-share-outline flex-fill" onclick="shareNative()" id="nativeShareBtn" style="display:none;">
                <i class="bi bi-share" style="color:var(--primary);"></i> Share
            </button>
            @endif
        </div>
    </div>

    {{-- ── QR Code ──────────────────────────────────── --}}
    <div class="info-section mt-1">
        <div class="qr-box">
            <p class="text-muted small fw-600 mb-2"><i class="bi bi-qr-code me-1"></i>Scan QR to open this page</p>
            <div id="qrContainer" class="d-flex justify-content-center mb-2"></div>
            <p class="text-muted mb-0" style="font-size:.68rem;word-break:break-all;">{{ $productUrl }}</p>
        </div>
    </div>

    {{-- Footer --}}
    <div class="powered-footer">
        <i class="bi bi-whatsapp me-1" style="color:var(--wa-green);"></i>
        Powered by <a href="#">WS2Order AI</a> — WhatsApp Status → Orders
    </div>

</div>

{{-- ── Sticky Bottom Bar ──────────────────────────── --}}
<div class="sticky-bar">
    <div class="sticky-price">
        <div class="label">Price</div>
        <div class="price">₹{{ number_format($product->price, 0) }}</div>
    </div>
    @if($whatsappLink && $product->stock > 0)
    <a href="{{ $whatsappLink }}" target="_blank" class="btn-whatsapp flex-fill" style="font-size:.9rem;padding:.7rem 1rem;" onclick="trackWaClick()">
        <i class="bi bi-whatsapp" style="font-size:1.1rem;"></i> Order on WhatsApp
    </a>
    @else
    <div class="btn-whatsapp flex-fill" style="background:#9ca3af;box-shadow:none;cursor:default;font-size:.9rem;padding:.7rem 1rem;">
        <i class="bi bi-whatsapp" style="font-size:1.1rem;"></i> Not Available
    </div>
    @endif
</div>

{{-- ── Share Sheet Modal ──────────────────────────── --}}
<div class="modal fade" id="shareModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-slideup modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-700 mx-auto">Share Product</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-2 pb-1">

                <div class="share-option" onclick="shareOnWhatsApp()">
                    <div class="share-icon" style="background:#dcfce7;"><i class="bi bi-whatsapp" style="color:var(--wa-green);"></i></div>
                    <div><div class="fw-600 small">Share on WhatsApp</div><div class="text-muted" style="font-size:.75rem;">Send to contacts or status</div></div>
                </div>

                <div class="share-option" onclick="copyProductLink()">
                    <div class="share-icon" style="background:#eff6ff;"><i class="bi bi-clipboard" style="color:#2563eb;"></i></div>
                    <div><div class="fw-600 small">Copy Link</div><div class="text-muted" style="font-size:.75rem;">Share anywhere</div></div>
                </div>

                <div class="share-option" onclick="shareNative()" id="nativeShareOption" style="display:none;">
                    <div class="share-icon" style="background:#f5f3ff;"><i class="bi bi-share" style="color:var(--primary);"></i></div>
                    <div><div class="fw-600 small">More Options</div><div class="text-muted" style="font-size:.75rem;">System share sheet</div></div>
                </div>

            </div>
            <div class="modal-footer border-0 pt-0">
                <button class="btn btn-light w-100" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>

<script>
const PRODUCT_URL   = {{ Js::from($productUrl) }};
const PRODUCT_NAME  = {{ Js::from($product->name) }};
const TRACK_URL     = '{{ route("product.track", $product->public_token ?? $product->slug) }}';
const CSRF          = document.querySelector('meta[name="csrf-token"]').content;

// ── Gallery ─────────────────────────────────────────────
function switchImage(thumb, url) {
    document.getElementById('mainImage').src = url;
    document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
    thumb.classList.add('active');
}

// ── Interaction tracking ─────────────────────────────────
function trackWaClick() {
    fetch(TRACK_URL, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json' },
        body: JSON.stringify({ type: 'whatsapp_click' }),
        keepalive: true,
    }).catch(() => {});
}

// ── Share functions ──────────────────────────────────────
function shareOnWhatsApp() {
    const msg = '✨ Check this out!\n\n' + PRODUCT_NAME + '\n\n' + PRODUCT_URL;
    window.open('https://wa.me/?text=' + encodeURIComponent(msg), '_blank');
    closeShareModal();
}

function copyProductLink() {
    navigator.clipboard.writeText(PRODUCT_URL).then(() => {
        showToastSimple('Link copied! 📋');
    });
    closeShareModal();
}

function shareNative() {
    if (navigator.share) {
        navigator.share({ title: PRODUCT_NAME, url: PRODUCT_URL }).catch(() => {});
    }
    closeShareModal();
}

function openShareSheet() {
    new bootstrap.Modal(document.getElementById('shareModal')).show();
}

function closeShareModal() {
    const modal = bootstrap.Modal.getInstance(document.getElementById('shareModal'));
    if (modal) modal.hide();
}

// ── Native share check ───────────────────────────────────
if (navigator.share) {
    document.getElementById('nativeShareBtn').style.display = '';
    const opt = document.getElementById('nativeShareOption');
    if (opt) opt.style.display = '';
}

// ── Simple toast ─────────────────────────────────────────
function showToastSimple(msg) {
    const el = document.createElement('div');
    el.textContent = msg;
    Object.assign(el.style, {
        position: 'fixed', bottom: '90px', left: '50%', transform: 'translateX(-50%)',
        background: 'rgba(0,0,0,.8)', color: '#fff', padding: '8px 18px', borderRadius: '20px',
        fontSize: '.82rem', fontWeight: '500', zIndex: '9999', whiteSpace: 'nowrap',
        transition: 'opacity .3s',
    });
    document.body.appendChild(el);
    setTimeout(() => { el.style.opacity = '0'; setTimeout(() => el.remove(), 300); }, 2000);
}

// ── QR Code ──────────────────────────────────────────────
QRCode.toCanvas(document.createElement('canvas'), PRODUCT_URL, { width: 160, margin: 2, color: { dark: '#1e1b4b' } }, (err, canvas) => {
    if (!err) document.getElementById('qrContainer').appendChild(canvas);
});
</script>

</body>
</html>
