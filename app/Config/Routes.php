<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =========================
// DEFAULT
// =========================
$routes->get('/', 'Dashboard::index');


// =========================
// AUTH
// =========================
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::loginProcess');

$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::registerProcess');

$routes->get('/logout', 'Auth::logout');


// =========================
// REPORT (BUTUH LOGIN)
// =========================
$routes->group('report', ['filter' => 'auth'], function($routes) {

    // form tambah
    $routes->get('form', 'Report::form');

    // simpan data
    $routes->post('add', 'Report::add');

    // hapus (user sendiri / admin tetap dicek di controller)
    $routes->get('delete/(:num)', 'Report::delete/$1');

    // detail
    $routes->get('detail/(:num)', 'Report::detail/$1');

});


// =========================
// ADMIN (OPSIONAL)
// =========================
$routes->group('admin', ['filter' => 'admin'], function($routes) {

    // contoh (nanti kalau kamu buat controller admin)
    // $routes->get('dashboard', 'Admin::index');

});