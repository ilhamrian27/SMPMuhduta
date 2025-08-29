<?php

namespace App\Models;

use CodeIgniter\Model;

class BeritaModel extends Model
{
    protected $table = 'berita';
    protected $primaryKey = 'id';
    protected $allowedFields = ['judul', 'konten', 'gambar'];
    protected $useTimestamps = true;

    // Jika perlu, tambahkan fungsi untuk mendapatkan data lebih jelas
    public function getAllBerita()
    {
        return $this->findAll();
    }
}
