<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DokkaiReadingSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        $readings = [
            [
                'level_jlpt' => 'N5',
                'title_jp'   => 'わたしのまいにち',
                'title_id'   => 'Keseharian Saya di Jepang',
                'category'   => 'Kehidupan Sehari-hari',
                'paragraphs_json' => json_encode([
                    [
                        ['jp' => 'わたし', 'kana' => 'わたし', 'romaji' => 'watashi', 'arti' => 'saya', 'vocab' => true],
                        ['jp' => 'は', 'kana' => 'は', 'romaji' => 'wa', 'arti' => 'partikel topik', 'vocab' => false],
                        ['jp' => '毎朝', 'kana' => 'まいあさ', 'romaji' => 'maiasa', 'arti' => 'setiap pagi', 'vocab' => true],
                        ['jp' => '六時', 'kana' => 'ろくじ', 'romaji' => 'rokuji', 'arti' => 'jam 6', 'vocab' => true],
                        ['jp' => 'に', 'kana' => 'に', 'romaji' => 'ni', 'arti' => 'pada (waktu)', 'vocab' => false],
                        ['jp' => '起きます', 'kana' => 'おきます', 'romaji' => 'okimasu', 'arti' => 'bangun tidur', 'vocab' => true],
                        ['jp' => '。', 'kana' => '', 'romaji' => '', 'arti' => '', 'vocab' => false],
                    ],
                    [
                        ['jp' => '朝ごはん', 'kana' => 'あさごはん', 'romaji' => 'asagohan', 'arti' => 'sarapan pagi', 'vocab' => true],
                        ['jp' => 'を', 'kana' => 'を', 'romaji' => 'o', 'arti' => 'partikel objek', 'vocab' => false],
                        ['jp' => '食べて', 'kana' => 'たべて', 'romaji' => 'tabete', 'arti' => 'makan lalu...', 'vocab' => true],
                        ['jp' => '、', 'kana' => '', 'romaji' => '', 'arti' => '', 'vocab' => false],
                        ['jp' => '電車', 'kana' => 'でんしゃ', 'romaji' => 'densha', 'arti' => 'kereta listrik', 'vocab' => true],
                        ['jp' => 'で', 'kana' => 'で', 'romaji' => 'de', 'arti' => 'dengan (alat transportasi)', 'vocab' => false],
                        ['jp' => '工場', 'kana' => 'こうじょう', 'romaji' => 'koujou', 'arti' => 'pabrik', 'vocab' => true],
                        ['jp' => 'へ', 'kana' => 'へ', 'romaji' => 'e', 'arti' => 'menuju ke', 'vocab' => false],
                        ['jp' => '行きます', 'kana' => 'いきます', 'romaji' => 'ikimasu', 'arti' => 'pergi', 'vocab' => true],
                        ['jp' => '。', 'kana' => '', 'romaji' => '', 'arti' => '', 'vocab' => false],
                    ],
                    [
                        ['jp' => '仕事', 'kana' => 'しごと', 'romaji' => 'shigoto', 'arti' => 'pekerjaan', 'vocab' => true],
                        ['jp' => 'は', 'kana' => 'は', 'romaji' => 'wa', 'arti' => 'partikel topik', 'vocab' => false],
                        ['jp' => '八時', 'kana' => 'はちじ', 'romaji' => 'hachiji', 'arti' => 'jam 8', 'vocab' => true],
                        ['jp' => 'から', 'kana' => 'から', 'romaji' => 'kara', 'arti' => 'mulai dari', 'vocab' => false],
                        ['jp' => '五時', 'kana' => 'ごじ', 'romaji' => 'goji', 'arti' => 'jam 5', 'vocab' => true],
                        ['jp' => 'までです', 'kana' => 'までです', 'romaji' => 'made desu', 'arti' => 'sampai', 'vocab' => false],
                        ['jp' => '。', 'kana' => '', 'romaji' => '', 'arti' => '', 'vocab' => false],
                    ],
                ], JSON_UNESCAPED_UNICODE),
                'vocabulary_json' => json_encode([
                    ['jp' => '毎朝', 'kana' => 'まいあさ', 'romaji' => 'maiasa', 'arti' => 'setiap pagi'],
                    ['jp' => '起きます', 'kana' => 'おきます', 'romaji' => 'okimasu', 'arti' => 'bangun tidur'],
                    ['jp' => '朝ごはん', 'kana' => 'あさごはん', 'romaji' => 'asagohan', 'arti' => 'sarapan pagi'],
                    ['jp' => '電車', 'kana' => 'でんしゃ', 'romaji' => 'densha', 'arti' => 'kereta listrik'],
                    ['jp' => '工場', 'kana' => 'こうじょう', 'romaji' => 'koujou', 'arti' => 'pabrik'],
                    ['jp' => '仕事', 'kana' => 'しごと', 'romaji' => 'shigoto', 'arti' => 'pekerjaan'],
                ], JSON_UNESCAPED_UNICODE),
                'created_at' => $now,
            ],
            [
                'level_jlpt' => 'N4',
                'title_jp'   => 'アルバイトと日本語の勉強',
                'title_id'   => 'Kerja Paruh Waktu dan Belajar Bahasa Jepang',
                'category'   => 'Kerja & Belajar',
                'paragraphs_json' => json_encode([
                    [
                        ['jp' => '来月', 'kana' => 'らいげつ', 'romaji' => 'raigetsu', 'arti' => 'bulan depan', 'vocab' => true],
                        ['jp' => 'から', 'kana' => 'から', 'romaji' => 'kara', 'arti' => 'mulai dari', 'vocab' => false],
                        ['jp' => 'コンビニ', 'kana' => 'こんびに', 'romaji' => 'konbini', 'arti' => 'minimarket', 'vocab' => true],
                        ['jp' => 'で', 'kana' => 'で', 'romaji' => 'de', 'arti' => 'di (tempat aktivitas)', 'vocab' => false],
                        ['jp' => '働く', 'kana' => 'はたらく', 'romaji' => 'hataraku', 'arti' => 'bekerja', 'vocab' => true],
                        ['jp' => '予定', 'kana' => 'よてい', 'romaji' => 'yotei', 'arti' => 'rencana / jadwal', 'vocab' => true],
                        ['jp' => 'です', 'kana' => 'です', 'romaji' => 'desu', 'arti' => 'kopula sopan', 'vocab' => false],
                        ['jp' => '。', 'kana' => '', 'romaji' => '', 'arti' => '', 'vocab' => false],
                    ],
                    [
                        ['jp' => 'お客様', 'kana' => 'おきゃくさま', 'romaji' => 'okyakusama', 'arti' => 'pelanggan / tamu (hormat)', 'vocab' => true],
                        ['jp' => 'と', 'kana' => 'と', 'romaji' => 'to', 'arti' => 'dengan', 'vocab' => false],
                        ['jp' => '話す', 'kana' => 'はなす', 'romaji' => 'hanasu', 'arti' => 'berbicara', 'vocab' => true],
                        ['jp' => 'ために', 'kana' => 'ために', 'romaji' => 'tame ni', 'arti' => 'demi / untuk', 'vocab' => true],
                        ['jp' => '、', 'kana' => '', 'romaji' => '', 'arti' => '', 'vocab' => false],
                        ['jp' => '敬語', 'kana' => 'けいご', 'romaji' => 'keigo', 'arti' => 'bahasa sopan (keigo)', 'vocab' => true],
                        ['jp' => 'を', 'kana' => 'を', 'romaji' => 'o', 'arti' => 'partikel objek', 'vocab' => false],
                        ['jp' => '練習', 'kana' => 'れんしゅう', 'romaji' => 'renshuu', 'arti' => 'latihan', 'vocab' => true],
                        ['jp' => 'しています', 'kana' => 'しています', 'romaji' => 'shite imasu', 'arti' => 'sedang melakukan', 'vocab' => false],
                        ['jp' => '。', 'kana' => '', 'romaji' => '', 'arti' => '', 'vocab' => false],
                    ],
                ], JSON_UNESCAPED_UNICODE),
                'vocabulary_json' => json_encode([
                    ['jp' => '来月', 'kana' => 'らいげつ', 'romaji' => 'raigetsu', 'arti' => 'bulan depan'],
                    ['jp' => '働く', 'kana' => 'はたらく', 'romaji' => 'hataraku', 'arti' => 'bekerja'],
                    ['jp' => '予定', 'kana' => 'よてい', 'romaji' => 'yotei', 'arti' => 'rencana'],
                    ['jp' => 'お客様', 'kana' => 'おきゃくさま', 'romaji' => 'okyakusama', 'arti' => 'pelanggan'],
                    ['jp' => '敬語', 'kana' => 'けいご', 'romaji' => 'keigo', 'arti' => 'bahasa hormat'],
                    ['jp' => '練習', 'kana' => 'れんしゅう', 'romaji' => 'renshuu', 'arti' => 'latihan'],
                ], JSON_UNESCAPED_UNICODE),
                'created_at' => $now,
            ],
            [
                'level_jlpt' => 'N3',
                'title_jp'   => '職場の安全と報連相',
                'title_id'   => 'Keselamatan Kerja dan Budaya Hou-Ren-Sou',
                'category'   => 'Budaya Kerja Jepang',
                'paragraphs_json' => json_encode([
                    [
                        ['jp' => '日本', 'kana' => 'にほん', 'romaji' => 'nihon', 'arti' => 'Jepang', 'vocab' => true],
                        ['jp' => 'の', 'kana' => 'の', 'romaji' => 'no', 'arti' => 'kepunyaan', 'vocab' => false],
                        ['jp' => '職場', 'kana' => 'しょくば', 'romaji' => 'shokuba', 'arti' => 'tempat kerja', 'vocab' => true],
                        ['jp' => 'では', 'kana' => 'では', 'romaji' => 'dewa', 'arti' => 'di / dalam konteks', 'vocab' => false],
                        ['jp' => '「報連相」', 'kana' => 'ほうれんそう', 'romaji' => 'hourensou', 'arti' => 'Lapor-Komunikasi-Konsultasi', 'vocab' => true],
                        ['jp' => 'が', 'kana' => 'が', 'romaji' => 'ga', 'arti' => 'partikel subjek', 'vocab' => false],
                        ['jp' => '非常に', 'kana' => 'ひじょうに', 'romaji' => 'hijou ni', 'arti' => 'sangat', 'vocab' => true],
                        ['jp' => '重視', 'kana' => 'じゅうし', 'romaji' => 'juushi', 'arti' => 'diutamakan / dipentingkan', 'vocab' => true],
                        ['jp' => 'されます', 'kana' => 'されます', 'romaji' => 'saremasu', 'arti' => 'dilakukan (pasif sopan)', 'vocab' => false],
                        ['jp' => '。', 'kana' => '', 'romaji' => '', 'arti' => '', 'vocab' => false],
                    ],
                    [
                        ['jp' => 'ミス', 'kana' => 'みす', 'romaji' => 'misu', 'arti' => 'kesalahan', 'vocab' => true],
                        ['jp' => 'や', 'kana' => 'や', 'romaji' => 'ya', 'arti' => 'dan lain-lain', 'vocab' => false],
                        ['jp' => '危険', 'kana' => 'きけん', 'romaji' => 'kiken', 'arti' => 'bahaya', 'vocab' => true],
                        ['jp' => 'を', 'kana' => 'を', 'romaji' => 'o', 'arti' => 'partikel objek', 'vocab' => false],
                        ['jp' => '発見', 'kana' => 'はっけん', 'romaji' => 'hakken', 'arti' => 'menemukan', 'vocab' => true],
                        ['jp' => 'したら', 'kana' => 'したら', 'romaji' => 'shitara', 'arti' => 'jika melakukan', 'vocab' => false],
                        ['jp' => '、', 'kana' => '', 'romaji' => '', 'arti' => '', 'vocab' => false],
                        ['jp' => 'すぐ', 'kana' => 'すぐ', 'romaji' => 'sugu', 'arti' => 'segera', 'vocab' => true],
                        ['jp' => '上司', 'kana' => 'じょうし', 'romaji' => 'joushi', 'arti' => 'atasan', 'vocab' => true],
                        ['jp' => 'に', 'kana' => 'に', 'romaji' => 'ni', 'arti' => 'kepada', 'vocab' => false],
                        ['jp' => '報告', 'kana' => 'ほうこく', 'romaji' => 'houkoku', 'arti' => 'laporan / melapor', 'vocab' => true],
                        ['jp' => 'しましょう', 'kana' => 'しましょう', 'romaji' => 'shimashou', 'arti' => 'mari lakukan', 'vocab' => false],
                        ['jp' => '。', 'kana' => '', 'romaji' => '', 'arti' => '', 'vocab' => false],
                    ],
                ], JSON_UNESCAPED_UNICODE),
                'vocabulary_json' => json_encode([
                    ['jp' => '職場', 'kana' => 'しょくば', 'romaji' => 'shokuba', 'arti' => 'tempat kerja'],
                    ['jp' => '報連相', 'kana' => 'ほうれんそう', 'romaji' => 'hourensou', 'arti' => 'Hou-Ren-Sou (Lapor, Komunikasi, Konsultasi)'],
                    ['jp' => '重視', 'kana' => 'じゅうし', 'romaji' => 'juushi', 'arti' => 'sangat dipentingkan'],
                    ['jp' => '危険', 'kana' => 'きけん', 'romaji' => 'kiken', 'arti' => 'bahaya'],
                    ['jp' => '発見', 'kana' => 'はっけん', 'romaji' => 'hakken', 'arti' => 'penemuan / menemukan'],
                    ['jp' => '上司', 'kana' => 'じょうし', 'romaji' => 'joushi', 'arti' => 'atasan'],
                    ['jp' => '報告', 'kana' => 'ほうこく', 'romaji' => 'houkoku', 'arti' => 'laporan'],
                ], JSON_UNESCAPED_UNICODE),
                'created_at' => $now,
            ],
        ];

        $existingCount = $this->db->table('dokkai_readings')->countAllResults();
        if ($existingCount === 0) {
            $this->db->table('dokkai_readings')->insertBatch($readings);
        }

        // Isi contoh pitch_accent untuk kosakata populer agar visualizer langsung terlihat
        $pitchExamples = [
            'ohayou'     => 'L-H-H-L',
            'konnichiwa' => 'L-H-H-H-H',
            'arigatou'   => 'L-H-L-L',
            'sumimasen'  => 'L-H-H-H-L',
            'tabemasu'   => 'L-H-H-L',
            'nomimasu'   => 'L-H-H-L',
            'ikimasu'    => 'L-H-H-L',
            'shigoto'    => 'L-H-H',
            'kaisha'     => 'L-H-H',
            'eki'        => 'H-L',
            'mizu'       => 'L-H',
            'gohan'      => 'H-L-L',
            'sensei'     => 'L-H-H-L',
            'tomodachi'  => 'L-H-H-H',
        ];
        foreach ($pitchExamples as $romaji => $pattern) {
            $this->db->table('kosakata')
                ->where('romaji', $romaji)
                ->where('pitch_accent IS NULL', null, false)
                ->update(['pitch_accent' => $pattern]);
        }
    }
}
