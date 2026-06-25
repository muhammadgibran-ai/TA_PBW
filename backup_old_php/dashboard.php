<?php
require_once __DIR__ . '/auth.php';
require_admin();
ensure_customer_order_tables();

global $database;

function count_rows($table)
{
    global $conn;
    $allowed = ['barang', 'customer', 'petugas', 'supplier', 'nota', 'faktur', 'pesanan'];

    if (!in_array($table, $allowed, true)) {
        return 0;
    }

    if ($table === 'pesanan') {
        $query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan WHERE admin_hidden = 0");
    } else {
        $query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM `$table`");
    }
    if (!$query) {
        return 0;
    }

    $row = mysqli_fetch_assoc($query);
    return (int) ($row['total'] ?? 0);
}

function rupiah($value)
{
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}

$lowStockLimit = 10;
$lowStockItems = [];
$lowStockQuery = mysqli_query($conn, "SELECT id_barang, nama_barang, stok_barang, satuan, harga_satuan
    FROM barang
    WHERE stok_barang <= '$lowStockLimit'
    ORDER BY stok_barang ASC, nama_barang ASC
    LIMIT 5");

if ($lowStockQuery) {
    while ($row = mysqli_fetch_assoc($lowStockQuery)) {
        $lowStockItems[] = $row;
    }
}

$fastMovingItems = [];
$fastMovingQuery = mysqli_query($conn, "SELECT barang.id_barang, barang.nama_barang, barang.satuan,
        SUM(detail_nota.banyaknya) AS total_terjual,
        SUM(detail_nota.jumlah) AS total_penjualan
    FROM detail_nota
    INNER JOIN barang ON detail_nota.id_barang = barang.id_barang
    GROUP BY barang.id_barang, barang.nama_barang, barang.satuan
    ORDER BY total_terjual DESC, total_penjualan DESC
    LIMIT 5");

if ($fastMovingQuery) {
    while ($row = mysqli_fetch_assoc($fastMovingQuery)) {
        $fastMovingItems[] = $row;
    }
}

$topSold = 0;
foreach ($fastMovingItems as $item) {
    $topSold = max($topSold, (int) $item['total_terjual']);
}

$todaySales = 0;
$todaySalesQuery = mysqli_query($conn, "SELECT COALESCE(SUM(total), 0) AS total_penjualan
    FROM nota
    WHERE tanggal_nota = CURDATE()");
if ($todaySalesQuery) {
    $todaySalesRow = mysqli_fetch_assoc($todaySalesQuery);
    $todaySales = (float) ($todaySalesRow['total_penjualan'] ?? 0);
}

$todayTransactionCount = 0;
$todayTransactionQuery = mysqli_query($conn, "SELECT COUNT(*) AS total_transaksi
    FROM nota
    WHERE tanggal_nota = CURDATE()");
if ($todayTransactionQuery) {
    $todayTransactionRow = mysqli_fetch_assoc($todayTransactionQuery);
    $todayTransactionCount = (int) ($todayTransactionRow['total_transaksi'] ?? 0);
}

$lowStockCount = 0;
$lowStockCountQuery = mysqli_query($conn, "SELECT COUNT(*) AS total_stok_kritis
    FROM barang
    WHERE stok_barang <= '$lowStockLimit'");
if ($lowStockCountQuery) {
    $lowStockCountRow = mysqli_fetch_assoc($lowStockCountQuery);
    $lowStockCount = (int) ($lowStockCountRow['total_stok_kritis'] ?? 0);
}

$estimatedProfit = 0;
$estimatedProfitQuery = mysqli_query($conn, "SELECT COALESCE(SUM(detail_nota.jumlah - (detail_nota.banyaknya * COALESCE(hpp.avg_hpp, barang.harga_satuan * 0.8))), 0) AS laba_estimasi
    FROM detail_nota
    INNER JOIN nota ON detail_nota.id_nota = nota.id_nota
    INNER JOIN barang ON detail_nota.id_barang = barang.id_barang
    LEFT JOIN (
        SELECT id_barang, SUM(jumlah) / NULLIF(SUM(quantity), 0) AS avg_hpp
        FROM detail_faktur
        GROUP BY id_barang
    ) AS hpp ON detail_nota.id_barang = hpp.id_barang
    WHERE nota.tanggal_nota = CURDATE()");
if ($estimatedProfitQuery) {
    $estimatedProfitRow = mysqli_fetch_assoc($estimatedProfitQuery);
    $estimatedProfit = (float) ($estimatedProfitRow['laba_estimasi'] ?? 0);
}

$availableYears = [];
$yearsQuery = mysqli_query($conn, "SELECT DISTINCT YEAR(tanggal_nota) AS tahun FROM nota
    UNION
    SELECT DISTINCT YEAR(tanggal_faktur) AS tahun FROM faktur
    ORDER BY tahun DESC");
if ($yearsQuery) {
    while ($row = mysqli_fetch_assoc($yearsQuery)) {
        if (!empty($row['tahun'])) {
            $availableYears[] = (int) $row['tahun'];
        }
    }
}

if (count($availableYears) === 0) {
    $availableYears[] = (int) date('Y');
}

$selectedYear = (int) ($_GET['tahun'] ?? $availableYears[0]);
if (!in_array($selectedYear, $availableYears, true)) {
    $selectedYear = $availableYears[0];
}

$monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$monthlySales = array_fill(1, 12, 0.0);
$monthlyTransactions = array_fill(1, 12, 0);
$monthlyProfit = array_fill(1, 12, 0.0);

$monthlySalesQuery = mysqli_query($conn, "SELECT MONTH(tanggal_nota) AS bulan,
        COALESCE(SUM(total), 0) AS total_penjualan,
        COUNT(*) AS total_transaksi
    FROM nota
    WHERE YEAR(tanggal_nota) = '$selectedYear'
    GROUP BY MONTH(tanggal_nota)");
if ($monthlySalesQuery) {
    while ($row = mysqli_fetch_assoc($monthlySalesQuery)) {
        $month = (int) $row['bulan'];
        $monthlySales[$month] = (float) $row['total_penjualan'];
        $monthlyTransactions[$month] = (int) $row['total_transaksi'];
    }
}

$monthlyProfitQuery = mysqli_query($conn, "SELECT MONTH(nota.tanggal_nota) AS bulan,
        COALESCE(SUM(detail_nota.jumlah - (detail_nota.banyaknya * COALESCE(hpp.avg_hpp, barang.harga_satuan * 0.8))), 0) AS laba_estimasi
    FROM detail_nota
    INNER JOIN nota ON detail_nota.id_nota = nota.id_nota
    INNER JOIN barang ON detail_nota.id_barang = barang.id_barang
    LEFT JOIN (
        SELECT id_barang, SUM(jumlah) / NULLIF(SUM(quantity), 0) AS avg_hpp
        FROM detail_faktur
        GROUP BY id_barang
    ) AS hpp ON detail_nota.id_barang = hpp.id_barang
    WHERE YEAR(nota.tanggal_nota) = '$selectedYear'
    GROUP BY MONTH(nota.tanggal_nota)");
if ($monthlyProfitQuery) {
    while ($row = mysqli_fetch_assoc($monthlyProfitQuery)) {
        $monthlyProfit[(int) $row['bulan']] = (float) $row['laba_estimasi'];
    }
}

$annualSales = array_sum($monthlySales);
$annualTransactions = array_sum($monthlyTransactions);
$annualProfit = array_sum($monthlyProfit);
$maxMonthlySales = max($monthlySales);
$maxMonthlyProfit = max($monthlyProfit);
$maxMonthlyTransactions = max($monthlyTransactions);

$masterMenus = [
    ['Barang', 'Data telur dan stok barang', 'master/barang/barang-lihat.php', 'master/barang/barang-tambah.php', count_rows('barang'), 'fa-cubes'],
    ['Customer', 'Data pembeli atau pelanggan', 'master/customer/customer-lihat.php', 'master/customer/customer-tambah.php', count_rows('customer'), 'fa-users'],
    ['Petugas', 'Data petugas operasional', 'master/petugas/petugas-lihat.php', 'master/petugas/petugas-tambah.php', count_rows('petugas'), 'fa-id-badge'],
    ['Supplier', 'Data pemasok telur', 'master/supplier/supplier-lihat.php', 'master/supplier/supplier-tambah.php', count_rows('supplier'), 'fa-truck'],
];

$transactionMenus = [
    ['Nota', 'Transaksi penjualan', 'transaksi/nota/nota-lihat.php', count_rows('nota'), 'fa-shopping-cart'],
    ['Faktur', 'Transaksi pembelian', 'transaksi/faktur/faktur-lihat.php', count_rows('faktur'), 'fa-file-text-o'],
    ['Pesanan Customer', 'Permintaan dari akun pelanggan', 'transaksi/pesanan/pesanan-lihat.php', count_rows('pesanan'), 'fa-inbox'],
];
?>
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

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background:
                linear-gradient(rgba(245, 245, 239, 0.94), rgba(245, 245, 239, 0.97)),
                url('images/Toko1.jpeg') center / cover fixed;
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

        .brand span {
            color: var(--accent);
        }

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
        }

        .side-link:hover,
        .side-link.active {
            background: var(--accent);
            color: var(--carbon);
        }

        main {
            padding: 38px;
        }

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

        .performance-card.alert {
            border-top-color: #b42318;
        }

        .performance-card.profit {
            border-top-color: #1f7a4d;
        }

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

        .bar.profit {
            background: #1f7a4d;
        }

        .bar.transactions {
            background: var(--accent);
            border: 1px solid var(--carbon);
        }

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

        .legend-dot.profit {
            background: #1f7a4d;
        }

        .legend-dot.transactions {
            background: var(--accent);
            border: 1px solid var(--carbon);
        }

        .stat {
            padding: 18px;
        }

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

        .grid.transactions {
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

        .stock-list {
            display: grid;
            gap: 10px;
        }

        .stock-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 12px;
            align-items: center;
            border-top: 1px solid var(--line);
            padding-top: 10px;
        }

        .stock-row strong {
            display: block;
            font-size: 0.92rem;
        }

        .stock-row span,
        .empty-state {
            color: var(--muted);
            font-size: 0.82rem;
            line-height: 1.5;
        }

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

        .bar-track {
            height: 8px;
            background: #e5e5dc;
            margin-top: 8px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            background: var(--carbon);
        }

        .sold-total {
            min-width: 84px;
            text-align: right;
            font-weight: 700;
        }

        .menu-card {
            min-height: 230px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .menu-card i {
            font-size: 2rem;
            color: var(--carbon);
        }

        .menu-card h3 {
            font-family: var(--font-display);
            font-size: 2rem;
            line-height: 0.9;
            text-transform: uppercase;
            margin: 18px 0 10px;
        }

        .menu-card p {
            color: var(--muted);
            font-size: 0.9rem;
            line-height: 1.6;
        }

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

        .actions.single {
            grid-template-columns: 1fr;
        }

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

        .btn.primary {
            background: var(--accent);
        }

        .btn.dark {
            background: var(--carbon);
            color: var(--off-white);
        }

        @media (max-width: 1040px) {
            .summary,
            .performance-grid,
            .chart-summary,
            .grid,
            .stock-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .dashboard {
                grid-template-columns: 1fr;
            }

            main {
                padding: 26px;
            }

            .hero {
                flex-direction: column;
            }

            .chart-toolbar {
                flex-direction: column;
            }

            .summary,
            .performance-grid,
            .chart-summary,
            .grid,
            .stock-grid,
            .grid.transactions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <aside>
            <div class="brand">Depot Telur <span>36</span></div>
            <a class="side-link active" href="dashboard.php">Dashboard <i class="fa fa-home"></i></a>
            <p class="side-label">Master</p>
            <?php foreach ($masterMenus as $menu) { ?>
                <a class="side-link" href="<?php echo h($menu[2]); ?>"><?php echo h($menu[0]); ?> <i class="fa fa-angle-right"></i></a>
            <?php } ?>
            <p class="side-label">Transaksi</p>
            <?php foreach ($transactionMenus as $menu) { ?>
                <a class="side-link" href="<?php echo h($menu[2]); ?>"><?php echo h($menu[0]); ?> <i class="fa fa-angle-right"></i></a>
            <?php } ?>
            <p class="side-label">Akun</p>
            <a class="side-link" href="logout.php">Keluar <i class="fa fa-sign-out"></i></a>
        </aside>

        <main>
            <section class="hero">
                <div>
                    <p class="eyebrow">Database aktif: <?php echo h($database); ?></p>
                    <h1>Pusat Navigasi Operasional</h1>
                </div>
                <a class="btn dark" href="index.html">Beranda</a>
            </section>

            <section class="summary" aria-label="Ringkasan master">
                <?php foreach ($masterMenus as $menu) { ?>
                    <div class="stat">
                        <strong><?php echo h($menu[4]); ?></strong>
                        <span><?php echo h($menu[0]); ?></span>
                    </div>
                <?php } ?>
            </section>

            <div class="section-title">
                <h2>Ringkasan Performa</h2>
                <span class="eyebrow">Kondisi toko hari ini</span>
            </div>
            <section class="performance-grid" aria-label="Ringkasan performa toko">
                <article class="performance-card">
                    <div>
                        <i class="fa fa-money"></i>
                        <strong><?php echo h(rupiah($todaySales)); ?></strong>
                    </div>
                    <span>Total Penjualan Hari Ini</span>
                </article>

                <article class="performance-card">
                    <div>
                        <i class="fa fa-list-alt"></i>
                        <strong><?php echo h($todayTransactionCount); ?></strong>
                    </div>
                    <span>Jumlah Transaksi</span>
                </article>

                <article class="performance-card alert">
                    <div>
                        <i class="fa fa-exclamation-triangle"></i>
                        <strong><?php echo h($lowStockCount); ?></strong>
                    </div>
                    <span>Produk Hampir Habis</span>
                </article>

                <article class="performance-card profit">
                    <div>
                        <i class="fa fa-line-chart"></i>
                        <strong><?php echo h(rupiah($estimatedProfit)); ?></strong>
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
                        <p class="eyebrow">Periode Januari - Desember <?php echo h($selectedYear); ?></p>
                        <h3>Performa Per Bulan</h3>
                    </div>
                    <form class="year-filter" action="dashboard.php" method="get">
                        <label class="eyebrow" for="tahun">Tahun</label>
                        <select id="tahun" name="tahun" onchange="this.form.submit()">
                            <?php foreach ($availableYears as $year) { ?>
                                <option value="<?php echo h($year); ?>" <?php echo $year === $selectedYear ? 'selected' : ''; ?>>
                                    <?php echo h($year); ?>
                                </option>
                            <?php } ?>
                        </select>
                        <noscript><button class="btn dark" type="submit">Terapkan</button></noscript>
                    </form>
                </div>

                <div class="chart-summary">
                    <div>
                        <strong><?php echo h(rupiah($annualSales)); ?></strong>
                        <span>Total Penjualan Tahun Ini</span>
                    </div>
                    <div>
                        <strong><?php echo h(rupiah($annualProfit)); ?></strong>
                        <span>Total Laba Estimasi</span>
                    </div>
                    <div>
                        <strong><?php echo h($annualTransactions); ?></strong>
                        <span>Total Transaksi</span>
                    </div>
                </div>

                <div class="monthly-chart">
                    <?php for ($month = 1; $month <= 12; $month++) {
                        $salesHeight = $maxMonthlySales > 0 ? max(4, (int) round(($monthlySales[$month] / $maxMonthlySales) * 210)) : 4;
                        $profitHeight = $maxMonthlyProfit > 0 ? max(4, (int) round(($monthlyProfit[$month] / $maxMonthlyProfit) * 210)) : 4;
                        $transactionHeight = $maxMonthlyTransactions > 0 ? max(4, (int) round(($monthlyTransactions[$month] / $maxMonthlyTransactions) * 210)) : 4;
                    ?>
                        <div class="month-column">
                            <div class="bars" title="<?php echo h($monthLabels[$month - 1]); ?>">
                                <span class="bar sales" style="height: <?php echo h($salesHeight); ?>px;" title="Penjualan: <?php echo h(rupiah($monthlySales[$month])); ?>"></span>
                                <span class="bar profit" style="height: <?php echo h($profitHeight); ?>px;" title="Laba: <?php echo h(rupiah($monthlyProfit[$month])); ?>"></span>
                                <span class="bar transactions" style="height: <?php echo h($transactionHeight); ?>px;" title="Transaksi: <?php echo h($monthlyTransactions[$month]); ?>"></span>
                            </div>
                            <div class="month-label"><?php echo h($monthLabels[$month - 1]); ?></div>
                            <div class="month-values">
                                <?php echo h(rupiah($monthlySales[$month])); ?><br>
                                <?php echo h($monthlyTransactions[$month]); ?> trx
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <div class="chart-legend">
                    <span><i class="legend-dot"></i> Penjualan</span>
                    <span><i class="legend-dot profit"></i> Laba Estimasi</span>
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
                            <p class="eyebrow">Stok <= <?php echo h($lowStockLimit); ?></p>
                            <h3>Stok Kritis</h3>
                        </div>
                        <span class="badge-alert"><?php echo h(count($lowStockItems)); ?></span>
                    </div>

                    <div class="stock-list">
                        <?php if (count($lowStockItems) === 0) { ?>
                            <p class="empty-state">Tidak ada barang dengan stok kritis saat ini.</p>
                        <?php } ?>

                        <?php foreach ($lowStockItems as $item) { ?>
                            <div class="stock-row">
                                <div>
                                    <strong><?php echo h($item['nama_barang']); ?></strong>
                                    <span><?php echo h(rupiah($item['harga_satuan'])); ?> per <?php echo h($item['satuan']); ?></span>
                                </div>
                                <span class="stock-pill"><?php echo h($item['stok_barang']); ?> <?php echo h($item['satuan']); ?></span>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="actions single">
                        <a class="btn dark" href="master/barang/barang-lihat.php">Kelola Stok</a>
                    </div>
                </article>

                <article class="insight-card">
                    <div class="insight-head">
                        <div>
                            <p class="eyebrow">Berdasarkan Nota Penjualan</p>
                            <h3>Produk Terlaris</h3>
                        </div>
                        <span class="count"><?php echo h(count($fastMovingItems)); ?></span>
                    </div>

                    <div class="stock-list">
                        <?php if (count($fastMovingItems) === 0) { ?>
                            <p class="empty-state">Belum ada detail nota untuk menghitung produk terlaris.</p>
                        <?php } ?>

                        <?php foreach ($fastMovingItems as $index => $item) {
                            $sold = (int) $item['total_terjual'];
                            $barWidth = $topSold > 0 ? max(8, (int) round(($sold / $topSold) * 100)) : 0;
                        ?>
                            <div class="fast-row">
                                <span class="rank"><?php echo h($index + 1); ?></span>
                                <div>
                                    <strong><?php echo h($item['nama_barang']); ?></strong>
                                    <span><?php echo h(rupiah($item['total_penjualan'])); ?> total penjualan</span>
                                    <div class="bar-track" aria-hidden="true">
                                        <div class="bar-fill" style="width: <?php echo h($barWidth); ?>%;"></div>
                                    </div>
                                </div>
                                <span class="sold-total"><?php echo h($sold); ?> <?php echo h($item['satuan']); ?></span>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="actions single">
                        <a class="btn dark" href="transaksi/nota/nota-lihat.php">Lihat Nota</a>
                    </div>
                </article>
            </section>

            <div class="section-title">
                <h2>Tabel Master</h2>
                <span class="eyebrow">Barang, Customer, Petugas, Supplier</span>
            </div>
            <section class="grid">
                <?php foreach ($masterMenus as $menu) { ?>
                    <article class="menu-card">
                        <div>
                            <i class="fa <?php echo h($menu[5]); ?>"></i>
                            <h3><?php echo h($menu[0]); ?></h3>
                            <p><?php echo h($menu[1]); ?></p>
                        </div>
                        <div>
                            <span class="count"><?php echo h($menu[4]); ?></span>
                            <div class="actions">
                                <a class="btn dark" href="<?php echo h($menu[2]); ?>">Lihat</a>
                                <a class="btn primary" href="<?php echo h($menu[3]); ?>">Tambah</a>
                            </div>
                        </div>
                    </article>
                <?php } ?>
            </section>

            <div class="section-title">
                <h2>Transaksi</h2>
                <span class="eyebrow">Nota dan Faktur</span>
            </div>
            <section class="grid transactions">
                <?php foreach ($transactionMenus as $menu) { ?>
                    <article class="menu-card">
                        <div>
                            <i class="fa <?php echo h($menu[4]); ?>"></i>
                            <h3><?php echo h($menu[0]); ?></h3>
                            <p><?php echo h($menu[1]); ?></p>
                        </div>
                        <div>
                            <span class="count"><?php echo h($menu[3]); ?></span>
                            <div class="actions single">
                                <a class="btn dark" href="<?php echo h($menu[2]); ?>">Buka Transaksi</a>
                            </div>
                        </div>
                    </article>
                <?php } ?>
            </section>
        </main>
    </div>
</body>
</html>
