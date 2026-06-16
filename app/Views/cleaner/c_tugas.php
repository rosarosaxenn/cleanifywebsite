<!doctype html>
<html lang="id">

<head>
    <title>Tugas Cleaner</title>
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
            --neutral-500: #6b7280;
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

        /* SIDEBAR */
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
            background: radial-gradient(ellipse 60% 40% at 10% 15%, rgba(16, 185, 129, .20) 0%, transparent 70%), radial-gradient(ellipse 50% 60% at 90% 80%, rgba(124, 92, 219, .10) 0%, transparent 70%);
            pointer-events: none;
        }

        .sidebar-brand {
            padding: 22px 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            flex-shrink: 0;
            position: relative;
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
            position: relative;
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
            border-radius: var(--radius-sm);
            overflow: hidden;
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
            position: relative;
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
            cursor: pointer;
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

        /* ALERTS */
        .alert {
            border-radius: var(--radius-md);
            padding: 12px 18px;
            font-size: 14px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left-width: 3px;
            border-left-style: solid;
        }

        .alert-success {
            background: var(--emerald-50);
            border-color: var(--emerald-500);
            color: var(--emerald-700);
            border: 1px solid rgba(16, 185, 129, .2);
            border-left: 3px solid var(--emerald-500);
        }

        .alert-error {
            background: var(--rose-50);
            border-color: var(--rose-500);
            color: var(--rose-700);
            border: 1px solid rgba(244, 63, 94, .2);
            border-left: 3px solid var(--rose-500);
        }

        /* FILTER */
        .filter-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
            flex-wrap: wrap;
            animation: fadeUp .4s ease both;
        }

        .filter-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid var(--neutral-200);
            background: white;
            color: var(--neutral-600);
            transition: all .2s;
            text-decoration: none;
        }

        .filter-btn:hover {
            border-color: var(--emerald-500);
            color: var(--emerald-600);
        }

        .filter-btn.active {
            background: var(--emerald-500);
            border-color: var(--emerald-500);
            color: white;
        }

        .filter-count {
            background: rgba(255, 255, 255, .25);
            border-radius: 10px;
            padding: 1px 7px;
            font-size: 11px;
        }

        .filter-btn:not(.active) .filter-count {
            background: var(--neutral-100);
            color: var(--neutral-500);
        }

        /* CARDS */
        .tugas-grid {
            display: grid;
            gap: 16px;
            animation: fadeUp .4s ease both .1s;
        }

        .tugas-card {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
            padding: 20px 22px;
            transition: transform .25s, box-shadow .25s;
            position: relative;
            overflow: hidden;
        }

        .tugas-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .tugas-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            border-radius: 4px 0 0 4px;
        }

        .tugas-card.status-menunggu::before {
            background: var(--amber-500);
        }

        .tugas-card.status-diproses::before {
            background: var(--violet-500);
        }

        .tugas-card.status-selesai::before {
            background: var(--emerald-500);
        }

        .tugas-card.status-batal::before {
            background: var(--rose-500);
        }

        .tugas-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .tugas-service {
            font-size: 15px;
            font-weight: 600;
            color: var(--neutral-800);
        }

        .tugas-id {
            font-size: 11px;
            color: var(--neutral-400);
            margin-top: 2px;
        }

        .tugas-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 16px;
        }

        .tugas-info-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--neutral-600);
        }

        .tugas-info-item i {
            font-size: 14px;
            color: var(--neutral-400);
            flex-shrink: 0;
        }

        .tugas-info-item.full {
            grid-column: 1 / -1;
        }

        .tugas-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 14px;
            border-top: 1px solid var(--neutral-100);
        }

        .tugas-price {
            font-size: 15px;
            font-weight: 600;
            color: var(--neutral-800);
        }

        .tugas-actions {
            display: flex;
            gap: 8px;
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

        .badge-menunggu::before {
            background: var(--amber-500);
        }

        .badge-menunggu {
            background: var(--amber-50);
            color: var(--amber-700);
        }

        .badge-diproses::before {
            background: var(--violet-500);
        }

        .badge-diproses {
            background: var(--violet-50);
            color: var(--violet-700);
        }

        .badge-selesai::before {
            background: var(--emerald-500);
        }

        .badge-selesai {
            background: var(--emerald-50);
            color: var(--emerald-700);
        }

        .badge-batal::before {
            background: var(--rose-500);
        }

        .badge-batal {
            background: var(--rose-50);
            color: var(--rose-700);
        }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all .2s;
            font-family: 'DM Sans', sans-serif;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        .btn-emerald {
            background: var(--emerald-500);
            color: white;
        }

        .btn-emerald:hover {
            background: var(--emerald-600);
            color: white;
        }

        .btn-outline {
            background: white;
            color: var(--neutral-600);
            border: 1px solid var(--neutral-200);
        }

        .btn-outline:hover {
            border-color: var(--neutral-400);
            color: var(--neutral-800);
        }

        .btn-violet {
            background: var(--violet-500);
            color: white;
        }

        .btn-violet:hover {
            background: var(--violet-700);
            color: white;
        }

        /* EMPTY */
        .empty-state {
            text-align: center;
            padding: 64px 24px;
            color: var(--neutral-400);
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
        }

        .empty-state i {
            font-size: 48px;
            display: block;
            margin-bottom: 14px;
            opacity: .4;
        }

        /* MODAL */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 999;
            background: rgba(0, 0, 0, .45);
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal-box {
            background: white;
            border-radius: 20px;
            padding: 28px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-box-sm {
            max-width: 420px;
        }

        .modal-box-md {
            max-width: 560px;
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .modal-header-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .modal-icon-violet {
            background: var(--violet-50);
            color: var(--violet-500);
        }

        .modal-icon-emerald {
            background: var(--emerald-50);
            color: var(--emerald-500);
        }

        .modal-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--neutral-800);
        }

        .modal-subtitle {
            font-size: 12px;
            color: var(--neutral-400);
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 18px;
            color: var(--neutral-400);
            cursor: pointer;
            padding: 4px;
            line-height: 1;
        }

        .modal-close:hover {
            color: var(--neutral-800);
        }

        /* DETAIL ROWS */
        .detail-section {
            margin-bottom: 20px;
        }

        .detail-section-title {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.2px;
            color: var(--neutral-400);
            text-transform: uppercase;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--neutral-100);
        }

        .detail-row {
            display: flex;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid var(--neutral-100);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row i {
            font-size: 14px;
            color: var(--neutral-400);
            flex-shrink: 0;
            margin-top: 2px;
        }

        .detail-label {
            font-size: 12px;
            color: var(--neutral-400);
            min-width: 110px;
        }

        .detail-value {
            font-size: 13px;
            color: var(--neutral-800);
            font-weight: 500;
        }

        .detail-price {
            font-size: 18px;
            font-weight: 700;
            color: var(--emerald-600);
        }

        /* SELECT */
        .select-wrap {
            position: relative;
        }

        .select-wrap select {
            width: 100%;
            padding: 10px 40px 10px 14px;
            border: 1.5px solid var(--neutral-200);
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-family: 'DM Sans', sans-serif;
            color: var(--neutral-800);
            background: white;
            appearance: none;
            cursor: pointer;
            outline: none;
            transition: border-color .2s;
        }

        .select-wrap select:focus {
            border-color: var(--violet-500);
        }

        .select-arrow {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            color: var(--neutral-400);
            pointer-events: none;
        }

        /* LOADING SPINNER */
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid var(--neutral-200);
            border-top-color: var(--emerald-500);
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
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

            .tugas-info-grid {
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

        document.querySelectorAll('a[href]').forEach(function(link) {
                link.addEventListener('click', function(e) {
                        const href=this.getAttribute('href');
                        // Abaikan anchor link dan javascript:void
                        if ( !href || href.startsWith ('#') || href.startsWith ('javascript')) return;
                        document.getElementById('loader').style.display='flex';
                    });
            });
    </style>
</head>

<body>
    <?php
    $namaCleaner  = session()->get('nama_cleaner') ?? 'Cleaner';
    $initials     = strtoupper(mb_substr($namaCleaner, 0, 1));
    $filterStatus = service('request')->getGet('status') ?? 'semua';

    function badgeStatus($status)
    {
        $map = [
            'menunggu' => ['class' => 'badge-menunggu', 'label' => 'Menunggu'],
            'diproses' => ['class' => 'badge-diproses',  'label' => 'Diproses'],
            'selesai'  => ['class' => 'badge-selesai',   'label' => 'Selesai'],
            'batal'    => ['class' => 'badge-batal',     'label' => 'Dibatalkan'],
        ];
        $s = strtolower($status);
        return $map[$s] ?? ['class' => 'badge-menunggu', 'label' => ucfirst($status)];
    }

    $bulanId = ['January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret', 'April' => 'April', 'May' => 'Mei', 'June' => 'Juni', 'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September', 'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'];
    function tglIndo($date, $bulanId)
    {
        return date('d', strtotime($date)) . ' ' . ($bulanId[date('F', strtotime($date))] ?? date('F', strtotime($date))) . ' ' . date('Y', strtotime($date));
    }

    $countAll        = count($semuaTugas ?? []);
    $countAktif      = count(array_filter($semuaTugas ?? [], fn($t) => in_array($t['status'], ['menunggu', 'diproses'])));
    $countSelesai    = count(array_filter($semuaTugas ?? [], fn($t) => $t['status'] === 'selesai'));
    $countDibatalkan = count(array_filter($semuaTugas ?? [], fn($t) => $t['status'] === 'batal'));

    $tugasFilter = $semuaTugas ?? [];
    if ($filterStatus === 'aktif')   $tugasFilter = array_filter($tugasFilter, fn($t) => in_array($t['status'], ['menunggu', 'diproses']));
    elseif ($filterStatus === 'selesai') $tugasFilter = array_filter($tugasFilter, fn($t) => $t['status'] === 'selesai');
    elseif ($filterStatus === 'batal')   $tugasFilter = array_filter($tugasFilter, fn($t) => $t['status'] === 'batal');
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
            <div class="nav-item"><a href="<?= base_url('cleaner/tugas') ?>" class="nav-link active"><i class="bi bi-clipboard-check nav-icon"></i> Tugas Saya</a></div>
            <div class="nav-item"><a href="<?= base_url('cleaner/jadwal') ?>" class="nav-link"><i class="bi bi-calendar3 nav-icon"></i> Jadwal</a></div>
            <div class="nav-item"><a href="<?= base_url('cleaner/riwayat') ?>" class="nav-link"><i class="bi bi-clock-history nav-icon"></i> Riwayat Tugas</a></div>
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
            <div class="page-title"><i class="bi bi-clipboard-check-fill"></i> Tugas Saya</div>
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
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <i class="bi bi-exclamation-circle-fill"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
        <?php
        // Ambil tugas cleaner yang terlambat
        // Jadwal sudah lewat, status masih menunggu/diproses
        $tugasTerlambat = array_filter($semuaTugas ?? [], function ($t) {
            return strtotime($t['jadwal_layanan']) < time()
                && in_array($t['status'], ['menunggu', 'diproses']);
        });
        ?>

        <?php if (!empty($tugasTerlambat)): ?>
            <div style="
        background: #fff0f0;
        border: 1px solid rgba(229,57,53,0.25);
        border-left: 4px solid #e53935;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
    ">
                <i class="bi bi-exclamation-triangle-fill" style="color:#e53935; font-size:22px; flex-shrink:0; margin-top:2px;"></i>
                <div>
                    <div style="font-weight:600; color:#b71c1c; font-size:15px; margin-bottom:6px;">
                        Kamu memiliki <?= count($tugasTerlambat) ?> tugas yang belum diselesaikan!
                    </div>
                    <?php foreach ($tugasTerlambat as $t): ?>
                        <div style="
                    font-size:13px; 
                    color:#b71c1c; 
                    padding: 6px 0;
                    border-bottom: 1px dashed rgba(229,57,53,0.2);
                ">
                            <i class="bi bi-calendar-x-fill me-1"></i>
                            Booking <strong>#<?= $t['id_booking'] ?></strong> —
                            <?= esc($t['nama_layanan']) ?> —
                            Jadwal: <strong><?= date('d M Y, H:i', strtotime($t['jadwal_layanan'])) ?> WIB</strong>
                            sudah lewat
                        </div>
                    <?php endforeach; ?>
                    <div style="font-size:12px; color:#e53935; margin-top:8px;">
                        <i class="bi bi-info-circle me-1"></i>
                        Segera hubungi admin atau selesaikan tugas tersebut.
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <!-- FILTER -->
        <div class="filter-bar">
            <a href="?status=semua" class="filter-btn <?= $filterStatus === 'semua'   ? 'active' : '' ?>">Semua <span class="filter-count"><?= $countAll ?></span></a>
            <a href="?status=aktif" class="filter-btn <?= $filterStatus === 'aktif'   ? 'active' : '' ?>"><i class="bi bi-hourglass-split"></i> Aktif <span class="filter-count"><?= $countAktif ?></span></a>
            <a href="?status=selesai" class="filter-btn <?= $filterStatus === 'selesai' ? 'active' : '' ?>"><i class="bi bi-check-circle"></i> Selesai <span class="filter-count"><?= $countSelesai ?></span></a>
            <a href="?status=batal" class="filter-btn <?= $filterStatus === 'batal'   ? 'active' : '' ?>"><i class="bi bi-x-circle"></i> Dibatalkan <span class="filter-count"><?= $countDibatalkan ?></span></a>
        </div>

        <!-- TUGAS LIST -->
        <?php if (!empty($tugasFilter)): ?>
            <div class="tugas-grid">
                <?php foreach ($tugasFilter as $tugas):
                    $badge  = badgeStatus($tugas['status']);
                    $stClass = 'status-' . strtolower($tugas['status']);
                    $namaJs  = addslashes(htmlspecialchars($tugas['nama_layanan'] ?? '-', ENT_QUOTES));
                    $metodeJs  = addslashes($tugas['metode_bayar'] ?? 'cash');
                ?>
                    <div class="tugas-card <?= $stClass ?>">
                        <div class="tugas-card-header">
                            <div>
                                <div class="tugas-service"><?= esc($tugas['nama_layanan'] ?? '-') ?></div>
                                <div class="tugas-id"># <?= esc($tugas['id_booking']) ?></div>
                            </div>
                            <span class="badge <?= $badge['class'] ?>"><?= $badge['label'] ?></span>
                        </div>
                        <div class="tugas-info-grid">
                            <div class="tugas-info-item"><i class="bi bi-person-fill"></i><span><?= esc($tugas['nama_pelanggan'] ?? '-') ?></span></div>
                            <div class="tugas-info-item"><i class="bi bi-calendar3"></i><span><?= tglIndo($tugas['jadwal_layanan'], $bulanId) ?></span></div>
                            <div class="tugas-info-item"><i class="bi bi-clock"></i><span><?= date('H:i', strtotime($tugas['jadwal_layanan'])) ?> WIB</span></div>
                            <?php if (!empty($tugas['durasi_jam'])): ?>
                                <div class="tugas-info-item"><i class="bi bi-hourglass"></i><span><?= $tugas['durasi_jam'] ?> jam</span></div>
                            <?php endif; ?>
                            <div class="tugas-info-item full"><i class="bi bi-geo-alt-fill"></i><span><?= esc($tugas['alamat'] ?? '-') ?></span></div>
                        </div>
                        <div class="tugas-card-footer">
                            <div class="tugas-price">Rp <?= number_format($tugas['total_harga'] ?? $tugas['total'] ?? 0, 0, ',', '.') ?></div>
                            <div class="tugas-actions">
                                <?php if (in_array($tugas['status'], ['menunggu', 'diproses'])): ?>
                                    <button type="button" class="btn btn-sm btn-violet"
                                        onclick="bukaEditStatus('<?= $tugas['id_booking'] ?>', '<?= $namaJs ?>', '<?= $tugas['status'] ?>', <?= (float)($tugas['total_harga'] ?? $tugas['total'] ?? 0) ?>, '<?= $metodeJs ?>')">
                                        <i class="bi bi-pencil-square"></i> Edit Status
                                    </button>
                                <?php endif; ?>
                                <button type="button" class="btn btn-sm btn-outline"
                                    onclick="bukaDetail('<?= $tugas['id_booking'] ?>')">
                                    <i class="bi bi-eye"></i> Detail
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-clipboard-x"></i>
                <p>Tidak ada tugas<?= $filterStatus !== 'semua' ? ' dengan status ini' : '' ?>.</p>
            </div>
        <?php endif; ?>

    </main>

    <footer class="footer">
        <span>© <?= date('Y') ?> Cleanify</span>
        <span>Panel Cleaner</span>
    </footer>

    <!-- MODAL PEMBAYARAN CASH -->
    <div class="modal-overlay" id="modal-bayar">
        <div class="modal-box modal-box-sm">
            <div class="modal-header">
                <div class="modal-header-left">
                    <div class="modal-icon modal-icon-emerald"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <div class="modal-title">Input Cash Pelanggan</div>
                        <div class="modal-subtitle" id="bayar-nama">–</div>
                    </div>
                </div>
                <button class="modal-close" onclick="tutupBayar()"><i class="bi bi-x-lg"></i></button>
            </div>

            <!-- Total tagihan -->
            <div style="background:var(--emerald-50);border:1px solid rgba(16,185,129,.2);
                    border-radius:var(--radius-md);padding:14px 16px;margin-bottom:16px;
                    display:flex;justify-content:space-between;align-items:center;">
                <span style="font-size:13px;color:var(--neutral-600);">Total Tagihan</span>
                <span id="bayar-total-display" style="font-size:18px;font-weight:700;
                  color:var(--emerald-700);">–</span>
            </div>

            <!-- Input cash -->
            <label style="display:block;font-size:13px;font-weight:500;
                       color:var(--neutral-800);margin-bottom:8px;">
                Cash Diterima <span style="color:var(--rose-500)">*</span>
            </label>
            <div style="position:relative;margin-bottom:12px;">
                <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);
                          font-size:13px;font-weight:600;color:var(--neutral-500);">Rp</span>
                <input type="number" id="input-cash" min="0" step="1000" placeholder="0"
                    oninput="hitungKembalian()"
                    style="width:100%;padding:10px 14px 10px 38px;
                          border:1.5px solid var(--neutral-200);
                          border-radius:var(--radius-sm);font-size:14px;
                          font-family:'DM Sans',sans-serif;outline:none;
                          transition:border-color .2s;"
                    onfocus="this.style.borderColor='var(--emerald-500)'"
                    onblur="this.style.borderColor='var(--neutral-200)'">
            </div>

            <!-- Kembalian -->
            <div id="kembalian-box" style="display:none;background:var(--blue-50);
             border:1px solid rgba(43,130,239,.2);border-radius:var(--radius-md);
             padding:14px 16px;margin-bottom:4px;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:13px;color:var(--neutral-600);">
                        <i class="bi bi-arrow-return-left" style="color:var(--blue-500);
                       margin-right:4px;"></i>Kembalian
                    </span>
                    <span id="kembalian-nilai" style="font-size:18px;font-weight:700;
                      color:var(--blue-700);">Rp 0</span>
                </div>
            </div>

            <!-- Peringatan kurang -->
            <div id="kurang-box" style="display:none;background:var(--rose-50);
             border:1px solid rgba(244,63,94,.2);border-radius:var(--radius-md);
             padding:12px 16px;margin-bottom:4px;">
                <span style="font-size:13px;color:var(--rose-700);">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    Cash kurang <strong id="kurang-nilai"></strong>
                </span>
            </div>

            <div style="display:flex;gap:10px;margin-top:20px;">
                <button type="button" onclick="tutupBayar()" class="btn btn-outline"
                    style="flex:1;justify-content:center;">
                    <i class="bi bi-x"></i> Batal
                </button>
                <button type="button" id="btn-konfirmasi-selesai"
                    onclick="konfirmasiSelesai()" class="btn btn-emerald"
                    style="flex:1;justify-content:center;" disabled>
                    <i class="bi bi-check2"></i> Selesaikan
                </button>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════
     MODAL EDIT STATUS
═══════════════════════════════════════════ -->
    <div class="modal-overlay" id="modal-status">
        <div class="modal-box modal-box-sm">
            <div class="modal-header">
                <div class="modal-header-left">
                    <div class="modal-icon modal-icon-violet"><i class="bi bi-pencil-square"></i></div>
                    <div>
                        <div class="modal-title">Edit Status Tugas</div>
                        <div class="modal-subtitle" id="es-nama">–</div>
                    </div>
                </div>
                <button class="modal-close" onclick="tutupStatus()"><i class="bi bi-x-lg"></i></button>
            </div>

            <form id="form-edit-status" method="POST" action="">
                <?= csrf_field() ?>
                <input type="hidden" name="cash_diterima" id="hidden-cash">
                <label style="display:block;font-size:13px;font-weight:500;color:var(--neutral-800);margin-bottom:8px;">
                    Status <span style="color:var(--rose-500)">*</span>
                </label>
                <div class="select-wrap">
                    <select id="select-status" name="status" onchange="updateBadgePreview(this.value)">
                        <option value="menunggu">Menunggu</option>
                        <option value="diproses">Diproses</option>
                        <option value="selesai">Selesai</option>
                    </select>
                    <i class="bi bi-chevron-down select-arrow"></i>
                </div>
                <div style="margin-top:10px;">
                    <span id="preview-badge" class="badge badge-menunggu">Menunggu</span>
                </div>
                <div style="display:flex;gap:10px;margin-top:24px;">
                    <button type="button" onclick="tutupStatus()" class="btn btn-outline" style="flex:1;justify-content:center;"><i class="bi bi-x"></i> Batal</button>
                    <button type="submit" class="btn btn-violet" style="flex:1;justify-content:center;"><i class="bi bi-check2"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════
     MODAL DETAIL TUGAS
═══════════════════════════════════════════ -->
    <div class="modal-overlay" id="modal-detail">
        <div class="modal-box modal-box-md">
            <div class="modal-header">
                <div class="modal-header-left">
                    <div class="modal-icon modal-icon-emerald"><i class="bi bi-clipboard-check"></i></div>
                    <div>
                        <div class="modal-title">Detail Tugas</div>
                        <div class="modal-subtitle" id="det-id">–</div>
                    </div>
                </div>
                <button class="modal-close" onclick="tutupDetail()"><i class="bi bi-x-lg"></i></button>
            </div>

            <!-- Loading state -->
            <div id="det-loading" style="text-align:center;padding:40px 0;">
                <div class="spinner" style="margin:0 auto 12px;"></div>
                <p style="font-size:13px;color:var(--neutral-400);">Memuat data...</p>
            </div>

            <!-- Content -->
            <div id="det-content" style="display:none;">
                <!-- Layanan -->
                <div class="detail-section">
                    <div class="detail-section-title">Informasi Layanan</div>
                    <div class="detail-row">
                        <i class="bi bi-brush"></i>
                        <div>
                            <div class="detail-label">Layanan</div>
                            <div class="detail-value" id="det-layanan">–</div>
                        </div>

                    </div>
                    <div class="detail-row">
                        <i class="bi bi-hash"></i>
                        <div>
                            <div class="detail-label">ID Booking</div>
                            <div class="detail-value" id="det-booking-id">–</div>
                        </div>
                    </div>
                    <div class="detail-row">
                        <i class="bi bi-circle-fill" style="font-size:10px;margin-top:4px;"></i>
                        <div>
                            <div class="detail-label">Status</div>
                            <div id="det-badge">–</div>
                        </div>
                    </div>
                </div>

                <!-- Pelanggan -->
                <div class="detail-section">
                    <div class="detail-section-title">Informasi Pelanggan</div>
                    <div class="detail-row">
                        <i class="bi bi-person-fill"></i>
                        <div>
                            <div class="detail-label">Nama</div>
                            <div class="detail-value" id="det-pelanggan">–</div>
                        </div>
                    </div>
                    <div class="detail-row">
                        <i class="bi bi-telephone-fill"></i>
                        <div>
                            <div class="detail-label">No. HP</div>
                            <div class="detail-value" id="det-hp">–</div>
                        </div>
                    </div>
                    <div class="detail-row">
                        <i class="bi bi-geo-alt-fill"></i>
                        <div>
                            <div class="detail-label">Alamat</div>
                            <div class="detail-value" id="det-alamat">–</div>
                        </div>
                    </div>
                </div>

                <!-- Jadwal -->
                <div class="detail-section">
                    <div class="detail-section-title">Jadwal & Pembayaran</div>
                    <div class="detail-row">
                        <i class="bi bi-calendar3"></i>
                        <div>
                            <div class="detail-label">Jadwal Layanan</div>
                            <div class="detail-value" id="det-tanggal">–</div>
                        </div>
                    </div>
                    <div class="detail-row">
                        <i class="bi bi-clock-fill"></i>
                        <div>
                            <div class="detail-label">Jam Layanan</div>
                            <div class="detail-value" id="det-jam">–</div>
                        </div>
                    </div>
                    <div class="detail-row">
                        <i class="bi bi-cash-coin"></i>
                        <div>
                            <div class="detail-label">Total</div>
                            <div class="detail-price" id="det-total">–</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Error state -->
            <div id="det-error" style="display:none;text-align:center;padding:32px 0;color:var(--rose-500);">
                <i class="bi bi-exclamation-circle" style="font-size:36px;display:block;margin-bottom:10px;"></i>
                <p style="font-size:13px;">Gagal memuat data tugas.</p>
            </div>

            <div style="margin-top:8px;">
                <button onclick="tutupDetail()" class="btn btn-outline" style="width:100%;justify-content:center;">
                    <i class="bi bi-x"></i> Tutup
                </button>
            </div>
        </div>
    </div>

    <div id="loader" style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.7); z-index:9999; align-items:center; justify-content:center;">
        <div class="loader"></div>
    </div>

    <script>
        // ── Sidebar ──────────────────────────────────────────────
        document.getElementById('menu-btn')?.addEventListener('click', () => {
            document.getElementById('sidebar')?.classList.toggle('open');
        });

        // ── Badge config ──────────────────────────────────────────
        const BADGE = {
            menunggu: {
                cls: 'badge-menunggu',
                label: 'Menunggu'
            },
            diproses: {
                cls: 'badge-diproses',
                label: 'Diproses'
            },
            selesai: {
                cls: 'badge-selesai',
                label: 'Selesai'
            },
            batal: {
                cls: 'badge-batal',
                label: 'Dibatalkan'
            },
        };

        function makeBadge(status) {
            const cfg = BADGE[status] || {
                cls: 'badge-menunggu',
                label: status
            };
            return `<span class="badge ${cfg.cls}">${cfg.label}</span>`;
        }

        // ── State ─────────────────────────────────────────────────
        let _formAction = '';
        let _totalTagihan = 0;
        let _metodeBayar = 'cash'; // ← tambah ini

        // ── MODAL EDIT STATUS ─────────────────────────────────────
        function bukaEditStatus(idBooking, namaLayanan, statusSaat, totalHarga, metodeBayar) {
            document.getElementById('es-nama').textContent = namaLayanan;
            _formAction = '<?= base_url('cleaner/updateStatus/') ?>' + idBooking;
            _totalTagihan = parseFloat(totalHarga) || 0;
            _metodeBayar = metodeBayar || 'cash'; // ← simpan metode

            document.getElementById('form-edit-status').action = _formAction;
            const sel = document.getElementById('select-status');
            sel.value = statusSaat;
            updateBadgePreview(statusSaat);
            document.getElementById('modal-status').classList.add('open');
        }

        function tutupStatus() {
            document.getElementById('modal-status').classList.remove('open');
        }

        function updateBadgePreview(status) {
            const cfg = BADGE[status] || {
                cls: 'badge-menunggu',
                label: status
            };
            const el = document.getElementById('preview-badge');
            el.className = 'badge ' + cfg.cls;
            el.textContent = cfg.label;
        }

        // ── HANYA SATU event listener submit ─────────────────────
        document.getElementById('form-edit-status').addEventListener('submit', function(e) {
            const status = document.getElementById('select-status').value;
            if (status === 'selesai' && _metodeBayar === 'cash') {
                e.preventDefault();
                tutupStatus();
                bukaBayar();
            }
            // transfer/lainnya → langsung submit, tidak perlu input cash
        });

        document.getElementById('modal-status').addEventListener('click', function(e) {
            if (e.target === this) tutupStatus();
        });

        // ── MODAL PEMBAYARAN CASH ─────────────────────────────────
        function bukaBayar() {
            document.getElementById('input-cash').value = '';
            document.getElementById('kembalian-box').style.display = 'none';
            document.getElementById('kurang-box').style.display = 'none';
            document.getElementById('btn-konfirmasi-selesai').disabled = true;

            document.getElementById('bayar-nama').textContent =
                document.getElementById('es-nama').textContent;
            document.getElementById('bayar-total-display').textContent =
                'Rp ' + _totalTagihan.toLocaleString('id-ID');

            document.getElementById('modal-bayar').classList.add('open');
            setTimeout(() => document.getElementById('input-cash').focus(), 150);
        }

        function tutupBayar() {
            document.getElementById('modal-bayar').classList.remove('open');
        }

        function hitungKembalian() {
            const cash = parseFloat(document.getElementById('input-cash').value) || 0;
            const kembalian = cash - _totalTagihan;
            const btnOk = document.getElementById('btn-konfirmasi-selesai');

            if (cash <= 0) {
                document.getElementById('kembalian-box').style.display = 'none';
                document.getElementById('kurang-box').style.display = 'none';
                btnOk.disabled = true;
                return;
            }

            if (kembalian >= 0) {
                document.getElementById('kembalian-nilai').textContent =
                    'Rp ' + kembalian.toLocaleString('id-ID');
                document.getElementById('kembalian-box').style.display = 'block';
                document.getElementById('kurang-box').style.display = 'none';
                btnOk.disabled = false;
            } else {
                document.getElementById('kurang-nilai').textContent =
                    'Rp ' + Math.abs(kembalian).toLocaleString('id-ID');
                document.getElementById('kembalian-box').style.display = 'none';
                document.getElementById('kurang-box').style.display = 'block';
                btnOk.disabled = true;
            }
        }

        function konfirmasiSelesai() {
            const cash = parseFloat(document.getElementById('input-cash').value) || 0;
            document.getElementById('hidden-cash').value = cash;
            document.getElementById('form-edit-status').action = _formAction;
            document.getElementById('select-status').value = 'selesai';
            tutupBayar();
            document.getElementById('form-edit-status').submit();
        }

        document.getElementById('modal-bayar').addEventListener('click', function(e) {
            if (e.target === this) tutupBayar();
        });

        // ── MODAL DETAIL ──────────────────────────────────────────
        function bukaDetail(idBooking) {
            document.getElementById('det-loading').style.display = 'block';
            document.getElementById('det-content').style.display = 'none';
            document.getElementById('det-error').style.display = 'none';
            document.getElementById('det-id').textContent = '# ' + idBooking;
            document.getElementById('modal-detail').classList.add('open');

            fetch('<?= base_url('cleaner/detailJson/') ?>' + idBooking, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(r => {
                    if (!r.ok) throw new Error('HTTP ' + r.status);
                    return r.json();
                })
                .then(d => {
                    if (d.error) throw new Error(d.error);

                    document.getElementById('det-layanan').textContent = d.nama_layanan || '-';
                    document.getElementById('det-booking-id').textContent = '#' + d.id_booking;
                    document.getElementById('det-badge').innerHTML = makeBadge(d.status);
                    document.getElementById('det-pelanggan').textContent = d.nama_pelanggan || '-';
                    document.getElementById('det-hp').textContent = d.hp_pelanggan || d.no_hp || '-';
                    document.getElementById('det-alamat').textContent = d.alamat_pelanggan || d.alamat || '-';

                    const tgl = d.jadwal_layanan ? new Date(d.jadwal_layanan) : null;
                    document.getElementById('det-tanggal').textContent = tgl ?
                        tgl.toLocaleDateString('id-ID', {
                            day: '2-digit',
                            month: 'long',
                            year: 'numeric'
                        }) :
                        '-';

                    const jam = d.jadwal_layanan ? d.jadwal_layanan.substring(11, 16) : '-';
                    document.getElementById('det-jam').textContent = jam + ' WIB';

                    const total = parseFloat(d.total_harga || d.total || d.harga || 0);
                    document.getElementById('det-total').textContent = 'Rp ' + total.toLocaleString('id-ID');

                    document.getElementById('det-loading').style.display = 'none';
                    document.getElementById('det-content').style.display = 'block';
                })
                .catch(() => {
                    document.getElementById('det-loading').style.display = 'none';
                    document.getElementById('det-error').style.display = 'block';
                });
        }

        function tutupDetail() {
            document.getElementById('modal-detail').classList.remove('open');
        }
        document.getElementById('modal-detail').addEventListener('click', function(e) {
            if (e.target === this) tutupDetail();
        });
    </script>
</body>

</html>