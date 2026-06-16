<?php

namespace App\Controllers;

use App\Models\ModelRating;
use App\Models\ModelCleaner;
use App\Models\ModelPelanggan;

class ControllerRating extends BaseController
{
    public function index()
    {
        $modelRating = new ModelRating();
        $modelPelanggan = new ModelPelanggan();
        $modelCleaner = new ModelCleaner();

        // Ambil data rating beserta relasi pelanggan dan cleaner
        $data = [
            'rating' => $modelRating
                ->select('tbl_rating.*, tbl_pelanggan.nama_pelanggan, tbl_cleaner.nama_cleaner')
                ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_rating.id_pelanggan', 'left')
                ->join('tbl_cleaner', 'tbl_cleaner.id_cleaner = tbl_rating.id_cleaner', 'left')
                ->orderBy('tbl_rating.id_rating', 'ASC')
                ->findAll(),
            'pelanggan' => $modelPelanggan->findAll(),
            'cleaner' => $modelCleaner->findAll()
        ];

        return view('admin/dt_rating', $data);
    }

    public function simpandata()
    {
        $modelRating = new ModelRating();

        // Validasi input
        $rules = [
            'id_pelanggan' => 'required',
            'id_cleaner' => 'required',
            'nilai' => 'required|numeric|greater_than_equal_to[1]|less_than_equal_to[5]',
            'komentar' => 'required|min_length[5]', // Hapus alpha_space biar bisa pakai spasi
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', 'Validasi gagal! Periksa kembali input Anda.');
            session()->setFlashdata('open_modal', 'tambah');
            return redirect()->to(base_url('rating'))->withInput();
        }

        $id_pelanggan = $this->request->getVar('id_pelanggan');
        $id_cleaner = $this->request->getVar('id_cleaner');

        $existingRating = $modelRating
            ->where('id_pelanggan', $id_pelanggan)
            ->where('id_cleaner', $id_cleaner)
            ->first();

        if ($existingRating) {
            session()->setFlashdata('error', 'Pelanggan ini sudah pernah memberi rating untuk cleaner yang sama!');
            session()->setFlashdata('open_modal', 'tambah');
            return redirect()->to(base_url('rating'))->withInput();
        }

        $data = [
            'id_pelanggan' => $id_pelanggan,
            'id_cleaner' => $id_cleaner,
            'nilai' => $this->request->getVar('nilai'),
            'komentar' => $this->request->getVar('komentar')
        ];

        if ($modelRating->insert($data)) {
            session()->setFlashdata('pesan', 'Rating berhasil disimpan! Terima kasih atas feedback Anda.');
        } else {
            session()->setFlashdata('error', 'Gagal menyimpan rating. Silakan coba lagi.');
        }

        return redirect()->to(base_url('rating'));
    }

