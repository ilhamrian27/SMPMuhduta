<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useSoftDeletes = false; // Pastikan ini diatur ke true

    protected $deletedField = 'deleted_at'; // Nama kolom untuk soft deletes
    protected $useTimestamps = true; // Jika Anda ingin menggunakan timestamp
    protected $createdField = 'created_at'; // Nama kolom untuk created_at
    protected $updatedField = 'updated_at'; // Nama kolom untuk updated_at
    protected $allowedFields = [
        'name',
        'level',
        'email',
        'email_verified_at',
        'password',
        'remember_token',
        'created_at',
        'updated_at',
    ];

    protected $validationRules    = [
        'name'              => 'required|max_length[255]',
        'level'             => 'required|max_length[255]',
        'email'             => 'required|valid_email|is_unique[users.email]',
        'password'          => 'required|min_length[6]',
    ];

    protected $validationMessages = [
        'email' => [
            'is_unique' => 'Email sudah digunakan.',
        ],
    ];

    protected $skipValidation     = false;
}
