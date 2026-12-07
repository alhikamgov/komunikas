<?php
namespace App\Models;
use CodeIgniter\Model;

class AnggotaModel extends Model
{
    protected $table         = 'anggota';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['id_anggota','nama','tanggal_lahir','no_wa','email','alamat','status'];
    protected $useTimestamps = true;

    public function searchPaginate(string $keyword = '', string $status = '', int $perPage = 15)
    {
        if ($keyword !== '') {
            $this->groupStart()
                 ->like('nama', $keyword)
                 ->orLike('id_anggota', $keyword)
                 ->orLike('no_wa', $keyword)
                 ->groupEnd();
        }
        if ($status !== '') {
            $this->where('status', $status);
        }
        $this->orderBy('nama', 'ASC');
        return $this->paginate($perPage);
    }

    public function findByKode(string $kode): ?array
    {
        return $this->where('id_anggota', $kode)->first();
    }
}