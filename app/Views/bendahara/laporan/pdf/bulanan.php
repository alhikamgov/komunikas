<?php
$namaOrg = $pengaturan['nama_organisasi'] ?? 'KomuniKas';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Bulanan <?= $tahun ?></title>
    <style>
        * { font-family: 'DejaVu Sans', sans-serif; }
        body { font-size: 11px; color: #222; margin: 20px; }
        h2 { text-align: center; margin: 0 0 4px 0; color: #2D3E35; }
        .sub { text-align: center; font-size: 10px; color: #666; margin-bottom: 16px; }
        .org { font-size: 12px; text-align: center; color: #5B8A72; font-weight: bold; margin-bottom: 2px; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        th, td { border: 1px solid #c8d7ce; padding: 5px 6px; }
        th { background: #7FB77E; color: #fff; font-weight: bold; text-align: center; font-size: 10px; }
        td.text-right { text-align: right; }
        td.text-center { text-align: center; }
        tfoot td { background: #E1EEE8; font-weight: bold; }
        .footer { margin-top: 12px; font-size: 9px; color: #888; text-align: right; }
    </style>
</head>
<body>
    <div class="org"><?= esc($namaOrg) ?></div>
    <h2>Laporan Rekap Bulanan</h2>
    <div class="sub">Tahun <?= $tahun ?> · Dicetak <?= tanggal_indo(date('Y-m-d'), true) ?></div>

    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Jumlah</th>
                <th>Total Tagihan</th>
                <th>Terbayar</th>
                <th>Tunggakan</th>
                <th>Lunas</th>
                <th>Belum</th>
                <th>Sebagian</th>
                <th>Overdue</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = ['jml' => 0, 'tagihan' => 0, 'terbayar' => 0, 'tunggakan' => 0,
                      'lunas' => 0, 'unpaid' => 0, 'partial' => 0, 'overdue' => 0];
            foreach ($rekap as $r):
                $total['jml']       += $r['jumlah_tagihan'];
                $total['tagihan']   += $r['total_tagihan'];
                $total['terbayar']  += $r['total_terbayar'];
                $total['tunggakan'] += $r['total_tunggakan'];
                $total['lunas']     += $r['lunas'];
                $total['unpaid']    += $r['unpaid'];
                $total['partial']   += $r['partial'];
                $total['overdue']   += $r['overdue'];
            ?>
                <tr>
                    <td><?= esc($r['bulan']) ?></td>
                    <td class="text-center"><?= $r['jumlah_tagihan'] ?></td>
                    <td class="text-right"><?= rupiah($r['total_tagihan']) ?></td>
                    <td class="text-right"><?= rupiah($r['total_terbayar']) ?></td>
                    <td class="text-right"><?= rupiah($r['total_tunggakan']) ?></td>
                    <td class="text-center"><?= $r['lunas'] ?></td>
                    <td class="text-center"><?= $r['unpaid'] ?></td>
                    <td class="text-center"><?= $r['partial'] ?></td>
                    <td class="text-center"><?= $r['overdue'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td>TOTAL</td>
                <td class="text-center"><?= $total['jml'] ?></td>
                <td class="text-right"><?= rupiah($total['tagihan']) ?></td>
                <td class="text-right"><?= rupiah($total['terbayar']) ?></td>
                <td class="text-right"><?= rupiah($total['tunggakan']) ?></td>
                <td class="text-center"><?= $total['lunas'] ?></td>
                <td class="text-center"><?= $total['unpaid'] ?></td>
                <td class="text-center"><?= $total['partial'] ?></td>
                <td class="text-center"><?= $total['overdue'] ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">KomuniKas — Sistem Kas Organisasi</div>
</body>
</html>