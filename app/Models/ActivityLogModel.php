<?php
namespace App\Models;
use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table         = 'activity_log';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'user_type', 'user_id', 'user_name',
        'aksi', 'deskripsi', 'ip_address', 'created_at',
    ];
    protected $useTimestamps = false;

    /**
     * Simpan satu baris log aktivitas.
     *
     * @param string      $type       'bendahara' | 'ketua' | 'anggota' | 'system'
     * @param int|null    $id         user id (null untuk system)
     * @param string|null $nama       nama user
     * @param string      $aksi       aksi singkat (login, logout, create_tagihan, dst)
     * @param string      $deskripsi  detail
     * @param string|null $ip         IP address; jika null ambil dari request
     */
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
}