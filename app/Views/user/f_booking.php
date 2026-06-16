<!doctype html>
<html lang="id">

<head>
    <title>Booking</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url('assets/images/logothumb.png') ?>" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- [TAMBAHAN] Library html2pdf untuk export PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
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
            background: radial-gradient(ellipse 60% 40% at 10% 15%, rgba(43, 130, 239, 0.18) 0%, transparent 70%),
                radial-gradient(ellipse 50% 60% at 90% 80%, rgba(124, 92, 219, 0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .sidebar-brand {
            padding: 22px 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            flex-shrink: 0;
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
            color: rgba(255, 255, 255, 0.45);
            letter-spacing: 1.5px;
            font-weight: 500;
        }

        .sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            scrollbar-width: none;
            padding: 12px 0 20px;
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
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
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

        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: var(--header-h);
            background: rgba(247, 248, 250, 0.85);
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

        .main {
            margin-left: var(--sidebar-w);
            margin-top: var(--header-h);
            padding: 28px;
            min-height: calc(100vh - var(--header-h));
        }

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
            white-space: nowrap;
        }

        .btn-new-booking:hover {
            background: var(--blue-700);
            color: white;
            transform: translateY(-1px);
        }

        .filter-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .filter-tab {
            padding: 7px 16px;
            border-radius: 30px;
            border: 1px solid var(--neutral-200);
            background: white;
            font-size: 13px;
            font-weight: 500;
            color: var(--neutral-600);
            cursor: pointer;
            transition: all 0.2s;
        }

        .filter-tab:hover {
            border-color: var(--blue-500);
            color: var(--blue-600);
        }

        .filter-tab.active {
            background: var(--blue-600);
            border-color: var(--blue-600);
            color: white;
        }

        .filter-tab .tab-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            background: rgba(255, 255, 255, 0.25);
            border-radius: 50%;
            font-size: 11px;
            font-weight: 600;
            margin-left: 4px;
        }

        .booking-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .booking-card {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: box-shadow 0.25s, transform 0.25s;
            animation: fadeUp 0.4s ease both;
        }

        .booking-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .booking-card-inner {
            display: grid;
            grid-template-columns: 100px 1fr auto;
            gap: 0;
        }

        .booking-img-wrap {
            position: relative;
            height: 100%;
            min-height: 130px;
        }

        .booking-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .booking-body {
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
        }

        .booking-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .booking-name {
            font-size: 16px;
            font-weight: 600;
            color: var(--neutral-800);
            margin-bottom: 3px;
        }

        .booking-code {
            font-size: 12px;
            color: var(--neutral-400);
        }

        .booking-code span {
            font-weight: 600;
            color: var(--blue-600);
        }

        .booking-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 12px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--neutral-600);
        }

        .meta-item i {
            font-size: 14px;
            color: var(--blue-500);
        }

        .booking-footer-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 12px;
            border-top: 1px solid var(--neutral-100);
        }

        .booking-price {
            font-size: 16px;
            font-weight: 600;
            color: var(--blue-600);
        }

        .discount-badge {
            background: var(--teal-50);
            color: var(--teal-700);
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-left: 8px;
        }

        .booking-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }

        .btn-detail {
            background: var(--blue-50);
            color: var(--blue-700);
            border: 1px solid var(--blue-100);
        }

        .btn-detail:hover {
            background: var(--blue-600);
            color: white;
        }

        .btn-cancel {
            background: var(--red-50);
            color: var(--red-700);
            border: 1px solid rgba(229, 57, 53, 0.15);
        }

        .btn-cancel:hover {
            background: var(--red-500);
            color: white;
        }

        .btn-review {
            background: var(--amber-50);
            color: var(--amber-700);
            border: 1px solid rgba(245, 156, 10, 0.2);
        }

        .btn-review:hover {
            background: var(--amber-500);
            color: white;
        }

        .btn-rebook {
            background: var(--teal-50);
            color: var(--teal-700);
            border: 1px solid rgba(14, 169, 122, 0.2);
        }

        .btn-rebook:hover {
            background: var(--teal-500);
            color: white;
        }

        .booking-status-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: flex-start;
            padding: 18px 18px 18px 0;
            min-width: 120px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-pending {
            background: var(--amber-50);
            color: var(--amber-700);
            border: 1px solid rgba(245, 156, 10, 0.25);
        }

        .badge-process {
            background: var(--violet-50);
            color: var(--violet-700);
            border: 1px solid rgba(124, 92, 219, 0.25);
        }

        .badge-done {
            background: var(--teal-50);
            color: var(--teal-700);
            border: 1px solid rgba(14, 169, 122, 0.25);
        }

        .badge-cancelled {
            background: var(--red-50);
            color: var(--red-700);
            border: 1px solid rgba(229, 57, 53, 0.2);
        }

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
        }

        .summary-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 26px;
        }

        .summary-card {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-md);
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .summary-icon {
            width: 42px;
            height: 42px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .summary-icon.blue {
            background: var(--blue-50);
            color: var(--blue-600);
        }

        .summary-icon.teal {
            background: var(--teal-50);
            color: var(--teal-700);
        }

        .summary-icon.amber {
            background: var(--amber-50);
            color: var(--amber-700);
        }

        .summary-icon.violet {
            background: var(--violet-50);
            color: var(--violet-700);
        }

        .summary-number {
            font-size: 22px;
            font-weight: 700;
            color: var(--neutral-800);
            line-height: 1.1;
        }

        .summary-label {
            font-size: 12px;
            color: var(--neutral-400);
            margin-top: 2px;
        }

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

        /* MODAL STYLES */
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
            display: flex;
            align-items: center;
            gap: 8px;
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

        .btn-modal-cancel:hover {
            background: var(--neutral-200);
        }

        .btn-modal-confirm {
            background: var(--red-500);
            color: white;
            border: none;
            border-radius: var(--radius-sm);
            padding: 9px 20px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-modal-confirm:hover {
            background: var(--red-700);
        }

        /* ============ STYLE UNTUK SELECT LAYANAN (MULTI SELECT) ============ */
        .service-selector {
            background: var(--neutral-50);
            border-radius: var(--radius-md);
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid var(--neutral-200);
            max-height: 250px;
            overflow-y: auto;
        }

        .service-selector-title {
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--neutral-800);
            font-size: 13px;
        }

        .service-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: background 0.2s;
            border-bottom: 1px solid var(--neutral-100);
        }

        .service-option:last-child {
            border-bottom: none;
        }

        .service-option:hover {
            background: white;
        }

        .service-option input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--blue-500);
        }

        .service-option-info {
            flex: 1;
        }

        .service-option-name {
            font-weight: 500;
            color: var(--neutral-800);
            font-size: 14px;
        }

        .service-option-price {
            font-size: 12px;
            color: var(--blue-600);
            font-weight: 500;
        }

        .selected-services-summary {
            background: var(--teal-50);
            border-radius: var(--radius-sm);
            padding: 10px 12px;
            margin-bottom: 15px;
            border: 1px solid rgba(14, 169, 122, 0.2);
        }

        .selected-service-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px 0;
            font-size: 13px;
            border-bottom: 1px dashed rgba(14, 169, 122, 0.2);
        }

        .selected-service-item:last-child {
            border-bottom: none;
        }

        .remove-selected-service {
            color: #dc3545;
            cursor: pointer;
            font-size: 12px;
            padding: 0 5px;
        }

        .remove-selected-service:hover {
            opacity: 0.7;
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
            margin-top: 10px;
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
            border-radius: var(--radius-sm);
            font-size: 13px;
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
            font-size: 13px;
            line-height: 1.8;
        }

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

        .text-decoration-line-through {
            text-decoration: line-through;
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

            .booking-card-inner {
                grid-template-columns: 80px 1fr;
            }

            .booking-status-col {
                grid-column: 1 / -1;
                flex-direction: row;
                align-items: center;
                justify-content: flex-start;
                padding: 0 16px 16px;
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

        @media (max-width: 560px) {
            .summary-row {
                grid-template-columns: 1fr 1fr;
            }

            .booking-card-inner {
                grid-template-columns: 1fr;
            }

            .booking-img-wrap {
                height: 160px;
            }

            .section-header {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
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
            <div class="nav-item"><a href="<?= base_url('dashboardpelanggan') ?>" class="nav-link"><i class="bi bi-grid-1x2-fill nav-icon"></i> Dashboard</a></div>
            <div class="nav-item"><a href="<?= base_url('services') ?>" class="nav-link"><i class="bi bi-stars nav-icon"></i> Daftar Layanan</a></div>
            <div class="nav-item"><a href="<?= base_url('bookings') ?>" class="nav-link active"><i class="bi bi-calendar3 nav-icon"></i> Booking Saya</a></div>
            <div class="nav-item"><a href="<?= base_url('ratings') ?>" class="nav-link"><i class="bi bi-star-half nav-icon"></i> Review Saya</a></div>
            <div class="nav-section-label">AKUN</div>
            <div class="nav-item"><a href="<?= base_url('profil') ?>" class="nav-link"><i class="bi bi-person nav-icon"></i> Profil Saya</a></div>
            <div class="nav-item"><a href="<?= base_url('logout') ?>" class="nav-link"><i class="bi bi-box-arrow-left nav-icon"></i> Logout</a></div>
        </div>
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-avatar"><?= strtoupper(mb_substr(session()->get('nama_pelanggan') ?? 'U', 0, 1)) ?></div>
                <div>
                    <div class="sidebar-user-name"><?= session()->get('nama_pelanggan') ?></div>
                    <div class="sidebar-user-role">Pelanggan</div>
                </div>
            </div>
        </div>
    </aside>

    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-btn" id="menu-btn"><i class="bi bi-list"></i></button>
            <div class="topbar-greeting">Booking Saya, <span><?= session()->get('nama_pelanggan') ?></span></div>
        </div>
        <div class="topbar-right">
            <a href="<?= base_url('services') ?>" class="icon-btn" title="Tambah Booking"><i class="bi bi-plus-lg"></i></a>
            <a href="<?= base_url('profil') ?>" class="header-profile">
                <img src="<?= base_url('') ?>" class="header-avatar" onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode(session()->get('nama_pelanggan')) ?>&background=1a6ed4&color=fff&size=60'">
                <span class="header-name"><?= session()->get('nama_pelanggan') ?></span>
            </a>
        </div>
    </header>

    <main class="main">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert-success"><i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-danger"><i class="bi bi-exclamation-circle-fill"></i> <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <?php if (!empty($refund_alerts)): ?>
            <?php foreach ($refund_alerts as $ra): ?>
                <div class="alert-success" style="background:#AEE2FF; border-left-color:#39B1D1; color:#2C5EAD;">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    <div>
                        <strong>Refund Berhasil!</strong> Booking <strong>#<?= $ra['id_booking'] ?></strong>
                        telah dibatalkan dan dana sebesar
                        <strong>Rp <?= number_format($ra['jumlah_bayar'], 0, ',', '.') ?></strong>
                        dikembalikan ke kamu.
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        <div class="section-header">
            <div>
                <h2 class="section-title"><i class="bi bi-calendar3"></i> Booking Saya</h2>
                <p class="section-sub">Kelola semua riwayat dan jadwal booking-mu di sini</p>
            </div>
        </div>

        <div class="summary-row">
            <div class="summary-card">
                <div class="summary-icon blue"><i class="bi bi-calendar-check"></i></div>
                <div>
                    <div class="summary-number"><?= $summary['total'] ?? 0 ?></div>
                    <div class="summary-label">Total Booking</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon amber"><i class="bi bi-hourglass-split"></i></div>
                <div>
                    <div class="summary-number"><?= $summary['menunggu'] ?? 0 ?></div>
                    <div class="summary-label">Menunggu Konfirmasi</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon violet"><i class="bi bi-gear-wide-connected"></i></div>
                <div>
                    <div class="summary-number"><?= $summary['diproses'] ?? 0 ?></div>
                    <div class="summary-label">Sedang Diproses</div>
                </div>
            </div>
            <div class="summary-card">
                <div class="summary-icon teal"><i class="bi bi-patch-check-fill"></i></div>
                <div>
                    <div class="summary-number"><?= $summary['selesai'] ?? 0 ?></div>
                    <div class="summary-label">Selesai</div>
                </div>
            </div>
        </div>

        <div class="filter-bar" id="filter-bar">
            <button class="filter-tab active" data-filter="semua">Semua <span class="tab-count"><?= $summary['total'] ?? 0 ?></span></button>
            <button class="filter-tab" data-filter="menunggu">Menunggu <span class="tab-count"><?= $summary['menunggu'] ?? 0 ?></span></button>
            <button class="filter-tab" data-filter="diproses">Diproses <span class="tab-count"><?= $summary['diproses'] ?? 0 ?></span></button>
            <button class="filter-tab" data-filter="selesai">Selesai <span class="tab-count"><?= $summary['selesai'] ?? 0 ?></span></button>
            <button class="filter-tab" data-filter="batal">Dibatalkan <span class="tab-count"><?= $summary['batal'] ?? 0 ?></span></button>
        </div>

        <div class="booking-list" id="booking-list">
            <?php if (!empty($bookings)): ?>
                <?php foreach ($bookings as $b): ?>
                    <?php
                    $status = $b['status'];
                    $adaDiskon = $b['ada_diskon'] ?? false;
                    $persenDiskon = $b['persen_diskon'] ?? 0;
                    $totalHarga = $b['total_harga'] ?? 0;
                    $hargaAsli = $adaDiskon && isset($b['rasio_diskon']) ? round($totalHarga / $b['rasio_diskon']) : $totalHarga;
                    $badgeClass = match ($status) {
                        'diproses' => 'badge-process',
                        'selesai' => 'badge-done',
                        'batal' => 'badge-cancelled',
                        default => 'badge-pending'
                    };
                    $badgeIcon = match ($status) {
                        'diproses' => 'bi-gear-wide-connected',
                        'selesai' => 'bi-patch-check-fill',
                        'batal' => 'bi-x-circle-fill',
                        default => 'bi-hourglass-split'
                    };
                    $badgeLabel = match ($status) {
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                        'batal' => 'Dibatalkan',
                        default => 'Menunggu'
                    };
                    ?>
                    <div class="booking-card" data-status="<?= $status ?>">
                        <div class="booking-card-inner">
                            <div class="booking-img-wrap"><img src="<?= base_url('uploads/layanan/' . esc($b['foto'] ?? '')) ?>" class="booking-img" onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($b['nama_layanan'] ?? 'L') ?>&background=1a6ed4&color=fff&size=200'"></div>
                            <div class="booking-body">
                                <div>
                                    <div class="booking-top">
                                        <div>
                                            <div class="booking-name"><?= esc($b['nama_layanan'] ?? '-') ?></div>
                                            <div class="booking-code">Kode: <span>#<?= esc($b['id_booking'] ?? '-') ?></span></div>
                                        </div>
                                    </div>
                                    <div class="booking-meta">
                                        <div class="meta-item"><i class="bi bi-calendar-event-fill"></i> <?= isset($b['jadwal_layanan']) ? date('d M Y', strtotime($b['jadwal_layanan'])) : '-' ?></div>
                                        <div class="meta-item"><i class="bi bi-clock-fill"></i> <?= isset($b['jam_layanan']) ? date('H:i', strtotime($b['jam_layanan'])) . ' WIB' : '-' ?></div>
                                        <?php if (!empty($b['alamat'])): ?><div class="meta-item"><i class="bi bi-geo-alt-fill"></i> <?= esc($b['alamat']) ?></div><?php endif; ?>
                                    </div>
                                </div>
                                <div class="booking-footer-row">
                                    <div class="booking-price">
                                        <?php if ($adaDiskon): ?>
                                            <span class="text-muted text-decoration-line-through small me-2">Rp <?= number_format($hargaAsli, 0, ',', '.') ?></span>
                                            <span class="text-success">Rp <?= number_format($totalHarga, 0, ',', '.') ?></span>
                                            <span class="discount-badge"><i class="bi bi-tag-fill"></i> Hemat <?= $persenDiskon ?>%</span>
                                        <?php else: ?>
                                            Rp <?= number_format($totalHarga, 0, ',', '.') ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="booking-actions">
                                        <button onclick="showDetail('<?= $b['id_booking'] ?>')" class="btn-action btn-detail"><i class="bi bi-eye-fill"></i> Detail</button>
                                        <?php if ($status === 'menunggu'): ?>
                                            <?php $sudahLunasMidtrans = ($b['metode_bayar'] === 'midtrans' && $b['status_bayar'] === 'lunas'); ?>
                                            <?php $belumBayarMidtrans = ($b['metode_bayar'] === 'midtrans' && $b['status_bayar'] !== 'lunas'); ?>

                                            <?php if ($sudahLunasMidtrans): ?>
                                                <button type="button" class="btn-action btn-cancel"
                                                    onclick="infoCancelTransfer('<?= $b['id_booking'] ?>')">
                                                    <i class="bi bi-x-circle"></i> Batalkan
                                                </button>
                                            <?php elseif ($belumBayarMidtrans): ?>
                                                <span class="btn-action" style="background:var(--amber-50); color:var(--amber-700); 
border:1px solid rgba(245,156,10,0.2); cursor:default;">
                                                    <i class="bi bi-hourglass-split"></i> Menunggu Verifikasi
                                                </span>
                                            <?php else: ?>
                                                <button class="btn-action btn-cancel"
                                                    onclick="confirmCancel('<?= $b['id_booking'] ?>', '<?= esc($b['nama_layanan']) ?>')">
                                                    <i class="bi bi-x-circle"></i> Batalkan
                                                </button>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <?php if ($status === 'selesai' && !empty($b['id_cleaner'])): ?>
                                            <?php
                                            $cleanerArr = json_decode($b['id_cleaner'], true);
                                            $cleanerNama = $b['nama_cleaner'] ?? '';
                                            // Buat pasangan id => nama
                                            $cleanerNames = explode(', ', $cleanerNama);
                                            $cleanerPairs = [];
                                            if (is_array($cleanerArr)) {
                                                foreach ($cleanerArr as $idx => $cid) {
                                                    $cleanerPairs[] = [
                                                        'id' => $cid,
                                                        'nama' => $cleanerNames[$idx] ?? 'Cleaner'
                                                    ];
                                                }
                                            }
                                            $cleanerJson = json_encode($cleanerPairs);
                                            ?>
                                            <button onclick="showReview('<?= $b['id_booking'] ?>', <?= htmlspecialchars($cleanerJson, ENT_QUOTES) ?>)"
                                                class="btn-action btn-review">
                                                <i class="bi bi-star-fill"></i> Beri Review
                                            </button>
                                        <?php endif; ?>
                                        <?php if (in_array($status, ['selesai', 'batal'])): ?>
                                            <button onclick="showRebook('<?= $b['id_booking'] ?>', <?= (int)$hargaAsli ?>)" class="btn-action btn-rebook"><i class="bi bi-arrow-clockwise"></i>Pesan Lagi</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="booking-status-col">
                                <?php if ($status === 'batal'): ?>
                                    <?php
                                    // Cek apakah booking ini direfund
                                    $isRefund = ($b['refund_status'] === 'sudah');
                                    ?>
                                    <?php if ($isRefund): ?>
                                        <span class="status-badge badge-cancelled" style="background:#e0f2fe; color:#0369a1;">
                                            <i class="bi bi-arrow-repeat"></i> Dibatalkan - Refund
                                        </span>
                                        <small class="text-muted mt-1" style="font-size: 11px;">Dana dikembalikan</small>
                                    <?php else: ?>
                                        <span class="status-badge badge-cancelled">
                                            <i class="bi bi-x-circle-fill"></i> Dibatalkan
                                        </span>
                                        <small class="text-muted mt-1" style="font-size: 11px;">Pembatalan dari pihak Anda</small>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="status-badge <?= $badgeClass ?>">
                                        <i class="bi <?= $badgeIcon ?>"></i> <?= $badgeLabel ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state"><i class="bi bi-calendar-x empty-icon"></i>
                    <h5>Belum ada booking</h5>
                    <p>Kamu belum memiliki riwayat booking. Yuk, mulai pesan layanan pertamamu!</p><a href="<?= base_url('services') ?>" class="btn-new-booking"><i class="bi bi-plus-circle-fill"></i> Lihat Layanan</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer"><span>© 2026 Cleanify</span></footer>

    <!-- MODAL CANCEL -->
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill"></i> Batalkan Booking</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah kamu yakin ingin membatalkan booking <strong id="cancel-service-name"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer"><button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Tidak, Kembali</button><a href="#" id="cancel-confirm-btn" class="btn-modal-confirm"><i class="bi bi-x-circle"></i> Ya, Batalkan</a></div>
            </div>
        </div>
    </div>

    <!-- MODAL DETAIL -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-info-circle-fill"></i> Detail Booking</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <!-- untuk memanggil struk bayar-->
                <div class="modal-body" id="detailModalBody">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary"></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Tutup</button></div>
            </div>
        </div>
    </div>

    <!-- MODAL REBOOK -->
    <div class="modal fade" id="rebookModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-arrow-repeat"></i> Pesan Lagi Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="rebookForm" action="<?= base_url('bookings/rebook') ?>" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="id_booking_lama" id="rebook_booking_id">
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
                                <span id="waktuReBookingDisplay">—</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Pelaksanaan</label>
                            <input type="date" name="tanggal_booking" id="rebook_tanggal" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Jam Mulai</label>
                            <select name="jam_booking" id="rebook_jam" class="form-control" required>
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

                        <!-- PROMO CODE - ID UNIK -->
                        <div class="promo-group">
                            <label><i class="bi bi-ticket-perforated"></i> Kode Promo (Opsional)</label>
                            <div class="promo-input-group">
                                <input type="text" id="rb_kode_promo" class="form-control" placeholder="Masukkan kode promo">
                                <button type="button" class="btn-check-promo" onclick="applyPromoRebook()">Terapkan</button>
                            </div>
                            <div id="rb_promoMessage" class="discount-info"></div>

                            <!-- Reward Section - sama persis dengan f_layanan -->
                            <div id="rewardSection" style="display:none; margin-top:10px; padding:10px; 
     background:var(--amber-50); border-radius:var(--radius-sm); 
     border:1px solid rgba(245,156,10,0.2);">
                                <label style="display:flex; align-items:center; gap:10px; cursor:pointer; margin:0;">
                                    <input type="checkbox" id="pakai_reward" name="pakai_reward"
                                        value="1" onchange="toggleReward(this)">
                                    <div>
                                        <span style="font-weight:500; color:var(--amber-700);">
                                            <i class="bi bi-star-fill"></i> Diskon 10%
                                        </span>
                                        <div id="infoPoin" style="font-size:12px; color:var(--amber-700);"></div>
                                    </div>
                                </label>
                            </div>

                            <div id="rb_totalDisplay" class="total-price"></div>
                        </div>

                        <input type="hidden" name="total_harga" id="rb_total_harga_input">
                        <input type="hidden" name="kode_promo" id="rb_kode_promo_input">

                        <!-- PAYMENT SECTION - ID UNIK -->
                        <div class="payment-section">
                            <div class="payment-title">Metode Pembayaran <span class="text-danger">*</span></div>
                            <div class="payment-options">
                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="cash" onchange="togglePaymentRebook()"> Cash
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="midtrans" onchange="togglePaymentRebook()"> Transfer
                                </label>
                            </div>

                            <div id="rb_cashSection" class="cash-input-group">
                                <div style="padding: 10px 14px; background: var(--teal-50); border-radius: var(--radius-sm); 
        font-size: 13px; color: var(--teal-700);">
                                    <i class="bi bi-info-circle-fill"></i>
                                    Pembayaran dilakukan saat cleaner tiba di lokasi Anda.
                                </div>
                            </div>

                            <div id="rb_transferSection" class="bank-info">
                                <h6><i class="bi bi-bank"></i> Informasi Transfer</h6>
                                <div class="bank-details">
                                    <strong>Bank Mandiri</strong><br>
                                    PT. Cleanify Indonesia<br>
                                    Rek: 123-456-7890
                                </div>
                                <small class="text-muted">*Setelah booking, silakan transfer sesuai total harga</small>
                            </div>

                            <div id="rb_uploadSection" class="upload-section">
                                <label>Upload Bukti Transfer <span class="text-danger">*</span></label>
                                <div class="upload-area" onclick="document.getElementById('rb_bukti_transfer').click()">
                                    <div class="upload-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                                    <div class="upload-text">Klik atau drag & drop file di sini<br>
                                        <small>Format: JPG, PNG (Max 2MB)</small>
                                    </div>
                                </div>
                                <input type="file" name="bukti_transfer" id="rb_bukti_transfer"
                                    accept=".jpg,.jpeg,.png" style="display: none;"
                                    onchange="handleFileSelectRebook(this)">
                                <div id="rb_fileInfo" class="file-info">
                                    <span class="file-name" id="rb_fileName"></span>
                                    <span class="remove-file" onclick="removeFileRebook()">
                                        <i class="bi bi-trash"></i> Hapus
                                    </span>
                                </div>
                            </div>

                            <div id="rb_onlineSection" style="display:none; margin-top:10px; padding:12px;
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
                                <div style="margin-top:10px; padding:8px; background:white; border-radius:var(--radius-sm);
                     font-size:12px; color:var(--neutral-400); border:1px solid var(--neutral-200);">
                                    <i class="bi bi-shield-lock-fill" style="color:var(--teal-500);"></i>
                                    Transaksi dijamin aman & terenkripsi oleh Midtrans
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-modal-confirm" style="background: var(--teal-500);">Pesan Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL REVIEW -->
    <div class="modal fade" id="reviewModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-star-fill"></i> Beri Review untuk Cleaner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="reviewForm" action="<?= base_url('ratings/save') ?>" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id_cleaner" id="review_cleaner_id">

                        <!-- Pilihan cleaner (muncul jika > 1 cleaner) -->
                        <div class="form-group" id="cleanerSelectGroup" style="display:none;">
                            <label><i class="bi bi-person-badge"></i> Pilih Cleaner yang ingin direview</label>
                            <select id="cleanerSelect" class="form-control" onchange="selectCleaner(this.value)">
                                <option value="">-- Pilih Cleaner --</option>
                            </select>
                        </div>

                        <!-- Info cleaner terpilih (jika hanya 1 cleaner) -->
                        <div class="form-group" id="cleanerSingleInfo">
                            <label>Cleaner</label>
                            <p class="form-control-plaintext" id="review_cleaner_nama">-</p>
                        </div>

                        <div class="form-group">
                            <label>Rating</label>
                            <div class="rating-stars" style="display:flex; gap:8px; font-size:32px; cursor:pointer;">
                                <i class="bi bi-star" data-rating="1"></i>
                                <i class="bi bi-star" data-rating="2"></i>
                                <i class="bi bi-star" data-rating="3"></i>
                                <i class="bi bi-star" data-rating="4"></i>
                                <i class="bi bi-star" data-rating="5"></i>
                            </div>
                            <input type="hidden" name="rating" id="rating_value" required>
                        </div>
                        <div class="form-group">
                            <label>Komentar</label>
                            <textarea name="komentar" class="form-control" rows="3"
                                placeholder="Tulis pengalaman Anda dengan cleaner ini..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-modal-confirm" style="background:var(--amber-500);">Kirim Review</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="loader" style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.7); z-index:9999; align-items:center; justify-content:center;">
        <div class="loader"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // ============ VARIABLES ============
        let selectedServicesArray = [];
        let currentTotalAsli = 0;
        let currentDiskon = 0;
        let currentTotalBayar = 0;
        let selectedFile = null;

        // ============ SIDEBAR ============
        document.getElementById('menu-btn')?.addEventListener('click', function() {
            document.getElementById('sidebar')?.classList.toggle('open');
        });

        // ============ CANCEL MODAL ============
        const cancelModal = new bootstrap.Modal(document.getElementById('cancelModal'));

        function confirmCancel(id, nama) {
            document.getElementById('cancel-service-name').textContent = nama;
            document.getElementById('cancel-confirm-btn').href = '<?= base_url('bookings/cancel/') ?>' + id;
            cancelModal.show();
        }

        function infoCancelTransfer(id) {
            const nomorAdmin = '6283840583802'; // format internasional tanpa "+" atau "0" di depan
            const pesan = encodeURIComponent(
                'Halo admin, saya mau melakukan pembatalan booking #' + id +
                ' yang sudah saya bayar via transfer.'
            );

            alert('Karena pembayaran sudah dilakukan via transfer, pembatalan tidak bisa dilakukan otomatis.\n\nKamu akan diarahkan ke WhatsApp admin untuk proses pembatalan.');

            window.open('https://wa.me/' + nomorAdmin + '?text=' + pesan, '_blank');
        }
        // ============ DETAIL MODAL ============
        const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));

        function showDetail(id) {
            const body = document.getElementById('detailModalBody');
            body.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>';
            detailModal.show();

            fetch('<?= base_url('bookings/getDetailJson/') ?>' + id)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const b = data.booking;

                        // Build layanan list
                        let layananHtml = '';
                        if (b.layanan && b.layanan.length > 0) {
                            layananHtml = '<ul class="list-unstyled mb-0">';
                            b.layanan.forEach(l => {
                                const rasio = b.rasio_diskon || 1;
                                const hargaSetelah = l.harga * rasio;
                                const subSetelah = l.subtotal * rasio;
                                if (b.ada_diskon) {
                                    layananHtml += `
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                ${l.nama_layanan}
                                <span class="text-muted text-decoration-line-through ms-1">Rp ${new Intl.NumberFormat('id-ID').format(l.harga)}</span>
                                <span class="text-success">Rp ${new Intl.NumberFormat('id-ID').format(hargaSetelah)}</span>
                                x ${l.jumlah} =
                                <span class="text-muted text-decoration-line-through">Rp ${new Intl.NumberFormat('id-ID').format(l.subtotal)}</span>
                                <span class="text-success fw-bold">Rp ${new Intl.NumberFormat('id-ID').format(subSetelah)}</span>
                            </li>`;
                                } else {
                                    layananHtml += `
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                ${l.nama_layanan} - Rp ${new Intl.NumberFormat('id-ID').format(l.harga)} x ${l.jumlah} = 
                                <span class="fw-bold">Rp ${new Intl.NumberFormat('id-ID').format(l.subtotal)}</span>
                            </li>`;
                                }
                            });
                            layananHtml += '</ul>';
                        }

                        const statusClass = {
                            'menunggu': 'bg-warning text-dark',
                            'diproses': 'bg-primary',
                            'selesai': 'bg-success',
                            'batal': 'bg-danger'
                        } [b.status] || 'bg-secondary';

                        let totalHtml = '';
                        if (b.ada_diskon) {
                            const totalAsli = b.total_harga / b.rasio_diskon;
                            totalHtml = `
                    <span class="text-muted text-decoration-line-through small me-2">
                        Rp ${new Intl.NumberFormat('id-ID').format(totalAsli)}
                    </span>
                    <span class="text-success fw-bold">
                        Rp ${new Intl.NumberFormat('id-ID').format(b.total_harga)}
                    </span>
                    <span class="discount-badge ms-2">
                        <i class="bi bi-tag-fill"></i> Hemat ${b.persen_diskon}%
                    </span>`;
                        } else {
                            totalHtml = `<span class="fw-bold text-primary">Rp ${new Intl.NumberFormat('id-ID').format(b.total_harga)}</span>`;
                        }

                        let cleanerHtml = '';
                        if (b.nama_cleaner) {
                            cleanerHtml = `
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small mb-1">Cleaner</div>
                        <div style="background: var(--blue-50); border: 1px solid var(--blue-100); border-radius: var(--radius-sm); padding: 10px 14px;">
                            <div style="font-weight: 600; color: var(--neutral-800);">${b.nama_cleaner}</div>
                        </div>
                    </div>`;
                        } else {
                            cleanerHtml = `
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small mb-1">Cleaner</div>
                        <div style="background: var(--amber-50); border: 1px solid rgba(245,156,10,0.2); border-radius: var(--radius-sm); padding: 10px 14px; color: var(--amber-700); font-size: 13px;">
                            <i class="bi bi-hourglass-split me-1"></i> Cleaner belum ditugaskan
                        </div>
                    </div>`;
                        }

                        let pembayaranHtml = '';
                        if (b.pembayaran) {
                            const p = b.pembayaran;
                            const metodLabel = p.metode_bayar === 'cash' ?
                                '<span class="badge bg-success">Cash</span>' :
                                '<span class="badge bg-primary">Transfer</span>';
                            const tglBayar = new Date(p.tanggal_bayar).toLocaleDateString('id-ID', {
                                day: 'numeric',
                                month: 'long',
                                year: 'numeric'
                            });
                            const jamBayar = new Date(p.tanggal_bayar).toLocaleTimeString('id-ID', {
                                hour: '2-digit',
                                minute: '2-digit'
                            });
                            let buktiHtml = '';
                            if (p.bukti_transfer) {
                                buktiHtml = `
                        <div class="col-md-12 mb-2">
                            <div class="text-muted small mb-1">Bukti Transfer</div>
                            <a href="uploads/bukti_transfer/${p.bukti_transfer}" target="_blank">
                                <img src="uploads/bukti_transfer/${p.bukti_transfer}" 
                                    style="max-width:80px; border-radius:8px; border:1px solid #dee2e6; cursor:pointer;">
                            </a>
                        </div>`;
                            }
                            pembayaranHtml = `
                    <div class="col-md-12 mb-3">
                        <div class="text-muted small mb-2 fw-semibold">
                            <i class="bi bi-credit-card-fill me-1" style="color:var(--blue-500)"></i> Informasi Pembayaran
                        </div>
                        <div style="background:var(--neutral-50); border:1px solid var(--neutral-200); border-radius:var(--radius-md); padding:14px;">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <div class="text-muted small">ID Pembayaran</div>
                                    <div class="fw-semibold">#${p.id_pembayaran}</div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="text-muted small">Metode Pembayaran</div>
                                    <div>${metodLabel}</div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="text-muted small">Tanggal Pembayaran</div>
                                    <div>${tglBayar}, ${jamBayar} WIB</div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="text-muted small">Total Pembayaran</div>
                                    <div class="fw-bold" style="color:var(--blue-600)">
                                        Rp ${new Intl.NumberFormat('id-ID').format(p.jumlah_bayar)}
                                    </div>
                                </div>
                                ${buktiHtml}
                                <div class="col-md-6 mb-2">
                                    <a href="<?= base_url('bookings/strukbayar/') ?>${b.id_booking}" 
                                        target="_blank"
                                        style="color:var(--blue-600); font-weight:600; text-decoration:none;">
                                        Download Struk
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>`;
                        } else {
                            pembayaranHtml = `
                    <div class="col-md-12 mb-3">
                        <div class="text-muted small mb-1">Informasi Pembayaran</div>
                        <div style="background:var(--amber-50); border:1px solid rgba(245,156,10,0.2); border-radius:var(--radius-sm); padding:10px 14px; color:var(--amber-700); font-size:13px;">
                            <i class="bi bi-exclamation-circle me-1"></i> Data pembayaran tidak ditemukan
                        </div>
                    </div>`;
                        }

                        body.innerHTML = `
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">ID Booking</div>
                        <div class="fw-semibold">#${b.id_booking}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Status</div>
                        <span class="badge ${statusClass}">${b.status_label}</span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Tanggal Booking</div>
                        <div>${new Date(b.tanggal_booking).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })} — ${b.jam_booking} WIB</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Jadwal Layanan</div>
                        <div>${new Date(b.jadwal_layanan).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })} — ${b.jam_layanan} WIB</div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="text-muted small">Alamat</div>
                        <div>${b.alamat || '-'}</div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="text-muted small mb-1">Layanan yang Dipesan</div>
                        <div style="background: var(--neutral-50); border: 1px solid var(--neutral-200); border-radius: var(--radius-sm); padding: 12px;">
                            ${layananHtml}
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Total Harga</div>
                        <div>${totalHtml}</div>
                    </div>
                    ${cleanerHtml}
                    ${pembayaranHtml}
                </div>`;
                    } else {
                        body.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                    }
                })
                .catch(() => {
                    body.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan. Silakan coba lagi.</div>';
                });
        }

        // ============ MULTI SELECT LAYANAN (SEPERTI DI F_LAYANAN) ============
        function updateSelectedServices() {
            const checkboxes = document.querySelectorAll('.service-checkbox');
            selectedServicesArray = [];

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    selectedServicesArray.push({
                        id: parseInt(cb.value),
                        name: cb.dataset.name,
                        price: parseInt(cb.dataset.price)
                    });
                }
            });

            displaySelectedServices();
            updateTotalHarga();
        }

        function displaySelectedServices() {
            const container = document.getElementById('selectedServicesContainer');
            const listContainer = document.getElementById('selectedServicesList');
            const totalSpan = document.getElementById('selectedTotalPrice');

            if (selectedServicesArray.length === 0) {
                container.style.display = 'none';
                return;
            }

            container.style.display = 'block';
            let html = '';
            selectedServicesArray.forEach((service, index) => {
                html += `
                    <div class="selected-service-item">
                        <span>${service.name}</span>
                        <div>
                            <span class="text-primary fw-semibold">Rp ${new Intl.NumberFormat('id-ID').format(service.price)}</span>
                            <span class="remove-selected-service" onclick="removeSelectedService(${index})">
                                <i class="bi bi-trash"></i>
                            </span>
                        </div>
                    </div>
                `;
            });
            listContainer.innerHTML = html;

            const total = selectedServicesArray.reduce((sum, s) => sum + s.price, 0);
            totalSpan.innerHTML = `Rp ${new Intl.NumberFormat('id-ID').format(total)}`;
        }

        function removeSelectedService(index) {
            const checkboxes = document.querySelectorAll('.service-checkbox');
            const serviceToRemove = selectedServicesArray[index];
            checkboxes.forEach(cb => {
                if (parseInt(cb.value) === serviceToRemove.id && cb.checked) {
                    cb.checked = false;
                }
            });
            selectedServicesArray.splice(index, 1);
            displaySelectedServices();
            updateTotalHarga();
        }

        function updateTotalHarga() {
            currentTotalAsli = selectedServicesArray.reduce((sum, s) => sum + s.price, 0);

            if (currentDiskon > 0) {
                currentTotalBayar = currentTotalAsli - currentDiskon;
                document.getElementById('totalDisplay').innerHTML = `<span class="text-muted text-decoration-line-through">Rp ${new Intl.NumberFormat('id-ID').format(currentTotalAsli)}</span> <span class="text-success ms-2">Rp ${new Intl.NumberFormat('id-ID').format(currentTotalBayar)}</span> <span class="discount-badge ms-2"><i class="bi bi-tag-fill"></i> Hemat 20%</span>`;
                document.getElementById('total_harga_input').value = currentTotalBayar;
            } else {
                currentTotalBayar = currentTotalAsli;
                document.getElementById('totalDisplay').innerHTML = `Rp ${new Intl.NumberFormat('id-ID').format(currentTotalAsli)}`;
                document.getElementById('total_harga_input').value = currentTotalAsli;
            }
        }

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

            // Cek poin saat halaman load
            fetch('/cekReward', {
                    method: 'POST'
                })
                .then(r => r.json())
                .then(data => {
                    if (data.valid) {
                        document.getElementById('reward-section').style.display = 'block';
                        document.getElementById('info-poin').textContent = '(Poin kamu: ' + data.poin + ')';
                    }
                });

            // Kalau reward dicentang, kosongkan kode promo
            document.getElementById('pakai_reward')?.addEventListener('change', function() {
                if (this.checked) {
                    document.getElementById('kode_promo').value = '';
                    document.getElementById('kode_promo').disabled = true;
                } else {
                    document.getElementById('kode_promo').disabled = false;
                }
            });
        }

        function calculateChange() {
            const changeDisplay = document.getElementById('changeDisplay');
            const total = currentTotalBayar;

            if (!isNaN(jumlahBayar) && jumlahBayar > 0 && total > 0) {
                if (jumlahBayar >= total) {
                    changeDisplay.innerHTML = `<i class="bi bi-calculator-fill"></i> Kembalian: Rp ${new Intl.NumberFormat('id-ID').format(jumlahBayar - total)}`;
                    changeDisplay.style.background = 'var(--teal-50)';
                    changeDisplay.style.color = 'var(--teal-700)';
                } else {
                    changeDisplay.innerHTML = `<i class="bi bi-exclamation-triangle-fill"></i> Uang kurang Rp ${new Intl.NumberFormat('id-ID').format(total - jumlahBayar)}`;
                    changeDisplay.style.background = '#ffe6e6';
                    changeDisplay.style.color = '#dc3545';
                }
                changeDisplay.style.display = 'block';
            } else {
                changeDisplay.style.display = 'none';
            }
        }

        // ============ FILE UPLOAD ============
        function handleFileSelect(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                if (!['image/jpeg', 'image/jpg', 'image/png'].includes(file.type)) {
                    alert('Format file harus JPG atau PNG');
                    input.value = '';
                    return;
                }
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file maksimal 2MB');
                    input.value = '';
                    return;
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

        const uploadArea = document.getElementById('uploadArea');
        if (uploadArea) {
            uploadArea.addEventListener('dragover', e => {
                e.preventDefault();
                uploadArea.classList.add('dragover');
            });
            uploadArea.addEventListener('dragleave', e => {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
            });
            uploadArea.addEventListener('drop', e => {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
                const files = e.dataTransfer.files;
                if (files.length) {
                    document.getElementById('bukti_transfer').files = files;
                    handleFileSelect(document.getElementById('bukti_transfer'));
                }
            });
        }

        // ============ REBOOK MODAL ============
        const rebookModal = new bootstrap.Modal(document.getElementById('rebookModal'));

        function showRebook(bookingId, hargaAsli) {
            rbDiskon = 0;
            rbTotalHarga = hargaAsli || 0;
            rbTotalBayar = hargaAsli || 0;

            document.getElementById('rebook_booking_id').value = bookingId;
            document.getElementById('rebook_tanggal').value = '';
            document.getElementById('rebook_jam').value = '';
            document.getElementById('rb_kode_promo').value = '';
            document.getElementById('rb_promoMessage').innerHTML = '';
            document.getElementById('rb_totalDisplay').innerHTML =
                `Total: <span class="fw-bold text-primary">Rp ${new Intl.NumberFormat('id-ID').format(rbTotalHarga)}</span>`;
            document.getElementById('rb_total_harga_input').value = rbTotalHarga;
            document.querySelectorAll('#rebookModal input[name="metode_pembayaran"]').forEach(r => r.checked = false);
            document.getElementById('rb_cashSection').classList.remove('show');
            document.getElementById('rb_transferSection').classList.remove('show');
            document.getElementById('rb_uploadSection').classList.remove('show');
            removeFileRebook();

            const tomorrow = new Date();
            //tomorrow.setDate(tomorrow.getDate() + 1);
            document.getElementById('rebook_tanggal').min = tomorrow.toISOString().split('T')[0];

            rebookModal.show();
            cekRewardRebook();
            filterAvailableTimes();
            document.getElementById('rebook_tanggal').addEventListener('change', filterAvailableTimes);

            // Tampilkan waktu booking saat ini
            const now = new Date();
            const formatted = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            }) + ', ' + now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            }) + ' WIB';
            document.getElementById('waktuReBookingDisplay').textContent = formatted;
        }

        function filterAvailableTimes() {
            const tanggal = document.getElementById('rebook_tanggal').value;
            const waktuSelect = document.getElementById('rebook_jam');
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

        // ============ REVIEW MODAL ============
        const reviewModal = new bootstrap.Modal(document.getElementById('reviewModal'));

        function showReview(bookingId, cleanerPairs) {
            // Reset form
            document.getElementById('rating_value').value = '';
            document.querySelectorAll('#reviewModal .rating-stars i').forEach(s => {
                s.classList.remove('bi-star-fill');
                s.classList.add('bi-star');
            });

            const selectGroup = document.getElementById('cleanerSelectGroup');
            const singleInfo = document.getElementById('cleanerSingleInfo');
            const select = document.getElementById('cleanerSelect');

            if (cleanerPairs.length === 1) {
                // Hanya 1 cleaner, langsung set
                selectGroup.style.display = 'none';
                singleInfo.style.display = 'block';
                document.getElementById('review_cleaner_id').value = cleanerPairs[0].id;
                document.getElementById('review_cleaner_nama').innerHTML = `<strong>${cleanerPairs[0].nama}</strong>`;
            } else {
                // > 1 cleaner, tampilkan dropdown
                selectGroup.style.display = 'block';
                singleInfo.style.display = 'none';
                document.getElementById('review_cleaner_id').value = '';

                // Isi dropdown
                select.innerHTML = '<option value="">-- Pilih Cleaner --</option>';
                cleanerPairs.forEach(c => {
                    select.innerHTML += `<option value="${c.id}" data-nama="${c.nama}">${c.nama}</option>`;
                });
            }

            reviewModal.show();
        }

        function selectCleaner(cleanerId) {
            const select = document.getElementById('cleanerSelect');
            const selected = select.options[select.selectedIndex];
            document.getElementById('review_cleaner_id').value = cleanerId;
        }

        // Rating stars
        document.querySelectorAll('#reviewModal .rating-stars i').forEach(star => {
            star.addEventListener('click', function() {
                const rating = this.dataset.rating;
                document.getElementById('rating_value').value = rating;
                document.querySelectorAll('#reviewModal .rating-stars i').forEach((s, i) => {
                    s.classList.toggle('bi-star-fill', i < rating);
                    s.classList.toggle('bi-star', i >= rating);
                });
            });
        });

        // ============ FILTER TABS ============
        const tabs = document.querySelectorAll('.filter-tab');
        const cards = document.querySelectorAll('.booking-card');
        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                tabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                const filter = this.dataset.filter;
                cards.forEach(card => card.style.display = (filter === 'semua' || card.dataset.status === filter) ? '' : 'none');
            });
        });

        // ============ REBOOK - VARIABEL & FUNGSI TERPISAH ============
        let rbTotalHarga = 0;
        let rbDiskon = 0;
        let rbTotalBayar = 0;

        function applyPromoRebook() {
            const kode = document.getElementById('rb_kode_promo').value.trim().toUpperCase();
            const msg = document.getElementById('rb_promoMessage');

            if (kode === '') {
                rbDiskon = 0;
                rbTotalBayar = rbTotalHarga;
                msg.innerHTML = '';
                document.getElementById('rb_totalDisplay').innerHTML =
                    `Total: Rp ${new Intl.NumberFormat('id-ID').format(rbTotalHarga)}`;
                document.getElementById('rb_total_harga_input').value = rbTotalHarga;
                document.getElementById('rb_kode_promo_input').value = '';
                return;
            }

            fetch('<?= base_url('bookings/cekPromo') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams({
                        kode_promo: kode,
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.valid) {
                        rbDiskon = rbTotalHarga * 0.2;
                        rbTotalBayar = rbTotalHarga - rbDiskon;
                        msg.innerHTML = `<i class="bi bi-check-circle-fill"></i> ${data.pesan}`;
                        msg.style.color = 'var(--teal-700)';
                        document.getElementById('rb_totalDisplay').innerHTML =
                            `<span class="text-muted text-decoration-line-through">Rp ${new Intl.NumberFormat('id-ID').format(rbTotalHarga)}</span>
                 <span class="text-success ms-2">Rp ${new Intl.NumberFormat('id-ID').format(rbTotalBayar)}</span>
                 <span class="discount-badge ms-2"><i class="bi bi-tag-fill"></i> Hemat 20%</span>`;
                        document.getElementById('rb_total_harga_input').value = rbTotalBayar;
                        document.getElementById('rb_kode_promo_input').value = kode;
                    } else {
                        rbDiskon = 0;
                        rbTotalBayar = rbTotalHarga;
                        msg.innerHTML = `<i class="bi bi-exclamation-triangle-fill"></i> ${data.pesan}`;
                        msg.style.color = '#dc3545';
                        document.getElementById('rb_total_harga_input').value = rbTotalHarga;
                        document.getElementById('rb_kode_promo_input').value = '';
                    }
                })
                .catch(() => {
                    msg.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i> Gagal memvalidasi promo.';
                    msg.style.color = '#dc3545';
                });

        }

        function togglePaymentRebook() {
            const selected = document.querySelector('#rebookModal input[name="metode_pembayaran"]:checked');
            const cash = document.getElementById('rb_cashSection');
            const transfer = document.getElementById('rb_transferSection');
            const upload = document.getElementById('rb_uploadSection');
            const online = document.getElementById('rb_onlineSection');

            // Reset semua dulu
            cash.classList.remove('show');
            transfer.classList.remove('show');
            upload.classList.remove('show');
            online.style.display = 'none';

            if (!selected) return;

            if (selected.value === 'cash') {
                cash.classList.add('show');
            } else if (selected.value === 'midtrans') {
                online.style.display = 'block';
            }
        }

        function handleFileSelectRebook(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                if (!['image/jpeg', 'image/jpg', 'image/png'].includes(file.type)) {
                    alert('Format file harus JPG atau PNG');
                    input.value = '';
                    return;
                }
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file maksimal 2MB');
                    input.value = '';
                    return;
                }
                document.getElementById('rb_fileName').innerHTML =
                    `<i class="bi bi-file-earmark-check"></i> ${file.name}`;
                document.getElementById('rb_fileInfo').classList.add('show');
            }
        }

        function removeFileRebook() {
            document.getElementById('rb_bukti_transfer').value = '';
            document.getElementById('rb_fileInfo').classList.remove('show');
        }

        function exportToPDF() {
            const element = document.getElementById('dashboardContent');
            const btn = document.getElementById('exportBayar');
            const originalText = btn.innerHTML;

            btn.innerHTML = '<i class="material-icons-two-tone" style="font-size:18px;">hourglass_empty</i> Generating PDF...';
            btn.disabled = true;

            // Sembunyikan sidebar & header sementara saat export
            const sidebar = document.querySelector('.pc-sidebar');
            const header = document.querySelector('.pc-header');
            const prevSidebar = sidebar ? sidebar.style.display : '';
            const prevHeader = header ? header.style.display : '';
            if (sidebar) sidebar.style.display = 'none';
            if (header) header.style.display = 'none';

            const opt = {
                margin: [10, 10, 10, 10],
                filename: 'struk_pembayaran_' + new Date().toISOString().slice(0, 10) + '.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2,
                    useCORS: true,
                    logging: false,
                    scrollX: 0,
                    scrollY: 0,
                    windowWidth: 1400
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                }
            };

            html2pdf().set(opt).from(element).save().then(() => {
                // Kembalikan sidebar & header setelah selesai
                if (sidebar) sidebar.style.display = prevSidebar;
                if (header) header.style.display = prevHeader;
                btn.innerHTML = originalText;
                btn.disabled = false;
            }).catch(err => {
                if (sidebar) sidebar.style.display = prevSidebar;
                if (header) header.style.display = prevHeader;
                btn.innerHTML = originalText;
                btn.disabled = false;
                alert('Gagal generate PDF. Silakan coba lagi.');
            });
        }

        document.querySelectorAll('a[href]').forEach(function(link) {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                // Abaikan anchor link dan javascript:void
                if (!href || href.startsWith('#') || href.startsWith('javascript')) return;
                document.getElementById('loader').style.display = 'flex';
            });
        });

        // ============ REWARD REBOOK ============
        function cekRewardRebook() {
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
                    const cbReward = document.getElementById('pakai_reward');

                    // reset dulu
                    cbReward.checked = false;
                    rbDiskon = 0;
                    rbTotalBayar = rbTotalHarga;

                    if (data.valid) {
                        rewardSection.style.display = 'block';
                        infoPoin.textContent = data.pesan; // contoh: "Poin kamu: 7 — tukar 5 poin untuk diskon 10%"
                    } else {
                        rewardSection.style.display = 'none';
                    }
                    updateRbTotalDisplay();
                })
                .catch(() => {
                    document.getElementById('rewardSection').style.display = 'none';
                });
        }

        function toggleReward(checkbox) {
            const promoInput = document.getElementById('rb_kode_promo');
            const promoMsg = document.getElementById('rb_promoMessage');

            if (checkbox.checked) {
                // Pakai reward → diskon 10%, nonaktifkan kode promo
                rbDiskon = Math.round(rbTotalHarga * 0.1);
                rbTotalBayar = rbTotalHarga - rbDiskon;
                promoInput.value = '';
                promoInput.disabled = true;
                promoMsg.innerHTML = '';
                document.getElementById('rb_kode_promo_input').value = '';
            } else {
                // Lepas reward
                rbDiskon = 0;
                rbTotalBayar = rbTotalHarga;
                promoInput.disabled = false;
            }
            updateRbTotalDisplay();
        }

        function updateRbTotalDisplay() {
            const totalDiv = document.getElementById('rb_totalDisplay');
            const totalInput = document.getElementById('rb_total_harga_input');

            if (rbDiskon > 0) {
                totalDiv.innerHTML =
                    `<span class="text-muted text-decoration-line-through">
                Rp ${new Intl.NumberFormat('id-ID').format(rbTotalHarga)}
             </span>
             <span class="text-success ms-2 fw-bold">
                Rp ${new Intl.NumberFormat('id-ID').format(rbTotalBayar)}
             </span>
             <span class="discount-badge ms-2">
                <i class="bi bi-tag-fill"></i> Hemat 10%
             </span>`;
            } else {
                totalDiv.innerHTML =
                    `Total: <span class="fw-bold text-primary">
                Rp ${new Intl.NumberFormat('id-ID').format(rbTotalHarga)}
             </span>`;
            }
            totalInput.value = rbTotalBayar;
        }
    </script>

    <!-- Midtrans Snap JS -->
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="<?= env('MIDTRANS_CLIENT_KEY') ?>"></script>

    <?php if (session()->getFlashdata('midtrans_token')): ?>
        <script>
            window.addEventListener('load', function() {
                const bookingId = <?= session()->getFlashdata('snap_booking_id') ?>;

                window.snap.pay('<?= session()->getFlashdata('midtrans_token') ?>', {
                    onSuccess: function(result) {
                        cekStatusDanRedirect(bookingId);
                    },
                    onPending: function(result) {
                        cekStatusDanRedirect(bookingId);
                    },
                    onError: function(result) {
                        alert('Pembayaran gagal. Silakan coba lagi.');
                        window.location.href = '<?= base_url('bookings') ?>';
                    },
                    onClose: function() {
                        alert('Kamu menutup popup sebelum menyelesaikan pembayaran.');
                        window.location.href = '<?= base_url('bookings') ?>';
                    }
                });
            });

            function cekStatusDanRedirect(bookingId) {
                fetch('<?= base_url('bookings/cek-status/') ?>' + bookingId)
                    .then(res => res.json())
                    .then(data => {
                        console.log('Status pembayaran:', data);
                        window.location.href = '<?= base_url('bookings') ?>';
                    })
                    .catch(() => {
                        window.location.href = '<?= base_url('bookings') ?>';
                    });
            }
        </script>
    <?php endif; ?>
</body>

</html>