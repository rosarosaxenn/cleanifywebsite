<?php
// app/Controllers/ControllerBooking.php

namespace App\Controllers;

use App\Models\ModelBooking;
use App\Models\ModelPelanggan;
use App\Models\ModelCleaner;
use App\Models\ModelDetailBooking;
use App\Models\ModelLayanan;
use App\Models\ModelPembayaran;

class ControllerBooking extends BaseController
{
    public function index()
    {
        $modelBooking   = new ModelBooking();
        $modelPelanggan = new ModelPelanggan();
        $modelCleaner   = new ModelCleaner();
        $modelLayanan   = new ModelLayanan();

        $bookings = $modelBooking->getBookingWithDetail();

        foreach ($bookings as &$b) {
            $cleanerIds = json_decode($b['id_cleaner'] ?? '[]', true);
            $names = [];
            if (is_array($cleanerIds) && !empty($cleanerIds)) {
                foreach ($cleanerIds as $cid) {
                    $c = $modelCleaner->find($cid);
                    if ($c) $names[] = $c['nama_cleaner'];
                }
            } elseif (!empty($b['id_cleaner']) && !str_starts_with($b['id_cleaner'], '[')) {
                $c = $modelCleaner->find($b['id_cleaner']);
                if ($c) $names[] = $c['nama_cleaner'];
            }
            $b['nama_cleaner'] = !empty($names) ? implode(', ', $names) : '-';
        }
        unset($b);

        $data = [
            'booking'   => $bookings,
            'pelanggan' => $modelPelanggan->findAll(),
            'cleaner'   => $modelCleaner->findAll(),
            'layanan'   => $modelLayanan->findAll(),
            'statistik' => $modelBooking->getStatistik()
        ];

        return view('admin/dt_booking', $data);
    }

    public function updatedata()
    {
        date_default_timezone_set('Asia/Jakarta');
        $modelBooking    = new ModelBooking();
        $modelLayanan    = new ModelLayanan();
        $pelangganModel  = new ModelPelanggan();
        $pembayaranModel = new ModelPembayaran();

        $id      = $this->request->getVar('id_booking');
        $booking = $modelBooking->find($id);

        if (!$booking) {
            session()->setFlashdata('error', 'Data booking tidak ditemukan!');
            return redirect()->to(base_url('booking'));
        }

        $rules = [
            'id_pelanggan'    => 'required|is_not_unique[tbl_pelanggan.id_pelanggan]',
            'tanggal_booking' => 'required|valid_date',
            'jadwal_layanan'  => 'required|valid_date',
            'status'          => 'required|in_list[menunggu,diproses,selesai,batal]'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', 'Validasi gagal! Periksa kembali input Anda.');
            return redirect()->to(base_url('booking'))->withInput();
        }

        $statusBaru = $this->request->getPost('status');

        // ===== TAMBAH POIN SAAT SELESAI =====
        if ($statusBaru === 'selesai' && $booking['status'] !== 'selesai') {
            $totalHarga  = (float)($booking['total'] ?? 0);
            $poinDidapat = (int)floor($totalHarga / 200000);

            if ($poinDidapat > 0) {
                $modelBooking->update($id, ['poin_didapat' => $poinDidapat]);
                $pelanggan = $pelangganModel->find($booking['id_pelanggan']);
                $poinBaru  = ($pelanggan['poin'] ?? 0) + $poinDidapat;
                $pelangganModel->update($booking['id_pelanggan'], ['poin' => $poinBaru]);
            }
        }

        // ===== PROSES PEMBATALAN =====
        if ($statusBaru === 'batal' && $booking['status'] !== 'batal') {
            $pembayaran = $pembayaranModel->where('id_booking', $id)->first();

            if ($pembayaran && $pembayaran['status_bayar'] === 'lunas') {
                $dibatalkanOleh = $this->request->getPost('dibatalkan_oleh');

                if ($dibatalkanOleh === 'admin') {
                    $pembayaranModel->update($pembayaran['id_pembayaran'], [
                        'refund_status'   => 'sudah',
                        'refund_tanggal'  => date('Y-m-d H:i:s'),
                        'refund_catatan'  => 'Refund karena pembatalan dari admin',
                        'refund_notified' => 0
                    ]);
                    session()->setFlashdata('info', 'Booking dibatalkan oleh ADMIN. Dana akan diretur.');
                } elseif ($dibatalkanOleh === 'pelanggan') {
                    $pembayaranModel->update($pembayaran['id_pembayaran'], [
                        'refund_status'  => 'tidak',
                        'refund_tanggal' => date('Y-m-d H:i:s'),
                        'refund_catatan' => 'Pembatalan dari pelanggan, dana hangus sesuai kebijakan'
                    ]);
                    session()->setFlashdata('warning', '⚠️ Booking dibatalkan oleh PELANGGAN. Dana TIDAK DAPAT DIKEMBALIKAN!');
                }
            }

            $modelBooking->update($id, ['status' => 'batal']);
        }

        // ===== PROSES CLEANER =====
        $cleanerIds = $this->request->getPost('id_cleaner');

        if (is_array($cleanerIds) && !empty($cleanerIds)) {
            $cleanerIds = array_filter($cleanerIds, function ($cid) {
                return !empty($cid) && $cid > 0;
            });

            $jadwalLayanan = $this->request->getPost('jadwal_layanan');
            $namaBentrok   = $modelBooking->cekDoubleBookingCleaner($cleanerIds, $jadwalLayanan, (int)$id);

            if (!empty($namaBentrok)) {
                $namaList = implode(', ', $namaBentrok);
                session()->setFlashdata('error', "Cleaner berikut sudah memiliki booking pada tanggal tersebut: <strong>{$namaList}</strong>. Pilih cleaner lain atau ubah jadwal.");
                return redirect()->to(base_url('booking'));
            }

            $id_cleaner_simpan = json_encode(array_values($cleanerIds));
        } else {
            $id_cleaner_simpan = null;
        }

        $dataBooking = [
            'id_pelanggan'    => $this->request->getPost('id_pelanggan'),
            'id_cleaner'      => $id_cleaner_simpan,
            'tanggal_booking' => $this->request->getPost('tanggal_booking'),
            'jadwal_layanan'  => $this->request->getPost('jadwal_layanan'),
            'status'          => $this->request->getPost('status')
        ];

        // ===== PROSES DETAIL LAYANAN =====
        $id_layanan  = $this->request->getPost('id_layanan');
        $jumlah      = $this->request->getPost('jumlah');
        $detailItems = [];

        if ($id_layanan && is_array($id_layanan)) {
            foreach ($id_layanan as $key => $layananId) {
                if (!empty($layananId)) {
                    $layanan = $modelLayanan->find($layananId);
                    if ($layanan) {
                        $qty           = isset($jumlah[$key]) ? (int)$jumlah[$key] : 1;
                        $detailItems[] = [
                            'id_layanan' => $layananId,
                            'jumlah'     => $qty,
                            'harga'      => $layanan['harga']
                        ];
                    }
                }
            }
        }

        // ===== HITUNG TOTAL & DISKON =====
        $bookingLama = $modelBooking->find($id);
        $totalLama   = $bookingLama['total'] ?? 0;

        $totalAsli = 0;
        foreach ($detailItems as $item) {
            $totalAsli += $item['harga'] * $item['jumlah'];
        }

        $adaDiskon = ($totalLama < $totalAsli && $totalLama > 0);

        if ($modelBooking->updateBookingLengkap($id, $dataBooking, $detailItems, $adaDiskon, $totalLama)) {
            session()->setFlashdata('pesan', 'Data booking berhasil diperbarui!');
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui booking!');
        }

        return redirect()->to(base_url('booking'));
    }

