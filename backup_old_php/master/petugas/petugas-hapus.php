<?php
require_once __DIR__ . '/../master-helper.php';

$id_petugas = $_GET['id_petugas'] ?? '';
if ($id_petugas !== '') {
    $id_petugas = mysqli_real_escape_string($conn, $id_petugas);
    mysqli_query($conn, "DELETE FROM petugas WHERE id_petugas='$id_petugas'");
}

header('Location: petugas-lihat.php');
exit;
?>
