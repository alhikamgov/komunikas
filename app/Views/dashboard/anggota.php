<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="greeting-box mb-4">
    <div>
        <div class="greeting-hello"><?= greeting() ?>, <strong><?= esc($nama) ?></strong> 🌿</div>
        <div class="greeting-sub"><?= tanggal_indo(date('Y-m-d')) ?> · Ringkasan tagihan Anda</div>
    </div>
</div>

<div class="row g-3 mb-4">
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

<div class="card">
    <div class="card-header">
        <i class="bi bi-list-ul"></i> Daftar Tagihan
    </div>
    <div class="card-body p-0">
        <?php if (empty($tagihanList)): ?>
            <div class="p-5 text-center text-muted">
                <i class="bi bi-emoji-smile" style="font-size:40px;opacity:0.5;"></i>
                <div class="mt-2">Belum ada tagihan untuk Anda.</div>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Judul Tagihan</th>
                            <th class="d-none d-md-table-cell">Jatuh Tempo</th>
                            <th class="text-end">Sisa Tagihan</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tagihanList as $t): 
                            $sisa = $t['nominal'] - $t['nominal_terbayar'];
                        ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= esc($t['judul']) ?></div>
                                <small class="text-muted d-md-none">JT: <?= date('d M Y', strtotime($t['jatuh_tempo'])) ?></small>
                                <small class="text-muted d-none d-md-block"><?= esc($t['periode'] ?: '-') ?></small>
                            </td>
                            <td class="d-none d-md-table-cell"><?= date('d M Y', strtotime($t['jatuh_tempo'])) ?></td>
                            <td class="text-end">
                                <?php if ($sisa <= 0): ?>
                                    <span class="text-success">Lunas</span>
                                <?php else: ?>
                                    <span class="fw-semibold text-danger"><?= rupiah($sisa) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?= status_badge($t['status']) ?></td>
                            <td class="text-end">
                                <?php if ($t['status'] === 'paid'): ?>
                                    <a href="<?= base_url('anggota/tagihan/detail/' . $t['id']) ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                                <?php else: ?>
                                    <a href="<?= base_url('anggota/tagihan/detail/' . $t['id']) ?>" class="btn btn-sm btn-primary"><i class="bi bi-wallet2"></i> Bayar</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="p-3 border-top d-flex justify-content-end">
                <?= $pager->links() ?>
            </div>
            
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>