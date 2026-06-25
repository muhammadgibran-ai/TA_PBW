<?php
require_once __DIR__ . '/../transaksi-helper.php';

$id_nota = (int) ($_GET['id_nota'] ?? 0);
$nota = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nota.*, customer.nama_customer, petugas.nama_petugas FROM nota INNER JOIN customer ON nota.id_customer=customer.id_customer INNER JOIN petugas ON nota.id_petugas=petugas.id_petugas WHERE id_nota='$id_nota'"));

if (!$nota) {
    header('Location: nota-lihat.php');
    exit;
}

$query = mysqli_query($conn, "SELECT detail_nota.*, barang.nama_barang, barang.satuan, barang.harga_satuan
    FROM detail_nota
    INNER JOIN barang ON detail_nota.id_barang = barang.id_barang
    WHERE detail_nota.id_nota='$id_nota'
    ORDER BY barang.nama_barang ASC");

transaction_header('Detail Nota', 'nota');
?>
<div class="panel mb-4">
    <div class="row">
        <div class="col-md-4 mb-3">
            <p class="eyebrow">No Nota</p>
            <h3><?php echo h($nota['id_nota']); ?></h3>
        </div>
        <div class="col-md-4 mb-3">
            <p class="eyebrow">Tanggal</p>
            <h3><?php echo h(date('d/m/Y', strtotime($nota['tanggal_nota']))); ?></h3>
        </div>
        <div class="col-md-4 mb-3">
            <p class="eyebrow">Customer</p>
            <h3><?php echo h($nota['nama_customer']); ?></h3>
        </div>
        <div class="col-md-4 mb-3">
            <p class="eyebrow">Petugas</p>
            <h3><?php echo h($nota['nama_petugas']); ?></h3>
        </div>
        <div class="col-md-4 mb-3">
            <p class="eyebrow">Total Harga</p>
            <h3><?php echo h(rupiah($nota['total'])); ?></h3>
        </div>
        <div class="col-md-4 mb-3">
            <p class="eyebrow">Jumlah Item</p>
            <h3><?php echo h(mysqli_num_rows($query)); ?></h3>
        </div>
        <div class="col-12 text-right">
            <a href="notadetail-tambah.php?id_nota=<?php echo h($id_nota); ?>" class="btn btn-accent">+ Tambah Detail</a>
        </div>
    </div>
</div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Banyaknya</th>
                    <th>Satuan</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?php echo h($data['nama_barang']); ?></td>
                        <td><?php echo h($data['banyaknya']); ?></td>
                        <td><?php echo h($data['satuan']); ?></td>
                        <td><?php echo h(rupiah($data['harga_satuan'])); ?></td>
                        <td><?php echo h(rupiah($data['jumlah'])); ?></td>
                        <td>
                            <a class="btn btn-sm btn-success" href="notadetail-ubah.php?id_nota=<?php echo h($id_nota); ?>&id_barang=<?php echo h($data['id_barang']); ?>">Ubah</a>
                            <a class="btn btn-sm btn-danger" href="notadetail-hapus.php?id_nota=<?php echo h($id_nota); ?>&id_barang=<?php echo h($data['id_barang']); ?>" onclick="return confirm('Yakin hapus detail ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <div class="text-right mt-3">
        <a class="btn btn-secondary" href="nota-lihat.php">Kembali</a>
        <a class="btn btn-primary" href="notacetak.php?id_nota=<?php echo h($id_nota); ?>">Cetak</a>
    </div>
</div>
<?php transaction_footer(); ?>
