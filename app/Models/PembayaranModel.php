<?php
namespace App\Models;
use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table         = 'pembayaran';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'id_tagihan','id_anggota','order_id','nominal',
        'metode','gateway_ref','status','paid_at',
    ];
    protected $useTimestamps = true;

    public function hasPayment(int $idTagihan): bool
    {
        return $this->where('id_tagihan', $idTagihan)
                    ->whereIn('status', ['pending', 'success'])
                    ->countAllResults() > 0;
    }

    public function getByTagihan(int $idTagihan): array
    {
        return $this->where('id_tagihan', $idTagihan)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
}