<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// app/Config/Routes.php
$routes->get('dashboard', 'Dashboard::index');

// Authentication routes
$routes->get('signin', 'Auth::signin');
$routes->post('signin', 'Auth::attempt');

// Protected routes
$routes->group('', ['filter' => 'auth'], static function ($routes) {

    $routes->get('mahasiswa', 'Mahasiswa::index');

    $routes->post('mahasiswa/create', 'Mahasiswa::create');
    $routes->post('mahasiswa/update', 'Mahasiswa::update');
    $routes->post('mahasiswa/delete', 'Mahasiswa::delete');

    $routes->post('logout', 'Auth::logout');

});

$routes->get('orders',   'Orders::index');
$routes->get('products', 'Products::index');