<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<div class="auth-logo"><i class="bi bi-person-badge"></i></div>
<h4 class="auth-title">Login Anggota</h4>
<p class="auth-subtitle">Masukkan ID Anggota &amp; Tanggal Lahir</p>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<form method="post" action="<?= base_url('anggota/login') ?>">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label">ID Anggota</label>
        <input type="text" name="id_anggota" class="form-control"
               placeholder="Contoh: 10000001"
               minlength="8" maxlength="16" inputmode="numeric" pattern="\d{8,16}"
               value="<?= esc(old('id_anggota')) ?>" required autofocus autocomplete="off">
        <small class="text-muted">8–16 digit sesuai data organisasi</small>
    </div>
    <div class="mb-4">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control"
               value="<?= esc(old('tanggal_lahir')) ?>" required autocomplete="bday">
    </div>
    <button class="btn btn-primary w-100">
        <i class="bi bi-box-arrow-in-right"></i> Masuk
    </button>
</form>

<div class="auth-divider">
    <span>atau</span>
</div>

<a href="<?= base_url('login') ?>" class="btn btn-outline-secondary w-100">
    <i class="bi bi-shield-lock"></i> Login Pengurus
</a>

<div class="text-center mt-3" style="font-size:12px;color:var(--muted);">
    <a href="<?= base_url('/') ?>" style="color:var(--primary-dark);text-decoration:none;">
        <i class="bi bi-arrow-left"></i> Beranda
    </a>
</div>

<?= $this->endSection() ?>