<?php

namespace App\Controllers;

class Artikel extends BaseController
{
    public function index(): string
    {
        $articles = [
            [
                'category' => 'Cybersecurity',
                'date'     => '12 Apr 2026',
                'title'    => '5 Strategi Cybersecurity Esensial untuk Perusahaan Indonesia',
                'excerpt'  => 'Pendekatan praktis untuk melindungi aset digital perusahaan dari ancaman siber yang terus berkembang.',
            ],
            [
                'category' => 'Data Center',
                'date'     => '5 Apr 2026',
                'title'    => 'Tren Modernisasi Data Center di Era Hybrid Cloud',
                'excerpt'  => 'Bagaimana mengoptimalkan investasi data center sambil mengadopsi cloud secara bertahap.',
            ],
            [
                'category' => 'ISO 27001',
                'date'     => '28 Mar 2026',
                'title'    => 'Panduan Implementasi ISO 27001 untuk Pemula',
                'excerpt'  => 'Langkah praktis memulai sistem manajemen keamanan informasi sesuai ISO 27001.',
            ],
            [
                'category' => 'Sertifikasi BNSP',
                'date'     => '20 Mar 2026',
                'title'    => 'Mengapa Sertifikasi BNSP Penting untuk Karir IT Anda',
                'excerpt'  => 'Manfaat sertifikasi kompetensi nasional dalam meningkatkan daya saing profesional TI.',
            ],
            [
                'category' => 'Perencanaan TI',
                'date'     => '12 Mar 2026',
                'title'    => 'Menyusun IT Master Plan yang Selaras dengan Strategi Bisnis',
                'excerpt'  => 'Kerangka kerja praktis untuk menyusun rencana induk TI yang mendukung pertumbuhan bisnis.',
            ],
            [
                'category' => 'ISO 20000-1',
                'date'     => '1 Mar 2026',
                'title'    => 'Manfaat ISO 20000-1 untuk Manajemen Layanan TI',
                'excerpt'  => 'Bagaimana standar internasional ini meningkatkan kualitas layanan TI organisasi Anda.',
            ],
        ];

        return view('artikel/index', ['articles' => $articles]);
    }
}
