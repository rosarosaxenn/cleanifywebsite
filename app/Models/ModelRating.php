<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelRating extends Model
{
    protected $table = 'tbl_rating';
    protected $primaryKey = 'id_rating';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_pelanggan',
        'id_cleaner',
        'nilai',
        'komentar'
    ];

    public function getRataRata($cleanerId)
    {
        $result = $this->where('id_cleaner', $cleanerId)
            ->selectAvg('nilai')
            ->first();
        return $result['nilai'] ?? 0;
    }

    public function getTotalByCleaner($cleanerId)
    {
        return $this->where('id_cleaner', $cleanerId)->countAllResults();
    }

    public function getRatingByCleaner($cleanerId)
    {
        return $this->db->table('tbl_rating')
            ->select([
                'tbl_rating.*',
                'tbl_pelanggan.nama_pelanggan',
            ])
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_rating.id_pelanggan', 'left')
            ->where('tbl_rating.id_cleaner', $cleanerId)
            ->orderBy('tbl_rating.id_rating', 'ASC')
            ->get()
            ->getResultArray();
    }
}
