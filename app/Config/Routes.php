<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---------- PUBLIK ----------
$routes->get('/',                'Home::index');
$routes->post('cek-tagihan',     'Home::cekTagihan');
$routes->get('cek-tagihan',      'Home::hasilCek');
$routes->get('cek-tagihan/reset','Home::resetCek');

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

    // Anggota
    $routes->get('anggota',                   'Bendahara\Anggota::index');
    $routes->get('anggota/create',            'Bendahara\Anggota::create');
    $routes->post('anggota/store',            'Bendahara\Anggota::store');
    $routes->get('anggota/edit/(:num)',       'Bendahara\Anggota::edit/$1');
    $routes->post('anggota/update/(:num)',    'Bendahara\Anggota::update/$1');
    $routes->post('anggota/delete/(:num)',    'Bendahara\Anggota::delete/$1');
    $routes->get('anggota/detail/(:segment)', 'Bendahara\Anggota::detail/$1');
    $routes->get('anggota/import',            'Bendahara\Anggota::importForm');
    $routes->post('anggota/import',           'Bendahara\Anggota::import');

    // Tagihan
    $routes->get('tagihan',                   'Bendahara\Tagihan::index');
    $routes->get('tagihan/create',            'Bendahara\Tagihan::create');
    $routes->post('tagihan/store',            'Bendahara\Tagihan::store');
    $routes->get('tagihan/massal',            'Bendahara\Tagihan::massalForm');
    $routes->post('tagihan/massal',           'Bendahara\Tagihan::storeMassal');
    $routes->get('tagihan/edit/(:num)',       'Bendahara\Tagihan::edit/$1');
    $routes->post('tagihan/update/(:num)',    'Bendahara\Tagihan::update/$1');
    $routes->post('tagihan/delete/(:num)',    'Bendahara\Tagihan::delete/$1');
    $routes->get('tagihan/detail/(:num)',     'Bendahara\Tagihan::detail/$1');

    // Kas Besar
    $routes->get('kas-besar',                 'Bendahara\KasBesar::index');
    $routes->get('kas-besar/create',          'Bendahara\KasBesar::create');
    $routes->post('kas-besar/store',          'Bendahara\KasBesar::store');
    $routes->get('kas-besar/edit/(:num)',     'Bendahara\KasBesar::edit/$1');
    $routes->post('kas-besar/update/(:num)',  'Bendahara\KasBesar::update/$1');
    $routes->post('kas-besar/delete/(:num)',  'Bendahara\KasBesar::delete/$1');
    $routes->get('kas-besar/pdf',             'Bendahara\KasBesar::exportPdf');
    $routes->get('kas-besar/excel',           'Bendahara\KasBesar::exportExcel');

    // Laporan
    $routes->get('laporan',               'Bendahara\Laporan::index');
    $routes->get('laporan/bulanan',       'Bendahara\Laporan::bulanan');
    $routes->get('laporan/bulanan/pdf',   'Bendahara\Laporan::exportBulananPdf');
    $routes->get('laporan/bulanan/excel', 'Bendahara\Laporan::exportBulananExcel');
    $routes->get('laporan/anggota',       'Bendahara\Laporan::anggota');
    $routes->get('laporan/anggota/pdf',   'Bendahara\Laporan::exportAnggotaPdf');
    $routes->get('laporan/anggota/excel', 'Bendahara\Laporan::exportAnggotaExcel');
    $routes->get('laporan/tagihan',       'Bendahara\Laporan::tagihan');
    $routes->get('laporan/tagihan/pdf',   'Bendahara\Laporan::exportTagihanPdf');
    $routes->get('laporan/tagihan/excel', 'Bendahara\Laporan::exportTagihanExcel');

    // Pengaturan
    $routes->get('pengaturan',  'Bendahara\Pengaturan::index');
    $routes->post('pengaturan', 'Bendahara\Pengaturan::update');
});

// ---------- KETUA ----------
$routes->group('ketua', ['filter' => 'authKetua'], function($routes) {
    $routes->get('dashboard',                 'Dashboard::ketua');
    $routes->get('anggota',                   'Ketua\Anggota::index');
    $routes->get('anggota/detail/(:segment)', 'Ketua\Anggota::detail/$1');
    $routes->get('tagihan',                   'Ketua\Tagihan::index');
    $routes->get('tagihan/detail/(:num)',     'Ketua\Tagihan::detail/$1');
    $routes->get('kas-besar',                 'Ketua\KasBesar::index');
    $routes->get('laporan',                   'Ketua\Laporan::index');
    $routes->get('laporan/bulanan',           'Ketua\Laporan::bulanan');
    $routes->get('laporan/anggota',           'Ketua\Laporan::anggota');
    $routes->get('laporan/tagihan',           'Ketua\Laporan::tagihan');
    $routes->get('log',                       'Ketua\LogAktivitas::index');
    $routes->post('log/bersihkan',            'Ketua\LogAktivitas::bersihkan');
});

// ---------- ANGGOTA ----------
$routes->group('anggota', ['filter' => 'authAnggota'], function($routes) {
    $routes->get('dashboard',             'Dashboard::anggota');
    $routes->get('tagihan',               'Anggota\Tagihan::index');
    $routes->get('tagihan/detail/(:num)', 'Anggota\Tagihan::detail/$1');
    $routes->get('kas-besar',             'Anggota\KasBesar::index');
});