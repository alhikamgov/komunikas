<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AnggotaModel;
use App\Models\LoginAttemptModel;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('bendahara_id')) return redirect()->to('/bendahara/dashboard');
        if (session()->get('anggota_id')) return redirect()->to('/anggota/dashboard');
        return view('auth/login', ['title' => 'Login']);
    }

        public function attempt()
    {
        $ip = $this->request->getIPAddress();
        $idAnggota = trim((string) $this->request->getPost('id_anggota'));
        $pin = (string) $this->request->getPost('pin');

        $attemptModel = new LoginAttemptModel();
        if ($attemptModel->countFailed($ip, 'anggota') >= 5) {
            return redirect()->back()->with('error', 'Terlalu banyak percobaan. Coba lagi 15 menit lagi.')->withInput();
        }

        $anggotaModel = new AnggotaModel();
        $anggota = $anggotaModel->where('id_anggota', $idAnggota)->where('status', 'aktif')->first();

        if ($anggota && !empty($anggota['pin']) && password_verify($pin, $anggota['pin'])) {
            $attemptModel->log($ip, $idAnggota, 'anggota', true);
            
            // Cek apakah Anggota ini adalah seorang Bendahara
            $userModel = new UserModel();
            $user = $userModel->where('anggota_id', $anggota['id'])->where('role', 'bendahara')->first();

            if ($user) {
                session()->set([
                    'bendahara_id'    => $user['id'],
                    'bendahara_nama'  => $anggota['nama'], // Ambil dari tabel anggota
                    'anggota_id'      => $anggota['id'],
                    'anggota_nama'    => $anggota['nama'],
                    'anggota_kode'    => $anggota['id_anggota'],
                ]);
                return redirect()->to('/bendahara/dashboard');
            } else {
                session()->set([
                    'anggota_id'    => $anggota['id'],
                    'anggota_kode'  => $anggota['id_anggota'],
                    'anggota_nama'  => $anggota['nama'],
                ]);
                return redirect()->to('/anggota/dashboard');
            }
        }

        $attemptModel->log($ip, $idAnggota, 'anggota', false);
        return redirect()->back()->with('error', 'ID Anggota atau PIN tidak valid.')->withInput();
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }
}