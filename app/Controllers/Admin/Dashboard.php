<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $db = \Config\Database::connect();

        $totalPesan = (int) $db->table('contact_requests')->countAllResults();

        $jumlahClient = (int) $db->table('clients')->countAllResults();

        $layananAktif = (int) $db->table('services')
            ->where('status', 'Aktif')
            ->countAllResults();

        $artikelTerbit = (int) $db->table('articles')
            ->where('status', 'Terbit')
            ->countAllResults();

        $pesanBaru = (int) $db->table('contact_requests')
            ->where('status', 'Baru')
            ->countAllResults();

        $stats = [
            ['label' => 'Total Pesan Masuk', 'value' => number_format($totalPesan, 0, ',', '.'), 'delta' => '', 'accent' => 'primary'],
            ['label' => 'Layanan Aktif',     'value' => (string) $layananAktif,  'delta' => '', 'accent' => 'emerald'],
            ['label' => 'Artikel Terbit',    'value' => (string) $artikelTerbit, 'delta' => '', 'accent' => 'amber'],
            ['label' => 'Pesan Baru',        'value' => (string) $pesanBaru,     'delta' => '', 'accent' => 'rose'],
            ['label' => 'Jumlah Client',     'value' => number_format($jumlahClient, 0, ',', '.'), 'delta' => '', 'accent' => 'primary'],
        ];

        $recentRows = $db->table('contact_requests')
            ->select([
                'contact_requests.status',
                'contact_requests.pesan',
                'contact_requests.created_at',
                'clients.nama',
                'clients.perusahaan',
                'clients.email',
                'clients.telepon as phone',
            ])
            ->join('clients', 'clients.id = contact_requests.client_id', 'left')
            ->orderBy('contact_requests.created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $recentMessages = array_map(function (array $m): array {
            return [
                'name'    => $m['nama'] ?? '',
                'company' => $m['perusahaan'] ?? '',
                'pesan'   => mb_strimwidth(strip_tags($m['pesan'] ?? ''), 0, 80, '...'),
                'time'    => $m['created_at'] ?? null,
                'status'  => $m['status'] ?? 'Baru',
            ];
        }, $recentRows);

        foreach ($recentMessages as &$m) {
            $m['time'] = $this->formatRelativeTime($m['time']);
        }
        unset($m);

        // Recent Activities (Mix of Articles & Services)
        $latestArticles = $db->table('articles')
            ->select('judul as name, created_at, "artikel" as type')
            ->orderBy('created_at', 'DESC')
            ->limit(3)
            ->get()->getResultArray();
            
        $latestServices = $db->table('services')
            ->select('name, created_at, "layanan" as type')
            ->orderBy('created_at', 'DESC')
            ->limit(3)
            ->get()->getResultArray();
            
        $recentActivities = array_merge($latestArticles, $latestServices);
        usort($recentActivities, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));
        $recentActivities = array_slice($recentActivities, 0, 5);
        
        foreach ($recentActivities as &$act) {
            $act['time'] = $this->formatRelativeTime($act['created_at']);
        }
        unset($act);

        return view('admin/dashboard', compact('stats', 'recentMessages', 'recentActivities'));
    }

    private function formatRelativeTime(?string $datetime): string
    {
        if (! $datetime) {
            return '-';
        }

        try {
            $t = new \DateTime($datetime);
            $now = new \DateTime('now');
            $diff = $t->diff($now);

            if ($diff->d >= 2) {
                return $diff->d . ' hari lalu';
            }
            if ($diff->d === 1) {
                return 'Kemarin';
            }
            if ($diff->h >= 1) {
                return $diff->h . ' jam lalu';
            }

            $minutes = $diff->i + ($diff->h * 60);
            if ($minutes < 60) {
                return $minutes <= 1 ? '1 menit lalu' : $minutes . ' menit lalu';
            }

            return 'Baru saja';
        } catch (\Throwable $e) {
            return '-';
        }
    }
}
