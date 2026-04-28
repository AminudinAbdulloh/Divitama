<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Pesan extends BaseController
{
    public function index(): string
    {
        $messages = [
            ['nama' => 'Andi Wijaya',   'perusahaan' => 'PT Cakra Mandiri', 'email' => 'andi@cakra.co.id',    'phone' => '+62 812 1111 2222', 'subject' => 'Konsultasi ISO 27001',   'pesan' => 'Kami ingin memulai sertifikasi ISO 27001 untuk seluruh divisi.',          'status' => 'Baru'],
            ['nama' => 'Siti Rahma',    'perusahaan' => 'Bank Nusantara',   'email' => 'siti@nusantara.id',   'phone' => '+62 813 3333 4444', 'subject' => 'Audit Cybersecurity',    'pesan' => 'Mohon penawaran audit menyeluruh untuk infrastruktur kami.',              'status' => 'Baru'],
            ['nama' => 'Budi Santoso',  'perusahaan' => 'Telkom Group',     'email' => 'budi@telkom.co.id',   'phone' => '+62 821 5555 6666', 'subject' => 'Pelatihan BNSP',         'pesan' => 'Butuh pelatihan untuk 30 staff teknis.',                                  'status' => 'Diproses'],
            ['nama' => 'Linda Pratiwi', 'perusahaan' => 'Sinar Jaya',       'email' => 'linda@sinarjaya.com', 'phone' => '+62 822 7777 8888', 'subject' => 'Perencanaan TI',         'pesan' => 'Konsultasi roadmap TI 3 tahun ke depan.',                                 'status' => 'Selesai'],
        ];

        return view('admin/pesan/index', ['messages' => $messages]);
    }
}
