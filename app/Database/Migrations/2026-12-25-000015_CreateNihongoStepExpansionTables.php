<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNihongoStepExpansionTables extends Migration
{
    public function up(): void
    {
        $tableAttrs = [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ];

        // 1. Tambah kolom pitch_accent pada kosakata
        if ($this->db->tableExists('kosakata') && !$this->db->fieldExists('pitch_accent', 'kosakata')) {
            $this->forge->addColumn('kosakata', [
                'pitch_accent' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 40,
                    'null'       => true,
                    'after'      => 'romaji',
                ],
            ]);
        }

        // 2. Tabel Mini-Reading (Dokkai Pendek N5-N3)
        if (!$this->db->tableExists('dokkai_readings')) {
            $this->forge->addField([
                'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'level_jlpt'      => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'N5'],
                'title_jp'        => ['type' => 'VARCHAR', 'constraint' => 255],
                'title_id'        => ['type' => 'VARCHAR', 'constraint' => 255],
                'category'        => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Kehidupan Sehari-hari'],
                'paragraphs_json' => ['type' => 'LONGTEXT'],
                'vocabulary_json' => ['type' => 'LONGTEXT'],
                'created_at'      => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('level_jlpt');
            $this->forge->createTable('dokkai_readings', true, $tableAttrs);
        }

        // 3. Tabel Checklist Persiapan Keberangkatan per user_id
        if (!$this->db->tableExists('departure_checklists')) {
            $this->forge->addField([
                'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'      => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'item_key'     => ['type' => 'VARCHAR', 'constraint' => 50],
                'is_completed' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'notes'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['user_id', 'item_key'], 'uq_departure_user_item');
            $this->forge->createTable('departure_checklists', true, $tableAttrs);
        }

        // 4. Tabel Mistake Vault (user_mistakes) per user_id
        if (!$this->db->tableExists('user_mistakes')) {
            $this->forge->addField([
                'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'module_type'     => ['type' => 'VARCHAR', 'constraint' => 20],
                'level_or_sector' => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'N5'],
                'question_key'    => ['type' => 'VARCHAR', 'constraint' => 80],
                'question_text'   => ['type' => 'TEXT'],
                'user_answer'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'correct_answer'  => ['type' => 'VARCHAR', 'constraint' => 255],
                'options_json'    => ['type' => 'TEXT', 'null' => true],
                'explanation'     => ['type' => 'TEXT', 'null' => true],
                'is_resolved'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'created_at'      => ['type' => 'DATETIME', 'null' => true],
                'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['user_id', 'module_type', 'question_key'], 'uq_user_mistake_key');
            $this->forge->createTable('user_mistakes', true, $tableAttrs);
        }

        // 5. Tabel Bookmark & Catatan Pribadi per Materi (user_notes)
        if (!$this->db->tableExists('user_notes')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'       => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'item_type'     => ['type' => 'ENUM', 'constraint' => ['kanji', 'kosakata', 'partikel']],
                'item_id'       => ['type' => 'VARCHAR', 'constraint' => 50],
                'note_text'     => ['type' => 'TEXT', 'null' => true],
                'is_bookmarked' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['user_id', 'item_type', 'item_id'], 'uq_user_notes_item');
            $this->forge->createTable('user_notes', true, $tableAttrs);
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('user_notes', true);
        $this->forge->dropTable('user_mistakes', true);
        $this->forge->dropTable('departure_checklists', true);
        $this->forge->dropTable('dokkai_readings', true);
        if ($this->db->tableExists('kosakata') && $this->db->fieldExists('pitch_accent', 'kosakata')) {
            $this->forge->dropColumn('kosakata', 'pitch_accent');
        }
    }
}
