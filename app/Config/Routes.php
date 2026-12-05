<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// app/Config/Routes.php
$routes->get('dashboard', 'Dashboard::index');

$routes->get('signin',  'Auth::signin');
$routes->post('signin', 'Auth::attempt');
$routes->get('logout',  'Auth::logout');

$routes->get('orders',   'Orders::index');
$routes->get('products', 'Products::index');