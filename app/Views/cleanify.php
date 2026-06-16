<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Cleanify</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link rel="icon" href="<?= base_url('assets/images/logo/logothumb.png') ?>" type="image/x-icon">
  <link href="<?= base_url('assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/aos/aos.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/glightbox/css/glightbox.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/swiper/swiper-bundle.min.css') ?>" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="<?= base_url('assets/css/main.css') ?>" rel="stylesheet">

  <!-- ========== KUSTOMISASI WARNA HIJAU TOTAL ========== -->
  <style>
    /* ===== VARIABEL WARNA HIJAU ===== */
    :root {
      --green-primary: #10b981;
      /* Hijau utama untuk tombol dan link */
      --green-dark: #059669;
      /* Hijau gelap untuk hover */
      --green-light: #34d399;
      /* Hijau muda untuk badge */
      --green-bg: #064e3b;
      /* Hijau tua untuk background topbar */
      --green-tua: #064e3b;
      /* Hijau tua untuk lingkaran logo */
    }

    /* ===== 1. TOPBAR - Background Hijau dengan teks putih ===== */
    .dark-background {
      background-color: var(--green-bg) !important;
    }

    .topbar .contact-info i,
    .topbar .contact-info span,
    .topbar .social-links a {
      color: #ffffff !important;
    }

    .topbar .social-links a:hover {
      color: var(--green-light) !important;
    }

    /* ===== 2. SEMUA TOMBOL PRIMARY - Hijau dengan teks putih ===== */
    .btn-primary,
    .btn-primary:focus,
    .btn-primary:active {
      background-color: var(--green-primary) !important;
      border-color: var(--green-primary) !important;
      color: #ffffff !important;
    }

    .btn-primary:hover {
      background-color: var(--green-dark) !important;
      border-color: var(--green-dark) !important;
      color: #ffffff !important;
    }

    /* ===== 3. TOMBOL OUTLINE - Hijau ===== */
    .btn-outline {
      border-color: var(--green-primary) !important;
      color: var(--green-primary) !important;
    }

    .btn-outline:hover {
      background-color: var(--green-primary) !important;
      color: #ffffff !important;
    }

    .btn-outline:hover i {
      color: #ffffff !important;
    }

    /* ===== 4. HIGHLIGHT TEXT - Hijau ===== */
    .highlight {
      color: var(--green-primary) !important;
    }

    /* ===== 5. SEMUA ICON - Hijau ===== */
    .bi,
    i[class^="bi-"],
    i[class*=" bi-"] {
      color: var(--green-primary) !important;
    }

    /* ===== 6. SEMUA LINK - Hijau ===== */
    a:not(.btn-primary):not(.btn-outline):not(.btn-secondary):not(.emergency-btn):not(.emergency-call):not(.scroll-top):not(.logo) {
      color: var(--green-primary) !important;
    }

    a:not(.btn-primary):not(.btn-outline):not(.btn-secondary):not(.emergency-btn):not(.emergency-call):hover {
      color: var(--green-dark) !important;
    }

    /* ===== 7. TOMBOL EMERGENCY - Hijau dengan teks putih ===== */
    .emergency-btn,
    .emergency-call {
      background-color: var(--green-primary) !important;
      color: #ffffff !important;
    }

    .emergency-btn:hover,
    .emergency-call:hover {
      background-color: var(--green-dark) !important;
      color: #ffffff !important;
    }

    .emergency-btn i,
    .emergency-call i {
      color: #ffffff !important;
    }

    /* ===== 8. TOMBOL SEARCH - Hijau dengan teks putih ===== */
    .search-btn {
      background-color: var(--green-primary) !important;
      border-color: var(--green-primary) !important;
      color: #ffffff !important;
    }

    .search-btn:hover {
      background-color: var(--green-dark) !important;
    }

    .search-btn i {
      color: #ffffff !important;
    }

    /* ===== 9. FEATURE ICON - Hijau tua dengan teks putih ===== */
    .feature-icon {
      background-color: var(--green-tua) !important;
    }

    .feature-icon i {
      color: #ffffff !important;
    }

    /* ===== 10. SCROLL TOP - Hijau dengan teks putih ===== */
    .scroll-top {
      background-color: var(--green-primary) !important;
    }

    .scroll-top:hover {
      background-color: var(--green-dark) !important;
    }

    .scroll-top i {
      color: #ffffff !important;
    }

    /* ===== 11. PRIMARY CTA - Hijau dengan teks putih ===== */
    .primary-cta {
      background-color: var(--green-primary) !important;
      color: #ffffff !important;
    }

    .primary-cta:hover {
      background-color: var(--green-dark) !important;
      color: #ffffff !important;
    }

    .primary-cta i {
      color: #ffffff !important;
    }

    /* ===== 12. MAIN CTA - Hijau dengan teks putih ===== */
    .main-cta {
      background-color: var(--green-primary) !important;
      color: #ffffff !important;
    }

    .main-cta:hover {
      background-color: var(--green-dark) !important;
    }

    /* ===== 13. BTN VIEW ALL - Hijau ===== */
    .btn-view-all {
      color: var(--green-primary) !important;
      border-color: var(--green-primary) !important;
    }

    .btn-view-all:hover {
      background-color: var(--green-primary) !important;
      color: #ffffff !important;
    }

    .btn-view-all:hover i {
      color: #ffffff !important;
    }

    /* ===== 14. BTN SECONDARY - Hijau ===== */
    .btn-secondary {
      border-color: var(--green-primary) !important;
      color: var(--green-primary) !important;
    }

    .btn-secondary:hover {
      background-color: var(--green-primary) !important;
      color: #ffffff !important;
    }

    /* ===== 15. SPECIALTY LINK - Hijau ===== */
    .specialty-link,
    .highlight-cta,
    .service-link,
    .contact-link {
      color: var(--green-primary) !important;
    }

    .specialty-link:hover,
    .highlight-cta:hover,
    .service-link:hover,
    .contact-link:hover {
      color: var(--green-dark) !important;
    }

    /* ===== 16. SPECIALTY LABEL - Hijau ===== */
    .specialty-label {
      background-color: var(--green-light) !important;
      color: var(--green-bg) !important;
    }

    /* ===== 17. VISUAL OVERLAY - Hijau dengan teks putih ===== */
    .visual-overlay {
      background-color: rgba(16, 185, 129, 0.85) !important;
    }

    .visual-overlay i {
      color: #ffffff !important;
    }

    /* ===== 18. SERVICE BADGE - Hijau dengan teks putih ===== */
    .service-badge {
      background-color: var(--green-primary) !important;
      color: #ffffff !important;
    }

    .service-badge i {
      color: #ffffff !important;
    }

    /* ===== 19. STATUS INDICATOR AVAILABLE - Hijau ===== */
    .status-indicator.available {
      background-color: var(--green-primary) !important;
    }

    /* ===== 20. SECTION TITLE - Hijau ===== */
    .section-title h2 {
      color: var(--green-primary) !important;
    }

    /* ===== 21. NAVMENU ACTIVE DAN HOVER - Hijau ===== */
    .navmenu .active {
      color: var(--green-primary) !important;
    }

    .navmenu a:hover {
      color: var(--green-primary) !important;
    }

    /* ===== 22. FOOTER LINK HOVER - Hijau ===== */
    .footer-nav a:hover,
    .legal-links a:hover {
      color: var(--green-primary) !important;
    }

    /* ===== 23. INPUT FOCUS - Hijau ===== */
    .form-control:focus,
    .form-select:focus {
      border-color: var(--green-primary) !important;
      box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.25) !important;
    }

    /* ===== 24. STAT NUMBER - Hijau TUA untuk angka ===== */
    .stat-number {
      color: var(--green-tua) !important;
    }

    /* ===== 25. ANGKA PADA HERO STATS - Hijau TUA ===== */
    .hero-stats .stat-item h3 {
      color: var(--green-tua) !important;
    }

    /* ===== 26. SEMUA TEKS DI BACKGROUND HIJAU MENJADI PUTIH ===== */
    .dark-background,
    .dark-background *,
    .btn-primary,
    .btn-primary *,
    .emergency-btn,
    .emergency-btn *,
    .emergency-call,
    .emergency-call *,
    .search-btn,
    .search-btn *,
    .scroll-top,
    .scroll-top *,
    .feature-icon,
    .feature-icon *,
    .primary-cta,
    .primary-cta *,
    .main-cta,
    .main-cta *,
    .service-badge,
    .service-badge *,
    .visual-overlay,
    .visual-overlay * {
      color: #ffffff !important;
    }

    /* ===== 27. KHUSUS UNTUK TOMBOL HOVER ===== */
    .btn-primary:hover,
    .btn-primary:hover *,
    .emergency-btn:hover,
    .emergency-btn:hover *,
    .emergency-call:hover,
    .emergency-call:hover *,
    .search-btn:hover,
    .search-btn:hover *,
    .primary-cta:hover,
    .primary-cta:hover *,
    .main-cta:hover,
    .main-cta:hover * {
      color: #ffffff !important;
    }

    /* ===== 28. PRELOADER - Background PUTIH, Spinner HIJAU ===== */
    #preloader {
      background-color: #ffffff !important;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 99999;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    /* Spinner loading HIJAU */
    #preloader:after {
      content: "";
      position: absolute;
      width: 40px;
      height: 40px;
      border: 3px solid #e5e7eb;
      border-top-color: #10b981 !important;
      border-left-color: #10b981 !important;
      border-radius: 50%;
      animation: preloader-spin 1s linear infinite;
    }

    /* Spinner dalam HIJAU MUDA */
    #preloader:before {
      content: "";
      position: absolute;
      width: 60px;
      height: 60px;
      border: 3px solid #e5e7eb;
      border-top-color: #34d399 !important;
      border-left-color: #34d399 !important;
      border-radius: 50%;
      animation: preloader-spin 0.8s linear infinite reverse;
    }

    @keyframes preloader-spin {
      0% {
        transform: rotate(0deg);
      }

      100% {
        transform: rotate(360deg);
      }
    }

    /* ===== 29. FLOATING CARD STYLING - Posisi Kiri Bawah dan Kanan Bawah ===== */
    .hero-visual {
      position: relative;
    }

    .main-image {
      position: relative;
      display: inline-block;
      width: 100%;
    }

    .main-image img {
      width: 100%;
      border-radius: 20px;
    }

    /* Floating Card Rating - Posisi KIRI BAWAH */
    .floating-card.rating-card {
      position: absolute;
      bottom: 20px;
      left: 20px;
      z-index: 10;
      background: white;
      border-radius: 12px;
      padding: 10px 15px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      text-align: center;
    }

    /* ===== 30. LOGO LINGKARAN - Hijau tua dengan icon putih ===== */
    .floating-card.appointment-card .card-icon {
      background-color: var(--green-tua) !important;
      border-radius: 50% !important;
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .floating-card.appointment-card .card-icon i {
      color: #ffffff !important;
      font-size: 20px;
    }

    /* Rating stars tetap emas */
    .rating-stars i {
      color: #fbbf24 !important;
    }

    /* Card content styling */
    .floating-card .card-content h6 {
      margin: 0;
      font-size: 12px;
      font-weight: 600;
      color: #333;
    }

    .floating-card .card-content small {
      font-size: 10px;
      color: #666;
    }

    .rating-card .card-content h6 {
      font-size: 14px;
      margin-bottom: 5px;
    }

    /* ===== 31. ICON HIGHLIGHT - Hijau tua dengan isi putih ===== */
    .highlight-icon {
      background-color: var(--green-tua) !important;
      border-radius: 50% !important;
      width: 60px;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 15px;
    }

    .highlight-icon i {
      color: #ffffff !important;
      font-size: 28px;
    }

    /* ===== 32. ICON PADA SERVICE ITEM - Hijau tua ===== */
    .service-icon-wrapper {
      background-color: var(--green-tua) !important;
      border-radius: 50% !important;
      width: 60px;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .service-icon-wrapper i {
      color: #ffffff !important;
      font-size: 28px;
    }

    /* ===== 33. STYLE CARD LAYANAN DENGAN GAMBAR KOTAK SEDANG ===== */
    .service-card-with-image {
      background: #fff;
      border-radius: 5px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
      height: 100%;
    }

    .service-card-with-image:hover {
      transform: translateY(-5px);
    }

    .service-card-with-image .service-image {
      width: 100%;
      aspect-ratio: 1/1;
      overflow: hidden;
    }

    .service-card-with-image .service-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .service-card-with-image .service-content-card {
      padding: 15px;
    }

    .service-card-with-image .service-content-card h4 {
      margin-bottom: 10px;
      font-size: 18px;
      font-weight: 600;
      color: var(--green-tua);
    }

    .service-card-with-image .service-content-card p {
      font-size: 14px;
      color: #666;
      margin-bottom: 10px;
    }

    .service-card-with-image .service-content-card ul {
      padding-left: 20px;
      margin-bottom: 10px;
    }

    .service-card-with-image .service-content-card ul li {
      font-size: 13px;
      color: #555;
      margin-bottom: 5px;
    }

    /* ===== 34. STYLE TESTIMONIAL DARI DATABASE ===== */
    .testimonial-section {
      padding: 60px 0;
      background: #f8f9fa;
    }

    .testimonial-card {
      background: #fff;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      margin-bottom: 30px;
      text-align: center;
    }

    .testimonial-card .rating {
      margin-bottom: 15px;
    }

    .testimonial-card .rating i {
      color: #fbbf24 !important;
      font-size: 18px;
    }

    .testimonial-card p {
      font-size: 14px;
      color: #555;
      line-height: 1.6;
      margin-bottom: 15px;
      font-style: italic;
    }

    .testimonial-card h5 {
      font-size: 16px;
      font-weight: 600;
      color: var(--green-tua);
      margin-bottom: 5px;
    }

    .testimonial-card small {
      font-size: 12px;
      color: #888;
    }

    .testimonial-card .date {
      font-size: 11px;
      color: #aaa;
      margin-top: 10px;
    }

    /* ===== 35. STYLE UNTUK MENGAPA MEMILIH CLEANIFY ===== */
    .why-us-section {
      padding: 60px 0;
      background: #fff;
    }

    .reason-card {
      background: #f8f9fa;
      border-radius: 12px;
      padding: 25px;
      text-align: center;
      transition: all 0.3s ease;
      height: 100%;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .reason-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .reason-icon {
      background-color: var(--green-tua);
      width: 70px;
      height: 70px;
      line-height: 70px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
    }

    .reason-icon i {
      color: #fff !important;
      font-size: 32px;
    }

    .reason-card h4 {
      font-size: 20px;
      font-weight: 700;
      margin-bottom: 15px;
      color: var(--green-tua);
    }

    .reason-card p {
      font-size: 14px;
      color: #555;
      margin-bottom: 0;
    }

    /* ===== 36. STYLE UNTUK QNA ===== */
    .qna-section {
      padding: 60px 0;
      background: #f8f9fa;
    }

    .accordion-item {
      border: none;
      margin-bottom: 15px;
      border-radius: 12px !important;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .accordion-button {
      background: #fff;
      font-weight: 600;
      color: var(--green-tua);
      padding: 18px 25px;
      font-size: 18px;
    }

    .accordion-button:not(.collapsed) {
      background: var(--green-primary);
      color: #fff;
    }

    .accordion-button:not(.collapsed)::after {
      filter: brightness(0) invert(1);
    }

    .accordion-body {
      background: #fff;
      padding: 20px 25px;
      color: #444;
      line-height: 1.6;
    }

    .btn-subscribe {
      background-color: var(--green-primary);
      color: #ffffff !important;
      padding: 10px 24px;
      border-radius: 30px;
      display: inline-block;
      margin-top: 15px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s;
      border: none;
      cursor: pointer;
    }

    .btn-subscribe:hover {
      background-color: var(--green-dark);
      color: #ffffff !important;
      text-decoration: none;
    }

    .btn-subscribe i {
      color: #ffffff !important;
    }
  </style>

</head>

<body class="index-page">

  <header id="header" class="header fixed-top">
    <!-- TOPBAR - Background Hijau dengan teks putih -->
    <div class="topbar d-flex align-items-center dark-background">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-shield-check d-flex align-items-center"><span>Profesional</span></i>
          <i class="bi bi-clock d-flex align-items-center ms-4"><span>Tepat Waktu</span></i>
          <i class="bi bi-cash d-flex align-items-center ms-4"><span>Ekonomis</span></i>
        </div>
        <div class="social-links d-none d-md-flex align-items-center">
          <a href="#!" class="twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#!" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#!" class="instagram"><i class="bi bi-instagram"></i></a>
          <a href="#!" class="linkedin"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
    </div><!-- End Top Bar -->
    <div class="branding d-flex align-items-cente">
      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="<?= base_url('/') ?>" class="logo d-flex align-items-center">
          <img src="<?= base_url('assets/images/logo/logoutamacf.png') ?>" class="wid-300">
        </a>
        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="<?= base_url('#hero') ?>">Beranda</a></li>
            <li><a href="<?= base_url('#tentang') ?>">Tentang</a></li>
            <li><a href="<?= base_url('#mengapa') ?>">Mengapa Cleanify</a></li>
            <li><a href="<?= base_url('#layanan') ?>">Layanan Kami</a></li>
            <li><a href="<?= base_url('#review') ?>">Review</a></li>
            <li><a href="<?= base_url('#qna') ?>">FAQ</a></li>
            <li class="dropdown"><a href="#"><span>Pesan Sekarang!</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="<?= base_url('login') ?>">Masuk</a></li>
                <li><a href="<?= base_url('daftar') ?>">Daftar</a></li>
              </ul>
            </li>
            <li><a href="<?= base_url('#footer') ?>">Kontak Kami</a></li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
      </div>
    </div>
  </header>

  <main class="main">
    <!-- ==================== HERO SECTION ==================== -->
    <section id="hero" class="hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center">

          <!-- Kolom Kiri - Konten -->
          <div class="col-lg-6">
            <div class="hero-content">
              <br>
              <h1 data-aos="fade-right" data-aos-delay="300">
                Layanan <span class="highlight">Profesional</span> dengan Harga Bersahabat
              </h1>

              <p style="text-align: justify;" class="hero-description" data-aos="fade-right" data-aos-delay="400">
                Dapatkan layanan kebersihan terbaik untuk rumah dan kantor Anda
                dengan harga yang terjangkau. Bersih, cepat, dan hasilnya memuaskan.
                Pesan sekarang dan rasakan pengalaman bersih yang berbeda!
              </p>

              <!-- Statistik dengan angka hijau tua -->
              <div class="hero-stats mb-4" data-aos="fade-right" data-aos-delay="500">
                <div class="stat-item">
                  <h3><span data-purecounter-start="0" data-purecounter-end="5" data-purecounter-duration="2"
                      class="purecounter"></span>+</h3>
                  <p>Tahun Pengalaman</p>
                </div>
                <div class="stat-item">
                  <h3><span data-purecounter-start="0" data-purecounter-end="500" data-purecounter-duration="2"
                      class="purecounter"></span>+</h3>
                  <p>Pelanggan Kami</p>
                </div>
                <div class="stat-item">
                  <h3><span data-purecounter-start="0" data-purecounter-end="15" data-purecounter-duration="2"
                      class="purecounter"></span>+</h3>
                  <p>Professional Berpengalaman</p>
                </div>
              </div>

              <!-- Tombol Hijau -->
              <div class="hero-actions" data-aos="fade-right" data-aos-delay="600">
                <a href="<?= base_url('login') ?>" class="btn btn-primary">Pesan Sekarang</a>
              </div>

            </div>
          </div>

          <!-- Kolom Kanan - Gambar dengan Floating Card -->
          <div class="col-lg-6">
            <div class="hero-visual" data-aos="fade-left" data-aos-delay="400">
              <div class="main-image">
                <img src="<?= base_url('assets/images/cleanify/model_cleanify.png') ?>" alt="Tenaga Profesional Cleanify" class="img-fluid">

                <!-- FLOATING CARD RATING - Posisi KIRI BAWAH -->
                <div class="floating-card rating-card">
                  <div class="card-content">
                    <div class="rating-stars">
                      <i class="bi bi-star-fill"></i>
                      <i class="bi bi-star-fill"></i>
                      <i class="bi bi-star-fill"></i>
                      <i class="bi bi-star-fill"></i>
                      <i class="bi bi-star-fill"></i>
                    </div>
                    <h6>4.5/5</h6>
                    <small>350 Review</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- End Hero Section -->

    <!-- ==================== TENTANG CLEANIFY SECTION ==================== -->
    <section id="tentang" class="home-about section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center">
          <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right" data-aos-delay="200">
            <div class="about-content">
              <h2 class="section-heading">Cleanify</h2>
              <p style="text-align: justify;">Cleanify hadir untuk memberikan layanan kebersihan profesional dengan harga yang bersahabat. Kami berkomitmen untuk memberikan hasil terbaik bagi rumah dan kantor Anda.</p>
              <p style="text-align: justify;">Tim kami yang berpengalaman dan profesional siap membantu Anda mendapatkan lingkungan yang bersih, sehat, dan nyaman. Dari layanan kebersihan rumah tangga hingga pembersihan kantor skala besar, Cleanify adalah solusi tepat untuk Anda.</p>

              <!-- Tombol Hijau -->
              <div class="cta-section">
                <a href="<?= base_url('') ?>" class="btn-primary" data-bs-toggle="modal" data-bs-target="#modalCleanify">Pelajari Lebih Lanjut</a>
              </div>
            </div>
          </div>

          <div class="modal fade" id="modalCleanify">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content" style="border-radius: 16px; padding: 10px;">
                <!-- Header -->
                <div class="modal-header border-0">
                  <h5 class="modal-title">
                    <i class="bi bi-building me-2"></i> PT. CLEANIFY INDONESIA
                  </h5>
                </div>
                <!--body-->
                <div class="modal-body">
                  <label class="form-label" style="text-align: justify;">
                    Saya mencari peluang di sektor dengan permintaan tinggi namun standar pelayanan rendah. Saya melakukan riset kecil-kecilan dan menemukan fakta bahwa permintaan jasa cleaning service naik 300% dalam 5 tahun terakhir, tapi kepuasan pelanggan masih rendah. Artinya, ada gap pasar yang besar.
                    <br>Saya melihat ini sebagai peluang bisnis sekaligus tantangan untuk membangun standar baru di industri cleaning service. Oleh karena itu lahirlah Cleanify yang dapat menyelesaikan gap tersebut.
                    <br>Cleanify menyediakan berbagai layanan yaitu:<br>
                    1. Deep Cleaning<br>
                    2. General Cleaning<br>
                    3. Cuci Karpet<br>
                    4. Cuci Sofa<br>
                    5. Cuci Kasur<br>
                    6. Cuci AC<br>
                    7. Pembersihan Pasca Renovasi<br>
                    8. Pembersihan Kaca Gedung<br>
                    9. Office Cleaning
                  </label>
                </div>
                <!--footer-->
                <div class="modal-footer border-0">
                  <button type="button" class="btn btn-success" data-bs-dismiss="modal">
                    Tutup
                  </button>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
            <div class="about-visual">
              <div class="main-image">
                <img src="<?= base_url('assets/images/cleanify/lobicleanify.png') ?>" alt="Layanan Cleanify" class="img-fluid">
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- End Tentang Cleanify Section -->

    <!-- ==================== MENGAPA MEMILIH CLEANIFY (6 ALASAN) ==================== -->
    <section id="mengapa" class="why-us-section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Mengapa Memilih Cleanify?</h2>
        <p>Berikut alasan mengapa Anda harus memilih Cleanify sebagai jasa kebersihan Anda</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-4">
          <div class="col-lg-4 col-md-6">
            <div class="reason-card">
              <div class="reason-icon"><i class="bi bi-person-check"></i></div>
              <h4>Tenaga Profesional & Tersertifikasi</h4>
              <p style="text-align: center;">Semua tim kami telah melalui pelatihan intensif dan memiliki sertifikasi kebersihan profesional.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="reason-card">
              <div class="reason-icon"><i class="bi bi-cash-stack"></i></div>
              <h4>Harga Transparan & Bersahabat</h4>
              <p style="text-align: center;">Tanpa biaya tersembunyi. Anda membayar sesuai dengan layanan yang diberikan dengan harga kompetitif.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="reason-card">
              <div class="reason-icon"><i class="bi bi-clock-history"></i></div>
              <h4>Tepat Waktu & Disiplin</h4>
              <p style="text-align: center;">Kami menghargai waktu Anda. Tim selalu datang sesuai jadwal dan bekerja dengan target waktu yang jelas.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="reason-card">
              <div class="reason-icon"><i class="bi bi-shield-shaded"></i></div>
              <h4>Asuransi & Keamanan Terjamin</h4>
              <p style="text-align: center;">Setiap layanan dilindungi asuransi. Barang Anda aman, dan kami menjamin kepuasan pelanggan.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="reason-card">
              <div class="reason-icon"><i class="bi bi-flower1"></i></div>
              <h4>Peralatan Modern & Ramah Lingkungan</h4>
              <p style="text-align: center;">Menggunakan teknologi pembersihan terkini dan bahan kimia eco-friendly yang aman untuk anak & hewan peliharaan.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="reason-card">
              <div class="reason-icon"><i class="bi bi-headset"></i></div>
              <h4>Layanan Pelanggan 24/7</h4>
              <p style="text-align: center;">Customer service siap membantu Anda setiap saat. Pesan, tanya, atau keluhan langsung ditangani cepat.</p>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Mengapa Memilih Cleanify Section -->

    <!-- ==================== LAYANAN CLEANIFY SECTION ==================== -->
    <section id="layanan" class="featured-departments section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Layanan Kami</h2>
        <p>Layanan kebersihan profesional dengan kualitas terbaik untuk Anda</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-4">
          <!-- Card Layanan 1 - Deep Cleaning -->
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card-with-image">
              <div class="service-image">
                <img src="<?= base_url('assets/images/layanan/deepcleaning.jpg') ?>" alt="Deep Cleaning" class="img-fluid">
              </div>
              <div class="service-content-card">
                <h4>Deep Cleaning</h4>
                <p style="text-align: justify;">Layanan pembersihan menyeluruh untuk seluruh rumah hingga ke area tersembunyi dan sulit dijangkau.</p>
                <ul>
                  <li>Pembersihan Total Semua Ruangan</li>
                  <li>Pengangkatan Noda & Kerak Membandel</li>
                  <li>Sterilisasi & Anti Jamur Seluruh Rumah</li>
                </ul>
                <p style="text-align: justify;"><strong>Mulai dari Rp. 500.000</strong></p>
              </div>
            </div>
          </div>
          <!-- Card Layanan 2 - General Cleaning -->
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card-with-image">
              <div class="service-image">
                <img src="<?= base_url('assets/images/layanan/generalcleaning.jpg') ?>" alt="General Cleaning" class="img-fluid">
              </div>
              <div class="service-content-card">
                <h4>General Cleaning</h4>
                <p style="text-align: justify;">Layanan pembersihan umum untuk merapikan dan membersihkan area rumah sehari-hari.</p>
                <ul>
                  <li>Penyedotan Debu</li>
                  <li>Pembersihan Permukaan</li>
                  <li>Pengelapan Furnitur</li>
                </ul>
                <p style="text-align: justify;"><strong>Mulai dari Rp. 200.000</strong></p>
              </div>
            </div>
          </div>
          <!-- Card Layanan 3 - Cuci Karpet -->
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card-with-image">
              <div class="service-image">
                <img src="<?= base_url('assets/images/layanan/cucikarpet2.jpg') ?>" alt="Cuci Karpet" class="img-fluid">
              </div>
              <div class="service-content-card">
                <h4>Cuci Karpet</h4>
                <p style="text-align: justify;">Layanan pencucian karpet profesional untuk menghilangkan debu, noda membandel, dan bakteri.</p>
                <ul>
                  <li>Pengangkatan Noda</li>
                  <li>Sanitasi Mendalam</li>
                  <li>Perawatan Anti Jamur & Anti Bau</li>
                </ul>
                <p style="text-align: justify;"><strong>Mulai dari Rp. 200.000</strong></p>
              </div>
            </div>
          </div>
          <!-- Card Layanan 4 - Cuci Sofa -->
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card-with-image">
              <div class="service-image">
                <img src="<?= base_url('assets/images/layanan/cucisofa.jpg') ?>" alt="Cuci Sofa" class="img-fluid">
              </div>
              <div class="service-content-card">
                <h4>Cuci Sofa</h4>
                <p style="text-align: justify;">Layanan pembersihan sofa profesional untuk menghilangkan debu, noda, dan bakteri.</p>
                <ul>
                  <li>Pembersihan Endapan</li>
                  <li>Sanitasi</li>
                  <li>Anti Jamur</li>
                </ul>
                <p style="text-align: justify;"><strong>Mulai dari Rp. 200.000</strong></p>
              </div>
            </div>
          </div>
          <!-- Card Layanan 5 - Cuci Kasur -->
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card-with-image">
              <div class="service-image">
                <img src="<?= base_url('assets/images/layanan/cucikasur.jpg') ?>" alt="Cuci Kasur" class="img-fluid">
              </div>
              <div class="service-content-card">
                <h4>Cuci Kasur</h4>
                <p style="text-align: justify;">Layanan pembersihan kasur untuk menghilangkan tungau, debu, dan alergen.</p>
                <ul>
                  <li>Sterilisasi Uap</li>
                  <li>Anti Tungau</li>
                  <li>Penghilangan Bau</li>
                </ul>
                <p style="text-align: justify;"><strong>Mulai dari Rp. 200.000</strong></p>
              </div>
            </div>
          </div>
          <!-- Card Layanan 6 - Cuci AC -->
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card-with-image">
              <div class="service-image">
                <img src="<?= base_url('assets/images/layanan/cuciac.jpg') ?>" alt="Cuci AC" class="img-fluid">
              </div>
              <div class="service-content-card">
                <h4>Cuci AC</h4>
                <p style="text-align: justify;">Layanan pembersihan AC menyeluruh untuk meningkatkan kualitas udara dan efisiensi pendinginan.</p>
                <ul>
                  <li>Pembersihan Filter</li>
                  <li>Sanitasi Evaporator</li>
                  <li>Pengecekan Freon</li>
                </ul>
                <p style="text-align: justify;"><strong>Mulai dari Rp. 200.000</strong></p>
              </div>
            </div>
          </div>
          <!-- Card Layanan 7 - Pembersihan Pasca Renovasi -->
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card-with-image">
              <div class="service-image">
                <img src="<?= base_url('assets/images/layanan/postrenov.jpg') ?>" alt="Post Renovasi" class="img-fluid">
              </div>
              <div class="service-content-card">
                <h4>Pembersihan Pasca Renovasi</h4>
                <p style="text-align: justify;">Layanan pembersihan menyeluruh dari debu halus, sisa semen, hingga noda membandel pasca renovasi.</p>
                <ul>
                  <li>Vacuum Debu Konstruksi</li>
                  <li>Penggosokan Noda Cat & Lem</li>
                  <li>Fogging Sanitasi & Anti Jamur</li>
                </ul>
                <p style="text-align: justify;"><strong>Mulai dari Rp. 1.000.000</strong></p>
              </div>
            </div>
          </div>
          <!-- Card Layanan 8 - Pembersihan Kaca Gedung -->
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card-with-image">
              <div class="service-image">
                <img src="<?= base_url('assets/images/layanan/bersihkaca.jpg') ?>" alt="Bersih Kaca" class="img-fluid">
              </div>
              <div class="service-content-card">
                <h4>Pembersihan Kaca Gedung</h4>
                <p style="text-align: justify;">Layanan pembersihan kaca gedung profesional untuk menghilangkan debu, noda air, dan jamur pada permukaan kaca.</p>
                <ul>
                  <li>Pembersihan Noda Air & Kapur</li>
                  <li>Sanitasi Permukaan Kaca</li>
                  <li>Perawatan Anti Jamur & Anti Gores</li>
                </ul>
                <p style="text-align: justify;"><strong>Mulai dari Rp. 700.000</strong></p>
              </div>
            </div>
          </div>
          <!-- Card Layanan 9 - Office Cleaning -->
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card-with-image">
              <div class="service-image">
                <img src="<?= base_url('assets/images/layanan/offclean.jpg') ?>" alt="Office Cleaning" class="img-fluid">
              </div>
              <div class="service-content-card">
                <h4>Office Cleaning</h4>
                <p style="text-align: justify;">Layanan pembersihan kantor yang mengutamakan sterilisasi area kerja agar bebas kuman dan bakteri.</p>
                <ul>
                  <li>Sanitasi Seluruh Permukaan</li>
                  <li>Sterilisasi Toilet & Pantry</li>
                  <li>Perawatan Anti Bakteri & Anti Debu</li>
                </ul>
                <p style="text-align: justify;"><strong>Mulai dari Rp. 600.000</strong></p>
              </div>
            </div>
          </div>
        </div>

        <!-- Banner Emergency - Tombol Hijau -->
        <div class="emergency-banner" data-aos="fade-up" data-aos-delay="400">
          <div class="row align-items-center">
            <div class="col-lg-8">
              <div class="emergency-content">
                <h3>Layanan Darurat 24/7</h3>
                <p>Butuh pembersihan mendadak? Tim kami siap membantu kapan pun Anda membutuhkan layanan darurat.</p>
              </div>
            </div>
            <div class="col-lg-4 text-lg-end">
              <a href="https://wa.me/6283840583802" class="emergency-btn">
                <i class="bi bi-telephone-fill"></i>
                Hubungi: +62 838 4058 3802
              </a>
            </div>
          </div>
        </div>

      </div>

    </section><!-- End Layanan Cleanify Section -->

    <!-- ==================== AMBASSADOR CLEANIFY SECTION ==================== -->
    <section id="ambassador" class="home-about section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center">
          <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
            <div class="about-visual">
              <div class="main-image">
                <img src="<?= base_url('assets/images/cleanify/mark.png') ?>" alt="Promo Diskon 20% Cleanify untuk Pengguna Baru" class="img-fluid">
              </div>
            </div>
          </div>

          <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right" data-aos-delay="200">
            <div class="about-content">
              <h2 class="section-heading">Promo Cleanify</h2>
              <p style="text-align: justify;">Selamat datang di Cleanify! Sebagai pengguna baru, Anda berhak mendapatkan <strong>diskon spesial 20%</strong> untuk pemesanan pertama Anda.</p>
              <p style="text-align: justify;">Berlaku untuk semua layanan. Jangan lewatkan kesempatan ini!</p>

              <!-- Kotak kode promo -->
              <div style="background: #f0fdf4; border: 2px dashed #10b981; border-radius: 12px; padding: 15px 20px; margin: 20px 0; display: inline-block;">
                <small style="color: #555; display: block; margin-bottom: 4px;">Gunakan kode promo:</small>
                <strong style="font-size: 24px; color: #064e3b; letter-spacing: 3px;">CLEANIFY26</strong>
              </div>

              <!-- Tombol CTA -->
              <div class="cta-section mt-3">
                <a href="<?= base_url('daftar') ?>" class="btn btn-primary">Daftar & Klaim Sekarang</a>
              </div>
            </div>
          </div>

        </div>

      </div>

    </section><!-- End Ambassador Cleanify Section -->

    <!-- ==================== TESTIMONIAL SECTION - DATA DARI DATABASE ==================== -->
    <section id="review" class="customer-review section light-background">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="section-title text-center" data-aos="fade-up">
          <h2>Apa kata pelanggan kami?</h2>
          <p>Berikut adalah testimoni dari pelanggan Cleanify</p>
        </div>

        <div class="row" data-aos="fade-up" data-aos-delay="200">
          <?php if (!empty($ratings)): ?>
            <?php foreach ($ratings as $rating): ?>
              <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                  <div class="rating">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                      <?php if ($i <= $rating['nilai']): ?>
                        <i class="bi bi-star-fill"></i>
                      <?php else: ?>
                        <i class="bi bi-star"></i>
                      <?php endif; ?>
                    <?php endfor; ?>
                  </div>
                  <p style="text-align: center;">"<?= esc($rating['komentar']) ?>"</p>
                  <img src="https://ui-avatars.com/api/?name=<?= urlencode($rating['nama_pelanggan']) ?>&background=10b981&color=fff&size=60&rounded=true"
                    alt="<?= esc($rating['nama_pelanggan']) ?>"
                    class="header-avatar"><br>
                  <h5 style="margin-top: 10px;"><?= esc($rating['nama_pelanggan']) ?></h5>
                  <small>Pelanggan Cleanify</small>
                  <div class="date">Rating: <?= $rating['nilai'] ?>/5</div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12 text-center">
              <p>Belum ada testimoni. Jadilah yang pertama memberikan rating!</p>
            </div>
          <?php endif; ?>
        </div>
      </div>

    </section>

    <!-- ==================== QNA SECTION (5 PERTANYAAN) ==================== -->
    <section id="qna" class="qna-section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Pertanyaan yang Sering Diajukan</h2>
        <p>Temukan jawaban cepat atas pertanyaan Anda seputar layanan Cleanify</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="accordion" id="accordionQnA">
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                Apakah tim cleaning service Cleanify sudah terlatih?
              </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionQnA">
              <div class="accordion-body">
                Ya, semua tim kami telah melalui pelatihan profesional dan memiliki sertifikasi di bidang kebersihan. Mereka juga berpengalaman minimal 2 tahun di industri jasa kebersihan.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwo">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                Apakah saya perlu menyediakan peralatan atau bahan pembersih?
              </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionQnA">
              <div class="accordion-body">
                Tidak perlu. Cleanify menyediakan semua peralatan canggih dan bahan pembersih ramah lingkungan. Anda hanya perlu duduk santai dan menikmati hasilnya.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingThree">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                Bagaimana sistem pembayaran layanan Cleanify?
              </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionQnA">
              <div class="accordion-body">
                Kami menerima pembayaran melalui transfer bank, e-wallet (OVO, GoPay, Dana), atau cash setelah layanan selesai. Pembayaran di muka hanya untuk proyek skala besar.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingFour">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                Apakah Cleanify melayani seluruh wilayah Medan?
              </button>
            </h2>
            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionQnA">
              <div class="accordion-body" style="text-align: justify;">
                <strong>Ya, sepenuhnya!</strong> Cleanify dengan bangga melayani seluruh wilayah Medan dan sekitarnya, termasuk Medan Baru, Medan Selayang, Medan Johor, Medan Amplas, Medan Denai, Medan Area, Medan Kota, Medan Maimun, Medan Polonia, Medan Timur, Medan Tembung, Medan Deli, Medan Labuhan, Medan Marelan, Medan Helvetia, Medan Sunggal, dan seluruh kecamatan di Kota Medan. Tim kami siap datang ke rumah atau kantor Anda di mana pun lokasinya di Medan.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingFive">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                Seberapa sering sebaiknya menggunakan layanan Deep Cleaning?
              </button>
            </h2>
            <div style="text-align: justify;" id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionQnA">
              <div class="accordion-body">
                <strong>Untuk kesehatan dan kenyamanan maksimal, kami merekomendasikan Deep Cleaning setiap 3-6 bulan sekali.</strong> Mengapa? Karena deep cleaning membersihkan area tersembunyi seperti sela-sela furnitur, belakang lemari, sirkulasi AC, serta membasmi tungau, bakteri, dan jamur yang tidak bisa dijangkau general cleaning. Rumah dengan anak kecil, lansia, atau penderita alergi sebaiknya melakukan deep cleaning tiap 3 bulan. Selain menjaga udara tetap sehat, deep cleaning rutin juga memperpanjang umur furnitur dan karpet Anda. <br><br>
                Pesan paket langganan deep cleaning 3 bulan sekali dan dapatkan diskon khusus hingga 20%!
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End QNA Section -->

  </main>

  <!-- ==================== FOOTER ==================== -->
  <footer id="footer" class="footer-16 footer position-relative">

    <div class="container">

      <div class="footer-main" data-aos="fade-up" data-aos-delay="100">
        <div class="row align-items-start">

          <div class="col-lg-5">
            <div class="brand-section">
              <a href="<?= base_url('/') ?>" class="logo d-flex align-items-center mb-4">
                <img src="<?= base_url('assets/images/logo/logoutamacf.png') ?>" style="width:350px" alt="Logo Cleanify">
              </a>
              <p style="text-align: justify;" class="brand-description">Cleanify hadir untuk memberikan layanan kebersihan terbaik dengan tenaga profesional dan harga bersahabat.</p>

              <div class="contact-info mt-5">
                <div class="contact-item">
                  <i class="bi bi-geo-alt"></i>
                  <span>Medan, Sumatra Utara</span>
                </div>
                <div class="contact-item">
                  <i class="bi bi-telephone"></i>
                  <span>+62 838 4058 3802</span>
                </div>
                <div class="contact-item">
                  <i class="bi bi-envelope"></i>
                  <span>cleanify@gmail.com</span>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-7">
            <div class="footer-nav-wrapper">
              <div class="row">

                <div class="col-6 col-lg-4">
                  <div class="nav-column">
                    <h6>Hubungi Kami</h6>
                    <nav class="footer-nav">
                      <div class="contact-item">
                        <i class="bi bi-whatsapp"></i>
                        <span><a href="https://wa.me/6283840583802">Whatsapp</a></span>
                      </div>
                      <div class="contact-item">
                        <i class="bi bi-telephone"></i>
                        <span><a href="https://wa.me/6283840583802">Call Center</a></span>
                      </div>
                      <div class="contact-item">
                        <i class="bi bi-envelope"></i>
                        <span><a href="#!">Email</a></span>
                      </div>
                    </nav>
                  </div>
                </div>

                <div class="col-6 col-lg-4">
                  <div class="nav-column">
                    <h6>Media Sosial</h6>
                    <nav class="footer-nav">
                      <div class="contact-item">
                        <i class="bi bi-instagram"></i>
                        <span><a href="https://www.instagram.com">Instagram</a></span>
                      </div>
                      <div class="contact-item">
                        <i class="bi bi-tiktok"></i>
                        <span><a href="https://www.tiktok.com">Tiktok</a></span>
                      </div>
                      <div class="contact-item">
                        <i class="bi bi-facebook"></i>
                        <span><a href="https://www.facebook.com">Facebook</a></span>
                      </div>
                      <div class="contact-item">
                        <i class="bi bi-linkedin"></i>
                        <span><a href="https://www.linkedin.com">Linkedin</a></span>
                      </div>
                    </nav>
                  </div>
                </div>

                <div class="col-6 col-lg-4">
                  <div class="nav-column">
                    <h6>Lainnya</h6>
                    <nav class="footer-nav">
                      <div class="contact-item">
                        <i class="bi bi-building"></i>
                        <span data-bs-toggle="modal" data-bs-target="#modalCleanify"><a href="#!">Tentang Cleanify</a></span>
                      </div>
                    </nav>
                  </div>
                </div>

              </div>
            </div>
          </div>

        </div>
      </div>

    </div>

    <div class="footer-bottom">
      <div class="container">
        <div class="bottom-content" data-aos="fade-up" data-aos-delay="300">
          <div class="row align-items-center">

            <div class="col-lg-6">
              <div class="copyright">
                <p>© <span class="sitename">PT CLEANIFY INDONESIA 2026</span>. All rights reserved.</p>
              </div>
            </div>

            <div class="col-lg-6">
              <div class="legal-links">
                <a href="#!">Tentang Kami</a>
                <a href="#!">Layanan</a>
                <a href="#!">Cleanify Corp.</a>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

  </footer>

  <!-- Scroll Top - Tombol hijau -->
  <a href="#!" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader - Background putih dengan spinner hijau -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/php-email-form/validate.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/aos/aos.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/glightbox/js/glightbox.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/purecounter/purecounter_vanilla.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/swiper/swiper-bundle.min.js') ?>"></script>

  <!-- Main JS File -->
  <script src="<?= base_url('assets/js/main.js') ?>"></script>

</body>

</html>