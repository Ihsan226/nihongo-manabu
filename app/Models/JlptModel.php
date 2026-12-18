<?php

namespace App\Models;

use CodeIgniter\Model;

class JlptModel extends Model
{
    protected $table = 'jlpt_soal';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    public const LEVELS = ['N5', 'N4', 'N3', 'N2', 'N1'];

    /**
     * Aturan resmi waktu & ambang batas kelulusan JLPT per level.
     *
     * @return array<string, mixed>
     */
    public function getExamRules(string $level): array
    {
        $rules = [
            'N5' => [
                'sections'         => ['Moji-Goi (20 mnt)', 'Bunpou & Dokkai (40 mnt)', 'Choukai (30 mnt)'],
                'session_timers'   => ['sesi_1' => 20, 'sesi_2' => 40, 'sesi_3' => 30],
                'total_minutes'    => 90,
                'pass_total'       => 80,
                'kijunten'         => 19,
                'pass_moji_bunpou' => 38,
                'pass_choukai'     => 19,
                'desc'             => 'Level pemula: kosakata & tata bahasa dasar kehidupan sehari-hari.',
            ],
            'N4' => [
                'sections'         => ['Moji-Goi (25 mnt)', 'Bunpou & Dokkai (55 mnt)', 'Choukai (35 mnt)'],
                'session_timers'   => ['sesi_1' => 25, 'sesi_2' => 55, 'sesi_3' => 35],
                'total_minutes'    => 115,
                'pass_total'       => 90,
                'kijunten'         => 19,
                'pass_moji_bunpou' => 38,
                'pass_choukai'     => 19,
                'desc'             => 'Level dasar-lanjutan: percakapan rutin, kerja dasar, dan bacaan sederhana.',
            ],
            'N3' => [
                'sections'         => ['Moji-Goi (30 mnt)', 'Bunpou & Dokkai (70 mnt)', 'Choukai (40 mnt)'],
                'session_timers'   => ['sesi_1' => 30, 'sesi_2' => 70, 'sesi_3' => 40],
                'total_minutes'    => 140,
                'pass_total'       => 95,
                'kijunten'         => 19,
                'pass_moji_bunpou' => 38,
                'pass_choukai'     => 19,
                'desc'             => 'Level menengah: memahami artikel berita pendek & percakapan natural.',
            ],
            'N2' => [
                'sections'         => ['Moji・Goi・Bunpou & Dokkai (105 mnt)', 'Choukai (50 mnt)'],
                'session_timers'   => ['sesi_1' => 105, 'sesi_2' => 50],
                'total_minutes'    => 155,
                'pass_total'       => 90,
                'kijunten'         => 19,
                'pass_moji_bunpou' => 38,
                'pass_choukai'     => 19,
                'desc'             => 'Level bisnis/profesional: wacana formal dan diskusi kerja.',
            ],
            'N1' => [
                'sections'         => ['Moji・Goi・Bunpou & Dokkai (110 mnt)', 'Choukai (55 mnt)'],
                'session_timers'   => ['sesi_1' => 110, 'sesi_2' => 55],
                'total_minutes'    => 165,
                'pass_total'       => 100,
                'kijunten'         => 19,
                'pass_moji_bunpou' => 38,
                'pass_choukai'     => 19,
                'desc'             => 'Level mahir: esai kritis, nuansa kompleks, dan kecepatan native.',
            ],
        ];

        return $rules[$level] ?? $rules['N5'];
    }

    public function getLevelStats(string $level): array
    {
        return [
            'kosakata' => $this->db->table('jlpt_kosakata')->where('level', $level)->countAllResults(),
            'kanji'    => $this->db->table('jlpt_kanji')->where('level', $level)->countAllResults(),
            'bunpou'   => $this->db->table('jlpt_bunpou')->where('level', $level)->countAllResults(),
            'dokkai'   => $this->db->table('jlpt_dokkai')->where('level', $level)->countAllResults(),
            'choukai'  => $this->db->table('jlpt_choukai')->where('level', $level)->countAllResults(),
            'soal'     => $this->db->table('jlpt_soal')->where('level', $level)->countAllResults(),
        ];
    }

