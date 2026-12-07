<?= $this->extend('layouts/main') ?>

<?= $this->section('sidebar_menu') ?>
<li><a href="<?= base_url('ketua/dashboard') ?>" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
<li><a href="#" onclick="return false;" title="Read-only"><i class="bi bi-people"></i> Anggota <i class="bi bi-eye ms-auto" style="opacity:.5; font-size:11px;"></i></a></li>
<li><a href="#" onclick="return false;" title="Read-only"><i class="bi bi-receipt"></i> Tagihan <i class="bi bi-eye ms-auto" style="opacity:.5; font-size:11px;"></i></a></li>
<li><a href="#" onclick="return false;" title="Read-only"><i class="bi bi-cash-stack"></i> Pembayaran <i class="bi bi-eye ms-auto" style="opacity:.5; font-size:11px;"></i></a></li>
<li><a href="#" onclick="return false;" title="Read-only"><i class="bi bi-bar-chart"></i> Laporan <i class="bi bi-eye ms-auto" style="opacity:.5; font-size:11px;"></i></a></li>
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
            Anda masuk sebagai <span class="badge-soft">Ketua / Pengawas</span>.
            Akses bersifat <strong>read-only</strong> — dapat melihat seluruh data tanpa mengubahnya.
            Menu lengkap akan tersedia pada <em>Modul 2</em>.
        </p>
    </div>
</div>
<?= $this->endSection() ?>