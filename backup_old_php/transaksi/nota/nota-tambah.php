<?php
require_once __DIR__ . '/../transaksi-helper.php';

if (isset($_POST['proses'])) {
    $id_nota = (int) $_POST['id_nota'];
    $tanggal_nota = parse_date_input(mysqli_real_escape_string($conn, $_POST['tanggal_nota']));
    $id_petugas = mysqli_real_escape_string($conn, $_POST['id_petugas']);
    $id_customer = mysqli_real_escape_string($conn, $_POST['id_customer']);

    mysqli_query($conn, "INSERT INTO nota (id_nota, tanggal_nota, total, id_petugas, id_customer) VALUES ('$id_nota', '$tanggal_nota', '0', '$id_petugas', '$id_customer')");
    header('Location: notadetail-lihat.php?id_nota=' . $id_nota . '&new=1');
    exit;
}

transaction_header('Tambah Nota', 'nota');
?>
<div class="panel">
    <form action="" method="post">
        <div class="form-row">
            <div class="form-group col-md-4">
                <label>ID Nota</label>
                <input type="text" name="id_nota" class="form-control" min="1" required>
            </div>
            <div class="form-group col-md-4">
                <label>Tanggal Nota</label>
                <div class="date-field-group">
                    <input type="hidden" name="tanggal_nota" class="date-hidden" value="<?php echo h(date('Y-m-d')); ?>">
                    <input type="date" class="date-native" value="<?php echo h(date('Y-m-d')); ?>" aria-hidden="true" tabindex="-1" style="position:absolute;left:0;top:0;width:1px;height:1px;opacity:0;pointer-events:none;">
                    <input type="text" class="form-control date-display" placeholder="dd/mm/yyyy" value="<?php echo h(format_date_display(date('Y-m-d'))); ?>" required>
                    <button type="button" class="date-picker-button"><i class="fa fa-calendar"></i></button>
                </div>
            </div>
            <div class="form-group col-md-4">
                <label>Customer</label>
                <select name="id_customer" class="form-control" required>
                    <option value="">Pilih Customer</option>
                    <?php echo options('customer', 'id_customer', 'nama_customer'); ?>
                </select>
            </div>
            <div class="form-group col-md-4">
                <label>Petugas</label>
                <select name="id_petugas" class="form-control" required>
                    <option value="">Pilih Petugas</option>
                    <?php echo options('petugas', 'id_petugas', 'nama_petugas'); ?>
                </select>
            </div>
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="nota-lihat.php">Batal</a>
            <input type="submit" class="btn btn-accent" name="proses" value="Simpan">
        </div>
    </form>
</div>
<?php transaction_footer(); ?>
