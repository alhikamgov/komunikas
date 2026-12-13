<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\TagihanModel;

class Dashboard extends BaseController
{
    public function bendahara()
    {
        $tagihanModel = new TagihanModel();
        $idAnggota = (int) session()->get('anggota_id'); 
        
        // Ambil tagihan milik Bendahara (sebagai anggota)
        $tagihanList = $tagihanModel->where('id_anggota', $idAnggota)
                                    ->orderBy('jatuh_tempo', 'DESC')
                                    ->paginate(5, 'tagihan');

        return view('dashboard/bendahara', [
            // UBAH BARIS INI: Gunakan anggota_nama, fallback ke bendahara_nama jika kosong
            'nama'        => session()->get('anggota_nama') ?? session()->get('bendahara_nama'),
            'stat'        => $tagihanModel->statistik(),
            'tagihanList' => $tagihanList,
            'pager'       => $tagihanModel->pager,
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
                                    ->paginate(10);

        return view('dashboard/anggota', [
            'nama'         => session()->get('anggota_nama'),
            'stat' => [
                'total_tagihan'   => count($all),
                'total_tunggakan' => $totalTunggakan,
                'total_dibayar'   => $totalDibayar,
            ],
            'tagihanList'  => $tagihanList,
            'pager'        => $tagihanModel->pager,
        ]);
    }
}