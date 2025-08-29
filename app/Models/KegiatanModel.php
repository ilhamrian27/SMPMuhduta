<?php

namespace App\Models;

use CodeIgniter\Model;

class KegiatanModel extends Model
{
    protected $table      = 'kegiatan'; // Nama tabel
    protected $primaryKey = 'id';       // Primary key tabel

    // Kolom yang diizinkan untuk dimasukkan atau di-update
    protected $allowedFields = ['judul', 'tanggal', 'konten', 'gambar', 'created_at', 'updated_at'];

    // Mengaktifkan penggunaan otomatis created_at dan updated_at
    protected $useTimestamps = true;
}
