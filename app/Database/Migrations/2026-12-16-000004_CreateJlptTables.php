<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateJlptTables extends Migration
{
    public function up(): void
    {
        $tableAttrs = [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ];

        // Tambahkan kolom jlpt_level pada tabel yang sudah ada untuk filter N5-N1
        foreach (['kanji', 'kosakata', 'partikel'] as $tbl) {
            if ($this->db->tableExists($tbl) && !$this->db->fieldExists('jlpt_level', $tbl)) {
                $this->forge->addColumn($tbl, [
                    'jlpt_level' => [
                        'type'       => 'ENUM',
                        'constraint' => ['N5', 'N4', 'N3', 'N2', 'N1'],
                        'default'    => 'N5',
                    ],
                ]);
            }
        }

        // 1. Kosakata JLPT (hasil API + lokal)
        if (!$this->db->tableExists('jlpt_kosakata')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'level'      => ['type' => 'ENUM', 'constraint' => ['N5', 'N4', 'N3', 'N2', 'N1'], 'default' => 'N5'],
                'word'       => ['type' => 'VARCHAR', 'constraint' => 120],
                'furigana'   => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'romaji'     => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'meaning'    => ['type' => 'VARCHAR', 'constraint' => 255],
                'source'     => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'local'],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['level', 'word']);
            $this->forge->createTable('jlpt_kosakata', true, $tableAttrs);
        }

        // 2. Kanji JLPT (hasil API + lokal)
        if (!$this->db->tableExists('jlpt_kanji')) {
            $this->forge->addField([
                'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'level'        => ['type' => 'ENUM', 'constraint' => ['N5', 'N4', 'N3', 'N2', 'N1'], 'default' => 'N5'],
                'karakter'     => ['type' => 'VARCHAR', 'constraint' => 10],
                'meanings'     => ['type' => 'VARCHAR', 'constraint' => 255],
                'readings_on'  => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'readings_kun' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'stroke_count' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'source'       => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'local'],
                'created_at'   => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['level', 'karakter'], 'uq_jlpt_kanji');
            $this->forge->createTable('jlpt_kanji', true, $tableAttrs);
        }

        // 3. Tata Bahasa (Bunpou)
        if (!$this->db->tableExists('jlpt_bunpou')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'level'         => ['type' => 'ENUM', 'constraint' => ['N5', 'N4', 'N3', 'N2', 'N1'], 'default' => 'N5'],
                'pola'          => ['type' => 'VARCHAR', 'constraint' => 150],
                'romaji'        => ['type' => 'VARCHAR', 'constraint' => 150],
                'makna'         => ['type' => 'VARCHAR', 'constraint' => 255],
                'penjelasan'    => ['type' => 'TEXT'],
                'contoh_jepang' => ['type' => 'VARCHAR', 'constraint' => 255],
                'contoh_romaji' => ['type' => 'VARCHAR', 'constraint' => 255],
                'contoh_arti'   => ['type' => 'VARCHAR', 'constraint' => 255],
                'urutan'        => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('level');
            $this->forge->createTable('jlpt_bunpou', true, $tableAttrs);
        }

        // 4. Membaca (Dokkai)
        if (!$this->db->tableExists('jlpt_dokkai')) {
            $this->forge->addField([
                'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'level'          => ['type' => 'ENUM', 'constraint' => ['N5', 'N4', 'N3', 'N2', 'N1'], 'default' => 'N5'],
                'judul'          => ['type' => 'VARCHAR', 'constraint' => 180],
                'teks_jepang'    => ['type' => 'TEXT'],
                'terjemahan'     => ['type' => 'TEXT'],
                'kosakata_sulit' => ['type' => 'TEXT', 'null' => true],
                'urutan'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('level');
            $this->forge->createTable('jlpt_dokkai', true, $tableAttrs);
        }

        // 5. Menyimak (Choukai)
        if (!$this->db->tableExists('jlpt_choukai')) {
            $this->forge->addField([
                'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'level'             => ['type' => 'ENUM', 'constraint' => ['N5', 'N4', 'N3', 'N2', 'N1'], 'default' => 'N5'],
                'judul'             => ['type' => 'VARCHAR', 'constraint' => 180],
                'audio_script'      => ['type' => 'TEXT'],
                'kecepatan_default' => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => '1.0'],
                'pertanyaan'        => ['type' => 'VARCHAR', 'constraint' => 255],
                'pilihan'           => ['type' => 'TEXT'],
                'jawaban_benar'     => ['type' => 'VARCHAR', 'constraint' => 150],
                'pembahasan'        => ['type' => 'TEXT'],
                'urutan'            => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('level');
            $this->forge->createTable('jlpt_choukai', true, $tableAttrs);
        }

        // 6. Bank Soal Ujian JLPT (Moji-Goi, Bunpou, Dokkai, Choukai)
        if (!$this->db->tableExists('jlpt_soal')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'level'         => ['type' => 'ENUM', 'constraint' => ['N5', 'N4', 'N3', 'N2', 'N1'], 'default' => 'N5'],
                'section'       => ['type' => 'ENUM', 'constraint' => ['moji_goi', 'bunpou', 'dokkai', 'choukai']],
                'topik'         => ['type' => 'VARCHAR', 'constraint' => 100],
                'dokkai_id'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'pertanyaan'    => ['type' => 'TEXT'],
                'pilihan'       => ['type' => 'TEXT'],
                'jawaban_benar' => ['type' => 'VARCHAR', 'constraint' => 150],
                'pembahasan'    => ['type' => 'TEXT'],
                'audio_script'  => ['type' => 'TEXT', 'null' => true],
                'urutan'        => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['level', 'section']);
            $this->forge->createTable('jlpt_soal', true, $tableAttrs);
        }

        // 7. Hasil Ujian & Simulasi JLPT
        if (!$this->db->tableExists('jlpt_hasil_ujian')) {
            $this->forge->addField([
                'id'                 => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'level'              => ['type' => 'ENUM', 'constraint' => ['N5', 'N4', 'N3', 'N2', 'N1'], 'default' => 'N5'],
                'mode'               => ['type' => 'ENUM', 'constraint' => ['simulasi', 'resmi'], 'default' => 'simulasi'],
                'skor_total'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'skor_moji_goi'      => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'skor_bunpou_dokkai' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'skor_choukai'       => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'lulus'              => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'durasi_detik'       => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'waktu_per_seksi'    => ['type' => 'TEXT', 'null' => true],
                'detail_jawaban'     => ['type' => 'LONGTEXT', 'null' => true],
                'created_at'         => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('level');
            $this->forge->createTable('jlpt_hasil_ujian', true, $tableAttrs);
        }

        // 8. Bank Jawaban Salah (Review Mistake)
        if (!$this->db->tableExists('jlpt_jawaban_salah')) {
            $this->forge->addField([
                'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'level'          => ['type' => 'ENUM', 'constraint' => ['N5', 'N4', 'N3', 'N2', 'N1'], 'default' => 'N5'],
                'section'        => ['type' => 'VARCHAR', 'constraint' => 30],
                'topik'          => ['type' => 'VARCHAR', 'constraint' => 100],
                'soal_id'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'pertanyaan'     => ['type' => 'TEXT'],
                'pilihan'        => ['type' => 'TEXT'],
                'jawaban_user'   => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
                'jawaban_benar'  => ['type' => 'VARCHAR', 'constraint' => 150],
                'pembahasan'     => ['type' => 'TEXT'],
                'audio_script'   => ['type' => 'TEXT', 'null' => true],
                'sudah_dikuasai' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'created_at'     => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['level', 'sudah_dikuasai']);
            $this->forge->createTable('jlpt_jawaban_salah', true, $tableAttrs);
        }
    }

    public function down(): void
    {
        foreach ([
            'jlpt_jawaban_salah',
            'jlpt_hasil_ujian',
            'jlpt_soal',
            'jlpt_choukai',
            'jlpt_dokkai',
            'jlpt_bunpou',
            'jlpt_kanji',
            'jlpt_kosakata',
        ] as $tbl) {
            $this->forge->dropTable($tbl, true);
        }

        foreach (['kanji', 'kosakata', 'partikel'] as $tbl) {
            if ($this->db->fieldExists('jlpt_level', $tbl)) {
                $this->forge->dropColumn($tbl, 'jlpt_level');
            }
        }
    }
}
