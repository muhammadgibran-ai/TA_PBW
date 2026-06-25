@extends('layouts.admin')
@section('eyebrow', 'Master Data')
@section('title', 'Ubah Barang')
@section('content')
<div class="panel">
    <form action="{{ route('admin.barang.update', $barang->id_barang) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-group"><label>ID Barang</label><input type="text" class="form-control" value="{{ $barang->id_barang }}" readonly></div>
        <div class="form-row">
            <div class="form-group col-md-4"><label>Nama Barang</label><input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang', $barang->nama_barang) }}" required></div>
            <div class="form-group col-md-4"><label>Satuan</label><input type="text" name="satuan" class="form-control" value="{{ old('satuan', $barang->satuan) }}"></div>
            <div class="form-group col-md-4"><label>Stok</label><input type="number" name="stok_barang" class="form-control" value="{{ old('stok_barang', $barang->stok_barang) }}" min="0" required></div>
            <div class="form-group col-md-4"><label>Harga Jual (Satuan)</label><input type="number" name="harga_satuan" class="form-control" value="{{ old('harga_satuan', $barang->harga_satuan) }}" min="0" step="0.01" required></div>
            <div class="form-group col-md-4"><label>Harga Beli (Modal)</label><input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli', $barang->harga_beli) }}" min="0" step="0.01" required></div>
            <div class="form-group col-md-4"><label>Gambar</label><input type="file" name="gambar_barang" class="form-control" accept="image/*">
                @if($barang->gambar_barang)<img src="{{ asset($barang->gambar_barang) }}" style="width:60px;margin-top:6px;">@endif
            </div>
            <div class="form-group col-md-4">
                <label>Katalog Pelanggan</label>
                <div class="form-check pt-2">
                    <input type="checkbox" name="is_hidden" id="is_hidden" value="1" class="form-check-input" {{ old('is_hidden', $barang->is_hidden) ? 'checked' : '' }}>
                    <label class="form-check-label text-danger font-weight-bold" for="is_hidden" style="cursor: pointer;">
                        Sembunyikan dari Katalog
                    </label>
                </div>
            </div>
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="{{ route('admin.barang.index') }}">Batal</a>
            <button type="submit" class="btn btn-accent">Simpan</button>
        </div>
    </form>
</div>
@endsection
