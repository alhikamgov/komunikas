<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\TagihanModel;

class Dashboard extends BaseController
{
    public function bendahara()
    {
        $tagihanModel = new TagihanModel();
        $pembayaranModel = new \App\Models\PembayaranModel();

        // Ambil riwayat pembayaran sukses beserta data anggotanya
        $riwayat = $pembayaranModel->select('pembayaran.*, anggota.nama as nama_anggota, anggota.id_anggota as kode_anggota, tagihan.judul as judul_tagihan, tagihan.status as status_tagihan')
            ->join('anggota', 'anggota.id = pembayaran.id_anggota')
            ->join('tagihan', 'tagihan.id = pembayaran.id_tagihan')
            ->where('pembayaran.status', 'success')
            ->orderBy('pembayaran.paid_at', 'DESC')
            ->paginate(5, 'pembayaran');

        return view('dashboard/bendahara', [
            'nama' => app_setting('nama_bendahara', session()->get('bendahara_nama')),
            'stat' => $tagihanModel->statistik(),
            'riwayat' => $riwayat,
            'pager' => $pembayaranModel->pager
        ]);
    }

    public function ketua()
    {
        $tagihanModel = new TagihanModel();
        $pembayaranModel = new \App\Models\PembayaranModel();

        $riwayat = $pembayaranModel->select('pembayaran.*, anggota.nama as nama_anggota, anggota.id_anggota as kode_anggota, tagihan.judul as judul_tagihan, tagihan.status as status_tagihan')
            ->join('anggota', 'anggota.id = pembayaran.id_anggota')
            ->join('tagihan', 'tagihan.id = pembayaran.id_tagihan')
            ->where('pembayaran.status', 'success')
            ->orderBy('pembayaran.paid_at', 'DESC')
            ->paginate(10, 'pembayaran');

        return view('dashboard/ketua', [
            'nama' => app_setting('nama_ketua', session()->get('ketua_nama')),
            'stat' => $tagihanModel->statistik(),
            'riwayat' => $riwayat,
            'pager' => $pembayaranModel->pager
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