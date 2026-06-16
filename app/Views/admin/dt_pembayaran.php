<!doctype html>
<html lang="id">

<head>
    <title>Data Pembayaran</title>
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

        .stat-icon.purple {
            background: #f5f3ff;
            color: var(--cf-purple);
        }

        .stat-icon.orange {
            background: #fffbeb;
            color: var(--cf-warning);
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

        /* Bank Info Card */
        .bank-info-card {
            background: linear-gradient(135deg, #1e3a5f 0%, #0f2b44 100%);
            border-radius: var(--cf-radius);
            padding: 16px 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            color: white;
        }

        .bank-info-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .bank-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .bank-details h4 {
            margin: 0 0 5px 0;
            font-size: 1rem;
            font-weight: 600;
        }

        .bank-details p {
            margin: 0;
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .bank-account {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 18px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .bank-account .label {
            font-size: 0.7rem;
            opacity: 0.8;
            letter-spacing: 1px;
        }

        .bank-account .number {
            font-size: 1.2rem;
            font-weight: 700;
            font-family: monospace;
            letter-spacing: 2px;
        }

        .copy-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 0.7rem;
            cursor: pointer;
            margin-left: 10px;
            transition: all 0.2s;
        }

        .copy-btn:hover {
            background: rgba(255, 255, 255, 0.3);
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

        /* Method badge */
        .method-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: .75rem;
            font-weight: 600;
        }

        .method-badge.cash {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .method-badge.transfer {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        /* Bukti transfer link */
        .bukti-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--cf-primary);
            text-decoration: none;
            font-size: .75rem;
            font-weight: 500;
        }

        .bukti-link:hover {
            text-decoration: underline;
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
            max-width: 580px;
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
        .cf-select:focus {
            border-color: var(--cf-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
            background: #fff;
        }

        .cf-input.is-invalid,
        .cf-select.is-invalid {
            border-color: var(--cf-danger);
            background: #fff5f5;
        }

        .cf-input-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cf-input-addon {
            background: #f1f5f9;
            padding: 9px 12px;
            border-radius: 9px;
            border: 1px solid var(--cf-border);
            font-weight: 600;
            color: var(--cf-text);
        }

        .cf-invalid-text {
            font-size: .75rem;
            color: var(--cf-danger);
            margin-top: 4px;
            display: none;
        }

        .cf-invalid-text.show {
            display: block;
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

        /* Bank Info in Modal */
        .bank-info-modal {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 16px;
        }

        .bank-info-modal .title {
            font-size: 0.75rem;
            color: #15803d;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .bank-info-modal .bank-name {
            font-weight: 700;
            font-size: 0.9rem;
        }

        .bank-info-modal .account-number {
            font-family: monospace;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* Info Kembalian */
        .info-kembalian {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 16px;
        }

        .info-kembalian .title {
            font-size: 0.75rem;
            color: #15803d;
            font-weight: 600;
            margin-bottom: 5px;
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
                    <li class="pc-item"><a href="<?= base_url('booking') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">event_note</i></span><span class="pc-mtext">Data Booking</span></a></li>
                    <li class="pc-item"><a href="<?= base_url('cleaner') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">cleaning_services</i></span><span class="pc-mtext">Data Cleaner</span></a></li>
                    <li class="pc-item"><a href="<?= base_url('pelanggan') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">people</i></span><span class="pc-mtext">Data Pelanggan</span></a></li>
                    <li class="pc-item pc-active"><a href="<?= base_url('pembayaran') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">payments</i></span><span class="pc-mtext">Pembayaran</span></a></li>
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
                                <h5 class="mb-0">Data Pembayaran</h5>
                            </div>
                        </div>
                        <div class="col-sm-auto">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                                <li class="breadcrumb-item"><a href="#">Laporan</a></li>
                                <li class="breadcrumb-item" aria-current="page">Pembayaran</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stat Cards -->
            <div class="row g-4 mb-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon blue"><i class="material-icons-two-tone">payments</i></div>
                        <div>
                            <div class="stat-value" id="statTotal"><?= count($pembayaran) ?></div>
                            <div class="stat-label">Total Pembayaran</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="material-icons-two-tone">attach_money</i></div>
                        <div>
                            <div class="stat-value" id="statTotalPendapatan">Rp <?= number_format($total_pendapatan ?? 0, 0, ',', '.') ?></div>
                            <div class="stat-label">Total Pendapatan</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon orange"><i class="material-icons-two-tone">payments</i></div>
                        <div>
                            <div class="stat-value" id="statCash">0</div>
                            <div class="stat-label">Cash</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon purple"><i class="material-icons-two-tone">receipt</i></div>
                        <div>
                            <div class="stat-value" id="statTransfer">0</div>
                            <div class="stat-label">Transfer</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="cf-card">
                <div class="cf-card-header">
                    <div>
                        <h6>
                            <i class="material-icons-two-tone" style="font-size:18px;vertical-align:middle;margin-right:6px;color:var(--cf-primary)">receipt</i>
                            Daftar Pembayaran
                        </h6>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <div class="search-wrap">
                            <i class="material-icons-two-tone search-icon">search</i>
                            <input type="text" id="searchInput" placeholder="Cari pembayaran..." oninput="filterTable()">
                        </div>
                    </div>
                </div>

                <div class="cf-table-wrap">
                    <table class="cf-table" id="tabelPembayaran">
                        <thead>
                            <tr>
                                <th style="width:48px">#</th>
                                <th>ID Pembayaran</th>
                                <th>ID Booking</th>
                                <th>Pelanggan</th>
                                <th>Metode Bayar</th>
                                <th>Tanggal Bayar</th>
                                <th>Jumlah Bayar</th>
                                <th>Bukti Transfer</th>
                                <th>Status Bayar</th>
                                <th>Kode Promo</th>
                                <th>Status Refund</th>
                                <th>Tanggal Refund</th>
                                <th>Catatan</th>
                                <th style="text-align:center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <?php if (!empty($pembayaran)): ?>
                                <?php foreach ($pembayaran as $i => $p): ?>
                                    <?php
                                    $metodeClass = $p['metode_bayar'] == 'cash' ? 'cash' : 'transfer';
                                    $metodeIcon = $p['metode_bayar'] == 'cash' ? 'payments' : 'account_balance';
                                    ?>
                                    <tr>
                                        <td><span class="row-num"><?= $i + 1 ?></span></td>
                                        <td><span class="id-badge"><?= esc($p['id_pembayaran']) ?></span></td>
                                        <td><span class="id-badge"><?= esc($p['id_booking']) ?></span></td>
                                        <td><?= esc($p['nama_pelanggan'] ?? '-') ?></td>
                                        <td>
                                            <span class="method-badge <?= $metodeClass ?>">
                                                <i class="material-icons-two-tone" style="font-size:14px"><?= $metodeIcon ?></i>
                                                <?= ucfirst($p['metode_bayar']) ?>
                                            </span>
                                        </td>
                                        <td><?= date('d M Y, H:i', strtotime($p['tanggal_bayar'])) ?></td>
                                        <td><span class="total-text">Rp <?= number_format($p['jumlah_bayar'], 0, ',', '.') ?></span></td>
                                        <td>
                                            <?php if ($p['metode_bayar'] == 'transfer' && !empty($p['bukti_transfer'])): ?>
                                                <a href="<?= base_url('pembayaran/download/' . $p['bukti_transfer']) ?>" class="bukti-link" target="_blank">
                                                    <i class="material-icons-two-tone">image</i> Lihat Bukti
                                                </a>
                                            <?php elseif ($p['metode_bayar'] == 'transfer'): ?>
                                                <span style="color:#cbd5e1; font-size:12px;">Tidak ada bukti</span>
                                            <?php else: ?>
                                                <span style="color:#cbd5e1; font-size:12px;">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($p['booking_status'] === 'batal'): ?>
                                                <span style="display:inline-flex; align-items:center; gap:5px; font-size:.75rem; font-weight:700; padding:4px 10px; border-radius:20px; background:#fef2f2; color:#dc2626; border:1px solid #fecaca;">
                                                    <span style="width:6px;height:6px;border-radius:50%;background:#dc2626;flex-shrink:0;"></span>
                                                    Batal
                                                </span>
                                            <?php elseif (($p['status_bayar'] ?? 'belum_bayar') === 'lunas'): ?>
                                                <span style="display:inline-flex; align-items:center; gap:5px; font-size:.75rem; font-weight:700; padding:4px 10px; border-radius:20px; background:#f0fdf4; color:#15803d; border:1px solid #bbf7d0;">
                                                    <span style="width:6px;height:6px;border-radius:50%;background:#22c55e;flex-shrink:0;"></span>
                                                    Lunas
                                                </span>
                                            <?php else: ?>
                                                <span style="display:inline-flex; align-items:center; gap:5px; font-size:.75rem; font-weight:700; padding:4px 10px; border-radius:20px; background:#fffbeb; color:#b45309; border:1px solid #fde68a;">
                                                    <span style="width:6px;height:6px;border-radius:50%;background:#f59e0b;flex-shrink:0;"></span>
                                                    Belum Bayar
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Kode Promo -->
                                        <td>
                                            <?php if (!empty($p['kode_promo'])): ?>
                                                <span style="display:inline-flex; align-items:center; gap:4px; font-size:.8rem; font-weight:600; padding:3px 10px; border-radius:6px; background:#f5f3ff; color:#7c3aed; border:1px solid #ddd6fe; font-family:monospace;">
                                                    🏷️ <?= esc($p['kode_promo']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color:#cbd5e1; font-size:.8rem;">—</span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Status Refund -->
                                        <td>
                                            <?php if ($p['refund_status'] === 'sudah'): ?>
                                                <span style="display:inline-flex;align-items:center;gap:5px;font-size:.75rem;font-weight:700;
            padding:4px 10px;border-radius:20px;background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;">
                                                    <span style="width:6px;height:6px;border-radius:50%;background:#3b82f6;flex-shrink:0;"></span>
                                                    Sudah Direfund
                                                </span>
                                            <?php else: ?>
                                                <span style="display:inline-flex;align-items:center;gap:5px;font-size:.75rem;font-weight:700;
            padding:4px 10px;border-radius:20px;background:#f8fafc;color:#64748b;border:1px solid #e2e8f0;">
                                                    <span style="width:6px;height:6px;border-radius:50%;background:#94a3b8;flex-shrink:0;"></span>
                                                    Tidak
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?= !empty($p['refund_tanggal']) ? date('d M Y', strtotime($p['refund_tanggal'])) : '<span style="color:#cbd5e1;font-size:.8rem;">—</span>' ?>
                                        </td>

                                        <td>
                                            <?= !empty($p['refund_catatan'])
                                                ? '<span style="font-size:.8rem;">' . esc($p['refund_catatan']) . '</span>'
                                                : '<span style="color:#cbd5e1;font-size:.8rem;">—</span>' ?>
                                        </td>

                                        <td style="text-align:center">
                                            <button class="btn-act edit" title="Edit"
                                                onclick="openEditModal(
            '<?= esc($p['id_pembayaran']) ?>',
            '<?= esc($p['id_booking']) ?>',
            '<?= esc($p['metode_bayar']) ?>',
            '<?= esc($p['tanggal_bayar']) ?>',
            '<?= esc($p['jumlah_bayar']) ?>',
            '<?= addslashes($p['bukti_transfer']) ?>',
            '<?= esc($p['status_bayar'] ?? 'belum_bayar') ?>',
            '<?= esc($p['booking_status']) ?>'
        )">
                                                <i class="material-icons-two-tone">edit</i>
                                            </button>
                                            <button class="btn-act hapus" title="Hapus"
                                                onclick="openDeleteModal('<?= esc($p['id_pembayaran']) ?>', '<?= esc($p['id_booking']) ?>')">
                                                <i class="material-icons-two-tone">delete</i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr id="emptyRow">
                                    <td colspan="9">
                                        <div class="empty-state">
                                            <i class="material-icons-two-tone">payments</i>
                                            <p>Belum ada data pembayaran.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (!empty($pembayaran)): ?>
                    <div class="cf-pagination">
                        <span>Menampilkan <strong><?= count($pembayaran) ?></strong> pembayaran</span>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <!-- ===================== MODAL EDIT ===================== -->
    <div class="cf-modal-overlay" id="modalEdit">
        <div class="cf-modal">
            <div class="cf-modal-header">
                <h5>
                    <div class="modal-icon-wrap edit"><i class="material-icons-two-tone">edit</i></div>
                    Edit Pembayaran
                </h5>
                <button class="btn-close-cf" onclick="closeModal('modalEdit')">
                    <i class="material-icons-two-tone">close</i>
                </button>
            </div>
            <form action="<?= base_url('editdtpembayaran') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="id_pembayaran" id="editId">
                <div class="cf-modal-body">

                    <div class="form-grid-2">
                        <div class="cf-form-group">
                            <label class="cf-label">ID Booking</label>
                            <input type="text" id="editIdBooking" class="cf-input" readonly style="background:#f1f5f9;">
                        </div>

                        <div class="cf-form-group">
                            <label class="cf-label">Metode Bayar <span class="req">*</span></label>
                            <select name="metode_bayar" id="editMetodeBayar" class="cf-select" required>
                                <option value="cash">💰 Cash (Tunai)</option>
                                <option value="transfer">🏦 Transfer Bank</option>
                                <option value="midtrans">💳 Midtrans</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="cf-form-group">
                            <label class="cf-label">Tanggal Bayar <span class="req">*</span></label>
                            <input type="datetime-local" name="tanggal_bayar" id="editTanggalBayar" class="cf-input" required>
                        </div>

                        <div class="cf-form-group">
                            <label class="cf-label">Jumlah Bayar <span class="req">*</span></label>
                            <div class="cf-input-group">
                                <span class="cf-input-addon">Rp</span>
                                <input type="number" name="jumlah_bayar" id="editJumlahBayar" class="cf-input" min="0" required>
                            </div>
                        </div>
                    </div>

                    <div class="cf-form-group" id="editBuktiGroup">
                        <label class="cf-label">Bukti Transfer</label>
                        <div id="editBuktiLama"></div>
                        <input type="file" name="bukti_transfer" id="editBuktiTransfer" class="cf-input" accept="image/*">
                        <div class="cf-helper">Upload bukti baru jika ingin mengganti (max 2MB)</div>
                    </div>

                    <div class="cf-form-group">
                        <label class="cf-label">Status Bayar <span class="req">*</span></label>
                        <select name="status_bayar" id="editStatusBayar" class="cf-select" required>
                            <option value="belum_bayar">Belum Bayar</option>
                            <option value="lunas">Lunas</option>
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

    <!-- ===================== MODAL HAPUS ===================== -->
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
            <form action="<?= base_url('hpsdtpembayaran') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id_pembayaran" id="hapusId">
                <div class="cf-modal-body" style="text-align:center;padding-top:28px">
                    <div class="delete-icon-wrap">
                        <i class="material-icons-two-tone">receipt</i>
                    </div>
                    <p class="delete-confirm-title">Hapus pembayaran ini?</p>
                    <p class="delete-confirm-desc">
                        Pembayaran untuk Booking <strong id="hapusIdBooking">—</strong> akan dihapus secara permanen.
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

        // Toast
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

        // Copy Rekening Function
        function copyRekening(rekening) {
            navigator.clipboard.writeText(rekening).then(() => {
                showToast('Nomor rekening ' + rekening + ' berhasil disalin!', 'success');
            }).catch(() => {
                showToast('Gagal menyalin nomor rekening', 'error');
            });
        }

        function copyRekeningModal(rekening) {
            navigator.clipboard.writeText(rekening).then(() => {
                showToast('Nomor rekening ' + rekening + ' berhasil disalin!', 'success');
            }).catch(() => {
                showToast('Gagal menyalin nomor rekening', 'error');
            });
        }

        // Modal helpers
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

        // Variabel untuk menyimpan total booking yang dipilih
        let selectedTotal = 0;

        // Update total booking saat memilih booking
        function updateTotalBooking() {
            const select = document.getElementById('tambahIdBooking');
            const selectedOption = select.options[select.selectedIndex];
            const infoBox = document.getElementById('infoTotalBooking');
            const displayTotal = document.getElementById('displayTotalBooking');

            if (select.value && selectedOption) {
                selectedTotal = parseFloat(selectedOption.getAttribute('data-total')) || 0;
                displayTotal.innerHTML = 'Rp ' + selectedTotal.toLocaleString('id-ID');
                infoBox.style.display = 'block';

                // Update jumlah bayar jika metode transfer
                const metode = document.getElementById('tambahMetodeBayar').value;
                if (metode === 'transfer') {
                    updateJumlahBayar();
                }
            } else {
                selectedTotal = 0;
                displayTotal.innerHTML = 'Rp 0';
                infoBox.style.display = 'none';
            }
        }

        // Update jumlah bayar berdasarkan metode
        function updateJumlahBayar() {
            const metode = document.getElementById('tambahMetodeBayar').value;
            const transferDisplay = document.getElementById('transferJumlahBayar');
            const transferHidden = document.getElementById('transferJumlahBayarHidden');

            if (metode === 'transfer' && selectedTotal > 0) {
                if (transferDisplay) {
                    transferDisplay.value = 'Rp ' + selectedTotal.toLocaleString('id-ID');
                    if (transferHidden) {
                        transferHidden.value = selectedTotal;
                    }
                }
            }
        }

        // Hitung kembalian untuk cash
        function hitungKembalian() {
            const cashInput = document.getElementById('cashJumlahBayar');
            const infoKembalian = document.getElementById('infoKembalian');
            const kembalianTotal = document.getElementById('kembalianTotal');
            const kembalianDiterima = document.getElementById('kembalianDiterima');
            const kembalianValue = document.getElementById('kembalianValue');

            let uangDiterima = parseFloat(cashInput.value) || 0;
            let totalBayar = selectedTotal;

            kembalianTotal.innerHTML = 'Rp ' + totalBayar.toLocaleString('id-ID');
            kembalianDiterima.innerHTML = 'Rp ' + uangDiterima.toLocaleString('id-ID');

            if (uangDiterima >= totalBayar && totalBayar > 0) {
                let kembalian = uangDiterima - totalBayar;
                kembalianValue.innerHTML = 'Rp ' + kembalian.toLocaleString('id-ID');
                infoKembalian.style.display = 'block';
                kembalianValue.style.color = '#16a34a';
            } else if (uangDiterima > 0 && uangDiterima < totalBayar) {
                let kekurangan = totalBayar - uangDiterima;
                kembalianValue.innerHTML = 'Kekurangan Rp ' + kekurangan.toLocaleString('id-ID');
                infoKembalian.style.display = 'block';
                kembalianValue.style.color = '#dc2626';
            } else {
                infoKembalian.style.display = 'none';
            }
        }

        // Toggle form berdasarkan metode bayar
        function toggleMetodeForm() {
            const metode = document.getElementById('tambahMetodeBayar').value;
            const cashJumlahGroup = document.getElementById('cashJumlahGroup');
            const transferJumlahGroup = document.getElementById('transferJumlahGroup');
            const tambahBankInfo = document.getElementById('tambahBankInfo');
            const tambahBuktiGroup = document.getElementById('tambahBuktiGroup');
            const infoKembalian = document.getElementById('infoKembalian');
            const cashInput = document.getElementById('cashJumlahBayar');
            const transferHidden = document.getElementById('transferJumlahBayarHidden');
            const buktiInput = document.getElementById('tambahBuktiTransfer');
            const buktiReq = document.getElementById('tambahBuktiReq');

            // Sembunyikan semua dulu
            if (cashJumlahGroup) cashJumlahGroup.style.display = 'none';
            if (transferJumlahGroup) transferJumlahGroup.style.display = 'none';
            if (tambahBankInfo) tambahBankInfo.style.display = 'none';
            if (tambahBuktiGroup) tambahBuktiGroup.style.display = 'none';
            if (infoKembalian) infoKembalian.style.display = 'none';

            if (metode === 'cash') {
                // Tampilkan Cash group
                if (cashJumlahGroup) cashJumlahGroup.style.display = 'block';

                // Set required dan enable
                if (cashInput) {
                    cashInput.required = true;
                    cashInput.disabled = false;
                }

                if (transferHidden) transferHidden.disabled = true;
                if (buktiInput) buktiInput.required = false;
                if (buktiReq) buktiReq.style.display = 'none';

                // Hitung kembalian jika ada total
                if (selectedTotal > 0) hitungKembalian();

            } else if (metode === 'transfer') {
                // Tampilkan Transfer group
                if (transferJumlahGroup) transferJumlahGroup.style.display = 'block';
                if (tambahBankInfo) tambahBankInfo.style.display = 'block';
                if (tambahBuktiGroup) tambahBuktiGroup.style.display = 'block';

                // Set required dan enable
                if (cashInput) {
                    cashInput.required = false;
                    cashInput.disabled = true;
                    cashInput.value = ''; // Kosongkan value cash
                }

                if (transferHidden) transferHidden.disabled = false;
                if (buktiInput) buktiInput.required = true;
                if (buktiReq) buktiReq.style.display = 'inline';

                // Update jumlah bayar transfer
                updateJumlahBayar();
            } else if (metode === 'midtrans') {
                if (transferJumlahGroup) transferJumlahGroup.style.display = 'block';
                if (transferHidden) transferHidden.disabled = false;
                // Tidak perlu bukti transfer
            }
        }

        // Open Edit Modal
        let currentBuktiFile = '';

        function openEditModal(id, idBooking, metode, tanggal, jumlah, bukti, statusBayar, bookingStatus) {
            document.getElementById('editId').value = id;
            document.getElementById('editIdBooking').value = idBooking;
            document.getElementById('editMetodeBayar').value = metode;
            document.getElementById('editTanggalBayar').value = tanggal.replace(' ', 'T').substring(0, 16);
            document.getElementById('editJumlahBayar').value = jumlah;
            document.getElementById('editStatusBayar').value = statusBayar || 'belum_bayar';

            // ✅ CEK STATUS BOOKING
            if (bookingStatus === 'batal') {
                showToast('Booking ini sudah dibatalkan, tidak bisa mengubah pembayaran!', 'error');
                // Nonaktifkan tombol simpan
                const submitBtn = document.querySelector('#modalEdit form button[type="submit"]');
                if (submitBtn) submitBtn.disabled = true;

                // Nonaktifkan juga select status bayar
                const statusSelect = document.getElementById('editStatusBayar');
                if (statusSelect) {
                    statusSelect.disabled = true;
                    // Sembunyikan opsi lunas
                    Array.from(statusSelect.options).forEach(option => {
                        if (option.value === 'lunas') {
                            option.disabled = true;
                        }
                    });
                }

                document.getElementById('editMetodeBayar').disabled = true;
                document.getElementById('editTanggalBayar').disabled = true;
                document.getElementById('editJumlahBayar').disabled = true;
                document.getElementById('editBuktiGroup').style.display = 'none';
                return;
            } else {
                // Aktifkan kembali tombol simpan jika booking tidak dibatalkan
                const submitBtn = document.querySelector('#modalEdit form button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                    submitBtn.style.cursor = 'pointer';
                }

                const statusSelect = document.getElementById('editStatusBayar');
                if (statusSelect) {
                    statusSelect.disabled = false;
                    Array.from(statusSelect.options).forEach(option => {
                        if (option.value === 'lunas') {
                            option.disabled = false;
                        }
                    });
                }

                document.getElementById('editMetodeBayar').disabled = false;
                document.getElementById('editTanggalBayar').disabled = false;
                document.getElementById('editJumlahBayar').disabled = false;
            }

            currentBuktiFile = bukti;
            const buktiLamaDiv = document.getElementById('editBuktiLama');
            if (metode === 'transfer' && bukti && bukti !== '') {
                buktiLamaDiv.innerHTML = `<div class="cf-helper" style="margin-bottom:8px">
                    <a href="<?= base_url('pembayaran/download/') ?>${bukti}" target="_blank" style="color:var(--cf-primary)">
                        <i class="material-icons-two-tone" style="font-size:14px">image</i> Lihat bukti lama
                    </a>
                </div>`;
            } else {
                buktiLamaDiv.innerHTML = '';
            }

            const editBuktiGroup = document.getElementById('editBuktiGroup');
            if (metode === 'transfer') {
                editBuktiGroup.style.display = 'block';
            } else {
                editBuktiGroup.style.display = 'none';
                document.getElementById('editBuktiTransfer').value = '';
            }

            openModal('modalEdit');
        }

        function openDeleteModal(id, idBooking) {
            document.getElementById('hapusId').value = id;
            document.getElementById('hapusIdBooking').textContent = idBooking;
            openModal('modalHapus');
        }

        // Search filter
        function filterTable() {
            const q = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('#tableBody tr').forEach(row => {
                if (row.id === 'emptyRow') return;
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        }

        // Inisialisasi event listeners saat halaman load
        document.addEventListener('DOMContentLoaded', function() {
            const metodeSelect = document.getElementById('tambahMetodeBayar');
            if (metodeSelect) {
                metodeSelect.addEventListener('change', toggleMetodeForm);
                toggleMetodeForm();
            }

            // Set default tanggal bayar ke sekarang
            const tanggalInput = document.getElementById('tambahTanggalBayar');
            if (tanggalInput && !tanggalInput.value) {
                const now = new Date();
                now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
                tanggalInput.value = now.toISOString().slice(0, 16);
            }
        });

        // Stat counters
        window.addEventListener('DOMContentLoaded', () => {
            const rows = document.querySelectorAll('#tableBody tr:not(#emptyRow)');
            let cash = 0,
                transfer = 0;

            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                const methodCell = cells[4];
                if (methodCell) {
                    const methodText = methodCell.textContent.toLowerCase();
                    if (methodText.includes('cash')) cash++;
                    if (methodText.includes('transfer')) transfer++;
                }
            });

            document.getElementById('statCash').textContent = cash;
            document.getElementById('statTransfer').textContent = transfer;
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