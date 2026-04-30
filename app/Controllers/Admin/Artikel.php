<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Artikel extends BaseController
{
    public function index(): string
    {
        helper('pagination');
        $model = new \App\Models\ArticleModel();
        $q = trim((string) ($this->request->getGet('q') ?? ''));
        $page = (int)($this->request->getGet('page') ?? 1);
        $perPage = 10;

        $builder = $model->orderBy('id', 'DESC');
        if ($q !== '') {
            $builder->like('judul', $q);
        }
        $articles = $builder->paginate($perPage, 'default', $page);
        $pager = $model->pager;

        $formatted = [];
        foreach ($articles as $a) {
            $formatted[] = [
                'id'     => $a['id'],
                'judul'  => $a['judul'],
                'status' => $a['status'],
                'poster' => $a['poster_image'] ?? null,
            ];
        }

        return view('admin/artikel/index', [
            'articles'    => $formatted, 
            'q'           => $q,
            'currentPage' => $page,
            'totalPages'  => $pager->getPageCount()
        ]);
    }

    public function tambah(): string
    {
        return view('admin/artikel/tambah');
    }

    public function simpan(): \CodeIgniter\HTTP\RedirectResponse
    {
        $model   = new \App\Models\ArticleModel();
        $adminId = (int) (session()->get('admin_id') ?? 0);

        $rules = [
            'judul'    => 'required|min_length[5]|max_length[250]',
            'content'  => 'required|min_length[10]',
            'status'   => 'required|in_list[Draft,Terbit]',
            'poster'   => 'permit_empty|is_image[poster]|max_size[poster,2048]|mime_in[poster,image/jpg,image/jpeg,image/png,image/webp]|ext_in[poster,jpg,jpeg,png,webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $status = (string) $this->request->getPost('status');

        $file = $this->request->getFile('poster');
        $fileName = null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/poster', $fileName);
        }

        $model->insert([
            'judul'        => (string) $this->request->getPost('judul'),
            'poster_image' => $fileName,
            'content'      => (string) $this->request->getPost('content'),
            'status'       => $status,
            'published_at' => $status === 'Terbit' ? date('Y-m-d H:i:s') : null,
            'author_id'    => $adminId > 0 ? $adminId : null,
        ]);

        return redirect()->to('/admin/artikel')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $model = new \App\Models\ArticleModel();
        $a     = $model->find($id);
        if (! $a) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Artikel tidak ditemukan.');
        }

        return view('admin/artikel/edit', ['a' => $a]);
    }

    public function update(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $model = new \App\Models\ArticleModel();
        $a     = $model->find($id);
        if (! $a) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Artikel tidak ditemukan.');
        }

        $rules = [
            'judul'    => 'required|min_length[5]|max_length[250]',
            'content'  => 'required|min_length[10]',
            'status'   => 'required|in_list[Draft,Terbit]',
            'poster'   => 'permit_empty|is_image[poster]|max_size[poster,2048]|mime_in[poster,image/jpg,image/jpeg,image/png,image/webp]|ext_in[poster,jpg,jpeg,png,webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $status     = (string) $this->request->getPost('status');
        $publishedAt = $a['published_at'];

        // Atur published_at otomatis saat pertama kali diterbitkan
        if ($status === 'Terbit' && empty($publishedAt)) {
            $publishedAt = date('Y-m-d H:i:s');
        } elseif ($status === 'Draft') {
            $publishedAt = null;
        }

        $file = $this->request->getFile('poster');
        $fileName = $a['poster_image'] ?? null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/poster', $fileName);
        }

        $model->update($id, [
            'judul'        => (string) $this->request->getPost('judul'),
            'poster_image' => $fileName,
            'content'      => (string) $this->request->getPost('content'),
            'status'       => $status,
            'published_at' => $publishedAt,
        ]);

        return redirect()->to('/admin/artikel')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function hapus(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $model = new \App\Models\ArticleModel();
        $model->delete($id);

        return redirect()->to('/admin/artikel')->with('success', 'Artikel berhasil dihapus.');
    }
}
