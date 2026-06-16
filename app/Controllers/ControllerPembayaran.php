<?php

namespace App\Controllers;

use App\Models\ModelPembayaran;
use App\Models\ModelBooking;

class ControllerPembayaran extends BaseController
{
    public function index()
    {
        date_default_timezone_set('Asia/Jakarta');
        $modelPembayaran = new ModelPembayaran();
        $db = \Config\Database::connect();

        $pembayaran = $modelPembayaran
            ->select('tbl_pembayaran.*, 
                  tbl_booking.id_pelanggan, 
                  tbl_booking.total,
                  tbl_booking.status as booking_status, 
                  tbl_pelanggan.nama_pelanggan')
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
            ->findAll();

        // Gunakan query SAMA PERSIS dengan dashboard
        $result = $db->table('tbl_pembayaran')
            ->select('tbl_pembayaran.jumlah_bayar')
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->where('tbl_pembayaran.status_bayar', 'lunas')
            ->where('tbl_pembayaran.refund_status !=', 'sudah')
            ->get()
            ->getResultArray();

        $totalPendapatan = 0;
        foreach ($result as $row) {
            $totalPendapatan += (float)$row['jumlah_bayar'];
        }

        $data = [
            'pembayaran'       => $pembayaran,
            'total_pendapatan' => $totalPendapatan,
        ];

        return view('admin/dt_pembayaran', $data);
    }

    public function simpandata()
    {
        date_default_timezone_set('Asia/Jakarta');
        $modelPembayaran = new ModelPembayaran();
        $modelBooking = new ModelBooking();

        $id_booking = $this->request->getPost('id_booking');
        $metode_bayar = $this->request->getPost('metode_bayar');
        $tanggal_bayar = $this->request->getPost('tanggal_bayar');
        $jumlah_bayar = $this->request->getPost('jumlah_bayar');

        // Validasi
        if (empty($id_booking)) {
            session()->setFlashdata('error', 'Booking wajib dipilih!');
            return redirect()->to(base_url('pembayaran'))->withInput();
        }

        if (empty($metode_bayar)) {
            session()->setFlashdata('error', 'Metode bayar wajib dipilih!');
            return redirect()->to(base_url('pembayaran'))->withInput();
        }

        if (empty($tanggal_bayar)) {
            session()->setFlashdata('error', 'Tanggal bayar wajib diisi!');
            return redirect()->to(base_url('pembayaran'))->withInput();
        }

        // Validasi jumlah bayar
        if ($jumlah_bayar === null || $jumlah_bayar === '') {
            session()->setFlashdata('error', 'Jumlah bayar tidak boleh kosong!');
            return redirect()->to(base_url('pembayaran'))->withInput();
        }

        if ($jumlah_bayar <= 0) {
            session()->setFlashdata('error', 'Jumlah bayar harus lebih dari 0!');
            return redirect()->to(base_url('pembayaran'))->withInput();
        }

        // Cek apakah booking sudah punya pembayaran
        $cek = $modelPembayaran->where('id_booking', $id_booking)->first();
        if ($cek) {
            session()->setFlashdata('error', 'Booking ini sudah memiliki pembayaran!');
            return redirect()->to(base_url('pembayaran'));
        }

        $booking = $modelBooking->find($id_booking);
        if ($booking && $booking['status'] === 'batal') {
            session()->setFlashdata('error', 'Tidak dapat membuat pembayaran! Booking ini sudah DIBATALKAN.');
            return redirect()->to(base_url('pembayaran'));
        }

        $data = [
            'id_booking' => $id_booking,
            'metode_bayar' => $metode_bayar,
            'tanggal_bayar' => $tanggal_bayar,
            'jumlah_bayar' => $jumlah_bayar,
            'status_bayar' => in_array($metode_bayar, ['transfer', 'midtrans']) ? 'lunas' : 'belum_bayar',
        ];

        // Upload bukti transfer
        if ($metode_bayar == 'transfer') {
            $file = $this->request->getFile('bukti_transfer');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $uploadPath = 'uploads/bukti_transfer';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                $namaFile = 'bukti_' . $id_booking . '_' . time() . '.' . $file->getExtension();
                $file->move($uploadPath, $namaFile);
                $data['bukti_transfer'] = $namaFile;
            } else {
                session()->setFlashdata('error', 'Bukti transfer wajib diupload!');
                return redirect()->to(base_url('pembayaran'))->withInput();
            }
        }

        if ($modelPembayaran->insert($data)) {
            $modelBooking->update($id_booking, ['status' => 'diproses']);
            session()->setFlashdata('pesan', 'Pembayaran berhasil dicatat!');
        } else {
            session()->setFlashdata('error', 'Gagal mencatat pembayaran!');
        }

        return redirect()->to(base_url('pembayaran'));
    }

