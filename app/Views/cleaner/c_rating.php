<!doctype html>
<html lang="id">

<head>
    <title>Rating Cleaner</title>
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
            --emerald-100: #d1fae5;
            --emerald-500: #10b981;
            --emerald-600: #059669;
            --emerald-700: #047857;
            --emerald-900: #064e3b;
            --amber-50: #fff7e6;
            --amber-100: #fef3c7;
            --amber-400: #fbbf24;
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
            --radius-xl: 28px;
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
            font-weight: 400;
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
            color: var(--amber-500);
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

        /* SUMMARY CARD */
        .summary-section {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 20px;
            margin-bottom: 28px;
            animation: fadeUp .4s ease both;
        }

        .rating-hero {
            background: linear-gradient(135deg, var(--emerald-900) 0%, #0a5c3a 100%);
            border-radius: var(--radius-xl);
            padding: 32px 28px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .rating-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 70% 50% at 20% 20%, rgba(16, 185, 129, .25) 0%, transparent 60%);
        }

        .rating-big-number {
            font-family: 'Playfair Display', serif;
            font-size: 72px;
            line-height: 1;
            color: white;
            position: relative;
        }

        .rating-big-number span {
            font-size: 28px;
            opacity: .6;
            vertical-align: super;
        }

        .stars-row {
            display: flex;
            gap: 4px;
            margin: 10px 0 6px;
            position: relative;
        }

        .star-icon {
            font-size: 22px;
        }

        .star-filled {
            color: var(--amber-400);
        }

        .star-half {
            color: var(--amber-400);
        }

        .star-empty {
            color: rgba(255, 255, 255, .25);
        }

        .rating-total {
            font-size: 13px;
            opacity: .6;
            position: relative;
        }

        .rating-breakdown {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-xl);
            padding: 24px 28px;
        }

        .breakdown-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--neutral-800);
            margin-bottom: 18px;
        }

        .breakdown-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .breakdown-label {
            font-size: 13px;
            color: var(--neutral-600);
            display: flex;
            align-items: center;
            gap: 4px;
            width: 48px;
            flex-shrink: 0;
        }

        .breakdown-bar-bg {
            flex: 1;
            height: 8px;
            background: var(--neutral-100);
            border-radius: 4px;
            overflow: hidden;
        }

        .breakdown-bar {
            height: 100%;
            border-radius: 4px;
            background: var(--amber-400);
            transition: width 1s ease;
        }

        .breakdown-count {
            font-size: 12px;
            color: var(--neutral-400);
            width: 28px;
            text-align: right;
            flex-shrink: 0;
        }

        .stat-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-top: 16px;
        }

        .stat-card {
            background: var(--neutral-50);
            border: 1px solid var(--neutral-100);
            border-radius: var(--radius-md);
            padding: 14px 16px;
            text-align: center;
        }

        .stat-value {
            font-size: 22px;
            font-weight: 700;
            color: var(--neutral-800);
        }

        .stat-label {
            font-size: 11px;
            color: var(--neutral-400);
            margin-top: 2px;
        }

        /* REVIEW LIST */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            animation: fadeUp .4s ease both .15s;
        }

        .section-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--neutral-800);
        }

        .filter-bar {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .filter-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid var(--neutral-200);
            background: white;
            color: var(--neutral-600);
            transition: all .2s;
            text-decoration: none;
        }

        .filter-btn:hover {
            border-color: var(--amber-400);
            color: var(--amber-700);
        }

        .filter-btn.active {
            background: var(--amber-500);
            border-color: var(--amber-500);
            color: white;
        }

        .reviews-grid {
            display: grid;
            gap: 14px;
            animation: fadeUp .4s ease both .2s;
        }

        .review-card {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
            padding: 20px 22px;
            transition: transform .25s, box-shadow .25s;
        }

        .review-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .review-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .reviewer-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .reviewer-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--emerald-500), var(--emerald-700));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
            flex-shrink: 0;
        }

        .reviewer-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--neutral-800);
        }

        .review-service {
            font-size: 12px;
            color: var(--neutral-400);
            margin-top: 1px;
        }

        .review-stars {
            display: flex;
            gap: 2px;
        }

        .review-star {
            font-size: 14px;
            color: var(--amber-400);
        }

        .review-star.empty {
            color: var(--neutral-200);
        }

        .review-date {
            font-size: 11px;
            color: var(--neutral-400);
            margin-top: 4px;
        }

        .review-body {
            font-size: 13px;
            color: var(--neutral-600);
            line-height: 1.7;
            margin-top: 10px;
            padding-top: 12px;
            border-top: 1px solid var(--neutral-100);
            font-style: italic;
        }

        .review-body:empty,
        .review-no-comment {
            font-size: 12px;
            color: var(--neutral-400);
            font-style: italic;
        }

        /* EMPTY STATE */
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

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .summary-section {
                grid-template-columns: 1fr;
            }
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

            .stat-cards {
                grid-template-columns: repeat(3, 1fr);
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
    $namaCleaner  = session()->get('nama_cleaner') ?? 'Cleaner';
    $initials     = strtoupper(mb_substr($namaCleaner, 0, 1));
    $filterBintang = service('request')->getGet('bintang') ?? 'semua';

    // Hitung statistik
    $allRating  = $ratingList ?? [];
    $totalUlasan = count($allRating);
    $rataRata    = $totalUlasan > 0 ? array_sum(array_column($allRating, 'nilai')) / $totalUlasan : 0;

    // Hitung per bintang
    $perBintang = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
    foreach ($allRating as $r) {
        $b = (int)$r['nilai'];
        if (isset($perBintang[$b])) $perBintang[$b]++;
    }

    // Filter tampilan
    $ratingFilter = $allRating;
    if ($filterBintang !== 'semua') {
        $ratingFilter = array_filter($allRating, fn($r) => (int)$r['nilai'] === (int)$filterBintang);
    }

    // Helper: render bintang
    function renderStars($rating, $size = 14)
    {
        $html = '<div class="review-stars">';
        for ($i = 1; $i <= 5; $i++) {
            $cls = $i <= $rating ? 'review-star' : 'review-star empty';
            $html .= '<i class="bi bi-star-fill ' . $cls . '" style="font-size:' . $size . 'px"></i>';
        }
        $html .= '</div>';
        return $html;
    }

    $bulanId = ['January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret', 'April' => 'April', 'May' => 'Mei', 'June' => 'Juni', 'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September', 'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'];
    function tglIndo2($date, $bulanId)
    {
        return date('d', strtotime($date)) . ' ' . ($bulanId[date('F', strtotime($date))] ?? date('F', strtotime($date))) . ' ' . date('Y', strtotime($date));
    }

    // Hitung bintang tertinggi
    $bintangTertinggi = $totalUlasan > 0 ? max(array_column($allRating, 'nilai')) : 0;
    $persen5 = $totalUlasan > 0 ? round(($perBintang[5] / $totalUlasan) * 100) : 0;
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
            <div class="nav-item"><a href="<?= base_url('cleaner/riwayat') ?>" class="nav-link"><i class="bi bi-clock-history nav-icon"></i> Riwayat Tugas</a></div>
            <div class="nav-item"><a href="<?= base_url('cleaner/rating') ?>" class="nav-link active"><i class="bi bi-star-half nav-icon"></i> Rating Saya</a></div>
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
            <div class="page-title"><i class="bi bi-star-fill"></i> Rating Saya</div>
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
        <div class="summary-section">
            <!-- Hero rata-rata -->
            <div class="rating-hero">
                <div class="rating-big-number"><?= number_format($rataRata, 1) ?><span>/5</span></div>
                <div class="stars-row">
                    <?php
                    $full = floor($rataRata);
                    $half = ($rataRata - $full) >= 0.5 ? 1 : 0;
                    $empty = 5 - $full - $half;
                    for ($i = 0; $i < $full; $i++) echo '<i class="bi bi-star-fill star-icon star-filled"></i>';
                    if ($half)                       echo '<i class="bi bi-star-half star-icon star-half"></i>';
                    for ($i = 0; $i < $empty; $i++) echo '<i class="bi bi-star star-icon star-empty"></i>';
                    ?>
                </div>
                <div class="rating-total"><?= $totalUlasan ?> ulasan</div>

                <div class="stat-cards">
                    <div class="stat-card">
                        <div class="stat-value"><?= $perBintang[5] ?></div>
                        <div class="stat-label">⭐ 5 bintang</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?= $persen5 ?>%</div>
                        <div class="stat-label">Ulasan positif</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?= $totalUlasan > 0 ? number_format($rataRata, 1) : '–' ?></div>
                        <div class="stat-label">Rata-rata</div>
                    </div>
                </div>
            </div>

            <!-- Breakdown per bintang -->
            <div class="rating-breakdown">
                <div class="breakdown-title">Distribusi Ulasan</div>
                <?php for ($b = 5; $b >= 1; $b--): ?>
                    <div class="breakdown-row">
                        <div class="breakdown-label">
                            <i class="bi bi-star-fill" style="color:var(--amber-400);font-size:11px;"></i> <?= $b ?>
                        </div>
                        <div class="breakdown-bar-bg">
                            <div class="breakdown-bar" style="width:<?= $totalUlasan > 0 ? round(($perBintang[$b] / $totalUlasan) * 100) : 0 ?>%"></div>
                        </div>
                        <div class="breakdown-count"><?= $perBintang[$b] ?></div>
                    </div>
                <?php endfor; ?>

                <!-- Insight singkat -->
                <div style="margin-top:20px;padding:14px;background:var(--emerald-50);border-radius:var(--radius-md);border:1px solid rgba(16,185,129,.15);">
                    <div style="font-size:12px;font-weight:600;color:var(--emerald-700);margin-bottom:4px;"><i class="bi bi-lightbulb-fill"></i> Insight</div>
                    <?php if ($totalUlasan === 0): ?>
                        <p style="font-size:12px;color:var(--neutral-500);">Belum ada ulasan. Selesaikan tugas pertamamu!</p>
                    <?php elseif ($rataRata >= 4.5): ?>
                        <p style="font-size:12px;color:var(--neutral-600);">Luar biasa! Pertahankan performa terbaikmu. 🎉</p>
                    <?php elseif ($rataRata >= 4.0): ?>
                        <p style="font-size:12px;color:var(--neutral-600);">Kerjamu bagus! Sedikit lagi menuju sempurna. 💪</p>
                    <?php elseif ($rataRata >= 3.0): ?>
                        <p style="font-size:12px;color:var(--neutral-600);">Masih ada ruang untuk berkembang. Baca ulasan dan perbaiki layanan.</p>
                    <?php else: ?>
                        <p style="font-size:12px;color:var(--neutral-600);">Perlu perhatian ekstra. Coba pahami masukan dari pelanggan.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- FILTER + LIST -->
        <div class="section-header">
            <div class="section-title">Semua Ulasan</div>
            <div class="filter-bar">
                <a href="?bintang=semua" class="filter-btn <?= $filterBintang === 'semua' ? 'active' : '' ?>">Semua</a>
                <?php for ($b = 5; $b >= 1; $b--): ?>
                    <a href="?bintang=<?= $b ?>" class="filter-btn <?= $filterBintang == $b ? 'active' : '' ?>">
                        <i class="bi bi-star-fill"></i> <?= $b ?>
                    </a>
                <?php endfor; ?>
            </div>
        </div>

        <?php if (!empty($ratingFilter)): ?>
            <div class="reviews-grid">
                <?php foreach ($ratingFilter as $r):
                    $inisialPelanggan = strtoupper(mb_substr($r['nama_pelanggan'] ?? 'P', 0, 1));
                ?>
                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <div class="reviewer-avatar"><?= $inisialPelanggan ?></div>
                                <div>
                                    <div class="reviewer-name"><?= esc($r['nama_pelanggan'] ?? 'Pelanggan') ?></div>
                                    <div class="review-service">Layanan Cleaning</div>
                                </div>
                            </div>
                            <div style="text-align:right;">
                                <?= renderStars($r['nilai']) ?>
                                <div class="review-date"><?= tglIndo2($r['created_at'] ?? $r['tanggal_rating'] ?? date('Y-m-d'), $bulanId) ?></div>
                            </div>
                        </div>
                        <?php if (!empty($r['komentar'])): ?>
                            <div class="review-body">"<?= esc($r['komentar']) ?>"</div>
                        <?php else: ?>
                            <div class="review-body review-no-comment">Tidak ada komentar.</div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-star"></i>
                <p>Belum ada ulasan<?= $filterBintang !== 'semua' ? ' dengan ' . $filterBintang . ' bintang' : '' ?>.</p>
            </div>
        <?php endif; ?>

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

        // Animasi bar breakdown saat load
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.breakdown-bar').forEach(bar => {
                const w = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = w;
                }, 200);
            });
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