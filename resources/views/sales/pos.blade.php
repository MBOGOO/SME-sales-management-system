@extends('layouts.app')
@section('title', 'Point of Sale')
@section('page-title', 'Point of Sale')

@push('styles')
<style>
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 10px; }
    .product-card {
        border: 2px solid #e9ecef; border-radius: 10px; padding: 12px 8px;
        cursor: pointer; text-align: center; transition: all .2s; background: #fff;
    }
    .product-card:hover { border-color: #0d6efd; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(13,110,253,.15); }
    .product-card.out-of-stock { opacity: .5; cursor: not-allowed; }
    .product-card .pname { font-size: 12px; font-weight: 600; line-height: 1.3; margin-bottom: 4px; }
    .product-card .pprice { font-size: 14px; font-weight: 700; color: #0d6efd; }
    .product-card .pstock { font-size: 10px; color: #6c757d; }

    .cart-section { height: calc(100vh - 120px); display: flex; flex-direction: column; }
    .cart-items { flex: 1; overflow-y: auto; }
    .cart-item { border-bottom: 1px solid #f0f2f5; padding: 8px 0; }

    #pos-container { height: calc(100vh - 120px); }
    .products-panel { height: 100%; overflow-y: auto; }
</style>
@endpush

@section('content')
<div class="row g-3" id="pos-container">

    {{-- ── Products Panel ──────────────────────────── --}}
    <div class="col-lg-7">
        <div class="stat-card h-100 d-flex flex-column">
            {{-- Search + Filter --}}
            <div class="mb-3 d-flex gap-2">
                <input type="text" id="productSearch" class="form-control" placeholder="🔍 Search product or scan barcode...">
                <select id="categoryFilter" class="form-select" style="max-width:160px;">
                    <option value="">All Categories</option>
                    @foreach(\App\Models\Category::where('is_active',true)->get() as $cat)
                    <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Product Grid --}}
            <div class="products-panel flex-grow-1">
                <div class="product-grid" id="productGrid">
                    @foreach($products as $product)
                    <div class="product-card {{ $product->isOutOfStock() ? 'out-of-stock' : '' }}"
                        data-id="{{ $product->id }}"
                        data-name="{{ $product->name }}"
                        data-price="{{ $product->selling_price }}"
                        data-stock="{{ $product->stock_quantity }}"
                        data-category="{{ $product->category?->name }}"
                        onclick="addToCart({{ $product->id }})">

                        <div class="pname">{{ Str::limit($product->name, 30) }}</div>
                        <div class="pprice">KES {{ number_format($product->selling_price, 2) }}</div>
                        <div class="pstock">
                            @if($product->isOutOfStock())
                                <span class="text-danger">Out of Stock</span>
                            @elseif($product->isLowStock())
                                <span class="text-warning">{{ $product->stock_quantity }} left</span>
                            @else
                                {{ $product->stock_quantity }} {{ $product->unit }}
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ── Cart Panel ───────────────────────────────── --}}
    <div class="col-lg-5">
        <div class="stat-card cart-section">

            {{-- Cart Header --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-cart3 me-2 text-primary"></i>Cart</h6>
                <button class="btn btn-sm btn-outline-danger" onclick="clearCart()">
                    <i class="bi bi-trash"></i> Clear
                </button>
            </div>

            {{-- Customer select --}}
            <div class="mb-3">
                <select class="form-select form-select-sm" id="customerId">
                    <option value="">👤 Walk-in Customer</option>
                    @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                    @endforeach
                </select>
            </div>

            {{-- Cart items --}}
            <div class="cart-items mb-3" id="cartItems">
                <div id="emptyCart" class="text-center py-5 text-muted">
                    <i class="bi bi-cart3 fs-1 opacity-25"></i>
                    <p class="mt-2">Cart is empty. Add products.</p>
                </div>
            </div>

            {{-- Totals --}}
            <div class="border-top pt-3 mt-auto">
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Discount %</label>
                        <input type="number" id="discountPercent" class="form-control form-control-sm"
                            min="0" max="100" step="0.5" value="0" oninput="recalculate()">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Tax % (VAT)</label>
                        <input type="number" id="taxPercent" class="form-control form-control-sm"
                            min="0" max="100" step="0.5" value="0" oninput="recalculate()">
                    </div>
                </div>

                <table class="table table-sm mb-2">
                    <tr><td class="text-muted">Subtotal</td><td class="text-end fw-semibold" id="subtotalDisplay">KES 0.00</td></tr>
                    <tr><td class="text-muted">Discount</td><td class="text-end text-danger" id="discountDisplay">-KES 0.00</td></tr>
                    <tr><td class="text-muted">Tax</td><td class="text-end" id="taxDisplay">KES 0.00</td></tr>
                    <tr class="table-active"><td class="fw-bold">TOTAL</td><td class="text-end fw-bold fs-5 text-primary" id="totalDisplay">KES 0.00</td></tr>
                </table>

                {{-- Payment --}}
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Payment Method</label>
                        <select class="form-select form-select-sm" id="paymentMethod" onchange="toggleMpesa()">
                            <option value="cash">💵 Cash</option>
                            <option value="mpesa">📱 M-Pesa</option>
                            <option value="card">💳 Card</option>
                            <option value="credit">📋 Credit</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Amount Paid</label>
                        <input type="number" id="paidAmount" class="form-control form-control-sm"
                            min="0" step="0.01" placeholder="0.00" oninput="calcChange()">
                    </div>
                </div>

                <div id="mpesaRef" class="mb-2 d-none">
                    <input type="text" id="mpesaRefInput" class="form-control form-control-sm"
                        placeholder="M-Pesa Transaction Code e.g. QJK12345">
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small">Change:</span>
                    <span class="fw-bold text-success fs-5" id="changeDisplay">KES 0.00</span>
                </div>

                <button class="btn btn-primary w-100 fw-bold" id="checkoutBtn"
                    onclick="processCheckout()" disabled>
                    <i class="bi bi-check-circle me-2"></i>Complete Sale
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Hidden checkout form --}}
<form id="checkoutForm" action="{{ route('checkout') }}" method="POST" class="d-none">
    @csrf
    <input type="hidden" name="customer_id"      id="f_customer_id">
    <input type="hidden" name="payment_method"   id="f_payment_method">
    <input type="hidden" name="paid_amount"      id="f_paid_amount">
    <input type="hidden" name="discount_percent" id="f_discount_percent">
    <input type="hidden" name="tax_percent"      id="f_tax_percent">
    <input type="hidden" name="mpesa_reference"  id="f_mpesa_reference">
