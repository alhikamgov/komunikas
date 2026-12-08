<?php
namespace App\Controllers\Ketua;

use App\Controllers\BaseController;
use App\Models\KasBesarModel;

class KasBesar extends BaseController
{
    public function index()
    {
        $model    = new KasBesarModel();
        $tglFrom  = (string) ($this->request->getGet('tgl_from') ?: date('Y-m-01'));
        $tglTo    = (string) ($this->request->getGet('tgl_to')   ?: date('Y-m-t'));
        $tipe     = (string) $this->request->getGet('tipe');
        $kategori = (string) $this->request->getGet('kategori');
        $keyword  = trim((string) $this->request->getGet('q'));

        $data = $model->searchPaginate($tglFrom, $tglTo, $tipe, $kategori, $keyword, 20);
        $ringkasanFilter = ['masuk' => 0, 'keluar' => 0, 'saldo' => 0];
        foreach ($data as $d) {
            if ($d['tipe'] === 'masuk') $ringkasanFilter['masuk'] += (float) $d['nominal'];
            else                        $ringkasanFilter['keluar'] += (float) $d['nominal'];
        }
        $ringkasanFilter['saldo'] = $ringkasanFilter['masuk'] - $ringkasanFilter['keluar'];

        return view('bendahara/kasbesar/index', [
            'title'      => 'Kas Besar',
            'tglFrom'    => $tglFrom,
            'tglTo'      => $tglTo,
            'tipe'       => $tipe,
            'kategori'   => $kategori,
            'keyword'    => $keyword,
            'data'       => $data,
            'pager'      => $model->pager,
            'ringkasan'  => $ringkasanFilter,
            'saldoTotal' => $model->saldoTotal(),
            'readonly'   => true,
        ]);
    }
}