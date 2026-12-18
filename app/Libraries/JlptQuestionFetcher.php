<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Services;

/**
 * JlptQuestionFetcher
 * Menghasilkan paket soal Ujian Resmi JLPT (45-55 soal terstruktur)
 * dengan menggabungkan API publik JLPT + bank soal & kosakata/kanji/bunpou lokal,
 * serta menghitung Scaled Score resmi JLPT (0-180 + kijunten >= 19/60 per seksi).
 */
class JlptQuestionFetcher
{
    private BaseConnection $db;

    private const LEVEL_TO_NUM = [
        'N5' => 5,
        'N4' => 4,
        'N3' => 3,
        'N2' => 2,
        'N1' => 1,
    ];

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    /**
     * Ambil paket soal Ujian Resmi JLPT terstruktur dalam 3 sesi:
     * - Sesi 1: Moji-Goi (20 soal)
     * - Sesi 2: Bunpou & Dokkai (18-20 soal)
     * - Sesi 3: Choukai (10-12 soal)
     * Total: 48-52 soal per paket ujian resmi.
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public function buildOfficialExamPacket(string $level): array
    {
        $level = strtoupper(trim($level));
        if (!isset(self::LEVEL_TO_NUM[$level])) {
            $level = 'N5';
        }

        // 1. Sesi 1: Moji-Goi (20 soal = DB soal + API/Lokal vocab & kanji)
        $mojiQuestions = $this->buildMojiGoiQuestions($level, 20);

        // 2. Sesi 2: Bunpou (14) + Dokkai (4-6) = 18-20 soal
        $bunpouQuestions = $this->buildBunpouQuestions($level, 14);
        $dokkaiQuestions = $this->buildDokkaiQuestions($level);
        $sesi2Questions  = array_merge($bunpouQuestions, $dokkaiQuestions);

        // 3. Sesi 3: Choukai (10 soal)
        $choukaiQuestions = $this->buildChoukaiQuestions($level, 10);

        $randomize = static function (array $list): array {
            foreach ($list as &$item) {
                if (!empty($item['pilihan_list']) && is_array($item['pilihan_list'])) {
                    shuffle($item['pilihan_list']);
                }
            }
            unset($item);
            shuffle($list);
            return $list;
        };

        // N2 & N1 menggunakan 2 sesi gabungan (Sesi 1: Moji-Goi + Bunpou + Dokkai; Sesi 2: Choukai)
        if (in_array($level, ['N2', 'N1'], true)) {
            $sesi1Combined = array_merge(
                $randomize($mojiQuestions),
                $randomize($bunpouQuestions),
                $randomize($dokkaiQuestions)
            );
            return [
                'sesi_1' => $sesi1Combined,
                'sesi_2' => $randomize($choukaiQuestions),
            ];
        }

        // N5, N4, N3 menggunakan 3 sesi terpisah
        return [
            'sesi_1' => $randomize($mojiQuestions),
            'sesi_2' => $randomize($sesi2Questions),
            'sesi_3' => $randomize($choukaiQuestions),
        ];
    }

    /**
     * Hitung Scaled Score JLPT (IRT-style weighted difficulty scaling):
     * - Bagian 1: Moji-Goi & Bunpou (0 - 60)
     * - Bagian 2: Dokkai (0 - 60)
     * - Bagian 3: Choukai (0 - 60)
     * Total: 0 - 180.
     *
     * @param array<int, array<string, mixed>> $questions
     * @param array<string, string> $answers
     * @param array<string, mixed> $rules
     * @return array<string, mixed>
     */
    public function evaluateScaledScore(array $questions, array $answers, array $rules): array
    {
        $buckets = [
            'moji_bunpou' => ['earned_weight' => 0.0, 'max_weight' => 0.0, 'correct' => 0, 'total' => 0],
            'dokkai'      => ['earned_weight' => 0.0, 'max_weight' => 0.0, 'correct' => 0, 'total' => 0],
            'choukai'     => ['earned_weight' => 0.0, 'max_weight' => 0.0, 'correct' => 0, 'total' => 0],
        ];

        $secStats = [
            'moji_goi' => ['correct' => 0, 'total' => 0],
            'bunpou'   => ['correct' => 0, 'total' => 0],
            'dokkai'   => ['correct' => 0, 'total' => 0],
            'choukai'  => ['correct' => 0, 'total' => 0],
        ];

        $detailList = [];
        $mistakes   = [];

        foreach ($questions as $q) {
            $qid     = (string) $q['id'];
            $sec     = (string) ($q['section'] ?? 'moji_goi');
            $weight  = (float) ($q['difficulty_weight'] ?? 1.0);
            $userAns = trim((string) ($answers[$qid] ?? ''));
            $isOk    = $userAns !== '' && $userAns === (string) $q['jawaban_benar'];

            if (isset($secStats[$sec])) {
                $secStats[$sec]['total']++;
                if ($isOk) {
                    $secStats[$sec]['correct']++;
                }
            }

            $bucketKey = match ($sec) {
                'dokkai'  => 'dokkai',
                'choukai' => 'choukai',
                default   => 'moji_bunpou',
            };

            $buckets[$bucketKey]['total']++;
            $buckets[$bucketKey]['max_weight'] += $weight;
            if ($isOk) {
                $buckets[$bucketKey]['correct']++;
                $buckets[$bucketKey]['earned_weight'] += $weight;
            } else {
                $mistakes[] = $q + ['jawaban_user' => $userAns !== '' ? $userAns : '(Tidak dijawab)'];
            }

            $detailList[] = [
                'soal_id'       => $qid,
                'section'       => $sec,
                'topik'         => (string) ($q['topik'] ?? ''),
                'pertanyaan'    => (string) $q['pertanyaan'],
                'pilihan'       => $q['pilihan_list'] ?? [],
                'jawaban_user'  => $userAns !== '' ? $userAns : '(Tidak dijawab)',
                'jawaban_benar' => (string) $q['jawaban_benar'],
                'is_correct'    => $isOk,
                'pembahasan'    => (string) ($q['pembahasan'] ?? ''),
                'weight'        => $weight,
            ];
        }

        // IRT-style non-linear logistic scaling (0 - 60 per bagian)
        $scaleSection = static function (array $b): int {
            if ($b['max_weight'] <= 0) {
                return 0;
            }
            $ratio = $b['earned_weight'] / $b['max_weight'];
            if ($ratio <= 0.0) {
                return 0;
            }
            if ($ratio >= 1.0) {
                return 60;
            }
            // Kurva S-curve ringan untuk meniru penskalaan IRT JLPT
            $adjusted = 0.85 * $ratio + 0.15 * pow($ratio, 1.25);
            return max(0, min(60, (int) round($adjusted * 60)));
        };

        $skorMojiBunpou = $scaleSection($buckets['moji_bunpou']);
        $skorDokkai     = $scaleSection($buckets['dokkai']);
        $skorChoukai    = $scaleSection($buckets['choukai']);
        $skorTotal      = $skorMojiBunpou + $skorDokkai + $skorChoukai;

        $kijunten = (int) ($rules['kijunten'] ?? 19);
        $passTotal = (int) ($rules['pass_total'] ?? 80);

        $lulus = ($skorTotal >= $passTotal)
            && ($skorMojiBunpou >= $kijunten)
            && ($skorDokkai >= $kijunten)
            && ($skorChoukai >= $kijunten);

        return [
            'skor_total'          => $skorTotal,
            'skor_moji_bunpou'    => $skorMojiBunpou,
            'skor_dokkai'         => $skorDokkai,
            'skor_choukai'        => $skorChoukai,
            'lulus'               => $lulus,
            'sec_stats'           => $secStats,
            'detail_list'         => $detailList,
            'mistakes'            => $mistakes,
        ];
    }

