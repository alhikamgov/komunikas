<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="alert alert-info mb-3" style="font-size:13px;">
    <i class="bi bi-info-circle"></i>
    <strong>Transparansi Kas</strong> — Anda dapat melihat seluruh transaksi masuk & keluar organisasi.
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4 col-6">
        <div class="stat-card">
            <div class="icon-box" style="background:#e4f5eb">
                <i class="bi bi-arrow-down-circle" style="color:#4CAF7D"></i>
            </div>
            <div>
                <div class="value" style="font-size:16px;"><?= rupiah($ringkasan['masuk']) ?></div>
                <div class="label">Masuk (<?= esc(date('M Y', strtotime($bulan . '-01'))) ?>)</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="stat-card">
            <div class="icon-box" style="background:#fdecea">
                <i class="bi bi-arrow-up-circle" style="color:#E5766E"></i>
            </div>
            <div>
                <div class="value" style="font-size:16px;"><?= rupiah($ringkasan['keluar']) ?></div>
                <div class="label">Keluar (<?= esc(date('M Y', strtotime($bulan . '-01'))) ?>)</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-12">
        <div class="stat-card">
            <div class="icon-box" style="background:#D4E7C5">
                <i class="bi bi-safe" style="color:#5B8A72"></i>
            </div>
            <div>
                <div class="value" style="font-size:16px;color:<?= $saldoTotal >= 0 ? '#4CAF7D' : '#E5766E' ?>">
                    <?= rupiah($saldoTotal) ?>
                </div>
                <div class="label">Saldo Total Kas</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-safe"></i> Riwayat Transaksi</span>
        <form method="get" class="d-flex gap-2 align-items-center">
            <select name="bulan" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                <?php
                $selectedBulan = $bulan;
                if (!in_array($selectedBulan, $daftarBulan, true) && !empty($daftarBulan)) {
                    $selectedBulan = $daftarBulan[0];
                }
                if (empty($daftarBulan)) {
                    echo '<option value="">Belum ada data</option>';
                } else {
                    foreach ($daftarBulan as $b) {
                        $label = date('F Y', strtotime($b . '-01'));
                        echo '<option value="' . esc($b) . '"' .
                             ($b === $selectedBulan ? ' selected' : '') .
                             '>' . esc($label) . '</option>';
                    }
                }
                ?>
            </select>
        </form>
    </div>
    <div class="card-body p-0">
        <?php if (empty($transaksi)): ?>
            <div class="p-4 text-center text-muted">
                Belum ada transaksi pada bulan ini.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width:100px;">Tanggal</th>
                            <th style="width:90px;">Tipe</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th class="text-end" style="width:140px;">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transaksi as $t): ?>
                            <tr>
                                <td><?= date('d M Y', strtotime($t['tanggal'])) ?></td>
                                <td>
                                    <?php if ($t['tipe'] === 'masuk'): ?>
                                        <span class="badge-status" style="background:#e4f5eb;color:#4CAF7D;">Masuk</span>
                                    <?php else: ?>
                                        <span class="badge-status" style="background:#fdecea;color:#E5766E;">Keluar</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= esc($t['kategori']) ?></strong></td>
                                <td style="font-size:13px;"><?= esc($t['keterangan'] ?: '-') ?></td>
                                <td class="text-end" style="font-weight:600;color:<?= $t['tipe'] === 'masuk' ? '#4CAF7D' : '#E5766E' ?>">
                                    <?= ($t['tipe'] === 'masuk' ? '+' : '−') . ' ' . rupiah($t['nominal']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>