<?php
$isBendahara = (bool) session()->get('bendahara_id');
$isKetua     = (bool) session()->get('ketua_id');
$isAdmin     = $isBendahara || $isKetua;

// Ambil nama dari pengaturan, fallback ke session
$namaUser = $isBendahara ? app_setting('nama_bendahara', 'Bendahara') 
          : ($isKetua ? app_setting('nama_ketua', 'Ketua') 
          : session()->get('anggota_nama'));

$roleLabel = $isBendahara ? 'Bendahara' : ($isKetua ? 'Ketua' : 'Anggota');
$logoutUrl = $isAdmin ? 'logout' : 'anggota/logout';
$current   = uri_string();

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
    <link rel="manifest" href="<?= base_url('manifest.json') ?>?v=<?= time() ?>">
    <meta name="theme-color" content="<?= esc($themePrimaryDark) ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/img/icon-192.png') ?>">
    <style>
        :root {
            --primary: <?= esc($themePrimary) ?>;
            --primary-dark: <?= esc($themePrimaryDark) ?>;
            --secondary: <?= esc($themeSecondary) ?>;
        }
    </style>
</head>
<body>
    <button id="pwa-install-btn" class="btn btn-primary shadow-lg d-none" 
        style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; border-radius: 30px; padding: 10px 20px;">
        <i class="bi bi-download"></i> Install Aplikasi
    </button>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <button type="button" class="sidebar-close" onclick="closeSidebar()" aria-label="Tutup menu">
            <i class="bi bi-x-lg"></i>
        </button>

        <div class="sidebar-brand">
            <div class="brand-icon">
                <?php if ($logoUrl): ?>
                    <img src="<?= esc($logoUrl) ?>?v=<?= time() ?>" alt="Logo">
                <?php else: ?>
                    <i class="bi bi-wallet2"></i>
                <?php endif; ?>
            </div>
            <div class="brand-text">
                <div class="brand-name"><?= esc($appName) ?></div>
                <small><?= esc($namaUser) ?></small>
            </div>
        </div>

        <ul class="sidebar-menu">
            <?php if ($isBendahara): ?>
                <li><a href="<?= base_url('bendahara/dashboard') ?>" class="<?= $current === 'bendahara/dashboard' ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li><a href="<?= base_url('bendahara/anggota') ?>" class="<?= str_starts_with($current, 'bendahara/anggota') ? 'active' : '' ?>"><i class="bi bi-people"></i> Kelola Anggota</a></li>
                <li><a href="<?= base_url('bendahara/tagihan') ?>" class="<?= str_starts_with($current, 'bendahara/tagihan') ? 'active' : '' ?>"><i class="bi bi-receipt"></i> Kelola Tagihan</a></li>
                <li><a href="<?= base_url('bendahara/riwayat-bayar') ?>" class="<?= str_starts_with($current, 'bendahara/riwayat-bayar') ? 'active' : '' ?>"><i class="bi bi-clock-history"></i> Riwayat Bayar</a></li>
                <li><a href="<?= base_url('bendahara/laporan') ?>" class="<?= str_starts_with($current, 'bendahara/laporan') ? 'active' : '' ?>"><i class="bi bi-bar-chart"></i> Rekap Laporan</a></li>
                <li><a href="<?= base_url('bendahara/pengaturan') ?>" class="<?= str_starts_with($current, 'bendahara/pengaturan') ? 'active' : '' ?>"><i class="bi bi-gear"></i> Pengaturan</a></li>
            <?php elseif ($isKetua): ?>
                <li><a href="<?= base_url('ketua/dashboard') ?>" class="<?= $current === 'ketua/dashboard' ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li><a href="<?= base_url('ketua/anggota') ?>" class="<?= str_starts_with($current, 'ketua/anggota') ? 'active' : '' ?>"><i class="bi bi-people"></i> Lihat Anggota</a></li>
                <li><a href="<?= base_url('ketua/tagihan') ?>" class="<?= str_starts_with($current, 'ketua/tagihan') ? 'active' : '' ?>"><i class="bi bi-receipt"></i> Lihat Tagihan</a></li>
                <li><a href="<?= base_url('ketua/riwayat-bayar') ?>" class="<?= str_starts_with($current, 'ketua/riwayat-bayar') ? 'active' : '' ?>"><i class="bi bi-clock-history"></i> Riwayat Bayar</a></li>
                <li><a href="<?= base_url('ketua/laporan') ?>" class="<?= str_starts_with($current, 'ketua/laporan') ? 'active' : '' ?>"><i class="bi bi-bar-chart"></i> Rekap Laporan</a></li>
            <?php else: ?>
                <li><a href="<?= base_url('anggota/dashboard') ?>" class="<?= str_starts_with($current, 'anggota/dashboard') || str_starts_with($current, 'anggota/tagihan') ? 'active' : '' ?>"><i class="bi bi-house"></i> Dashboard</a></li>
                <li><a href="<?= base_url('anggota/ubah-pin') ?>" class="<?= str_starts_with($current, 'anggota/ubah-pin') ? 'active' : '' ?>"><i class="bi bi-shield-lock"></i> Ubah PIN</a></li>
            <?php endif; ?>
            <li class="mt-3">
                <a href="<?= base_url($logoutUrl) ?>" style="color:#ffd3d3;">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </a>
            </li>
        </ul>
    </aside>

    <div class="sidebar-overlay" onclick="closeSidebar()"></div>

    <div class="main-content">
        <header class="topbar">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="menu-toggle" onclick="toggleSidebar()" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>
                <div class="topbar-title">
                    <h6 class="mb-0"><?= esc($title ?? 'Dashboard') ?></h6>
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
<script>
    function toggleSidebar() {
        const sb = document.getElementById('sidebar');
        const isOpen = sb.classList.toggle('open');
        document.body.classList.toggle('sidebar-open', isOpen);
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.body.classList.remove('sidebar-open');
    }
    document.querySelectorAll('.sidebar-menu a').forEach(a => {
        a.addEventListener('click', () => {
            if (window.innerWidth <= 768) closeSidebar();
        });
    });
