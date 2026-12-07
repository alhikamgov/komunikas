<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<div class="auth-logo" style="background:linear-gradient(135deg,#5B8A72,#7FB77E);">
    <i class="bi bi-person-check"></i>
</div>
<h4 class="auth-title">Login Ketua</h4>
<p class="auth-subtitle">Masuk sebagai pengawas organisasi</p>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<form method="post" action="<?= base_url('ketua/login') ?>">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="ketua@kas.local"
               value="<?= esc(old('email')) ?>" required autofocus>
    </div>
    <div class="mb-4">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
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