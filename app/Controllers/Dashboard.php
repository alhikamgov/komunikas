<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\TagihanModel;

class Dashboard extends BaseController
{
    public function bendahara()
    {
        $tagihanModel = new TagihanModel();
        return view('dashboard/bendahara', [
            'nama'  => session()->get('bendahara_nama'),
            'stat'  => $tagihanModel->statistik(),
            'chart' => [
                'pemasukan' => $tagihanModel->pemasukanBulanan(6),
                'status'    => $tagihanModel->distribusiStatus(),
            ],
        ]);
    }

    public function ketua()
    {
        $tagihanModel = new TagihanModel();
        return view('dashboard/ketua', [
            'nama'  => session()->get('ketua_nama'),
            'stat'  => $tagihanModel->statistik(),
            'chart' => [
                'pemasukan' => $tagihanModel->pemasukanBulanan(6),
                'status'    => $tagihanModel->distribusiStatus(),
            ],
        ]);
    }

    public function anggota()
    {
        $idAnggota    = (int) session()->get('anggota_id');
        $tagihanModel = new TagihanModel();

        $all   = $tagihanModel->getByAnggota($idAnggota);
        $belum = $tagihanModel->getBelumLunasByAnggota($idAnggota);

        $totalTunggakan = 0;
        foreach ($belum as $b) {
            $totalTunggakan += ((float) $b['nominal'] - (float) $b['nominal_terbayar']);
        }

        return view('dashboard/anggota', [
            'nama'         => session()->get('anggota_nama'),
            'tagihanBelum' => $belum,
            'stat' => [
                'total_tagihan'   => count($all),
                'lunas'           => count(array_filter($all, fn($x) => $x['status'] === 'paid')),
                'total_tunggakan' => $totalTunggakan,
            ],
        ]);
    }
}