<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-calendar-month"></i> Laporan Bulanan <?= esc($tahun) ?></span>
        <?php if (!$readonly): ?>
            <div class="d-flex gap-2">
                <a href="<?= base_url('bendahara/laporan/bulanan/pdf?tahun=' . $tahun) ?>"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-file-earmark-pdf"></i> PDF
                </a>
                <a href="<?= base_url('bendahara/laporan/bulanan/excel?tahun=' . $tahun) ?>"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-file-earmark-excel"></i> Excel
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="card-body">
        <form method="get" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="tahun" class="form-select">
                    <?php
                    $now = (int) date('Y');
                    for ($y = $now + 1; $y >= $now - 4; $y--):
                    ?>
                        <option value="<?= $y ?>" <?= (int) $tahun === $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100"><i class="bi bi-search"></i> Tampilkan</button>
            </div>
            <div class="col-md-2">
                <a href="<?= base_url(($readonly ? 'ketua' : 'bendahara') . '/laporan') ?>"
                   class="btn btn-outline-secondary w-100">Kembali</a>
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
                        <th class="text-center">Lunas</th>
                        <th class="text-center">Belum</th>
                        <th class="text-center">Sebagian</th>
                        <th class="text-center">Overdue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = ['jml' => 0, 'tagihan' => 0, 'terbayar' => 0, 'tunggakan' => 0,
                              'lunas' => 0, 'unpaid' => 0, 'partial' => 0, 'overdue' => 0];
                    foreach ($rekap as $r):
                        $total['jml']        += $r['jumlah_tagihan'];
                        $total['tagihan']    += $r['total_tagihan'];
                        $total['terbayar']   += $r['total_terbayar'];
                        $total['tunggakan']  += $r['total_tunggakan'];
                        $total['lunas']      += $r['lunas'];
                        $total['unpaid']     += $r['unpaid'];
                        $total['partial']    += $r['partial'];
                        $total['overdue']    += $r['overdue'];
                    ?>
                        <tr>
                            <td><strong><?= esc($r['bulan']) ?></strong></td>
                            <td class="text-center"><?= $r['jumlah_tagihan'] ?></td>
                            <td class="text-end"><?= rupiah($r['total_tagihan']) ?></td>
                            <td class="text-end" style="color:#4CAF7D"><?= rupiah($r['total_terbayar']) ?></td>
                            <td class="text-end" style="color:<?= $r['total_tunggakan'] > 0 ? '#E5766E' : 'inherit' ?>">
                                <?= rupiah($r['total_tunggakan']) ?>
                            </td>
                            <td class="text-center"><?= $r['lunas'] ?></td>
                            <td class="text-center"><?= $r['unpaid'] ?></td>
                            <td class="text-center"><?= $r['partial'] ?></td>
                            <td class="text-center"><?= $r['overdue'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot style="background:#f0f7f4;font-weight:600;">
                    <tr>
                        <td>TOTAL</td>
                        <td class="text-center"><?= $total['jml'] ?></td>
                        <td class="text-end"><?= rupiah($total['tagihan']) ?></td>
                        <td class="text-end" style="color:#4CAF7D"><?= rupiah($total['terbayar']) ?></td>
                        <td class="text-end" style="color:#E5766E"><?= rupiah($total['tunggakan']) ?></td>
                        <td class="text-center"><?= $total['lunas'] ?></td>
                        <td class="text-center"><?= $total['unpaid'] ?></td>
                        <td class="text-center"><?= $total['partial'] ?></td>
                        <td class="text-center"><?= $total['overdue'] ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>