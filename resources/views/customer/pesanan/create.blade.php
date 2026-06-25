@extends('layouts.customer') 

@section('title', 'Buat Pesanan')

@push('styles')
<style>
.cart-table {
    width: 100%;
    border-collapse: collapse;
    min-width: auto !important;
}

.cart-table th, 
.cart-table td {
    padding: 12px;
    border-bottom: 1px solid var(--line);
    vertical-align: middle;
}

.cart-table th {
    font-size: 0.75rem;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.1em;
}

.cart-table tbody tr:hover {
    background: rgba(0, 0, 0, 0.02);
}

.btn-add {
    margin-top: 0;
    height: 48px;
    width: 100%;
    background: var(--carbon);
    color: var(--off-white);
    border: 1px solid var(--line);
    transition: all 0.2s ease;
}

.btn-add:hover {
    background: var(--accent);
    color: var(--carbon);
    border-color: var(--accent);
}

.btn-remove {
    margin: 0;
    min-height: auto;
    padding: 6px 12px;
    font-size: 0.7rem;
    background: #e63946;
    color: #fff;
    border-radius: 2px;
    letter-spacing: 0.05em;
    font-weight: 700;
}

.btn-remove:hover {
    background: #c32f3c;
}

.picker-container {
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
    background: #fff;
    padding: 20px;
    border: 1px solid var(--line);
    margin-bottom: 18px;
}

@media (min-width: 576px) {
    .picker-container {
        grid-template-columns: 2fr 1fr auto;
        align-items: end;
    }
}

.qty-control-input {
    width: 80px;
    text-align: center;
    padding: 6px;
    font-size: 0.9rem;
    background: #fff;
}

.grand-total-row {
    font-weight: 700;
}

.grand-total-label {
    text-align: right;
}

.grand-total-value {
    background: var(--carbon);
    color: var(--accent) !important;
    font-size: 1.1rem;
    text-align: right;
}

.stock-badge {
    display: inline-block;
    padding: 2px 8px;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    background: rgba(0,0,0,0.06);
    color: var(--muted);
}

.stock-badge--low {
    background: #fff3cd;
    color: #856404;
}

.stock-badge--out {
    background: #f8d7da;
    color: #721c24;
}

.form-panel {
    max-width: none;
}
</style>
@endpush

@section('content')
<div class="hero">
    <p class="eyebrow">Pesan Banyak Item</p>
    <h1>Buat Pesanan Baru</h1>
</div>

@if($errors->any())
    <p class="alert">{{ $errors->first() }}</p>
@endif

<!-- Product Picker -->
<div class="picker-container">
    <label>Pilih Produk
        <select id="picker-select" style="background:#fff;">
            <option value="">-- Pilih Produk --</option>
            @foreach($products as $p)
            <option value="{{ $p->id_barang }}" data-harga="{{ $p->harga_satuan }}" data-satuan="{{ $p->satuan }}" data-stok="{{ $p->stok_barang }}" {{ $p->stok_barang <= 0 ? 'disabled' : '' }}>
                {{ $p->nama_barang }} ({{ rupiah($p->harga_satuan) }}/{{ $p->satuan }}) — Stok: {{ $p->stok_barang }}
            </option>
            @endforeach
        </select>
    </label>
    <label>Banyaknya
        <input type="number" id="picker-qty" value="1" min="1" style="background:#fff;">
    </label>
    <div>
        <button type="button" id="btn-add-item" class="btn-add">+ Tambah ke Pesanan</button>
    </div>
</div>

<!-- Cart Display -->
<div class="panel" style="margin-bottom: 18px;">
    <h3 style="font-family: var(--font-display); font-size: 1.5rem; text-transform: uppercase; margin-bottom: 12px;">Daftar Item Pesanan</h3>
    <div class="table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga Satuan</th>
                    <th style="width: 100px; text-align: center;">Qty</th>
                    <th>Subtotal</th>
                    <th style="width: 80px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody id="cart-tbody">
                <!-- Populated by JavaScript -->
            </tbody>
            <tfoot>
                <tr class="grand-total-row">
                    <td colspan="3" class="grand-total-label">Total Belanja:</td>
                    <td id="cart-grand-total" class="grand-total-value" colspan="2">Rp 0</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Order Form -->
