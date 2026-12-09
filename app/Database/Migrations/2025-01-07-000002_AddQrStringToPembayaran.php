<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class AddQrStringToPembayaran extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pembayaran', [
            'qr_string' => ['type' => 'TEXT', 'null' => true, 'after' => 'fraud_status'],
            'qr_url'    => ['type' => 'TEXT', 'null' => true, 'after' => 'qr_string'],
        ]);
    }
    public function down()
    {
        $this->forge->dropColumn('pembayaran', ['qr_string', 'qr_url']);
    }
}