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
            'overdue' => ['Overdue',     '#E5766E'],
        ];
        [$label, $color] = $map[$status] ?? ['?', '#999'];
        return "<span class=\"badge-status\" style=\"background:{$color}20;color:{$color};\">{$label}</span>";
    }
}