<?php

namespace App\Models;
use CodeIgniter\Model;

class ModelAdmin extends Model
{
    protected $table = 'tbl_admin';
    protected $primaryKey = 'id_admin';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'username',
        'nama_admin',
        'password_admin'
    ];

    public function getUser($username)
    {
        return $this->where('username', $username)->first();
    }
}