<?php
require_once __DIR__ . '/../transaksi-helper.php';

$id_nota = (int) ($_GET['id_nota'] ?? 0);
$query = mysqli_query($conn, "SELECT * FROM nota WHERE id_nota='$id_nota'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header('Location: nota-lihat.php');
    exit;
}

if (isset($_POST['proses'])) {
    $tanggal_nota = parse_date_input(mysqli_real_escape_string($conn, $_POST['tanggal_nota']));
    $id_petugas = mysqli_real_escape_string($conn, $_POST['id_petugas']);
    $id_customer = mysqli_real_escape_string($conn, $_POST['id_customer']);

    mysqli_query($conn, "UPDATE nota SET tanggal_nota='$tanggal_nota', id_petugas='$id_petugas', id_customer='$id_customer' WHERE id_nota='$id_nota'");
    header('Location: nota-lihat.php');
    exit;
}

transaction_header('Ubah Nota', 'nota');
?>
<div class="panel">
    <form action="" method="post">
        <div class="form-group">
            <label>ID Nota</label>
            <input type="text" class="form-control" value="<?php echo h($data['id_nota']); ?>" readonly>
        </div>
        <div class="form-row">
            <div class="form-group col-md-4">
                <label>Tanggal Nota</label>
                <div class="date-field-group">
                    <input type="hidden" name="tanggal_nota" class="date-hidden" value="<?php echo h($data['tanggal_nota']); ?>">
                    <input type="date" class="date-native" value="<?php echo h($data['tanggal_nota']); ?>" aria-hidden="true" tabindex="-1" style="position:absolute;left:0;top:0;width:1px;height:1px;opacity:0;pointer-events:none;">
                    <input type="text" class="form-control date-display" placeholder="dd/mm/yyyy" value="<?php echo h(format_date_display($data['tanggal_nota'])); ?>" required>
                    <button type="button" class="date-picker-button"><i class="fa fa-calendar"></i></button>
                </div>
            </div>
            <div class="form-group col-md-4">
                <label>Customer</label>
                <select name="id_customer" class="form-control" required>
                    <?php echo options('customer', 'id_customer', 'nama_customer', $data['id_customer']); ?>
                </select>
            </div>
            <div class="form-group col-md-4">
                <label>Petugas</label>
                <select name="id_petugas" class="form-control" required>
                    <?php echo options('petugas', 'id_petugas', 'nama_petugas', $data['id_petugas']); ?>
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
