<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettingsTable extends Migration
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
            'key' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'unique'     => true,
            ],
            'value' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'type' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'text', // text, image, textarea
            ],
            'group' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'general',
            ],
            'label' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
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
        $this->forge->createTable('settings');

        // Seed initial data
        $db = \Config\Database::connect();
        $db->table('settings')->insertBatch([
            // Hero
            ['key' => 'hero_banner',      'value' => 'hero-datacenter.jpg', 'type' => 'image',    'group' => 'hero',    'label' => 'Banner Hero'],
            ['key' => 'hero_title',       'value' => 'Partner IT Terbaik untuk Transformasi Digital Anda', 'type' => 'text', 'group' => 'hero', 'label' => 'Judul Hero'],
            ['key' => 'hero_description', 'value' => 'Divitama Consulting menghadirkan solusi konsultasi teknologi informasi end-to-end — dari perencanaan TI, data center, cybersecurity, hingga sertifikasi ISO dan pelatihan kompetensi nasional & internasional.', 'type' => 'textarea', 'group' => 'hero', 'label' => 'Deskripsi Hero'],
            
            // About
            ['key' => 'about_image',       'value' => 'about-img.jpg', 'type' => 'image',    'group' => 'about',    'label' => 'Gambar Tentang Kami'],
            ['key' => 'about_description', 'value' => 'Divitama Consulting (PT. Dinamika Visitama Indonesia) adalah mitra strategis Anda dalam menghadapi tantangan transformasi digital.', 'type' => 'textarea', 'group' => 'about', 'label' => 'Deskripsi Tentang Kami'],
            
            // Contact
            ['key' => 'contact_email',    'value' => 'info@divitama.co.id', 'type' => 'text', 'group' => 'contact', 'label' => 'Email'],
            ['key' => 'contact_phone',    'value' => '021-12345678', 'type' => 'text', 'group' => 'contact', 'label' => 'Telepon'],
            ['key' => 'contact_whatsapp', 'value' => '6281234567890', 'type' => 'text', 'group' => 'contact', 'label' => 'WhatsApp CS'],
            ['key' => 'contact_address',  'value' => 'Jl. Kebon Jeruk No. 123, Jakarta Barat, DKI Jakarta', 'type' => 'textarea', 'group' => 'contact', 'label' => 'Alamat'],
            ['key' => 'contact_map',      'value' => '', 'type' => 'textarea', 'group' => 'contact', 'label' => 'Embed Google Map (iframe)'],
            
            // Social
            ['key' => 'social_facebook',  'value' => '#', 'type' => 'text', 'group' => 'social', 'label' => 'Facebook'],
            ['key' => 'social_tiktok',    'value' => '#', 'type' => 'text', 'group' => 'social', 'label' => 'TikTok'],
            ['key' => 'social_instagram', 'value' => '#', 'type' => 'text', 'group' => 'social', 'label' => 'Instagram'],
            ['key' => 'social_youtube',   'value' => '#', 'type' => 'text', 'group' => 'social', 'label' => 'YouTube'],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('settings');
    }
}
