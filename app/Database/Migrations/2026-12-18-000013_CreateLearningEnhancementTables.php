<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLearningEnhancementTables extends Migration
{
    public function up(): void
    {
        $tableAttrs = [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ];

        if (!$this->db->tableExists('video_learning_cache')) {
            $this->forge->addField([
                'cache_key'  => ['type' => 'VARCHAR', 'constraint' => 120],
                'videos_json'=> ['type' => 'LONGTEXT'],
                'fetched_at' => ['type' => 'DATETIME'],
            ]);
            $this->forge->addKey('cache_key', true);
            $this->forge->createTable('video_learning_cache', true, $tableAttrs);
        }

        if (!$this->db->tableExists('video_history')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'    => ['type' => 'INT', 'unsigned' => true],
                'video_id'   => ['type' => 'VARCHAR', 'constraint' => 20],
                'context'    => ['type' => 'VARCHAR', 'constraint' => 40],
                'watched_at' => ['type' => 'DATETIME'],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['user_id', 'video_id', 'context'], 'uq_video_history_user');
            $this->forge->createTable('video_history', true, $tableAttrs);
        }

        if (!$this->db->tableExists('daily_practice_logs')) {
            $this->forge->addField([
                'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'          => ['type' => 'INT', 'unsigned' => true],
                'module_type'      => ['type' => 'ENUM', 'constraint' => ['jlpt', 'ssw']],
                'level_or_sector'  => ['type' => 'VARCHAR', 'constraint' => 40],
                'practice_date'    => ['type' => 'DATE'],
                'score'            => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'total_questions'  => ['type' => 'INT', 'unsigned' => true, 'default' => 10],
                'streak_count'     => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
                'detail_json'      => ['type' => 'LONGTEXT', 'null' => true],
                'created_at'       => ['type' => 'DATETIME'],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['user_id', 'module_type', 'practice_date'], 'uq_daily_practice_user_date');
            $this->forge->createTable('daily_practice_logs', true, $tableAttrs);
        }

        if (!$this->db->tableExists('bank_question_attempts')) {
            $this->forge->addField([
                'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'         => ['type' => 'INT', 'unsigned' => true],
                'module_type'     => ['type' => 'ENUM', 'constraint' => ['jlpt', 'ssw']],
                'question_key'    => ['type' => 'VARCHAR', 'constraint' => 64],
                'question_status' => ['type' => 'ENUM', 'constraint' => ['correct', 'wrong']],
                'updated_at'      => ['type' => 'DATETIME'],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['user_id', 'module_type', 'question_key'], 'uq_bank_attempt_user_question');
            $this->forge->createTable('bank_question_attempts', true, $tableAttrs);
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('bank_question_attempts', true);
        $this->forge->dropTable('daily_practice_logs', true);
        $this->forge->dropTable('video_history', true);
        $this->forge->dropTable('video_learning_cache', true);
    }
}
