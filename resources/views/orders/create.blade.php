@extends('layouts.admin')
@section('title', 'New Order')
@section('page-title', 'Create Order')

@push('styles')
<style>
    .product-row td { vertical-align: middle; }
    .order-summary-item { display: flex; justify-content: space-between; padding: .4rem 0; font-size: .875rem; border-bottom: 1px solid #f3f4f6; }
    .order-summary-item:last-child { border-bottom: none; }
    #customerNew { display: none; }
</style>
@endpush

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('orders.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <h4 class="mb-0 fw-700">Create New Order</h4>
</div>

<form method="POST" action="{{ route('orders.store') }}" id="orderForm">
@csrf

<div class="row g-4">

{{-- Left --}}
<div class="col-lg-8">

    {{-- Customer --}}
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-person-fill me-2 text-primary"></i>Customer</div>
        <div class="card-body">
            <div class="mb-3">
                <div class="d-flex gap-3 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="_customer_mode" id="modeExisting" value="existing" checked onchange="toggleCustomerMode()">
                        <label class="form-check-label" for="modeExisting">Existing Customer</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="_customer_mode" id="modeNew" value="new" onchange="toggleCustomerMode()">
                        <label class="form-check-label" for="modeNew">New Customer</label>
                    </div>
                </div>

                {{-- Existing customer search --}}
                <div id="customerExisting">
                    <div class="position-relative">
                        <input type="text" id="customerSearch" class="form-control" placeholder="Search by name or phone…" autocomplete="off">
                        <input type="hidden" name="customer_id" id="customerId">
                        <div id="customerDropdown" class="position-absolute w-100 bg-white border rounded shadow-sm"
                             style="z-index:1000;top:100%;display:none;max-height:220px;overflow-y:auto;"></div>
                    </div>
                    <div id="customerSelected" class="mt-2 p-2 rounded bg-light" style="display:none;"></div>
                </div>

                {{-- New customer --}}
                <div id="customerNew">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-500">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" class="form-control" placeholder="Customer name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-500">Phone / WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" name="customer_phone" class="form-control" placeholder="+91 98765 43210">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-500">Email</label>
                            <input type="email" name="customer_email" class="form-control" placeholder="email@example.com">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Products --}}
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-box-seam-fill me-2 text-warning"></i>Order Items</span>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addRow()">
                <i class="bi bi-plus me-1"></i>Add Item
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" id="itemsTable">
                    <thead>
                        <tr>
                            <th class="ps-3" style="width:40%;">Product</th>
                            <th>Price (₹)</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody">
                        <tr class="product-row" id="row_0">
                            <td class="ps-3 position-relative">
                                <input type="text" class="form-control form-control-sm product-search" placeholder="Search product…" autocomplete="off" data-row="0">
                                <input type="hidden" name="items[0][product_id]" class="product-id">
                                <input type="hidden" name="items[0][product_name]" class="product-name-h">
                                <div class="product-dropdown position-absolute bg-white border rounded shadow-sm"
                                     style="z-index:999;top:100%;left:.75rem;right:.75rem;display:none;max-height:180px;overflow-y:auto;"></div>
                            </td>
                            <td><input type="number" name="items[0][unit_price]" class="form-control form-control-sm unit-price" step="0.01" min="0" value="0" onchange="calcRow(this)" style="width:90px;"></td>
                            <td><input type="number" name="items[0][quantity]" class="form-control form-control-sm qty" min="1" value="1" onchange="calcRow(this)" style="width:70px;"></td>
                            <td><span class="row-total fw-600">₹0</span></td>
                            <td><button type="button" onclick="removeRow(this)" class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Shipping --}}
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-geo-alt-fill me-2 text-info"></i>Shipping Address</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label small fw-500">Address</label>
                    <textarea name="shipping_address" class="form-control" rows="2" id="shipAddress"></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-500">City</label>
                    <input type="text" name="shipping_city" class="form-control" id="shipCity">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-500">State</label>
                    <input type="text" name="shipping_state" class="form-control" id="shipState">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-500">Pincode</label>
                    <input type="text" name="shipping_pincode" class="form-control" id="shipPincode">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-500">Landmark</label>
                    <input type="text" name="shipping_landmark" class="form-control" id="shipLandmark">
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-chat-text-fill me-2 text-secondary"></i>Notes</div>
        <div class="card-body">
            <textarea name="notes" class="form-control" rows="2" placeholder="Order notes, special instructions…"></textarea>
        </div>
    </div>

</div>

