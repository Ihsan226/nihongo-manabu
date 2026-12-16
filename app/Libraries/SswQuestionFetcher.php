<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Services;

/**
 * SswQuestionFetcher
 * Menarik variasi kosakata kerja & istilah teknis dari Jisho API / JLPT Vocab API
 * dengan caching lokal, memadukannya dengan bank soal ssw_questions,
 * serta menghitung skor resmi JFT-Basic (10-250) dan Sektor SSW (0-100).
 */
class SswQuestionFetcher
{
    private BaseConnection $db;

    private const SECTOR_API_KEYWORDS = [
        'jft_basic'          => 'workplace',
        'food_manufacturing' => 'hygiene',
        'food_service'       => 'restaurant',
        'kaigo'              => 'nursing',
        'manufacturing'      => 'factory',
        'agriculture'        => 'agriculture',
    ];

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    /**
     * Glosarium istilah teknis wajib per sektor (termasuk hasil API jika tersedia).
     *
     * @return array<int, array<string, string>>
     */
    public function getSectorGlossary(string $sector): array
    {
        $curated = [
            'jft_basic' => [
                ['jp' => '安全第一', 'furi' => 'あんぜんだいいち', 'arti' => 'Keselamatan nomor satu'],
                ['jp' => '報告・連絡・相談', 'furi' => 'ほうこく・れんらく・そうだん', 'arti' => 'Lapor, komunikasi, konsultasi (Hou-Ren-Sou)'],
                ['jp' => '立入禁止', 'furi' => 'たちいりきんし', 'arti' => 'Dilarang masuk'],
                ['jp' => '非常口', 'furi' => 'ひじょうぐち', 'arti' => 'Pintu darurat'],
                ['jp' => '締切', 'furi' => 'しめきり', 'arti' => 'Batas waktu / deadline'],
                ['jp' => '故障', 'furi' => 'こしょう', 'arti' => 'Kerusakan mesin'],
                ['jp' => '消毒', 'furi' => 'しょうどく', 'arti' => 'Disinfeksi / sterilisasi'],
                ['jp' => '残業', 'furi' => 'ざんぎょう', 'arti' => 'Lembur kerja'],
            ],
            'food_manufacturing' => [
                ['jp' => '異物混入', 'furi' => 'いぶつこんにゅう', 'arti' => 'Kontaminasi benda asing (rambut, logam, plastik)'],
                ['jp' => '交差汚染', 'furi' => 'こうさおせん', 'arti' => 'Kontaminasi silang antar bahan'],
                ['jp' => '加熱殺菌', 'furi' => 'かねつさっきん', 'arti' => 'Sterilisasi pemanasan (≥75°C / 1 menit)'],
                ['jp' => '先入れ先出し', 'furi' => 'さきいれさきだし', 'arti' => 'FIFO (masuk pertama, keluar pertama)'],
                ['jp' => '消費期限', 'furi' => 'しょうひきげん', 'arti' => 'Batas aman konsumsi'],
                ['jp' => '賞味期限', 'furi' => 'しょうみきげん', 'arti' => 'Batas kualitas/rasa terbaik'],
                ['jp' => '金属探知機', 'furi' => 'きんぞくたんちき', 'arti' => 'Detektor logam (Metal Detector)'],
                ['jp' => '粘着ローラー', 'furi' => 'ねんちゃくろーらー', 'arti' => 'Rol perekat pembersih seragam'],
            ],
            'food_service' => [
                ['jp' => 'いらっしゃいませ', 'furi' => 'いらっしゃいませ', 'arti' => 'Selamat datang (salam tamu masuk)'],
                ['jp' => 'お待たせいたしました', 'furi' => 'おまたせいたしました', 'arti' => 'Terima kasih telah menunggu'],
                ['jp' => '下膳・バッシング', 'furi' => 'げぜん・ばっしんぐ', 'arti' => 'Mengangkat piring kotor dari meja'],
                ['jp' => '復唱', 'furi' => 'ふくしょう', 'arti' => 'Mengulang kembali pesanan untuk konfirmasi'],
                ['jp' => 'お冷', 'furi' => 'おひや', 'arti' => 'Air putih dingin'],
                ['jp' => '領収書', 'furi' => 'りょうしゅうしょ', 'arti' => 'Kuitansi resmi'],
                ['jp' => '危険温度帯', 'furi' => 'きけんおんどたい', 'arti' => 'Zona suhu berbahaya bakteri (10–60°C)'],
                ['jp' => '元栓', 'furi' => 'もとせん', 'arti' => 'Katup utama gas/air'],
            ],
            'kaigo' => [
                ['jp' => '介護', 'furi' => 'かいご', 'arti' => 'Perawatan lansia'],
                ['jp' => '車いす', 'furi' => 'くるまいす', 'arti' => 'Kursi roda'],
                ['jp' => '移乗介助', 'furi' => 'いじょうかいじょ', 'arti' => 'Bantuan berpindah (misal tempat tidur ke kursi roda)'],
                ['jp' => '脱健着患', 'furi' => 'だっけんちゃくけん', 'arti' => 'Lepas sisi sehat dulu, pakai sisi sakit dulu'],
                ['jp' => '誤嚥', 'furi' => 'ごえん', 'arti' => 'Tersedak masuk saluran napas'],
                ['jp' => '褥瘡', 'furi' => 'じょくそう', 'arti' => 'Luka tekan / dekubitus'],
                ['jp' => '排泄', 'furi' => 'はいせつ', 'arti' => 'Buang air / eliminasi'],
                ['jp' => 'ヒヤリハット', 'furi' => 'ひやりはっと', 'arti' => 'Kejadian nyaris celaka'],
            ],
            'manufacturing' => [
                ['jp' => '指差し呼称', 'furi' => 'ゆびさしこしょう', 'arti' => 'Cek tunjuk & ucap "Yoshi!"'],
                ['jp' => '危険予知（KY）', 'furi' => 'きけんよち', 'arti' => 'Prediksi potensi bahaya sebelum kerja'],
                ['jp' => '安全靴', 'furi' => 'あんぜんぐつ', 'arti' => 'Sepatu keselamatan berujung baja'],
                ['jp' => '保護メガネ', 'furi' => 'ほごめがね', 'arti' => 'Kacamata pelindung / goggles'],
                ['jp' => '軍手禁止', 'furi' => 'ぐんてきんし', 'arti' => 'Dilarang memakai sarung tangan kain (mesin berputar)'],
                ['jp' => 'ノギス', 'furi' => 'のぎす', 'arti' => 'Jangka sorong (Vernier Caliper)'],
                ['jp' => '不良品（NG品）', 'furi' => 'ふりょうひん', 'arti' => 'Produk cacat / tidak lolos standar'],
                ['jp' => '局所排気装置', 'furi' => 'きょくしょはいきそうち', 'arti' => 'Sistem ventilasi pembuangan lokal'],
            ],
            'agriculture' => [
                ['jp' => '農薬', 'furi' => 'のうやく', 'arti' => 'Pestisida / obat tanaman'],
                ['jp' => '追肥', 'furi' => 'ついひ', 'arti' => 'Pemupukan susulan'],
                ['jp' => '間引き', 'furi' => 'まびき', 'arti' => 'Penjarangan bibit'],
                ['jp' => '連作障害', 'furi' => 'れんさくしょうがい', 'arti' => 'Gangguan tanam berulang di lahan sama'],
                ['jp' => '輪作', 'furi' => 'りんさく', 'arti' => 'Rotasi tanaman'],
                ['jp' => '踏込消毒槽', 'furi' => 'ふみこみしょうどくそう', 'arti' => 'Bak disinfektan sepatu kandang'],
                ['jp' => '予冷', 'furi' => 'よれい', 'arti' => 'Pendinginan awal pascapanen'],
                ['jp' => '刈払機', 'furi' => 'かりはらいき', 'arti' => 'Mesin pemotong rumput gendong'],
            ],
        ];

        $list = $curated[$sector] ?? $curated['jft_basic'];
        $apiWords = $this->fetchJishoWords($sector);
        foreach (array_slice($apiWords, 0, 6) as $aw) {
            $list[] = [
                'jp'   => $aw['word'],
                'furi' => $aw['furigana'],
                'arti' => $aw['meaning'] . ' (Jisho API)',
            ];
        }

        return $list;
    }

