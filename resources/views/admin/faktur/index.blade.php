@extends('layouts.admin') @section('eyebrow', 'Transaksi') @section('title', 'Faktur')
@section('content')
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0">Daftar Faktur Pembelian</h2><a href="{{ route('admin.faktur.create') }}" class="btn btn-accent">+ Tambah</a></div>
    <div class="table-responsive"><table class="table table-bordered table-striped mb-0"><thead><tr><th>ID</th><th>No Faktur</th><th>Tanggal</th><th>Supplier</th><th>Petugas</th><th>Total</th><th>Aksi</th><th>Detail</th></tr></thead><tbody>
        @foreach($faktur as $f)
        <tr>
            <td>{{ $f->id_faktur }}</td><td>{{ $f->no_faktur }}</td><td>{{ format_date_display($f->tanggal_faktur) }}</td>
            <td>{{ $f->supplier->nama_supplier ?? '-' }}</td><td>{{ $f->petugas->nama_petugas ?? '-' }}</td><td>{{ rupiah($f->total) }}</td>
            <td>
                <a class="btn btn-sm btn-success" href="{{ route('admin.faktur.edit', $f->id_faktur) }}">Ubah</a>
                <form action="{{ route('admin.faktur.destroy', $f->id_faktur) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
            </td>
            <td>
                <a class="btn btn-sm btn-secondary" href="{{ route('admin.faktur.detail', $f->id_faktur) }}">Detail</a>
                <a class="btn btn-sm btn-primary" href="{{ route('admin.faktur.cetak', $f->id_faktur) }}">Cetak</a>
            </td>
        </tr>
        @endforeach
    </tbody></table></div>
    <div class="mt-3">
        {!! $faktur->links('pagination::bootstrap-4') !!}
    </div>
</div>
@endsection
