<?php

namespace App\Controllers;

class Layanan extends BaseController
{
    public function index(): string
    {
        $model = new \App\Models\ServiceModel();

        helper('pagination');
        $page = (int)($this->request->getGet('page') ?? 1);
        $perPage = 6;
        $rows = $model->where('status', 'Aktif')->orderBy('id', 'DESC')->paginate($perPage, 'default', $page);
        $pager = $model->pager;

        $services = [];
        foreach ($rows as $s) {
            $raw = $s['features_json'] ?? null;

            if (is_array($raw)) {
                // Sudah di-decode otomatis oleh cast json-array
                $features = $raw;
            } elseif (is_string($raw) && $raw !== '') {
                // Fallback: decode manual jika cast tidak berjalan
                $decoded  = json_decode($raw, true);
                $features = is_array($decoded) ? $decoded : [];
            } else {
                $features = [];
            }

            $services[] = [
                'id'       => $s['id'],
                'poster'   => (string) ($s['poster_image'] ?? ''),
                'title'    => (string) ($s['name'] ?? ''),
                'desc'     => (string) ($s['deskripsi'] ?? ''),
                'features' => $features,
            ];
        }

        return view('layanan/index', [
            'services'    => $services,
            'currentPage' => $page,
            'totalPages'  => $pager->getPageCount(),
        ]);
    }

    public function detail(int $id): string
    {
        $model = new \App\Models\ServiceModel();
        $s     = $model->where('status', 'Aktif')->where('id', $id)->first();

        if (! $s) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Layanan tidak ditemukan.');
        }

        $raw = $s['features_json'] ?? null;
        if (is_array($raw)) {
            $features = $raw;
        } elseif (is_string($raw) && $raw !== '') {
            $decoded  = json_decode($raw, true);
            $features = is_array($decoded) ? $decoded : [];
        } else {
            $features = [];
        }

        $otherServices = $model->where('status', 'Aktif')
                               ->where('id !=', $id)
                               ->orderBy('id', 'DESC')
                               ->limit(3)
                               ->findAll();

        return view('layanan/detail', [
            'service'       => $s,
            'features'      => $features,
            'otherServices' => $otherServices,
        ]);
    }
}