    /**
     * Paket Simulasi Santai: 20 soal campuran sektor pilihan.
     *
     * @return array<int, array<string, mixed>>
     */
    public function buildSimulationPacket(string $sector): array
    {
        $dbRows = $this->db->table('ssw_questions')
            ->where('sector', $sector)
            ->orderBy('urutan', 'ASC')
            ->get()
            ->getResultArray();

        $questions = array_map([$this, 'formatDbQuestion'], $dbRows);
        $apiExtras = $this->buildApiVocabQuestions($sector, 4);
        $merged    = array_merge($questions, $apiExtras);
        shuffle($merged);

        return array_slice($merged, 0, 20);
    }

    /**
     * Paket Ujian Resmi SSW:
     * - jft_basic: 4 sesi (moji_goi, kaiwa_hyougen, choukai, dokkai)
     * - sektor keterampilan: 2 sesi (teori_k3, studi_kasus)
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public function buildOfficialExamPacket(string $sector): array
    {
        $dbRows = $this->db->table('ssw_questions')
            ->where('sector', $sector)
            ->orderBy('urutan', 'ASC')
            ->get()
            ->getResultArray();

        $bySection = [];
        foreach ($dbRows as $r) {
            $formatted = $this->formatDbQuestion($r);
            $bySection[$r['section_type']][] = $formatted;
        }

        if ($sector === 'jft_basic') {
            $s1 = array_merge($bySection['moji_goi'] ?? [], $this->buildApiVocabQuestions($sector, 4));
            $s2 = $bySection['kaiwa_hyougen'] ?? [];
            $s3 = $bySection['choukai'] ?? [];
            $s4 = $bySection['dokkai'] ?? [];
            shuffle($s1);
            shuffle($s2);
            shuffle($s3);
            shuffle($s4);
            return [
                'sesi_1' => array_slice($s1, 0, 10),
                'sesi_2' => array_slice($s2, 0, 8),
                'sesi_3' => array_slice($s3, 0, 6),
                'sesi_4' => array_slice($s4, 0, 6),
            ];
        }

        $s1 = array_merge($bySection['teori_k3'] ?? [], $this->buildApiVocabQuestions($sector, 3));
        $s2 = $bySection['studi_kasus'] ?? [];
        shuffle($s1);
        shuffle($s2);

        return [
            'sesi_1' => array_slice($s1, 0, 15),
            'sesi_2' => array_slice($s2, 0, 13),
        ];
    }

    /**
     * Evaluasi hasil ujian:
     * - JFT-Basic: Scaled Score 10 - 250 (Lulus >= 200)
     * - Sektor Keterampilan: Skor 0 - 100 (Lulus >= 65)
     *
     * @param array<int, array<string, mixed>> $questions
     * @param array<string, string> $answers
     * @return array<string, mixed>
     */
    public function evaluateExam(string $sector, array $questions, array $answers): array
    {
        $sectionStats = [];
        $earnedWeight = 0.0;
        $maxWeight    = 0.0;
        $detailList   = [];
        $mistakes     = [];

        foreach ($questions as $q) {
            $qid     = (string) $q['id'];
            $sec     = (string) $q['section_type'];
            $weight  = (float) ($q['difficulty_weight'] ?? 1.0);
            $userAns = trim((string) ($answers[$qid] ?? ''));
            $isOk    = $userAns !== '' && $userAns === (string) $q['correct_answer'];

            if (!isset($sectionStats[$sec])) {
                $sectionStats[$sec] = ['correct' => 0, 'total' => 0, 'earned_w' => 0.0, 'max_w' => 0.0];
            }
            $sectionStats[$sec]['total']++;
            $sectionStats[$sec]['max_w'] += $weight;
            $maxWeight += $weight;

            if ($isOk) {
                $sectionStats[$sec]['correct']++;
                $sectionStats[$sec]['earned_w'] += $weight;
                $earnedWeight += $weight;
            } else {
                $mistakes[] = $q + ['user_answer' => $userAns !== '' ? $userAns : '(Tidak dijawab)'];
            }

            $detailList[] = [
                'id'             => $qid,
                'section_type'   => $sec,
                'question_jp'    => $q['question_jp'],
                'question_id'    => $q['question_id'],
                'options'        => $q['options'],
                'user_answer'    => $userAns !== '' ? $userAns : '(Tidak dijawab)',
                'correct_answer' => $q['correct_answer'],
                'is_correct'     => $isOk,
                'explanation'    => $q['explanation'],
            ];
        }

        $ratio = $maxWeight > 0 ? ($earnedWeight / $maxWeight) : 0.0;

        if ($sector === 'jft_basic') {
            $maxScore     = 250;
            $passingScore = 200;
            // JFT-Basic official range 10..250
            $totalScore   = (int) round(10 + ($ratio * 240));
            $totalScore   = max(10, min(250, $totalScore));
        } else {
            $maxScore     = 100;
            $passingScore = 65;
            $totalScore   = (int) round($ratio * 100);
            $totalScore   = max(0, min(100, $totalScore));
        }

        foreach ($sectionStats as $secKey => &$st) {
            $secRatio = $st['max_w'] > 0 ? ($st['earned_w'] / $st['max_w']) : 0.0;
            $st['percent'] = (int) round($secRatio * 100);
        }
        unset($st);

        return [
            'total_score'    => $totalScore,
            'max_score'      => $maxScore,
            'passing_score'  => $passingScore,
            'is_passed'      => $totalScore >= $passingScore,
            'section_scores' => $sectionStats,
            'detail_list'    => $detailList,
            'mistakes'       => $mistakes,
        ];
    }

