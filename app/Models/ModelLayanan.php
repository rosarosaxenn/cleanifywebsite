<?php

namespace App\Models;
use CodeIgniter\Model;

class ModelLayanan extends Model
{
    protected $table = 'tbl_layanan';
    protected $primaryKey = 'id_layanan';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'nama_layanan',
        'harga',
        'durasi_jam',
        'foto'
    ];
}