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
        return view('bendahara/laporan/index', [
            'title'    => 'Laporan',
            'readonly' => true,
        ]);
    }

    public function bulanan()
    {
        $tahun = (int) ($this->request->getGet('tahun') ?: date('Y'));
        return view('bendahara/laporan/bulanan', [
            'title'    => 'Laporan Bulanan',
            'tahun'    => $tahun,
            'rekap'    => $this->laporanModel->rekapBulanan($tahun),
            'readonly' => true,
        ]);
    }

    public function anggota()
    {
        $tglFrom = (string) ($this->request->getGet('tgl_from') ?: date('Y-01-01'));
        $tglTo   = (string) ($this->request->getGet('tgl_to')   ?: date('Y-m-d'));
        return view('bendahara/laporan/anggota', [
            'title'    => 'Laporan Per Anggota',
            'tglFrom'  => $tglFrom,
            'tglTo'    => $tglTo,
            'data'     => $this->laporanModel->rekapPerAnggota($tglFrom, $tglTo),
            'readonly' => true,
        ]);
    }

    public function tagihan()
    {
        $tglFrom = (string) ($this->request->getGet('tgl_from') ?: date('Y-m-01'));
        $tglTo   = (string) ($this->request->getGet('tgl_to')   ?: date('Y-m-d'));
        $status  = (string) ($this->request->getGet('status')   ?: '');
        $data    = $this->laporanModel->daftarTagihan($tglFrom, $tglTo, $status);

        $total = ['nominal' => 0, 'terbayar' => 0, 'tunggakan' => 0];
        foreach ($data as $t) {
            $total['nominal']   += (float) $t['nominal'];
            $total['terbayar']  += (float) $t['nominal_terbayar'];
            $total['tunggakan'] += ((float) $t['nominal'] - (float) $t['nominal_terbayar']);
        }

        return view('bendahara/laporan/tagihan', [
            'title'    => 'Laporan Per Tagihan',
            'tglFrom'  => $tglFrom,
            'tglTo'    => $tglTo,
            'status'   => $status,
            'data'     => $data,
            'total'    => $total,
            'readonly' => true,
        ]);
    }
}