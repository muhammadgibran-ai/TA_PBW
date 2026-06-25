@extends('layouts.admin') @section('eyebrow', 'Transaksi') @section('title', 'Detail Nota')
@section('content')
<div class="panel mb-4">
    <div class="row">
        <div class="col-md-4 mb-3"><p class="eyebrow">No Nota</p><h3>{{ $nota->id_nota }}</h3></div>
        <div class="col-md-4 mb-3"><p class="eyebrow">Tanggal</p><h3>{{ format_date_display($nota->tanggal_nota) }}</h3></div>
        <div class="col-md-4 mb-3"><p class="eyebrow">Customer</p><h3>{{ $nota->customer->nama_customer ?? '-' }}</h3></div>
        <div class="col-md-4 mb-3"><p class="eyebrow">Petugas</p><h3>{{ $nota->petugas->nama_petugas ?? '-' }}</h3></div>
        <div class="col-md-4 mb-3"><p class="eyebrow">Total Harga</p><h3>{{ rupiah($nota->total) }}</h3></div>
        <div class="col-md-4 mb-3"><p class="eyebrow">Jumlah Item</p><h3>{{ $details->count() }}</h3></div>
        <div class="col-12 text-right"><a href="{{ route('admin.nota.detail.create', $nota->id_nota) }}" class="btn btn-accent">+ Tambah Detail</a></div>
    </div>
</div>
<div class="table-responsive">
    <table class="table table-bordered table-striped mb-0"><thead><tr><th>Barang</th><th>Banyaknya</th><th>Satuan</th><th>Harga</th><th>Jumlah</th><th>Aksi</th></tr></thead><tbody>
        @foreach($details as $d)
        <tr>
            <td>{{ $d->barang->nama_barang ?? '-' }}</td><td>{{ $d->banyaknya }}</td><td>{{ $d->barang->satuan ?? '-' }}</td>
            <td>{{ rupiah($d->barang->harga_satuan ?? 0) }}</td><td>{{ rupiah($d->jumlah) }}</td>
            <td>
                <a class="btn btn-sm btn-success" href="{{ route('admin.nota.detail.edit', [$nota->id_nota, $d->id_barang]) }}">Ubah</a>
                <form action="{{ route('admin.nota.detail.destroy', [$nota->id_nota, $d->id_barang]) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
            </td>
        </tr>
        @endforeach
    </tbody></table>
</div>
<div class="text-right mt-3"><a class="btn btn-secondary" href="{{ route('admin.nota.index') }}">Kembali</a> <a class="btn btn-primary" href="{{ route('admin.nota.cetak', $nota->id_nota) }}">Cetak</a></div>
@endsection
