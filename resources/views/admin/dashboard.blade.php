<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Depot Telur 36</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        :root {
            --off-white: #f4f4f0;
            --carbon: #171717;
            --panel: #242424;
            --muted: #77776f;
            --accent: #dfff00;
            --line: rgba(23, 23, 23, 0.12);
            --font-display: 'Barlow Condensed', sans-serif;
            --font-mono: 'Space Mono', monospace;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background:
                linear-gradient(rgba(245, 245, 239, 0.94), rgba(245, 245, 239, 0.97)),
                url('{{ asset("images/Toko1.jpeg") }}') center / cover fixed;
            color: var(--carbon);
            font-family: var(--font-mono);
        }

        .dashboard {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
        }

        aside {
            background: var(--carbon);
            color: var(--off-white);
            padding: 30px 22px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .brand {
            font-family: var(--font-display);
            font-size: 2.2rem;
            font-weight: 900;
            line-height: 0.84;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            margin-bottom: 34px;
        }

        .brand span { color: var(--accent); }

        .side-label {
            color: #a7a7a0;
            font-size: 0.76rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            margin: 24px 0 10px;
        }

        .side-link {
            min-height: 42px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--off-white);
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 10px 12px;
            margin-bottom: 8px;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 0.86rem;
            letter-spacing: 0.08em;
            background: none;
            width: 100%;
            cursor: pointer;
            font-family: var(--font-mono);
        }

        .side-link:hover,
        .side-link.active {
            background: var(--accent);
            color: var(--carbon);
        }

        main { padding: 38px; }

        .hero {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            margin-bottom: 32px;
        }

        .eyebrow {
            color: var(--muted);
            font-size: 0.78rem;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        h1 {
            font-family: var(--font-display);
            font-size: clamp(3.5rem, 9vw, 7rem);
            line-height: 0.82;
            text-transform: uppercase;
            max-width: 720px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 32px;
        }

        .performance-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 32px;
        }

        .stat,
        .menu-card,
        .insight-card,
        .performance-card {
            background: #fff;
            border: 1px solid var(--line);
            box-shadow: 0 20px 60px rgba(23, 23, 23, 0.08);
        }

        .performance-card {
            min-height: 150px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-top: 6px solid var(--carbon);
        }

        .performance-card.alert-card { border-top-color: #b42318; }
        .performance-card.profit { border-top-color: #1f7a4d; }

        .performance-card i {
            font-size: 1.35rem;
            color: var(--muted);
        }

        .performance-card strong {
            display: block;
            font-family: var(--font-display);
            font-size: clamp(2rem, 4vw, 3.2rem);
            line-height: 0.9;
            margin-top: 18px;
        }

        .performance-card span {
            color: var(--muted);
            font-size: 0.76rem;
            letter-spacing: 0.1em;
            line-height: 1.5;
            text-transform: uppercase;
        }

        .chart-card {
            background: #fff;
            border: 1px solid var(--line);
            box-shadow: 0 20px 60px rgba(23, 23, 23, 0.08);
            padding: 22px;
            margin-bottom: 32px;
        }

        .chart-toolbar {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            align-items: flex-start;
            margin-bottom: 22px;
        }

        .chart-toolbar h3 {
            font-family: var(--font-display);
            font-size: 2.2rem;
            line-height: 0.9;
            text-transform: uppercase;
            margin: 0;
        }

        .year-filter {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .year-filter select {
            min-height: 42px;
            border: 1px solid var(--carbon);
            background: #fff;
            color: var(--carbon);
            font: 700 0.86rem var(--font-mono);
            padding: 0 12px;
        }

        .chart-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 22px;
        }

        .chart-summary div {
            border: 1px solid var(--line);
            padding: 14px;
        }

        .chart-summary strong {
            display: block;
            font-family: var(--font-display);
            font-size: 2rem;
            line-height: 0.9;
        }

        .chart-summary span {
            color: var(--muted);
            font-size: 0.74rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .monthly-chart {
            display: grid;
            grid-template-columns: repeat(12, minmax(56px, 1fr));
            gap: 10px;
            align-items: end;
            min-height: 280px;
            overflow-x: auto;
            padding-bottom: 8px;
        }

        .month-column {
            min-width: 56px;
            display: grid;
            gap: 8px;
            align-items: end;
        }

        .bars {
            height: 210px;
            display: flex;
            gap: 5px;
            align-items: end;
            justify-content: center;
            border-bottom: 2px solid var(--carbon);
        }

        .bar {
            width: 14px;
            min-height: 4px;
            background: var(--carbon);
        }

        .bar.profit-bar { background: #1f7a4d; }
        .bar.transactions { background: var(--accent); border: 1px solid var(--carbon); }

        .month-label {
            text-align: center;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .month-values {
            color: var(--muted);
            font-size: 0.68rem;
            line-height: 1.35;
            text-align: center;
        }

        .chart-legend {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-top: 14px;
        }

        .chart-legend span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--muted);
            font-size: 0.78rem;
            text-transform: uppercase;
        }

        .legend-dot {
            width: 12px;
            height: 12px;
            display: inline-block;
            background: var(--carbon);
        }

        .legend-dot.profit-bar { background: #1f7a4d; }
        .legend-dot.transactions { background: var(--accent); border: 1px solid var(--carbon); }

        .stat { padding: 18px; }

        .stat strong {
            display: block;
            font-family: var(--font-display);
            font-size: 3rem;
            line-height: 0.9;
        }

        .stat span {
            color: var(--muted);
            font-size: 0.78rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin: 28px 0 14px;
        }

        .section-title h2 {
            font-family: var(--font-display);
            font-size: 2.2rem;
            text-transform: uppercase;
            margin: 0;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .grid.transactions-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .stock-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.35fr);
            gap: 16px;
            margin-bottom: 32px;
        }

        .insight-card {
            padding: 22px;
            min-height: 280px;
        }

        .insight-head {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: flex-start;
            margin-bottom: 18px;
        }

        .insight-head h3 {
            font-family: var(--font-display);
            font-size: 2rem;
            line-height: 0.9;
            text-transform: uppercase;
            margin: 0;
        }

        .badge-alert {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 42px;
            height: 34px;
            background: #b42318;
            color: #fff;
            font-weight: 700;
        }

        .stock-list { display: grid; gap: 10px; }

        .stock-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 12px;
            align-items: center;
            border-top: 1px solid var(--line);
            padding-top: 10px;
        }

        .stock-row strong { display: block; font-size: 0.92rem; }
        .stock-row span, .empty-state { color: var(--muted); font-size: 0.82rem; line-height: 1.5; }

        .stock-pill {
            min-width: 76px;
            min-height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--carbon);
            color: var(--off-white);
            font-weight: 700;
            text-align: center;
        }

        .fast-row {
            display: grid;
            grid-template-columns: 34px minmax(0, 1fr) auto;
            gap: 12px;
            align-items: center;
            border-top: 1px solid var(--line);
            padding-top: 12px;
        }

        .rank {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--accent);
            color: var(--carbon);
            font-weight: 700;
        }

        .bar-track { height: 8px; background: #e5e5dc; margin-top: 8px; overflow: hidden; }
        .bar-fill { height: 100%; background: var(--carbon); }
        .sold-total { min-width: 84px; text-align: right; font-weight: 700; }

        .menu-card {
            min-height: 230px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .menu-card i { font-size: 2rem; color: var(--carbon); }

        .menu-card h3 {
            font-family: var(--font-display);
            font-size: 2rem;
            line-height: 0.9;
            text-transform: uppercase;
            margin: 18px 0 10px;
        }

        .menu-card p { color: var(--muted); font-size: 0.9rem; line-height: 1.6; }

        .count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 46px;
            height: 34px;
            background: var(--carbon);
            color: var(--off-white);
            font-weight: 700;
        }

        .actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-top: 18px;
        }

        .actions.single { grid-template-columns: 1fr; }

        .btn {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--carbon);
            color: var(--carbon);
            text-decoration: none;
            text-transform: uppercase;
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 0.1em;
        }

        .btn.primary { background: var(--accent); }
        .btn.dark { background: var(--carbon); color: var(--off-white); }

        .alert-msg { margin-bottom: 18px; padding: 14px; background: var(--accent); color: var(--carbon); font-size: .86rem; }
        .alert-msg.error { background: #b42318; color: #fff; }

        @media (max-width: 1040px) {
            .summary,
            .performance-grid,
            .chart-summary,
            .grid,
            .stock-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 760px) {
            .dashboard { grid-template-columns: 1fr; }
            aside { position: static; height: auto; }
            main { padding: 26px; }
            .hero { flex-direction: column; }
            .chart-toolbar { flex-direction: column; }
            .summary,
            .performance-grid,
            .chart-summary,
            .grid,
            .stock-grid,
            .grid.transactions-grid { grid-template-columns: 1fr; }
        }

        @media print {
            aside { display: none; }
            .dashboard { display: block; }
            main { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <aside>
            <div class="brand">Depot Telur <span>36</span></div>
            <a class="side-link active" href="{{ route('admin.dashboard') }}">Dashboard <i class="fa fa-home"></i></a>
            <p class="side-label">Master</p>
            <a class="side-link" href="{{ route('admin.barang.index') }}">Barang <i class="fa fa-angle-right"></i></a>
            <a class="side-link" href="{{ route('admin.customer.index') }}">Customer <i class="fa fa-angle-right"></i></a>
            <a class="side-link" href="{{ route('admin.petugas.index') }}">Petugas <i class="fa fa-angle-right"></i></a>
            <a class="side-link" href="{{ route('admin.supplier.index') }}">Supplier <i class="fa fa-angle-right"></i></a>
            <p class="side-label">Transaksi</p>
            <a class="side-link" href="{{ route('admin.nota.index') }}">Nota <i class="fa fa-angle-right"></i></a>
            <a class="side-link" href="{{ route('admin.faktur.index') }}">Faktur <i class="fa fa-angle-right"></i></a>
            <a class="side-link" href="{{ route('admin.pesanan.index') }}">Pesanan Customer <i class="fa fa-angle-right"></i></a>
            <p class="side-label">Akun</p>
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="side-link">Keluar <i class="fa fa-sign-out"></i></button>
            </form>
        </aside>

        <main>
            @if(session('success'))
                <div class="alert-msg">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert-msg error">{{ session('error') }}</div>
            @endif

            <section class="hero">
                <div>
                    <p class="eyebrow">Selamat datang, Admin</p>
                    <h1>Pusat Navigasi Operasional</h1>
                </div>
                <a class="btn dark" href="{{ route('landing') }}">Beranda</a>
            </section>

            <section class="summary" aria-label="Ringkasan master">
                <div class="stat"><strong>{{ $counts['barang'] }}</strong><span>Barang</span></div>
                <div class="stat"><strong>{{ $counts['customer'] }}</strong><span>Customer</span></div>
                <div class="stat"><strong>{{ $counts['petugas'] }}</strong><span>Petugas</span></div>
                <div class="stat"><strong>{{ $counts['supplier'] }}</strong><span>Supplier</span></div>
            </section>

            <div class="section-title">
                <h2>Ringkasan Performa</h2>
                <span class="eyebrow">Kondisi toko hari ini</span>
            </div>
            <section class="performance-grid" aria-label="Ringkasan performa toko">
                <article class="performance-card">
                    <div>
                        <i class="fa fa-money"></i>
                        <strong>{{ rupiah($todaySales) }}</strong>
                    </div>
                    <span>Total Penjualan Hari Ini</span>
                </article>

                <article class="performance-card">
                    <div>
                        <i class="fa fa-list-alt"></i>
                        <strong>{{ $todayTransactionCount }}</strong>
                    </div>
                    <span>Jumlah Transaksi</span>
                </article>

                <article class="performance-card alert-card">
                    <div>
                        <i class="fa fa-exclamation-triangle"></i>
                        <strong>{{ $lowStockCount }}</strong>
                    </div>
                    <span>Produk Hampir Habis</span>
                </article>

                <article class="performance-card profit">
                    <div>
                        <i class="fa fa-line-chart"></i>
                        <strong>{{ rupiah($estimatedProfit) }}</strong>
                    </div>
                    <span>Laba Estimasi</span>
                </article>
            </section>

            <div class="section-title">
                <h2>Grafik Bulanan</h2>
                <span class="eyebrow">Rentang tahun</span>
            </div>
            <section class="chart-card" aria-label="Visualisasi grafik bulanan">
                <div class="chart-toolbar">
                    <div>
                        <p class="eyebrow">Periode Januari - Desember {{ $selectedYear }}</p>
                        <h3>Performa Per Bulan</h3>
                    </div>
                    <form class="year-filter" action="{{ route('admin.dashboard') }}" method="get">
                        <label class="eyebrow" for="tahun">Tahun</label>
                        <select id="tahun" name="tahun" onchange="this.form.submit()">
                            @foreach($availableYears as $year)
                                <option value="{{ $year }}" {{ $year == $selectedYear ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                @php
                    $annualSales = array_sum($monthlySales);
                    $annualProfit = array_sum($monthlyProfit);
                    $annualTransactions = array_sum($monthlyTransactions);
                    $maxMonthlySales = max($monthlySales);
                    $maxMonthlyProfit = max($monthlyProfit);
                    $maxMonthlyTransactions = max($monthlyTransactions);
                    $monthLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
                @endphp

                <div class="chart-summary">
                    <div><strong>{{ rupiah($annualSales) }}</strong><span>Total Penjualan Tahun Ini</span></div>
                    <div><strong>{{ rupiah($annualProfit) }}</strong><span>Total Laba Estimasi</span></div>
                    <div><strong>{{ $annualTransactions }}</strong><span>Total Transaksi</span></div>
                </div>

                <div class="monthly-chart">
                    @for($month = 1; $month <= 12; $month++)
                        @php
                            $salesHeight = $maxMonthlySales > 0 ? max(4, (int) round(($monthlySales[$month] / $maxMonthlySales) * 210)) : 4;
                            $profitHeight = $maxMonthlyProfit > 0 ? max(4, (int) round(($monthlyProfit[$month] / $maxMonthlyProfit) * 210)) : 4;
                            $transactionHeight = $maxMonthlyTransactions > 0 ? max(4, (int) round(($monthlyTransactions[$month] / $maxMonthlyTransactions) * 210)) : 4;
                        @endphp
                        <div class="month-column">
                            <div class="bars" title="{{ $monthLabels[$month - 1] }}">
                                <span class="bar sales" style="height: {{ $salesHeight }}px;" title="Penjualan: {{ rupiah($monthlySales[$month]) }}"></span>
                                <span class="bar profit-bar" style="height: {{ $profitHeight }}px;" title="Laba: {{ rupiah($monthlyProfit[$month]) }}"></span>
                                <span class="bar transactions" style="height: {{ $transactionHeight }}px;" title="Transaksi: {{ $monthlyTransactions[$month] }}"></span>
                            </div>
                            <div class="month-label">{{ $monthLabels[$month - 1] }}</div>
                            <div class="month-values">
                                {{ rupiah($monthlySales[$month]) }}<br>
                                {{ $monthlyTransactions[$month] }} trx
                            </div>
                        </div>
                    @endfor
                </div>

                <div class="chart-legend">
                    <span><i class="legend-dot"></i> Penjualan</span>
                    <span><i class="legend-dot profit-bar"></i> Laba Estimasi</span>
                    <span><i class="legend-dot transactions"></i> Transaksi</span>
                </div>
            </section>

            <div class="section-title">
                <h2>Manajemen Stok</h2>
                <span class="eyebrow">Low Stock Alert & Fast Moving</span>
            </div>
            <section class="stock-grid" aria-label="Manajemen stok">
                <article class="insight-card">
                    <div class="insight-head">
                        <div>
                            <p class="eyebrow">Stok <= {{ $lowStockLimit }}</p>
                            <h3>Stok Kritis</h3>
                        </div>
                        <span class="badge-alert">{{ count($lowStockItems) }}</span>
                    </div>
                    <div class="stock-list">
                        @if(count($lowStockItems) === 0)
                            <p class="empty-state">Tidak ada barang dengan stok kritis saat ini.</p>
                        @endif
                        @foreach($lowStockItems as $item)
                            <div class="stock-row">
                                <div>
                                    <strong>{{ $item->nama_barang }}</strong>
                                    <span>{{ rupiah($item->harga_satuan) }} per {{ $item->satuan }}</span>
                                </div>
                                <span class="stock-pill">{{ $item->stok_barang }} {{ $item->satuan }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="actions single">
                        <a class="btn dark" href="{{ route('admin.barang.index') }}">Kelola Stok</a>
                    </div>
                </article>

                <article class="insight-card">
                    <div class="insight-head">
                        <div>
                            <p class="eyebrow">Berdasarkan Nota Penjualan</p>
                            <h3>Produk Terlaris</h3>
                        </div>
                        <span class="count">{{ count($fastMovingItems) }}</span>
                    </div>
                    <div class="stock-list">
                        @if(count($fastMovingItems) === 0)
                            <p class="empty-state">Belum ada detail nota untuk menghitung produk terlaris.</p>
                        @endif
                        @foreach($fastMovingItems as $index => $item)
                            @php
                                $sold = (int) $item->total_terjual;
                                $barWidth = $topSold > 0 ? max(8, (int) round(($sold / $topSold) * 100)) : 0;
                            @endphp
                            <div class="fast-row">
                                <span class="rank">{{ $index + 1 }}</span>
                                <div>
                                    <strong>{{ $item->nama_barang }}</strong>
                                    <span>{{ rupiah($item->total_penjualan) }} total penjualan</span>
                                    <div class="bar-track" aria-hidden="true">
                                        <div class="bar-fill" style="width: {{ $barWidth }}%;"></div>
                                    </div>
                                </div>
                                <span class="sold-total">{{ $sold }} {{ $item->satuan }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="actions single">
                        <a class="btn dark" href="{{ route('admin.nota.index') }}">Lihat Nota</a>
                    </div>
                </article>
            </section>

            <div class="section-title">
                <h2>Tabel Master</h2>
                <span class="eyebrow">Barang, Customer, Petugas, Supplier</span>
            </div>
            <section class="grid">
                @php
                    $masterMenus = [
                        ['Barang', 'Data telur dan stok barang', route('admin.barang.index'), route('admin.faktur.create'), $counts['barang'], 'fa-cubes'],
                        ['Customer', 'Data pembeli atau pelanggan', route('admin.customer.index'), route('admin.customer.create'), $counts['customer'], 'fa-users'],
                        ['Petugas', 'Data petugas operasional', route('admin.petugas.index'), route('admin.petugas.create'), $counts['petugas'], 'fa-id-badge'],
                        ['Supplier', 'Data pemasok telur', route('admin.supplier.index'), route('admin.supplier.create'), $counts['supplier'], 'fa-truck'],
                    ];
                @endphp
                @foreach($masterMenus as $menu)
                    <article class="menu-card">
                        <div>
                            <i class="fa {{ $menu[5] }}"></i>
                            <h3>{{ $menu[0] }}</h3>
                            <p>{{ $menu[1] }}</p>
                        </div>
                        <div>
                            <span class="count">{{ $menu[4] }}</span>
                            <div class="actions">
                                <a class="btn dark" href="{{ $menu[2] }}">Lihat</a>
                                <a class="btn primary" href="{{ $menu[3] }}">Tambah</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>

            <div class="section-title">
                <h2>Transaksi</h2>
                <span class="eyebrow">Nota dan Faktur</span>
            </div>
            <section class="grid transactions-grid">
                @php
                    $transactionMenus = [
                        ['Nota', 'Transaksi penjualan', route('admin.nota.index'), $counts['nota'], 'fa-shopping-cart'],
                        ['Faktur', 'Transaksi pembelian', route('admin.faktur.index'), $counts['faktur'], 'fa-file-text-o'],
                        ['Pesanan Customer', 'Permintaan dari akun pelanggan', route('admin.pesanan.index'), $counts['pesanan'], 'fa-inbox'],
                    ];
                @endphp
                @foreach($transactionMenus as $menu)
                    <article class="menu-card">
                        <div>
                            <i class="fa {{ $menu[4] }}"></i>
                            <h3>{{ $menu[0] }}</h3>
                            <p>{{ $menu[1] }}</p>
                        </div>
                        <div>
                            <span class="count">{{ $menu[3] }}</span>
                            <div class="actions single">
                                <a class="btn dark" href="{{ $menu[2] }}">Buka Transaksi</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>
        </main>
    </div>
</body>
</html>
