<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'KomuniKas') ?> — KomuniKas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/theme.css') ?>" rel="stylesheet">
</head>
<body>
<div class="landing">
    <nav class="landing-nav">
        <a href="<?= base_url('/') ?>" class="brand text-decoration-none">
            <i class="bi bi-wallet2"></i> KomuniKas
        </a>
        <div class="nav-links">
            <?= $this->renderSection('nav_extra') ?>
            <a href="<?= base_url('login') ?>">Bendahara</a>
            <a href="<?= base_url('ketua/login') ?>">Ketua</a>
            <a href="<?= base_url('anggota/login') ?>">Anggota</a>
        </div>
    </nav>

    <main class="landing-main">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="landing-footer">
        &copy; <?= date('Y') ?> KomuniKas — Sistem Kas Organisasi
    </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>