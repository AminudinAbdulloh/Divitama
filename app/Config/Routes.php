<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/layanan', 'Home::layanan');
$routes->get('/artikel', 'Home::artikel');
$routes->get('/kontak', 'Home::kontak');
