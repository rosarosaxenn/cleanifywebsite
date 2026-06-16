<?php

namespace App\Controllers;

use App\Models\ModelBooking;
use App\Models\ModelRating;
use App\Models\ModelCleaner;

class ControllerCleaner extends BaseController
{
    // ─────────────────────────────────────────
    // ADMIN: Manajemen Data Cleaner
    // ─────────────────────────────────────────

    public function index()
    {
        $modelCleaner = new ModelCleaner();
        $data = [
            'cleaner' => $modelCleaner->findAll()
        ];
        return view('admin/dt_cleaner', $data);
    }

    public function simpandata()
    {
        $modelCleaner = new ModelCleaner();

        $rules = [
            'id_cleaner'   => 'required|is_unique[tbl_cleaner.id_cleaner]|max_length[5]',
            'nama_cleaner' => 'required|min_length[5]|max_length[150]',
            'username'     => 'required|min_length[5]|max_length[100]',
            'pw_cleaner'   => 'required|min_length[5]',
            'no_hp'        => 'required|numeric|min_length[10]|max_length[12]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(base_url('cleaner'))->withInput();
        }

        $password = $this->request->getPost('pw_cleaner');
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $data = [
            'id_cleaner'   => $this->request->getVar('id_cleaner'),
            'nama_cleaner' => $this->request->getVar('nama_cleaner'),
            'no_hp'        => $this->request->getVar('no_hp'),
            'username'     => $this->request->getVar('username'),
            'pw_cleaner'     => $hashedPassword,
        ];

        $modelCleaner->insert($data);
        session()->setFlashdata('pesan', '<div class="alert-success">Data Berhasil Disimpan!</div>');
        return redirect()->to(base_url('cleaner'));
    }

    public function updatedata()
    {
        $modelCleaner = new ModelCleaner();
        $id = $this->request->getVar('id_cleaner');

        if (!$this->validate(['nama_cleaner' => 'required'])) {
            session()->setFlashdata('error', 'Nama Cleaner wajib diisi!');
            return redirect()->to(base_url('cleaner'));
        }

        $password = $this->request->getPost('pw_cleaner');
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $modelCleaner->update($id, [
            'nama_cleaner' => $this->request->getVar('nama_cleaner'),
            'no_hp'        => $this->request->getVar('no_hp'),
            'username'     => $this->request->getVar('username'),
            'pw_cleaner'   => $hashedPassword
        ]);
        session()->setFlashdata('pesan', 'Data berhasil diperbarui!');
        return redirect()->to(base_url('cleaner'));
    }

    public function hapusdata()
    {
        $modelCleaner = new ModelCleaner();
        $modelCleaner->delete($this->request->getVar('id_cleaner'));
        session()->setFlashdata('pesan', 'Data berhasil dihapus!');
        return redirect()->to(base_url('cleaner'));
    }

    public function tugas()
    {
        if (!session()->get('id_cleaner')) return redirect()->to(base_url('login'));

        $cleanerId    = session()->get('id_cleaner');
        $bookingModel = new ModelBooking();
        $semuaTugas   = $bookingModel->getSemuaTugasCleaner($cleanerId);

        return view('cleaner/c_tugas', [
            'semuaTugas' => $semuaTugas,
            'title'      => 'Tugas Saya',
        ]);
    }

    public function mulai($id_booking)
    {
        if (!session()->get('id_cleaner')) return redirect()->to(base_url('login'));

        $bookingModel = new ModelBooking();
        $booking = $bookingModel->find($id_booking);

        if (!$booking || !in_array($booking['status'], ['menunggu', 'confirmed'])) {
            session()->setFlashdata('error', 'Tugas tidak valid untuk dimulai.');
            return redirect()->to(base_url('cleaner/tugas'));
        }

        $bookingModel->update($id_booking, ['status' => 'diproses']);
        session()->setFlashdata('success', 'Tugas dimulai! Status berubah menjadi Diproses.');
        return redirect()->to(base_url('cleaner/tugas'));
    }

    public function selesai($id_booking)
    {
        if (!session()->get('id_cleaner')) return redirect()->to(base_url('login'));

        $bookingModel = new ModelBooking();
        $booking = $bookingModel->find($id_booking);

        if (!$booking || $booking['status'] !== 'diproses') {
            session()->setFlashdata('error', 'Tugas tidak valid untuk diselesaikan.');
            return redirect()->to(base_url('cleaner/tugas'));
        }

        $bookingModel->update($id_booking, ['status' => 'selesai']);
        session()->setFlashdata('success', 'Tugas telah diselesaikan! ✓');
        return redirect()->to(base_url('cleaner/tugas'));
    }

