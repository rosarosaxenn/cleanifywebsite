<!doctype html>
<html lang="id">

<head>
  <title>Dashboard Admin</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Two+Tone" rel="stylesheet">
  <link rel="icon" href="<?= base_url('assets/images/logothumb.png') ?>" type="image/x-icon">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>" id="main-style-link">

  <!-- ApexCharts dari CDN -->
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

  <!-- [TAMBAHAN] Library html2pdf untuk export PDF -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif !important;
    }

    /* ============================================= */
    /* SIDEBAR SCROLL - TANPA SCROLLBAR TERLIHAT */
    /* Sama seperti contoh di Daftar Tugas Cleaner */
    /* ============================================= */
    .pc-sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      z-index: 1020;
    }

    .navbar-wrapper {
      display: flex;
      flex-direction: column;
      height: 100%;
      width: 100%;
    }

    .m-header {
      flex-shrink: 0;
    }

    .navbar-content {
      flex: 1 1 auto;
      overflow-y: auto;
      /* SCROLLBAR DISEMBUNYIKAN TAPI TETAP BERFUNGSI */
      scrollbar-width: none;
      /* Untuk Firefox */
      -ms-overflow-style: none;
      /* Untuk IE/Edge */
    }

    /* Untuk Chrome, Safari, Opera - sembunyikan scrollbar */
    .navbar-content::-webkit-scrollbar {
      display: none;
    }

    /* ============================================= */
    /* STYLE ASLI DASHBOARD */
    /* ============================================= */
    .chart-box {
      background: white;
      border-radius: 12px;
      border: 1px solid #e2e8f0;
      padding: 20px;
      margin-bottom: 20px;
    }

    .chart-title {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 15px;
      padding-bottom: 10px;
      border-bottom: 1px solid #e2e8f0;
    }

    .stat-card {
      background: white;
      border-radius: 12px;
      border: 1px solid #e2e8f0;
      padding: 18px;
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .stat-icon {
      width: 45px;
      height: 45px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
    }

    .stat-icon.blue {
      background: #eff6ff;
      color: #2563eb;
    }

    .stat-icon.green {
      background: #f0fdf4;
      color: #16a34a;
    }

    .stat-icon.amber {
      background: #fffbeb;
      color: #d97706;
    }

    .stat-icon.purple {
      background: #f5f3ff;
      color: #7c3aed;
    }

    .stat-value {
      font-size: 24px;
      font-weight: 700;
      color: #1e293b;
    }

    .stat-label {
      font-size: 12px;
      color: #64748b;
    }

    /* [TAMBAHAN] Style untuk tombol export PDF */
    .btn-export-pdf {
      background: #2ec53a;
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 13px;
      font-weight: 500;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s ease;
    }

    .btn-export-pdf:hover {
      background: #b91c1c;
      transform: translateY(-1px);
    }

    .btn-export-pdf:disabled {
      background: #9ca3af;
      cursor: not-allowed;
      transform: none;
    }

    .btn-excel:hover {
      background: #059669 !important;
    }

    .btn-pdf:hover {
      background: #c27cc9 !important;
    }

    .badge-success {
      background: #d1fae5;
      color: #065f46;
      padding: 4px 8px;
      border-radius: 20px;
      font-size: 11px;
    }

    @media (max-width: 768px) {
      .pc-sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
      }

      .pc-sidebar.active {
        transform: translateX(0);
      }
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

<body data-pc-preset="preset-1" data-pc-sidebar-theme="dark" data-pc-header-theme="light" data-pc-sidebar-caption="true">

  <!-- Sidebar - BISA DISCROLL TANPA SCROLLBAR TERLIHAT -->
  <nav class="pc-sidebar">
    <div class="navbar-wrapper">
      <div class="m-header">
        <a href="<?= base_url('dashboard') ?>" class="b-brand text-primary">
          <img src="<?= base_url('assets/images/logocf.png') ?>" alt="logo" class="wid-150">
        </a>
      </div>
      <div class="navbar-content">
        <ul class="pc-navbar">
          <li class="pc-item pc-caption"><label>NAVIGATION</label></li>
          <li class="pc-item pc-active"><a href="<?= base_url('dashboard') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">home</i></span><span class="pc-mtext">Dashboard</span></a></li>

          <li class="pc-item pc-caption"><label>LAPORAN</label></li>
          <li class="pc-item"><a href="<?= base_url('daftar-layanan') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">miscellaneous_services</i></span><span class="pc-mtext">Daftar Layanan</span></a></li>
          <li class="pc-item"><a href="<?= base_url('tugas-cleaner') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">assignment</i></span><span class="pc-mtext">Daftar Tugas Cleaner</span></a></li>
          <li class="pc-item"><a href="<?= base_url('booking') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">event_note</i></span><span class="pc-mtext">Data Booking</span></a></li>
          <li class="pc-item"><a href="<?= base_url('cleaner') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">cleaning_services</i></span><span class="pc-mtext">Data Cleaner</span></a></li>
          <li class="pc-item"><a href="<?= base_url('pelanggan') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">people</i></span><span class="pc-mtext">Data Pelanggan</span></a></li>
          <li class="pc-item"><a href="<?= base_url('pembayaran') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">payments</i></span><span class="pc-mtext">Pembayaran</span></a></li>
          <li class="pc-item"><a href="<?= base_url('rating') ?>" class="pc-link"><span class="pc-micon"><i class="material-icons-two-tone">star</i></span><span class="pc-mtext">Data Rating</span></a></li>

          <!-- Menu tambahan untuk menguji scroll -->
          <li class="pc-item pc-caption"><label>PENDAFTARAN</label></li>
          <li class="pc-item"><a href="<?= base_url('login') ?>" class="pc-link" target="_blank"><span class="pc-micon"><i class="material-icons-two-tone">verified_user</i></span><span class="pc-mtext">Logout</span></a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Header -->
  <header class="pc-header">
    <div class="header-wrapper">
      <?= validation_list_errors() ?>
      <div class="me-auto pc-mob-drp">
        <ul class="list-unstyled">
          <li class="pc-h-item pc-sidebar-collapse">
            <a href="#" class="pc-head-link ms-0" id="sidebar-hide"><i class="material-icons-two-tone">menu</i></a>
          </li>
          <li class="pc-h-item pc-sidebar-popup">
            <a href="#" class="pc-head-link ms-0" id="mobile-collapse"><i class="material-icons-two-tone">menu</i></a>
          </li>
          <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success">
              <?= session()->getFlashdata('success') ?>
            </div>
          <?php endif; ?>
        </ul>
      </div>
      <div class="ms-auto">
        <ul class="list-unstyled">
          <li class="dropdown pc-h-item header-user-profile">
            <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#">
              <img src="<?= base_url('assets/images/user/profil.jpg') ?>" alt="user" class="user-avtar">
              <span class="ms-2"><span class="user-name">Rosa Xennia</span><span class="user-desc">Administrator</span></span>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </header>
  <div class="row">
    <?= validation_list_errors() ?>
  </div>
  <!-- Main Content -->
  <div class="pc-container">
    <div class="pc-content" id="dashboardContent">
      <!-- Breadcrumb -->
      <div class="page-header">
        <div class="page-block">
          <div class="row align-items-center">
            <div class="col">
              <div class="page-header-title">
                <h5 class="mb-0">Dashboard Admin</h5>
              </div>
              <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                <li class="breadcrumb-item">Dashboard</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <!-- KPI Cards -->
      <div class="row g-3 mb-4">
        <div class="col-md-3">
          <div class="stat-card">
            <div class="stat-icon blue"><i class="material-icons-two-tone">group</i></div>
            <div>
              <div class="stat-value"><?= number_format($total_pelanggan ?? 0, 0, ',', '.') ?></div>
              <div class="stat-label">Total Pelanggan</div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stat-card">
            <div class="stat-icon green"><i class="material-icons-two-tone">payments</i></div>
            <div>
              <div class="stat-value">Rp <?= number_format($total_pendapatan ?? 0, 0, ',', '.') ?></div>
              <div class="stat-label">Total Pendapatan</div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stat-card">
            <div class="stat-icon amber"><i class="material-icons-two-tone">cleaning_services</i></div>
            <div>
              <div class="stat-value"><?= number_format($total_layanan ?? 0, 0, ',', '.') ?></div>
              <div class="stat-label">Total Layanan</div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stat-card">
            <div class="stat-icon purple"><i class="material-icons-two-tone">event_note</i></div>
            <div>
              <div class="stat-value"><?= number_format($total_booking ?? 0, 0, ',', '.') ?></div>
              <div class="stat-label">Total Booking</div>
            </div>
          </div>
        </div>
      </div>

      <!-- ========== TAMBAHKAN SECTION LAPORAN LENGKAP DI BAWAH TABEL YANG SUDAH ADA ========== -->

      <div class="row">
        <div class="col-md-7">
          <!-- LAPORAN PENDAPATAN -->
          <div class="chart-box">
            <div class="chart-title">
              LAPORAN PENDAPATAN PER HARI
              <button class="btn-pdf" onclick="window.location.href='<?= base_url('laporan-keuangan/pdf-harian?tanggal=' . ($filter['tglMulai'] ?? date('Y-m-d'))) ?>'" style="float: right; margin-left: 10px; background: #992279; background-hover: #ec96d5; color: white; border: none; padding: 5px 3px; border-radius: 3px; font-size: 10px;">
                Download PDF Harian
              </button>
              <button class="btn-excel" onclick="exportTableToExcel('table-pendapatan-harian', 'Laporan_Pendapatan_Harian')" style="float: right; background: #10b981; color: white; border: none; padding: 5px 3px; border-radius: 3px; font-size: 10px;">
                Export Excel
              </button>
            </div>
            <div style="overflow-x: auto;">
              <table class="table table-bordered" id="table-pendapatan-harian" style="width:100%;">
                <thead>
                  <tr>
                    <th>Tanggal</th>
                    <th>Jumlah Transaksi</th>
                    <th>Total Pendapatan</th>
                  </tr>
                </thead>
                <tbody id="pendapatan-harian-body">
                  <tr>
                    <td colspan="3" class="text-center">Loading data...</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="col-md-5">
          <div class="chart-box">
            <div class="chart-title">
              LAPORAN PENDAPATAN PER MINGGU
              <button class="btn-pdf" onclick="window.location.href='<?= base_url('laporan-keuangan/pdf-mingguan?tgl_mulai=' . date('Y-m-d', strtotime('monday this week')) . '&tgl_selesai=' . date('Y-m-d', strtotime('sunday this week'))) ?>'" style="float: right; margin-left: 10px; background: #992279; color: white; border: none; padding: 5px 5px; border-radius: 5px; font-size: 10px;">
                Download PDF Mingguan
              </button>
              <button class="btn-excel" onclick="exportTableToExcel('table-pendapatan-mingguan', 'Laporan_Pendapatan_Mingguan')" style="float: right; background: #10b981; color: white; border: none; padding: 5px 5px; border-radius: 5px; font-size: 10px;">
                Export Excel
              </button>
            </div>
            <div id="minggu-chart" style="height: 150px;"></div>
            <div class="table-responsive mt-3">
              <table class="table table-bordered" id="table-pendapatan-mingguan" style="width:100%; font-size: 12px;">
                <thead>
                  <tr>
                    <th>Minggu ke-</th>
                    <th>Periode</th>
                    <th>Total Pendapatan</th>
                  </tr>
                </thead>
                <tbody id="pendapatan-mingguan-body">
                  <tr>
                    <td colspan="3" class="text-center">Loading...</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6">
          <div class="chart-box">
            <div class="chart-title">
              LAPORAN PENDAPATAN PER BULAN
              <button class="btn-pdf" onclick="window.location.href='<?= base_url('laporan-keuangan/pdf-bulanan?bulan=' . ($filter['bulan'] ?? date('m')) . '&tahun=' . ($filter['tahun'] ?? date('Y'))) ?>'" style="float: right; margin-left: 10px; background: #992279; color: white; border: none; padding: 5px 5px; border-radius: 5px; font-size: 10px;">
                Download PDF Bulanan
              </button>
              <button class="btn-excel" onclick="exportTableToExcel('table-pendapatan-bulanan', 'Laporan_Pendapatan_Bulanan')" style="float: right; background: #10b981; color: white; border: none; padding: 5px 5px; border-radius: 5px; font-size: 10px;">
                Export Excel
              </button>
            </div>
            <div id="bulan-chart" style="height: 250px;"></div>
            <div class="table-responsive mt-3">
              <table class="table table-bordered" id="table-pendapatan-bulanan" style="width:100%; font-size: 12px;">
                <thead>
                  <tr>
                    <th>Bulan</th>
                    <th>Jumlah Transaksi</th>
                    <th>Total Pendapatan</th>
                  </tr>
                </thead>
                <tbody id="pendapatan-bulanan-body">
                  <tr>
                    <td colspan="3" class="text-center">Loading...</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="chart-box">
            <div class="chart-title">
              LAPORAN PENDAPATAN PER TAHUN
              <button class="btn-pdf" onclick="window.location.href='<?= base_url('laporan-keuangan/pdf-tahunan?tahun=' . ($filter['tahun'] ?? date('Y'))) ?>'" style="float: right; margin-left: 10px; background: #992279; color: white; border: none; padding: 5px 5px; border-radius: 5px; font-size: 10px;">
                Download PDF Tahunan
              </button>
              <button class="btn-excel" onclick="exportTableToExcel('table-pendapatan-tahunan', 'Laporan_Pendapatan_Tahunan')" style="float: right; background: #10b981; color: white; border: none; padding: 5px 5px; border-radius: 5px; font-size: 10px;">
                Export Excel
              </button>
            </div>
            <div id="tahun-chart" style="height: 250px;"></div>
            <div class="table-responsive mt-3">
              <table class="table table-bordered" id="table-pendapatan-tahunan" style="width:100%; font-size: 12px;">
                <thead>
                  <tr>
                    <th>Tahun</th>
                    <th>Jumlah Transaksi</th>
                    <th>Total Pendapatan</th>
                  </tr>
                </thead>
                <tbody id="pendapatan-tahunan-body">
                  <tr>
                    <td colspan="3" class="text-center">Loading...</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6">
          <!-- LAPORAN PERIODE TANGGAL -->
          <div class="chart-box">
            <div class="chart-title">
              LAPORAN PERIODE TANGGAL
              <button class="btn-excel" onclick="exportTableToExcel('table-periode-tanggal', 'Laporan_Periode_Tanggal')" style="float: right; background: #10b981; color: white; border: none; padding: 5px 10px; border-radius: 5px; font-size: 12px;">
                Export Excel
              </button>
            </div>
            <div class="row mb-3">
              <div class="col-md-4">
                <label>Tanggal Mulai</label>
                <input type="date" id="filter_tanggal_mulai" class="form-control">
              </div>
              <div class="col-md-4">
                <label>Tanggal Selesai</label>
                <input type="date" id="filter_tanggal_selesai" class="form-control">
              </div>
              <div class="col-md-4">
                <label>&nbsp;</label>
                <button class="btn btn-primary d-block w-100" onclick="filterPeriodeTanggal()">Tampilkan</button>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered" id="table-periode-tanggal" style="width:100%;">
                <thead>
                  <tr>
                    <th>Tanggal</th>
                    <th>Jumlah Booking</th>
                    <th>Total Pendapatan</th>
                    <th>Rata-rata per Transaksi</th>
                  </tr>
                </thead>
                <tbody id="periode-tanggal-body">
                  <tr>
                    <td colspan="4" class="text-center">Pilih tanggal mulai dan selesai</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <!-- Charts -->
          <div class="chart-box">
            <div class="chart-title">Rating Pelanggan</div>
            <div id="satisfaction-chart" style="height: 290px;"></div>
            <div class="text-center mt-2">
              <strong><?= $rata_rating ?? 0 ?> ⭐</strong> dari <?= $total_rating ?? 0 ?> rating
            </div>
          </div>
        </div>
      </div>

      <!-- REKAP STATUS BOOKING -->
      <div class="row">
        <div class="col-md-6">
          <div class="chart-box">
            <div class="chart-title">
              REKAP STATUS BOOKING
              <button class="btn-excel" onclick="exportTableToExcel('table-status-booking', 'Rekap_Status_Booking')" style="float: right; background: #10b981; color: white; border: none; padding: 5px 10px; border-radius: 5px; font-size: 12px;">
                Export Excel
              </button>
            </div>
            <div id="status-chart" style="height: 250px;"></div>
            <div class="table-responsive mt-3">
              <table class="table table-bordered" id="table-status-booking" style="width:100%;">
                <thead>
                  <tr>
                    <th>Status</th>
                    <th>Jumlah</th>
                    <th>Persentase</th>
                  </tr>
                </thead>
                <tbody id="status-booking-body">
                  <tr>
                    <td colspan="3" class="text-center">Loading...</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="chart-box">
            <div class="chart-title">
              LAYANAN TERPOPULER
              <button class="btn-excel" onclick="exportTableToExcel('table-layanan-populer', 'Layanan_Terpopuler')" style="float: right; background: #10b981; color: white; border: none; padding: 5px 10px; border-radius: 5px; font-size: 12px;">
                Export Excel
              </button>
            </div>
            <div id="layanan-chart" style="height: 250px;"></div>
            <div class="table-responsive mt-3">
              <table class="table table-bordered" id="table-layanan-populer" style="width:100%;">
                <thead>
                  <tr>
                    <th>Layanan</th>
                    <th>Total Terjual</th>
                    <th>Pendapatan</th>
                  </tr>
                </thead>
                <tbody id="layanan-populer-body">
                  <tr>
                    <td colspan="3" class="text-center">Loading...</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- CLEANER TERBAIK -->
      <div class="chart-box">
        <div class="chart-title">
          CLEANER TERBAIK (Berdasarkan Rating)
          <button class="btn-excel" onclick="exportTableToExcel('table-cleaner-terbaik', 'Cleaner_Terbaik')" style="float: right; background: #10b981; color: white; border: none; padding: 5px 10px; border-radius: 5px; font-size: 12px;">
            Export Excel
          </button>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered" id="table-cleaner-terbaik" style="width:100%;">
            <thead>
              <tr>
                <th>Rank</th>
                <th>Nama Cleaner</th>
                <th>Total Tugas Selesai</th>
                <th>Total Rating</th>
                <th>Rata-rata Rating</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($daftar_cleaner)): ?>
                <?php
                // Urutkan berdasarkan rata-rata rating tertinggi
                usort($daftar_cleaner, function ($a, $b) {
                  return $b['rata_rating'] <=> $a['rata_rating'];
                });
                $rank = 1;
                foreach ($daftar_cleaner as $cleaner):
                ?>
                  <tr>
                    <td>
                      <?php
                      if ($rank == 1) echo '🥇';
                      elseif ($rank == 2) echo '🥈';
                      elseif ($rank == 3) echo '🥉';
                      else echo $rank;
                      ?>
                    </td>
                    <td>
                      <strong><?= esc($cleaner['nama_cleaner']) ?></strong>
                      <?= str_repeat('⭐', round($cleaner['rata_rating'])) ?>
                    </td>
                    <td><?= $cleaner['total_tugas_selesai'] ?? 0 ?></td>
                    <td><?= $cleaner['total_rating'] ?? 0 ?></td>
                    <td>
                      <span class="badge badge-success">
                        <?= number_format($cleaner['rata_rating'], 1) ?> / 5.0
                      </span>
                    </td>
                  </tr>
                <?php
                  $rank++;
                endforeach;
                ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="text-center">Belum ada data cleaner</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Tabel Layanan -->
      <div class="chart-box">
        <div class="chart-title">Daftar Layanan</div>
        <div style="overflow-x: auto;">
          <table class="table table-bordered" style="width:100%; border-collapse:collapse;">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Harga</th>
                <th>Lama waktu</th>
                <th>Foto</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($nama_layanan)): ?>
                <?php foreach ($nama_layanan as $nm): ?>
                  <tr>
                    <td><?= esc($nm['id_layanan']) ?></td>
                    <td><?= esc($nm['nama_layanan']) ?></td>
                    <td>Rp <?= number_format($nm['harga'] ?? 0, 0, ',', '.') ?></td>
                    <td><?= esc($nm['durasi_jam'] ?? '-') ?> Jam</td>
                    <td>
                      <?php if (!empty($nm['foto'])): ?>
                        <img src="<?= base_url('uploads/layanan/' . $nm['foto']) ?>"
                          alt="Foto" width="50" height="50" style="object-fit:cover; border-radius:8px;">
                      <?php else: ?>
                        <span class="text-muted">Tidak ada foto</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Tabel Cleaner -->
      <div class="chart-box">
        <div class="chart-title">Daftar Cleaner</div>
        <div style="overflow-x: auto;">
          <table class="table table-bordered" style="width:100%; border-collapse:collapse;">
            <thead>
              <tr>
                <th>No</th>
                <th>Cleaner</th>
                <th>Nomor Handphone</th>
                <th>Total Booking</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($daftar_cleaner)): ?>
                <?php foreach ($daftar_cleaner as $dc): ?>
                  <tr>
                    <td><?= esc($dc['id_cleaner']) ?></td>
                    <td><?= esc($dc['nama_cleaner']) ?></td>
                    <td><?= esc($dc['no_hp'] ?? '-') ?></td>
                    <td><?= $dc['total_booking'] ?? 0 ?> booking</td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Tabel Tugas Cleaner -->
      <div class="chart-box">
        <div class="chart-title">Daftar Tugas Cleaner</div>
        <div style="overflow-x: auto;">
          <table class="table table-bordered" style="width:100%; border-collapse:collapse;">
            <thead>
              <tr>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Cleaner</th>
                <th>Jadwal Layanan</th>
                <th>Status</th>
                <th>Durasi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($tugas_cleaner)): ?>
                <?php $no = 1; ?>
                <?php foreach ($tugas_cleaner as $tugas): ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($tugas['nama_pelanggan'] ?? '-') ?></td>
                    <td><?= esc($tugas['nama_layanan'] ?? '-') ?></td>
                    <td><?= esc($tugas['nama_cleaner'] ?? '-') ?></td>
                    <td><?= esc($tugas['jadwal_layanan'] ?? '-') ?></td>
                    <td><?= esc($tugas['status'] ?? 'Pending') ?></td>
                    <td><?= esc($tugas['durasi_jam'] ?? '-') ?> Jam</td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="text-center">Belum ada data</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Tabel Booking -->
      <div class="chart-box">
        <div class="chart-title">Daftar Booking</div>
        <div style="overflow-x: auto;">
          <table class="table table-bordered" style="width:100%; border-collapse:collapse;">
            <thead>
              <tr>
                <th>No</th>
                <th>Pelanggan</th>
                <th>Cleaner</th>
                <th>Jadwal Layanan</th>
                <th>Status</th>
                <th>Total Harga</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($booking)): ?>
                <?php foreach ($booking as $tugas_booking): ?>
                  <tr>
                    <td><?= esc($tugas_booking['id_booking'] ?? '-') ?></td>
                    <td><?= esc($tugas_booking['nama_pelanggan'] ?? '-') ?></td>
                    <td><?= esc($tugas_booking['nama_cleaner'] ?? '-') ?></td>
                    <td><?= esc($tugas_booking['jadwal_layanan'] ?? '-') ?></td>
                    <td><?= esc($tugas_booking['status'] ?? 'Pending') ?></td>
                    <td>Rp <?= number_format($tugas_booking['total'] ?? 0, 0, ',', '.') ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="text-center">Belum ada data</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Tabel Pembayaran -->
      <div class="chart-box">
        <div class="chart-title">Daftar Pembayaran</div>
        <div style="overflow-x: auto;">
          <table class="table table-bordered" style="width:100%; border-collapse:collapse;">
            <thead>
              <tr>
                <th>No</th>
                <th>Pelanggan</th>
                <th>Metode Bayar</th>
                <th>Tanggal Pembayaran</th>
                <th>Jumlah Bayar</th>
                <th>Bukti transfer</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($bayar)): ?>
                <?php foreach ($bayar as $byr): ?>
                  <tr>
                    <td><?= esc($byr['id_pembayaran'] ?? '-') ?></td>
                    <td><?= esc($byr['nama_pelanggan'] ?? '-') ?></td>
                    <td><?= esc($byr['metode_bayar'] ?? '-') ?></td>
                    <td><?= esc($byr['tanggal_bayar'] ?? '-') ?></td>
                    <td>Rp <?= number_format($byr['jumlah_bayar'] ?? 0, 0, ',', '.') ?></td>
                    <td>
                      <?php if (!empty($byr['bukti_transfer'])): ?>
                        <img src="<?= base_url('uploads/bukti_transfer/' . $byr['bukti_transfer']) ?>"
                          alt="Foto" width="50" height="50" style="object-fit:cover; border-radius:8px;">
                      <?php else: ?>
                        <span class="text-muted">Tidak ada foto</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="text-center">Belum ada data</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <footer class="pc-footer">
    <div class="footer-wrapper">
      <p class="m-0">Cleanify ♥ 2026</p>
    </div>
  </footer>

  <div id="loader" style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.7); z-index:9999; align-items:center; justify-content:center;">
    <div class="loader"></div>
  </div>

  <script src="<?= base_url('assets/js/plugins/popper.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/plugins/bootstrap.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/pcoded.js') ?>"></script>

  <script>
    // Data dari PHP
    var pendapatanData = <?= json_encode(array_column($pendapatan_per_bulan ?? [], 'total_pendapatan')) ?>;
    var bulanLabels = <?= json_encode(array_column($pendapatan_per_bulan ?? [], 'bulan')) ?>;
    var ratingData = <?= json_encode($rating_distribusi ?? []) ?>;
    var ratingLabels = ratingData.map(r => r.nilai + ' ⭐');
    var ratingCounts = ratingData.map(r => parseInt(r.jumlah));

    // Chart Pendapatan
    if (typeof ApexCharts !== 'undefined' && document.querySelector("#account-chart")) {
      try {
        var options1 = {
          series: [{
            name: 'Pendapatan (Rp)',
            data: pendapatanData.length ? pendapatanData : [0]
          }],
          chart: {
            type: 'bar',
            height: 300,
            width: 200,
            toolbar: {
              show: false
            }
          },
          xaxis: {
            categories: bulanLabels.length ? bulanLabels : ['Belum ada data']
          },
          yaxis: {
            labels: {
              formatter: function(v) {
                return 'Rp ' + v.toLocaleString('id');
              }
            }
          },
          colors: ['#9eeda6'],
          stroke: {
            curve: 'smooth',
            width: 2
          },
          markers: {
            size: 4
          },
          dataLabels: {
            enabled: false
          }
        };
        var chart1 = new ApexCharts(document.querySelector("#account-chart"), options1);
        chart1.render();
      } catch (e) {
        console.log('Chart error:', e);
      }
    }

    // Chart Rating
    if (typeof ApexCharts !== 'undefined' && document.querySelector("#satisfaction-chart")) {
      try {
        if (ratingCounts.length > 0) {
          var options2 = {
            series: ratingCounts,
            labels: ratingLabels,
            chart: {
              type: 'donut',
              height: 260
            },
            colors: ['#2563eb', '#16a34a', '#d97706', '#7c3aed', '#dc2626'],
            legend: {
              position: 'bottom',
              fontSize: '11px'
            },
            plotOptions: {
              pie: {
                donut: {
                  size: '65%'
                }
              }
            }
          };
          var chart2 = new ApexCharts(document.querySelector("#satisfaction-chart"), options2);
          chart2.render();
        } else {
          document.querySelector("#satisfaction-chart").innerHTML = '<div style="text-align:center; padding:60px 20px; color:#94a3b8;">Belum ada data rating</div>';
        }
      } catch (e) {
        console.log('Rating chart error:', e);
      }
    }

    function getSystemFileName(extension) {
      const now = new Date();
      const tahun = now.getFullYear();
      const bulan = String(now.getMonth() + 1).padStart(2, '0');
      const tanggal = String(now.getDate()).padStart(2, '0');

      return `laporan_cleanify_${tahun}-${bulan}-${tanggal}.${extension}`;
    }

    /**
     * DOWNLOAD PDF - LANGSUNG DOWNLOAD (TANPA window.print)
     * Memanggil controller untuk generate PDF dengan DOMPDF
     */
    function printLaporan() {
      // Tampilkan loader
      showLoader();

      // Ambil nilai filter yang sedang dipilih (jika ada)
      const tanggalMulai = document.getElementById('filter_tanggal_mulai')?.value || '';
      const tanggalSelesai = document.getElementById('filter_tanggal_selesai')?.value || '';
      const metodeBayar = document.getElementById('filter_metode_bayar')?.value || 'semua';

      // Buat URL dengan parameter filter
      let url = '<?= base_url('laporan-keuangan/downloadPDF') ?>?';
      if (tanggalMulai) url += `tanggal_mulai=${tanggalMulai}&`;
      if (tanggalSelesai) url += `tanggal_selesai=${tanggalSelesai}&`;
      url += `metode_bayar=${metodeBayar}`;

      // Redirect ke URL download (langsung download)
      window.location.href = url;

      setTimeout(() => {
        hideLoader();
      }, 1000);
    }

    // Tambahkan fungsi showLoader dan hideLoader jika belum ada
    function showLoader() {
      const loader = document.getElementById('loader');
      if (loader) loader.style.display = 'flex';
    }

    function hideLoader() {
      const loader = document.getElementById('loader');
      if (loader) loader.style.display = 'none';
    }

    function exportDashboardToExcel() {
      // Kumpulkan semua tabel
      const tables = [{
          id: 'table-pendapatan-harian',
          name: 'Pendapatan_Harian'
        },
        {
          id: 'table-status-booking',
          name: 'Status_Booking'
        },
        {
          id: 'table-layanan-populer',
          name: 'Layanan_Terpopuler'
        },
        {
          id: 'table-cleaner-terbaik',
          name: 'Cleaner_Terbaik'
        }
      ];

      let allHtml = `<!DOCTYPE html>
    <html>
    <head><meta charset="UTF-8"><title>Laporan Cleanify</title></head>
    <body>
        <h1 style="text-align:center">LAPORAN CLEANIFY</h1>
        <p style="text-align:center">Tanggal: ${new Date().toLocaleDateString('id-ID')}</p>
        <hr>`;

      tables.forEach(table => {
        const tbl = document.getElementById(table.id);
        if (tbl && tbl.querySelector('tbody tr td:not([colspan])')) {
          allHtml += `<h3>${table.name.replace('_', ' ')}</h3>`;
          allHtml += tbl.cloneNode(true).outerHTML;
        }
      });

      allHtml += `<p style="text-align:center; margin-top:30px;">&copy; Cleanify</p></body></html>`;

      // Nama file: laporan_cleanify_2026-06-02.xls
      const fileName = getSystemFileName('xls');

      const blob = new Blob([allHtml], {
        type: 'application/vnd.ms-excel'
      });
      const link = document.createElement('a');
      link.href = URL.createObjectURL(blob);
      link.download = fileName;
      link.click();
    }

    // Export per tabel
    function exportTableToExcel(tableId, title) {
      const table = document.getElementById(tableId);
      if (!table) return;

      let html = `<!DOCTYPE html>
    <html>
    <head><meta charset="UTF-8"><title>${title}</title></head>
    <body>
        <h2>${title}</h2>
        <p>Tanggal: ${new Date().toLocaleDateString('id-ID')}</p>
        ${table.cloneNode(true).outerHTML}
    </body>
    </html>`;

      const fileName = getSystemFileName('xls');
      const blob = new Blob([html], {
        type: 'application/vnd.ms-excel'
      });
      const link = document.createElement('a');
      link.href = URL.createObjectURL(blob);
      link.download = fileName;
      link.click();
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

  <script>
    // ========== FUNGSI UNTUK LAPORAN LENGKAP ==========

    // 1. Load Pendapatan Harian
    async function loadPendapatanHarian() {
      try {
        const response = await fetch('<?= base_url('getLaporanData') ?>?jenis=pendapatan');
        const data = await response.json();

        if (data.pendapatan && data.pendapatan.length > 0) {
          let html = '';
          data.pendapatan.forEach(item => {
            html += `<tr>
                    <td>${item.tanggal}</td>
                    <td>${item.jumlah_transaksi}</td>
                    <td>Rp ${parseInt(item.total_pendapatan).toLocaleString('id')}</td>
                </tr>`;
          });
          document.getElementById('pendapatan-harian-body').innerHTML = html;
        }
      } catch (e) {
        console.error(e);
      }
    }

    // 2. Load Pendapatan Mingguan
    async function loadPendapatanMingguan() {
      try {
        const response = await fetch('<?= base_url('getLaporanData') ?>?jenis=per_minggu');
        const data = await response.json();

        if (data.per_minggu && data.per_minggu.length > 0) {
          let html = '';
          let categories = [];
          let values = [];

          data.per_minggu.forEach(item => {
            html += `<tr>
                    <td>Minggu ${item.minggu_ke}</td>
                    <td>${item.awal_minggu}</td>
                    <td>Rp ${parseInt(item.total_pendapatan).toLocaleString('id')}</td>
                </tr>`;
            categories.push(`Minggu ${item.minggu_ke}`);
            values.push(item.total_pendapatan);
          });
          document.getElementById('pendapatan-mingguan-body').innerHTML = html;

          // Chart
          if (typeof ApexCharts !== 'undefined') {
            var mingguOptions = {
              series: [{
                name: 'Pendapatan',
                data: values
              }],
              chart: {
                type: 'bar',
                height: 250,
                toolbar: {
                  show: false
                }
              },
              xaxis: {
                categories: categories
              },
              yaxis: {
                labels: {
                  formatter: (v) => 'Rp ' + v.toLocaleString('id')
                }
              },
              colors: ['#10b981']
            };
            var mingguChart = new ApexCharts(document.querySelector("#minggu-chart"), mingguOptions);
            mingguChart.render();
          }
        }
      } catch (e) {
        console.error(e);
      }
    }

    // 3. Load Pendapatan Bulanan
    async function loadPendapatanBulanan() {
      try {
        const response = await fetch('<?= base_url('getLaporanData') ?>?jenis=per_bulan');
        const data = await response.json();

        if (data.per_bulan && data.per_bulan.length > 0) {
          let html = '';
          let categories = [];
          let values = [];

          data.per_bulan.forEach(item => {
            html += `<tr>
                    <td>${item.nama_bulan}</td>
                    <td>${item.jumlah_transaksi}</td>
                    <td>Rp ${parseInt(item.total_pendapatan).toLocaleString('id')}</td>
                </tr>`;
            categories.push(item.nama_bulan);
            values.push(item.total_pendapatan);
          });
          document.getElementById('pendapatan-bulanan-body').innerHTML = html;

          // Chart
          if (typeof ApexCharts !== 'undefined') {
            var bulanOptions = {
              series: [{
                name: 'Pendapatan',
                data: values
              }],
              chart: {
                type: 'line',
                height: 250,
                toolbar: {
                  show: false
                }
              },
              xaxis: {
                categories: categories
              },
              yaxis: {
                labels: {
                  formatter: (v) => 'Rp ' + v.toLocaleString('id')
                }
              },
              colors: ['#8b5cf6']
            };
            var bulanChart = new ApexCharts(document.querySelector("#bulan-chart"), bulanOptions);
            bulanChart.render();
          }
        }
      } catch (e) {
        console.error(e);
      }
    }

    // Load Pendapatan Tahunan
    async function loadPendapatanTahunan() {
      try {
        const response = await fetch('<?= base_url('getLaporanData') ?>?jenis=per_tahun');
        const data = await response.json();

        if (data.per_tahun && data.per_tahun.length > 0) {
          let html = '';
          let categories = [];
          let values = [];

          data.per_tahun.forEach(item => {
            html += `<tr>
                <td>${item.tahun}</td>
                <td>${item.jumlah_transaksi}</td>
                <td>Rp ${parseInt(item.total_pendapatan).toLocaleString('id')}</td>
            </tr>`;
            categories.push(item.tahun.toString());
            values.push(parseInt(item.total_pendapatan));
          });
          document.getElementById('pendapatan-tahunan-body').innerHTML = html;

          // Chart
          if (typeof ApexCharts !== 'undefined') {
            var tahunOptions = {
              series: [{
                name: 'Pendapatan',
                data: values
              }],
              chart: {
                type: 'bar',
                height: 300,
                width: 300,
                toolbar: {
                  show: false
                }
              },
              xaxis: {
                categories: categories
              },
              yaxis: {
                labels: {
                  formatter: (v) => 'Rp ' + v.toLocaleString('id')
                }
              },
              colors: ['#f59e0b']
            };
            var tahunChart = new ApexCharts(document.querySelector("#tahun-chart"), tahunOptions);
            tahunChart.render();
          }
        }
      } catch (e) {
        console.error(e);
      }
    }

    // 4. Filter Periode Tanggal
    async function filterPeriodeTanggal() {
      const mulai = document.getElementById('filter_tanggal_mulai').value;
      const selesai = document.getElementById('filter_tanggal_selesai').value;

      if (!mulai || !selesai) {
        alert('Pilih tanggal mulai dan selesai terlebih dahulu!');
        return;
      }

      try {
        const response = await fetch(`<?= base_url('getLaporanData') ?>?jenis=pendapatan&tanggal_mulai=${mulai}&tanggal_selesai=${selesai}`);
        const data = await response.json();

        if (data.pendapatan && data.pendapatan.length > 0) {
          let html = '';
          data.pendapatan.forEach(item => {
            const rata2 = parseInt(item.total_pendapatan) / parseInt(item.jumlah_transaksi);
            html += `<tr>
                    <td>${item.tanggal}</td>
                    <td>${item.jumlah_transaksi}</td>
                    <td>Rp ${parseInt(item.total_pendapatan).toLocaleString('id')}</td>
                    <td>Rp ${Math.round(rata2).toLocaleString('id')}</td>
                </tr>`;
          });
          document.getElementById('periode-tanggal-body').innerHTML = html;
        } else {
          document.getElementById('periode-tanggal-body').innerHTML = '<tr><td colspan="4" class="text-center">Tidak ada data</td></tr>';
        }
      } catch (e) {
        console.error(e);
      }
    }

    // 5. Load Status Booking
    async function loadStatusBooking() {
      try {
        const response = await fetch('<?= base_url('getLaporanData') ?>?jenis=status_booking');
        const data = await response.json();

        if (data.status_booking) {
          const statuses = [{
              name: 'Menunggu',
              value: data.status_booking.menunggu,
              color: '#f59e0b'
            },
            {
              name: 'Diproses',
              value: data.status_booking.diproses,
              color: '#3b82f6'
            },
            {
              name: 'Selesai',
              value: data.status_booking.selesai,
              color: '#10b981'
            },
            {
              name: 'Batal',
              value: data.status_booking.batal,
              color: '#ef4444'
            }
          ];

          let html = '';
          statuses.forEach(status => {
            const persen = data.status_booking.total > 0 ? ((status.value / data.status_booking.total) * 100).toFixed(1) : 0;
            html += `<tr>
                    <td>${status.name}</td>
                    <td>${status.value}</td>
                    <td>${persen}%</td>
                </tr>`;
          });
          document.getElementById('status-booking-body').innerHTML = html;

          // Chart
          if (typeof ApexCharts !== 'undefined') {
            var statusOptions = {
              series: statuses.map(s => s.value),
              labels: statuses.map(s => s.name),
              chart: {
                type: 'donut',
                height: 250
              },
              colors: statuses.map(s => s.color),
              legend: {
                position: 'bottom'
              }
            };
            var statusChart = new ApexCharts(document.querySelector("#status-chart"), statusOptions);
            statusChart.render();
          }
        }
      } catch (e) {
        console.error(e);
      }
    }

    // 6. Load Layanan Populer
    async function loadLayananPopuler() {
      try {
        const response = await fetch('<?= base_url('getLaporanData') ?>?jenis=layanan_populer');
        const data = await response.json();

        if (data.layanan_populer && data.layanan_populer.length > 0) {
          let html = '';
          let labels = [];
          let values = [];

          data.layanan_populer.forEach(item => {
            html += `<tr>
                    <td>${item.nama_layanan}</td>
                    <td>${item.total_terjual} kali</td>
                    <td>Rp ${parseInt(item.total_pendapatan).toLocaleString('id')}</td>
                </tr>`;
            labels.push(item.nama_layanan);
            values.push(item.total_terjual);
          });
          document.getElementById('layanan-populer-body').innerHTML = html;

          // Chart
          if (typeof ApexCharts !== 'undefined') {
            var layananOptions = {
              series: [{
                data: values
              }],
              chart: {
                type: 'bar',
                height: 250,
                toolbar: {
                  show: false
                }
              },
              xaxis: {
                categories: labels
              },
              plotOptions: {
                bar: {
                  horizontal: true
                }
              },
              colors: ['#f59e0b']
            };
            var layananChart = new ApexCharts(document.querySelector("#layanan-chart"), layananOptions);
            layananChart.render();
          }
        }
      } catch (e) {
        console.error(e);
      }
    }

    // 7. Load Cleaner Terbaik
    async function loadCleanerTerbaik() {
      try {
        const response = await fetch('<?= base_url('getLaporanData') ?>?jenis=cleaner_terbaik');
        const data = await response.json();

        if (data.cleaner_terbaik && data.cleaner_terbaik.length > 0) {
          let html = '';
          data.cleaner_terbaik.forEach((item, index) => {
            const medal = index === 0 ? '🥇' : (index === 1 ? '🥈' : (index === 2 ? '🥉' : index + 1));
            const stars = '⭐'.repeat(Math.round(item.rata_rating));
            html += `<tr>
                    <td><strong>${medal}</strong></td>
                    <td><strong>${item.nama_cleaner}</strong> ${stars}</td>
                    <td>${item.total_selesai || 0}</td>
                    <td>${item.total_rating || 0}</td>
                    <td><span class="badge badge-success">${parseFloat(item.rata_rating).toFixed(1)} / 5.0</span></td>
                </tr>`;
          });
          document.getElementById('cleaner-terbaik-body').innerHTML = html;
        }
      } catch (e) {
        console.error(e);
      }
    }

    // 8. Export Table ke Excel
    function exportTableToExcel(tableId, filename) {
      const table = document.getElementById(tableId);
      if (!table) return;

      let html = table.cloneNode(true);
      let blob = new Blob([html.outerHTML], {
        type: 'application/vnd.ms-excel'
      });
      let link = document.createElement('a');
      link.href = URL.createObjectURL(blob);
      link.download = `${filename}_${new Date().toISOString().slice(0,10)}.xls`;
      link.click();
    }

    // Load semua data saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
      loadPendapatanHarian();
      loadPendapatanMingguan();
      loadPendapatanBulanan();
      loadPendapatanTahunan();
      loadStatusBooking();
      loadLayananPopuler();
      loadCleanerTerbaik();
    });
  </script>
</body>

</html>