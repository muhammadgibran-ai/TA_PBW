<?php
require_once __DIR__ . '/../master-helper.php';

ensure_barang_gambar_column();
$error = '';

$id_barang = $_GET['id_barang'] ?? '';
if ($id_barang === '') {
    header('Location: barang-lihat.php');
    exit;
}
$id_barang = mysqli_real_escape_string($conn, $id_barang);
$query = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang = '$id_barang'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header('Location: barang-lihat.php');
    exit;
}

if (isset($_POST['proses'])) {
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $stok_barang = (int) $_POST['stok_barang'];
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan']);
    $harga_satuan = (float) $_POST['harga_satuan'];
    [$gambar_barang, $uploadError] = upload_barang_image('gambar_barang', $id_barang, $data['gambar_barang'] ?? '');

    if ($uploadError !== '') {
        $error = $uploadError;
    } else {
        $gambar_barang = mysqli_real_escape_string($conn, $gambar_barang);
        mysqli_query($conn, "UPDATE barang SET nama_barang='$nama_barang', stok_barang='$stok_barang', satuan='$satuan', harga_satuan='$harga_satuan', gambar_barang='$gambar_barang' WHERE id_barang='$id_barang'");
        header('Location: barang-lihat.php');
        exit;
    }
}

master_header('Ubah Barang', 'barang');
?>
<div class="panel">
    <?php if ($error !== '') { ?>
        <div class="alert alert-danger"><?php echo h($error); ?></div>
    <?php } ?>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>ID Barang</label>
            <input type="text" class="form-control" value="<?php echo h($data['id_barang']); ?>" readonly>
        </div>
        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" value="<?php echo h($data['nama_barang']); ?>" required>
        </div>
        <div class="form-row">
            <div class="form-group col-md-4">
                <label>Stok</label>
                <input type="number" name="stok_barang" class="form-control" min="0" value="<?php echo h($data['stok_barang']); ?>" required>
            </div>
            <div class="form-group col-md-4">
                <label>Satuan</label>
                <input type="text" name="satuan" class="form-control" value="<?php echo h($data['satuan']); ?>">
            </div>
            <div class="form-group col-md-4">
                <label>Harga Satuan</label>
                <input type="number" name="harga_satuan" class="form-control" min="0" step="0.01" value="<?php echo h($data['harga_satuan']); ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label>Gambar Barang</label>
            <?php if (!empty($data['gambar_barang'])) { ?>
                <div class="mb-2">
                    <img src="../../<?php echo h($data['gambar_barang']); ?>" alt="<?php echo h($data['nama_barang']); ?>" style="width: 120px; height: 120px; object-fit: cover; border: 1px solid #ddd;">
                </div>
            <?php } ?>
            <input type="file" name="gambar_barang" class="form-control-file" accept="image/jpeg,image/png,image/webp">
            <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="barang-lihat.php">Batal</a>
            <input type="submit" class="btn btn-accent" name="proses" value="Simpan">
        </div>
    </form>
</div>
<?php master_footer(); ?>
