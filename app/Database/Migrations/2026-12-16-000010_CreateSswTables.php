<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSswTables extends Migration
{
    public function up(): void
    {
        $tableAttrs = [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ];

        // 1. Bank Soal SSW
        if (!$this->db->tableExists('ssw_questions')) {
            $this->forge->addField([
                'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'sector'            => ['type' => 'VARCHAR', 'constraint' => 40],
                'section_type'      => ['type' => 'VARCHAR', 'constraint' => 40],
                'question_jp'       => ['type' => 'TEXT'],
                'furigana_hint'     => ['type' => 'TEXT', 'null' => true],
                'question_id'       => ['type' => 'TEXT'],
                'image_scenario'    => ['type' => 'TEXT', 'null' => true],
                'options_json'      => ['type' => 'TEXT'],
                'correct_answer'    => ['type' => 'VARCHAR', 'constraint' => 255],
                'explanation'       => ['type' => 'TEXT'],
                'difficulty_weight' => ['type' => 'DECIMAL', 'constraint' => '4,2', 'default' => 1.00],
                'urutan'            => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['sector', 'section_type']);
            $this->forge->createTable('ssw_questions', true, $tableAttrs);
        }

        // 2. Hasil Simulasi & Ujian Resmi SSW (Terisolasi per user_id)
        if (!$this->db->tableExists('ssw_exam_results')) {
            $this->forge->addField([
                'id'                  => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'             => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'registration_no'     => ['type' => 'VARCHAR', 'constraint' => 60],
                'sector'              => ['type' => 'VARCHAR', 'constraint' => 40],
                'exam_mode'           => ['type' => 'ENUM', 'constraint' => ['simulasi', 'resmi'], 'default' => 'simulasi'],
                'section_scores_json' => ['type' => 'TEXT', 'null' => true],
                'total_score'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'max_score'           => ['type' => 'INT', 'unsigned' => true, 'default' => 100],
                'passing_score'       => ['type' => 'INT', 'unsigned' => true, 'default' => 65],
                'is_passed'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'status'              => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'SELESAI'],
                'gps_coords'          => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
                'duration_seconds'    => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'detail_json'         => ['type' => 'LONGTEXT', 'null' => true],
                'created_at'          => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['user_id', 'sector']);
            $this->forge->createTable('ssw_exam_results', true, $tableAttrs);
        }

        // 3. Bank Jawaban Salah SSW (Terisolasi per user_id)
        if (!$this->db->tableExists('ssw_wrong_answers')) {
            $this->forge->addField([
                'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'sector'          => ['type' => 'VARCHAR', 'constraint' => 40],
                'section_type'    => ['type' => 'VARCHAR', 'constraint' => 40],
                'question_id_ref' => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
                'question_text'   => ['type' => 'TEXT'],
                'options_json'    => ['type' => 'TEXT'],
                'user_answer'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'correct_answer'  => ['type' => 'VARCHAR', 'constraint' => 255],
                'explanation'     => ['type' => 'TEXT'],
                'is_mastered'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'created_at'      => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['user_id', 'sector', 'is_mastered']);
            $this->forge->createTable('ssw_wrong_answers', true, $tableAttrs);
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('ssw_wrong_answers', true);
        $this->forge->dropTable('ssw_exam_results', true);
        $this->forge->dropTable('ssw_questions', true);
    }
}
