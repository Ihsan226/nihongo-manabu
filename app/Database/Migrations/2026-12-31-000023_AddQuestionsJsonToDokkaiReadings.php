<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddQuestionsJsonToDokkaiReadings extends Migration
{
    public function up(): void
    {
        $table = 'dokkai_readings';
        if ($this->db->tableExists($table) && ! $this->db->fieldExists('questions_json', $table)) {
            $this->forge->addColumn($table, [
                'questions_json' => [
                    'type' => 'LONGTEXT',
                    'null' => true,
                    'after' => 'vocabulary_json',
                ],
            ]);
        }
    }

    public function down(): void
    {
        // Non-destructive: preserve existing dokkai readings and questions.
    }
}