{{-- Right --}}
<div class="col-lg-4">

    {{-- Order Summary --}}
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-receipt me-2 text-success"></i>Order Summary</div>
        <div class="card-body">
            <div class="order-summary-item"><span class="text-muted">Subtotal</span><span id="sumSubtotal">₹0.00</span></div>
            <div class="order-summary-item">
                <span class="text-muted">Shipping</span>
                <div class="input-group input-group-sm" style="width:100px;">
                    <span class="input-group-text">₹</span>
                    <input type="number" name="shipping_charge" id="shippingCharge" class="form-control" min="0" value="0" step="0.01" onchange="calcTotals()">
                </div>
            </div>
            <div class="order-summary-item">
                <span class="text-muted">Discount</span>
                <div class="input-group input-group-sm" style="width:100px;">
                    <span class="input-group-text">₹</span>
                    <input type="number" name="discount" id="discountField" class="form-control" min="0" value="0" step="0.01" onchange="calcTotals()">
                </div>
            </div>
            <div class="order-summary-item fw-700 fs-6">
                <span>Total</span>
                <span id="sumTotal" class="text-success">₹0.00</span>
            </div>
        </div>
    </div>

    {{-- Payment --}}
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-credit-card-fill me-2 text-primary"></i>Payment</div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label small fw-500">Method</label>
                <select name="payment_method" class="form-select">
                    <option value="cod">Cash on Delivery (COD)</option>
                    <option value="upi">UPI</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="online">Online Payment</option>
                </select>
            </div>
            <div class="mb-0">
                <label class="form-label small fw-500">Payment Status</label>
                <select name="payment_status" class="form-select">
                    <option value="pending">Pending</option>
                    <option value="paid">Paid</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Dealer --}}
    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-shop-window me-2 text-secondary"></i>Assign Dealer</div>
        <div class="card-body">
            <select name="dealer_id" class="form-select">
                <option value="">No Dealer</option>
                @foreach($dealers as $d)
                <option value="{{ $d->id }}">{{ $d->name }} — {{ $d->city ?? $d->phone }}</option>
                @endforeach
            </select>
            <p class="text-muted small mt-2 mb-0">Dealer will be notified via WhatsApp on order creation.</p>
        </div>
    </div>

    <button type="submit" class="btn btn-success w-100 btn-lg fw-600" id="submitBtn">
        <i class="bi bi-bag-check-fill me-2"></i>Place Order
    </button>

</div>
</div>
</form>

@endsection

@push('scripts')
<script>
const CUSTOMER_URL = '{{ route("customers.autocomplete") }}';
const PRODUCT_URL  = '{{ route("orders.autocomplete-products") }}';
const CSRF         = '{{ csrf_token() }}';
let rowCount = 1;

// ── Customer search ─────────────────────────────────────────────────────────
let cusTimer;
document.getElementById('customerSearch').addEventListener('input', function () {
    clearTimeout(cusTimer);
    const q = this.value.trim();
    if (q.length < 1) { hideDropdown('customerDropdown'); return; }
    cusTimer = setTimeout(() => fetchCustomers(q), 200);
});

async function fetchCustomers(q) {
    const res  = await fetch(`${CUSTOMER_URL}?q=${encodeURIComponent(q)}`);
    const list = await res.json();
    const dd   = document.getElementById('customerDropdown');
    if (!list.length) { dd.style.display = 'none'; return; }
    dd.innerHTML = list.map(c => `
        <div class="px-3 py-2 border-bottom" style="cursor:pointer;font-size:.85rem;"
             onmousedown="selectCustomer(${c.id},'${c.name.replace(/'/g,"\\'")}','${c.phone}',
             '${(c.address||'').replace(/'/g,"\\'")}','${c.city||''}','${c.state||''}','${c.pincode||''}','${c.landmark||''}')">
            <strong>${c.name}</strong> <span class="text-muted">— ${c.phone}</span>
            ${c.city ? `<small class="text-muted d-block">${c.city}</small>` : ''}
        </div>`).join('');
    dd.style.display = 'block';
}

function selectCustomer(id, name, phone, address, city, state, pincode, landmark) {
    document.getElementById('customerId').value    = id;
    document.getElementById('customerSearch').value = name + ' — ' + phone;
    document.getElementById('customerSelected').style.display = 'block';
    document.getElementById('customerSelected').innerHTML =
        `<i class="bi bi-check-circle-fill text-success me-1"></i><strong>${name}</strong> · ${phone}`;
    document.getElementById('customerDropdown').style.display = 'none';
    // Prefill shipping
    if (address) document.getElementById('shipAddress').value  = address;
    if (city)    document.getElementById('shipCity').value     = city;
    if (state)   document.getElementById('shipState').value    = state;
    if (pincode) document.getElementById('shipPincode').value  = pincode;
    if (landmark)document.getElementById('shipLandmark').value = landmark;
}

function hideDropdown(id) {
    document.getElementById(id).style.display = 'none';
}

// ── Customer mode toggle ────────────────────────────────────────────────────
function toggleCustomerMode() {
    const mode = document.querySelector('[name="_customer_mode"]:checked').value;
    document.getElementById('customerExisting').style.display = mode === 'existing' ? '' : 'none';
    document.getElementById('customerNew').style.display      = mode === 'new'      ? '' : 'none';
}

