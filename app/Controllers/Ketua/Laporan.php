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
}