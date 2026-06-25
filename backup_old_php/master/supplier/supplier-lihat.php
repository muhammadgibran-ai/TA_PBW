<?php
require_once __DIR__ . '/../master-helper.php';

$query = mysqli_query($conn, 'SELECT * FROM supplier ORDER BY id_supplier DESC');
master_header('Supplier', 'supplier');
?>
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Daftar Supplier</h2>
        <a href="supplier-tambah.php" class="btn btn-accent">+ Tambah</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Supplier</th>
                    <th>Alamat</th>
                    <th>No. Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?php echo h($data['id_supplier']); ?></td>
                        <td><?php echo h($data['nama_supplier']); ?></td>
                        <td><?php echo h($data['alamat_supplier']); ?></td>
                        <td><?php echo h($data['no_telp_supplier']); ?></td>
                        <td>
                            <a class="btn btn-sm btn-success" href="supplier-ubah.php?id_supplier=<?php echo h($data['id_supplier']); ?>">Ubah</a>
                            <a class="btn btn-sm btn-danger" href="supplier-hapus.php?id_supplier=<?php echo h($data['id_supplier']); ?>" onclick="return confirm('Yakin hapus supplier ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php master_footer(); ?>
