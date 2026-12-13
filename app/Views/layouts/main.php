<?php
$isBendahara = (bool) session()->get('bendahara_id');

// PASTIKAN SEPERTI INI: Selalu ambil dari anggota_nama
$namaUser = session()->get('anggota_nama') ?? ($isBendahara ? 'Bendahara' : 'Anggota');
$roleLabel = $isBendahara ? 'Bendahara' : 'Anggota';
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
    <meta name="theme-color" content="<?= esc($themePrimaryDark) ?>">
    <title><?= esc($title ?? 'Dashboard') ?> — <?= esc($appName) ?></title>

    <!-- FAVICON DINAMIS -->
    <?php if ($logoUrl): ?>
        <link rel="icon" type="image/png" href="<?= esc($logoUrl) ?>?v=<?= time() ?>">
    <?php endif; ?>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/theme.css') ?>" rel="stylesheet">
    
    <!-- PWA -->
    <link rel="manifest" href="<?= base_url('manifest.json') ?>?v=<?= time() ?>">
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
            <?php else: ?>
                <li><a href="<?= base_url('anggota/dashboard') ?>" class="<?= str_starts_with($current, 'anggota/dashboard') ? 'active' : '' ?>"><i class="bi bi-house"></i> Dashboard</a></li>
            <?php endif; ?>
            
            <!-- Menu ini muncul untuk Bendahara & Anggota karena Bendahara juga Anggota -->
            <li><a href="<?= base_url('anggota/ubah-pin') ?>" class="<?= str_starts_with($current, 'anggota/ubah-pin') ? 'active' : '' ?>"><i class="bi bi-shield-lock"></i> Ubah PIN</a></li>
            
            <?php if ($isBendahara): ?>
                <li><a href="<?= base_url('bendahara/pengaturan') ?>" class="<?= str_starts_with($current, 'bendahara/pengaturan') ? 'active' : '' ?>"><i class="bi bi-gear"></i> Pengaturan</a></li>
            <?php endif; ?>
        </ul>
    </aside>

    <div class="sidebar-overlay" onclick="closeSidebar()"></div>

    <div class="main-content">
                <header class="topbar">
            <div class="d-flex align-items-center gap-2">
                <!-- ========================================== -->
                <!-- TOMBOL BURGER (Hanya Muncul di Dashboard) -->
                <!-- ========================================== -->
                <?php if (
                    ($isBendahara && $current === 'bendahara/dashboard') ||
                    (!$isBendahara && $current === 'anggota/dashboard')
                ): ?>
                    <button type="button" class="menu-toggle" onclick="toggleSidebar()" aria-label="Buka menu">
                        <i class="bi bi-list"></i>
                    </button>
                <?php endif; ?>
                <!-- ========================================== -->

                <!-- ========================================== -->
                <!-- TOMBOL KEMBALI (Muncul di Sub-halaman) -->
                <!-- ========================================== -->
                <?php if ($isBendahara && $current !== 'bendahara/dashboard'): ?>
                    <button type="button" onclick="history.back()" class="btn btn-sm btn-secondary px-2 py-1" title="Kembali">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </button>
                <?php elseif (!$isBendahara && str_starts_with($current, 'anggota/') && $current !== 'anggota/dashboard'): ?>
                    <button type="button" onclick="history.back()" class="btn btn-sm btn-secondary px-2 py-1" title="Kembali">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </button>
                <?php endif; ?>
                <!-- ========================================== -->

                <div class="topbar-title ms-1">
                    <h6 class="mb-0"><?= esc($title ?? 'Dashboard') ?></h6>
                </div>
            </div>
            
            <!-- Bagian Kanan Topbar: Role & Tombol Logout -->
            <div class="d-flex align-items-center gap-3">
                <span class="badge-soft d-none d-sm-inline"><?= esc($roleLabel) ?></span>
                <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-outline-danger" title="Keluar">
                    <i class="bi bi-box-arrow-right"></i> <span class="d-none d-md-inline">Keluar</span>
                </a>
            </div>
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
                .then(function(registration) { console.log('ServiceWorker registered'); })
                .catch(function(error) { console.log('ServiceWorker failed:', error); });
        });
    }
    
    let deferredPrompt;
    const installBtn = document.getElementById('pwa-install-btn');

    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        if(installBtn) installBtn.classList.remove('d-none');
    });

    if(installBtn) {
        installBtn.addEventListener('click', async () => {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                deferredPrompt = null;
                installBtn.classList.add('d-none');
            }
        });
    }

    window.addEventListener('appinstalled', () => {
        if(installBtn) installBtn.classList.add('d-none');
    });
</script>
</body>
</html>