    public function updatedata()
    {
        $modelPembayaran = new ModelPembayaran();
        $modelBooking = new ModelBooking();

        $id = $this->request->getPost('id_pembayaran');

        $pembayaran = $modelPembayaran->find($id);
        if (!$pembayaran) {
            session()->setFlashdata('error', 'Data pembayaran tidak ditemukan!');
            return redirect()->to(base_url('pembayaran'));
        }

        // ✅ CEK STATUS BOOKING
        $booking = $modelBooking->find($pembayaran['id_booking']);
        if ($booking && $booking['status'] === 'batal') {
            session()->setFlashdata('error', 'Tidak dapat mengubah pembayaran! Booking ini sudah DIBATALKAN.');
            return redirect()->to(base_url('pembayaran'));
        }

        $data = [
            'metode_bayar' => $this->request->getPost('metode_bayar'),
            'tanggal_bayar' => $this->request->getPost('tanggal_bayar'),
            'jumlah_bayar' => $this->request->getPost('jumlah_bayar'),
            'status_bayar'  => $this->request->getPost('status_bayar'),
        ];

        if ($data['status_bayar'] === 'lunas') {
            // Cek sekali lagi (double check)
            if ($booking && $booking['status'] === 'batal') {
                session()->setFlashdata('error', 'Booking sudah dibatalkan, tidak bisa diubah menjadi lunas!');
                return redirect()->to(base_url('pembayaran'));
            }
        }

        if ($this->request->getPost('metode_bayar') == 'transfer') {
            $file = $this->request->getFile('bukti_transfer');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                if ($pembayaran['bukti_transfer'] && file_exists('uploads/bukti_transfer/' . $pembayaran['bukti_transfer'])) {
                    unlink('uploads/bukti_transfer/' . $pembayaran['bukti_transfer']);
                }
                $uploadPath = 'uploads/bukti_transfer';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                $namaFile = 'bukti_' . $pembayaran['id_booking'] . '_' . time() . '.' . $file->getExtension();
                $file->move($uploadPath, $namaFile);
                $data['bukti_transfer'] = $namaFile;
            }
        } else {
            if ($pembayaran['bukti_transfer'] && file_exists('uploads/bukti_transfer/' . $pembayaran['bukti_transfer'])) {
                unlink('uploads/bukti_transfer/' . $pembayaran['bukti_transfer']);
            }
            $data['bukti_transfer'] = null;
        }

        if ($modelPembayaran->update($id, $data)) {
            session()->setFlashdata('pesan', 'Data pembayaran berhasil diperbarui!');
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui data pembayaran!');
        }

