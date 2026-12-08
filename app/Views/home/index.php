<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<?php
$appName   = app_setting('nama_organisasi', 'KomuniKas');
$deskripsi = app_setting('deskripsi', 'Sistem kas organisasi modern — cek tagihan tanpa perlu login.');
?>

<div class="landing-hero">
    <h1>Kelola Kas dengan Mudah</h1>
    <p><?= nl2br(esc($deskripsi)) ?></p>
</div>

<div class="landing-card">
    <div class="landing-card-icon">
        <i class="bi bi-search"></i>
    </div>
    <h5 class="mb-1">Cek Tagihan Anda</h5>
    <p class="text-muted mb-3" style="font-size:13px;">
        Masukkan ID Anggota dan tanggal lahir untuk melihat tagihan.
    </p>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('cek-tagihan') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label">ID Anggota</label>
            <input type="text" name="id_anggota" class="form-control" required
                   pattern="\d{8,16}" minlength="8" maxlength="16" inputmode="numeric"
                   placeholder="Contoh: 10000001" autofocus autocomplete="off">
        </div>
        <div class="mb-4">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">
            <i class="bi bi-search"></i> Cek Tagihan
        </button>
    </form>

    <div class="landing-card-footer">
        Masuk sebagai 
        <a href="<?= base_url('anggota/login') ?>">Anggota</a>
        atau
        <a href="<?= base_url('login') ?>">Pengurus</a>
    </div>
</div>

<div class="landing-features">
    <div class="landing-feature">
        <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
        <div>
            <div class="feature-title">Aman &amp; Transparan</div>
            <div class="feature-desc">Semua transaksi tercatat rapi</div>
        </div>
    </div>
    <div class="landing-feature">
        <div class="feature-icon"><i class="bi bi-phone"></i></div>
        <div>
            <div class="feature-title">Akses dari Mana Saja</div>
            <div class="feature-desc">Mobile friendly, cepat, ringan</div>
        </div>
    </div>
    <div class="landing-feature">
        <div class="feature-icon"><i class="bi bi-graph-up-arrow"></i></div>
        <div>
            <div class="feature-title">Laporan Otomatis</div>
            <div class="feature-desc">PDF &amp; Excel siap unduh</div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>