<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'AsetController::index');
$routes->get('aset/tambah', 'AsetController::tambah');
$routes->post('aset', 'AsetController::simpan');
$routes->get('aset/ubah/(:num)', 'AsetController::ubah/$1');
$routes->post('aset/ubah/(:num)', 'AsetController::perbarui/$1');
$routes->post('aset/hapus/(:num)', 'AsetController::hapus/$1');
