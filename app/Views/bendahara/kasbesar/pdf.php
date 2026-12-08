<?php
$namaOrg = $pengaturan['nama_organisasi'] ?? 'KomuniKas';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Buku Kas Besar</title>
    <style>
        * { font-family: 'DejaVu Sans', sans-serif; }
        body { font-size: 10.5px; color: #222; margin: 20px; }
        h2 { text-align: center; margin: 0 0 4px 0; color: #2D3E35; }
        .sub { text-align: center; font-size: 10px; color: #666; margin-bottom: 16px; }
        .org { font-size: 12px; text-align: center; color: #5B8A72; font-weight: bold; margin-bottom: 2px; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        th, td { border: 1px solid #c8d7ce; padding: 5px 6px; }
        th { background: #7FB77E; color: #fff; font-weight: bold; text-align: center; }
        td.text-right { text-align: right; }
        td.text-center { text-align: center; }
        tfoot td { background: #E1EEE8; font-weight: bold; }
        .footer { margin-top: 12px; font-size: 9px; color: #888; text-align: right; }
        .masuk { color: #2a6f49; }
        .keluar { color: #a33b36; }
    </style>
</head>
<body>
    <div class="org"><?= esc($namaOrg) ?></div>
    <h2>Buku Kas Besar</h2>
    <div class="sub">
        Periode <?= tanggal_indo($tglFrom) ?> — <?= tanggal_indo($tglTo) ?>
        <?= $tipe ? ' · Tipe: ' . ucfirst($tipe) : '' ?>
        · Dicetak <?= tanggal_indo(date('Y-m-d'), true) ?>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:8%;">Tanggal</th>
                <th style="width:8%;">Tipe</th>
                <th style="width:14%;">Kategori</th>
                <th>Keterangan</th>
                <th style="width:14%;">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data)): ?>
                <tr><td colspan="5" class="text-center">Belum ada transaksi.</td></tr>
            <?php else: foreach ($data as $d): ?>
                <tr>
                    <td class="text-center"><?= date('d/m/Y', strtotime($d['tanggal'])) ?></td>
                    <td class="text-center"><?= ucfirst($d['tipe']) ?></td>
                    <td><?= esc($d['kategori']) ?></td>
                    <td><?= esc($d['keterangan'] ?: '-') ?></td>
                    <td class="text-right <?= $d['tipe'] === 'masuk' ? 'masuk' : 'keluar' ?>">
                        <?= ($d['tipe'] === 'masuk' ? '+' : '-') . ' ' . rupiah($d['nominal']) ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">TOTAL MASUK</td>
                <td class="text-right"><?= rupiah($total['masuk']) ?></td>
            </tr>
            <tr>
                <td colspan="4">TOTAL KELUAR</td>
                <td class="text-right"><?= rupiah($total['keluar']) ?></td>
            </tr>
            <tr>
                <td colspan="4">SALDO PERIODE</td>
                <td class="text-right"><?= rupiah($total['masuk'] - $total['keluar']) ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer"><?= esc($namaOrg) ?> — Sistem Kas Organisasi</div>
</body>
</html>