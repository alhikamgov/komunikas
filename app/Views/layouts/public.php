<?php
$appName = app_setting('nama_organisasi', 'KomuniKas');
$logoUrl = app_logo_url();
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
    <title><?= esc($title ?? $appName) ?> — <?= esc($appName) ?></title>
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
<div class="landing">
    <nav class="landing-nav">
        <a href="<?= base_url('/') ?>" class="brand text-decoration-none">
            <?php if ($logoUrl): ?>
                <img src="<?= esc($logoUrl) ?>?v=<?= time() ?>" alt="Logo" class="brand-logo">
            <?php else: ?>
                <i class="bi bi-wallet2"></i>
            <?php endif; ?>
            <span><?= esc($appName) ?></span>
        </a>
        <div class="nav-links">
            <?= $this->renderSection('nav_extra') ?>
            <a href="<?= base_url('login') ?>"><i class="bi bi-shield-lock"></i> Pengurus</a>
            <a href="<?= base_url('anggota/login') ?>"><i class="bi bi-person-badge"></i> Anggota</a>
        </div>
    </nav>

    <main class="landing-main">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="landing-footer">
        &copy; <?= date('Y') ?> <?= esc($appName) ?> — Sistem Kas Organisasi
    </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>