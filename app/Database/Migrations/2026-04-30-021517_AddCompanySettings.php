<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCompanySettings extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        $db->table('settings')->insertBatch([
            ['key' => 'company_name',        'value' => 'PT. Dinamika Visitama Indonesia', 'type' => 'text',     'group' => 'general', 'label' => 'Nama Perusahaan'],
            ['key' => 'company_description', 'value' => 'Partner IT terpercaya untuk konsultasi, sertifikasi, dan pelatihan kompetensi.', 'type' => 'textarea', 'group' => 'general', 'label' => 'Deskripsi Perusahaan'],
        ]);
    }

    public function down()
    {
        $db = \Config\Database::connect();
        $db->table('settings')->whereIn('key', ['company_name', 'company_description'])->delete();
    }
}
