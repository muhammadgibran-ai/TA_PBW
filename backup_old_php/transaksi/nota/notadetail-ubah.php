<?php
require_once __DIR__ . '/../transaksi-helper.php';

$id_nota = (int) ($_GET['id_nota'] ?? 0);
$id_barang = mysqli_real_escape_string($conn, trim($_GET['id_barang'] ?? ''));
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM detail_nota WHERE id_nota='$id_nota' AND id_barang='$id_barang'"));

if (!$data) {
    header("Location: notadetail-lihat.php?id_nota=$id_nota");
    exit;
}

if (isset($_POST['proses'])) {
    $banyaknya = (int) $_POST['banyaknya'];
    if ($banyaknya <= 0) {
        $error = 'Masukkan jumlah yang benar.';
    } else {
        $barang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga_satuan FROM barang WHERE id_barang='$id_barang'"));
        $jumlah = $barang ? ((float) $barang['harga_satuan'] * $banyaknya) : 0;

        $old_qty = (int) $data['banyaknya'];
        $delta = $banyaknya - $old_qty;

        mysqli_query($conn, "UPDATE detail_nota SET banyaknya='$banyaknya', jumlah='$jumlah' WHERE id_nota='$id_nota' AND id_barang='$id_barang'");
        adjust_stok_nota($id_barang, $delta);
        recalculate_nota_total($id_nota);

        header("Location: notadetail-lihat.php?id_nota=$id_nota");
        exit;
    }

    header("Location: notadetail-lihat.php?id_nota=$id_nota");
    exit;
}

transaction_header('Ubah Detail Nota', 'nota');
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
            <label>Banyaknya</label>
            <input type="number" name="banyaknya" class="form-control" min="1" value="<?php echo h($data['banyaknya']); ?>" required>
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="notadetail-lihat.php?id_nota=<?php echo h($id_nota); ?>">Batal</a>
            <input type="submit" class="btn btn-accent" name="proses" value="Simpan">
        </div>
    </form>
</div>
<?php transaction_footer(); ?>