    private function formatDbQuestion(array $r): array
    {
        $options = json_decode((string) ($r['options_json'] ?? '[]'), true) ?: [];
        shuffle($options);

        return [
            'id'                => 'ssw_' . $r['id'],
            'db_id'             => (int) $r['id'],
            'sector'            => $r['sector'],
            'section_type'      => $r['section_type'],
            'question_jp'       => $r['question_jp'],
            'furigana_hint'     => $r['furigana_hint'],
            'question_id'       => $r['question_id'],
            'image_scenario'    => $r['image_scenario'],
            'options'           => $options,
            'correct_answer'    => $r['correct_answer'],
            'explanation'       => $r['explanation'],
            'difficulty_weight' => (float) ($r['difficulty_weight'] ?? 1.0),
        ];
    }

    /**
     * Tarik kosakata kerja/industri dari Jisho API dengan cache lokal 6 jam.
     *
     * @return array<int, array<string, string>>
     */
    private function fetchJishoWords(string $sector): array
    {
        $cacheDir  = WRITEPATH . 'cache/';
        $cacheFile = $cacheDir . 'ssw_jisho_' . $sector . '.json';

        if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < 21600) {
            $cached = json_decode((string) file_get_contents($cacheFile), true);
            if (is_array($cached) && $cached !== []) {
                return $cached;
            }
        }

