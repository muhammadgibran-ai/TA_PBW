@extends('layouts.admin') @section('eyebrow', 'Transaksi') @section('title', 'Ubah Faktur')
@section('content')
<div class="panel"><form action="{{ route('admin.faktur.update', $faktur->id_faktur) }}" method="POST">@csrf @method('PUT')
    <div class="form-group"><label>ID Faktur</label><input type="text" class="form-control" value="{{ $faktur->id_faktur }}" readonly></div>
    <div class="form-row">
        <div class="form-group col-md-3"><label>No Faktur</label><input type="text" name="no_faktur" class="form-control" value="{{ old('no_faktur', $faktur->no_faktur) }}"></div>
        <div class="form-group col-md-3"><label>Tanggal</label><input type="date" name="tanggal_faktur" class="form-control" value="{{ old('tanggal_faktur', $faktur->tanggal_faktur) }}" required></div>
        <div class="form-group col-md-3"><label>Supplier</label><select name="id_supplier" class="form-control" required>@foreach($suppliers as $s)<option value="{{ $s->id_supplier }}" {{ $s->id_supplier == $faktur->id_supplier ? 'selected' : '' }}>{{ $s->nama_supplier }}</option>@endforeach</select></div>
        <div class="form-group col-md-3"><label>Petugas</label><select name="id_petugas" class="form-control" required>@foreach($petugas as $p)<option value="{{ $p->id_petugas }}" {{ $p->id_petugas == $faktur->id_petugas ? 'selected' : '' }}>{{ $p->nama_petugas }}</option>@endforeach</select></div>
    </div>
    <div class="text-right"><a class="btn btn-secondary" href="{{ route('admin.faktur.index') }}">Batal</a> <button type="submit" class="btn btn-accent">Simpan</button></div>
</form></div>
@endsection
