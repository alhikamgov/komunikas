<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-people"></i> Daftar Anggota</span>
        <?php if (!$readonly): ?>
            <div class="d-flex gap-2">
                <a href="<?= base_url('bendahara/anggota/import') ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-upload"></i> Import CSV
                </a>
                <a href="<?= base_url('bendahara/anggota/create') ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Anggota
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="card-body">
        <form method="get" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text" name="q" value="<?= esc($keyword) ?>" class="form-control"
                       placeholder="Cari nama, ID, atau no. WA...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="aktif"    <?= $status === 'aktif'    ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= $status === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100"><i class="bi bi-search"></i> Cari</button>
            </div>
            <div class="col-md-2">
                <a href="<?= base_url(($readonly ? 'ketua' : 'bendahara') . '/anggota') ?>" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Tgl Lahir</th>
                        <th>No. WA</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($anggota)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data anggota.</td></tr>
                    <?php else: foreach ($anggota as $a): ?>
                        <tr>
                            <td><code><?= esc($a['id_anggota']) ?></code></td>
                            <td><strong><?= esc($a['nama']) ?></strong></td>
                            <td><?= date('d M Y', strtotime($a['tanggal_lahir'])) ?></td>
                            <td><?= esc($a['no_wa'] ?: '-') ?></td>
                            <td>
                                <?php if ($a['status'] === 'aktif'): ?>
                                    <span class="badge-status" style="background:#e4f5eb;color:#4CAF7D;">Aktif</span>
                                <?php else: ?>
                                    <span class="badge-status" style="background:#eee;color:#888;">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <!-- ⬇️ Detail pakai id_anggota (string) -->
                                <a href="<?= base_url(($readonly ? 'ketua' : 'bendahara') . '/anggota/detail/' . $a['id_anggota']) ?>"
                                   class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if (!$readonly): ?>
                                    <a href="<?= base_url('bendahara/anggota/edit/' . $a['id']) ?>"
                                       class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= base_url('bendahara/anggota/delete/' . $a['id']) ?>"
                                          method="post" class="d-inline"
                                          onsubmit="return confirm('Hapus anggota <?= esc($a['nama']) ?>?')">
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

        <div class="mt-3"><?= $pager->links() ?></div>
    </div>
</div>
<?= $this->endSection() ?>