<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('pages/home');
    }

    public function layanan(): string
    {
        return view('pages/layanan');
    }

    public function artikel(): string
    {
        return view('pages/artikel');
    }

    public function kontak(): string
    {
        return view('pages/kontak');
    }
}
