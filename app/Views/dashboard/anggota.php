<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="greeting-box mb-3">
    <div>
        <div class="greeting-hello"><?= greeting() ?>, <strong><?= esc($nama) ?></strong> 🌿</div>
        <div class="greeting-sub"><?= tanggal_indo(date('Y-m-d')) ?> · Ringkasan tagihan Anda</div>
    </div>
</div>

<!-- STAT -->
<div class="row g-3 mb-3">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box"><i class="bi bi-receipt"></i></div>
            <div><div class="value"><?= esc($stat['total_tagihan']) ?></div><div class="label">Total Tagihan</div></div>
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
            <div class="icon-box" style="background:#e4f5eb"><i class="bi bi-cash-coin" style="color:#4CAF7D"></i></div>
            <div>
                <div class="value" style="font-size:16px;color:#4CAF7D"><?= rupiah($stat['total_dibayar']) ?></div>
                <div class="label">Total Dibayar</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box" style="background:#fdecea"><i class="bi bi-exclamation-circle" style="color:#E5766E"></i></div>
            <div>
                <div class="value" style="font-size:16px;color:#E5766E"><?= rupiah($stat['total_tunggakan']) ?></div>
                <div class="label">Tunggakan</div>
            </div>
        </div>
    </div>
</div>

<!-- ALERT OVERDUE -->
<?php if (!empty($overdue)): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2 mb-3" style="font-size:13.5px;">
        <i class="bi bi-exclamation-triangle-fill" style="font-size:18px;"></i>
        <div>
            <strong>Anda memiliki <?= count($overdue) ?> tagihan lewat jatuh tempo.</strong>
            Segera lunasi untuk menghindari penumpukan.
        </div>
    </div>
<?php endif; ?>

<!-- JATUH TEMPO DEKAT -->
<?php if (!empty($jatuhTempoDekat)): ?>
    <div class="card mb-3">
        <div class="card-header" style="color:#8a6b16;">
            <i class="bi bi-clock-history"></i> Tagihan Akan Jatuh Tempo (≤7 Hari)
        </div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <tbody>
                    <?php foreach ($jatuhTempoDekat as $t):
                        $sisa = selisih_hari($t['jatuh_tempo']);
                    ?>
                    <tr>
                        <td>
                            <div style="font-weight:500;font-size:13.5px;"><?= esc($t['judul']) ?></div>
                            <small class="text-muted" style="font-size:11.5px;">
                                JT: <?= tanggal_indo($t['jatuh_tempo']) ?>
                            </small>
                        </td>
                        <td class="text-end" style="font-size:13.5px;font-weight:600;">
                            <?= rupiah($t['nominal'] - $t['nominal_terbayar']) ?>
                        </td>
                        <td class="text-center" style="width:90px;">
                            <span class="badge-status"
                                  style="background:<?= $sisa <= 2 ? '#fdecea' : '#fff6e1' ?>;
                                         color:<?= $sisa <= 2 ? '#E5766E' : '#8a6b16' ?>;">
                                <?= $sisa === 0 ? 'Hari ini' : "H-{$sisa}" ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<!-- TAGIHAN BELUM LUNAS -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Tagihan Belum Lunas (<?= count($tagihanBelum) ?>)</span>
        <a href="<?= base_url('anggota/tagihan') ?>" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($tagihanBelum)): ?>
            <div class="p-4 text-center text-muted">
                <i class="bi bi-emoji-smile" style="font-size:32px;"></i>
                <div class="mt-2">Tidak ada tunggakan. Terima kasih! 🎉</div>
            </div>
        <?php else: ?>
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th class="d-none d-sm-table-cell">Jatuh Tempo</th>
                        <th class="text-end">Sisa</th>
                        <th class="text-center">Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tagihanBelum as $t): ?>
                    <tr>
                        <td>
                            <strong><?= esc($t['judul']) ?></strong>
                            <div class="d-sm-none text-muted" style="font-size:11px;">
                                JT: <?= date('d M Y', strtotime($t['jatuh_tempo'])) ?>
                            </div>
                        </td>
                        <td class="d-none d-sm-table-cell"><?= date('d M Y', strtotime($t['jatuh_tempo'])) ?></td>
                        <td class="text-end"><?= rupiah($t['nominal'] - $t['nominal_terbayar']) ?></td>
                        <td class="text-center"><?= status_badge($t['status']) ?></td>
                        <td class="text-end">
                            <a href="<?= base_url('anggota/tagihan/detail/' . $t['id']) ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>