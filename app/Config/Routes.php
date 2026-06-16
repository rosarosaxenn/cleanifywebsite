<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'ControllerHome::index');
$routes->get('dashboard', 'ControllerHome::dashboard'); //admin
$routes->get('dashboardpelanggan', 'ControllerHome::dashboard');
$routes->get('dashboardcleaner', 'ControllerHome::dashboard');

$routes->get('login', 'ControllerHome::login');
$routes->post('ceklogin', 'ControllerHome::ceklogin');
$routes->get('reset', 'ControllerHome::reset');
$routes->get('daftar', 'ControllerHome::regis');
$routes->post('proses_register', 'ControllerHome::proses_register');
$routes->get('logout', 'ControllerHome::logout');
$routes->get('dashboard/export-pdf', 'Dashboard::export_pdf'); //admin

$routes->get('pelanggan', 'ControllerPelanggan::admin'); //admin
$routes->post('simpandtpelanggan', 'ControllerPelanggan::simpandata');
$routes->post('editdtpelanggan', 'ControllerPelanggan::updatedata');
$routes->post('hpsdtpelanggan', 'ControllerPelanggan::hapusdata');

$routes->post('simpandtcleaner', 'ControllerCleaner::simpandata'); //admin
$routes->post('editdtcleaner', 'ControllerCleaner::updatedata');
$routes->post('hpsdtcleaner', 'ControllerCleaner::hapusdata');

$routes->get('daftar-layanan', 'ControllerLayanan::index'); //admin
$routes->post('simpandtlayanan', 'ControllerLayanan::simpandata');
$routes->post('editdtlayanan', 'ControllerLayanan::updatedata');
$routes->post('hpsdtlayanan', 'ControllerLayanan::hapusdata');

$routes->group('rating', function ($routes) { //admin
    $routes->get('/', 'ControllerRating::index');
    $routes->get('getRatingByCleaner/(:num)', 'ControllerRating::getRatingByCleaner/$1');
    $routes->get('getStatistik', 'ControllerRating::getStatistik');
});

$routes->post('simpandtrating', 'ControllerRating::simpandata'); //admin
$routes->post('editdtrating', 'ControllerRating::updatedata');
$routes->post('hpsdtrating', 'ControllerRating::hapusdata');

$routes->get('booking', 'ControllerBooking::index'); //admin
$routes->post('editdtbooking', 'ControllerBooking::updatedata');
$routes->post('hpsdtbooking', 'ControllerBooking::hapusdata');
$routes->get('booking/getDetail/(:num)', 'ControllerBooking::getDetail/$1');
$routes->post('booking/cekKetersediaanCleaner', 'ControllerBooking::cekKetersediaanCleaner');

$routes->group('pembayaran', function ($routes) { //admin
    $routes->get('/', 'ControllerPembayaran::index');
    $routes->get('getDetail/(:any)', 'ControllerPembayaran::getDetail/$1');
    $routes->get('download/(:any)', 'ControllerPembayaran::downloadBukti/$1');
});

$routes->post('editdtpembayaran', 'ControllerPembayaran::updatedata');
$routes->post('hpsdtpembayaran', 'ControllerPembayaran::hapusdata');

$routes->get('tugas-cleaner', 'ControllerTugasCleaner::index'); //admin
$routes->get('gettugascleaner/(:any)', 'ControllerTugasCleaner::getTugas/$1');
$routes->post('simpantugascleaner', 'ControllerTugasCleaner::simpandata');
$routes->post('edittugascleaner', 'ControllerTugasCleaner::updatedata');
$routes->post('hpstugascleaner', 'ControllerTugasCleaner::hapusdata');
$routes->post('simpantugasmassal', 'ControllerTugasCleaner::simpanMassal');

//pelanggan
$routes->get('services', 'ControllerLayanan::customer');
$routes->get('dashboardpelanggan', 'ControllerHome::customer');

