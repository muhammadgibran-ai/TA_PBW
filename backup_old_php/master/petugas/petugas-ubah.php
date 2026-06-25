<?php
require_once __DIR__ . '/../master-helper.php';

$id_petugas = $_GET['id_petugas'] ?? '';
if ($id_petugas === '') {
    header('Location: petugas-lihat.php');
    exit;
}
$id_petugas = mysqli_real_escape_string($conn, $id_petugas);
$query = mysqli_query($conn, "SELECT * FROM petugas WHERE id_petugas = '$id_petugas'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header('Location: petugas-lihat.php');
    exit;
}

if (isset($_POST['proses'])) {
    $nama_petugas = mysqli_real_escape_string($conn, $_POST['nama_petugas']);
    mysqli_query($conn, "UPDATE petugas SET nama_petugas='$nama_petugas' WHERE id_petugas='$id_petugas'");
    header('Location: petugas-lihat.php');
    exit;
}

master_header('Ubah Petugas', 'petugas');
?>
<div class="panel">
    <form action="" method="post">
        <div class="form-group">
            <label>ID Petugas</label>
            <input type="text" class="form-control" value="<?php echo h($data['id_petugas']); ?>" readonly>
        </div>
        <div class="form-group">
            <label>Nama Petugas</label>
            <input type="text" name="nama_petugas" class="form-control" value="<?php echo h($data['nama_petugas']); ?>" required>
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="petugas-lihat.php">Batal</a>
            <input type="submit" class="btn btn-accent" name="proses" value="Simpan">
        </div>
    </form>
</div>
<?php master_footer(); ?>
