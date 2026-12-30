<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpgradeDepartureChecklistsTable extends Migration
{
    public function up(): void
    {
        if (!$this->db->tableExists('departure_checklists')) {
            return;
        }

        $columns = [
            'target_date' => [
                'type'  => 'DATE',
                'null'  => true,
                'after' => 'notes',
            ],
            'pathway' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
                'default'    => 'all',
                'after'      => 'target_date',
            ],
            'custom_title' => [
                'type'       => 'VARCHAR',
                'constraint' => 160,
                'null'       => true,
                'after'      => 'pathway',
            ],
            'custom_desc' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'custom_title',
            ],
            'is_custom' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'after'      => 'custom_desc',
            ],
            'is_required' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'after'      => 'is_custom',
            ],
        ];

        foreach ($columns as $field => $def) {
            if (!$this->db->fieldExists($field, 'departure_checklists')) {
                $this->forge->addColumn('departure_checklists', [$field => $def]);
            }
        }
    }

    public function down(): void
    {
        if (!$this->db->tableExists('departure_checklists')) {
            return;
        }

        foreach (['is_required', 'is_custom', 'custom_desc', 'custom_title', 'pathway', 'target_date'] as $col) {
            if ($this->db->fieldExists($col, 'departure_checklists')) {
                $this->forge->dropColumn('departure_checklists', $col);
            }
        }
    }
}
