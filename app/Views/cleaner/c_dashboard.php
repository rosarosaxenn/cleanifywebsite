<!doctype html>
<html lang="id">

<head>
    <title>Dashboard Cleaner</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url('assets/images/logothumb.png') ?>" type="image/x-icon">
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
            --emerald-50: #ecfdf5;
            --emerald-100: #d1fae5;
            --emerald-400: #34d399;
            --emerald-500: #10b981;
            --emerald-600: #059669;
            --emerald-700: #047857;
            --emerald-900: #064e3b;
            --blue-50: #e8f4ff;
            --blue-500: #2b82ef;
            --blue-600: #1a6ed4;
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

        .brand-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--emerald-500), #34d399);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            color: white;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: white;
            letter-spacing: -0.3px;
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

        .topbar-greeting {
            font-size: 15px;
            font-weight: 500;
            color: var(--neutral-800);
        }

        .topbar-greeting span {
            color: var(--emerald-600);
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
            transition: all .2s;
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

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s;
            border: none;
        }

        .status-pill.available {
            background: var(--emerald-50);
            color: var(--emerald-700);
            border: 1px solid rgba(16, 185, 129, .25);
        }

        .status-pill.busy {
            background: var(--amber-50);
            color: var(--amber-700);
            border: 1px solid rgba(245, 156, 10, .25);
        }

        .status-pill::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        /* MAIN */
        .main {
            margin-left: var(--sidebar-w);
            margin-top: var(--header-h);
            padding: 28px;
            min-height: calc(100vh - var(--header-h));
        }

        /* HERO */
        .hero {
            position: relative;
            border-radius: var(--radius-xl);
            overflow: hidden;
            padding: 36px 40px;
            margin-bottom: 28px;
            background: var(--emerald-900);
            animation: fadeUp .5s ease both .05s;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 55% 80% at 5% 50%, rgba(16, 185, 129, .35) 0%, transparent 65%), radial-gradient(ellipse 40% 60% at 95% 10%, rgba(52, 211, 153, .15) 0%, transparent 60%), radial-gradient(ellipse 30% 40% at 80% 90%, rgba(124, 92, 219, .12) 0%, transparent 60%);
            pointer-events: none;
        }

        .hero-pattern {
            position: absolute;
            inset: 0;
            opacity: .04;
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
            font-size: 26px;
            color: white;
            line-height: 1.2;
            margin-bottom: 8px;
        }

        .hero-sub {
            font-size: 14px;
            color: rgba(255, 255, 255, .6);
            max-width: 380px;
            line-height: 1.6;
        }

        .hero-stats {
            display: flex;
            gap: 28px;
            flex-wrap: wrap;
        }

        .hero-stat {
            text-align: center;
        }

        .hero-stat-num {
            font-size: 30px;
            font-weight: 600;
            color: white;
            line-height: 1;
            font-family: 'Playfair Display', serif;
        }

        .hero-stat-label {
            font-size: 11px;
            color: rgba(255, 255, 255, .5);
            letter-spacing: .5px;
            margin-top: 2px;
        }

        .hero-divider {
            width: 1px;
            background: rgba(255, 255, 255, .15);
            align-self: stretch;
        }

        /* STAT CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
            animation: fadeUp .5s ease both .15s;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
            padding: 22px 20px;
            position: relative;
            overflow: hidden;
            transition: transform .25s, box-shadow .25s;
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
            opacity: .06;
        }

        .stat-card.emerald::after {
            background: var(--emerald-500);
        }

        .stat-card.blue::after {
            background: var(--blue-500);
        }

        .stat-card.amber::after {
            background: var(--amber-500);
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

        .stat-card.emerald .stat-icon-wrap {
            background: var(--emerald-50);
            color: var(--emerald-600);
        }

        .stat-card.blue .stat-icon-wrap {
            background: var(--blue-50);
            color: var(--blue-600);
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
        }

        .stat-sub {
            font-size: 11px;
            margin-top: 6px;
            color: var(--emerald-600);
            font-weight: 500;
        }

        /* CONTENT GRID */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 20px;
            margin-bottom: 28px;
            animation: fadeUp .5s ease both .25s;
        }

        /* CARD */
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

        /* TASK TIMELINE */
        .task-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 16px 0;
            border-bottom: 1px solid var(--neutral-100);
        }

        .task-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .task-item:first-child {
            padding-top: 0;
        }

        .task-time-col {
            flex-shrink: 0;
            text-align: center;
            min-width: 52px;
        }

        .task-time {
            font-size: 13px;
            font-weight: 600;
            color: var(--neutral-800);
        }

        .task-ampm {
            font-size: 10px;
            color: var(--neutral-400);
            letter-spacing: .5px;
        }

        .task-connector {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            flex-shrink: 0;
            padding-top: 4px;
        }

        .task-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            border: 2px solid white;
            flex-shrink: 0;
        }

        .task-line {
            width: 2px;
            flex: 1;
            min-height: 28px;
            border-radius: 2px;
        }

        .task-dot.emerald {
            background: var(--emerald-500);
            box-shadow: 0 0 0 3px var(--emerald-100);
        }

        .task-line.emerald {
            background: var(--emerald-100);
        }

        .task-dot.amber {
            background: var(--amber-500);
            box-shadow: 0 0 0 3px var(--amber-50);
        }

        .task-line.amber {
            background: var(--amber-50);
        }

        .task-dot.blue {
            background: var(--blue-500);
            box-shadow: 0 0 0 3px var(--blue-50);
        }

        .task-line.blue {
            background: var(--blue-50);
        }

        .task-body {
            flex: 1;
            min-width: 0;
        }

        .task-service {
            font-size: 14px;
            font-weight: 600;
            color: var(--neutral-800);
            margin-bottom: 3px;
        }

        .task-customer {
            font-size: 13px;
            color: var(--neutral-600);
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .task-customer i {
            font-size: 12px;
            color: var(--neutral-400);
        }

        .task-address {
            font-size: 12px;
            color: var(--neutral-400);
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 8px;
        }

        .task-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .task-price {
            font-size: 13px;
            font-weight: 600;
            color: var(--neutral-800);
            margin-left: auto;
        }

        .task-actions {
            flex-shrink: 0;
            display: flex;
            gap: 6px;
            padding-top: 4px;
        }

        /* BADGE */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11.5px;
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

        /* BUTTONS */
        .btn-sm {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 12px;
            border-radius: var(--radius-sm);
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all .2s;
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

        /* INFO ITEMS */
        .info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 0;
            border-top: 1px solid var(--neutral-100);
            font-size: 13px;
            color: var(--neutral-600);
        }

        .info-item i {
            font-size: 15px;
            color: var(--neutral-400);
            width: 18px;
            text-align: center;
        }

        .info-item:first-child {
            border-top: none;
        }

        /* SCHEDULE */
        .schedule-day {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 12px;
            border-radius: var(--radius-sm);
            margin-bottom: 6px;
            font-size: 13px;
            cursor: pointer;
            transition: all .2s;
        }

        .schedule-day:last-child {
            margin-bottom: 0;
        }

        .schedule-day:hover {
            background: var(--neutral-50);
        }

        .schedule-day.today {
            background: var(--emerald-50);
        }

        .schedule-day .day-name {
            font-weight: 500;
            color: var(--neutral-700);
        }

        .schedule-day.today .day-name {
            color: var(--emerald-700);
        }

        .schedule-day .day-count {
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 10px;
        }

        .schedule-day.today .day-count {
            background: var(--emerald-500);
            color: white;
        }

        .schedule-day:not(.today) .day-count {
            background: var(--neutral-100);
            color: var(--neutral-600);
        }

        /* TABLE */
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
            letter-spacing: .5px;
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
            background: var(--emerald-500);
            flex-shrink: 0;
        }

        /* MISC */
        .view-all {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--emerald-600);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .view-all:hover {
            color: var(--emerald-700);
        }

        .stars {
            display: inline-flex;
            gap: 1px;
        }

        .stars i {
            font-size: 12px;
            color: var(--amber-500);
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: var(--neutral-400);
        }

        .empty-state i {
            font-size: 40px;
            display: block;
            margin-bottom: 12px;
            opacity: .5;
        }

        /* QUICK LINK */
        .quick-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-md);
            text-decoration: none;
            color: var(--neutral-800);
            font-size: 14px;
            font-weight: 500;
            transition: all .2s;
            margin-bottom: 8px;
        }

        .quick-link:last-child {
            margin-bottom: 0;
        }

        .quick-link:hover {
            border-color: var(--emerald-500);
            background: var(--emerald-50);
            color: var(--emerald-700);
        }

        .quick-link i {
            font-size: 17px;
            color: var(--emerald-500);
            width: 20px;
            text-align: center;
        }

        .quick-link.primary-link {
            background: var(--emerald-600);
            border-color: var(--emerald-600);
            color: white;
        }

        .quick-link.primary-link i {
            color: rgba(255, 255, 255, .85);
        }

        .quick-link.primary-link:hover {
            background: var(--emerald-700);
            border-color: var(--emerald-700);
            color: white;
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

            .hero {
                padding: 24px 22px;
            }

            .hero-title {
                font-size: 20px;
            }

            .hero-stats {
                gap: 18px;
            }
        }

        @media (max-width: 560px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .task-actions {
                flex-direction: column;
            }
        }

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

        .recent-card {
            animation: fadeUp .5s ease both .30s;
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
    // ── Ambil data dari session ──
    $namaCleaner  = session()->get('nama_cleaner') ?? 'Cleaner';
    $initials     = strtoupper(mb_substr($namaCleaner, 0, 1));
    $cleanerId    = session()->get('id_cleaner');

    // ── Helper badge status ──
    function badgeStatus($status)
    {
        $map = [
            'pending'     => ['class' => 'badge-pending',    'label' => 'Menunggu'],
            'confirmed'   => ['class' => 'badge-confirmed',  'label' => 'Dikonfirmasi'],
            'diproses'    => ['class' => 'badge-diproses',   'label' => 'Diproses'],
            'selesai'     => ['class' => 'badge-selesai',    'label' => 'Selesai'],
            'batal'       => ['class' => 'badge-dibatalkan', 'label' => 'Dibatalkan'],
            'dibatalkan'  => ['class' => 'badge-dibatalkan', 'label' => 'Dibatalkan'],
        ];
        $s = strtolower($status);
        return $map[$s] ?? ['class' => 'badge-pending', 'label' => ucfirst($status)];
    }

    // ── Helper warna dot timeline berdasarkan index ──
    $dotColors = ['emerald', 'amber', 'blue', 'violet'];

    // ── Tanggal hari ini Indonesia ──
    $hariId = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
    $bulanId = ['January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret', 'April' => 'April', 'May' => 'Mei', 'June' => 'Juni', 'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September', 'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'];
    $hariEn  = date('l');
    $bulanEn = date('F');
    $tanggalHariIni = ($hariId[$hariEn] ?? $hariEn) . ', ' . date('d') . ' ' . ($bulanId[$bulanEn] ?? $bulanEn) . ' ' . date('Y');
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
            <div class="nav-item">
                <a href="<?= base_url('dashboardcleaner') ?>" class="nav-link active">
                    <i class="bi bi-grid-1x2-fill nav-icon"></i> Dashboard
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('cleaner/tugas') ?>" class="nav-link">
                    <i class="bi bi-clipboard-check nav-icon"></i> Tugas Saya
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('cleaner/jadwal') ?>" class="nav-link">
                    <i class="bi bi-calendar3 nav-icon"></i> Jadwal
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('cleaner/riwayat') ?>" class="nav-link">
                    <i class="bi bi-clock-history nav-icon"></i> Riwayat Tugas
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('cleaner/rating') ?>" class="nav-link">
                    <i class="bi bi-star-half nav-icon"></i> Rating Saya
                </a>
            </div>

            <div class="nav-section-label">AKUN</div>
            <div class="nav-item">
                <a href="<?= base_url('cleaner/profil') ?>" class="nav-link">
                    <i class="bi bi-person nav-icon"></i> Profil Saya
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('logout') ?>" class="nav-link">
                    <i class="bi bi-box-arrow-left nav-icon"></i> Logout
                </a>
            </div>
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
            <div class="topbar-greeting">
                Selamat datang, <span><?= esc($namaCleaner) ?></span>
            </div>
        </div>
        <div class="topbar-right">
            <button class="status-pill available" id="status-toggle">Tersedia</button>
            <a href="#" class="icon-btn" title="Notifikasi">
                <i class="bi bi-bell"></i>
            </a>
            <a href="<?= base_url('cleaner/profil') ?>" class="header-profile">
                <div class="header-avatar"><?= $initials ?></div>
                <span class="header-name"><?= esc($namaCleaner) ?></span>
                <i class="bi bi-chevron-down" style="font-size:11px;color:var(--neutral-400);"></i>
            </a>
        </div>
    </header>

    <!-- MAIN -->
    <main class="main">

        <!-- Flash Message -->
        <?php if (session()->getFlashdata('success')): ?>
            <div style="background:var(--emerald-50);border:1px solid rgba(16,185,129,.2);border-left:3px solid var(--emerald-500);border-radius:var(--radius-md);padding:12px 18px;color:var(--emerald-700);font-size:14px;margin-bottom:24px;display:flex;align-items:center;gap:10px;">
                <i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- HERO -->
        <div class="hero">
            <div class="hero-pattern"></div>
            <div class="hero-content">
                <div>
                    <h1 class="hero-title">Selamat bekerja, <?= esc($namaCleaner) ?></h1>
                    <p class="hero-sub">
                        Anda memiliki <strong style="color:#6ee7b7;"><?= count($tugasHariIni ?? []) ?> tugas aktif</strong> hari ini.
                        Pastikan semua selesai tepat waktu dan memuaskan pelanggan.
                    </p>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="hero-stat-num"><?= count($tugasHariIni ?? []) ?></div>
                        <div class="hero-stat-label">TUGAS HARI INI</div>
                    </div>
                    <div class="hero-divider"></div>
                    <div class="hero-stat">
                        <div class="hero-stat-num"><?= number_format($rataRating ?? 0, 1) ?></div>
                        <div class="hero-stat-label">RATING RATA-RATA</div>
                    </div>
                    <div class="hero-divider"></div>
                    <div class="hero-stat">
                        <div class="hero-stat-num"><?= $totalSelesai ?? 0 ?></div>
                        <div class="hero-stat-label">TOTAL SELESAI</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- STAT CARDS -->
        <div class="stats-grid">
            <div class="stat-card emerald">
                <div class="stat-icon-wrap"><i class="bi bi-clipboard-check"></i></div>
                <div class="stat-num"><?= $totalSelesai ?? 0 ?></div>
                <div class="stat-label">Total Tugas Selesai</div>
            </div>
            <div class="stat-card amber">
                <div class="stat-icon-wrap"><i class="bi bi-hourglass-split"></i></div>
                <div class="stat-num"><?= count($tugasHariIni ?? []) ?></div>
                <div class="stat-label">Tugas Aktif Hari Ini</div>
            </div>
            <div class="stat-card blue">
                <div class="stat-icon-wrap"><i class="bi bi-calendar-week"></i></div>
                <div class="stat-num"><?= $totalBulanIni ?? 0 ?></div>
                <div class="stat-label">Jadwal Bulan Ini</div>
            </div>
            <div class="stat-card violet">
                <div class="stat-icon-wrap"><i class="bi bi-star-fill"></i></div>
                <div class="stat-num"><?= number_format($rataRating ?? 0, 1) ?></div>
                <div class="stat-label">Rating Rata-rata</div>
                <?php if (!empty($totalRating)): ?>
                    <div class="stat-sub"><i class="bi bi-chat-dots"></i> <?= $totalRating ?> ulasan</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- CONTENT GRID -->
        <div class="content-grid">

            <!-- TIMELINE TUGAS HARI INI -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="bi bi-list-task"></i>
                        Tugas Hari Ini —
                        <span style="color:var(--neutral-400);font-weight:400;font-size:13px;"><?= $tanggalHariIni ?></span>
                    </div>
                    <a href="<?= base_url('cleaner/tugas') ?>" class="view-all">Lihat semua <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="card-body">

                    <?php if (!empty($tugasHariIni)): ?>
                        <?php foreach ($tugasHariIni as $i => $tugas):
                            $color  = $dotColors[$i % count($dotColors)];
                            $badge  = badgeStatus($tugas['status']);
                            $jam    = date('H:i', strtotime($tugas['jadwal_layanan']));
                            $hour   = (int)date('H', strtotime($tugas['jadwal_layanan']));
                            $ampm   = $hour < 12 ? 'PAGI' : ($hour < 15 ? 'SIANG' : ($hour < 18 ? 'SORE' : 'MALAM'));
                            $isLast = $i === count($tugasHariIni) - 1;
                        ?>
                            <div class="task-item">
                                <div class="task-time-col">
                                    <div class="task-time"><?= $jam ?></div>
                                    <div class="task-ampm"><?= $ampm ?></div>
                                </div>
                                <div class="task-connector">
                                    <div class="task-dot <?= $color ?>"></div>
                                    <?php if (!$isLast): ?>
                                        <div class="task-line <?= $color ?>"></div>
                                    <?php endif; ?>
                                </div>
                                <div class="task-body">
                                    <div class="task-service"><?= esc($tugas['nama_layanan'] ?? '-') ?></div>
                                    <div class="task-customer">
                                        <i class="bi bi-person-fill"></i>
                                        <?= esc($tugas['nama_pelanggan'] ?? '-') ?>
                                    </div>
                                    <div class="task-address">
                                        <i class="bi bi-geo-alt"></i>
                                        <?= esc($tugas['alamat'] ?? '-') ?>
                                    </div>
                                    <div class="task-meta">
                                        <span class="badge <?= $badge['class'] ?>"><?= $badge['label'] ?></span>
                                        <?php if (!empty($tugas['durasi_jam'])): ?>
                                            <span style="font-size:12px;color:var(--neutral-400);">
                                                <i class="bi bi-clock"></i> <?= $tugas['durasi_jam'] ?> jam
                                            </span>
                                        <?php endif; ?>
                                        <span class="task-price">
                                            Rp <?= number_format($tugas['total_harga'] ?? $tugas['total'] ?? 0, 0, ',', '.') ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="task-actions">
                                    <?php if (in_array($tugas['status'], ['confirmed', 'pending'])): ?>
                                        <a href="<?= base_url('cleaner/mulai/' . $tugas['id_booking']) ?>" class="btn-sm btn-emerald">
                                            <i class="bi bi-check2-circle"></i> Mulai
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <div class="empty-state">
                            <i class="bi bi-calendar-check"></i>
                            <p>Tidak ada tugas hari ini</p>
                        </div>
                    <?php endif; ?>

                </div>
            </div>

            <!-- RIGHT COLUMN -->
            <div style="display:flex;flex-direction:column;gap:20px;">

                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title"><i class="bi bi-lightning-charge"></i> Akses Cepat</div>
                    </div>
                    <div class="card-body">
                        <a href="<?= base_url('cleaner/tugas') ?>" class="quick-link primary-link">
                            <i class="bi bi-clipboard-check-fill"></i> Lihat Semua Tugas
                        </a>
                        <a href="<?= base_url('cleaner/jadwal') ?>" class="quick-link">
                            <i class="bi bi-calendar3"></i> Jadwal Minggu Ini
                        </a>
                        <a href="<?= base_url('cleaner/rating') ?>" class="quick-link">
                            <i class="bi bi-star"></i> Rating Saya
                        </a>
                        <a href="<?= base_url('cleaner/profil') ?>" class="quick-link">
                            <i class="bi bi-person-circle"></i> Edit Profil
                        </a>
                    </div>
                </div>

                <!-- Jadwal Minggu Ini -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title"><i class="bi bi-calendar-week"></i> Jadwal Minggu Ini</div>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($jadwalMingguIni)): ?>
                            <?php foreach ($jadwalMingguIni as $jadwal):
                                $isToday = ($jadwal['tanggal'] === date('Y-m-d'));
                                $tgl     = strtotime($jadwal['tanggal']);
                                $hariNm  = $hariId[date('l', $tgl)] ?? date('l', $tgl);
                                $bulanNm = $bulanId[date('F', $tgl)] ?? date('F', $tgl);
                                $label   = $hariNm . ', ' . date('d', $tgl) . ' ' . $bulanNm;
                            ?>
                                <div class="schedule-day <?= $isToday ? 'today' : '' ?>">
                                    <span class="day-name"><?= $label ?></span>
                                    <span class="day-count"><?= $jadwal['jumlah'] ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="font-size:13px;color:var(--neutral-400);text-align:center;padding:12px 0;">
                                Belum ada jadwal minggu ini.
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Info Akun -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title"><i class="bi bi-person"></i> Info Akun</div>
                    </div>
                    <div class="card-body">
                        <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,var(--emerald-500),#34d399);display:flex;align-items:center;justify-content:center;font-size:24px;color:white;margin:0 auto 12px;font-family:'Playfair Display',serif;font-weight:700;">
                            <?= $initials ?>
                        </div>
                        <div style="font-size:15px;font-weight:600;text-align:center;color:var(--neutral-800);"><?= esc($namaCleaner) ?></div>
                        <div style="font-size:12px;text-align:center;color:var(--neutral-400);margin-bottom:6px;">Cleaner Profesional</div>

                        <?php if (!empty($rataRating)): ?>
                            <div style="text-align:center;margin-bottom:14px;">
                                <div class="stars">
                                    <?php
                                    $r = round($rataRating * 2) / 2;
                                    for ($s = 1; $s <= 5; $s++):
                                        if ($r >= $s) echo '<i class="bi bi-star-fill"></i>';
                                        elseif ($r >= $s - 0.5) echo '<i class="bi bi-star-half"></i>';
                                        else echo '<i class="bi bi-star"></i>';
                                    endfor;
                                    ?>
                                </div>
                                <span style="font-size:12px;color:var(--neutral-400);margin-left:4px;">
                                    <?= number_format($rataRating, 1) ?> (<?= $totalRating ?? 0 ?> ulasan)
                                </span>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($cleaner)): ?>
                            <div class="info-item"><i class="bi bi-telephone"></i> <?= esc($cleaner['no_hp'] ?? '-') ?></div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>

        <!-- RIWAYAT TUGAS TERBARU -->
        <div class="card recent-card">
            <div class="card-header">
                <div class="card-title"><i class="bi bi-clock-history"></i> Riwayat Tugas Terbaru</div>
                <a href="<?= base_url('cleaner/riwayat') ?>" class="view-all">Lihat semua <i class="bi bi-arrow-right"></i></a>
            </div>

            <?php if (!empty($riwayatTugas)): ?>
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
                            <?php foreach ($riwayatTugas as $riwayat):
                                $badge = badgeStatus($riwayat['status']);
                                $nilai = $riwayat['nilai'] ?? null;
                            ?>
                                <tr>
                                    <td>
                                        <span class="service-tag">
                                            <span class="service-dot"></span>
                                            <?= esc($riwayat['nama_layanan'] ?? '-') ?>
                                        </span>
                                    </td>
                                    <td><?= esc($riwayat['nama_pelanggan'] ?? '-') ?></td>
                                    <td class="muted"><?= date('d M Y', strtotime($riwayat['jadwal_layanan'])) ?></td>
                                    <td class="muted"><?= date('H:i', strtotime($riwayat['jadwal_layanan'])) ?></td>
                                    <td><span class="badge <?= $badge['class'] ?>"><?= $badge['label'] ?></span></td>
                                    <td style="font-weight:600;">
                                        <?php if ($riwayat['status'] === 'selesai'): ?>
                                            Rp <?= number_format($riwayat['total_harga'] ?? $riwayat['total'] ?? 0, 0, ',', '.') ?>
                                        <?php else: ?>
                                            <span style="color:var(--neutral-400);">—</span>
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

        <!-- CHART PERFORMA BULANAN -->
        <div class="card" style="margin-top:20px;">
            <div class="card-header">
                <div class="card-title"><i class="bi bi-bar-chart"></i> Performa Bulanan</div>
            </div>
            <div class="card-body">
                <div id="cleaner-chart"></div>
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

        // Status toggle
        const statusBtn = document.getElementById('status-toggle');
        let isAvailable = true;
        statusBtn?.addEventListener('click', function() {
            isAvailable = !isAvailable;
            statusBtn.textContent = isAvailable ? 'Tersedia' : 'Sibuk';
            statusBtn.className = 'status-pill ' + (isAvailable ? 'available' : 'busy');
        });

        // Chart dari data controller
        var performaData = <?= json_encode($performaBulanan ?? []) ?>;
        var bulanLabels = performaData.map(d => d.bulan);
        var selesaiData = performaData.map(d => parseInt(d.selesai || 0));
        var batalData = performaData.map(d => parseInt(d.batal || 0));

        if (typeof ApexCharts !== 'undefined' && document.querySelector('#cleaner-chart')) {
            var options = {
                series: [{
                        name: 'Tugas Selesai',
                        data: selesaiData.length ? selesaiData : [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
                    },
                    {
                        name: 'Tugas Dibatalkan',
                        data: batalData.length ? batalData : [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
                    }
                ],
                chart: {
                    type: 'bar',
                    height: 280,
                    toolbar: {
                        show: false
                    },
                    fontFamily: "'DM Sans', sans-serif"
                },
                colors: ['#10b981', '#f43f5e'],
                plotOptions: {
                    bar: {
                        borderRadius: 6,
                        columnWidth: '55%'
                    }
                },
                xaxis: {
                    categories: bulanLabels.length ? bulanLabels : ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    labels: {
                        style: {
                            fontSize: '12px',
                            colors: '#9aa0ad'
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
                            colors: '#9aa0ad'
                        },
                        formatter: v => Math.round(v)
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
                dataLabels: {
                    enabled: false
                },
                legend: {
                    position: 'top',
                    fontSize: '13px',
                    fontFamily: "'DM Sans', sans-serif"
                },
                tooltip: {
                    theme: 'light',
                    style: {
                        fontSize: '13px',
                        fontFamily: "'DM Sans', sans-serif"
                    }
                }
            };
            new ApexCharts(document.querySelector('#cleaner-chart'), options).render();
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