    public function hapusdata()
    {
        $modelBooking = new ModelBooking();
        $id = $this->request->getVar('id_booking');

        $booking = $modelBooking->find($id);
        if (!$booking) {
            session()->setFlashdata('error', 'Data booking tidak ditemukan!');
            return redirect()->to(base_url('booking'));
        }

        if ($modelBooking->delete($id)) {
            session()->setFlashdata('pesan', 'Data booking berhasil dihapus!');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus booking!');
        }

        return redirect()->to(base_url('booking'));
    }

    public function getDetail($id_booking)
    {
        $detailModel = new ModelDetailBooking();
        $detail = $detailModel->getDetailByBooking($id_booking);
        return $this->response->setJSON($detail);
    }

    public function customer()
    {
        $pelangganId = session()->get('id_pelanggan');

        if (!$pelangganId) {
            return redirect()->to(base_url('login'));
        }

        $bookingModel   = new ModelBooking();
        $pelangganModel = new ModelPelanggan();
        $layananModel   = new ModelLayanan();
        $cleanerModel   = new ModelCleaner();

        $userData = $pelangganModel->find($pelangganId);
        if (!$userData) {
            return redirect()->to(base_url('login'));
        }

        $layananList = $layananModel->findAll();

        $bookings = $bookingModel
            ->select('
            tbl_booking.id_booking,
            tbl_booking.id_pelanggan,
            tbl_booking.id_cleaner,
            tbl_booking.tanggal_booking,
            tbl_booking.jadwal_layanan,
            tbl_booking.status,
            tbl_booking.total,
            tbl_layanan.id_layanan,
            tbl_layanan.nama_layanan,
            tbl_layanan.foto,
            tbl_layanan.harga as harga_layanan,
            tbl_detail_booking.jumlah,
            tbl_detail_booking.harga as total_harga_item
        ')
            ->join('tbl_detail_booking', 'tbl_detail_booking.id_booking = tbl_booking.id_booking')
            ->join('tbl_layanan', 'tbl_layanan.id_layanan = tbl_detail_booking.id_layanan')
            ->where('tbl_booking.id_pelanggan', $pelangganId)
            ->orderBy('tbl_booking.tanggal_booking', 'DESC')
            ->findAll();

        $db = \Config\Database::connect();
        $refundData = $db->table('tbl_pembayaran p')
            ->select('p.id_booking, p.refund_status')
            ->join('tbl_booking b', 'b.id_booking = p.id_booking')
            ->where('b.id_pelanggan', $pelangganId)
            ->get()
            ->getResultArray();

        $refundStatuses = [];
        foreach ($refundData as $rd) {
            $refundStatuses[$rd['id_booking']] = $rd['refund_status'];
        }

        // Setelah $refundStatuses dibentuk, tambahkan:
        $metodeBayarData = $db->table('tbl_pembayaran p')
            ->select('p.id_booking, p.metode_bayar, p.status_bayar')
            ->join('tbl_booking b', 'b.id_booking = p.id_booking')
            ->where('b.id_pelanggan', $pelangganId)
            ->get()
            ->getResultArray();

        $metodeBayarMap = [];
        foreach ($metodeBayarData as $md) {
            $metodeBayarMap[$md['id_booking']] = [
                'metode_bayar' => $md['metode_bayar'],
                'status_bayar' => $md['status_bayar'],
            ];
        }

        $groupedBookings = [];
        foreach ($bookings as $booking) {
            $id = $booking['id_booking'];

            if (!isset($groupedBookings[$id])) {
                $groupedBookings[$id] = [
                    'id_booking'      => $booking['id_booking'],
                    'id_pelanggan'    => $booking['id_pelanggan'],
                    'id_cleaner'      => $booking['id_cleaner'],
                    'tanggal_booking' => $booking['tanggal_booking'],
                    'jam_booking'     => $booking['jam_booking'] ?? date('H:i', strtotime($booking['tanggal_booking'])),
                    'jadwal_layanan'  => date('Y-m-d', strtotime($booking['jadwal_layanan'])),
                    'jam_layanan'     => date('H:i', strtotime($booking['jadwal_layanan'])),
                    'alamat'          => $booking['alamat'] ?? $userData['alamat'] ?? '',
                    'status'          => $booking['status'],
                    'total_harga'     => 0,
                    'layanan'         => [],
                    'nama_cleaner'    => null,
                    'id_layanan'      => $booking['id_layanan'],
                    'nama_layanan'    => $booking['nama_layanan'],
                    'foto'            => $booking['foto'],
                    'harga'           => $booking['harga_layanan'],
                    'refund_status'   => $refundStatuses[$id] ?? null,
                    'metode_bayar'    => $metodeBayarMap[$id]['metode_bayar'] ?? null,
                    'status_bayar'    => $metodeBayarMap[$id]['status_bayar'] ?? null,
                ];
            }

            $subtotal = ($booking['harga_layanan'] ?? 0) * ($booking['jumlah'] ?? 1);
            $groupedBookings[$id]['total_harga'] += $subtotal;

            $groupedBookings[$id]['layanan'][] = [
                'id_layanan'   => $booking['id_layanan'],
                'nama_layanan' => $booking['nama_layanan'],
                'foto'         => $booking['foto'],
                'harga'        => $booking['harga_layanan'],
                'jumlah'       => $booking['jumlah'] ?? 1,
                'subtotal'     => $subtotal,
            ];
        }

        foreach ($groupedBookings as $id => &$booking) {
            $cleanerIds = json_decode($booking['id_cleaner'] ?? '[]', true);
            $names = [];
            if (is_array($cleanerIds) && !empty($cleanerIds)) {
                foreach ($cleanerIds as $cid) {
                    $c = $cleanerModel->find($cid);
                    if ($c) $names[] = $c['nama_cleaner'];
                }
            }
            $booking['nama_cleaner'] = !empty($names) ? implode(', ', $names) : null;

            $bookingFromDb = $bookingModel->find($id);
            if ($bookingFromDb) {
                $booking['status'] = $bookingFromDb['status'];

                $totalAsli = 0;
                foreach ($booking['layanan'] as $item) {
                    $totalAsli += $item['subtotal'];
                }

                $totalSetelahDiskon       = (float)$bookingFromDb['total'];
                $booking['total_harga']   = $totalSetelahDiskon;
                $booking['rasio_diskon']  = ($totalAsli > 0) ? $totalSetelahDiskon / $totalAsli : 1;
                $booking['ada_diskon']    = ($totalSetelahDiskon < $totalAsli);
                $booking['jumlah_diskon'] = $totalAsli - $totalSetelahDiskon;
                $booking['persen_diskon'] = round((1 - $booking['rasio_diskon']) * 100);

                foreach ($booking['layanan'] as &$item) {
                    $item['harga_setelah_diskon']   = $item['harga'] * $booking['rasio_diskon'];
                    $item['subtotal_setelah_diskon'] = $item['subtotal'] * $booking['rasio_diskon'];
                }
                unset($item);
            }
        }
        unset($booking);

        $summary = [
            'total'    => count($groupedBookings),
            'menunggu' => 0,
            'diproses' => 0,
            'selesai'  => 0,
            'batal'    => 0,
        ];

        foreach ($groupedBookings as $b) {
            switch ($b['status']) {
                case 'menunggu':
                    $summary['menunggu']++;
                    break;
                case 'diproses':
                    $summary['diproses']++;
                    break;
                case 'selesai':
                    $summary['selesai']++;
                    break;
                case 'batal':
                    $summary['batal']++;
                    break;
            }
        }

        $data = [
            'bookings'    => array_values($groupedBookings),
            'summary'     => $summary,
            'user'        => $userData,
            'layananList' => $layananList,
            'title'       => 'Booking Saya',
        ];

        $refundBaru = $db->table('tbl_pembayaran p')
            ->select('p.id_pembayaran, p.jumlah_bayar, p.refund_tanggal, b.id_booking')
            ->join('tbl_booking b', 'b.id_booking = p.id_booking')
            ->where('b.id_pelanggan', $pelangganId)
            ->where('p.refund_status', 'sudah')
            ->where('p.refund_notified', 0)
            ->get()->getResultArray();

        if (!empty($refundBaru)) {
            foreach ($refundBaru as $r) {
                $db->table('tbl_pembayaran')
                    ->where('id_pembayaran', $r['id_pembayaran'])
                    ->update(['refund_notified' => 1]);
            }
            $data['refund_alerts'] = $refundBaru;
        }

        return view('user/f_booking', $data);
    }

    public function cancel($id)
    {
        $pelangganId = session()->get('id_pelanggan');
        $db = \Config\Database::connect();

        $pembayaran = $db->table('tbl_pembayaran')
            ->where('id_booking', $id)
            ->get()->getRowArray();

        if ($pembayaran) {
            $sudahLunas = ($pembayaran['status_bayar'] === 'lunas');
            $sudahTf    = ($pembayaran['metode_bayar'] === 'transfer' && !empty($pembayaran['bukti_transfer']));

            if ($sudahLunas || $sudahTf) {
                session()->setFlashdata('error', 'Booking tidak dapat dibatalkan karena pembayaran sudah diterima. Hubungi admin.');
                return redirect()->to(base_url('bookings'));
            }
        }

        $updated = $db->table('tbl_booking')
            ->where('id_booking', $id)
            ->where('id_pelanggan', $pelangganId)
            ->where('status !=', 'batal')
            ->update(['status' => 'batal']);

        if ($updated) {
            session()->setFlashdata('success', 'Booking berhasil dibatalkan.');
        } else {
            session()->setFlashdata('error', 'Gagal membatalkan booking.');
        }

        return redirect()->to(base_url('bookings'));
    }

    public function detail($id)
    {
        $pelangganId  = session()->get('id_pelanggan');
        $bookingModel = new ModelBooking();
        $detailModel  = new ModelDetailBooking();
        $cleanerModel = new ModelCleaner();

        $booking = $bookingModel
            ->select('tbl_booking.*, tbl_pelanggan.nama_pelanggan, tbl_pelanggan.no_hp, tbl_pelanggan.alamat')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
            ->where('tbl_booking.id_booking', $id)
            ->where('tbl_booking.id_pelanggan', $pelangganId)
            ->first();

        if (!$booking) {
            session()->setFlashdata('error', 'Booking tidak ditemukan!');
            return redirect()->to(base_url('bookings'));
        }

        $cleanerIds = json_decode($booking['id_cleaner'] ?? '[]', true);
        $names = [];
        if (is_array($cleanerIds) && !empty($cleanerIds)) {
            foreach ($cleanerIds as $cid) {
                $c = $cleanerModel->find($cid);
                if ($c) $names[] = $c['nama_cleaner'];
            }
        }
        $booking['nama_cleaner'] = !empty($names) ? implode(', ', $names) : null;

        $details = $detailModel
            ->select('tbl_detail_booking.*, tbl_layanan.nama_layanan, tbl_layanan.foto')
            ->join('tbl_layanan', 'tbl_layanan.id_layanan = tbl_detail_booking.id_layanan')
            ->where('tbl_detail_booking.id_booking', $id)
            ->findAll();

        $data = [
            'booking' => $booking,
            'details' => $details,
            'title'   => 'Booking Pelanggan'
        ];

        return view('user/f_booking', $data);
    }

    public function getDetailJson($id_booking)
    {
        $pelangganId     = session()->get('id_pelanggan');
        $cleanerModel    = new ModelCleaner();
        $bookingModel    = new ModelBooking();
        $detailModel     = new ModelDetailBooking();
        $pembayaranModel = new ModelPembayaran();
        $pembayaran      = $pembayaranModel->where('id_booking', $id_booking)->first();

        $booking = $bookingModel
            ->select('tbl_booking.*, tbl_pelanggan.alamat')
            ->join('tbl_cleaner', 'tbl_cleaner.id_cleaner = tbl_booking.id_cleaner', 'left')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_booking.id_pelanggan')
            ->where('tbl_booking.id_booking', $id_booking)
            ->where('tbl_booking.id_pelanggan', $pelangganId)
            ->first();

        if (!$booking) {
            return $this->response->setJSON(['success' => false, 'message' => 'Booking tidak ditemukan']);
        }

        $namaCleaner = null;
        $noHpCleaner = null;
        $cleanerIds  = json_decode($booking['id_cleaner'] ?? '[]', true);
        if (is_array($cleanerIds) && !empty($cleanerIds)) {
            $names = [];
            foreach ($cleanerIds as $cid) {
                $c = $cleanerModel->find($cid);
                if ($c) {
                    $names[] = $c['nama_cleaner'];
                    if (!$noHpCleaner) $noHpCleaner = $c['no_hp'] ?? null;
                }
            }
            $namaCleaner = !empty($names) ? implode(', ', $names) : null;
        }

        $details = $detailModel
            ->select('tbl_detail_booking.*, tbl_layanan.nama_layanan, tbl_layanan.harga')
            ->join('tbl_layanan', 'tbl_layanan.id_layanan = tbl_detail_booking.id_layanan')
            ->where('tbl_detail_booking.id_booking', $id_booking)
            ->findAll();

        $layananList = [];
        $totalAsli   = 0;
        foreach ($details as $d) {
            $subtotal     = $d['harga'] * $d['jumlah'];
            $totalAsli   += $subtotal;
            $layananList[] = [
                'nama_layanan' => $d['nama_layanan'],
                'harga'        => $d['harga'],
                'jumlah'       => $d['jumlah'],
                'subtotal'     => $subtotal
            ];
        }

        $totalSetelahDiskon = (float)$booking['total'];
        $adaDiskon          = ($totalAsli > 0 && ($totalAsli - $totalSetelahDiskon) > 0.01);
        $rasioDiskon        = ($totalAsli > 0) ? $totalSetelahDiskon / $totalAsli : 1;
        $persenDiskon       = $adaDiskon ? round((1 - $rasioDiskon) * 100) : 0;

        $statusLabel = match ($booking['status']) {
            'menunggu' => 'Menunggu',
            'diproses' => 'Diproses',
            'selesai'  => 'Selesai',
            'batal'    => 'Dibatalkan',
            default    => $booking['status']
        };

        return $this->response->setJSON([
            'success' => true,
            'booking' => [
                'id_booking'      => $booking['id_booking'],
                'status'          => $booking['status'],
                'status_label'    => $statusLabel,
                'tanggal_booking' => $booking['tanggal_booking'],
                'jam_booking'     => $booking['jam_booking'] ?? date('H:i', strtotime($booking['tanggal_booking'])),
                'jadwal_layanan'  => date('Y-m-d', strtotime($booking['jadwal_layanan'])),
                'jam_layanan'     => date('H:i', strtotime($booking['jadwal_layanan'])),
                'alamat'          => $booking['alamat'] ?? '',
                'total_harga'     => $totalSetelahDiskon,
                'total_asli'      => $totalAsli,
                'ada_diskon'      => $adaDiskon,
                'rasio_diskon'    => $rasioDiskon,
                'persen_diskon'   => $persenDiskon,
                'nama_cleaner'    => $namaCleaner,
                'no_cleaner'      => $noHpCleaner,
                'layanan'         => $layananList,
                'pembayaran'      => $pembayaran ? [
                    'id_pembayaran'  => $pembayaran['id_pembayaran'],
                    'metode_bayar'   => $pembayaran['metode_bayar'],
                    'tanggal_bayar'  => $pembayaran['tanggal_bayar'],
                    'jumlah_bayar'   => $pembayaran['jumlah_bayar'],
                    'bukti_transfer' => $pembayaran['bukti_transfer'] ?? null,
                ] : null,
            ]
        ]);
    }

    public function rebook()
    {
        $pelangganId = session()->get('id_pelanggan');
        if (!$pelangganId) return redirect()->to(base_url('login'));

        $idBookingLama    = $this->request->getPost('id_booking_lama');
        $tanggalBooking   = $this->request->getPost('tanggal_booking');
        $jamBooking       = $this->request->getPost('jam_booking');
        $metodePembayaran = $this->request->getPost('metode_pembayaran');
        $kodePromo        = $this->request->getPost('kode_promo');

        if (empty($idBookingLama) || empty($tanggalBooking) || empty($jamBooking) || empty($metodePembayaran)) {
            session()->setFlashdata('error', 'Mohon lengkapi semua data!');
            return redirect()->to(base_url('bookings'));
        }

        $detailModel     = new ModelDetailBooking();
        $bookingModel    = new ModelBooking();
        $pembayaranModel = new ModelPembayaran();

        $detailLama = $detailModel->where('id_booking', $idBookingLama)->findAll();
        if (empty($detailLama)) {
            session()->setFlashdata('error', 'Data layanan tidak ditemukan!');
            return redirect()->to(base_url('bookings'));
        }

        $totalAsli = 0;
        foreach ($detailLama as $d) {
            $totalAsli += $d['harga'] * $d['jumlah'];
        }

        $pelangganModel = new ModelPelanggan();
        $pelanggan      = $pelangganModel->find($pelangganId);

        [$diskonPersen, $totalSetelahDiskon, $kodePromo, $jenis_diskon] =
            $this->_hitungDiskon($totalAsli, $pelanggan, $this->request->getPost('kode_promo'), $this->request->getPost('pakai_reward') == '1');

        if ($diskonPersen === null) {
            // _hitungDiskon sudah set flashdata error
            return redirect()->back()->withInput();
        }

        $buktiTransfer = null;
        if ($metodePembayaran === 'transfer') {
            $buktiTransfer = $this->_uploadBuktiTransfer($pelangganId);
            if ($buktiTransfer === false) {
                return redirect()->to(base_url('bookings'));
            }
        }

        $datetimeBooking = $tanggalBooking . ' ' . $jamBooking;
        $pakaiReward     = $this->request->getPost('pakai_reward') == '1';

        $dataBooking = [
            'id_pelanggan'    => $pelangganId,
            'id_cleaner'      => null,
            'tanggal_booking' => date('Y-m-d H:i:s'),
            'jadwal_layanan'  => $datetimeBooking,
            'status'          => 'menunggu',
            'total'           => $totalSetelahDiskon,
            'jenis_diskon'    => $jenis_diskon,
            'diskon_persen'   => $diskonPersen,
        ];

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $inserted = $db->table('tbl_booking')->insert($dataBooking);
            if (!$inserted) throw new \Exception('Gagal insert booking');

            $newBookingId = $db->insertID();

            foreach ($detailLama as $d) {
                if (!$detailModel->insert([
                    'id_booking' => $newBookingId,
                    'id_layanan' => $d['id_layanan'],
                    'jumlah'     => $d['jumlah'],
                    'harga'      => $d['harga'],
                ])) throw new \Exception('Gagal insert detail layanan');
            }

            // ===== MIDTRANS: buat transaksi jika metode online =====
            if ($metodePembayaran === 'midtrans') {
                $midtransResult = $this->_buatTransaksiMidtrans($newBookingId, $totalSetelahDiskon, $pelanggan, $detailLama);
                $snapToken = $midtransResult['token'];
                $orderId   = $midtransResult['order_id'];


                if (!$pembayaranModel->insert([
                    'id_booking'     => $newBookingId,
                    'metode_bayar'   => 'midtrans',
                    'tanggal_bayar'  => date('Y-m-d H:i:s'),
                    'jumlah_bayar'   => $totalSetelahDiskon,
                    'bukti_transfer' => null,
                    'status_bayar'   => 'belum_bayar',
                    'kode_promo'     => $kodePromo !== '' ? $kodePromo : null,
                    'midtrans_token' => $snapToken,
                    'order_id'       => $orderId,
                ])) throw new \Exception('Gagal insert pembayaran');

                $db->transComplete();

                if ($db->transStatus()) {
                    if ($pakaiReward) {
                        $poinSisa = ((int)($pelanggan['poin'] ?? 0)) - 5;
                        $pelangganModel->update($pelangganId, ['poin' => $poinSisa]);
                    }
                    // Kembalikan snap_token ke session agar view bisa membuka Snap popup
                    session()->setFlashdata('midtrans_token', $snapToken);
                    session()->setFlashdata('snap_booking_id', $newBookingId);
                    return redirect()->to(base_url('bookings'));
                }
            } else {
                // Transfer manual atau cash
                if (!$pembayaranModel->insert([
                    'id_booking'     => $newBookingId,
                    'metode_bayar'   => $metodePembayaran,
                    'tanggal_bayar'  => date('Y-m-d H:i:s'),
                    'jumlah_bayar'   => $totalSetelahDiskon,
                    'bukti_transfer' => $buktiTransfer,
                    'status_bayar'   => ($metodePembayaran === 'transfer') ? 'lunas' : 'belum_bayar',
                    'kode_promo'     => $kodePromo !== '' ? $kodePromo : null,
                ])) throw new \Exception('Gagal insert pembayaran');

                $db->transComplete();

                if ($db->transStatus()) {
                    if ($pakaiReward) {
                        $poinSisa = ((int)($pelanggan['poin'] ?? 0)) - 5;
                        $pelangganModel->update($pelangganId, ['poin' => $poinSisa]);
                    }
                    $msg = 'Booking berhasil dibuat!';
                    if ($diskonPersen > 0) $msg .= " Diskon {$diskonPersen}% diterapkan.";
                    session()->setFlashdata('success', $msg);
                    return redirect()->to('/bookings');
                }
            }
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Rebook error: ' . $e->getMessage());
            session()->setFlashdata('error', 'Gagal membuat booking: ' . $e->getMessage());
        }

        return redirect()->to(base_url('bookings'));
    }

