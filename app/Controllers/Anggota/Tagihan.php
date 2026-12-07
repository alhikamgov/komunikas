<?php
namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Models\TagihanModel;
use App\Models\PembayaranModel;

class Tagihan extends BaseController
{
    public function index()
    {
        $idAnggota = (int) session()->get('anggota_id');
        $model     = new TagihanModel();

        $semua = $model->getByAnggota($idAnggota);
        $belum = array_filter($semua, fn($t) => in_array($t['status'], ['unpaid','partial','overdue']));
        $lunas = array_filter($semua, fn($t) => $t['status'] === 'paid');

        return view('anggota/tagihan/index', [
            'title' => 'Tagihan Saya',
            'semua' => $semua,
            'belum' => $belum,
            'lunas' => $lunas,
        ]);
    }

    public function detail(int $id)
    {
        $idAnggota = (int) session()->get('anggota_id');
        $tagihan = (new TagihanModel())->find($id);

        if (!$tagihan || (int) $tagihan['id_anggota'] !== $idAnggota) {
            return redirect()->to('/anggota/tagihan')->with('error', 'Tagihan tidak ditemukan.');
        }

        return view('anggota/tagihan/detail', [
            'title'      => 'Detail Tagihan',
            'tagihan'    => $tagihan,
            'pembayaran' => (new PembayaranModel())->getByTagihan($id),
        ]);
    }
}