        $keyword = self::SECTOR_API_KEYWORDS[$sector] ?? 'workplace';
        $url     = 'https://jisho.org/api/v1/search/words?keyword=' . urlencode($keyword);

        try {
            $client = Services::curlrequest(['timeout' => 3, 'connect_timeout' => 2]);
            $res    = $client->get($url, ['headers' => ['Accept' => 'application/json']]);
            if ($res->getStatusCode() === 200) {
                $json  = json_decode($res->getBody(), true);
                $items = $json['data'] ?? [];
                $clean = [];
                foreach (array_slice($items, 0, 12) as $item) {
                    $jpInfo  = $item['japanese'][0] ?? [];
                    $senses  = $item['senses'][0]['english_definitions'] ?? [];
                    $word    = (string) ($jpInfo['word'] ?? $jpInfo['reading'] ?? '');
                    $reading = (string) ($jpInfo['reading'] ?? $word);
                    $meaning = implode(', ', array_slice($senses, 0, 2));
                    if ($word !== '' && $meaning !== '') {
                        $clean[] = [
                            'word'     => $word,
                            'furigana' => $reading,
                            'meaning'  => $meaning,
                        ];
                    }
                }
                if ($clean !== []) {
                    if (!is_dir($cacheDir)) {
                        @mkdir($cacheDir, 0775, true);
                    }
                    @file_put_contents($cacheFile, json_encode($clean, JSON_UNESCAPED_UNICODE));
                    return $clean;
                }
            }
        } catch (\Throwable $e) {
            // Fallback ke bank lokal jika offline
        }

        return [];
    }

    /**
     * Buat soal variasi kosakata dinamis dari hasil Jisho API (atau fallback tabel kosakata lokal).
     *
     * @return array<int, array<string, mixed>>
     */
    private function buildApiVocabQuestions(string $sector, int $count): array
    {
        $pool = $this->fetchJishoWords($sector);
        if (count($pool) < 4) {
            $localRows = $this->db->table('kosakata')
                ->whereIn('tema', ['kerja', 'mensetsu', 'makanan', 'kegiatan'])
                ->orderBy('id', 'ASC')
                ->limit(15)
                ->get()
                ->getResultArray();
            $pool = array_map(static fn($r) => [
                'word'     => (string) ($r['kanji'] ?: $r['kata']),
                'furigana' => (string) $r['hiragana'],
                'meaning'  => (string) $r['arti'],
            ], $localRows);
        }

        if (count($pool) < 4) {
            return [];
        }

        shuffle($pool);
        $allMeanings = array_values(array_unique(array_column($pool, 'meaning')));
        $sectionType = $sector === 'jft_basic' ? 'moji_goi' : 'teori_k3';
        $generated   = [];

        foreach (array_slice($pool, 0, $count) as $idx => $item) {
            $correct     = $item['meaning'];
            $distractors = array_values(array_diff($allMeanings, [$correct]));
            shuffle($distractors);
            $choices     = array_slice($distractors, 0, 3);
            if (count($choices) < 3) {
                continue;
            }
            $choices[] = $correct;
            shuffle($choices);

            $generated[] = [
                'id'                => "api_ssw_{$sector}_{$idx}_" . substr(md5($item['word']), 0, 5),
                'db_id'             => null,
                'sector'            => $sector,
                'section_type'      => $sectionType,
                'question_jp'       => "Istilah kerja 「{$item['word']}」 ({$item['furigana']})",
                'furigana_hint'     => $item['furigana'],
                'question_id'       => "Apa makna istilah lapangan 「{$item['word']}」?",
                'image_scenario'    => 'Variasi Kosakata Dinamis SSW',
                'options'           => $choices,
                'correct_answer'    => $correct,
                'explanation'       => "「{$item['word']}」 ({$item['furigana']}) bermakna \"{$correct}\".",
                'difficulty_weight' => 1.05,
            ];
        }

        return $generated;
    }
}