    public function createBooking()
    {
        $pelangganId = session()->get('id_pelanggan');

        if (!$pelangganId) {
            return redirect()->to(base_url('login'));
        }

        $rules = [
            'id_layanan'      => 'required|is_not_unique[tbl_layanan.id_layanan]',
            'jumlah'          => 'required|numeric|greater_than[0]',
            'tanggal_booking' => 'required|valid_date',
            'jam_booking'     => 'required',
            'alamat'          => 'required|min_length[5]'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', 'Mohon lengkapi semua data booking!');
            return redirect()->to(base_url('bookings'));
        }

        $id_layanan = $this->request->getPost('id_layanan');
        $jumlah     = (int)$this->request->getPost('jumlah');
        $tanggal    = $this->request->getPost('tanggal_booking');
        $jam        = $this->request->getPost('jam_booking');

        $datetimeBooking = $tanggal . ' ' . $jam;

        $layananModel = new ModelLayanan();
        $layanan      = $layananModel->find($id_layanan);

        if (!$layanan) {
            session()->setFlashdata('error', 'Layanan tidak ditemukan!');
            return redirect()->to(base_url('bookings'));
        }

        $totalHarga = $layanan['harga'] * $jumlah;

        $bookingModel = new ModelBooking();
        $detailModel  = new ModelDetailBooking();

        $dataBooking = [
            'id_pelanggan'    => $pelangganId,
            'id_cleaner'      => null,
            'tanggal_booking' => $datetimeBooking,
            'jadwal_layanan'  => $datetimeBooking,
            'status'          => 'diproses',
            'total'           => $totalHarga
        ];

        $db = \Config\Database::connect();
        $db->transStart();

        if (!$bookingModel->insert($dataBooking)) {
            $db->transRollback();
            session()->setFlashdata('error', 'Gagal membuat booking!');
            return redirect()->to(base_url('bookings'));
        }

        $id_booking = $bookingModel->insertID();

        $detailModel->insert([
            'id_booking' => $id_booking,
            'id_layanan' => $id_layanan,
            'jumlah'     => $jumlah,
            'harga'      => $layanan['harga']
        ]);

        $pembayaranModel = new ModelPembayaran();
        $pembayaranModel->insert([
            'id_booking'    => $id_booking,
            'metode_bayar'  => 'cash',
            'tanggal_bayar' => date('Y-m-d H:i:s'),
            'jumlah_bayar'  => $totalHarga,
            'status_bayar'  => 'belum_bayar',
            'kode_promo'    => null,
        ]);

        $db->transComplete();

        if ($db->transStatus()) {
            session()->setFlashdata('success', 'Booking berhasil dibuat!');
        } else {
            session()->setFlashdata('error', 'Gagal membuat booking!');
        }

        return redirect()->to(base_url('bookings'));
    }

