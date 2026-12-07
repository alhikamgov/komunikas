<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\LoginAttemptModel;
use App\Models\ActivityLogModel;

class AuthBendahara extends BaseController
{
    public function login()
    {
        if (session()->get('bendahara_id')) return redirect()->to('/bendahara/dashboard');
        return view('auth/bendahara');
    }

    public function attempt()
    {
        $ip    = $this->request->getIPAddress();
        $email = trim((string) $this->request->getPost('email'));
        $pass  = (string) $this->request->getPost('password');

        $attemptModel = new LoginAttemptModel();
        if ($attemptModel->countFailed($ip, 'bendahara') >= 5) {
            return redirect()->back()->with('error', 'Terlalu banyak percobaan. Coba lagi 15 menit lagi.');
        }

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)
                          ->where('role', 'bendahara')
                          ->where('aktif', 1)
                          ->first();

        if (!$user || !password_verify($pass, $user['password'])) {
            $attemptModel->log($ip, $email, 'bendahara', false);
            return redirect()->back()->with('error', 'Email atau password salah.')->withInput();
        }

        $attemptModel->log($ip, $email, 'bendahara', true);

        session()->set([
            'bendahara_id'    => $user['id'],
            'bendahara_nama'  => $user['nama'],
            'bendahara_email' => $user['email'],
        ]);

        (new ActivityLogModel())->catat(
            'bendahara', $user['id'], $user['nama'],
            'login', 'Login bendahara', $ip
        );

        return redirect()->to('/bendahara/dashboard');
    }

    public function logout()
    {
        $id   = session()->get('bendahara_id');
        $nama = session()->get('bendahara_nama');
        if ($id) {
            (new ActivityLogModel())->catat(
                'bendahara', $id, $nama,
                'logout', 'Logout bendahara', $this->request->getIPAddress()
            );
        }
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }
}