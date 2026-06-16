<?php
// app/Models/ModelPembayaran.php

namespace App\Models;

use CodeIgniter\Model;

class ModelPembayaran extends Model
{
    protected $table = 'tbl_pembayaran';
    protected $primaryKey = 'id_pembayaran';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_booking',
        'metode_bayar',
        'tanggal_bayar',
        'jumlah_bayar',
        'bukti_transfer',
        'status_bayar',
        'kode_promo',
        'midtrans_token',
        'midtrans_order_id',
        'refund_status',
        'refund_tanggal',
        'refund_catatan',
        'refund_notified',
    ];

    // Optional: tambahkan validation rules
    protected $validationRules = [
        'id_booking' => 'required|is_not_unique[tbl_booking.id_booking]',
        'metode_bayar' => 'required|in_list[cash,transfer,midtrans]',
        'tanggal_bayar' => 'required|valid_date',
        'jumlah_bayar' => 'required|numeric|greater_than[0]'
    ];

    protected $validationMessages = [
        'id_booking' => [
            'required' => 'Booking wajib dipilih',
            'is_not_unique' => 'Booking tidak ditemukan'
        ],
        'metode_bayar' => [
            'required' => 'Metode bayar wajib dipilih',
            'in_list' => 'Metode bayar tidak valid'
        ],
        'tanggal_bayar' => [
            'required' => 'Tanggal bayar wajib diisi',
            'valid_date' => 'Format tanggal tidak valid'
        ],
        'jumlah_bayar' => [
            'required' => 'Jumlah bayar wajib diisi',
            'numeric' => 'Jumlah bayar harus berupa angka',
            'greater_than' => 'Jumlah bayar harus lebih dari 0'
        ]
    ];
}
