<?php
require_once __DIR__ . '/../master-helper.php';

$id_supplier = $_GET['id_supplier'] ?? '';
if ($id_supplier === '') {
    header('Location: supplier-lihat.php');
    exit;
}
$id_supplier = mysqli_real_escape_string($conn, $id_supplier);
$query = mysqli_query($conn, "SELECT * FROM supplier WHERE id_supplier = '$id_supplier'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header('Location: supplier-lihat.php');
    exit;
}

if (isset($_POST['proses'])) {
    $nama_supplier = mysqli_real_escape_string($conn, $_POST['nama_supplier']);
    $alamat_supplier = mysqli_real_escape_string($conn, $_POST['alamat_supplier']);
    $no_telp_supplier = mysqli_real_escape_string($conn, $_POST['no_telp_supplier']);

    mysqli_query($conn, "UPDATE supplier SET nama_supplier='$nama_supplier', alamat_supplier='$alamat_supplier', no_telp_supplier='$no_telp_supplier' WHERE id_supplier='$id_supplier'");
    header('Location: supplier-lihat.php');
    exit;
}

master_header('Ubah Supplier', 'supplier');
?>
<div class="panel">
    <form action="" method="post">
        <div class="form-group">
            <label>ID Supplier</label>
            <input type="text" class="form-control" value="<?php echo h($data['id_supplier']); ?>" readonly>
        </div>
        <div class="form-group">
            <label>Nama Supplier</label>
            <input type="text" name="nama_supplier" class="form-control" value="<?php echo h($data['nama_supplier']); ?>" required>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat_supplier" class="form-control" rows="4"><?php echo h($data['alamat_supplier']); ?></textarea>
        </div>
        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="no_telp_supplier" class="form-control" value="<?php echo h($data['no_telp_supplier']); ?>">
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="supplier-lihat.php">Batal</a>
            <input type="submit" class="btn btn-accent" name="proses" value="Simpan">
        </div>
    </form>
</div>
<?php master_footer(); ?>
