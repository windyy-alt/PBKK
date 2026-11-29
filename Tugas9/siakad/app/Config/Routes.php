<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth::index');
$routes->post('login', 'Auth::login', ['filter' => 'csrf']);
$routes->post('logout', 'Auth::logout', ['filter' => 'csrf']);
$routes->get('dashboard', 'Dashboard::index', [
    'filter' => 'auth'
]);
$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {

    $routes->get('(:segment)', 'Admin::index/$1');

    $routes->post('(:segment)/save', 'Admin::save/$1', [
        'filter' => 'csrf'
    ]);

    $routes->post('(:segment)/delete/(:num)', 'Admin::delete/$1/$2', [
        'filter' => 'csrf'
    ]);
});

$routes->group('mahasiswa', ['filter' => 'auth:mahasiswa'], function ($routes) {

    $routes->get('krs', 'Mahasiswa::krs');

    $routes->post('krs/ambil', 'Mahasiswa::ambil', [
        'filter' => 'csrf'
    ]);

    $routes->post('krs/batal/(:num)', 'Mahasiswa::batal/$1', [
        'filter' => 'csrf'
    ]);
});

$routes->get('dosen/matakuliah', 'Dosen::matakuliah', [
    'filter' => 'auth:dosen'
]);

$routes->get('dosen/nilai', 'Dosen::nilai', [
    'filter' => 'auth:dosen'
]);

$routes->post('dosen/nilai/simpan/(:num)', 'Dosen::simpan/$1', [
    'filter' => ['auth:dosen', 'csrf']
]);
$routes->get('mahasiswa/khs', 'Mahasiswa::khs', [
    'filter' => 'auth:mahasiswa'
]);

$routes->get('mahasiswa/transkrip', 'Mahasiswa::transkrip', [
    'filter' => 'auth:mahasiswa'
]);
