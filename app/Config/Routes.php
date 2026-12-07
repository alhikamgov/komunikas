<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', function() {
    return redirect()->to('/login');
});

// ---------- Bendahara ----------
$routes->get('/login',          'AuthBendahara::login');
$routes->post('/login',         'AuthBendahara::attempt');
$routes->get('/logout',         'AuthBendahara::logout');

// ---------- Ketua ----------
$routes->get('/ketua/login',    'AuthKetua::login');
$routes->post('/ketua/login',   'AuthKetua::attempt');
$routes->get('/ketua/logout',   'AuthKetua::logout');

// ---------- Anggota ----------
$routes->get('/anggota/login',  'AuthAnggota::login');
$routes->post('/anggota/login', 'AuthAnggota::attempt');
$routes->get('/anggota/logout', 'AuthAnggota::logout');

// ---------- Bendahara protected ----------
$routes->group('bendahara', ['filter' => 'authBendahara'], function($routes) {
    $routes->get('dashboard', 'Dashboard::bendahara');
});

// ---------- Ketua protected (read-only, akan diperluas di modul 2) ----------
$routes->group('ketua', ['filter' => 'authKetua'], function($routes) {
    $routes->get('dashboard', 'Dashboard::ketua');
});

// ---------- Anggota protected ----------
$routes->group('anggota', ['filter' => 'authAnggota'], function($routes) {
    $routes->get('dashboard', 'Dashboard::anggota');
});