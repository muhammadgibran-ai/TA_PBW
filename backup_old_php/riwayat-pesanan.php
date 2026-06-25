<?php
require_once __DIR__ . '/auth.php';
require_customer();

$user = current_user();
$idUser = (int) $user['id_user'];

function rupiah_riwayat($value)
{
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}

$orders = mysqli_query($conn, "SELECT * FROM pesanan WHERE id_user = '$idUser' ORDER BY id_pesanan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Depot Telur 36</title>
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
        <a class="side-link" href="customer-dashboard.php">Dashboard</a>
        <a class="side-link" href="buat-pesanan.php">Buat Pesanan</a>
        <a class="side-link active" href="riwayat-pesanan.php">Riwayat Pesanan</a>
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
            <p class="eyebrow">Riwayat</p>
            <h1>Pesanan Saya</h1>
            <p>Pantau semua pesanan yang pernah kamu ajukan ke Depot Telur 36.</p>
        </section>
        <section class="panel" style="margin-top:24px;">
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
                        <?php if ($orders && mysqli_num_rows($orders) > 0) { ?>
                            <?php while ($order = mysqli_fetch_assoc($orders)) { ?>
                                <tr>
                                    <td>#<?php echo h($order['id_pesanan']); ?></td>
                                    <td><?php echo h(date('d/m/Y H:i', strtotime($order['tanggal_pesanan']))); ?></td>
                                    <td><span class="status"><?php echo h($order['status']); ?></span></td>
                                    <td><?php echo h(rupiah_riwayat($order['total'])); ?></td>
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
