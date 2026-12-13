<?php
namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Models\PembayaranModel;
use App\Models\TagihanModel;

class Tagihan extends BaseController
{
    public function index()
    {
        $idAnggota = (int) session()->get('anggota_id');
        $model     = new TagihanModel();

        $semua = $model->where('id_anggota', $idAnggota)
                       ->orderBy('jatuh_tempo', 'DESC')
                       ->findAll();

        return view('anggota/tagihan/index', [
            'title' => 'Tagihan Saya',
            'semua' => $semua,
        ]);
    }

    public function detail(int $id)
    {
        $idAnggota = (int) session()->get('anggota_id');
        $tagihan   = (new TagihanModel())->find($id);

        if (!$tagihan || (int) $tagihan['id_anggota'] !== $idAnggota) {
            return redirect()->to('/anggota/dashboard')->with('error', 'Tagihan tidak ditemukan.');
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