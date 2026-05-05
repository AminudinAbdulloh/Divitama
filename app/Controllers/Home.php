<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $serviceModel = new \App\Models\ServiceModel();
        $rawServices  = $serviceModel->where('status', 'Aktif')->findAll();

        $services = [];
        foreach ($rawServices as $s) {
            $raw = $s['features_json'] ?? null;
            if (is_array($raw)) {
                $features = $raw;
            } elseif (is_string($raw) && $raw !== '') {
                $decoded  = json_decode($raw, true);
                $features = is_array($decoded) ? $decoded : [];
            } else {
                $features = [];
            }
            $s['features_json'] = $features;
            $services[] = $s;
        }


        $articleModel = new \App\Models\ArticleModel();
        $rows = $articleModel->where('status', 'Terbit')->orderBy('published_at', 'DESC')->limit(3)->findAll();

        $articles = [];
        foreach ($rows as $a) {
            $tanggal = '-';
            if (! empty($a['published_at'])) {
                $tanggal = date('d M Y', strtotime((string) $a['published_at']));
            }

            $articles[] = [
                'id'       => $a['id'],
                'poster'   => (string) ($a['poster_image'] ?? ''),
                'date'     => $tanggal,
                'title'    => (string) ($a['judul'] ?? ''),
                'excerpt'  => mb_strimwidth(strip_tags((string) ($a['content'] ?? '')), 0, 160, '...'),
            ];
        }
        
        $clientModel = new \App\Models\ClientLogoModel();
        $clients = $clientModel->orderBy('id', 'DESC')->findAll();
        
        return view('home/index', [
            'services' => $services,
            'articles' => $articles,
            'clients'  => $clients
        ]);
    }
}
