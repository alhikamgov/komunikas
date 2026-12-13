<?= $this->extend('layouts/auth') ?>
<?= $this->section('content') ?>

<!-- Logo Aplikasi -->
<div class="text-center mb-4">
    <?php if ($logoUrl = app_logo_url()): ?>
        <img src="<?= esc($logoUrl) ?>?v=<?= time() ?>" alt="Logo" style="max-height: 80px; max-width: 100%; object-fit: contain;">
    <?php else: ?>
        <div class="auth-logo" style="margin-bottom: 0;">
            <i class="bi bi-wallet2"></i>
        </div>
    <?php endif; ?>
</div>

<h4 class="auth-title text-center mb-4">Login</h4>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<form method="post" action="<?= base_url('/login') ?>">
    <?= csrf_field() ?>
    
    <div class="mb-3">
        <label class="form-label">ID Anggota</label>
        <input type="text" name="id_anggota" class="form-control"
               placeholder="Contoh: 10000001"
               value="<?= esc(old('id_anggota')) ?>" required autofocus>
    </div>

    <div class="mb-4">
        <label class="form-label">PIN (6 Angka)</label>
        <input type="password" name="pin" class="form-control"
               placeholder="••••••" maxlength="6" required>
    </div>

    <button class="btn btn-primary w-100">
        <i class="bi bi-box-arrow-in-right"></i> Masuk
    </button>
</form>

<?= $this->endSection() ?>