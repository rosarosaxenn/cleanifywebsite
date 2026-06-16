<!doctype html>
<html lang="id">

<head>
    <title>Daftar Tugas Cleaner</title>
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
            --cf-info: #06b6d4;
            --cf-surface: #ffffff;
            --cf-border: #e2e8f0;
            --cf-text: #1e293b;
            --cf-text-muted: #64748b;
            --cf-radius: 12px;
            --cf-shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 4px 16px rgba(0, 0, 0, .06);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            background: #f8fafc;
        }

        /* Toast */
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
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, .15), 0 8px 10px -6px rgba(0, 0, 0, .1);
            overflow: hidden;
            animation: slideInRight .3s cubic-bezier(.34, 1.2, .64, 1);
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
            animation: slideOutRight .3s ease forwards;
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
            font-size: .85rem;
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
            transition: all .2s;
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

        /* Stat Cards */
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

        .stat-icon.amber {
            background: #fffbeb;
            color: var(--cf-warning);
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

        /* Main Card */
        .cf-card {
            background: var(--cf-surface);
            border: 1px solid var(--cf-border);
            border-radius: var(--cf-radius);
            box-shadow: var(--cf-shadow);
            overflow: hidden;
            margin-bottom: 24px;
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
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Search */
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

        /* Table */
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

        .cf-table tbody tr:hover {
            background: #f8fafc;
        }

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

        .layanan-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #f8fafc;
            border: 1px solid var(--cf-border);
            border-radius: 6px;
            padding: 4px 8px;
            font-size: .75rem;
            margin: 2px;
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: .75rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .status-badge.menunggu {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .status-badge.diproses {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .status-badge.selesai {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .status-badge .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .status-badge.menunggu .dot {
            background: #f59e0b;
        }

        .status-badge.diproses .dot {
            background: #3b82f6;
        }

        .status-badge.selesai .dot {
            background: #22c55e;
        }

        /* Action Buttons */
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

        .btn-act.view {
            color: var(--cf-info);
            border-color: #cffafe;
            background: #ecfeff;
        }

        .btn-act.view:hover {
            background: #cffafe;
            border-color: var(--cf-info);
        }

        .btn-act.konversi {
            color: var(--cf-purple);
            border-color: #e9d5ff;
            background: #faf5ff;
        }

        .btn-act.konversi:hover {
            background: #f3e8ff;
            border-color: var(--cf-purple);
        }

        /* Add Button */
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

        .btn-success {
            background: var(--cf-success);
        }

        .btn-success:hover {
            background: #15803d;
            box-shadow: 0 4px 12px rgba(22, 163, 74, .3);
        }

        /* Empty State */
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

        /* Filter Select */
        .filter-select {
            border-radius: 8px;
            border: 1px solid var(--cf-border);
            height: 36px;
            padding: 0 12px;
            background: #f8fafc;
            font-size: .82rem;
            font-family: inherit;
            color: var(--cf-text);
            outline: none;
            cursor: pointer;
            transition: border .2s;
        }

        .filter-select:focus {
            border-color: var(--cf-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        /* Selected Row */
        .booking-siap-row {
            cursor: pointer;
            transition: background 0.2s;
        }

        .booking-siap-row.selected {
            background: #eff6ff;
        }

        /* Checkbox */
        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--cf-primary);
        }

        /* Date chip */
        .date-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: .8rem;
            color: var(--cf-text);
            background: #f8fafc;
            border: 1px solid var(--cf-border);
            border-radius: 8px;
            padding: 4px 10px;
        }

        .date-chip i {
            font-size: 14px;
            color: var(--cf-primary);
        }

        /* Modal */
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
            max-width: 550px;
            margin: 16px;
            transform: translateY(18px) scale(.97);
            transition: transform .25s cubic-bezier(.34, 1.56, .64, 1), opacity .22s;
            opacity: 0;
            max-height: 90vh;
            overflow-y: auto;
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
            position: sticky;
            top: 0;
            background: #fff;
            z-index: 1;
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
            flex-shrink: 0;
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
            position: sticky;
            bottom: 0;
            background: #fff;
        }

        .cf-form-group {
            margin-bottom: 16px;
        }

        .cf-label {
            display: block;
            margin-bottom: 6px;
            font-size: .8rem;
            font-weight: 600;
            color: #374151;
        }

        .cf-select {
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
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%2364748b' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 32px;
        }

        .cf-select:focus {
            border-color: var(--cf-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
            background: #fff;
        }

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

        /* List Layanan in Modal */
        .list-layanan {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .list-layanan li {
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .list-layanan li:last-child {
            border-bottom: none;
        }

        .layanan-name {
            color: var(--cf-text);
            font-weight: 500;
        }

        .layanan-price {
            font-weight: 600;
            color: var(--cf-primary);
            text-align: right;
        }

        .price-strike {
            text-decoration: line-through;
            color: var(--cf-text-muted);
            font-size: .75rem;
            margin-right: 6px;
        }

        .price-discount {
            color: var(--cf-success);
            font-weight: 600;
        }

        .discount-badge {
            background: #ecfdf5;
            color: #059669;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: .7rem;
            font-weight: 600;
            margin-left: 8px;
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

    <div class="loader-bg">
        <div class="pc-loader">
            <div class="loader-fill"></div>
        </div>
    </div>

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
                    <li class="pc-item pc-active"><a href="<?= base_url('tugas-cleaner') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">assignment</i></span><span class="pc-mtext">Daftar Tugas Cleaner</span></a></li>
                    <li class="pc-item"><a href="<?= base_url('booking') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">event_note</i></span><span class="pc-mtext">Data Booking</span></a></li>
                    <li class="pc-item"><a href="<?= base_url('cleaner') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">cleaning_services</i></span><span class="pc-mtext">Data Cleaner</span></a></li>
                    <li class="pc-item"><a href="<?= base_url('pelanggan') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">people</i></span><span class="pc-mtext">Data Pelanggan</span></a></li>
                    <li class="pc-item"><a href="<?= base_url('pembayaran') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">payments</i></span><span class="pc-mtext">Pembayaran</span></a></li>
                    <li class="pc-item"><a href="<?= base_url('rating') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">star</i></span><span class="pc-mtext">Data Rating</span></a></li>
                    <li class="pc-item pc-caption"><label>Pendaftaran</label></li>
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
                            <span class="ms-2"><span class="user-name">Administrator</span><span class="user-desc">Admin</span></span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <div class="pc-container">
        <div class="pc-content">

            <!-- Breadcrumb -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center g-0">
                        <div class="col-sm-auto">
                            <div class="page-header-title">
                                <h5 class="mb-0">Daftar Tugas Cleaner</h5>
                            </div>
                        </div>
                        <div class="col-sm-auto">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Laporan</a></li>
                                <li class="breadcrumb-item" aria-current="page">Daftar Tugas Cleaner</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stat Cards -->
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon blue"><i class="material-icons-two-tone">assignment</i></div>
                        <div>
                            <div class="stat-value"><?= count($tugas) + count($booking_siap) ?></div>
                            <div class="stat-label">Total Tugas</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon amber"><i class="material-icons-two-tone">schedule</i></div>
                        <div>
                            <div class="stat-value"><?= $stat_menunggu ?></div>
                            <div class="stat-label">Menunggu</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon purple"><i class="material-icons-two-tone">engineering</i></div>
                        <div>
                            <div class="stat-value"><?= $stat_diproses ?></div>
                            <div class="stat-label">Diproses</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="material-icons-two-tone">check_circle</i></div>
                        <div>
                            <div class="stat-value"><?= $stat_selesai ?></div>
                            <div class="stat-label">Selesai</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========== BOOKING SIAP DITUGASKAN ========== -->
            <div class="cf-card">
                <div class="cf-card-header">
                    <h6>
                        <i class="material-icons-two-tone" style="color:#7c3aed">event_available</i>
                        Booking Siap Ditugaskan
                    </h6>
                    <div class="d-flex gap-2 align-items-center">
                        <div class="search-wrap">
                            <i class="material-icons-two-tone search-icon">search</i>
                            <input type="text" id="searchBooking" placeholder="Cari booking..." onkeyup="filterBooking()">
                        </div>
                    </div>
                </div>
                <div class="cf-table-wrap" style="max-height: 300px; overflow-y: auto;">
                    <table class="cf-table">
                        <thead style="position: sticky; top: 0; background: #f8fafc; z-index: 1;">
                            <tr>
                                <th style="width:40px"><input type="checkbox" id="selectAllBooking" onchange="toggleSelectAll()"></th>
                                <th>ID Booking</th>
                                <th>Pelanggan</th>
                                <th>Cleaner</th>
                                <th>Layanan</th>
                                <th>Jadwal Layanan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="bookingSiapBody">
                            <?php if (!empty($booking_siap)): ?>
                                <?php foreach ($booking_siap as $b): ?>
                                    <tr class="booking-siap-row" data-id="<?= $b['id_booking'] ?>" onclick="toggleRow(this, event)">
                                        <td onclick="event.stopPropagation()">
                                            <input type="checkbox" class="bookingCheckbox" value="<?= $b['id_booking'] ?>" onchange="updateSelectedCount()">
                                        </td>
                                        <td><span class="id-badge"><?= esc($b['id_booking']) ?></span></td>
                                        <td><?= esc($b['nama_pelanggan']) ?></td>
                                        <td><?= esc($b['nama_cleaner'] ?? '-') ?></td>
                                        <td>
                                            <?php if (!empty($b['detail_layanan']) && is_array($b['detail_layanan'])): ?>
                                                <?php foreach ($b['detail_layanan'] as $dl): ?>
                                                    <span class="layanan-chip">
                                                        <i class="material-icons-two-tone" style="font-size:12px">cleaning_services</i>
                                                        <?= esc($dl['nama_layanan']) ?> x<?= $dl['jumlah'] ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <span class="layanan-chip">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="date-chip">
                                                <i class="material-icons-two-tone">event</i>
                                                <?= date('d M Y, H:i', strtotime($b['jadwal_layanan'])) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="status-badge menunggu">
                                                <span class="dot"></span>
                                                Menunggu
                                            </span>
                                        </td>
                                        <td onclick="event.stopPropagation()">
                                            <form action="<?= base_url('simpantugascleaner') ?>" method="post" style="display:inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id_booking" value="<?= $b['id_booking'] ?>">
                                                <button type="submit" class="btn-act konversi" title="Jadikan Tugas">
                                                    <i class="material-icons-two-tone" style="font-size:16px">assignment_add</i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state"><i class="material-icons-two-tone">check_circle</i>
                                            <p>Semua booking sudah ditugaskan</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="cf-card-header" style="border-top:1px solid var(--cf-border)">
                    <span>Terpilih: <strong id="selectedCount">0</strong> booking</span>
                    <button class="btn-tambah btn-success" onclick="konversiMassal()">
                        <i class="material-icons-two-tone">assignment_add</i> Konversi ke Tugas
                    </button>
                </div>
            </div>

            <!-- ========== DAFTAR TUGAS CLEANER ========== -->
            <div class="cf-card">
                <div class="cf-card-header">
                    <h6>
                        <i class="material-icons-two-tone">cleaning_services</i>
                        Tugas Cleaner
                    </h6>
                    <div class="d-flex gap-2 align-items-center flex-wrap">
                        <div class="search-wrap">
                            <i class="material-icons-two-tone search-icon">search</i>
                            <input type="text" id="searchTugas" placeholder="Cari tugas..." onkeyup="filterTugas()">
                        </div>
                        <select id="statusFilter" class="filter-select" onchange="filterTugasByStatus()">
                            <option value="all">Semua Status</option>
                            <option value="menunggu">Menunggu</option>
                            <option value="diproses">Diproses</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                </div>
                <div class="cf-table-wrap">
                    <table class="cf-table">
                        <thead>
                            <tr>
                                <th style="width:48px">#</th>
                                <th>ID Booking</th>
                                <th>Pelanggan</th>
                                <th>Cleaner</th>
                                <th>Layanan</th>
                                <th>Jadwal Layanan</th>
                                <th>Alamat</th>
                                <th>Status</th>
                                <th style="text-align:center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tugasBody">
                            <?php if (!empty($tugas)): ?>
                                <?php foreach ($tugas as $i => $t): ?>
                                    <?php
                                    $status = strtolower($t['status'] ?? 'menunggu');
                                    $statusMap = [
                                        'menunggu' => ['label' => 'Menunggu', 'class' => 'menunggu'],
                                        'diproses' => ['label' => 'Diproses', 'class' => 'diproses'],
                                        'selesai' => ['label' => 'Selesai', 'class' => 'selesai'],
                                    ];
                                    $st = $statusMap[$status] ?? ['label' => ucfirst($status), 'class' => 'menunggu'];
                                    ?>
                                    <tr>
                                        <td><span class="row-num"><?= $i + 1 ?></span></td>
                                        <td><span class="id-badge"><?= esc($t['id_booking']) ?></span></td>
                                        <td><?= esc($t['nama_pelanggan']) ?></td>
                                        <td><?= esc($t['nama_cleaner'] ?? '-') ?></td>
                                        <td>
                                            <?php if (!empty($t['detail_layanan']) && is_array($t['detail_layanan'])): ?>
                                                <?php foreach ($t['detail_layanan'] as $dl): ?>
                                                    <span class="layanan-chip">
                                                        <i class="material-icons-two-tone" style="font-size:12px">cleaning_services</i>
                                                        <?= esc($dl['nama_layanan']) ?> x<?= $dl['jumlah'] ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <span class="layanan-chip">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="date-chip">
                                                <i class="material-icons-two-tone">event</i>
                                                <?= date('d M Y, H:i', strtotime($t['jadwal_layanan'])) ?>
                                            </span>
                                        </td>
                                        <td><?= esc($t['alamat'] ?? '-') ?></td>
                                        <td>
                                            <span class="status-badge <?= $st['class'] ?>">
                                                <span class="dot"></span>
                                                <?= $st['label'] ?>
                                            </span>
                                        </td>
                                        <td style="text-align:center">
                                            <button class="btn-act view" onclick="detailTugas(<?= $t['id_booking'] ?>)" title="Detail">
                                                <i class="material-icons-two-tone">visibility</i>
                                            </button>
                                            <button class="btn-act edit" onclick="editStatusTugas(<?= $t['id_booking'] ?>, '<?= $t['status'] ?>')" title="Edit Status">
                                                <i class="material-icons-two-tone">edit</i>
                                            </button>
                                            <form action="<?= base_url('hpstugascleaner') ?>" method="post" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id_booking" value="<?= $t['id_booking'] ?>">
                                                <button type="submit" class="btn-act hapus" title="Hapus">
                                                    <i class="material-icons-two-tone">delete</i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9">
                                        <div class="empty-state"><i class="material-icons-two-tone">assignment</i>
                                            <p>Belum ada tugas cleaner</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Edit Status -->
    <div class="cf-modal-overlay" id="modalEdit">
        <div class="cf-modal">
            <div class="cf-modal-header">
                <h5>
                    <div class="modal-icon-wrap" style="background:#fffbeb;color:var(--cf-warning)">
                        <i class="material-icons-two-tone">edit</i>
                    </div>
                    Edit Status Tugas
                </h5>
                <button class="btn-close-cf" onclick="closeModal('modalEdit')">
                    <i class="material-icons-two-tone">close</i>
                </button>
            </div>
            <form action="<?= base_url('edittugascleaner') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id_booking" id="editIdBooking">
                <div class="cf-modal-body">
                    <div class="cf-form-group">
                        <label class="cf-label">Status <span class="req">*</span></label>
                        <select name="status" id="editStatus" class="cf-select" required>
                            <option value="menunggu">Menunggu</option>
                            <option value="diproses">Diproses</option>
                            <option value="selesai">Selesai</option>
                        </select>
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

    <!-- Modal Detail Tugas (DENGAN PERHITUNGAN DISKON) -->
    <div class="cf-modal-overlay" id="modalDetail">
        <div class="cf-modal" style="max-width: 600px;">
            <div class="cf-modal-header">
                <h5>
                    <div class="modal-icon-wrap" style="background:#eff6ff;color:var(--cf-primary)">
                        <i class="material-icons-two-tone">visibility</i>
                    </div>
                    Detail Tugas
                </h5>
                <button class="btn-close-cf" onclick="closeModal('modalDetail')">
                    <i class="material-icons-two-tone">close</i>
                </button>
            </div>
            <div class="cf-modal-body" id="detailContent"></div>
            <div class="cf-modal-footer">
                <button type="button" class="btn-cf btn-cf-secondary" onclick="closeModal('modalDetail')">
                    Tutup
                </button>
            </div>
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

        // Toast Notification
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = 'toast-notification';
            const icon = type === 'success' ? 'check_circle' : 'error';
            const color = type === 'success' ? 'success' : 'error';
            toast.innerHTML = `
                <div class="toast-content">
                    <div class="toast-icon ${color}"><i class="material-icons-two-tone">${icon}</i></div>
                    <div class="toast-message">${message}</div>
                    <button class="toast-close" onclick="this.closest('.toast-notification').remove()">
                        <i class="material-icons-two-tone">close</i>
                    </button>
                </div>
                <div class="toast-progress"><div class="toast-progress-bar ${color}"></div></div>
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

        <?php if (session()->getFlashdata('pesan')): ?>
            showToast('<?= addslashes(session()->getFlashdata('pesan')) ?>', 'success');
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            showToast('<?= addslashes(session()->getFlashdata('error')) ?>', 'error');
        <?php endif; ?>

        // Modal functions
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

        // Konversi massal
        function konversiMassal() {
            const selected = [];
            document.querySelectorAll('.bookingCheckbox:checked').forEach(cb => selected.push(cb.value));

            if (selected.length === 0) {
                showToast('Pilih minimal satu booking!', 'error');
                return;
            }

            if (!confirm(`Konversi ${selected.length} booking menjadi tugas?`)) return;

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= base_url("simpantugasmassal") ?>';

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '<?= csrf_token() ?>';
            csrfInput.value = '<?= csrf_hash() ?>';
            form.appendChild(csrfInput);

            // Kirim semua ID sekaligus sebagai array
            selected.forEach(id_booking => {
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'id_booking[]';
                idInput.value = id_booking;
                form.appendChild(idInput);
            });

            document.body.appendChild(form);
            form.submit();
        }

        function toggleSelectAll() {
            const selectAll = document.getElementById('selectAllBooking');
            const checkboxes = document.querySelectorAll('.bookingCheckbox');
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
            updateSelectedCount();
        }

        function toggleRow(row, event) {
            const cb = row.querySelector('.bookingCheckbox');
            if (cb) {
                cb.checked = !cb.checked;
                row.classList.toggle('selected', cb.checked);
                updateSelectedCount();
            }
        }

        function updateSelectedCount() {
            const count = document.querySelectorAll('.bookingCheckbox:checked').length;
            document.getElementById('selectedCount').textContent = count;
        }

        function filterBooking() {
            const term = document.getElementById('searchBooking').value.toLowerCase();
            document.querySelectorAll('#bookingSiapBody tr').forEach(row => {
                if (row.querySelector('.empty-state') || row.querySelector('td')?.colSpan) return;
                row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
        }

        function filterTugas() {
            const term = document.getElementById('searchTugas').value.toLowerCase();
            document.querySelectorAll('#tugasBody tr').forEach(row => {
                if (row.querySelector('.empty-state') || row.querySelector('td')?.colSpan) return;
                row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
            updateStats();
        }

        function filterTugasByStatus() {
            const status = document.getElementById('statusFilter').value;
            document.querySelectorAll('#tugasBody tr').forEach(row => {
                if (row.querySelector('.empty-state') || row.querySelector('td')?.colSpan) return;
                const statusCell = row.querySelector('td:nth-child(8) .status-badge');
                if (status === 'all') {
                    row.style.display = '';
                } else {
                    const statusText = statusCell?.textContent.toLowerCase().trim();
                    row.style.display = statusText === status ? '' : 'none';
                }
            });
            updateStats();
        }

        function editStatusTugas(id, status) {
            document.getElementById('editIdBooking').value = id;
            document.getElementById('editStatus').value = status;
            openModal('modalEdit');
        }

        // Tambahkan fungsi helper di awal script
        function formatRupiah(angka) {
            // Konversi ke integer, lalu format dengan titik sebagai pemisah ribuan
            let number = Math.round(angka);
            return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function detailTugas(id) {
            fetch('<?= base_url("gettugascleaner/") ?>' + id)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const d = data.data;
                        let layananHtml = '';

                        if (d.detail_layanan && d.detail_layanan.length > 0) {
                            layananHtml = '<ul class="list-layanan">';
                            d.detail_layanan.forEach(item => {
                                if (d.ada_diskon) {
                                    // Tampilkan dengan diskon
                                    layananHtml += `
                                <li>
                                    <span class="layanan-name">${item.nama_layanan} x ${item.jumlah}</span>
                                    <span class="layanan-price">
                                        <span class="price-strike">Rp ${formatRupiah(item.subtotal_asli)}</span>
                                        <span class="price-discount">Rp ${formatRupiah(item.subtotal_setelah_diskon)}</span>
                                    </span>
                                </li>
                            `;
                                } else {
                                    // Tidak ada diskon
                                    layananHtml += `
                                <li>
                                    <span class="layanan-name">${item.nama_layanan} x ${item.jumlah}</span>
                                    <span class="layanan-price">Rp ${formatRupiah(item.subtotal_asli)}</span>
                                </li>
                            `;
                                }
                            });
                            layananHtml += '</ul>';
                        } else {
                            layananHtml = '<p class="text-muted">Tidak ada detail layanan</p>';
                        }

                        // Tampilkan total pembayaran dengan diskon jika ada
                        let totalHtml = '';
                        if (d.ada_diskon) {
                            totalHtml = `
                        <div style="margin-top:14px; padding-top:14px; border-top:1px solid var(--cf-border)">
                            <strong>Total Pembayaran:</strong><br>
                            <span class="price-strike" style="font-size:0.9rem;">Rp ${formatRupiah(d.total_asli)}</span>
                            <span style="font-size:1.1rem; font-weight:700; color:var(--cf-primary)">Rp ${formatRupiah(d.total_setelah_diskon)}</span>
                            <span class="discount-badge"><i class="material-icons-two-tone" style="font-size:12px">local_offer</i> Hemat ${d.persen_diskon}%</span>
                        </div>
                    `;
                        } else {
                            totalHtml = `
                        <div style="margin-top:14px; padding-top:14px; border-top:1px solid var(--cf-border)">
                            <strong>Total Pembayaran:</strong><br>
                            <span style="font-size:1.1rem; font-weight:700; color:var(--cf-primary)">Rp ${formatRupiah(d.total_setelah_diskon)}</span>
                        </div>
                    `;
                        }

                        document.getElementById('detailContent').innerHTML = `
                    <div style="margin-bottom:14px">
                        <strong>ID Booking:</strong><br>
                        <span class="id-badge">${d.id_booking}</span>
                    </div>
                    <div style="margin-bottom:14px">
                        <strong>Pelanggan:</strong><br>
                        ${d.nama_pelanggan}
                    </div>
                    <div style="margin-bottom:14px">
                        <strong>Cleaner:</strong><br>
                        ${d.nama_cleaner || '-'}
                    </div>
                    <div style="margin-bottom:14px">
                        <strong>Detail Layanan:</strong><br>
                        ${layananHtml}
                    </div>
                    <div style="margin-bottom:14px">
                        <strong>Jadwal Layanan:</strong><br>
                        <span class="date-chip"><i class="material-icons-two-tone">schedule</i>${new Date(d.jadwal_layanan).toLocaleString('id-ID')}</span>
                    </div>
                    <div style="margin-bottom:14px">
                        <strong>Alamat:</strong><br>
                        ${d.alamat || '-'}
                    </div>
                    <div>
                        <strong>Status:</strong><br>
                        <span class="status-badge ${d.status}">
                            <span class="dot"></span>
                            ${d.status === 'menunggu' ? 'Menunggu' : d.status === 'diproses' ? 'Diproses' : 'Selesai'}
                        </span>
                    </div>
                    ${totalHtml}
                `;
                        openModal('modalDetail');
                    } else {
                        showToast(data.message || 'Gagal mengambil detail tugas', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Gagal mengambil detail tugas', 'error');
                });
        }

        // Update statistik
        function updateStats() {
            let menunggu = 0,
                diproses = 0,
                selesai = 0;
            document.querySelectorAll('#tugasBody tr').forEach(row => {
                const badge = row.querySelector('.status-badge');
                if (!badge) return;
                if (badge.classList.contains('menunggu')) menunggu++;
                else if (badge.classList.contains('diproses')) diproses++;
                else if (badge.classList.contains('selesai')) selesai++;
            });

            const statTotal = document.querySelector('.stat-icon.blue + div .stat-value');
            const statMenunggu = document.querySelector('.stat-icon.amber + div .stat-value');
            const statDiproses = document.querySelector('.stat-icon.purple + div .stat-value');
            const statSelesai = document.querySelector('.stat-icon.green + div .stat-value');

            if (statTotal) statTotal.textContent = menunggu + diproses + selesai;
            if (statMenunggu) statMenunggu.textContent = menunggu;
            if (statDiproses) statDiproses.textContent = diproses;
            if (statSelesai) statSelesai.textContent = selesai;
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