<div class="form-panel">
    <form action="{{ route('customer.pesanan.store') }}" method="POST" enctype="multipart/form-data" id="order-form">
        @csrf
        
        <!-- Dynamic hidden inputs for items will go here -->
        <div id="hidden-inputs-container"></div>

        <label>Catatan Tambahan (opsional)
            <textarea name="catatan" rows="3" placeholder="Tulis catatan atau request tambahan...">{{ old('catatan') }}</textarea>
        </label>

        <button type="submit" id="btn-submit-order" style="width: 100%; margin-top: 8px;" disabled>
            Pilih Produk Terlebih Dahulu
        </button>
    </form>
</div>

@push('scripts')
<script>
// Lookup table for product info — tracks live available stock
const productsLookup = {
    @foreach($products as $p)
    "{{ $p->id_barang }}": {
        id: "{{ $p->id_barang }}",
        nama: "{{ $p->nama_barang }}",
        harga: {{ $p->harga_satuan }},
        satuan: "{{ $p->satuan }}",
        stokAwal: {{ $p->stok_barang }},  // stok dari DB saat halaman dimuat
        stok: {{ $p->stok_barang }}        // stok sisa (berkurang saat ditambah ke cart)
    },
    @endforeach
};

let cart = [];

function formatRupiah(value) {
    return 'Rp ' + Number(value).toLocaleString('id-ID');
}

// Recalculate available stock for all products based on what's in the cart
function recalcStock() {
    // Reset all stok to stokAwal
    Object.values(productsLookup).forEach(p => { p.stok = p.stokAwal; });
    // Subtract what's in the cart
    cart.forEach(item => {
        const prod = productsLookup[item.id_barang];
        if (prod) prod.stok -= item.banyaknya;
    });
    // Update the picker dropdown to reflect live stock
    updatePickerOptions();
}

function updatePickerOptions() {
    const select = document.getElementById('picker-select');
    Array.from(select.options).forEach(opt => {
        if (!opt.value) return; // skip placeholder
        const prod = productsLookup[opt.value];
        if (!prod) return;
        opt.textContent = `${prod.nama} (${formatRupiah(prod.harga)}/${prod.satuan}) — Stok: ${prod.stok}`;
        opt.disabled = prod.stok <= 0;
    });
}

function stockBadgeHtml(stok, satuan) {
    if (stok <= 0) return `<span class="stock-badge stock-badge--out">Habis</span>`;
    if (stok <= 5) return `<span class="stock-badge stock-badge--low">Sisa ${stok} ${satuan}</span>`;
    return `<span class="stock-badge">Sisa ${stok} ${satuan}</span>`;
}

function renderCart() {
    recalcStock();

    const tbody = document.getElementById('cart-tbody');
    const grandTotalEl = document.getElementById('cart-grand-total');
    const hiddenContainer = document.getElementById('hidden-inputs-container');
    const submitBtn = document.getElementById('btn-submit-order');

    tbody.innerHTML = '';
    hiddenContainer.innerHTML = '';

    if (cart.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="empty" style="text-align: center; padding: 24px; color: var(--muted);">
                    Daftar pesanan kosong. Silakan pilih produk di atas dan klik Tambah.
                </td>
            </tr>
        `;
        grandTotalEl.textContent = 'Rp 0';
        submitBtn.disabled = true;
        submitBtn.textContent = 'Pilih Produk Terlebih Dahulu';
        return;
    }

    let grandTotal = 0;

    cart.forEach((item, index) => {
        const subtotal = item.harga_satuan * item.banyaknya;
        grandTotal += subtotal;

        const prod = productsLookup[item.id_barang];
        const maxQty = prod ? prod.stok + item.banyaknya : item.banyaknya; // max = sisa + yg sudah di cart

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <strong>${item.nama_barang}</strong><br>
                ${stockBadgeHtml(prod ? prod.stok : 0, item.satuan)}
            </td>
            <td>${formatRupiah(item.harga_satuan)} / ${item.satuan}</td>
            <td style="text-align: center;">
                <input type="number" class="qty-control-input" data-index="${index}" value="${item.banyaknya}" min="1" max="${maxQty}">
            </td>
            <td><strong>${formatRupiah(subtotal)}</strong></td>
            <td style="text-align: center;">
                <button type="button" class="btn-remove" data-index="${index}">Hapus</button>
            </td>
        `;
        tbody.appendChild(tr);

        // Hidden inputs for form submission
        const inputId = document.createElement('input');
        inputId.type = 'hidden';
        inputId.name = `items[${index}][id_barang]`;
        inputId.value = item.id_barang;

        const inputQty = document.createElement('input');
        inputQty.type = 'hidden';
        inputQty.name = `items[${index}][banyaknya]`;
        inputQty.value = item.banyaknya;

        hiddenContainer.appendChild(inputId);
        hiddenContainer.appendChild(inputQty);
    });

    grandTotalEl.textContent = formatRupiah(grandTotal);
    submitBtn.disabled = false;
    submitBtn.textContent = `Lanjut ke Pembayaran (${formatRupiah(grandTotal)})`;

    bindCartEvents();
}

