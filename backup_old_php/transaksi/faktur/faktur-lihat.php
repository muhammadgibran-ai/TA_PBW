<?php
require_once __DIR__ . '/../transaksi-helper.php';

$query = mysqli_query($conn, "SELECT faktur.*, supplier.nama_supplier, petugas.nama_petugas
    FROM faktur
    INNER JOIN supplier ON faktur.id_supplier = supplier.id_supplier
    INNER JOIN petugas ON faktur.id_petugas = petugas.id_petugas
    ORDER BY faktur.id_faktur DESC");

transaction_header('Faktur', 'faktur');
?>
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Daftar Faktur Pembelian</h2>
        <a href="faktur-tambah.php" class="btn btn-accent">+ Tambah</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>No Faktur</th>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th>Petugas</th>
                    <th>Total</th>
                    <th>Aksi</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?php echo h($data['id_faktur']); ?></td>
                        <td><?php echo h($data['no_faktur']); ?></td>
                        <td><?php echo h(date('d/m/Y', strtotime($data['tanggal_faktur']))); ?></td>
                        <td><?php echo h($data['nama_supplier']); ?></td>
                        <td><?php echo h($data['nama_petugas']); ?></td>
                        <td><?php echo h(rupiah($data['total'])); ?></td>
                        <td>
                            <a class="btn btn-sm btn-success" href="faktur-ubah.php?id_faktur=<?php echo h($data['id_faktur']); ?>">Ubah</a>
                            <a class="btn btn-sm btn-danger" href="faktur-hapus.php?id_faktur=<?php echo h($data['id_faktur']); ?>" onclick="return confirm('Yakin hapus faktur ini?')">Hapus</a>
                        </td>
                        <td>
                            <a class="btn btn-sm btn-secondary" href="fakturdetail-lihat.php?id_faktur=<?php echo h($data['id_faktur']); ?>">Detail</a>
                            <a class="btn btn-sm btn-primary" href="fakturcetak.php?id_faktur=<?php echo h($data['id_faktur']); ?>">Cetak</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php transaction_footer(); ?>
