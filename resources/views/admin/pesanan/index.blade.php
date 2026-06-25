@extends('layouts.admin') @section('eyebrow', 'Transaksi') @section('title', 'Pesanan')
@section('content')
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0">Daftar Pesanan Masuk</h2></div>
    <div class="table-responsive"><table class="table table-bordered table-striped mb-0"><thead><tr><th>No</th><th>Tanggal</th><th>Customer</th><th>Status</th><th>Total</th><th>Nota</th><th>Aksi</th></tr></thead><tbody>
        @forelse($pesanan as $p)
        <tr>
            <td>#{{ $p->id_pesanan }}</td>
            <td>{{ date('d/m/Y H:i', strtotime($p->tanggal_pesanan)) }}</td>
            <td>{{ $p->customer->nama_customer ?? $p->user->nama_lengkap ?? '-' }}<br><small>{{ $p->user->email ?? '' }}</small></td>
            <td>{{ $p->status }}</td>
            <td>{{ rupiah($p->total) }}</td>
            <td>
                @if($p->id_nota)<a href="{{ route('admin.nota.detail', $p->id_nota) }}">Nota #{{ $p->id_nota }}</a>
                @else <span class="text-muted">Belum dibuat</span>@endif
            </td>
            <td>
                <a class="btn btn-sm btn-primary" href="{{ route('admin.pesanan.show', $p->id_pesanan) }}">Detail</a>
                <form action="{{ route('admin.pesanan.clean', $p->id_pesanan) }}" method="POST" class="d-inline" onsubmit="return confirm('Bersihkan pesanan ini?')">@csrf<button class="btn btn-sm btn-danger">Bersihkan</button></form>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-muted">Belum ada pesanan masuk.</td></tr>
        @endforelse
    </tbody></table></div>
    <div class="mt-3">
        {!! $pesanan->links('pagination::bootstrap-4') !!}
    </div>
</div>
@endsection
