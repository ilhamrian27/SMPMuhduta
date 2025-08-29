<?php

namespace App\Models;

use CodeIgniter\Model;

class   GuruModel extends Model
{
    protected $table = 'prestasi_guru'; // Nama tabel di database
    protected $primaryKey = 'id'; // Primary key tabel

    protected $allowedFields = ['nama', 'deskripsi', 'gambar']; // Field yang bisa diisi

    // Mengaktifkan fitur soft delete jika diperlukan
    protected $useSoftDeletes = true;

    // Konfigurasi timestamps
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
}
