<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('pages/home', [
            'activePage' => 'home',
            'pageTitle'  => 'Divitama Consulting',
        ]);
    }

    public function layanan(): string
    {
        return view('pages/layanan', [
            'activePage' => 'layanan',
            'pageTitle'  => 'Layanan - Divitama Consulting',
        ]);
    }

    public function artikel(): string
    {
        return view('pages/artikel', [
            'activePage' => 'artikel',
            'pageTitle'  => 'Artikel - Divitama Consulting',
        ]);
    }

    public function kontak(): string
    {
        return view('pages/kontak', [
            'activePage' => 'kontak',
            'pageTitle'  => 'Kontak - Divitama Consulting',
        ]);
    }
}
