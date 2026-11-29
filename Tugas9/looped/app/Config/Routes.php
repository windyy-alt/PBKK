<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Shop::index');
$routes->get('shop', 'Shop::index');
$routes->get('product/(:num)', 'Shop::detail/$1');
$routes->get('login', 'Auth::index');
$routes->get('register', 'Auth::register');

$routes->post('login', 'Auth::login', [
    'filter' => 'csrf'
]);

$routes->post('register', 'Auth::store', [
    'filter' => 'csrf'
]);

$routes->post('logout', 'Auth::logout', [
    'filter' => 'csrf'
]);

$routes->get('admin', 'Admin::index', [
    'filter' => 'auth:admin'
]);
