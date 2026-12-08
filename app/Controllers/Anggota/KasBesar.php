<?php
namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Models\KasBesarModel;

class KasBesar extends BaseController
{
    public function index()
    {
        $model     = new KasBesarModel();
        $bulan     = (string) ($this->request->getGet('bulan') ?: date('Y-m'));
        $transaksi = $model->byBulan($bulan);
        $ringkasan = $model->ringkasan($bulan);

        return view('anggota/kasbesar/index', [
            'title'         => 'Kas Organisasi',
            'bulan'         => $bulan,
            'daftarBulan'   => $model->daftarBulan(),
            'transaksi'     => $transaksi,
            'ringkasan'     => $ringkasan,
            'saldoTotal'    => $model->saldoTotal(),
        ]);
    }
}