@extends('layouts.admin') @section('eyebrow', 'Transaksi') @section('title', 'Tambah Detail Nota')
@section('content')
<div class="panel"><form action="{{ route('admin.nota.detail.store', $nota->id_nota) }}" method="POST">@csrf
    <div class="form-row">
        <div class="form-group col-md-6"><label>Barang</label><select name="id_barang" class="form-control" required><option value="">Pilih Barang</option>@foreach($barang as $b)<option value="{{ $b->id_barang }}">{{ $b->nama_barang }} ({{ $b->satuan }} - {{ rupiah($b->harga_satuan) }})</option>@endforeach</select></div>
        <div class="form-group col-md-6"><label>Banyaknya</label><input type="number" name="banyaknya" class="form-control" value="{{ old('banyaknya', 1) }}" min="1" required></div>
    </div>
    <div class="text-right"><a class="btn btn-secondary" href="{{ route('admin.nota.detail', $nota->id_nota) }}">Batal</a> <button type="submit" class="btn btn-accent">Simpan</button></div>
</form></div>
@endsection
