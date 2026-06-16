<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Harian PT CLEANIFY INDONESIA</title>
    <link rel="icon" href="<?= base_url('assets/images/logothumb.png') ?>" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #1a1a1a;
            background: white;
        }

        #laporan {
            font-size: 9px;
        }

        .kop {
            display: flex;
            align-items: center;
            border-bottom: 3px solid #2ec53a;
            padding-bottom: 10px;
            margin-bottom: 4px;
        }

        .kop img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            margin-right: 16px;
        }

        .kop-text h1 {
            font-size: 18px;
            font-weight: 700;
            color: #2ec53a;
            letter-spacing: 1px;
        }

        .kop-text p {
            font-size: 10px;
            color: #555;
            margin-top: 2px;
        }

        .garis-bawah-tipis {
            border-top: 1px solid #ccc;
            margin-bottom: 16px;
        }

        .judul-laporan {
            text-align: center;
            margin-bottom: 16px;
        }

        .judul-laporan h2 {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .judul-laporan p {
            font-size: 10px;
            color: #555;
            margin-top: 3px;
        }

        .info-filter {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 6px;
            padding: 8px 12px;
            margin-bottom: 16px;
            font-size: 10px;
            color: #555;
        }

        .info-filter span {
            font-weight: 600;
            color: #1a1a1a;
        }

        .ringkasan {
            display: flex;
            gap: 5px;
            margin-bottom: 12px;
        }

        .ringkasan-item {
            flex: 1;
            border: 1px solid #d1fae5;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
            background: #f0fdf4;
        }

        .ringkasan-item .nilai {
            font-size: 10px;
            font-weight: 700;
            color: #16a34a;
        }

        .ringkasan-item .label {
            font-size: 8px;
            color: #555;
            margin-top: 3px;
        }

        .section {
            margin-bottom: 12px;
            page-break-inside: avoid;
        }

        .section-title {
            font-size: 9px;
            font-weight: 700;
            color: white;
            background: #2ec53a;
            padding: 4px 8px;
            border-radius: 4px 4px 0 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        thead th {
            background: #f0fdf4;
            border: 1px solid #d1fae5;
            padding: 4px 6px;
            text-align: left;
            font-weight: 700;
            color: #065f46;
            font-size: 9px;
        }

        tbody td {
            border: 1px solid #e5e7eb;
            padding: 3px 6px;
            color: #1a1a1a;
            font-size: 9px;
        }

        tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .nominal {
            font-weight: 600;
            color: #16a34a;
        }

        .total-box {
            border: 2px solid #2ec53a;
            border-radius: 8px;
            padding: 8px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            background: #f0fdf4;
        }

        .total-box .label {
            font-size: 10px;
            font-weight: 700;
        }

        .total-box .nilai {
            font-size: 13px;
            font-weight: 700;
            color: #16a34a;
        }

        .footer {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
            font-size: 10px;
        }

        .ttd {
            text-align: center;
            width: 160px;
        }

        .ttd p {
            margin-bottom: 50px;
        }

        .ttd .nama {
            font-weight: 700;
            border-top: 1px solid #1a1a1a;
            padding-top: 4px;
        }

        .btn-area {
            text-align: right;
            margin-bottom: 16px;
        }

        .btn-pdf {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        @media print {
            .btn-area {
                display: none;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    <div class="btn-area">
        <button class="btn-pdf" onclick="downloadPDF()">📄 Download PDF</button>
    </div>

    <div id="laporan">
        <!-- KOP -->
        <div class="kop">
            <img src="<?= base_url('assets/images/logothumb.png') ?>" alt="Logo Cleanify">
            <div class="kop-text">
                <h1><b>PT CLEANIFY INDONESIA</b></h1>
                <p><b>Layanan Kebersihan Profesional<br>Jl. Medan No. 123, Medan, Sumatera Utara</b></p>
            </div>
        </div>
        <div class="garis-bawah-tipis"></div>

        <!-- JUDUL -->
        <div class="judul-laporan">
            <h2>PT CLEANIFY INDONESIA</h2>
            <h2>Laporan Pendapatan Harian</h2>
            <p>Tanggal: <b><?= date('d F Y', strtotime($tanggal)) ?></b></p>
        </div>

        <!-- INFO -->
        <div class="info-filter">
            Laporan ini menampilkan data transaksi yang telah <span>lunas</span> dan <span>tidak direfund</span>
            pada tanggal <span><?= date('d F Y', strtotime($tanggal)) ?></span>.
            Total transaksi: <span><?= $jumlah ?> transaksi</span>
        </div>

        <!-- RINGKASAN -->
        <div class="ringkasan">
            <div class="ringkasan-item">
                <div class="nilai"><?= $jumlah ?></div>
                <div class="label">Total Transaksi</div>
            </div>
            <div class="ringkasan-item">
                <div class="nilai">Rp <?= number_format($total, 0, ',', '.') ?></div>
                <div class="label">Total Pendapatan</div>
            </div>
        </div>

        <!-- TABEL DETAIL TRANSAKSI -->
        <div class="section">
            <div class="section-title">Detail Transaksi — <?= date('d F Y', strtotime($tanggal)) ?></div>
            <table>
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">ID Booking</th>
                        <th class="text-center">Nama Pelanggan</th>
                        <th class="text-center">No. HP</th>
                        <th class="text-center">Jadwal Layanan</th>
                        <th class="text-center">Metode Bayar</th>
                        <th class="text-center">Status Booking</th>
                        <th class="text-center">Jumlah Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($transaksi)): ?>
                        <?php foreach ($transaksi as $i => $row): ?>
                            <tr>
                                <td class="text-center"><?= $i + 1 ?></td>
                                <td class="text-center">#<?= $row['id_booking'] ?? '-' ?></td>
                                <td class="text-center"><?= $row['nama_pelanggan'] ?? '-' ?></td>
                                <td class="text-center"><?= $row['no_hp'] ?? '-' ?></td>
                                <td class="text-center"><?= $row['jadwal_layanan'] ? date('d/m/Y H:i', strtotime($row['jadwal_layanan'])) : '-' ?></td>
                                <td class="text-center"><?= ucfirst($row['metode_bayar'] ?? '-') ?></td>
                                <td class="text-center"><?= ucfirst($row['status'] ?? '-') ?></td>
                                <td class="text-center nominal">Rp <?= number_format($row['jumlah_bayar'] ?? 0, 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada transaksi pada tanggal ini</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- TOTAL -->
        <div class="total-box">
            <div class="label"><b>TOTAL PENDAPATAN — <?= date('d F Y', strtotime($tanggal)) ?></b></div>
            <div class="nilai">Rp <?= number_format($total, 0, ',', '.') ?></div>
        </div>

        <!-- TTD -->
        <div class="footer">
            <div class="ttd">
                <p>Medan, <?= date('d F Y') ?></p>
                <div class="nama">Administrator - Rosa Xennia</div>
            </div>
        </div>
    </div>

    <script>
        function downloadPDF() {
            const element = document.getElementById('laporan');
            const opt = {
                margin: [10, 10, 10, 10],
                filename: 'laporan_harian_cleanify_<?= $tanggal ?>.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2,
                    useCORS: true
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>

</html>