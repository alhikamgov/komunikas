<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-clock-history"></i> Log Aktivitas Sistem</span>
        <?php if (!empty($can_clear)): ?>
            <form action="<?= base_url('ketua/log/bersihkan') ?>" method="post" class="d-inline"
                  onsubmit="return confirm('Hapus SELURUH log aktivitas? Aksi ini tidak bisa dibatalkan.')">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-secondary" style="color:#E5766E;">
                    <i class="bi bi-trash"></i> Bersihkan Log
                </button>
            </form>
        <?php endif; ?>
    </div>

    <div class="card-body">
        <form method="get" class="row g-2 mb-3">
            <div class="col-md-3">
                <input type="text" name="q" value="<?= esc($keyword) ?>" class="form-control"
                       placeholder="Cari nama, aksi, deskripsi...">
            </div>
            <div class="col-md-2">
                <select name="user_type" class="form-select">
                    <option value="">Semua User</option>
                    <option value="bendahara" <?= $userType === 'bendahara' ? 'selected' : '' ?>>Bendahara</option>
                    <option value="ketua"     <?= $userType === 'ketua'     ? 'selected' : '' ?>>Ketua</option>
                    <option value="anggota"   <?= $userType === 'anggota'   ? 'selected' : '' ?>>Anggota</option>
                    <option value="system"    <?= $userType === 'system'    ? 'selected' : '' ?>>System</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="tgl_from" value="<?= esc($tglFrom) ?>" class="form-control" title="Dari tanggal">
            </div>
            <div class="col-md-2">
                <input type="date" name="tgl_to" value="<?= esc($tglTo) ?>" class="form-control" title="Sampai tanggal">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100"><i class="bi bi-search"></i> Filter</button>
            </div>
            <div class="col-md-1">
                <a href="<?= base_url('ketua/log') ?>" class="btn btn-outline-secondary w-100" title="Reset">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th style="width:160px;">Waktu</th>
                        <th>User</th>
                        <th>Aksi</th>
                        <th>Deskripsi</th>
                        <th style="width:120px;">IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">
                            Belum ada log sesuai filter.
                        </td></tr>
                    <?php else: foreach ($logs as $l): ?>
                        <tr>
                            <td style="white-space:nowrap;font-size:12px;">
                                <?= date('d M Y H:i:s', strtotime($l['created_at'])) ?>
                            </td>
                            <td>
                                <div><strong><?= esc($l['user_name'] ?: '-') ?></strong></div>
                                <small class="badge-soft"><?= esc($l['user_type']) ?></small>
                            </td>
                            <td><code style="font-size:11.5px"><?= esc($l['aksi']) ?></code></td>
                            <td style="font-size:13px;"><?= esc($l['deskripsi'] ?: '-') ?></td>
                            <td><small class="text-muted"><?= esc($l['ip_address'] ?: '-') ?></small></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3"><?= $pager->links() ?></div>
    </div>
</div>
<?= $this->endSection() ?>