        return redirect()->to(base_url('pembayaran'));
    }

    public function hapusdata()
    {
        $modelPembayaran = new ModelPembayaran();
        $modelBooking = new ModelBooking();

        $id = $this->request->getPost('id_pembayaran');

        $pembayaran = $modelPembayaran->find($id);
        if (!$pembayaran) {
            session()->setFlashdata('error', 'Data pembayaran tidak ditemukan!');
            return redirect()->to(base_url('pembayaran'));
        }

        if ($pembayaran['bukti_transfer'] && file_exists('uploads/bukti_transfer/' . $pembayaran['bukti_transfer'])) {
            unlink('uploads/bukti_transfer/' . $pembayaran['bukti_transfer']);
        }

        $modelBooking->update($pembayaran['id_booking'], ['status' => 'menunggu']);

        if ($modelPembayaran->delete($id)) {
            session()->setFlashdata('pesan', 'Data pembayaran berhasil dihapus!');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus data pembayaran!');
        }

        return redirect()->to(base_url('pembayaran'));
    }

    public function getDetail($id_pembayaran)
    {
        $modelPembayaran = new ModelPembayaran();
        $data = $modelPembayaran
            ->select('tbl_pembayaran.*, tbl_booking.total, tbl_pelanggan.nama_pelanggan')
            ->join('tbl_booking', 'tbl_booking.id_booking = tbl_pembayaran.id_booking')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
            ->where('tbl_pembayaran.id_pembayaran', $id_pembayaran)
            ->first();

        return $this->response->setJSON($data);
    }

    public function downloadBukti($filename)
    {
        $path = 'uploads/bukti_transfer/' . $filename;
        if (file_exists($path)) {
            return $this->response->download($path, null);
        } else {
            session()->setFlashdata('error', 'File tidak ditemukan!');
            return redirect()->to(base_url('pembayaran'));
        }
    }

    public function prosesRefund()
    {
        date_default_timezone_set('Asia/Jakarta');
        $modelPembayaran = new ModelPembayaran();
        $modelBooking    = new ModelBooking();

        $id             = $this->request->getPost('id_pembayaran');
        $refund_tanggal = $this->request->getPost('refund_tanggal');
        $refund_catatan = $this->request->getPost('refund_catatan');

        $pembayaran = $modelPembayaran->find($id);
        if (!$pembayaran) {
            session()->setFlashdata('error', 'Data pembayaran tidak ditemukan!');
            return redirect()->to(base_url('pembayaran'));
        }

        // ✅ CEK: Apakah booking sudah batal?
        $booking = $modelBooking->find($pembayaran['id_booking']);
        if ($booking && $booking['status'] !== 'batal') {
            session()->setFlashdata('error', 'Booking harus dibatalkan terlebih dahulu sebelum refund!');
            return redirect()->to(base_url('pembayaran'));
        }

        if ($pembayaran['refund_status'] === 'sudah') {
            session()->setFlashdata('error', 'Pembayaran ini sudah pernah direfund!');
            return redirect()->to(base_url('pembayaran'));
        }

        if ($pembayaran['status_bayar'] !== 'lunas') {
            session()->setFlashdata('error', 'Hanya pembayaran berstatus Lunas yang dapat direfund!');
            return redirect()->to(base_url('pembayaran'));
        }

        $data = [
            'refund_status'   => 'sudah',
            'refund_tanggal'  => $refund_tanggal,
            'refund_catatan'  => $refund_catatan,
            'refund_notified' => 0,
        ];

        if ($modelPembayaran->update($id, $data)) {
            // ✅ Tambahkan: Update status booking jadi batal jika belum
            if ($booking && $booking['status'] !== 'batal') {
                $modelBooking->update($pembayaran['id_booking'], ['status' => 'batal']);
            }
            session()->setFlashdata('pesan', 'Refund berhasil diproses!');
        } else {
            session()->setFlashdata('error', 'Gagal memproses refund!');
        }

        return redirect()->to(base_url('pembayaran'));
    }

    public function midtransWebhook()
    {
        $serverKey = env('MIDTRANS_SERVER_KEY');
        $payload   = json_decode(file_get_contents('php://input'), true);

        if (empty($payload)) {
            return $this->response->setStatusCode(400);
        }

        // Verifikasi signature
        $signatureKey = hash(
            'sha512',
            $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . $serverKey
        );

        if ($signatureKey !== $payload['signature_key']) {
            return $this->response->setStatusCode(403);
        }

        $orderId           = $payload['order_id']; // CLEANIFY-{id_booking}-{timestamp}
        $transactionStatus = $payload['transaction_status'];
        $fraudStatus       = $payload['fraud_status'] ?? 'accept';

        // Ambil id_booking dari order_id
        preg_match('/CLEANIFY-(\d+)-/', $orderId, $matches);
        $bookingId = $matches[1] ?? null;

        if (!$bookingId) return $this->response->setStatusCode(400);

        $db = \Config\Database::connect();

        if (($transactionStatus === 'capture' && $fraudStatus === 'accept')
            || $transactionStatus === 'settlement'
        ) {
            $db->table('tbl_pembayaran')
                ->where('id_booking', $bookingId)
                ->update(['status_bayar' => 'lunas']);
            $db->table('tbl_booking')
                ->where('id_booking', $bookingId)
                ->update(['status' => 'diproses']);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $db->table('tbl_pembayaran')
                ->where('id_booking', $bookingId)
                ->update(['status_bayar' => 'gagal']);
        }

        return $this->response->setStatusCode(200);
    }
}
