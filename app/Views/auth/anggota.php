<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<div class="auth-logo"><i class="bi bi-person-badge"></i></div>
<h4 class="auth-title">Login Anggota</h4>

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
    </div>
    <div class="mb-4">
        <label class="form-label">PIN (6 Angka)</label>
        <input type="password" name="pin" class="form-control" placeholder="••••••" required
            maxlength="6" inputmode="numeric" pattern="\d{6}">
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

<?= $this->endSection() ?>