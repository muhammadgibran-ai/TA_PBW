<?php
require_once __DIR__ . '/../transaksi-helper.php';

$query = mysqli_query($conn, "SELECT nota.*, customer.nama_customer, petugas.nama_petugas
    FROM nota
    INNER JOIN customer ON nota.id_customer = customer.id_customer
    INNER JOIN petugas ON nota.id_petugas = petugas.id_petugas
    ORDER BY nota.id_nota DESC");

transaction_header('Nota', 'nota');
?>
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Daftar Nota Penjualan</h2>
        <a href="nota-tambah.php" class="btn btn-accent">+ Tambah</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>ID Nota</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Petugas</th>
                    <th>Total</th>
                    <th>Aksi</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?php echo h($data['id_nota']); ?></td>
                        <td><?php echo h(date('d/m/Y', strtotime($data['tanggal_nota']))); ?></td>
                        <td><?php echo h($data['nama_customer']); ?></td>
                        <td><?php echo h($data['nama_petugas']); ?></td>
                        <td><?php echo h(rupiah($data['total'])); ?></td>
                        <td>
                            <a class="btn btn-sm btn-success" href="nota-ubah.php?id_nota=<?php echo h($data['id_nota']); ?>">Ubah</a>
                            <a class="btn btn-sm btn-danger" href="nota-hapus.php?id_nota=<?php echo h($data['id_nota']); ?>" onclick="return confirm('Yakin hapus nota ini?')">Hapus</a>
                        </td>
                        <td>
                            <a class="btn btn-sm btn-secondary" href="notadetail-lihat.php?id_nota=<?php echo h($data['id_nota']); ?>">Detail</a>
                            <a class="btn btn-sm btn-primary" href="notacetak.php?id_nota=<?php echo h($data['id_nota']); ?>">Cetak</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php transaction_footer(); ?>
