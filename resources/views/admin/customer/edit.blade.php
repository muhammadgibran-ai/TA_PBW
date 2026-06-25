@extends('layouts.admin') @section('eyebrow', 'Master Data') @section('title', 'Ubah Customer')
@section('content')
<div class="panel"><form action="{{ route('admin.customer.update', $customer->id_customer) }}" method="POST">@csrf @method('PUT')
    <div class="form-group"><label>ID Customer</label><input type="text" class="form-control" value="{{ $customer->id_customer }}" readonly></div>
    <div class="form-group"><label>Nama Customer</label><input type="text" name="nama_customer" class="form-control" value="{{ old('nama_customer', $customer->nama_customer) }}" required></div>
    <div class="text-right"><a class="btn btn-secondary" href="{{ route('admin.customer.index') }}">Batal</a> <button type="submit" class="btn btn-accent">Simpan</button></div>
</form></div>
@endsection