</form>
@endsection

@push('scripts')
<script>
let cart = {};

// ── Search / Filter ───────────────────────────────────
document.getElementById('productSearch').addEventListener('input', filterProducts);
document.getElementById('categoryFilter').addEventListener('change', filterProducts);

function filterProducts() {
    const search   = document.getElementById('productSearch').value.toLowerCase();
    const category = document.getElementById('categoryFilter').value;
    document.querySelectorAll('.product-card').forEach(card => {
        const nameMatch = card.dataset.name.toLowerCase().includes(search);
        const catMatch  = !category || card.dataset.category === category;
        card.style.display = (nameMatch && catMatch) ? '' : 'none';
    });
}

// ── Add to cart ───────────────────────────────────────
function addToCart(productId) {
    const card = document.querySelector(`[data-id="${productId}"]`);
    if (card.classList.contains('out-of-stock')) return;

    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ product_id: productId, quantity: 1 })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            cart = {};
            data.cart.forEach(i => cart['product_' + i.product_id] = i);
            renderCart();
        } else {
            alert(data.message);
        }
    });
}

// ── Render cart ───────────────────────────────────────
function renderCart() {
    const container = document.getElementById('cartItems');
    const empty     = document.getElementById('emptyCart');
    const items     = Object.values(cart);

    if (items.length === 0) {
        container.innerHTML = '';
        container.appendChild(empty);
        empty.style.display = '';
        document.getElementById('checkoutBtn').disabled = true;
        recalculate();
        return;
    }

    empty.style.display = 'none';
    container.innerHTML = items.map(item => `
        <div class="cart-item">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1 me-2">
                    <div class="fw-semibold small">${item.name}</div>
                    <div class="text-muted" style="font-size:11px;">KES ${item.unit_price.toFixed(2)} × ${item.quantity}</div>
                </div>
                <div class="d-flex align-items-center gap-1">
                    <button class="btn btn-sm btn-light py-0 px-2" onclick="changeQty(${item.product_id}, ${item.quantity - 1})">−</button>
                    <span class="fw-semibold px-1">${item.quantity}</span>
                    <button class="btn btn-sm btn-light py-0 px-2" onclick="changeQty(${item.product_id}, ${item.quantity + 1})">+</button>
                </div>
            </div>
            <div class="d-flex justify-content-between mt-1">
                <input type="number" class="form-control form-control-sm" style="max-width:90px;"
                    placeholder="Discount" value="${item.discount || 0}" min="0"
                    onchange="updateDiscount(${item.product_id}, this.value)">
                <div class="fw-bold text-primary small">KES ${item.total.toFixed(2)}</div>
                <button class="btn btn-sm text-danger p-0" onclick="removeItem(${item.product_id})">
                    <i class="bi bi-x-circle"></i>
                </button>
            </div>
        </div>
    `).join('');

    document.getElementById('checkoutBtn').disabled = false;
    recalculate();
}

