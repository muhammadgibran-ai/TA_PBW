<?php
require_once __DIR__ . '/../transaksi-helper.php';
ensure_customer_order_tables();

$idPesanan = (int) ($_GET['id_pesanan'] ?? 0);
$allowedStatus = ['Menunggu Konfirmasi', 'Diproses', 'Siap Diambil', 'Selesai', 'Dibatalkan'];
$error = '';

function next_nota_id()
{
    global $conn;

    $result = mysqli_query($conn, 'SELECT COALESCE(MAX(id_nota), 0) + 1 AS next_id FROM nota');
    $row = mysqli_fetch_assoc($result);

    return (int) ($row['next_id'] ?? 1);
}

function default_petugas_id()
{
    global $conn;

    $result = mysqli_query($conn, 'SELECT id_petugas FROM petugas ORDER BY id_petugas ASC LIMIT 1');
    $row = mysqli_fetch_assoc($result);

    return $row['id_petugas'] ?? '';
}

function convert_pesanan_to_nota($idPesanan, $idPetugas)
{
    global $conn;

    $idPesanan = (int) $idPesanan;
    $idPetugas = mysqli_real_escape_string($conn, (string) $idPetugas);
    $order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pesanan WHERE id_pesanan = '$idPesanan'"));

    if (!$order) {
        return [false, 'Pesanan tidak ditemukan.'];
    }

    if (!empty($order['id_nota'])) {
        return [true, (int) $order['id_nota']];
    }

    if ($idPetugas === '') {
        return [false, 'Pilih petugas terlebih dahulu.'];
    }

    $petugas = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_petugas FROM petugas WHERE id_petugas = '$idPetugas' LIMIT 1"));
    if (!$petugas) {
        return [false, 'Petugas tidak ditemukan.'];
    }

    $details = mysqli_query($conn, "SELECT * FROM detail_pesanan WHERE id_pesanan = '$idPesanan'");
    if (!$details || mysqli_num_rows($details) === 0) {
        return [false, 'Detail pesanan masih kosong.'];
    }

    $idCustomerValue = (string) ($order['id_customer'] ?? '');
    if ($idCustomerValue === '') {
        $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_user, id_customer, nama_lengkap, username FROM users WHERE id_user = '" . (int) $order['id_user'] . "' LIMIT 1"));
        if ($user) {
            $idCustomerValue = ensure_customer_profile($user);
        }
    }

    if ($idCustomerValue === '') {
        return [false, 'Customer untuk pesanan ini belum valid.'];
    }

    $updateOrderCustomer = mysqli_prepare($conn, 'UPDATE pesanan SET id_customer = ? WHERE id_pesanan = ?');
    mysqli_stmt_bind_param($updateOrderCustomer, 'si', $idCustomerValue, $idPesanan);
    mysqli_stmt_execute($updateOrderCustomer);

    $idNota = next_nota_id();
    $tanggalNota = date('Y-m-d');
    $idCustomer = mysqli_real_escape_string($conn, $idCustomerValue);
    $total = (float) $order['total'];

    mysqli_begin_transaction($conn);

    try {
        mysqli_query($conn, "INSERT INTO nota (id_nota, tanggal_nota, total, id_petugas, id_customer) VALUES ('$idNota', '$tanggalNota', '$total', '$idPetugas', '$idCustomer')");

        while ($detail = mysqli_fetch_assoc($details)) {
            $idBarang = mysqli_real_escape_string($conn, (string) $detail['id_barang']);
            $jumlah = (float) $detail['jumlah'];
            $banyaknya = (int) $detail['banyaknya'];

            mysqli_query($conn, "INSERT INTO detail_nota (id_nota, id_barang, jumlah, banyaknya) VALUES ('$idNota', '$idBarang', '$jumlah', '$banyaknya')");
            adjust_stok_nota($idBarang, $banyaknya);
        }

        recalculate_nota_total($idNota);
        mysqli_query($conn, "UPDATE pesanan SET id_nota = '$idNota', status = 'Selesai' WHERE id_pesanan = '$idPesanan'");
        mysqli_commit($conn);

        return [true, $idNota];
    } catch (Throwable $exception) {
        mysqli_rollback($conn);
        return [false, 'Pesanan gagal dijadikan nota.'];
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_status') {
        $status = $_POST['status'] ?? '';
        if (in_array($status, $allowedStatus, true)) {
            $stmt = mysqli_prepare($conn, 'UPDATE pesanan SET status = ? WHERE id_pesanan = ?');
            mysqli_stmt_bind_param($stmt, 'si', $status, $idPesanan);
            mysqli_stmt_execute($stmt);
        }
        header('Location: pesanan-detail.php?id_pesanan=' . $idPesanan);
        exit;
    }

    if ($action === 'convert_to_nota') {
        [$success, $result] = convert_pesanan_to_nota($idPesanan, $_POST['id_petugas'] ?? '');
        if ($success) {
            header('Location: ../nota/notadetail-lihat.php?id_nota=' . (int) $result . '&from_pesanan=' . $idPesanan);
            exit;
        }
        $error = $result;
    }
}

