<?php
// app/Controllers/ControllerMidtrans.php

namespace App\Controllers;

use App\Models\ModelBooking;
use App\Models\ModelPembayaran;
use App\Models\ModelPelanggan;

/**
 * ControllerMidtrans
 *
 * Menangani semua komunikasi dari Midtrans ke server kita:
 *   1. Notification webhook  → POST /midtrans/notification
 *   2. Finish redirect       → GET  /midtrans/finish   (opsional, bisa dibuang)
 *
 * PENTING: Route notification HARUS dikecualikan dari CSRF filter.
 * Tambahkan di app/Config/Filters.php:
 *
 *   public $except = [
 *       'csrf' => ['midtrans/notification'],
 *   ];
 */
class ControllerMidtrans extends BaseController
{
    // =========================================================================
    //  WEBHOOK — dipanggil oleh server Midtrans (bukan browser)
    //  POST /midtrans/notification
    // =========================================================================

    public function notification()
    {
        // Midtrans mengirim JSON body
        $raw = $this->request->getBody();

        if (empty($raw)) {
            log_message('error', '[Midtrans] Notification body kosong');
            return $this->response->setStatusCode(400)->setBody('Empty payload');
        }

        $notif = json_decode($raw, true);

        if (!$notif || empty($notif['order_id'])) {
            log_message('error', '[Midtrans] Payload tidak valid: ' . $raw);
            return $this->response->setStatusCode(400)->setBody('Invalid payload');
        }

        // ===== VERIFIKASI SIGNATURE KEY =====
        if (!$this->_verifikasiSignature($notif)) {
            log_message('error', '[Midtrans] Signature tidak cocok untuk order_id: ' . $notif['order_id']);
            return $this->response->setStatusCode(403)->setBody('Invalid signature');
        }

        // ===== PARSE ORDER ID → ambil id_booking =====
        // Format order_id kita: "CLEANIFY-{id_booking}-{timestamp}"
        $orderId   = $notif['order_id'];
        $parts     = explode('-', $orderId);
        $bookingId = isset($parts[1]) ? (int)$parts[1] : 0;

        if (!$bookingId) {
            log_message('error', '[Midtrans] Tidak bisa parse booking ID dari order_id: ' . $orderId);
            return $this->response->setStatusCode(400)->setBody('Cannot parse booking ID');
        }

        $transactionStatus = $notif['transaction_status'] ?? '';
        $fraudStatus       = $notif['fraud_status'] ?? '';
        $paymentType       = $notif['payment_type'] ?? '';
        $grossAmount       = (float)($notif['gross_amount'] ?? 0);

        log_message('info', "[Midtrans] order_id={$orderId} | status={$transactionStatus} | fraud={$fraudStatus} | type={$paymentType}");

        // ===== TENTUKAN STATUS BAYAR =====
        $statusBayar    = null;
        $statusBooking  = null;

        // Referensi: https://docs.midtrans.com/docs/payment-statuses
        switch ($transactionStatus) {
            case 'capture':
                // Hanya card yang perlu cek fraud_status
                $statusBayar   = ($fraudStatus === 'challenge') ? 'challenge' : 'lunas';
                $statusBooking = ($fraudStatus === 'challenge') ? null : 'menunggu'; // admin tetap assign cleaner
                break;

            case 'settlement':
                // Semua metode selain kartu → settlement = lunas
                $statusBayar   = 'lunas';
                $statusBooking = 'menunggu';
                break;

            case 'pending':
                $statusBayar   = 'pending';
                $statusBooking = null; // tidak ubah status booking
                break;

            case 'deny':
            case 'expire':
            case 'cancel':
                $statusBayar   = 'gagal';
                $statusBooking = 'batal';
                break;

            default:
                log_message('warning', '[Midtrans] transaction_status tidak dikenal: ' . $transactionStatus);
                return $this->response->setStatusCode(200)->setBody('Ignored');
        }

        // ===== UPDATE DATABASE =====
        $db              = \Config\Database::connect();
        $pembayaranModel = new ModelPembayaran();
        $bookingModel    = new ModelBooking();

        $pembayaran = $pembayaranModel->where('id_booking', $bookingId)->first();

        if (!$pembayaran) {
            log_message('error', "[Midtrans] Pembayaran untuk booking #{$bookingId} tidak ditemukan");
            return $this->response->setStatusCode(404)->setBody('Pembayaran not found');
        }

        // Hindari double-update jika sudah lunas
        if ($pembayaran['status_bayar'] === 'lunas' && $statusBayar !== 'lunas') {
            log_message('info', "[Midtrans] Booking #{$bookingId} sudah lunas, notifikasi diabaikan.");
            return $this->response->setStatusCode(200)->setBody('Already settled');
        }

        $updatePembayaran = [
            'status_bayar'          => $statusBayar,
            'tanggal_bayar'         => date('Y-m-d H:i:s'),
            'midtrans_transaction'  => json_encode($notif), // simpan raw response untuk audit
        ];

        // Simpan metode bayar detail (gopay, qris, bank_transfer, dll)
        if (!empty($paymentType)) {
            $updatePembayaran['metode_bayar'] = 'midtrans_' . $paymentType;
        }

        $pembayaranModel->update($pembayaran['id_pembayaran'], $updatePembayaran);

        if ($statusBooking !== null) {
            $bookingModel->update($bookingId, ['status' => $statusBooking]);
        }

        // ===== TAMBAH POIN JIKA SELESAI / LUNAS (hanya saat settle) =====
        // Poin ditambah saat status booking → selesai (dilakukan admin),
        // tapi kita juga bisa log agar admin tahu pembayaran sudah lunas.
        if ($statusBayar === 'lunas') {
            log_message('info', "[Midtrans] Booking #{$bookingId} LUNAS via {$paymentType}, gross_amount={$grossAmount}");
        }

        return $this->response->setStatusCode(200)->setBody('OK');
    }

