<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- STAT TAGIHAN -->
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

<!-- KAS BESAR RINGKASAN -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box" style="background:#D4E7C5"><i class="bi bi-safe" style="color:#5B8A72"></i></div>
            <div>
                <div class="value" style="font-size:16px;color:<?= $kasSaldo >= 0 ? '#4CAF7D' : '#E5766E' ?>">
                    <?= rupiah($kasSaldo) ?>
                </div>
                <div class="label">Saldo Kas</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box" style="background:#e4f5eb"><i class="bi bi-arrow-down-circle" style="color:#4CAF7D"></i></div>
            <div>
                <div class="value" style="font-size:16px;"><?= rupiah($kasRing['masuk']) ?></div>
                <div class="label">Masuk Bulan Ini</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box" style="background:#fdecea"><i class="bi bi-arrow-up-circle" style="color:#E5766E"></i></div>
            <div>
                <div class="value" style="font-size:16px;"><?= rupiah($kasRing['keluar']) ?></div>
                <div class="label">Keluar Bulan Ini</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <a href="<?= base_url('bendahara/kas-besar') ?>" class="text-decoration-none">
            <div class="stat-card" style="cursor:pointer;">
                <div class="icon-box"><i class="bi bi-arrow-right-circle"></i></div>
                <div>
                    <div class="value" style="font-size:15px;">Kelola</div>
                    <div class="label">Kas Besar</div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- CHART ROW -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-graph-up"></i> Kas Masuk vs Keluar (6 Bulan)</div>
            <div class="card-body"><canvas id="chartKas" height="130"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart"></i> Status Tagihan</div>
            <div class="card-body"><canvas id="chartStatus" height="200"></canvas></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="mb-2">Selamat datang, <?= esc($nama) ?> 👋</h5>
        <p class="text-muted mb-0">Kelola anggota, tagihan, dan kas organisasi dari menu sidebar.</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const kasChart  = <?= json_encode($kasChart) ?>;
    const statData  = <?= json_encode((new \App\Models\TagihanModel())->distribusiStatus()) ?>;
    const fmtRp     = (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v);

    new Chart(document.getElementById('chartKas'), {
        type: 'bar',
        data: {
            labels: kasChart.labels,
            datasets: [
                {
                    label: 'Masuk',
                    data: kasChart.masuk,
                    backgroundColor: 'rgba(76,175,125,.75)',
                    borderRadius: 6,
                },
                {
                    label: 'Keluar',
                    data: kasChart.keluar,
                    backgroundColor: 'rgba(229,118,110,.75)',
                    borderRadius: 6,
                },
            ],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: { callbacks: { label: (ctx) => ctx.dataset.label + ': ' + fmtRp(ctx.parsed.y) } },
            },
            scales: { y: { ticks: { callback: (v) => fmtRp(v) } } },
        },
    });

    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: ['Belum Bayar', 'Sebagian', 'Lunas', 'Overdue'],
            datasets: [{
                data: [statData.unpaid, statData.partial, statData.paid, statData.overdue],
                backgroundColor: ['#F2B134', '#5B8A72', '#4CAF7D', '#E5766E'],
                borderWidth: 0,
            }],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            cutout: '65%',
        },
    });
</script>
<?= $this->endSection() ?>