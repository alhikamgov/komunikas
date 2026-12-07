<?= $this->extend('layouts/main') ?>

<?= $this->section('sidebar_menu') ?>
<li><a href="<?= base_url('bendahara/dashboard') ?>" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
<li><a href="#"><i class="bi bi-people"></i> Anggota</a></li>
<li><a href="#"><i class="bi bi-receipt"></i> Tagihan</a></li>
<li><a href="#"><i class="bi bi-cash-stack"></i> Pembayaran</a></li>
<li><a href="#"><i class="bi bi-bar-chart"></i> Laporan</a></li>
<li><a href="#"><i class="bi bi-clock-history"></i> Log Aktivitas</a></li>
<li><a href="#"><i class="bi bi-gear"></i> Pengaturan</a></li>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box"><i class="bi bi-people"></i></div>
            <div><div class="value">—</div><div class="label">Total Anggota</div></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box"><i class="bi bi-receipt"></i></div>
            <div><div class="value">—</div><div class="label">Tagihan Aktif</div></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box"><i class="bi bi-check-circle"></i></div>
            <div><div class="value">—</div><div class="label">Lunas</div></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box"><i class="bi bi-exclamation-circle"></i></div>
            <div><div class="value">—</div><div class="label">Overdue</div></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="mb-2">Selamat datang, <?= esc($nama) ?> 👋</h5>
        <p class="text-muted mb-0">
            Modul <strong>Anggota & Tagihan</strong> akan tersedia di <em>Modul 2</em>.
            Silakan review dulu auth dan tema, lalu lanjutkan ke modul berikutnya.
        </p>
    </div>
</div>
<?= $this->endSection() ?>