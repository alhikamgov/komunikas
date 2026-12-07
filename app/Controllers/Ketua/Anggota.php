<?php
namespace App\Controllers\Ketua;

use App\Controllers\BaseController;
use App\Models\AnggotaModel;
use App\Models\TagihanModel;

class Anggota extends BaseController
{
    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $status  = (string) $this->request->getGet('status');
        $model   = new AnggotaModel();

        return view('bendahara/anggota/index', [
            'title'    => 'Daftar Anggota',
            'keyword'  => $keyword,
            'status'   => $status,
            'anggota'  => $model->searchPaginate($keyword, $status, 15),
            'pager'    => $model->pager,
            'readonly' => true,
        ]);
    }

    public function detail(int $id)
    {
        $anggota = (new AnggotaModel())->find($id);
        if (!$anggota) return redirect()->to('/ketua/anggota')->with('error', 'Anggota tidak ditemukan.');

        $tagihan = (new TagihanModel())->getByAnggota($id);
        $totalTagihan = 0; $totalBayar = 0;
        foreach ($tagihan as $t) { $totalTagihan += $t['nominal']; $totalBayar += $t['nominal_terbayar']; }

        return view('bendahara/anggota/detail', [
            'title'         => 'Detail Anggota',
            'anggota'       => $anggota,
            'tagihan'       => $tagihan,
            'total_tagihan' => $totalTagihan,
            'total_bayar'   => $totalBayar,
            'readonly'      => true,
        ]);
    }
}