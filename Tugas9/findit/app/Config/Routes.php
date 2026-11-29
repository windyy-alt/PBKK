<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('explore', 'Home::explore');
$routes->get('admin', 'Admin::index', [
    'filter' => 'auth:admin'
]);
$routes->get('reports/create', 'Reports::create', [
    'filter' => 'auth:user'
]);
$routes->post('reports/store', 'Reports::store', [
    'filter' => 'auth:user'
]);
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->setAutoRoute(false);
$routes->post('logout', 'Auth::logout', [
    'filter' => 'auth'
]);

$routes->get('reports/(:num)/edit', 'Reports::edit/$1', [
    'filter' => 'auth:user'
]);

$routes->post('reports/(:num)/update', 'Reports::update/$1', [
    'filter' => 'auth:user'
]);

$routes->post('reports/(:num)/delete', 'Reports::delete/$1', [
    'filter' => 'auth:user'
]);

$routes->get('admin/reports', 'Admin::reports', [
    'filter' => 'auth:admin'
]);

$routes->post(
    'admin/reports/(:num)/status',
    'Admin::updateReportStatus/$1',
    ['filter' => 'auth:admin']
);

$routes->get('admin/users', 'Admin::users', [
    'filter' => 'auth:admin'
]);

$routes->get(
    'reports/(:num)/claim',
    'Claims::create/$1',
    ['filter' => 'auth:user']
);

$routes->post(
    'reports/(:num)/claim',
    'Claims::store/$1',
    ['filter' => 'auth:user']
);

$routes->get(
    'admin/claims',
    'Admin::claims',
    ['filter' => 'auth:admin']
);

$routes->post(
    'admin/claims/(:num)/review',
    'Admin::reviewClaim/$1',
    ['filter' => 'auth:admin']
);

$routes->get('my-claims', 'Claims::index', [
    'filter' => 'auth:user'
]);