function changeQty(productId, newQty) {
    if (newQty <= 0) { removeItem(productId); return; }
    updateCartItem(productId, newQty, cart['product_' + productId]?.discount || 0);
}

function updateDiscount(productId, discount) {
    updateCartItem(productId, cart['product_' + productId].quantity, discount);
}

function updateCartItem(productId, qty, discount) {
    fetch('{{ route("cart.update") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ product_id: productId, quantity: qty, discount: discount })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            cart = {};
            data.cart.forEach(i => cart['product_' + i.product_id] = i);
            renderCart();
        }
    });
}

function removeItem(productId) {
    fetch('{{ route("cart.remove") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ product_id: productId })
    })
    .then(r => r.json())
    .then(data => {
        cart = {};
        data.cart.forEach(i => cart['product_' + i.product_id] = i);
        renderCart();
    });
}

function clearCart() {
    if (!confirm('Clear the cart?')) return;
    fetch('{{ route("cart.clear") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    }).then(() => { cart = {}; renderCart(); });
}

// ── Totals ────────────────────────────────────────────
function recalculate() {
    const items = Object.values(cart);

    const subtotal = items.reduce((s, i) => s + i.total, 0);

    const discPctEl = document.getElementById('discountPercent');
    const taxPctEl   = document.getElementById('taxPercent'); // may not exist

    const discPct = discPctEl ? parseFloat(discPctEl.value) || 0 : 0;
    const taxPct  = taxPctEl ? parseFloat(taxPctEl.value) || 0 : 0;

    const disc = subtotal * (discPct / 100);
    const tax  = (subtotal - disc) * (taxPct / 100);
    const total = subtotal - disc + tax;

    document.getElementById('subtotalDisplay').textContent = 'KES ' + subtotal.toFixed(2);
    document.getElementById('discountDisplay').textContent  = '-KES ' + disc.toFixed(2);
    document.getElementById('taxDisplay').textContent       = 'KES ' + tax.toFixed(2);
    document.getElementById('totalDisplay').textContent     = 'KES ' + total.toFixed(2);

    calcChange()
}

function calcChange() {
    const total = parseFloat(document.getElementById('totalDisplay').textContent.replace('KES ','')) || 0;
    const paid  = parseFloat(document.getElementById('paidAmount').value) || 0;
    const change = Math.max(0, paid - total);
    document.getElementById('changeDisplay').textContent = 'KES ' + change.toFixed(2);
}

function toggleMpesa() {
    const method = document.getElementById('paymentMethod').value;
    document.getElementById('mpesaRef').classList.toggle('d-none', method !== 'mpesa');
    if (method === 'credit') {
        const total = parseFloat(document.getElementById('totalDisplay').textContent.replace('KES ','')) || 0;
        document.getElementById('paidAmount').value = 0;
    }
}

// ── Process checkout ──────────────────────────────────
function processCheckout() {
    const items = Object.values(cart);
    if (items.length === 0) { alert('Cart is empty!'); return; }

    const total = parseFloat(document.getElementById('totalDisplay').textContent.replace('KES ','')) || 0;
    const paid  = parseFloat(document.getElementById('paidAmount').value) || 0;
    const method = document.getElementById('paymentMethod').value;

    if (method !== 'credit' && paid < total) {
        if (!confirm(`Paid amount (${paid}) is less than total (${total.toFixed(2)}). Record as partial payment?`)) return;
    }

    document.getElementById('f_customer_id').value      = document.getElementById('customerId').value;
    document.getElementById('f_payment_method').value   = method;
    document.getElementById('f_paid_amount').value      = paid;
    document.getElementById('f_discount_percent').value = document.getElementById('discountPercent').value;
    document.getElementById('f_tax_percent').value      = document.getElementById('taxPercent').value;
    document.getElementById('f_mpesa_reference').value  = document.getElementById('mpesaRefInput').value;

    document.getElementById('checkoutBtn').disabled = true;
    document.getElementById('checkoutBtn').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
    document.getElementById('checkoutForm').submit();
}
</script>
@endpush