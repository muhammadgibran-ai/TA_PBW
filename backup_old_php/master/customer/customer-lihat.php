<?php
require_once __DIR__ . '/../master-helper.php';

$query = mysqli_query($conn, 'SELECT * FROM customer ORDER BY id_customer DESC');
master_header('Customer', 'customer');
?>
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Daftar Customer</h2>
        <a href="customer-tambah.php" class="btn btn-accent">+ Tambah</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Customer</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?php echo h($data['id_customer']); ?></td>
                        <td><?php echo h($data['nama_customer']); ?></td>
                        <td>
                            <a class="btn btn-sm btn-success" href="customer-ubah.php?id_customer=<?php echo h($data['id_customer']); ?>">Ubah</a>
                            <a class="btn btn-sm btn-danger" href="customer-hapus.php?id_customer=<?php echo h($data['id_customer']); ?>" onclick="return confirm('Yakin hapus customer ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php master_footer(); ?>
