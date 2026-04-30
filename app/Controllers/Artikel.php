<?php

namespace App\Controllers;

class Artikel extends BaseController
{
    public function index(): string
    {
        $model = new \App\Models\ArticleModel();

        helper('pagination');
        $page = (int)($this->request->getGet('page') ?? 1);
        $perPage = 6;
        $rows = $model->where('status', 'Terbit')->orderBy('published_at', 'DESC')->paginate($perPage, 'default', $page);
        $pager = $model->pager;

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

        return view('artikel/index', [
            'articles'    => $articles,
            'currentPage' => $page,
            'totalPages'  => $pager->getPageCount(),
        ]);
    }

    public function detail(int $id): string
    {
        $model = new \App\Models\ArticleModel();
        $a     = $model->select('articles.*, admin_users.role as author_role')
                       ->join('admin_users', 'admin_users.id = articles.author_id', 'left')
                       ->where('articles.status', 'Terbit')
                       ->where('articles.id', $id)
                       ->first();

        if (! $a) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Artikel tidak ditemukan.');
        }

        $tanggal = '-';
        if (! empty($a['published_at'])) {
            $tanggal = date('d F Y', strtotime((string) $a['published_at']));
        }

        $relatedArticles = $model->where('status', 'Terbit')
                                 ->where('id !=', $id)
                                 ->orderBy('published_at', 'DESC')
                                 ->limit(3)
                                 ->findAll();

        return view('artikel/detail', [
            'artikel'         => $a,
            'tanggal'         => $tanggal,
            'relatedArticles' => $relatedArticles,
        ]);
    }
}
