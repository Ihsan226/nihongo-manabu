<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpgradeKosakataTable extends Migration
{
    public function up(): void
    {
        if (!$this->db->tableExists('kosakata')) {
            return;
        }

        $this->db->query('ALTER TABLE `kosakata` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

        $columns = [
            'kanji'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'kata'],
            'hiragana'      => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'kanji'],
            'jenis_kata'    => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true, 'after' => 'arti'],
            'bentuk_sopan'  => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'after' => 'jenis_kata'],
            'romaji_contoh' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'contoh_kalimat'],
            'arti_contoh'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'arti_kalimat'],
        ];

        foreach ($columns as $name => $def) {
            if (!$this->db->fieldExists($name, 'kosakata')) {
                $this->forge->addColumn('kosakata', [$name => $def]);
            }
        }
    }

    public function down(): void
    {
        foreach (['kanji', 'hiragana', 'jenis_kata', 'bentuk_sopan', 'romaji_contoh', 'arti_contoh'] as $col) {
            if ($this->db->fieldExists($col, 'kosakata')) {
                $this->forge->dropColumn('kosakata', $col);
            }
        }
    }
}