function bindCartEvents() {
    document.querySelectorAll('.btn-remove').forEach(btn => {
        btn.addEventListener('click', function() {
            const index = parseInt(this.dataset.index);
            cart.splice(index, 1);
            renderCart();
        });
    });

    document.querySelectorAll('.qty-control-input').forEach(input => {
        input.addEventListener('change', function() {
            const index = parseInt(this.dataset.index);
            let qty = parseInt(this.value);
            const max = parseInt(this.max);

            if (isNaN(qty) || qty < 1) {
                qty = 1;
            } else if (qty > max) {
                alert(`Jumlah pesanan melebihi stok yang tersedia (${max} ${cart[index].satuan})`);
                qty = max;
            }

            this.value = qty;
            cart[index].banyaknya = qty;
            renderCart();
        });
    });
}

// Add item to cart
document.getElementById('btn-add-item').addEventListener('click', function() {
    const select = document.getElementById('picker-select');
    const qtyInput = document.getElementById('picker-qty');
    const productId = select.value;
    let qty = parseInt(qtyInput.value);

    if (!productId) {
        alert('Silakan pilih produk terlebih dahulu.');
        return;
    }

    if (isNaN(qty) || qty < 1) {
        alert('Banyaknya minimal 1.');
        return;
    }

    const prod = productsLookup[productId];
    if (!prod) return;

    const sisaStok = prod.stok; // already accounts for items in cart

    if (sisaStok <= 0) {
        alert('Stok barang sudah habis!');
        return;
    }

    if (qty > sisaStok) {
        alert(`Jumlah pesanan (${qty}) melebihi sisa stok (${sisaStok} ${prod.satuan})`);
        qty = sisaStok;
    }

    // Check if already in cart — just increase qty
    const existingIndex = cart.findIndex(item => item.id_barang === productId);
    if (existingIndex !== -1) {
        cart[existingIndex].banyaknya += qty;
    } else {
        cart.push({
            id_barang: prod.id,
            nama_barang: prod.nama,
            harga_satuan: prod.harga,
            satuan: prod.satuan,
            banyaknya: qty
        });
    }

    // Reset picker
    select.value = '';
    qtyInput.value = 1;

    renderCart();
});

// Initialize cart from old inputs (validation redirection) or query parameters
document.addEventListener('DOMContentLoaded', function() {
    const oldItems = @json(old('items', []));
    const selectedProduct = "{{ $selectedProduct }}";

    if (Array.isArray(oldItems) && oldItems.length > 0) {
        cart = oldItems.map(item => {
            const prod = productsLookup[item.id_barang];
            return {
                id_barang: item.id_barang,
                nama_barang: prod ? prod.nama : 'Produk',
                harga_satuan: prod ? prod.harga : 0,
                satuan: prod ? prod.satuan : '',
                banyaknya: parseInt(item.banyaknya)
            };
        });
    } else if (selectedProduct) {
        const prod = productsLookup[selectedProduct];
        if (prod && prod.stok > 0) {
            cart.push({
                id_barang: prod.id,
                nama_barang: prod.nama,
                harga_satuan: prod.harga,
                satuan: prod.satuan,
                banyaknya: 1
            });
        }
    }

    renderCart();
});
</script>
@endpush
@endsection