</script>
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
            navigator.serviceWorker.register('<?= base_url('sw.js') ?>')
                .then(function(registration) {
                    console.log('ServiceWorker registered:', registration);
                })
                .catch(function(error) {
                    console.log('ServiceWorker registration failed:', error);
                });
        });
    }
    
    // Logika PWA Install Prompt
    let deferredPrompt;
    const installBtn = document.getElementById('pwa-install-btn');

    // 1. Tangkap event 'beforeinstallprompt'
    window.addEventListener('beforeinstallprompt', (e) => {
        // Mencegah browser menampilkan prompt default (bawaan)
        e.preventDefault();
        // Simpan event agar bisa dipicu nanti
        deferredPrompt = e;
        // Tampilkan tombol install kustom kita
        if(installBtn) installBtn.classList.remove('d-none');
    });

    // 2. Aksi ketika tombol install diklik
    if(installBtn) {
        installBtn.addEventListener('click', async () => {
            if (deferredPrompt) {
                // Tampilkan prompt install bawaan browser
                deferredPrompt.prompt();
                // Tunggu respon user (menerima/menolak)
                const { outcome } = await deferredPrompt.userChoice;
                console.log(`User response to install prompt: ${outcome}`);
                
                // Sembunyikan tombol karena prompt sudah dipicu
                deferredPrompt = null;
                installBtn.classList.add('d-none');
            }
        });
    }

    // 3. Sembunyikan tombol jika aplikasi sudah terinstall
    window.addEventListener('appinstalled', () => {
        if(installBtn) installBtn.classList.add('d-none');
        console.log('PWA was installed');
    });
</script>
</body>
</html>