<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelPelanggan extends Model
{
    protected $table = 'tbl_pelanggan';
    protected $primaryKey = 'id_pelanggan';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_pelanggan',
        'username',
        'nama_pelanggan',
        'no_hp',
        'alamat',
        'password',
        'poin'
    ];

    public function getUser($username)
    {
        return $this->db->table('tbl_pelanggan')
            ->where('username', $username)
            ->get()->getRowArray();
    }

    public function hitungPoin(int $totalHarga): int
    {
        return (int) floor($totalHarga / 200000);
    }

    public function tambahPoin(string $idPelanggan, int $totalHarga): bool
    {
        $poinBaru = $this->hitungPoin($totalHarga);
        if ($poinBaru <= 0) return false;

        return $this->db->table($this->table)
            ->where('id_pelanggan', $idPelanggan)
            ->set('poin', "poin + {$poinBaru}", false)
            ->update();
    }
}
