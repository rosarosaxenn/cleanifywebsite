<!doctype html>
<html lang="id">

<head>
    <title>Jadwal Cleaner</title>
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

        /* ALERT */
        .alert-success {
            background: var(--emerald-50);
            border: 1px solid rgba(16, 185, 129, .2);
            border-left: 3px solid var(--emerald-500);
            border-radius: var(--radius-md);
            padding: 12px 18px;
            color: var(--emerald-700);
            font-size: 14px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-error {
            background: var(--rose-50);
            border: 1px solid rgba(244, 63, 94, .2);
            border-left: 3px solid var(--rose-500);
            border-radius: var(--radius-md);
            padding: 12px 18px;
            color: var(--rose-700);
            font-size: 14px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ── KALENDER HEADER ── */
        .cal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            animation: fadeUp .4s ease both;
            flex-wrap: wrap;
            gap: 12px;
        }

        .cal-nav {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cal-nav-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: var(--radius-sm);
            background: white;
            border: 1px solid var(--neutral-200);
            color: var(--neutral-600);
            cursor: pointer;
            font-size: 15px;
            text-decoration: none;
            transition: all .2s;
        }

        .cal-nav-btn:hover {
            border-color: var(--emerald-500);
            color: var(--emerald-600);
        }

        .cal-month-label {
            font-size: 16px;
            font-weight: 600;
            color: var(--neutral-800);
            min-width: 180px;
            text-align: center;
        }

        .today-btn {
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

        .today-btn:hover {
            border-color: var(--emerald-500);
            color: var(--emerald-600);
        }

        /* ── KALENDER GRID ── */
        .cal-wrap {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
            overflow: hidden;
            margin-bottom: 28px;
            animation: fadeUp .4s ease both .1s;
        }

        .cal-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            background: var(--neutral-50);
            border-bottom: 1px solid var(--neutral-200);
        }

        .cal-wd {
            text-align: center;
            padding: 10px 4px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            color: var(--neutral-400);
        }

        .cal-wd:first-child {
            color: var(--rose-500);
        }

        .cal-wd:last-child {
            color: var(--blue-500);
        }

        .cal-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
        }

        .cal-cell {
            min-height: 90px;
            padding: 8px 6px 6px;
            border-right: 1px solid var(--neutral-100);
            border-bottom: 1px solid var(--neutral-100);
            position: relative;
            transition: background .15s;
        }

        .cal-cell:nth-child(7n) {
            border-right: none;
        }

        .cal-cell.other-month .cal-day-num {
            opacity: .3;
        }

        .cal-cell.other-month {
            background: var(--neutral-50);
        }

        .cal-cell.is-today {
            background: var(--emerald-50);
        }

        .cal-day-num {
            font-size: 13px;
            font-weight: 500;
            color: var(--neutral-600);
            width: 26px;
            height: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-bottom: 4px;
        }

        .cal-cell.is-today .cal-day-num {
            background: var(--emerald-500);
            color: white;
            font-weight: 600;
        }

        .cal-cell.sunday .cal-day-num {
            color: var(--rose-500);
        }

        .cal-cell.saturday .cal-day-num {
            color: var(--blue-500);
        }

        .cal-cell.is-today.sunday .cal-day-num,
        .cal-cell.is-today.saturday .cal-day-num {
            color: white;
        }

        /* Event pill di kalender */
        .cal-event {
            font-size: 11px;
            padding: 3px 6px;
            border-radius: 4px;
            margin-bottom: 3px;
            cursor: pointer;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.4;
            font-weight: 500;
            transition: opacity .15s;
        }

        .cal-event:hover {
            opacity: .8;
        }

        .cal-event.ev-menunggu {
            background: var(--amber-50);
            color: var(--amber-700);
            border-left: 2px solid var(--amber-500);
        }

        .cal-event.ev-diproses {
            background: var(--violet-50);
            color: var(--violet-700);
            border-left: 2px solid var(--violet-500);
        }

        .cal-event.ev-selesai {
            background: var(--emerald-50);
            color: var(--emerald-700);
            border-left: 2px solid var(--emerald-500);
        }

        .cal-event.ev-batal {
            background: var(--rose-50);
            color: var(--rose-700);
            border-left: 2px solid var(--rose-500);
        }

        .cal-more {
            font-size: 11px;
            color: var(--neutral-400);
            padding: 2px 6px;
            cursor: pointer;
        }

        .cal-more:hover {
            color: var(--emerald-600);
        }

        /* ── JADWAL LIST HARIAN ── */
        .section-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--neutral-500);
            letter-spacing: .8px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: fadeUp .4s ease both .2s;
        }

        .section-title i {
            color: var(--emerald-500);
        }

        .jadwal-list {
            display: grid;
            gap: 12px;
            animation: fadeUp .4s ease both .25s;
        }

        .jadwal-item {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            transition: transform .25s, box-shadow .25s;
            position: relative;
            overflow: hidden;
        }

        .jadwal-item:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .jadwal-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            border-radius: 4px 0 0 4px;
        }

        .jadwal-item.st-menunggu::before {
            background: var(--amber-500);
        }

        .jadwal-item.st-diproses::before {
            background: var(--violet-500);
        }

        .jadwal-item.st-selesai::before {
            background: var(--emerald-500);
        }

        .jadwal-item.st-batal::before {
            background: var(--rose-500);
        }

        .jadwal-time-col {
            flex-shrink: 0;
            text-align: center;
            width: 60px;
        }

        .jadwal-time {
            font-size: 15px;
            font-weight: 600;
            color: var(--neutral-800);
            line-height: 1.2;
        }

        .jadwal-time-sub {
            font-size: 11px;
            color: var(--neutral-400);
            margin-top: 2px;
        }

        .jadwal-divider {
            width: 1px;
            background: var(--neutral-200);
            align-self: stretch;
            flex-shrink: 0;
        }

        .jadwal-body {
            flex: 1;
            min-width: 0;
        }

        .jadwal-service {
            font-size: 14px;
            font-weight: 600;
            color: var(--neutral-800);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .jadwal-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .jadwal-meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--neutral-600);
        }

        .jadwal-meta-item i {
            font-size: 13px;
            color: var(--neutral-400);
        }

        .jadwal-actions {
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: flex-end;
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

        .badge-menunggu {
            background: var(--amber-50);
            color: var(--amber-700);
        }

        .badge-menunggu::before {
            background: var(--amber-500);
        }

        .badge-diproses {
            background: var(--violet-50);
            color: var(--violet-700);
        }

        .badge-diproses::before {
            background: var(--violet-500);
        }

        .badge-selesai {
            background: var(--emerald-50);
            color: var(--emerald-700);
        }

        .badge-selesai::before {
            background: var(--emerald-500);
        }

        .badge-batal {
            background: var(--rose-50);
            color: var(--rose-700);
        }

        .badge-batal::before {
            background: var(--rose-500);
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

        /* LEGEND */
        .legend {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            animation: fadeUp .4s ease both .05s;
            margin-bottom: 12px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: var(--neutral-500);
        }

        .legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: var(--neutral-400);
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
        }

        .empty-state i {
            font-size: 42px;
            display: block;
            margin-bottom: 12px;
            opacity: .4;
        }

        .empty-state p {
            font-size: 14px;
        }

        /* MODAL DETAIL */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 999;
            background: rgba(0, 0, 0, .45);
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal-box {
            background: white;
            border-radius: 20px;
            padding: 28px;
            max-width: 460px;
            width: 92%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .modal-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--emerald-50);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--emerald-500);
            font-size: 18px;
            flex-shrink: 0;
        }

        .modal-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--neutral-800);
        }

        .modal-subtitle {
            font-size: 12px;
            color: var(--neutral-400);
            margin-top: 2px;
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

        .detail-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid var(--neutral-100);
            font-size: 13px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row i {
            font-size: 15px;
            color: var(--neutral-400);
            margin-top: 1px;
            flex-shrink: 0;
            width: 18px;
            text-align: center;
        }

        .detail-label {
            color: var(--neutral-400);
            width: 110px;
            flex-shrink: 0;
            font-size: 12px;
        }

        .detail-val {
            color: var(--neutral-800);
            font-weight: 500;
            flex: 1;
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

        .select-wrap .select-arrow {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            color: var(--neutral-400);
            pointer-events: none;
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

            .cal-cell {
                min-height: 60px;
                padding: 5px 3px 3px;
            }

            .cal-event {
                display: none;
            }

            .cal-dot-wrap {
                display: flex;
                gap: 2px;
                flex-wrap: wrap;
                padding: 2px 2px 0;
            }

            .jadwal-item {
                flex-wrap: wrap;
            }

            .jadwal-actions {
                flex-direction: row;
                width: 100%;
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

    // Bulan & tahun yang sedang ditampilkan (dari query string, default sekarang)
    $bulanParam = service('request')->getGet('bulan'); // format: YYYY-MM
    if ($bulanParam && preg_match('/^\d{4}-\d{2}$/', $bulanParam)) {
        $tsTampil = mktime(0, 0, 0, (int)substr($bulanParam, 5, 2), 1, (int)substr($bulanParam, 0, 4));
    } else {
        $tsTampil = mktime(0, 0, 0, (int)date('m'), 1, (int)date('Y'));
    }

    $tahunTampil = (int)date('Y', $tsTampil);
    $bulanTampil = (int)date('m', $tsTampil);

    // Navigasi prev / next bulan
    $tsPrev = mktime(0, 0, 0, $bulanTampil - 1, 1, $tahunTampil);
    $tsNext = mktime(0, 0, 0, $bulanTampil + 1, 1, $tahunTampil);
    $prevParam = date('Y-m', $tsPrev);
    $nextParam = date('Y-m', $tsNext);

    $bulanId = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];
    $hariId = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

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

    function tglIndo($date, $bulanId, $hariId)
    {
        $ts = strtotime($date);
        return $hariId[(int)date('w', $ts)] . ', '
            . date('d', $ts) . ' '
            . ($bulanId[(int)date('n', $ts)] ?? date('F', $ts)) . ' '
            . date('Y', $ts);
    }

    // Kelompokkan jadwal per tanggal (data dari controller: $jadwalBulan)
    $jadwalBulan   = $jadwalBulan   ?? [];  // semua jadwal bulan ini
    $jadwalHariIni = $jadwalHariIni ?? [];  // jadwal untuk hari yang dipilih / hari ini

    // Buat map: 'YYYY-MM-DD' => [ array of booking ]
    foreach ($jadwalBulan as $j) {
        $tgl = date('Y-m-d', strtotime($j['jadwal_layanan']));   // ← pakai jadwal_layanan
        $jadwalMap[$tgl][] = $j;
    }

    // Hari yang disorot di list bawah kalender
    $selectedDate = service('request')->getGet('tgl') ?? date('Y-m-d');

    // Hitung grid kalender: mulai hari Minggu (0)
    $hariPertama = (int)date('w', $tsTampil);   // 0=Minggu
    $totalHari   = (int)date('t', $tsTampil);   // jumlah hari bulan ini
    $tsBulanPrev = mktime(0, 0, 0, $bulanTampil - 1, 1, $tahunTampil);
    $totalHariPrev = (int)date('t', $tsBulanPrev);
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
            <div class="nav-item"><a href="<?= base_url('cleaner/jadwal') ?>" class="nav-link active"><i class="bi bi-calendar3 nav-icon"></i> Jadwal</a></div>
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
            <div class="page-title"><i class="bi bi-calendar3-fill"></i> Jadwal Saya</div>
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
            <div class="alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- KALENDER HEADER -->
        <div class="cal-header">
            <div class="cal-nav">
                <a href="?bulan=<?= $prevParam ?>&tgl=<?= $selectedDate ?>" class="cal-nav-btn"><i class="bi bi-chevron-left"></i></a>
                <div class="cal-month-label"><?= $bulanId[$bulanTampil] ?> <?= $tahunTampil ?></div>
                <a href="?bulan=<?= $nextParam ?>&tgl=<?= $selectedDate ?>" class="cal-nav-btn"><i class="bi bi-chevron-right"></i></a>
            </div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <div class="legend">
                    <div class="legend-item">
                        <div class="legend-dot" style="background:var(--amber-500)"></div> Menunggu
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot" style="background:var(--violet-500)"></div> Diproses
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot" style="background:var(--emerald-500)"></div> Selesai
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot" style="background:var(--rose-500)"></div> Batal
                    </div>
                </div>
                <a href="?bulan=<?= date('Y-m') ?>&tgl=<?= date('Y-m-d') ?>" class="today-btn">
                    <i class="bi bi-calendar-check"></i> Hari Ini
                </a>
            </div>
        </div>

        <!-- KALENDER GRID -->
        <div class="cal-wrap">
            <div class="cal-weekdays">
                <?php foreach (['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $wd): ?>
                    <div class="cal-wd"><?= $wd ?></div>
                <?php endforeach; ?>
            </div>
            <div class="cal-grid">
                <?php
                // Sel kosong sebelum bulan ini (hari dari bulan lalu)
                for ($i = 0; $i < $hariPertama; $i++):
                    $dayNum = $totalHariPrev - $hariPertama + 1 + $i;
                    $tglStr = date('Y-m-d', mktime(0, 0, 0, $bulanTampil - 1, $dayNum, $tahunTampil));
                    $dayOfWeek = (int)date('w', strtotime($tglStr));
                    $extraClass = $dayOfWeek === 0 ? ' sunday' : ($dayOfWeek === 6 ? ' saturday' : '');
                ?>
                    <div class="cal-cell other-month<?= $extraClass ?>" onclick="pilihTanggal('<?= $tglStr ?>')">
                        <div class="cal-day-num"><?= $dayNum ?></div>
                    </div>
                <?php endfor; ?>

                <?php
                // Hari-hari bulan ini
                for ($d = 1; $d <= $totalHari; $d++):
                    $tglStr = date('Y-m-d', mktime(0, 0, 0, $bulanTampil, $d, $tahunTampil));
                    $isToday = ($tglStr === date('Y-m-d'));
                    $isSelected = ($tglStr === $selectedDate);
                    $dayOfWeek = (int)date('w', strtotime($tglStr));
                    $extraClass = $dayOfWeek === 0 ? ' sunday' : ($dayOfWeek === 6 ? ' saturday' : '');
                    $events = $jadwalMap[$tglStr] ?? [];
                    $todayClass = $isToday ? ' is-today' : '';
                    $selClass   = (!$isToday && $isSelected) ? ' is-selected' : '';
                ?>
                    <div class="cal-cell<?= $todayClass . $selClass . $extraClass ?>"
                        onclick="pilihTanggal('<?= $tglStr ?>')"
                        style="cursor:pointer; <?= $isSelected && !$isToday ? 'background:var(--blue-50);' : '' ?>">
                        <div class="cal-day-num"><?= $d ?></div>
                        <?php
                        $maxShow = 2;
                        $shown = 0;
                        foreach ($events as $ev):
                            if ($shown >= $maxShow) break;
                            $evClass = 'ev-' . strtolower($ev['status']);
                        ?>
                            <div class="cal-event <?= $evClass ?>"
                                title="<?= esc($ev['nama_layanan'] ?? '-') ?>"
                                onclick="event.stopPropagation(); bukaDetail(<?= htmlspecialchars(json_encode($ev), ENT_QUOTES) ?>)">
                                <?= date('H:i', strtotime($ev['jadwal_layanan'])) ?> <?= esc(mb_strimwidth($ev['nama_layanan'] ?? '-', 0, 14, '…')) ?>
                            </div>
                        <?php
                            $shown++;
                        endforeach;
                        $sisa = count($events) - $shown;
                        if ($sisa > 0):
                        ?>
                            <div class="cal-more" onclick="event.stopPropagation(); pilihTanggal('<?= $tglStr ?>')">+<?= $sisa ?> lagi</div>
                        <?php endif; ?>
                    </div>
                <?php endfor; ?>

                <?php
                // Sel kosong setelah bulan ini
                $totalSel = $hariPertama + $totalHari;
                $sisaSel  = (7 - ($totalSel % 7)) % 7;
                for ($i = 1; $i <= $sisaSel; $i++):
                    $tglStr = date('Y-m-d', mktime(0, 0, 0, $bulanTampil + 1, $i, $tahunTampil));
                    $dayOfWeek = (int)date('w', strtotime($tglStr));
                    $extraClass = $dayOfWeek === 0 ? ' sunday' : ($dayOfWeek === 6 ? ' saturday' : '');
                ?>
                    <div class="cal-cell other-month<?= $extraClass ?>" onclick="pilihTanggal('<?= $tglStr ?>')">
                        <div class="cal-day-num"><?= $i ?></div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- LIST JADWAL HARIAN -->
        <?php
        $tsSelected = strtotime($selectedDate);
        $labelSelected = $hariId[(int)date('w', $tsSelected)] . ', '
            . date('d', $tsSelected) . ' '
            . ($bulanId[(int)date('n', $tsSelected)] ?? date('F', $tsSelected)) . ' '
            . date('Y', $tsSelected);
        $jadwalHari = $jadwalMap[$selectedDate] ?? [];
        // Urutkan berdasar jadwal_layanan
        usort($jadwalHari, fn($a, $b) => strtotime($a['jadwal_layanan']) <=> strtotime($b['jadwal_layanan']));
        ?>
        <div class="section-title">
            <i class="bi bi-list-task"></i>
            Jadwal — <?= $labelSelected ?>
            <?php if (!empty($jadwalHari)): ?>
                <span class="badge badge-diproses" style="margin-left:4px;"><?= count($jadwalHari) ?> tugas</span>
            <?php endif; ?>
        </div>

        <?php if (!empty($jadwalHari)): ?>
            <div class="jadwal-list">
                <?php foreach ($jadwalHari as $j):
                    $badge   = badgeStatus($j['status']);
                    $stClass = 'st-' . strtolower($j['status']);
                    $namaJs  = addslashes(htmlspecialchars($j['nama_layanan'] ?? '-', ENT_QUOTES));
                ?>
                    <div class="jadwal-item <?= $stClass ?>">
                        <div class="jadwal-time-col">
                            <div class="jadwal-time"><?= date('H:i', strtotime($j['jadwal_layanan'])) ?></div>
                            <div class="jadwal-time-sub">WIB</div>
                            <?php if (!empty($j['durasi_jam'])): ?>
                                <div class="jadwal-time-sub" style="margin-top:4px;font-size:11px;color:var(--neutral-500);">
                                    <?= $j['durasi_jam'] ?>j
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="jadwal-divider"></div>
                        <div class="jadwal-body">
                            <div class="jadwal-service">
                                <?= esc($j['nama_layanan'] ?? '-') ?>
                                <span class="badge <?= $badge['class'] ?>"><?= $badge['label'] ?></span>
                            </div>
                            <div class="jadwal-meta">
                                <div class="jadwal-meta-item">
                                    <i class="bi bi-person-fill"></i>
                                    <span><?= esc($j['nama_pelanggan'] ?? '-') ?></span>
                                </div>
                                <div class="jadwal-meta-item">
                                    <i class="bi bi-geo-alt-fill"></i>
                                    <span><?= esc(mb_strimwidth($j['alamat'] ?? '-', 0, 50, '…')) ?></span>
                                </div>
                                <div class="jadwal-meta-item">
                                    <i class="bi bi-cash-coin"></i>
                                    <span>Rp <?= number_format($j['total_harga'] ?? $j['total'] ?? 0, 0, ',', '.') ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="jadwal-actions">
                            <?php if (in_array($j['status'], ['menunggu', 'diproses'])): ?>
                                <button type="button" class="btn btn-sm btn-violet"
                                    onclick="bukaEditStatus('<?= $j['id_booking'] ?>', '<?= $namaJs ?>', '<?= $j['status'] ?>')">
                                    <i class="bi bi-pencil-square"></i> Edit Status
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-calendar-x"></i>
                <p>Tidak ada jadwal untuk tanggal ini.</p>
            </div>
        <?php endif; ?>

    </main>

    <footer class="footer">
        <span>© <?= date('Y') ?> Cleanify</span>
        <span>Panel Cleaner</span>
    </footer>

    <!-- ===================== MODAL DETAIL ===================== -->
    <div class="modal-overlay" id="modal-detail">
        <div class="modal-box">
            <div class="modal-header">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div class="modal-icon"><i class="bi bi-calendar3"></i></div>
                    <div>
                        <div class="modal-title" id="md-title">Detail Jadwal</div>
                        <div class="modal-subtitle" id="md-id">–</div>
                    </div>
                </div>
                <button class="modal-close" onclick="tutupDetail()"><i class="bi bi-x-lg"></i></button>
            </div>
            <div id="md-body"></div>
            <div style="display:flex;gap:10px;margin-top:20px;" id="md-actions"></div>
        </div>
    </div>

    <!-- ===================== MODAL EDIT STATUS ===================== -->
    <div class="modal-overlay" id="modal-status">
        <div class="modal-box">
            <div class="modal-header">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div class="modal-icon" style="background:var(--violet-50);color:var(--violet-500);">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div>
                        <div class="modal-title">Edit Status Tugas</div>
                        <div class="modal-subtitle" id="modal-nama-layanan">–</div>
                    </div>
                </div>
                <button class="modal-close" onclick="tutupModal()"><i class="bi bi-x-lg"></i></button>
            </div>
            <form id="form-edit-status" method="POST" action="">
                <?= csrf_field() ?>
                <label style="display:block;font-size:13px;font-weight:500;color:var(--neutral-800);margin-bottom:8px;">
                    Status <span style="color:var(--rose-500);">*</span>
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
                    <button type="button" onclick="tutupModal()" class="btn btn-outline" style="flex:1;justify-content:center;">
                        <i class="bi bi-x"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-violet" style="flex:1;justify-content:center;">
                        <i class="bi bi-check2"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="loader" style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.7); z-index:9999; align-items:center; justify-content:center;">
        <div class="loader"></div>
    </div>

    <script>
        const BADGE_CFG = {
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
        const BULAN_ID = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        // Sidebar toggle
        document.getElementById('menu-btn')?.addEventListener('click', function() {
            document.getElementById('sidebar')?.classList.toggle('open');
        });

        // Pilih tanggal → reload dengan param tgl
        function pilihTanggal(tgl) {
            const url = new URL(window.location.href);
            url.searchParams.set('tgl', tgl);
            // Pastikan bulan kalender sesuai tanggal yang dipilih
            const [y, m] = tgl.split('-');
            url.searchParams.set('bulan', y + '-' + m);
            window.location.href = url.toString();
        }

        // Buka modal detail (dari klik event di kalender)
        function bukaDetail(j) {
            const badge = BADGE_CFG[j.status?.toLowerCase()] || {
                cls: 'badge-menunggu',
                label: j.status
            };
            const tgl = j.jadwal_layanan ? new Date(j.jadwal_layanan) : null;
            const tglStr = tgl ?
                tgl.getDate() + ' ' + BULAN_ID[tgl.getMonth() + 1] + ' ' + tgl.getFullYear() :
                '-';
            const jam = j.jadwal_layanan ? j.jadwal_layanan.substring(11, 16) : '-';
            const harga = j.total_harga ?? j.total ?? 0;
            const hargaStr = 'Rp ' + parseInt(harga).toLocaleString('id-ID');

            document.getElementById('md-title').textContent = j.nama_layanan || '-';
            document.getElementById('md-id').textContent = '# ' + (j.id_booking || '-');

            document.getElementById('md-body').innerHTML = `
            <div class="detail-row"><i class="bi bi-tag-fill"></i><span class="detail-label">Layanan</span><span class="detail-val">${escHtml(j.nama_layanan||'-')}</span></div>
            <div class="detail-row"><i class="bi bi-person-fill"></i><span class="detail-label">Pelanggan</span><span class="detail-val">${escHtml(j.nama_pelanggan||'-')}</span></div>
            <div class="detail-row"><i class="bi bi-calendar3"></i><span class="detail-label">Tanggal</span><span class="detail-val">${tglStr}</span></div>
            <div class="detail-row"><i class="bi bi-clock"></i><span class="detail-label">Jam</span><span class="detail-val">${jam} WIB${j.durasi_jam ? ' · ' + j.durasi_jam + ' jam' : ''}</span></div>
            <div class="detail-row"><i class="bi bi-geo-alt-fill"></i><span class="detail-label">Alamat</span><span class="detail-val">${escHtml(j.alamat||'-')}</span></div>
            <div class="detail-row"><i class="bi bi-cash-coin"></i><span class="detail-label">Total</span><span class="detail-val" style="font-weight:600;color:var(--neutral-800);">${hargaStr}</span></div>
            <div class="detail-row"><i class="bi bi-circle-fill" style="font-size:8px;margin-top:4px;"></i><span class="detail-label">Status</span><span class="detail-val"><span class="badge ${badge.cls}">${badge.label}</span></span></div>
        `;

            let actHtml = ``;
            if (['menunggu', 'diproses'].includes(j.status?.toLowerCase())) {
                actHtml += `<button type="button" class="btn btn-violet" style="flex:1;justify-content:center;"
                onclick="tutupDetail(); bukaEditStatus('${j.id_booking}', '${escJs(j.nama_layanan||'-')}', '${j.status}')">
                <i class="bi bi-pencil-square"></i> Edit Status</button>`;
            }
            document.getElementById('md-actions').innerHTML = actHtml;

            document.getElementById('modal-detail').classList.add('open');
        }

        function tutupDetail() {
            document.getElementById('modal-detail').classList.remove('open');
        }
        document.getElementById('modal-detail').addEventListener('click', function(e) {
            if (e.target === this) tutupDetail();
        });

        // Edit status
        function bukaEditStatus(idBooking, namaLayanan, statusSaat) {
            document.getElementById('modal-nama-layanan').textContent = namaLayanan;
            document.getElementById('form-edit-status').action = '<?= base_url('cleaner/updateStatus/') ?>' + idBooking;
            const sel = document.getElementById('select-status');
            sel.value = statusSaat;
            updateBadgePreview(statusSaat);
            document.getElementById('modal-status').classList.add('open');
        }

        function tutupModal() {
            document.getElementById('modal-status').classList.remove('open');
        }

        function updateBadgePreview(status) {
            const cfg = BADGE_CFG[status] || {
                cls: 'badge-menunggu',
                label: status
            };
            const el = document.getElementById('preview-badge');
            el.className = 'badge ' + cfg.cls;
            el.textContent = cfg.label;
        }
        document.getElementById('modal-status').addEventListener('click', function(e) {
            if (e.target === this) tutupModal();
        });

        // Helper
        function escHtml(str) {
            return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        function escJs(str) {
            return String(str).replace(/\\/g, '\\\\').replace(/'/g, "\\'");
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