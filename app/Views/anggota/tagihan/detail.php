<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $sisa = $tagihan['nominal'] - $tagihan['nominal_terbayar']; ?>

<div class="row g-3 mb-3">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt"></i> Detail Tagihan</span>
                <?= status_badge($tagihan['status']) ?>
            </div>
            <div class="card-body">
                <h5 class="mb-1"><?= esc($tagihan['judul']) ?></h5>
                <p class="text-muted mb-3" style="font-size:13px;">
                    <?= esc($tagihan['periode'] ?: '-') ?> ·
                    Order <code><?= esc($tagihan['order_id']) ?></code>
                </p>

                <?php if (!empty($tagihan['deskripsi'])): ?>
                    <div class="p-3 mb-3" style="background:#f7fbf9;border-radius:10px;font-size:13.5px;">
                        <?= nl2br(esc($tagihan['deskripsi'])) ?>
                    </div>
                <?php endif; ?>

                <table class="table table-sm mb-0">
                    <tr><th style="width:150px;">Jatuh Tempo</th>
                        <td>
                            <?= date('d F Y', strtotime($tagihan['jatuh_tempo'])) ?>
                            <?php if ($tagihan['status'] === 'overdue'): ?>
                                <span class="badge-status ms-2" style="background:#fdecea;color:#E5766E;">
                                    Terlambat
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr><th>Dibuat</th><td><?= date('d M Y', strtotime($tagihan['created_at'])) ?></td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-wallet2"></i> Pembayaran</div>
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
                    <div style="font-size:12.5px;color:var(--muted)">Sisa yang Harus Dibayar</div>
                    <div style="font-size:22px;font-weight:600;color:<?= $sisa > 0 ? '#E5766E' : '#4CAF7D' ?>">
                        <?= rupiah($sisa) ?>
                    </div>
                </div>

                <?php if ($sisa > 0): ?>
                    <button class="btn btn-primary w-100" disabled title="Tersedia di Modul 3">
                        <i class="bi bi-qr-code"></i> Bayar QRIS (segera)
                    </button>
                    <div class="text-muted text-center mt-2" style="font-size:12px;">
                        Fitur pembayaran aktif di <strong>Modul 3</strong>
                    </div>
                <?php else: ?>
                    <div class="alert alert-success mb-0" style="font-size:13px;">
                        <i class="bi bi-check-circle"></i> Tagihan sudah lunas. Terima kasih!
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header"><i class="bi bi-clock-history"></i> Riwayat Pembayaran Anda</div>
    <div class="card-body p-0">
        <?php if (empty($pembayaran)): ?>
            <div class="p-4 text-center text-muted">Belum ada pembayaran.</div>
        <?php else: ?>
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th class="text-end">Nominal</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pembayaran as $p): ?>
                    <tr>
                        <td><?= $p['paid_at'] ? date('d M Y H:i', strtotime($p['paid_at'])) : date('d M Y H:i', strtotime($p['created_at'])) ?></td>
                        <td class="text-end"><?= rupiah($p['nominal']) ?></td>
                        <td class="text-center">
                            <?php
                            $warna = ['success' => '#4CAF7D', 'pending' => '#F2B134', 'failed' => '#E5766E', 'expired' => '#999'][$p['status']] ?? '#999';
                            $label = ['success' => 'Sukses', 'pending' => 'Menunggu', 'failed' => 'Gagal', 'expired' => 'Kedaluwarsa'][$p['status']] ?? $p['status'];
                            ?>
                            <span class="badge-status" style="background:<?= $warna ?>20;color:<?= $warna ?>;"><?= $label ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<a href="<?= base_url('anggota/tagihan') ?>" class="btn btn-outline-secondary">
    <i class="bi bi-arrow-left"></i> Kembali
</a>
<?= $this->endSection() ?>