$routes->group('bookings', function ($routes) {
    $routes->get('/', 'ControllerBooking::customer');
    $routes->get('detail/(:num)', 'ControllerBooking::detail/$1');
    $routes->get('cancel/(:num)', 'ControllerBooking::cancel/$1');
    $routes->get('getDetailJson/(:num)', 'ControllerBooking::getDetailJson/$1');
    $routes->post('rebook', 'ControllerBooking::rebook');
    $routes->post('createBooking', 'ControllerBooking::createBooking');
    $routes->post('store_multiple', 'ControllerBooking::store_multiple');
    $routes->get('strukbayar/(:num)', 'ControllerBooking::struk_pdf/$1');
    $routes->post('cekPromo', 'ControllerBooking::cekPromo');
    $routes->post('cekReward', 'ControllerBooking::cekReward');
    $routes->post('webhook', 'ControllerBooking::midtransWebhook');
    $routes->get('cek-status/(:num)', 'ControllerBooking::cekStatusPembayaran/$1');
});

$routes->group('ratings', function ($routes) {
    $routes->get('/', 'ControllerRating::customer');
    $routes->post('save', 'ControllerRating::saveCustomerReview');
    $routes->post('update', 'ControllerRating::updateCustomerReview');
    $routes->get('delete/(:num)', 'ControllerRating::deleteCustomerReview/$1');
    $routes->get('check/(:num)', 'ControllerRating::checkReviewed/$1');
    $routes->get('getReview/(:num)', 'ControllerRating::getReviewByBooking/$1');
});

//cleaner
$routes->group('cleaner', function ($routes) {
    $routes->get('/', 'ControllerCleaner::index');
    $routes->get('tugas', 'ControllerCleaner::tugas');
    $routes->get('riwayat', 'ControllerCleaner::riwayat');
    $routes->get('mulai/(:num)', 'ControllerCleaner::mulai/$1');
    $routes->get('selesai/(:num)', 'ControllerCleaner::selesai/$1');
    $routes->get('detail/(:num)', 'ControllerCleaner::detail/$1');
    $routes->get('rating',  'ControllerCleaner::rating');
    $routes->post('updateStatus/(:num)', 'ControllerCleaner::updateStatus/$1');
    $routes->get('detailJson/(:num)', 'ControllerCleaner::detailJson/$1');
    $routes->get('profil', 'ControllerCleaner::profil');
    $routes->post('profil/update', 'ControllerCleaner::updateProfil');
    $routes->post('profil/ganti-password', 'ControllerCleaner::gantiPassword');
    $routes->get('jadwal', 'ControllerCleaner::jadwal');
});

//pelanggan
$routes->get('profil', 'ControllerPelanggan::profil');
$routes->post('updateprofil', 'ControllerPelanggan::updateProfil');
//admin
$routes->get('/getLaporanData', 'ControllerHome::getLaporanData');
$routes->get('/laporanDetailBooking', 'ControllerHome::laporanDetailBooking');
$routes->post('prosesrefundpembayaran', 'ControllerPembayaran::prosesRefund');

// Laporan Keuangan Routes
$routes->group('laporan-keuangan', function ($routes) {
    $routes->get('/', 'ControllerLaporanKeuangan::index');
    $routes->get('laporan-pendapatan-periode', 'ControllerLaporanKeuangan::laporanPendapatanPeriode');
    $routes->get('download-pdf', 'ControllerLaporanKeuangan::downloadPDF');
    $routes->get('download-laporan-periode-pdf', 'ControllerLaporanKeuangan::downloadLaporanPeriodePDF');
    $routes->get('downloadPDF', 'ControllerLaporanKeuangan::downloadPDF');
    $routes->get('filterData', 'ControllerLaporanKeuangan::filterData');
    $routes->get('api', 'ControllerLaporanKeuangan::api');
    $routes->get('pdf-harian',  'ControllerLaporanKeuangan::downloadPdfHarian');
    $routes->get('pdf-mingguan',  'ControllerLaporanKeuangan::downloadPdfMingguan');
    $routes->get('pdf-bulanan', 'ControllerLaporanKeuangan::downloadPdfBulanan');
    $routes->get('pdf-tahunan', 'ControllerLaporanKeuangan::downloadPdfTahunan');
});

// Di Routes.php — tambah group baru khusus Midtrans
$routes->group('midtrans', function ($routes) {
    $routes->post('charge', 'ControllerMidtrans::charge');
    $routes->post('callback', 'ControllerMidtrans::callback');
    $routes->get('finish', 'ControllerMidtrans::finish');
});

// Routes.php
$routes->post('midtrans/webhook', 'ControllerPembayaran::midtransWebhook');
