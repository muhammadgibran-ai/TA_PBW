@extends('layouts.admin') @section('eyebrow', 'Master Data') @section('title', 'Tambah Petugas')
@section('content')
<div class="panel"><form action="{{ route('admin.petugas.store') }}" method="POST">@csrf
    <div class="form-row">
        <div class="form-group col-md-4"><label>ID Petugas</label><input type="text" name="id_petugas" class="form-control" value="{{ old('id_petugas') }}" required></div>
        <div class="form-group col-md-4"><label>Nama Petugas</label><input type="text" name="nama_petugas" class="form-control" value="{{ old('nama_petugas') }}" required></div>
    </div>
    <div class="text-right"><a class="btn btn-secondary" href="{{ route('admin.petugas.index') }}">Batal</a> <button type="submit" class="btn btn-accent">Simpan</button></div>
</form></div>
@endsection
