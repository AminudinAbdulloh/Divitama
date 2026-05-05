<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;

class Pesan extends BaseController
{
    public function index(): string
    {
        helper('pagination');
        $db = \Config\Database::connect();
        $q = trim((string) ($this->request->getGet('q') ?? ''));
        $page = (int)($this->request->getGet('page') ?? 1);
        $perPage = 10;

        $builder = $db->table('contact_requests')
            ->select([
                'contact_requests.id',
                'contact_requests.pesan',
                'contact_requests.status',
                'contact_requests.created_at',
                'clients.nama',
                'clients.perusahaan',
                'clients.email',
                'clients.telepon as phone',
            ])
            ->join('clients', 'clients.id = contact_requests.client_id', 'left')
            ->orderBy('contact_requests.created_at', 'DESC');

        if ($q !== '') {
            $builder->groupStart()
                ->like('clients.nama', $q)
                ->orLike('clients.email', $q)
                ->orLike('clients.telepon', $q)
            ->groupEnd();
        }

        // Count query
        $countBuilder = $db->table('contact_requests')
            ->join('clients', 'clients.id = contact_requests.client_id', 'left');
        if ($q !== '') {
            $countBuilder->groupStart()
                ->like('clients.nama', $q)
                ->orLike('clients.email', $q)
                ->orLike('clients.telepon', $q)
            ->groupEnd();
        }
        $total = $countBuilder->countAllResults();
        
        $messages = $builder->get($perPage, ($page - 1) * $perPage)->getResultArray();
        $totalPages = ceil($total / $perPage);

        return view('admin/pesan/index', [
            'messages'    => $messages, 
            'q'           => $q,
            'currentPage' => $page,
            'totalPages'  => $totalPages
        ]);
    }

    public function ubahStatus(int $id): RedirectResponse
    {
        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['Diproses', 'Selesai'], true)) {
            return redirect()->to('/admin/pesan')->with('error', 'Status tidak valid.');
        }

        $model = new \App\Models\ContactRequestModel();
        $ok = $model->update($id, ['status' => $status]);
        if (! $ok) {
            return redirect()->to('/admin/pesan')->with('error', 'Gagal memperbarui status.');
        }

        return redirect()->to('/admin/pesan')->with('success', 'Status pesan diperbarui.');
    }

    public function hapus(int $id): RedirectResponse
    {
        $model = new \App\Models\ContactRequestModel();
        if ($model->delete($id)) {
            return redirect()->to('/admin/pesan')->with('success', 'Pesan berhasil dihapus.');
        }
        return redirect()->to('/admin/pesan')->with('error', 'Gagal menghapus pesan.');
    }
}
