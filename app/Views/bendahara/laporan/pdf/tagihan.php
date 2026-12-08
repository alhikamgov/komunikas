<?php
$namaOrg = $pengaturan['nama_organisasi'] ?? 'KomuniKas';
$statusLabel = ['unpaid' => 'Belum Bayar', 'partial' => 'Sebagian', 'paid' => 'Lunas', 'overdue' => 'Overdue'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Per Tagihan</title>
    <style>
        * { font-family: 'DejaVu Sans', sans-serif; }
        body { font-size: 10px; color: #222; margin: 20px; }
        h2 { text-align: center; margin: 0 0 4px 0; color: #2D3E35; }
        .sub { text-align: center; font-size: 10px; color: #666; margin-bottom: 16px; }
        .org { font-size: 12px; text-align: center; color: #5B8A72; font-weight: bold; margin-bottom: 2px; }
        table { width: 100%; border-collapse: collapse; font-size: 9.5px; }
        th, td { border: 1px solid #c8d7ce; padding: 4px 5px; }
        th { background: #7FB77E; color: #fff; font-weight: bold; text-align: center; }
        td.text-right { text-align: right; }
        td.text-center { text-align: center; }
        tfoot td { background: #E1EEE8; font-weight: bold; }
        .footer { margin-top: 12px; font-size: 9px; color: #888; text-align: right; }
    </style>
</head>
<body>
    <div class="org"><?= esc($namaOrg) ?></div>
    <h2>Laporan Daftar Tagihan</h2>
    <div class="sub">
        Periode <?= tanggal_indo($tglFrom) ?> — <?= tanggal_indo($tglTo) ?>
        <?= $status !== '' ? ' · Status: ' . ($statusLabel[$status] ?? $status) : '' ?>
        · Dicetak <?= tanggal_indo(date('Y-m-d'), true) ?>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:7%;">Tanggal</th>
                <th style="width:12%;">Order ID</th>
                <th>Anggota</th>
                <th>Judul</th>
                <th style="width:8%;">Jatuh Tempo</th>
                <th>Nominal</th>
                <th>Terbayar</th>
                <th>Tunggakan</th>
                <th style="width:9%;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data)): ?>
                <tr><td colspan="9" class="text-center">Tidak ada tagihan pada rentang ini.</td></tr>
            <?php else: foreach ($data as $t):
                $tunggakan = (float) $t['nominal'] - (float) $t['nominal_terbayar'];
            ?>
                <tr>
                    <td class="text-center"><?= date('d/m/y', strtotime($t['created_at'])) ?></td>
                    <td><?= esc($t['order_id']) ?></td>
                    <td><?= esc($t['kode_anggota']) ?> - <?= esc($t['nama_anggota']) ?></td>
                    <td><?= esc($t['judul']) ?></td>
                    <td class="text-center"><?= date('d/m/y', strtotime($t['jatuh_tempo'])) ?></td>
                    <td class="text-right"><?= rupiah($t['nominal']) ?></td>
                    <td class="text-right"><?= rupiah($t['nominal_terbayar']) ?></td>
                    <td class="text-right"><?= rupiah($tunggakan) ?></td>
                    <td class="text-center"><?= $statusLabel[$t['status']] ?? $t['status'] ?></td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5">TOTAL</td>
                <td class="text-right"><?= rupiah($total['nominal']) ?></td>
                <td class="text-right"><?= rupiah($total['terbayar']) ?></td>
                <td class="text-right"><?= rupiah($total['tunggakan']) ?></td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">KomuniKas — Sistem Kas Organisasi</div>
</body>
</html>