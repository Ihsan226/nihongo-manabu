<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpgradeRirekishoMultiDocs extends Migration
{
    public function up(): void
    {
        if (!$this->db->tableExists('user_rirekisho')) {
            return;
        }

        // Hapus unique key pada user_id agar 1 user bisa menyimpan banyak Rirekisho
        $indexes = $this->db->getIndexData('user_rirekisho');
        if (isset($indexes['uq_rirekisho_user'])) {
            $this->db->query('ALTER TABLE `user_rirekisho` ADD INDEX `idx_rirekisho_user` (`user_id`)');
            $this->db->query('ALTER TABLE `user_rirekisho` DROP INDEX `uq_rirekisho_user`');
        }

        $fields = [];
        if (!$this->db->fieldExists('judul_dokumen', 'user_rirekisho')) {
            $fields['judul_dokumen'] = [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'default'    => 'Rirekisho Utama',
                'after'      => 'user_id',
            ];
        }
        if (!$this->db->fieldExists('created_at', 'user_rirekisho')) {
            $fields['created_at'] = [
                'type'  => 'DATETIME',
                'null'  => true,
                'after' => 'permintaan_khusus',
            ];
        }
        if ($fields !== []) {
            $this->forge->addColumn('user_rirekisho', $fields);
        }
    }

    public function down(): void
    {
        if (!$this->db->tableExists('user_rirekisho')) {
            return;
        }
        foreach (['judul_dokumen', 'created_at'] as $col) {
            if ($this->db->fieldExists($col, 'user_rirekisho')) {
                $this->forge->dropColumn('user_rirekisho', $col);
            }
        }
    }
}
