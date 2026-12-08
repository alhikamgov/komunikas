<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-people"></i> Laporan Per Anggota</span>
        <?php if (!$readonly): ?>
            <div class="d-flex gap-2">
                <a href="<?= base_url('bendahara/laporan/anggota/pdf?tgl_from=' . urlencode($tglFrom) . '&tgl_to=' . urlencode($tglTo)) ?>"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-file-earmark-pdf"></i> PDF
                </a>
                <a href="<?= base_url('bendahara/laporan/anggota/excel?tgl_from=' . urlencode($tglFrom) . '&tgl_to=' . urlencode($tglTo)) ?>"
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
                        <th>ID</th>
                        <th>Nama Anggota</th>
                        <th class="text-center">Jumlah Tagihan</th>
                        <th class="text-end">Total Tagihan</th>
                        <th class="text-end">Terbayar</th>
                        <th class="text-end">Tunggakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                    <?php else: foreach ($data as $d): ?>
                        <tr>
                            <td><code><?= esc($d['kode']) ?></code></td>
                            <td><strong><?= esc($d['nama']) ?></strong></td>
                            <td class="text-center"><?= (int) $d['jumlah_tagihan'] ?></td>
                            <td class="text-end"><?= rupiah($d['total_tagihan']) ?></td>
                            <td class="text-end" style="color:#4CAF7D"><?= rupiah($d['total_terbayar']) ?></td>
                            <td class="text-end" style="color:<?= (float) $d['total_tunggakan'] > 0 ? '#E5766E' : 'inherit' ?>">
                                <?= rupiah($d['total_tunggakan']) ?>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>