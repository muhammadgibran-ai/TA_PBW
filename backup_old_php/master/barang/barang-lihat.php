<?php
require_once __DIR__ . '/../master-helper.php';

ensure_barang_gambar_column();
$query = mysqli_query($conn, 'SELECT * FROM barang ORDER BY id_barang DESC');
master_header('Barang', 'barang');
?>
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Daftar Barang</h2>
        <a href="barang-tambah.php" class="btn btn-accent">+ Tambah</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Harga Satuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?php echo h($data['id_barang']); ?></td>
                        <td>
                            <?php if (!empty($data['gambar_barang'])) { ?>
                                <img src="../../<?php echo h($data['gambar_barang']); ?>" alt="<?php echo h($data['nama_barang']); ?>" style="width: 54px; height: 54px; object-fit: cover; border-radius: 4px;">
                            <?php } else { ?>
                                <span class="text-muted">-</span>
                            <?php } ?>
                        </td>
                        <td><?php echo h($data['nama_barang']); ?></td>
                        <td><?php echo h($data['stok_barang']); ?></td>
                        <td><?php echo h($data['satuan']); ?></td>
                        <td><?php echo h(rupiah($data['harga_satuan'])); ?></td>
                        <td>
                            <a class="btn btn-sm btn-success" href="barang-ubah.php?id_barang=<?php echo h($data['id_barang']); ?>">Ubah</a>
                            <a class="btn btn-sm btn-danger" href="barang-hapus.php?id_barang=<?php echo h($data['id_barang']); ?>" onclick="return confirm('Yakin hapus barang ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php master_footer(); ?>
