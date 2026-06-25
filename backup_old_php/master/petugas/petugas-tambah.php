<?php
require_once __DIR__ . '/../master-helper.php';

if (isset($_POST['proses'])) {
    $id_petugas = mysqli_real_escape_string($conn, trim($_POST['id_petugas']));
    $nama_petugas = mysqli_real_escape_string($conn, $_POST['nama_petugas']);
    mysqli_query($conn, "INSERT INTO petugas (id_petugas, nama_petugas) VALUES ('$id_petugas', '$nama_petugas')");
    header('Location: petugas-lihat.php');
    exit;
}

master_header('Tambah Petugas', 'petugas');
?>
<div class="panel">
    <form action="" method="post">
        <div class="form-group">
            <label>ID Petugas</label>
            <input type="text" name="id_petugas" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Nama Petugas</label>
            <input type="text" name="nama_petugas" class="form-control" required>
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="petugas-lihat.php">Batal</a>
            <input type="submit" class="btn btn-accent" name="proses" value="Simpan">
        </div>
    </form>
</div>
<?php master_footer(); ?>
