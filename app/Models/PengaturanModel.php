<?php
namespace App\Models;
use CodeIgniter\Model;

class PengaturanModel extends Model
{
    protected $table         = 'pengaturan';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['key', 'value', 'updated_at'];
    protected $useTimestamps = false;

    public function getVal(string $key, $default = null)
    {
        $row = $this->where('key', $key)->first();
        return $row['value'] ?? $default;
    }

    public function getAll(): array
    {
        $out = [];
        foreach ($this->findAll() as $r) {
            $out[$r['key']] = $r['value'];
        }
        return $out;
    }

    public function setVal(string $key, string $value): void
    {
        $exists = $this->where('key', $key)->first();
        if ($exists) {
            $this->update($exists['id'], ['value' => $value, 'updated_at' => date('Y-m-d H:i:s')]);
        } else {
            $this->insert(['key' => $key, 'value' => $value, 'updated_at' => date('Y-m-d H:i:s')]);
        }
    }

    /**
     * Method yang sebelumnya hilang
     */
    public function getMidtransKeys(): array
    {
        return [
            'server_key' => $this->getVal('midtrans_server_key', ''),
            'client_key' => $this->getVal('midtrans_client_key', ''),
        ];
    }
}