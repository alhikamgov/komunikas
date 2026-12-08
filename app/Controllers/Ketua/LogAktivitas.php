<?php
namespace App\Controllers\Ketua;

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
            'title'     => 'Log Aktivitas',
            'userType'  => $userType,
            'keyword'   => $keyword,
            'tglFrom'   => $tglFrom,
            'tglTo'     => $tglTo,
            'logs'      => $model->listPaginate($userType, $keyword, $tglFrom, $tglTo, 25),
            'pager'     => $model->pager,
            'can_clear' => true,
        ]);
    }

    public function bersihkan()
    {
        // Truncate + reset auto-increment
        (new ActivityLogModel())->db->table('activity_log')->truncate();

        // Catat aksi bersihkan itu sendiri
        (new ActivityLogModel())->catat(
            'ketua',
            (int) session()->get('ketua_id'),
            (string) session()->get('ketua_nama'),
            'bersihkan_log',
            'Membersihkan seluruh log aktivitas sistem'
        );

        return redirect()->to('/ketua/log')
            ->with('success', 'Seluruh log aktivitas telah dibersihkan.');
    }
}