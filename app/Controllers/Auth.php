<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\LoginAttemptModel;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('bendahara_id')) return redirect()->to('/bendahara/dashboard');
        if (session()->get('ketua_id'))     return redirect()->to('/ketua/dashboard');

        return view('auth/login', ['title' => 'Login Pengurus']);
    }

    public function attempt()
    {
        $ip    = $this->request->getIPAddress();
        $email = trim((string) $this->request->getPost('email'));
        $pass  = (string) $this->request->getPost('password');

        $attemptModel = new LoginAttemptModel();
        // Gunakan bucket 'bendahara' untuk rate-limit semua admin (bendahara+ketua)
        if ($attemptModel->countFailed($ip, 'bendahara') >= 5) {
            return redirect()->back()
                ->with('error', 'Terlalu banyak percobaan. Coba lagi 15 menit lagi.');
        }

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)
                          ->whereIn('role', ['bendahara', 'ketua'])
                          ->where('aktif', 1)
                          ->first();

        if (!$user || !password_verify($pass, $user['password'])) {
            $attemptModel->log($ip, $email, 'bendahara', false);
            return redirect()->back()
                ->with('error', 'Email atau password salah.')->withInput();
        }

        $attemptModel->log($ip, $email, $user['role'], true);

        if ($user['role'] === 'bendahara') {
            session()->set([
                'bendahara_id'    => $user['id'],
                'bendahara_nama'  => $user['nama'],
                'bendahara_email' => $user['email'],
            ]);
            (new ActivityLogModel())->catat(
                'bendahara', (int) $user['id'], $user['nama'],
                'login', 'Login bendahara', $ip
            );
            return redirect()->to('/bendahara/dashboard');
        }

        // role === 'ketua'
        session()->set([
            'ketua_id'    => $user['id'],
            'ketua_nama'  => $user['nama'],
            'ketua_email' => $user['email'],
        ]);
        (new ActivityLogModel())->catat(
            'ketua', (int) $user['id'], $user['nama'],
            'login', 'Login ketua (pengawas)', $ip
        );
        return redirect()->to('/ketua/dashboard');
    }

    public function logout()
    {
        $log = new ActivityLogModel();
        $ip  = $this->request->getIPAddress();

        $bendaharaId = session()->get('bendahara_id');
        $ketuaId     = session()->get('ketua_id');

        if ($bendaharaId) {
            $log->catat('bendahara', (int) $bendaharaId, session()->get('bendahara_nama'),
                'logout', 'Logout bendahara', $ip);
        } elseif ($ketuaId) {
            $log->catat('ketua', (int) $ketuaId, session()->get('ketua_nama'),
                'logout', 'Logout ketua', $ip);
        }

        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }
}