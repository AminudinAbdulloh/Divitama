<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $stats = [
            ['label' => 'Total Pendaftar', 'value' => '1,248', 'delta' => '+12.4%',   'accent' => 'primary'],
            ['label' => 'Layanan Aktif',   'value' => '6',     'delta' => '+1',        'accent' => 'emerald'],
            ['label' => 'Artikel Terbit',  'value' => '32',    'delta' => '+4',        'accent' => 'amber'],
            ['label' => 'Pesan Baru',      'value' => '27',    'delta' => '+8 hari ini','accent' => 'rose'],
        ];

        $recentMessages = [
            ['name' => 'Andi Wijaya',   'company' => 'PT Cakra Mandiri', 'subject' => 'Konsultasi ISO 27001',   'time' => '5 menit lalu', 'status' => 'Baru'],
            ['name' => 'Siti Rahma',    'company' => 'Bank Nusantara',   'subject' => 'Audit Cybersecurity',    'time' => '1 jam lalu',   'status' => 'Baru'],
            ['name' => 'Budi Santoso',  'company' => 'Telkom Group',     'subject' => 'Pelatihan BNSP',         'time' => '3 jam lalu',   'status' => 'Diproses'],
            ['name' => 'Linda Pratiwi', 'company' => 'Sinar Jaya',       'subject' => 'Perencanaan TI',         'time' => 'Kemarin',      'status' => 'Selesai'],
            ['name' => 'Rizky Ahmad',   'company' => 'PT Global Niaga',  'subject' => 'Konsultan Data Center',  'time' => '2 hari lalu',  'status' => 'Selesai'],
        ];

        $topServices = [
            ['name' => 'Konsultan Cybersecurity',        'pendaftar' => 320, 'percent' => 88],
            ['name' => 'Pelatihan & Sertifikasi BNSP',   'pendaftar' => 280, 'percent' => 76],
            ['name' => 'Konsultan ISO Series',            'pendaftar' => 245, 'percent' => 67],
            ['name' => 'Konsultan Data Center',           'pendaftar' => 198, 'percent' => 54],
            ['name' => 'Konsultan Perencanaan TI',        'pendaftar' => 165, 'percent' => 45],
        ];

        return view('admin/dashboard', compact('stats', 'recentMessages', 'topServices'));
    }
}
