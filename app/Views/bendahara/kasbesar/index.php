<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- ====== RINGKASAN ====== -->
<div class="row g-3 mb-3">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box" style="background:#e4f5eb"><i class="bi bi-arrow-down-circle" style="color:#4CAF7D"></i></div>
            <div>
                <div class="value" style="font-size:16px;"><?= rupiah($ringkasan['masuk']) ?></div>
                <div class="label">Masuk (periode)</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box" style="background:#fdecea"><i class="bi bi-arrow-up-circle" style="color:#E5766E"></i></div>
            <div>
                <div class="value" style="font-size:16px;"><?= rupiah($ringkasan['keluar']) ?></div>
                <div class="label">Keluar (periode)</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box"><i class="bi bi-wallet2"></i></div>
            <div>
                <div class="value" style="font-size:16px;color:<?= $ringkasan['saldo'] >= 0 ? '#4CAF7D' : '#E5766E' ?>">
                    <?= rupiah($ringkasan['saldo']) ?>
                </div>
                <div class="label">Saldo Periode</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="icon-box" style="background:#D4E7C5"><i class="bi bi-safe" style="color:#5B8A72"></i></div>
            <div>
                <div class="value" style="font-size:16px;color:<?= $saldoTotal >= 0 ? '#4CAF7D' : '#E5766E' ?>">
                    <?= rupiah($saldoTotal) ?>
                </div>
                <div class="label">Saldo Total</div>
            </div>
        </div>
    </div>
</div>

<!-- ====== TABEL ====== -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-safe"></i> Buku Kas Besar</span>
        <?php if (!$readonly): ?>
            <div class="d-flex gap-2">
                <a href="<?= base_url('bendahara/kas-besar/pdf?' . http_build_query(['tgl_from'=>$tglFrom,'tgl_to'=>$tglTo,'tipe'=>$tipe])) ?>"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-file-earmark-pdf"></i> PDF
                </a>
                <a href="<?= base_url('bendahara/kas-besar/excel?' . http_build_query(['tgl_from'=>$tglFrom,'tgl_to'=>$tglTo,'tipe'=>$tipe])) ?>"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-file-earmark-excel"></i> Excel
                </a>
                <a href="<?= base_url('bendahara/kas-besar/create') ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="card-body">
        <form method="get" class="row g-2 mb-3">
            <div class="col-md-2">
                <input type="date" name="tgl_from" value="<?= esc($tglFrom) ?>" class="form-control" title="Dari">
            </div>
            <div class="col-md-2">
                <input type="date" name="tgl_to" value="<?= esc($tglTo) ?>" class="form-control" title="Sampai">
            </div>
            <div class="col-md-2">
                <select name="tipe" class="form-select">
                    <option value="">Semua Tipe</option>
                    <option value="masuk"  <?= $tipe === 'masuk'  ? 'selected' : '' ?>>Masuk</option>
                    <option value="keluar" <?= $tipe === 'keluar' ? 'selected' : '' ?>>Keluar</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="q" value="<?= esc($keyword) ?>" class="form-control"
                       placeholder="Cari keterangan / kategori...">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100"><i class="bi bi-search"></i> Filter</button>
            </div>
            <div class="col-md-1">
                <a href="<?= base_url(($readonly ? 'ketua' : 'bendahara') . '/kas-besar') ?>"
                   class="btn btn-outline-secondary w-100" title="Reset">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th style="width:100px;">Tanggal</th>
                        <th style="width:90px;">Tipe</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th class="text-end" style="width:140px;">Nominal</th>
                        <?php if (!$readonly): ?>
                            <th class="text-end" style="width:110px;">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr><td colspan="<?= $readonly ? 5 : 6 ?>" class="text-center text-muted py-4">
                            Belum ada transaksi kas.
                        </td></tr>
                    <?php else: foreach ($data as $d): ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($d['tanggal'])) ?></td>
                            <td>
                                <?php if ($d['tipe'] === 'masuk'): ?>
                                    <span class="badge-status" style="background:#e4f5eb;color:#4CAF7D;">Masuk</span>
                                <?php else: ?>
                                    <span class="badge-status" style="background:#fdecea;color:#E5766E;">Keluar</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= esc($d['kategori']) ?></strong></td>
                            <td style="font-size:13px;"><?= esc($d['keterangan'] ?: '-') ?></td>
                            <td class="text-end" style="font-weight:600;color:<?= $d['tipe'] === 'masuk' ? '#4CAF7D' : '#E5766E' ?>">
                                <?= ($d['tipe'] === 'masuk' ? '+' : '−') . ' ' . rupiah($d['nominal']) ?>
                            </td>
                            <?php if (!$readonly): ?>
                                <td class="text-end">
                                    <a href="<?= base_url('bendahara/kas-besar/edit/' . $d['id']) ?>"
                                       class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= base_url('bendahara/kas-besar/delete/' . $d['id']) ?>"
                                          method="post" class="d-inline"
                                          onsubmit="return confirm('Hapus transaksi ini?')">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-outline-secondary" title="Hapus" style="color:#E5766E;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3"><?= $pager->links() ?></div>
    </div>
</div>
<?= $this->endSection() ?>