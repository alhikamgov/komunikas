<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\PengaturanModel;

class Manifest extends Controller
{
    public function index()
    {
        $setting = new PengaturanModel();
        
        // Ambil data dinamis dari database
        $appName          = $setting->getVal('nama_organisasi', 'KomuniKas');
        $deskripsi        = $setting->getVal('deskripsi', 'Sistem Kas Organisasi Modern');
        $themePrimaryDark = app_tema('primary_dark', '#5B8A72');
        
        // Ambil URL Logo. Jika belum upload, gunakan ikon default
        $logoUrl = app_logo_url();
        $icon192 = $logoUrl ? $logoUrl : base_url('assets/img/icon-192.png');
        $icon512 = $logoUrl ? $logoUrl : base_url('assets/img/icon-512.png');

        $manifest = [
            'name'             => $appName . ' - Sistem Kas Organisasi',
            'short_name'       => $appName,
            'description'      => $deskripsi,
            'start_url'        => base_url('/'),
            'display'          => 'standalone',
            'background_color' => '#f0f7f4',
            'theme_color'      => $themePrimaryDark,
            'orientation'      => 'portrait',
            'icons' => [
                [
                    'src'   => $icon192,
                    'sizes' => '192x192',
                    'type'  => 'image/png'
                ],
                [
                    'src'   => $icon512,
                    'sizes' => '512x512',
                    'type'  => 'image/png'
                ]
            ],
            'screenshots' => [
                [
                    'src'         => base_url('assets/img/screenshot-desktop.png'),
                    'sizes'       => '1280x720',
                    'type'        => 'image/png',
                    'form_factor' => 'wide',
                    'label'       => 'Dashboard Pengurus'
                ],
                [
                    'src'   => base_url('assets/img/screenshot-mobile.png'),
                    'sizes' => '360x640',
                    'type'  => 'image/png',
                    'label' => 'Dashboard Anggota'
                ]
            ]
        ];

        // Kembalikan response sebagai JSON
        return $this->response
                    ->setHeader('Content-Type', 'application/manifest+json')
                    ->setJSON($manifest);
    }
}