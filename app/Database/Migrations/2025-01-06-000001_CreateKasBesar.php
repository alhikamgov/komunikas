<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateKasBesar extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'tanggal'    => ['type' => 'DATE'],
            'tipe'       => ['type' => 'ENUM', 'constraint' => ['masuk', 'keluar']],
            'kategori'   => ['type' => 'VARCHAR', 'constraint' => 50],
            'keterangan' => ['type' => 'TEXT', 'null' => true],
            'nominal'    => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'created_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('tanggal');
        $this->forge->addKey('tipe');
        $this->forge->createTable('kas_besar');
    }

    public function down()
    {
        $this->forge->dropTable('kas_besar');
    }
}