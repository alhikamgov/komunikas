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
    <title><?= esc($title ?? 'Login') ?> — <?= esc($appName) ?></title>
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
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="text-center mb-3">
            <a href="<?= base_url('/') ?>" class="text-decoration-none auth-brand-link">
                <?php if ($logoUrl): ?>
                    <img src="<?= esc($logoUrl) ?>?v=<?= time() ?>" alt="Logo" class="auth-brand-logo">
                <?php else: ?>
                    <i class="bi bi-wallet2"></i>
                <?php endif; ?>
                <span><?= esc($appName) ?></span>
            </a>
        </div>
        <?= $this->renderSection('content') ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
</script>
</body>
</html>