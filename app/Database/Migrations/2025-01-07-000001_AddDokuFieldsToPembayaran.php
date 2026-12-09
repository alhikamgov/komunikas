<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class AddDokuFieldsToPembayaran extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pembayaran', [
            'payment_url' => [
                'type' => 'TEXT', 'null' => true, 'after' => 'gateway_ref',
            ],
            'doku_invoice_number' => [
                'type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'payment_url',
            ],
            'payment_type' => [
                'type' => 'VARCHAR', 'constraint' => 30, 'null' => true, 'after' => 'doku_invoice_number',
            ],
            'fraud_status' => [
                'type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'payment_type',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('pembayaran', [
            'payment_url', 'doku_invoice_number', 'payment_type', 'fraud_status',
        ]);
    }
}