<?php

namespace App\Models;

use CodeIgniter\Model;

class SswModel extends Model
{
    protected $table = 'ssw_questions';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    public const SECTORS = [
        'jft_basic' => [
            'slug'          => 'jft_basic',
            'code'          => 'JFT',
            'title'         => 'JFT-Basic (Bahasa Jepang Kerja)',
            'jp_title'      => '国際交流基金日本語基礎テスト',
            'exam_type'     => 'jft',
            'max_score'     => 250,
            'passing_score' => 200,
            'total_minutes' => 60,
            'shared_timer'  => true,
            'session_timers'=> ['sesi_1' => 60],
            'sessions_desc' => [
                'Total 60 Menit (4 Bagian · Shared CBT Timer)',
                '1. Moji to Goi · 2. Kaiwa to Hyougen · 3. Choukai (audio simulasi maks. 2×) · 4. Dokkai',
            ],
            'passing_label' => 'Ambang JFT-Basic: 200 / 250',
            'desc'          => 'Simulasi JFT-Basic CBT: sekitar 50 soal dalam 4 bagian, 60 menit, skor 10–250; ambang kelulusan 200 (A2).',
        ],
        'food_manufacturing' => [
            'slug'          => 'food_manufacturing',
            'code'          => 'FOOD',
            'title'         => 'Pengolahan Makanan & Minuman',
            'jp_title'      => '飲食料品製造業',
            'exam_type'     => 'skill',
            'max_score'     => 100,
            'passing_score' => 65,
            'total_minutes' => 70,
            'shared_timer'  => true,
            'session_timers'=> ['sesi_1' => 70, 'sesi_2' => 70],
            'sessions_desc' => ['Total 70 Menit (timer simulasi bersama)', 'Pengetahuan: HACCP, kebersihan & K3', 'Praktik: kendali mutu dan proses produksi'],
            'passing_label' => 'Ambang simulasi: ≥ 65% total',
            'desc'          => 'Simulasi bidang pengolahan makanan: HACCP, sanitasi, proses produksi, mutu, dan K3. Ujian Prometric mencakup teori dan praktik; durasi 70 menit, ambang 65% total.',
        ],
        'food_service' => [
            'slug'          => 'food_service',
            'code'          => 'GAISHOKU',
            'title'         => 'Restoran / Food Service',
            'jp_title'      => '外食業',
            'exam_type'     => 'skill',
            'max_score'     => 100,
            'passing_score' => 65,
            'total_minutes' => 70,
            'shared_timer'  => true,
            'session_timers'=> ['sesi_1' => 70, 'sesi_2' => 70],
            'sessions_desc' => ['Total 70 Menit (timer simulasi bersama)', 'Pengetahuan: higiene, persiapan, manajemen', 'Praktik: pelayanan dan analisis situasi'],
            'passing_label' => 'Ambang simulasi: ≥ 65%',
            'desc'          => 'Simulasi Food Service: higiene, persiapan makanan, layanan pelanggan, dan manajemen. Ujian Prometric berdurasi 70 menit; ambang simulasi 65%.',
        ],
        'kaigo' => [
            'slug'          => 'kaigo',
            'code'          => 'KAIGO',
            'title'         => 'Perawatan Lansia (Kaigo + Kaigo Nihongo)',
            'jp_title'      => '介護・介護日本語',
            'exam_type'     => 'kaigo',
            'max_score'     => 100,
            'passing_score' => 60,
            'total_minutes' => 90,
            'shared_timer'  => false,
            'session_timers'=> ['sesi_1' => 60, 'sesi_2' => 30],
            'component_passing_scores' => ['keterampilan_kaigo' => 60, 'kaigo_nihongo' => 73],
            'sessions_desc' => [
                'Komponen 1: Keterampilan Kaigo (60 mnt · ≥ 60%)',
                'Komponen 2: Kaigo Nihongo (30 mnt · ≥ 73% sejak 1 Apr 2026)',
                'Kaigo Nihongo: Kotoba · Kaiwa・Koe-kake · Bunshou',
            ],
            'passing_label' => 'Kaigo ≥60% · Kaigo Nihongo ≥73%',
            'desc'          => 'Dua CBT terpisah: Keterampilan Kaigo 60 menit (45 soal, lulus ≥60%) dan Kaigo Nihongo 30 menit (15 soal Kotoba, Kaiwa・Koe-kake, Bunshou; lulus ≥73% sejak 1 April 2026).',
        ],
        'manufacturing' => [
            'slug'          => 'manufacturing',
            'code'          => 'MANUF',
            'title'         => 'Manufaktur & Industri',
            'jp_title'      => '素形材・産業機械・電気電子情報関連製造業',
            'exam_type'     => 'skill',
            'max_score'     => 100,
            'passing_score' => 65,
            'total_minutes' => 80,
            'shared_timer'  => false,
            'session_timers'=> ['sesi_1' => 40, 'sesi_2' => 40],
            'component_passing_scores' => ['teori_k3' => 65, 'studi_kasus' => 60],
            'sessions_desc' => ['Total 80 Menit', 'Ujian tertulis (40 mnt · ≥65%)', 'Ujian praktik (40 mnt · ≥60%)'],
            'passing_label' => 'Tertulis ≥65% · Praktik ≥60%',
            'desc'          => 'Ujian manufaktur SSW: 30 soal tertulis dan 10 praktik; 40 menit per komponen. Syarat lulus tertulis ≥65% dan praktik ≥60%.',
        ],
        'agriculture' => [
            'slug'          => 'agriculture',
            'code'          => 'AGRI',
            'title'         => 'Pertanian & Peternakan',
            'jp_title'      => '農業',
            'exam_type'     => 'skill',
            'max_score'     => 100,
            'passing_score' => 60,
            'total_minutes' => 60,
            'shared_timer'  => true,
            'session_timers'=> ['sesi_1' => 60, 'sesi_2' => 60],
            'sessions_desc' => ['Total 60 Menit (±70 soal)', 'Budidaya & manajemen pertanian', 'Hama, alat, peternakan & bahasa lapangan'],
            'passing_label' => 'Ambang simulasi: ≥ 60% (cut score resmi ditetapkan per tes)',
            'desc'          => 'Ujian Pertanian SSW 1: CBT 60 menit dan sekitar 70 soal. Ambang simulasi memakai referensi 60%; cut score resmi ditentukan untuk tiap penyelenggaraan.',
        ],
    ];

