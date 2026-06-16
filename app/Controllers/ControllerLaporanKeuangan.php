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

class ControllerLaporanKeuangan extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // =========================================================
    // index() — Render view laporan_keuangan
    // =========================================================
    public function index()
    {
        // Cek login & role admin
        if (!session()->get('logged_in') || session()->get('role') != 'admin') {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $filter = $this->_collectFilter();
        $data = $this->_buildDashboardData($filter);

        // Kirim filter ke view supaya form bisa repopulate
        $data['filter'] = $filter;

        $cleanerModel = new ModelCleaner();
        $layananModel = new ModelLayanan();

        $data['list_cleaner'] = $cleanerModel->orderBy('nama_cleaner', 'ASC')->findAll();
        $data['list_layanan'] = $layananModel->orderBy('nama_layanan', 'ASC')->findAll();

        return view('admin/laporan_keuangan', $data);
    }

    // =========================================================
    // laporanPendapatanPeriode() - Laporan pendapatan per periode
    // =========================================================
    public function laporanPendapatanPeriode()
    {
        // Cek login & role admin
        if (!session()->get('logged_in') || session()->get('role') != 'admin') {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $filter = $this->_collectFilter();

        // Ambil parameter tambahan
        $periode = $this->request->getGet('periode') ?? 'bulan';
        $tahun = (int)($this->request->getGet('tahun') ?? date('Y'));
        $bulan = (int)($this->request->getGet('bulan') ?? date('m'));

        // Query untuk pendapatan per hari
        $pendapatan_per_hari = $this->_getPendapatanPerHari($filter);

        // Query untuk pendapatan per minggu
        $pendapatan_per_minggu = $this->_getPendapatanPerMinggu($filter);

        // Query untuk pendapatan per bulan
        $pendapatan_per_bulan = $this->_getPendapatanPerBulan($filter);

        // Query untuk pendapatan per tahun
        $pendapatan_per_tahun = $this->_getPendapatanPerTahun($filter);

        // Data untuk chart
        $chartData = $this->_getChartData($periode, $tahun, $bulan, $filter);

        // Total keseluruhan
        $total_semua = $this->_getTotalPendapatan($filter);

        // Data untuk tabel ringkasan
        $ringkasan = [
            'hari_ini' => $this->_getPendapatanHariIni($filter),
            'minggu_ini' => $this->_getPendapatanMingguIni($filter),
            'bulan_ini' => $this->_getPendapatanBulanIni($filter),
            'tahun_ini' => $this->_getPendapatanTahunIni($filter),
        ];

        // Data untuk filter form
        $data = [
            'pendapatan_per_hari' => $pendapatan_per_hari,
            'pendapatan_per_minggu' => $pendapatan_per_minggu,
            'pendapatan_per_bulan' => $pendapatan_per_bulan,
            'pendapatan_per_tahun' => $pendapatan_per_tahun,
            'chartData' => $chartData,
            'total_semua' => $total_semua,
            'ringkasan' => $ringkasan,
            'filter' => $filter,
            'periode_aktif' => $periode,
            'tahun_aktif' => $tahun,
            'bulan_aktif' => $bulan,
            'daftar_tahun' => $this->_getDaftarTahun(),
        ];

        return view('admin/laporan_pendapatan_periode', $data);
    }

    // =========================================================
    // downloadPDF() — Generate PDF laporan keuangan utama
    // =========================================================
    public function downloadPDF()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'admin') {
            return redirect()->to('/login');
        }

        $filter = $this->_collectFilter();
        $periode = $this->request->getGet('periode') ?? 'bulan';
        $tahun   = (int)($this->request->getGet('tahun') ?? date('Y'));
        $bulan   = (int)($this->request->getGet('bulan') ?? date('m'));

        $data = [
            'pendapatan_per_hari'   => $this->_getPendapatanPerHari($filter),
            'pendapatan_per_minggu' => $this->_getPendapatanPerMinggu($filter),
            'pendapatan_per_bulan'  => $this->_getPendapatanPerBulan($filter),
            'pendapatan_per_tahun'  => $this->_getPendapatanPerTahun($filter),
            'total_semua'           => $this->_getTotalPendapatan($filter),
            'ringkasan' => [
                'hari_ini'   => $this->_getPendapatanHariIni($filter),
                'minggu_ini' => $this->_getPendapatanMingguIni($filter),
                'bulan_ini'  => $this->_getPendapatanBulanIni($filter),
                'tahun_ini'  => $this->_getPendapatanTahunIni($filter),
            ],
            'filter'        => $filter,
            'periode_aktif' => $periode,
            'tahun_aktif'   => $tahun,
            'bulan_aktif'   => $bulan,
            'daftar_tahun'  => $this->_getDaftarTahun(),
            'chartData'     => $this->_getChartData($periode, $tahun, $bulan, $filter),
        ];

        return view('admin/laporan_keuangan_pdf', $data);
    }

    // =========================================================
    // downloadLaporanPeriodePDF() - Download PDF laporan periode
    // =========================================================
    public function downloadLaporanPeriodePDF()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'admin') {
            return redirect()->to('/login');
        }

        $filter = $this->_collectFilter();
        $periode = $this->request->getGet('periode') ?? 'bulan';
        $tahun = (int)($this->request->getGet('tahun') ?? date('Y'));

        $data = [
            'pendapatan_per_hari'   => $this->_getPendapatanPerHari($filter),
            'pendapatan_per_minggu' => $this->_getPendapatanPerMinggu($filter),
            'pendapatan_per_bulan'  => $this->_getPendapatanPerBulan($filter),
            'pendapatan_per_tahun'  => $this->_getPendapatanPerTahun($filter),
            'total_semua'           => $this->_getTotalPendapatan($filter),
            'ringkasan' => [
                'hari_ini'   => $this->_getPendapatanHariIni($filter),
                'minggu_ini' => $this->_getPendapatanMingguIni($filter),
                'bulan_ini'  => $this->_getPendapatanBulanIni($filter),
                'tahun_ini'  => $this->_getPendapatanTahunIni($filter),
            ],
            'filter'       => $filter,
            'periode_aktif' => $periode,
            'tahun_aktif'   => $tahun,
        ];
    }

    // =========================================================
    // downloadPdfHarian() — PDF detail transaksi per tanggal
    // =========================================================
    public function downloadPdfHarian()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'admin') {
            return redirect()->to('/login');
        }

        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');

        // Detail transaksi dari tbl_booking di tanggal tersebut
        $transaksi = $this->db->table('tbl_booking')
            ->select('
            tbl_booking.id_booking,
            tbl_booking.id_cleaner,
            tbl_pelanggan.nama_pelanggan,
            tbl_pelanggan.no_hp,
            tbl_booking.jadwal_layanan,
            tbl_booking.status,
            tbl_booking.total,
            tbl_pembayaran.metode_bayar,
            tbl_pembayaran.jumlah_bayar,
            tbl_pembayaran.tanggal_bayar
        ')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
            ->join('tbl_pembayaran', 'tbl_pembayaran.id_booking = tbl_booking.id_booking', 'left')
            ->where('DATE(tbl_pembayaran.tanggal_bayar)', $tanggal)
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah')
            ->orderBy('tbl_pembayaran.tanggal_bayar', 'ASC')
            ->get()
            ->getResultArray();

        // Decode nama cleaner untuk tiap booking
        $cleanerModel = new ModelCleaner();
        foreach ($transaksi as &$row) {
            $ids = json_decode($row['id_cleaner'] ?? '[]', true);
            $names = [];
            if (is_array($ids)) {
                foreach ($ids as $cid) {
                    $c = $cleanerModel->find($cid);
                    if ($c) $names[] = $c['nama_cleaner'];
                }
            }
            $row['nama_cleaner'] = !empty($names) ? implode(', ', $names) : '-';
        }

        // Total
        $total = array_sum(array_column($transaksi, 'jumlah_bayar'));

        $data = [
            'tanggal'    => $tanggal,
            'transaksi'  => $transaksi,
            'total'      => $total,
            'jumlah'     => count($transaksi),
        ];

        return view('admin/pdf_harian', $data);
    }

    public function downloadPdfMingguan()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'admin') {
            return redirect()->to('/login');
        }

        // Ambil parameter minggu, default minggu ini
        $tglMulai  = $this->request->getGet('tgl_mulai') ?? date('Y-m-d', strtotime('monday this week'));
        $tglSelesai = $this->request->getGet('tgl_selesai') ?? date('Y-m-d', strtotime('sunday this week'));

        // Rekap per hari dalam range minggu tersebut
        $perHari = $this->db->table('tbl_pembayaran')
            ->select("
            DATE(tanggal_bayar) AS tanggal,
            DATE_FORMAT(tanggal_bayar, '%d/%m/%Y') AS tgl_format,
            CASE DAYOFWEEK(tanggal_bayar)
                WHEN 1 THEN 'Minggu'
                WHEN 2 THEN 'Senin'
                WHEN 3 THEN 'Selasa'
                WHEN 4 THEN 'Rabu'
                WHEN 5 THEN 'Kamis'
                WHEN 6 THEN 'Jumat'
                WHEN 7 THEN 'Sabtu'
            END AS hari,
            COUNT(*) AS jumlah_transaksi,
            SUM(jumlah_bayar) AS total_pendapatan
        ")
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah')
            ->where('tbl_pembayaran.tanggal_bayar >=', $tglMulai)
            ->where('tbl_pembayaran.tanggal_bayar <=', $tglSelesai . ' 23:59:59')
            ->groupBy('DATE(tbl_pembayaran.tanggal_bayar)')
            ->orderBy('tanggal', 'ASC')
            ->get()
            ->getResultArray();

        $data = [
            'tgl_mulai'  => $tglMulai,
            'tgl_selesai' => $tglSelesai,
            'per_hari'   => $perHari,
            'total'      => array_sum(array_column($perHari, 'total_pendapatan')),
            'jumlah'     => array_sum(array_column($perHari, 'jumlah_transaksi')),
        ];

        return view('admin/pdf_mingguan', $data);
    }

    // =========================================================
    // downloadPdfBulanan() — PDF total per hari dalam 1 bulan
    // =========================================================
    public function downloadPdfBulanan()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'admin') {
            return redirect()->to('/login');
        }

        $bulan = (int)($this->request->getGet('bulan') ?? date('m'));
        $tahun = (int)($this->request->getGet('tahun') ?? date('Y'));

        $tglMulai  = date("$tahun-" . str_pad($bulan, 2, '0', STR_PAD_LEFT) . "-01");
        $tglSelesai = date("$tahun-" . str_pad($bulan, 2, '0', STR_PAD_LEFT) . "-t");

        $perHari = $this->db->table('tbl_pembayaran')
            ->select("
            DATE(tanggal_bayar) AS tanggal,
            DATE_FORMAT(tanggal_bayar, '%d/%m/%Y') AS tgl_format,
            CASE DAYOFWEEK(tanggal_bayar)
                WHEN 1 THEN 'Minggu'
                WHEN 2 THEN 'Senin'
                WHEN 3 THEN 'Selasa'
                WHEN 4 THEN 'Rabu'
                WHEN 5 THEN 'Kamis'
                WHEN 6 THEN 'Jumat'
                WHEN 7 THEN 'Sabtu'
            END AS hari,
            COUNT(*) AS jumlah_transaksi,
            SUM(jumlah_bayar) AS total_pendapatan
        ")
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah')
            ->where('tbl_pembayaran.tanggal_bayar >=', $tglMulai)
            ->where('tbl_pembayaran.tanggal_bayar <=', $tglSelesai . ' 23:59:59')
            ->groupBy('DATE(tbl_pembayaran.tanggal_bayar)')
            ->orderBy('tanggal', 'ASC')
            ->get()
            ->getResultArray();

        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $data = [
            'bulan'       => $bulan,
            'tahun'       => $tahun,
            'nama_bulan'  => $namaBulan[$bulan] ?? '-',
            'per_hari'    => $perHari,
            'total'       => array_sum(array_column($perHari, 'total_pendapatan')),
            'jumlah'      => array_sum(array_column($perHari, 'jumlah_transaksi')),
        ];

        return view('admin/pdf_bulanan', $data);
    }

    // =========================================================
    // downloadPdfTahunan() — PDF total per bulan dalam 1 tahun
    // =========================================================
    public function downloadPdfTahunan()
    {
        if (!session()->get('logged_in') || session()->get('role') != 'admin') {
            return redirect()->to('/login');
        }

        $tahun = (int)($this->request->getGet('tahun') ?? date('Y'));

        $perBulan = $this->db->table('tbl_pembayaran')
            ->select("
            MONTH(tanggal_bayar) AS bulan_num,
            CASE MONTH(tanggal_bayar)
                WHEN 1  THEN 'Januari'
                WHEN 2  THEN 'Februari'
                WHEN 3  THEN 'Maret'
                WHEN 4  THEN 'April'
                WHEN 5  THEN 'Mei'
                WHEN 6  THEN 'Juni'
                WHEN 7  THEN 'Juli'
                WHEN 8  THEN 'Agustus'
                WHEN 9  THEN 'September'
                WHEN 10 THEN 'Oktober'
                WHEN 11 THEN 'November'
                WHEN 12 THEN 'Desember'
            END AS nama_bulan,
            COUNT(*) AS jumlah_transaksi,
            SUM(jumlah_bayar) AS total_pendapatan
        ")
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah')
            ->where('YEAR(tbl_pembayaran.tanggal_bayar)', $tahun)
            ->groupBy('MONTH(tbl_pembayaran.tanggal_bayar)')
            ->orderBy('bulan_num', 'ASC')
            ->get()
            ->getResultArray();

        $data = [
            'tahun'    => $tahun,
            'per_bulan' => $perBulan,
            'total'    => array_sum(array_column($perBulan, 'total_pendapatan')),
            'jumlah'   => array_sum(array_column($perBulan, 'jumlah_transaksi')),
            'daftar_tahun' => $this->_getDaftarTahun(),
        ];

        return view('admin/pdf_tahunan', $data);
    }
    // =========================================================
    // _collectFilter() - Ambil semua parameter GET
    // =========================================================
    private function _collectFilter(): array
    {
        $periode = $this->request->getGet('periode') ?? 'semua';
        $tahun = (int)($this->request->getGet('tahun') ?? date('Y'));
        $bulan = (int)($this->request->getGet('bulan') ?? 0);
        $status = $this->request->getGet('status') ?? 'semua';
        $metodeBayar = $this->request->getGet('metode_bayar') ?? 'semua';
        $idCleaner = (int)($this->request->getGet('id_cleaner') ?? 0);
        $idLayanan = (int)($this->request->getGet('id_layanan') ?? 0);
        $jenisLaporan = $this->request->getGet('jenis_laporan') ?? 'semua';

        $tglMulai = $this->request->getGet('tanggal_mulai') ?? null;
        $tglSelesai = $this->request->getGet('tanggal_selesai') ?? null;

        if (!$tglMulai || !$tglSelesai) {
            [$tglMulai, $tglSelesai] = $this->_periodeToRange($periode, $tahun, $bulan);
        }

        return compact(
            'periode',
            'tahun',
            'bulan',
            'tglMulai',
            'tglSelesai',
            'status',
            'metodeBayar',
            'idCleaner',
            'idLayanan',
            'jenisLaporan'
        );
    }

    // =========================================================
    // _periodeToRange() - Konversi periode ke range tanggal
    // =========================================================
    private function _periodeToRange(string $periode, int $tahun, int $bulan): array
    {
        switch ($periode) {
            case 'hari':
                $today = date('Y-m-d');
                return [$today, $today];
            case 'minggu':
                $start = date('Y-m-d', strtotime('monday this week'));
                $end = date('Y-m-d', strtotime('sunday this week'));
                return [$start, $end];
            case 'bulan':
                $m = $bulan > 0 ? $bulan : (int)date('m');
                $y = $tahun > 0 ? $tahun : (int)date('Y');
                $start = date("$y-" . str_pad($m, 2, '0', STR_PAD_LEFT) . '-01');
                $end = date("$y-" . str_pad($m, 2, '0', STR_PAD_LEFT) . '-t');
                return [$start, $end];
            case 'tahun':
                $y = $tahun > 0 ? $tahun : (int)date('Y');
                return ["$y-01-01", "$y-12-31"];
            case 'semua':
            default:
                return [null, null];
        }
    }

    // =========================================================
    // _buildDashboardData() - Data untuk dashboard laporan
    // =========================================================
    private function _buildDashboardData(array $f): array
    {
        $tglMulai = $f['tglMulai'] ?? null;
        $tglSelesai = $f['tglSelesai'] ?? null;
        $status = $f['status'] ?? 'semua';
        $metode = $f['metodeBayar'] ?? 'semua';
        $idCleaner = $f['idCleaner'] ?? 0;
        $idLayanan = $f['idLayanan'] ?? 0;

        // Models
        $pelangganModel = new ModelPelanggan();
        $layananModel = new ModelLayanan();
        $bookingModel = new ModelBooking();
        $pembayaranModel = new ModelPembayaran();
        $ratingModel = new ModelRating();
        $cleanerModel = new ModelCleaner();
        $detailBookingModel = new ModelDetailBooking();

        // KPI Cards
        $data['total_pelanggan'] = $pelangganModel->countAll();
        $data['total_layanan'] = $layananModel->countAll();
        $data['total_booking'] = $bookingModel->countAll();

        // Total pendapatan
        $queryPendapatan = $this->db->table('tbl_pembayaran')
            ->select('tbl_pembayaran.jumlah_bayar')
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah');

        if ($tglMulai) $queryPendapatan->where('tbl_pembayaran.tanggal_bayar >=', $tglMulai);
        if ($tglSelesai) $queryPendapatan->where('tbl_pembayaran.tanggal_bayar <=', $tglSelesai . ' 23:59:59');
        if ($metode !== 'semua') $queryPendapatan->where('tbl_pembayaran.metode_bayar', $metode);
        if ($idCleaner > 0) {
            $queryPendapatan->groupStart()
                ->where('tbl_booking.id_cleaner', '[' . $idCleaner . ']')
                ->orLike('tbl_booking.id_cleaner', '[' . $idCleaner . ',', 'after')
                ->orLike('tbl_booking.id_cleaner', ',' . $idCleaner . ']', 'before')
                ->orLike('tbl_booking.id_cleaner', ',' . $idCleaner . ',')
                ->groupEnd();
        }

        $rowsPendapatan = $queryPendapatan->get()->getResultArray();
        $total = 0;
        foreach ($rowsPendapatan as $row) {
            $total += (float)$row['jumlah_bayar'];
        }
        $data['total_pendapatan'] = $total;

        // Rating
        $ratingAvg = $ratingModel->selectAvg('nilai')->get()->getRow();
        $data['rata_rating'] = round($ratingAvg->nilai ?? 0, 1);
        $data['total_rating'] = $ratingModel->countAll();

        // Rating distribusi
        $data['rating_distribusi'] = $ratingModel
            ->select("nilai, COUNT(*) as jumlah")
            ->groupBy("nilai")
            ->orderBy("nilai", "DESC")
            ->findAll();

        // Pendapatan per bulan untuk chart
        $data['pendapatan_per_bulan'] = $this->db->table('tbl_pembayaran')
            ->select("DATE_FORMAT(tanggal_bayar, '%M') as bulan, SUM(jumlah_bayar) as total_pendapatan")
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->where('status_bayar', 'lunas')
            ->where('tbl_booking.status !=', 'batal')
            ->where('tbl_pembayaran.refund_status !=', 'sudah')
            ->groupBy("MONTH(tanggal_bayar)")
            ->orderBy("MONTH(tanggal_bayar)", "ASC")
            ->get()->getResultArray();

        // Daftar cleaner dengan statistik
        $cleanersRaw = $cleanerModel->orderBy('id_cleaner', 'ASC')->findAll();
        $data['daftar_cleaner'] = [];
        foreach ($cleanersRaw as $cleaner) {
            $id = $cleaner['id_cleaner'];

            $totalSelesai = $this->db->table('tbl_booking')
                ->where("JSON_CONTAINS(id_cleaner, '\"$id\"')")
                ->where('status', 'selesai')
                ->countAllResults();

            $totalBooking = $bookingModel
                ->where("JSON_CONTAINS(id_cleaner, '\"$id\"')")
                ->countAllResults();

            $totalRating = $this->db->table('tbl_rating')
                ->where('id_cleaner', $id)
                ->countAllResults();

            $rataRating = $this->db->table('tbl_rating')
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

        // Data booking
        $bookingQuery = $bookingModel
            ->select('tbl_booking.*, tbl_pelanggan.nama_pelanggan, tbl_booking.id_cleaner')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
            ->orderBy('tbl_booking.id_booking', 'ASC');

        if ($status !== 'semua') {
            $bookingQuery->where('tbl_booking.status', $status);
        }
        if ($tglMulai) {
            $bookingQuery->where('tbl_booking.tanggal_booking >=', $tglMulai);
        }
        if ($tglSelesai) {
            $bookingQuery->where('tbl_booking.tanggal_booking <=', $tglSelesai . ' 23:59:59');
        }
        if ($idCleaner > 0) {
            $bookingQuery->groupStart()
                ->where('tbl_booking.id_cleaner', '[' . $idCleaner . ']')
                ->orLike('tbl_booking.id_cleaner', '[' . $idCleaner . ',', 'after')
                ->orLike('tbl_booking.id_cleaner', ',' . $idCleaner . ']', 'before')
                ->orLike('tbl_booking.id_cleaner', ',' . $idCleaner . ',')
                ->groupEnd();
        }
        if ($idLayanan > 0) {
            $bookingQuery->whereIn('tbl_booking.id_booking', function ($subquery) use ($idLayanan) {
                $subquery->select('DISTINCT id_booking')
                    ->from('tbl_detail_booking')
                    ->where('id_layanan', $idLayanan);
            });
        }

        $data['booking'] = $bookingQuery->findAll();

        // Data pembayaran
        $bayarQuery = $pembayaranModel
            ->select('tbl_pembayaran.*, tbl_booking.id_booking, tbl_pelanggan.nama_pelanggan')
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah')
            ->orderBy('tbl_pembayaran.id_pembayaran', 'ASC');

        if ($tglMulai) {
            $bayarQuery->where('tbl_pembayaran.tanggal_bayar >=', $tglMulai);
        }
        if ($tglSelesai) {
            $bayarQuery->where('tbl_pembayaran.tanggal_bayar <=', $tglSelesai . ' 23:59:59');
        }
        if ($metode !== 'semua') {
            $bayarQuery->where('tbl_pembayaran.metode_bayar', $metode);
        }

        $data['bayar'] = $bayarQuery->findAll();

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
                } else {
                    $b['nama_cleaner'] = '-';
                }
            } else {
                $b['nama_cleaner'] = '-';
            }
        }

        $data['nama_layanan'] = $layananModel->orderBy('id_layanan', 'ASC')->findAll();

        // Tugas cleaner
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

        return $data;
    }

    // =========================================================
    // _getPendapatanPerHari() - Data pendapatan per hari
    // =========================================================
    private function _getPendapatanPerHari(array $filter): array
    {
        $tglMulai = $filter['tglMulai'] ?? null;
        $tglSelesai = $filter['tglSelesai'] ?? null;
        $metode = $filter['metodeBayar'] ?? 'semua';

        $query = $this->db->table('tbl_pembayaran')
            ->select("
    DATE(tanggal_bayar) AS tanggal,
    DATE_FORMAT(tanggal_bayar, '%d/%m/%Y') AS tgl_format,
    CASE DAYOFWEEK(tanggal_bayar)
        WHEN 1 THEN 'Minggu'
        WHEN 2 THEN 'Senin'
        WHEN 3 THEN 'Selasa'
        WHEN 4 THEN 'Rabu'
        WHEN 5 THEN 'Kamis'
        WHEN 6 THEN 'Jumat'
        WHEN 7 THEN 'Sabtu'
    END AS hari,
    COUNT(*) AS jumlah_transaksi,
    SUM(jumlah_bayar) AS total_pendapatan
")
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah');

        if ($tglMulai) $query->where('tbl_pembayaran.tanggal_bayar >=', $tglMulai);
        if ($tglSelesai) $query->where('tbl_pembayaran.tanggal_bayar <=', $tglSelesai . ' 23:59:59');
        if ($metode !== 'semua') $query->where('tbl_pembayaran.metode_bayar', $metode);

        return $query
            ->groupBy('DATE(tbl_pembayaran.tanggal_bayar)')
            ->orderBy('tanggal', 'DESC')
            ->limit(30)
            ->get()
            ->getResultArray();
    }

    // =========================================================
    // _getPendapatanPerMinggu() - Data pendapatan per minggu
    // =========================================================
    private function _getPendapatanPerMinggu(array $filter): array
    {
        $tglMulai = $filter['tglMulai'] ?? null;
        $tglSelesai = $filter['tglSelesai'] ?? null;
        $metode = $filter['metodeBayar'] ?? 'semua';

        $query = $this->db->table('tbl_pembayaran')
            ->select("
                YEAR(tanggal_bayar) AS tahun,
                WEEK(tanggal_bayar, 1) AS minggu_ke,
                CONCAT('Minggu ke-', WEEK(tanggal_bayar, 1)) AS label_minggu,
                DATE_FORMAT(DATE_ADD(tanggal_bayar, INTERVAL(1 - DAYOFWEEK(tanggal_bayar)) DAY), '%d/%m/%Y') AS awal_minggu,
                DATE_FORMAT(DATE_ADD(tanggal_bayar, INTERVAL(7 - DAYOFWEEK(tanggal_bayar)) DAY), '%d/%m/%Y') AS akhir_minggu,
                COUNT(*) AS jumlah_transaksi,
                SUM(jumlah_bayar) AS total_pendapatan
            ")
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah');

        if ($tglMulai) $query->where('tbl_pembayaran.tanggal_bayar >=', $tglMulai);
        if ($tglSelesai) $query->where('tbl_pembayaran.tanggal_bayar <=', $tglSelesai . ' 23:59:59');
        if ($metode !== 'semua') $query->where('tbl_pembayaran.metode_bayar', $metode);

        return $query
            ->groupBy('YEAR(tbl_pembayaran.tanggal_bayar), WEEK(tbl_pembayaran.tanggal_bayar, 1)')
            ->orderBy('tahun', 'DESC')
            ->orderBy('minggu_ke', 'DESC')
            ->limit(20)
            ->get()
            ->getResultArray();
    }

    // =========================================================
    // _getPendapatanPerBulan() - Data pendapatan per bulan
    // =========================================================
    private function _getPendapatanPerBulan(array $filter): array
    {
        $tglMulai = $filter['tglMulai'] ?? null;
        $tglSelesai = $filter['tglSelesai'] ?? null;
        $metode = $filter['metodeBayar'] ?? 'semua';

        $query = $this->db->table('tbl_pembayaran')
            ->select("
    YEAR(tanggal_bayar) AS tahun,
    MONTH(tanggal_bayar) AS bulan_num,
    CASE MONTH(tanggal_bayar)
        WHEN 1  THEN 'Januari'
        WHEN 2  THEN 'Februari'
        WHEN 3  THEN 'Maret'
        WHEN 4  THEN 'April'
        WHEN 5  THEN 'Mei'
        WHEN 6  THEN 'Juni'
        WHEN 7  THEN 'Juli'
        WHEN 8  THEN 'Agustus'
        WHEN 9  THEN 'September'
        WHEN 10 THEN 'Oktober'
        WHEN 11 THEN 'November'
        WHEN 12 THEN 'Desember'
    END AS bulan,
    CONCAT(
        CASE MONTH(tanggal_bayar)
            WHEN 1  THEN 'Jan'
            WHEN 2  THEN 'Feb'
            WHEN 3  THEN 'Mar'
            WHEN 4  THEN 'Apr'
            WHEN 5  THEN 'Mei'
            WHEN 6  THEN 'Jun'
            WHEN 7  THEN 'Jul'
            WHEN 8  THEN 'Ags'
            WHEN 9  THEN 'Sep'
            WHEN 10 THEN 'Okt'
            WHEN 11 THEN 'Nov'
            WHEN 12 THEN 'Des'
        END, ' ', YEAR(tanggal_bayar)
    ) AS bulan_singkat,
    COUNT(*) AS jumlah_transaksi,
    SUM(jumlah_bayar) AS total_pendapatan
")
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah');

        if ($tglMulai) $query->where('tbl_pembayaran.tanggal_bayar >=', $tglMulai);
        if ($tglSelesai) $query->where('tbl_pembayaran.tanggal_bayar <=', $tglSelesai . ' 23:59:59');
        if ($metode !== 'semua') $query->where('tbl_pembayaran.metode_bayar', $metode);

        return $query
            ->groupBy('YEAR(tbl_pembayaran.tanggal_bayar), MONTH(tbl_pembayaran.tanggal_bayar)')
            ->orderBy('tahun', 'DESC')
            ->orderBy('bulan_num', 'DESC')
            ->limit(24)
            ->get()
            ->getResultArray();
    }

    // =========================================================
    // _getPendapatanPerTahun() - Data pendapatan per tahun
    // =========================================================
    private function _getPendapatanPerTahun(array $filter): array
    {
        $metode = $filter['metodeBayar'] ?? 'semua';

        $query = $this->db->table('tbl_pembayaran')
            ->select("
                YEAR(tanggal_bayar) AS tahun,
                COUNT(*) AS jumlah_transaksi,
                SUM(jumlah_bayar) AS total_pendapatan
            ")
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah');

        if ($metode !== 'semua') $query->where('tbl_pembayaran.metode_bayar', $metode);

        return $query
            ->groupBy('YEAR(tbl_pembayaran.tanggal_bayar)')
            ->orderBy('tahun', 'DESC')
            ->get()
            ->getResultArray();
    }

    // =========================================================
    // _getChartData() - Data untuk chart
    // =========================================================
    private function _getChartData(string $periode, int $tahun, int $bulan, array $filter): array
    {
        $metode = $filter['metodeBayar'] ?? 'semua';
        $data = ['labels' => [], 'values' => []];

        if ($periode == 'hari') {
            for ($i = 29; $i >= 0; $i--) {
                $tanggal = date('Y-m-d', strtotime("-$i days"));
                $query = $this->db->table('tbl_pembayaran')
                    ->select('SUM(jumlah_bayar) as total')
                    ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
                    ->where('tbl_pembayaran.status_bayar', 'lunas')
                    ->where('tbl_pembayaran.refund_status !=', 'sudah')
                    ->where('DATE(tbl_pembayaran.tanggal_bayar)', $tanggal);

                if ($metode !== 'semua') $query->where('tbl_pembayaran.metode_bayar', $metode);

                $total = $query->get()->getRow()->total ?? 0;
                $data['labels'][] = date('d/m', strtotime($tanggal));
                $data['values'][] = (float)$total;
            }
        } elseif ($periode == 'minggu') {
            for ($i = 11; $i >= 0; $i--) {
                $tglMulai = date('Y-m-d', strtotime("monday -$i weeks"));
                $tglSelesai = date('Y-m-d', strtotime("sunday -$i weeks"));

                $query = $this->db->table('tbl_pembayaran')
                    ->select('SUM(jumlah_bayar) as total')
                    ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
                    ->where('tbl_pembayaran.status_bayar', 'lunas')
                    ->where('tbl_pembayaran.refund_status !=', 'sudah')
                    ->where('tbl_pembayaran.tanggal_bayar >=', $tglMulai)
                    ->where('tbl_pembayaran.tanggal_bayar <=', $tglSelesai . ' 23:59:59');

                if ($metode !== 'semua') $query->where('tbl_pembayaran.metode_bayar', $metode);

                $total = $query->get()->getRow()->total ?? 0;
                $data['labels'][] = "Minggu -" . ($i + 1);
                $data['values'][] = (float)$total;
            }
        } elseif ($periode == 'tahun') {
            for ($m = 1; $m <= 12; $m++) {
                $tglMulai = date("$tahun-" . str_pad($m, 2, '0', STR_PAD_LEFT) . "-01");
                $tglSelesai = date("$tahun-" . str_pad($m, 2, '0', STR_PAD_LEFT) . "-t");

                $query = $this->db->table('tbl_pembayaran')
                    ->select('SUM(jumlah_bayar) as total')
                    ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
                    ->where('tbl_pembayaran.status_bayar', 'lunas')
                    ->where('tbl_pembayaran.refund_status !=', 'sudah')
                    ->where('tbl_pembayaran.tanggal_bayar >=', $tglMulai)
                    ->where('tbl_pembayaran.tanggal_bayar <=', $tglSelesai . ' 23:59:59');

                if ($metode !== 'semua') $query->where('tbl_pembayaran.metode_bayar', $metode);

                $total = $query->get()->getRow()->total ?? 0;
                $data['labels'][] = date('M', mktime(0, 0, 0, $m, 1));
                $data['values'][] = (float)$total;
            }
        } else {
            for ($i = 11; $i >= 0; $i--) {
                $tgl = date('Y-m-01', strtotime("-$i months"));
                $tglMulai = date('Y-m-01', strtotime($tgl));
                $tglSelesai = date('Y-m-t', strtotime($tgl));

                $query = $this->db->table('tbl_pembayaran')
                    ->select('SUM(jumlah_bayar) as total')
                    ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
                    ->where('tbl_pembayaran.status_bayar', 'lunas')
                    ->where('tbl_pembayaran.refund_status !=', 'sudah')
                    ->where('tbl_pembayaran.tanggal_bayar >=', $tglMulai)
                    ->where('tbl_pembayaran.tanggal_bayar <=', $tglSelesai . ' 23:59:59');

                if ($metode !== 'semua') $query->where('tbl_pembayaran.metode_bayar', $metode);

                $total = $query->get()->getRow()->total ?? 0;
                $data['labels'][] = date('M Y', strtotime($tgl));
                $data['values'][] = (float)$total;
            }
            $data['labels'] = array_reverse($data['labels']);
            $data['values'] = array_reverse($data['values']);
        }

        return $data;
    }

    // =========================================================
    // _getTotalPendapatan() - Total pendapatan keseluruhan
    // =========================================================
    private function _getTotalPendapatan(array $filter): float
    {
        $tglMulai = $filter['tglMulai'] ?? null;
        $tglSelesai = $filter['tglSelesai'] ?? null;
        $metode = $filter['metodeBayar'] ?? 'semua';

        $query = $this->db->table('tbl_pembayaran')
            ->select('SUM(jumlah_bayar) as total')
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah');

        if ($tglMulai) $query->where('tbl_pembayaran.tanggal_bayar >=', $tglMulai);
        if ($tglSelesai) $query->where('tbl_pembayaran.tanggal_bayar <=', $tglSelesai . ' 23:59:59');
        if ($metode !== 'semua') $query->where('tbl_pembayaran.metode_bayar', $metode);

        $result = $query->get()->getRow();
        return (float)($result->total ?? 0);
    }

    // =========================================================
    // _getPendapatanHariIni() - Pendapatan hari ini
    // =========================================================
    private function _getPendapatanHariIni(array $filter): float
    {
        $metode = $filter['metodeBayar'] ?? 'semua';
        $today = date('Y-m-d');

        $query = $this->db->table('tbl_pembayaran')
            ->select('SUM(jumlah_bayar) as total')
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah')
            ->where('DATE(tbl_pembayaran.tanggal_bayar)', $today);

        if ($metode !== 'semua') $query->where('tbl_pembayaran.metode_bayar', $metode);

        $result = $query->get()->getRow();
        return (float)($result->total ?? 0);
    }

    // =========================================================
    // _getPendapatanMingguIni() - Pendapatan minggu ini
    // =========================================================
    private function _getPendapatanMingguIni(array $filter): float
    {
        $metode = $filter['metodeBayar'] ?? 'semua';
        $tglMulai = date('Y-m-d', strtotime('monday this week'));
        $tglSelesai = date('Y-m-d', strtotime('sunday this week'));

        $query = $this->db->table('tbl_pembayaran')
            ->select('SUM(jumlah_bayar) as total')
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah')
            ->where('tbl_pembayaran.tanggal_bayar >=', $tglMulai)
            ->where('tbl_pembayaran.tanggal_bayar <=', $tglSelesai . ' 23:59:59');

        if ($metode !== 'semua') $query->where('tbl_pembayaran.metode_bayar', $metode);

        $result = $query->get()->getRow();
        return (float)($result->total ?? 0);
    }

    // =========================================================
    // _getPendapatanBulanIni() - Pendapatan bulan ini
    // =========================================================
    private function _getPendapatanBulanIni(array $filter): float
    {
        $metode = $filter['metodeBayar'] ?? 'semua';
        $tglMulai = date('Y-m-01');
        $tglSelesai = date('Y-m-t');

        $query = $this->db->table('tbl_pembayaran')
            ->select('SUM(jumlah_bayar) as total')
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah')
            ->where('tbl_pembayaran.tanggal_bayar >=', $tglMulai)
            ->where('tbl_pembayaran.tanggal_bayar <=', $tglSelesai . ' 23:59:59');

        if ($metode !== 'semua') $query->where('tbl_pembayaran.metode_bayar', $metode);

        $result = $query->get()->getRow();
        return (float)($result->total ?? 0);
    }

    // =========================================================
    // _getPendapatanTahunIni() - Pendapatan tahun ini
    // =========================================================
    private function _getPendapatanTahunIni(array $filter): float
    {
        $metode = $filter['metodeBayar'] ?? 'semua';
        $tahun = date('Y');
        $tglMulai = "$tahun-01-01";
        $tglSelesai = "$tahun-12-31";

        $query = $this->db->table('tbl_pembayaran')
            ->select('SUM(jumlah_bayar) as total')
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah')
            ->where('tbl_pembayaran.tanggal_bayar >=', $tglMulai)
            ->where('tbl_pembayaran.tanggal_bayar <=', $tglSelesai . ' 23:59:59');

        if ($metode !== 'semua') $query->where('tbl_pembayaran.metode_bayar', $metode);

        $result = $query->get()->getRow();
        return (float)($result->total ?? 0);
    }

    // =========================================================
    // _getDaftarTahun() - Daftar tahun dari data pembayaran
    // =========================================================
    private function _getDaftarTahun(): array
    {
        $query = $this->db->table('tbl_pembayaran')
            ->select('YEAR(tanggal_bayar) as tahun')
            ->groupBy('YEAR(tanggal_bayar)')
            ->orderBy('tahun', 'DESC')
            ->get();

        $tahunList = [];
        foreach ($query->getResultArray() as $row) {
            $tahunList[] = $row['tahun'];
        }

        if (empty($tahunList)) {
            $tahunList = [date('Y')];
        }

        return $tahunList;
    }
}