    // =========================================================================
    //  FINISH REDIRECT (opsional) — browser pelanggan diarahkan ke sini
    //  setelah selesai di popup Snap (baik sukses maupun batal)
    //  GET /midtrans/finish
    // =========================================================================

    public function finish()
    {
        $orderId           = $this->request->getGet('order_id');
        $transactionStatus = $this->request->getGet('transaction_status');
        $statusCode        = $this->request->getGet('status_code');

        if ($transactionStatus === 'settlement' || $transactionStatus === 'capture') {
            session()->setFlashdata('success', 'Pembayaran berhasil! Booking kamu sedang diproses.');
        } elseif ($transactionStatus === 'pending') {
            session()->setFlashdata('info', 'Pembayaran sedang diproses. Kami akan memberi tahu kamu setelah konfirmasi.');
        } else {
            session()->setFlashdata('error', 'Pembayaran gagal atau dibatalkan. Silakan coba lagi.');
        }

        return redirect()->to(base_url('bookings'));
    }

    // =========================================================================
    //  PRIVATE HELPERS
    // =========================================================================

    /**
     * Verifikasi signature_key dari Midtrans.
     * signature_key = SHA512(order_id + status_code + gross_amount + server_key)
     */
    private function _verifikasiSignature(array $notif): bool
    {
        $serverKey = env('MIDTRANS_SERVER_KEY', '');

        if (empty($serverKey)) {
            log_message('error', '[Midtrans] MIDTRANS_SERVER_KEY tidak dikonfigurasi');
            return false;
        }

        if (empty($notif['signature_key'])) {
            log_message('warning', '[Midtrans] signature_key tidak ada di payload');
            return false;
        }

        $dataToHash = ($notif['order_id'] ?? '')
                    . ($notif['status_code'] ?? '')
                    . ($notif['gross_amount'] ?? '')
                    . $serverKey;

        $expectedSignature = hash('sha512', $dataToHash);

        return hash_equals($expectedSignature, $notif['signature_key']);
    }
}