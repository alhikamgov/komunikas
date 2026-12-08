<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<?php
$appName  = app_setting('nama_organisasi', 'KomuniKas');
$deskripsi = app_setting('deskripsi', 'Sistem kas organisasi modern untuk bendahara, ketua, dan anggota.');
?>
<div class="landing-hero">
    <h1>Kelola Kas <?= esc($appName) ?> dengan Mudah</h1>
    <p><?= nl2br(esc($deskripsi)) ?><br>Cek tagihan tanpa perlu login.</p>
</div>

<div class="landing-card">
    <h5 class="mb-2">Cek Tagihan Anda</h5>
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
                   placeholder="Contoh: 10000001" autofocus>
        </div>
        <div class="mb-4">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100">
            <i class="bi bi-search"></i> Cek Tagihan
        </button>
    </form>

    <div class="text-center mt-3" style="font-size:12px;color:var(--muted);">
        Ingin login? <a href="<?= base_url('anggota/login') ?>" style="color:var(--primary-dark)">Klik di sini</a>
    </div>
</div>
<?= $this->endSection() ?>