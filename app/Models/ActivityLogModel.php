<?php
namespace App\Models;
use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table         = 'activity_log';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'user_type','user_id','user_name',
        'aksi','deskripsi','ip_address','created_at',
    ];
    protected $useTimestamps = false;

    public function catat(
        string $type,
        ?int $id,
        ?string $nama,
        string $aksi,
        string $deskripsi,
        ?string $ip = null
    ): void {
        $this->insert([
            'user_type'  => $type,
            'user_id'    => $id,
            'user_name'  => $nama,
            'aksi'       => $aksi,
            'deskripsi'  => $deskripsi,
            'ip_address' => $ip ?? service('request')->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function listPaginate(
        string $userType = '',
        string $keyword = '',
        string $tglFrom = '',
        string $tglTo = '',
        int $perPage = 25
    ) {
        if ($userType !== '') $this->where('user_type', $userType);
        if ($keyword !== '') {
            $this->groupStart()
                 ->like('user_name', $keyword)
                 ->orLike('aksi', $keyword)
                 ->orLike('deskripsi', $keyword)
                 ->groupEnd();
        }
        if ($tglFrom !== '') $this->where('created_at >=', $tglFrom . ' 00:00:00');
        if ($tglTo   !== '') $this->where('created_at <=', $tglTo   . ' 23:59:59');
        $this->orderBy('created_at', 'DESC')->orderBy('id', 'DESC');
        return $this->paginate($perPage);
    }

    /**
     * N log terbaru untuk dashboard.
     */
    public function recent(int $limit = 5): array
    {
        return $this->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')->findAll($limit);
    }
}