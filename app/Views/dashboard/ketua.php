<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="greeting-box mb-4">
    <div>
        <div class="greeting-hello"><?= greeting() ?>, <strong><?= esc($nama) ?></strong> 👋</div>
        <div class="greeting-sub"><?= tanggal_indo(date('Y-m-d')) ?> · Mode pengawasan (read-only)</div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="icon-box"><i class="bi bi-people"></i></div>
            <div>
                <div class="value"><?= esc($stat['total_anggota']) ?></div>
                <div class="label">Anggota Aktif</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="icon-box"><i class="bi bi-receipt"></i></div>
            <div>
                <div class="value"><?= esc($stat['tagihan_aktif']) ?></div>
                <div class="label">Tagihan Aktif</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="icon-box" style="background:#e4f5eb;"><i class="bi bi-check-circle" style="color:#4CAF7D"></i></div>
            <div>
                <div class="value"><?= esc($stat['lunas']) ?></div>
                <div class="label">Lunas</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="icon-box" style="background:#fdecea;"><i class="bi bi-exclamation-circle" style="color:#E5766E"></i></div>
            <div>
                <div class="value"><?= esc($stat['overdue']) ?></div>
                <div class="label">Jatuh Tempo</div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>