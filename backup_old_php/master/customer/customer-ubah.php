<?php
require_once __DIR__ . '/../master-helper.php';

$id_customer = $_GET['id_customer'] ?? '';
if ($id_customer === '') {
    header('Location: customer-lihat.php');
    exit;
}
$id_customer = mysqli_real_escape_string($conn, $id_customer);
$query = mysqli_query($conn, "SELECT * FROM customer WHERE id_customer = '$id_customer'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header('Location: customer-lihat.php');
    exit;
}

if (isset($_POST['proses'])) {
    $nama_customer = mysqli_real_escape_string($conn, $_POST['nama_customer']);
    mysqli_query($conn, "UPDATE customer SET nama_customer='$nama_customer' WHERE id_customer='$id_customer'");
    header('Location: customer-lihat.php');
    exit;
}

master_header('Ubah Customer', 'customer');
?>
<div class="panel">
    <form action="" method="post">
        <div class="form-group">
            <label>ID Customer</label>
            <input type="text" class="form-control" value="<?php echo h($data['id_customer']); ?>" readonly>
        </div>
        <div class="form-group">
            <label>Nama Customer</label>
            <input type="text" name="nama_customer" class="form-control" value="<?php echo h($data['nama_customer']); ?>" required>
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="customer-lihat.php">Batal</a>
            <input type="submit" class="btn btn-accent" name="proses" value="Simpan">
        </div>
    </form>
</div>
<?php master_footer(); ?>
