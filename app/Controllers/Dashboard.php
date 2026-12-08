<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\TagihanModel;

class Dashboard extends BaseController
{
    public function bendahara()
    {
        $tagihanModel  = new TagihanModel();
        $activityModel = new ActivityLogModel();

        return view('dashboard/bendahara', [
            'nama'          => session()->get('bendahara_nama'),
            'stat'          => $tagihanModel->statistik(),
            'chart'         => [
                'pemasukan' => $tagihanModel->pemasukanBulanan(6),
                'status'    => $tagihanModel->distribusiStatus(),
            ],
            'akanJatuhTempo' => $tagihanModel->akanJatuhTempo(7, 8),
            'topTunggakan'   => $tagihanModel->topTunggakan(5),
            'recentLog'      => $activityModel->recent(6),
        ]);
    }

    public function ketua()
    {
        $tagihanModel  = new TagihanModel();
        $activityModel = new ActivityLogModel();

        return view('dashboard/ketua', [
            'nama'          => session()->get('ketua_nama'),
            'stat'          => $tagihanModel->statistik(),
            'chart'         => [
                'pemasukan' => $tagihanModel->pemasukanBulanan(6),
                'status'    => $tagihanModel->distribusiStatus(),
            ],
            'akanJatuhTempo' => $tagihanModel->akanJatuhTempo(7, 8),
            'topTunggakan'   => $tagihanModel->topTunggakan(5),
            'recentLog'      => $activityModel->recent(6),
        ]);
    }

    public function anggota()
    {
        $idAnggota    = (int) session()->get('anggota_id');
        $tagihanModel = new TagihanModel();

        $all   = $tagihanModel->getByAnggota($idAnggota);
        $belum = $tagihanModel->getBelumLunasByAnggota($idAnggota);

        // Yang akan jatuh tempo ≤ 7 hari
        $jatuhTempoDekat = array_values(array_filter($belum, function ($t) {
            $selisih = selisih_hari($t['jatuh_tempo']);
            return $selisih >= 0 && $selisih <= 7;
        }));

        // Yang sudah overdue
        $overdue = array_values(array_filter($all, fn($t) => $t['status'] === 'overdue'));

        $totalTunggakan = 0;
        $totalDibayar   = 0;
        foreach ($belum as $b) $totalTunggakan += ((float) $b['nominal'] - (float) $b['nominal_terbayar']);
        foreach ($all   as $a) $totalDibayar   += (float) $a['nominal_terbayar'];

        return view('dashboard/anggota', [
            'nama'            => session()->get('anggota_nama'),
            'tagihanBelum'    => $belum,
            'jatuhTempoDekat' => $jatuhTempoDekat,
            'overdue'         => $overdue,
            'stat' => [
                'total_tagihan'   => count($all),
                'lunas'           => count(array_filter($all, fn($x) => $x['status'] === 'paid')),
                'total_tunggakan' => $totalTunggakan,
                'total_dibayar'   => $totalDibayar,
            ],
        ]);
    }
}