<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Layanan extends BaseController
{
    public function index(): string
    {
        helper('pagination');
        $model = new \App\Models\ServiceModel();
        $q = trim((string) ($this->request->getGet('q') ?? ''));
        $page = (int)($this->request->getGet('page') ?? 1);
        $perPage = 10;

        $builder = $model->orderBy('id', 'DESC');
        if ($q !== '') {
            $builder->like('name', $q);
        }
        $layanan = $builder->paginate($perPage, 'default', $page);
        $pager = $model->pager;

        return view('admin/layanan/index', [
            'layanan'     => $layanan, 
            'q'           => $q,
            'currentPage' => $page,
            'totalPages'  => $pager->getPageCount()
        ]);
    }

    public function tambah(): string
    {
        return view('admin/layanan/tambah');
    }

    public function simpan(): \CodeIgniter\HTTP\RedirectResponse
    {
        $model = new \App\Models\ServiceModel();

        $rules = [
            'name'     => 'required|min_length[2]|max_length[200]',
            'status'   => 'required|in_list[Aktif,Nonaktif]',
            'deskripsi' => 'permit_empty',
            'features'  => 'permit_empty',
        ];

        $posterFile = $this->request->getFile('poster');
        if ($posterFile && $posterFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['poster'] = 'max_size[poster,2048]|is_image[poster]|mime_in[poster,image/jpg,image/jpeg,image/png,image/webp]|ext_in[poster,jpg,jpeg,png,webp]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $posterName = null;
        $posterFile = $this->request->getFile('poster');
        if ($posterFile && $posterFile->isValid() && ! $posterFile->hasMoved()) {
            $posterName = $posterFile->getRandomName();
            $posterFile->move(FCPATH . 'uploads/poster', $posterName);
        }

        $features = $this->parseFeatures((string) $this->request->getPost('features'));

        $model->insert([
            'name'          => (string) $this->request->getPost('name'),
            'status'        => (string) $this->request->getPost('status'),
            'poster_image'  => $posterName,
            'deskripsi'     => $this->request->getPost('deskripsi') ?: null,
            'features_json' => $features,
        ]);

        return redirect()->to('/admin/layanan')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $model = new \App\Models\ServiceModel();
        $d     = $model->find($id);
        if (! $d) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Layanan tidak ditemukan.');
        }

        return view('admin/layanan/edit', ['d' => $d]);
    }

    public function update(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $model = new \App\Models\ServiceModel();
        $d     = $model->find($id);
        if (! $d) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Layanan tidak ditemukan.');
        }

        $rules = [
            'name'      => 'required|min_length[2]|max_length[200]',
            'status'    => 'required|in_list[Aktif,Nonaktif]',
            'deskripsi' => 'permit_empty',
            'features'  => 'permit_empty',
        ];

        $posterFile = $this->request->getFile('poster');
        if ($posterFile && $posterFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['poster'] = 'max_size[poster,2048]|is_image[poster]|mime_in[poster,image/jpg,image/jpeg,image/png,image/webp]|ext_in[poster,jpg,jpeg,png,webp]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $posterName = $d['poster_image'] ?? null;
        $posterFile = $this->request->getFile('poster');
        if ($posterFile && $posterFile->isValid() && ! $posterFile->hasMoved()) {
            $posterName = $posterFile->getRandomName();
            $posterFile->move(FCPATH . 'uploads/poster', $posterName);
            // Optional: delete old poster here if you want
            if (!empty($d['poster_image']) && file_exists(FCPATH . 'uploads/poster/' . $d['poster_image'])) {
                unlink(FCPATH . 'uploads/poster/' . $d['poster_image']);
            }
        }

        $features = $this->parseFeatures((string) $this->request->getPost('features'));

        $model->update($id, [
            'name'          => (string) $this->request->getPost('name'),
            'status'        => (string) $this->request->getPost('status'),
            'poster_image'  => $posterName,
            'deskripsi'     => $this->request->getPost('deskripsi') ?: null,
            'features_json' => $features,
        ]);

        return redirect()->to('/admin/layanan')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function hapus(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $model = new \App\Models\ServiceModel();
        $model->delete($id);

        return redirect()->to('/admin/layanan')->with('success', 'Layanan berhasil dihapus.');
    }

    /**
     * Parse textarea multiline menjadi array fitur.
     *
     * Input: "Fitur A\nFitur B\n" -> output: ["Fitur A","Fitur B"]
     */
    private function parseFeatures(string $raw): array
    {
        $lines    = preg_split("/\r\n|\n|\r/", $raw) ?: [];
        $features = [];
        foreach ($lines as $line) {
            $line = trim((string) $line);
            if ($line !== '') {
                $features[] = $line;
            }
        }

        return $features;
    }
}
