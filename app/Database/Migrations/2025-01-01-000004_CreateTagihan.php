<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateTagihan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'         => ['type' => 'VARCHAR', 'constraint' => 40],
            'id_anggota'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'judul'            => ['type' => 'VARCHAR', 'constraint' => 200],
            'deskripsi'        => ['type' => 'TEXT', 'null' => true],
            'nominal'          => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'nominal_terbayar' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'periode'          => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'jatuh_tempo'      => ['type' => 'DATE'],
            'status'           => ['type' => 'ENUM', 'constraint' => ['unpaid', 'partial', 'paid', 'overdue'], 'default' => 'unpaid'],
            'created_by'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('order_id');
        $this->forge->addKey('id_anggota');
        $this->forge->addKey('status');
        $this->forge->addKey('jatuh_tempo');
        $this->forge->createTable('tagihan');
    }

    public function down()
    {
        $this->forge->dropTable('tagihan');
    }
}