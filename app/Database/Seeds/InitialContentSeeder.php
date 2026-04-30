<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialContentSeeder extends Seeder
{
    public function run()
    {
        $db = db_connect();

        // Seed Services
        $serviceCount = (int) $db->table('services')->countAllResults();
        if ($serviceCount === 0) {
            $services = [
                [
                    'name' => 'Konsultan Perencanaan Teknologi Informasi',
                    'kategori' => 'Konsultasi',
                    'harga' => 'Custom',
                    'status' => 'Aktif',
                    'icon_key' => 'network',
                    'deskripsi' => 'Bantu organisasi menyusun strategi, roadmap, dan tata kelola TI yang selaras dengan tujuan bisnis jangka panjang.',
                    'features_json' => json_encode(['IT Master Plan', 'Tata Kelola TI (COBIT)', 'Audit & Assessment', 'Architecture Design'], JSON_UNESCAPED_UNICODE),
                ],
                [
                    'name' => 'Konsultan Data Center',
                    'kategori' => 'Konsultasi',
                    'harga' => 'Custom',
                    'status' => 'Aktif',
                    'icon_key' => 'server',
                    'deskripsi' => 'Perencanaan, desain, audit, dan optimasi data center sesuai standar TIA-942 dan kebutuhan operasional.',
                    'features_json' => json_encode(['Site Assessment', 'Design & Build', 'Migration Strategy', 'Operational Audit'], JSON_UNESCAPED_UNICODE),
                ],
                [
                    'name' => 'Konsultan Cybersecurity',
                    'kategori' => 'Konsultasi',
                    'harga' => 'Custom',
                    'status' => 'Aktif',
                    'icon_key' => 'lock',
                    'deskripsi' => 'Strategi keamanan siber komprehensif untuk melindungi aset digital Anda dari ancaman modern.',
                    'features_json' => json_encode(['Risk Assessment', 'Penetration Testing', 'Security Architecture', 'Incident Response'], JSON_UNESCAPED_UNICODE),
                ],
                [
                    'name' => 'Konsultan ISO Series',
                    'kategori' => 'Sertifikasi',
                    'harga' => 'Custom',
                    'status' => 'Aktif',
                    'icon_key' => 'award',
                    'deskripsi' => 'Pendampingan implementasi dan sertifikasi ISO 9001 (Mutu), ISO 20000-1 (Layanan TI), dan ISO 27001 (Keamanan Informasi).',
                    'features_json' => json_encode(['Gap Analysis', 'Dokumentasi Sistem', 'Implementasi', 'Audit Internal'], JSON_UNESCAPED_UNICODE),
                ],
                [
                    'name' => 'Lembaga Pelatihan Kompetensi',
                    'kategori' => 'Pelatihan',
                    'harga' => 'Custom',
                    'status' => 'Aktif',
                    'icon_key' => 'graduation-cap',
                    'deskripsi' => 'Pelatihan profesional di bidang TI dengan instruktur bersertifikasi nasional dan internasional.',
                    'features_json' => json_encode(['Kelas Reguler', 'In-House Training', 'Bootcamp', 'E-Learning'], JSON_UNESCAPED_UNICODE),
                ],
                [
                    'name' => 'Sertifikasi BNSP & Internasional',
                    'kategori' => 'Sertifikasi',
                    'harga' => 'Custom',
                    'status' => 'Aktif',
                    'icon_key' => 'file-check',
                    'deskripsi' => 'Lembaga Sertifikasi Profesi resmi untuk sertifikasi kompetensi nasional (BNSP) dan internasional.',
                    'features_json' => json_encode(['Sertifikasi BNSP', 'Sertifikasi Internasional', 'Asesmen Kompetensi', 'Re-Sertifikasi'], JSON_UNESCAPED_UNICODE),
                ],
            ];

            foreach ($services as $s) {
                $db->table('services')->insert($s);
            }
        }

        // Seed Articles
        $articleCount = (int) $db->table('articles')->countAllResults();
        if ($articleCount === 0) {
            $articles = [
                [
                    'judul' => '5 Strategi Cybersecurity Esensial untuk Perusahaan Indonesia',
                    'penulis' => 'Tim Divitama',
                    'excerpt' => 'Pendekatan praktis untuk melindungi aset digital perusahaan dari ancaman siber yang terus berkembang.',
                    'content' => null,
                    'status' => 'Terbit',
                    'published_at' => '2026-04-12',
                    'author_id' => null,
                ],
                [
                    'judul' => 'Tren Modernisasi Data Center di Era Hybrid Cloud',
                    'penulis' => 'Andi P.',
                    'excerpt' => 'Bagaimana mengoptimalkan investasi data center sambil mengadopsi cloud secara bertahap.',
                    'content' => null,
                    'status' => 'Terbit',
                    'published_at' => '2026-04-05',
                    'author_id' => null,
                ],
                [
                    'judul' => 'Panduan Implementasi ISO 27001 untuk Pemula',
                    'penulis' => 'Tim Divitama',
                    'excerpt' => 'Langkah praktis memulai sistem manajemen keamanan informasi sesuai ISO 27001.',
                    'content' => null,
                    'status' => 'Terbit',
                    'published_at' => '2026-03-28',
                    'author_id' => null,
                ],
                [
                    'judul' => 'Mengapa Sertifikasi BNSP Penting untuk Karir IT Anda',
                    'penulis' => 'Tim Divitama',
                    'excerpt' => 'Manfaat sertifikasi kompetensi nasional dalam meningkatkan daya saing profesional TI.',
                    'content' => null,
                    'status' => 'Terbit',
                    'published_at' => '2026-03-20',
                    'author_id' => null,
                ],
                [
                    'judul' => 'Menyusun IT Master Plan yang Selaras dengan Strategi Bisnis',
                    'penulis' => 'Tim Divitama',
                    'excerpt' => 'Kerangka kerja praktis untuk menyusun rencana induk TI yang mendukung pertumbuhan bisnis.',
                    'content' => null,
                    'status' => 'Terbit',
                    'published_at' => '2026-03-12',
                    'author_id' => null,
                ],
                [
                    'judul' => 'Manfaat ISO 20000-1 untuk Manajemen Layanan TI',
                    'penulis' => 'Tim Divitama',
                    'excerpt' => 'Bagaimana standar internasional ini meningkatkan kualitas layanan TI organisasi Anda.',
                    'content' => null,
                    'status' => 'Terbit',
                    'published_at' => '2026-03-01',
                    'author_id' => null,
                ],
            ];

            foreach ($articles as $a) {
                $db->table('articles')->insert($a);
            }
        }

        // Seed Clients + Contact Requests (so dashboard not empty)
        $contactCount = (int) $db->table('contact_requests')->countAllResults();
        if ($contactCount === 0) {
            $clients = [
                [
                    'nama' => 'Andi Wijaya',
                    'perusahaan' => 'PT Cakra Mandiri',
                    'email' => 'andi@cakra.co.id',
                    'telepon' => '+62 812 1111 2222',
                ],
                [
                    'nama' => 'Siti Rahma',
                    'perusahaan' => 'Bank Nusantara',
                    'email' => 'siti@nusantara.id',
                    'telepon' => '+62 813 3333 4444',
                ],
                [
                    'nama' => 'Budi Santoso',
                    'perusahaan' => 'Telkom Group',
                    'email' => 'budi@telkom.co.id',
                    'telepon' => '+62 821 5555 6666',
                ],
                [
                    'nama' => 'Linda Pratiwi',
                    'perusahaan' => 'Sinar Jaya',
                    'email' => 'linda@sinarjaya.com',
                    'telepon' => '+62 822 7777 8888',
                ],
            ];

            $clientIds = [];
            foreach ($clients as $c) {
                $existing = $db->table('clients')->getWhere(['email' => $c['email']])->getRowArray();
                if ($existing) {
                    $clientIds[$c['email']] = (int) $existing['id'];
                    continue;
                }

                $clientId = $db->table('clients')->insert($c);
                // insert() return type depends on driver; safest: re-select by email
                $row = $db->table('clients')->getWhere(['email' => $c['email']])->getRowArray();
                $clientIds[$c['email']] = (int) $row['id'];
            }

            $now = time();
            $requests = [
                [
                    'client_email' => 'andi@cakra.co.id',
                    'request_type' => 'pendaftaran',
                    'layanan' => 'Konsultan ISO Series',
                    'subject' => 'Konsultan ISO Series',
                    'pesan' => 'Kami ingin memulai sertifikasi ISO 27001 untuk seluruh divisi.',
                    'status' => 'Baru',
                    'created_at' => date('Y-m-d H:i:s', $now - 5 * 60),
                ],
                [
                    'client_email' => 'siti@nusantara.id',
                    'request_type' => 'permintaan_informasi',
                    'layanan' => 'Konsultan Cybersecurity',
                    'subject' => 'Audit Cybersecurity',
                    'pesan' => 'Mohon penawaran audit menyeluruh untuk infrastruktur kami.',
                    'status' => 'Baru',
                    'created_at' => date('Y-m-d H:i:s', $now - 75 * 60),
                ],
                [
                    'client_email' => 'budi@telkom.co.id',
                    'request_type' => 'pendaftaran',
                    'layanan' => 'Pelatihan & Sertifikasi BNSP',
                    'subject' => 'Pelatihan BNSP',
                    'pesan' => 'Butuh pelatihan untuk 30 staff teknis.',
                    'status' => 'Diproses',
                    'created_at' => date('Y-m-d H:i:s', $now - 3 * 24 * 60 * 60),
                ],
                [
                    'client_email' => 'linda@sinarjaya.com',
                    'request_type' => 'permintaan_informasi',
                    'layanan' => 'Konsultan Perencanaan TI',
                    'subject' => 'Perencanaan TI',
                    'pesan' => 'Konsultasi roadmap TI 3 tahun ke depan.',
                    'status' => 'Selesai',
                    'created_at' => date('Y-m-d H:i:s', $now - 2 * 24 * 60 * 60),
                ],
            ];

            foreach ($requests as $r) {
                $clientId = $clientIds[$r['client_email']] ?? null;
                if (! $clientId) {
                    continue;
                }

                $db->table('contact_requests')->insert([
                    'client_id' => $clientId,
                    'request_type' => $r['request_type'],
                    'layanan' => $r['layanan'],
                    'subject' => $r['subject'],
                    'pesan' => $r['pesan'],
                    'status' => $r['status'],
                    'created_at' => $r['created_at'],
                    'updated_at' => $r['created_at'],
                ]);
            }
        }
    }
}

