<?php
require_once __DIR__ . '/../transaksi-helper.php';

$id_faktur = (int) ($_GET['id_faktur'] ?? 0);
$id_barang = mysqli_real_escape_string($conn, trim($_GET['id_barang'] ?? ''));
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM detail_faktur WHERE id_faktur='$id_faktur' AND id_barang='$id_barang'"));

if (!$data) {
    header("Location: fakturdetail-lihat.php?id_faktur=$id_faktur");
    exit;
}

if (isset($_POST['proses'])) {
    $quantity = (int) $_POST['quantity'];
    $harga_beli = (float) ($_POST['harga_beli'] ?? 0);
    $jumlah = $harga_beli > 0 ? ($harga_beli * $quantity) : 0;

    $old_qty = (int) $data['quantity'];
    $delta = $quantity - $old_qty;

    if ($quantity > 0 && $harga_beli > 0) {
        mysqli_query($conn, "UPDATE detail_faktur SET quantity='$quantity', jumlah='$jumlah' WHERE id_faktur='$id_faktur' AND id_barang='$id_barang'");
        adjust_stok_faktur($id_barang, $delta);
        recalculate_faktur_total($id_faktur);
    }

    header("Location: fakturdetail-lihat.php?id_faktur=$id_faktur");
    exit;
}

transaction_header('Ubah Detail Faktur', 'faktur');
?>
<div class="panel">
    <form action="" method="post">
        <div class="form-group">
            <label>Barang</label>
            <select class="form-control" disabled>
                <?php echo options('barang', 'id_barang', 'nama_barang', $id_barang); ?>
            </select>
        </div>
        <div class="form-group">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control" min="1" value="<?php echo h($data['quantity']); ?>" required>
        </div>
        <div class="form-group">
            <label>Harga Beli / Satuan</label>
            <input type="number" name="harga_beli" class="form-control" min="1" step="0.01" value="<?php echo h(((float) $data['jumlah']) / max(1, (int) $data['quantity'])); ?>" required>
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="fakturdetail-lihat.php?id_faktur=<?php echo h($id_faktur); ?>">Batal</a>
            <input type="submit" class="btn btn-accent" name="proses" value="Simpan">
        </div>
    </form>
</div>
<?php transaction_footer(); ?>
