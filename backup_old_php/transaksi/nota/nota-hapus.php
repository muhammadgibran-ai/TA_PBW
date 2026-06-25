<?php
require_once __DIR__ . '/../transaksi-helper.php';

$id_nota = (int) ($_GET['id_nota'] ?? 0);
if ($id_nota > 0) {
    mysqli_query($conn, "DELETE FROM detail_nota WHERE id_nota='$id_nota'");
    mysqli_query($conn, "DELETE FROM nota WHERE id_nota='$id_nota'");
}

header('Location: nota-lihat.php');
exit;
?>
