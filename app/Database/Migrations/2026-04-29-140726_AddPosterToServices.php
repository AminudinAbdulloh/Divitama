<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPosterToServices extends Migration
{
    public function up()
    {
        $this->forge->addColumn('services', [
            'poster_image' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'icon_key',
            ],
        ]);
        
        if ($this->db->fieldExists('icon_key', 'services')) {
            $this->forge->dropColumn('services', 'icon_key');
        }
    }

    public function down()
    {
        $this->forge->addColumn('services', [
            'icon_key' => [
                'type'       => 'VARCHAR',
                'constraint' => 60,
                'null'       => true,
                'after'      => 'status',
            ],
        ]);
        
        if ($this->db->fieldExists('poster_image', 'services')) {
            $this->forge->dropColumn('services', 'poster_image');
        }
    }
}
