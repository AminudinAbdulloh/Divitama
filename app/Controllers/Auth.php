<?php

namespace App\Controllers;

use App\Models\AdminUserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('admin_logged_in') === true) {
            return redirect()->to('/admin');
        }

        return view('auth/login');
    }

    public function login()
    {
        $model = new AdminUserModel();

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Rate Limiting (Throttling)
        $throttler = \Config\Services::throttler();
        if ($throttler->check(md5($this->request->getIPAddress()), 5, MINUTE) === false) {
            return redirect()->back()->withInput()->with('error', 'Terlalu banyak percobaan login. Silakan coba lagi nanti.');
        }

        $email = (string) $this->request->getPost('email');
        $password = (string) $this->request->getPost('password');

        $user = $model->where('email', $email)->first();
        if (! $user) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        if (! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        session()->set([
            'admin_logged_in' => true,
            'admin_id'         => $user['id'],
            'admin_email'      => $user['email'],
            'admin_name'       => $user['name'] ?? '',
        ]);

        return redirect()->to('/admin');
    }

    public function logout()
    {
        session()->remove([
            'admin_logged_in',
            'admin_id',
            'admin_email',
            'admin_name',
        ]);

        return redirect()->to('/login');
    }
}

