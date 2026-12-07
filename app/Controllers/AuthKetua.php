<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\LoginAttemptModel;
use App\Models\ActivityLogModel;

class AuthKetua extends BaseController
{
    public function login()
    {
        if (session()->get('ketua_id')) return redirect()->to('/ketua/dashboard');
        return view('auth/ketua');
    }

    public function attempt()
    {
        $ip    = $this->request->getIPAddress();
        $email = trim((string) $this->request->getPost('email'));
        $pass  = (string) $this->request->getPost('password');

        $attemptModel = new LoginAttemptModel();
        if ($attemptModel->countFailed($ip, 'ketua') >= 5) {
            return redirect()->back()->with('error', 'Terlalu banyak percobaan. Coba lagi 15 menit lagi.');
        }

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)
                          ->where('role', 'ketua')
                          ->where('aktif', 1)
                          ->first();

        if (!$user || !password_verify($pass, $user['password'])) {
            $attemptModel->log($ip, $email, 'ketua', false);
            return redirect()->back()->with('error', 'Email atau password salah.')->withInput();
        }

        $attemptModel->log($ip, $email, 'ketua', true);

        session()->set([
            'ketua_id'    => $user['id'],
            'ketua_nama'  => $user['nama'],
            'ketua_email' => $user['email'],
        ]);

        (new ActivityLogModel())->catat(
            'ketua', $user['id'], $user['nama'],
            'login', 'Login ketua (pengawas)', $ip
        );

        return redirect()->to('/ketua/dashboard');
    }

    public function logout()
    {
        $id   = session()->get('ketua_id');
        $nama = session()->get('ketua_nama');
        if ($id) {
            (new ActivityLogModel())->catat(
                'ketua', $id, $nama,
                'logout', 'Logout ketua', $this->request->getIPAddress()
            );
        }
        session()->destroy();
        return redirect()->to('/ketua/login')->with('success', 'Anda telah logout.');
    }
}