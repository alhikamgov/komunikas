<?php
namespace App\Models;
use CodeIgniter\Model;

class LoginAttemptModel extends Model
{
    protected $table         = 'login_attempts';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['ip_address','identifier','role','success','attempted_at'];
    protected $useTimestamps = false;

    public function countFailed(string $ip, string $role, int $minutes = 15): int
    {
        return $this->where('ip_address', $ip)
                    ->where('role', $role)
                    ->where('success', 0)
                    ->where('attempted_at >=', date('Y-m-d H:i:s', strtotime("-{$minutes} minutes")))
                    ->countAllResults();
    }

    public function log(string $ip, string $identifier, string $role, bool $success): void
    {
        $this->insert([
            'ip_address'   => $ip,
            'identifier'   => $identifier,
            'role'         => $role,
            'success'      => $success ? 1 : 0,
            'attempted_at' => date('Y-m-d H:i:s'),
        ]);
    }
}