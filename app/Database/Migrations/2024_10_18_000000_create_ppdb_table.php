<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePpdbTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'judul'         => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'tanggal'       => [
                'type' => 'DATE',
            ],
            'konten'        => [
                'type' => 'TEXT',
            ],
            'gambar'        => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'link'          => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'created_at'    => [
                'type' => 'DATETIME',
                'null' => false,
                'default' => date('Y-m-d H:i:s'), // Mengatur default saat migrasi dijalankan
            ],
            'updated_at'    => [
                'type' => 'DATETIME',
                'null' => false,
                'default' => date('Y-m-d H:i:s'), // Mengatur default saat migrasi dijalankan
            ],
            'deleted_at'    => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('ppdb');
    }

    public function down()
    {
        $this->forge->dropTable('ppdb');
    }
}
