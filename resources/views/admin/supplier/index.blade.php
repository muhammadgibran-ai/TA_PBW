@extends('layouts.admin') @section('eyebrow', 'Master Data') @section('title', 'Supplier')
@section('content')
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0">Daftar Supplier</h2><a href="{{ route('admin.supplier.create') }}" class="btn btn-accent">+ Tambah</a></div>
    <div class="table-responsive"><table class="table table-bordered table-striped mb-0"><thead><tr><th>ID</th><th>Nama</th><th>Alamat</th><th>No. Telp</th><th>Aksi</th></tr></thead><tbody>
        @foreach($suppliers as $s)
        <tr><td>{{ $s->id_supplier }}</td><td>{{ $s->nama_supplier }}</td><td>{{ $s->alamat_supplier }}</td><td>{{ $s->no_telp_supplier }}</td><td>
            <a class="btn btn-sm btn-success" href="{{ route('admin.supplier.edit', $s->id_supplier) }}">Ubah</a>
            <form action="{{ route('admin.supplier.destroy', $s->id_supplier) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
        </td></tr>
        @endforeach
    </tbody></table></div>
    <div class="mt-3">
        {!! $suppliers->links('pagination::bootstrap-4') !!}
    </div>
</div>
@endsection
