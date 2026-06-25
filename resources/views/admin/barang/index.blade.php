@extends('layouts.admin')
@section('eyebrow', 'Master Data')
@section('title', 'Barang')
@section('content')
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Daftar Barang</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0">
            <thead><tr><th>ID</th><th>Gambar</th><th>Nama Barang</th><th>Stok</th><th>Satuan</th><th>Harga Beli</th><th>Harga Jual</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($barang as $b)
                <tr>
                    <td>{{ $b->id_barang }}</td>
                    <td>
                        @if($b->gambar_barang)
                            <img src="{{ asset($b->gambar_barang) }}" alt="{{ $b->nama_barang }}" style="width:54px;height:54px;object-fit:cover;border-radius:4px;">
                        @else <span class="text-muted">-</span> @endif
                    </td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>{{ $b->stok_barang }}</td>
                    <td>{{ $b->satuan }}</td>
                    <td>{{ rupiah($b->harga_beli) }}</td>
                    <td>{{ rupiah($b->harga_satuan) }}</td>
                    <td>
                        @if($b->is_hidden)
                            <span class="badge badge-danger">Sembunyi</span>
                        @else
                            <span class="badge badge-success">Tampil</span>
                        @endif
                    </td>
                    <td>
                        <a class="btn btn-sm btn-success" href="{{ route('admin.barang.edit', $b->id_barang) }}">Ubah</a>
                        <form action="{{ route('admin.barang.destroy', $b->id_barang) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus barang ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {!! $barang->links('pagination::bootstrap-4') !!}
    </div>
</div>
@endsection
