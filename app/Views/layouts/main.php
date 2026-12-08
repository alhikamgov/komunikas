<?php
$namaUser = session()->get('bendahara_nama')
         ?? session()->get('ketua_nama')
         ?? session()->get('anggota_nama')
         ?? '';
$roleLabel = session()->get('bendahara_id') ? 'Bendahara'
           : (session()->get('ketua_id') ? 'Ketua' : 'Anggota');
$logoutUrl = session()->get('bendahara_id') ? 'logout'
           : (session()->get('ketua_id') ? 'ketua/logout' : 'anggota/logout');
$current = uri_string();
$isBendahara = (bool) session()->get('bendahara_id');
$isKetua     = (bool) session()->get('ketua_id');

$appName     = app_setting('nama_organisasi', 'KomuniKas');
$logoUrl     = app_logo_url();
$themePrimary      = app_tema('primary', '#7FB77E');
$themePrimaryDark  = app_tema('primary_dark', '#5B8A72');
$themeSecondary    = app_tema('secondary', '#D4E7C5');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard') ?> — <?= esc($appName) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/theme.css') ?>" rel="stylesheet">
    <style>
        :root {
            --primary: <?= esc($themePrimary) ?>;
            --primary-dark: <?= esc($themePrimaryDark) ?>;
            --secondary: <?= esc($themeSecondary) ?>;
        }
    </style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">
                <?php if ($logoUrl): ?>
                    <img src="<?= esc($logoUrl) ?>?v=<?= time() ?>" alt="Logo"
                         style="width:100%;height:100%;object-fit:contain;border-radius:6px;">
                <?php else: ?>
                    <i class="bi bi-wallet2"></i>
                <?php endif; ?>
            </div>
            <div>
                <div class="brand-name"><?= esc($appName) ?></div>
                <small><?= esc($namaUser) ?></small>
            </div>
        </div>

        <ul class="sidebar-menu">
            <?php if ($isBendahara): ?>
                <li><a href="<?= base_url('bendahara/dashboard') ?>" class="<?= $current === 'bendahara/dashboard' ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li><a href="<?= base_url('bendahara/anggota') ?>" class="<?= str_starts_with($current, 'bendahara/anggota') ? 'active' : '' ?>"><i class="bi bi-people"></i> Anggota</a></li>
                <li><a href="<?= base_url('bendahara/tagihan') ?>" class="<?= str_starts_with($current, 'bendahara/tagihan') ? 'active' : '' ?>"><i class="bi bi-receipt"></i> Tagihan</a></li>
                <li><a href="<?= base_url('bendahara/kas-besar') ?>" class="<?= str_starts_with($current, 'bendahara/kas-besar') ? 'active' : '' ?>"><i class="bi bi-safe"></i> Kas Besar</a></li>
                <li><a href="#" title="Modul 3 (ditunda)" style="opacity:.5"><i class="bi bi-cash-stack"></i> Pembayaran</a></li>
                <li><a href="<?= base_url('bendahara/laporan') ?>" class="<?= str_starts_with($current, 'bendahara/laporan') ? 'active' : '' ?>"><i class="bi bi-bar-chart"></i> Laporan</a></li>
                <li><a href="<?= base_url('bendahara/pengaturan') ?>" class="<?= str_starts_with($current, 'bendahara/pengaturan') ? 'active' : '' ?>"><i class="bi bi-gear"></i> Pengaturan</a></li>
            <?php elseif ($isKetua): ?>
                <li><a href="<?= base_url('ketua/dashboard') ?>" class="<?= $current === 'ketua/dashboard' ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li><a href="<?= base_url('ketua/anggota') ?>" class="<?= str_starts_with($current, 'ketua/anggota') ? 'active' : '' ?>"><i class="bi bi-people"></i> Anggota</a></li>
                <li><a href="<?= base_url('ketua/tagihan') ?>" class="<?= str_starts_with($current, 'ketua/tagihan') ? 'active' : '' ?>"><i class="bi bi-receipt"></i> Tagihan</a></li>
                <li><a href="<?= base_url('ketua/kas-besar') ?>" class="<?= str_starts_with($current, 'ketua/kas-besar') ? 'active' : '' ?>"><i class="bi bi-safe"></i> Kas Besar</a></li>
                <li><a href="#" title="Modul 3 (ditunda)" style="opacity:.5"><i class="bi bi-cash-stack"></i> Pembayaran</a></li>
                <li><a href="<?= base_url('ketua/laporan') ?>" class="<?= str_starts_with($current, 'ketua/laporan') ? 'active' : '' ?>"><i class="bi bi-bar-chart"></i> Laporan</a></li>
                <li><a href="<?= base_url('ketua/log') ?>" class="<?= str_starts_with($current, 'ketua/log') ? 'active' : '' ?>"><i class="bi bi-clock-history"></i> Log Aktivitas</a></li>
            <?php else: ?>
                <li><a href="<?= base_url('anggota/dashboard') ?>" class="<?= $current === 'anggota/dashboard' ? 'active' : '' ?>"><i class="bi bi-house"></i> Beranda</a></li>
                <li><a href="<?= base_url('anggota/tagihan') ?>" class="<?= str_starts_with($current, 'anggota/tagihan') ? 'active' : '' ?>"><i class="bi bi-receipt"></i> Tagihan Saya</a></li>
                <li><a href="<?= base_url('anggota/kas-besar') ?>" class="<?= str_starts_with($current, 'anggota/kas-besar') ? 'active' : '' ?>"><i class="bi bi-safe"></i> Kas Organisasi</a></li>
            <?php endif; ?>
            <li class="mt-3">
                <a href="<?= base_url($logoutUrl) ?>" style="color:#ffd3d3;">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </li>
        </ul>
    </aside>

    <div class="main-content">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <h6><?= esc($title ?? 'Dashboard') ?></h6>
                    <small><?= date('d F Y') ?></small>
                </div>
            </div>
            <span class="badge-soft"><?= esc($roleLabel) ?></span>
        </header>

        <main class="content-area">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ((array) session()->getFlashdata('errors') as $e): ?>
                            <li><?= esc($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>