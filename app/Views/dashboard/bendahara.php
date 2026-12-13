<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Greeting Box (Menggunakan Nama Anggota) -->
<div class="greeting-box mb-4">
    <div>
        <div class="greeting-hello"><?= greeting() ?>, <strong><?= esc($nama) ?></strong> 👋</div>
    </div>
</div>

<!-- Akses Cepat -->
<h6 class="mb-3 fw-bold text-muted" style="font-size:13px; letter-spacing:0.5px;">AKSES CEPAT</h6>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="<?= base_url('bendahara/anggota') ?>" class="text-decoration-none">
            <div class="card h-100 text-center py-4" style="transition:transform .2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                <i class="bi bi-people" style="font-size:28px;color:var(--primary-dark);"></i>
                <div class="mt-2 fw-semibold text-dark" style="font-size:13px;">Kelola Anggota</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= base_url('bendahara/tagihan') ?>" class="text-decoration-none">
            <div class="card h-100 text-center py-4" style="transition:transform .2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                <i class="bi bi-receipt" style="font-size:28px;color:var(--primary-dark);"></i>
                <div class="mt-2 fw-semibold text-dark" style="font-size:13px;">Kelola Tagihan</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= base_url('bendahara/riwayat-bayar') ?>" class="text-decoration-none">
            <div class="card h-100 text-center py-4" style="transition:transform .2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                <i class="bi bi-clock-history" style="font-size:28px;color:var(--primary-dark);"></i>
                <div class="mt-2 fw-semibold text-dark" style="font-size:13px;">Riwayat Bayar</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= base_url('bendahara/laporan') ?>" class="text-decoration-none">
            <div class="card h-100 text-center py-4" style="transition:transform .2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                <i class="bi bi-bar-chart" style="font-size:28px;color:var(--primary-dark);"></i>
                <div class="mt-2 fw-semibold text-dark" style="font-size:13px;">Rekap Laporan</div>
            </div>
        </a>
    </div>
</div>

<!-- Tagihan Pribadi Bendahara (Sebagai Anggota) -->
<h6 class="mb-3 fw-bold text-muted" style="font-size:13px; letter-spacing:0.5px;">TAGIHAN SAYA</h6>
<div class="card mb-4">
    <div class="card-body p-0">
        <?php if (empty($tagihanList)): ?>
            <div class="p-4 text-center text-muted">
                <i class="bi bi-emoji-smile" style="font-size:32px;opacity:0.5;"></i>
                <div class="mt-2">Tidak ada tagihan untuk Anda saat ini.</div>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table mb-0 align-middle text-nowrap">
                    <thead>
                        <tr>
                            <th>Judul Tagihan</th>
                            <th class="d-none d-md-table-cell">Jatuh Tempo</th>
                            <th class="text-end">Sisa Tagihan</th>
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
            <div class="p-3 border-top d-flex justify-content-end">
                <?= $pager->links('tagihan', 'bootstrap5') ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>