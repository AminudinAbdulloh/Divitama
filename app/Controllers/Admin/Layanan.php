<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Layanan extends BaseController
{
    public function index(): string
    {
        $data = [
            ['name' => 'Konsultan Perencanaan TI',    'kategori' => 'Konsultasi',  'harga' => 'Custom',         'status' => 'Aktif'],
            ['name' => 'Konsultan Data Center',        'kategori' => 'Konsultasi',  'harga' => 'Custom',         'status' => 'Aktif'],
            ['name' => 'Konsultan Cybersecurity',      'kategori' => 'Konsultasi',  'harga' => 'Custom',         'status' => 'Aktif'],
            ['name' => 'Konsultan ISO 9001',           'kategori' => 'Sertifikasi', 'harga' => 'Rp 25.000.000', 'status' => 'Aktif'],
            ['name' => 'Konsultan ISO 20000-1',        'kategori' => 'Sertifikasi', 'harga' => 'Rp 35.000.000', 'status' => 'Aktif'],
            ['name' => 'Konsultan ISO 27001',          'kategori' => 'Sertifikasi', 'harga' => 'Rp 40.000.000', 'status' => 'Aktif'],
            ['name' => 'Pelatihan & Sertifikasi BNSP', 'kategori' => 'Pelatihan',   'harga' => 'Rp 5.000.000',  'status' => 'Aktif'],
        ];

        return view('admin/layanan/index', ['layanan' => $data]);
    }
}
