<?php
namespace App\Controllers\Ketua;

use App\Controllers\BaseController;
use App\Models\LaporanModel;

class Laporan extends BaseController
{
    protected LaporanModel $laporanModel;

    public function __construct()
    {
        $this->laporanModel = new LaporanModel();
    }

    public function index()
    {
        $tahun   = (int) ($this->request->getGet('tahun') ?: date('Y'));
        $tglFrom = (string) ($this->request->getGet('tgl_from') ?: date('Y-01-01'));
        $tglTo   = (string) ($this->request->getGet('tgl_to')   ?: date('Y-m-d'));

        return view('bendahara/laporan/index', [
            'title'       => 'Rekap Laporan',
            'tahun'       => $tahun,
            'rekap'       => $this->laporanModel->rekapBulanan($tahun),
            'tglFrom'     => $tglFrom,
            'tglTo'       => $tglTo,
            'dataAnggota' => $this->laporanModel->rekapPerAnggota($tglFrom, $tglTo),
            'readonly'    => true, // Ketua hanya bisa lihat, tidak bisa export
        ]);
    }
}