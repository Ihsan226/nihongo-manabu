<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpgradePartikelTables extends Migration
{
    public function up(): void
    {
        $tableAttrs = [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ];

        if ($this->db->tableExists('partikel')) {
            $this->db->query('ALTER TABLE `partikel` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $this->db->query('ALTER TABLE `partikel` MODIFY `partikel` VARCHAR(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL');

            $newCols = [
                'kategori'            => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true, 'after' => 'romaji'],
                'cara_baca'           => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'kategori'],
                'penjelasan_mendalam' => ['type' => 'TEXT', 'null' => true, 'after' => 'penjelasan'],
                'fungsi_pola'         => ['type' => 'LONGTEXT', 'null' => true, 'after' => 'pattern'],
                'perbandingan'        => ['type' => 'LONGTEXT', 'null' => true, 'after' => 'fungsi_pola'],
                'kesalahan_umum'      => ['type' => 'LONGTEXT', 'null' => true, 'after' => 'perbandingan'],
            ];

            foreach ($newCols as $name => $def) {
                if (!$this->db->fieldExists($name, 'partikel')) {
                    $this->forge->addColumn('partikel', [$name => $def]);
                }
            }
        }

        if (!$this->db->tableExists('partikel_contoh')) {
            $this->forge->addField([
                'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'partikel_id' => ['type' => 'INT', 'unsigned' => true],
                'jepang'      => ['type' => 'VARCHAR', 'constraint' => 255],
                'romaji'      => ['type' => 'VARCHAR', 'constraint' => 255],
                'arti'        => ['type' => 'VARCHAR', 'constraint' => 255],
                'catatan'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'urutan'      => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('partikel_id');
            $this->forge->addForeignKey('partikel_id', 'partikel', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('partikel_contoh', true, $tableAttrs);
        }

        if (!$this->db->tableExists('partikel_latihan')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'partikel_id'   => ['type' => 'INT', 'unsigned' => true],
                'pertanyaan'    => ['type' => 'VARCHAR', 'constraint' => 255],
                'pilihan'       => ['type' => 'TEXT'],
                'jawaban_benar' => ['type' => 'VARCHAR', 'constraint' => 30],
                'penjelasan'    => ['type' => 'TEXT'],
                'urutan'        => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('partikel_id');
            $this->forge->addForeignKey('partikel_id', 'partikel', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('partikel_latihan', true, $tableAttrs);
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('partikel_latihan', true);
        $this->forge->dropTable('partikel_contoh', true);

        foreach (['kategori', 'cara_baca', 'penjelasan_mendalam', 'fungsi_pola', 'perbandingan', 'kesalahan_umum'] as $col) {
            if ($this->db->fieldExists($col, 'partikel')) {
                $this->forge->dropColumn('partikel', $col);
            }
        }
    }
}
