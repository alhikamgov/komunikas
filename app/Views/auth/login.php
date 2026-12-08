<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<div class="auth-logo"><i class="bi bi-shield-lock"></i></div>
<h4 class="auth-title">Login Pengurus</h4>
<p class="auth-subtitle">Bendahara &amp; Ketua</p>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<form method="post" action="<?= base_url('login') ?>">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control"
               placeholder="admin@organisasi.id"
               value="<?= esc(old('email')) ?>" required autofocus autocomplete="username">
    </div>
    <div class="mb-4">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control"
               placeholder="••••••••" required autocomplete="current-password">
    </div>
    <button class="btn btn-primary w-100">
        <i class="bi bi-box-arrow-in-right"></i> Masuk
    </button>
</form>

<div class="auth-divider">
    <span>atau</span>
</div>

<a href="<?= base_url('anggota/login') ?>" class="btn btn-outline-secondary w-100">
    <i class="bi bi-person-badge"></i> Login Anggota
</a>

<div class="text-center mt-3" style="font-size:12px;color:var(--muted);">
    <a href="<?= base_url('/') ?>" style="color:var(--primary-dark);text-decoration:none;">
        <i class="bi bi-arrow-left"></i> Beranda
    </a>
</div>

<?= $this->endSection() ?>