<?php
require_once __DIR__ . '/../master-helper.php';

$id_customer = $_GET['id_customer'] ?? '';
if ($id_customer !== '') {
    $id_customer = mysqli_real_escape_string($conn, $id_customer);
    mysqli_query($conn, "DELETE FROM customer WHERE id_customer='$id_customer'");
}

header('Location: customer-lihat.php');
exit;
?>
