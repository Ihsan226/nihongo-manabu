<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Create104CharTables extends Migration
{
    public function up(): void
    {
        $tableAttrs = [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ];

        foreach (['hiragana', 'katakana'] as $table) {
            if (!$this->db->tableExists($table)) {
                $this->forge->addField([
                    'id' => [
                        'type'           => 'INT',
                        'unsigned'       => true,
                        'auto_increment' => true,
                    ],
                    'karakter' => [
                        'type'       => 'VARCHAR',
                        'constraint' => 10,
                    ],
                    'romaji' => [
                        'type'       => 'VARCHAR',
                        'constraint' => 10,
                    ],
                    'kategori' => [
                        'type'       => 'ENUM',
                        'constraint' => ['dasar', 'dakuten', 'yoon'],
                        'default'    => 'dasar',
                    ],
                    'baris' => [
                        'type'       => 'VARCHAR',
                        'constraint' => 20,
                    ],
                    'kolom' => [
                        'type'       => 'ENUM',
                        'constraint' => ['a', 'i', 'u', 'e', 'o'],
                        'default'    => 'a',
                    ],
                    'contoh_kata' => [
                        'type'       => 'VARCHAR',
                        'constraint' => 50,
                        'null'       => true,
                    ],
                    'arti_contoh' => [
                        'type'       => 'VARCHAR',
                        'constraint' => 100,
                        'null'       => true,
                    ],
                    'cara_mengingat' => [
                        'type'       => 'VARCHAR',
                        'constraint' => 255,
                        'null'       => true,
                    ],
                    'urutan' => [
                        'type'     => 'INT',
                        'unsigned' => true,
                        'default'  => 0,
                    ],
                ]);
                $this->forge->addKey('id', true);
                $this->forge->addUniqueKey('karakter', "uq_{$table}_karakter");
                $this->forge->createTable($table, true, $tableAttrs);
                // Gunakan utf8mb4_bin pada kolom unik karakter agar dakuten/handakuten (か vs が) dibedakan
                $this->db->query("ALTER TABLE `{$table}` MODIFY `karakter` VARCHAR(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL");
            }
        }

        // Pastikan kolom kanji sesuai kebutuhan 104 karakter JLPT N5
        if ($this->db->tableExists('kanji')) {
            $this->db->query('ALTER TABLE `kanji` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

            if (!$this->db->fieldExists('onyomi', 'kanji')) {
                $this->forge->addColumn('kanji', [
                    'onyomi' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'arti'],
                ]);
            }
            if (!$this->db->fieldExists('kunyomi', 'kanji')) {
                $this->forge->addColumn('kanji', [
                    'kunyomi' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'onyomi'],
                ]);
            }
            if (!$this->db->fieldExists('kategori', 'kanji')) {
                $this->forge->addColumn('kanji', [
                    'kategori' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'urutan'],
                ]);
            }
            if (!$this->db->fieldExists('cara_mengingat', 'kanji')) {
                $this->forge->addColumn('kanji', [
                    'cara_mengingat' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'arti_contoh'],
                ]);
            }
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('hiragana', true);
        $this->forge->dropTable('katakana', true);

        foreach (['onyomi', 'kunyomi', 'kategori', 'cara_mengingat'] as $col) {
            if ($this->db->fieldExists($col, 'kanji')) {
                $this->forge->dropColumn('kanji', $col);
            }
        }
    }
}
