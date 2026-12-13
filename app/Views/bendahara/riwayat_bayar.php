<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle text-nowrap">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>ID Anggota</th>
                        <th>Nama Anggota</th>
                        <th>Tagihan</th>
                        <th class="text-end">Nominal</th>
                        <th class="text-center">Status Tagihan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($riwayat)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada riwayat pembayaran.</td></tr>
                    <?php else: foreach ($riwayat as $r): ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($r['paid_at'] ?? $r['created_at'])) ?></td>
                            <td><code><?= esc($r['kode_anggota']) ?></code></td>
                            <td><?= esc($r['nama_anggota']) ?></td>
                            <td><?= esc($r['judul_tagihan']) ?></td>
                            <td class="text-end fw-bold text-success"><?= rupiah($r['nominal']) ?></td>
                            <td class="text-center"><?= status_badge($r['status_tagihan']) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">
            <?= $pager->links('riwayat', 'bootstrap5') ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>