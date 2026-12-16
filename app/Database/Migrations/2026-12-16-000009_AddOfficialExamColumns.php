<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOfficialExamColumns extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('jlpt_hasil_ujian')) {
            $fields = [];
            if (!$this->db->fieldExists('status', 'jlpt_hasil_ujian')) {
                $fields['status'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 80,
                    'default'    => 'SELESAI',
                    'after'      => 'lulus',
                ];
            }
            if (!$this->db->fieldExists('registration_number', 'jlpt_hasil_ujian')) {
                $fields['registration_number'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                    'after'      => 'status',
                ];
            }
            if (!$this->db->fieldExists('proctoring_log', 'jlpt_hasil_ujian')) {
                $fields['proctoring_log'] = [
                    'type'  => 'TEXT',
                    'null'  => true,
                    'after' => 'detail_jawaban',
                ];
            }
            if ($fields !== []) {
                $this->forge->addColumn('jlpt_hasil_ujian', $fields);
            }
        }
    }

    public function down(): void
    {
        if ($this->db->tableExists('jlpt_hasil_ujian')) {
            foreach (['status', 'registration_number', 'proctoring_log'] as $col) {
                if ($this->db->fieldExists($col, 'jlpt_hasil_ujian')) {
                    $this->forge->dropColumn('jlpt_hasil_ujian', $col);
                }
            }
        }
    }
}
