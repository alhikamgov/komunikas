<?php
namespace App\Controllers\Bendahara;
use App\Controllers\BaseController;
use App\Models\ActivityLogModel;

class LogAktivitas extends BaseController
{
    public function index()
    {
        $userType = (string) $this->request->getGet('user_type');
        $keyword  = trim((string) $this->request->getGet('q'));
        $tglFrom  = (string) $this->request->getGet('tgl_from');
        $tglTo    = (string) $this->request->getGet('tgl_to');

        $model = new ActivityLogModel();
        return view('bendahara/log/index', [
            'title'    => 'Log Aktivitas',
            'userType' => $userType,
            'keyword'  => $keyword,
            'tglFrom'  => $tglFrom,
            'tglTo'    => $tglTo,
            'logs'     => $model->listPaginate($userType, $keyword, $tglFrom, $tglTo, 25),
            'pager'    => $model->pager,
            'readonly' => false,
        ]);
    }
}