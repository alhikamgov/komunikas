<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<div class="auth-logo"><i class="bi bi-person-badge"></i></div>
<h4 class="auth-title">Login Anggota</h4>
<p class="auth-subtitle">Masukkan ID Anggota & Tanggal Lahir</p>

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
               value="<?= esc(old('id_anggota')) ?>" required autofocus>
        <small class="text-muted">8–16 digit sesuai data organisasi</small>
    </div>
    <div class="mb-4">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control"
               value="<?= esc(old('tanggal_lahir')) ?>" required>
    </div>
    <button class="btn btn-primary w-100">Masuk</button>
</form>

<div class="text-center mt-4">
    <a href="<?= base_url('login') ?>" class="text-decoration-none"
       style="color:var(--primary-dark); font-size:13px;">
        <i class="bi bi-arrow-left"></i> Login sebagai Bendahara
    </a>
</div>

<?= $this->endSection() ?>