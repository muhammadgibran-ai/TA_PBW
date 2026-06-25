@extends('layouts.admin') @section('eyebrow', 'Transaksi') @section('title', 'Detail Faktur')
@section('content')
<div class="panel mb-4">
    <div class="row">
        <div class="col-md-2 mb-3"><p class="eyebrow">ID Faktur</p><h3>{{ $faktur->id_faktur }}</h3></div>
        <div class="col-md-2 mb-3"><p class="eyebrow">No Faktur</p><h3>{{ $faktur->no_faktur ?: '-' }}</h3></div>
        <div class="col-md-2 mb-3"><p class="eyebrow">Tanggal</p><h3>{{ format_date_display($faktur->tanggal_faktur) }}</h3></div>
        <div class="col-md-3 mb-3"><p class="eyebrow">Supplier</p><h3>{{ $faktur->supplier->nama_supplier ?? '-' }}</h3></div>
        <div class="col-md-3 mb-3"><p class="eyebrow">Petugas</p><h3>{{ $faktur->petugas->nama_petugas ?? '-' }}</h3></div>
        <div class="col-md-4 mb-3"><p class="eyebrow">Total</p><h3>{{ rupiah($faktur->total) }}</h3></div>
        <div class="col-md-4 mb-3"><p class="eyebrow">Jumlah Item</p><h3>{{ $details->count() }}</h3></div>
        <div class="col-12 text-right"><a href="{{ route('admin.faktur.detail.create', $faktur->id_faktur) }}" class="btn btn-accent">+ Tambah Detail</a></div>
    </div>
</div>
<div class="table-responsive"><table class="table table-bordered table-striped mb-0"><thead><tr><th>Barang</th><th>Quantity</th><th>Jumlah (Rp)</th><th>Aksi</th></tr></thead><tbody>
    @foreach($details as $d)
    <tr><td>{{ $d->barang->nama_barang ?? '-' }}</td><td>{{ $d->quantity }}</td><td>{{ rupiah($d->jumlah) }}</td>
    <td>
        <a class="btn btn-sm btn-success" href="{{ route('admin.faktur.detail.edit', [$faktur->id_faktur, $d->id_barang]) }}">Ubah</a>
        <form action="{{ route('admin.faktur.detail.destroy', [$faktur->id_faktur, $d->id_barang]) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
    </td></tr>
    @endforeach
</tbody></table></div>
<div class="text-right mt-3"><a class="btn btn-secondary" href="{{ route('admin.faktur.index') }}">Kembali</a> <a class="btn btn-primary" href="{{ route('admin.faktur.cetak', $faktur->id_faktur) }}">Cetak</a></div>
@endsection
