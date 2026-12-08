<?php
$namaOrg = $pengaturan['nama_organisasi'] ?? 'KomuniKas';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Per Anggota</title>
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
    <h2>Laporan Rekap Per Anggota</h2>
    <div class="sub">
        Periode <?= tanggal_indo($tglFrom) ?> — <?= tanggal_indo($tglTo) ?>
        · Dicetak <?= tanggal_indo(date('Y-m-d'), true) ?>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:14%;">ID</th>
                <th>Nama Anggota</th>
                <th style="width:10%;">Jumlah</th>
                <th>Total Tagihan</th>
                <th>Terbayar</th>
                <th>Tunggakan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = ['jml' => 0, 'tagihan' => 0, 'terbayar' => 0, 'tunggakan' => 0];
            if (empty($data)): ?>
                <tr><td colspan="6" class="text-center">Tidak ada data.</td></tr>
            <?php else: foreach ($data as $d):
                $total['jml']       += (int) $d['jumlah_tagihan'];
                $total['tagihan']   += (float) $d['total_tagihan'];
                $total['terbayar']  += (float) $d['total_terbayar'];
                $total['tunggakan'] += (float) $d['total_tunggakan'];
            ?>
                <tr>
                    <td><?= esc($d['kode']) ?></td>
                    <td><?= esc($d['nama']) ?></td>
                    <td class="text-center"><?= (int) $d['jumlah_tagihan'] ?></td>
                    <td class="text-right"><?= rupiah($d['total_tagihan']) ?></td>
                    <td class="text-right"><?= rupiah($d['total_terbayar']) ?></td>
                    <td class="text-right"><?= rupiah($d['total_tunggakan']) ?></td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">TOTAL</td>
                <td class="text-center"><?= $total['jml'] ?></td>
                <td class="text-right"><?= rupiah($total['tagihan']) ?></td>
                <td class="text-right"><?= rupiah($total['terbayar']) ?></td>
                <td class="text-right"><?= rupiah($total['tunggakan']) ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">KomuniKas — Sistem Kas Organisasi</div>
</body>
</html>