$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT pesanan.*, users.nama_lengkap, users.email, customer.nama_customer
    FROM pesanan
    INNER JOIN users ON pesanan.id_user = users.id_user
    LEFT JOIN customer ON pesanan.id_customer = customer.id_customer
    WHERE pesanan.id_pesanan = '$idPesanan'"));

if (!$order) {
    header('Location: pesanan-lihat.php');
    exit;
}

$details = mysqli_query($conn, "SELECT detail_pesanan.*, barang.nama_barang, barang.satuan
    FROM detail_pesanan
    INNER JOIN barang ON detail_pesanan.id_barang = barang.id_barang
    WHERE detail_pesanan.id_pesanan = '$idPesanan'");

$defaultPetugas = default_petugas_id();

transaction_header('Detail Pesanan', 'pesanan');
?>
<?php if ($error !== '') { ?>
    <div class="alert alert-danger" role="alert"><?php echo h($error); ?></div>
<?php } ?>

<div class="panel mb-4">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <p class="eyebrow mb-1">Pesanan #<?php echo h($order['id_pesanan']); ?></p>
            <h2 class="h5 mb-1"><?php echo h($order['nama_customer'] ?: $order['nama_lengkap']); ?></h2>
            <p class="text-muted mb-0"><?php echo h($order['email']); ?> - <?php echo h(date('d/m/Y H:i', strtotime($order['tanggal_pesanan']))); ?></p>
        </div>
        <a class="btn btn-secondary" href="pesanan-lihat.php">Kembali</a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label>Status Pesanan</label>
            <form method="post" class="d-flex">
                <input type="hidden" name="action" value="update_status">
                <select name="status" class="form-control mr-2">
                    <?php foreach ($allowedStatus as $status) { ?>
                        <option value="<?php echo h($status); ?>" <?php echo $status === $order['status'] ? 'selected' : ''; ?>><?php echo h($status); ?></option>
                    <?php } ?>
                </select>
                <button class="btn btn-accent" type="submit">Update</button>
            </form>
        </div>
        <div class="col-md-4 mb-3">
            <label>Total</label>
            <div class="form-control bg-light"><?php echo h(rupiah($order['total'])); ?></div>
        </div>
        <div class="col-md-4 mb-3">
            <label>Nota</label>
            <div class="form-control bg-light">
                <?php if (!empty($order['id_nota'])) { ?>
                    <a href="../nota/notadetail-lihat.php?id_nota=<?php echo h($order['id_nota']); ?>">Nota #<?php echo h($order['id_nota']); ?></a>
                <?php } else { ?>
                    Belum dibuat
                <?php } ?>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <label>Bukti Pembayaran</label>
            <div class="form-control bg-light">
                <?php if (!empty($order['bukti_pembayaran'])) { ?>
                    <a href="../../<?php echo h($order['bukti_pembayaran']); ?>" target="_blank" rel="noopener">Lihat bukti</a>
                <?php } else { ?>
                    Belum ada
                <?php } ?>
            </div>
        </div>
    </div>

    <?php if (trim($order['catatan'] ?? '') !== '') { ?>
        <p class="mb-0"><strong>Catatan:</strong> <?php echo h($order['catatan']); ?></p>
    <?php } ?>
</div>

<div class="panel mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Item Pesanan</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0">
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
                        <td><?php echo h(rupiah($detail['harga_satuan'])); ?> / <?php echo h($detail['satuan']); ?></td>
                        <td><?php echo h($detail['banyaknya']); ?></td>
                        <td><?php echo h(rupiah($detail['jumlah'])); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (empty($order['id_nota'])) { ?>
    <div class="panel">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Jadikan Nota</h2>
        </div>
        <form method="post">
            <input type="hidden" name="action" value="convert_to_nota">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Petugas</label>
                    <select name="id_petugas" class="form-control" required>
                        <option value="">Pilih Petugas</option>
                        <?php echo options('petugas', 'id_petugas', 'nama_petugas', $defaultPetugas); ?>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label>ID Nota Otomatis</label>
                    <input type="text" class="form-control" value="<?php echo h(next_nota_id()); ?>" readonly>
                </div>
            </div>
            <div class="text-right">
                <button class="btn btn-accent" type="submit" onclick="return confirm('Jadikan pesanan ini sebagai nota penjualan? Stok barang akan dikurangi.')">Jadikan Nota</button>
            </div>
        </form>
    </div>
<?php } ?>
<?php transaction_footer(); ?>
