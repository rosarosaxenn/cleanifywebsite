<!doctype html>
<html lang="id">

<head>
    <title>Review</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url('assets/images/logothumb.png') ?>" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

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
            --blue-50: #e8f4ff;
            --blue-100: #c8e3ff;
            --blue-500: #2b82ef;
            --blue-600: #1a6ed4;
            --blue-700: #1558ab;
            --blue-900: #0a2c60;
            --teal-50: #e2f8f3;
            --teal-500: #0ea97a;
            --teal-700: #07744f;
            --amber-50: #fff7e6;
            --amber-500: #f59c0a;
            --amber-700: #b36f00;
            --red-50: #fff0f0;
            --red-500: #e53935;
            --red-700: #b71c1c;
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
            --radius-xl: 28px;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.07), 0 2px 6px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.10), 0 4px 12px rgba(0, 0, 0, 0.06);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--neutral-50);
            color: var(--neutral-800);
            font-size: 14px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* ─── SIDEBAR ─────────────────────────────── */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-w);
            background: var(--blue-900);
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow: hidden;
        }

        .sidebar::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 40% at 10% 15%, rgba(43, 130, 239, 0.18) 0%, transparent 70%),
                radial-gradient(ellipse 50% 60% at 90% 80%, rgba(124, 92, 219, 0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .sidebar-brand {
            padding: 22px 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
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
            letter-spacing: -0.3px;
        }

        .brand-tag {
            font-size: 10px;
            color: rgba(255, 255, 255, 0.45);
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
            color: rgba(255, 255, 255, 0.3);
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
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none;
            font-size: 14px;
            font-weight: 400;
            border-radius: var(--radius-sm);
            transition: all 0.2s;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.07);
            color: rgba(255, 255, 255, 0.9);
        }

        .nav-link.active {
            background: rgba(43, 130, 239, 0.25);
            color: #7dbeff;
            font-weight: 500;
        }

        .nav-icon {
            font-size: 17px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .section-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 600;
            color: var(--neutral-800);
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--blue-500);
        }

        .section-sub {
            font-size: 13px;
            color: var(--neutral-400);
            margin: 0;
        }

        .btn-new-booking {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: var(--blue-600);
            color: white;
            border-radius: var(--radius-md);
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
        }

        .btn-new-booking:hover {
            background: var(--blue-700);
            color: white;
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            flex-shrink: 0;
            position: relative;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: var(--radius-sm);
            background: rgba(255, 255, 255, 0.06);
        }

        .sidebar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--blue-500);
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
            color: rgba(255, 255, 255, 0.85);
        }

        .sidebar-user-role {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.4);
        }

        /* ─── TOPBAR ──────────────────────────────── */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: var(--header-h);
            background: rgba(247, 248, 250, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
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

        .topbar-greeting {
            font-size: 15px;
            font-weight: 500;
            color: var(--neutral-800);
        }

        .topbar-greeting span {
            color: var(--blue-600);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .icon-btn {
            width: 36px;
            height: 36px;
            border: 1px solid var(--neutral-200);
            background: white;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: var(--neutral-600);
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .icon-btn:hover {
            border-color: var(--neutral-400);
            color: var(--neutral-800);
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
            object-fit: cover;
        }

        .header-name {
            font-size: 13px;
            font-weight: 500;
            color: var(--neutral-800);
        }

        /* ─── MAIN ────────────────────────────────── */
        .main {
            margin-left: var(--sidebar-w);
            margin-top: var(--header-h);
            padding: 28px;
            min-height: calc(100vh - var(--header-h));
        }

        /* ─── ALERTS ──────────────────────────────── */
        .alert-success {
            background: var(--teal-50);
            border: 1px solid rgba(14, 169, 122, 0.2);
            border-left: 3px solid var(--teal-500);
            border-radius: var(--radius-md);
            padding: 12px 18px;
            color: var(--teal-700);
            font-size: 14px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-danger {
            background: var(--red-50);
            border: 1px solid rgba(229, 57, 53, 0.2);
            border-left: 3px solid var(--red-500);
            border-radius: var(--radius-md);
            padding: 12px 18px;
            color: var(--red-700);
            font-size: 14px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ─── REVIEW CARDS ───────────────────────── */
        .review-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .review-card {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
            padding: 20px;
            transition: box-shadow 0.25s, transform 0.25s;
            animation: fadeUp 0.4s ease both;
        }

        .review-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .review-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .cleaner-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .cleaner-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--blue-500);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 18px;
        }

        .cleaner-details h4 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
            color: var(--neutral-800);
        }

        .booking-code {
            font-size: 12px;
            color: var(--neutral-400);
        }

        .rating-display {
            display: flex;
            gap: 4px;
            margin: 8px 0;
        }

        .rating-display i {
            font-size: 18px;
            color: #ffc107;
        }

        .review-date {
            font-size: 12px;
            color: var(--neutral-400);
            margin-left: auto;
        }

        .review-komentar {
            color: var(--neutral-600);
            line-height: 1.6;
            margin: 12px 0;
            padding: 12px;
            background: var(--neutral-50);
            border-radius: var(--radius-md);
        }

        .review-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 12px;
        }

        .btn-edit-review {
            background: var(--blue-50);
            color: var(--blue-700);
            border: 1px solid var(--blue-100);
            padding: 6px 14px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-edit-review:hover {
            background: var(--blue-600);
            color: white;
        }

        .btn-delete-review {
            background: var(--red-50);
            color: var(--red-700);
            border: 1px solid rgba(229, 57, 53, 0.15);
            padding: 6px 14px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-delete-review:hover {
            background: var(--red-500);
            color: white;
        }

        /* ─── EMPTY STATE ─────────────────────────── */
        .empty-state {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
            text-align: center;
            padding: 70px 24px;
            color: var(--neutral-400);
        }

        .empty-state .empty-icon {
            font-size: 52px;
            display: block;
            margin-bottom: 14px;
            opacity: 0.35;
            color: var(--amber-500);
        }

        /* ─── STATISTIK ─────────────────────────────── */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 26px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-md);
            padding: 16px 18px;
            text-align: center;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: var(--blue-600);
        }

        .stat-label {
            font-size: 12px;
            color: var(--neutral-400);
            margin-top: 5px;
        }

        .average-rating {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 5px;
        }

        .average-rating i {
            font-size: 20px;
            color: #ffc107;
        }

        /* ─── FOOTER ──────────────────────────────── */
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

        /* ─── MODAL EDIT REVIEW ────────────────────────── */
        .modal-content {
            border: none;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
        }

        .modal-header {
            border-bottom: 1px solid var(--neutral-100);
            padding: 20px 24px 16px;
        }

        .modal-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--neutral-800);
        }

        .modal-body {
            padding: 20px 24px;
        }

        .modal-footer {
            border-top: 1px solid var(--neutral-100);
            padding: 16px 24px;
            gap: 10px;
        }

        .btn-modal-cancel {
            background: var(--neutral-100);
            color: var(--neutral-600);
            border: none;
            border-radius: var(--radius-sm);
            padding: 9px 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-modal-save {
            background: var(--blue-600);
            color: white;
            border: none;
            border-radius: var(--radius-sm);
            padding: 9px 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-modal-save:hover {
            background: var(--blue-700);
        }

        .rating-stars-edit {
            display: flex;
            gap: 8px;
            font-size: 32px;
            cursor: pointer;
        }

        .rating-stars-edit i {
            color: #ffc107;
            transition: all 0.2s;
        }

        /* ─── ANIMATIONS ──────────────────────────── */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ─── RESPONSIVE ──────────────────────────── */
        @media (max-width: 768px) {
            :root {
                --sidebar-w: 0px;
            }

            .sidebar {
                transform: translateX(-270px);
                width: 270px;
                transition: transform 0.3s ease;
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

            .stats-row {
                grid-template-columns: 1fr;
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
    <!-- ═══ SIDEBAR ═══════════════════════════════════ -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <a href="<?= base_url('') ?>" class="brand-logo">
                <img src="<?= base_url('assets/images/logo/logobirucf.png') ?>" alt="logo" style="width:50px;">
                <div>
                    <div class="brand-name">Cleanify</div>
                    <div class="brand-tag">CLEANING SERVICE</div>
                </div>
            </a>
        </div>

        <div class="sidebar-scroll">
            <div class="nav-section-label">MENU UTAMA</div>
            <div class="nav-item">
                <a href="<?= base_url('dashboardpelanggan') ?>" class="nav-link">
                    <i class="bi bi-grid-1x2-fill nav-icon"></i>
                    Dashboard
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('services') ?>" class="nav-link">
                    <i class="bi bi-stars nav-icon"></i>
                    Daftar Layanan
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('bookings') ?>" class="nav-link">
                    <i class="bi bi-calendar3 nav-icon"></i>
                    Booking Saya
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('ratings') ?>" class="nav-link active">
                    <i class="bi bi-star-half nav-icon"></i>
                    Review Saya
                </a>
            </div>

            <div class="nav-section-label">AKUN</div>
            <div class="nav-item">
                <a href="<?= base_url('profil') ?>" class="nav-link">
                    <i class="bi bi-person nav-icon"></i>
                    Profil Saya
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('logout') ?>" class="nav-link">
                    <i class="bi bi-box-arrow-left nav-icon"></i>
                    Logout
                </a>
            </div>
        </div>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-avatar">
                    <?php
                    $nama = session()->get('nama_pelanggan') ?? 'U';
                    $initials = strtoupper(mb_substr($nama, 0, 1));
                    echo $initials;
                    ?>
                </div>
                <div>
                    <div class="sidebar-user-name"><?= session()->get('nama_pelanggan') ?></div>
                    <div class="sidebar-user-role">Pelanggan</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- ═══ TOPBAR ═══════════════════════════════════ -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-btn" id="menu-btn" aria-label="Toggle sidebar">
                <i class="bi bi-list"></i>
            </button>
            <div class="topbar-greeting">
                Review Saya, <span><?= session()->get('nama_pelanggan') ?></span>
            </div>
        </div>
        <div class="topbar-right">
            <a href="<?= base_url('services') ?>" class="icon-btn" title="Tambah Booking">
                <i class="bi bi-plus-lg"></i>
            </a>
            <div style="position:relative;">
                <a href="#" class="icon-btn" title="Notifikasi">
                    <i class="bi bi-bell"></i>
                </a>
            </div>
            <a href="<?= base_url('profil') ?>" class="header-profile">
                <img src="<?= base_url('') ?>"
                    alt="<?= session()->get('nama_pelanggan') ?>"
                    class="header-avatar"
                    onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode(session()->get('nama_pelanggan')) ?>&background=1a6ed4&color=fff&size=60'">
                <span class="header-name"><?= session()->get('nama_pelanggan') ?></span>
                <i class="bi bi-chevron-down" style="font-size:11px;color:var(--neutral-400);"></i>
            </a>
        </div>
    </header>

    <!-- ═══ MAIN CONTENT ══════════════════════════════ -->
    <main class="main">

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-danger">
                <i class="bi bi-exclamation-circle-fill"></i>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- Section Header -->
        <div class="section-header">
            <div>
                <h2 class="section-title">
                    <i class="bi bi-star-half"></i>
                    Review Saya
                </h2>
                <p class="section-sub">Semua ulasan yang telah kamu berikan untuk cleaner</p>
            </div>
        </div>

        <!-- Statistik Review -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-number"><?= $stats['total_reviews'] ?? 0 ?></div>
                <div class="stat-label">Total Review</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $stats['average_rating'] ?? 0 ?></div>
                <div class="stat-label">
                    <div class="average-rating">
                        <i class="bi bi-star-fill"></i>
                        Rata-rata Rating
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $stats['cleaner_count'] ?? 0 ?></div>
                <div class="stat-label">Cleaner Direview</div>
            </div>
        </div>

        <!-- Review List -->
        <div class="review-list">
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $index => $review): ?>
                    <div class="review-card" data-review-id="<?= $review['id_rating'] ?>">
                        <div class="review-header">
                            <div class="cleaner-info">
                                <div class="cleaner-avatar">
                                    <?= strtoupper(mb_substr($review['nama_cleaner'] ?? 'C', 0, 1)) ?>
                                </div>
                                <div class="cleaner-info">
                                    <h6><?= esc($review['nama_cleaner']) ?><br><small>Cleaner</small></h6>
                                </div>
                            </div>
                        </div>

                        <div class="rating-display">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?php if ($i <= $review['nilai']): ?>
                                    <i class="bi bi-star-fill"></i>
                                <?php elseif ($i - 0.5 <= $review['nilai']): ?>
                                    <i class="bi bi-star-half"></i>
                                <?php else: ?>
                                    <i class="bi bi-star"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>

                        <div class="review-komentar">
                            <?= nl2br(esc($review['komentar'])) ?>
                        </div>

                        <div class="review-actions">
                            <button class="btn-edit-review" onclick="editReview(<?= $review['id_rating'] ?>, <?= $review['nilai'] ?>, '<?= addslashes($review['komentar']) ?>')">
                                <i class="bi bi-pencil"></i> Edit Review
                            </button>
                            <button class="btn-delete-review" onclick="deleteReview(<?= $review['id_rating'] ?>)">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-star empty-icon"></i>
                    <h5>Belum ada review</h5>
                    <p>Kamu belum memberikan review untuk cleaner manapun. Yuk, beri rating setelah booking selesai!</p>
                    <a href="<?= base_url('bookings') ?>" class="btn-new-booking">
                        <i class="bi bi-calendar3"></i>
                        Lihat Booking Saya
                    </a>
                </div>
            <?php endif; ?>
        </div>

    </main>

    <!-- ═══ FOOTER ════════════════════════════════════ -->
    <footer class="footer">
        <span>© 2026 Cleanify</span>
    </footer>

    <!-- ═══ MODAL EDIT REVIEW ════════════════════════ -->
    <div class="modal fade" id="editReviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square" style="color: var(--blue-500);"></i>
                        Edit Review
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editReviewForm" action="<?= base_url('ratings/update') ?>" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id_rating" id="edit_id_rating">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Rating</label>
                            <div class="rating-stars-edit" id="editRatingStars" style="display: flex; gap: 8px; font-size: 32px; cursor: pointer;">
                                <i class="bi bi-star" data-rating="1"></i>
                                <i class="bi bi-star" data-rating="2"></i>
                                <i class="bi bi-star" data-rating="3"></i>
                                <i class="bi bi-star" data-rating="4"></i>
                                <i class="bi bi-star" data-rating="5"></i>
                            </div>
                            <input type="hidden" name="rating" id="edit_rating_value" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Komentar</label>
                            <textarea name="komentar" id="edit_komentar" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-modal-save">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ═══ MODAL DELETE REVIEW ════════════════════ -->
    <div class="modal fade" id="deleteReviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-trash-fill" style="color: var(--red-500);"></i>
                        Hapus Review
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p style="color: var(--neutral-600); margin-bottom: 0;">
                        Apakah kamu yakin ingin menghapus review ini? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
                <div class="modal-footer d-flex justify-content-end">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                    <a href="#" id="deleteConfirmBtn" class="btn-modal-save" style="background: var(--red-500);">
                        <i class="bi bi-trash"></i> Ya, Hapus
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div id="loader" style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.7); z-index:9999; align-items:center; justify-content:center;">
        <div class="loader"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        /* ── Sidebar toggle ── */
        document.getElementById('menu-btn')?.addEventListener('click', function() {
            document.getElementById('sidebar')?.classList.toggle('open');
        });

        /* ── Edit Review Modal ── */
        const editModal = new bootstrap.Modal(document.getElementById('editReviewModal'));

        // Edit Review Modal - Update via AJAX
        function editReview(idRating, currentRating, komentar) {
            document.getElementById('edit_id_rating').value = idRating;
            document.getElementById('edit_komentar').value = komentar;
            document.getElementById('edit_rating_value').value = currentRating;

            const stars = document.querySelectorAll('#editRatingStars i');
            stars.forEach((star, idx) => {
                if (idx < currentRating) {
                    star.classList.remove('bi-star');
                    star.classList.add('bi-star-fill');
                } else {
                    star.classList.remove('bi-star-fill');
                    star.classList.add('bi-star');
                }
            });

            editModal.show();
        }

        // Submit edit via AJAX
        document.getElementById('editReviewForm')?.addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            const response = await fetch('<?= base_url('ratings/update') ?>', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                location.reload(); // Refresh halaman
            } else {
                alert(result.message);
            }
        });

        // Rating stars handler for edit modal
        document.querySelectorAll('#editRatingStars i').forEach(star => {
            star.addEventListener('click', function() {
                const rating = this.dataset.rating;
                document.getElementById('edit_rating_value').value = rating;

                document.querySelectorAll('#editRatingStars i').forEach((s, idx) => {
                    if (idx < rating) {
                        s.classList.remove('bi-star');
                        s.classList.add('bi-star-fill');
                    } else {
                        s.classList.remove('bi-star-fill');
                        s.classList.add('bi-star');
                    }
                });
            });
        });

        /* ── Delete Review Modal ── */
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteReviewModal'));

        function deleteReview(idRating) {
            document.getElementById('deleteConfirmBtn').href = '<?= base_url('ratings/delete/') ?>' + idRating;
            deleteModal.show();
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