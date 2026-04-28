<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Artikel extends BaseController
{
    public function index(): string
    {
        $articles = [
            ['judul' => 'Pentingnya ISO 27001 untuk Perusahaan Modern',  'kategori' => 'Cybersecurity', 'penulis' => 'Tim Divitama', 'tanggal' => '12 Apr 2026', 'status' => 'Terbit'],
            ['judul' => 'Tren Data Center 2026: Green & Edge Computing',  'kategori' => 'Data Center',   'penulis' => 'Andi P.',      'tanggal' => '08 Apr 2026', 'status' => 'Terbit'],
            ['judul' => 'Persiapan Sertifikasi BNSP untuk Profesional IT','kategori' => 'Pelatihan',     'penulis' => 'Tim Divitama', 'tanggal' => '02 Apr 2026', 'status' => 'Draft'],
            ['judul' => 'Strategi Cybersecurity untuk UMKM',              'kategori' => 'Cybersecurity', 'penulis' => 'Rina S.',      'tanggal' => '28 Mar 2026', 'status' => 'Terbit'],
            ['judul' => 'Roadmap Transformasi Digital Korporat',          'kategori' => 'Konsultasi',    'penulis' => 'Tim Divitama', 'tanggal' => '20 Mar 2026', 'status' => 'Terbit'],
        ];

        return view('admin/artikel/index', ['articles' => $articles]);
    }
}