    public function updatedata()
    {
        $modelRating = new ModelRating();

        $id = $this->request->getVar('id_rating');

        $rating = $modelRating->find($id);
        if (!$rating) {
            session()->setFlashdata('error', 'Data rating tidak ditemukan!');
            return redirect()->to(base_url('rating'));
        }

        $rules = [
            'id_pelanggan' => 'required',
            'id_cleaner' => 'required',
            'nilai' => 'required|numeric|greater_than_equal_to[1]|less_than_equal_to[5]',
            'komentar' => 'required|min_length[5]'
        ];

        $messages = [
            'nilai' => [
                'required' => 'Nilai rating harus diisi!',
                'numeric' => 'Nilai rating harus berupa angka!',
                'greater_than_equal_to' => 'Nilai rating minimal 1!',
                'less_than_equal_to' => 'Nilai rating maksimal 5!'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            session()->setFlashdata('error', 'Validasi gagal! Periksa kembali input Anda.');
            return redirect()->to(base_url('rating'));
        }

        $id_pelanggan = $this->request->getVar('id_pelanggan');
        $id_cleaner = $this->request->getVar('id_cleaner');

        $existingRating = $modelRating
            ->where('id_pelanggan', $id_pelanggan)
            ->where('id_cleaner', $id_cleaner)
            ->where('id_rating !=', $id)
            ->first();

        if ($existingRating) {
            session()->setFlashdata('error', 'Pelanggan ini sudah pernah memberi rating untuk cleaner yang sama!');
            return redirect()->to(base_url('rating'));
        }

        $data = [
            'id_pelanggan' => $id_pelanggan,
            'id_cleaner' => $id_cleaner,
            'nilai' => $this->request->getVar('nilai'),
            'komentar' => $this->request->getVar('komentar')
        ];

        if ($modelRating->update($id, $data)) {
            session()->setFlashdata('pesan', 'Data rating berhasil diperbarui!');
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui rating!');
        }

        return redirect()->to(base_url('rating'));
    }

    public function hapusdata()
    {
        $modelRating = new ModelRating();
        $id = $this->request->getVar('id_rating');

        $rating = $modelRating->find($id);
        if (!$rating) {
            session()->setFlashdata('error', 'Data rating tidak ditemukan!');
            return redirect()->to(base_url('rating'));
        }

        if ($modelRating->delete($id)) {
            session()->setFlashdata('pesan', 'Data rating berhasil dihapus!');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus rating!');
        }

        return redirect()->to(base_url('rating'));
    }

    public function getRatingByCleaner($id_cleaner)
    {
        $modelRating = new ModelRating();
        $ratings = $modelRating
            ->select('tbl_rating.*, tbl_pelanggan.nama_pelanggan')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_rating.id_pelanggan', 'left')
            ->where('id_cleaner', $id_cleaner)
            ->orderBy('id_rating', 'DESC')
            ->findAll();

        $rata_rata = $modelRating
            ->selectAvg('nilai')
            ->where('id_cleaner', $id_cleaner)
            ->get()
            ->getRow();

        return $this->response->setJSON([
            'success' => true,
            'data' => $ratings,
            'rata_rata' => round($rata_rata->nilai ?? 0, 1),
            'total' => count($ratings)
        ]);
    }

    public function getStatistik()
    {
        $modelRating = new ModelRating();

        $total = $modelRating->countAll();
        $rata_rata = $modelRating->selectAvg('nilai')->get()->getRow();
        $bintang5 = $modelRating->where('nilai', 5)->countAllResults();
        $dengan_komentar = $modelRating->where('komentar !=', null)->where('komentar !=', '')->countAllResults();

        $distribution = [];
        for ($i = 1; $i <= 5; $i++) {
            $distribution[$i] = $modelRating->where('nilai', $i)->countAllResults();
        }

        return $this->response->setJSON([
            'success' => true,
            'total' => $total,
            'rata_rata' => round($rata_rata->nilai ?? 0, 1),
            'bintang5' => $bintang5,
            'dengan_komentar' => $dengan_komentar,
            'distribusi' => $distribution
        ]);
    }

    /**
     * Halaman review untuk pelanggan (customer side) - DIPERBAIKI
     * Menampilkan review yang sudah dibuat oleh pelanggan
     */
    public function customer()
    {
        $pelangganId = session()->get('id_pelanggan');

        if (!$pelangganId) {
            return redirect()->to(base_url('login'));
        }

        $modelRating = new ModelRating();

        // PERBAIKAN: Hapus JOIN ke tbl_booking dan hapus id_booking dari select
        $reviews = $modelRating
            ->select('tbl_rating.*, tbl_cleaner.nama_cleaner') // HAPUS tbl_booking.id_booking
            ->join('tbl_cleaner', 'tbl_cleaner.id_cleaner = tbl_rating.id_cleaner', 'left')
            ->where('tbl_rating.id_pelanggan', $pelangganId)
            ->orderBy('tbl_rating.id_rating', 'DESC')
            ->findAll();

        // Hitung statistik review pelanggan
        $stats = [
            'total_reviews' => count($reviews),
            'average_rating' => 0,
            'cleaner_count' => 0
        ];

        $totalRating = 0;
        $cleanerIds = [];

        foreach ($reviews as $r) {
            $totalRating += $r['nilai'];
            if (!in_array($r['id_cleaner'], $cleanerIds)) {
                $cleanerIds[] = $r['id_cleaner'];
            }
        }

        if ($stats['total_reviews'] > 0) {
            $stats['average_rating'] = round($totalRating / $stats['total_reviews'], 1);
            $stats['cleaner_count'] = count($cleanerIds);
        }

        $data = [
            'reviews' => $reviews,
            'stats' => $stats,
            'title' => 'Review Saya'
        ];

        return view('user/f_rating', $data);
    }

    /**
     * Menyimpan review dari pelanggan (untuk customer side) - DIPERBAIKI
     */
    public function saveCustomerReview()
    {
        $pelangganId = session()->get('id_pelanggan');

        if (!$pelangganId) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
            }
            return redirect()->to(base_url('login'));
        }

