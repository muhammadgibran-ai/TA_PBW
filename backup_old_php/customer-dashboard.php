<?php
require_once __DIR__ . '/auth.php';
require_customer();

$user = current_user();
$idUser = (int) $user['id_user'];
$nama = $user['nama_lengkap'] ?? 'Pelanggan';

function rupiah_customer($value)
{
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}

$summary = [
    'total' => 0,
    'menunggu' => 0,
    'selesai' => 0,
];

$summaryQuery = mysqli_query($conn, "SELECT
    COUNT(*) AS total,
    SUM(status = 'Menunggu Konfirmasi') AS menunggu,
    SUM(status = 'Selesai') AS selesai
    FROM pesanan
    WHERE id_user = '$idUser'");

if ($summaryQuery) {
    $summary = array_merge($summary, mysqli_fetch_assoc($summaryQuery) ?: []);
}

$latestOrders = mysqli_query($conn, "SELECT * FROM pesanan WHERE id_user = '$idUser' ORDER BY id_pesanan DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - Depot Telur 36</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="customer-style.css">
</head>
<body>
    <aside class="sidebar">
        <a class="brand" href="customer-dashboard.php">Depot Telur <span>36</span></a>
        <button class="sidebar-toggle" type="button" aria-label="Buka menu" aria-expanded="false" data-sidebar-toggle>
            <span aria-hidden="true"></span>
        </button>
        <a class="side-link active" href="customer-dashboard.php">Dashboard</a>
        <a class="side-link" href="buat-pesanan.php">Buat Pesanan</a>
        <a class="side-link" href="riwayat-pesanan.php">Riwayat Pesanan</a>
        <a class="side-link" href="index.html">Beranda</a>
        <a class="side-link" href="logout.php">Keluar</a>
        <button class="qris-toggle" type="button" aria-expanded="false" data-qris-toggle>QRIS Pembayaran</button>
        <div class="qris-card">
            <span>QRIS Pembayaran</span>
            <img src="images/qris.png" alt="QRIS pembayaran Depot Telur 36">
        </div>
    </aside>
    <main class="content">
        <section class="hero">
            <p class="eyebrow">Area Customer</p>
            <h1>Halo, <?php echo h($nama); ?></h1>
            <p>Ajukan pesanan sembako dari sini. Admin akan cek stok dan konfirmasi sebelum pesanan disiapkan.</p>
            <a class="btn-primary" href="buat-pesanan.php">Buat Pesanan</a>
        </section>

        <section class="stats">
            <article>
                <span>Total Pesanan</span>
                <strong><?php echo h((int) $summary['total']); ?></strong>
            </article>
            <article>
                <span>Menunggu</span>
                <strong><?php echo h((int) $summary['menunggu']); ?></strong>
            </article>
            <article>
                <span>Selesai</span>
                <strong><?php echo h((int) $summary['selesai']); ?></strong>
            </article>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2>Pesanan Terbaru</h2>
                <a href="riwayat-pesanan.php">Lihat semua</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($latestOrders && mysqli_num_rows($latestOrders) > 0) { ?>
                            <?php while ($order = mysqli_fetch_assoc($latestOrders)) { ?>
                                <tr>
                                    <td>#<?php echo h($order['id_pesanan']); ?></td>
                                    <td><?php echo h(date('d/m/Y H:i', strtotime($order['tanggal_pesanan']))); ?></td>
                                    <td><span class="status"><?php echo h($order['status']); ?></span></td>
                                    <td><?php echo h(rupiah_customer($order['total'])); ?></td>
                                    <td><a href="pesanan-detail.php?id_pesanan=<?php echo h($order['id_pesanan']); ?>">Detail</a></td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="5" class="empty">Belum ada pesanan.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <script src="customer-menu.js"></script>
</body>
</html>
