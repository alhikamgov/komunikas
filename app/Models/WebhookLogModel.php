<?php
namespace App\Models;
use CodeIgniter\Model;

class WebhookLogModel extends Model
{
    protected $table         = 'webhook_log';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['sumber', 'payload', 'ip_address', 'created_at'];
    protected $useTimestamps = false;
}