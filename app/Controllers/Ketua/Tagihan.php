<?php
namespace App\Controllers\Ketua;

use App\Controllers\BaseController;
use App\Models\TagihanModel;
use App\Models\PembayaranModel;

class Tagihan extends BaseController
{
    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $status  = (string) $this->request->getGet('status');
        $periode = trim((string) $this->request->getGet('periode'));
        $model   = new TagihanModel();

        return view('bendahara/tagihan/index', [
            'title'    => 'Daftar Tagihan',
            'keyword'  => $keyword,
            'status'   => $status,
            'periode'  => $periode,
            'tagihan'  => $model->searchPaginate($keyword, $status, $periode, 15),
            'pager'    => $model->pager,
            'readonly' => true,
        ]);
    }

    public function detail(int $id)
    {
        $tagihan = (new TagihanModel())->getWithAnggota($id);
        if (!$tagihan) return redirect()->to('/ketua/tagihan')->with('error', 'Tagihan tidak ditemukan.');

        return view('bendahara/tagihan/detail', [
            'title'      => 'Detail Tagihan',
            'tagihan'    => $tagihan,
            'pembayaran' => (new PembayaranModel())->getByTagihan($id),
            'readonly'   => true,
        ]);
    }
}