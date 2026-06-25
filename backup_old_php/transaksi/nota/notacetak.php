<?php
require_once __DIR__ . '/../transaksi-helper.php';

$id_nota = (int) ($_GET['id_nota'] ?? 0);
$nota = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nota.*, customer.nama_customer, petugas.nama_petugas
    FROM nota
    INNER JOIN customer ON nota.id_customer=customer.id_customer
    INNER JOIN petugas ON nota.id_petugas=petugas.id_petugas
    WHERE nota.id_nota='$id_nota'"));

if (!$nota) {
    header('Location: nota-lihat.php');
    exit;
}

$detail = mysqli_query($conn, "SELECT detail_nota.*, barang.nama_barang, barang.satuan, barang.harga_satuan
    FROM detail_nota
    INNER JOIN barang ON detail_nota.id_barang=barang.id_barang
    WHERE detail_nota.id_nota='$id_nota'
    ORDER BY barang.nama_barang ASC");

$items = [];
while ($row = mysqli_fetch_assoc($detail)) {
    $items[] = $row;
}

$minimumRows = 13;
$emptyRows = max(0, $minimumRows - count($items));
$tanggal = strtotime($nota['tanggal_nota']);
$tanggalHari = $tanggal ? date('d', $tanggal) : '';
$tanggalBulan = $tanggal ? date('m', $tanggal) : '';
$tanggalTahun = $tanggal ? date('y', $tanggal) : '';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota <?php echo h($nota['id_nota']); ?> - Depot Telur 36</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #eeeeee;
            color: #111;
            font-family: "Times New Roman", Times, serif;
        }

        .toolbar {
            display: flex;
            justify-content: center;
            gap: 10px;
            padding: 18px;
            font-family: Arial, sans-serif;
        }

        .toolbar a,
        .toolbar button {
            border: 0;
            background: #078fd3;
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

        .nota-page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 24px;
            padding: 11mm 15mm 10mm;
            background: #fff;
        }

        .nota {
            width: 100%;
        }

        .top-dash {
            border-top: 3px dashed #1a1a1a;
            margin-bottom: 7mm;
        }

        .header {
            display: grid;
            grid-template-columns: 58% 42%;
            gap: 7mm;
            align-items: start;
            margin-bottom: 7mm;
        }

        .brand-title {
            color: #078fd3;
            font-family: Impact, "Arial Black", sans-serif;
            font-size: 43px;
            font-weight: 900;
            letter-spacing: 1px;
            line-height: 0.95;
            text-shadow:
                1px 1px 0 #025f9b,
                2px 2px 0 rgba(0, 0, 0, 0.22);
            white-space: nowrap;
        }

        .tagline {
            font-family: Impact, "Arial Black", sans-serif;
            font-size: 18px;
            letter-spacing: 0.5px;
            margin-top: 6px;
            text-transform: uppercase;
        }

        .phone {
            font-size: 21px;
            font-weight: 700;
            margin-top: 6px;
            text-align: center;
        }

        .customer-box {
            font-size: 16px;
            padding-top: 1mm;
        }

        .date-row {
            display: grid;
            grid-template-columns: auto 1fr auto auto;
            gap: 5px;
            align-items: baseline;
            margin-bottom: 3mm;
        }

        .date-line {
            border-bottom: 2px dotted #111;
            min-height: 18px;
            text-align: center;
        }

        .to-label {
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 3mm 27mm;
        }

        .customer-line {
            border-bottom: 2px dotted #111;
            min-height: 20px;
            margin-bottom: 5mm;
            padding-left: 3mm;
        }

        .note-number {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 1.5mm;
        }

        .note-number span {
            display: inline-block;
            border-bottom: 2px solid #111;
            min-width: 35mm;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            page-break-inside: avoid;
        }

        .items th,
        .items td {
            border: 2px solid #111;
        }

        .items th {
            background: #078fd3;
            color: #fff;
            font-family: Arial, sans-serif;
            font-size: 19px;
            font-weight: 900;
            height: 13mm;
            line-height: 0.95;
            text-align: center;
            text-shadow:
                1px 1px 0 #111,
                -1px -1px 0 #111,
                1px -1px 0 #111,
                -1px 1px 0 #111;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .items td {
            font-size: 15px;
            height: 8.5mm;
            padding: 1mm 2mm;
            vertical-align: middle;
        }

        .qty {
            text-align: center;
            width: 13%;
        }

        .name {
            width: 43%;
        }

        .price {
            text-align: right;
            width: 21%;
        }

        .amount {
            text-align: right;
            width: 23%;
        }

        .summary-row td {
            border-top: 0;
        }

        .signature-cell {
            border: 0 !important;
            font-size: 19px !important;
            font-weight: 700;
            height: 12mm !important;
            padding-top: 3mm !important;
            text-align: center;
        }

        .total-label {
            border: 0 !important;
            font-size: 22px !important;
            font-weight: 700;
            height: 12mm !important;
            padding-top: 3mm !important;
            text-align: right;
        }

        .total-value {
            border: 2px solid #111 !important;
            font-size: 18px !important;
            font-weight: 700;
            text-align: right;
        }

        .signature-bottom td {
            border: 0 !important;
            font-size: 16px;
            font-weight: 700;
            height: 19mm;
            padding-top: 10mm;
            text-align: center;
            white-space: nowrap;
        }

        .thanks {
            font-family: Arial, sans-serif;
            font-size: 26px;
            margin-top: 3mm;
            text-align: right;
        }

        @page {
            size: A4 portrait;
            margin: 0;
        }

        @media print {
            body {
                background: #fff;
            }

            .toolbar {
                display: none;
            }

            .nota-page {
                margin: 0;
                height: 297mm;
                min-height: 0;
                overflow: hidden;
                padding: 11mm 15mm 10mm;
                width: 210mm;
            }

            .items thead {
                display: table-row-group;
            }

            .items th {
                background: #078fd3 !important;
                box-shadow: inset 0 0 0 1000px #078fd3;
                color: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="nota-lihat.php">Kembali</a>
        <button type="button" onclick="window.print()">Print Nota</button>
    </div>

    <main class="nota-page">
        <section class="nota">
            <div class="top-dash"></div>

            <div class="header">
                <div>
                    <div class="brand-title">DEPOT TELUR 36</div>
                    <div class="tagline">Menyediakan Kebutuhan Sembako Anda</div>
                    <div class="phone">Telp. / Wa : 0812 8011 9875</div>
                </div>

                <div class="customer-box">
                    <div class="date-row">
                        <span>Tanggal,</span>
                        <span class="date-line"><?php echo h($tanggalHari . '/' . $tanggalBulan); ?></span>
                        <span>20</span>
                        <span><?php echo h($tanggalTahun); ?>,</span>
                    </div>
                    <div class="to-label">Kepada Yth,</div>
                    <div class="customer-line"><?php echo h($nota['nama_customer']); ?></div>
                    <div class="customer-line">&nbsp;</div>
                </div>
            </div>

            <div class="note-number">NOTA NO : <span><?php echo h($nota['id_nota']); ?></span></div>

            <table class="items">
                <thead>
                    <tr>
                        <th class="qty">Banyak<br>nya</th>
                        <th class="name">Nama Barang</th>
                        <th class="price">Harga<br>Satuan</th>
                        <th class="amount">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $row) { ?>
                        <tr>
                            <td class="qty"><?php echo h($row['banyaknya'] . ' ' . $row['satuan']); ?></td>
                            <td class="name"><?php echo h($row['nama_barang']); ?></td>
                            <td class="price"><?php echo h(rupiah($row['harga_satuan'])); ?></td>
                            <td class="amount"><?php echo h(rupiah($row['jumlah'])); ?></td>
                        </tr>
                    <?php } ?>
                    <?php for ($i = 0; $i < $emptyRows; $i++) { ?>
                        <tr>
                            <td class="qty">&nbsp;</td>
                            <td class="name">&nbsp;</td>
                            <td class="price">&nbsp;</td>
                            <td class="amount">&nbsp;</td>
                        </tr>
                    <?php } ?>
                    <tr class="summary-row">
                        <td class="signature-cell">Tanda Terima</td>
                        <td class="signature-cell">Hormat Kami,</td>
                        <td class="total-label">Total (Rp)</td>
                        <td class="total-value"><?php echo h(number_format((float) $nota['total'], 0, ',', '.')); ?></td>
                    </tr>
                    <tr class="signature-bottom">
                        <td>(....................)</td>
                        <td>(....................)</td>
                        <td colspan="2"></td>
                    </tr>
                </tbody>
            </table>

            <div class="thanks">Terimakasih</div>
        </section>
    </main>
</body>
</html>
