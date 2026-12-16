<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRirekishoExtraFields extends Migration
{
    public function up(): void
    {
        if (!$this->db->tableExists('user_rirekisho')) {
            return;
        }
        $cols = [
            'kode_pos'          => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'kewarganegaraan'],
            'alamat_furigana'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'alamat'],
            'permintaan_khusus' => ['type' => 'TEXT', 'null' => true, 'after' => 'tokugi'],
        ];
        foreach ($cols as $name => $def) {
            if (!$this->db->fieldExists($name, 'user_rirekisho')) {
                $this->forge->addColumn('user_rirekisho', [$name => $def]);
            }
        }
    }

    public function down(): void
    {
        foreach (['kode_pos', 'alamat_furigana', 'permintaan_khusus'] as $col) {
            if ($this->db->fieldExists($col, 'user_rirekisho')) {
                $this->forge->dropColumn('user_rirekisho', $col);
            }
        }
    }
}
