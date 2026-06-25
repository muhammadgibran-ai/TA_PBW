<?php
require_once __DIR__ . '/../transaksi-helper.php';

$id_nota = (int) ($_GET['id_nota'] ?? 0);
$nota = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM nota WHERE id_nota='$id_nota'"));

if (!$nota) {
    header('Location: nota-lihat.php');
    exit;
}

$error = '';
if (isset($_POST['proses'])) {
    $id_barang = mysqli_real_escape_string($conn, trim($_POST['id_barang'] ?? ''));
    $banyaknya = (int) $_POST['banyaknya'];

    if ($id_barang === '' || $banyaknya <= 0) {
        $error = 'Pilih barang valid dan masukkan jumlah yang benar.';
    } else {
        $barang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga_satuan FROM barang WHERE id_barang='$id_barang'"));
        $existing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT banyaknya FROM detail_nota WHERE id_nota='$id_nota' AND id_barang='$id_barang'"));
        $old_qty = $existing ? (int) $existing['banyaknya'] : 0;
        $new_qty = $old_qty + $banyaknya;
        $jumlah = $barang ? ((float) $barang['harga_satuan'] * $new_qty) : 0;
        $delta = $banyaknya;

        if ($existing) {
            mysqli_query($conn, "UPDATE detail_nota SET banyaknya='$new_qty', jumlah='$jumlah' WHERE id_nota='$id_nota' AND id_barang='$id_barang'");
        } else {
            mysqli_query($conn, "INSERT INTO detail_nota (id_nota, id_barang, jumlah, banyaknya) VALUES ('$id_nota', '$id_barang', '$jumlah', '$new_qty')");
        }

        adjust_stok_nota($id_barang, $delta);
        recalculate_nota_total($id_nota);

        header("Location: notadetail-lihat.php?id_nota=$id_nota");
        exit;
    }
}

transaction_header('Tambah Detail Nota', 'nota');
?>
<div class="panel">
    <?php if (!empty($error)) { ?>
        <div class="alert alert-danger" role="alert"><?php echo h($error); ?></div>
    <?php } ?>
    <form action="" method="post">
        <div class="form-row">
            <div class="form-group col-md-8">
                <label>Barang</label>
                <select name="id_barang" class="form-control" required>
                    <option value="">Pilih Barang</option>
                    <?php echo options('barang', 'id_barang', 'nama_barang'); ?>
                </select>
            </div>
            <div class="form-group col-md-4">
                <label>Banyaknya</label>
                <input type="number" name="banyaknya" class="form-control" min="1" required>
            </div>
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="notadetail-lihat.php?id_nota=<?php echo h($id_nota); ?>">Batal</a>
            <input type="submit" class="btn btn-accent" name="proses" value="Simpan">
        </div>
    </form>
</div>
<?php transaction_footer(); ?>
