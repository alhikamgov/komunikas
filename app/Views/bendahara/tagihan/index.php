<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-receipt"></i> Daftar Tagihan</span>
        <?php if (!$readonly): ?>
            <div class="d-flex gap-2">
                <a href="<?= base_url('bendahara/tagihan/massal') ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-people"></i> Massal
                </a>
                <a href="<?= base_url('bendahara/tagihan/create') ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="card-body">
        <form method="get" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text" name="q" value="<?= esc($keyword) ?>" class="form-control"
                       placeholder="Cari nama, judul, atau order ID...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="unpaid"  <?= $status === 'unpaid'  ? 'selected' : '' ?>>Belum Bayar</option>
                    <option value="partial" <?= $status === 'partial' ? 'selected' : '' ?>>Sebagian</option>
                    <option value="paid"    <?= $status === 'paid'    ? 'selected' : '' ?>>Lunas</option>
                    <option value="overdue" <?= $status === 'overdue' ? 'selected' : '' ?>>Jatuh Tempo</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100"><i class="bi bi-search"></i> Cari</button>
            </div>
            <div class="col-md-2">
                <a href="<?= base_url(($readonly ? 'ketua' : 'bendahara') . '/tagihan') ?>"
                   class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle text-nowrap">
                <thead>
                    <tr>
                        <th>Anggota</th>
                        <th>Judul Tagihan</th>
                        <th class="d-none d-md-table-cell">Jatuh Tempo</th>
                        <th class="text-end">Sisa</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tagihan)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada tagihan.</td></tr>
                    <?php else: foreach ($tagihan as $t):
                        $sisa = $t['nominal'] - $t['nominal_terbayar'];
                    ?>
                        <tr>
                            <td>
                                <div><strong><?= esc($t['nama_anggota']) ?></strong></div>
                                <small class="text-muted"><?= esc($t['kode_anggota']) ?></small>
                            </td>
                            <td>
                                <div><?= esc($t['judul']) ?></div>
                                <small class="text-muted d-md-none">JT: <?= date('d M Y', strtotime($t['jatuh_tempo'])) ?></small>
                            </td>
                            <td class="d-none d-md-table-cell"><?= date('d M Y', strtotime($t['jatuh_tempo'])) ?></td>
                            <td class="text-end fw-semibold <?= $sisa > 0 ? 'text-danger' : 'text-success' ?>">
                                <?= $sisa > 0 ? rupiah($sisa) : 'Lunas' ?>
                            </td>
                            <td class="text-center"><?= status_badge($t['status']) ?></td>
                            <td class="text-end">
                                <a href="<?= base_url(($readonly ? 'ketua' : 'bendahara') . '/tagihan/detail/' . $t['id']) ?>"
                                   class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if (!$readonly): ?>
                                    <a href="<?= base_url('bendahara/tagihan/edit/' . $t['id']) ?>"
                                       class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= base_url('bendahara/tagihan/delete/' . $t['id']) ?>"
                                          method="post" class="d-inline"
                                          onsubmit="return confirm('Hapus tagihan ini?')">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-outline-secondary" title="Hapus" style="color:#E5766E;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-end"><?= $pager->links('default', 'bootstrap5') ?></div>
    </div>
</div>
<?= $this->endSection() ?>