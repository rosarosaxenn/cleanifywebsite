<?php

namespace App\Controllers;

use App\Models\ModelBooking;
use App\Models\ModelCleaner;
use App\Models\ModelLayanan;
use App\Models\ModelPelanggan;
use App\Models\ModelDetailBooking;
use App\Models\ModelPembayaran;

class ControllerTugasCleaner extends BaseController
{
    protected $modelBooking;
    protected $modelCleaner;
    protected $modelLayanan;
    protected $modelPelanggan;
    protected $modelDetailBooking;

    public function __construct()
    {
        $this->modelBooking = new ModelBooking();
        $this->modelCleaner = new ModelCleaner();
        $this->modelLayanan = new ModelLayanan();
        $this->modelPelanggan = new ModelPelanggan();
        $this->modelDetailBooking = new ModelDetailBooking();
    }

    // Route: tugas-cleaner (GET)
    public function index()
    {
        // Ambil booking dengan status menunggu, diproses, selesai SAJA
        $tugas = $this->modelBooking
            ->select('tbl_booking.*, tbl_pelanggan.nama_pelanggan, tbl_pelanggan.alamat')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
            ->whereIn('tbl_booking.status', ['diproses', 'selesai'])  
            ->orderBy('tbl_booking.id_booking', 'ASC')
            ->findAll();

        // Ambil booking yang siap ditugaskan (status menunggu)
        $booking_siap = $this->modelBooking
            ->select('tbl_booking.*, tbl_pelanggan.nama_pelanggan')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
            ->where('tbl_booking.status', 'menunggu')
            ->findAll();

        // Decode nama cleaner untuk $tugas
        foreach ($tugas as &$t) {
            $ids = json_decode($t['id_cleaner'] ?? '[]', true);
            $names = [];
            if (is_array($ids)) {
                foreach ($ids as $cid) {
                    $c = $this->modelCleaner->find($cid);
                    if ($c) $names[] = $c['nama_cleaner'];
                }
            }
            $t['nama_cleaner'] = !empty($names) ? implode(', ', $names) : '-';

            $details = $this->modelDetailBooking->getDetailByBooking($t['id_booking']);
            $t['detail_layanan'] = array_map(fn($d) => [
                'nama_layanan' => $d['nama_layanan'],
                'jumlah'       => $d['jumlah'],
                'harga'        => $d['harga']
            ], $details);
        }
        unset($t);

        // Proses detail layanan untuk booking_siap (perbaiki format)
        // Decode nama cleaner untuk $booking_siap
        foreach ($booking_siap as &$b) {
            $ids = json_decode($b['id_cleaner'] ?? '[]', true);
            $names = [];
            if (is_array($ids)) {
                foreach ($ids as $cid) {
                    $c = $this->modelCleaner->find($cid);
                    if ($c) $names[] = $c['nama_cleaner'];
                }
            }
            $b['nama_cleaner'] = !empty($names) ? implode(', ', $names) : '-';

            $details = $this->modelDetailBooking->getDetailByBooking($b['id_booking']);
            $b['detail_layanan'] = array_map(fn($d) => [
                'nama_layanan' => $d['nama_layanan'],
                'jumlah'       => $d['jumlah'],
                'harga'        => $d['harga']
            ], $details);
        }
        unset($b);

        // Hitung statistik
        $stat_menunggu = count($booking_siap);
        $stat_diproses = 0;
        $stat_selesai = 0;
        foreach ($tugas as $t) {
            if ($t['status'] === 'diproses') $stat_diproses++;
            elseif ($t['status'] === 'selesai') $stat_selesai++;
        }
        $data = [
            'tugas' => $tugas,
            'booking_siap' => $booking_siap,
            'cleaner' => $this->modelCleaner->findAll(),
            'layanan' => $this->modelLayanan->findAll(),
            'pelanggan' => $this->modelPelanggan->findAll(),
            'stat_menunggu' => $stat_menunggu,
            'stat_diproses' => $stat_diproses,
            'stat_selesai' => $stat_selesai
        ];

        return view('admin/dt_tugascleaner', $data);
    }

    // Route: gettugascleaner/(:any) (GET) - API untuk detail tugas
    // app/Controllers/ControllerTugasCleaner.php (update method getTugas)

    public function getTugas($id_booking)
    {
        $bookingModel = new ModelBooking();
        $detailModel = new ModelDetailBooking();
        $pembayaranModel = new ModelPembayaran();
        $cleanerModel = new ModelCleaner();

        // Ambil data booking
        $booking = $bookingModel
            ->select('tbl_booking.*, tbl_pelanggan.nama_pelanggan, tbl_pelanggan.alamat')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan', 'tbl_pelanggan.alamat')
            ->where('tbl_booking.id_booking', $id_booking)
            ->first();

        if (!$booking) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak ditemukan']);
        }


        // Decode nama cleaner manual dari JSON array
        $cleanerIds = json_decode($booking['id_cleaner'] ?? '[]', true);
        $names = [];
        if (is_array($cleanerIds) && !empty($cleanerIds)) {
            foreach ($cleanerIds as $cid) {
                $c = $cleanerModel->find($cid);
                if ($c) $names[] = $c['nama_cleaner'];
            }
        }
        $namaCleaner = !empty($names) ? implode(', ', $names) : '-';

