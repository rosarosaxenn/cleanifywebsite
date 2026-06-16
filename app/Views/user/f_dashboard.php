<!doctype html>
<html lang="id">

<head>
    <title>Dashboard</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url('assets/images/logo/logothumb.png') ?>" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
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

        .brand-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--blue-500), #5e9fff);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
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

        .nav-link.active .nav-icon {
            color: #7dbeff;
        }

        .nav-icon {
            font-size: 17px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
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
            object-fit: cover;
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

        /* ─── HEADER ──────────────────────────────── */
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
            position: relative;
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

        /* ─── MAIN CONTENT ────────────────────────── */
        .main {
            margin-left: var(--sidebar-w);
            margin-top: var(--header-h);
            padding: 28px;
            min-height: calc(100vh - var(--header-h));
        }

        /* ─── ALERT ───────────────────────────────── */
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

        /* ─── HERO BANNER ─────────────────────────── */
        .hero {
            position: relative;
            border-radius: var(--radius-xl);
            overflow: hidden;
            padding: 36px 40px;
            margin-bottom: 28px;
            background: var(--blue-900);
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 55% 80% at 5% 50%, rgba(43, 130, 239, 0.35) 0%, transparent 65%),
                radial-gradient(ellipse 40% 60% at 95% 10%, rgba(124, 92, 219, 0.2) 0%, transparent 60%),
                radial-gradient(ellipse 30% 40% at 80% 90%, rgba(14, 169, 122, 0.15) 0%, transparent 60%);
            pointer-events: none;
        }

        .hero-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.04;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .hero-content {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: white;
            line-height: 1.2;
            margin-bottom: 8px;
        }

        .hero-sub {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.6);
            max-width: 380px;
            line-height: 1.6;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-white {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 22px;
            background: white;
            color: var(--blue-700);
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.2s;
            white-space: nowrap;
            border: none;
            cursor: pointer;
        }

        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            color: var(--blue-700);
        }

        .btn-ghost-white {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 22px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--radius-md);
            font-weight: 500;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .btn-ghost-white:hover {
            background: rgba(255, 255, 255, 0.18);
            color: white;
        }

        /* ─── STAT CARDS ──────────────────────────── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
            padding: 22px 20px;
            position: relative;
            overflow: hidden;
            transition: transform 0.25s, box-shadow 0.25s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            transform: translate(20px, -20px);
            opacity: 0.06;
        }

        .stat-card.blue::after {
            background: var(--blue-500);
        }

        .stat-card.teal::after {
            background: var(--teal-500);
        }

        .stat-card.amber::after {
            background: var(--amber-500);
        }

        .stat-card.neutral::after {
            background: var(--neutral-400);
        }

        .stat-card.violet::after {
            background: var(--violet-500);
        }

        .stat-icon-wrap {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 16px;
        }

        .stat-card.blue .stat-icon-wrap {
            background: var(--blue-50);
            color: var(--blue-600);
        }

        .stat-card.teal .stat-icon-wrap {
            background: var(--teal-50);
            color: var(--teal-500);
        }

        .stat-card.amber .stat-icon-wrap {
            background: var(--amber-50);
            color: var(--amber-500);
        }

        .stat-card.violet .stat-icon-wrap {
            background: var(--violet-50);
            color: var(--violet-500);
        }

        .stat-num {
            font-size: 32px;
            font-weight: 600;
            letter-spacing: -1px;
            color: var(--neutral-800);
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 13px;
            color: var(--neutral-400);
            font-weight: 400;
        }

        /* ─── CONTENT GRID ────────────────────────── */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 20px;
            margin-bottom: 28px;
        }

        /* ─── CARD BASE ───────────────────────────── */
        .card {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 22px 16px;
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
            font-size: 17px;
            color: var(--neutral-400);
        }

        .card-body {
            padding: 20px 22px;
        }

        /* ─── QUICK LINKS ─────────────────────────── */
        .quick-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 16px;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-md);
            text-decoration: none;
            color: var(--neutral-800);
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 10px;
        }

        .quick-link:last-child {
            margin-bottom: 0;
        }

        .quick-link:hover {
            border-color: var(--blue-500);
            background: var(--blue-50);
            color: var(--blue-700);
        }

        .quick-link i {
            font-size: 18px;
            color: var(--blue-500);
            width: 22px;
            text-align: center;
        }

        .quick-link:hover i {
            color: var(--blue-600);
        }

        .quick-link-primary {
            background: var(--blue-600);
            border-color: var(--blue-600);
            color: white;
        }

        .quick-link-primary i {
            color: rgba(255, 255, 255, 0.85);
        }

        .quick-link-primary:hover {
            background: var(--blue-700);
            border-color: var(--blue-700);
            color: white;
        }

        .quick-link-primary:hover i {
            color: white;
        }

        /* ─── PROFILE CARD ────────────────────────── */
        .profile-avatar-large {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--blue-500), #5e9fff);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: white;
            margin: 0 auto 12px;
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }

        .profile-name {
            font-size: 15px;
            font-weight: 600;
            text-align: center;
            color: var(--neutral-800);
        }

        .profile-role {
            font-size: 12px;
            text-align: center;
            color: var(--neutral-400);
            margin-bottom: 16px;
        }

        .profile-info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 0;
            border-top: 1px solid var(--neutral-100);
            font-size: 13px;
            color: var(--neutral-600);
        }

        .profile-info-item i {
            font-size: 15px;
            color: var(--neutral-400);
            width: 18px;
            text-align: center;
        }

        /* ─── TABLE ───────────────────────────────── */
        .table-wrap {
            overflow-x: auto;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            padding: 11px 14px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            color: var(--neutral-400);
            background: var(--neutral-50);
            border-bottom: 1px solid var(--neutral-200);
            text-align: left;
            white-space: nowrap;
        }

        .data-table td {
            padding: 13px 14px;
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
        }

        /* ─── BADGE ───────────────────────────────── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
        }

        .badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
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

        .badge-done {
            background: var(--teal-50);
            color: var(--teal-700);
        }

        .badge-done::before {
            background: var(--teal-500);
        }

        .badge-cancelled {
            background: #fef1f1;
            color: #a32d2d;
        }

        .badge-cancelled::before {
            background: #e24b4a;
        }

        /* ─── ACTION LINK ─────────────────────────── */
        .action-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--blue-600);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .action-link:hover {
            background: var(--blue-50);
            color: var(--blue-700);
        }

        /* ─── VIEW ALL LINK ───────────────────────── */
        .view-all {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--blue-600);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .view-all:hover {
            color: var(--blue-700);
        }

        /* ─── EMPTY STATE ─────────────────────────── */
        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: var(--neutral-400);
        }

        .empty-state i {
            font-size: 40px;
            display: block;
            margin-bottom: 12px;
            opacity: 0.5;
        }

        .empty-state p {
            font-size: 14px;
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

        /* ─── CHART AREA ──────────────────────────── */
        #booking-chart {
            min-height: 300px;
        }

        /* ─── SERVICE TAG ─────────────────────────── */
        .service-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13.5px;
            font-weight: 500;
        }

        .service-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--blue-500);
            flex-shrink: 0;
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

        /* ─── RESPONSIVE ──────────────────────────── */
        @media (max-width: 1100px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 900px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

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
                --sidebar-w: 0px;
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

            .hero {
                padding: 24px 22px;
            }

            .hero-title {
                font-size: 22px;
            }
        }

        @media (max-width: 560px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .hero-actions {
                flex-direction: column;
            }

            .btn-white,
            .btn-ghost-white {
                justify-content: center;
            }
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

        .hero {
            animation: fadeUp 0.5s ease both;
            animation-delay: 0.05s;
        }

        .stats-grid {
            animation: fadeUp 0.5s ease both;
            animation-delay: 0.15s;
        }

        .content-grid {
            animation: fadeUp 0.5s ease both;
            animation-delay: 0.25s;
        }

        .recent-card {
            animation: fadeUp 0.5s ease both;
            animation-delay: 0.3s;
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
                <a href="<?= base_url('dashboardpelanggan') ?>" class="nav-link active">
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
                <a href="<?= base_url('ratings') ?>" class="nav-link">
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
                    ?>
                    <?= $initials ?>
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
                Selamat datang kembali, <span><?= session()->get('nama_pelanggan') ?></span>
            </div>
        </div>
        <div class="topbar-right">
            <a href="<?= base_url('bookings') ?>" class="icon-btn" title="Booking Saya">
                <i class="bi bi-calendar3"></i>
            </a>
            <div style="position: relative;">
                <a href="#" class="icon-btn" title="Notifikasi">
                    <i class="bi bi-bell"></i>
                </a>
                <span style="position:absolute; top:4px; right:4px; width:8px; height:8px; background:var(--blue-500); border-radius:50%; border:2px solid var(--neutral-50);"></span>
            </div>
            <a href="<?= base_url('profil') ?>" class="header-profile">
                <img
                    src="<?= base_url('') ?>"
                    alt="<?= session()->get('nama_pelanggan') ?>"
                    class="header-avatar"
                    onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode(session()->get('nama_pelanggan')) ?>&background=1a6ed4&color=fff&size=60'">
                <span class="header-name"><?= session()->get('nama_pelanggan') ?></span>
                <i class="bi bi-chevron-down" style="font-size:11px; color:var(--neutral-400);"></i>
            </a>
        </div>
    </header>

    <!-- ═══ MAIN CONTENT ══════════════════════════════ -->
    <main class="main">

        <!-- Flash Message -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- HERO BANNER -->
        <div class="hero">
            <div class="hero-pattern"></div>
            <div class="hero-content">
                <div>
                    <h1 class="hero-title">Rumah bersih dimulai<br>dari satu booking.</h1>
                    <p class="hero-sub">Layanan cleaning profesional, cepat, dan terpercaya dan siap hadir kapan pun Anda butuhkan.</p>
                </div>
                <div class="hero-actions">
                    <a href="<?= base_url('services') ?>" class="btn-white">
                        <i class="bi bi-calendar-check"></i> Booking Sekarang
                    </a>
                    <a href="<?= base_url('bookings') ?>" class="btn-ghost-white">
                        <i class="bi bi-clock-history"></i> Riwayat
                    </a>
                </div>
            </div>
        </div>

        <!-- STAT CARDS -->
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon-wrap"><i class="bi bi-calendar3"></i></div>
                <div class="stat-num"><?= $totalBookings ?? 0 ?></div>
                <div class="stat-label">Total Booking</div>
            </div>
            <div class="stat-card teal">
                <div class="stat-icon-wrap"><i class="bi bi-check-circle"></i></div>
                <div class="stat-num"><?= $completedBookings ?? 0 ?></div>
                <div class="stat-label">Selesai</div>
            </div>
            <div class="stat-card amber">
                <div class="stat-icon-wrap"><i class="bi bi-hourglass-split"></i></div>
                <div class="stat-num"><?= $pendingBookings ?? 0 ?></div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card neutral">
                <div class="stat-icon-wrap"><i class="bi bi-x-octagon"></i></div>
                <div class="stat-num"><?= $cancelledBookings ?? 0 ?></div>
                <div class="stat-label">Batal</div>
            </div>
            <div class="stat-card violet">
                <div class="stat-icon-wrap"><i class="bi bi-star"></i></div>
                <div class="stat-num"><?= $totalRatings ?? 0 ?></div>
                <div class="stat-label">Review Diberikan</div>
            </div>
            <div class="stat-card amber">
                <div class="stat-icon-wrap"><i class="bi bi-star-fill"></i></div>
                <div class="stat-num"><?= $user['poin'] ?? 0 ?></div>
                <div class="stat-label">Poin Saya</div>
            </div>
        </div>

        <!-- CONTENT GRID: Chart + Sidebar -->
        <div class="content-grid">

            <!-- Chart -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="bi bi-bar-chart"></i>
                        Statistik Booking per Bulan
                    </div>
                </div>
                <div class="card-body">
                    <div id="booking-chart"></div>
                </div>
            </div>

            <!-- Right Column -->
            <div style="display: flex; flex-direction: column; gap: 20px;">

                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <i class="bi bi-lightning-charge"></i>
                            Akses Cepat
                        </div>
                    </div>
                    <div class="card-body">
                        <a href="<?= base_url('services') ?>" class="quick-link quick-link-primary">
                            <i class="bi bi-plus-circle-fill"></i>
                            Booking Baru
                        </a>
                        <a href="<?= base_url('bookings') ?>" class="quick-link">
                            <i class="bi bi-clock-history"></i>
                            Riwayat Booking
                        </a>
                        <a href="<?= base_url('ratings') ?>" class="quick-link">
                            <i class="bi bi-star"></i>
                            Review Saya
                        </a>
                        <a href="<?= base_url('profil') ?>" class="quick-link">
                            <i class="bi bi-person-circle"></i>
                            Edit Profil
                        </a>
                    </div>
                </div>

                <!-- Profile Info -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <i class="bi bi-person"></i>
                            Info Akun
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="profile-avatar-large">
                            <?= $initials ?>
                        </div>
                        <div class="profile-name"><?= session()->get('nama_pelanggan') ?></div>
                        <div class="profile-role">Pelanggan Cleanify</div>

                        <div class="profile-info-item">
                            <i class="bi bi-envelope"></i>
                            <?= session()->get('email') ?>
                        </div>
                        <div class="profile-info-item">
                            <i class="bi bi-telephone"></i>
                            <?= $user['no_hp'] ?? '-' ?>
                        </div>
                        <div class="profile-info-item">
                            <i class="bi bi-calendar3"></i>
                            Bergabung: <?= date('d M Y') ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- RECENT BOOKINGS TABLE -->
        <div class="card recent-card">
            <div class="card-header">
                <div class="card-title">
                    <i class="bi bi-clock-history"></i>
                    Booking Terbaru
                </div>
                <?php if (!empty($recentBookings)): ?>
                    <a href="<?= base_url('bookings') ?>" class="view-all">
                        Lihat semua <i class="bi bi-arrow-right"></i>
                    </a>
                <?php endif; ?>
            </div>

            <?php if (!empty($recentBookings)): ?>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>LAYANAN</th>
                                <th>CLEANER</th>
                                <th>TANGGAL</th>
                                <th>JAM</th>
                                <th>STATUS</th>
                                <th>TOTAL</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentBookings as $booking): ?>
                                <?php
                                $st = $booking['status'];
                                $badgeClass = 'badge-pending';
                                $statusText = 'Menunggu';
                                if ($st === 'confirmed') {
                                    $badgeClass = 'badge-confirmed';
                                    $statusText = 'Dikonfirmasi';
                                }
                                if ($st === 'selesai') {
                                    $badgeClass = 'badge-done';
                                    $statusText = 'Selesai';
                                }
                                if ($st === 'dibatalkan') {
                                    $badgeClass = 'badge-cancelled';
                                    $statusText = 'Dibatalkan';
                                }
                                ?>
                                <tr>
                                    <td>
                                        <span class="service-tag">
                                            <span class="service-dot"></span>
                                            <?= esc($booking['nama_layanan']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="service-tag">
                                            <span class="service-dot"></span>
                                            <?= esc($booking['nama_cleaner'] ?? 'Belum ditentukan') ?>
                                        </span>
                                    </td>
                                    <td class="muted"><?= date('d M Y', strtotime($booking['tanggal_booking'])) ?></td>
                                    <td class="muted"><?= $booking['jadwal_layanan'] ?></td>
                                    <td><span class="badge <?= $badgeClass ?>"><?= $statusText ?></span></td>
                                    <td style="font-weight:600;">Rp <?= number_format($booking['total_harga'] ?? 0, 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-calendar-x"></i>
                    <p>Belum ada booking.<br>Yuk pesan layanan pertama Anda!</p>
                    <a href="<?= base_url('services') ?>" class="btn-white" style="background:var(--blue-600); color:white; margin-top:16px; display:inline-flex;">
                        <i class="bi bi-plus-circle"></i> Booking Sekarang
                    </a>
                </div>
            <?php endif; ?>
        </div>

    </main>

    <!-- ═══ FOOTER ════════════════════════════════════ -->
    <footer class="footer">
        <span>© 2026 Cleanify</span>
    </footer>

    <div id="loader" style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.7); z-index:9999; align-items:center; justify-content:center;">
        <div class="loader"></div>
    </div>

    <!-- ═══ SCRIPTS ═══════════════════════════════════ -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Mobile sidebar toggle
        document.getElementById('menu-btn')?.addEventListener('click', function() {
            document.getElementById('sidebar')?.classList.toggle('open');
        });

        // ApexCharts
        var bookingData = <?= json_encode($booking_per_bulan ?? []) ?>;
        var bulanLabels = bookingData.map(function(item) {
            return item.bulan;
        });
        var bookingCounts = bookingData.map(function(item) {
            return parseInt(item.jumlah);
        });

        if (typeof ApexCharts !== 'undefined' && document.querySelector('#booking-chart')) {
            var chartOptions = {
                series: [{
                    name: 'Jumlah Booking',
                    data: bookingCounts.length ? bookingCounts : [0, 0, 0, 0, 0, 0]
                }],
                chart: {
                    type: 'bar',
                    height: 600,
                    width: 200,
                    toolbar: {
                        show: false
                    },
                    zoom: {
                        enabled: false
                    },
                    fontFamily: "'DM Sans', sans-serif",
                    sparkline: {
                        enabled: false
                    }
                },

                fill: {
                    type: 'full',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.18,
                        opacityTo: 0.01,
                        stops: [0, 100],
                        colorStops: [{
                            offset: 0,
                            color: '#1a5398',
                            opacity: 0.18
                        }]
                    }
                },
                markers: {
                    size: 4,
                    colors: ['#2b82ef'],
                    strokeColors: '#fff',
                    strokeWidth: 2,
                    hover: {
                        size: 6
                    }
                },
                xaxis: {
                    categories: bulanLabels.length ? bulanLabels : ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                    labels: {
                        style: {
                            fontSize: '12px',
                            colors: '#9aa0ad',
                            fontFamily: "'DM Sans', sans-serif"
                        }
                    },
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            fontSize: '12px',
                            colors: '#9aa0ad',
                            fontFamily: "'DM Sans', sans-serif"
                        },
                        formatter: function(val) {
                            return Math.round(val);
                        }
                    },
                    min: 0
                },
                grid: {
                    borderColor: '#eef0f4',
                    strokeDashArray: 4,
                    xaxis: {
                        lines: {
                            show: false
                        }
                    }
                },
                tooltip: {
                    theme: 'light',
                    style: {
                        fontSize: '13px',
                        fontFamily: "'DM Sans', sans-serif"
                    },
                    y: {
                        title: {
                            formatter: function() {
                                return 'Booking: ';
                            }
                        }
                    }
                },
                dataLabels: {
                    enabled: false
                }
            };

            try {
                var chart = new ApexCharts(document.querySelector('#booking-chart'), chartOptions);
                chart.render();
            } catch (e) {
                console.warn('Chart error:', e);
            }
            document.querySelectorAll('a[href]').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    // Abaikan anchor link dan javascript:void
                    if (!href || href.startsWith('#') || href.startsWith('javascript')) return;
                    document.getElementById('loader').style.display = 'flex';
                });
            });
        }
    </script>
</body>

</html>