// ── Product rows ────────────────────────────────────────────────────────────
function addRow() {
    const idx = rowCount++;
    const row = document.createElement('tr');
    row.className = 'product-row';
    row.id = 'row_' + idx;
    row.innerHTML = `
        <td class="ps-3 position-relative">
            <input type="text" class="form-control form-control-sm product-search" placeholder="Search product…" autocomplete="off" data-row="${idx}">
            <input type="hidden" name="items[${idx}][product_id]" class="product-id">
            <input type="hidden" name="items[${idx}][product_name]" class="product-name-h">
            <div class="product-dropdown position-absolute bg-white border rounded shadow-sm"
                 style="z-index:999;top:100%;left:.75rem;right:.75rem;display:none;max-height:180px;overflow-y:auto;"></div>
        </td>
        <td><input type="number" name="items[${idx}][unit_price]" class="form-control form-control-sm unit-price" step="0.01" min="0" value="0" onchange="calcRow(this)" style="width:90px;"></td>
        <td><input type="number" name="items[${idx}][quantity]" class="form-control form-control-sm qty" min="1" value="1" onchange="calcRow(this)" style="width:70px;"></td>
        <td><span class="row-total fw-600">₹0</span></td>
        <td><button type="button" onclick="removeRow(this)" class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></td>`;
    document.getElementById('itemsBody').appendChild(row);
    bindProductSearch(row.querySelector('.product-search'));
}

function removeRow(btn) {
    btn.closest('tr').remove();
    calcTotals();
}

function calcRow(input) {
    const row   = input.closest('tr');
    const price = parseFloat(row.querySelector('.unit-price').value) || 0;
    const qty   = parseInt(row.querySelector('.qty').value) || 1;
    row.querySelector('.row-total').textContent = '₹' + (price * qty).toFixed(2);
    calcTotals();
}

function calcTotals() {
    let sub = 0;
    document.querySelectorAll('.product-row').forEach(row => {
        const p = parseFloat(row.querySelector('.unit-price').value) || 0;
        const q = parseInt(row.querySelector('.qty').value) || 1;
        sub += p * q;
        row.querySelector('.row-total').textContent = '₹' + (p * q).toFixed(2);
    });
    const ship     = parseFloat(document.getElementById('shippingCharge').value) || 0;
    const discount = parseFloat(document.getElementById('discountField').value) || 0;
    const total    = Math.max(0, sub + ship - discount);
    document.getElementById('sumSubtotal').textContent = '₹' + sub.toFixed(2);
    document.getElementById('sumTotal').textContent    = '₹' + total.toFixed(2);
}

// ── Product search ──────────────────────────────────────────────────────────
function bindProductSearch(input) {
    let timer;
    input.addEventListener('input', function () {
        clearTimeout(timer);
        const q = this.value.trim();
        const dd = this.closest('td').querySelector('.product-dropdown');
        if (q.length < 1) { dd.style.display = 'none'; return; }
        timer = setTimeout(() => fetchProducts(q, this, dd), 200);
    });
}

async function fetchProducts(q, input, dd) {
    const res  = await fetch(`${PRODUCT_URL}?q=${encodeURIComponent(q)}`);
    const list = await res.json();
    if (!list.length) { dd.style.display = 'none'; return; }
    dd.innerHTML = list.map(p => `
        <div class="px-3 py-2 border-bottom" style="cursor:pointer;font-size:.82rem;"
             onmousedown="selectProduct(event,'${p.id}','${p.name.replace(/'/g,"\\'")}',${p.price},'${p.sku||''}')">
            <strong>${p.name}</strong> <span class="text-success fw-600 ms-2">₹${p.price}</span>
            ${p.sku ? `<small class="text-muted"> · ${p.sku}</small>` : ''}
            ${p.stock <= 5 ? `<small class="text-danger d-block">Low stock: ${p.stock}</small>` : ''}
        </div>`).join('');
    dd.style.display = 'block';
}

function selectProduct(e, id, name, price, sku) {
    e.preventDefault();
    const td  = e.target.closest('td') || e.currentTarget.closest('td');
    const row = td.closest('tr');
    td.querySelector('.product-search').value    = name + (sku ? ` [${sku}]` : '');
    td.querySelector('.product-id').value        = id;
    td.querySelector('.product-name-h').value    = name;
    row.querySelector('.unit-price').value       = price;
    td.querySelector('.product-dropdown').style.display = 'none';
    calcRow(row.querySelector('.unit-price'));
}

// Bind initial row
document.querySelectorAll('.product-search').forEach(bindProductSearch);

// Submit guard
document.getElementById('orderForm').addEventListener('submit', function () {
    document.getElementById('submitBtn').disabled = true;
    document.getElementById('submitBtn').textContent = 'Placing Order…';
});
</script>
@endpush