    public function getSectorMeta(string $sector): array
    {
        return self::SECTORS[$sector] ?? self::SECTORS['jft_basic'];
    }

    public function getSectorQuestionCounts(string $sector): array
    {
        $rows = $this->db->table('ssw_questions')
            ->select('section_type, COUNT(*) AS total')
            ->where('sector', $sector)
            ->groupBy('section_type')
            ->get()
            ->getResultArray();

        $counts = ['total' => 0];
        foreach ($rows as $r) {
            $counts[$r['section_type']] = (int) $r['total'];
            $counts['total'] += (int) $r['total'];
        }
        return $counts;
    }

    public function getQuestionsBySection(string $sector, string $sectionType): array
    {
        $rows = $this->db->table('ssw_questions')
            ->where('sector', $sector)
            ->where('section_type', $sectionType)
            ->orderBy('urutan', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($rows as &$r) {
            $opts = json_decode((string) ($r['options_json'] ?? '[]'), true) ?: [];
            shuffle($opts);
            $r['options'] = $opts;
        }
        unset($r);
        shuffle($rows);
        return $rows;
    }

    public function saveExamResult(array $data): int
    {
        $this->db->table('ssw_exam_results')->insert($data);
        return $this->db->insertID();
    }

    public function getExamResult(int $id): ?array
    {
        $row = $this->db->table('ssw_exam_results')->where('id', $id)->get()->getRowArray();
        if ($row === null) {
            return null;
        }
        $row['section_scores'] = json_decode((string) ($row['section_scores_json'] ?? '[]'), true) ?: [];
        $row['detail_list']    = json_decode((string) ($row['detail_json'] ?? '[]'), true) ?: [];
        $row['is_passed'] = $this->getDisplayPassStatus($row);
        return $row;
    }

    public function getRecentResults(int $userId, int $limit = 6, ?string $sector = null): array
    {
        $b = $this->db->table('ssw_exam_results')->where('user_id', $userId);
        if ($sector !== null && isset(self::SECTORS[$sector])) {
            $b->where('sector', $sector);
        }
        $rows = $b->orderBy('id', 'DESC')->limit($limit)->get()->getResultArray();
        foreach ($rows as &$row) {
            $row['section_scores'] = json_decode((string) ($row['section_scores_json'] ?? '[]'), true) ?: [];
            $row['is_passed'] = $this->getDisplayPassStatus($row);
        }
        unset($row);
        return $rows;
    }

    private function getDisplayPassStatus(array $result): int
    {
        if (str_contains((string) ($result['status'] ?? ''), 'DISKUALIFIKASI')) {
            return 0;
        }

        $passed = (int) ($result['total_score'] ?? 0) >= (int) ($result['passing_score'] ?? 0);
        $thresholds = self::SECTORS[$result['sector'] ?? '']['component_passing_scores'] ?? [];
        $scores = $result['section_scores'] ?? [];
        foreach ($thresholds as $component => $threshold) {
            $sectionScore = $scores[$component] ?? null;
            if (!is_array($sectionScore) || !isset($sectionScore['percent'])) {
                return (int) ($result['is_passed'] ?? 0);
            }
            $passed = $passed && (int) $sectionScore['percent'] >= (int) $threshold;
        }

        return $passed ? 1 : 0;
    }

    public function addWrongAnswer(array $data): void
    {
        $userId = (int) ($data['user_id'] ?? 0);
        $exists = $this->db->table('ssw_wrong_answers')
            ->where('user_id', $userId)
            ->where('sector', $data['sector'])
            ->where('question_text', $data['question_text'])
            ->where('is_mastered', 0)
            ->countAllResults();

        if ($exists > 0) {
            return;
        }
        $this->db->table('ssw_wrong_answers')->insert($data);
    }

    public function getWrongAnswers(int $userId, ?string $sector = null): array
    {
        $b = $this->db->table('ssw_wrong_answers')
            ->where('user_id', $userId)
            ->where('is_mastered', 0);
        if ($sector !== null && isset(self::SECTORS[$sector])) {
            $b->where('sector', $sector);
        }
        $rows = $b->orderBy('id', 'DESC')->get()->getResultArray();
        foreach ($rows as &$r) {
            $opts = json_decode((string) ($r['options_json'] ?? '[]'), true) ?: [];
            shuffle($opts);
            $r['options'] = $opts;
        }
        unset($r);
        shuffle($rows);
        return $rows;
    }

    public function getWrongCount(int $userId, ?string $sector = null): int
    {
        $b = $this->db->table('ssw_wrong_answers')
            ->where('user_id', $userId)
            ->where('is_mastered', 0);
        if ($sector !== null && isset(self::SECTORS[$sector])) {
            $b->where('sector', $sector);
        }
        return $b->countAllResults();
    }

    public function resolveWrongAnswer(int $id, int $userId): void
    {
        $this->db->table('ssw_wrong_answers')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->update(['is_mastered' => 1]);
    }

    public function getReadinessSummary(int $userId): array
    {
        $passedCount = $this->db->table('ssw_exam_results')
            ->where('user_id', $userId)
            ->where('is_passed', 1)
            ->countAllResults();

        $totalAttempts = $this->db->table('ssw_exam_results')
            ->where('user_id', $userId)
            ->countAllResults();

        $latest = $this->db->table('ssw_exam_results')
            ->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        return [
            'passed_count'   => $passedCount,
            'total_attempts' => $totalAttempts,
            'latest'         => $latest,
        ];
    }
}