        $id_cleaner = $this->request->getPost('id_cleaner');
        $rating = (int)$this->request->getPost('rating');
        $komentar = trim($this->request->getPost('komentar'));

        // ========== TAMBAHKAN VALIDASI INI ==========
        if (empty($id_cleaner) || $id_cleaner <= 0) {
            $msg = 'ID Cleaner tidak valid!';
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => $msg]);
            }
            session()->setFlashdata('error', $msg);
            return redirect()->to(base_url('bookings'));
        }

        // CEK APAKAH CLEANER ADA DI DATABASE
        $cleanerModel = new ModelCleaner();
        $cleaner = $cleanerModel->find($id_cleaner);

        if (!$cleaner) {
            $msg = 'Cleaner tidak ditemukan di database!';
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => $msg]);
            }
            session()->setFlashdata('error', $msg);
            return redirect()->to(base_url('bookings'));
        }
        // ========== SAMPAI SINI ==========

        if ($rating < 1 || $rating > 5) {
            $msg = 'Rating harus antara 1-5!';
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => $msg]);
            }
            session()->setFlashdata('error', $msg);
            return redirect()->to(base_url('bookings'));
        }

        $modelRating = new ModelRating();
        $existing = $modelRating
            ->where('id_pelanggan', $pelangganId)
            ->where('id_cleaner', $id_cleaner)
            ->first();

        if ($existing) {
            $msg = 'Anda sudah pernah memberikan review untuk cleaner ini!';
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => $msg]);
            }
            session()->setFlashdata('error', $msg);
            return redirect()->to(base_url('bookings'));
        }

        $data = [
            'id_pelanggan' => $pelangganId,
            'id_cleaner' => $id_cleaner,
            'nilai' => $rating,
            'komentar' => $komentar
        ];

        if ($modelRating->insert($data)) {
            $msg = 'Terima kasih atas review Anda!';
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => $msg
                ]);
            }
            session()->setFlashdata('success', $msg);
        } else {
            $msg = 'Gagal menyimpan review. Silakan coba lagi!';
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => $msg]);
            }
            session()->setFlashdata('error', $msg);
        }

        return redirect()->to(base_url('bookings'));
    }

    /**
     * Update review customer - TAMBAHKAN METHOD INI
     */
    public function updateCustomerReview()
    {
        $pelangganId = session()->get('id_pelanggan');

        if (!$pelangganId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
        }

        $id_rating = $this->request->getPost('id_rating');
        $rating = (int)$this->request->getPost('rating');
        $komentar = trim($this->request->getPost('komentar'));

        if ($rating < 1 || $rating > 5) {
            return $this->response->setJSON(['success' => false, 'message' => 'Rating harus antara 1-5!']);
        }

        $modelRating = new ModelRating();

        // Cek review milik pelanggan ini
        $review = $modelRating
            ->where('id_rating', $id_rating)
            ->where('id_pelanggan', $pelangganId)
            ->first();

        if (!$review) {
            return $this->response->setJSON(['success' => false, 'message' => 'Review tidak ditemukan!']);
        }

        $data = [
            'nilai' => $rating,
            'komentar' => $komentar
        ];

        if ($modelRating->update($id_rating, $data)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Review berhasil diperbarui!']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui review!']);
        }
    }

    /**
     * Menghapus review pelanggan (customer side)
     */
    public function deleteCustomerReview($id_rating)
    {
        $pelangganId = session()->get('id_pelanggan');

        if (!$pelangganId) {
            return redirect()->to(base_url('login'));
        }

        $modelRating = new ModelRating();

        $review = $modelRating
            ->where('id_rating', $id_rating)
            ->where('id_pelanggan', $pelangganId)
            ->first();

        if (!$review) {
            session()->setFlashdata('error', 'Review tidak ditemukan!');
            return redirect()->to(base_url('ratings'));
        }

        if ($modelRating->delete($id_rating)) {
            session()->setFlashdata('success', 'Review berhasil dihapus!');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus review!');
        }

        return redirect()->to(base_url('ratings'));
    }
}
