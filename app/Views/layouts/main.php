<?php
$namaUser = session()->get('bendahara_nama')
         ?? session()->get('ketua_nama')
         ?? session()->get('anggota_nama')
         ?? '';
$roleLabel = session()->get('bendahara_id') ? 'Bendahara'
           : (session()->get('ketua_id') ? 'Ketua' : 'Anggota');
$logoutUrl = session()->get('bendahara_id') ? 'logout'
           : (session()->get('ketua_id') ? 'ketua/logout' : 'anggota/logout');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard') ?> — KomuniKas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/theme.css') ?>" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-wallet2"></i></div>
            <div>
                <div class="brand-name">KomuniKas</div>
                <small><?= esc($namaUser) ?></small>
            </div>
        </div>

        <ul class="sidebar-menu">
            <?= $this->renderSection('sidebar_menu') ?>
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

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>