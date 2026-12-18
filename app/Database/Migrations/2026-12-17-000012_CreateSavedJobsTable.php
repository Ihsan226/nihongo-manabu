<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSavedJobsTable extends Migration
{
    public function up(): void
    {
        if (!$this->db->tableExists('saved_jobs')) {
            $this->forge->addField([
                'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'          => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'job_key'          => ['type' => 'VARCHAR', 'constraint' => 100],
                'job_payload_json' => ['type' => 'LONGTEXT'],
                'created_at'       => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['user_id', 'job_key'], 'uq_saved_user_job');
            $this->forge->createTable('saved_jobs', true, [
                'ENGINE'  => 'InnoDB',
                'CHARSET' => 'utf8mb4',
                'COLLATE' => 'utf8mb4_unicode_ci',
            ]);
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('saved_jobs', true);
    }
}
