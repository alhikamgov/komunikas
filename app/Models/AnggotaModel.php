<?php
namespace App\Models;
use CodeIgniter\Model;

class AnggotaModel extends Model
{
    protected $table         = 'anggota';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['id_anggota','nama','tanggal_lahir','no_wa','email','alamat','status'];
    protected $useTimestamps = true;
}