    // ─────────────────────────────────────────
    // CLEANER: Detail Tugas (JSON untuk modal)
    // ─────────────────────────────────────────

    public function detailJson($id_booking)
    {
        if (!session()->get('id_cleaner')) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }

        $db = \Config\Database::connect();

        $booking = $db->table('tbl_booking b')
            ->select('b.*, p.nama_pelanggan, p.no_hp as hp_pelanggan, p.alamat as alamat_pelanggan, l.nama_layanan, b.total')
            ->join('tbl_pelanggan p', 'p.id_pelanggan = b.id_pelanggan', 'left')
            ->join('tbl_detail_booking db', 'db.id_booking = b.id_booking', 'left')
            ->join('tbl_layanan l', 'l.id_layanan = db.id_layanan', 'left')
            ->where('b.id_booking', $id_booking)
            ->get()->getRowArray();

        if (!$booking) {
            return $this->response->setJSON(['error' => 'Not found'])->setStatusCode(404);
        }

        return $this->response->setJSON($booking);
    }

    public function detail($id_booking)
    {
        if (!session()->get('id_cleaner')) return redirect()->to(base_url('login'));

        $bookingModel = new ModelBooking();
        $booking = $bookingModel->getBookingWithDetail($id_booking);

        if (!$booking) return redirect()->to(base_url('cleaner/tugas'));

        return view('cleaner/c_detail_tugas', [
            'booking' => $booking,
            'title'   => 'Detail Tugas',
        ]);
    }

    // ─────────────────────────────────────────
    // CLEANER: Update Status
    // ─────────────────────────────────────────

    public function updateStatus($id_booking)
    {
        if (!session()->get('id_cleaner')) return redirect()->to(base_url('login'));

        $db      = \Config\Database::connect();
        $session = session()->get('id_cleaner');

        $booking = $db->table('tbl_booking')
            ->where('id_booking', $id_booking)
            ->get()->getRowArray();

        if (!$booking) {
            session()->setFlashdata('error', 'Booking tidak ditemukan.');
            return redirect()->to(base_url('cleaner/tugas'));
        }

        // id_cleaner di DB berupa JSON array, misal ["6"] atau [1,2,3]
        $cleanerArray = json_decode($booking['id_cleaner'], true);

        if (!is_array($cleanerArray)) {
            $cleanerArray = [(string)$booking['id_cleaner']];
        } else {
            $cleanerArray = array_map('strval', $cleanerArray);
        }

        if (!in_array((string)$session, $cleanerArray)) {
            session()->setFlashdata('error', 'Akses ditolak.');
            return redirect()->to(base_url('cleaner/tugas'));
        }

        $statusBaru  = $this->request->getPost('status');
        $statusValid = ['menunggu', 'diproses', 'selesai'];

        if (!in_array($statusBaru, $statusValid)) {
            session()->setFlashdata('error', 'Status tidak valid.');
            return redirect()->to(base_url('cleaner/tugas'));
        }

        $db->table('tbl_booking')
            ->where('id_booking', $id_booking)
            ->update(['status' => $statusBaru]);

        // Jika selesai, update jumlah_bayar di tbl_pembayaran
        if ($statusBaru === 'selesai') {
            $cashDiterima = (float) $this->request->getPost('cash_diterima');

            $pembayaran = $db->table('tbl_pembayaran')
                ->where('id_booking', $id_booking)
                ->get()->getRowArray();

            if ($pembayaran) {
                // Kalau metode transfer, jangan timpa jumlah_bayar & metode_bayar
                // Hanya update status_bayar dan tanggal_bayar saja
                if ($pembayaran['metode_bayar'] === 'cash' || $cashDiterima > 0) {
                    // Cash: update jumlah_bayar juga
                    $db->table('tbl_pembayaran')
                        ->where('id_booking', $id_booking)
                        ->update([
                            'jumlah_bayar'  => $booking['total'],
                            'status_bayar'  => 'lunas',
                            'tanggal_bayar' => date('Y-m-d H:i:s'),
                        ]);
                } else {
                    // Transfer: hanya update status_bayar jadi lunas
                    $db->table('tbl_pembayaran')
                        ->where('id_booking', $id_booking)
                        ->update([
                            'status_bayar'  => 'lunas',
                            'tanggal_bayar' => date('Y-m-d H:i:s'),
                        ]);
                }
            } else {
                // Belum ada record pembayaran sama sekali (edge case)
                // Insert baru hanya untuk cash
                if ($cashDiterima > 0) {
                    $db->table('tbl_pembayaran')->insert([
                        'id_booking'    => $id_booking,
                        'metode_bayar'  => 'cash',
                        'jumlah_bayar'  => $booking['total'],
                        'status_bayar'  => 'lunas',
                        'tanggal_bayar' => date('Y-m-d H:i:s'),
                    ]);
                } else {
                    // Edge case: belum ada record pembayaran — insert langsung lunas
                    $db->table('tbl_pembayaran')->insert([
                        'id_booking'    => $id_booking,
                        'metode_bayar'  => 'cash',
                        'jumlah_bayar'  => $booking['total'],
                        'status_bayar'  => 'lunas',
                        'tanggal_bayar' => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            // Hitung & update poin (tidak berubah)
            $totalHarga  = (float) ($booking['total'] ?? 0);
            $poinDidapat = (int) floor($totalHarga / 200000);

            if ($poinDidapat > 0) {
                $db->table('tbl_booking')
                    ->where('id_booking', $id_booking)
                    ->update(['poin_didapat' => $poinDidapat]);

                $pelanggan = $db->table('tbl_pelanggan')
                    ->where('id_pelanggan', $booking['id_pelanggan'])
                    ->get()->getRowArray();

                $poinBaru = ($pelanggan['poin'] ?? 0) + $poinDidapat;

                $db->table('tbl_pelanggan')
                    ->where('id_pelanggan', $booking['id_pelanggan'])
                    ->update(['poin' => $poinBaru]);
            }
        }

        $labelMap = ['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai'];
        session()->setFlashdata('success', 'Status tugas #' . $id_booking . ' berhasil diubah menjadi ' . $labelMap[$statusBaru] . '!');
        return redirect()->to(base_url('cleaner/tugas'));
    }

    // ─────────────────────────────────────────
    // CLEANER: Riwayat
    // ─────────────────────────────────────────

    public function riwayat()
    {
        if (!session()->get('id_cleaner')) return redirect()->to(base_url('login'));

        $cleanerId    = session()->get('id_cleaner');
        $bookingModel = new ModelBooking();
        $riwayatTugas = $bookingModel->getRiwayatCleaner($cleanerId, 100);

        return view('cleaner/c_riwayat', [
            'riwayatTugas' => $riwayatTugas,
            'title'        => 'Riwayat Tugas',
        ]);
    }

    // ─────────────────────────────────────────
    // CLEANER: Rating
    // ─────────────────────────────────────────

    public function rating()
    {
        if (!session()->get('id_cleaner')) return redirect()->to(base_url('login'));

        $cleanerId   = session()->get('id_cleaner');
        $ratingModel = new ModelRating();
        $ratingList  = $ratingModel->getRatingByCleaner($cleanerId);

        return view('cleaner/c_rating', [
            'ratingList' => $ratingList,
            'title'      => 'Rating Saya',
        ]);
    }

    // ─────────────────────────────────────────
    // CLEANER: Profil
    // ─────────────────────────────────────────

    public function profil()
    {
        if (!session()->get('id_cleaner')) return redirect()->to(base_url('login'));

        $cleanerId    = session()->get('id_cleaner');
        $cleanerModel = new ModelCleaner();
        $bookingModel = new ModelBooking();
        $ratingModel  = new ModelRating();

        $cleanerData  = $cleanerModel->find($cleanerId);
        $totalTugas   = $bookingModel->countTugasCleaner($cleanerId);
        $totalSelesai = $bookingModel->countTugasSelesaiCleaner($cleanerId);
        $ratingList   = $ratingModel->getRatingByCleaner($cleanerId);
        $rataRating   = count($ratingList) > 0
            ? array_sum(array_column($ratingList, 'nilai')) / count($ratingList)
            : 0;

        return view('cleaner/c_profil', [
            'cleanerData'  => $cleanerData,
            'totalTugas'   => $totalTugas,
            'totalSelesai' => $totalSelesai,
            'rataRating'   => $rataRating,
            'title'        => 'Profil Saya',
        ]);
    }

    public function updateProfil()
    {
        if (!session()->get('id_cleaner')) return redirect()->to(base_url('login'));

        $cleanerId    = session()->get('id_cleaner');
        $cleanerModel = new ModelCleaner();

        $rules = [
            'nama_cleaner' => 'required|min_length[3]|max_length[150]',
            'no_hp'        => 'required|numeric|min_length[10]|max_length[12]',
            'alamat'       => 'permit_empty|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to(base_url('cleaner/profil'));
        }

        $data = [
            'nama_cleaner' => $this->request->getPost('nama_cleaner'),
            'no_hp'        => $this->request->getPost('no_hp'),
            'alamat'       => $this->request->getPost('alamat'),
        ];

        $cleanerModel->update($cleanerId, $data);
        session()->set('nama_cleaner', $data['nama_cleaner']);
        session()->setFlashdata('success', 'Profil berhasil diperbarui.');
        return redirect()->to(base_url('cleaner/profil'));
    }

    public function gantiPassword()
    {
        if (!session()->get('id_cleaner')) return redirect()->to(base_url('login'));

        $cleanerId    = session()->get('id_cleaner');
        $cleanerModel = new ModelCleaner();

        $rules = [
            'password_lama'       => 'required',
            'password_baru'       => 'required|min_length[6]',
            'konfirmasi_password' => 'required|matches[password_baru]',
        ];

        $messages = [
            'konfirmasi_password' => ['matches'    => 'Konfirmasi password tidak cocok.'],
            'password_baru'       => ['min_length' => 'Password baru minimal 6 karakter.'],
        ];

        if (!$this->validate($rules, $messages)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to(base_url('cleaner/profil'));
        }

        $cleaner        = $cleanerModel->find($cleanerId);
        $passwordLama   = $this->request->getPost('password_lama');
        $passwordBaru   = $this->request->getPost('password_baru');
        //$storedPassword = $cleaner['pw_cleaner'] ?? '';

        if (!password_verify($passwordLama, $cleaner['pw_cleaner'])) {
            session()->setFlashdata('error', 'Password saat ini salah.');
            return redirect()->to(base_url('cleaner/profil'));
        }

        $cleanerModel->update($cleanerId, [
            'pw_cleaner' => password_hash($passwordBaru, PASSWORD_BCRYPT)
        ]);

        session()->setFlashdata('success', 'Password berhasil diubah');
        return redirect()->to(base_url('cleaner/profil'));
    }

    // ─────────────────────────────────────────
    // CLEANER: Jadwal
    // ─────────────────────────────────────────

    public function jadwal()
    {
        if (!session()->get('id_cleaner')) return redirect()->to(base_url('login'));

        $cleanerId = session()->get('id_cleaner');
        $request   = service('request');
        $db        = \Config\Database::connect();

        // ── Parameter bulan yang ditampilkan ───────────────────────────
        $bulanParam = $request->getGet('bulan'); // format: YYYY-MM
        if ($bulanParam && preg_match('/^\d{4}-\d{2}$/', $bulanParam)) {
            [$tahun, $bulan] = explode('-', $bulanParam);
        } else {
            $tahun = date('Y');
            $bulan = date('m');
        }
        $tahun = (int)$tahun;
        $bulan = (int)$bulan;

        $awalBulan  = sprintf('%04d-%02d-01', $tahun, $bulan);
        $akhirBulan = date('Y-m-t', mktime(0, 0, 0, $bulan, 1, $tahun));

        // ── Ambil semua jadwal bulan ini milik cleaner yang login ──────
        // id_cleaner di tbl_booking disimpan sebagai JSON array, misal ["6"]
        // Gunakan JSON_CONTAINS agar cocok dengan struktur yang sudah ada
        $jadwalBulan = $db->table('tbl_booking b')
            ->select('b.id_booking, b.tanggal_booking, b.jadwal_layanan, b.status,
                      p.alamat AS alamat, b.total,
                      p.nama_pelanggan, p.no_hp AS hp_pelanggan,
                      l.nama_layanan, l.harga,
                      l.durasi_jam')
            ->join('tbl_pelanggan p', 'p.id_pelanggan = b.id_pelanggan', 'left')
            ->join('tbl_detail_booking dbo', 'dbo.id_booking = b.id_booking', 'left')
            ->join('tbl_layanan l', 'l.id_layanan = dbo.id_layanan', 'left')
            ->where('DATE(b.jadwal_layanan) >=', $awalBulan)
            ->where('DATE(b.jadwal_layanan) <=', $akhirBulan)
            ->where('b.status !=', 'batal')
            // Cocokkan id_cleaner JSON array dengan nilai session
            ->where("JSON_CONTAINS(b.id_cleaner, '\"" . $cleanerId . "\"', '$')", null, false)
            ->orderBy('b.jadwal_layanan', 'ASC')
            ->get()->getResultArray();

        return view('cleaner/c_jadwal', [
            'jadwalBulan' => $jadwalBulan,
            'title'       => 'Jadwal Saya',
        ]);
    }
}
