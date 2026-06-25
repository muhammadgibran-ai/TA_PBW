@extends('layouts.customer') @section('title', 'Riwayat Pesanan')
@section('content')
<div class="hero"><p class="eyebrow">Riwayat</p><h1>Pesanan Anda</h1></div>
<div class="panel">
    <div class="table-wrap"><table><thead><tr><th>No</th><th>Tanggal</th><th>Status</th><th>Total</th><th></th></tr></thead><tbody>
        @forelse($orders as $order)
        <tr>
            <td>#{{ $order->id_pesanan }}</td>
            <td>{{ date('d/m/Y H:i', strtotime($order->tanggal_pesanan)) }}</td>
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
