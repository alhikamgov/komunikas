<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\KasBesarModel;
use App\Models\TagihanModel;

class Dashboard extends BaseController
{
    public function bendahara()
    {
        $tagihanModel  = new TagihanModel();
        $kasModel      = new KasBesarModel();
        $bulan         = date('Y-m');
        return view('dashboard/bendahara', [
            'nama'      => session()->get('bendahara_nama'),
            'stat'      => $tagihanModel->statistik(),
            'kasRing'   => $kasModel->ringkasan($bulan),
            'kasSaldo'  => $kasModel->saldoTotal(),
            'kasChart'  => $kasModel->chart6Bulan(),
            'kasRecent' => $kasModel->recent(5),
        ]);
    }

    public function ketua()
    {
        $tagihanModel  = new TagihanModel();
        $kasModel      = new KasBesarModel();
        return view('dashboard/ketua', [
            'nama'      => session()->get('ketua_nama'),
            'stat'      => $tagihanModel->statistik(),
            'kasRing'   => $kasModel->ringkasan(date('Y-m')),
            'kasSaldo'  => $kasModel->saldoTotal(),
            'kasChart'  => $kasModel->chart6Bulan(),
        ]);
    }

    public function anggota()
    {
        $idAnggota    = (int) session()->get('anggota_id');
        $tagihanModel = new TagihanModel();
        $kasModel     = new KasBesarModel();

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
            'kasRing'   => $kasModel->ringkasan(date('Y-m')),
            'kasSaldo'  => $kasModel->saldoTotal(),
            'kasRecent' => $kasModel->recent(5),
        ]);
    }
}