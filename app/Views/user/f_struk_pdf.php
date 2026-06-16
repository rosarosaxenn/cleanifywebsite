<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran</title>
    <link rel="icon" href="<?= base_url('assets/images/logothumb.png') ?>" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f0f4f8;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 20px 20px;
            color: #1a202c;
            box-sizing: border-box;
        }

        .struk-wrapper {
            width: 400px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
        }

        /* ====== HEADER ====== */
        .struk-header {
            background: linear-gradient(135deg, #0a2c60 0%, #1a6ed4 60%, #2b82ef 100%);
            padding: 32px 28px 24px;
            position: relative;
            overflow: hidden;
        }

        .struk-header::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
        }

        .struk-header::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 60px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
        }

        .brand-row {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 20px;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }

        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: white;
            line-height: 1;
        }

        .brand-sub {
            font-size: 10px;
            color: rgba(255, 255, 255, 0.55);
            letter-spacing: 2px;
            font-weight: 500;
            margin-top: 2px;
        }

        .struk-title-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .struk-label {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.55);
            letter-spacing: 1.5px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .struk-id {
            font-size: 20px;
            font-weight: 700;
            color: white;
            letter-spacing: -0.5px;
        }

        .struk-status {
            background: #22c55e;
            color: white;
            padding: 5px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* ====== ZIGZAG DIVIDER ====== */
        .zigzag {
            height: 20px;
            background: white;
            position: relative;
        }

        .zigzag::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 20px;
            background: linear-gradient(135deg, #0a2c60 0%, #1a6ed4 60%, #2b82ef 100%);
            clip-path: polygon(0 0, 20px 100%, 40px 0, 60px 100%, 80px 0,
                    100px 100%, 120px 0, 140px 100%, 160px 0,
                    180px 100%, 200px 0, 220px 100%, 240px 0,
                    260px 100%, 280px 0, 300px 100%, 320px 0,
                    340px 100%, 360px 0, 380px 100%, 400px 0,
                    420px 100%, 440px 0, 460px 100%, 480px 0,
                    480px 0, 0 0);
        }

        /* ====== BODY ====== */
        .struk-body {
            padding: 24px 28px;
        }

        .info-section {
            margin-bottom: 20px;
        }

        .info-section-title {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #94a3b8;
            text-transform: uppercase;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .info-item {}

        .info-item.full {
            grid-column: 1 / -1;
        }

        .info-key {
            font-size: 11px;
            color: #94a3b8;
            font-weight: 500;
            margin-bottom: 3px;
        }

        .info-val {
            font-size: 13px;
            font-weight: 600;
            color: #1a202c;
        }

        /* ====== LAYANAN TABLE ====== */
        .layanan-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        .layanan-table thead th {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #64748b;
            text-transform: uppercase;
            padding: 8px 10px;
            background: #f8fafc;
            border-radius: 6px;
        }

        .layanan-table thead th:last-child {
            text-align: right;
        }

        .layanan-table tbody tr {
            border-bottom: 1px dashed #e2e8f0;
        }

        .layanan-table tbody tr:last-child {
            border-bottom: none;
        }

        .layanan-table td {
            padding: 10px 10px;
            font-size: 13px;
            color: #334155;
        }

        .layanan-table td:last-child {
            text-align: right;
            font-weight: 600;
        }

        .layanan-table td small {
            display: block;
            font-size: 11px;
            color: #94a3b8;
            font-weight: 400;
        }

        /* ====== TOTAL SECTION ====== */
        .total-section {
            background: #f8fafc;
            border-radius: 12px;
            padding: 16px;
            margin-top: 16px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 5px;
        }

        .total-row:last-child {
            margin-bottom: 0;
        }

        .total-row.discount {
            color: #16a34a;
        }

        .total-row.grand {
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            margin-top: 3px;
            font-size: 16px;
            font-weight: 700;
            color: #0a2c60;
        }

        .total-row.grand span:last-child {
            color: #1a6ed4;
        }

        /* ====== PAYMENT BADGE ====== */
        .payment-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
        }

        .payment-badge.cash {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #15803d;
        }

        /* ====== DOWNLOAD BUTTON (hanya tampil di browser, tidak di print/PDF) ====== */
        .print-btn-area {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 24px;
        }

        .btn-download {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: linear-gradient(135deg, #1a6ed4, #2b82ef);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(43, 130, 239, 0.35);
            transition: all 0.2s;
        }

        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(43, 130, 239, 0.4);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: #f1f5f9;
            color: #475569;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-back:hover {
            background: #e2e8f0;
            color: #1a202c;
        }

        /* ====== PRINT STYLES ====== */
        /* Kompres ukuran khusus saat di-render html2pdf */
        @media print {
            .struk-body {
                padding: 16px 20px;
            }

            /* kurangi dari 24px 28px */
            .info-section {
                margin-bottom: 12px;
            }

            /* kurangi dari 20px */
            .info-grid {
                gap: 8px;
            }

            /* kurangi dari 12px */
            .info-key {
                font-size: 10px;
            }

            .info-val {
                font-size: 12px;
            }

            .layanan-table td {
                padding: 7px 8px;
            }

            /* kurangi dari 10px */
            .total-section {
                padding: 12px;
            }

            /* kurangi dari 16px */
            .struk-header {
                padding: 20px 20px 16px;
            }

            /* kurangi dari 32px 28px 24px */
            .print-btn-area {
                display: none;
            }
        }

        .loader {
            width: 50px;
            aspect-ratio: 1;
            --_c: no-repeat radial-gradient(farthest-side, #121a87 92%, #0000);
            background:
                var(--_c) top,
                var(--_c) left,
                var(--_c) right,
                var(--_c) bottom;
            background-size: 12px 12px;
            animation: l7 1s infinite;
        }

        @keyframes l7 {
            to {
                transform: rotate(.5turn)
            }
        }
    </style>
</head>

<body>
    <div class="struk-wrapper" id="struk-content">

        <!-- HEADER -->
        <div class="struk-header">
            <div class="brand-row">
                <div class="brand-logo">
                    <a href="<?= base_url('') ?>" class="brand-logo">
                        <img src="<?= base_url('assets/images/logo/logobirucf.png') ?>" alt="logo" style="width:50px;">
                    </a>
                </div>
                <div>
                    <div class="brand-title">Cleanify</div>
                    <div class="brand-sub">CLEANING SERVICE</div>
                </div>
            </div>
            <div class="struk-title-row">
                <div>
                    <div class="struk-label">STRUK PEMBAYARAN</div>
                    <div class="struk-id">#<?= esc($booking['id_booking']) ?></div>
                </div>
                <div class="struk-status" style="background: <?= $statusColor ?>;">
                    <?= $statusLabel ?>
                </div>
            </div>
        </div>

        <!-- ZIGZAG -->
        <div class="zigzag"></div>

        <!-- BODY -->
        <div class="struk-body">

            <!-- INFO PELANGGAN -->
            <div class="info-section">
                <div class="info-section-title">Pelanggan</div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-key">Nama</div>
                        <div class="info-val"><?= esc($pelanggan['nama_pelanggan'] ?? '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-key">No. Telepon</div>
                        <div class="info-val"><?= esc($pelanggan['no_hp'] ?? '-') ?></div>
                    </div>
                    <div class="info-item full">
                        <div class="info-key">Alamat</div>
                        <div class="info-val"><?= esc($pelanggan['alamat'] ?? '-') ?></div>
                    </div>
                </div>
            </div>

            <!-- INFO BOOKING -->
            <div class="info-section">
                <div class="info-section-title">Jadwal Layanan</div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-key">Tanggal Booking</div>
                        <div class="info-val"><?= $tanggalBooking ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-key">Jam Booking</div>
                        <div class="info-val"><?= $jamBooking ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-key">Tanggal Layanan</div>
                        <div class="info-val"><?= $jadwalLayanan ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-key">Jam Layanan</div>
                        <div class="info-val"><?= $jamLayanan ?></div>
                    </div>
                </div>
            </div>

            <!-- DETAIL LAYANAN -->
            <div class="info-section">
                <div class="info-section-title">Rincian Layanan</div>
                <?php if (!empty($layanan)): ?>
                    <table class="layanan-table">
                        <thead>
                            <tr>
                                <th style="text-align:left;">Layanan</th>
                                <th style="text-align:center;">Qty</th>
                                <th style="text-align:right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($layanan as $l): ?>
                                <?php
                                $harga    = (float)($l['harga']    ?? 0);
                                $jumlah   = (int)  ($l['jumlah']   ?? 1);
                                $subtotal = (float)($l['subtotal'] ?? ($harga * $jumlah));
                                ?>
                                <tr>
                                    <td>
                                        <?= esc($l['nama_layanan']) ?>
                                        <small>Rp <?= number_format($harga, 0, ',', '.') ?> / layanan</small>
                                    </td>
                                    <td style="text-align:center;"><?= $jumlah ?>x</td>
                                    <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="font-size:13px; color:#94a3b8;">Data layanan tidak tersedia.</p>
                <?php endif; ?>

                <!-- TOTAL -->
                <div class="total-section">
                    <div class="total-row">
                        <span>Subtotal</span>
                        <span>Rp <?= number_format($totalAsli, 0, ',', '.') ?></span>
                    </div>
                    <?php if ($adaDiskon): ?>
                        <div class="total-row discount">
                            <span>🏷 Diskon (<?= $persen ?>% — <?= esc($booking['kode_promo']) ?>)</span>
                            <span>− Rp <?= number_format($totalDiskon, 0, ',', '.') ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="total-row grand">
                        <span>Total Bayar</span>
                        <span>Rp <?= number_format($totalBayar, 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>

            <!-- INFO PEMBAYARAN -->
            <?php if ($pembayaran): ?>
                <div class="info-section">
                    <div class="info-section-title">Pembayaran</div>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-key">ID Pembayaran</div>
                            <div class="info-val">#<?= esc($pembayaran['id_pembayaran']) ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-key">Metode</div>
                            <div class="info-val">
                                <span class="payment-badge <?= ($pembayaran['metode_bayar'] === 'cash') ? 'cash' : '' ?>">
                                    <?= ucfirst($pembayaran['metode_bayar'] ?? '-') ?>
                                </span>
                            </div>
                        </div>
                        <div class="info-item full">
                            <div class="info-key">Tanggal &amp; Waktu Pembayaran</div>
                            <div class="info-val"><?= $tanggalBayar ?></div>
                        </div>
                        <?php if (!empty($pembayaran['jumlah_bayar'])): ?>
                            <div class="info-item">
                                <div class="info-key">Jumlah Dibayar</div>
                                <div class="info-val" style="color:#1a6ed4;">Rp <?= number_format($pembayaran['jumlah_bayar'], 0, ',', '.') ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

        </div><!-- end struk-body -->

    </div><!-- end struk-wrapper -->

    <!-- TOMBOL DOWNLOAD (hilang saat print) -->
    <div class="print-btn-area">
        <a href="<?= base_url('bookings') ?>" class="btn-back">← Kembali</a>
        <button class="btn-download" onclick="downloadPDF()">
            Download PDF
        </button>
    </div>

    <div id="loader" style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.7); z-index:9999; align-items:center; justify-content:center;">
        <div class="loader"></div>
    </div>

    <!-- html2pdf.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF() {
            const el = document.getElementById('struk-content');
            const btn = document.querySelector('.btn-download');

            btn.textContent = '⏳ Menyiapkan PDF...';
            btn.disabled = true;

            html2pdf().set({
                margin: [6, 6, 6, 6],
                filename: 'struk_pembayaran_<?= $booking['id_booking'] ?>_<?= date('Ymd') ?>.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2,
                    useCORS: true,
                    logging: false
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                },
                pagebreak: {
                    mode: ['avoid-all'] // tambah ini — hindari potong sembarangan
                }
            }).from(el).save().then(() => {
                btn.textContent = 'Download PDF';
                btn.disabled = false;
            }).catch(() => {
                btn.textContent = 'Download PDF';
                btn.disabled = false;
                alert('Gagal membuat PDF. Silakan coba lagi.');
            });
        }

        document.querySelectorAll('a[href]').forEach(function(link) {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                // Abaikan anchor link dan javascript:void
                if (!href || href.startsWith('#') || href.startsWith('javascript')) return;
                document.getElementById('loader').style.display = 'flex';
            });
        });
    </script>
</body>

</html>