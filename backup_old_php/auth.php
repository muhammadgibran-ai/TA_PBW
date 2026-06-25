<?php
require_once __DIR__ . '/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    $sessionPath = __DIR__ . '/storage/sessions';
    if (!is_dir($sessionPath)) {
        mkdir($sessionPath, 0777, true);
    }
    session_save_path($sessionPath);
    session_start();
}

function database_unavailable_page()
{
    $message = htmlspecialchars(database_error_message(), ENT_QUOTES, 'UTF-8');

    http_response_code(503);
    echo '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Belum Aktif - Depot Telur 36</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #111;
            color: #f0f0f0;
            font-family: Arial, sans-serif;
        }
        .panel {
            width: min(100%, 520px);
            padding: 28px;
            background: #181818;
            border-left: 5px solid #dfff00;
        }
        h1 {
            margin: 0 0 12px;
            font-size: 28px;
            line-height: 1;
            text-transform: uppercase;
        }
        p {
            margin: 0 0 14px;
            color: rgba(240, 240, 240, 0.76);
            line-height: 1.6;
        }
        code {
            display: block;
            margin-top: 14px;
            padding: 12px;
            overflow-wrap: anywhere;
            background: #0f0f0f;
            color: #dfff00;
        }
        a {
            color: #111;
            background: #dfff00;
            display: inline-flex;
            padding: 12px 16px;
            margin-top: 8px;
            text-decoration: none;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
    </style>
</head>
<body>
    <main class="panel">
        <h1>Database Belum Aktif</h1>
        <p>Halaman pesanan membutuhkan MySQL. Nyalakan MySQL di XAMPP, lalu pastikan database <strong>depottelur88</strong> tersedia.</p>
        <p>Setelah MySQL aktif, muat ulang halaman ini.</p>
        <code>' . $message . '</code>
        <a href="index.html">Kembali ke Beranda</a>
    </main>
</body>
</html>';
    exit;
}

function require_database()
{
    if (!database_connected()) {
        database_unavailable_page();
    }
}

function ensure_users_table()
{
    global $conn;

    require_database();

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
        id_user INT(11) NOT NULL AUTO_INCREMENT,
        nama_lengkap VARCHAR(100) NOT NULL,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id_user)
    )");

    $adminUsername = 'admin';
    $adminEmail = 'admin@depottelur36.local';
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);

    $check = mysqli_prepare($conn, 'SELECT id_user FROM users WHERE username = ? OR email = ? LIMIT 1');
    mysqli_stmt_bind_param($check, 'ss', $adminUsername, $adminEmail);
    mysqli_stmt_execute($check);
    $result = mysqli_stmt_get_result($check);
    $admin = mysqli_fetch_assoc($result);

    if ($admin) {
        $update = mysqli_prepare($conn, 'UPDATE users SET nama_lengkap = ?, username = ?, email = ?, password = ?, role = ? WHERE id_user = ?');
        $name = 'Administrator';
        $role = 'admin';
        $idUser = (int) $admin['id_user'];
        mysqli_stmt_bind_param($update, 'sssssi', $name, $adminUsername, $adminEmail, $adminPassword, $role, $idUser);
        mysqli_stmt_execute($update);
    } else {
        $insert = mysqli_prepare($conn, 'INSERT INTO users (nama_lengkap, username, email, password, role) VALUES (?, ?, ?, ?, ?)');
        $name = 'Administrator';
        $role = 'admin';
        mysqli_stmt_bind_param($insert, 'sssss', $name, $adminUsername, $adminEmail, $adminPassword, $role);
        mysqli_stmt_execute($insert);
    }
}

