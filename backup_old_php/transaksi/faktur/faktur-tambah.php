<?php
require_once __DIR__ . '/../transaksi-helper.php';

if (isset($_POST['proses'])) {
    $id_faktur = (int) $_POST['id_faktur'];
    $no_faktur = mysqli_real_escape_string($conn, $_POST['no_faktur']);
    $tanggal_faktur = parse_date_input(mysqli_real_escape_string($conn, $_POST['tanggal_faktur']));
    $id_supplier = mysqli_real_escape_string($conn, $_POST['id_supplier']);
    $id_petugas = mysqli_real_escape_string($conn, $_POST['id_petugas']);

    mysqli_query($conn, "INSERT INTO faktur (id_faktur, no_faktur, tanggal_faktur, total, id_supplier, id_petugas) VALUES ('$id_faktur', '$no_faktur', '$tanggal_faktur', '0', '$id_supplier', '$id_petugas')");
    header('Location: fakturdetail-lihat.php?id_faktur=' . $id_faktur . '&new=1     ');
    exit;
}

transaction_header('Tambah Faktur', 'faktur');
?>
<div class="panel">
    <form action="" method="post">
        <div class="form-row">
            <div class="form-group col-md-4">
                <label>ID Faktur</label>
                <input type="text" name="id_faktur" class="form-control" min="1" required>
            </div>
            <div class="form-group col-md-4">
                <label>No Faktur (Opsional)</label>
                <input type="text" name="no_faktur" class="form-control">
            </div>
            <div class="form-group col-md-4">
                <label>Tanggal Faktur</label>
                <div class="date-field-group">
                    <input type="hidden" name="tanggal_faktur" class="date-hidden" value="<?php echo h(date('Y-m-d')); ?>">
                    <input type="date" class="date-native" value="<?php echo h(date('Y-m-d')); ?>" aria-hidden="true" tabindex="-1" style="position:absolute;left:0;top:0;width:1px;height:1px;opacity:0;pointer-events:none;">
                    <input type="text" class="form-control date-display" placeholder="dd/mm/yyyy" value="<?php echo h(format_date_display(date('Y-m-d'))); ?>" required>
                    <button type="button" class="date-picker-button"><i class="fa fa-calendar"></i></button>
                </div>
            </div>
            <div class="form-group col-md-4">
                <label>Supplier</label>
                <select name="id_supplier" class="form-control" required>
                    <option value="">Pilih Supplier</option>
                    <?php echo options('supplier', 'id_supplier', 'nama_supplier'); ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Petugas</label>
            <select name="id_petugas" class="form-control" required>
                <option value="">Pilih Petugas</option>
                <?php echo options('petugas', 'id_petugas', 'nama_petugas'); ?>
            </select>
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="faktur-lihat.php">Batal</a>
            <input type="submit" class="btn btn-accent" name="proses" value="Simpan">
        </div>
    </form>
</div>
<?php transaction_footer(); ?>
