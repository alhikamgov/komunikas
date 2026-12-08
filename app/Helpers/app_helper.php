<?php
if (!function_exists('app_setting')) {
    /**
     * Ambil nilai pengaturan. Cache per-request.
     */
    function app_setting(string $key, ?string $default = null): string
    {
        static $cache = null;
        if ($cache === null) {
            $cache = (new \App\Models\PengaturanModel())->getAll();
        }
        $val = $cache[$key] ?? null;
        return ($val === null || $val === '') ? ($default ?? '') : $val;
    }
}

if (!function_exists('app_logo_url')) {
    /**
     * URL logo organisasi, atau null kalau belum diupload.
     */
    function app_logo_url(): ?string
    {
        $logo = app_setting('logo');
        if ($logo !== '' && file_exists(FCPATH . $logo)) {
            return base_url($logo);
        }
        return null;
    }
}

if (!function_exists('app_tema')) {
    /**
     * Ambil nilai tema dengan default aman.
     */
    function app_tema(string $key, string $default): string
    {
        return app_setting('tema_' . $key, $default);
    }
}

if (!function_exists('greeting')) {
    /**
     * Sapaan sesuai waktu server (WIB setelah timezone diset).
     */
    function greeting(): string
    {
        $hour = (int) date('H');
        if ($hour >= 4 && $hour < 11)  return 'Selamat pagi';
        if ($hour >= 11 && $hour < 15) return 'Selamat siang';
        if ($hour >= 15 && $hour < 18) return 'Selamat sore';
        return 'Selamat malam';
    }
}

if (!function_exists('selisih_hari')) {
    /**
     * Selisih hari dari hari ini ke tanggal target.
     * Positif = masa depan, negatif = sudah lewat, 0 = hari ini.
     */
    function selisih_hari(string $tanggal): int
    {
        $today  = new \DateTime(date('Y-m-d'));
        $target = new \DateTime(date('Y-m-d', strtotime($tanggal)));
        return (int) $today->diff($target)->format('%r%a');
    }
}

if (!function_exists('waktu_relatif')) {
    /**
     * Format waktu relatif: "baru saja", "5 menit lalu", "2 jam lalu", dst.
     */
    function waktu_relatif(?string $datetime): string
    {
        if (!$datetime) return '-';
        $diff = time() - strtotime($datetime);

        if ($diff < 0)      return date('d M Y H:i', strtotime($datetime));
        if ($diff < 60)     return 'baru saja';
        if ($diff < 3600)   return floor($diff / 60) . ' menit lalu';
        if ($diff < 86400)  return floor($diff / 3600) . ' jam lalu';
        if ($diff < 604800) return floor($diff / 86400) . ' hari lalu';

        return date('d M Y H:i', strtotime($datetime));
    }
}