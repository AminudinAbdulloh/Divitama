<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropRequestTypeFromContactRequests extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('contact_requests', 'request_type');
    }

    public function down()
    {
        $this->forge->addColumn('contact_requests', [
            'request_type' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
        ]);
    }
}
