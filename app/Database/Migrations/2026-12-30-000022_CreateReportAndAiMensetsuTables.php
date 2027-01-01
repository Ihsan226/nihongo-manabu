<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReportAndAiMensetsuTables extends Migration
{
    public function up(): void
    {
        $tableAttrs = [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ];

        if (! $this->db->tableExists('user_reports')) {
            $this->forge->addField([
                'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'period_type'     => ['type' => 'VARCHAR', 'constraint' => 16, 'default' => 'weekly'],
                'period_key'      => ['type' => 'VARCHAR', 'constraint' => 32],
                'period_start'    => ['type' => 'DATE'],
                'period_end'      => ['type' => 'DATE'],
                'metrics_json'    => ['type' => 'LONGTEXT', 'null' => true],
                'ai_summary_json' => ['type' => 'LONGTEXT', 'null' => true],
                'created_at'      => ['type' => 'DATETIME', 'null' => true],
                'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['user_id', 'period_type', 'period_key'], false, false, 'idx_reports_user_period');
            $this->forge->createTable('user_reports', true, $tableAttrs);
        }

        if (! $this->db->tableExists('ai_mensetsu_sessions')) {
            $this->forge->addField([
                'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'target_job'      => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => 'SSW / Pekerja Umum'],
                'language_level'  => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'N5-N4'],
                'answer_mode'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'text'],
                'max_questions'   => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 5],
                'questions_asked' => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 0],
                'cv_summary'      => ['type' => 'TEXT', 'null' => true],
                'messages_json'   => ['type' => 'LONGTEXT', 'null' => true],
                'status'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'in_progress'],
                'score_overall'   => ['type' => 'TINYINT', 'unsigned' => true, 'null' => true],
                'score_relevance' => ['type' => 'TINYINT', 'unsigned' => true, 'null' => true],
                'score_language'  => ['type' => 'TINYINT', 'unsigned' => true, 'null' => true],
                'score_etiquette' => ['type' => 'TINYINT', 'unsigned' => true, 'null' => true],
                'evaluation_json' => ['type' => 'LONGTEXT', 'null' => true],
                'created_at'      => ['type' => 'DATETIME', 'null' => true],
                'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['user_id', 'status', 'created_at'], false, false, 'idx_aimensetsu_user');
            $this->forge->createTable('ai_mensetsu_sessions', true, $tableAttrs);
        }
    }

    public function down(): void
    {
        // Non-destructive: preserve user reports and mensetsu sessions.
    }
}
