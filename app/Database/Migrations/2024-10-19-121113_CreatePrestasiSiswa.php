<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePrestasiSiswa extends Migration
{
    public function up()
    {
        // Membuat struktur tabel prestasi_siswa
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 255
            ],
            'deskripsi' => [
                'type' => 'TEXT'
            ],
            'gambar' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ]
        ]);

        // Menambahkan primary key
        $this->forge->addKey('id', true);

        // Membuat tabel
        $this->forge->createTable('prestasi_siswa');
    }

    public function down()
    {
        // Menghapus tabel prestasi_siswa
        $this->forge->dropTable('prestasi_siswa');
    }
}
