<!doctype html>
<html lang="id">

<head>
    <title>Data Cleaner</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Two+Tone" rel="stylesheet" />
    <link rel="icon" href="<?= base_url('assets/images/logothumb.png') ?>" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="<?= base_url('assets/fonts/phosphor/duotone/style.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/fonts/tabler-icons.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/fonts/feather.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/fonts/fontawesome.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/fonts/material.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>" id="main-style-link" />

    <style>
        :root {
            --cf-primary: #2563eb;
            --cf-primary-light: #eff6ff;
            --cf-success: #16a34a;
            --cf-danger: #dc2626;
            --cf-warning: #d97706;
            --cf-purple: #7c3aed;
            --cf-surface: #ffffff;
            --cf-border: #e2e8f0;
            --cf-text: #1e293b;
            --cf-text-muted: #64748b;
            --cf-radius: 12px;
            --cf-shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 4px 16px rgba(0, 0, 0, .06);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }

        /* ============ TOAST NOTIFICATION - TIDAK TERTUTUP ============ */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 400px;
            pointer-events: none;
        }

        .toast-notification {
            pointer-events: auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: slideInRight 0.3s cubic-bezier(0.34, 1.2, 0.64, 1);
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideOutRight {
            from {
                opacity: 1;
                transform: translateX(0);
            }

            to {
                opacity: 0;
                transform: translateX(50px);
            }
        }

        .toast-notification.hide {
            animation: slideOutRight 0.3s ease forwards;
        }

        .toast-content {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
        }

        .toast-icon {
            flex-shrink: 0;
            width: 32px;
            height: 32px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .toast-icon.success {
            background: #ecfdf5;
            color: #059669;
        }

        .toast-icon.error {
            background: #fef2f2;
            color: #dc2626;
        }

        .toast-message {
            flex: 1;
            font-size: 0.85rem;
            font-weight: 500;
            color: #1e293b;
            line-height: 1.4;
        }

        .toast-close {
            flex-shrink: 0;
            width: 24px;
            height: 24px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            background: transparent;
            border: none;
            font-size: 16px;
            color: #94a3b8;
            transition: all 0.2s;
        }

        .toast-close:hover {
            background: #f1f5f9;
            color: #475569;
        }

        .toast-progress {
            height: 3px;
            background: #e2e8f0;
        }

        .toast-progress-bar {
            height: 100%;
            width: 100%;
            animation: shrink 4s linear forwards;
        }

        .toast-progress-bar.success {
            background: #10b981;
        }

        .toast-progress-bar.error {
            background: #ef4444;
        }

        @keyframes shrink {
            from {
                width: 100%;
            }

            to {
                width: 0%;
            }
        }

        /* ── Page header ── */
        .cleaner-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .cleaner-header h4 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--cf-text);
            margin: 0;
        }

        /* ── Stat cards ── */
        .stat-card {
            border-radius: var(--cf-radius);
            border: 1px solid var(--cf-border);
            background: var(--cf-surface);
            box-shadow: var(--cf-shadow);
            padding: 18px 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: transform .18s, box-shadow .18s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(0, 0, 0, .1);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .stat-icon.blue {
            background: #eff6ff;
            color: var(--cf-primary);
        }

        .stat-icon.green {
            background: #f0fdf4;
            color: var(--cf-success);
        }

        .stat-icon.purple {
            background: #f5f3ff;
            color: var(--cf-purple);
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--cf-text);
            line-height: 1.1;
        }

        .stat-label {
            font-size: .78rem;
            color: var(--cf-text-muted);
            margin-top: 2px;
        }

        /* ── Main card ── */
        .cf-card {
            background: var(--cf-surface);
            border: 1px solid var(--cf-border);
            border-radius: var(--cf-radius);
            box-shadow: var(--cf-shadow);
            overflow: hidden;
        }

        .cf-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--cf-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .cf-card-header h6 {
            font-size: .95rem;
            font-weight: 600;
            color: var(--cf-text);
            margin: 0;
        }

        /* ── Search bar ── */
        .search-wrap {
            position: relative;
        }

        .search-wrap input {
            padding-left: 36px;
            border-radius: 8px;
            border: 1px solid var(--cf-border);
            font-size: .82rem;
            height: 36px;
            width: 220px;
            outline: none;
            transition: border .2s, box-shadow .2s;
            font-family: inherit;
            color: var(--cf-text);
            background: #f8fafc;
        }

        .search-wrap input:focus {
            border-color: var(--cf-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
            background: #fff;
        }

        .search-wrap .search-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--cf-text-muted);
            font-size: 16px;
            pointer-events: none;
        }

        /* ── Table ── */
        .cf-table-wrap {
            overflow-x: auto;
        }

        .cf-table {
            width: 100%;
            border-collapse: collapse;
            font-size: .845rem;
        }

        .cf-table thead tr {
            background: #f8fafc;
            border-bottom: 2px solid var(--cf-border);
        }

        .cf-table th {
            padding: 12px 16px;
            font-size: .72rem;
            font-weight: 700;
            color: var(--cf-text-muted);
            text-transform: uppercase;
            letter-spacing: .06em;
            white-space: nowrap;
        }

        .cf-table td {
            padding: 13px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--cf-text);
            vertical-align: middle;
        }

        .cf-table tbody tr:last-child td {
            border-bottom: none;
        }

        .cf-table tbody tr {
            transition: background .14s;
        }

        .cf-table tbody tr:hover {
            background: #f8fafc;
        }

        /* Row number */
        .row-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            background: var(--cf-primary-light);
            color: var(--cf-primary);
            border-radius: 6px;
            font-size: .75rem;
            font-weight: 700;
        }

        /* ID badge */
        .id-badge {
            font-family: 'Courier New', monospace;
            font-size: .8rem;
            font-weight: 700;
            background: #f1f5f9;
            color: #475569;
            padding: 3px 8px;
            border-radius: 5px;
            border: 1px solid #e2e8f0;
        }

        /* Cleaner avatar */
        .cleaner-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #5dd3a0, #8bfa9c);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: .78rem;
            flex-shrink: 0;
        }

        .cleaner-name-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cleaner-name-text {
            font-weight: 600;
            color: var(--cf-text);
        }

        /* Phone chip */
        .phone-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: .8rem;
            color: #475569;
        }

        .phone-chip i {
            font-size: 13px;
            color: var(--cf-text-muted);
        }

        /* Action buttons */
        .btn-act {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 7px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: background .15s, border-color .15s, transform .12s;
            background: none;
            font-size: 15px;
            text-decoration: none;
        }

        .btn-act:hover {
            transform: scale(1.08);
        }

        .btn-act.edit {
            color: var(--cf-primary);
            border-color: #bfdbfe;
            background: #eff6ff;
        }

        .btn-act.edit:hover {
            background: #dbeafe;
            border-color: var(--cf-primary);
        }

        .btn-act.hapus {
            color: var(--cf-danger);
            border-color: #fecaca;
            background: #fff5f5;
        }

        .btn-act.hapus:hover {
            background: #fee2e2;
            border-color: var(--cf-danger);
        }

        /* Empty state */
        .empty-state {
            padding: 48px 24px;
            text-align: center;
            color: var(--cf-text-muted);
        }

        .empty-state i {
            font-size: 40px;
            opacity: .35;
            display: block;
            margin-bottom: 12px;
        }

        .empty-state p {
            font-size: .9rem;
        }

        /* Add button */
        .btn-tambah {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--cf-primary);
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: .83rem;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s, box-shadow .15s, transform .12s;
            font-family: inherit;
            text-decoration: none;
        }

        .btn-tambah:hover {
            background: #1d4ed8;
            box-shadow: 0 4px 12px rgba(37, 99, 235, .3);
            transform: translateY(-1px);
            color: #fff;
        }

        .btn-tambah i {
            font-size: 18px;
        }

        /* ── Modal ── */
        .cf-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .45);
            backdrop-filter: blur(4px);
            z-index: 1055;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity .22s;
        }

        .cf-modal-overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        .cf-modal {
            background: var(--cf-surface);
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
            width: 100%;
            max-width: 480px;
            margin: 16px;
            transform: translateY(18px) scale(.97);
            transition: transform .25s cubic-bezier(.34, 1.56, .64, 1), opacity .22s;
            opacity: 0;
        }

        .cf-modal-overlay.active .cf-modal {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        .cf-modal-header {
            padding: 20px 24px 16px;
            border-bottom: 1px solid var(--cf-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cf-modal-header h5 {
            margin: 0;
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--cf-text);
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .modal-icon-wrap {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .modal-icon-wrap.add {
            background: #eff6ff;
            color: var(--cf-primary);
        }

        .modal-icon-wrap.edit {
            background: #fffbeb;
            color: var(--cf-warning);
        }

        .btn-close-cf {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            border: 1px solid var(--cf-border);
            background: #f8fafc;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: var(--cf-text-muted);
            transition: background .15s, color .15s;
        }

        .btn-close-cf:hover {
            background: #fee2e2;
            color: var(--cf-danger);
            border-color: #fecaca;
        }

        .cf-modal-body {
            padding: 22px 24px;
        }

        .cf-modal-footer {
            padding: 14px 24px 20px;
            border-top: 1px solid var(--cf-border);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        /* Form */
        .cf-form-group {
            margin-bottom: 16px;
        }

        .cf-form-group:last-child {
            margin-bottom: 0;
        }

        .cf-label {
            display: block;
            margin-bottom: 6px;
            font-size: .8rem;
            font-weight: 600;
            color: #374151;
        }

        .cf-label .req {
            color: var(--cf-danger);
            margin-left: 2px;
        }

        .cf-input {
            width: 100%;
            box-sizing: border-box;
            border: 1.5px solid var(--cf-border);
            border-radius: 9px;
            padding: 9px 12px;
            font-size: .85rem;
            font-family: inherit;
            color: var(--cf-text);
            background: #fafafa;
            transition: border .2s, box-shadow .2s, background .2s;
            outline: none;
        }

        .cf-input:focus {
            border-color: var(--cf-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
            background: #fff;
        }

        .cf-input.is-invalid {
            border-color: var(--cf-danger);
            background: #fff5f5;
        }

        .cf-invalid-text {
            font-size: .75rem;
            color: var(--cf-danger);
            margin-top: 4px;
            display: none;
        }

        .cf-input.is-invalid+.cf-invalid-text {
            display: block;
        }

        .cf-input-group {
            display: flex;
            align-items: center;
            border: 1.5px solid var(--cf-border);
            border-radius: 9px;
            overflow: hidden;
            background: #fafafa;
            transition: border .2s, box-shadow .2s, background .2s;
        }

        .cf-input-group:focus-within {
            border-color: var(--cf-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
            background: #fff;
        }

        .cf-input-addon {
            padding: 9px 11px;
            background: #f1f5f9;
            border-right: 1.5px solid var(--cf-border);
            color: var(--cf-text-muted);
            font-size: 15px;
            line-height: 1;
            white-space: nowrap;
            font-size: .82rem;
            font-weight: 600;
        }

        .cf-input-group .cf-input {
            border: none;
            box-shadow: none;
            background: transparent;
            border-radius: 0;
        }

        .cf-input-group .cf-input:focus {
            box-shadow: none;
            background: transparent;
        }

        .cf-helper {
            font-size: .75rem;
            color: var(--cf-text-muted);
            margin-top: 4px;
        }

        /* Buttons */
        .btn-cf {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 9px;
            font-size: .845rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-family: inherit;
            transition: all .16s;
            text-decoration: none;
        }

        .btn-cf i {
            font-size: 17px;
        }

        .btn-cf-primary {
            background: var(--cf-primary);
            color: #fff;
        }

        .btn-cf-primary:hover {
            background: #1d4ed8;
            box-shadow: 0 4px 12px rgba(37, 99, 235, .3);
            color: #fff;
        }

        .btn-cf-secondary {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid var(--cf-border);
        }

        .btn-cf-secondary:hover {
            background: #e2e8f0;
        }

        .btn-cf-danger {
            background: var(--cf-danger);
            color: #fff;
        }

        .btn-cf-danger:hover {
            background: #b91c1c;
            box-shadow: 0 4px 12px rgba(220, 38, 38, .3);
            color: #fff;
        }

        /* Pagination */
        .cf-pagination {
            padding: 14px 24px;
            border-top: 1px solid var(--cf-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: .8rem;
            color: var(--cf-text-muted);
        }

        /* Delete modal */
        .delete-icon-wrap {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #fff5f5;
            border: 2px solid #fecaca;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: var(--cf-danger);
            margin: 0 auto 16px;
        }

        .delete-confirm-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--cf-text);
            margin-bottom: 8px;
        }

        .delete-confirm-desc {
            font-size: .85rem;
            color: var(--cf-text-muted);
        }

        .loader {
            width: 50px;
            aspect-ratio: 1;
            --_c: no-repeat radial-gradient(farthest-side, #09576b 92%, #0000);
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

<body data-pc-preset="preset-1" data-pc-sidebar-theme="dark" data-pc-header-theme="light"
    data-pc-sidebar-caption="true" data-pc-direction="ltr" data-pc-theme="light">

    <!-- Pre-loader -->
    <div class="loader-bg">
        <div class="pc-loader">
            <div class="loader-fill"></div>
        </div>
    </div>

    <!-- CONTAINER TOAST NOTIFICATION - POJOK KANAN ATAS, TIDAK TERTUTUP -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- Sidebar -->
    <nav class="pc-sidebar">
        <div class="navbar-wrapper">
            <div class="m-header">
                <a href="<?= base_url('dashboard') ?>" class="b-brand text-primary">
                    <img src="<?= base_url('assets/images/logocf.png') ?>" alt="logo" class="wid-150">
                </a>
            </div>
            <div class="navbar-content">
                <ul class="pc-navbar">
                    <li class="pc-item pc-caption"><label>Navigation</label></li>
                    <li class="pc-item"><a href="<?= base_url('dashboard') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">home</i></span><span class="pc-mtext">Dashboard</span></a></li>
                    <li class="pc-item pc-caption"><label>LAPORAN</label><i class="material-icons-two-tone">business_center</i><span>Manajemen Data / Data Transaksi</span></li>
                    <li class="pc-item"><a href="<?= base_url('daftar-layanan') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">miscellaneous_services</i></span><span class="pc-mtext">Daftar Layanan</span></a></li>
                    <li class="pc-item"><a href="<?= base_url('tugas-cleaner') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">assignment</i></span><span class="pc-mtext">Daftar Tugas Cleaner</span></a></li>
                    <li class="pc-item"><a href="<?= base_url('booking') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">event_note</i></span><span class="pc-mtext">Data Booking</span></a></li>
                    <li class="pc-item pc-active"><a href="<?= base_url('cleaner') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">cleaning_services</i></span><span class="pc-mtext">Data Cleaner</span></a></li>
                    <li class="pc-item"><a href="<?= base_url('pelanggan') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">people</i></span><span class="pc-mtext">Data Pelanggan</span></a></li>
                    <li class="pc-item"><a href="<?= base_url('pembayaran') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">payments</i></span><span class="pc-mtext">Pembayaran</span></a></li>
                    <li class="pc-item"><a href="<?= base_url('rating') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">grade</i></span><span class="pc-mtext">Data Rating</span></a></li>
                    <li class="pc-item pc-caption"><label>Pendaftaran</label><i class="material-icons-two-tone">desktop_windows</i></li>
                    <li class="pc-item"><a href="<?= base_url('login') ?>" class="pc-link" target="_blank"><span class="pc-micon"><i class="material-icons-two-tone">verified_user</i></span><span class="pc-mtext">Logout</span></a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <header class="pc-header">
        <div class="header-wrapper">
            <div class="me-auto pc-mob-drp">
                <ul class="list-unstyled">
                    <li class="pc-h-item pc-sidebar-collapse">
                        <a href="#" class="pc-head-link ms-0" id="sidebar-hide"><i class="material-icons-two-tone">menu</i></a>
                    </li>
                    <li class="pc-h-item pc-sidebar-popup">
                        <a href="#" class="pc-head-link ms-0" id="mobile-collapse"><i class="material-icons-two-tone">menu</i></a>
                    </li>
                    <li class="dropdown pc-h-item d-none d-md-flex">
                        <a class="pc-head-link active pc-head-link-text dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#" role="button">Admin</a>
                        <div class="dropdown-menu pc-h-dropdown">
                            <a href="#!" class="dropdown-item"><i class="material-icons-two-tone">account_circle</i><span>My Account</span></a>
                            <a href="#!" class="dropdown-item"><i class="material-icons-two-tone">settings</i><span>Settings</span></a>
                            <a href="#!" class="dropdown-item"><i class="material-icons-two-tone">chrome_reader_mode</i><span>Logout</span></a>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="ms-auto">
                <ul class="list-unstyled">
                    <li class="dropdown pc-h-item header-user-profile">
                        <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#" role="button">
                            <img src="<?= base_url('assets/images/user/profil.jpg') ?>" alt="user" class="user-avtar">
                            <span class="ms-2"><span class="user-name">Rosa Xennia</span><span class="user-desc">Administrator</span></span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="pc-container">
        <div class="pc-content">
            <!-- Breadcrumb -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center g-0">
                        <div class="col-sm-auto">
                            <div class="page-header-title">
                                <h5 class="mb-0">Data Cleaner</h5>
                            </div>
                        </div>
                        <div class="col-sm-auto">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Laporan</a></li>
                                <li class="breadcrumb-item" aria-current="page">Data Cleaner</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <?= validation_list_errors() ?>
                <?php if (isset($validation)): ?>
                    <div class="alert-danger">
                        <?= $validation->listErrors() ?>
                    </div>
                <?php endif; ?>
            </div>
            <!-- Stat Cards -->
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-lg-4">
                    <div class="stat-card">
                        <div class="stat-icon blue"><i class="material-icons-two-tone">cleaning_services</i></div>
                        <div>
                            <div class="stat-value"><?= count($cleaner) ?></div>
                            <div class="stat-label">Total Cleaner</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="material-icons-two-tone">verified_user</i></div>
                        <div>
                            <div class="stat-value" id="statAktif">—</div>
                            <div class="stat-label">Cleaner Aktif</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="stat-card">
                        <div class="stat-icon purple"><i class="material-icons-two-tone">phone</i></div>
                        <div>
                            <div class="stat-value" id="statPhone">—</div>
                            <div class="stat-label">Memiliki No. HP</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="cf-card">
                <div class="cf-card-header">
                    <div>
                        <h6>
                            <i class="material-icons-two-tone" style="font-size:18px;vertical-align:middle;margin-right:6px;color:var(--cf-primary)">people</i>
                            Daftar Cleaner
                        </h6>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <div class="search-wrap">
                            <i class="material-icons-two-tone search-icon">search</i>
                            <input type="text" id="searchInput" placeholder="Cari cleaner..." oninput="filterTable()">
                        </div>
                        <button class="btn-tambah" onclick="openAddModal()">
                            <i class="material-icons-two-tone">add</i> Tambah Cleaner
                        </button>
                    </div>
                </div>

                <div class="cf-table-wrap">
                    <table class="cf-table" id="tabelCleaner">
                        <thead>
                            <tr>
                                <th style="width:48px">#</th>
                                <th>ID Cleaner</th>
                                <th>Nama Cleaner</th>
                                <th>No. HP</th>
                                <th>Username</th>
                                <th>Password</th>
                                <th style="text-align:center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <?php if (!empty($cleaner)): ?>
                                <?php foreach ($cleaner as $i => $c): ?>
                                    <tr>
                                        <td><span class="row-num"><?= $i + 1 ?></span></td>
                                        <td><span class="id-badge"><?= esc($c['id_cleaner']) ?></span></td>
                                        <td>
                                            <div class="cleaner-name-cell">
                                                <div class="cleaner-avatar"><?= strtoupper(substr($c['nama_cleaner'], 0, 1)) ?></div>
                                                <span class="cleaner-name-text"><?= esc($c['nama_cleaner']) ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="phone-chip">
                                                <i class="material-icons-two-tone">phone_iphone</i>
                                                <?= !empty($c['no_hp']) ? esc($c['no_hp']) : '<span style="color:#cbd5e1">—</span>' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="phone-chip">
                                                <?= !empty($c['username']) ? esc($c['username']) : '<span style="color:#cbd5e1">—</span>' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="phone-chip">
                                                <?= !empty($c['pw_cleaner']) ? esc($c['pw_cleaner']) : '<span style="color:#cbd5e1">—</span>' ?>
                                            </span>
                                        </td>
                                        <td style="text-align:center">
                                            <button class="btn-act edit" title="Edit"
                                                onclick="openEditModal('<?= esc($c['id_cleaner']) ?>','<?= esc($c['nama_cleaner']) ?>', '<?= esc($c['username']) ?>', '<?= esc($c['pw_cleaner']) ?>','<?= esc($c['no_hp']) ?>')">
                                                <i class="material-icons-two-tone">edit</i>
                                            </button>
                                            <button class="btn-act hapus" title="Hapus"
                                                onclick="openDeleteModal('<?= esc($c['id_cleaner']) ?>','<?= esc($c['nama_cleaner']) ?>')">
                                                <i class="material-icons-two-tone">delete</i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr id="emptyRow">
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i class="material-icons-two-tone">cleaning_services</i>
                                            <p>Belum ada data cleaner.<br>Klik <strong>Tambah Cleaner</strong> untuk mulai.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (!empty($cleaner)): ?>
                    <div class="cf-pagination">
                        <span>Menampilkan <strong><?= count($cleaner) ?></strong> cleaner</span>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <!-- ===================== MODAL TAMBAH ===================== -->
    <div class="cf-modal-overlay" id="modalTambah">
        <div class="cf-modal">
            <div class="cf-modal-header">
                <h5>
                    <div class="modal-icon-wrap add"><i class="material-icons-two-tone">person_add</i></div>
                    Tambah Cleaner
                </h5>
                <button class="btn-close-cf" onclick="closeModal('modalTambah')"><i class="material-icons-two-tone">close</i></button>
            </div>
            <form action="<?= base_url('simpandtcleaner') ?>" method="post">
                <?= csrf_field() ?>
                <div class="cf-modal-body">
                    <div class="cf-form-group">
                        <label class="cf-label">ID Cleaner <span class="req">*</span></label>
                        <div class="cf-input-group">
                            <span class="cf-input-addon"><i class="material-icons-two-tone">looks_one</i></span>
                            <input type="text" name="id_cleaner" class="cf-input <?= (session('errors.id_cleaner')) ? 'is-invalid' : '' ?>"
                                placeholder="Input Nomor" value="<?= old('id_cleaner') ?>" required>
                        </div>
                        <?php if (session('errors.id_cleaner')): ?>
                            <div class="cf-invalid-text" style="display:block"><?= session('errors.id_cleaner') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="cf-form-group">
                        <label class="cf-label">Nama Cleaner <span class="req">*</span></label>
                        <div class="cf-input-group">
                            <span class="cf-input-addon"><i class="material-icons-two-tone">person</i></span>
                            <input type="text" name="nama_cleaner" class="cf-input <?= session('errors.nama_cleaner') ? 'is-invalid' : '' ?>"
                                placeholder="Nama lengkap cleaner" value="<?= old('nama_cleaner') ?>" required>
                        </div>
                        <?php if (session('errors.nama_cleaner')): ?>
                            <div class="cf-invalid-text" style="display:block"><?= session('errors.nama_cleaner') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="cf-form-group">
                        <label class="cf-label">Username Cleaner <span class="req">*</span></label>
                        <div class="cf-input-group">
                            <span class="cf-input-addon"><i class="material-icons-two-tone">person</i></span>
                            <input type="text" name="username" class="cf-input <?= session('errors.username') ? 'is-invalid' : '' ?>"
                                placeholder="Username cleaner" value="<?= old('username') ?>" required>
                        </div>
                        <?php if (session('errors.username')): ?>
                            <div class="cf-invalid-text" style="display:block"><?= session('errors.username') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="cf-form-group">
                        <label class="cf-label">Password Cleaner <span class="req">*</span></label>
                        <div class="cf-input-group">
                            <span class="cf-input-addon"><i class="material-icons-two-tone">lock</i></span>
                            <input type="text" name="pw_cleaner" class="cf-input <?= session('errors.pw_cleaner') ? 'is-invalid' : '' ?>"
                                placeholder="Password cleaner" value="<?= old('pw_cleaner') ?>" required>
                        </div>
                        <?php if (session('errors.pw_cleaner')): ?>
                            <div class="cf-invalid-text" style="display:block"><?= session('errors.pw_cleaner') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="cf-form-group">
                        <label class="cf-label">No. HP</label>
                        <div class="cf-input-group">
                            <span class="cf-input-addon"><i class="material-icons-two-tone">phone_iphone</i></span>
                            <input type="text" name="no_hp" class="cf-input" placeholder="08xxxxxxxxxx" value="<?= old('no_hp') ?>">
                        </div>
                    </div>
                </div>
                <div class="cf-modal-footer">
                    <button type="button" class="btn-cf btn-cf-secondary" onclick="closeModal('modalTambah')">
                        <i class="material-icons-two-tone">close</i> Batal
                    </button>
                    <button type="submit" class="btn-cf btn-cf-primary">
                        <i class="material-icons-two-tone">save</i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ===================== MODAL EDIT ===================== -->
    <div class="cf-modal-overlay" id="modalEdit">
        <div class="cf-modal">
            <div class="cf-modal-header">
                <h5>
                    <div class="modal-icon-wrap edit"><i class="material-icons-two-tone">edit</i></div>
                    Edit Cleaner
                </h5>
                <button class="btn-close-cf" onclick="closeModal('modalEdit')"><i class="material-icons-two-tone">close</i></button>
            </div>
            <form action="<?= base_url('editdtcleaner') ?>" method="post">
                <?= csrf_field() ?>
                <div class="cf-modal-body">
                    <input type="hidden" name="id_cleaner" id="editId">

                    <div class="cf-form-group">
                        <label class="cf-label">ID Cleaner</label>
                        <div class="cf-input-group">
                            <span class="cf-input-addon"><i class="material-icons-two-tone">looks_one</i></span>
                            <input type="text" id="editIdDisplay" class="cf-input" readonly style="color:var(--cf-text-muted);background:#f1f5f9;">
                        </div>
                        <div class="cf-helper">ID tidak dapat diubah</div>
                    </div>

                    <div class="cf-form-group">
                        <label class="cf-label">Nama Cleaner <span class="req">*</span></label>
                        <div class="cf-input-group">
                            <span class="cf-input-addon"><i class="material-icons-two-tone">person</i></span>
                            <input type="text" name="nama_cleaner" id="editNama" class="cf-input" required>
                        </div>
                    </div>

                    <div class="cf-form-group">
                        <label class="cf-label">Username Cleaner <span class="req">*</span></label>
                        <div class="cf-input-group">
                            <span class="cf-input-addon"><i class="material-icons-two-tone">person</i></span>
                            <input type="text" name="username" id="editUsername" class="cf-input" placeholder="silakan masukkan username" required>
                        </div>
                    </div>

                    <div class="cf-form-group">
                        <label class="cf-label">Password <span class="req">*</span></label>
                        <div class="cf-input-group">
                            <span class="cf-input-addon"><i class="material-icons-two-tone">lock</i></span>
                            <input type="text" name="pw_cleaner" id="editPassword" class="cf-input" placeholder="silakan masukkan password" required>
                        </div>
                    </div>

                    <div class="cf-form-group">
                        <label class="cf-label">No. HP</label>
                        <div class="cf-input-group">
                            <span class="cf-input-addon"><i class="material-icons-two-tone">phone_iphone</i></span>
                            <input type="text" name="no_hp" id="editNoHp" class="cf-input">
                        </div>
                    </div>
                </div>
                <div class="cf-modal-footer">
                    <button type="button" class="btn-cf btn-cf-secondary" onclick="closeModal('modalEdit')">
                        <i class="material-icons-two-tone">close</i> Batal
                    </button>
                    <button type="submit" class="btn-cf btn-cf-primary">
                        <i class="material-icons-two-tone">save</i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ===================== MODAL HAPUS ===================== -->
    <div class="cf-modal-overlay" id="modalHapus">
        <div class="cf-modal" style="max-width:420px">
            <div class="cf-modal-header">
                <h5>
                    <div class="modal-icon-wrap" style="background:#fff5f5;color:var(--cf-danger)"><i class="material-icons-two-tone">delete</i></div>
                    Konfirmasi Hapus
                </h5>
                <button class="btn-close-cf" onclick="closeModal('modalHapus')"><i class="material-icons-two-tone">close</i></button>
            </div>
            <form action="<?= base_url('hpsdtcleaner') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id_cleaner" id="hapusId">
                <div class="cf-modal-body" style="text-align:center;padding-top:28px">
                    <div class="delete-icon-wrap"><i class="material-icons-two-tone">cleaning_services</i></div>
                    <p class="delete-confirm-title">Hapus cleaner ini?</p>
                    <p class="delete-confirm-desc">
                        Cleaner <strong id="hapusNama">—</strong> akan dihapus secara permanen dan tidak dapat dikembalikan.
                    </p>
                </div>
                <div class="cf-modal-footer">
                    <button type="button" class="btn-cf btn-cf-secondary" onclick="closeModal('modalHapus')">
                        <i class="material-icons-two-tone">close</i> Batal
                    </button>
                    <button type="submit" class="btn-cf btn-cf-danger">
                        <i class="material-icons-two-tone">delete</i> Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>

    <footer class="pc-footer">
        <div class="footer-wrapper container-fluid">
            <div class="row">
                <div class="col my-1">
                    <p class="m-0">Cleanify &#9829; 2026</p>
                </div>
                <div class="col-auto my-1">
                    <ul class="list-inline footer-link mb-0">
                        <li class="list-inline-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <div id="loader" style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.7); z-index:9999; align-items:center; justify-content:center;">
        <div class="loader"></div>
    </div>

    <!-- JS -->
    <script src="<?= base_url('assets/js/plugins/popper.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/plugins/simplebar.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/plugins/bootstrap.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/fonts/custom-font.js') ?>"></script>
    <script src="<?= base_url('assets/js/pcoded.js') ?>"></script>
    <script src="<?= base_url('assets/js/plugins/feather.min.js') ?>"></script>

    <script>
        layout_change('light');
        layout_sidebar_change('dark');
        change_box_container('false');
        layout_caption_change('true');
        layout_rtl_change('false');
        preset_change('preset-1');

        // ============ TOAST NOTIFICATION SYSTEM - TIDAK TERTUTUP ============
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = 'toast-notification';

            const icon = type === 'success' ? 'check_circle' : 'error';
            const iconBg = type === 'success' ? 'success' : 'error';

            toast.innerHTML = `
                <div class="toast-content">
                    <div class="toast-icon ${iconBg}">
                        <i class="material-icons-two-tone">${icon}</i>
                    </div>
                    <div class="toast-message">${message}</div>
                    <button class="toast-close" onclick="this.closest('.toast-notification').remove()">
                        <i class="material-icons-two-tone">close</i>
                    </button>
                </div>
                <div class="toast-progress">
                    <div class="toast-progress-bar ${iconBg}"></div>
                </div>
            `;

            container.appendChild(toast);

            setTimeout(() => {
                if (toast.parentNode) {
                    toast.classList.add('hide');
                    setTimeout(() => {
                        if (toast.parentNode) toast.remove();
                    }, 300);
                }
            }, 4000);
        }

        // Tampilkan flash message dari session
        <?php if (session()->getFlashdata('pesan')): ?>
            showToast('<?= addslashes(session()->getFlashdata('pesan')) ?>', 'success');
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            showToast('<?= addslashes(session()->getFlashdata('error')) ?>', 'error');
        <?php endif; ?>

        /* ── Modal helpers ── */
        function openModal(id) {
            document.getElementById(id).classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
            document.body.style.overflow = '';
        }

        document.querySelectorAll('.cf-modal-overlay').forEach(ov => {
            ov.addEventListener('click', e => {
                if (e.target === ov) closeModal(ov.id);
            });
        });

        function openAddModal() {
            openModal('modalTambah');
        }

        function openEditModal(id, nama, username, pass_cleaner, nohp) {
            document.getElementById('editId').value = id;
            document.getElementById('editIdDisplay').value = id;
            document.getElementById('editNama').value = nama;
            document.getElementById('editUsername').value = username || '';
            document.getElementById('editPassword').value = pass_cleaner || '';
            document.getElementById('editNoHp').value = nohp || '';
            openModal('modalEdit');
        }

        function openDeleteModal(id, nama) {
            document.getElementById('hapusId').value = id;
            document.getElementById('hapusNama').textContent = nama;
            openModal('modalHapus');
        }

        /* ── Search filter ── */
        function filterTable() {
            const q = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#tableBody tr');
            rows.forEach(row => {
                if (row.id === 'emptyRow') return;
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        }

        /* ── Auto-open modal jika validasi gagal ── */
        <?php if (session()->getFlashdata('open_modal') === 'tambah' || session('errors')): ?>
            window.addEventListener('DOMContentLoaded', () => openAddModal());
        <?php endif; ?>

        /* ── Stat counters ── */
        window.addEventListener('DOMContentLoaded', () => {
            const rows = document.querySelectorAll('#tableBody tr:not(#emptyRow)');
            let withPhone = 0;

            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                // Cek apakah ada nomor HP (bukan tanda —)
                if (cells[3] && !cells[3].textContent.includes('—') && cells[3].textContent.trim() !== '') {
                    withPhone++;
                }
            });

            document.getElementById('statPhone').textContent = withPhone;
            document.getElementById('statAktif').textContent = rows.length;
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