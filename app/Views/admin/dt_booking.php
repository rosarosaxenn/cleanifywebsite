<!doctype html>
<html lang="id">

<head>
    <title>Data Booking</title>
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
            --cf-amber: #f59e0b;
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

        /* Stat cards */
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

        /* Main card */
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

        .cf-table tbody tr {
            transition: background .14s;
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

        .ref-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: .8rem;
            color: #475569;
            background: #f8fafc;
            border: 1px solid var(--cf-border);
            border-radius: 6px;
            padding: 2px 8px;
            font-weight: 500;
        }

        /* Date style */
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

        /* Status badge */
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

        .status-badge.proses {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .status-badge.selesai {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .status-badge.batal {
            background: #fff5f5;
            color: #dc2626;
            border: 1px solid #fecaca;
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

        .status-badge.proses .dot {
            background: #3b82f6;
        }

        .status-badge.selesai .dot {
            background: #22c55e;
        }

        .status-badge.batal .dot {
            background: #ef4444;
        }

        /* Total */
        .total-text {
            font-size: .85rem;
            font-weight: 700;
            color: var(--cf-text);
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

        /* Detail button */
        .btn-detail {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            background: #f1f5f9;
            color: var(--cf-text);
            border-radius: 6px;
            font-size: .75rem;
            cursor: pointer;
            transition: all .15s;
            border: 1px solid var(--cf-border);
        }

        .btn-detail:hover {
            background: #e2e8f0;
            transform: scale(1.02);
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
            max-width: 700px;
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
            flex-shrink: 0;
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

        .cf-input,
        .cf-textarea,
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
        }

        .cf-input:focus,
        .cf-textarea:focus,
        .cf-select:focus {
            border-color: var(--cf-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
            background: #fff;
        }

        .cf-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%2364748b' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 32px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* Detail Item */
        .detail-item {
            background: #f8fafc;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 12px;
            border: 1px solid var(--cf-border);
            transition: all .15s;
        }

        .detail-item:hover {
            border-color: var(--cf-primary);
            background: #fff;
        }

        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px dashed var(--cf-border);
        }

        .detail-title {
            font-weight: 600;
            font-size: .8rem;
            color: var(--cf-text);
        }

        /* List Layanan */
        .list-layanan {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .list-layanan li {
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            font-size: .85rem;
        }

        .list-layanan li:last-child {
            border-bottom: none;
        }

        .layanan-name {
            color: var(--cf-text);
        }

        .layanan-price {
            font-weight: 600;
            color: var(--cf-primary);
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
            margin: 0 auto 16px;
        }

        .delete-icon-wrap i {
            font-size: 32px !important;
            color: var(--cf-danger) !important;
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

        .cf-helper {
            font-size: .75rem;
            color: var(--cf-text-muted);
            margin-top: 4px;
        }

        .cleaner-option.sibuk {
            background: #fff5f5 !important;
            border-color: #fecaca !important;
            opacity: 0.65;
            cursor: not-allowed;
            pointer-events: none;
        }

        .cleaner-option.sibuk label {
            cursor: not-allowed;
            color: #94a3b8;
        }

        .cleaner-option.tersedia {
            background: #f0fdf4 !important;
            border-color: #bbf7d0 !important;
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
                    <li class="pc-item"><a href="<?= base_url('tugas-cleaner') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">assignment</i></span><span class="pc-mtext">Daftar Tugas Cleaner</span></a></li>
                    <li class="pc-item pc-active"><a href="<?= base_url('booking') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">event_note</i></span><span class="pc-mtext">Data Booking</span></a></li>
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
                                <h5 class="mb-0">Data Booking</h5>
                            </div>
                        </div>
                        <div class="col-sm-auto">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Laporan</a></li>
                                <li class="breadcrumb-item" aria-current="page">Data Booking</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stat Cards -->
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-lg-4">
                    <div class="stat-card">
                        <div class="stat-icon blue"><i class="material-icons-two-tone">event_note</i></div>
                        <div>
                            <div class="stat-value" id="statTotal"><?= count($booking) ?></div>
                            <div class="stat-label">Total Booking</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="material-icons-two-tone">check_circle</i></div>
                        <div>
                            <div class="stat-value" id="statSelesai">0</div>
                            <div class="stat-label">Selesai</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="stat-card">
                        <div class="stat-icon amber"><i class="material-icons-two-tone">hourglass_top</i></div>
                        <div>
                            <div class="stat-value" id="statProses">0</div>
                            <div class="stat-label">Sedang Diproses</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="stat-card">
                        <div class="stat-icon amber"><i class="material-icons-two-tone">timelapse</i></div>
                        <div>
                            <div class="stat-value" id="statMenunggu">0</div>
                            <div class="stat-label">Menunggu</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="stat-card">
                        <div class="stat-icon amber"><i class="material-icons-two-tone">cancel</i></div>
                        <div>
                            <div class="stat-value" id="statBatal">0</div>
                            <div class="stat-label">Batal</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="cf-card">
                <div class="cf-card-header">
                    <div>
                        <h6>
                            <i class="material-icons-two-tone" style="font-size:18px;vertical-align:middle;margin-right:6px;color:var(--cf-primary)">event_note</i>
                            Daftar Booking
                        </h6>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <div class="search-wrap">
                            <i class="material-icons-two-tone search-icon">search</i>
                            <input type="text" id="searchInput" placeholder="Cari booking..." oninput="filterTable()">
                        </div>
                    </div>
                </div>

                <div class="cf-table-wrap">
                    <table class="cf-table" id="tabelBooking">
                        <thead>
                            <tr>
                                <th style="width:48px">#</th>
                                <th>ID Booking</th>
                                <th>Pelanggan</th>
                                <th>Cleaner</th>
                                <th>Tanggal Booking</th>
                                <th>Jadwal Layanan</th>
                                <th>Detail Layanan</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Poin Didapat</th>
                                <th>Jenis Diskon</th>
                                <th>Diskon Persen</th>
                                <th style="text-align:center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <?php if (!empty($booking)): ?>
                                <?php foreach ($booking as $i => $b): ?>
                                    <?php
                                    $status = strtolower($b['status'] ?? 'menunggu');
                                    $statusMap = [
                                        'menunggu' => ['label' => 'Menunggu', 'class' => 'menunggu'],
                                        'diproses' => ['label' => 'Diproses', 'class' => 'proses'],
                                        'selesai' => ['label' => 'Selesai', 'class' => 'selesai'],
                                        'batal' => ['label' => 'Batal', 'class' => 'batal'],
                                    ];
                                    $st = $statusMap[$status] ?? ['label' => ucfirst($status), 'class' => 'menunggu'];

                                    $jumlahLayanan = isset($b['detail']) ? count($b['detail']) : 0;
                                    ?>
                                    <tr>
                                        <td><span class="row-num"><?= $i + 1 ?></span></td>
                                        <td><span class="id-badge"><?= esc($b['id_booking']) ?></span></td>
                                        <td>
                                            <span class="ref-chip">
                                                <i class="material-icons-two-tone" style="font-size:13px">person</i>
                                                <?= esc($b['nama_pelanggan'] ?? $b['id_pelanggan']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="ref-chip">
                                                <i class="material-icons-two-tone" style="font-size:13px">cleaning_services</i>
                                                <?= esc($b['nama_cleaner'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <!-- TANGGAL BOOKING - DIUBAH JADI FORMAT D M Y, H:i -->
                                        <td>
                                            <span class="date-chip">
                                                <i class="material-icons-two-tone">event</i>
                                                <?= date('d M Y, H:i', strtotime($b['tanggal_booking'])) ?>
                                            </span>
                                        </td>
                                        <!-- JADWAL LAYANAN - DIUBAH JADI FORMAT D M Y, H:i -->
                                        <td>
                                            <span class="date-chip">
                                                <i class="material-icons-two-tone">schedule</i>
                                                <?= date('d M Y, H:i', strtotime($b['jadwal_layanan'])) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn-detail" onclick="showDetailLayanan(<?= $b['id_booking'] ?>, event)">
                                                <i class="material-icons-two-tone" style="font-size:14px">list_alt</i>
                                                <?= isset($b['detail']) ? count($b['detail']) : 0 ?> Layanan
                                            </button>
                                        </td>
                                        <td>
                                            <?php if ($status === 'batal'): ?>
                                                <?php
                                                // Cek apakah booking ini memiliki refund
                                                $db = \Config\Database::connect();
                                                $pembayaran = $db->table('tbl_pembayaran')
                                                    ->where('id_booking', $b['id_booking'])
                                                    ->get()
                                                    ->getRowArray();
                                                $isRefund = ($pembayaran && $pembayaran['refund_status'] === 'sudah');
                                                ?>
                                                <?php if ($isRefund): ?>
                                                    <span class="status-badge batal" style="background:#e0f2fe; color:#0369a1; border-color:#bae6fd;">
                                                        <span class="dot" style="background:#0284c7;"></span>
                                                        Dibatalkan (Refund)
                                                    </span>
                                                <?php else: ?>
                                                    <span class="status-badge batal">
                                                        <span class="dot"></span>
                                                        Dibatalkan (Dana Hangus)
                                                    </span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="status-badge <?= $st['class'] ?>">
                                                    <span class="dot"></span>
                                                    <?= $st['label'] ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="total-text">Rp <?= number_format($b['total'], 0, ',', '.') ?></span>
                                        </td>
                                        <td>
                                            <span style="font-size:.85rem; font-weight:600; color:#7c3aed;">
                                                <?= number_format($b['poin_didapat'], 0, ',', '.') ?> poin
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (!empty($b['jenis_diskon'])): ?>
                                                <span style="
            display:inline-flex; align-items:center; gap:4px;
            font-size:.75rem; font-weight:700; padding:3px 10px;
            border-radius:20px;
            <?= $b['jenis_diskon'] === 'first_order'
                                                    ? 'background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe;'
                                                    : 'background:#f5f3ff; color:#7c3aed; border:1px solid #ddd6fe;' ?>
        ">
                                                    <?= $b['jenis_diskon'] === 'first_order' ? '🎁 First Order' : '⭐ Reward' ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color:#cbd5e1; font-size:.8rem;">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($b['diskon_persen'] > 0): ?>
                                                <span style="
            display:inline-flex; align-items:center;
            font-size:.85rem; font-weight:700;
            color:#16a34a;
        ">
                                                    <?= $b['diskon_persen'] ?>%
                                                </span>
                                            <?php else: ?>
                                                <span style="color:#cbd5e1; font-size:.8rem;">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align:center">
                                            <button class="btn-act edit" title="Edit"
                                                onclick="openEditModal(
                                                    '<?= esc($b['id_booking']) ?>',
                                                    '<?= esc($b['id_pelanggan']) ?>',
                                                    '<?= esc($b['id_cleaner']) ?>',
                                                    '<?= esc($b['tanggal_booking']) ?>',
                                                    '<?= esc($b['jadwal_layanan']) ?>',
                                                    '<?= esc($b['status']) ?>'
                                                )">
                                                <i class="material-icons-two-tone">edit</i>
                                            </button>
                                            <button class="btn-act hapus" title="Hapus"
                                                onclick="openDeleteModal('<?= esc($b['id_booking']) ?>')">
                                                <i class="material-icons-two-tone">delete</i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr id="emptyRow">
                                    <td colspan="10">
                                        <div class="empty-state">
                                            <i class="material-icons-two-tone">event_note</i>
                                            <p>Belum ada data booking.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (!empty($booking)): ?>
                    <div class="cf-pagination">
                        <span>Menampilkan <strong><?= count($booking) ?></strong> booking</span>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <!-- MODAL EDIT BOOKING - TANPA TABEL BARU -->
    <div class="cf-modal-overlay" id="modalEdit">
        <div class="cf-modal">
            <div class="cf-modal-header">
                <h5>
                    <div class="modal-icon-wrap edit"><i class="material-icons-two-tone">edit</i></div>
                    Edit Booking
                </h5>
                <button class="btn-close-cf" onclick="closeModal('modalEdit')">
                    <i class="material-icons-two-tone">close</i>
                </button>
            </div>
            <form action="<?= base_url('editdtbooking') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id_booking" id="editId">
                <div class="cf-modal-body">

                    <div class="form-grid-2">
                        <div class="cf-form-group">
                            <label class="cf-label">Pelanggan <span class="req">*</span></label>
                            <select name="id_pelanggan" id="editPelanggan" class="cf-select" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                <?php foreach ($pelanggan as $p): ?>
                                    <option value="<?= $p['id_pelanggan'] ?>">
                                        <?= esc($p['nama_pelanggan']) ?> (ID: <?= $p['id_pelanggan'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- MULTI SELECT CLEANER DENGAN STATUS KETERSEDIAAN -->
                    <div class="cf-form-group">
                        <label class="cf-label">
                            Pilih Cleaner <span class="req">*</span>
                            <span style="font-weight:400; color:var(--cf-text-muted);"> (Bisa pilih lebih dari satu)</span>
                        </label>

                        <!-- Info jadwal yang dipilih -->
                        <div id="infoJadwalCleaner" style="
        display:none; margin-bottom:10px; padding:8px 12px;
        background:#eff6ff; border:1px solid #bfdbfe;
        border-radius:8px; font-size:.8rem; color:#1d4ed8;
    ">
                            <i class="material-icons-two-tone" style="font-size:14px;vertical-align:middle;">schedule</i>
                            Menampilkan ketersediaan untuk jadwal: <strong id="infoJadwalText"></strong>
                        </div>

                        <!-- Legend -->
                        <div style="display:flex; gap:16px; margin-bottom:8px; font-size:.75rem;">
                            <span style="display:flex;align-items:center;gap:5px;">
                                <span style="width:10px;height:10px;border-radius:50%;background:#22c55e;display:inline-block;"></span>
                                Tersedia
                            </span>
                            <span style="display:flex;align-items:center;gap:5px;">
                                <span style="width:10px;height:10px;border-radius:50%;background:#ef4444;display:inline-block;"></span>
                                Sudah ada booking
                            </span>
                            <span style="display:flex;align-items:center;gap:5px;">
                                <span style="width:10px;height:10px;border-radius:50%;background:#94a3b8;display:inline-block;"></span>
                                Belum dicek
                            </span>
                        </div>

                        <div class="cleaner-select-container" id="cleanerCheckboxContainer" style="
        max-height: 260px; overflow-y: auto;
        border: 1.5px solid #e2e8f0; border-radius: 9px;
        padding: 8px 12px; background: #fafafa;
        position: relative;
    ">
                            <!-- Overlay loading -->
                            <div id="cleanerLoadingOverlay" style="
            display:none; position:absolute; inset:0;
            background:rgba(255,255,255,.8); border-radius:9px;
            align-items:center; justify-content:center; z-index:10;
            flex-direction:column; gap:8px;
        ">
                                <div style="
                width:28px; height:28px; border:3px solid #e2e8f0;
                border-top-color:var(--cf-primary); border-radius:50%;
                animation: spin .7s linear infinite;
            "></div>
                                <span style="font-size:.75rem; color:var(--cf-text-muted);">Memeriksa ketersediaan...</span>
                            </div>

                            <?php foreach ($cleaner as $c): ?>
                                <div class="cleaner-option" id="cleanerRow_<?= $c['id_cleaner'] ?>" style="
            display:flex; align-items:flex-start; gap:10px;
            padding:8px 10px; border-radius:8px; margin-bottom:4px;
            border:1.5px solid transparent;
            transition: all .2s;
        ">
                                    <input
                                        type="checkbox"
                                        name="id_cleaner[]"
                                        value="<?= $c['id_cleaner'] ?>"
                                        id="cleaner_<?= $c['id_cleaner'] ?>"
                                        style="width:18px;height:18px;cursor:pointer;margin-top:2px;flex-shrink:0;">
                                    <div style="flex:1; min-width:0;">
                                        <label for="cleaner_<?= $c['id_cleaner'] ?>" style="
                    display:flex; align-items:center; gap:8px;
                    cursor:pointer; margin:0; font-size:.85rem; font-weight:500;
                ">
                                            <!-- Dot status -->
                                            <span class="cleaner-status-dot" id="dot_<?= $c['id_cleaner'] ?>" style="
                        width:9px; height:9px; border-radius:50%;
                        background:#94a3b8; flex-shrink:0;
                        transition: background .3s;
                    "></span>
                                            <?= esc($c['nama_cleaner']) ?>
                                        </label>
                                        <!-- Info booking bentrok -->
                                        <div class="cleaner-conflict-info" id="conflictInfo_<?= $c['id_cleaner'] ?>"
                                            style="display:none; margin-top:4px;">
                                        </div>
                                    </div>
                                    <!-- Badge status -->
                                    <span class="cleaner-badge" id="badge_<?= $c['id_cleaner'] ?>" style="
                font-size:.7rem; font-weight:700; padding:2px 8px;
                border-radius:20px; white-space:nowrap; align-self:center;
                background:#f1f5f9; color:#64748b;
                transition: all .3s;
            ">—</span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div style="margin-top:6px; font-size:.75rem; color:var(--cf-text-muted);">
                            <i class="material-icons-two-tone" style="font-size:14px;vertical-align:middle;">info</i>
                            Isi jadwal layanan terlebih dahulu untuk melihat ketersediaan cleaner.
                            Cleaner yang sudah memiliki booking ±2 jam di jadwal tersebut tidak dapat dipilih.
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="cf-form-group">
                            <label class="cf-label">Tanggal Booking <span class="req">*</span></label>
                            <input type="datetime-local" name="tanggal_booking" id="editTanggalBooking" class="cf-input" required>
                        </div>

                        <div class="cf-form-group">
                            <label class="cf-label">Jadwal Layanan <span class="req">*</span></label>
                            <input type="datetime-local" name="jadwal_layanan" id="editJadwalLayanan" class="cf-input" required>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="cf-form-group">
                            <label class="cf-label">Status <span class="req">*</span></label>
                            <select name="status" id="editStatus" class="cf-select" required>
                                <option value="menunggu">Menunggu</option>
                                <option value="diproses">Diproses</option>
                                <option value="selesai">Selesai</option>
                                <option value="batal">Batal</option>
                            </select>
                        </div>
                    </div>

                    <div class="cf-form-group" id="groupDibatalkanOleh" style="display: none;">
                        <label class="cf-label">Dibatalkan Oleh <span class="req">*</span></label>
                        <select name="dibatalkan_oleh" id="dibatalkanOleh" class="cf-select">
                            <option value="">-- Pilih --</option>
                            <option value="admin">Admin</option>
                            <option value="pelanggan">Pelanggan</option>
                        </select>
                    </div>

                    <!-- Detail Layanan Edit -->
                    <div class="cf-form-group">
                        <label class="cf-label">Detail Layanan <span class="req">*</span></label>
                        <div id="editDetailContainer"></div>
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

    <!-- MODAL DETAIL LAYANAN -->
    <div class="cf-modal-overlay" id="modalDetailLayanan">
        <div class="cf-modal" style="max-width: 500px;">
            <div class="cf-modal-header">
                <h5>
                    <div class="modal-icon-wrap" style="background: #eff6ff; color: var(--cf-primary);">
                        <i class="material-icons-two-tone">list_alt</i>
                    </div>
                    Detail Layanan Booking
                </h5>
                <button class="btn-close-cf" onclick="closeModal('modalDetailLayanan')">
                    <i class="material-icons-two-tone">close</i>
                </button>
            </div>
            <div class="cf-modal-body">
                <p><strong>ID Booking:</strong> <span id="detailBookingId"></span></p>
                <div id="detailLayananList"></div>
            </div>
            <div class="cf-modal-footer">
                <button type="button" class="btn-cf btn-cf-secondary" onclick="closeModal('modalDetailLayanan')">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL HAPUS -->
    <div class="cf-modal-overlay" id="modalHapus">
        <div class="cf-modal" style="max-width:420px">
            <div class="cf-modal-header">
                <h5>
                    <div class="modal-icon-wrap" style="background:#fff5f5;color:var(--cf-danger)">
                        <i class="material-icons-two-tone">delete</i>
                    </div>
                    Konfirmasi Hapus
                </h5>
                <button class="btn-close-cf" onclick="closeModal('modalHapus')">
                    <i class="material-icons-two-tone">close</i>
                </button>
            </div>
            <form action="<?= base_url('hpsdtbooking') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id_booking" id="hapusId">
                <div class="cf-modal-body" style="text-align:center;padding-top:28px">
                    <div class="delete-icon-wrap">
                        <i class="material-icons-two-tone">event_busy</i>
                    </div>
                    <p class="delete-confirm-title">Hapus booking ini?</p>
                    <p class="delete-confirm-desc">
                        Booking dengan ID <strong id="hapusIdDisplay">—</strong> akan dihapus secara permanen dan tidak dapat dikembalikan.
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

        /* Toast */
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
                <div class="toast-progress"><div class="toast-progress-bar ${color}"></div></div>`;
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

        /* Modal helpers */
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

        /* Detail Layanan Functions */
        let detailCount = 1;

        function tambahDetail() {
            detailCount++;
            const container = document.getElementById('detailContainer');
            const newDetail = document.createElement('div');
            newDetail.className = 'detail-item';
            newDetail.innerHTML = `
                <div class="detail-header">
                    <span class="detail-title">Layanan ${detailCount}</span>
                    <button type="button" class="btn-act remove-detail" style="padding: 0;" onclick="removeDetail(this)">
                        <i class="material-icons-two-tone" style="font-size: 18px;">delete</i>
                    </button>
                </div>
                <div class="row g-2">
                    <div class="col-md-8">
                        <select name="id_layanan[]" class="cf-select" required onchange="updateTotalSementara()">
                            <option value="">Pilih Layanan</option>
                            <?php foreach ($layanan as $l): ?>
                                <option value="<?= $l['id_layanan'] ?>" data-harga="<?= $l['harga'] ?>">
                                    <?= esc($l['nama_layanan']) ?> - Rp <?= number_format($l['harga'], 0, ',', '.') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="number" name="jumlah[]" class="cf-input" placeholder="Jumlah" value="1" min="1" required onchange="updateTotalSementara()">
                    </div>
                </div>
            `;
            container.appendChild(newDetail);
        }

        function removeDetail(btn) {
            const container = document.getElementById('detailContainer');
            if (container.children.length > 1) {
                btn.closest('.detail-item').remove();
                updateTotalSementara();
                let idx = 1;
                document.querySelectorAll('#detailContainer .detail-item').forEach(item => {
                    item.querySelector('.detail-title').textContent = `Layanan ${idx++}`;
                });
                detailCount = document.querySelectorAll('#detailContainer .detail-item').length;
            } else {
                showToast('Minimal 1 layanan harus dipilih!', 'error');
            }
        }

        function updateTotalSementara() {
            let total = 0;
            document.querySelectorAll('#detailContainer .detail-item').forEach(item => {
                const select = item.querySelector('select[name="id_layanan[]"]');
                const jumlah = item.querySelector('input[name="jumlah[]"]');
                if (select && select.value && jumlah && jumlah.value) {
                    const harga = select.options[select.selectedIndex]?.getAttribute('data-harga') || 0;
                    total += harga * parseInt(jumlah.value);
                }
            });
            document.getElementById('previewTotal').innerHTML = 'Rp ' + total.toLocaleString('id-ID');
        }

        /* Show Detail Layanan */
        /* Show Detail Layanan */
        function showDetailLayanan(id_booking, event) {
            if (event) event.preventDefault();

            // Tampilkan loading terlebih dahulu
            const listContainer = document.getElementById('detailLayananList');
            listContainer.innerHTML = '<p class="text-muted">Memuat data...</p>';
            document.getElementById('detailBookingId').textContent = id_booking;

            // Buka modal dulu
            openModal('modalDetailLayanan');

            // Ambil data dari server
            fetch(`<?= base_url('booking/getDetail/') ?>${id_booking}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Data diterima:', data); // Untuk debugging

                    if (data && data.length > 0) {
                        let html = '<ul class="list-layanan">';
                        let totalSemua = 0;

                        data.forEach(item => {
                            const subtotal = (item.harga || item.harga_satuan) * item.jumlah;
                            totalSemua += subtotal;

                            html += `
                        <li>
                            <span class="layanan-name">
                                <strong>${escapeHtml(item.nama_layanan)}</strong> x ${item.jumlah}
                            </span>
                            <span class="layanan-price">Rp ${subtotal.toLocaleString('id-ID')}</span>
                        </li>
                    `;
                        });

                        html += `
                    <li style="border-top: 2px solid var(--cf-border); margin-top: 8px; padding-top: 12px;">
                        <span class="layanan-name"><strong>Total</strong></span>
                        <span class="layanan-price"><strong>Rp ${totalSemua.toLocaleString('id-ID')}</strong></span>
                    </li>
                `;
                        html += '</ul>';
                        listContainer.innerHTML = html;
                    } else {
                        listContainer.innerHTML = `
                    <div class="empty-state" style="padding: 20px;">
                        <i class="material-icons-two-tone">info</i>
                        <p>Tidak ada detail layanan untuk booking ini.</p>
                    </div>
                `;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    listContainer.innerHTML = `
                <div class="empty-state" style="padding: 20px;">
                    <i class="material-icons-two-tone" style="color: var(--cf-danger);">error</i>
                    <p>Gagal memuat data detail layanan.<br>Silakan coba lagi.</p>
                </div>
            `;
                    showToast('Gagal mengambil data detail', 'error');
                });
        }

        // Helper function untuk menghindari XSS
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }
        /* Edit Functions */
        let editDetailCount = 0;

        /* =====================================================
           CLEANER AVAILABILITY CHECK
           ===================================================== */

        /**
         * Cek ketersediaan cleaner berdasarkan jadwal layanan
         * Dipanggil otomatis saat jadwal berubah atau modal dibuka
         */
        function cekKetersediaanCleaner(jadwalLayanan, idBooking, selectedCleanerIds = []) {
            if (!jadwalLayanan) return;

            // Tampilkan loading overlay
            const overlay = document.getElementById('cleanerLoadingOverlay');
            if (overlay) overlay.style.display = 'flex';

            fetch('<?= base_url('booking/cekKetersediaanCleaner') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>',
                        jadwal_layanan: jadwalLayanan,
                        id_booking: idBooking
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (overlay) overlay.style.display = 'none';

                    if (!data.success) {
                        showToast('Gagal memeriksa ketersediaan cleaner', 'error');
                        return;
                    }

                    // Tampilkan info jadwal
                    const infoBox = document.getElementById('infoJadwalCleaner');
                    const infoText = document.getElementById('infoJadwalText');
                    if (infoBox && infoText) {
                        infoBox.style.display = 'block';
                        infoText.textContent = data.jadwal;
                    }

                    // Update tampilan setiap cleaner
                    data.cleaner.forEach(c => {
                        updateCleanerUI(c, selectedCleanerIds);
                    });
                })
                .catch(err => {
                    if (overlay) overlay.style.display = 'none';
                    console.error('Error cek ketersediaan:', err);
                    showToast('Gagal memeriksa ketersediaan cleaner', 'error');
                });
        }

        /**
         * Update tampilan satu baris cleaner berdasarkan data dari server
         */
        function updateCleanerUI(cleanerData, selectedCleanerIds) {
            const cid = cleanerData.id_cleaner;
            const tersedia = cleanerData.tersedia;

            const row = document.getElementById(`cleanerRow_${cid}`);
            const dot = document.getElementById(`dot_${cid}`);
            const badge = document.getElementById(`badge_${cid}`);
            const checkbox = document.querySelector(`#cleanerCheckboxContainer input[value="${cid}"]`);
            const conflictDiv = document.getElementById(`conflictInfo_${cid}`);

            if (!row || !checkbox) return;

            // Reset class dulu
            row.classList.remove('tersedia', 'sibuk');

            if (tersedia) {
                // ✅ Cleaner tersedia
                row.classList.add('tersedia');
                row.style.pointerEvents = '';
                dot.style.background = '#22c55e';
                badge.style.background = '#dcfce7';
                badge.style.color = '#15803d';
                badge.textContent = '✓ Tersedia';
                checkbox.disabled = false;

                // Restore centang jika sebelumnya dipilih
                if (selectedCleanerIds.includes(String(cid)) || selectedCleanerIds.includes(cid)) {
                    checkbox.checked = true;
                }

                if (conflictDiv) conflictDiv.style.display = 'none';
            } else {
                // ❌ Cleaner sibuk
                row.classList.add('sibuk');
                row.style.pointerEvents = 'none';
                dot.style.background = '#ef4444';
                badge.style.background = '#fee2e2';
                badge.style.color = '#dc2626';
                badge.textContent = '✗ Sibuk';
                checkbox.disabled = true;
                checkbox.checked = false; // Paksa uncheck

                // Tampilkan info booking yang bentrok
                if (conflictDiv && cleanerData.booking_bentrok.length > 0) {
                    let html = '';
                    cleanerData.booking_bentrok.forEach(b => {
                        const statusIcon = {
                            'menunggu': '🟡',
                            'diproses': '🔵',
                            'selesai': '🟢',
                        } [b.status] || '⚪';

                        html += `
                    <div style="
                        font-size:.72rem; color:#dc2626;
                        background:#fff; border:1px solid #fecaca;
                        border-radius:5px; padding:3px 8px; margin-top:3px;
                        display:inline-flex; align-items:center; gap:4px;
                    ">
                        ${statusIcon}
                        Booking #${b.id_booking} — ${b.jadwal_layanan}
                        <span style="
                            background:#fee2e2; border-radius:4px;
                            padding:1px 5px; font-weight:700;
                        ">${b.status}</span>
                    </div>
                `;
                    });
                    conflictDiv.innerHTML = html;
                    conflictDiv.style.display = 'block';
                }
            }
        }

        /* =====================================================
           EDIT MODAL — override fungsi lama
           ===================================================== */
        function openEditModal(id, idPelanggan, currentCleanerIds, tanggalBooking, jadwalLayanan, status) {
            document.getElementById('editId').value = id;
            document.getElementById('editPelanggan').value = idPelanggan;
            document.getElementById('editTanggalBooking').value = tanggalBooking.replace(' ', 'T').substring(0, 16);
            document.getElementById('editJadwalLayanan').value = jadwalLayanan.replace(' ', 'T').substring(0, 16);
            document.getElementById('editStatus').value = status;

            const groupBatal = document.getElementById('groupDibatalkanOleh');
            if (status === 'batal') {
                groupBatal.style.display = 'block';
            } else {
                groupBatal.style.display = 'none';
            }

            // Parse cleaner yang sudah dipilih
            let cleanerArray = [];
            if (currentCleanerIds) {
                try {
                    const parsed = JSON.parse(currentCleanerIds);
                    cleanerArray = Array.isArray(parsed) ? parsed.map(String) : [String(parseInt(parsed))];
                } catch (e) {
                    cleanerArray = String(currentCleanerIds).split(',').map(s => s.trim());
                }
            }
            cleanerArray = cleanerArray.filter(id => id && id !== 'NaN');

            // Reset semua checkbox & tampilan ke default dulu
            document.querySelectorAll('#cleanerCheckboxContainer input[type="checkbox"]').forEach(cb => {
                cb.checked = false;
                cb.disabled = false;
            });
            document.querySelectorAll('#cleanerCheckboxContainer .cleaner-option').forEach(row => {
                row.classList.remove('tersedia', 'sibuk');
            });
            document.querySelectorAll('[id^="badge_"]').forEach(b => {
                b.textContent = '—';
                b.style.background = '#f1f5f9';
                b.style.color = '#64748b';
            });
            document.querySelectorAll('[id^="dot_"]').forEach(d => {
                d.style.background = '#94a3b8';
            });
            document.querySelectorAll('[id^="conflictInfo_"]').forEach(d => {
                d.style.display = 'none';
                d.innerHTML = '';
            });

            // Sembunyikan info jadwal
            const infoBox = document.getElementById('infoJadwalCleaner');
            if (infoBox) infoBox.style.display = 'none';

            // Cek ketersediaan berdasarkan jadwal saat ini
            cekKetersediaanCleaner(jadwalLayanan, id, cleanerArray);

            // Load detail layanan
            loadDetailForEdit(id);

            openModal('modalEdit');
        }

        /* =====================================================
           LISTENER: update ketersediaan saat jadwal diubah
           ===================================================== */
        document.addEventListener('DOMContentLoaded', function() {
            const jadwalInput = document.getElementById('editJadwalLayanan');
            if (jadwalInput) {
                let debounceTimer;
                jadwalInput.addEventListener('change', function() {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(() => {
                        const idBooking = document.getElementById('editId').value;
                        const jadwal = this.value.replace('T', ' ') + ':00';

                        // Uncheck semua cleaner yang disabled dulu, lalu cek ulang
                        document.querySelectorAll('#cleanerCheckboxContainer input[type="checkbox"]').forEach(cb => {
                            cb.disabled = false;
                        });

                        cekKetersediaanCleaner(jadwal, idBooking, []);
                        showToast('Ketersediaan cleaner diperbarui sesuai jadwal baru', 'success');
                    }, 600); // debounce 600ms
                });
            }

            const editStatus = document.getElementById('editStatus');
            if (editStatus) {
                editStatus.addEventListener('change', function() {
                    const groupBatal = document.getElementById('groupDibatalkanOleh');
                    if (this.value === 'batal') {
                        groupBatal.style.display = 'block';
                    } else {
                        groupBatal.style.display = 'none';
                    }
                });
            }
        });

        function loadDetailForEdit(id_booking) {
            fetch(`<?= base_url('booking/getDetail/') ?>${id_booking}`)
                .then(response => response.json())
                .then(data => {
                    const container = document.getElementById('editDetailContainer');
                    container.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach((item, idx) => {
                            addEditDetailItem(item.id_layanan, item.jumlah, idx);
                        });
                        editDetailCount = data.length;
                    } else {
                        addEditDetailItem('', 1, 0);
                        editDetailCount = 1;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    addEditDetailItem('', 1, 0);
                    editDetailCount = 1;
                });
        }

        function addEditDetailItem(selectedLayanan = '', jumlah = 1, index = 0) {
            const container = document.getElementById('editDetailContainer');
            const newDetail = document.createElement('div');
            newDetail.className = 'detail-item';
            newDetail.setAttribute('data-index', index);
            newDetail.innerHTML = `
                <div class="detail-header">
                    <span class="detail-title">Layanan ${index + 1}</span>
                    <button type="button" class="btn-act remove-detail" style="padding: 0;" onclick="removeEditDetail(this)">
                        <i class="material-icons-two-tone" style="font-size: 18px;">delete</i>
                    </button>
                </div>
                <div class="row g-2">
                    <div class="col-md-8">
                        <select name="id_layanan[]" class="cf-select" required>
                            <option value="">Pilih Layanan</option>
                            <?php foreach ($layanan as $l): ?>
                                <option value="<?= $l['id_layanan'] ?>" data-harga="<?= $l['harga'] ?>" ${selectedLayanan == <?= $l['id_layanan'] ?> ? 'selected' : ''}>
                                    <?= esc($l['nama_layanan']) ?> - Rp <?= number_format($l['harga'], 0, ',', '.') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="number" name="jumlah[]" class="cf-input" placeholder="Jumlah" value="${jumlah}" min="1" required>
                    </div>
                </div>
            `;
            container.appendChild(newDetail);
        }

        function removeEditDetail(btn) {
            const container = document.getElementById('editDetailContainer');
            if (container.children.length > 1) {
                btn.closest('.detail-item').remove();
                let idx = 1;
                document.querySelectorAll('#editDetailContainer .detail-item').forEach(item => {
                    item.querySelector('.detail-title').textContent = `Layanan ${idx++}`;
                });
                editDetailCount = document.querySelectorAll('#editDetailContainer .detail-item').length;
            } else {
                showToast('Minimal 1 layanan harus dipilih!', 'error');
            }
        }

        function openDeleteModal(id) {
            document.getElementById('hapusId').value = id;
            document.getElementById('hapusIdDisplay').textContent = id;
            openModal('modalHapus');
        }

        /* Search filter */
        function filterTable() {
            const q = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('#tableBody tr').forEach(row => {
                if (row.id === 'emptyRow') return;
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        }

        /* Set default datetime inputs */
        document.addEventListener('DOMContentLoaded', function() {
            // Set default tanggal booking ke sekarang
            const tanggalBookingInput = document.querySelector('input[name="tanggal_booking"]');
            if (tanggalBookingInput && !tanggalBookingInput.value) {
                const now = new Date();
                now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
                tanggalBookingInput.value = now.toISOString().slice(0, 16);
            }

            // Set default jadwal layanan ke +1 jam dari sekarang
            const jadwalInput = document.querySelector('input[name="jadwal_layanan"]');
            if (jadwalInput && !jadwalInput.value) {
                const later = new Date();
                later.setHours(later.getHours() + 1);
                later.setMinutes(later.getMinutes() - later.getTimezoneOffset());
                jadwalInput.value = later.toISOString().slice(0, 16);
            }
        });

        /* Stat counters */
        window.addEventListener('DOMContentLoaded', () => {
            const rows = document.querySelectorAll('#tableBody tr:not(#emptyRow)');
            let selesai = 0,
                proses = 0,
                menunggu = 0,
                batal = 0,
                totalPendapatan = 0;

            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                const statusEl = cells[7]?.querySelector('.status-badge');
                if (statusEl) {
                    const txt = statusEl.textContent.trim().toLowerCase();
                    if (txt.includes('selesai')) {
                        selesai++;
                        const totalEl = cells[8]?.querySelector('.total-text');
                        if (totalEl) {
                            const raw = totalEl.textContent.replace(/[^\d]/g, '');
                            if (raw) totalPendapatan += parseInt(raw, 10);
                        }
                    }
                    if (txt.includes('proses')) proses++;
                    if (txt.includes('menunggu')) menunggu++;
                    if (txt.includes('batal')) batal++;
                }
            });

            document.getElementById('statSelesai').textContent = selesai;
            document.getElementById('statProses').textContent = proses;
            document.getElementById('statMenunggu').textContent = menunggu;
            document.getElementById('statBatal').textContent = batal;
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