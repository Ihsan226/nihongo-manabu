<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLearningModuleFields extends Migration
{
    public function up(): void
    {
        if (!$this->db->fieldExists('category', 'kanji')) {
            $this->forge->addColumn('kanji', [
                'category' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
                'strokes' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'examples' => ['type' => 'TEXT', 'null' => true],
            ]);
        }

        if (!$this->db->fieldExists('pattern', 'partikel')) {
            $this->forge->addColumn('partikel', [
                'pattern' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
                'examples' => ['type' => 'TEXT', 'null' => true],
                'notes' => ['type' => 'TEXT', 'null' => true],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('category', 'kanji')) {
            $this->forge->dropColumn('kanji', 'category');
        }
        if ($this->db->fieldExists('strokes', 'kanji')) {
            $this->forge->dropColumn('kanji', 'strokes');
        }
        if ($this->db->fieldExists('examples', 'kanji')) {
            $this->forge->dropColumn('kanji', 'examples');
        }
        if ($this->db->fieldExists('pattern', 'partikel')) {
            $this->forge->dropColumn('partikel', 'pattern');
        }
        if ($this->db->fieldExists('examples', 'partikel')) {
            $this->forge->dropColumn('partikel', 'examples');
        }
        if ($this->db->fieldExists('notes', 'partikel')) {
            $this->forge->dropColumn('partikel', 'notes');
        }
    }
}
