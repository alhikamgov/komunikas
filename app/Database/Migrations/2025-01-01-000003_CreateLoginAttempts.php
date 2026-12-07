<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateLoginAttempts extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'ip_address'   => ['type' => 'VARCHAR', 'constraint' => 45],
            'identifier'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'role'         => ['type' => 'ENUM', 'constraint' => ['bendahara', 'ketua', 'anggota']],
            'success'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'attempted_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('ip_address');
        $this->forge->createTable('login_attempts');
    }

    public function down()
    {
        $this->forge->dropTable('login_attempts');
    }
}