    public function getKosakata(string $level): array
    {
        return $this->db->table('jlpt_kosakata')
            ->where('level', $level)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getKanji(string $level): array
    {
        return $this->db->table('jlpt_kanji')
            ->where('level', $level)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getBunpou(string $level): array
    {
        return $this->db->table('jlpt_bunpou')
            ->where('level', $level)
            ->orderBy('urutan', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getDokkaiWithQuestions(string $level): array
    {
        $passages = $this->db->table('jlpt_dokkai')
            ->where('level', $level)
            ->orderBy('urutan', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($passages as &$p) {
            $p['vocab_list'] = json_decode((string) ($p['kosakata_sulit'] ?? '[]'), true) ?: [];
            $questions = $this->db->table('jlpt_soal')
                ->where('dokkai_id', $p['id'])
                ->orderBy('urutan', 'ASC')
                ->get()
                ->getResultArray();
            foreach ($questions as &$q) {
                $q['pilihan_list'] = json_decode((string) ($q['pilihan'] ?? '[]'), true) ?: [];
            }
            unset($q);
            $p['questions'] = $questions;
        }
        unset($p);

        return $passages;
    }

    public function getChoukai(string $level): array
    {
        $items = $this->db->table('jlpt_choukai')
            ->where('level', $level)
            ->orderBy('urutan', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($items as &$item) {
            $item['pilihan_list'] = json_decode((string) ($item['pilihan'] ?? '[]'), true) ?: [];
        }
        unset($item);

        return $items;
    }

    public function getExamQuestions(string $level, ?string $section = null): array
    {
        $builder = $this->db->table('jlpt_soal')->where('level', $level);
        if ($section !== null && $section !== 'all') {
            $builder->where('section', $section);
        }
        $rows = $builder->orderBy('urutan', 'ASC')->get()->getResultArray();

        $dokkaiMap = [];
        $dokkaiRows = $this->db->table('jlpt_dokkai')->where('level', $level)->get()->getResultArray();
        foreach ($dokkaiRows as $d) {
            $dokkaiMap[$d['id']] = $d;
        }

        foreach ($rows as &$r) {
            $opts = json_decode((string) ($r['pilihan'] ?? '[]'), true) ?: [];
            shuffle($opts);
            $r['pilihan_list'] = $opts;
            $r['dokkai_teks'] = $r['dokkai_id'] && isset($dokkaiMap[$r['dokkai_id']])
                ? $dokkaiMap[$r['dokkai_id']]['teks_jepang']
                : null;
        }
        unset($r);
        shuffle($rows);

        return $rows;
    }

    public function saveExamResult(array $data): int
    {
        $this->db->table('jlpt_hasil_ujian')->insert($data);
        return $this->db->insertID();
    }

    public function getExamResult(int $id): ?array
    {
        $row = $this->db->table('jlpt_hasil_ujian')->where('id', $id)->get()->getRowArray();
        if ($row === null) {
            return null;
        }
        $row['detail_list'] = json_decode((string) ($row['detail_jawaban'] ?? '[]'), true) ?: [];
        $rawScores = (string) ($row['section_scores_json'] ?? '');
        if ($rawScores === '') {
            $rawScores = (string) ($row['waktu_per_seksi'] ?? '[]');
        }
        $decodedScores = json_decode($rawScores, true);
        if (!is_array($decodedScores) || $decodedScores === []) {
            $decodedScores = json_decode((string) ($row['waktu_per_seksi'] ?? '[]'), true);
        }
        $row['section_scores'] = is_array($decodedScores) ? $decodedScores : [];
        $row['waktu_list'] = $row['section_scores'];
        return $row;
    }

    /**
     * Convert stored raw section counts into the displayed JLPT score components.
     *
     * @return array{gengo_chishiki:int,dokkai:int,choukai:int}
     */
    public function getDisplayScoreComponents(array $result): array
    {
        $isN2OrN1 = in_array($result['level'] ?? '', ['N2', 'N1'], true);
        $sections = $result['section_scores'] ?? $result['waktu_list'] ?? [];
        if (!is_array($sections)) {
            $sections = [];
        }

        $scoreFromStats = static function ($stats): ?int {
            if (is_numeric($stats)) {
                return max(0, min(60, (int) $stats));
            }
            if (!is_array($stats)) {
                return null;
            }

            foreach (['scaled_score', 'score', 'skor'] as $scoreKey) {
                if (isset($stats[$scoreKey]) && is_numeric($stats[$scoreKey])) {
                    return max(0, min(60, (int) $stats[$scoreKey]));
                }
            }

            $correct = (int) ($stats['correct'] ?? 0);
            $total = (int) ($stats['total'] ?? 0);
            return $total > 0 ? (int) round(($correct / $total) * 60) : null;
        };

        $combinedScore = static function (array $sectionStats) use ($scoreFromStats): ?int {
            $correct = 0;
            $total = 0;
            $directScores = [];
            foreach ($sectionStats as $stats) {
                if (is_numeric($stats)) {
                    $directScores[] = max(0, min(60, (int) $stats));
                } elseif (is_array($stats) && (int) ($stats['total'] ?? 0) > 0) {
                    $correct += (int) ($stats['correct'] ?? 0);
                    $total += (int) $stats['total'];
                }
            }
            if ($total > 0) {
                return (int) round(($correct / $total) * 60);
            }
            if ($directScores !== []) {
                return (int) round(array_sum($directScores) / count($directScores));
            }
            foreach ($sectionStats as $stats) {
                if (($score = $scoreFromStats($stats)) !== null) {
                    return $score;
                }
            }
            return null;
        };

        if ($isN2OrN1) {
            $gengo = $scoreFromStats($sections['gengo_chishiki'] ?? $sections['moji_bunpou'] ?? []);
            if ($gengo === null) {
                $gengo = $combinedScore([
                    $sections['moji_goi'] ?? [],
                    $sections['bunpou'] ?? [],
                ]);
            }
            $dokkai = $scoreFromStats($sections['dokkai'] ?? []);
            $choukai = $scoreFromStats($sections['choukai'] ?? []);

            return [
                'gengo_chishiki' => $gengo ?? (int) ($result['skor_moji_goi'] ?? 0),
                'dokkai'         => $dokkai ?? (int) ($result['skor_bunpou_dokkai'] ?? 0),
                'choukai'        => $choukai ?? (int) ($result['skor_choukai'] ?? 0),
            ];
        }

        return [
            'gengo_chishiki' => (int) ($result['skor_moji_goi'] ?? 0),
            'dokkai'         => (int) ($result['skor_bunpou_dokkai'] ?? 0),
            'choukai'        => (int) ($result['skor_choukai'] ?? 0),
        ];
    }

    public function getRecentResults(int $limit = 6, int $userId = 0): array
    {
        return $this->db->table('jlpt_hasil_ujian')
            ->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function addMistake(array $data): void
    {
        $userId = (int) ($data['user_id'] ?? 0);
        $exists = $this->db->table('jlpt_jawaban_salah')
            ->where('user_id', $userId)
            ->where('level', $data['level'])
            ->where('pertanyaan', $data['pertanyaan'])
            ->where('sudah_dikuasai', 0)
            ->countAllResults();

        if ($exists > 0) {
            return;
        }

        $data['user_id'] = $userId;
        $this->db->table('jlpt_jawaban_salah')->insert($data);
    }

    public function getMistakes(?string $level = null, bool $includeMastered = false, int $userId = 0): array
    {
        $builder = $this->db->table('jlpt_jawaban_salah')
            ->where('user_id', $userId);
        if ($level !== null && in_array($level, self::LEVELS, true)) {
            $builder->where('level', $level);
        }
        if (!$includeMastered) {
            $builder->where('sudah_dikuasai', 0);
        }
        $rows = $builder->orderBy('id', 'DESC')->get()->getResultArray();

        foreach ($rows as &$r) {
            $r['pilihan_list'] = json_decode((string) ($r['pilihan'] ?? '[]'), true) ?: [];
        }
        unset($r);

        return $rows;
    }

    public function resolveMistake(int $id, int $userId = 0): void
    {
        $this->db->table('jlpt_jawaban_salah')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->update(['sudah_dikuasai' => 1]);
    }

    public function getMistakeCount(int $userId = 0): int
    {
        return $this->db->table('jlpt_jawaban_salah')
            ->where('user_id', $userId)
            ->where('sudah_dikuasai', 0)
            ->countAllResults();
    }
}
