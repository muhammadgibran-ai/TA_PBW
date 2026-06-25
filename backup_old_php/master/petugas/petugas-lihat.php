<?php
require_once __DIR__ . '/../master-helper.php';

$query = mysqli_query($conn, 'SELECT * FROM petugas ORDER BY id_petugas DESC');
master_header('Petugas', 'petugas');
?>
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Daftar Petugas</h2>
        <a href="petugas-tambah.php" class="btn btn-accent">+ Tambah</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Petugas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?php echo h($data['id_petugas']); ?></td>
                        <td><?php echo h($data['nama_petugas']); ?></td>
                        <td>
                            <a class="btn btn-sm btn-success" href="petugas-ubah.php?id_petugas=<?php echo h($data['id_petugas']); ?>">Ubah</a>
                            <a class="btn btn-sm btn-danger" href="petugas-hapus.php?id_petugas=<?php echo h($data['id_petugas']); ?>" onclick="return confirm('Yakin hapus petugas ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php master_footer(); ?>
