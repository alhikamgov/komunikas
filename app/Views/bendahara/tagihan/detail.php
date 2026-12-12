<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $backUrl = ($readonly ? 'ketua' : 'bendahara') . '/tagihan'; ?>
<?php $sisa = $tagihan['nominal'] - $tagihan['nominal_terbayar']; ?>

<div class="row g-3 mb-3">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <?= status_badge($tagihan['status']) ?>
            </div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr><th style="width:150px;">Order ID</th><td><code><?= esc($tagihan['order_id']) ?></code></td></tr>
                    <tr><th>Judul</th><td><strong><?= esc($tagihan['judul']) ?></strong></td></tr>
                    <tr><th>Periode</th><td><?= esc($tagihan['periode'] ?: '-') ?></td></tr>
                    <tr><th>Deskripsi</th><td><?= nl2br(esc($tagihan['deskripsi'] ?: '-')) ?></td></tr>
                    <tr><th>Jatuh Tempo</th>
                        <td>
                            <?= date('d F Y', strtotime($tagihan['jatuh_tempo'])) ?>
                            <?php if ($tagihan['status'] === 'overdue'): ?>
                                <span class="badge-status ms-2" style="background:#fdecea;color:#E5766E;">
                                    Terlambat <?= (int) floor((time() - strtotime($tagihan['jatuh_tempo'])) / 86400) ?> hari
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr><th>Anggota</th>
                        <td>
                            <!-- ⬇️ Pakai kode_anggota (string) -->
                            <a href="<?= base_url(($readonly ? 'ketua' : 'bendahara') . '/anggota/detail/' . $tagihan['kode_anggota']) ?>"
                               class="text-decoration-none">
                                <?= esc($tagihan['nama_anggota']) ?>
                                <small class="text-muted">(<?= esc($tagihan['kode_anggota']) ?>)</small>
                            </a>
                        </td>
                    </tr>
                    <tr><th>Dibuat</th><td><?= date('d M Y H:i', strtotime($tagihan['created_at'])) ?></td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-cash-stack"></i> Rincian Pembayaran</div>
            <div class="card-body">
                <div class="mb-3">
                    <div style="font-size:12.5px;color:var(--muted)">Total Tagihan</div>
                    <div style="font-size:22px;font-weight:600;"><?= rupiah($tagihan['nominal']) ?></div>
                </div>
                <div class="mb-3">
                    <div style="font-size:12.5px;color:var(--muted)">Sudah Dibayar</div>
                    <div style="font-size:22px;font-weight:600;color:#4CAF7D">
                        <?= rupiah($tagihan['nominal_terbayar']) ?>
                    </div>
                </div>
                <div class="mb-3">
                    <div style="font-size:12.5px;color:var(--muted)">Sisa</div>
                    <div style="font-size:22px;font-weight:600;color:<?= $sisa > 0 ? '#E5766E' : '#4CAF7D' ?>">
                        <?= rupiah($sisa) ?>
                    </div>
                </div>
                <?php if ($sisa > 0): ?>
                    <div class="progress" style="height:8px;">
                        <?php $pct = $tagihan['nominal'] > 0 ? min(100, $tagihan['nominal_terbayar'] / $tagihan['nominal'] * 100) : 0; ?>
                        <div class="progress-bar" style="width:<?= $pct ?>%;background:var(--primary);"></div>
                    </div>
                    <div class="text-muted mt-1" style="font-size:12px;">
                        <?= number_format($pct, 0) ?>% terbayar
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header"><i class="bi bi-clock-history"></i> Riwayat Pembayaran</div>
    <div class="card-body p-0">
        <?php if (empty($pembayaran)): ?>
            <div class="p-4 text-center text-muted">
                Belum ada pembayaran untuk tagihan ini.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table mb-0 align-middle text-nowrap">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Order ID Pembayaran</th>
                            <th>Metode</th>
                            <th class="text-end">Nominal</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pembayaran as $p): ?>
                        <tr>
                            <td><?= $p['paid_at'] ? date('d/m/Y H:i', strtotime($p['paid_at'])) : date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
                            <td><code style="font-size:11px"><?= esc($p['order_id']) ?></code></td>
                            <td><span class="badge-soft"><?= strtoupper($p['metode']) ?></span></td>
                            <td class="text-end"><?= rupiah($p['nominal']) ?></td>
                            <td class="text-center">
                                <?php
                                $w = ['success' => '#4CAF7D', 'pending' => '#F2B134', 'failed' => '#E5766E', 'expired' => '#999'][$p['status']] ?? '#999';
                                $l = ['success' => 'Sukses', 'pending' => 'Menunggu', 'failed' => 'Gagal', 'expired' => 'Kedaluwarsa'][$p['status']] ?? $p['status'];
                                ?>
                                <span class="badge-status" style="background:<?= $w ?>20;color:<?= $w ?>;">
                                    <?= $l ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>


<div class="d-flex gap-2">
    <a href="<?= base_url($backUrl) ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <?php if (!$readonly && $sisa > 0): ?>
        <a href="<?= base_url('bendahara/tagihan/edit/' . $tagihan['id']) ?>" class="btn btn-primary">
            <i class="bi bi-pencil"></i> Edit Tagihan
        </a>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>