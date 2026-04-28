<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ─── Public Routes ───────────────────────────────────────────────────────────
$routes->get('/', 'Home::index');
$routes->get('/layanan', 'Layanan::index');
$routes->get('/artikel', 'Artikel::index');
$routes->get('/kontak', 'Kontak::index');
$routes->post('/kontak/kirim', 'Kontak::kirim');

// ─── Admin Routes ─────────────────────────────────────────────────────────────
$routes->group('admin', function ($routes) {
    $routes->get('/',        'Admin\Dashboard::index');
    $routes->get('layanan',  'Admin\Layanan::index');
    $routes->get('artikel',  'Admin\Artikel::index');
    $routes->get('pesan',    'Admin\Pesan::index');
    $routes->get('pengguna', 'Admin\Pengguna::index');
    $routes->get('pengaturan', 'Admin\Pengaturan::index');
});
