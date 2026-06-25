<?php
require_once __DIR__ . '/auth.php';
require_customer();

$user = current_user();
$idUser = (int) $user['id_user'];
$idCustomer = ensure_customer_profile($user);
$message = '';
$selectedProduct = trim($_GET['id_barang'] ?? '');

function rupiah_customer_form($value)
{
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}

function upload_bukti_pembayaran($fieldName)
{
    if (empty($_FILES[$fieldName]) || ($_FILES[$fieldName]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['', 'Upload bukti pembayaran terlebih dahulu.'];
    }

    $file = $_FILES[$fieldName];
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['', 'Bukti pembayaran gagal diupload. Coba pilih file lain.'];
    }

    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        return ['', 'Ukuran bukti pembayaran maksimal 2 MB.'];
    }

    $extension = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
    if (!in_array($extension, $allowedExtensions, true)) {
        return ['', 'Format bukti pembayaran harus JPG, PNG, WEBP, atau PDF.'];
    }

    $uploadDir = __DIR__ . '/images/bukti-pembayaran';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $filename = 'bukti-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $extension;
    $destination = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['', 'Bukti pembayaran gagal disimpan.'];
    }

    return ['images/bukti-pembayaran/' . $filename, ''];
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $idBarang = trim($_POST['id_barang'] ?? '');
    $banyaknya = max(1, (int) ($_POST['banyaknya'] ?? 1));
    $catatan = trim($_POST['catatan'] ?? '');

    $barangStmt = mysqli_prepare($conn, 'SELECT id_barang, harga_satuan FROM barang WHERE id_barang = ? LIMIT 1');
    mysqli_stmt_bind_param($barangStmt, 's', $idBarang);
    mysqli_stmt_execute($barangStmt);
    $barang = mysqli_fetch_assoc(mysqli_stmt_get_result($barangStmt));

    if (!$barang) {
        $message = 'Produk tidak ditemukan.';
    } else {
        [$buktiPembayaran, $uploadError] = upload_bukti_pembayaran('bukti_pembayaran');
        if ($uploadError !== '') {
            $message = $uploadError;
        } else {
            $harga = (float) $barang['harga_satuan'];
            $jumlah = $harga * $banyaknya;

            $orderStmt = mysqli_prepare($conn, 'INSERT INTO pesanan (id_user, id_customer, catatan, bukti_pembayaran, total) VALUES (?, ?, ?, ?, ?)');
            mysqli_stmt_bind_param($orderStmt, 'isssd', $idUser, $idCustomer, $catatan, $buktiPembayaran, $jumlah);
            mysqli_stmt_execute($orderStmt);
            $idPesanan = (int) mysqli_insert_id($conn);

            $detailStmt = mysqli_prepare($conn, 'INSERT INTO detail_pesanan (id_pesanan, id_barang, harga_satuan, banyaknya, jumlah) VALUES (?, ?, ?, ?, ?)');
            mysqli_stmt_bind_param($detailStmt, 'isdid', $idPesanan, $idBarang, $harga, $banyaknya, $jumlah);
            mysqli_stmt_execute($detailStmt);

            header('Location: pesanan-detail.php?id_pesanan=' . $idPesanan . '&success=1');
            exit;
        }
    }
}

$products = mysqli_query($conn, 'SELECT id_barang, nama_barang, stok_barang, satuan, harga_satuan FROM barang ORDER BY nama_barang ASC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pesanan - Depot Telur 36</title>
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
        <a class="side-link active" href="buat-pesanan.php">Buat Pesanan</a>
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
            <p class="eyebrow">Pesanan Baru</p>
            <h1>Buat Pesanan</h1>
            <p>Pilih produk dan jumlah. Admin akan menghubungi atau mengubah status pesanan setelah stok dikonfirmasi.</p>
        </section>
        <section class="form-panel" style="margin-top:24px;">
            <?php if ($message !== '') { ?>
                <p class="alert"><?php echo h($message); ?></p>
            <?php } ?>
            <form method="post" enctype="multipart/form-data">
                <label>
                    Produk
                    <select name="id_barang" required>
                        <option value="">Pilih produk</option>
                        <?php while ($product = mysqli_fetch_assoc($products)) { ?>
                            <option value="<?php echo h($product['id_barang']); ?>" <?php echo $selectedProduct === $product['id_barang'] ? 'selected' : ''; ?>>
                                <?php echo h($product['nama_barang']); ?> - <?php echo h(rupiah_customer_form($product['harga_satuan'])); ?> / <?php echo h($product['satuan']); ?> (stok <?php echo h($product['stok_barang']); ?>)
                            </option>
                        <?php } ?>
                    </select>
                </label>
                <label>
                    Jumlah
                    <input type="number" name="banyaknya" min="1" value="1" required>
                </label>
                <label>
                    Catatan
                    <textarea name="catatan" placeholder="Contoh: ambil sore, telur ukuran sedang, atau info tambahan lain."></textarea>
                </label>
                <label>
                    Bukti Pembayaran
                    <input type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf" required>
                </label>
                <button type="submit">Kirim Pesanan</button>
            </form>
        </section>
    </main>
    <script src="customer-menu.js"></script>
</body>
</html>
