<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-receipt-cutoff"></i> Laporan Per Tagihan</span>
        <?php if (!$readonly): ?>
            <div class="d-flex gap-2">
                <a href="<?= base_url('bendahara/laporan/tagihan/pdf?tgl_from=' . urlencode($tglFrom) . '&tgl_to=' . urlencode($tglTo) . '&status=' . urlencode($status)) ?>"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-file-earmark-pdf"></i> PDF
                </a>
                <a href="<?= base_url('bendahara/laporan/tagihan/excel?tgl_from=' . urlencode($tglFrom) . '&tgl_to=' . urlencode($tglTo) . '&status=' . urlencode($status)) ?>"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-file-earmark-excel"></i> Excel
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="card-body">
        <form method="get" class="row g-2 mb-3">
            <div class="col-md-3">
                <label class="form-label mb-1" style="font-size:12px;">Dari Tanggal</label>
                <input type="date" name="tgl_from" value="<?= esc($tglFrom) ?>" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1" style="font-size:12px;">Sampai Tanggal</label>
                <input type="date" name="tgl_to" value="<?= esc($tglTo) ?>" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1" style="font-size:12px;">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="unpaid"  <?= $status === 'unpaid'  ? 'selected' : '' ?>>Belum Bayar</option>
                    <option value="partial" <?= $status === 'partial' ? 'selected' : '' ?>>Sebagian</option>
                    <option value="paid"    <?= $status === 'paid'    ? 'selected' : '' ?>>Lunas</option>
                    <option value="overdue" <?= $status === 'overdue' ? 'selected' : '' ?>>Overdue</option>
                </select>
            </div>
            <div class="col-md-2 align-self-end">
                <button class="btn btn-primary w-100"><i class="bi bi-search"></i> Tampilkan</button>
            </div>
            <div class="col-md-2 align-self-end">
                <a href="<?= base_url(($readonly ? 'ketua' : 'bendahara') . '/laporan') ?>"
                   class="btn btn-outline-secondary w-100">Kembali</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Order ID</th>
                        <th>Anggota</th>
                        <th>Judul</th>
                        <th>Jatuh Tempo</th>
                        <th class="text-end">Nominal</th>
                        <th class="text-end">Terbayar</th>
                        <th class="text-end">Tunggakan</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada tagihan pada rentang ini.</td></tr>
                    <?php else: foreach ($data as $t): ?>
                        <tr>
                            <td style="font-size:12px;"><?= date('d/m/Y', strtotime($t['created_at'])) ?></td>
                            <td><code style="font-size:11px"><?= esc($t['order_id']) ?></code></td>
                            <td>
                                <div><strong><?= esc($t['nama_anggota']) ?></strong></div>
                                <small class="text-muted"><?= esc($t['kode_anggota']) ?></small>
                            </td>
                            <td><?= esc($t['judul']) ?></td>
                            <td><?= date('d/m/Y', strtotime($t['jatuh_tempo'])) ?></td>
                            <td class="text-end"><?= rupiah($t['nominal']) ?></td>
                            <td class="text-end" style="color:#4CAF7D"><?= rupiah($t['nominal_terbayar']) ?></td>
                            <td class="text-end" style="color:<?= ((float) $t['nominal'] - (float) $t['nominal_terbayar']) > 0 ? '#E5766E' : 'inherit' ?>">
                                <?= rupiah((float) $t['nominal'] - (float) $t['nominal_terbayar']) ?>
                            </td>
                            <td class="text-center"><?= status_badge($t['status']) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
                <tfoot style="background:#f0f7f4;font-weight:600;">
                    <tr>
                        <td colspan="5">TOTAL</td>
                        <td class="text-end"><?= rupiah($total['nominal']) ?></td>
                        <td class="text-end" style="color:#4CAF7D"><?= rupiah($total['terbayar']) ?></td>
                        <td class="text-end" style="color:#E5766E"><?= rupiah($total['tunggakan']) ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>