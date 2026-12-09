<?php
if (!function_exists('rupiah')) {
    function rupiah($angka): string {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (!function_exists('status_badge')) {
    function status_badge(string $status): string {
        $map = [
            'unpaid'  => ['Belum Bayar', '#F2B134'],
            'partial' => ['Sebagian',    '#5B8A72'],
            'paid'    => ['Lunas',       '#4CAF7D'],
            'overdue' => ['Jatuh Tempo',     '#E5766E'],
        ];
        [$label, $color] = $map[$status] ?? ['?', '#999'];
        return "<span class=\"badge-status\" style=\"background:{$color}20;color:{$color};\">{$label}</span>";
    }
}

if (!function_exists('tanggal_indo')) {
    /**
     * Format tanggal ke Indonesia: "15 Januari 2025".
     */
    function tanggal_indo($tanggal, bool $withTime = false): string
    {
        if (!$tanggal) return '-';
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $ts = strtotime($tanggal);
        $out = date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
        if ($withTime) $out .= ' ' . date('H:i', $ts);
        return $out;
    }
}

if (!function_exists('bulan_indo')) {
    function bulan_indo(int $n): string
    {
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        return $bulan[$n] ?? '-';
    }
}