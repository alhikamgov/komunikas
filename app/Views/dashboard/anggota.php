<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="greeting-box mb-4">
    <div>
        <div class="greeting-hello"><?= greeting() ?>, <strong><?= esc($nama) ?></strong> 🌿</div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Hanya menyisakan 2 Card -->
    <div class="col-md-6">
        <div class="stat-card" style="padding: 16px;">
            <div class="icon-box" style="width:42px;height:42px;font-size:20px;background:#e4f5eb;">
                <i class="bi bi-cash-coin" style="color:#4CAF7D"></i>
            </div>
            <div>
                <div class="value" style="font-size:20px;color:#4CAF7D"><?= rupiah($stat['total_dibayar']) ?></div>
                <div class="label">Total Dibayar</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card" style="padding: 16px;">
            <div class="icon-box" style="width:42px;height:42px;font-size:20px;background:#fdecea;">
                <i class="bi bi-exclamation-circle" style="color:#E5766E"></i>
            </div>
            <div>
                <div class="value" style="font-size:20px;color:#E5766E"><?= rupiah($stat['total_tunggakan']) ?></div>
                <div class="label">Tunggakan</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-receipt"></i> Daftar Tagihan
    </div>
    <div class="card-body p-0">
        <?php if (empty($tagihanList)): ?>
            <div class="p-5 text-center text-muted">
                <i class="bi bi-emoji-smile" style="font-size:40px;opacity:0.5;"></i>
                <div class="mt-2">Belum ada tagihan untuk Anda.</div>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table mb-0 align-middle text-nowrap">
                    <thead>
                        <tr>
                            <th>Judul Tagihan</th>
                            <th class="d-none d-md-table-cell">Jatuh Tempo</th>
                            <th class="text-end">Sisa Tagihan</th>
                            <!-- KOLOM STATUS DIHAPUS -->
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
                                <small class="text-muted d-md-none">Batas : <?= date('d M Y', strtotime($t['jatuh_tempo'])) ?></small>
                                <small class="text-muted d-none d-md-block"><?= esc($t['periode'] ?: '-') ?></small>
                            </td>
                            <td class="d-none d-md-table-cell"><?= date('d M Y', strtotime($t['jatuh_tempo'])) ?></td>
                            <td class="text-end">
                                <?php if ($sisa <= 0): ?>
                                    <span class="text-success fw-semibold">Lunas</span>
                                <?php else: ?>
                                    <span class="fw-semibold text-danger"><?= rupiah($sisa) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if ($sisa <= 0): ?>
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
            <div class="p-3 border-top">
                <?= $pager->links('default', 'bootstrap5') ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>