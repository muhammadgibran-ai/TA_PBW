@extends('layouts.admin')
@section('eyebrow', 'Master Data')
@section('title', 'Tambah Barang')
@section('content')
<div class="panel">
    <form action="{{ route('admin.barang.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-row">
            <div class="form-group col-md-4"><label>ID Barang</label><input type="text" name="id_barang" class="form-control" value="{{ old('id_barang') }}" required></div>
            <div class="form-group col-md-4"><label>Nama Barang</label><input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang') }}" required></div>
            <div class="form-group col-md-4"><label>Satuan</label><input type="text" name="satuan" class="form-control" value="{{ old('satuan') }}"></div>
            <div class="form-group col-md-4"><label>Stok</label><input type="number" name="stok_barang" class="form-control" value="{{ old('stok_barang', 0) }}" min="0" required></div>
            <div class="form-group col-md-4"><label>Harga Jual (Satuan)</label><input type="number" name="harga_satuan" class="form-control" value="{{ old('harga_satuan', 0) }}" min="0" step="0.01" required></div>
            <div class="form-group col-md-4"><label>Harga Beli (Modal)</label><input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli', 0) }}" min="0" step="0.01" required></div>
            <div class="form-group col-md-4"><label>Gambar</label><input type="file" name="gambar_barang" class="form-control" accept="image/*"></div>
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="{{ route('admin.barang.index') }}">Batal</a>
            <button type="submit" class="btn btn-accent">Simpan</button>
        </div>
    </form>
</div>
@endsection
