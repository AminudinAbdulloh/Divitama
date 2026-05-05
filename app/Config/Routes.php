<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ─── Public Routes ───────────────────────────────────────────────────────────
$routes->get('/', 'Home::index');
$routes->get('/layanan', 'Layanan::index');
$routes->get('/layanan/(:num)', 'Layanan::detail/$1');
$routes->get('/artikel', 'Artikel::index');
$routes->get('/artikel/(:num)', 'Artikel::detail/$1');
$routes->get('/kontak', 'Kontak::index');
$routes->post('/kontak/kirim', 'Kontak::kirim');

// ─── Auth Routes ────────────────────────────────────────────────────────────
$routes->get('/login', 'Auth::index');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');

// ─── Admin Routes ─────────────────────────────────────────────────────────────
$routes->group('admin', ['filter' => 'adminauth'], function ($routes) {
    $routes->get('/',        'Admin\Dashboard::index');
    $routes->get('layanan',  'Admin\Layanan::index');
    $routes->get('artikel',  'Admin\Artikel::index');
    $routes->get('pesan',    'Admin\Pesan::index');
    $routes->get('pengguna', 'Admin\Pengguna::index');
    $routes->get('pengaturan', 'Admin\Pengaturan::index');
    $routes->get('pengaturan/edit', 'Admin\Pengaturan::edit');
    $routes->post('pengaturan/update', 'Admin\Pengaturan::update');

    $routes->post('pesan/ubah-status/(:num)', 'Admin\Pesan::ubahStatus/$1');
    $routes->post('pesan/hapus/(:num)', 'Admin\Pesan::hapus/$1');

    // Layanan CRUD
    $routes->get('layanan/tambah', 'Admin\Layanan::tambah');
    $routes->post('layanan/simpan', 'Admin\Layanan::simpan');
    $routes->get('layanan/edit/(:num)', 'Admin\Layanan::edit/$1');
    $routes->post('layanan/update/(:num)', 'Admin\Layanan::update/$1');
    $routes->post('layanan/hapus/(:num)', 'Admin\Layanan::hapus/$1');

    // Artikel CRUD
    $routes->get('artikel/tambah', 'Admin\Artikel::tambah');
    $routes->post('artikel/simpan', 'Admin\Artikel::simpan');
    $routes->get('artikel/edit/(:num)', 'Admin\Artikel::edit/$1');
    $routes->post('artikel/update/(:num)', 'Admin\Artikel::update/$1');
    $routes->post('artikel/hapus/(:num)', 'Admin\Artikel::hapus/$1');

    // Pengguna CRUD (akun admin)
    $routes->get('pengguna/tambah', 'Admin\Pengguna::tambah');
    $routes->post('pengguna/simpan', 'Admin\Pengguna::simpan');
    $routes->get('pengguna/edit/(:num)', 'Admin\Pengguna::edit/$1');
    $routes->post('pengguna/update/(:num)', 'Admin\Pengguna::update/$1');
    $routes->post('pengguna/hapus/(:num)', 'Admin\Pengguna::hapus/$1');

    // Klien CRUD
    $routes->get('klien', 'Admin\Klien::index');
    $routes->get('klien/tambah', 'Admin\Klien::tambah');
    $routes->post('klien/simpan', 'Admin\Klien::simpan');
    $routes->get('klien/edit/(:num)', 'Admin\Klien::edit/$1');
    $routes->post('klien/update/(:num)', 'Admin\Klien::update/$1');
    $routes->post('klien/hapus/(:num)', 'Admin\Klien::hapus/$1');
});
