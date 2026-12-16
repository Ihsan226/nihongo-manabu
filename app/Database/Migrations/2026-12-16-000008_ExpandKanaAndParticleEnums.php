<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ExpandKanaAndParticleEnums extends Migration
{
    public function up(): void
    {
        foreach (['hiragana', 'katakana'] as $tbl) {
            if ($this->db->tableExists($tbl)) {
                $this->db->query("ALTER TABLE `{$tbl}` MODIFY `kategori` ENUM('dasar','dakuten','yoon','ekstensi') NOT NULL DEFAULT 'dasar'");
            }
        }

        if ($this->db->tableExists('partikel')) {
            $this->db->query("ALTER TABLE `partikel` MODIFY `partikel` VARCHAR(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL");
            $this->db->query("ALTER TABLE `partikel` MODIFY `romaji` VARCHAR(60) NOT NULL");
        }
    }

    public function down(): void
    {
        foreach (['hiragana', 'katakana'] as $tbl) {
            if ($this->db->tableExists($tbl)) {
                $this->db->query("ALTER TABLE `{$tbl}` MODIFY `kategori` ENUM('dasar','dakuten','yoon') NOT NULL DEFAULT 'dasar'");
            }
        }
    }
}
