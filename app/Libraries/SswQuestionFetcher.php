<?php

namespace App\Libraries;

use App\Models\SswModel;
use CodeIgniter\Database\BaseConnection;
use Config\Services;

/**
 * SswQuestionFetcher
 * Menarik variasi kosakata dan kalimat kerja dari Jisho, JLPT Vocab, dan Tatoeba APIs
 * dengan caching lokal, memadukannya dengan bank soal ssw_questions,
 * serta menghitung skor resmi JFT-Basic (10-250) dan Sektor SSW (0-100).
 */
class SswQuestionFetcher
{
    private BaseConnection $db;

    private const SECTOR_API_KEYWORDS = [
        'jft_basic'          => '仕事',
        'food_manufacturing' => '食品衛生',
        'food_service'       => '接客 外食',
        'kaigo'              => '介護',
        'manufacturing'      => '製造業 安全',
        'agriculture'        => '農業',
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
        $apiWords = $sector === 'jft_basic'
            ? $this->fetchJlptA2Words()
            : $this->fetchJishoWords($sector);
        foreach (array_slice($apiWords, 0, 6) as $aw) {
            $list[] = [
                'jp'   => $aw['word'],
                'furi' => $aw['furigana'],
                'arti' => $aw['meaning'] . ($sector === 'jft_basic' ? ' (JLPT Vocabulary API)' : ' (Jisho API)'),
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
        $packet = $this->buildOfficialExamPacket($sector);
        if ($sector === 'jft_basic') {
            $questions = [];
            foreach ($packet as $sectionQuestions) {
                shuffle($sectionQuestions);
                $questions = array_merge($questions, array_slice($sectionQuestions, 0, 5));
            }
            shuffle($questions);
            return $this->balanceAnswerPositions(array_slice($questions, 0, 20));
        }

        if ($sector === 'kaigo') {
            $skill = array_slice($packet['sesi_1'] ?? [], 0, 14);
            $nihongo = array_slice($packet['sesi_2'] ?? [], 0, 6);
            shuffle($skill);
            shuffle($nihongo);
            return $this->balanceAnswerPositions(array_merge($skill, $nihongo));
        }

        $questions = [];
        foreach ($packet as $sectionQuestions) {
            $questions = array_merge($questions, $sectionQuestions);
        }
        shuffle($questions);

        return $this->balanceAnswerPositions(array_slice($questions, 0, 20));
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
            $s1 = array_merge($bySection['moji_goi'] ?? [], $this->buildApiVocabQuestions($sector, 6));
            $s2 = $bySection['kaiwa_hyougen'] ?? [];
            $s3 = $bySection['choukai'] ?? [];
            $s4 = array_merge(
                $bySection['dokkai'] ?? [],
                $this->buildTatoebaQuestions($sector, 4)
            );

            if (count($s1) < 12) {
                $s1 = array_merge($s1, $this->buildLocalJftExtras('moji_goi', 12 - count($s1)));
            }
            if (count($s2) < 12) {
                $extraKaiwa = $this->buildLocalJftExtras('kaiwa_hyougen', 12 - count($s2));
                $s2 = array_merge($s2, $extraKaiwa);
            }
            if (count($s3) < 12) {
                $extraChoukai = $this->buildLocalJftExtras('choukai', 12 - count($s3));
                $s3 = array_merge($s3, $extraChoukai);
            }
            if (count($s4) < 12) {
                $extraDokkai = $this->buildLocalJftExtras('dokkai', 12 - count($s4));
                $s4 = array_merge($s4, $extraDokkai);
            }

            shuffle($s1);
            shuffle($s2);
            shuffle($s3);
            shuffle($s4);
            return [
                'sesi_1' => $this->balanceAnswerPositions(array_slice($s1, 0, 12)),
                'sesi_2' => $this->balanceAnswerPositions(array_slice($s2, 0, 12)),
                'sesi_3' => $this->balanceAnswerPositions(array_slice($s3, 0, 12)),
                'sesi_4' => $this->balanceAnswerPositions(array_slice($s4, 0, 12)),
            ];
        }

        if ($sector === 'kaigo') {
            // Komponen 1: Keterampilan Kaigo; Komponen 2: Kaigo Nihongo
            $allKaigo = array_merge($bySection['teori_k3'] ?? [], $bySection['studi_kasus'] ?? []);
            $comp1 = [];
            $comp2 = [];
            foreach ($allKaigo as $item) {
                if (stripos((string) $item['question_jp'], 'Kaigo Nihongo') !== false) {
                    $item['section_type'] = 'kaigo_nihongo';
                    $comp2[] = $item;
                } else {
                    $item['section_type'] = 'keterampilan_kaigo';
                    $comp1[] = $item;
                }
            }
            $comp2 = array_merge($comp2, $this->buildApiVocabQuestions($sector, 6, 'kaigo_nihongo'));
            shuffle($comp1);
            shuffle($comp2);

            return [
                'sesi_1' => $this->balanceAnswerPositions(array_slice($comp1, 0, 20)),
                'sesi_2' => $this->balanceAnswerPositions(array_slice($comp2, 0, 10)),
            ];
        }

        $s1 = array_merge($bySection['teori_k3'] ?? [], $this->buildApiVocabQuestions($sector, 3));
        $s2 = $bySection['studi_kasus'] ?? [];
        shuffle($s1);
        shuffle($s2);

        return [
            'sesi_1' => $this->balanceAnswerPositions(array_slice($s1, 0, 15)),
            'sesi_2' => $this->balanceAnswerPositions(array_slice($s2, 0, 13)),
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

        $sectorMeta = SswModel::SECTORS[$sector] ?? SswModel::SECTORS['jft_basic'];
        if ($sector === 'jft_basic') {
            $maxScore     = $sectorMeta['max_score'];
            $passingScore = $sectorMeta['passing_score'];
            $totalScore   = (int) round(10 + ($ratio * 240));
            $totalScore   = max(10, min(250, $totalScore));
        } else {
            $maxScore     = $sectorMeta['max_score'];
            $passingScore = $sectorMeta['passing_score'];
            $totalScore   = (int) round($ratio * 100);
            $totalScore   = max(0, min(100, $totalScore));
        }

        foreach ($sectionStats as &$st) {
            $secRatio = $st['max_w'] > 0 ? ($st['earned_w'] / $st['max_w']) : 0.0;
            $st['percent'] = (int) round($secRatio * 100);
        }
        unset($st);

        $isPassed = $totalScore >= $passingScore;
        foreach (($sectorMeta['component_passing_scores'] ?? []) as $component => $threshold) {
            $componentScore = (int) ($sectionStats[$component]['percent'] ?? 0);
            $isPassed = $isPassed && $componentScore >= (int) $threshold;
        }

        return [
            'total_score'    => $totalScore,
            'max_score'      => $maxScore,
            'passing_score'  => $passingScore,
            'is_passed'      => $isPassed,
            'section_scores' => $sectionStats,
            'component_passing_scores' => $sectorMeta['component_passing_scores'] ?? [],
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
     * Randomize distractors while distributing the correct answer position evenly.
     *
     * @param array<int, array<string, mixed>> $questions
     * @return array<int, array<string, mixed>>
     */
    private function balanceAnswerPositions(array $questions): array
    {
        $groups = [];
        foreach ($questions as $index => $question) {
            $options = array_values(array_unique((array) ($question['options'] ?? [])));
            $answerIndex = array_search((string) ($question['correct_answer'] ?? ''), $options, true);
            if ($answerIndex === false || count($options) < 2) {
                $questions[$index]['options'] = $options;
                continue;
            }
            $groups[count($options)][] = [$index, $options];
        }

        foreach ($groups as $optionCount => $items) {
            $positions = [];
            for ($i = 0; $i < count($items); $i++) {
                $positions[] = $i % $optionCount;
            }
            shuffle($positions);

            foreach ($items as $itemIndex => [$questionIndex, $options]) {
                $answer = (string) $questions[$questionIndex]['correct_answer'];
                $distractors = array_values(array_filter(
                    $options,
                    static fn($option): bool => (string) $option !== $answer
                ));
                shuffle($distractors);
                $position = $positions[$itemIndex];
                array_splice($distractors, $position, 0, [$answer]);
                $questions[$questionIndex]['options'] = $distractors;
            }
        }

        return $questions;
    }

    /**
     * Tarik kosakata kerja/industri dari Jisho API dengan cache lokal 6 jam.
     *
     * @return array<int, array<string, string>>
     */
    private function fetchJishoWords(string $sector): array
    {
        $cacheDir  = WRITEPATH . 'cache/';
        $cacheFile = $cacheDir . 'ssw_jisho_v2_' . $sector . '.json';

        if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < 21600) {
            $cached = json_decode((string) file_get_contents($cacheFile), true);
            if (is_array($cached) && $cached !== []) {
                return $cached;
            }
        }

        $keyword = self::SECTOR_API_KEYWORDS[$sector] ?? '日常生活';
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
                    $this->writeApiCache($cacheFile, $clean, 'Jisho');
                    return $clean;
                }
            } else {
                log_message('warning', 'Jisho SSW vocabulary API returned HTTP {status}', ['status' => $res->getStatusCode()]);
            }
        } catch (\Throwable $e) {
            log_message('warning', 'Jisho SSW vocabulary fetch failed: {message}', ['message' => $e->getMessage()]);
        }

        return [];
    }

