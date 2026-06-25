@extends('layouts.customer') @section('title', 'Detail Pesanan')
@section('content')
<div class="hero"><p class="eyebrow">Pesanan #{{ $pesanan->id_pesanan }}</p><h1>Detail Pesanan</h1></div>

<div class="panel" style="margin-bottom:18px;">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;">
        <div><span style="color:var(--muted);font-size:.78rem;text-transform:uppercase;">Tanggal</span><br><strong>{{ date('d/m/Y H:i', strtotime($pesanan->tanggal_pesanan)) }}</strong></div>
        <div><span style="color:var(--muted);font-size:.78rem;text-transform:uppercase;">Status</span><br><span class="status">{{ $pesanan->status }}</span></div>
        <div><span style="color:var(--muted);font-size:.78rem;text-transform:uppercase;">Total</span><br><strong>{{ rupiah($pesanan->total) }}</strong></div>
    </div>
    @if($pesanan->catatan)<p style="margin-top:14px;color:var(--muted);">Catatan: {{ $pesanan->catatan }}</p>@endif
    @if($pesanan->bukti_pembayaran)<p style="margin-top:8px;"><a href="{{ asset($pesanan->bukti_pembayaran) }}" target="_blank" style="color:var(--accent);">Lihat Bukti Pembayaran</a></p>@endif

    @if($pesanan->status === 'Menunggu Pembayaran')
    <div style="margin-top: 20px; padding: 20px; border: 1px solid var(--accent); background: rgba(0,0,0,0.02); border-radius: 4px;">
        <h3 style="margin-top: 0; color: var(--carbon); font-family: var(--font-display); font-size: 1.25rem;">🔒 Stok Berhasil Dikunci (Booking)</h3>
        <p style="margin-bottom: 14px; font-size: 0.9rem;">
            Stok barang pesanan Anda telah kami amankan. Silakan lakukan pembayaran sebelum waktu habis agar pesanan tidak dibatalkan otomatis.
        </p>
        
        <div style="background: var(--carbon); color: var(--off-white); padding: 25px; border-radius: 4px; margin-bottom: 20px; display: flex; flex-wrap: wrap; justify-content: space-around; align-items: center; gap: 20px; text-align: center;">
            <div style="flex: 1; min-width: 200px;">
                <span style="color: var(--accent); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 8px; font-weight: bold;">Pindai Kode QRIS untuk Membayar</span>
                <img src="{{ asset('images/qris.png') }}" alt="QRIS Pembayaran" style="width: 180px; height: auto; border: 6px solid #fff; border-radius: 4px; display: inline-block; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
            </div>
            <div style="flex: 1; min-width: 200px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                <span style="color: var(--accent); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: bold;">Sisa Waktu Pembayaran</span>
                <strong id="countdown-timer" style="font-size: 3rem; font-family: monospace; display: block; margin-top: 10px; color: var(--off-white); letter-spacing: 0.05em;">30:00</strong>
                <p style="font-size: 0.8rem; color: var(--muted); margin-top: 10px; margin-bottom: 0; max-width: 250px;">
                    Segera lakukan pembayaran sebelum timer habis agar pesanan Anda tidak dibatalkan secara otomatis oleh sistem.
                </p>
            </div>
        </div>

        <form action="{{ route('customer.pesanan.uploadBukti', $pesanan->id_pesanan) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label style="font-weight: bold; display: block; margin-bottom: 8px;">Unggah Bukti Pembayaran (Wajib)
                <input type="file" name="bukti_pembayaran" accept="image/*,.pdf" required style="margin-top: 6px;">
            </label>
            <button type="submit" class="btn-primary" style="margin-top: 10px; width: 100%;">Kirim Bukti Pembayaran</button>
        </form>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const countdownEl = document.getElementById('countdown-timer');
            if (!countdownEl) return;

            const createdTime = {{ strtotime($pesanan->tanggal_pesanan) * 1000 }};
            const targetTime = createdTime + (15 * 60 * 1000);

            function updateTimer() {
                const now = new Date().getTime();
                const distance = targetTime - now;

                if (distance < 0) {
                    countdownEl.textContent = "00:00";
                    countdownEl.style.color = "#e63946";
                    window.location.reload();
                    return;
                }

                const minutes = Math.floor(distance / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                const minStr = String(minutes).padStart(2, '0');
                const secStr = String(seconds).padStart(2, '0');

                countdownEl.textContent = `${minStr}:${secStr}`;

                if (minutes < 5) {
                    countdownEl.style.color = "#e63946";
                }
            }

            updateTimer();
            const timerInterval = setInterval(updateTimer, 1000);
        });
    </script>
    @endpush
    @endif
</div>

<div class="panel">
    <div class="panel-head"><h2>Item Pesanan</h2></div>
    <div class="table-wrap"><table><thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead><tbody>
        @foreach($details as $d)
        <tr><td>{{ $d->barang->nama_barang ?? '-' }}</td><td>{{ rupiah($d->harga_satuan) }} / {{ $d->barang->satuan ?? '' }}</td><td>{{ $d->banyaknya }}</td><td>{{ rupiah($d->jumlah) }}</td></tr>
        @endforeach
    </tbody></table></div>
</div>
<a class="btn-secondary" href="{{ route('customer.pesanan.index') }}">← Kembali ke Riwayat</a>
@endsection
