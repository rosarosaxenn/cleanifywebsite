<?php

namespace App\Controllers;

use App\Models\ModelPelanggan;
use App\Models\ModelBooking;
use App\Models\ModelCleaner;
use App\Models\ModelRating;
use App\Models\ModelPembayaran;
use App\Models\ModelLayanan;

class ControllerPelanggan extends BaseController
{
    public function index()
    {
        $dataPelanggan = new ModelPelanggan();
        $data = [
            'pelanggan' => $dataPelanggan->findAll()
        ];
        return view('', $data);
    }
    public function admin()
    {
        $dataPelanggan = new ModelPelanggan();
        $data = [
            'pelanggan' => $dataPelanggan->findAll()
        ];
        return view('admin/dt_pelanggan', $data);
    }

    public function simpandata()
    {
        $modelPelanggan = new ModelPelanggan();

        $rules = [
            'id_pelanggan' => 'required|is_unique[tbl_pelanggan.id_pelanggan]|max_length[5]',
            'username'  => 'required|min_length[5]|max_length[100]',
            'nama_pelanggan' => 'required|min_length[5]|max_length[100]',
            'no_hp'  => 'required|numeric|min_length[10]|max_length[12]',
            'alamat'  => 'required|min_length[5]|max_length[100]',
            'password' => 'required|min_length[6]|max_length[100]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(base_url('pelanggan'))->withInput();
        }

        $data = [
            'id_pelanggan' => $this->request->getVar('id_pelanggan'),
            'username'     => $this->request->getVar('username'),
            'nama_pelanggan' => $this->request->getVar('nama_pelanggan'),
            'no_hp'        => $this->request->getVar('no_hp'),
            'alamat'       => $this->request->getVar('alamat'),
            'password'     => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT)
        ];

