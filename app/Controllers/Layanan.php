<?php

namespace App\Controllers;

class Layanan extends BaseController
{
    public function index(): string
    {
        $services = [
            [
                'icon'     => 'network',
                'title'    => 'Konsultan Perencanaan Teknologi Informasi',
                'desc'     => 'Bantu organisasi menyusun strategi, roadmap, dan tata kelola TI yang selaras dengan tujuan bisnis jangka panjang.',
                'features' => ['IT Master Plan', 'Tata Kelola TI (COBIT)', 'Audit & Assessment', 'Architecture Design'],
            ],
            [
                'icon'     => 'server',
                'title'    => 'Konsultan Data Center',
                'desc'     => 'Perencanaan, desain, audit, dan optimasi data center sesuai standar TIA-942 dan kebutuhan operasional.',
                'features' => ['Site Assessment', 'Design & Build', 'Migration Strategy', 'Operational Audit'],
            ],
            [
                'icon'     => 'lock',
                'title'    => 'Konsultan Cybersecurity',
                'desc'     => 'Strategi keamanan siber komprehensif untuk melindungi aset digital Anda dari ancaman modern.',
                'features' => ['Risk Assessment', 'Penetration Testing', 'Security Architecture', 'Incident Response'],
            ],
            [
                'icon'     => 'award',
                'title'    => 'Konsultan ISO Series',
                'desc'     => 'Pendampingan implementasi dan sertifikasi ISO 9001 (Mutu), ISO 20000-1 (Layanan TI), dan ISO 27001 (Keamanan Informasi).',
                'features' => ['Gap Analysis', 'Dokumentasi Sistem', 'Implementasi', 'Audit Internal'],
            ],
            [
                'icon'     => 'graduation-cap',
                'title'    => 'Lembaga Pelatihan Kompetensi',
                'desc'     => 'Pelatihan profesional di bidang TI dengan instruktur bersertifikasi nasional dan internasional.',
                'features' => ['Kelas Reguler', 'In-House Training', 'Bootcamp', 'E-Learning'],
            ],
            [
                'icon'     => 'file-check',
                'title'    => 'Sertifikasi BNSP & Internasional',
                'desc'     => 'Lembaga Sertifikasi Profesi resmi untuk sertifikasi kompetensi nasional (BNSP) dan internasional.',
                'features' => ['Sertifikasi BNSP', 'Sertifikasi Internasional', 'Asesmen Kompetensi', 'Re-Sertifikasi'],
            ],
        ];

        return view('layanan/index', ['services' => $services]);
    }
}
