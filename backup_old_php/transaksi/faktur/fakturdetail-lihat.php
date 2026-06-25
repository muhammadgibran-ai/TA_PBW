<?php
require_once __DIR__ . '/../transaksi-helper.php';

$id_faktur = (int) ($_GET['id_faktur'] ?? 0);
$faktur = mysqli_fetch_assoc(mysqli_query($conn, "SELECT faktur.*, supplier.nama_supplier, petugas.nama_petugas FROM faktur INNER JOIN supplier ON faktur.id_supplier=supplier.id_supplier INNER JOIN petugas ON faktur.id_petugas=petugas.id_petugas WHERE id_faktur='$id_faktur'"));

if (!$faktur) {
    header('Location: faktur-lihat.php');
    exit;
}

$query = mysqli_query($conn, "SELECT detail_faktur.*, barang.nama_barang, barang.satuan, barang.harga_satuan
    FROM detail_faktur
    INNER JOIN barang ON detail_faktur.id_barang = barang.id_barang
    WHERE detail_faktur.id_faktur='$id_faktur'
    ORDER BY barang.nama_barang ASC");

transaction_header('Detail Faktur', 'faktur');
?>
<div class="panel mb-4">
    <div class="row">
        <div class="col-md-4 mb-3">
            <p class="eyebrow">No Faktur</p>
            <h3><?php echo h($faktur['no_faktur']); ?></h3>
        </div>
        <div class="col-md-4 mb-3">
            <p class="eyebrow">Tanggal</p>
            <h3><?php echo h(date('d/m/Y', strtotime($faktur['tanggal_faktur']))); ?></h3>
        </div>
        <div class="col-md-4 mb-3">
            <p class="eyebrow">Supplier</p>
            <h3><?php echo h($faktur['nama_supplier']); ?></h3>
        </div>
        <div class="col-md-4 mb-3">
            <p class="eyebrow">Petugas</p>
            <h3><?php echo h($faktur['nama_petugas']); ?></h3>
        </div>
        <div class="col-md-4 mb-3">
            <p class="eyebrow">Total Harga</p>
            <h3><?php echo h(rupiah($faktur['total'])); ?></h3>
        </div>
        <div class="col-md-4 mb-3">
            <p class="eyebrow">Jumlah Item</p>
            <h3><?php echo h(mysqli_num_rows($query)); ?></h3>
        </div>
        <div class="col-12 text-right">
            <a href="fakturdetail-tambah.php?id_faktur=<?php echo h($id_faktur); ?>" class="btn btn-accent">+ Tambah Detail</a>
        </div>
    </div>
</div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Quantity</th>
                    <th>Satuan</th>
                    <th>Harga Beli</th>
                    <th>Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?php echo h($data['nama_barang']); ?></td>
                        <td><?php echo h($data['quantity']); ?></td>
                        <td><?php echo h($data['satuan']); ?></td>
                        <td><?php echo h(rupiah(((float) $data['jumlah']) / max(1, (int) $data['quantity']))); ?></td>
                        <td><?php echo h(rupiah($data['jumlah'])); ?></td>
                        <td>
                            <a class="btn btn-sm btn-success" href="fakturdetail-ubah.php?id_faktur=<?php echo h($id_faktur); ?>&id_barang=<?php echo h($data['id_barang']); ?>">Ubah</a>
                            <a class="btn btn-sm btn-danger" href="fakturdetail-hapus.php?id_faktur=<?php echo h($id_faktur); ?>&id_barang=<?php echo h($data['id_barang']); ?>" onclick="return confirm('Yakin hapus detail ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <div class="text-right mt-3">
        <a class="btn btn-secondary" href="faktur-lihat.php">Kembali</a>
        <a class="btn btn-primary" href="fakturcetak.php?id_faktur=<?php echo h($id_faktur); ?>">Cetak</a>
    </div>
</div>
<?php transaction_footer(); ?>
