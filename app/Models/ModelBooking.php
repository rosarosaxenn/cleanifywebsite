<?php
// app/Models/ModelBooking.php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\ModelCleaner;

class ModelBooking extends Model
{
    protected $table = 'tbl_booking';
    protected $primaryKey = 'id_booking';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_pelanggan',
        'id_cleaner',
        'tanggal_booking',
        'jadwal_layanan',
        'status',
        'total',
        'poin_didapat',
        'jenis_diskon',
        'diskon_persen'
    ];

    public function getBookingWithDetail($id_booking = null)
    {
        $builder = $this->select('tbl_booking.*, tbl_pelanggan.nama_pelanggan, tbl_cleaner.nama_cleaner, tbl_pelanggan.alamat')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
            ->join('tbl_cleaner', 'tbl_cleaner.id_cleaner = tbl_booking.id_cleaner', 'left');

        if ($id_booking) {
            $booking = $builder->where('tbl_booking.id_booking', $id_booking)->first();
            if ($booking) {
                $detailModel = new ModelDetailBooking();
                $booking['detail'] = $detailModel->getDetailByBooking($id_booking);
            }
            return $booking;
        }

        $bookings = $builder->findAll();
        $detailModel = new ModelDetailBooking();
        foreach ($bookings as &$booking) {
            $booking['detail'] = $detailModel->getDetailByBooking($booking['id_booking']);
        }

        return $bookings;
    }

    public function updateTotalFromDetail($id_booking)
    {
        $detailModel = new ModelDetailBooking();
        $total = $detailModel->hitungSubtotal($id_booking);
        return $this->update($id_booking, ['total' => $total]);
    }

    public function simpanBookingLengkap($dataBooking, $detailItems)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        if (!$this->insert($dataBooking)) {
            $db->transRollback();
            return false;
        }

        $id_booking = $this->insertID();

        $detailModel = new ModelDetailBooking();
        if (!empty($detailItems)) {
            if (!$detailModel->simpanBatch($id_booking, $detailItems)) {
                $db->transRollback();
                return false;
            }
        }

        $this->updateTotalFromDetail($id_booking);

        $db->transComplete();
        return $db->transStatus();
    }

    public function updateBookingLengkap($id_booking, $dataBooking, $detailItems, $pertahankanDiskon = false, $totalDiskonLama = 0)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $this->update($id_booking, $dataBooking);

        $detailModel = new ModelDetailBooking();
        $detailModel->hapusDetailByBooking($id_booking);

        if (!empty($detailItems)) {
            $detailModel->simpanBatch($id_booking, $detailItems);
        }

        // CEK: Apakah perlu mempertahankan diskon?
        if ($pertahankanDiskon && $totalDiskonLama > 0) {
            // Pertahankan total lama (dengan diskon)
            $this->update($id_booking, ['total' => $totalDiskonLama]);
        } else {
            // Hitung ulang total dari detail (harga asli)
            $this->updateTotalFromDetail($id_booking);
        }

        $db->transComplete();
        return $db->transStatus();
    }

    public function getTotalPendapatanSelesai()
    {
        return $this->where('status', 'selesai')
            ->selectSum('total')
            ->first()['total'] ?? 0;
    }

    public function getStatistik()
    {
        return [
            'total_pendapatan' => $this->getTotalPendapatanSelesai(),
            'count_selesai'    => $this->where('status', 'selesai')->countAllResults(),
            'count_diproses'   => $this->where('status', 'diproses')->countAllResults(),
            'count_batal'      => $this->where('status', 'batal')->countAllResults(),
            'count_booking'    => $this->countAll()
        ];
    }

    //  PERBAIKAN: Method ini dihapus atau diubah karena tidak lagi menggunakan id_layanan di tbl_booking
    //  Cara lama (SALAH) - jangan digunakan lagi:
    // public function getAllBookingWithDetails()
    // {
    //     return $this->select('tbl_booking.*, 
    //                           tbl_cleaner.nama_cleaner, 
    //                           tbl_layanan.nama_layanan, 
    //                           tbl_pelanggan.nama_pelanggan')
    //                 ->join('tbl_cleaner', 'tbl_cleaner.id_cleaner = tbl_booking.id_cleaner', 'left')
    //                 ->join('tbl_layanan', 'tbl_layanan.id_layanan = tbl_booking.id_layanan')  // <- INI ERROR!
    //                 ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
    //                 ->orderBy('tanggal_booking', 'DESC')
    //                 ->findAll();
    // }

    // Cara BARU (BENAR) - Mengambil data booking dengan detail layanan dari tbl_detail_booking
    public function getAllBookingWithDetails()
    {
        // Ambil semua booking
        $bookings = $this->select('tbl_booking.*, 
                                   tbl_cleaner.nama_cleaner, 
                                   tbl_pelanggan.nama_pelanggan, 
                                   tbl_pelanggan.alamat')
            ->join('tbl_cleaner', 'tbl_cleaner.id_cleaner = tbl_booking.id_cleaner', 'left')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
            ->orderBy('tanggal_booking', 'DESC')
            ->findAll();

        // Ambil detail layanan untuk setiap booking
        $detailModel = new ModelDetailBooking();
        foreach ($bookings as &$booking) {
            $details = $detailModel->getDetailByBooking($booking['id_booking']);
            $booking['detail'] = $details;

            // Format ringkas nama layanan untuk ditampilkan di tabel (opsional)
            $nama_layanan = [];
            foreach ($details as $d) {
                $nama_layanan[] = $d['nama_layanan'] . ' x' . $d['jumlah'];
            }
            $booking['daftar_layanan'] = implode(', ', $nama_layanan);
        }

        return $bookings;
    }

    // Helper untuk mendapatkan ringkasan layanan per booking (tanpa JOIN ke tbl_layanan di tabel utama)
    public function getRingkasanLayanan($id_booking)
    {
        $detailModel = new ModelDetailBooking();
        $details = $detailModel->getDetailByBooking($id_booking);

        $result = [];
        foreach ($details as $d) {
            $result[] = $d['nama_layanan'] . ' (' . $d['jumlah'] . ')';
        }

        return implode(', ', $result);
    }

    // Di ModelBooking.php, tambahkan method ini jika belum ada:

    public function getBookingsWithDetails($idPelanggan = null)
    {
        $builder = $this->db->table('tbl_booking');
        $builder->select('tbl_booking.*, tbl_layanan.nama_layanan, tbl_layanan.harga as harga_layanan');
        $builder->join('tbl_layanan', 'tbl_layanan.id_layanan = tbl_booking.id_layanan');

        if ($idPelanggan) {
            $builder->where('tbl_booking.id_pelanggan', $idPelanggan);
        }

        $builder->orderBy('tbl_booking.tanggal_booking', 'DESC');

        return $builder->get()->getResultArray();
    }

    // Di ModelBooking.php
    public function getCustomerDashboardData($idPelanggan)
    {
        // Booking terbaru dengan detail lengkap
        $recentBookings = $this->db->table('tbl_booking')
            ->select('
            tbl_booking.*,
            tbl_layanan.nama_layanan,
            tbl_layanan.harga as harga_layanan,
            tbl_detail_booking.harga as total_harga
        ')
            ->join('tbl_detail_booking', 'tbl_detail_booking.id_booking = tbl_booking.id_booking')
            ->join('tbl_layanan', 'tbl_layanan.id_layanan = tbl_detail_booking.id_layanan')
            ->where('tbl_booking.id_pelanggan', $idPelanggan)
            ->orderBy('tbl_booking.tanggal_booking', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // Decode nama cleaner manual
        $cleanerModel = new ModelCleaner();
        foreach ($recentBookings as &$rb) {
            $cleanerIds = json_decode($rb['id_cleaner'] ?? '[]', true);
            $names = [];
            if (is_array($cleanerIds) && !empty($cleanerIds)) {
                foreach ($cleanerIds as $cid) {
                    $c = $cleanerModel->find($cid);
                    if ($c) $names[] = $c['nama_cleaner'];
                }
            }
            $rb['nama_cleaner'] = !empty($names) ? implode(', ', $names) : null;
        }

        return $recentBookings;
    }

    // Method untuk booking per bulan
    public function getMonthlyBookings($idPelanggan)
    {
        return $this->db->table('tbl_booking')
            ->select("DATE_FORMAT(tanggal_booking, '%M') as bulan, COUNT(*) as jumlah")
            ->where('id_pelanggan', $idPelanggan)
            ->groupBy("MONTH(tanggal_booking)")
            ->orderBy("MONTH(tanggal_booking)", "ASC")
            ->get()
            ->getResultArray();
    }

    /**
     * Cek apakah ada cleaner yang sudah punya booking aktif
     * pada tanggal yang sama dengan $jadwalLayanan.
     *
     * @param  array    $cleanerIds     Array id_cleaner yang akan di-assign
     * @param  string   $jadwalLayanan  Format 'Y-m-d H:i:s' atau 'Y-m-d H:i'
     * @param  int|null $excludeBooking id_booking yang dikecualikan (untuk edit)
     * @return array    Nama cleaner yang bentrok, kosong jika aman
     */
    public function cekDoubleBookingCleaner(array $cleanerIds, string $jadwalLayanan, ?int $excludeBooking = null): array
    {
        if (empty($cleanerIds)) return [];

        $jadwalDt   = new \DateTime($jadwalLayanan);
        $batasAwal  = (clone $jadwalDt)->modify('-2 hours')->format('Y-m-d H:i:s');
        $batasTutup = (clone $jadwalDt)->modify('+2 hours')->format('Y-m-d H:i:s');

        $builder = $this->db->table('tbl_booking')
            ->select('id_booking, id_cleaner')
            ->where('jadwal_layanan >=', $batasAwal)
            ->where('jadwal_layanan <=', $batasTutup)
            ->whereIn('status', ['menunggu', 'diproses']);

        if ($excludeBooking) {
            $builder->where('id_booking !=', $excludeBooking);
        }

        $existingBookings = $builder->get()->getResultArray();

        $sudahTerpakai = [];
        foreach ($existingBookings as $b) {
            $ids = json_decode($b['id_cleaner'] ?? '[]', true);
            if (is_array($ids)) {
                foreach ($ids as $cid) {
                    $sudahTerpakai[] = (int)$cid;
                }
            } elseif (!empty($b['id_cleaner'])) {
                $sudahTerpakai[] = (int)$b['id_cleaner'];
            }
        }

        $bentrok = array_intersect(array_map('intval', $cleanerIds), $sudahTerpakai);
        if (empty($bentrok)) return [];

        $cleanerModel = new ModelCleaner();
        $namaBentrok  = [];
        foreach ($bentrok as $cid) {
            $c = $cleanerModel->find($cid);
            if ($c) $namaBentrok[] = $c['nama_cleaner'];
        }

        return $namaBentrok;
    }

    public function getTugasHariIni($cleanerId)
    {
        $today = date('Y-m-d');

        $bookings = $this->db->table('tbl_booking')
            ->select('
            tbl_booking.*,
            tbl_pelanggan.nama_pelanggan,
            tbl_pelanggan.alamat,
            tbl_detail_booking.harga as total_harga,
            tbl_layanan.nama_layanan,
            tbl_layanan.durasi_jam
        ')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
            ->join('tbl_detail_booking', 'tbl_detail_booking.id_booking = tbl_booking.id_booking', 'left')
            ->join('tbl_layanan', 'tbl_layanan.id_layanan = tbl_detail_booking.id_layanan', 'left')
            ->where('DATE(tbl_booking.jadwal_layanan)', $today)
            ->where("JSON_CONTAINS(tbl_booking.id_cleaner, '\"$cleanerId\"')")
            ->whereNotIn('tbl_booking.status', ['batal', 'dibatalkan'])
            ->orderBy('tbl_booking.jadwal_layanan', 'ASC')
            ->get()
            ->getResultArray();

        return $bookings;
    }

    public function getJadwalMingguIni($cleanerId)
    {
        $startOfWeek = date('Y-m-d', strtotime('monday this week'));
        $endOfWeek   = date('Y-m-d', strtotime('sunday this week'));

        $rows = $this->db->table('tbl_booking')
            ->select('DATE(jadwal_layanan) as tanggal, COUNT(*) as jumlah')
            ->where('DATE(jadwal_layanan) >=', $startOfWeek)
            ->where('DATE(jadwal_layanan) <=', $endOfWeek)
            ->where("JSON_CONTAINS(id_cleaner, '\"$cleanerId\"') OR JSON_CONTAINS(id_cleaner, '$cleanerId')")
            ->whereNotIn('status', ['batal', 'dibatalkan'])
            ->groupBy('DATE(jadwal_layanan)')
            ->orderBy('DATE(jadwal_layanan)', 'ASC')
            ->get()
            ->getResultArray();

        return $rows;
    }

    public function getRiwayatCleaner($cleanerId, $limit = 10)
    {
        return $this->db->table('tbl_booking')
            ->select('
            tbl_booking.*,
            tbl_pelanggan.nama_pelanggan,
            tbl_booking.total as total_harga,
            tbl_layanan.nama_layanan,
            tbl_layanan.durasi_jam,
            tbl_rating.nilai,
            tbl_rating.komentar
        ')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
            ->join('tbl_detail_booking', 'tbl_detail_booking.id_booking = tbl_booking.id_booking', 'left')
            ->join('tbl_layanan', 'tbl_layanan.id_layanan = tbl_detail_booking.id_layanan', 'left')
            ->join(
                'tbl_rating',
                'tbl_rating.id_pelanggan = tbl_booking.id_pelanggan
             AND tbl_rating.id_cleaner = ' . (int)$cleanerId,
                'left'
            )
            ->where("JSON_CONTAINS(tbl_booking.id_cleaner, '\"$cleanerId\"')")
            ->whereIn('tbl_booking.status', ['selesai', 'batal', 'dibatalkan'])
            ->groupBy('tbl_booking.id_booking')
            ->orderBy('tbl_booking.jadwal_layanan', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getPerformaBulanan($cleanerId)
    {
        return $this->db->table('tbl_booking')
            ->select("
            DATE_FORMAT(jadwal_layanan, '%b') as bulan,
            MONTH(jadwal_layanan) as bulan_num,
            SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as selesai,
            SUM(CASE WHEN status IN ('batal', 'dibatalkan') THEN 1 ELSE 0 END) as batal
        ")
            ->where("JSON_CONTAINS(id_cleaner, '\"$cleanerId\"') OR JSON_CONTAINS(id_cleaner, '$cleanerId')")
            ->where('YEAR(jadwal_layanan)', date('Y'))
            ->groupBy('MONTH(jadwal_layanan)')
            ->orderBy('MONTH(jadwal_layanan)', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getTotalBulanIni($cleanerId)
    {
        return $this->db->table('tbl_booking')
            ->where("JSON_CONTAINS(id_cleaner, '\"$cleanerId\"') OR JSON_CONTAINS(id_cleaner, '$cleanerId')")
            ->where('MONTH(jadwal_layanan)', date('m'))
            ->where('YEAR(jadwal_layanan)', date('Y'))
            ->whereNotIn('status', ['batal', 'dibatalkan'])
            ->countAllResults();
    }

    public function getSemuaTugasCleaner($cleanerId)
    {
        return $this->db->table('tbl_booking')
            ->select('
            tbl_booking.*,
            tbl_pelanggan.nama_pelanggan,
            tbl_pelanggan.alamat,
            tbl_booking.total as total_harga,
            tbl_layanan.nama_layanan,
            tbl_layanan.durasi_jam, tbl_pembayaran.metode_bayar, tbl_pembayaran.status_bayar
        ')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
            ->join('tbl_detail_booking', 'tbl_detail_booking.id_booking = tbl_booking.id_booking', 'left')
            ->join('tbl_layanan', 'tbl_layanan.id_layanan = tbl_detail_booking.id_layanan', 'left')
            ->join('tbl_pembayaran', 'tbl_pembayaran.id_booking = tbl_booking.id_booking', 'left')
            ->where("JSON_CONTAINS(tbl_booking.id_cleaner, '\"$cleanerId\"')
                 OR JSON_CONTAINS(tbl_booking.id_cleaner, '$cleanerId')")
            ->orderBy('tbl_booking.jadwal_layanan', 'DESC')
            ->get()->getResultArray();
    }

    public function countTugasCleaner($cleanerId)
    {
        return $this->db->table('tbl_booking')
            ->where("JSON_CONTAINS(id_cleaner, '\"$cleanerId\"') OR JSON_CONTAINS(id_cleaner, '$cleanerId')")
            ->countAllResults();
    }

    /**
     * Hitung tugas cleaner yang sudah selesai
     */
    public function countTugasSelesaiCleaner($cleanerId)
    {
        return $this->db->table('tbl_booking')
            ->where("JSON_CONTAINS(id_cleaner, '\"$cleanerId\"') OR JSON_CONTAINS(id_cleaner, '$cleanerId')")
            ->where('status', 'selesai')
            ->countAllResults();
    }
}
