<?php

namespace App\Controllers;

use App\Models\ModelAdmin;
use App\Models\ModelBooking;
use App\Models\ModelCleaner;
use App\Models\ModelDetailBooking;
use App\Models\ModelLayanan;
use App\Models\ModelPelanggan;
use App\Models\ModelPembayaran;
use App\Models\ModelRating;

class ControllerHome extends BaseController
{
    public function index()
    {
        $layananModel = new ModelLayanan();
        $data['layanan'] = $layananModel
            ->orderBy('id_layanan', 'ASC')
            ->findAll();

        $ratingModel = new ModelRating();
        $data['ratings'] = $ratingModel
            ->select('tbl_rating.*, tbl_pelanggan.nama_pelanggan') // Ambil nama dari tabel pelanggan
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_rating.id_pelanggan')
            ->orderBy('tbl_rating.id_rating', 'ASC') // Urutkan berdasarkan id_rating terbaru
            ->limit(3)
            ->findAll();
        return view('cleanify', $data);
    }

    public function dashboard()
    {
        // Cek apakah sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Cek role dari session
        $role = session()->get('role');

        if ($role == 'admin') {
            // Load model yang dibutuhkan
            $bookingModel = new ModelBooking();
            $pelangganModel = new ModelPelanggan();
            $layananModel = new ModelLayanan();
            $ratingModel = new ModelRating();
            $cleanerModel = new ModelCleaner();
            $detailBookingModel = new ModelDetailBooking();
            $pembayaranModel = new ModelPembayaran();

            // ========== TAMBAHKAN INI ==========
            // Ambil semua data layanan untuk ditampilkan di tabel
            $data['layanan'] = $layananModel->findAll();  // <-- TAMBAHKAN BARIS INI

            // Hitung total durasi (opsional untuk stat card)
            $totalDurasi = $layananModel->selectSum('durasi_jam')->get()->getRow();
            $data['total_durasi'] = $totalDurasi->durasi_jam ?? 0;
            // ===================================

            // Data untuk KPI Cards
            $data['total_pelanggan'] = $pelangganModel->countAll();
            $data['total_layanan'] = $layananModel->countAll();
            $data['total_booking'] = $bookingModel->countAll();

            // Total pendapatan dari booking
            $db = \Config\Database::connect();
            $data['total_pendapatan'] = $db->table('tbl_pembayaran')
                ->select('tbl_pembayaran.jumlah_bayar')
                ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
                ->where('tbl_pembayaran.status_bayar', 'lunas')
                ->where('tbl_pembayaran.refund_status !=', 'sudah')
                ->get()
                ->getResultArray();
            $total = 0;
            foreach ($data['total_pendapatan'] as $row) {
                $total += (float)$row['jumlah_bayar'];
            }
            $data['total_pendapatan'] = $total;

            // Rata-rata rating (pakai kolom 'nilai' dari tbl_rating)
            $ratingAvg = $ratingModel->selectAvg('nilai')->get()->getRow();
            $data['rata_rating'] = round($ratingAvg->nilai ?? 0, 1);
            $data['total_rating'] = $ratingModel->countAll();

            // Data untuk chart pendapatan per bulan
            $data['pendapatan_per_bulan'] = $db->table('tbl_pembayaran')
                ->select("DATE_FORMAT(tanggal_bayar, '%M') as bulan,
SUM(jumlah_bayar) as total_pendapatan")
                ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
                ->where('status_bayar', 'lunas')
                ->where('tbl_booking.status !=', 'batal')
                ->where('tbl_pembayaran.refund_status !=', 'sudah')
                ->groupBy("MONTH(tanggal_bayar)")
                ->orderBy("MONTH(tanggal_bayar)", "ASC")
                ->get()->getResultArray();

            // Data untuk rating chart
            $data['rating_distribusi'] = $ratingModel
                ->select("nilai, COUNT(*) as jumlah")
                ->groupBy("nilai")
                ->orderBy("nilai", "DESC")
                ->findAll();

            // Data untuk daftar tugas cleaner
            // Join: detail_booking -> booking -> layanan -> cleaner
            $data['tugas_cleaner'] = $detailBookingModel
                ->select('tbl_layanan.nama_layanan, tbl_booking.id_cleaner, tbl_booking.status, tbl_booking.jadwal_layanan, tbl_layanan.durasi_jam, tbl_detail_booking.id_detail_booking, tbl_booking.id_pelanggan, tbl_pelanggan.nama_pelanggan')
                ->join('tbl_booking', 'tbl_booking.id_booking = tbl_detail_booking.id_booking')
                ->join('tbl_layanan', 'tbl_layanan.id_layanan = tbl_detail_booking.id_layanan')
                ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
                ->orderBy('tbl_detail_booking.id_detail_booking', 'ASC')
                ->findAll();

            foreach ($data['tugas_cleaner'] as &$tugas) {
                $cleanerIds = $tugas['id_cleaner'] ?? null;
                $names = [];
                if (!empty($cleanerIds)) {
                    $ids = json_decode($cleanerIds, true);
                    if (is_array($ids)) {
                        foreach ($ids as $cid) {
                            $c = $cleanerModel->find($cid);
                            if ($c) $names[] = $c['nama_cleaner'];
                        }
                    }
                }
                $tugas['nama_cleaner'] = !empty($names) ? implode(', ', $names) : '-';
            }

            $data['booking'] = $bookingModel
                ->select('tbl_booking.*, tbl_pelanggan.nama_pelanggan, tbl_booking.id_cleaner')
                ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
                ->orderBy('tbl_booking.id_booking', 'ASC')
                ->findAll();

            $data['bayar'] = $pembayaranModel
                ->select('tbl_pembayaran.*, tbl_booking.id_booking, tbl_pelanggan.nama_pelanggan')
                ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
                ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
                ->orderBy('tbl_pembayaran.id_pembayaran', 'ASC')
                ->findAll();

            // Daftar cleaner dengan statistik lengkap (tugas selesai dan rating)
            $cleanersRaw = $cleanerModel
                ->select('tbl_cleaner.*')
                ->orderBy('tbl_cleaner.id_cleaner', 'ASC')
                ->findAll();

            $data['daftar_cleaner'] = [];
            foreach ($cleanersRaw as $cleaner) {
                $id = $cleaner['id_cleaner'];

                // Hitung TOTAL TUGAS SELESAI dari tbl_booking
                $totalSelesai = $db->table('tbl_booking')
                    ->where("JSON_CONTAINS(id_cleaner, '\"$id\"')")
                    ->where('status', 'selesai')
                    ->countAllResults();

                // Hitung TOTAL BOOKING (semua status)
                $totalBooking = $bookingModel
                    ->where("JSON_CONTAINS(id_cleaner, '\"$id\"')")
                    ->countAllResults();

                // Hitung TOTAL RATING dari tbl_rating
                $totalRating = $db->table('tbl_rating')
                    ->where('id_cleaner', $id)
                    ->countAllResults();

                // Hitung RATA-RATA RATING
                $rataRating = $db->table('tbl_rating')
                    ->selectAvg('nilai', 'rata')
                    ->where('id_cleaner', $id)
                    ->get()
                    ->getRow();

                $cleaner['total_tugas_selesai'] = $totalSelesai;
                $cleaner['total_booking'] = $totalBooking;
                $cleaner['total_rating'] = $totalRating;
                $cleaner['rata_rating'] = $rataRating->rata ?? 0;

                $data['daftar_cleaner'][] = $cleaner;
            }

            // Decode cleaner JSON untuk booking
            foreach ($data['booking'] as &$b) {
                $cleanerIds = $b['id_cleaner'] ?? null;
                if (!empty($cleanerIds)) {
                    $ids = json_decode($cleanerIds, true);
                    if (is_array($ids)) {
                        $names = [];
                        foreach ($ids as $cid) {
                            $c = $cleanerModel->find($cid);
                            if ($c) $names[] = $c['nama_cleaner'];
                        }
                        $b['nama_cleaner'] = implode(', ', $names);
                    }
                }
            }

            $data['nama_layanan'] = $layananModel
                ->select('tbl_layanan.*')
                ->orderBy('tbl_layanan.id_layanan', 'ASC')
                ->findAll();

            return view('admin/v_dashboard', $data);
        } elseif ($role == 'pelanggan') {
            // Dashboard untuk pelanggan
            $pelangganId = session()->get('id_pelanggan');
            $bookingModel = new ModelBooking();
            $ratingModel = new ModelRating();
            $pelangganModel = new ModelPelanggan();

            // Ambil data user lengkap
            $userData = $pelangganModel->find($pelangganId);
            if (!$userData) {
                return redirect()->to('/login');
            }

            $data['user'] = $userData;

            // Statistik booking
            $totalBookings = $bookingModel->where('id_pelanggan', $pelangganId)->countAllResults();
            $completedBookings = $bookingModel->where('id_pelanggan', $pelangganId)
                ->where('status', 'selesai')
                ->countAllResults();
            $pendingBookings = $bookingModel->where('id_pelanggan', $pelangganId)
                ->where('status', 'menunggu')
                ->countAllResults();
            // Taruh setelah $pendingBookings
            $cancelledBookings = $bookingModel
                ->where('id_pelanggan', $pelangganId)
                ->where('status', 'batal')
                ->countAllResults();

            // Booking terbaru dengan detail layanan (join ke tabel layanan)
            $recentBookings = $bookingModel
                ->select('tbl_booking.*, tbl_layanan.nama_layanan, tbl_layanan.harga as harga_layanan, tbl_detail_booking.harga as total_harga, tbl_cleaner.nama_cleaner')
                ->join('tbl_detail_booking', 'tbl_detail_booking.id_booking = tbl_booking.id_booking')
                ->join('tbl_layanan', 'tbl_layanan.id_layanan = tbl_detail_booking.id_layanan')
                ->join('tbl_cleaner', 'tbl_cleaner.id_cleaner = tbl_booking.id_cleaner', 'left')
                ->where('tbl_booking.id_pelanggan', $pelangganId)
                ->orderBy('tbl_booking.tanggal_booking', 'DESC')
                ->limit(5)
                ->findAll();

            // Total rating yang sudah diberikan
            $totalRatings = $ratingModel->where('id_pelanggan', $pelangganId)->countAllResults();
            $recentBookings = $bookingModel->getCustomerDashboardData($pelangganId);
            $bookingPerBulan = $bookingModel->getMonthlyBookings($pelangganId);

            // Data booking per bulan untuk chart
            $bookingPerBulan = $bookingModel
                ->select("DATE_FORMAT(tanggal_booking, '%M') as bulan, COUNT(*) as jumlah")
                ->where('id_pelanggan', $pelangganId)
                ->groupBy("MONTH(tanggal_booking)")
                ->orderBy("MONTH(tanggal_booking)", "ASC")
                ->findAll();

            // Siapkan data untuk view
            $data = [
                'totalBookings' => $totalBookings,
                'completedBookings' => $completedBookings,
                'pendingBookings' => $pendingBookings,
                'recentBookings' => $recentBookings,
                'totalRatings' => $totalRatings,
                'user' => $userData, // Kirim data user lengkap
                'booking_per_bulan' => $bookingPerBulan,
                'cancelledBookings' => $cancelledBookings,
                'title' => 'Dashboard Pelanggan'
            ];

            // Pastikan session menyimpan semua data yang diperlukan
            if (!session()->has('email')) {
                session()->set('email', $userData['username'] ?? '');
            }
            if (!session()->has('nama_pelanggan')) {
                session()->set('nama_pelanggan', $userData['nama_pelanggan'] ?? '');
            }
            if (!session()->has('no_hp')) {
                session()->set('no_hp', $userData['no_hp'] ?? '');
            }
            return view('user/f_dashboard', $data);
        } elseif ($role == 'cleaner') {
            $cleanerId    = session()->get('id_cleaner');
            $bookingModel = new ModelBooking();
            $cleanerModel = new ModelCleaner();
            $ratingModel  = new ModelRating();

            $data = [
                'cleaner'         => $cleanerModel->find($cleanerId),
                'tugasHariIni'    => $bookingModel->getTugasHariIni($cleanerId),
                'jadwalMingguIni' => $bookingModel->getJadwalMingguIni($cleanerId),
                'riwayatTugas'    => $bookingModel->getRiwayatCleaner($cleanerId, 5),
                'performaBulanan' => $bookingModel->getPerformaBulanan($cleanerId),
                'totalBulanIni'   => $bookingModel->getTotalBulanIni($cleanerId),
                'totalSelesai'    => $bookingModel
                    ->where("JSON_CONTAINS(id_cleaner, '\"$cleanerId\"')")
                    ->where('status', 'selesai')
                    ->countAllResults(),
                'rataRating'      => $ratingModel->getRataRata($cleanerId),
                'totalRating'     => $ratingModel->getTotalByCleaner($cleanerId),
                'title'           => 'Dashboard Cleaner',
            ];

            return view('cleaner/c_dashboard', $data);
        }
    }

    public function login()
    {
        return view('login/f_login');
    }

    public function ceklogin()
    {
        $username = trim($this->request->getPost('username'));
        $password = trim($this->request->getPost('password'));

        // Validasi input tidak kosong
        if (empty($username) || empty($password)) {
            return redirect()->back()->with('error', 'Username dan password harus diisi!');
        }

        // CEK DI TABEL ADMIN DULU
        $adminModel = new ModelAdmin();
        $admin = $adminModel->getUser($username);

        if ($admin) {
            // Username ditemukan di tabel admin, cek password
            if (password_verify($password, $admin['password_admin'])) {
                // Login sebagai ADMIN
                session()->set([
                    'id'        => $admin['id_admin'],
                    'username'  => $admin['username'],
                    'nama'      => $admin['nama_admin'],
                    'role'      => 'admin',
                    'logged_in' => true
                ]);

                session()->setFlashdata('success', 'Selamat datang ' . $admin['username'] . '!');
                return redirect()->to('/dashboard');
            } else {
                // Username benar tapi password salah
                return redirect()->back()->with('error', 'Password salah!');
            }
        }

        // CEK DI TABEL PELANGGAN
        $pelangganModel = new ModelPelanggan();
        $pelanggan = $pelangganModel->getUser($username);

        if ($pelanggan) {
            // Username ditemukan di tabel pelanggan, cek password
            if (password_verify($password, $pelanggan['password'])) {
                // Login sebagai PELANGGAN
                session()->set([
                    'id'           => $pelanggan['id_pelanggan'],
                    'id_pelanggan' => $pelanggan['id_pelanggan'],
                    'username'     => $pelanggan['username'],
                    'nama'         => $pelanggan['nama_pelanggan'],
                    'no_hp'        => $pelanggan['no_hp'],
                    'alamat'       => $pelanggan['alamat'],
                    'role'         => 'pelanggan',
                    'logged_in'    => true
                ]);

                session()->setFlashdata('success', 'Selamat datang, ' . $pelanggan['nama_pelanggan'] . '!');
                return redirect()->to('/dashboardpelanggan');
            } else {
                // Username benar tapi password salah
                return redirect()->back()->with('error', 'Password salah!');
            }
        }

        // CEK DI TABEL CLEANER
        $cleanerModel = new ModelCleaner();
        $cleaner = $cleanerModel->getUser($username);


        if ($cleaner) {
            // Username ditemukan di tabel cleaner, cek password
            if (password_verify($password, $cleaner['pw_cleaner'])) {
                // Login sebagai PELANGGAN
                session()->set([
                    'id' => $cleaner['id_cleaner'],
                    'id_cleaner' => $cleaner['id_cleaner'],
                    'nama_cleaner' => $cleaner['nama_cleaner'],
                    'no_hp'        => $cleaner['no_hp'],
                    'role'         => 'cleaner',
                    'logged_in'    => true
                ]);

                session()->setFlashdata('success', 'Selamat datang, ' . $cleaner['nama_cleaner'] . '!');
                return redirect()->to('/dashboardcleaner');
            } else {
                // Username benar tapi password salah
                return redirect()->back()->with('error', 'Password salah!');
            }
        }

        // Username tidak ditemukan di tabel manapun
        return redirect()->back()->with('error', 'Username salah!');
    }

    public function reset()
    {
        $model = new ModelAdmin();

        $model->update(1, [
            'password_admin' => password_hash('admin', PASSWORD_DEFAULT)
        ]);

        echo "Password direset ke admin";
    }

    public function regis()
    {
        return view('login/f_regis');
    }

    public function proses_register()
    {
        // Aturan validasi untuk PELANGGAN saja
        $rules = [
            'username' => 'required|min_length[5]|is_unique[tbl_pelanggan.username]',
            'password' => 'required|min_length[5]',
            'ulang_password' => 'required|matches[password]',
            'nama_pelanggan' => 'required|min_length[5]',
            'no_hp' => 'required|min_length[10]|max_length[15]',
            'alamat' => 'required|min_length[5]'
        ];

        // Jalankan validasi
        if (!$this->validate($rules)) {
            // Kirim semua error ke session
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Silakan perbaiki form di bawah ini');
        }

        // Ambil data input
        $username = trim($this->request->getPost('username'));
        $password = $this->request->getPost('password');
        $nama_pelanggan = trim($this->request->getPost('nama_pelanggan'));
        $no_hp = trim($this->request->getPost('no_hp'));
        $alamat = trim($this->request->getPost('alamat'));

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Siapkan data untuk disimpan
        $data = [
            'username' => $username,
            'password' => $hashedPassword,
            'nama_pelanggan' => $nama_pelanggan,
            'no_hp' => $no_hp,
            'alamat' => $alamat
        ];

        // Simpan ke database
        $pelangganModel = new ModelPelanggan();

        if ($pelangganModel->insert($data)) {
            return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Registrasi gagal, silakan coba lagi.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }

    public function customer()
    {
        return view('user/f_dashboard');
    }

    /**
     * API untuk mengambil data laporan (AJAX)
     * Digunakan oleh halaman dashboard untuk menampilkan chart dan tabel laporan
     */
    public function getLaporanData()
    {
        // Cek login & role admin
        if (!session()->get('logged_in') || session()->get('role') != 'admin') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $jenis = $this->request->getGet('jenis');
        $tanggal_mulai = $this->request->getGet('tanggal_mulai');
        $tanggal_selesai = $this->request->getGet('tanggal_selesai');

        $db = \Config\Database::connect();
        $bookingModel = new ModelBooking();
        $detailBookingModel = new ModelDetailBooking();
        $ratingModel = new ModelRating();
        $cleanerModel = new ModelCleaner();

        $data = [];

        // ========== 1. LAPORAN PENDAPATAN PER HARI ==========
        if ($jenis == 'pendapatan' || !$jenis) {
            $pendapatanQuery = $db->table('tbl_pembayaran')
                ->select('DATE(tanggal_bayar) as tanggal, COUNT(*) as jumlah_transaksi, SUM(jumlah_bayar) as total_pendapatan')
                ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
                ->where('tbl_pembayaran.status_bayar', 'lunas')
                ->where('tbl_pembayaran.refund_status !=', 'sudah')
                ->where('tbl_booking.status !=', 'batal');

            if ($tanggal_mulai && $tanggal_selesai) {
                $pendapatanQuery->where('tanggal_bayar >=', $tanggal_mulai)
                    ->where('tanggal_bayar <=', $tanggal_selesai . ' 23:59:59');
            }

            $data['pendapatan'] = $pendapatanQuery
                ->groupBy('DATE(tanggal_bayar)')
                ->orderBy('tanggal', 'DESC')
                ->limit(30)
                ->get()
                ->getResultArray();

            // Total pendapatan periode
            $totalPendapatanQuery = $db->table('tbl_pembayaran')
                ->selectSum('jumlah_bayar', 'total')
                ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
                ->where('tbl_pembayaran.status_bayar', 'lunas')
                ->where('tbl_pembayaran.refund_status !=', 'sudah');

            if ($tanggal_mulai && $tanggal_selesai) {
                $totalPendapatanQuery->where('tanggal_bayar >=', $tanggal_mulai)
                    ->where('tanggal_bayar <=', $tanggal_selesai . ' 23:59:59');
            }

            $data['total_pendapatan'] = $totalPendapatanQuery->get()->getRow()->total ?? 0;
        }

        // ========== 2. REKAP STATUS BOOKING ==========
        if ($jenis == 'status_booking' || !$jenis) {
            $statusQuery = $db->table('tbl_booking');

            if ($tanggal_mulai && $tanggal_selesai) {
                $statusQuery->where('tanggal_booking >=', $tanggal_mulai)
                    ->where('tanggal_booking <=', $tanggal_selesai . ' 23:59:59');
            }

            $data['status_booking'] = [
                'total' => $statusQuery->countAllResults(false),
                'menunggu' => (clone $statusQuery)->where('status', 'menunggu')->countAllResults(),
                'diproses' => (clone $statusQuery)->where('status', 'diproses')->countAllResults(),
                'selesai' => (clone $statusQuery)->where('status', 'selesai')->countAllResults(),
                'batal' => (clone $statusQuery)->where('status', 'batal')->countAllResults()
            ];
        }

        // ========== 3. LAYANAN TERPOPULER ==========
        if ($jenis == 'layanan_populer' || !$jenis) {
            $layananPopulerQuery = $db->table('tbl_detail_booking')
                ->select('
                tbl_layanan.id_layanan,
                tbl_layanan.nama_layanan,
                tbl_layanan.harga,
                SUM(tbl_detail_booking.jumlah) as total_terjual,
                SUM(tbl_detail_booking.harga) as total_pendapatan
            ')
                ->join('tbl_layanan', 'tbl_layanan.id_layanan = tbl_detail_booking.id_layanan')
                ->join('tbl_booking', 'tbl_booking.id_booking = tbl_detail_booking.id_booking')
                ->where('tbl_booking.status !=', 'batal');

            if ($tanggal_mulai && $tanggal_selesai) {
                $layananPopulerQuery->where('tbl_booking.tanggal_booking >=', $tanggal_mulai)
                    ->where('tbl_booking.tanggal_booking <=', $tanggal_selesai . ' 23:59:59');
            }

            $data['layanan_populer'] = $layananPopulerQuery
                ->groupBy('tbl_layanan.id_layanan')
                ->orderBy('total_terjual', 'DESC')
                ->limit(10)
                ->get()
                ->getResultArray();
        }

        // ========== 4. CLEANER TERBAIK (berdasarkan rating) ==========
        if ($jenis == 'cleaner_terbaik' || !$jenis) {
            $cleanerTerbaikQuery = $db->table('tbl_cleaner')
                ->select('
                tbl_cleaner.id_cleaner,
                tbl_cleaner.nama_cleaner,
                tbl_cleaner.no_hp,
                COALESCE(AVG(tbl_rating.nilai), 0) as rata_rating,
                COUNT(DISTINCT tbl_rating.id_rating) as total_rating,
                COUNT(DISTINCT CASE WHEN tbl_booking.status = "selesai" THEN tbl_booking.id_booking END) as total_selesai
            ')
                ->join('tbl_rating', 'tbl_rating.id_cleaner = tbl_cleaner.id_cleaner', 'left')
                ->join('tbl_booking', 'JSON_CONTAINS(tbl_booking.id_cleaner, CAST(tbl_cleaner.id_cleaner AS CHAR))', 'left')
                ->groupBy('tbl_cleaner.id_cleaner');

            if ($tanggal_mulai && $tanggal_selesai) {
                $cleanerTerbaikQuery->where('tbl_booking.tanggal_booking >=', $tanggal_mulai)
                    ->where('tbl_booking.tanggal_booking <=', $tanggal_selesai . ' 23:59:59');
            }

            $data['cleaner_terbaik'] = $cleanerTerbaikQuery
                ->having('total_rating > 0')
                ->orderBy('rata_rating', 'DESC')
                ->orderBy('total_selesai', 'DESC')
                ->limit(10)
                ->get()
                ->getResultArray();
        }

        // ========== 5. LAPORAN PER MINGGU ==========
        if ($jenis == 'per_minggu' || !$jenis) {
            $year = $this->request->getGet('year') ?? date('Y');

            $perMingguQuery = $db->table('tbl_pembayaran')
                ->select("
                WEEK(tanggal_bayar, 1) as minggu_ke,
                DATE_FORMAT(DATE_ADD(tanggal_bayar, INTERVAL(1-DAYOFWEEK(tanggal_bayar)) DAY), '%d/%m/%Y') as awal_minggu,
                SUM(jumlah_bayar) as total_pendapatan,
                COUNT(*) as jumlah_transaksi
            ")
                ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
                ->where('tbl_pembayaran.status_bayar', 'lunas')
                ->where('tbl_pembayaran.refund_status !=', 'sudah');

            if ($tanggal_mulai && $tanggal_selesai) {
                $perMingguQuery->where('tanggal_bayar >=', $tanggal_mulai)
                    ->where('tanggal_bayar <=', $tanggal_selesai . ' 23:59:59');
            }

            $data['per_minggu'] = $perMingguQuery
                ->groupBy('WEEK(tanggal_bayar, 1)')
                ->orderBy('minggu_ke', 'ASC')
                ->limit(12)
                ->get()
                ->getResultArray();
        }

        // ========== 6. LAPORAN PER BULAN ==========
        if ($jenis == 'per_bulan' || !$jenis) {
            $year = $this->request->getGet('year') ?? date('Y');

            $perBulanQuery = $db->table('tbl_pembayaran')
                ->select("
                MONTH(tanggal_bayar) as bulan,
                DATE_FORMAT(tanggal_bayar, '%M') as nama_bulan,
                SUM(jumlah_bayar) as total_pendapatan,
                COUNT(*) as jumlah_transaksi
            ")
                ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
                ->where('tbl_pembayaran.status_bayar', 'lunas')
                ->where('tbl_pembayaran.refund_status !=', 'sudah');

            if ($tanggal_mulai && $tanggal_selesai) {
                $perBulanQuery->where('tanggal_bayar >=', $tanggal_mulai)
                    ->where('tanggal_bayar <=', $tanggal_selesai . ' 23:59:59');
            }

            $data['per_bulan'] = $perBulanQuery
                ->groupBy('MONTH(tanggal_bayar)')
                ->orderBy('bulan', 'ASC')
                ->get()
                ->getResultArray();
        }

        // ========== 7. LAPORAN PER TAHUN ==========
        if ($jenis == 'per_tahun' || !$jenis) {
            $perTahunQuery = $db->table('tbl_pembayaran')
                ->select("
                YEAR(tanggal_bayar) as tahun,
                SUM(jumlah_bayar) as total_pendapatan,
                COUNT(*) as jumlah_transaksi
            ")
                ->where('status_bayar', 'lunas')
                ->where('refund_status !=', 'sudah');

            if ($tanggal_mulai && $tanggal_selesai) {
                $perTahunQuery->where('tanggal_bayar >=', $tanggal_mulai)
                    ->where('tanggal_bayar <=', $tanggal_selesai . ' 23:59:59');
            }

            $data['per_tahun'] = $perTahunQuery
                ->groupBy('YEAR(tanggal_bayar)')
                ->orderBy('tahun', 'DESC')
                ->get()
                ->getResultArray();
        }

        // ========== 8. REKAP BOOKING PER BULAN (untuk chart line) ==========
        if ($jenis == 'booking_per_bulan' || !$jenis) {
            $bookingPerBulanQuery = $db->table('tbl_booking')
                ->select("
                MONTH(tanggal_booking) as bulan,
                DATE_FORMAT(tanggal_booking, '%M') as nama_bulan,
                COUNT(*) as jumlah_booking,
                SUM(total) as total_nominal
            ")
                ->where('status !=', 'batal')
                ->where('refund_status !=', 'sudah');

            if ($tanggal_mulai && $tanggal_selesai) {
                $bookingPerBulanQuery->where('tanggal_booking >=', $tanggal_mulai)
                    ->where('tanggal_booking <=', $tanggal_selesai . ' 23:59:59');
            }

            $data['booking_per_bulan'] = $bookingPerBulanQuery
                ->groupBy('MONTH(tanggal_booking)')
                ->orderBy('bulan', 'ASC')
                ->get()
                ->getResultArray();
        }

        return $this->response->setJSON($data);
    }

    /**
     * API untuk mengambil detail booking (AJAX)
     */
    public function laporanDetailBooking()
    {
        // Cek login & role admin
        if (!session()->get('logged_in') || session()->get('role') != 'admin') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $tanggal_mulai = $this->request->getGet('tanggal_mulai');
        $tanggal_selesai = $this->request->getGet('tanggal_selesai');

        $db = \Config\Database::connect();
        $cleanerModel = new ModelCleaner();
        $detailModel = new ModelDetailBooking();

        $query = $db->table('tbl_booking')
            ->select('
            tbl_booking.id_booking,
            tbl_booking.id_pelanggan,
            tbl_booking.id_cleaner,
            tbl_booking.tanggal_booking,
            tbl_booking.jadwal_layanan,
            tbl_booking.status,
            tbl_booking.total,
            tbl_pelanggan.nama_pelanggan,
            tbl_pelanggan.no_hp,
            tbl_pelanggan.alamat,
            tbl_pembayaran.metode_bayar,
            tbl_pembayaran.status_bayar,
            tbl_pembayaran.jumlah_bayar,
            tbl_pembayaran.tanggal_bayar
        ')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
            ->join('tbl_pembayaran', 'tbl_pembayaran.id_booking = tbl_booking.id_booking', 'left')
            ->orderBy('tbl_booking.tanggal_booking', 'DESC');

        if ($tanggal_mulai && $tanggal_selesai) {
            $query->where('tbl_booking.tanggal_booking >=', $tanggal_mulai)
                ->where('tbl_booking.tanggal_booking <=', $tanggal_selesai . ' 23:59:59');
        }

        $bookings = $query->limit(100)->get()->getResultArray();

        // Ambil detail layanan untuk setiap booking
        foreach ($bookings as &$booking) {
            $details = $detailModel->getDetailByBooking($booking['id_booking']);

            // Daftar layanan
            $layananList = [];
            foreach ($details as $d) {
                $layananList[] = $d['nama_layanan'] . ' (x' . $d['jumlah'] . ')';
            }
            $booking['daftar_layanan'] = implode(', ', $layananList);

            // Nama cleaner
            $cleanerIds = json_decode($booking['id_cleaner'] ?? '[]', true);
            $cleanerNames = [];
            if (is_array($cleanerIds)) {
                foreach ($cleanerIds as $cid) {
                    $c = $cleanerModel->find($cid);
                    if ($c) $cleanerNames[] = $c['nama_cleaner'];
                }
            }
            $booking['nama_cleaner'] = !empty($cleanerNames) ? implode(', ', $cleanerNames) : '-';
        }

        return $this->response->setJSON($bookings);
    }
}
