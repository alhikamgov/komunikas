<?php
namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Models\AnggotaModel;

class Profil extends BaseController
{
    public function ubahPin()
    {
        return view('anggota/ubah_pin', ['title' => 'Ubah PIN']);
    }

    public function updatePin()
    {
        $idAnggota = (int) session()->get('anggota_id');
        $pinLama   = (string) $this->request->getPost('pin_lama');
        $pinBaru   = (string) $this->request->getPost('pin_baru');
        $konfirmasi= (string) $this->request->getPost('konfirmasi_pin');

        if (strlen($pinBaru) !== 6 || !is_numeric($pinBaru)) {
            return redirect()->back()->with('error', 'PIN baru harus 6 angka.');
        }
        if ($pinBaru !== $konfirmasi) {
            return redirect()->back()->with('error', 'Konfirmasi PIN baru tidak cocok.');
        }

        $anggotaModel = new AnggotaModel();
        $anggota = $anggotaModel->find($idAnggota);

        if (!password_verify($pinLama, $anggota['pin'])) {
            return redirect()->back()->with('error', 'PIN lama salah.');
        }

        $anggotaModel->update($idAnggota, [
            'pin' => password_hash($pinBaru, PASSWORD_BCRYPT)
        ]);

        return redirect()->to('/anggota/dashboard')->with('success', 'PIN berhasil diubah.');
    }
}