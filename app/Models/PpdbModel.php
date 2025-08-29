<?php

namespace App\Models;

use CodeIgniter\Model;

class PpdbModel extends Model
{
    protected $table      = 'ppdb';
    protected $primaryKey = 'id';
    
    protected $allowedFields = ['judul', 'tanggal', 'konten', 'gambar', 'link'];

    // Jika ingin menggunakan timestamps (created_at, updated_at)
    protected $useTimestamps = true;
}
