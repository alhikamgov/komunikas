<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-belum" type="button">
            Belum Lunas <span class="badge bg-danger ms-1"><?= count($belum) ?></span>
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-lunas" type="button">
            Lunas <span class="badge bg-success ms-1"><?= count($lunas) ?></span>
        </button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="tab-belum">
        <?php if (empty($belum)): ?>
            <div class="card"><div class="card-body text-center text-muted py-5">
                <i class="bi bi-emoji-smile" style="font-size:40px;"></i>
                <div class="mt-2">Tidak ada tunggakan. 🎉</div>
            </div></div>
        <?php else: ?>
            <?php foreach ($belum as $t): ?>
                <div class="card mb-2">
                    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <div class="fw-semibold"><?= esc($t['judul']) ?></div>
                            <small class="text-muted">
                                <?= esc($t['periode'] ?: '-') ?> ·
                                Jatuh tempo <?= date('d M Y', strtotime($t['jatuh_tempo'])) ?>
                            </small>
                        </div>
                        <div class="text-end">
                            <div class="fw-semibold" style="color:var(--primary-dark)">
                                <?= rupiah($t['nominal'] - $t['nominal_terbayar']) ?>
                            </div>
                            <div class="mt-1"><?= status_badge($t['status']) ?></div>
                            <a href="<?= base_url('anggota/tagihan/detail/' . $t['id']) ?>"
                               class="btn btn-sm btn-primary mt-2">Lihat</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="tab-pane fade" id="tab-lunas">
        <?php if (empty($lunas)): ?>
            <div class="card"><div class="card-body text-center text-muted py-5">
                Belum ada tagihan lunas.
            </div></div>
        <?php else: ?>
            <?php foreach ($lunas as $t): ?>
                <div class="card mb-2">
                    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <div class="fw-semibold"><?= esc($t['judul']) ?></div>
                            <small class="text-muted"><?= esc($t['periode'] ?: '-') ?></small>
                        </div>
                        <div class="text-end">
                            <div class="fw-semibold"><?= rupiah($t['nominal']) ?></div>
                            <div class="mt-1"><?= status_badge($t['status']) ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>