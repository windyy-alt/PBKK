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
$routes->get('admin/products', 'Inventory::products', [
    'filter' => 'auth:admin'
]);

$routes->get('admin/categories', 'Inventory::categories', [
    'filter' => 'auth:admin'
]);

$routes->post('admin/products/save', 'Inventory::saveProduct', [
    'filter' => ['auth:admin', 'csrf']
]);

$routes->post('admin/products/delete/(:num)', 'Inventory::deleteProduct/$1', [
    'filter' => ['auth:admin', 'csrf']
]);

$routes->post('admin/categories/save', 'Inventory::saveCategory', [
    'filter' => ['auth:admin', 'csrf']
]);

$routes->post('admin/categories/delete/(:num)', 'Inventory::deleteCategory/$1', [
    'filter' => ['auth:admin', 'csrf']
]);
$routes->get('cart', 'Cart::index');

$routes->post('cart/add/(:num)', 'Cart::add/$1', [
    'filter' => 'csrf'
]);

$routes->post('cart/remove/(:num)', 'Cart::remove/$1', [
    'filter' => 'csrf'
]);

$routes->post('checkout', 'Cart::checkout', [
    'filter' => ['auth:customer', 'csrf']
]);
$routes->get('orders', 'Orders::index', [
    'filter' => 'auth:customer'
]);

$routes->get('admin/orders', 'Orders::manage', [
    'filter' => 'auth:admin'
]);

$routes->post('admin/orders/update/(:num)', 'Orders::update/$1', [
    'filter' => ['auth:admin', 'csrf']
]);
