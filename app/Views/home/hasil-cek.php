<?= $this->extend('layouts/public') ?>

<?= $this->section('nav_extra') ?>
<a href="<?= base_url('cek-tagihan/reset') ?>"><i class="bi bi-arrow-repeat"></i> Cek Lagi</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="hasil-wrapper">

    <div class="card mb-3">
        <div class="card-body text-center py-3">
            <div class="auth-logo" style="margin:0 auto 10px;width:56px;height:56px;font-size:24px;">
                <i class="bi bi-person"></i>
            </div>
            <h5 class="mb-1"><?= esc($result['anggota']['nama']) ?></h5>
            <p class="text-muted mb-0" style="font-size:12.5px;">
                ID <code><?= esc($result['anggota']['id_anggota']) ?></code>
            </p>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6">
            <div class="stat-card">
                <div class="icon-box"><i class="bi bi-receipt"></i></div>
                <div>
                    <div class="value"><?= count($result['belum']) ?></div>
                    <div class="label">Belum Lunas</div>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="stat-card">
                <div class="icon-box" style="background:#fdecea">
                    <i class="bi bi-cash" style="color:#E5766E"></i>
                </div>
                <div>
                    <div class="value" style="font-size:15px;"><?= rupiah($result['total_tunggakan']) ?></div>
                    <div class="label">Total Tunggakan</div>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($result['belum'])): ?>
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-exclamation-circle"></i> Tagihan Belum Lunas
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th class="d-none d-sm-table-cell">Jatuh Tempo</th>
                                <th class="text-end">Sisa</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($result['belum'] as $t): ?>
                                <tr>
                                    <td>
                                        <strong><?= esc($t['judul']) ?></strong>
                                        <div class="d-sm-none text-muted" style="font-size:11.5px;">
                                            JT: <?= date('d M Y', strtotime($t['jatuh_tempo'])) ?>
                                        </div>
                                    </td>
                                    <td class="d-none d-sm-table-cell"><?= date('d M Y', strtotime($t['jatuh_tempo'])) ?></td>
                                    <td class="text-end"><?= rupiah($t['nominal'] - $t['nominal_terbayar']) ?></td>
                                    <td class="text-center"><?= status_badge($t['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card mb-3">
            <div class="card-body text-center text-muted py-4">
                <i class="bi bi-emoji-smile" style="font-size:36px;"></i>
                <div class="mt-2">Tidak ada tunggakan. Terima kasih! 🎉</div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($result['lunas'])): ?>
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-check-circle"></i> Tagihan Lunas (<?= count($result['lunas']) ?>)
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <tbody>
                            <?php foreach ($result['lunas'] as $t): ?>
                                <tr>
                                    <td><?= esc($t['judul']) ?></td>
                                    <td class="text-end"><?= rupiah($t['nominal']) ?></td>
                                    <td class="text-center"><?= status_badge($t['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="alert alert-info" style="font-size:13px;">
        <i class="bi bi-info-circle"></i>
        Ingin melakukan pembayaran atau melihat detail?
        <a href="<?= base_url('anggota/login') ?>" class="alert-link">Login sebagai anggota</a>
        menggunakan ID dan tanggal lahir Anda.
    </div>
</div>
<?= $this->endSection() ?>