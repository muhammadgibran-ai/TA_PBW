@extends('layouts.admin') @section('eyebrow', 'Transaksi') @section('title', 'Tambah Faktur')
@section('content')
<div class="panel"><form action="{{ route('admin.faktur.store') }}" method="POST">@csrf
    <div class="form-row">
        <div class="form-group col-md-2"><label>ID Faktur</label><input type="number" name="id_faktur" class="form-control" value="{{ old('id_faktur') }}" required></div>
        <div class="form-group col-md-2"><label>No Faktur</label><input type="text" name="no_faktur" class="form-control" value="{{ old('no_faktur') }}"></div>
        <div class="form-group col-md-2"><label>Tanggal</label><input type="date" name="tanggal_faktur" class="form-control" value="{{ old('tanggal_faktur', date('Y-m-d')) }}" required></div>
        <div class="form-group col-md-3"><label>Supplier</label><select name="id_supplier" class="form-control" required><option value="">Pilih</option>@foreach($suppliers as $s)<option value="{{ $s->id_supplier }}">{{ $s->nama_supplier }}</option>@endforeach</select></div>
        <div class="form-group col-md-3"><label>Petugas</label><select name="id_petugas" class="form-control" required><option value="">Pilih</option>@foreach($petugas as $p)<option value="{{ $p->id_petugas }}">{{ $p->nama_petugas }}</option>@endforeach</select></div>
    </div>
    <div class="text-right"><a class="btn btn-secondary" href="{{ route('admin.faktur.index') }}">Batal</a> <button type="submit" class="btn btn-accent">Simpan</button></div>
</form></div>
@endsection
