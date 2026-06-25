@extends('layouts.customer')
@section('title', 'Dashboard')
@section('content')
<div class="hero">
    <p class="eyebrow">Selamat Datang</p>
    <h1>{{ $user->nama_lengkap }}</h1>
    <p>Kelola pesanan Anda dengan mudah melalui dashboard ini.</p>
    <a class="btn-primary" href="{{ route('customer.pesanan.create') }}">Buat Pesanan Baru</a>
</div>

<div class="stats">
    <article><span>Total Pesanan</span><strong>{{ $summary->total ?? 0 }}</strong></article>
    <article><span>Menunggu</span><strong>{{ $summary->menunggu ?? 0 }}</strong></article>
    <article><span>Selesai</span><strong>{{ $summary->selesai ?? 0 }}</strong></article>
</div>

<div class="panel">
    <div class="panel-head"><h2>Pesanan Terbaru</h2><a href="{{ route('customer.pesanan.index') }}">Lihat Semua →</a></div>
    <div class="table-wrap"><table><thead><tr><th>No</th><th>Tanggal</th><th>Status</th><th>Total</th><th></th></tr></thead><tbody>
        @forelse($latestOrders as $order)
        <tr>
            <td>#{{ $order->id_pesanan }}</td>
            <td>{{ date('d/m/Y', strtotime($order->tanggal_pesanan)) }}</td>
            <td><span class="status">{{ $order->status }}</span></td>
            <td>{{ rupiah($order->total) }}</td>
            <td><a href="{{ route('customer.pesanan.show', $order->id_pesanan) }}">Detail</a></td>
        </tr>
        @empty
        <tr><td colspan="5" class="empty">Belum ada pesanan.</td></tr>
        @endforelse
    </tbody></table></div>
</div>
@endsection
