<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImagePathToAiChatMessages extends Migration
{
    public function up(): void
    {
        if (!$this->db->tableExists('ai_chat_messages')) {
            return;
        }

        if (!$this->db->fieldExists('image_path', 'ai_chat_messages')) {
            $this->forge->addColumn('ai_chat_messages', [
                'image_path' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'message',
                ],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->tableExists('ai_chat_messages') && $this->db->fieldExists('image_path', 'ai_chat_messages')) {
            $this->forge->dropColumn('ai_chat_messages', 'image_path');
        }
    }
}
