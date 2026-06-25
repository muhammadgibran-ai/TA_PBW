<?php
require_once __DIR__ . '/../transaksi-helper.php';
ensure_customer_order_tables();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($_POST['action'] ?? '') === 'clean_order') {
    $idPesanan = (int) ($_POST['id_pesanan'] ?? 0);
    if ($idPesanan > 0) {
        $stmt = mysqli_prepare($conn, 'UPDATE pesanan SET admin_hidden = 1 WHERE id_pesanan = ?');
        mysqli_stmt_bind_param($stmt, 'i', $idPesanan);
        mysqli_stmt_execute($stmt);
    }

    header('Location: pesanan-lihat.php');
    exit;
}

$orders = mysqli_query($conn, "SELECT pesanan.*, users.nama_lengkap, users.email, customer.nama_customer
    FROM pesanan
    INNER JOIN users ON pesanan.id_user = users.id_user
    LEFT JOIN customer ON pesanan.id_customer = customer.id_customer
    WHERE pesanan.admin_hidden = 0
    ORDER BY pesanan.id_pesanan DESC");

transaction_header('Pesanan Customer', 'pesanan');
?>
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Daftar Pesanan Masuk</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Nota</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($orders && mysqli_num_rows($orders) > 0) { ?>
                    <?php while ($order = mysqli_fetch_assoc($orders)) { ?>
                        <tr>
                            <td>#<?php echo h($order['id_pesanan']); ?></td>
                            <td><?php echo h(date('d/m/Y H:i', strtotime($order['tanggal_pesanan']))); ?></td>
                            <td>
                                <?php echo h($order['nama_customer'] ?: $order['nama_lengkap']); ?><br>
                                <small><?php echo h($order['email']); ?></small>
                            </td>
                            <td><?php echo h($order['status']); ?></td>
                            <td><?php echo h(rupiah($order['total'])); ?></td>
                            <td>
                                <?php if (!empty($order['id_nota'])) { ?>
                                    <a href="../nota/notadetail-lihat.php?id_nota=<?php echo h($order['id_nota']); ?>">Nota #<?php echo h($order['id_nota']); ?></a>
                                <?php } else { ?>
                                    <span class="text-muted">Belum dibuat</span>
                                <?php } ?>
                            </td>
                            <td>
                                <a class="btn btn-sm btn-primary" href="pesanan-detail.php?id_pesanan=<?php echo h($order['id_pesanan']); ?>">Detail</a>
                                <form method="post" class="d-inline" onsubmit="return confirm('Bersihkan pesanan ini dari daftar admin? Riwayat customer tetap aman.')">
                                    <input type="hidden" name="action" value="clean_order">
                                    <input type="hidden" name="id_pesanan" value="<?php echo h($order['id_pesanan']); ?>">
                                    <button class="btn btn-sm btn-danger" type="submit">Bersihkan</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada pesanan masuk.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php transaction_footer(); ?>
