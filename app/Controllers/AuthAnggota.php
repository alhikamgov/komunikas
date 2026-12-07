<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\AnggotaModel;
use App\Models\LoginAttemptModel;
use App\Models\ActivityLogModel;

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
        $tglLahir  = (string) $this->request->getPost('tanggal_lahir');

        $attemptModel = new LoginAttemptModel();
        if ($attemptModel->countFailed($ip, 'anggota') >= 5) {
            return redirect()->back()->with('error', 'Terlalu banyak percobaan. Coba lagi 15 menit lagi.')->withInput();
        }

        $anggotaModel = new AnggotaModel();
        $anggota = $anggotaModel->where('id_anggota', $idAnggota)
                                ->where('tanggal_lahir', $tglLahir)
                                ->where('status', 'aktif')
                                ->first();

        if (!$anggota) {
            $attemptModel->log($ip, $idAnggota, 'anggota', false);
            return redirect()->back()->with('error', 'ID atau tanggal lahir tidak sesuai.')->withInput();
        }

        $attemptModel->log($ip, $idAnggota, 'anggota', true);

        session()->set([
            'anggota_id'    => $anggota['id'],
            'anggota_kode'  => $anggota['id_anggota'],
            'anggota_nama'  => $anggota['nama'],
            'anggota_no_wa' => $anggota['no_wa'],
        ]);

        (new ActivityLogModel())->catat(
            'anggota', $anggota['id'], $anggota['nama'],
            'login', 'Login anggota', $ip
        );

        return redirect()->to('/anggota/dashboard');
    }

    public function logout()
    {
        $id   = session()->get('anggota_id');
        $nama = session()->get('anggota_nama');
        if ($id) {
            (new ActivityLogModel())->catat(
                'anggota', $id, $nama,
                'logout', 'Logout anggota', $this->request->getIPAddress()
            );
        }
        session()->destroy();
        return redirect()->to('/anggota/login')->with('success', 'Anda telah logout.');
    }
}