function ensure_customer_order_tables()
{
    global $conn;

    require_database();
    ensure_users_table();

    $checkColumn = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'id_customer'");
    if ($checkColumn && mysqli_num_rows($checkColumn) === 0) {
        mysqli_query($conn, "ALTER TABLE users ADD id_customer VARCHAR(50) NULL AFTER id_user");
    }

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS pesanan (
        id_pesanan INT(11) NOT NULL AUTO_INCREMENT,
        id_user INT(11) NOT NULL,
        id_customer VARCHAR(50) NULL,
        tanggal_pesanan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        status ENUM('Menunggu Konfirmasi','Diproses','Siap Diambil','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu Konfirmasi',
        catatan TEXT NULL,
        bukti_pembayaran VARCHAR(255) NULL,
        admin_hidden TINYINT(1) NOT NULL DEFAULT 0,
        total DECIMAL(14,2) NOT NULL DEFAULT 0,
        PRIMARY KEY (id_pesanan)
    )");

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS detail_pesanan (
        id_detail_pesanan INT(11) NOT NULL AUTO_INCREMENT,
        id_pesanan INT(11) NOT NULL,
        id_barang VARCHAR(50) NOT NULL,
        harga_satuan DECIMAL(14,2) NOT NULL DEFAULT 0,
        banyaknya INT(11) NOT NULL DEFAULT 1,
        jumlah DECIMAL(14,2) NOT NULL DEFAULT 0,
        PRIMARY KEY (id_detail_pesanan)
    )");

    $checkNotaColumn = mysqli_query($conn, "SHOW COLUMNS FROM pesanan LIKE 'id_nota'");
    if ($checkNotaColumn && mysqli_num_rows($checkNotaColumn) === 0) {
        mysqli_query($conn, "ALTER TABLE pesanan ADD id_nota INT(11) NULL AFTER id_customer");
    }

    $checkBuktiColumn = mysqli_query($conn, "SHOW COLUMNS FROM pesanan LIKE 'bukti_pembayaran'");
    if ($checkBuktiColumn && mysqli_num_rows($checkBuktiColumn) === 0) {
        mysqli_query($conn, "ALTER TABLE pesanan ADD bukti_pembayaran VARCHAR(255) NULL AFTER catatan");
    }

    $checkAdminHiddenColumn = mysqli_query($conn, "SHOW COLUMNS FROM pesanan LIKE 'admin_hidden'");
    if ($checkAdminHiddenColumn && mysqli_num_rows($checkAdminHiddenColumn) === 0) {
        mysqli_query($conn, "ALTER TABLE pesanan ADD admin_hidden TINYINT(1) NOT NULL DEFAULT 0 AFTER bukti_pembayaran");
    }
}

if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function next_customer_id()
{
    global $conn;

    require_database();

    $query = mysqli_query($conn, "SELECT COALESCE(MAX(CAST(id_customer AS UNSIGNED)), 1000) + 1 AS next_id FROM customer WHERE id_customer REGEXP '^[0-9]+$'");
    $row = $query ? mysqli_fetch_assoc($query) : null;

    return (string) ((int) ($row['next_id'] ?? 1001));
}

function ensure_customer_profile($user)
{
    global $conn;

    require_database();
    ensure_customer_order_tables();

    $idUser = (int) ($user['id_user'] ?? 0);
    $idCustomer = trim((string) ($user['id_customer'] ?? ''));

    if ($idCustomer) {
        return $idCustomer;
    }

    $name = trim($user['nama_lengkap'] ?? '');
    if ($name === '') {
        $name = trim($user['username'] ?? 'Pelanggan');
    }

    $find = mysqli_prepare($conn, 'SELECT id_customer FROM customer WHERE nama_customer = ? LIMIT 1');
    mysqli_stmt_bind_param($find, 's', $name);
    mysqli_stmt_execute($find);
    $result = mysqli_stmt_get_result($find);
    $customer = mysqli_fetch_assoc($result);

    if ($customer && trim((string) $customer['id_customer']) !== '') {
        $idCustomer = (string) $customer['id_customer'];
    } elseif ($customer) {
        $idCustomer = next_customer_id();
        $repair = mysqli_prepare($conn, "UPDATE customer SET id_customer = ? WHERE nama_customer = ? AND (id_customer IS NULL OR id_customer = '') LIMIT 1");
        mysqli_stmt_bind_param($repair, 'ss', $idCustomer, $name);
        mysqli_stmt_execute($repair);
    } else {
        $idCustomer = next_customer_id();
        $insert = mysqli_prepare($conn, 'INSERT INTO customer (id_customer, nama_customer) VALUES (?, ?)');
        mysqli_stmt_bind_param($insert, 'ss', $idCustomer, $name);
        mysqli_stmt_execute($insert);
    }

    if ($idUser > 0) {
        $update = mysqli_prepare($conn, 'UPDATE users SET id_customer = ? WHERE id_user = ?');
        mysqli_stmt_bind_param($update, 'si', $idCustomer, $idUser);
        mysqli_stmt_execute($update);
        $_SESSION['user']['id_customer'] = $idCustomer;
    }

    return $idCustomer;
}

function require_admin()
{
    ensure_users_table();

    $user = current_user();
    if (!$user || $user['role'] !== 'admin') {
        header('Location: /DepotTelur36/login.php?error=admin');
        exit;
    }
}

function require_customer()
{
    ensure_customer_order_tables();

    $user = current_user();
    if (!$user || $user['role'] !== 'pelanggan') {
        header('Location: /DepotTelur36/login.php');
        exit;
    }

    ensure_customer_profile($user);
}

function logout_user()
{
    $_SESSION = [];
    session_destroy();
}
?>
