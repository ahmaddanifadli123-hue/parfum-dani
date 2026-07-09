<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth::index');
$routes->post('/auth/login', 'Auth::login');
$routes->get('/auth/logout', 'Auth::logout');

$routes->get('/admin', 'Admin::index');
$routes->post('/admin/save', 'Admin::save');
$routes->post('/admin/update/(:num)', 'Admin::update/$1');
$routes->get('/admin/delete/(:num)', 'Admin::delete/$1');

$routes->get('/user', 'User::index');
$routes->get('/user/detail/(:num)', 'User::detail/$1');
$routes->get('/user/checkout/(:num)', 'User::checkout/$1');
$routes->get('/user/cetak/(:num)', 'User::cetak/$1');
