<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('pages/home', ['title' => 'Divitama Consulting - Home']);
    }

    public function layanan(): string
    {
        return view('pages/layanan', ['title' => 'Divitama Consulting - Layanan']);
    }

    public function artikel(): string
    {
        return view('pages/artikel', ['title' => 'Divitama Consulting - Artikel']);
    }

    public function kontak(): string
    {
        return view('pages/kontak', ['title' => 'Divitama Consulting - Kontak']);
    }
}
