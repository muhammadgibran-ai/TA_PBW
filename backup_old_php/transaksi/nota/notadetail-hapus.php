<?php
require_once __DIR__ . '/../transaksi-helper.php';

$id_nota = (int) ($_GET['id_nota'] ?? 0);
$id_barang = mysqli_real_escape_string($conn, trim($_GET['id_barang'] ?? ''));

if ($id_nota > 0 && $id_barang !== '') {
    $detail = mysqli_fetch_assoc(mysqli_query($conn, "SELECT banyaknya FROM detail_nota WHERE id_nota='$id_nota' AND id_barang='$id_barang'"));
    if ($detail) {
        $old_qty = (int) $detail['banyaknya'];
        adjust_stok_nota($id_barang, -$old_qty);
    }
    mysqli_query($conn, "DELETE FROM detail_nota WHERE id_nota='$id_nota' AND id_barang='$id_barang'");
    recalculate_nota_total($id_nota);
}

header("Location: notadetail-lihat.php?id_nota=$id_nota");
exit;
?>
