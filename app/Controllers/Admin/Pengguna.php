<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Pengguna extends BaseController
{
    public function index(): string
    {
        helper('pagination');
        $model = new \App\Models\AdminUserModel();
        $q = trim((string) ($this->request->getGet('q') ?? ''));
        $page = (int)($this->request->getGet('page') ?? 1);
        $perPage = 10;

        $builder = $model->orderBy('id', 'DESC');
        if ($q !== '') {
            $builder->groupStart()
                ->like('name', $q)
                ->orLike('email', $q)
            ->groupEnd();
        }
        $users = $builder->paginate($perPage, 'default', $page);

        return view('admin/pengguna/index', [
            'users'       => $users, 
            'q'           => $q,
            'currentPage' => $page,
            'totalPages'  => $model->pager->getPageCount()
        ]);
    }

    public function tambah(): string
    {
        return view('admin/pengguna/tambah');
    }

    public function simpan(): \CodeIgniter\HTTP\RedirectResponse
    {
        $model = new \App\Models\AdminUserModel();

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[150]|is_unique[admin_users.email]',
            'password' => 'required|min_length[6]|max_length[255]',
            'role' => 'permit_empty|max_length[30]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $role = (string) ($this->request->getPost('role') ?? 'admin') ?: 'admin';

        $model->insert([
            'name' => (string) $this->request->getPost('name'),
            'email' => (string) $this->request->getPost('email'),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'role' => $role,
        ]);

        return redirect()->to('/admin/pengguna')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $model = new \App\Models\AdminUserModel();
        $u = $model->find($id);
        if (! $u) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Pengguna tidak ditemukan.');
        }

        return view('admin/pengguna/edit', ['u' => $u]);
    }

    public function update(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $model = new \App\Models\AdminUserModel();
        $u = $model->find($id);
        if (! $u) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Pengguna tidak ditemukan.');
        }

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[150]',
            'role' => 'permit_empty|max_length[30]',
            'password' => 'permit_empty|min_length[6]|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $role = (string) ($this->request->getPost('role') ?? 'admin') ?: 'admin';

        $data = [
            'name' => (string) $this->request->getPost('name'),
            'email' => (string) $this->request->getPost('email'),
            'role' => $role,
        ];

        $password = (string) ($this->request->getPost('password') ?? '');
        if ($password !== '') {
            $data['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $model->update($id, $data);

        return redirect()->to('/admin/pengguna')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function hapus(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $model = new \App\Models\AdminUserModel();
        $model->delete($id);

        return redirect()->to('/admin/pengguna')->with('success', 'Pengguna berhasil dihapus.');
    }
}
