<?php
require_once __DIR__ . '/../transaksi-helper.php';

$id_faktur = (int) ($_GET['id_faktur'] ?? 0);
$faktur = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM faktur WHERE id_faktur='$id_faktur'"));

if (!$faktur) {
    header('Location: faktur-lihat.php');
    exit;
}

$error = '';
if (isset($_POST['proses'])) {
    $id_barang = mysqli_real_escape_string($conn, trim($_POST['id_barang'] ?? ''));
    $quantity = (int) $_POST['quantity'];
    $harga_beli = (float) ($_POST['harga_beli'] ?? 0);

    if ($id_barang === '' || $quantity <= 0 || $harga_beli <= 0) {
        $error = 'Pilih barang valid, masukkan jumlah, dan harga beli yang benar.';
    } else {
        $existing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT quantity, jumlah FROM detail_faktur WHERE id_faktur='$id_faktur' AND id_barang='$id_barang'"));
        $old_qty = $existing ? (int) $existing['quantity'] : 0;
        $new_qty = $old_qty + $quantity;
        $jumlah = ($existing ? (float) $existing['jumlah'] : 0) + ($harga_beli * $quantity);
        $delta = $quantity;

        if ($existing) {
            mysqli_query($conn, "UPDATE detail_faktur SET quantity='$new_qty', jumlah='$jumlah' WHERE id_faktur='$id_faktur' AND id_barang='$id_barang'");
        } else {
            mysqli_query($conn, "INSERT INTO detail_faktur (id_faktur, id_barang, jumlah, quantity) VALUES ('$id_faktur', '$id_barang', '$jumlah', '$new_qty')");
        }

        adjust_stok_faktur($id_barang, $delta);
        recalculate_faktur_total($id_faktur);

        header("Location: fakturdetail-lihat.php?id_faktur=$id_faktur");
        exit;
    }
}

transaction_header('Tambah Detail Faktur', 'faktur');
?>
<div class="panel">
    <?php if (!empty($error)) { ?>
        <div class="alert alert-danger" role="alert"><?php echo h($error); ?></div>
    <?php } ?>
    <form action="" method="post">
        <div class="form-row">
            <div class="form-group col-md-4">
                <label>Barang</label>
                <select name="id_barang" class="form-control" required>
                    <option value="">Pilih Barang</option>
                    <?php echo options('barang', 'id_barang', 'nama_barang'); ?>
                </select>
            </div>
            <div class="form-group col-md-4">
                <label>Quantity</label>
                <input type="number" name="quantity" class="form-control" min="1" required>
            </div>
            <div class="form-group col-md-4">
                <label>Harga Beli / Satuan</label>
                <input type="number" name="harga_beli" class="form-control" min="1" step="0.01" required>
            </div>
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="fakturdetail-lihat.php?id_faktur=<?php echo h($id_faktur); ?>">Batal</a>
            <input type="submit" class="btn btn-accent" name="proses" value="Simpan">
        </div>
    </form>
</div>
<?php transaction_footer(); ?>
