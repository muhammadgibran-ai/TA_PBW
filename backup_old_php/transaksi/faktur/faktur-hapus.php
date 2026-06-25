<?php
require_once __DIR__ . '/../transaksi-helper.php';

$id_faktur = (int) ($_GET['id_faktur'] ?? 0);
if ($id_faktur > 0) {
    mysqli_query($conn, "DELETE FROM detail_faktur WHERE id_faktur='$id_faktur'");
    mysqli_query($conn, "DELETE FROM faktur WHERE id_faktur='$id_faktur'");
}

header('Location: faktur-lihat.php');
exit;
?>
