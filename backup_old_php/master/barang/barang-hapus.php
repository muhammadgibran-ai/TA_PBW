<?php
require_once __DIR__ . '/../master-helper.php';

$id_barang = $_GET['id_barang'] ?? '';
if ($id_barang !== '') {
    $id_barang = mysqli_real_escape_string($conn, $id_barang);
    mysqli_query($conn, "DELETE FROM barang WHERE id_barang='$id_barang'");
}

header('Location: barang-lihat.php');
exit;
?>
