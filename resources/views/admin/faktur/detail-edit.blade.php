@extends('layouts.admin') @section('eyebrow', 'Transaksi') @section('title', 'Ubah Detail Faktur')
@section('content')
<div class="panel"><form action="{{ route('admin.faktur.detail.update', [$faktur->id_faktur, $detail->id_barang]) }}" method="POST">@csrf @method('PUT')
    <div class="form-group"><label>Barang</label><input type="text" class="form-control" value="{{ $detail->barang->nama_barang ?? $detail->id_barang }}" readonly></div>
    <div class="form-row">
        <div class="form-group col-md-6"><label>Quantity</label><input type="number" name="quantity" class="form-control" value="{{ old('quantity', $detail->quantity) }}" min="1" required></div>
        <div class="form-group col-md-6"><label>Harga Beli / Satuan (Rp)</label><input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli', $detail->quantity > 0 ? ($detail->jumlah / $detail->quantity) : 0) }}" min="0" step="0.01" required></div>
    </div>
    <div class="text-right"><a class="btn btn-secondary" href="{{ route('admin.faktur.detail', $faktur->id_faktur) }}">Batal</a> <button type="submit" class="btn btn-accent">Simpan</button></div>
</form></div>
@endsection
