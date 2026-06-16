<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelCleaner extends Model
{
    protected $table = 'tbl_cleaner';
    protected $primaryKey = 'id_cleaner';
    protected $useAutoIncrement = false;  // ← UBAH ke false
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_cleaner',      // ← TAMBAHKAN ini
        'nama_cleaner',
        'no_hp',
        'username',
        'pw_cleaner'
    ];

    public function getUser($username)
    {
        return $this->db->table('tbl_cleaner')
            ->where('username', $username)
            ->get()->getRowArray();
    }

    // app/Models/ModelCleaner.php

    public function getCleanerWithTaskCompleted()
    {
        $db = \Config\Database::connect();

        // Ambil semua cleaner
        $cleaners = $this->findAll();

        foreach ($cleaners as &$cleaner) {
            $id = $cleaner['id_cleaner'];

            // Hitung TOTAL TUGAS SELESAI dari tbl_booking
            // Menggunakan JSON_CONTAINS karena id_cleaner di booking berupa JSON array
            $totalSelesai = $db->table('tbl_booking')
                ->where("JSON_CONTAINS(id_cleaner, '\"$id\"')")
                ->where('status', 'selesai')
                ->countAllResults();

            $cleaner['total_tugas_selesai'] = $totalSelesai;

            // Hitung TOTAL RATING dari tbl_rating
            $totalRating = $db->table('tbl_rating')
                ->where('id_cleaner', $id)
                ->countAllResults();

            $cleaner['total_rating'] = $totalRating;

            // Hitung RATA-RATA RATING
            $rataRating = $db->table('tbl_rating')
                ->selectAvg('nilai', 'rata')
                ->where('id_cleaner', $id)
                ->get()
                ->getRow();

            $cleaner['rata_rating'] = $rataRating->rata ?? 0;
        }

        return $cleaners;
    }

    public function getCleanerWithStats()
    {
        $db = \Config\Database::connect();
        $bookingModel = new ModelBooking();

        $cleaners = $this->orderBy('nama_cleaner', 'ASC')->findAll();

        foreach ($cleaners as &$cleaner) {
            $id = $cleaner['id_cleaner'];

            // Total tugas selesai
            $cleaner['total_tugas_selesai'] = $db->table('tbl_booking')
                ->where("JSON_CONTAINS(id_cleaner, '\"$id\"')")
                ->where('status', 'selesai')
                ->countAllResults();

            // Total booking
            $cleaner['total_booking'] = $bookingModel
                ->where("JSON_CONTAINS(id_cleaner, '\"$id\"')")
                ->countAllResults();

            // Total rating
            $cleaner['total_rating'] = $db->table('tbl_rating')
                ->where('id_cleaner', $id)
                ->countAllResults();

            // Rata-rata rating
            $rataRating = $db->table('tbl_rating')
                ->selectAvg('nilai', 'rata')
                ->where('id_cleaner', $id)
                ->get()
                ->getRow();

            $cleaner['rata_rating'] = $rataRating->rata ?? 0;
        }

        return $cleaners;
    }
}
