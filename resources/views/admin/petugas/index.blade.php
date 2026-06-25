@extends('layouts.admin') @section('eyebrow', 'Master Data') @section('title', 'Petugas')
@section('content')
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0">Daftar Petugas</h2><a href="{{ route('admin.petugas.create') }}" class="btn btn-accent">+ Tambah</a></div>
    <div class="table-responsive"><table class="table table-bordered table-striped mb-0"><thead><tr><th>ID</th><th>Nama Petugas</th><th>Aksi</th></tr></thead><tbody>
        @foreach($petugas as $p)
        <tr><td>{{ $p->id_petugas }}</td><td>{{ $p->nama_petugas }}</td><td>
            <a class="btn btn-sm btn-success" href="{{ route('admin.petugas.edit', $p->id_petugas) }}">Ubah</a>
            <form action="{{ route('admin.petugas.destroy', $p->id_petugas) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
        </td></tr>
        @endforeach
    </tbody></table></div>
    <div class="mt-3">
        {!! $petugas->links('pagination::bootstrap-4') !!}
    </div>
</div>
@endsection
