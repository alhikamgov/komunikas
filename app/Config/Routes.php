<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---------- PUBLIK ----------
$routes->get('/',              'Home::index');
$routes->post('cek-tagihan',   'Home::cekTagihan');
$routes->get('cek-tagihan',    'Home::hasilCek');
$routes->get('cek-tagihan/reset', 'Home::resetCek');

// ---------- AUTH ----------
$routes->get('/login',  'AuthBendahara::login');
$routes->post('/login', 'AuthBendahara::attempt');
$routes->get('/logout', 'AuthBendahara::logout');

$routes->get('/ketua/login',  'AuthKetua::login');
$routes->post('/ketua/login', 'AuthKetua::attempt');
$routes->get('/ketua/logout', 'AuthKetua::logout');

$routes->get('/anggota/login',  'AuthAnggota::login');
$routes->post('/anggota/login', 'AuthAnggota::attempt');
$routes->get('/anggota/logout', 'AuthAnggota::logout');

// ---------- BENDAHARA ----------
$routes->group('bendahara', ['filter' => 'authBendahara'], function($routes) {
    $routes->get('dashboard', 'Dashboard::bendahara');

    $routes->get('anggota',                   'Bendahara\Anggota::index');
    $routes->get('anggota/create',            'Bendahara\Anggota::create');
    $routes->post('anggota/store',            'Bendahara\Anggota::store');
    $routes->get('anggota/edit/(:num)',       'Bendahara\Anggota::edit/$1');
    $routes->post('anggota/update/(:num)',    'Bendahara\Anggota::update/$1');
    $routes->post('anggota/delete/(:num)',    'Bendahara\Anggota::delete/$1');
    $routes->get('anggota/detail/(:segment)', 'Bendahara\Anggota::detail/$1');
    $routes->get('anggota/import',            'Bendahara\Anggota::importForm');
    $routes->post('anggota/import',           'Bendahara\Anggota::import');

    $routes->get('tagihan',                   'Bendahara\Tagihan::index');
    $routes->get('tagihan/create',            'Bendahara\Tagihan::create');
    $routes->post('tagihan/store',            'Bendahara\Tagihan::store');
    $routes->get('tagihan/massal',            'Bendahara\Tagihan::massalForm');
    $routes->post('tagihan/massal',           'Bendahara\Tagihan::storeMassal');
    $routes->get('tagihan/edit/(:num)',       'Bendahara\Tagihan::edit/$1');
    $routes->post('tagihan/update/(:num)',    'Bendahara\Tagihan::update/$1');
    $routes->post('tagihan/delete/(:num)',    'Bendahara\Tagihan::delete/$1');
    $routes->get('tagihan/detail/(:num)',     'Bendahara\Tagihan::detail/$1');

    $routes->get('log',                       'Bendahara\LogAktivitas::index');
});

// ---------- KETUA (read-only) ----------
$routes->group('ketua', ['filter' => 'authKetua'], function($routes) {
    $routes->get('dashboard',                 'Dashboard::ketua');
    $routes->get('anggota',                   'Ketua\Anggota::index');
    $routes->get('anggota/detail/(:segment)', 'Ketua\Anggota::detail/$1');
    $routes->get('tagihan',                   'Ketua\Tagihan::index');
    $routes->get('tagihan/detail/(:num)',     'Ketua\Tagihan::detail/$1');
    $routes->get('log',                       'Ketua\LogAktivitas::index');
});

// ---------- ANGGOTA ----------
$routes->group('anggota', ['filter' => 'authAnggota'], function($routes) {
    $routes->get('dashboard',             'Dashboard::anggota');
    $routes->get('tagihan',               'Anggota\Tagihan::index');
    $routes->get('tagihan/detail/(:num)', 'Anggota\Tagihan::detail/$1');
});