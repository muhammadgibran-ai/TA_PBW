@extends('layouts.admin') @section('eyebrow', 'Transaksi') @section('title', 'Detail Pesanan')
@section('content')
<div class="panel mb-4">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <p class="eyebrow mb-1">Pesanan #{{ $pesanan->id_pesanan }}</p>
            <h2 class="h5 mb-1">{{ $pesanan->customer->nama_customer ?? $pesanan->user->nama_lengkap ?? '-' }}</h2>
            <p class="text-muted mb-0">{{ $pesanan->user->email ?? '' }} - {{ date('d/m/Y H:i', strtotime($pesanan->tanggal_pesanan)) }}</p>
        </div>
        <a class="btn btn-secondary" href="{{ route('admin.pesanan.index') }}">Kembali</a>
    </div>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label>Status Pesanan</label>
            <form action="{{ route('admin.pesanan.updateStatus', $pesanan->id_pesanan) }}" method="POST" class="d-flex">
                @csrf
                <select name="status" class="form-control mr-2">
                    @foreach($allowedStatus as $s)<option value="{{ $s }}" {{ $s === $pesanan->status ? 'selected' : '' }}>{{ $s }}</option>@endforeach
                </select>
                <button class="btn btn-accent" type="submit">Update</button>
            </form>
        </div>
        <div class="col-md-4 mb-3"><label>Total</label><div class="form-control bg-light">{{ rupiah($pesanan->total) }}</div></div>
        <div class="col-md-4 mb-3"><label>Nota</label><div class="form-control bg-light">
            @if($pesanan->id_nota)<a href="{{ route('admin.nota.detail', $pesanan->id_nota) }}">Nota #{{ $pesanan->id_nota }}</a>@else Belum dibuat @endif
        </div></div>
        <div class="col-md-4 mb-3"><label>Bukti Pembayaran</label><div class="form-control bg-light">
            @if($pesanan->bukti_pembayaran)<a href="{{ asset($pesanan->bukti_pembayaran) }}" target="_blank">Lihat bukti</a>@else Belum ada @endif
        </div></div>
    </div>
    @if(trim($pesanan->catatan ?? '') !== '')<p class="mb-0"><strong>Catatan:</strong> {{ $pesanan->catatan }}</p>@endif
</div>

<div class="panel mb-4">
    <h2 class="h5 mb-3">Item Pesanan</h2>
    <div class="table-responsive"><table class="table table-bordered table-striped mb-0"><thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead><tbody>
        @foreach($details as $d)
        <tr><td>{{ $d->barang->nama_barang ?? '-' }}</td><td>{{ rupiah($d->harga_satuan) }} / {{ $d->barang->satuan ?? '' }}</td><td>{{ $d->banyaknya }}</td><td>{{ rupiah($d->jumlah) }}</td></tr>
        @endforeach
    </tbody></table></div>
</div>

@if(empty($pesanan->id_nota))
<div class="panel">
    <h2 class="h5 mb-3">Jadikan Nota</h2>
    <form action="{{ route('admin.pesanan.convert', $pesanan->id_pesanan) }}" method="POST">@csrf
        <div class="form-row">
            <div class="form-group col-md-6"><label>Petugas</label>
                <select name="id_petugas" class="form-control" required><option value="">Pilih Petugas</option>@foreach($petugasList as $p)<option value="{{ $p->id_petugas }}">{{ $p->nama_petugas }}</option>@endforeach</select>
            </div>
            <div class="form-group col-md-6"><label>ID Nota Otomatis</label><input type="text" class="form-control" value="{{ $nextNotaId }}" readonly></div>
        </div>
        <div class="text-right"><button class="btn btn-accent" type="submit" onclick="return confirm('Jadikan pesanan ini sebagai nota penjualan? Stok barang akan dikurangi.')">Jadikan Nota</button></div>
    </form>
</div>
@endif
@endsection
