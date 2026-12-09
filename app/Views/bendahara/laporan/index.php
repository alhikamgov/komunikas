<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-bulanan" type="button">
            <i class="bi bi-calendar-month"></i> Laporan Bulanan
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-anggota" type="button">
            <i class="bi bi-people"></i> Laporan Per Anggota
        </button>
    </li>
</ul>

<div class="tab-content">
    <!-- TAB BULANAN -->
    <div class="tab-pane fade show active" id="tab-bulanan">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span>Rekap Bulanan <?= esc($tahun) ?></span>
                <?php if (!$readonly): ?>
                    <div class="d-flex gap-2">
                        <a href="<?= base_url('bendahara/laporan/bulanan/pdf?tahun=' . $tahun) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
                        <a href="<?= base_url('bendahara/laporan/bulanan/excel?tahun=' . $tahun) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-excel"></i> Excel</a>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <form method="get" class="row g-2 mb-3">
                    <div class="col-md-3">
                        <select name="tahun" class="form-select" onchange="this.form.submit()">
                            <?php for ($y = date('Y'); $y >= date('Y') - 4; $y--): ?>
                                <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Total Tagihan</th>
                                <th class="text-end">Terbayar</th>
                                <th class="text-end">Tunggakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rekap as $r): ?>
                                <tr>
                                    <td><strong><?= esc($r['bulan']) ?></strong></td>
                                    <td class="text-center"><?= $r['jumlah_tagihan'] ?></td>
                                    <td class="text-end"><?= rupiah($r['total_tagihan']) ?></td>
                                    <td class="text-end" style="color:#4CAF7D"><?= rupiah($r['total_terbayar']) ?></td>
                                    <td class="text-end" style="color:<?= $r['total_tunggakan'] > 0 ? '#E5766E' : 'inherit' ?>"><?= rupiah($r['total_tunggakan']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB ANGGOTA -->
    <div class="tab-pane fade" id="tab-anggota">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span>Rekap Per Anggota</span>
                <?php if (!$readonly): ?>
                    <div class="d-flex gap-2">
                        <a href="<?= base_url('bendahara/laporan/anggota/pdf?tgl_from=' . urlencode($tglFrom) . '&tgl_to=' . urlencode($tglTo)) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
                        <a href="<?= base_url('bendahara/laporan/anggota/excel?tgl_from=' . urlencode($tglFrom) . '&tgl_to=' . urlencode($tglTo)) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-excel"></i> Excel</a>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <form method="get" class="row g-2 mb-3">
                    <div class="col-md-3">
                        <input type="date" name="tgl_from" value="<?= esc($tglFrom) ?>" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="tgl_to" value="<?= esc($tglTo) ?>" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">Tampilkan</button>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Anggota</th>
                                <th class="text-center">Jml Tagihan</th>
                                <th class="text-end">Total Tagihan</th>
                                <th class="text-end">Terbayar</th>
                                <th class="text-end">Tunggakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dataAnggota as $d): ?>
                                <tr>
                                    <td><code><?= esc($d['kode']) ?></code></td>
                                    <td><strong><?= esc($d['nama']) ?></strong></td>
                                    <td class="text-center"><?= (int) $d['jumlah_tagihan'] ?></td>
                                    <td class="text-end"><?= rupiah($d['total_tagihan']) ?></td>
                                    <td class="text-end" style="color:#4CAF7D"><?= rupiah($d['total_terbayar']) ?></td>
                                    <td class="text-end" style="color:<?= (float) $d['total_tunggakan'] > 0 ? '#E5766E' : 'inherit' ?>"><?= rupiah($d['total_tunggakan']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>