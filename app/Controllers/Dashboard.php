<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\TagihanModel;

class Dashboard extends BaseController
{
    public function bendahara()
    {
        return view('dashboard/bendahara', [
            'nama' => app_setting('nama_bendahara', session()->get('bendahara_nama')),
            'stat' => (new TagihanModel())->statistik(),
        ]);
    }

    public function ketua()
    {
        return view('dashboard/ketua', [
            'nama' => app_setting('nama_ketua', session()->get('ketua_nama')),
            'stat' => (new TagihanModel())->statistik(),
        ]);
    }

    public function anggota()
    {
        $idAnggota    = (int) session()->get('anggota_id');
        $tagihanModel = new TagihanModel();

        $all   = $tagihanModel->getByAnggota($idAnggota);
        $belum = $tagihanModel->getBelumLunasByAnggota($idAnggota);

        $totalTunggakan = 0;
        $totalDibayar   = 0;
        foreach ($belum as $b) $totalTunggakan += ((float) $b['nominal'] - (float) $b['nominal_terbayar']);
        foreach ($all   as $a) $totalDibayar   += (float) $a['nominal_terbayar'];

        $tagihanList = $tagihanModel->where('id_anggota', $idAnggota)
                                    ->orderBy('jatuh_tempo', 'DESC')
                                    ->orderBy('id', 'DESC')
                                    ->paginate(10);

        return view('dashboard/anggota', [
            'nama'         => session()->get('anggota_nama'),
            'stat' => [
                'total_tagihan'   => count($all),
                'lunas'           => count(array_filter($all, fn($x) => $x['status'] === 'paid')),
                'total_tunggakan' => $totalTunggakan,
                'total_dibayar'   => $totalDibayar,
            ],
            'tagihanList'  => $tagihanList,
            'pager'        => $tagihanModel->pager,
        ]);
    }
}