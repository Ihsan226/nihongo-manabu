<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProfileFieldsToUsers extends Migration
{
    public function up(): void
    {
        if (!$this->db->tableExists('users')) {
            return;
        }

        $fields = [];
        if (!$this->db->fieldExists('avatar', 'users')) {
            $fields['avatar'] = ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true];
        }
        if (!$this->db->fieldExists('phone', 'users')) {
            $fields['phone'] = ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true];
        }
        if (!$this->db->fieldExists('target_goal', 'users')) {
            $fields['target_goal'] = ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true];
        }
        if (!$this->db->fieldExists('jlpt_target', 'users')) {
            $fields['jlpt_target'] = ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true];
        }
        if (!$this->db->fieldExists('bio', 'users')) {
            $fields['bio'] = ['type' => 'TEXT', 'null' => true];
        }

        if ($fields !== []) {
            $this->forge->addColumn('users', $fields);
        }
    }

    public function down(): void
    {
        if (!$this->db->tableExists('users')) {
            return;
        }
        foreach (['avatar', 'phone', 'target_goal', 'jlpt_target', 'bio'] as $col) {
            if ($this->db->fieldExists($col, 'users')) {
                $this->forge->dropColumn('users', $col);
            }
        }
    }
}
