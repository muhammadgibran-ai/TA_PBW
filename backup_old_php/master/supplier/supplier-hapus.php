<?php
require_once __DIR__ . '/../master-helper.php';

$id_supplier = $_GET['id_supplier'] ?? '';
if ($id_supplier !== '') {
    $id_supplier = mysqli_real_escape_string($conn, $id_supplier);
    mysqli_query($conn, "DELETE FROM supplier WHERE id_supplier='$id_supplier'");
}

header('Location: supplier-lihat.php');
exit;
?>
