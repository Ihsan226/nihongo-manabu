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
            'session_timers'=> ['sesi_1' => 15, 'sesi_2' => 15, 'sesi_3' => 15, 'sesi_4' => 15],
            'sessions_desc' => ['Moji to Goi (15 mnt)', 'Kaiwa to Hyougen (15 mnt)', 'Choukai (15 mnt)', 'Dokkai (15 mnt)'],
            'desc'          => 'Standar kelulusan bahasa Jepang kerja (Level A2 CEFR · Skor 10–250, Lulus ≥ 200).',
        ],
        'food_manufacturing' => [
            'slug'          => 'food_manufacturing',
            'code'          => 'FOOD',
            'title'         => 'Pengolahan Makanan & Minuman',
            'jp_title'      => '飲食料品製造業',
            'exam_type'     => 'skill',
            'max_score'     => 100,
            'passing_score' => 65,
            'total_minutes' => 60,
            'session_timers'=> ['sesi_1' => 30, 'sesi_2' => 30],
            'sessions_desc' => ['Pengetahuan Teknis & HACCP (30 mnt)', 'Studi Kasus & K3 Pabrik (30 mnt)'],
            'desc'          => 'Sanitasi pabrik pangan, HACCP, suhu penyimpanan, pencegahan benda asing, dan K3 mesin.',
        ],
        'food_service' => [
            'slug'          => 'food_service',
            'code'          => 'GAISHOKU',
            'title'         => 'Restoran / Food Service',
            'jp_title'      => '外食業',
            'exam_type'     => 'skill',
            'max_score'     => 100,
            'passing_score' => 65,
            'total_minutes' => 60,
            'session_timers'=> ['sesi_1' => 30, 'sesi_2' => 30],
            'sessions_desc' => ['Pelayanan Omotenashi & Sanitasi (30 mnt)', 'Studi Kasus Tamu & Alergi (30 mnt)'],
            'desc'          => 'Pelayanan pelanggan Jepang (Omotenashi), alergen menu, penanganan komplain, dan higienitas dapur.',
        ],
        'kaigo' => [
            'slug'          => 'kaigo',
            'code'          => 'KAIGO',
            'title'         => 'Perawatan Lansia (Kaigo + Kaigo Nihongo)',
            'jp_title'      => '介護・介護日本語',
            'exam_type'     => 'skill',
            'max_score'     => 100,
            'passing_score' => 65,
            'total_minutes' => 60,
            'session_timers'=> ['sesi_1' => 30, 'sesi_2' => 30],
            'sessions_desc' => ['Dasar Kaigo & Kaigo Nihongo (30 mnt)', 'Studi Kasus Demensia & Keselamatan (30 mnt)'],
            'desc'          => 'Body mechanics, pencegahan jatuh & tersedak, etika privasi lansia, dan bahasa Jepang Kaigo.',
        ],
        'manufacturing' => [
            'slug'          => 'manufacturing',
            'code'          => 'MANUF',
            'title'         => 'Manufaktur & Industri',
            'jp_title'      => '素形材・産業機械・電気電子情報関連製造業',
            'exam_type'     => 'skill',
            'max_score'     => 100,
            'passing_score' => 65,
            'total_minutes' => 60,
            'session_timers'=> ['sesi_1' => 30, 'sesi_2' => 30],
            'sessions_desc' => ['Pengetahuan Alat, 5S & Anzen Eisei (30 mnt)', 'Studi Kasus Kecelakaan & QC (30 mnt)'],
            'desc'          => 'Keselamatan mesin CNC/Press, Yubisashi Koshou, LOTO, gambar teknik JIS, dan kontrol kualitas.',
        ],
        'agriculture' => [
            'slug'          => 'agriculture',
            'code'          => 'AGRI',
            'title'         => 'Pertanian & Peternakan',
            'jp_title'      => '農業',
            'exam_type'     => 'skill',
            'max_score'     => 100,
            'passing_score' => 65,
            'total_minutes' => 60,
            'session_timers'=> ['sesi_1' => 30, 'sesi_2' => 30],
            'sessions_desc' => ['Budidaya, Ternak & GAP (30 mnt)', 'Studi Kasus Pestisida & K3 Lahan (30 mnt)'],
            'desc'          => 'Budidaya tanaman, biosekuriti peternakan, penggunaan pestisida aman, dan K3 alat pertanian.',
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
        return $row;
    }

    public function getRecentResults(int $userId, int $limit = 6, ?string $sector = null): array
    {
        $b = $this->db->table('ssw_exam_results')->where('user_id', $userId);
        if ($sector !== null && isset(self::SECTORS[$sector])) {
            $b->where('sector', $sector);
        }
        return $b->orderBy('id', 'DESC')->limit($limit)->get()->getResultArray();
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
