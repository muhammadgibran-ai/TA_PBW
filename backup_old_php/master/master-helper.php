<?php
require_once __DIR__ . '/../auth.php';
require_admin();

if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

function rupiah($value)
{
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}

function ensure_barang_gambar_column()
{
    global $conn;

    $check = mysqli_query($conn, "SHOW COLUMNS FROM barang LIKE 'gambar_barang'");
    if ($check && mysqli_num_rows($check) === 0) {
        mysqli_query($conn, "ALTER TABLE barang ADD gambar_barang VARCHAR(255) NULL AFTER harga_satuan");
    }
}

function upload_barang_image($fieldName, $idBarang, $currentPath = '')
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return [$currentPath, ''];
    }

    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return [$currentPath, 'Gambar gagal diupload. Coba pilih file lain.'];
    }

    $tmpName = $_FILES[$fieldName]['tmp_name'];
    $originalName = $_FILES[$fieldName]['name'];
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($extension, $allowedExtensions, true) || !getimagesize($tmpName)) {
        return [$currentPath, 'Format gambar harus JPG, PNG, atau WEBP.'];
    }

    $uploadDir = __DIR__ . '/../images/barang';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $safeId = preg_replace('/[^a-zA-Z0-9_-]/', '-', (string) $idBarang);
    $filename = $safeId . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $extension;
    $destination = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($tmpName, $destination)) {
        return [$currentPath, 'Gambar tidak bisa disimpan ke folder images/barang.'];
    }

    return ['images/barang/' . $filename, ''];
}

function table_count($table)
{
    global $conn;

    $allowed = ['barang', 'customer', 'petugas', 'supplier', 'nota', 'faktur'];
    if (!in_array($table, $allowed, true)) {
        return 0;
    }

    $query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM `$table`");
    if (!$query) {
        return 0;
    }

    $row = mysqli_fetch_assoc($query);
    return (int) ($row['total'] ?? 0);
}

function master_header($title, $active)
{
    $menus = [
        'barang' => ['Barang', '../barang/barang-lihat.php'],
        'customer' => ['Customer', '../customer/customer-lihat.php'],
        'petugas' => ['Petugas', '../petugas/petugas-lihat.php'],
        'supplier' => ['Supplier', '../supplier/supplier-lihat.php'],
        'nota' => ['Nota', '../../transaksi/nota/nota-lihat.php'],
        'faktur' => ['Faktur', '../../transaksi/faktur/faktur-lihat.php'],
        'pesanan' => ['Pesanan Customer', '../../transaksi/pesanan/pesanan-lihat.php'],
    ];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo h($title); ?> - Depot Telur 36</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        :root {
            --carbon: #171717;
            --panel: #242424;
            --muted: #6f6f68;
            --off-white: #f4f4f0;
            --accent: #dfff00;
            --line: rgba(23, 23, 23, 0.12);
            --font-display: 'Barlow Condensed', sans-serif;
            --font-mono: 'Space Mono', monospace;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f5f5ef;
            color: var(--carbon);
            font-family: var(--font-mono);
        }

        .app-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
        }

        .sidebar {
            background: var(--carbon);
            color: var(--off-white);
            padding: 30px 22px;
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .brand {
            font-family: var(--font-display);
            font-size: 2.2rem;
            font-weight: 900;
            line-height: 0.86;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            margin-bottom: 32px;
        }

        .brand span { color: var(--accent); }

        .nav-label {
            color: #a7a7a0;
            font-size: 0.75rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            margin: 22px 0 10px;
        }

        .side-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 42px;
            color: var(--off-white);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 10px 12px;
            margin-bottom: 8px;
            text-decoration: none;
            font-size: 0.86rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .side-link:hover,
        .side-link.active {
            color: var(--carbon);
            background: var(--accent);
            text-decoration: none;
        }

        .content {
            padding: 34px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            align-items: flex-start;
            margin-bottom: 28px;
        }

        .eyebrow {
            color: var(--muted);
            font-size: 0.78rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        h1 {
            font-family: var(--font-display);
            font-size: clamp(3rem, 8vw, 5.6rem);
            line-height: 0.84;
            text-transform: uppercase;
            margin: 0;
        }

        .panel {
            background: #fff;
            border: 1px solid var(--line);
            padding: 22px;
            box-shadow: 0 18px 55px rgba(23, 23, 23, 0.08);
        }

        .btn-accent {
            background: var(--accent);
            color: var(--carbon);
            border: 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .table th {
            background: var(--carbon);
            color: var(--off-white);
            border-color: var(--carbon);
            text-transform: uppercase;
            font-size: 0.78rem;
            letter-spacing: 0.08em;
        }

        .form-control {
            min-height: 46px;
            border-radius: 0;
            font-family: var(--font-mono);
        }

        label {
            color: var(--muted);
            font-size: 0.78rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        @media (max-width: 860px) {
            .app-shell { grid-template-columns: 1fr; }
            .sidebar {
                position: static;
                height: auto;
            }
            .content { padding: 24px; }
            .topbar { flex-direction: column; }
        }
    </style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">Depot Telur <span>36</span></div>
        <a class="side-link" href="../../dashboard.php">Dashboard <i class="fa fa-home"></i></a>
        <div class="nav-label">Master</div>
        <?php foreach (['barang', 'customer', 'petugas', 'supplier'] as $key) { ?>
            <a class="side-link <?php echo $active === $key ? 'active' : ''; ?>" href="<?php echo h($menus[$key][1]); ?>">
                <?php echo h($menus[$key][0]); ?> <i class="fa fa-angle-right"></i>
            </a>
        <?php } ?>
        <div class="nav-label">Transaksi</div>
        <?php foreach (['nota', 'faktur', 'pesanan'] as $key) { ?>
            <a class="side-link <?php echo $active === $key ? 'active' : ''; ?>" href="<?php echo h($menus[$key][1]); ?>">
                <?php echo h($menus[$key][0]); ?> <i class="fa fa-angle-right"></i>
            </a>
        <?php } ?>
        <div class="nav-label">Akun</div>
        <a class="side-link" href="../../logout.php">Keluar <i class="fa fa-sign-out"></i></a>
    </aside>
    <main class="content">
        <div class="topbar">
            <div>
                <p class="eyebrow">Master Data</p>
                <h1><?php echo h($title); ?></h1>
            </div>
            <a class="btn btn-dark" href="../../dashboard.php">Kembali ke Dashboard</a>
        </div>
<?php
}

function master_footer()
{
?>
    </main>
</div>
</body>
</html>
<?php
}
?>
