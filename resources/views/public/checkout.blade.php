<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout — {{ $collection->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f8f9fc; }

        .order-header {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            padding: 1.25rem 1rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 .2rem rgba(99,102,241,.15);
        }
        .btn-place {
            background: linear-gradient(135deg, #25d366, #1ebe5d);
            border: none;
            color: #fff;
            font-weight: 700;
            border-radius: 14px;
            padding: 1rem;
            font-size: 1.05rem;
        }
        .btn-place:hover { background: linear-gradient(135deg, #1ebe5d, #15a34a); color: #fff; }
        .btn-place:disabled { opacity: .6; }

        .payment-option { cursor: pointer; }
        .payment-option input:checked ~ .payment-card {
            border-color: #6366f1;
            background: rgba(99,102,241,.05);
        }
        .payment-card {
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: .75rem 1rem;
            transition: all .15s;
        }

        .step-circle {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: rgba(255,255,255,.25);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .8rem;
            font-weight: 700;
        }
        .step-circle.done { background: #fff; color: #6366f1; }

        .product-summary-card {
            border-radius: 14px;
            overflow: hidden;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        .product-summary-img {
            width: 80px; height: 80px;
            border-radius: 10px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .section-card {
            border-radius: 14px;
            border: none;
            box-shadow: 0 1px 6px rgba(0,0,0,.07);
        }
        .qty-control {
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .qty-btn {
            width: 36px; height: 36px;
            border: 1.5px solid #d1d5db;
            background: #f9fafb;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            color: #374151;
            transition: all .12s;
        }
        .qty-btn:hover { background: #e5e7eb; border-color: #9ca3af; }
    </style>
</head>
<body>

<div class="order-header">
    <div class="container" style="max-width:600px;">
        <div class="d-flex align-items-center gap-3 mb-2">
            <a href="{{ route('collection.show', $collection->slug) }}" class="text-white opacity-75 text-decoration-none">
                <i class="bi bi-arrow-left fs-5"></i>
            </a>
            <h5 class="mb-0 fw-bold">Checkout</h5>
        </div>
        <div class="d-flex gap-3">
            <div class="d-flex align-items-center gap-2">
                <span class="step-circle done">1</span>
                <small class="opacity-75">Browse</small>
            </div>
            <div class="text-white opacity-40 align-self-center">›</div>
            <div class="d-flex align-items-center gap-2">
                <span class="step-circle done">2</span>
                <small>Your Details</small>
            </div>
            <div class="text-white opacity-40 align-self-center">›</div>
            <div class="d-flex align-items-center gap-2">
                <span class="step-circle">3</span>
                <small class="opacity-60">Confirm</small>
            </div>
        </div>
    </div>
</div>

<div class="container py-3" style="max-width:600px;">

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    {{-- ── Product Summary ─── --}}
    <div class="card product-summary-card mb-3">
        <div class="card-body d-flex align-items-center gap-3">
            @if($product->primaryImage)
            <img src="{{ $product->primaryImage->url }}" class="product-summary-img" alt="{{ $product->name }}">
            @else
            <div class="product-summary-img bg-light d-flex align-items-center justify-content-center">
                <i class="bi bi-image text-muted fs-4"></i>
            </div>
            @endif
            <div class="flex-fill">
                <div class="fw-bold" style="font-size:.95rem;line-height:1.3;">{{ $product->name }}</div>
                <div class="d-flex align-items-center gap-2 mt-1">
                    <span class="text-success fw-bold fs-5">₹{{ number_format($product->price, 0) }}</span>
                    @if($product->original_price && $product->original_price > $product->price)
                    <span class="text-muted text-decoration-line-through small">₹{{ number_format($product->original_price, 0) }}</span>
                    @endif
                </div>
            </div>
            <div class="text-end">
                <span class="badge bg-success-subtle text-success border border-success-subtle">Selected</span>
            </div>
        </div>
    </div>

    <form action="{{ route('collection.place', $collection->slug) }}" method="POST" id="checkoutForm">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">

        {{-- ── Customer Details ─── --}}
        <div class="card section-card mb-3">
            <div class="card-header fw-semibold bg-white border-bottom">
                <i class="bi bi-person me-2 text-primary"></i>Your Details
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name"
                               class="form-control @error('customer_name') is-invalid @enderror"
                               value="{{ old('customer_name') }}" placeholder="Your full name" required>
                        @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Mobile Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">+91</span>
                            <input type="tel" name="customer_phone"
                                   class="form-control @error('customer_phone') is-invalid @enderror"
                                   value="{{ old('customer_phone') }}" placeholder="10-digit mobile"
                                   maxlength="10" pattern="\d{10}" required>
                        </div>
                        @error('customer_phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Alternate Mobile <span class="text-muted fw-normal">(optional)</span></label>
                        <div class="input-group">
                            <span class="input-group-text">+91</span>
                            <input type="tel" name="alt_phone"
                                   class="form-control @error('alt_phone') is-invalid @enderror"
                                   value="{{ old('alt_phone') }}" placeholder="Alternate number"
                                   maxlength="10" pattern="\d{10}">
                        </div>
                        @error('alt_phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Delivery Address ─── --}}
        <div class="card section-card mb-3">
            <div class="card-header fw-semibold bg-white border-bottom">
                <i class="bi bi-geo-alt me-2 text-primary"></i>Delivery Address
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Address Line 1 <span class="text-danger">*</span></label>
                        <input type="text" name="address_line1"
                               class="form-control @error('address_line1') is-invalid @enderror"
                               value="{{ old('address_line1') }}" placeholder="House/Flat no, Building, Street" required>
                        @error('address_line1')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Address Line 2 <span class="text-muted fw-normal">(optional)</span></label>
                        <input type="text" name="address_line2"
                               class="form-control @error('address_line2') is-invalid @enderror"
                               value="{{ old('address_line2') }}" placeholder="Area, Colony, Landmark">
                        @error('address_line2')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">City <span class="text-danger">*</span></label>
                        <input type="text" name="city"
                               class="form-control @error('city') is-invalid @enderror"
                               value="{{ old('city') }}" placeholder="City" required>
                        @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">State <span class="text-danger">*</span></label>
                        <select name="shipping_state" class="form-select @error('shipping_state') is-invalid @enderror" required>
                            <option value="">Select</option>
                            @foreach(['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal','Delhi','Jammu & Kashmir','Ladakh','Chandigarh','Puducherry'] as $state)
                            <option value="{{ $state }}" {{ old('shipping_state') === $state ? 'selected' : '' }}>{{ $state }}</option>
                            @endforeach
                        </select>
                        @error('shipping_state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">PIN Code <span class="text-danger">*</span></label>
                        <input type="text" name="shipping_pincode"
                               class="form-control @error('shipping_pincode') is-invalid @enderror"
                               value="{{ old('shipping_pincode') }}" placeholder="6-digit PIN"
                               maxlength="6" pattern="\d{6}" required>
                        @error('shipping_pincode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Quantity <span class="text-danger">*</span></label>
                        <div class="qty-control">
                            <button type="button" class="qty-btn" id="qtyMinus">−</button>
                            <input type="number" name="quantity" id="qtyInput"
                                   class="form-control text-center fw-bold @error('quantity') is-invalid @enderror"
                                   value="{{ old('quantity', 1) }}" min="1" max="100" required
                                   style="max-width:60px;">
                            <button type="button" class="qty-btn" id="qtyPlus">+</button>
                        </div>
                        @error('quantity')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Product Options ─── --}}
        @php
            $productColors = $product->color ? array_map('trim', explode(',', $product->color)) : [];
            $productSizes  = $product->size  ? array_map('trim', explode(',', $product->size))  : [];
        @endphp

        @if(!empty($productColors) || !empty($productSizes))
        <div class="card section-card mb-3">
            <div class="card-header fw-semibold bg-white border-bottom">
                <i class="bi bi-palette me-2 text-primary"></i>Options
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @if(!empty($productColors))
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Color <span class="text-danger">*</span></label>
                        <select name="color" class="form-select @error('color') is-invalid @enderror" required>
                            <option value="">Select Color</option>
                            @foreach($productColors as $c)
                            <option value="{{ $c }}" {{ old('color') === $c ? 'selected' : '' }}>{{ $c }}</option>
                            @endforeach
                        </select>
                        @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    @else
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Color <span class="text-muted fw-normal">(optional)</span></label>
                        <input type="text" name="color"
                               class="form-control @error('color') is-invalid @enderror"
                               value="{{ old('color') }}" placeholder="e.g. Red, Blue">
                        @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    @endif

                    @if(!empty($productSizes))
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Size <span class="text-danger">*</span></label>
                        <select name="size" class="form-select @error('size') is-invalid @enderror" required>
                            <option value="">Select Size</option>
                            @foreach($productSizes as $s)
                            <option value="{{ $s }}" {{ old('size') === $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                        @error('size')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    @else
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Size <span class="text-muted fw-normal">(optional)</span></label>
                        <input type="text" name="size"
                               class="form-control @error('size') is-invalid @enderror"
                               value="{{ old('size') }}" placeholder="e.g. S, M, L, XL">
                        @error('size')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @else
        {{-- No predefined variants: show optional free-text fields --}}
        <div class="card section-card mb-3">
            <div class="card-header fw-semibold bg-white border-bottom">
                <i class="bi bi-palette me-2 text-primary"></i>Options <span class="text-muted fw-normal small">(optional)</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Color</label>
                        <input type="text" name="color"
                               class="form-control @error('color') is-invalid @enderror"
                               value="{{ old('color') }}" placeholder="e.g. Red">
                        @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Size</label>
                        <input type="text" name="size"
                               class="form-control @error('size') is-invalid @enderror"
                               value="{{ old('size') }}" placeholder="e.g. M, L">
                        @error('size')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- ── Payment Method ─── --}}
        <div class="card section-card mb-3">
            <div class="card-header fw-semibold bg-white border-bottom">
                <i class="bi bi-credit-card me-2 text-primary"></i>Payment Method
            </div>
            <div class="card-body">
                <div class="d-flex flex-column gap-2">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="cod" class="visually-hidden"
                               {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}>
                        <div class="payment-card d-flex align-items-center gap-3">
                            <i class="bi bi-cash-stack fs-4 text-primary"></i>
                            <div>
                                <div class="fw-semibold" style="font-size:.9rem;">Cash on Delivery</div>
                                <div class="text-muted small">Pay when your order arrives</div>
                            </div>
                        </div>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="online" class="visually-hidden"
                               {{ old('payment_method') === 'online' ? 'checked' : '' }}>
                        <div class="payment-card d-flex align-items-center gap-3">
                            <i class="bi bi-phone fs-4 text-primary"></i>
                            <div>
                                <div class="fw-semibold" style="font-size:.9rem;">Online Payment</div>
                                <div class="text-muted small">UPI / Google Pay / PhonePe / Card</div>
                            </div>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        {{-- ── Special Instructions ─── --}}
        <div class="card section-card mb-4">
            <div class="card-header fw-semibold bg-white border-bottom">
                <i class="bi bi-chat-text me-2 text-primary"></i>Special Instructions
                <span class="text-muted fw-normal small">(optional)</span>
            </div>
            <div class="card-body">
                <textarea name="special_notes"
                          class="form-control @error('special_notes') is-invalid @enderror"
                          rows="3"
                          placeholder="Any special requests, delivery instructions, etc."
                          maxlength="500">{{ old('special_notes') }}</textarea>
                @error('special_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text text-end" id="notesCounter">0 / 500</div>
            </div>
        </div>

        {{-- ── Order Total & Submit ─── --}}
        <div class="card section-card mb-3" style="background:linear-gradient(135deg,#f0f4ff,#faf5ff);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Product Price</span>
                    <span class="fw-semibold">₹{{ number_format($product->price, 0) }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Quantity</span>
                    <span class="fw-semibold" id="summaryQty">×1</span>
                </div>
                <hr class="my-2">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Total</span>
                    <span class="fw-bold text-success fs-5" id="summaryTotal">₹{{ number_format($product->price, 0) }}</span>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-place w-100 mb-2" id="placeBtn">
            <i class="bi bi-whatsapp me-2 fs-5"></i>
            Confirm Order — <span id="btnTotal">₹{{ number_format($product->price, 0) }}</span>
        </button>
        <p class="text-center text-muted small mt-1 mb-4">
            <i class="bi bi-shield-check me-1"></i>
            Secure order. You'll receive a WhatsApp confirmation after placing.
        </p>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const unitPrice = {{ (float) $product->price }};

function formatINR(n) {
    return '₹' + Math.round(n).toLocaleString('en-IN');
}

function updateSummary() {
    const qty = parseInt(document.getElementById('qtyInput').value) || 1;
    const total = unitPrice * qty;
    document.getElementById('summaryQty').textContent = '×' + qty;
    document.getElementById('summaryTotal').textContent = formatINR(total);
    document.getElementById('btnTotal').textContent = formatINR(total);
}

// Qty buttons
document.getElementById('qtyMinus').addEventListener('click', function () {
    const input = document.getElementById('qtyInput');
    const v = parseInt(input.value) || 1;
    if (v > 1) { input.value = v - 1; updateSummary(); }
});
document.getElementById('qtyPlus').addEventListener('click', function () {
    const input = document.getElementById('qtyInput');
    const v = parseInt(input.value) || 1;
    if (v < 100) { input.value = v + 1; updateSummary(); }
});
document.getElementById('qtyInput').addEventListener('input', updateSummary);

// Phone inputs: digits only
document.querySelector('[name="customer_phone"]').addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 10);
});
const altPhone = document.querySelector('[name="alt_phone"]');
if (altPhone) altPhone.addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 10);
});
document.querySelector('[name="shipping_pincode"]').addEventListener('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 6);
});

// Notes counter
const notesArea = document.querySelector('[name="special_notes"]');
const notesCounter = document.getElementById('notesCounter');
if (notesArea && notesCounter) {
    notesArea.addEventListener('input', function () {
        notesCounter.textContent = this.value.length + ' / 500';
    });
}

// Disable submit on click to prevent double-submit
document.getElementById('checkoutForm').addEventListener('submit', function () {
    const btn = document.getElementById('placeBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Placing Order…';
});

// Init
updateSummary();
</script>
</body>
</html>
