@extends('layouts.admin') @section('eyebrow', 'Master Data') @section('title', 'Ubah Supplier')
@section('content')
<div class="panel"><form action="{{ route('admin.supplier.update', $supplier->id_supplier) }}" method="POST">@csrf @method('PUT')
    <div class="form-group"><label>ID Supplier</label><input type="text" class="form-control" value="{{ $supplier->id_supplier }}" readonly></div>
    <div class="form-row">
        <div class="form-group col-md-4"><label>Nama Supplier</label><input type="text" name="nama_supplier" class="form-control" value="{{ old('nama_supplier', $supplier->nama_supplier) }}" required></div>
        <div class="form-group col-md-4"><label>No. Telp</label><input type="text" name="no_telp_supplier" class="form-control" value="{{ old('no_telp_supplier', $supplier->no_telp_supplier) }}"></div>
        <div class="form-group col-12"><label>Alamat</label><input type="text" name="alamat_supplier" class="form-control" value="{{ old('alamat_supplier', $supplier->alamat_supplier) }}"></div>
    </div>
    <div class="text-right"><a class="btn btn-secondary" href="{{ route('admin.supplier.index') }}">Batal</a> <button type="submit" class="btn btn-accent">Simpan</button></div>
</form></div>
@endsection