        // Ambil detail layanan
        $details = $detailModel
            ->select('tbl_detail_booking.*, tbl_layanan.nama_layanan')
            ->join('tbl_layanan', 'tbl_layanan.id_layanan = tbl_detail_booking.id_layanan')
            ->where('tbl_detail_booking.id_booking', $id_booking)
            ->findAll();

        // Hitung total asli dari detail
        $totalAsli = 0;
        foreach ($details as $d) {
            $totalAsli += $d['harga'] * $d['jumlah'];
        }

        // Hitung diskon
        $totalSetelahDiskon = $booking['total'];
        $adaDiskon = ($totalSetelahDiskon < $totalAsli);
        $rasioDiskon = ($totalAsli > 0) ? $totalSetelahDiskon / $totalAsli : 1;
        $persenDiskon = round((1 - $rasioDiskon) * 100);

        // Siapkan detail layanan dengan harga setelah diskon
        $detailLayanan = [];
        foreach ($details as $d) {
            $hargaAsli = $d['harga'];
            $hargaSetelahDiskon = $hargaAsli * $rasioDiskon;
            $subtotalAsli = $hargaAsli * $d['jumlah'];
            $subtotalSetelahDiskon = $subtotalAsli * $rasioDiskon;

            $detailLayanan[] = [
                'nama_layanan' => $d['nama_layanan'],
                'jumlah' => $d['jumlah'],
                'harga_asli' => $hargaAsli,
                'harga_setelah_diskon' => $hargaSetelahDiskon,
                'subtotal_asli' => $subtotalAsli,
                'subtotal_setelah_diskon' => $subtotalSetelahDiskon
            ];
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'id_booking' => $booking['id_booking'],
                'nama_pelanggan' => $booking['nama_pelanggan'],
                'nama_cleaner' => $namaCleaner,
                'tanggal_booking' => $booking['tanggal_booking'],
                'jadwal_layanan' => $booking['jadwal_layanan'],
                'status' => $booking['status'],
                'alamat' => $booking['alamat'] ?? '-',
                'total_asli' => $totalAsli,
                'total_setelah_diskon' => $totalSetelahDiskon,
                'ada_diskon' => $adaDiskon,
                'rasio_diskon' => $rasioDiskon,
                'persen_diskon' => $persenDiskon,
                'detail_layanan' => $detailLayanan
            ]
        ]);
    }

    // Route: simpantugascleaner (POST) - Konversi booking ke tugas
    public function simpandata()
    {
        $id_booking = $this->request->getPost('id_booking');

        if (!$id_booking) {
            session()->setFlashdata('error', 'ID booking tidak ditemukan');
            return redirect()->to(base_url('tugas-cleaner'));
        }

        $booking = $this->modelBooking->find($id_booking);
        if (!$booking) {
            session()->setFlashdata('error', 'Booking tidak ditemukan');
            return redirect()->to(base_url('tugas-cleaner'));
        }

        // Cek apakah status masih menunggu
        if ($booking['status'] != 'menunggu') {
            session()->setFlashdata('error', 'Booking ini sudah diproses atau selesai');
            return redirect()->to(base_url('tugas-cleaner'));
        }

        // Ubah status menjadi diproses (jadikan tugas)
        $data = ['status' => 'diproses'];

        if ($this->modelBooking->update($id_booking, $data)) {
            session()->setFlashdata('pesan', 'Booking #' . $id_booking . ' berhasil dijadikan tugas cleaner');
        } else {
            session()->setFlashdata('error', 'Gagal mengkonversi booking');
        }

        return redirect()->to(base_url('tugas-cleaner'));
    }

    // Route: edittugascleaner (POST) - Update status tugas
    public function updatedata()
    {
        $id_booking = $this->request->getPost('id_booking');
        $status = $this->request->getPost('status');

        if (!$id_booking) {
            session()->setFlashdata('error', 'ID booking tidak ditemukan');
            return redirect()->to(base_url('tugas-cleaner'));
        }

        $data = ['status' => $status];

        if ($this->modelBooking->update($id_booking, $data)) {
            session()->setFlashdata('pesan', 'Status tugas berhasil diperbarui!');
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui status!');
        }

        return redirect()->to(base_url('tugas-cleaner'));
    }

    // Route: hpstugascleaner (POST) - Hapus tugas (kembalikan ke menunggu)
    public function hapusdata()
    {
        $id_booking = $this->request->getPost('id_booking');

        if (!$id_booking) {
            session()->setFlashdata('error', 'ID booking tidak ditemukan');
            return redirect()->to(base_url('tugas-cleaner'));
        }

        // Reset status menjadi menunggu
        $data = ['status' => 'menunggu'];

        if ($this->modelBooking->update($id_booking, $data)) {
            session()->setFlashdata('pesan', 'Tugas berhasil dihapus!');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus tugas!');
        }

        return redirect()->to(base_url('tugas-cleaner'));
    }

    public function simpanMassal()
    {
        $ids = $this->request->getPost('id_booking');

        if (empty($ids) || !is_array($ids)) {
            return redirect()->to('tugas-cleaner')->with('error', 'Tidak ada booking yang dipilih');
        }

        $berhasil = 0;
        foreach ($ids as $id_booking) {
            $booking = $this->modelBooking->find($id_booking);
            if ($booking && $booking['status'] === 'menunggu') {
                $this->modelBooking->update($id_booking, ['status' => 'diproses']);
                $berhasil++;
            }
        }

        return redirect()->to('tugas-cleaner')
            ->with('pesan', "$berhasil tugas berhasil dikonversi");
    }
}
