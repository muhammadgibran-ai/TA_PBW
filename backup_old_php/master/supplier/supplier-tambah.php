<?php
require_once __DIR__ . '/../master-helper.php';

if (isset($_POST['proses'])) {
    $id_supplier = mysqli_real_escape_string($conn, trim($_POST['id_supplier']));
    $nama_supplier = mysqli_real_escape_string($conn, $_POST['nama_supplier']);
    $alamat_supplier = mysqli_real_escape_string($conn, $_POST['alamat_supplier']);
    $no_telp_supplier = mysqli_real_escape_string($conn, $_POST['no_telp_supplier']);

    mysqli_query($conn, "INSERT INTO supplier (id_supplier, nama_supplier, alamat_supplier, no_telp_supplier) VALUES ('$id_supplier', '$nama_supplier', '$alamat_supplier', '$no_telp_supplier')");
    header('Location: supplier-lihat.php');
    exit;
}

master_header('Tambah Supplier', 'supplier');
?>
<div class="panel">
    <form action="" method="post">
        <div class="form-group">
            <label>ID Supplier</label>
            <input type="text" name="id_supplier" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Nama Supplier</label>
            <input type="text" name="nama_supplier" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat_supplier" class="form-control" rows="4"></textarea>
        </div>
        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="no_telp_supplier" class="form-control">
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="supplier-lihat.php">Batal</a>
            <input type="submit" class="btn btn-accent" name="proses" value="Simpan">
        </div>
    </form>
</div>
<?php master_footer(); ?>
