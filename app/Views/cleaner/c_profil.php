<!doctype html>
<html lang="id">

<head>
    <title>Profil Cleaner</title>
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
            --amber-400: #fbbf24;
            --amber-500: #f59c0a;
            --amber-700: #b36f00;
            --rose-50: #fff1f2;
            --rose-500: #f43f5e;
            --rose-600: #e11d48;
            --rose-700: #be123c;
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
            color: var(--emerald-500);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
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

        /* LAYOUT */
        .profil-layout {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 24px;
            animation: fadeUp .4s ease both;
        }

        /* PROFILE CARD */
        .profil-card {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-xl);
            overflow: hidden;
        }

        .profil-cover {
            height: 80px;
            background: linear-gradient(135deg, var(--emerald-900) 0%, #0a5c3a 60%, var(--emerald-600) 100%);
            position: relative;
        }

        .profil-cover::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 60% 80% at 80% 50%, rgba(255, 255, 255, .07) 0%, transparent 70%);
        }

        .profil-avatar-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0 24px 24px;
            margin-top: -36px;
            position: relative;
            z-index: 1;
        }

        .profil-big-avatar {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--emerald-500), var(--emerald-700));
            border: 4px solid white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
            box-shadow: 0 4px 16px rgba(16, 185, 129, .3);
        }

        .profil-name {
            font-size: 17px;
            font-weight: 700;
            color: var(--neutral-800);
            margin-top: 12px;
            text-align: center;
        }

        .profil-role-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--emerald-50);
            color: var(--emerald-700);
            font-size: 11px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
            margin-top: 6px;
        }

        .profil-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1px;
            background: var(--neutral-100);
            margin-top: 20px;
            border-radius: var(--radius-md);
            overflow: hidden;
        }

        .profil-stat {
            background: white;
            padding: 14px 12px;
            text-align: center;
        }

        .profil-stat-val {
            font-size: 20px;
            font-weight: 700;
            color: var(--neutral-800);
        }

        .profil-stat-lbl {
            font-size: 11px;
            color: var(--neutral-400);
            margin-top: 2px;
        }

        .profil-info-list {
            padding: 20px 24px;
            border-top: 1px solid var(--neutral-100);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .profil-info-row {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: var(--neutral-600);
        }

        .profil-info-row i {
            color: var(--emerald-500);
            font-size: 15px;
            width: 18px;
            text-align: center;
        }

        /* FORM CARD */
        .form-card {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-xl);
        }

        .form-card-header {
            padding: 20px 24px 16px;
            border-bottom: 1px solid var(--neutral-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .form-card-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--neutral-800);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-card-title i {
            color: var(--emerald-500);
        }

        .tab-switcher {
            display: flex;
            gap: 4px;
            background: var(--neutral-100);
            border-radius: var(--radius-sm);
            padding: 3px;
        }

        .tab-btn {
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            background: transparent;
            color: var(--neutral-500);
            transition: all .2s;
        }

        .tab-btn.active {
            background: white;
            color: var(--emerald-700);
            box-shadow: 0 1px 4px rgba(0, 0, 0, .08);
        }

        .form-body {
            padding: 24px;
        }

        .tab-panel {
            display: none;
        }

        .tab-panel.active {
            display: block;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--neutral-700, #374151);
            margin-bottom: 6px;
        }

        .form-label span {
            color: var(--rose-500);
            margin-left: 2px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-sm);
            font-size: 14px;
            color: var(--neutral-800);
            font-family: inherit;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
            background: white;
        }

        .form-control:focus {
            border-color: var(--emerald-500);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, .10);
        }

        .form-control[readonly] {
            background: var(--neutral-50);
            color: var(--neutral-500);
            cursor: not-allowed;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-hint {
            font-size: 11px;
            color: var(--neutral-400);
            margin-top: 4px;
        }

        .input-group {
            position: relative;
        }

        .input-group .form-control {
            padding-right: 40px;
        }

        .input-eye {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--neutral-400);
            cursor: pointer;
            font-size: 16px;
            background: none;
            border: none;
            padding: 0;
        }

        .input-eye:hover {
            color: var(--neutral-600);
        }

        /* PASSWORD STRENGTH */
        .pwd-strength {
            margin-top: 8px;
        }

        .pwd-bars {
            display: flex;
            gap: 4px;
            margin-bottom: 4px;
        }

        .pwd-bar {
            flex: 1;
            height: 4px;
            background: var(--neutral-200);
            border-radius: 2px;
            transition: background .3s;
        }

        .pwd-bar.weak {
            background: var(--rose-500);
        }

        .pwd-bar.medium {
            background: var(--amber-500);
        }

        .pwd-bar.strong {
            background: var(--emerald-500);
        }

        .pwd-label {
            font-size: 11px;
            color: var(--neutral-400);
        }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all .2s;
            font-family: inherit;
        }

        .btn-emerald {
            background: var(--emerald-500);
            color: white;
        }

        .btn-emerald:hover {
            background: var(--emerald-600);
        }

        .btn-rose {
            background: var(--rose-50);
            color: var(--rose-600);
            border: 1px solid rgba(244, 63, 94, .2);
        }

        .btn-rose:hover {
            background: var(--rose-500);
            color: white;
        }

        .form-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            padding-top: 8px;
            border-top: 1px solid var(--neutral-100);
            margin-top: 20px;
        }

        /* ALERT */
        .alert {
            padding: 12px 16px;
            border-radius: var(--radius-md);
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: var(--emerald-50);
            border: 1px solid rgba(16, 185, 129, .2);
            border-left: 3px solid var(--emerald-500);
            color: var(--emerald-700);
        }

        .alert-error {
            background: var(--rose-50);
            border: 1px solid rgba(244, 63, 94, .2);
            border-left: 3px solid var(--rose-500);
            color: var(--rose-700);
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
            .profil-layout {
                grid-template-columns: 1fr;
            }

            .form-grid {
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
    $cleaner     = $cleanerData ?? [];

    // Statistik ringkas (dikirim dari controller)
    $totalTugas   = $totalTugas   ?? 0;
    $totalSelesai = $totalSelesai ?? 0;
    $rataRating   = $rataRating   ?? 0;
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
            <div class="nav-item"><a href="<?= base_url('cleaner/rating') ?>" class="nav-link"><i class="bi bi-star-half nav-icon"></i> Rating Saya</a></div>
            <div class="nav-section-label">AKUN</div>
            <div class="nav-item"><a href="<?= base_url('cleaner/profil') ?>" class="nav-link active"><i class="bi bi-person nav-icon"></i> Profil Saya</a></div>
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
            <div class="page-title"><i class="bi bi-person-circle"></i> Profil Saya</div>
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
            <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error"><i class="bi bi-x-circle-fill"></i> <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <div class="profil-layout">

            <!-- PROFIL CARD -->
            <div>
                <div class="profil-card">
                    <div class="profil-cover"></div>
                    <div class="profil-avatar-wrap">
                        <div class="profil-big-avatar"><?= $initials ?></div>
                        <div class="profil-name"><?= esc($cleaner['nama_cleaner'] ?? $namaCleaner) ?></div>
                        <div class="profil-role-badge"><i class="bi bi-patch-check-fill"></i> Cleaner Aktif</div>

                        <div class="profil-stats">
                            <div class="profil-stat">
                                <div class="profil-stat-val"><?= $totalSelesai ?></div>
                                <div class="profil-stat-lbl">Tugas Selesai</div>
                            </div>
                            <div class="profil-stat">
                                <div class="profil-stat-val"><?= $rataRating > 0 ? number_format($rataRating, 1) : '–' ?></div>
                                <div class="profil-stat-lbl">Rata-rata Rating</div>
                            </div>
                            <div class="profil-stat">
                                <div class="profil-stat-val"><?= $totalTugas ?></div>
                                <div class="profil-stat-lbl">Total Tugas</div>
                            </div>
                            <div class="profil-stat">
                                <div class="profil-stat-val"><?= $totalTugas > 0 ? round(($totalSelesai / $totalTugas) * 100) : 0 ?>%</div>
                                <div class="profil-stat-lbl">Completion Rate</div>
                            </div>
                        </div>
                    </div>

                    <div class="profil-info-list">
                        <div class="profil-info-row">
                            <i class="bi bi-person-badge"></i>
                            <span>ID: <strong><?= esc($cleaner['id_cleaner'] ?? session()->get('id_cleaner')) ?></strong></span>
                        </div>
                        <div class="profil-info-row">
                            <i class="bi bi-telephone-fill"></i>
                            <span><?= esc($cleaner['no_hp'] ?? '-') ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FORM CARD -->
            <div class="form-card">
                <div class="form-card-header">
                    <div class="form-card-title"><i class="bi bi-pencil-square"></i> Edit Informasi</div>
                    <div class="tab-switcher">
                        <button class="tab-btn active" onclick="switchTab('profil', this)">Data Diri</button>
                        <button class="tab-btn" onclick="switchTab('password', this)">Ubah Password</button>
                    </div>
                </div>

                <div class="form-body">

                    <!-- TAB: DATA DIRI -->
                    <div class="tab-panel active" id="tab-profil">
                        <form action="<?= base_url('cleaner/profil/update') ?>" method="post">
                            <?= csrf_field() ?>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label class="form-label">ID Cleaner</label>
                                    <input type="text" class="form-control" value="<?= esc($cleaner['id_cleaner'] ?? session()->get('id_cleaner')) ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Nama Lengkap <span>*</span></label>
                                    <input type="text" name="nama_cleaner" class="form-control" value="<?= esc($cleaner['nama_cleaner'] ?? $namaCleaner) ?>" required minlength="3" maxlength="150" placeholder="Masukkan nama lengkap">
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label class="form-label">Nomor HP <span>*</span></label>
                                    <input type="text" name="no_hp" class="form-control" value="<?= esc($cleaner['no_hp'] ?? '') ?>" required pattern="[0-9]{10,12}" placeholder="08xxxxxxxxxx">
                                    <div class="form-hint">10–12 digit angka</div>
                                </div>
                            </div>

                            <div class="form-footer">
                                <button type="submit" class="btn btn-emerald"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>

                    <!-- TAB: PASSWORD -->
                    <div class="tab-panel" id="tab-password">
                        <form action="<?= base_url('cleaner/profil/ganti-password') ?>" method="post">
                            <?= csrf_field() ?>

                            <div class="form-group">
                                <label class="form-label">Password Saat Ini <span>*</span></label>
                                <div class="input-group">
                                    <input type="password" name="password_lama" id="pwd_lama" class="form-control" required placeholder="Masukkan password saat ini">
                                    <button type="button" class="input-eye" onclick="togglePwd('pwd_lama', this)"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Password Baru <span>*</span></label>
                                <div class="input-group">
                                    <input type="password" name="password_baru" id="pwd_baru" class="form-control" required minlength="6" placeholder="Minimal 6 karakter" oninput="checkStrength(this.value)">
                                    <button type="button" class="input-eye" onclick="togglePwd('pwd_baru', this)"><i class="bi bi-eye"></i></button>
                                </div>
                                <div class="pwd-strength">
                                    <div class="pwd-bars">
                                        <div class="pwd-bar" id="bar1"></div>
                                        <div class="pwd-bar" id="bar2"></div>
                                        <div class="pwd-bar" id="bar3"></div>
                                        <div class="pwd-bar" id="bar4"></div>
                                    </div>
                                    <div class="pwd-label" id="pwd-label">Masukkan password baru</div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Konfirmasi Password Baru <span>*</span></label>
                                <div class="input-group">
                                    <input type="password" name="konfirmasi_password" id="pwd_konfirm" class="form-control" required placeholder="Ulangi password baru" oninput="checkMatch()">
                                    <button type="button" class="input-eye" onclick="togglePwd('pwd_konfirm', this)"><i class="bi bi-eye"></i></button>
                                </div>
                                <div class="form-hint" id="match-hint"></div>
                            </div>

                            <div style="padding:14px 16px;background:var(--neutral-50);border:1px solid var(--neutral-200);border-radius:var(--radius-md);margin-bottom:20px;">
                                <div style="font-size:12px;font-weight:600;color:var(--neutral-600);margin-bottom:6px;"><i class="bi bi-shield-lock"></i> Tips keamanan password</div>
                                <ul style="font-size:12px;color:var(--neutral-500);padding-left:16px;display:flex;flex-direction:column;gap:3px;">
                                    <li>Minimal 6 karakter</li>
                                    <li>Kombinasikan huruf besar, huruf kecil, dan angka</li>
                                    <li>Hindari menggunakan nama atau tanggal lahir</li>
                                </ul>
                            </div>

                            <div class="form-footer">
                                <button type="submit" class="btn btn-emerald"><i class="bi bi-lock-fill"></i> Ganti Password</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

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
        // Sidebar toggle
        document.getElementById('menu-btn')?.addEventListener('click', function() {
            document.getElementById('sidebar')?.classList.toggle('open');
        });

        // Tab switch
        function switchTab(name, btn) {
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('tab-' + name).classList.add('active');
            btn.classList.add('active');
        }

        // Toggle password visibility
        function togglePwd(id, btn) {
            const input = document.getElementById(id);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }

        // Password strength
        function checkStrength(val) {
            const bars = [1, 2, 3, 4].map(n => document.getElementById('bar' + n));
            const label = document.getElementById('pwd-label');
            let score = 0;
            if (val.length >= 6) score++;
            if (val.length >= 10) score++;
            if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
            if (/[0-9]/.test(val) || /[^a-zA-Z0-9]/.test(val)) score++;

            const levels = ['', 'weak', 'medium', 'medium', 'strong'];
            const texts = ['Masukkan password baru', 'Lemah', 'Sedang', 'Sedang', 'Kuat'];
            bars.forEach((b, i) => {
                b.className = 'pwd-bar' + (i < score ? ' ' + levels[score] : '');
            });
            label.textContent = val ? texts[score] : texts[0];
            label.style.color = ['', 'var(--rose-500)', 'var(--amber-500)', 'var(--amber-500)', 'var(--emerald-500)'][score] || '';
        }

        // Password match
        function checkMatch() {
            const baru = document.getElementById('pwd_baru').value;
            const konfirm = document.getElementById('pwd_konfirm').value;
            const hint = document.getElementById('match-hint');
            if (!konfirm) {
                hint.textContent = '';
                return;
            }
            if (baru === konfirm) {
                hint.textContent = '✓ Password cocok';
                hint.style.color = 'var(--emerald-600)';
            } else {
                hint.textContent = '✗ Password tidak cocok';
                hint.style.color = 'var(--rose-500)';
            }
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