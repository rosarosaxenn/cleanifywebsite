<!doctype html>
<html lang="id">

<head>
    <title>Riwayat Cleaner</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url('assets/images/logothumb.png') ?>" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --sidebar-w: 270px;
            --header-h: 68px;
            --emerald-50: #ecfdf5;
            --emerald-500: #10b981;
            --emerald-600: #059669;
            --emerald-700: #047857;
            --emerald-900: #064e3b;
            --blue-50: #e8f4ff;
            --blue-500: #2b82ef;
            --blue-700: #1558ab;
            --amber-50: #fff7e6;
            --amber-500: #f59c0a;
            --amber-700: #b36f00;
            --rose-50: #fff1f2;
            --rose-500: #f43f5e;
            --rose-700: #be123c;
            --violet-50: #f0ecff;
            --violet-500: #7c5cdb;
            --violet-700: #5b3db8;
            --neutral-50: #f7f8fa;
            --neutral-100: #eef0f4;
            --neutral-200: #dde1e9;
            --neutral-400: #9aa0ad;
            --neutral-600: #59616e;
            --neutral-800: #252932;
            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 20px;
            --shadow-lg: 0 12px 32px rgba(0, 0, 0, .10);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--neutral-50);
            color: var(--neutral-800);
            font-size: 14px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* SIDEBAR — sama persis dengan halaman lain */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-w);
            background: var(--emerald-900);
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow: hidden;
        }

        .sidebar::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 60% 40% at 10% 15%, rgba(16, 185, 129, .20) 0%, transparent 70%);
            pointer-events: none;
        }

        .sidebar-brand {
            padding: 22px 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            flex-shrink: 0;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: white;
        }

        .brand-tag {
            font-size: 10px;
            color: rgba(255, 255, 255, .40);
            letter-spacing: 1.5px;
            font-weight: 500;
            margin-top: -2px;
        }

        .sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            scrollbar-width: none;
            padding: 12px 0 20px;
        }

        .sidebar-scroll::-webkit-scrollbar {
            display: none;
        }

        .nav-section-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.8px;
            color: rgba(255, 255, 255, .30);
            padding: 16px 24px 6px;
        }

        .nav-item {
            margin: 2px 12px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            color: rgba(255, 255, 255, .65);
            text-decoration: none;
            font-size: 14px;
            border-radius: var(--radius-sm);
            transition: all .2s;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, .07);
            color: rgba(255, 255, 255, .9);
        }

        .nav-link.active {
            background: rgba(16, 185, 129, .25);
            color: #6ee7b7;
            font-weight: 500;
        }

        .nav-icon {
            font-size: 17px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255, 255, 255, .08);
            flex-shrink: 0;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: var(--radius-sm);
            background: rgba(255, 255, 255, .06);
        }

        .sidebar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--emerald-500);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            color: white;
            flex-shrink: 0;
        }

        .sidebar-user-name {
            font-size: 13px;
            font-weight: 500;
            color: rgba(255, 255, 255, .85);
        }

        .sidebar-user-role {
            font-size: 11px;
            color: rgba(255, 255, 255, .40);
        }

        /* TOPBAR */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: var(--header-h);
            background: rgba(247, 248, 250, .88);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--neutral-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            z-index: 90;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 20px;
            color: var(--neutral-600);
            cursor: pointer;
            padding: 6px;
            border-radius: var(--radius-sm);
        }

        .page-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--neutral-800);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .page-title i {
            color: var(--emerald-500);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 12px 6px 6px;
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: 40px;
            text-decoration: none;
        }

        .header-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--emerald-500);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 12px;
        }

        .header-name {
            font-size: 13px;
            font-weight: 500;
            color: var(--neutral-800);
        }

        /* MAIN */
        .main {
            margin-left: var(--sidebar-w);
            margin-top: var(--header-h);
            padding: 28px;
            min-height: calc(100vh - var(--header-h));
        }

        /* SUMMARY CARDS */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
            animation: fadeUp .4s ease both;
        }

        .summary-card {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .summary-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .summary-icon.emerald {
            background: var(--emerald-50);
            color: var(--emerald-600);
        }

        .summary-icon.rose {
            background: var(--rose-50);
            color: var(--rose-500);
        }

        .summary-icon.amber {
            background: var(--amber-50);
            color: var(--amber-500);
        }

        .summary-num {
            font-size: 26px;
            font-weight: 600;
            color: var(--neutral-800);
            line-height: 1;
        }

        .summary-label {
            font-size: 13px;
            color: var(--neutral-400);
            margin-top: 3px;
        }

        /* TABLE CARD */
        .card {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
            overflow: hidden;
            animation: fadeUp .4s ease both .1s;
        }

        .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--neutral-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--neutral-800);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-title i {
            color: var(--neutral-400);
        }

        .table-wrap {
            overflow-x: auto;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            padding: 11px 16px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .5px;
            color: var(--neutral-400);
            background: var(--neutral-50);
            border-bottom: 1px solid var(--neutral-200);
            text-align: left;
            white-space: nowrap;
        }

        .data-table td {
            padding: 14px 16px;
            font-size: 13.5px;
            color: var(--neutral-800);
            border-bottom: 1px solid var(--neutral-100);
            vertical-align: middle;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .data-table tr:hover td {
            background: var(--neutral-50);
        }

        .data-table td.muted {
            color: var(--neutral-400);
            font-size: 13px;
        }

        .service-tag {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13.5px;
            font-weight: 500;
        }

        .service-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--emerald-500);
            flex-shrink: 0;
        }

        /* BADGE */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
        }

        .badge::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .badge-selesai {
            background: var(--emerald-50);
            color: var(--emerald-700);
        }

        .badge-selesai::before {
            background: var(--emerald-500);
        }

        .badge-dibatalkan {
            background: var(--rose-50);
            color: var(--rose-700);
        }

        .badge-dibatalkan::before {
            background: var(--rose-500);
        }

        .badge-diproses {
            background: var(--violet-50);
            color: var(--violet-700);
        }

        .badge-diproses::before {
            background: var(--violet-500);
        }

        .badge-pending {
            background: var(--amber-50);
            color: var(--amber-700);
        }

        .badge-pending::before {
            background: var(--amber-500);
        }

        .badge-confirmed {
            background: var(--blue-50);
            color: var(--blue-700);
        }

        .badge-confirmed::before {
            background: var(--blue-500);
        }

        .stars {
            display: inline-flex;
            gap: 1px;
        }

        .stars i {
            font-size: 12px;
            color: var(--amber-500);
        }

        /* EMPTY */
        .empty-state {
            text-align: center;
            padding: 56px 24px;
            color: var(--neutral-400);
        }

        .empty-state i {
            font-size: 44px;
            display: block;
            margin-bottom: 12px;
            opacity: .4;
        }

        /* FOOTER */
        .footer {
            margin-left: var(--sidebar-w);
            border-top: 1px solid var(--neutral-200);
            background: white;
            padding: 14px 28px;
            font-size: 13px;
            color: var(--neutral-400);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        @media (max-width: 768px) {
            :root {
                --sidebar-w: 0px;
            }

            .sidebar {
                transform: translateX(-270px);
                width: 270px;
                transition: transform .3s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .topbar {
                left: 0;
            }

            .menu-btn {
                display: flex;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .footer {
                margin-left: 0;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .loader {
            width: 50px;
            aspect-ratio: 1;
            --_c: no-repeat radial-gradient(farthest-side, #78ff91 92%, #0000);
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

    <?php
    $namaCleaner = session()->get('nama_cleaner') ?? 'Cleaner';
    $initials    = strtoupper(mb_substr($namaCleaner, 0, 1));

    function badgeStatus($status)
    {
        $map = [
            'pending'    => ['class' => 'badge-pending',    'label' => 'Menunggu'],
            'confirmed'  => ['class' => 'badge-confirmed',  'label' => 'Dikonfirmasi'],
            'diproses'   => ['class' => 'badge-diproses',   'label' => 'Diproses'],
            'selesai'    => ['class' => 'badge-selesai',    'label' => 'Selesai'],
            'batal'      => ['class' => 'badge-dibatalkan', 'label' => 'Dibatalkan'],
            'dibatalkan' => ['class' => 'badge-dibatalkan', 'label' => 'Dibatalkan'],
        ];
        $s = strtolower($status);
        return $map[$s] ?? ['class' => 'badge-pending', 'label' => ucfirst($status)];
    }

    $bulanId = ['January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret', 'April' => 'April', 'May' => 'Mei', 'June' => 'Juni', 'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September', 'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'];

    $riwayat     = $riwayatTugas ?? [];
    $totalSelesai2  = count(array_filter($riwayat, fn($r) => $r['status'] === 'selesai'));
    $totalBatal2    = count(array_filter($riwayat, fn($r) => in_array($r['status'], ['batal', 'dibatalkan'])));
    $totalSemua2    = count($riwayat);
    ?>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <a href="<?= base_url('dashboardcleaner') ?>" class="brand-logo">
                <img src="<?= base_url('assets/images/logo/logohijaucf.png') ?>" alt="logo" style="width:50px;">
                <div>
                    <div class="brand-name">Cleanify</div>
                    <div class="brand-tag">CLEANING SERVICE</div>
                </div>
            </a>
        </div>
        <div class="sidebar-scroll">
            <div class="nav-section-label">MENU UTAMA</div>
            <div class="nav-item"><a href="<?= base_url('dashboardcleaner') ?>" class="nav-link"><i class="bi bi-grid-1x2-fill nav-icon"></i> Dashboard</a></div>
            <div class="nav-item"><a href="<?= base_url('cleaner/tugas') ?>" class="nav-link"><i class="bi bi-clipboard-check nav-icon"></i> Tugas Saya</a></div>
            <div class="nav-item"><a href="<?= base_url('cleaner/jadwal') ?>" class="nav-link"><i class="bi bi-calendar3 nav-icon"></i> Jadwal</a></div>
            <div class="nav-item"><a href="<?= base_url('cleaner/riwayat') ?>" class="nav-link active"><i class="bi bi-clock-history nav-icon"></i> Riwayat Tugas</a></div>
            <div class="nav-item"><a href="<?= base_url('cleaner/rating') ?>" class="nav-link"><i class="bi bi-star-half nav-icon"></i> Rating Saya</a></div>
            <div class="nav-section-label">AKUN</div>
            <div class="nav-item"><a href="<?= base_url('cleaner/profil') ?>" class="nav-link"><i class="bi bi-person nav-icon"></i> Profil Saya</a></div>
            <div class="nav-item"><a href="<?= base_url('logout') ?>" class="nav-link"><i class="bi bi-box-arrow-left nav-icon"></i> Logout</a></div>
        </div>
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-avatar"><?= $initials ?></div>
                <div>
                    <div class="sidebar-user-name"><?= esc($namaCleaner) ?></div>
                    <div class="sidebar-user-role">Cleaner</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- TOPBAR -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-btn" id="menu-btn"><i class="bi bi-list"></i></button>
            <div class="page-title"><i class="bi bi-clock-history"></i> Riwayat Tugas</div>
        </div>
        <div class="topbar-right">
            <a href="<?= base_url('cleaner/profil') ?>" class="header-profile">
                <div class="header-avatar"><?= $initials ?></div>
                <span class="header-name"><?= esc($namaCleaner) ?></span>
                <i class="bi bi-chevron-down" style="font-size:11px;color:var(--neutral-400);"></i>
            </a>
        </div>
    </header>

    <main class="main">

        <!-- SUMMARY -->
        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-icon emerald"><i class="bi bi-clipboard-check"></i></div>
                <div>
                    <div class="summary-num"><?= $totalSemua2 ?></div>
                    <div class="summary-label">Total Riwayat</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon emerald"><i class="bi bi-check-circle"></i></div>
                <div>
                    <div class="summary-num"><?= $totalSelesai2 ?></div>
                    <div class="summary-label">Tugas Selesai</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon rose"><i class="bi bi-x-circle"></i></div>
                <div>
                    <div class="summary-num"><?= $totalBatal2 ?></div>
                    <div class="summary-label">Dibatalkan</div>
                </div>
            </div>
        </div>

        <!-- TABLE -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="bi bi-clock-history"></i> Semua Riwayat Tugas</div>
            </div>

            <?php if (!empty($riwayat)): ?>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>LAYANAN</th>
                                <th>PELANGGAN</th>
                                <th>TANGGAL</th>
                                <th>JAM</th>
                                <th>STATUS</th>
                                <th>TOTAL</th>
                                <th>RATING</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($riwayat as $r):
                                $badge = badgeStatus($r['status']);
                                $nilai = $r['nilai'] ?? null;
                                $tglBulan = date('d', strtotime($r['jadwal_layanan'])) . ' ' . ($bulanId[date('F', strtotime($r['jadwal_layanan']))] ?? '') . ' ' . date('Y', strtotime($r['jadwal_layanan']));
                            ?>
                                <tr>
                                    <td>
                                        <span class="service-tag">
                                            <span class="service-dot"></span>
                                            <?= esc($r['nama_layanan'] ?? '-') ?>
                                        </span>
                                    </td>
                                    <td><?= esc($r['nama_pelanggan'] ?? '-') ?></td>
                                    <td class="muted"><?= $tglBulan ?></td>
                                    <td class="muted"><?= date('H:i', strtotime($r['jadwal_layanan'])) ?></td>
                                    <td><span class="badge <?= $badge['class'] ?>"><?= $badge['label'] ?></span></td>
                                    <td style="font-weight:600;">
                                        <?php if ($r['status'] === 'selesai'): ?>
                                            Rp <?= number_format($r['total_harga'] ?? $r['total'] ?? 0, 0, ',', '.') ?>
                                        <?php else: ?>
                                            <span class="muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($nilai): ?>
                                            <div class="stars">
                                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                                    <i class="bi bi-star<?= $s <= $nilai ? '-fill' : '' ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-clock-history"></i>
                    <p>Belum ada riwayat tugas.</p>
                </div>
            <?php endif; ?>
        </div>

    </main>

    <footer class="footer">
        <span>© <?= date('Y') ?> Cleanify</span>
        <span>Panel Cleaner</span>
    </footer>

    <div id="loader" style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.7); z-index:9999; align-items:center; justify-content:center;">
        <div class="loader"></div>
    </div>

    <script>
        document.getElementById('menu-btn')?.addEventListener('click', function() {
            document.getElementById('sidebar')?.classList.toggle('open');
        });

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