<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreatePembayaran extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_tagihan'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'id_anggota'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'order_id'    => ['type' => 'VARCHAR', 'constraint' => 50],
            'nominal'     => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'metode'      => ['type' => 'ENUM', 'constraint' => ['qris'], 'default' => 'qris'],
            'gateway_ref' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'status'      => ['type' => 'ENUM', 'constraint' => ['pending', 'success', 'failed', 'expired'], 'default' => 'pending'],
            'paid_at'     => ['type' => 'DATETIME', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('order_id');
        $this->forge->addKey('id_tagihan');
        $this->forge->addKey('status');
        $this->forge->createTable('pembayaran');
    }

    public function down()
    {
        $this->forge->dropTable('pembayaran');
    }
}