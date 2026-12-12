<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <?php if (!$readonly): ?>
            <div class="d-flex gap-2">
                <a href="<?= base_url('bendahara/anggota/import') ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-upload"></i> Import
                </a>
                <a href="<?= base_url('bendahara/anggota/create') ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Anggota
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="card-body">
        <form method="get" class="row g-2 mb-3">
            <div class="col-md-6">
                <input type="text" name="q" value="<?= esc($keyword) ?>" class="form-control"
                       placeholder="Cari nama atau ID...">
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
            <div class="col-md-1">
                <a href="<?= base_url(($readonly ? 'ketua' : 'bendahara') . '/anggota') ?>"
                   class="btn btn-outline-secondary w-100" title="Reset">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle text-nowrap">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th class="d-none d-md-table-cell">Tgl Lahir</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($anggota)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data anggota.</td></tr>
                    <?php else: foreach ($anggota as $a): ?>
                        <tr>
                            <td><code><?= esc($a['id_anggota']) ?></code></td>
                            <td><strong><?= esc($a['nama']) ?></strong></td>
                            <td class="d-none d-md-table-cell"><?= date('d M Y', strtotime($a['tanggal_lahir'])) ?></td>
                            <td>
                                <?php if ($a['status'] === 'aktif'): ?>
                                    <span class="badge-status" style="background:#e4f5eb;color:#4CAF7D;">Aktif</span>
                                <?php else: ?>
                                    <span class="badge-status" style="background:#eee;color:#888;">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php 
                                // Tentukan prefix URL berdasarkan role
                                $prefix = $readonly ? 'ketua' : 'bendahara'; 
                                ?>
                                
                                <a href="<?= base_url($prefix . '/anggota/detail/' . $a['id_anggota']) ?>" class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if (!$readonly): ?>
                                    <a href="<?= base_url('bendahara/anggota/edit/' . $a['id_anggota']) ?>" class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= base_url('bendahara/anggota/delete/' . $a['id']) ?>" method="post" class="d-inline"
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

        <div class="mt-3 d-flex justify-content-end"><?= $pager->links('default', 'bootstrap5') ?></div>
    </div>
</div>
<?= $this->endSection() ?>