    /**
     * Buat soal variasi kosakata dinamis dari hasil Jisho API (atau fallback tabel kosakata lokal).
     *
     * @return array<int, array<string, mixed>>
     */
    private function buildApiVocabQuestions(string $sector, int $count, ?string $forceSectionType = null): array
    {
        if ($sector === 'jft_basic') {
            $pool = $this->fetchJlptA2Words();
        } else {
            $pool = $this->fetchJishoWords($sector);
        }
        if (count($pool) < 4) {
            if ($sector === 'jft_basic') {
                $localRows = $this->db->table('jlpt_kosakata')
                    ->whereIn('level', ['N5', 'N4'])
                    ->orderBy('level', 'DESC')
                    ->limit(30)
                    ->get()
                    ->getResultArray();
                $pool = array_map(static fn($r) => [
                    'word'     => (string) ($r['word'] ?? ''),
                    'furigana' => (string) ($r['furigana'] ?? ''),
                    'meaning'  => (string) ($r['meaning'] ?? ''),
                ], $localRows);
            } else {
                $localRows = $this->db->table('kosakata')
                    ->whereIn('tema', ['kerja', 'mensetsu', 'makanan', 'kegiatan'])
                    ->orderBy('id', 'ASC')
                    ->limit(15)
                    ->get()
                    ->getResultArray();
                $pool = array_map(static fn($r) => [
                    'word'     => (string) (($r['kanji'] ?? '') ?: ($r['kata'] ?? '')),
                    'furigana' => (string) (($r['hiragana'] ?? '') ?: ($r['kata'] ?? '')),
                    'meaning'  => (string) ($r['arti'] ?? ''),
                ], $localRows);
            }
            $pool = array_values(array_filter($pool, static fn(array $item): bool => $item['word'] !== '' && $item['meaning'] !== ''));
        }

        if (count($pool) < 4) {
            return [];
        }

        shuffle($pool);
        $allMeanings = array_values(array_unique(array_column($pool, 'meaning')));
        $sectionType = $forceSectionType ?? ($sector === 'jft_basic' ? 'moji_goi' : 'teori_k3');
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

    /**
     * Add short Japanese reading questions from Tatoeba's public sentence API.
     *
     * @return array<int, array<string, mixed>>
     */
    private function buildTatoebaQuestions(string $sector, int $count): array
    {
        $pool = $this->fetchTatoebaSentences($sector);
        if (count($pool) < 4) {
            return [];
        }

        shuffle($pool);
        $meanings = array_values(array_unique(array_column($pool, 'meaning')));
        $questions = [];
        foreach (array_slice($pool, 0, $count) as $index => $item) {
            $distractors = array_values(array_diff($meanings, [$item['meaning']]));
            shuffle($distractors);
            $options = array_slice($distractors, 0, 3);
            if (count($options) < 3) {
                continue;
            }

            $options[] = $item['meaning'];
            $questions[] = [
                'id'                => 'tatoeba_' . $sector . '_' . $index . '_' . substr(md5($item['japanese']), 0, 5),
                'db_id'             => null,
                'sector'            => $sector,
                'section_type'      => 'dokkai',
                'question_jp'       => $item['japanese'],
                'furigana_hint'     => '',
                'question_id'       => 'Pilih arti kalimat Jepang di atas.',
                'image_scenario'    => 'Contoh kalimat Tatoeba',
                'options'           => $options,
                'correct_answer'    => $item['meaning'],
                'explanation'       => 'Terjemahan contoh kalimat dari Tatoeba #' . $item['source_id']
                    . ' (https://tatoeba.org/sentences/show/' . $item['source_id'] . '), oleh '
                    . ($item['author'] !== '' ? $item['author'] : 'kontributor Tatoeba')
                    . '; lisensi ' . ($item['license'] !== '' ? $item['license'] : 'CC BY 2.0 FR') . '.',
                'difficulty_weight' => 1.0,
            ];
        }

        return $questions;
    }

    /**
     * Retrieve cached Japanese sentences and their direct Indonesian translations.
     *
     * @return array<int, array{japanese:string,meaning:string,source_id:string,author:string,license:string}>
     */
    private function fetchTatoebaSentences(string $sector): array
    {
        $cacheDir = WRITEPATH . 'cache/';
        $cacheFile = $cacheDir . 'ssw_tatoeba_id_v2_' . $sector . '.json';
        if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < 21600) {
            $cached = json_decode((string) file_get_contents($cacheFile), true);
            if (is_array($cached)) {
                return $cached;
            }
        }

        $query = self::SECTOR_API_KEYWORDS[$sector] ?? '日常生活';
        $url = 'https://tatoeba.org/en/api_v0/search?' . http_build_query([
            'from' => 'jpn',
            'to' => 'ind',
            'trans_to' => 'ind',
            'trans_filter' => 'limit',
            'trans_link' => 'direct',
            'query' => $query,
        ]);

        try {
            $client = Services::curlrequest(['timeout' => 3, 'connect_timeout' => 2]);
            $response = $client->get($url, ['headers' => [
                'Accept' => 'application/json',
                'User-Agent' => 'NihongoManabu/1.0 educational language practice',
            ]]);
            if ($response->getStatusCode() !== 200) {
                log_message('warning', 'Tatoeba SSW sentence API returned HTTP {status}', ['status' => $response->getStatusCode()]);
                return [];
            }

            $payload = json_decode($response->getBody(), true);
            $sentences = [];
            foreach (($payload['results'] ?? []) as $result) {
                $japanese = trim((string) ($result['text'] ?? ''));
                $meaning = '';
                $translationGroups = $result['translations'] ?? [];
                $findEnglishTranslation = static function ($node) use (&$findEnglishTranslation, &$meaning): void {
                    if (!is_array($node) || $meaning !== '') {
                        return;
                    }
                    if (($node['lang'] ?? '') === 'ind' && !empty($node['text'])) {
                        $meaning = trim((string) $node['text']);
                        return;
                    }
                    foreach ($node as $child) {
                        $findEnglishTranslation($child);
                        if ($meaning !== '') {
                            return;
                        }
                    }
                };
                $findEnglishTranslation($translationGroups);
                if ($japanese !== '' && $meaning !== '') {
                    $sentences[] = [
                        'japanese' => $japanese,
                        'meaning' => $meaning,
                        'source_id' => (string) ($result['id'] ?? ''),
                        'author' => (string) ($result['user']['username'] ?? ''),
                        'license' => (string) ($result['license'] ?? ''),
                    ];
                }
            }

            if ($sentences !== []) {
                $this->writeApiCache($cacheFile, $sentences, 'Tatoeba');
            }
            return $sentences;
        } catch (\Throwable $e) {
            log_message('warning', 'Tatoeba SSW question fetch failed: {message}', ['message' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Tarik kosakata level N5-N4 (CEFR A2) dari JLPT Vocabulary API untuk JFT-Basic.
     *
     * @return array<int, array<string, string>>
     */
    private function fetchJlptA2Words(): array
    {
        $cacheDir  = WRITEPATH . 'cache/';
        $cacheFile = $cacheDir . 'ssw_jft_jlpt_n5_n4.json';
        if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < 21600) {
            $cached = json_decode((string) file_get_contents($cacheFile), true);
            if (is_array($cached) && $cached !== []) {
                return $cached;
            }
        }

        $clean = [];
        try {
            $client = Services::curlrequest(['timeout' => 3, 'connect_timeout' => 2]);
            foreach ([5, 4] as $level) {
                $res = $client->get('https://jlpt-vocab-api.vercel.app/api/words?level=' . $level . '&limit=15', ['headers' => ['Accept' => 'application/json']]);
                if ($res->getStatusCode() === 200) {
                    $json = json_decode($res->getBody(), true);
                    foreach (($json['words'] ?? (is_array($json) ? $json : [])) as $w) {
                        if (!empty($w['word']) && !empty($w['meaning'])) {
                            $clean[] = [
                                'word'     => (string) $w['word'],
                                'furigana' => (string) ($w['furigana'] ?? $w['word']),
                                'meaning'  => (string) $w['meaning'],
                            ];
                        }
                    }
                } else {
                    log_message('warning', 'JLPT vocabulary API level {level} returned HTTP {status}', [
                        'level' => $level,
                        'status' => $res->getStatusCode(),
                    ]);
                }
            }
        } catch (\Throwable $e) {
            log_message('warning', 'JLPT vocabulary API fetch failed: {message}', ['message' => $e->getMessage()]);
        }

        if ($clean !== []) {
            $this->writeApiCache($cacheFile, $clean, 'JLPT vocabulary');
        }

        return $clean;
    }

    /**
     * Store external API data locally; API questions remain usable if caching fails.
     *
     * @param array<int, array<string, string>> $data
     */
    private function writeApiCache(string $cacheFile, array $data, string $source): void
    {
        $cacheDir = dirname($cacheFile);
        if (!is_dir($cacheDir) && !mkdir($cacheDir, 0775, true) && !is_dir($cacheDir)) {
            log_message('warning', '{source} cache directory could not be created: {path}', [
                'source' => $source,
                'path' => $cacheDir,
            ]);
            return;
        }

        $encoded = json_encode($data, JSON_UNESCAPED_UNICODE);
        if (!is_string($encoded) || file_put_contents($cacheFile, $encoded) === false) {
            log_message('warning', '{source} API cache could not be written: {path}', [
                'source' => $source,
                'path' => $cacheFile,
            ]);
        }
    }

    /**
     * Lengkapi soal JFT-Basic dari bank soal JLPT N5-N4 lokal agar setiap bagian ~12 soal.
     *
     * @return array<int, array<string, mixed>>
     */
    private function buildLocalJftExtras(string $targetSection, int $needed): array
    {
        if ($needed <= 0) {
            return [];
        }

        $jlptSec = match ($targetSection) {
            'choukai'       => 'choukai',
            'dokkai'        => 'dokkai',
            'kaiwa_hyougen' => 'bunpou',
            default         => 'moji_goi',
        };

        $rows = $this->db->table('jlpt_soal')
            ->whereIn('level', ['N5', 'N4'])
            ->where('section', $jlptSec)
            ->limit($needed)
            ->get()
            ->getResultArray();

        $out = [];
        foreach ($rows as $r) {
            $opts = json_decode((string) ($r['pilihan'] ?? '[]'), true) ?: [];
            shuffle($opts);
            $out[] = [
                'id'                => 'jft_ext_' . $r['id'],
                'db_id'             => null,
                'sector'            => 'jft_basic',
                'section_type'      => $targetSection,
                'question_jp'       => $targetSection === 'choukai' ? 'Dengarkan audio berikut.' : $r['pertanyaan'],
                'furigana_hint'     => $r['topik'],
                'question_id'       => $targetSection === 'choukai' ? $r['pertanyaan'] : ('Pilih jawaban yang tepat: ' . $r['pertanyaan']),
                'image_scenario'    => $targetSection === 'choukai' ? ($r['audio_script'] ?: $r['pertanyaan']) : $r['topik'],
                'options'           => $opts,
                'correct_answer'    => $r['jawaban_benar'],
                'explanation'       => $r['pembahasan'],
                'difficulty_weight' => 1.1,
            ];
        }
        return $out;
    }
}
