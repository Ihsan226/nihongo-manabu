<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAiChatMessages extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('ai_chat_messages')) {
            return;
        }

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'      => ['type' => 'INT', 'unsigned' => true],
            'role'         => ['type' => 'ENUM', 'constraint' => ['user', 'assistant']],
            'message'      => ['type' => 'LONGTEXT'],
            'page_context' => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'created_at'   => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['user_id', 'id'], false, false, 'idx_ai_chat_user_id');
        $this->forge->createTable('ai_chat_messages', true, [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ]);
    }

    public function down(): void
    {
        $this->forge->dropTable('ai_chat_messages', true);
    }
}
