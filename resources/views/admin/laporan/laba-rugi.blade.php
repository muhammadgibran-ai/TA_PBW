@extends('layouts.admin')
@section('eyebrow', 'Laporan')
@section('title', 'Laporan Laba Rugi')
@section('content')

<!-- Filter Panel -->
<div class="panel mb-4">
    <form action="{{ route('admin.laporan.laba-rugi') }}" method="GET">
        <div class="row align-items-end">
            <div class="col-md-4 form-group mb-0">
                <label for="start_date">Tanggal Mulai</label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div class="col-md-4 form-group mb-0">
                <label for="end_date">Tanggal Selesai</label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div class="col-md-4 mb-0 d-flex gap-2">
                <button type="submit" class="btn btn-accent mr-2" style="flex: 1; min-height: 46px;">Filter <i class="fa fa-filter"></i></button>
                <a href="{{ route('admin.laporan.laba-rugi') }}" class="btn btn-secondary" style="flex: 1; display: inline-flex; align-items: center; justify-content: center; min-height: 46px;">Reset</a>
            </div>
        </div>
    </form>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="panel text-center" style="border-left: 6px solid var(--accent);">
            <div class="text-uppercase text-muted small font-weight-bold mb-1">Total Penjualan (Omset)</div>
            <h3 class="h2 mb-0 font-weight-bold">{{ rupiah($totalSales) }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="panel text-center" style="border-left: 6px solid #6f6f68;">
            <div class="text-uppercase text-muted small font-weight-bold mb-1">Total Modal (HPP)</div>
            <h3 class="h2 mb-0 font-weight-bold">{{ rupiah($totalCost) }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        @php
            $isProfit = $totalProfit >= 0;
            $profitBorderColor = $isProfit ? '#28a745' : '#dc3545';
        @endphp
        <div class="panel text-center" style="border-left: 6px solid {{ $profitBorderColor }};">
            <div class="text-uppercase text-muted small font-weight-bold mb-1">Laba Bersih</div>
            <h3 class="h2 mb-0 font-weight-bold {{ $isProfit ? 'text-success' : 'text-danger' }}">
                {{ $totalProfit < 0 ? '-' : '' }}{{ rupiah(abs($totalProfit)) }}
            </h3>
        </div>
    </div>
</div>

<!-- Report Table -->
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Rincian Laba Rugi per Barang</h2>
        <button class="btn btn-dark btn-sm" onclick="window.print()"><i class="fa fa-print"></i> Cetak Laporan</button>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th class="text-right">Harga Beli</th>
                    <th class="text-right">Harga Jual</th>
                    <th class="text-center">Terjual</th>
                    <th class="text-right">Total Penjualan</th>
                    <th class="text-right">Total Modal</th>
                    <th class="text-right">Laba Bersih</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report as $row)
                    <tr>
                        <td><code>{{ $row->id_barang }}</code></td>
                        <td><strong>{{ $row->nama_barang }}</strong></td>
                        <td>{{ $row->stok_barang }}</td>
                        <td>{{ $row->satuan ?: '-' }}</td>
                        <td class="text-right text-muted">{{ rupiah($row->harga_beli) }}</td>
                        <td class="text-right">{{ rupiah($row->harga_jual) }}</td>
                        <td class="text-center font-weight-bold">{{ $row->total_terjual }}</td>
                        <td class="text-right font-weight-bold">{{ rupiah($row->total_penjualan) }}</td>
                        <td class="text-right text-muted">{{ rupiah($row->total_modal) }}</td>
                        <td class="text-right font-weight-bold {{ $row->laba_bersih >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $row->laba_bersih < 0 ? '-' : '' }}{{ rupiah(abs($row->laba_bersih)) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">Tidak ada data transaksi atau barang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Lecturer / Academic Advisory Callout -->
<div class="panel mt-4" style="border: 2px dashed var(--accent); background: rgba(223, 255, 0, 0.04); color: var(--carbon);">
    <h4 class="font-weight-bold text-uppercase mb-3" style="font-family: var(--font-display); font-size: 1.35rem; letter-spacing: 0.05em;">
        <i class="fa fa-info-circle text-warning mr-2"></i> Solusi Real Case: Manajemen Harga Dinamis Pasar
    </h4>
    <p class="small mb-3">
        Sesuai arahan dosen pengampu, fluktuasi harga beli barang dari supplier dapat mempengaruhi keakuratan nilai laba rugi. Jika harga beli suatu barang berubah, mengganti langsung harga beli pada barang yang sama akan merusak perhitungan laba historis.
    </p>
    <div class="row">
        <div class="col-md-6 small">
            <div class="font-weight-bold text-danger mb-1"><i class="fa fa-times-circle"></i> Skenario Salah (Dicampur):</div>
            <div style="background: rgba(220, 53, 69, 0.05); padding: 10px; border-left: 3px solid #dc3545; font-family: monospace;">
                Ayam-1 (Stok 5 @ 5.000)<br>
                Nota 1 terjual 2 -> Untung: 2.000<br>
                Beli baru, update Ayam-1 (Stok 8 @ 5.500)<br>
                Nota 2 terjual 4 -> Untung: 2.000<br>
                -----------------------------------<br>
                Total Keuntungan Riil: 5.500<br>
                Sistem menghitung: 4.000 (SALAH)
            </div>
        </div>
        <div class="col-md-6 small">
            <div class="font-weight-bold text-success mb-1"><i class="fa fa-check-circle"></i> Skenario Benar (Dibedakan):</div>
            <div style="background: rgba(40, 167, 69, 0.05); padding: 10px; border-left: 3px solid #28a745; font-family: monospace;">
                Ayam-1 (Stok 5 @ 5.000)<br>
                Nota 1 terjual 2 -> Untung: 2.000<br>
                Beli baru, buat Ayam-2 (Stok 5 @ 5.500)<br>
                Nota 2 terjual 3 (Ayam-1) & 1 (Ayam-2)<br>
                -----------------------------------<br>
                Total Keuntungan Riil: 5.500<br>
                Sistem menghitung: 5.500 (AKURAT)
            </div>
        </div>
    </div>
    <p class="small mt-3 mb-0 font-italic">
        * <strong>Rekomendasi Operasional:</strong> Gunakan akhiran batch (seperti `-1`, `-2` atau `-A`, `-B`) pada kolom ID Barang saat mendaftarkan barang baru dengan harga beli yang berbeda dari supplier.
    </p>
</div>

@endsection
