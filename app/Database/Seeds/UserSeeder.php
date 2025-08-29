<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'              => 'Admin User',
                'level'             => 'admin',
                'email'             => 'admin@gmail.com',
                'email_verified_at' => date('Y-m-d H:i:s'),
                'password'          => password_hash('123', PASSWORD_BCRYPT),
                'remember_token'    => null,
                'created_at'        => date('Y-m-d H:i:s'),
                'updated_at'        => date('Y-m-d H:i:s'),
            ],
            [
                'name'              => 'Regular User',
                'level'             => 'user',
                'email'             => 'user@gmail.com',
                'email_verified_at' => date('Y-m-d H:i:s'),
                'password'          => password_hash('123', PASSWORD_BCRYPT),
                'remember_token'    => null,
                'created_at'        => date('Y-m-d H:i:s'),
                'updated_at'        => date('Y-m-d H:i:s'),
            ],
        ];

        // Using Query Builder to insert data
        $this->db->table('users')->insertBatch($data);
    }
}
