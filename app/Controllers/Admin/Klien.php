<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ClientLogoModel;

class Klien extends BaseController
{
    public function index()
    {
        helper('pagination');
        $model = new ClientLogoModel();
        $q = trim((string) ($this->request->getGet('q') ?? ''));
        $page = (int)($this->request->getGet('page') ?? 1);
        $perPage = 10;

        $builder = $model->orderBy('id', 'DESC');
        if ($q !== '') {
            $builder->like('name', $q);
        }
        
        $data['clients'] = $builder->paginate($perPage, 'default', $page);
        $data['q'] = $q;
        $data['currentPage'] = $page;
        $data['totalPages'] = $model->pager->getPageCount();

        return view('admin/klien/index', $data);
    }

    public function tambah()
    {
        return view('admin/klien/tambah');
    }

    public function simpan()
    {
        $rules = [
            'name' => 'required|max_length[255]',
            'logo' => 'uploaded[logo]|is_image[logo]|max_size[logo,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('logo');
        $fileName = $file->getRandomName();
        
        if (!is_dir(FCPATH . 'uploads/klien')) {
            mkdir(FCPATH . 'uploads/klien', 0777, true);
        }
        
        $file->move(FCPATH . 'uploads/klien', $fileName);

        $model = new ClientLogoModel();
        $model->insert([
            'name' => $this->request->getPost('name'),
            'logo' => $fileName,
        ]);

        return redirect()->to('/admin/klien')->with('success', 'Klien berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $model = new ClientLogoModel();
        $klien = $model->find($id);

        if (!$klien) {
            return redirect()->to('/admin/klien')->with('error', 'Klien tidak ditemukan.');
        }

        return view('admin/klien/edit', ['klien' => $klien]);
    }

    public function update(int $id)
    {
        $model = new ClientLogoModel();
        $klien = $model->find($id);

        if (!$klien) {
            return redirect()->to('/admin/klien')->with('error', 'Klien tidak ditemukan.');
        }

        $rules = ['name' => 'required|max_length[255]'];
        $file = $this->request->getFile('logo');
        $hasNewLogo = $file && $file->isValid() && !$file->hasMoved();

        if ($hasNewLogo) {
            $rules['logo'] = 'is_image[logo]|max_size[logo,2048]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = ['name' => $this->request->getPost('name')];

        if ($hasNewLogo) {
            // Hapus logo lama
            if (!empty($klien['logo']) && file_exists(FCPATH . 'uploads/klien/' . $klien['logo'])) {
                unlink(FCPATH . 'uploads/klien/' . $klien['logo']);
            }
            $fileName = $file->getRandomName();
            if (!is_dir(FCPATH . 'uploads/klien')) {
                mkdir(FCPATH . 'uploads/klien', 0777, true);
            }
            $file->move(FCPATH . 'uploads/klien', $fileName);
            $data['logo'] = $fileName;
        }

        $model->update($id, $data);

        return redirect()->to('/admin/klien')->with('success', 'Klien berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $model = new ClientLogoModel();
        $klien = $model->find($id);

        if ($klien) {
            if (!empty($klien['logo']) && file_exists(FCPATH . 'uploads/klien/' . $klien['logo'])) {
                unlink(FCPATH . 'uploads/klien/' . $klien['logo']);
            }
            $model->delete($id);
        }

        return redirect()->to('/admin/klien')->with('success', 'Klien berhasil dihapus.');
    }
}
