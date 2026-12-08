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