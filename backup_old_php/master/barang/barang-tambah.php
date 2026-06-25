<?php
require_once __DIR__ . '/../master-helper.php';

ensure_barang_gambar_column();
$error = '';

if (isset($_POST['proses'])) {
    $id_barang = mysqli_real_escape_string($conn, trim($_POST['id_barang']));
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $stok_barang = (int) $_POST['stok_barang'];
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan']);
    $harga_satuan = (float) $_POST['harga_satuan'];
    [$gambar_barang, $uploadError] = upload_barang_image('gambar_barang', $id_barang);

    if ($uploadError !== '') {
        $error = $uploadError;
    } else {
        $gambar_barang = mysqli_real_escape_string($conn, $gambar_barang);
        mysqli_query($conn, "INSERT INTO barang (id_barang, nama_barang, stok_barang, satuan, harga_satuan, gambar_barang) VALUES ('$id_barang', '$nama_barang', '$stok_barang', '$satuan', '$harga_satuan', '$gambar_barang')");
        header('Location: barang-lihat.php');
        exit;
    }
}

master_header('Tambah Barang', 'barang');
?>
<div class="panel">
    <?php if ($error !== '') { ?>
        <div class="alert alert-danger"><?php echo h($error); ?></div>
    <?php } ?>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>ID Barang</label>
            <input type="text" name="id_barang" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" required>
        </div>
        <div class="form-row">
            <div class="form-group col-md-4">
                <label>Stok</label>
                <input type="number" name="stok_barang" class="form-control" min="0" required>
            </div>
            <div class="form-group col-md-4">
                <label>Satuan</label>
                <input type="text" name="satuan" class="form-control" placeholder="kg / rak / butir">
            </div>
            <div class="form-group col-md-4">
                <label>Harga Satuan</label>
                <input type="number" name="harga_satuan" class="form-control" min="0" step="0.01" required>
            </div>
        </div>
        <div class="form-group">
            <label>Gambar Barang</label>
            <input type="file" name="gambar_barang" class="form-control-file" accept="image/jpeg,image/png,image/webp">
            <small class="form-text text-muted">Opsional. Gunakan JPG, PNG, atau WEBP.</small>
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="barang-lihat.php">Batal</a>
            <input type="submit" class="btn btn-accent" name="proses" value="Simpan">
        </div>
    </form>
</div>
<?php master_footer(); ?>
