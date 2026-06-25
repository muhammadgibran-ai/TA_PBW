<?php
require_once __DIR__ . '/../koneksi.php';

header('Content-Type: application/json; charset=utf-8');

if (!$conn) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'message' => 'Koneksi database gagal.',
        'data' => [],
    ]);
    exit;
}

mysqli_set_charset($conn, 'utf8mb4');

$checkColumn = mysqli_query($conn, "SHOW COLUMNS FROM barang LIKE 'gambar_barang'");
if ($checkColumn && mysqli_num_rows($checkColumn) === 0) {
    mysqli_query($conn, "ALTER TABLE barang ADD gambar_barang VARCHAR(255) NULL AFTER harga_satuan");
}

$produk = [];
$query = mysqli_query(
    $conn,
    "SELECT id_barang, nama_barang, stok_barang, satuan, harga_satuan, gambar_barang
     FROM barang
     ORDER BY nama_barang ASC"
);

if (!$query) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'message' => 'Produk tidak dapat dimuat.',
        'data' => [],
    ]);
    exit;
}

while ($row = mysqli_fetch_assoc($query)) {
    $produk[] = [
        'id_barang' => $row['id_barang'],
        'nama_barang' => $row['nama_barang'],
        'stok_barang' => (int) $row['stok_barang'],
        'satuan' => $row['satuan'],
        'harga_satuan' => (float) $row['harga_satuan'],
        'gambar_barang' => $row['gambar_barang'] ?? '',
    ];
}

echo json_encode([
    'ok' => true,
    'data' => $produk,
], JSON_UNESCAPED_UNICODE);
