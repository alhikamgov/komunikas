<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $backUrl = ($readonly ? 'ketua' : 'bendahara') . '/anggota'; ?>

<div class="row g-3 mb-3">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person"></i> Profil Anggota</span>
                <?php if ($anggota['status'] === 'aktif'): ?>
                    <span class="badge-status" style="background:#e4f5eb;color:#4CAF7D;">Aktif</span>
                <?php else: ?>
                    <span class="badge-status" style="background:#eee;color:#888;">Nonaktif</span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr><th style="width:150px;">ID Anggota</th><td><code><?= esc($anggota['id_anggota']) ?></code></td></tr>
                    <tr><th>Nama</th><td><strong><?= esc($anggota['nama']) ?></strong></td></tr>
                    <tr><th>Tanggal Lahir</th><td><?= date('d F Y', strtotime($anggota['tanggal_lahir'])) ?></td></tr>
                    <tr><th>No. WhatsApp</th><td><?= esc($anggota['no_wa'] ?: '-') ?></td></tr>
                    <tr><th>Email</th><td><?= esc($anggota['email'] ?: '-') ?></td></tr>
                    <tr><th>Alamat</th><td><?= nl2br(esc($anggota['alamat'] ?: '-')) ?></td></tr>
                    <tr><th>Terdaftar</th><td><?= date('d M Y H:i', strtotime($anggota['created_at'])) ?></td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-cash-stack"></i> Ringkasan Kas</div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="label" style="font-size:12.5px;color:var(--muted)">Total Tagihan</div>
                    <div class="value" style="font-size:20px;font-weight:600;"><?= rupiah($total_tagihan) ?></div>
                </div>
                <div class="mb-3">
                    <div class="label" style="font-size:12.5px;color:var(--muted)">Sudah Dibayar</div>
                    <div class="value" style="font-size:20px;font-weight:600;color:#4CAF7D"><?= rupiah($total_bayar) ?></div>
                </div>
                <div>
                    <div class="label" style="font-size:12.5px;color:var(--muted)">Tunggakan</div>
                    <div class="value" style="font-size:20px;font-weight:600;color:#E5766E">
                        <?= rupiah($total_tagihan - $total_bayar) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-receipt"></i> Riwayat Tagihan</span>
        <?php if (!$readonly): ?>
            <a href="<?= base_url('bendahara/tagihan/create?anggota=' . $anggota['id']) ?>"
               class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg"></i> Buat Tagihan
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <?php if (empty($tagihan)): ?>
            <div class="p-4 text-center text-muted">Belum ada tagihan untuk anggota ini.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Judul</th>
                            <th>Periode</th>
                            <th>Jatuh Tempo</th>
                            <th class="text-end">Nominal</th>
                            <th class="text-end">Terbayar</th>
                            <th class="text-center">Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tagihan as $t): ?>
                        <tr>
                            <td><code style="font-size:11px"><?= esc($t['order_id']) ?></code></td>
                            <td><?= esc($t['judul']) ?></td>
                            <td><?= esc($t['periode'] ?: '-') ?></td>
                            <td><?= date('d M Y', strtotime($t['jatuh_tempo'])) ?></td>
                            <td class="text-end"><?= rupiah($t['nominal']) ?></td>
                            <td class="text-end"><?= rupiah($t['nominal_terbayar']) ?></td>
                            <td class="text-center"><?= status_badge($t['status']) ?></td>
                            <td class="text-end">
                                <a href="<?= base_url(($readonly ? 'ketua' : 'bendahara') . '/tagihan/detail/' . $t['id']) ?>"
                                   class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="<?= base_url($backUrl) ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <?php if (!$readonly): ?>
        <a href="<?= base_url('bendahara/anggota/edit/' . $anggota['id']) ?>" class="btn btn-primary">
            <i class="bi bi-pencil"></i> Edit Anggota
        </a>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>