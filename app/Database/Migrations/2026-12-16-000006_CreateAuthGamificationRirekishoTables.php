<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAuthGamificationRirekishoTables extends Migration
{
    public function up(): void
    {
        $tableAttrs = [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ];

        // 1. Tabel users
        if (!$this->db->tableExists('users')) {
            $this->forge->addField([
                'id'                  => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'nama'                => ['type' => 'VARCHAR', 'constraint' => 100],
                'email'               => ['type' => 'VARCHAR', 'constraint' => 150],
                'password_hash'       => ['type' => 'VARCHAR', 'constraint' => 255],
                'target_jlpt'         => ['type' => 'ENUM', 'constraint' => ['N5', 'N4', 'N3', 'N2', 'N1'], 'default' => 'N5'],
                'target_menit_harian' => ['type' => 'INT', 'unsigned' => true, 'default' => 15],
                'total_xp'            => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'level_user'          => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
                'created_at'          => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('email', 'uq_users_email');
            $this->forge->createTable('users', true, $tableAttrs);
        }

        // 2. Tabel user_rirekisho (CV Jepang Standar JIS)
        if (!$this->db->tableExists('user_rirekisho')) {
            $this->forge->addField([
                'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'          => ['type' => 'INT', 'unsigned' => true],
                'nama_kanji'       => ['type' => 'VARCHAR', 'constraint' => 120],
                'nama_furigana'    => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'tanggal_lahir'    => ['type' => 'DATE', 'null' => true],
                'jenis_kelamin'    => ['type' => 'ENUM', 'constraint' => ['Laki-laki', 'Perempuan'], 'default' => 'Laki-laki'],
                'kewarganegaraan'  => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'Indonesia'],
                'alamat'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'telepon'          => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
                'email'            => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
                'status_visa'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
                'sertifikat_jlpt'  => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
                'foto_url'         => ['type' => 'TEXT', 'null' => true],
                'pendidikan'       => ['type' => 'LONGTEXT', 'null' => true],
                'pengalaman_kerja' => ['type' => 'LONGTEXT', 'null' => true],
                'lisensi'          => ['type' => 'LONGTEXT', 'null' => true],
                'shibou_douki'     => ['type' => 'TEXT', 'null' => true],
                'tokugi'           => ['type' => 'TEXT', 'null' => true],
                'updated_at'       => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('user_id', 'uq_rirekisho_user');
            $this->forge->createTable('user_rirekisho', true, $tableAttrs);
        }

        // 3. Tabel user_achievements (Lencana / Badges)
        if (!$this->db->tableExists('user_achievements')) {
            $this->forge->addField([
                'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'     => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'badge_code'  => ['type' => 'VARCHAR', 'constraint' => 50],
                'badge_name'  => ['type' => 'VARCHAR', 'constraint' => 100],
                'badge_desc'  => ['type' => 'VARCHAR', 'constraint' => 255],
                'unlocked_at' => ['type' => 'DATETIME'],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['user_id', 'badge_code'], 'uq_user_badge');
            $this->forge->createTable('user_achievements', true, $tableAttrs);
        }

        // 4. Tabel daily_quests (Misi Harian)
        if (!$this->db->tableExists('daily_quests')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'       => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'quest_date'    => ['type' => 'DATE'],
                'quest_code'    => ['type' => 'VARCHAR', 'constraint' => 50],
                'title'         => ['type' => 'VARCHAR', 'constraint' => 150],
                'target_count'  => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
                'current_count' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'reward_xp'     => ['type' => 'INT', 'unsigned' => true, 'default' => 25],
                'claimed'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['user_id', 'quest_date', 'quest_code'], 'uq_user_quest_date');
            $this->forge->createTable('daily_quests', true, $tableAttrs);
        }

        // 5. Tambahkan kolom user_id pada tabel progres & hasil ujian
        if ($this->db->tableExists('srs_progress') && !$this->db->fieldExists('user_id', 'srs_progress')) {
            $this->forge->addColumn('srs_progress', [
                'user_id' => ['type' => 'INT', 'unsigned' => true, 'default' => 0, 'after' => 'id'],
            ]);
            $this->db->query('ALTER TABLE `srs_progress` DROP INDEX `uq_srs_item`');
            $this->db->query('ALTER TABLE `srs_progress` ADD UNIQUE KEY `uq_srs_user_item` (`user_id`, `item_type`, `item_id`)');
        }

        if ($this->db->tableExists('user_streaks') && !$this->db->fieldExists('user_id', 'user_streaks')) {
            $this->forge->addColumn('user_streaks', [
                'user_id' => ['type' => 'INT', 'unsigned' => true, 'default' => 0, 'after' => 'id'],
            ]);
            $this->db->query('ALTER TABLE `user_streaks` DROP INDEX `uq_streak_date`');
            $this->db->query('ALTER TABLE `user_streaks` ADD UNIQUE KEY `uq_streak_user_date` (`user_id`, `activity_date`)');
        }

        foreach (['jlpt_hasil_ujian', 'jlpt_jawaban_salah'] as $tbl) {
            if ($this->db->tableExists($tbl) && !$this->db->fieldExists('user_id', $tbl)) {
                $this->forge->addColumn($tbl, [
                    'user_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => null, 'after' => 'id'],
                ]);
            }
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('daily_quests', true);
        $this->forge->dropTable('user_achievements', true);
        $this->forge->dropTable('user_rirekisho', true);
        $this->forge->dropTable('users', true);

        foreach (['jlpt_hasil_ujian', 'jlpt_jawaban_salah'] as $tbl) {
            if ($this->db->fieldExists('user_id', $tbl)) {
                $this->forge->dropColumn($tbl, 'user_id');
            }
        }
    }
}
