<?php
require 'koneksi.php';
$result = mysqli_query($conn, 'SELECT id_barang, nama_barang FROM barang LIMIT 10');
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id_barang'] . ' => ' . $row['nama_barang'] . PHP_EOL;
}
?>