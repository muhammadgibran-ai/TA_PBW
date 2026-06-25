@extends('layouts.admin')
@section('eyebrow', 'Transaksi')
@section('title', 'Tambah Detail Faktur')
@section('content')
<div class="panel">
    <form action="{{ route('admin.faktur.detail.store', $faktur->id_faktur) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-row">
            <div class="form-group col-md-4">
                <label>Barang</label>
                <select name="id_barang" id="id_barang" class="form-control" required>
                    <option value="">Pilih</option>
                    <option value="NEW_PRODUCT" style="font-weight: bold; color: var(--carbon); background: var(--accent);">-- TAMBAH BARANG BARU --</option>
                    @foreach($barang as $b)
                        <option value="{{ $b->id_barang }}" data-harga-beli="{{ $b->harga_beli }}">{{ $b->nama_barang }} (stok: {{ $b->stok_barang }} {{ $b->satuan }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-4">
                <label>Quantity</label>
                <input type="number" name="quantity" class="form-control" value="{{ old('quantity', 1) }}" min="1" required>
            </div>
            <div class="form-group col-md-4">
                <label>Harga Beli / Satuan (Rp)</label>
                <input type="number" name="harga_beli" id="harga_beli" class="form-control" value="{{ old('harga_beli', 0) }}" min="0" step="0.01" required>
            </div>
        </div>

        <!-- Hidden section for creating a new product -->
        <div id="new-product-fields" style="display: none; border-top: 1px solid var(--line); padding-top: 20px; margin-top: 10px;">
            <h5 class="mb-3 text-uppercase font-weight-bold" style="font-family: var(--font-display); color: var(--muted);">Spesifikasi Barang Baru</h5>
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label>ID Barang Baru</label>
                    <input type="text" name="new_id_barang" id="new_id_barang" class="form-control" value="{{ old('new_id_barang') }}" placeholder="Contoh: Ayam-2">
                </div>
                <div class="form-group col-md-3">
                    <label>Nama Barang Baru</label>
                    <input type="text" name="new_nama_barang" id="new_nama_barang" class="form-control" value="{{ old('new_nama_barang') }}" placeholder="Contoh: Ayam Negeri">
                </div>
                <div class="form-group col-md-3">
                    <label>Satuan</label>
                    <input type="text" name="new_satuan" id="new_satuan" class="form-control" value="{{ old('new_satuan') }}" placeholder="Contoh: ekor / kg">
                </div>
                <div class="form-group col-md-3">
                    <label>Harga Jual (Satuan)</label>
                    <input type="number" name="new_harga_jual" id="new_harga_jual" class="form-control" value="{{ old('new_harga_jual', 0) }}" min="0" step="0.01">
                </div>
            </div>
            <div class="form-row mt-2">
                <div class="form-group col-md-6">
                    <label>Gambar Barang</label>
                    <input type="file" name="new_gambar_barang" id="new_gambar_barang" class="form-control" accept="image/*">
                </div>
                <div class="form-group col-md-6">
                    <label>Katalog Pelanggan</label>
                    <div class="form-check pt-2">
                        <input type="checkbox" name="new_is_hidden" id="new_is_hidden" value="1" class="form-check-input" {{ old('new_is_hidden') ? 'checked' : '' }}>
                        <label class="form-check-label text-danger font-weight-bold" for="new_is_hidden" style="cursor: pointer;">
                            Sembunyikan dari Katalog
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-right mt-3">
            <a class="btn btn-secondary" href="{{ route('admin.faktur.detail', $faktur->id_faktur) }}">Batal</a>
            <button type="submit" class="btn btn-accent">Simpan</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.getElementById('id_barang').addEventListener('change', function() {
        const newProductFields = document.getElementById('new-product-fields');
        const inputs = ['new_id_barang', 'new_nama_barang', 'new_harga_jual'];
        
        if (this.value === 'NEW_PRODUCT') {
            newProductFields.style.display = 'block';
            inputs.forEach(id => {
                document.getElementById(id).setAttribute('required', 'required');
            });
            document.getElementById('harga_beli').value = 0;
        } else {
            newProductFields.style.display = 'none';
            inputs.forEach(id => {
                const el = document.getElementById(id);
                el.removeAttribute('required');
                el.value = '';
            });
            document.getElementById('new_satuan').value = '';
            document.getElementById('new_gambar_barang').value = '';
            document.getElementById('new_is_hidden').checked = false;

            // Auto pre-fill harga_beli from data attribute of selected option
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption) {
                const currentHargaBeli = selectedOption.getAttribute('data-harga-beli');
                if (currentHargaBeli !== null) {
                    document.getElementById('harga_beli').value = parseFloat(currentHargaBeli);
                }
            }
        }
    });

    // Handle old inputs if validation fails on new product fields
    window.addEventListener('DOMContentLoaded', () => {
        const idBarang = document.getElementById('id_barang');
        if (idBarang.value === 'NEW_PRODUCT') {
            idBarang.dispatchEvent(new Event('change'));
        }
    });
</script>
@endpush
@endsection
