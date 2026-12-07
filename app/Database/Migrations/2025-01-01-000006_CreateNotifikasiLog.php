<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateNotifikasiLog extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_anggota'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'tipe'         => ['type' => 'VARCHAR', 'constraint' => 50],
            'no_tujuan'    => ['type' => 'VARCHAR', 'constraint' => 20],
            'pesan'        => ['type' => 'TEXT'],
            'status_kirim' => ['type' => 'ENUM', 'constraint' => ['pending', 'sent', 'failed'], 'default' => 'pending'],
            'response'     => ['type' => 'TEXT', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('id_anggota');
        $this->forge->createTable('notifikasi_log');
    }

    public function down()
    {
        $this->forge->dropTable('notifikasi_log');
    }
}