<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateWebhookLog extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'sumber'     => ['type' => 'VARCHAR', 'constraint' => 30],
            'payload'    => ['type' => 'LONGTEXT'],
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('webhook_log');
    }

    public function down()
    {
        $this->forge->dropTable('webhook_log');
    }
}