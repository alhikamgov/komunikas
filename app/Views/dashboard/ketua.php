<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box"><i class="bi bi-people"></i></div>
            <div><div class="value"><?= esc($stat['total_anggota']) ?></div><div class="label">Anggota Aktif</div></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box"><i class="bi bi-receipt"></i></div>
            <div><div class="value"><?= esc($stat['tagihan_aktif']) ?></div><div class="label">Tagihan Aktif</div></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box" style="background:#e4f5eb"><i class="bi bi-check-circle" style="color:#4CAF7D"></i></div>
            <div><div class="value"><?= esc($stat['lunas']) ?></div><div class="label">Lunas</div></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box" style="background:#fdecea"><i class="bi bi-exclamation-circle" style="color:#E5766E"></i></div>
            <div><div class="value"><?= esc($stat['overdue']) ?></div><div class="label">Overdue</div></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="mb-2">Selamat datang, <?= esc($nama) ?> 👋</h5>
        <p class="text-muted mb-0">
            Anda sebagai <span class="badge-soft">Ketua / Pengawas</span> — akses <strong>read-only</strong>.
        </p>
    </div>
</div>
<?= $this->endSection() ?>