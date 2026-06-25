@extends('layouts.admin') @section('eyebrow', 'Transaksi') @section('title', 'Nota')
@section('content')
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0">Daftar Nota Penjualan</h2><a href="{{ route('admin.nota.create') }}" class="btn btn-accent">+ Tambah</a></div>
    <div class="table-responsive"><table class="table table-bordered table-striped mb-0"><thead><tr><th>ID Nota</th><th>Tanggal</th><th>Customer</th><th>Petugas</th><th>Total</th><th>Aksi</th><th>Detail</th></tr></thead><tbody>
        @foreach($nota as $n)
        <tr>
            <td>{{ $n->id_nota }}</td>
            <td>{{ format_date_display($n->tanggal_nota) }}</td>
            <td>{{ $n->customer->nama_customer ?? '-' }}</td>
            <td>{{ $n->petugas->nama_petugas ?? '-' }}</td>
            <td>{{ rupiah($n->total) }}</td>
            <td>
                <a class="btn btn-sm btn-success" href="{{ route('admin.nota.edit', $n->id_nota) }}">Ubah</a>
                <form action="{{ route('admin.nota.destroy', $n->id_nota) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus nota ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
            </td>
            <td>
                <a class="btn btn-sm btn-secondary" href="{{ route('admin.nota.detail', $n->id_nota) }}">Detail</a>
                <a class="btn btn-sm btn-primary" href="{{ route('admin.nota.cetak', $n->id_nota) }}">Cetak</a>
            </td>
        </tr>
        @endforeach
    </tbody></table></div>
    <div class="mt-3">
        {!! $nota->links('pagination::bootstrap-4') !!}
    </div>
</div>
@endsection
