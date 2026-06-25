<?php
require_once __DIR__ . '/../transaksi-helper.php';

$id_faktur = (int) ($_GET['id_faktur'] ?? 0);
$faktur = mysqli_fetch_assoc(mysqli_query($conn, "SELECT faktur.*, supplier.nama_supplier, supplier.alamat_supplier, supplier.no_telp_supplier, petugas.nama_petugas
    FROM faktur
    INNER JOIN supplier ON faktur.id_supplier=supplier.id_supplier
    INNER JOIN petugas ON faktur.id_petugas=petugas.id_petugas
    WHERE faktur.id_faktur='$id_faktur'"));

if (!$faktur) {
    header('Location: faktur-lihat.php');
    exit;
}

$detail = mysqli_query($conn, "SELECT detail_faktur.*, barang.nama_barang, barang.satuan, barang.harga_satuan
    FROM detail_faktur
    INNER JOIN barang ON detail_faktur.id_barang=barang.id_barang
    WHERE detail_faktur.id_faktur='$id_faktur'
    ORDER BY barang.nama_barang ASC");

$items = [];
while ($row = mysqli_fetch_assoc($detail)) {
    $items[] = $row;
}

$tanggal = strtotime($faktur['tanggal_faktur']);
$tanggalText = $tanggal ? date('d - m - y', $tanggal) : '';
$noFaktur = trim((string) ($faktur['no_faktur'] ?? ''));
$minimumRows = 9;
$emptyRows = max(0, $minimumRows - count($items));
$rowHeight = count($items) > 14 ? '7mm' : (count($items) > 9 ? '8.2mm' : '9.6mm');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Faktur <?php echo h($noFaktur !== '' ? $noFaktur : $faktur['id_faktur']); ?> - Depot Telur 36</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #eeeeee;
            color: #b40000;
            font-family: Arial, Helvetica, sans-serif;
        }

        .toolbar {
            display: flex;
            justify-content: center;
            gap: 10px;
            padding: 16px;
        }

        .toolbar a,
        .toolbar button {
            border: 0;
            background: #b40000;
            color: #fff;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
            padding: 10px 18px;
            text-decoration: none;
        }

        .toolbar a {
            background: #333;
        }

        .page {
            width: 297mm;
            min-height: 210mm;
            margin: 0 auto 20px;
            padding: 15mm 17mm 12mm;
            background: #fff;
        }

        .faktur {
            width: 100%;
        }

        .top-area {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 92mm;
            gap: 16mm;
            align-items: start;
            margin-bottom: 6mm;
        }

        .supplier {
            text-align: center;
        }

        .supplier-name {
            color: #d10000;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 32px;
            font-weight: 900;
            letter-spacing: 1px;
            line-height: 1;
            text-transform: uppercase;
        }

        .supplier-address {
            color: #d10000;
            font-size: 16px;
            font-weight: 900;
            line-height: 1.25;
            margin-top: 3mm;
            text-transform: uppercase;
        }

        .supplier-phone {
            color: #d10000;
            font-size: 22px;
            font-weight: 900;
            letter-spacing: 1px;
            margin-top: 2mm;
        }

        .meta {
            color: #b40000;
            font-size: 16px;
            font-weight: 800;
            padding-top: 3mm;
        }

        .meta-row {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 7px;
            align-items: end;
            margin-bottom: 2mm;
        }

        .meta-line {
            border-bottom: 2px dotted #b40000;
            min-height: 21px;
            padding: 0 8px;
            text-align: center;
        }

        .meta-full {
            border-bottom: 2px dotted #b40000;
            margin-bottom: 2mm;
            min-height: 21px;
            padding-left: 8mm;
        }

        .faktur-no {
            display: flex;
            gap: 5mm;
            color: #b40000;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 2mm;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        .items {
            color: #b40000;
            page-break-inside: avoid;
        }

        .items th,
        .items td {
            border: 2px solid #b40000;
        }

        .items th {
            color: #d10000;
            font-size: 22px;
            font-weight: 900;
            height: 10mm;
            line-height: 1;
            text-align: center;
        }

        .items td {
            color: #111;
            font-size: 16px;
            font-weight: 700;
            height: <?php echo h($rowHeight); ?>;
            padding: 1mm 2mm;
            vertical-align: middle;
        }

        .col-no {
            color: #d10000 !important;
            text-align: center;
            width: 7%;
        }

        .col-name {
            width: 38%;
        }

        .col-unit {
            text-align: center;
            width: 16%;
        }

        .col-price,
        .col-amount {
            text-align: right;
            width: 19.5%;
        }

        .bottom-grid {
            display: grid;
            grid-template-columns: 54% 46%;
            margin-top: -2px;
        }

        .signatures {
            display: grid;
            grid-template-columns: 1fr 1fr 1.35fr;
            min-height: 34mm;
            padding-top: 6mm;
        }

        .signature {
            color: #b40000;
            font-size: 16px;
            font-weight: 900;
            text-align: center;
        }

        .signature-name {
            color: #b40000;
            font-size: 14px;
            font-weight: 900;
            margin-top: 13mm;
            white-space: nowrap;
        }

        .account {
            color: #b40000;
            font-size: 16px;
            font-weight: 900;
            line-height: 1.7;
            text-align: center;
        }

        .summary td {
            border: 2px solid #b40000;
            color: #111;
            font-size: 18px;
            font-weight: 900;
            height: 10mm;
            padding: 1mm 3mm;
        }

        .summary-label {
            color: #d10000 !important;
            text-align: center;
        }

        .summary-value {
            text-align: right;
        }

        .paid-label {
            color: #d10000 !important;
            font-size: 24px !important;
            text-align: center;
        }

        @page {
            size: A4 landscape;
            margin: 0;
        }

        @media print {
            body {
                background: #fff;
            }

            .toolbar {
                display: none;
            }

            .page {
                height: 210mm;
                margin: 0;
                min-height: 0;
                overflow: hidden;
                padding: 15mm 17mm 12mm;
                width: 297mm;
            }

            .items thead {
                display: table-row-group;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="faktur-lihat.php">Kembali</a>
        <button type="button" onclick="window.print()">Print Faktur</button>
    </div>

    <main class="page">
        <section class="faktur">
            <div class="top-area">
                <div class="supplier">
                    <div class="supplier-name"><?php echo h($faktur['nama_supplier']); ?></div>
                    <?php if (!empty($faktur['alamat_supplier'])) { ?>
                        <div class="supplier-address"><?php echo h($faktur['alamat_supplier']); ?></div>
                    <?php } ?>
                    <?php if (!empty($faktur['no_telp_supplier'])) { ?>
                        <div class="supplier-phone"><?php echo h($faktur['no_telp_supplier']); ?></div>
                    <?php } ?>
                </div>

                <div class="meta">
                    <div class="meta-row">
                        <span>Tanggal,</span>
                        <span class="meta-line"><?php echo h($tanggalText); ?></span>
                    </div>
                    <div class="meta-row">
                        <span>Kepada YTH :</span>
                        <span></span>
                    </div>
                    <div class="meta-full">Depot Telur 36</div>
                    <div class="meta-full">&nbsp;</div>
                </div>
            </div>

            <div class="faktur-no">
                <span>No Faktur: <?php echo h($noFaktur !== '' ? $noFaktur : '-'); ?></span>
                <span>ID Faktur: <?php echo h($faktur['id_faktur']); ?></span>
                <span>Petugas: <?php echo h($faktur['nama_petugas']); ?></span>
            </div>

            <table class="items">
                <thead>
                    <tr>
                        <th class="col-no">No.</th>
                        <th class="col-name">Nama Barang</th>
                        <th class="col-unit">Satuan</th>
                        <th class="col-price">Harga Beli</th>
                        <th class="col-amount">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $index => $row) { ?>
                        <tr>
                            <td class="col-no"><?php echo h($index + 1); ?></td>
                            <td class="col-name"><?php echo h($row['nama_barang']); ?></td>
                            <td class="col-unit"><?php echo h($row['quantity'] . ' ' . $row['satuan']); ?></td>
                            <td class="col-price"><?php echo h(number_format(((float) $row['jumlah']) / max(1, (int) $row['quantity']), 0, ',', '.')); ?></td>
                            <td class="col-amount"><?php echo h(number_format((float) $row['jumlah'], 0, ',', '.')); ?></td>
                        </tr>
                    <?php } ?>
                    <?php for ($i = 0; $i < $emptyRows; $i++) { ?>
                        <tr>
                            <td class="col-no"><?php echo h(count($items) + $i + 1); ?></td>
                            <td class="col-name">&nbsp;</td>
                            <td class="col-unit">&nbsp;</td>
                            <td class="col-price">&nbsp;</td>
                            <td class="col-amount">&nbsp;</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <div class="bottom-grid">
                <div class="signatures">
                    <div class="signature">
                        Penerima
                        <div class="signature-name">(....................)</div>
                    </div>
                    <div class="signature">
                        Hormat Kami
                        <div class="signature-name">(....................)</div>
                    </div>
                    <div class="account">
                        Catatan Pembayaran<br>
                        <?php echo h($faktur['nama_supplier']); ?>
                    </div>
                </div>

                <table class="summary">
                    <tr>
                        <td class="summary-label">Total</td>
                        <td class="summary-value"><?php echo h(number_format((float) $faktur['total'], 0, ',', '.')); ?></td>
                    </tr>
                    <tr>
                        <td class="paid-label">Uang Dibayar</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td></td>
                    </tr>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
