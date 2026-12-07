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

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-graph-up"></i> Pemasukan 6 Bulan Terakhir</div>
            <div class="card-body">
                <canvas id="chartPemasukan" height="130"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart"></i> Status Tagihan</div>
            <div class="card-body">
                <canvas id="chartStatus" height="200"></canvas>
            </div>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const pemasukan = <?= json_encode($chart['pemasukan']) ?>;
    const status    = <?= json_encode($chart['status']) ?>;
    const fmtRp     = (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v);

    new Chart(document.getElementById('chartPemasukan'), {
        type: 'line',
        data: {
            labels: pemasukan.labels,
            datasets: [
                {
                    label: 'Terbayar',
                    data: pemasukan.terbayar,
                    borderColor: '#7FB77E',
                    backgroundColor: 'rgba(127,183,126,.15)',
                    tension: 0.35, fill: true, borderWidth: 2.5,
                },
                {
                    label: 'Total Tagihan',
                    data: pemasukan.total,
                    borderColor: '#A8D5BA',
                    backgroundColor: 'rgba(168,213,186,.1)',
                    tension: 0.35, borderDash: [5, 5], borderWidth: 2,
                },
            ],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: { callbacks: { label: (ctx) => fmtRp(ctx.parsed.y) } },
            },
            scales: { y: { ticks: { callback: (v) => fmtRp(v) } } },
        },
    });

    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: ['Belum Bayar', 'Sebagian', 'Lunas', 'Overdue'],
            datasets: [{
                data: [status.unpaid, status.partial, status.paid, status.overdue],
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