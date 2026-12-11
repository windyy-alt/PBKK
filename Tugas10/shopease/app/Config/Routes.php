<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'HomeController::index', ['as' => 'home']);
$routes->get('catalog', 'HomeController::catalog', ['as' => 'catalog']);
$routes->get('product/(:segment)', 'HomeController::detail/$1', ['as' => 'product.detail']);
$routes->get('about', 'HomeController::about', ['as' => 'about']);
$routes->get('contact', 'HomeController::contact', ['as' => 'contact']);
