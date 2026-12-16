<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdvancedFeaturesTables extends Migration
{
    public function up(): void
    {
        $tableAttrs = [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ];

        // 1. Tambah golongan_kata pada tabel kosakata
        if ($this->db->tableExists('kosakata') && !$this->db->fieldExists('golongan_kata', 'kosakata')) {
            $this->forge->addColumn('kosakata', [
                'golongan_kata' => [
                    'type'       => 'ENUM',
                    'constraint' => ['godan', 'ichidan', 'irregular', 'i_adj', 'na_adj', 'other'],
                    'default'    => 'other',
                    'after'      => 'jenis_kata',
                ],
            ]);
        }

        // 2. Tabel SRS Progress
        if (!$this->db->tableExists('srs_progress')) {
            $this->forge->addField([
                'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'item_type'      => ['type' => 'ENUM', 'constraint' => ['hiragana', 'katakana', 'kanji', 'kosakata']],
                'item_id'        => ['type' => 'VARCHAR', 'constraint' => 50],
                'label'          => ['type' => 'VARCHAR', 'constraint' => 120],
                'ease_level'     => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 1], // 1=Sulit, 2=Lumayan, 3=Mudah
                'interval_days'  => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
                'next_review_at' => ['type' => 'DATETIME'],
                'review_count'   => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
                'streak_easy'    => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['item_type', 'item_id'], 'uq_srs_item');
            $this->forge->addKey('next_review_at');
            $this->forge->createTable('srs_progress', true, $tableAttrs);
        }

        // 3. Tabel User Streaks (Daily Streak & Target Harian)
        if (!$this->db->tableExists('user_streaks')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'activity_date' => ['type' => 'DATE'],
                'minutes_spent' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'reviews_done'  => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'created_at'    => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('activity_date', 'uq_streak_date');
            $this->forge->createTable('user_streaks', true, $tableAttrs);
        }

        // 4. Tabel Kaiwa Scenarios (Simulasi Percakapan & Mensetsu)
        if (!$this->db->tableExists('kaiwa_scenarios')) {
            $this->forge->addField([
                'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'slug'        => ['type' => 'VARCHAR', 'constraint' => 80],
                'kategori'    => ['type' => 'ENUM', 'constraint' => ['mensetsu', 'harian'], 'default' => 'harian'],
                'judul'       => ['type' => 'VARCHAR', 'constraint' => 150],
                'deskripsi'   => ['type' => 'VARCHAR', 'constraint' => 255],
                'level'       => ['type' => 'ENUM', 'constraint' => ['N5', 'N4', 'N3', 'N2', 'N1'], 'default' => 'N5'],
                'dialog_tree' => ['type' => 'LONGTEXT'],
                'urutan'      => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('slug', 'uq_kaiwa_slug');
            $this->forge->createTable('kaiwa_scenarios', true, $tableAttrs);
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('kaiwa_scenarios', true);
        $this->forge->dropTable('user_streaks', true);
        $this->forge->dropTable('srs_progress', true);

        if ($this->db->tableExists('kosakata') && $this->db->fieldExists('golongan_kata', 'kosakata')) {
            $this->forge->dropColumn('kosakata', 'golongan_kata');
        }
    }
}
