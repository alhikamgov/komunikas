<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <i class="bi bi-receipt"></i> Daftar Tagihan Anda
    </div>
    <div class="card-body p-0">
        <?php if (empty($semua)): ?>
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
                            <th>Jatuh Tempo</th>
                            <th class="text-end">Sisa Tagihan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($semua as $t): 
                            $sisa = $t['nominal'] - $t['nominal_terbayar'];
                        ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= esc($t['judul']) ?></div>
                                <small class="text-muted"><?= esc($t['periode'] ?: '-') ?></small>
                            </td>
                            <td><?= date('d M Y', strtotime($t['jatuh_tempo'])) ?></td>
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
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>