    /**
     * Tarik kosakata dari API publik JLPT dengan cache lokal 6 jam.
     *
     * @return array<int, array<string, string>>
     */
    private function fetchApiVocab(string $level): array
    {
        $cacheDir  = WRITEPATH . 'cache/';
        $cacheFile = $cacheDir . 'jlpt_api_' . $level . '.json';

        if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < 21600) {
            $cached = json_decode((string) file_get_contents($cacheFile), true);
            if (is_array($cached) && $cached !== []) {
                return $cached;
            }
        }

        $num = self::LEVEL_TO_NUM[$level] ?? 5;
        $url = "https://jlpt-vocab-api.vercel.app/api/words?level={$num}&limit=30";

        try {
            $client = Services::curlrequest(['timeout' => 3, 'connect_timeout' => 2]);
            $res    = $client->get($url, ['headers' => ['Accept' => 'application/json']]);
            if ($res->getStatusCode() === 200) {
                $json  = json_decode($res->getBody(), true);
                $words = $json['words'] ?? (is_array($json) ? $json : []);
                $clean = [];
                foreach ($words as $w) {
                    if (!empty($w['word']) && !empty($w['meaning'])) {
                        $clean[] = [
                            'word'     => (string) $w['word'],
                            'furigana' => (string) ($w['furigana'] ?? $w['word']),
                            'romaji'   => (string) ($w['romaji'] ?? ''),
                            'meaning'  => (string) $w['meaning'],
                            'source'   => 'jlpt-vocab-api',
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
            // Fallback ke bank lokal jika offline atau sandboxed
        }

        return [];
    }

    private function buildMojiGoiQuestions(string $level, int $target): array
    {
        $questions = [];

        // A. Ambil soal Moji-Goi yang sudah ada di jlpt_soal
        $dbRows = $this->db->table('jlpt_soal')
            ->where('level', $level)
            ->where('section', 'moji_goi')
            ->get()
            ->getResultArray();

        foreach ($dbRows as $r) {
            $questions[] = [
                'id'                => 'db_' . $r['id'],
                'db_id'             => (int) $r['id'],
                'section'           => 'moji_goi',
                'topik'             => $r['topik'],
                'pertanyaan'        => $r['pertanyaan'],
                'pilihan_list'      => json_decode((string) $r['pilihan'], true) ?: [],
                'jawaban_benar'     => $r['jawaban_benar'],
                'pembahasan'        => $r['pembahasan'],
                'dokkai_teks'       => null,
                'audio_script'      => null,
                'difficulty_weight' => 1.2,
            ];
        }

        // B. Tambahkan soal dinamis dari API publik JLPT
        $apiVocab = $this->fetchApiVocab($level);
        if (count($apiVocab) >= 6) {
            shuffle($apiVocab);
            $allMeanings = array_column($apiVocab, 'meaning');
            $allReadings = array_values(array_filter(array_column($apiVocab, 'furigana')));

            foreach (array_slice($apiVocab, 0, 8) as $idx => $item) {
                if (count($questions) >= $target) {
                    break;
                }
                $correctMeaning = $item['meaning'];
                $distractors = array_values(array_diff($allMeanings, [$correctMeaning]));
                shuffle($distractors);
                $choices = array_slice($distractors, 0, 3);
                if (count($choices) < 3) {
                    continue;
                }
                $choices[] = $correctMeaning;
                shuffle($choices);

                $readingInfo = $item['furigana'] ? " ({$item['furigana']})" : '';
                $questions[] = [
                    'id'                => "api_v_{$level}_{$idx}_" . substr(md5($item['word']), 0, 5),
                    'db_id'             => null,
                    'section'           => 'moji_goi',
                    'topik'             => "Kosakata Dinamis API ({$level})",
                    'pertanyaan'        => "Apa arti yang paling tepat untuk kata 「{$item['word']}」{$readingInfo}?",
                    'pilihan_list'      => $choices,
                    'jawaban_benar'     => $correctMeaning,
                    'pembahasan'        => "Kata 「{$item['word']}」{$readingInfo} [{$item['romaji']}] bermakna: {$correctMeaning} (Sumber: JLPT Vocab API).",
                    'dokkai_teks'       => null,
                    'audio_script'      => null,
                    'difficulty_weight' => 1.15,
                ];
            }
        }

        // C. Lengkapi sisa kuota dari tabel kanji & kosakata lokal agar selalu mencapai target (20 soal)
        $kanjiPool = $this->db->table('kanji')->where('jlpt_level', $level)->get()->getResultArray();
        if (count($kanjiPool) < 8) {
            $kanjiPool = $this->db->table('kanji')->get()->getResultArray();
        }
        shuffle($kanjiPool);
        $kanjiMeanings = array_values(array_unique(array_column($kanjiPool, 'arti')));

        foreach ($kanjiPool as $idx => $k) {
            if (count($questions) >= $target) {
                break;
            }
            $correct = (string) $k['arti'];
            $distractors = array_values(array_diff($kanjiMeanings, [$correct]));
            shuffle($distractors);
            $choices = array_slice($distractors, 0, 3);
            if (count($choices) < 3) {
                continue;
            }
            $choices[] = $correct;
            shuffle($choices);

            $questions[] = [
                'id'                => "dyn_k_{$k['id']}",
                'db_id'             => null,
                'section'           => 'moji_goi',
                'topik'             => "Kanji {$level}",
                'pertanyaan'        => "Makna dasar dari huruf Kanji 「{$k['karakter']}」 adalah...",
                'pilihan_list'      => $choices,
                'jawaban_benar'     => $correct,
                'pembahasan'        => "Kanji 「{$k['karakter']}」 (On: {$k['onyomi']} / Kun: {$k['kunyomi']}) berarti \"{$correct}\".",
                'dokkai_teks'       => null,
                'audio_script'      => null,
                'difficulty_weight' => 1.1,
            ];
        }

        // D. Jika masih kurang, tambahkan dari tabel kosakata lokal
        if (count($questions) < $target) {
            $vocabPool = $this->db->table('kosakata')->where('jlpt_level', $level)->get()->getResultArray();
            if (count($vocabPool) < 8) {
                $vocabPool = $this->db->table('kosakata')->get()->getResultArray();
            }
            shuffle($vocabPool);
            $readings = array_values(array_unique(array_filter(array_column($vocabPool, 'hiragana'))));

            foreach ($vocabPool as $v) {
                if (count($questions) >= $target) {
                    break;
                }
                $word = (string) ($v['kanji'] ?: $v['kata']);
                $hiragana = (string) $v['hiragana'];
                if ($word === $hiragana || $hiragana === '') {
                    continue;
                }
                $distractors = array_values(array_diff($readings, [$hiragana]));
                shuffle($distractors);
                $choices = array_slice($distractors, 0, 3);
                if (count($choices) < 3) {
                    continue;
                }
                $choices[] = $hiragana;
                shuffle($choices);

                $questions[] = [
                    'id'                => "dyn_v_{$v['id']}",
                    'db_id'             => null,
                    'section'           => 'moji_goi',
                    'topik'             => "Bacaan Kosakata {$level}",
                    'pertanyaan'        => "Cara baca hiragana untuk 「{$word}」 ({$v['arti']}) adalah...",
                    'pilihan_list'      => $choices,
                    'jawaban_benar'     => $hiragana,
                    'pembahasan'        => "「{$word}」 dibaca {$hiragana} ({$v['romaji']}) dan berarti \"{$v['arti']}\".",
                    'dokkai_teks'       => null,
                    'audio_script'      => null,
                    'difficulty_weight' => 1.0,
                ];
            }
        }

        return array_slice($questions, 0, $target);
    }

    private function buildBunpouQuestions(string $level, int $target): array
    {
        $questions = [];

        $dbRows = $this->db->table('jlpt_soal')
            ->where('level', $level)
            ->where('section', 'bunpou')
            ->get()
            ->getResultArray();

        foreach ($dbRows as $r) {
            $questions[] = [
                'id'                => 'db_' . $r['id'],
                'db_id'             => (int) $r['id'],
                'section'           => 'bunpou',
                'topik'             => $r['topik'],
                'pertanyaan'        => $r['pertanyaan'],
                'pilihan_list'      => json_decode((string) $r['pilihan'], true) ?: [],
                'jawaban_benar'     => $r['jawaban_benar'],
                'pembahasan'        => $r['pembahasan'],
                'dokkai_teks'       => null,
                'audio_script'      => null,
                'difficulty_weight' => 1.25,
            ];
        }

        // Tambahkan soal dinamis dari tabel jlpt_bunpou
        $bunpouPool = $this->db->table('jlpt_bunpou')->where('level', $level)->get()->getResultArray();
        shuffle($bunpouPool);
        $maknaPool = array_values(array_unique(array_column($bunpouPool, 'makna')));

        foreach ($bunpouPool as $b) {
            if (count($questions) >= $target) {
                break;
            }
            $correct = (string) $b['makna'];
            $distractors = array_values(array_diff($maknaPool, [$correct]));
            shuffle($distractors);
            $choices = array_slice($distractors, 0, 3);
            if (count($choices) < 3) {
                continue;
            }
            $choices[] = $correct;
            shuffle($choices);

            $questions[] = [
                'id'                => "dyn_b_{$b['id']}",
                'db_id'             => null,
                'section'           => 'bunpou',
                'topik'             => "Tata Bahasa {$level}",
                'pertanyaan'        => "Pola kalimat 「{$b['pola']}」 pada contoh 「{$b['contoh_jepang']}」 memiliki makna...",
                'pilihan_list'      => $choices,
                'jawaban_benar'     => $correct,
                'pembahasan'        => "{$b['pola']} ({$b['romaji']}) berarti \"{$correct}\". {$b['penjelasan']}",
                'dokkai_teks'       => null,
                'audio_script'      => null,
                'difficulty_weight' => 1.15,
            ];
        }

        return array_slice($questions, 0, $target);
    }

    private function buildDokkaiQuestions(string $level): array
    {
        $questions = [];
        $dokkaiMap = [];
        $dokkaiRows = $this->db->table('jlpt_dokkai')->where('level', $level)->get()->getResultArray();
        foreach ($dokkaiRows as $d) {
            $dokkaiMap[$d['id']] = $d;
        }

        $dbRows = $this->db->table('jlpt_soal')
            ->where('level', $level)
            ->where('section', 'dokkai')
            ->get()
            ->getResultArray();

        foreach ($dbRows as $r) {
            $questions[] = [
                'id'                => 'db_' . $r['id'],
                'db_id'             => (int) $r['id'],
                'section'           => 'dokkai',
                'topik'             => $r['topik'],
                'pertanyaan'        => $r['pertanyaan'],
                'pilihan_list'      => json_decode((string) $r['pilihan'], true) ?: [],
                'jawaban_benar'     => $r['jawaban_benar'],
                'pembahasan'        => $r['pembahasan'],
                'dokkai_teks'       => $r['dokkai_id'] && isset($dokkaiMap[$r['dokkai_id']]) ? $dokkaiMap[$r['dokkai_id']]['teks_jepang'] : null,
                'audio_script'      => null,
                'difficulty_weight' => 1.4,
            ];
        }

        // Pastikan ada minimal 4 soal dokkai dengan menambahkan pertanyaan pemahaman kosakata konteks dari wacana jika perlu
        foreach ($dokkaiRows as $d) {
            if (count($questions) >= 5) {
                break;
            }
            $vocab = json_decode((string) ($d['kosakata_sulit'] ?? '[]'), true) ?: [];
            if (count($vocab) >= 1) {
                $v0 = $vocab[0];
                $word = (string) ($v0[0] ?? '');
                $meaning = (string) ($v0[1] ?? '');
                if ($word !== '' && $meaning !== '') {
                    $distractors = ['tidak tercantum di teks', 'berlawanan dengan teks', 'jadwal libur nasional'];
                    $choices = array_merge([$meaning], $distractors);
                    shuffle($choices);
                    $questions[] = [
                        'id'                => "dyn_d_{$d['id']}",
                        'db_id'             => null,
                        'section'           => 'dokkai',
                        'topik'             => "Kosakata Wacana ({$level})",
                        'pertanyaan'        => "{$d['judul']} — Dalam bacaan di atas, istilah 「{$word}」 bermakna...",
                        'pilihan_list'      => $choices,
                        'jawaban_benar'     => $meaning,
                        'pembahasan'        => "Dalam wacana 「{$d['judul']}」, {$word} berarti \"{$meaning}\".",
                        'dokkai_teks'       => $d['teks_jepang'],
                        'audio_script'      => null,
                        'difficulty_weight' => 1.2,
                    ];
                }
            }
        }

        return $questions;
    }

    private function buildChoukaiQuestions(string $level, int $target): array
    {
        $questions = [];

        $dbRows = $this->db->table('jlpt_soal')
            ->where('level', $level)
            ->where('section', 'choukai')
            ->get()
            ->getResultArray();

        foreach ($dbRows as $r) {
            $questions[] = [
                'id'                => 'db_' . $r['id'],
                'db_id'             => (int) $r['id'],
                'section'           => 'choukai',
                'topik'             => $r['topik'],
                'pertanyaan'        => $r['pertanyaan'],
                'pilihan_list'      => json_decode((string) $r['pilihan'], true) ?: [],
                'jawaban_benar'     => $r['jawaban_benar'],
                'pembahasan'        => $r['pembahasan'],
                'dokkai_teks'       => null,
                'audio_script'      => $r['audio_script'],
                'kecepatan'         => '1.0',
                'difficulty_weight' => 1.3,
            ];
        }

        // Tambahkan dari tabel jlpt_choukai
        $choukaiPool = $this->db->table('jlpt_choukai')->where('level', $level)->get()->getResultArray();
        foreach ($choukaiPool as $c) {
            if (count($questions) >= $target) {
                break;
            }
            $questions[] = [
                'id'                => "dyn_c_{$c['id']}",
                'db_id'             => null,
                'section'           => 'choukai',
                'topik'             => $c['judul'],
                'pertanyaan'        => '（音声を聞いて答えてください）' . $c['pertanyaan'],
                'pilihan_list'      => json_decode((string) $c['pilihan'], true) ?: [],
                'jawaban_benar'     => $c['jawaban_benar'],
                'pembahasan'        => $c['pembahasan'],
                'dokkai_teks'       => null,
                'audio_script'      => $c['audio_script'],
                'kecepatan'         => (string) ($c['kecepatan_default'] ?? '1.0'),
                'difficulty_weight' => 1.25,
            ];
        }

        // Jika masih di bawah target, buat soal menyimak kalimat dari kosakata level tersebut
        if (count($questions) < $target) {
            $vocabPool = $this->db->table('kosakata')
                ->where('jlpt_level', $level)
                ->where('contoh_kalimat !=', '')
                ->get()
                ->getResultArray();
            shuffle($vocabPool);
            $artiPool = array_values(array_unique(array_filter(array_column($vocabPool, 'arti_contoh'))));

            foreach ($vocabPool as $v) {
                if (count($questions) >= $target) {
                    break;
                }
                $correct = (string) $v['arti_contoh'];
                $distractors = array_values(array_diff($artiPool, [$correct]));
                shuffle($distractors);
                $choices = array_slice($distractors, 0, 3);
                if (count($choices) < 3) {
                    continue;
                }
                $choices[] = $correct;
                shuffle($choices);

                $questions[] = [
                    'id'                => "dyn_cv_{$v['id']}",
                    'db_id'             => null,
                    'section'           => 'choukai',
                    'topik'             => "Pemahaman Kalimat Audio ({$level})",
                    'pertanyaan'        => '（音声を聞いて答えてください）Dengarkan kalimat berikut. Apa maksud kalimat tersebut?',
                    'pilihan_list'      => $choices,
                    'jawaban_benar'     => $correct,
                    'pembahasan'        => "Audio: 「{$v['contoh_kalimat']}」 ({$v['romaji_contoh']}) = {$correct}",
                    'dokkai_teks'       => null,
                    'audio_script'      => $v['contoh_kalimat'],
                    'kecepatan'         => '1.0',
                    'difficulty_weight' => 1.15,
                ];
            }
        }

        return array_slice($questions, 0, $target);
    }
}
