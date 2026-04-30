<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateContactRequests extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'      => true,
                'auto_increment' => true,
            ],
            'client_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'  => true,
            ],
            'request_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 40,
                'default'    => 'pendaftaran',
            ],
            'layanan' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => true,
            ],
            'subject' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => true,
            ],
            'pesan' => [
                'type' => 'LONGTEXT',
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'Baru',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('client_id');
        $this->forge->addKey('request_type');
        $this->forge->createTable('contact_requests', true);
    }

    public function down()
    {
        $this->forge->dropTable('contact_requests', true);
    }
}

