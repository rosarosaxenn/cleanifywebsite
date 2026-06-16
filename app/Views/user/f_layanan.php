<!doctype html>
<html lang="id">

<head>
    <title>Daftar Layanan</title>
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
            --violet-50: #f0ecff;
            --violet-500: #7c5cdb;
            --violet-700: #5b3db8;
            --neutral-50: #f7f8fa;
            --neutral-100: #eef0f4;
            --neutral-200: #dde1e9;
            --neutral-300: #d0d5dd;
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

        .alert-danger {
            background: #ffe6e6;
            border: 1px solid rgba(220, 53, 69, 0.2);
            border-left: 3px solid #dc3545;
            border-radius: var(--radius-md);
            padding: 12px 18px;
            color: #721c24;
            font-size: 14px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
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

        /* ─── LAYANAN SECTION ─────────────────────── */
        .section-header {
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

        .layanan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        /* ─── LAYANAN CARD ────────────────────────── */
        .layanan-card {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: transform 0.25s, box-shadow 0.25s;
            animation: fadeUp 0.5s ease both;
            position: relative;
        }

        .layanan-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .layanan-card.selected {
            border: 2px solid var(--blue-500);
            box-shadow: 0 0 0 2px rgba(43, 130, 239, 0.2);
        }

        .service-checkbox {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 10;
            width: 24px;
            height: 24px;
            cursor: pointer;
            background: white;
            border-radius: 6px;
            border: 2px solid var(--blue-500);
        }

        .service-checkbox:checked {
            background: var(--blue-500);
            accent-color: var(--blue-500);
        }

        .layanan-img-wrap {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .layanan-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .layanan-card:hover .layanan-img {
            transform: scale(1.06);
        }

        .layanan-overlay {
            position: absolute;
            inset: 0;
            background: rgba(10, 44, 96, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .layanan-card:hover .layanan-overlay {
            opacity: 1;
        }

        .layanan-btn-book {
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
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
            border: none;
        }

        .layanan-btn-book:hover {
            transform: scale(1.04);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
            color: var(--blue-700);
        }

        .layanan-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            background: var(--blue-600);
            color: white;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: 0.5px;
        }

        .layanan-body {
            padding: 18px 20px;
        }

        .layanan-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--neutral-800);
            margin-bottom: 6px;
        }

        .layanan-desc {
            font-size: 13px;
            color: var(--neutral-400);
            line-height: 1.6;
            margin-bottom: 16px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .layanan-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 14px;
            border-top: 1px solid var(--neutral-100);
        }

        .layanan-price {
            font-size: 15px;
            font-weight: 600;
            color: var(--blue-600);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .layanan-price i {
            font-size: 13px;
            color: var(--blue-500);
        }

        .layanan-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
            font-weight: 500;
            color: var(--blue-600);
            text-decoration: none;
            padding: 6px 14px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--blue-100);
            background: var(--blue-50);
            transition: all 0.2s;
            cursor: pointer;
        }

        .layanan-link:hover {
            background: var(--blue-600);
            color: white;
            border-color: var(--blue-600);
        }

        /* Floating Action Button */
        .fab-booking {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--blue-600);
            color: white;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-lg);
            cursor: pointer;
            transition: all 0.3s;
            z-index: 99;
            border: none;
            font-size: 24px;
        }

        .fab-booking:hover {
            transform: scale(1.1);
            background: var(--blue-700);
        }

        .fab-booking .badge-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--teal-500);
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Selected Services List in Modal */
        .selected-services-list {
            background: var(--neutral-50);
            border-radius: var(--radius-md);
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid var(--neutral-200);
        }

        .selected-service-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid var(--neutral-200);
        }

        .selected-service-item:last-child {
            border-bottom: none;
        }

        .service-item-name {
            font-weight: 500;
            color: var(--neutral-800);
        }

        .service-item-price {
            color: var(--blue-600);
            font-weight: 500;
        }

        .remove-service {
            color: #dc3545;
            cursor: pointer;
            font-size: 16px;
            padding: 0 5px;
        }

        .remove-service:hover {
            opacity: 0.7;
        }

        /* ─── EMPTY STATE ─────────────────────────── */
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 24px;
            color: var(--neutral-400);
        }

        .empty-state i {
            font-size: 48px;
            display: block;
            margin-bottom: 12px;
            opacity: 0.4;
        }

        /* ─── MODAL FORM BOOKING ──────────────────── */
        .modal-booking {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .modal-booking.show {
            display: flex;
        }

        .modal-container {
            background: white;
            border-radius: var(--radius-lg);
            max-width: 550px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideIn 0.3s ease;
            box-shadow: var(--shadow-lg);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--neutral-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--blue-50);
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
        }

        .modal-header h3 {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
            color: var(--blue-700);
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--neutral-400);
            transition: color 0.2s;
        }

        .modal-close:hover {
            color: var(--neutral-800);
        }

        .modal-body {
            padding: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 8px;
            color: var(--neutral-600);
        }

        .form-group label i {
            margin-right: 6px;
        }

        .form-control,
        .form-select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-sm);
            font-size: 14px;
            transition: all 0.2s;
        }

        .form-control:focus,
        .form-select:focus {
            outline: none;
            border-color: var(--blue-500);
            box-shadow: 0 0 0 3px rgba(43, 130, 239, 0.1);
        }

        .payment-section {
            background: var(--neutral-50);
            padding: 16px;
            border-radius: var(--radius-md);
            margin-bottom: 10px;
            border: 1px solid var(--neutral-200);
        }

        .payment-title {
            font-weight: 600;
            margin-bottom: 12px;
            color: var(--neutral-800);
        }

        .payment-options {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }

        .payment-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .payment-option input[type="radio"] {
            cursor: pointer;
        }

        .cash-input-group {
            margin-top: 10px;
            display: none;
        }

        .cash-input-group.show {
            display: block;
        }

        .change-amount {
            margin-top: 8px;
            padding: 8px;
            background: var(--teal-50);
            border-radius: var(--radius-sm);
            font-size: 13px;
            color: var(--teal-700);
        }

        .bank-info {
            background: white;
            padding: 12px;
            border-radius: var(--radius-sm);
            margin-top: 10px;
            border: 1px solid var(--neutral-200);
            display: none;
        }

        .bank-info.show {
            display: block;
        }

        .bank-info h6 {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--blue-600);
        }

        .bank-details {
            font-family: monospace;
            font-size: 13px;
        }

        .promo-group {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed var(--neutral-200);
        }

        .promo-input-group {
            display: flex;
            gap: 10px;
        }

        .promo-input-group .form-control {
            flex: 1;
        }

        .btn-check-promo {
            padding: 10px 16px;
            background: var(--blue-600);
            color: white;
            border: none;
            border-radius: var(--radius-sm);
            cursor: pointer;
            font-size: 13px;
            transition: background 0.2s;
        }

        .btn-check-promo:hover {
            background: var(--blue-700);
        }

        .discount-info {
            margin-top: 8px;
            font-size: 12px;
        }

        .total-price {
            font-weight: 700;
            font-size: 16px;
            color: var(--blue-600);
            margin-top: 10px;
        }

        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--neutral-200);
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .btn {
            padding: 10px 24px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
        }

        .btn-secondary {
            background: var(--neutral-100);
            color: var(--neutral-600);
        }

        .btn-secondary:hover {
            background: var(--neutral-200);
        }

        .btn-primary {
            background: var(--blue-600);
            color: white;
        }

        .btn-primary:hover {
            background: var(--blue-700);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Upload Section Styles */
        .upload-section {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid var(--neutral-200);
            display: none;
        }

        .upload-section.show {
            display: block;
        }

        .upload-area {
            border: 2px dashed var(--neutral-300);
            border-radius: var(--radius-md);
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: var(--neutral-50);
        }

        .upload-area:hover {
            border-color: var(--blue-500);
            background: var(--blue-50);
        }

        .upload-area.dragover {
            border-color: var(--blue-500);
            background: var(--blue-50);
        }

        .upload-icon {
            font-size: 40px;
            color: var(--neutral-400);
            margin-bottom: 10px;
        }

        .upload-text {
            font-size: 13px;
            color: var(--neutral-500);
        }

        .file-info {
            margin-top: 10px;
            padding: 8px;
            background: var(--teal-50);
            border-radius: var(--radius-sm);
            font-size: 12px;
            display: none;
        }

        .file-info.show {
            display: block;
        }

        .file-name {
            font-weight: 500;
            color: var(--teal-700);
        }

        .remove-file {
            float: right;
            cursor: pointer;
            color: #dc3545;
        }

        .info-text {
            font-size: 11px;
            color: var(--neutral-400);
            margin-top: 5px;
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

            .fab-booking {
                bottom: 20px;
                right: 20px;
            }
        }

        @media (max-width: 560px) {
            .layanan-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="Mid-client-zHlXSYXr8qqd1BbB"></script>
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
                <a href="<?= base_url('services') ?>" class="nav-link active">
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
                Selamat datang kembali, <span><?= session()->get('nama_pelanggan') ?></span>
            </div>
        </div>
        <div class="topbar-right">
            <a href="<?= base_url('bookings') ?>" class="icon-btn" title="Booking Saya">
                <i class="bi bi-calendar3"></i>
            </a>
            <div style="position:relative;">
                <a href="#" class="icon-btn" title="Notifikasi">
                    <i class="bi bi-bell"></i>
                </a>
                <span style="position:absolute;top:4px;right:4px;width:8px;height:8px;background:var(--blue-500);border-radius:50%;border:2px solid var(--neutral-50);"></span>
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
                <i class="bi bi-exclamation-triangle-fill"></i>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- Section Header -->
        <div class="section-header">
            <h2 class="section-title">
                <i class="bi bi-stars"></i>
                Daftar Layanan
            </h2>
            <p class="section-sub">Pilih layanan yang sesuai kebutuhanmu, booking sekarang!</p>
        </div>

        <!-- Layanan Grid -->
        <div class="layanan-grid" id="layananGrid">
            <?php if (!empty($service)): ?>
                <?php foreach ($service as $index => $s): ?>
                    <div class="layanan-card" data-id="<?= $s['id_layanan'] ?>" data-name="<?= esc($s['nama_layanan']) ?>" data-price="<?= $s['harga'] ?>" style="animation-delay: <?= $index * 0.08 ?>s;">
                        <input type="checkbox" class="service-checkbox" onchange="toggleService(this, <?= $s['id_layanan'] ?>, '<?= addslashes($s['nama_layanan']) ?>', <?= $s['harga'] ?>)">
                        <div class="layanan-img-wrap">
                            <img src="<?= base_url('uploads/layanan/' . esc($s['foto'])) ?>"
                                alt="<?= esc($s['nama_layanan']) ?>"
                                class="layanan-img"
                                onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($s['nama_layanan']) ?>&background=1a6ed4&color=fff&size=400'">
                            <span class="layanan-badge">Tersedia</span>
                        </div>
                        <div class="layanan-body">
                            <h5 class="layanan-title"><?= esc($s['nama_layanan']) ?></h5>
                            <p class="layanan-desc">Durasi pengerjaan selama <?= esc($s['durasi_jam']) ?> jam<br>
                                Alat dan bahan pembersih dari cleanify</p>
                            <div class="layanan-footer">
                                <span class="layanan-price">
                                    <i class="bi bi-tag-fill"></i>
                                    Rp <?= number_format($s['harga'], 0, ',', '.') ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>Belum ada layanan tersedia.</p>
                </div>
            <?php endif; ?>
        </div>

    </main>

    <!-- Floating Action Button Booking -->
    <button class="fab-booking" id="fabBooking" onclick="openBookingModalFromSelection()">
        <i class="bi bi-cart-check-fill"></i>
        <span class="badge-count" id="selectedCount">0</span>
    </button>

    <!-- ═══ MODAL FORM BOOKING ═══════════════════════ -->
    <div id="bookingModal" class="modal-booking">
        <div class="modal-container">
            <div class="modal-header">
                <h3><i class="bi bi-calendar-check"></i> Form Booking</h3>
                <button class="modal-close" onclick="closeBookingModal()">&times;</button>
            </div>
            <form id="bookingForm" action="<?= base_url('bookings/store_multiple') ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <!-- Selected Services List -->
                    <div class="selected-services-list">
                        <div class="payment-title"><i class="bi bi-list-check"></i> Layanan yang Dipilih</div>
                        <div id="selectedServicesContainer">
                            <!-- Selected services will be displayed here -->
                            <div style="text-align: center; color: var(--neutral-400); padding: 10px;">
                                <i class="bi bi-info-circle"></i> Belum ada layanan yang dipilih
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="total_harga" id="total_harga_input">
                    <input type="hidden" name="diskon" id="diskon_input" value="0">
                    <input type="hidden" name="kode_promo" id="kode_promo_input">

                    <!-- tanggal_booking otomatis, ditampilkan sebagai info saja -->
                    <div class="form-group">
                        <label><i class="bi bi-calendar-check"></i> Waktu Booking</label>
                        <div style="
                            padding: 10px 14px;
                            background: var(--neutral-100);
                            border: 1px solid var(--neutral-200);
                            border-radius: var(--radius-sm);
                            font-size: 14px;
                            color: var(--neutral-600);
                            display: flex;
                            align-items: center;
                            gap: 8px;
                            ">
                            <i class="bi bi-clock-history" style="color: var(--blue-500);"></i>
                            <span id="waktuBookingDisplay">—</span>
                        </div>
                    </div>

                    <!-- jadwal_layanan: tanggal + jam dipilih user -->
                    <div class="form-group">
                        <label><i class="bi bi-calendar-date"></i> Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_booking" id="tanggal_booking" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label><i class="bi bi-clock"></i> Waktu Mulai <span class="text-danger">*</span></label>
                        <select name="waktu" id="waktu" class="form-select" required>
                            <option value="">-- Pilih Jam Mulai --</option>
                            <option value="08:00:00">08:00 WIB</option>
                            <option value="09:00:00">09:00 WIB</option>
                            <option value="10:00:00">10:00 WIB</option>
                            <option value="11:00:00">11:00 WIB</option>
                            <option value="13:00:00">13:00 WIB</option>
                            <option value="14:00:00">14:00 WIB</option>
                            <option value="15:00:00">15:00 WIB</option>
                            <option value="16:00:00">16:00 WIB</option>
                            <option value="17:00:00">17:00 WIB</option>
                        </select>
                    </div>

                    <!-- Promo Code Section -->
                    <div class="promo-group">
                        <label><i class="bi bi-ticket-perforated"></i> Kode Promo (Opsional)</label>
                        <div class="promo-input-group">
                            <input type="text" id="kode_promo" class="form-control" placeholder="Masukkan kode promo">
                            <button type="button" class="btn-check-promo" onclick="applyPromo()">Terapkan</button>
                        </div>
                        <div id="promoMessage" class="discount-info"></div>
                        <!-- Tambahkan ini setelah <div id="promoMessage"> -->
                        <div id="rewardSection" style="display:none; margin-top:10px; padding:10px; 
     background:var(--amber-50); border-radius:var(--radius-sm); 
     border:1px solid rgba(245,156,10,0.2);">
                            <label style="display:flex; align-items:center; gap:10px; cursor:pointer; margin:0;">
                                <input type="checkbox" id="pakai_reward" name="pakai_reward"
                                    value="1" onchange="toggleReward(this)">
                                <div>
                                    <span style="font-weight:500; color:var(--amber-700);">
                                        <i class="bi bi-star-fill"></i>Diskon 10%
                                    </span>
                                    <div id="infoPoin" style="font-size:12px; color:var(--amber-700);"></div>
                                </div>
                            </label>
                        </div>
                        <div id="totalDisplay" class="total-price"></div>
                    </div>

                    <!-- Payment Section -->
                    <div class="payment-section">
                        <div class="payment-title"><i class="bi bi-credit-card"></i> Metode Pembayaran</div>
                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="metode_pembayaran" value="cash" onchange="togglePaymentMethod()"> Cash
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="metode_pembayaran" value="midtrans" onchange="togglePaymentMethod()"> Transfer
                            </label>
                        </div>

                        <div id="cashSection" class="cash-input-group">
                            <div style="padding: 10px 14px; background: var(--teal-50); border-radius: var(--radius-sm); 
                font-size: 13px; color: var(--teal-700);">
                                <i class="bi bi-info-circle-fill"></i>
                                Pembayaran dilakukan saat cleaner tiba di lokasi Anda.
                            </div>
                        </div>

                        <!-- Transfer Payment Section -->
                        <div id="transferSection" class="bank-info">
                            <h6><i class="bi bi-bank"></i> Informasi Transfer</h6>
                            <div class="bank-details">
                                <strong>Bank Mandiri</strong><br>
                                PT. Cleanify Indonesia<br>
                                Rek: 123-456-7890
                            </div>
                            <small class="text-muted">*Setelah booking, silakan transfer sesuai total harga</small>
                        </div>

                        <!-- Upload Bukti Transfer Section -->
                        <div id="uploadSection" class="upload-section">
                            <label><i class="bi bi-cloud-upload"></i> Upload Bukti Transfer <span class="text-danger">*</span></label>
                            <div class="upload-area" id="uploadArea" onclick="document.getElementById('bukti_transfer').click()">
                                <div class="upload-icon">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                </div>
                                <div class="upload-text">
                                    Klik atau drag & drop file di sini<br>
                                    <small>Format: JPG, PNG (Max 2MB)</small>
                                </div>
                            </div>
                            <input type="file" name="bukti_transfer" id="bukti_transfer" accept=".jpg,.jpeg,.png" style="display: none;" onchange="handleFileSelect(this)">
                            <div id="fileInfo" class="file-info">
                                <span class="file-name" id="fileName"></span>
                                <span class="remove-file" onclick="removeFile()">
                                    <i class="bi bi-trash"></i> Hapus
                                </span>
                            </div>
                            <div class="info-text">
                                <i class="bi bi-info-circle"></i> Upload bukti transfer untuk memverifikasi pembayaran Anda
                            </div>
                        </div>

                        <!-- Online Payment Section (Midtrans Snap) -->
                        <div id="onlineSection" style="display:none; margin-top:10px; padding:12px;
     background:var(--blue-50); border-radius:var(--radius-sm); border:1px solid var(--blue-100);">
                            <div style="display:flex; align-items:center; gap:8px; color:var(--blue-700); font-size:13px;">
                                <i class="bi bi-credit-card-2-front-fill" style="font-size:18px;"></i>
                                <div>
                                    <div style="font-weight:600;">Transfer via Midtrans</div>
                                    <div style="color:var(--neutral-400); font-size:12px; margin-top:2px;">
                                        QRIS · GoPay · OVO · Dana · Kartu Kredit/Debit · dan lainnya
                                    </div>
                                </div>
                            </div>
                            <div style="margin-top:10px; display:flex; gap:8px; flex-wrap:wrap;">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a9/QRIS_logo.svg/120px-QRIS_logo.svg.png"
                                    alt="QRIS" style="height:20px; object-fit:contain;"
                                    onerror="this.style.display='none'">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/86/Gopay_logo.svg/120px-Gopay_logo.svg.png"
                                    alt="GoPay" style="height:20px; object-fit:contain;"
                                    onerror="this.style.display='none'">
                            </div>
                            <div style="margin-top:10px; padding:8px; background:white; border-radius:var(--radius-sm);
         font-size:12px; color:var(--neutral-400); border:1px solid var(--neutral-200);">
                                <i class="bi bi-shield-lock-fill" style="color:var(--teal-500);"></i>
                                Transaksi dijamin aman & terenkripsi oleh Midtrans
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeBookingModal()">Batal</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">Booking Sekarang</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ═══ FOOTER ════════════════════════════════════ -->
    <footer class="footer">
        <span>© 2026 Cleanify</span>
    </footer>

    <div id="loader" style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.7); z-index:9999; align-items:center; justify-content:center;">
        <div class="loader"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let selectedServices = [];
        let currentTotal = 0;
        let currentDiskon = 0;
        let selectedFile = null;

        // Toggle service selection booking modal
        function toggleService(checkbox, id, name, price) {
            const card = checkbox.closest('.layanan-card');

            if (checkbox.checked) {
                // Add service
                selectedServices.push({
                    id,
                    name,
                    price
                });
                card.classList.add('selected');
            } else {
                // Remove service
                selectedServices = selectedServices.filter(s => s.id !== id);
                card.classList.remove('selected');
            }

            updateSelectedCount();
            updateTotalPrice();
        }

        function updateSelectedCount() {
            const count = selectedServices.length;
            document.getElementById('selectedCount').innerText = count;

            // Show/hide FAB badge
            const badge = document.getElementById('selectedCount');
            if (count > 0) {
                badge.style.display = 'flex';
            } else {
                badge.style.display = 'none';
            }
        }

        function updateTotalPrice() {
            currentTotal = selectedServices.reduce((sum, service) => sum + service.price, 0);
            resetPromo();
            return currentTotal;
        }

        function displaySelectedServices() {
            const container = document.getElementById('selectedServicesContainer');

            if (selectedServices.length === 0) {
                container.innerHTML = '<div style="text-align: center; color: var(--neutral-400); padding: 10px;"><i class="bi bi-info-circle"></i> Belum ada layanan yang dipilih</div>';
                document.getElementById('totalDisplay').innerHTML = '';
                return;
            }

            let html = '';
            selectedServices.forEach((service, index) => {
                html += `
                    <div class="selected-service-item">
                        <span class="service-item-name">${service.name}</span>
                        <div>
                            <span class="service-item-price">Rp ${new Intl.NumberFormat('id-ID').format(service.price)}</span>
                            <span class="remove-service" onclick="removeService(${index})">
                                <i class="bi bi-trash"></i>
                            </span>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
            updateTotalPrice();
        }

        function removeService(index) {
            const service = selectedServices[index];
            // Uncheck checkbox
            const checkboxes = document.querySelectorAll('.service-checkbox');
            checkboxes.forEach(cb => {
                const card = cb.closest('.layanan-card');
                const cardId = parseInt(card.dataset.id);
                if (cardId === service.id && cb.checked) {
                    cb.checked = false;
                    card.classList.remove('selected');
                }
            });

            selectedServices.splice(index, 1);
            updateSelectedCount();
            displaySelectedServices();
            updateTotalPrice();
            if (document.getElementById('bookingModal').classList.contains('show')) {
                document.getElementById('totalDisplay').innerHTML = `Total yang harus dibayar: Rp ${new Intl.NumberFormat('id-ID').format(currentTotal)}`;
                document.getElementById('total_harga_input').value = currentTotal;
            }
        }

        // Promo function
        function applyPromo() {
            const kodePromo = document.getElementById('kode_promo').value.trim().toUpperCase();
            const promoMessage = document.getElementById('promoMessage');

            if (kodePromo === '') {
                resetPromo();
                promoMessage.innerHTML = '';
                return;
            }

            // Validasi ke server
            fetch('<?= base_url('bookings/cekPromo') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams({
                        kode_promo: kodePromo,
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.valid) {
                        const totalAsli = selectedServices.reduce((sum, s) => sum + s.price, 0);
                        currentDiskon = totalAsli * 0.2;
                        currentTotal = totalAsli - currentDiskon;
                        promoMessage.innerHTML = `<i class="bi bi-check-circle-fill"></i> ${data.pesan}`;
                        promoMessage.style.color = 'var(--teal-700)';
                        document.getElementById('totalDisplay').innerHTML =
                            `Total: Rp ${new Intl.NumberFormat('id-ID').format(currentTotal)}`;
                        document.getElementById('diskon_input').value = currentDiskon;
                        document.getElementById('kode_promo_input').value = kodePromo;
                        document.getElementById('total_harga_input').value = currentTotal;
                    } else {
                        promoMessage.innerHTML = `<i class="bi bi-exclamation-triangle-fill"></i> ${data.pesan}`;
                        promoMessage.style.color = '#dc3545';
                        resetPromo();
                        document.getElementById('kode_promo_input').value = '';
                    }
                })
                .catch(() => {
                    promoMessage.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i> Gagal memvalidasi promo.';
                    promoMessage.style.color = '#dc3545';
                });
        }

        function resetPromo() {
            currentDiskon = 0;
            currentTotal = selectedServices.reduce((sum, service) => sum + service.price, 0);
            document.getElementById('totalDisplay').innerHTML = `Total yang harus dibayar: Rp ${new Intl.NumberFormat('id-ID').format(currentTotal)}`;
            document.getElementById('diskon_input').value = 0;
            document.getElementById('kode_promo_input').value = '';
            document.getElementById('total_harga_input').value = currentTotal;
        }

        // Payment method toggle
        function togglePaymentMethod() {
            const selectedMethod = document.querySelector('input[name="metode_pembayaran"]:checked');
            const cashSection = document.getElementById('cashSection');
            const transferSection = document.getElementById('transferSection');
            const uploadSection = document.getElementById('uploadSection');
            const onlineSection = document.getElementById('onlineSection');

            cashSection.classList.remove('show');
            transferSection.classList.remove('show');
            uploadSection.classList.remove('show');
            onlineSection.style.display = 'none';

            if (!selectedMethod) return;

            if (selectedMethod.value === 'cash') {
                cashSection.classList.add('show');
            } else if (selectedMethod.value === 'transfer') {
                transferSection.classList.add('show');
                uploadSection.classList.add('show');
            } else if (selectedMethod.value === 'midtrans') {
                onlineSection.style.display = 'block';
            }
        }

        // File upload handlers
        function handleFileSelect(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                const maxSize = 2 * 1024 * 1024;

                if (!validTypes.includes(file.type)) {
                    alert('Format file harus JPG atau PNG');
                    input.value = '';
                    return false;
                }

                if (file.size > maxSize) {
                    alert('Ukuran file maksimal 2MB');
                    input.value = '';
                    return false;
                }

                selectedFile = file;
                document.getElementById('fileName').innerHTML = `<i class="bi bi-file-earmark-check"></i> ${file.name}`;
                document.getElementById('fileInfo').classList.add('show');
            }
        }

        function removeFile() {
            document.getElementById('bukti_transfer').value = '';
            document.getElementById('fileInfo').classList.remove('show');
            selectedFile = null;
        }

        // Drag and drop handlers
        const uploadArea = document.getElementById('uploadArea');
        if (uploadArea) {
            uploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('dragover');
            });

            uploadArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
            });

            uploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    document.getElementById('bukti_transfer').files = files;
                    handleFileSelect(document.getElementById('bukti_transfer'));
                }
            });
        }

        // Fungsi untuk menyimpan data booking ke localStorage
        function saveBookingDataToLocalStorage() {
            const bookingData = {
                selectedServices: selectedServices,
                waktu: document.getElementById('waktu').value,
                kode_promo: document.getElementById('kode_promo').value,
                metode_pembayaran: document.querySelector('input[name="metode_pembayaran"]:checked')?.value || '',
                total_harga: currentTotal,
                diskon: currentDiskon,
                promo_applied: document.getElementById('kode_promo_input').value
            };
            localStorage.setItem('pendingBookingData', JSON.stringify(bookingData));
        }

        // Fungsi untuk mengambil data booking dari localStorage
        function loadBookingDataFromLocalStorage() {
            const savedData = localStorage.getItem('pendingBookingData');
            if (savedData) {
                const data = JSON.parse(savedData);

                if (data.selectedServices && data.selectedServices.length > 0) {
                    // Restore selected services
                    data.selectedServices.forEach(service => {
                        const checkboxes = document.querySelectorAll('.service-checkbox');
                        checkboxes.forEach(cb => {
                            const card = cb.closest('.layanan-card');
                            const cardId = parseInt(card.dataset.id);
                            if (cardId === service.id && !cb.checked) {
                                cb.checked = true;
                                card.classList.add('selected');
                            }
                        });
                    });
                    selectedServices = data.selectedServices;
                    updateSelectedCount();
                    displaySelectedServices();
                }

                if (data.waktu) document.getElementById('waktu').value = data.waktu;
                if (data.kode_promo) document.getElementById('kode_promo').value = data.kode_promo;

                if (data.metode_pembayaran) {
                    const radio = document.querySelector(`input[name="metode_pembayaran"][value="${data.metode_pembayaran}"]`);
                    if (radio) radio.checked = true;
                    togglePaymentMethod();
                }

                if (data.promo_applied) {
                    document.getElementById('kode_promo_input').value = data.promo_applied;
                    currentTotal = data.total_harga;
                    currentDiskon = data.diskon;
                    document.getElementById('totalDisplay').innerHTML = `Total yang harus dibayar: Rp ${new Intl.NumberFormat('id-ID').format(currentTotal)}`;
                    document.getElementById('diskon_input').value = currentDiskon;
                    document.getElementById('total_harga_input').value = currentTotal;
                    document.getElementById('promoMessage').innerHTML = '<i class="bi bi-check-circle-fill"></i> Kode promo berhasil! Diskon 20% diterapkan.';
                } else {
                    updateTotalPrice();
                }
            }
        }

        // Open modal from FAB
        function openBookingModalFromSelection() {
            if (selectedServices.length === 0) {
                alert('Silakan pilih minimal 1 layanan terlebih dahulu');
                return;
            }

            displaySelectedServices();

            // Reset form
            document.getElementById('kode_promo').value = '';
            document.getElementById('kode_promo').disabled = false;
            document.getElementById('pakai_reward').checked = false;
            document.getElementById('promoMessage').innerHTML = '';
            document.querySelectorAll('input[name="metode_pembayaran"]').forEach(radio => radio.checked = false);
            document.getElementById('cashSection').classList.remove('show');
            document.getElementById('transferSection').classList.remove('show');
            document.getElementById('uploadSection').classList.remove('show');

            cekRewardStatus();
            removeFile();

            // Set tanggal booking
            const savedDate = localStorage.getItem('pendingBookingDate');
            const now = new Date();
            const minDateObj = new Date(now);

            // Kalau sudah jam 17:00 atau lebih, tanggal hari ini tidak bisa dipilih lagi
            if (now.getHours() >= 17) {
                minDateObj.setDate(minDateObj.getDate() + 1);
            }

            const minDate = minDateObj.toISOString().split('T')[0];
            document.getElementById('tanggal_booking').min = minDate;

            filterAvailableTimes();
            document.getElementById('tanggal_booking').addEventListener('change', filterAvailableTimes);

            if (savedDate && savedDate >= minDate) {
                document.getElementById('tanggal_booking').value = savedDate;
            } else {
                document.getElementById('tanggal_booking').value = '';
            }

            // Tampilkan waktu booking saat ini
            const formatted = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            }) + ', ' + now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            }) + ' WIB';
            document.getElementById('waktuBookingDisplay').textContent = formatted;

            document.getElementById('bookingModal').classList.add('show');
        }

        function filterAvailableTimes() {
            const tanggal = document.getElementById('tanggal_booking').value;
            const waktuSelect = document.getElementById('waktu');
            const now = new Date();
            const today = now.toISOString().split('T')[0];
            const bufferJam = 2; // minimal 2 jam ke depan
            const jamSekarang = now.getHours() + bufferJam;

            const options = waktuSelect.querySelectorAll('option');
            options.forEach(opt => {
                if (!opt.value) return; // skip placeholder
                const jamOpsi = parseInt(opt.value.split(':')[0]);

                if (tanggal === today && jamOpsi <= jamSekarang) {
                    opt.disabled = true;
                    opt.style.color = '#ccc';
                } else {
                    opt.disabled = false;
                    opt.style.color = '';
                }
            });

            // Reset pilihan jika yang dipilih sekarang sudah disabled
            const selected = waktuSelect.querySelector('option:checked');
            if (selected && selected.disabled) {
                waktuSelect.value = '';
            }
        }

        function closeBookingModal() {
            saveBookingDataToLocalStorage();

            const tanggalBooking = document.getElementById('tanggal_booking').value;
            if (tanggalBooking) {
                localStorage.setItem('pendingBookingDate', tanggalBooking);
            }

            document.getElementById('bookingModal').classList.remove('show');
        }

        function setupAutoSave() {
            const inputs = ['waktu', 'kode_promo', 'jumlah_bayar'];
            inputs.forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    element.addEventListener('change', () => saveBookingDataToLocalStorage());
                    element.addEventListener('input', () => saveBookingDataToLocalStorage());
                }
            });

            const radioButtons = document.querySelectorAll('input[name="metode_pembayaran"]');
            radioButtons.forEach(radio => {
                radio.addEventListener('change', () => saveBookingDataToLocalStorage());
            });
        }

        document.getElementById('bookingModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeBookingModal();
            }
        });

        document.getElementById('bookingForm')?.addEventListener('submit', function(e) {
            const tanggal = document.getElementById('tanggal_booking').value;
            const waktu = document.getElementById('waktu').value;
            const paymentMethod = document.querySelector('input[name="metode_pembayaran"]:checked');
            const pakaiReward = document.getElementById('pakai_reward').checked;
            if (pakaiReward) {
                document.getElementById('kode_promo_input').value = '';
            }

            if (selectedServices.length === 0) {
                e.preventDefault();
                alert('Silakan pilih minimal 1 layanan');
                return false;
            }

            if (!tanggal) {
                e.preventDefault();
                alert('Silakan pilih tanggal pelaksanaan');
                return false;
            }

            if (!waktu) {
                e.preventDefault();
                alert('Silakan pilih waktu mulai');
                return false;
            }

            if (!paymentMethod) {
                e.preventDefault();
                alert('Silakan pilih metode pembayaran');
                return false;
            }

            // Add selected services to form as hidden inputs
            selectedServices.forEach((service, index) => {
                const inputId = document.createElement('input');
                inputId.type = 'hidden';
                inputId.name = `layanan_id[]`;
                inputId.value = service.id;
                e.target.appendChild(inputId);

                const inputPrice = document.createElement('input');
                inputPrice.type = 'hidden';
                inputPrice.name = `layanan_harga[]`;
                inputPrice.value = service.price;
                e.target.appendChild(inputPrice);
            });

            document.getElementById('total_harga_input').value = currentTotal;

            if (paymentMethod.value === 'transfer') {
                const fileInput = document.getElementById('bukti_transfer');
                if (!fileInput.files || fileInput.files.length === 0) {
                    e.preventDefault();
                    alert('Silakan upload bukti transfer pembayaran');
                    return false;
                }
            }

            localStorage.removeItem('pendingBookingData');
            localStorage.removeItem('pendingBookingDate');

            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerText = 'Memproses...';
        });

        document.addEventListener('DOMContentLoaded', function() {
            setupAutoSave();
        });

        document.querySelectorAll('a[href]').forEach(function(link) {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                // Abaikan anchor link dan javascript:void
                if (!href || href.startsWith('#') || href.startsWith('javascript')) return;
                document.getElementById('loader').style.display = 'flex';
            });
        });

        // Cek poin saat modal dibuka
        function cekRewardStatus() {
            fetch('<?= base_url('bookings/cekReward') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams({
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    })
                })
                .then(res => res.json())
                .then(data => {
                    const rewardSection = document.getElementById('rewardSection');
                    const infoPoin = document.getElementById('infoPoin');

                    if (data.valid) {
                        rewardSection.style.display = 'block';
                        infoPoin.textContent = data.pesan;
                    } else {
                        rewardSection.style.display = 'none';
                        // Kalau tidak memenuhi syarat, pastikan checkbox tidak aktif
                        document.getElementById('pakai_reward').checked = false;
                    }
                })
                .catch(() => {
                    document.getElementById('rewardSection').style.display = 'none';
                });
        }

        function toggleReward(checkbox) {
            const kodePromoInput = document.getElementById('kode_promo');
            const promoMessage = document.getElementById('promoMessage');
            const totalAsli = selectedServices.reduce((sum, s) => sum + s.price, 0);

            if (checkbox.checked) {
                // Kalau reward dicentang, kosongkan & disable kode promo
                kodePromoInput.value = '';
                kodePromoInput.disabled = true;
                document.getElementById('kode_promo_input').value = '';
                document.getElementById('diskon_input').value = 0;
                promoMessage.innerHTML = '';

                // Hitung diskon 10%
                currentDiskon = totalAsli * 0.1;
                currentTotal = totalAsli - currentDiskon;

                document.getElementById('totalDisplay').innerHTML =
                    `<span style="color:var(--amber-700)"><i class="bi bi-star-fill"></i> 
             Reward diterapkan! Diskon 10%</span><br>
             Total: Rp ${new Intl.NumberFormat('id-ID').format(currentTotal)}`;
                document.getElementById('total_harga_input').value = currentTotal;
            } else {
                // Kalau reward dilepas
                kodePromoInput.disabled = false;
                resetPromo();
            }
        }
    </script>

</body>

</html>