        $modelPelanggan->insert($data);
        session()->setFlashdata('pesan', 'Data Berhasil Disimpan!');
        return redirect()->to(base_url('/pelanggan'));
    }

    public function updatedata()
    {
        $model = new ModelPelanggan();
        $id = $this->request->getVar('id_pelanggan');

        $data = [
            'username'        => $this->request->getVar('username'),
            'nama_pelanggan' => $this->request->getVar('nama_pelanggan'),
            'no_hp'          => $this->request->getVar('no_hp'),
            'alamat'         => $this->request->getVar('alamat'),
        ];

        // Hash password hanya jika diisi
        $password = $this->request->getVar('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $model->update($id, $data);
        session()->setFlashdata('pesan', 'Data berhasil diperbarui!');
        return redirect()->to(base_url('pelanggan'));
    }

    public function hapusdata()
    {
        $model = new ModelPelanggan();
        $model->delete($this->request->getVar('id_pelanggan'));
        session()->setFlashdata('pesan', 'Data berhasil dihapus!');
        return redirect()->to(base_url('pelanggan'));
    }

    // ========== METHOD BARU YANG DITAMBAHKAN ==========

    // Dashboard untuk pelanggan (halaman utama setelah login)
    public function dashboard()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $bookingModel = new ModelBooking();
        $ratingModel = new ModelRating();
        $pelangganModel = new ModelPelanggan();

        $idPelanggan = session()->get('id_pelanggan');
        $userData = $pelangganModel->find($idPelanggan);

        // Statistik
        $totalBookings = $bookingModel->where('id_pelanggan', $idPelanggan)->countAllResults();
        $completedBookings = $bookingModel->where('id_pelanggan', $idPelanggan)
            ->where('status', 'selesai')
            ->countAllResults();
        $pendingBookings = $bookingModel->where('id_pelanggan', $idPelanggan)
            ->where('status', 'pending')
            ->countAllResults();

        // PERBAIKAN: Booking terbaru dengan JOIN yang benar
        $recentBookings = $bookingModel
            ->select('tbl_booking.*, tbl_layanan.nama_layanan, tbl_detail_booking.harga as total_harga,
            tbl_cleaner.nama_cleaner')
            ->join('tbl_detail_booking', 'tbl_detail_booking.id_booking = tbl_booking.id_booking')
            ->join('tbl_layanan', 'tbl_layanan.id_layanan = tbl_detail_booking.id_layanan')
            ->join('tbl_cleaner', 'tbl_cleaner.id_cleaner = tbl_booking.id_cleaner', 'left')
            ->where('tbl_booking.id_pelanggan', $idPelanggan)
            ->orderBy('tbl_booking.tanggal_booking', 'DESC')
            ->limit(5)
            ->findAll();

        $totalRatings = $ratingModel->where('id_pelanggan', $idPelanggan)->countAllResults();

        // Booking per bulan untuk chart
        $bookingPerBulan = $bookingModel
            ->select("DATE_FORMAT(tanggal_booking, '%M') as bulan, COUNT(*) as jumlah")
            ->where('id_pelanggan', $idPelanggan)
            ->groupBy("MONTH(tanggal_booking)")
            ->orderBy("MONTH(tanggal_booking)", "DESC")
            ->findAll();

        $data = [
            'title' => 'Dashboard Pelanggan',
            'totalBookings' => $totalBookings,
            'completedBookings' => $completedBookings,
            'pendingBookings' => $pendingBookings,
            'recentBookings' => $recentBookings,
            'totalRatings' => $totalRatings,
            'user' => $userData,
            'booking_per_bulan' => $bookingPerBulan
        ];

        return view('user/f_dashboard', $data);
    }

    // Halaman profil pelanggan
    public function profil()
    {
        // Cek apakah sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $pelangganModel = new ModelPelanggan();
        $user = $pelangganModel->find(session()->get('id_pelanggan'));

        $nama = $user['nama_pelanggan'] ?? 'U';
        $initials = strtoupper(mb_substr($nama, 0, 1));

        $data['user'] = $pelangganModel->find(session()->get('id_pelanggan'));
        $data['initials'] = $initials;
        $data['title'] = 'Profil Saya';

        return view('user/f_profil', $data);
    }

    // Update profil pelanggan
    public function updateProfil()
    {
        // Cek apakah sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $pelangganModel = new ModelPelanggan();
        $idPelanggan = session()->get('id_pelanggan');

        // Validasi rules yang sesuai dengan field di form
        $rules = [
            'username' => 'permit_empty|min_length[3]|max_length[100]',
            'nama_pelanggan' => 'required|min_length[3]|max_length[100]',
            'alamat' => 'required|min_length[5]|max_length[255]',
            'no_hp' => 'permit_empty|min_length[10]|max_length[15]|regex_match[/^[0-9]+$/]'
        ];

        // Validasi password jika diisi
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $rules['password'] = 'min_length[6]';
            $rules['confirm_password'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp')
        ];

        // Update username jika diisi
        $username = $this->request->getPost('username');
        if (!empty($username)) {
            $data['username'] = $username;
            session()->set('username', $username);
        }

        // Update password jika diisi
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($pelangganModel->update($idPelanggan, $data)) {
            // Update session
            session()->set('nama_pelanggan', $data['nama_pelanggan']);
            session()->setFlashdata('success', 'Profil berhasil diperbarui!');
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui profil!');
        }

        return redirect()->to('/profil');  // Redirect ke halaman profil
    }
    // Ganti password
    public function changePassword()
    {
        // Cek apakah sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $pelangganModel = new ModelPelanggan();
        $idPelanggan = session()->get('id_pelanggan');
        $user = $pelangganModel->find($idPelanggan);

        $currentPassword = $this->request->getPost('current_password');
        $newPassword = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        // Verifikasi password lama
        if (!password_verify($currentPassword, $user['password'])) {
            session()->setFlashdata('error', 'Password saat ini salah!');
            return redirect()->back();
        }

        // Validasi password baru
        if (strlen($newPassword) < 6) {
            session()->setFlashdata('error', 'Password baru minimal 6 karakter!');
            return redirect()->back();
        }

        if ($newPassword != $confirmPassword) {
            session()->setFlashdata('error', 'Konfirmasi password baru tidak cocok!');
            return redirect()->back();
        }

        // Update password
        $data = [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ];

        if ($pelangganModel->update($idPelanggan, $data)) {
            session()->setFlashdata('success', 'Password berhasil diubah!');
        } else {
            session()->setFlashdata('error', 'Gagal mengubah password!');
        }

        return redirect()->to('profil');
    }

    // Riwayat booking pelanggan
    public function bookings()
    {
        // Cek apakah sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $bookingModel = new ModelBooking();
        $pembayaranModel = new ModelPembayaran();

        $bookings = $bookingModel->getBookingsWithDetails(session()->get('id_pelanggan'));

        // Ambil data pembayaran untuk setiap booking
        foreach ($bookings as &$booking) {
            $payment = $pembayaranModel->where('id_booking', $booking['id_booking'])->first();
            $booking['metode_pembayaran'] = $payment['metode_pembayaran'] ?? '-';
            $booking['status_pembayaran'] = $payment['status_pembayaran'] ?? 'pending';
            $booking['jumlah_bayar'] = $payment['jumlah_bayar'] ?? null;
            $booking['kembalian'] = $payment['kembalian'] ?? null;
        }

        $data['bookings'] = $bookings;
        $data['title'] = 'Riwayat Booking';

        return view('bookings', $data);
    }

    // Batalkan booking
    public function cancelBooking($id)
    {
        // Cek apakah sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $bookingModel = new ModelBooking();
        $booking = $bookingModel->find($id);

        // Cek apakah booking milik pelanggan yang login
        if (!$booking || $booking['id_pelanggan'] != session()->get('id_pelanggan')) {
            session()->setFlashdata('error', 'Booking tidak valid!');
            return redirect()->to('bookings');
        }

        // Cek apakah bisa dibatalkan
        if ($booking['status'] != 'pending' && $booking['status'] != 'confirmed') {
            session()->setFlashdata('error', 'Booking ini tidak dapat dibatalkan!');
            return redirect()->to('bookings');
        }

        // Update status booking
        $bookingModel->update($id, ['status' => 'dibatalkan']);

        // Update status pembayaran
        $pembayaranModel = new ModelPembayaran();
        $pembayaran = $pembayaranModel->where('id_booking', $id)->first();
        if ($pembayaran) {
            $pembayaranModel->update($pembayaran['id_pembayaran'], ['status_pembayaran' => 'dibatalkan']);
        }

        session()->setFlashdata('success', 'Booking berhasil dibatalkan!');
        return redirect()->to('bookings');
    }

    // Detail booking
    public function bookingDetail($id)
    {
        // Cek apakah sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $bookingModel = new ModelBooking();
        $pembayaranModel = new ModelPembayaran();
        $layananModel = new ModelLayanan();
        $cleanerModel = new ModelCleaner();

        $bookings = $bookingModel->getBookingsWithDetails(session()->get('id_pelanggan'));

        // Cari booking dengan id yang sesuai
        $bookingDetail = null;
        foreach ($bookings as $b) {
            if ($b['id_booking'] == $id) {
                $bookingDetail = $b;
                break;
            }
        }

        if (!$bookingDetail) {
            session()->setFlashdata('error', 'Booking tidak ditemukan!');
            return redirect()->to('bookings');
        }

        // Ambil data pembayaran
        $payment = $pembayaranModel->where('id_booking', $id)->first();
        $bookingDetail['metode_pembayaran'] = $payment['metode_pembayaran'] ?? '-';
        $bookingDetail['status_pembayaran'] = $payment['status_pembayaran'] ?? 'pending';
        $bookingDetail['jumlah_bayar'] = $payment['jumlah_bayar'] ?? null;
        $bookingDetail['kembalian'] = $payment['kembalian'] ?? null;
        $bookingDetail['bukti_transfer'] = $payment['bukti_transfer'] ?? null;

        $data['booking'] = $bookingDetail;
        $data['title'] = 'Detail Booking';

        return view('bookings/detail/$1', $data);
    }

    // Rating & review pelanggan
    public function ratings()
    {
        // Cek apakah sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $ratingModel = new ModelRating();
        $bookingModel = new ModelBooking();
        $layananModel = new ModelLayanan();

        $ratings = $ratingModel->where('id_pelanggan', session()->get('id_pelanggan'))->findAll();

        // Ambil nama layanan untuk setiap rating
        foreach ($ratings as &$rating) {
            $booking = $bookingModel->find($rating['id_booking']);
            if ($booking) {
                $layanan = $layananModel->find($booking['id_layanan']);
                $rating['nama_layanan'] = $layanan['nama_layanan'] ?? 'Layanan Tidak Diketahui';
                $rating['tanggal_booking'] = $booking['tanggal_booking'];
            }
        }

        $data['ratings'] = $ratings;
        $data['title'] = 'Rating & Review Saya';

        return view('ratings', $data);
    }

    // Hapus rating
    public function deleteRating($id)
    {
        // Cek apakah sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $ratingModel = new ModelRating();
        $rating = $ratingModel->find($id);

        if (!$rating || $rating['id_pelanggan'] != session()->get('id_pelanggan')) {
            session()->setFlashdata('error', 'Rating tidak valid!');
            return redirect()->to('ratings');
        }

        $ratingModel->delete($id);
        session()->setFlashdata('success', 'Rating berhasil dihapus!');

        return redirect()->to('ratings');
    }

    // Pengaturan akun
    public function settings()
    {
        // Cek apakah sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $data['title'] = 'Pengaturan Akun';
        return view('profil', $data);
    }

    // Hapus akun
    public function deleteAccount()
    {
        // Cek apakah sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $pelangganModel = new ModelPelanggan();
        $bookingModel = new ModelBooking();
        $ratingModel = new ModelRating();
        $pembayaranModel = new ModelPembayaran();

        $idPelanggan = session()->get('id_pelanggan');

        // Hapus semua data terkait
        $bookings = $bookingModel->where('id_pelanggan', $idPelanggan)->findAll();
        foreach ($bookings as $booking) {
            $pembayaranModel->where('id_booking', $booking['id_booking'])->delete();
            $ratingModel->where('id_booking', $booking['id_booking'])->delete();
        }

        $bookingModel->where('id_pelanggan', $idPelanggan)->delete();
        $ratingModel->where('id_pelanggan', $idPelanggan)->delete();

        // Hapus akun
        if ($pelangganModel->delete($idPelanggan)) {
            session()->destroy();
            session()->setFlashdata('success', 'Akun Anda telah dihapus!');
            return redirect()->to('/');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus akun!');
            return redirect()->to('profil');
        }
    }
}
