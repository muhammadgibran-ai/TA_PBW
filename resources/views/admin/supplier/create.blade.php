@extends('layouts.admin') @section('eyebrow', 'Master Data') @section('title', 'Tambah Supplier')
@section('content')
<div class="panel"><form action="{{ route('admin.supplier.store') }}" method="POST">@csrf
    <div class="form-row">
        <div class="form-group col-md-4"><label>ID Supplier</label><input type="text" name="id_supplier" class="form-control" value="{{ old('id_supplier') }}" required></div>
        <div class="form-group col-md-4"><label>Nama Supplier</label><input type="text" name="nama_supplier" class="form-control" value="{{ old('nama_supplier') }}" required></div>
        <div class="form-group col-md-4"><label>No. Telp</label><input type="text" name="no_telp_supplier" class="form-control" value="{{ old('no_telp_supplier') }}"></div>
        <div class="form-group col-12"><label>Alamat</label><input type="text" name="alamat_supplier" class="form-control" value="{{ old('alamat_supplier') }}"></div>
    </div>
    <div class="text-right"><a class="btn btn-secondary" href="{{ route('admin.supplier.index') }}">Batal</a> <button type="submit" class="btn btn-accent">Simpan</button></div>
</form></div>
@endsection
