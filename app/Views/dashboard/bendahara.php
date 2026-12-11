<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="greeting-box mb-4">
    <div>
        <div class="greeting-hello"><?= greeting() ?>, <strong><?= esc($nama) ?></strong> 👋</div>
        <div class="greeting-sub"><?= tanggal_indo(date('Y-m-d')) ?> · Pantau Ringkasan Kas.</div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card" style="padding: 16px;">
            <div class="icon-box" style="width:42px;height:42px;font-size:20px;"><i class="bi bi-people"></i></div>
            <div>
                <div class="value" style="font-size:20px;"><?= esc($stat['total_anggota']) ?></div>
                <div class="label">Anggota Aktif</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="padding: 16px;">
            <div class="icon-box" style="width:42px;height:42px;font-size:20px;"><i class="bi bi-receipt"></i></div>
            <div>
                <div class="value" style="font-size:20px;"><?= esc($stat['tagihan_aktif']) ?></div>
                <div class="label">Tagihan Aktif</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="padding: 16px;">
            <div class="icon-box" style="width:42px;height:42px;font-size:20px;background:#e4f5eb;">
                <i class="bi bi-check-circle" style="color:#4CAF7D"></i>
            </div>
            <div>
                <div class="value" style="font-size:20px;"><?= esc($stat['lunas']) ?></div>
                <div class="label">Lunas</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="padding: 16px;">
            <div class="icon-box" style="width:42px;height:42px;font-size:20px;background:#fdecea;">
                <i class="bi bi-exclamation-circle" style="color:#E5766E"></i>
            </div>
            <div>
                <div class="value" style="font-size:20px;"><?= esc($stat['overdue']) ?></div>
                <div class="label">Jatuh Tempo</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-clock-history"></i> Riwayat Pembayaran
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle text-nowrap">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Tagihan</th>
                        <th class="text-end">Nominal</th>
                        <th class="text-center">Status</th>
                        <th style="width: 30px;"></th> <!-- Kolom untuk ikon -->
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($riwayat)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada riwayat pembayaran.</td></tr>
                    <?php else: foreach ($riwayat as $r): ?>
                        <tr onclick="window.location='<?= base_url('bendahara/tagihan/detail/' . $r['id_tagihan']) ?>'" 
                            style="cursor: pointer;" 
                            title="Klik untuk melihat detail tagihan">
                            <td><?= date('d/m/Y H:i', strtotime($r['paid_at'] ?? $r['created_at'])) ?></td>
                            <td><code><?= esc($r['kode_anggota']) ?></code></td>
                            <td><?= esc($r['nama_anggota']) ?></td>
                            <td><?= esc($r['judul_tagihan']) ?></td>
                            <td class="text-end fw-bold text-success"><?= rupiah($r['nominal']) ?></td>
                            <td class="text-center"><?= status_badge($r['status_tagihan']) ?></td>
                            <td class="text-end"><i class="bi bi-chevron-right text-muted" style="font-size:12px;"></i></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (!empty($riwayat)): ?>
            <div class="p-3 border-top d-flex justify-content-end">
                <?= $pager->links('pembayaran', 'bootstrap5') ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>