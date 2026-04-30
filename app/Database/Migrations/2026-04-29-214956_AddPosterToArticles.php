<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPosterToArticles extends Migration
{
    public function up()
    {
        $this->forge->addColumn('articles', [
            'poster_image' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'kategori',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('articles', 'poster_image');
    }
}
