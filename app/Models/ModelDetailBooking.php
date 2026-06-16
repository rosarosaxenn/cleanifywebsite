<?php

namespace App\Models;
use CodeIgniter\Model;

class ModelDetailBooking extends Model
{
    protected $table = 'tbl_detail_booking';
    protected $primaryKey = 'id_detail_booking';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_booking',   
        'id_layanan',
        'jumlah',
        'harga'
    ];
    
    public function getDetailByBooking($id_booking)
    {
        return $this->select('tbl_detail_booking.*, tbl_layanan.nama_layanan')
                    ->join('tbl_layanan', 'tbl_layanan.id_layanan = tbl_detail_booking.id_layanan')
                    ->where('id_booking', $id_booking)
                    ->findAll();
    }
    
    public function hitungSubtotal($id_booking)
    {
        $result = $this->select('SUM(jumlah * harga) as total')
                       ->where('id_booking', $id_booking)
                       ->first();
        return $result['total'] ?? 0;
    }
    
    public function simpanBatch($id_booking, $detailItems)
    {
        $data = [];
        foreach ($detailItems as $item) {
            $data[] = [
                'id_booking' => $id_booking,
                'id_layanan' => $item['id_layanan'],
                'jumlah'     => $item['jumlah'],
                'harga'      => $item['harga']
            ];
        }
        
        if (!empty($data)) {
            return $this->insertBatch($data);
        }
        return false;
    }
    
    public function hapusDetailByBooking($id_booking)
    {
        return $this->where('id_booking', $id_booking)->delete();
    }
}