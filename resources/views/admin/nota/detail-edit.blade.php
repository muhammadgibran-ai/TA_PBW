@extends('layouts.admin') @section('eyebrow', 'Transaksi') @section('title', 'Ubah Detail Nota')
@section('content')
<div class="panel"><form action="{{ route('admin.nota.detail.update', [$nota->id_nota, $detail->id_barang]) }}" method="POST">@csrf @method('PUT')
    <div class="form-group"><label>Barang</label><input type="text" class="form-control" value="{{ $detail->barang->nama_barang ?? $detail->id_barang }}" readonly></div>
    <div class="form-group"><label>Banyaknya</label><input type="number" name="banyaknya" class="form-control" value="{{ old('banyaknya', $detail->banyaknya) }}" min="1" required></div>
    <div class="text-right"><a class="btn btn-secondary" href="{{ route('admin.nota.detail', $nota->id_nota) }}">Batal</a> <button type="submit" class="btn btn-accent">Simpan</button></div>
</form></div>
@endsection
