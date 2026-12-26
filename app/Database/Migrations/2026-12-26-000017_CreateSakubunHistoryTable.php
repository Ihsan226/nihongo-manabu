<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSakubunHistoryTable extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('sakubun_history')) {
            return;
        }

        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'        => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'topic_key'      => ['type' => 'VARCHAR', 'constraint' => 60],
            'topic_title'    => ['type' => 'VARCHAR', 'constraint' => 160],
            'original_text'  => ['type' => 'TEXT'],
            'corrected_text' => ['type' => 'TEXT'],
            'feedback_md'    => ['type' => 'LONGTEXT'],
            'source'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'local'],
            'created_at'     => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['user_id', 'id'], false, false, 'idx_sakubun_user_id');
        $this->forge->createTable('sakubun_history', true, [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ]);
    }

    public function down(): void
    {
        $this->forge->dropTable('sakubun_history', true);
    }
}
