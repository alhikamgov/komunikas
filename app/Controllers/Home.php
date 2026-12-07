<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\AnggotaModel;
use App\Models\LoginAttemptModel;
use App\Models\PengaturanModel;
use App\Models\TagihanModel;

class Home extends BaseController
{
    public function index()
    {
        return view('home/index', [
            'title'      => 'Beranda',
            'pengaturan' => (new PengaturanModel())->getAll(),
        ]);
    }

    public function cekTagihan()
    {
        $ip        = $this->request->getIPAddress();
        $idAnggota = trim((string) $this->request->getPost('id_anggota'));
        $tglLahir  = (string) $this->request->getPost('tanggal_lahir');

        $attemptModel = new LoginAttemptModel();
        if ($attemptModel->countFailed($ip, 'anggota') >= 5) {
            return redirect()->to('/')->with('error',
                'Terlalu banyak percobaan. Coba lagi 15 menit lagi.');
        }

        if (!preg_match('/^\d{8,16}$/', $idAnggota)) {
            $attemptModel->log($ip, $idAnggota, 'anggota', false);
            return redirect()->to('/')->with('error', 'ID Anggota harus 8-16 digit angka.');
        }

        $anggota = (new AnggotaModel())
            ->where('id_anggota', $idAnggota)
            ->where('tanggal_lahir', $tglLahir)
            ->where('status', 'aktif')
            ->first();

        if (!$anggota) {
            $attemptModel->log($ip, $idAnggota, 'anggota', false);
            return redirect()->to('/')->with('error', 'ID atau tanggal lahir tidak sesuai.');
        }

        $attemptModel->log($ip, $idAnggota, 'anggota', true);

        $tagihan = (new TagihanModel())->getByAnggota((int) $anggota['id']);
        $belum   = array_filter($tagihan, fn($t) => in_array($t['status'], ['unpaid','partial','overdue'], true));
        $lunas   = array_filter($tagihan, fn($t) => $t['status'] === 'paid');

        $totalTunggakan = 0;
        foreach ($belum as $b) {
            $totalTunggakan += ((float) $b['nominal'] - (float) $b['nominal_terbayar']);
        }

        session()->set('cek_public_result', [
            'anggota'         => $anggota,
            'belum'           => $belum,
            'lunas'           => $lunas,
            'total_tunggakan' => $totalTunggakan,
            'timestamp'       => time(),
        ]);

        return redirect()->to('/cek-tagihan');
    }

    public function hasilCek()
    {
        $result = session()->get('cek_public_result');
        if (!$result) {
            return redirect()->to('/')->with('error', 'Silakan isi form cek tagihan.');
        }
        if (time() - (int) $result['timestamp'] > 900) {
            session()->remove('cek_public_result');
            return redirect()->to('/')->with('error', 'Sesi cek habis. Silakan cek ulang.');
        }

        return view('home/hasil-cek', [
            'title'      => 'Hasil Cek Tagihan',
            'result'     => $result,
            'pengaturan' => (new PengaturanModel())->getAll(),
        ]);
    }

    public function resetCek()
    {
        session()->remove('cek_public_result');
        return redirect()->to('/');
    }
}