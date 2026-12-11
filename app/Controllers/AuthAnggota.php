<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\AnggotaModel;
use App\Models\LoginAttemptModel;

class AuthAnggota extends BaseController
{
    public function login()
    {
        if (session()->get('anggota_id')) return redirect()->to('/anggota/dashboard');
        return view('auth/anggota');
    }

    public function attempt()
    {
        $ip        = $this->request->getIPAddress();
        $idAnggota = trim((string) $this->request->getPost('id_anggota'));
        $pin       = (string) $this->request->getPost('pin'); // Ambil PIN

        $attemptModel = new LoginAttemptModel();
        if ($attemptModel->countFailed($ip, 'anggota') >= 5) {
            return redirect()->back()->with('error', 'Terlalu banyak percobaan. Coba lagi 15 menit lagi.')->withInput();
        }

        $anggotaModel = new AnggotaModel();
        $anggota = $anggotaModel->where('id_anggota', $idAnggota)
                                ->where('status', 'aktif')
                                ->first();

        // Verifikasi PIN
        if (!$anggota || empty($anggota['pin']) || !password_verify($pin, $anggota['pin'])) {
            $attemptModel->log($ip, $idAnggota, 'anggota', false);
            return redirect()->back()->with('error', 'ID Anggota atau PIN tidak sesuai.')->withInput();
        }

        $attemptModel->log($ip, $idAnggota, 'anggota', true);

        session()->set([
            'anggota_id'    => $anggota['id'],
            'anggota_kode'  => $anggota['id_anggota'],
            'anggota_nama'  => $anggota['nama'],
            'anggota_no_wa' => $anggota['no_wa'],
        ]);

        return redirect()->to('/anggota/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/anggota/login')->with('success', 'Anda telah logout.');
    }
}