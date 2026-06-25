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

function format_date_display($date)
{
    if (empty($date)) {
        return '';
    }
    $timestamp = strtotime($date);
    return $timestamp ? date('d/m/Y', $timestamp) : $date;
}

function parse_date_input($value)
{
    $value = trim($value);
    if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $value, $matches)) {
        return sprintf('%04d-%02d-%02d', (int) $matches[3], (int) $matches[2], (int) $matches[1]);
    }
    return $value;
}

function recalculate_nota_total($id_nota)
{
    global $conn;
    $id_nota = (int) $id_nota;
    $query = mysqli_query($conn, "SELECT COALESCE(SUM(jumlah), 0) AS total FROM detail_nota WHERE id_nota='$id_nota'");
    $row = mysqli_fetch_assoc($query);
    $total = (float) ($row['total'] ?? 0);
    mysqli_query($conn, "UPDATE nota SET total='$total' WHERE id_nota='$id_nota'");
}

function recalculate_faktur_total($id_faktur)
{
    global $conn;
    $id_faktur = (int) $id_faktur;
    $query = mysqli_query($conn, "SELECT COALESCE(SUM(jumlah), 0) AS total FROM detail_faktur WHERE id_faktur='$id_faktur'");
    $row = mysqli_fetch_assoc($query);
    $total = (float) ($row['total'] ?? 0);
    mysqli_query($conn, "UPDATE faktur SET total='$total' WHERE id_faktur='$id_faktur'");
}

function update_stok_barang($id_barang, $delta)
{
    global $conn;
    $id_barang = mysqli_real_escape_string($conn, (string) $id_barang);
    $delta = (int) $delta;
    if ($id_barang === '' || $delta === 0) {
        return;
    }
    mysqli_query($conn, "UPDATE barang SET stok_barang = stok_barang + ($delta) WHERE id_barang='$id_barang'");
}

function adjust_stok_nota($id_barang, $quantity_change)
{
    update_stok_barang($id_barang, -((int) $quantity_change));
}

function adjust_stok_faktur($id_barang, $quantity_change)
{
    update_stok_barang($id_barang, (int) $quantity_change);
}

function options($table, $idColumn, $labelColumn, $selected = null)
{
    global $conn;

    $allowed = [
        'barang' => ['id_barang', 'nama_barang'],
        'customer' => ['id_customer', 'nama_customer'],
        'petugas' => ['id_petugas', 'nama_petugas'],
        'supplier' => ['id_supplier', 'nama_supplier'],
        'nota' => ['id_nota', 'tanggal_nota'],
        'faktur' => ['id_faktur', 'no_faktur'],
        'pesanan' => ['id_pesanan', 'tanggal_pesanan'],
    ];

    if (!isset($allowed[$table]) || $allowed[$table] !== [$idColumn, $labelColumn]) {
        return '';
    }

    $html = '';
    $query = mysqli_query($conn, "SELECT `$idColumn`, `$labelColumn` FROM `$table` ORDER BY `$idColumn` DESC");
    while ($row = mysqli_fetch_assoc($query)) {
        $value = $row[$idColumn];
        $isSelected = (string) $value === (string) $selected ? ' selected' : '';
        $html .= '<option value="' . h($value) . '"' . $isSelected . '>' . h($value . ' - ' . $row[$labelColumn]) . '</option>';
    }

    return $html;
}

function transaction_header($title, $active)
{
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

        .content { padding: 34px; }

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

        .date-field-group {
            position: relative;
        }

        .date-field-group .form-control {
            padding-right: 44px;
        }

        .date-field-group .date-picker-button {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: var(--carbon);
            font-size: 1.1rem;
            cursor: pointer;
            padding: 4px;
        }

        .date-field-group .date-picker-button:hover {
            color: var(--accent);
        }

        label {
            color: var(--muted);
            font-size: 0.78rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        @media print {
            .sidebar, .topbar .btn { display: none; }
            .app-shell { display: block; }
            .content { padding: 0; }
            .panel { box-shadow: none; border: 0; }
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
        <a class="side-link" href="../../master/barang/barang-lihat.php">Barang <i class="fa fa-angle-right"></i></a>
        <a class="side-link" href="../../master/customer/customer-lihat.php">Customer <i class="fa fa-angle-right"></i></a>
        <a class="side-link" href="../../master/petugas/petugas-lihat.php">Petugas <i class="fa fa-angle-right"></i></a>
        <a class="side-link" href="../../master/supplier/supplier-lihat.php">Supplier <i class="fa fa-angle-right"></i></a>
        <div class="nav-label">Transaksi</div>
        <a class="side-link <?php echo $active === 'nota' ? 'active' : ''; ?>" href="../nota/nota-lihat.php">Nota <i class="fa fa-angle-right"></i></a>
        <a class="side-link <?php echo $active === 'faktur' ? 'active' : ''; ?>" href="../faktur/faktur-lihat.php">Faktur <i class="fa fa-angle-right"></i></a>
        <a class="side-link <?php echo $active === 'pesanan' ? 'active' : ''; ?>" href="../pesanan/pesanan-lihat.php">Pesanan Customer <i class="fa fa-angle-right"></i></a>
        <div class="nav-label">Akun</div>
        <a class="side-link" href="../../logout.php">Keluar <i class="fa fa-sign-out"></i></a>
    </aside>
    <main class="content">
        <div class="topbar">
            <div>
                <p class="eyebrow">Transaksi</p>
                <h1><?php echo h($title); ?></h1>
            </div>
            <a class="btn btn-dark" href="../../dashboard.php">Kembali ke Dashboard</a>
        </div>
<?php
}

function transaction_footer()
{
?>
    </main>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.date-field-group').forEach(function (group) {
            var display = group.querySelector('.date-display');
            var hidden = group.querySelector('.date-hidden');
            var nativeInput = group.querySelector('.date-native');
            var button = group.querySelector('.date-picker-button');

            if (!display || !hidden || !nativeInput || !button) {
                return;
            }

            function syncFromNative() {
                if (nativeInput.value) {
                    var parts = nativeInput.value.split('-');
                    if (parts.length === 3) {
                        display.value = parts[2] + '/' + parts[1] + '/' + parts[0];
                        hidden.value = nativeInput.value;
                    }
                }
            }

            function syncFromDisplay() {
                var parts = display.value.split('/');
                if (parts.length === 3) {
                    var day = parts[0].padStart(2, '0');
                    var month = parts[1].padStart(2, '0');
                    var year = parts[2];
                    if (/^\d{4}$/.test(year) && /^\d{2}$/.test(month) && /^\d{2}$/.test(day)) {
                        var dateValue = year + '-' + month + '-' + day;
                        nativeInput.value = dateValue;
                        hidden.value = dateValue;
                        display.value = day + '/' + month + '/' + year;
                    }
                }
            }

            button.addEventListener('click', function () {
                if (typeof nativeInput.showPicker === 'function') {
                    nativeInput.showPicker();
                } else if (typeof nativeInput.click === 'function') {
                    nativeInput.click();
                } else {
                    nativeInput.focus();
                }
            });

            nativeInput.addEventListener('input', syncFromNative);
            display.addEventListener('blur', syncFromDisplay);

            var form = group.closest('form');
            if (form) {
                form.addEventListener('submit', syncFromDisplay);
            }

            syncFromNative();
        });
    });
</script>
</body>
</html>
<?php
}
?>
