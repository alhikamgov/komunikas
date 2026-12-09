<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $sisa = $tagihan['nominal'] - $tagihan['nominal_terbayar']; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt"></i> Detail Tagihan</span>
                <?= status_badge($tagihan['status']) ?>
            </div>
            <div class="card-body">
                <h4 class="mb-1"><?= esc($tagihan['judul']) ?></h4>
                <p class="text-muted mb-4" style="font-size:13px;">
                    Tempo : <?= date('d F Y', strtotime($tagihan['jatuh_tempo'])) ?>
                </p>

                <div class="row g-3 mb-4 text-center">
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <div class="text-muted mb-1" style="font-size:12px;">Total Tagihan</div>
                            <div class="fw-bold" style="font-size:15px;"><?= rupiah($tagihan['nominal']) ?></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <div class="text-muted mb-1" style="font-size:12px;">Dibayar</div>
                            <div class="fw-bold text-success" style="font-size:15px;"><?= rupiah($tagihan['nominal_terbayar']) ?></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-3" style="background:#fdecea;">
                            <div class="text-danger mb-1" style="font-size:12px;">Sisa Tagihan</div>
                            <div class="fw-bold text-danger" style="font-size:15px;"><?= rupiah($sisa) ?></div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($tagihan['deskripsi'])): ?>
                    <div class="alert alert-secondary py-2" style="font-size:13px;">
                        <strong>Catatan:</strong> <?= nl2br(esc($tagihan['deskripsi'])) ?>
                    </div>
                <?php endif; ?>

                <?php if ($sisa > 0): ?>
                    <?php if (!empty($pending)): ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-info-circle"></i> Anda memiliki pembayaran yang belum diselesaikan.
                        </div>
                        <a href="<?= base_url('anggota/pembayaran/status/' . $pending['order_id']) ?>"
                           class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-qr-code"></i> Lanjutkan Pembayaran
                        </a>
                    <?php else: ?>
                        <form action="<?= base_url('anggota/pembayaran/create/' . $tagihan['id']) ?>" method="post" class="mt-4 border-top pt-4">
                            <?= csrf_field() ?>
                            <label class="form-label fw-bold">Nominal Pembayaran (Rp)</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="nominal" class="form-control form-control-lg"
                                       min="1" max="<?= $sisa ?>" step="any"
                                       value="<?= $sisa ?>" required>
                            </div>
                            <div class="text-muted mb-3" style="font-size:12px;">
                                * Bisa dibayar sebagian (cicil) atau langsung lunas.
                            </div>
                            <button class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-qr-code"></i> Bayar dengan QRIS
                            </button>
                        </form>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-success text-center mb-0 mt-4">
                        <i class="bi bi-check-circle" style="font-size:24px;"></i>
                        <div class="mt-2 fw-semibold">Tagihan sudah lunas. Terima kasih!</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($pembayaran)): ?>
            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-clock-history"></i> Riwayat Pembayaran</div>
                <div class="card-body p-0">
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
                                    $w = ['success' => '#4CAF7D', 'pending' => '#F2B134', 'failed' => '#E5766E', 'expired' => '#999'][$p['status']] ?? '#999';
                                    $l = ['success' => 'Sukses', 'pending' => 'Menunggu', 'failed' => 'Gagal', 'expired' => 'Kedaluwarsa'][$p['status']] ?? $p['status'];
                                    ?>
                                    <span class="badge-status" style="background:<?= $w ?>20;color:<?= $w ?>;"><?= $l ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <div class="text-center">
            <a href="<?= base_url('anggota/dashboard') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

    </div>
</div>
<?= $this->endSection() ?>