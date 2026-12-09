<?php
namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Models\PembayaranModel;
use App\Models\TagihanModel;

class Tagihan extends BaseController
{
    public function index()
    {
        return redirect()->to('/anggota/dashboard');
    }

    public function detail(int $id)
    {
        $idAnggota = (int) session()->get('anggota_id');
        $tagihan   = (new TagihanModel())->find($id);

        if (!$tagihan || (int) $tagihan['id_anggota'] !== $idAnggota) {
            return redirect()->to('/anggota/tagihan')->with('error', 'Tagihan tidak ditemukan.');
        }

        $pembayaranModel = new PembayaranModel();

        return view('anggota/tagihan/detail', [
            'title'      => 'Detail Tagihan',
            'tagihan'    => $tagihan,
            'pembayaran' => $pembayaranModel->getByTagihan($id),
            'pending'    => $pembayaranModel->hasPending($id),
        ]);
    }
}