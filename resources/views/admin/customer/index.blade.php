@extends('layouts.admin')
@section('eyebrow', 'Master Data') @section('title', 'Customer')
@section('content')
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0">Daftar Customer</h2><a href="{{ route('admin.customer.create') }}" class="btn btn-accent">+ Tambah</a></div>
    <div class="table-responsive"><table class="table table-bordered table-striped mb-0"><thead><tr><th>ID</th><th>Nama Customer</th><th>Aksi</th></tr></thead><tbody>
        @foreach($customers as $c)
        <tr><td>{{ $c->id_customer }}</td><td>{{ $c->nama_customer }}</td><td>
            <a class="btn btn-sm btn-success" href="{{ route('admin.customer.edit', $c->id_customer) }}">Ubah</a>
            <form action="{{ route('admin.customer.destroy', $c->id_customer) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
        </td></tr>
        @endforeach
    </tbody></table></div>
    <div class="mt-3">
        {!! $customers->links('pagination::bootstrap-4') !!}
    </div>
</div>
@endsection
