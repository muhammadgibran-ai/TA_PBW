<?php
require_once __DIR__ . '/../master-helper.php';

if (isset($_POST['proses'])) {
    $id_customer = mysqli_real_escape_string($conn, trim($_POST['id_customer']));
    $nama_customer = mysqli_real_escape_string($conn, $_POST['nama_customer']);
    mysqli_query($conn, "INSERT INTO customer (id_customer, nama_customer) VALUES ('$id_customer', '$nama_customer')");
    header('Location: customer-lihat.php');
    exit;
}

master_header('Tambah Customer', 'customer');
?>
<div class="panel">
    <form action="" method="post">
        <div class="form-group">
            <label>ID Customer</label>
            <input type="text" name="id_customer" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Nama Customer</label>
            <input type="text" name="nama_customer" class="form-control" required>
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="customer-lihat.php">Batal</a>
            <input type="submit" class="btn btn-accent" name="proses" value="Simpan">
        </div>
    </form>
</div>
<?php master_footer(); ?>