    public function store_multiple()
    {
        date_default_timezone_set('Asia/Jakarta');
        if (!session()->get('id_pelanggan')) {
            log_message('error', 'store_multiple: session id_pelanggan kosong');
            return redirect()->to('/login')->with('error', 'Sesi habis, silakan login ulang');
        }

        $pelangganId = session()->get('id_pelanggan');

        $layananIds       = $this->request->getPost('layanan_id');
        $tanggal          = $this->request->getPost('tanggal_booking');
        $waktu            = $this->request->getPost('waktu');
        $metodePembayaran = $this->request->getPost('metode_pembayaran');
        $kodePromo        = $this->request->getPost('kode_promo');

        // ===== VALIDASI INPUT DASAR =====
        if (empty($layananIds) || !is_array($layananIds)) {
            session()->setFlashdata('error', 'Pilih minimal 1 layanan');
            return redirect()->back();
        }

        if (empty($tanggal) || empty($waktu)) {
            session()->setFlashdata('error', 'Tanggal dan waktu harus diisi');
            return redirect()->back();
        }

        if (empty($metodePembayaran)) {
            session()->setFlashdata('error', 'Pilih metode pembayaran');
            return redirect()->back();
        }

        // ===== KUMPULKAN DATA LAYANAN =====
        $layananModel = new ModelLayanan();
        $totalHarga   = 0;
        $layananData  = [];

        foreach ($layananIds as $id_layanan) {
            $layanan = $layananModel->find($id_layanan);
            if ($layanan) {
                $totalHarga   += $layanan['harga'];
                $layananData[] = [
                    'id_layanan'   => $id_layanan,
                    'nama_layanan' => $layanan['nama_layanan'],
                    'harga'        => $layanan['harga']
                ];
            } else {
                log_message('error', 'Layanan tidak ditemukan: ' . $id_layanan);
            }
        }

        if (empty($layananData)) {
            session()->setFlashdata('error', 'Layanan tidak valid');
            return redirect()->back();
        }

        // ===== HITUNG DISKON =====
        $pelangganModel = new ModelPelanggan();
        $pelanggan      = $pelangganModel->find($pelangganId);
        $pakaiReward    = $this->request->getPost('pakai_reward') == '1';

        [$diskonPersen, $totalSetelahDiskon, $kodePromo, $jenis_diskon] =
            $this->_hitungDiskon($totalHarga, $pelanggan, $kodePromo, $pakaiReward);

        if ($diskonPersen === null) {
            return redirect()->back()->withInput();
        }

        // ===== UPLOAD BUKTI TRANSFER (jika transfer manual) =====
        $buktiTransfer = null;
        if ($metodePembayaran === 'transfer') {
            $buktiTransfer = $this->_uploadBuktiTransfer($pelangganId);
            if ($buktiTransfer === false) {
                return redirect()->back()->withInput();
            }
        }

        // ===== SIMPAN KE DATABASE =====
        $jadwalMulai = $tanggal . ' ' . $waktu;

        $dataBooking = [
            'id_pelanggan'    => $pelangganId,
            'id_cleaner'      => null,
            'tanggal_booking' => date('Y-m-d H:i:s'),
            'jadwal_layanan'  => $jadwalMulai,
            'status'          => 'menunggu',
            'total'           => $totalSetelahDiskon,
            'jenis_diskon'    => $jenis_diskon,
            'diskon_persen'   => $diskonPersen,
        ];

        $detailModel     = new ModelDetailBooking();
        $pembayaranModel = new ModelPembayaran();

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $inserted = $db->table('tbl_booking')->insert($dataBooking);
            if (!$inserted) {
                $dbErr = $db->error();
                throw new \Exception('Gagal insert booking: ' . $dbErr['message']);
            }

            $bookingId = $db->insertID();

            foreach ($layananData as $layanan) {
                $detailData = [
                    'id_booking' => $bookingId,
                    'id_layanan' => $layanan['id_layanan'],
                    'jumlah'     => 1,
                    'harga'      => $layanan['harga']
                ];
                if (!$detailModel->insert($detailData)) {
                    throw new \Exception('Gagal insert detail: ' . json_encode($detailModel->errors()));
                }
            }

            // ========== MIDTRANS ONLINE PAYMENT ==========
            if ($metodePembayaran === 'midtrans') {
                $midtransResult = $this->_buatTransaksiMidtrans($bookingId, $totalSetelahDiskon, $pelanggan, $layananData);
                $snapToken = $midtransResult['token'];
                $orderId   = $midtransResult['order_id'];

                $pembayaranData = [
                    'id_booking'     => $bookingId,
                    'metode_bayar'   => 'midtrans',
                    'tanggal_bayar'  => date('Y-m-d H:i:s'),
                    'jumlah_bayar'   => $totalSetelahDiskon,
                    'bukti_transfer' => null,
                    'status_bayar'   => 'belum_bayar',   // akan diupdate via webhook
                    'kode_promo'     => $kodePromo !== '' ? $kodePromo : null,
                    'midtrans_token'     => $snapToken,       // simpan token Snap
                    'order_id'       => $orderId,
                ];

                if (!$pembayaranModel->insert($pembayaranData)) {
                    throw new \Exception('Gagal insert pembayaran: ' . json_encode($pembayaranModel->errors()));
                }

                $db->transComplete();

                if ($db->transStatus()) {
                    if ($pakaiReward) {
                        $poinSisa = ((int)($pelanggan['poin'] ?? 0)) - 5;
                        $pelangganModel->update($pelangganId, ['poin' => $poinSisa]);
                    }
                    // Simpan snap_token ke session → view akan membuka Snap popup
                    session()->setFlashdata('midtrans_token', $snapToken);
                    session()->setFlashdata('snap_booking_id', $bookingId);
                    $msg = 'Booking berhasil! Silakan selesaikan pembayaran.';
                    if ($diskonPersen > 0) $msg .= " Diskon {$diskonPersen}% diterapkan.";
                    session()->setFlashdata('success', $msg);
                    return redirect()->to('/bookings');
                }
            }
            // ========== CASH / TRANSFER MANUAL ==========
            else {
                $pembayaranData = [
                    'id_booking'     => $bookingId,
                    'metode_bayar'   => $metodePembayaran,
                    'tanggal_bayar'  => date('Y-m-d H:i:s'),
                    'jumlah_bayar'   => $totalSetelahDiskon,
                    'bukti_transfer' => $buktiTransfer,
                    'status_bayar'   => ($metodePembayaran === 'transfer') ? 'lunas' : 'belum_bayar',
                    'kode_promo'     => $kodePromo !== '' ? $kodePromo : null
                ];

                if (!$pembayaranModel->insert($pembayaranData)) {
                    throw new \Exception('Gagal insert pembayaran: ' . json_encode($pembayaranModel->errors()));
                }

                $db->transComplete();

                if ($db->transStatus()) {
                    if ($pakaiReward) {
                        $poinSisa = ((int)($pelanggan['poin'] ?? 0)) - 5;
                        $pelangganModel->update($pelangganId, ['poin' => $poinSisa]);
                    }
                    $msg = 'Booking berhasil dibuat!';
                    if ($diskonPersen > 0) $msg .= " Diskon {$diskonPersen}% diterapkan.";
                    session()->setFlashdata('success', $msg);
                    return redirect()->to('/bookings');
                }
            }
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Booking error: ' . $e->getMessage());
            session()->setFlashdata('error', 'Gagal membuat booking: ' . $e->getMessage());
            return redirect()->to('/bookings');
        }
    }

    public function struk_pdf($id_booking)
    {
        $bookingModel    = new ModelBooking();
        $pembayaranModel = new ModelPembayaran();
        $pelangganModel  = new ModelPelanggan();

        $booking = $bookingModel->find($id_booking);
        if (!$booking) {
            return redirect()->to('bookings')->with('error', 'Booking tidak ditemukan.');
        }

        if ($booking['id_pelanggan'] != session()->get('id_pelanggan')) {
            return redirect()->to('bookings')->with('error', 'Akses ditolak.');
        }

        $pelanggan  = $pelangganModel->find($booking['id_pelanggan']);
        $pembayaran = $pembayaranModel->where('id_booking', $id_booking)->first();

        $db      = \Config\Database::connect();
        $layanan = $db->table('tbl_detail_booking AS bd')
            ->select('bd.*, l.nama_layanan, l.harga, (bd.jumlah * l.harga) AS subtotal')
            ->join('tbl_layanan l', 'l.id_layanan = bd.id_layanan')
            ->where('bd.id_booking', $id_booking)
            ->get()->getResultArray();

        $totalBayar  = (float)($booking['total'] ?? 0);
        $adaDiskon   = false;
        $rasio       = $adaDiskon ? ($booking['rasio_diskon'] ?? 0.8) : 1;
        $totalAsli   = $adaDiskon ? round($totalBayar / $rasio) : $totalBayar;
        $totalDiskon = $totalAsli - $totalBayar;
        $persen      = $adaDiskon ? round((1 - $rasio) * 100) : 0;

        $statusLabel = match ($booking['status'] ?? '') {
            'menunggu' => 'Menunggu',
            'diproses' => 'Diproses',
            'selesai'  => 'Selesai',
            'batal'    => 'Dibatalkan',
            default    => ucfirst($booking['status'] ?? '-')
        };
        $statusColor = match ($booking['status'] ?? '') {
            'selesai' => '#22c55e',
            'batal'   => '#ef4444',
            default   => '#f59e0b'
        };

        $tanggalBooking = isset($booking['tanggal_booking'])
            ? date('d M Y', strtotime($booking['tanggal_booking'])) : '-';
        $jamBooking     = isset($booking['tanggal_booking'])
            ? date('H:i', strtotime($booking['tanggal_booking'])) . ' WIB' : '-';
        $jadwalLayanan  = isset($booking['jadwal_layanan'])
            ? date('d M Y', strtotime($booking['jadwal_layanan'])) : '-';
        $jamLayanan     = isset($booking['jadwal_layanan'])
            ? date('H:i', strtotime($booking['jadwal_layanan'])) . ' WIB' : '-';
        $tanggalBayar   = ($pembayaran && !empty($pembayaran['tanggal_bayar']))
            ? date('d M Y, H:i', strtotime($pembayaran['tanggal_bayar'])) . ' WIB' : '-';

        return view('user/f_struk_pdf', [
            'booking'        => $booking,
            'pelanggan'      => $pelanggan,
            'pembayaran'     => $pembayaran,
            'layanan'        => $layanan,
            'totalBayar'     => $totalBayar,
            'totalAsli'      => $totalAsli,
            'totalDiskon'    => $totalDiskon,
            'adaDiskon'      => $adaDiskon,
            'statusLabel'    => $statusLabel,
            'statusColor'    => $statusColor,
            'tanggalBooking' => $tanggalBooking,
            'jamBooking'     => $jamBooking,
            'jadwalLayanan'  => $jadwalLayanan,
            'jamLayanan'     => $jamLayanan,
            'tanggalBayar'   => $tanggalBayar,
            'persen'         => $persen,
        ]);
    }

    public function cekPromo()
    {
        $pelangganId = session()->get('id_pelanggan');
        if (!$pelangganId) {
            return $this->response->setJSON(['valid' => false, 'pesan' => 'Silakan login terlebih dahulu']);
        }

        $kode = strtoupper(trim($this->request->getPost('kode_promo') ?? ''));

        if ($kode !== 'CLEANIFY26') {
            return $this->response->setJSON(['valid' => false, 'pesan' => 'Kode promo tidak valid.']);
        }

        $pelangganModel = new ModelPelanggan();
        $pelanggan      = $pelangganModel->find($pelangganId);
        $noHp           = $pelanggan['no_hp'] ?? '';

        $db         = \Config\Database::connect();
        $sudahPakai = $db->table('tbl_pembayaran p')
            ->join('tbl_booking b', 'b.id_booking = p.id_booking')
            ->join('tbl_pelanggan pl', 'pl.id_pelanggan = b.id_pelanggan')
            ->where('pl.no_hp', $noHp)
            ->where('p.kode_promo', 'CLEANIFY26')
            ->countAllResults();

        if ($sudahPakai > 0) {
            return $this->response->setJSON([
                'valid' => false,
                'pesan' => 'Kode promo CLEANIFY26 hanya bisa digunakan 1x'
            ]);
        }

        return $this->response->setJSON([
            'valid'  => true,
            'pesan'  => 'Kode promo berhasil! Diskon 20% diterapkan.',
            'diskon' => 20
        ]);
    }

    public function cekReward()
    {
        $pelangganId = session()->get('id_pelanggan');
        if (!$pelangganId) {
            return $this->response->setJSON(['valid' => false, 'pesan' => 'Silakan login terlebih dahulu']);
        }

        $pelangganModel = new ModelPelanggan();
        $pelanggan      = $pelangganModel->find($pelangganId);
        $poin           = (int) ($pelanggan['poin'] ?? 0);

        if ($poin < 5) {
            return $this->response->setJSON([
                'valid' => false,
                'pesan' => "Poin kamu {$poin}, belum cukup. Minimal 5 poin.",
            ]);
        }

        return $this->response->setJSON([
            'valid'  => true,
            'pesan'  => "Poin kamu {$poin}. Tukar 5 poin untuk diskon 10%!",
            'diskon' => 10,
            'poin'   => $poin,
        ]);
    }

    public function cekKetersediaanCleaner()
    {
        $jadwal    = $this->request->getPost('jadwal_layanan');
        $idBooking = $this->request->getPost('id_booking');

        if (empty($jadwal)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Jadwal tidak boleh kosong'
            ]);
        }

        $db = \Config\Database::connect();

        $semuaCleaner = $db->table('tbl_cleaner')->get()->getResultArray();

        $jadwalDt   = new \DateTime($jadwal);
        $batasAwal  = (clone $jadwalDt)->modify('-2 hours')->format('Y-m-d H:i:s');
        $batasTutup = (clone $jadwalDt)->modify('+2 hours')->format('Y-m-d H:i:s');

        $bookingBentrok = $db->table('tbl_booking')
            ->select('id_booking, id_cleaner, jadwal_layanan, status')
            ->where('jadwal_layanan >=', $batasAwal)
            ->where('jadwal_layanan <=', $batasTutup)
            ->whereIn('status', ['menunggu', 'diproses'])
            ->where('id_booking !=', (int)$idBooking)
            ->get()
            ->getResultArray();

        $cleanerSibuk = [];
        foreach ($bookingBentrok as $b) {
            $ids = json_decode($b['id_cleaner'] ?? '[]', true);
            if (!is_array($ids)) {
                $ids = [intval($b['id_cleaner'])];
            }
            foreach ($ids as $cid) {
                if (!$cid) continue;
                if (!isset($cleanerSibuk[$cid])) $cleanerSibuk[$cid] = [];
                $cleanerSibuk[$cid][] = [
                    'id_booking'     => $b['id_booking'],
                    'jadwal_layanan' => date('d M Y, H:i', strtotime($b['jadwal_layanan'])),
                    'status'         => $b['status'],
                ];
            }
        }

        $result = [];
        foreach ($semuaCleaner as $c) {
            $cid      = $c['id_cleaner'];
            $sibuk    = isset($cleanerSibuk[$cid]);
            $result[] = [
                'id_cleaner'      => $cid,
                'nama_cleaner'    => $c['nama_cleaner'],
                'tersedia'        => !$sibuk,
                'booking_bentrok' => $sibuk ? $cleanerSibuk[$cid] : [],
            ];
        }

        return $this->response->setJSON([
            'success' => true,
            'cleaner' => $result,
            'jadwal'  => date('d M Y, H:i', strtotime($jadwal)),
        ]);
    }

    // =========================================================================
    //  MIDTRANS — Ambil Snap Token yang sudah tersimpan di DB
    //  Dipanggil via AJAX dari f_booking.php saat user klik tombol "Bayar"
    // =========================================================================

    /**
     * GET /bookings/snap-token/{id_booking}
     * Mengembalikan snap_token yang tersimpan di tbl_pembayaran untuk
     * booking yang belum lunas (metode midtrans). Dipakai oleh frontend
     * untuk membuka ulang Snap popup tanpa membuat transaksi baru.
     */
    public function getSnapToken($id_booking)
    {
        $pelangganId = session()->get('id_pelanggan');
        if (!$pelangganId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $db         = \Config\Database::connect();
        $pembayaran = $db->table('tbl_pembayaran p')
            ->select('p.midtrans_token, p.status_bayar')
            ->join('tbl_booking b', 'b.id_booking = p.id_booking')
            ->where('p.id_booking', $id_booking)
            ->where('b.id_pelanggan', $pelangganId)
            ->where('p.metode_bayar', 'midtrans')
            ->get()->getRowArray();

        if (!$pembayaran || empty($pembayaran['midtrans_token'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Token tidak ditemukan.']);
        }

        if ($pembayaran['status_bayar'] === 'lunas') {
            return $this->response->setJSON(['success' => false, 'message' => 'Pembayaran sudah lunas.']);
        }

        return $this->response->setJSON([
            'success'    => true,
            'midtrans_token' => $pembayaran['midtrans_token'],
        ]);
    }

    public function cekStatusPembayaran($id_booking)
    {
        $pelangganId = session()->get('id_pelanggan');
        $db = \Config\Database::connect();

        $pembayaran = $db->table('tbl_pembayaran')
            ->where('id_booking', $id_booking)
            ->get()->getRowArray();

        if (!$pembayaran || empty($pembayaran['order_id'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data pembayaran tidak ditemukan']);
        }

        $serverKey    = env('MIDTRANS_SERVER_KEY', '');
        $isProduction = (bool) env('MIDTRANS_IS_PRODUCTION', false);
        $baseUrl      = $isProduction
            ? 'https://api.midtrans.com/v2/'
            : 'https://api.sandbox.midtrans.com/v2/';

        $result = $this->_midtransGet($baseUrl . $pembayaran['order_id'] . '/status', $serverKey);

        $status = $result['transaction_status'] ?? null;
        $fraud  = $result['fraud_status'] ?? 'accept';

        if (($status === 'capture' && $fraud === 'accept') || $status === 'settlement') {
            $db->table('tbl_pembayaran')->where('id_booking', $id_booking)
                ->update(['status_bayar' => 'lunas']);
            $db->table('tbl_booking')->where('id_booking', $id_booking)
                ->update(['status' => 'diproses']);

            return $this->response->setJSON(['success' => true, 'status' => 'lunas']);
        } elseif (in_array($status, ['cancel', 'deny', 'expire'])) {
            $db->table('tbl_pembayaran')->where('id_booking', $id_booking)
                ->update(['status_bayar' => 'gagal']);

            return $this->response->setJSON(['success' => true, 'status' => 'gagal']);
        }

        return $this->response->setJSON(['success' => true, 'status' => $status ?? 'pending']);
    }
    // =========================================================================
    //  PRIVATE HELPERS
    // =========================================================================

    /**
     * Hitung diskon dari kode promo atau reward.
     * Mengembalikan array [$diskonPersen, $totalSetelahDiskon, $kodePromo, $jenis_diskon]
     * atau [null, null, null, null] jika ada error (flashdata sudah di-set).
     */
    private function _hitungDiskon(float $totalAsli, array $pelanggan, ?string $kodePromoInput, bool $pakaiReward): array
    {
        $kodePromo    = strtoupper(trim($kodePromoInput ?? ''));
        $diskonPersen = 0;
        $total        = $totalAsli;
        $jenis_diskon = null;

        if ($kodePromo !== '' && $pakaiReward) {
            session()->setFlashdata('error', 'Tidak bisa menggunakan kode promo dan reward sekaligus.');
            return [null, null, null, null];
        }

        if ($kodePromo === 'CLEANIFY26') {
            $noHp       = $pelanggan['no_hp'] ?? '';
            $db         = \Config\Database::connect();
            $sudahPakai = $db->table('tbl_pembayaran p')
                ->join('tbl_booking b', 'b.id_booking = p.id_booking')
                ->join('tbl_pelanggan pl', 'pl.id_pelanggan = b.id_pelanggan')
                ->where('pl.no_hp', $noHp)
                ->where('p.kode_promo', 'CLEANIFY26')
                ->countAllResults();

            if ($sudahPakai > 0) {
                session()->setFlashdata('error', 'Kode promo CLEANIFY26 hanya bisa digunakan 1x');
                return [null, null, null, null];
            }

            $diskonPersen = 20;
            $total        = $totalAsli * 0.8;
            $jenis_diskon = 'first_order';
        } elseif ($kodePromo !== '') {
            session()->setFlashdata('error', 'Kode promo tidak valid.');
            return [null, null, null, null];
        }

        if ($pakaiReward) {
            $poin = (int)($pelanggan['poin'] ?? 0);
            if ($poin < 5) {
                session()->setFlashdata('error', 'Poin tidak cukup. Minimal 5 poin untuk tukar reward.');
                return [null, null, null, null];
            }
            $diskonPersen = 10;
            $total        = $totalAsli * 0.9;
            $jenis_diskon = 'reward';
        }

        return [$diskonPersen, $total, $kodePromo, $jenis_diskon];
    }

    /**
     * Upload bukti transfer.
     * Mengembalikan nama file jika berhasil, atau false jika gagal (flashdata sudah di-set).
     */
    private function _uploadBuktiTransfer(int $pelangganId)
    {
        $file = $this->request->getFile('bukti_transfer');

        if (!$file || !$file->isValid()) {
            session()->setFlashdata('error', 'Silakan upload bukti transfer!');
            return false;
        }

        $validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($file->getMimeType(), $validTypes)) {
            session()->setFlashdata('error', 'Format file harus JPG atau PNG');
            return false;
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            session()->setFlashdata('error', 'Ukuran file maksimal 2MB');
            return false;
        }

        $newName = 'bukti_' . time() . '_' . $pelangganId . '.' . $file->getExtension();
        $file->move('uploads/bukti_transfer', $newName);
        return $newName;
    }

    /**
     * Membuat transaksi Midtrans Snap dan mengembalikan snap_token.
     * Melempar Exception jika gagal.
     *
     * @param int   $bookingId        ID booking yang baru dibuat
     * @param float $totalBayar       Total setelah diskon
     * @param array $pelanggan        Data pelanggan dari DB
     * @param array $layananData      Array item layanan [['nama_layanan', 'harga', ...]]
     * @return string                 Snap token dari Midtrans
     */
    /**
     * HTTP POST ke Midtrans API menggunakan cURL.
     */
    /**
     * HTTP POST ke Midtrans API menggunakan cURL.
     */
    private function _midtransPost(string $url, string $serverKey, array $payload): array
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
                'Authorization: Basic ' . base64_encode($serverKey . ':'),
            ],
            CURLOPT_TIMEOUT => 30,
        ]);

        $result = curl_exec($ch);
        $errno  = curl_errno($ch);
        $error  = curl_error($ch);
        curl_close($ch);

        if ($errno) {
            throw new \Exception('cURL error saat menghubungi Midtrans: ' . $error);
        }

        return json_decode($result, true) ?? [];
    }

    private function _buatTransaksiMidtrans(int $bookingId, float $totalBayar, array $pelanggan, array $layananData): array
    {
        // Load konfigurasi Midtrans dari .env atau config
        $serverKey     = env('MIDTRANS_SERVER_KEY', '');
        $isProduction  = (bool) env('MIDTRANS_IS_PRODUCTION', false);

        if (empty($serverKey)) {
            throw new \Exception('MIDTRANS_SERVER_KEY belum dikonfigurasi di .env');
        }

        // Susun item details untuk Midtrans
        $itemDetails = [];
        foreach ($layananData as $l) {
            $itemDetails[] = [
                'id'       => $l['id_layanan'] ?? 'layanan',
                'price'    => (int) round($l['harga']),
                'quantity' => (int) ($l['jumlah'] ?? 1),
                'name'     => substr($l['nama_layanan'] ?? 'Layanan', 0, 50),
            ];
        }

        // Hitung ulang total dari item — pastikan cocok dengan gross_amount
        $totalItem = 0;
        foreach ($itemDetails as $item) {
            $totalItem += $item['price'] * $item['quantity'];
        }

        // Jika ada selisih karena diskon, tambahkan item diskon
        $selisih = (int) round($totalItem - $totalBayar);
        if ($selisih > 0) {
            $itemDetails[] = [
                'id'       => 'diskon',
                'price'    => -$selisih,
                'quantity' => 1,
                'name'     => 'Diskon',
            ];
        }

        // Buat order_id unik
        $orderId = 'CLEANIFY-' . $bookingId . '-' . time();

        $payload = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) round($totalBayar),
            ],
            'item_details'    => $itemDetails,
            'customer_details' => [
                'first_name' => $pelanggan['nama_pelanggan'] ?? 'Pelanggan',
                'phone'      => $pelanggan['no_hp'] ?? '',
            ],
            'callbacks' => [
                'finish' => base_url('bookings'),
            ],
        ];

        $snapUrl = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $response = $this->_midtransPost($snapUrl, $serverKey, $payload);

        if (empty($response['token'])) {
            log_message('error', 'Midtrans response: ' . json_encode($response));
            throw new \Exception('Gagal mendapatkan Snap token dari Midtrans: ' . ($response['error_messages'][0] ?? 'Unknown error'));
        }

        return [
            'token'    => $response['token'],
            'order_id' => $orderId,
        ];
    }

    private function _midtransGet(string $url, string $serverKey): array
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Accept: application/json',
                'Authorization: Basic ' . base64_encode($serverKey . ':'),
            ],
            CURLOPT_TIMEOUT => 30,
        ]);

        $result = curl_exec($ch);
        curl_close($ch);

        return json_decode($result, true) ?? [];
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
