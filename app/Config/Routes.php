<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---------- ROOT REDIRECT ----------
$routes->get('manifest.json', 'Manifest::index');
$routes->get('/', function() { 
    return redirect()->to('/anggota/login');
});

// ---------- AUTH PENGURUS ----------
$routes->get('/login',  'Auth::login');
$routes->post('/login', 'Auth::attempt');
$routes->get('/logout', 'Auth::logout');

// ---------- AUTH ANGGOTA ----------
$routes->get('/anggota/login',  'AuthAnggota::login');
$routes->post('/anggota/login', 'AuthAnggota::attempt');
$routes->get('/anggota/logout', 'AuthAnggota::logout');

// ---------- WEBHOOK (tanpa auth, tanpa CSRF) ----------
$routes->post('webhook/doku', 'Webhook\Doku::index');

// ---------- BENDAHARA ----------
$routes->group('bendahara', ['filter' => 'authBendahara'], function($routes) {
    $routes->get('dashboard', 'Dashboard::bendahara');

    // Anggota
    $routes->get('anggota',                   'Bendahara\Anggota::index');
    $routes->get('anggota/create',            'Bendahara\Anggota::create');
    $routes->post('anggota/store',            'Bendahara\Anggota::store');
    $routes->get('anggota/edit/(:segment)',       'Bendahara\Anggota::edit/$1');
    $routes->post('anggota/update/(:segment)',    'Bendahara\Anggota::update/$1');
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

    // Laporan
    $routes->get('laporan',               'Bendahara\Laporan::index');
    $routes->get('laporan/bulanan/pdf',   'Bendahara\Laporan::exportBulananPdf');
    $routes->get('laporan/bulanan/excel', 'Bendahara\Laporan::exportBulananExcel');
    $routes->get('laporan/anggota/pdf',   'Bendahara\Laporan::exportAnggotaPdf');
    $routes->get('laporan/anggota/excel', 'Bendahara\Laporan::exportAnggotaExcel');
    $routes->get('riwayat-bayar', 'Bendahara\RiwayatBayar::index');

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
    $routes->get('laporan',                   'Ketua\Laporan::index');
    $routes->get('riwayat-bayar', 'Ketua\RiwayatBayar::index');
});

// ---------- ANGGOTA ----------
$routes->group('anggota', ['filter' => 'authAnggota'], function($routes) {
    $routes->get('dashboard',             'Dashboard::anggota');
    $routes->get('tagihan',               'Anggota\Tagihan::index');
    $routes->get('tagihan/detail/(:num)', 'Anggota\Tagihan::detail/$1');
    $routes->get('ubah-pin',  'Anggota\Profil::ubahPin');
    $routes->post('ubah-pin', 'Anggota\Profil::updatePin');

    // Pembayaran QRIS
    $routes->post('pembayaran/create/(:num)',    'Anggota\Pembayaran::create/$1');
    $routes->get('pembayaran/status/(:segment)', 'Anggota\Pembayaran::status/$1');
    $routes->get('pembayaran/check/(:segment)',  'Anggota\Pembayaran::check/$1');
    $routes->get('pembayaran/finish',            'Anggota\Pembayaran::finish');
});