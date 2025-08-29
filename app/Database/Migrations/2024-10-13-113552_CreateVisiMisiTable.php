<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVisiMisiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'visi'        => [
                'type'       => 'TEXT',
                'null'       => false,
            ],
            'misi'        => [
                'type'       => 'TEXT',
                'null'       => false,
            ],
            'created_at'  => [
                'type'       => 'DATETIME',
                'null'       => true,
            ],
            'updated_at'  => [
                'type'       => 'DATETIME',
                'null'       => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('visi_misi');
    }

    public function down()
    {
        $this->forge->dropTable('visi_misi');
    }
}
