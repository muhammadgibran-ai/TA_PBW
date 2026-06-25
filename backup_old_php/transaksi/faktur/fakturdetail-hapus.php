<?php
require_once __DIR__ . '/../transaksi-helper.php';

$id_faktur = (int) ($_GET['id_faktur'] ?? 0);
$id_barang = mysqli_real_escape_string($conn, trim($_GET['id_barang'] ?? ''));

if ($id_faktur > 0 && $id_barang !== '') {
    $detail = mysqli_fetch_assoc(mysqli_query($conn, "SELECT quantity FROM detail_faktur WHERE id_faktur='$id_faktur' AND id_barang='$id_barang'"));
    if ($detail) {
        $old_qty = (int) $detail['quantity'];
        adjust_stok_faktur($id_barang, -$old_qty);
    }
    mysqli_query($conn, "DELETE FROM detail_faktur WHERE id_faktur='$id_faktur' AND id_barang='$id_barang'");
    recalculate_faktur_total($id_faktur);
}

header("Location: fakturdetail-lihat.php?id_faktur=$id_faktur");
exit;
?>
