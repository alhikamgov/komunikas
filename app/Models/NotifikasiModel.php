<?php
namespace App\Models;
use CodeIgniter\Model;

class NotifikasiModel extends Model
{
    protected $table         = 'notifikasi_log';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['id_anggota', 'tipe', 'no_tujuan', 'pesan', 'status_kirim', 'response', 'created_at'];
    protected $useTimestamps = false;
}