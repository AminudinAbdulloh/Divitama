<?php

namespace App\Controllers;

class Kontak extends BaseController
{
    public function index(): string
    {
        return view('kontak/index');
    }

    public function kirim(): \CodeIgniter\HTTP\RedirectResponse
    {
        $rules = [
            'nama'     => 'required|min_length[2]|max_length[120]',
            'perusahaan' => 'permit_empty|max_length[150]',
            'email'    => 'required|valid_email|max_length[150]',
            'telepon'  => 'permit_empty|max_length[50]',
            'pesan'    => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $clientModel = new \App\Models\ClientModel();
        $requestModel = new \App\Models\ContactRequestModel();

        $nama = (string) $this->request->getPost('nama');
        $perusahaan = (string) ($this->request->getPost('perusahaan') ?? '');
        $email = (string) $this->request->getPost('email');
        $telepon = (string) ($this->request->getPost('telepon') ?? '');
        $pesan = (string) $this->request->getPost('pesan');

        // Upsert client by email
        $client = $clientModel->where('email', $email)->first();
        if ($client) {
            $clientModel->update($client['id'], [
                'nama' => $nama,
                'perusahaan' => $perusahaan !== '' ? $perusahaan : null,
                'telepon' => $telepon !== '' ? $telepon : null,
            ]);
            $clientId = (int) $client['id'];
        } else {
            $clientId = (int) $clientModel->insert([
                'nama' => $nama,
                'perusahaan' => $perusahaan !== '' ? $perusahaan : null,
                'email' => $email,
                'telepon' => $telepon !== '' ? $telepon : null,
            ], true);
        }

        $requestModel->insert([
            'client_id' => $clientId,
            'pesan'     => $pesan,
            'status'    => 'Baru',
        ]);

        return redirect()->to('/kontak')->with('success', 'Pesan berhasil dikirim!');
    }
}
