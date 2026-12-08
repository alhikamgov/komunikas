<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <div class="col-md-4 col-6">
        <div class="stat-card">
            <div class="icon-box"><i class="bi bi-receipt"></i></div>
            <div><div class="value"><?= esc($stat['total_tagihan']) ?></div><div class="label">Total Tagihan</div></div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="stat-card">
            <div class="icon-box" style="background:#e4f5eb"><i class="bi bi-check-circle" style="color:#4CAF7D"></i></div>
            <div><div class="value"><?= esc($stat['lunas']) ?></div><div class="label">Lunas</div></div>
        </div>
    </div>
    <div class="col-md-4 col-12">
        <div class="stat-card">
            <div class="icon-box" style="background:#fdecea"><i class="bi bi-exclamation-circle" style="color:#E5766E"></i></div>
            <div>
                <div class="value" style="font-size:16px;"><?= rupiah($stat['total_tunggakan']) ?></div>
                <div class="label">Total Tunggakan</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Tagihan Belum Lunas</span>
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
                        <th>Periode</th>
                        <th>Jatuh Tempo</th>
                        <th class="text-end">Nominal</th>
                        <th class="text-center">Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tagihanBelum as $t): ?>
                    <tr>
                        <td><strong><?= esc($t['judul']) ?></strong></td>
                        <td><?= esc($t['periode'] ?: '-') ?></td>
                        <td><?= date('d M Y', strtotime($t['jatuh_tempo'])) ?></td>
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