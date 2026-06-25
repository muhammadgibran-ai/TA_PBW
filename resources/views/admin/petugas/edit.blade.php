@extends('layouts.admin') @section('eyebrow', 'Master Data') @section('title', 'Ubah Petugas')
@section('content')
<div class="panel"><form action="{{ route('admin.petugas.update', $petugas->id_petugas) }}" method="POST">@csrf @method('PUT')
    <div class="form-group"><label>ID Petugas</label><input type="text" class="form-control" value="{{ $petugas->id_petugas }}" readonly></div>
    <div class="form-group"><label>Nama Petugas</label><input type="text" name="nama_petugas" class="form-control" value="{{ old('nama_petugas', $petugas->nama_petugas) }}" required></div>
    <div class="text-right"><a class="btn btn-secondary" href="{{ route('admin.petugas.index') }}">Batal</a> <button type="submit" class="btn btn-accent">Simpan</button></div>
</form></div>
@endsection
