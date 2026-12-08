<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="greeting-box mb-3">
    <div>
        <div class="greeting-hello"><?= greeting() ?>, <strong><?= esc($nama) ?></strong> 👋</div>
        <div class="greeting-sub"><?= tanggal_indo(date('Y-m-d')) ?> · Mode pengawasan (read-only)</div>
    </div>
</div>

<div class="row g-3 mb-3">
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

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="stat-card">
            <div class="icon-box" style="background:#e4f5eb"><i class="bi bi-arrow-down-circle" style="color:#4CAF7D"></i></div>
            <div>
                <div class="value" style="font-size:18px;color:#4CAF7D"><?= rupiah($stat['total_terbayar']) ?></div>
                <div class="label">Total Pemasukan (Terbayar)</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card">
            <div class="icon-box" style="background:#fdecea"><i class="bi bi-arrow-up-circle" style="color:#E5766E"></i></div>
            <div>
                <div class="value" style="font-size:18px;color:#E5766E"><?= rupiah($stat['total_tunggakan']) ?></div>
                <div class="label">Total Tunggakan</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-graph-up"></i> Pemasukan 6 Bulan Terakhir</div>
            <div class="card-body"><canvas id="chartPemasukan" height="120"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart"></i> Status Tagihan</div>
            <div class="card-body"><canvas id="chartStatus" height="180"></canvas></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history"></i> Akan Jatuh Tempo (7 Hari)</span>
                <a href="<?= base_url('ketua/tagihan') ?>" class="btn btn-sm btn-outline-secondary">Semua</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($akanJatuhTempo)): ?>
                    <div class="p-4 text-center text-muted" style="font-size:13px;">
                        <i class="bi bi-emoji-smile"></i> Tidak ada tagihan yang mendekati jatuh tempo.
                    </div>
                <?php else: ?>
                    <table class="table mb-0">
                        <tbody>
                            <?php foreach ($akanJatuhTempo as $t):
                                $sisaHari = selisih_hari($t['jatuh_tempo']);
                            ?>
                            <tr>
                                <td style="width:52%;">
                                    <div style="font-weight:500;font-size:13px;"><?= esc($t['judul']) ?></div>
                                    <small class="text-muted" style="font-size:11.5px;">
                                        <?= esc($t['nama_anggota']) ?> · <?= esc($t['kode_anggota']) ?>
                                    </small>
                                </td>
                                <td class="text-end" style="font-size:13px;font-weight:600;color:var(--primary-dark);">
                                    <?= rupiah($t['nominal'] - $t['nominal_terbayar']) ?>
                                </td>
                                <td class="text-center" style="width:90px;">
                                    <span class="badge-status"
                                          style="background:<?= $sisaHari <= 2 ? '#fdecea' : '#fff6e1' ?>;
                                                 color:<?= $sisaHari <= 2 ? '#E5766E' : '#8a6b16' ?>;">
                                        <?= $sisaHari === 0 ? 'Hari ini' : "H-{$sisaHari}" ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle"></i> Top 5 Tunggakan</span>
                <a href="<?= base_url('ketua/anggota') ?>" class="btn btn-sm btn-outline-secondary">Semua</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($topTunggakan)): ?>
                    <div class="p-4 text-center text-muted" style="font-size:13px;">
                        <i class="bi bi-check-circle"></i> Semua anggota lancar. 🎉
                    </div>
                <?php else: ?>
                    <table class="table mb-0">
                        <tbody>
                            <?php foreach ($topTunggakan as $i => $t): ?>
                            <tr>
                                <td style="width:32px;text-align:center;">
                                    <span class="rank-badge"><?= $i + 1 ?></span>
                                </td>
                                <td>
                                    <div style="font-weight:500;font-size:13px;"><?= esc($t['nama']) ?></div>
                                    <small class="text-muted" style="font-size:11.5px;">
                                        <?= esc($t['kode']) ?> · <?= $t['jumlah_tagihan'] ?> tagihan
                                    </small>
                                </td>
                                <td class="text-end" style="font-size:13px;font-weight:600;color:#E5766E;">
                                    <?= rupiah($t['total_tunggakan']) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-activity"></i> Aktivitas Terbaru</span>
        <a href="<?= base_url('ketua/log') ?>" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($recentLog)): ?>
            <div class="p-4 text-center text-muted" style="font-size:13px;">Belum ada aktivitas.</div>
        <?php else: ?>
            <ul class="activity-list">
                <?php foreach ($recentLog as $l): ?>
                    <li>
                        <div class="activity-icon">
                            <?php
                            $icon = 'bi-circle';
                            if (str_contains($l['aksi'], 'login')) $icon = 'bi-box-arrow-in-right';
                            elseif (str_contains($l['aksi'], 'logout')) $icon = 'bi-box-arrow-right';
                            elseif (str_contains($l['aksi'], 'create')) $icon = 'bi-plus-circle';
                            elseif (str_contains($l['aksi'], 'update')) $icon = 'bi-pencil';
                            elseif (str_contains($l['aksi'], 'delete')) $icon = 'bi-trash';
                            elseif (str_contains($l['aksi'], 'bersihkan')) $icon = 'bi-eraser';
                            ?>
                            <i class="bi <?= $icon ?>"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-desc"><?= esc($l['deskripsi'] ?: $l['aksi']) ?></div>
                            <div class="activity-meta">
                                <strong><?= esc($l['user_name'] ?: '-') ?></strong>
                                · <?= esc($l['user_type']) ?>
                                · <?= waktu_relatif($l['created_at']) ?>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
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
                { label: 'Terbayar', data: pemasukan.terbayar, borderColor: '#7FB77E', backgroundColor: 'rgba(127,183,126,.15)', tension: 0.35, fill: true, borderWidth: 2.5 },
                { label: 'Total Tagihan', data: pemasukan.total, borderColor: '#A8D5BA', backgroundColor: 'rgba(168,213,186,.1)', tension: 0.35, borderDash: [5,5], borderWidth: 2 },
            ],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: (ctx) => fmtRp(ctx.parsed.y) } } },
            scales: { y: { ticks: { callback: (v) => fmtRp(v) } } },
        },
    });

    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: ['Belum Bayar', 'Sebagian', 'Lunas', 'Overdue'],
            datasets: [{ data: [status.unpaid, status.partial, status.paid, status.overdue], backgroundColor: ['#F2B134', '#5B8A72', '#4CAF7D', '#E5766E'], borderWidth: 0 }],
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, cutout: '65%' },
    });
</script>
<?= $this->endSection() ?>