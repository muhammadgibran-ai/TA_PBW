<?php
require_once __DIR__ . '/auth.php';
require_customer();

$user = current_user();
$idUser = (int) $user['id_user'];
$idPesanan = (int) ($_GET['id_pesanan'] ?? 0);

function rupiah_detail_customer($value)
{
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}

$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pesanan WHERE id_pesanan = '$idPesanan' AND id_user = '$idUser'"));
if (!$order) {
    header('Location: riwayat-pesanan.php');
    exit;
}

$details = mysqli_query($conn, "SELECT detail_pesanan.*, barang.nama_barang, barang.satuan
    FROM detail_pesanan
    INNER JOIN barang ON detail_pesanan.id_barang = barang.id_barang
    WHERE detail_pesanan.id_pesanan = '$idPesanan'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Depot Telur 36</title>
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
            <p class="eyebrow">Detail Pesanan</p>
            <h1>#<?php echo h($order['id_pesanan']); ?></h1>
            <p>Status pesanan: <?php echo h($order['status']); ?></p>
        </section>
        <?php if (isset($_GET['success'])) { ?>
            <p class="alert" style="margin-top:24px;">Pesanan berhasil dikirim. Tunggu konfirmasi admin.</p>
        <?php } ?>
        <section class="panel" style="margin-top:24px;">
            <div class="panel-head">
                <h2>Item Pesanan</h2>
                <span class="status"><?php echo h($order['status']); ?></span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($detail = mysqli_fetch_assoc($details)) { ?>
                            <tr>
                                <td><?php echo h($detail['nama_barang']); ?></td>
                                <td><?php echo h(rupiah_detail_customer($detail['harga_satuan'])); ?> / <?php echo h($detail['satuan']); ?></td>
                                <td><?php echo h($detail['banyaknya']); ?></td>
                                <td><?php echo h(rupiah_detail_customer($detail['jumlah'])); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <p style="margin-top:18px;"><strong>Total:</strong> <?php echo h(rupiah_detail_customer($order['total'])); ?></p>
            <?php if (trim($order['catatan'] ?? '') !== '') { ?>
                <p style="margin-top:12px;"><strong>Catatan:</strong> <?php echo h($order['catatan']); ?></p>
            <?php } ?>
            <?php if (trim($order['bukti_pembayaran'] ?? '') !== '') { ?>
                <p style="margin-top:12px;"><strong>Bukti Pembayaran:</strong> <a href="<?php echo h($order['bukti_pembayaran']); ?>" target="_blank" rel="noopener">Lihat bukti</a></p>
            <?php } ?>
            <a class="btn-secondary" href="riwayat-pesanan.php">Kembali</a>
        </section>
    </main>
    <script src="customer-menu.js"></script>
</body>
</html>
