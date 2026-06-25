@extends('layouts.admin') @section('eyebrow', 'Transaksi') @section('title', 'Tambah Nota')
@section('content')
<div class="panel"><form action="{{ route('admin.nota.store') }}" method="POST">@csrf
    <div class="form-row">
        <div class="form-group col-md-4"><label>ID Nota</label><input type="number" name="id_nota" class="form-control" value="{{ old('id_nota') }}" required></div>
        <div class="form-group col-md-4"><label>Tanggal Nota</label><input type="date" name="tanggal_nota" class="form-control" value="{{ old('tanggal_nota', date('Y-m-d')) }}" required></div>
        <div class="form-group col-md-4"><label>Customer</label><select name="id_customer" class="form-control" required><option value="">Pilih Customer</option>@foreach($customers as $c)<option value="{{ $c->id_customer }}">{{ $c->nama_customer }}</option>@endforeach</select></div>
        <div class="form-group col-md-4"><label>Petugas</label><select name="id_petugas" class="form-control" required><option value="">Pilih Petugas</option>@foreach($petugas as $p)<option value="{{ $p->id_petugas }}">{{ $p->nama_petugas }}</option>@endforeach</select></div>
    </div>
    <div class="text-right"><a class="btn btn-secondary" href="{{ route('admin.nota.index') }}">Batal</a> <button type="submit" class="btn btn-accent">Simpan</button></div>
</form></div>
@endsection
