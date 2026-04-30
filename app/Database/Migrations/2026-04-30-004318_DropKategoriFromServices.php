<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropKategoriFromServices extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('services', 'kategori');
    }

    public function down()
    {
        $this->forge->addColumn('services', [
            'kategori' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'name',
            ],
        ]);
    }
}
