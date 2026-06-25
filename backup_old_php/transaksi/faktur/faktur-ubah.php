<?php
require_once __DIR__ . '/../transaksi-helper.php';

$id_faktur = (int) ($_GET['id_faktur'] ?? 0);
$query = mysqli_query($conn, "SELECT * FROM faktur WHERE id_faktur='$id_faktur'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header('Location: faktur-lihat.php');
    exit;
}

if (isset($_POST['proses'])) {
    $no_faktur = mysqli_real_escape_string($conn, $_POST['no_faktur']);
    $tanggal_faktur = parse_date_input(mysqli_real_escape_string($conn, $_POST['tanggal_faktur']));
    $id_supplier = mysqli_real_escape_string($conn, $_POST['id_supplier']);
    $id_petugas = mysqli_real_escape_string($conn, $_POST['id_petugas']);

    mysqli_query($conn, "UPDATE faktur SET no_faktur='$no_faktur', tanggal_faktur='$tanggal_faktur', id_supplier='$id_supplier', id_petugas='$id_petugas' WHERE id_faktur='$id_faktur'");
    header('Location: faktur-lihat.php');
    exit;
}

transaction_header('Ubah Faktur', 'faktur');
?>
<div class="panel">
    <form action="" method="post">
        <div class="form-group">
            <label>ID Faktur</label>
            <input type="text" class="form-control" value="<?php echo h($data['id_faktur']); ?>" readonly>
        </div>
        <div class="form-row">
            <div class="form-group col-md-4">
                <label>No Faktur (Opsional)</label>
                <input type="text" name="no_faktur" class="form-control" value="<?php echo h($data['no_faktur']); ?>">
            </div>
            <div class="form-group col-md-4">
                <label>Tanggal Faktur</label>
                <div class="date-field-group">
                    <input type="hidden" name="tanggal_faktur" class="date-hidden" value="<?php echo h($data['tanggal_faktur']); ?>">
                    <input type="date" class="date-native" value="<?php echo h($data['tanggal_faktur']); ?>" aria-hidden="true" tabindex="-1" style="position:absolute;left:0;top:0;width:1px;height:1px;opacity:0;pointer-events:none;">
                    <input type="text" class="form-control date-display" placeholder="dd/mm/yyyy" value="<?php echo h(format_date_display($data['tanggal_faktur'])); ?>" required>
                    <button type="button" class="date-picker-button"><i class="fa fa-calendar"></i></button>
                </div>
            </div>
            <div class="form-group col-md-4">
                <label>Supplier</label>
                <select name="id_supplier" class="form-control" required>
                    <?php echo options('supplier', 'id_supplier', 'nama_supplier', $data['id_supplier']); ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Petugas</label>
            <select name="id_petugas" class="form-control" required>
                <?php echo options('petugas', 'id_petugas', 'nama_petugas', $data['id_petugas']); ?>
            </select>
        </div>
        <div class="text-right">
            <a class="btn btn-secondary" href="faktur-lihat.php">Batal</a>
            <input type="submit" class="btn btn-accent" name="proses" value="Simpan">
        </div>
    </form>
</div>
<?php transaction_footer(); ?>
