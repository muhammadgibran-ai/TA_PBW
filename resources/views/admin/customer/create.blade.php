@extends('layouts.admin') @section('eyebrow', 'Master Data') @section('title', 'Tambah Customer')
@section('content')
<div class="panel"><form action="{{ route('admin.customer.store') }}" method="POST">@csrf
    <div class="form-row">
        <div class="form-group col-md-4"><label>ID Customer</label><input type="text" name="id_customer" class="form-control" value="{{ old('id_customer') }}" required></div>
        <div class="form-group col-md-4"><label>Nama Customer</label><input type="text" name="nama_customer" class="form-control" value="{{ old('nama_customer') }}" required></div>
    </div>
    <div class="text-right"><a class="btn btn-secondary" href="{{ route('admin.customer.index') }}">Batal</a> <button type="submit" class="btn btn-accent">Simpan</button></div>
</form></div>
@endsection
