@extends('layouts.admin') @section('eyebrow', 'Transaksi') @section('title', 'Ubah Nota')
@section('content')
<div class="panel"><form action="{{ route('admin.nota.update', $nota->id_nota) }}" method="POST">@csrf @method('PUT')
    <div class="form-group"><label>ID Nota</label><input type="text" class="form-control" value="{{ $nota->id_nota }}" readonly></div>
    <div class="form-row">
        <div class="form-group col-md-4"><label>Tanggal Nota</label><input type="date" name="tanggal_nota" class="form-control" value="{{ old('tanggal_nota', $nota->tanggal_nota) }}" required></div>
        <div class="form-group col-md-4"><label>Customer</label><select name="id_customer" class="form-control" required>@foreach($customers as $c)<option value="{{ $c->id_customer }}" {{ $c->id_customer == $nota->id_customer ? 'selected' : '' }}>{{ $c->nama_customer }}</option>@endforeach</select></div>
        <div class="form-group col-md-4"><label>Petugas</label><select name="id_petugas" class="form-control" required>@foreach($petugas as $p)<option value="{{ $p->id_petugas }}" {{ $p->id_petugas == $nota->id_petugas ? 'selected' : '' }}>{{ $p->nama_petugas }}</option>@endforeach</select></div>
    </div>
    <div class="text-right"><a class="btn btn-secondary" href="{{ route('admin.nota.index') }}">Batal</a> <button type="submit" class="btn btn-accent">Simpan</button></div>
</form></div>
@endsection
