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
            'nama'     => 'required|min_length[2]|max_length[100]',
            'email'    => 'required|valid_email',
            'pesan'    => 'required|min_length[10]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // TODO: Simpan ke database atau kirim email
        return redirect()->to('/kontak')->with('success', 'Pesan berhasil dikirim! Tim kami akan segera menghubungi Anda.');
    }
}
