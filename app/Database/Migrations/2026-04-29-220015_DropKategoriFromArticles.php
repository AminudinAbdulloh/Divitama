<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropKategoriFromArticles extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('articles', 'kategori');
    }

    public function down()
    {
        $this->forge->addColumn('articles', [
            'kategori' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
        ]);
    }
}
