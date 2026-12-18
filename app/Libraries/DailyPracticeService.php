<?php

namespace App\Libraries;

use App\Models\JlptModel;
use App\Models\SswModel;
use CodeIgniter\Database\BaseConnection;

class DailyPracticeService
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    public function normalizeModule(string $module): string
    {
        return $module === 'ssw' ? 'ssw' : 'jlpt';
    }

    public function normalizeLevelOrSector(string $module, ?string $value): string
    {
        if ($module === 'jlpt') {
            $level = strtoupper(trim((string) $value));
            return in_array($level, JlptModel::LEVELS, true) ? $level : 'N5';
        }

        $sector = strtolower(trim((string) $value));
        return isset(SswModel::SECTORS[$sector]) ? $sector : 'jft_basic';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getQuestionPool(string $module, string $levelOrSector): array
    {
        $raw = [];
        if ($module === 'jlpt') {
            $packet = (new JlptQuestionFetcher())->buildOfficialExamPacket($levelOrSector);
            foreach ($packet as $section) {
                $raw = array_merge($raw, $section);
            }
            $questions = [];
            foreach ($raw as $q) {
                $questions[] = [
                    'question_key' => hash('sha256', implode('|', [
                        $levelOrSector,
                        (string) ($q['section'] ?? ''),
                        (string) ($q['pertanyaan'] ?? ''),
                        (string) ($q['jawaban_benar'] ?? ''),
                    ])),
                    'section' => (string) ($q['section'] ?? 'moji_goi'),
                    'source' => str_starts_with((string) ($q['id'] ?? ''), 'api_') ? 'API' : 'Lokal',
                    'question' => (string) ($q['pertanyaan'] ?? ''),
                    'options' => (array) ($q['pilihan_list'] ?? []),
                    'correct_answer' => (string) ($q['jawaban_benar'] ?? ''),
                    'explanation' => (string) ($q['pembahasan'] ?? ''),
                ];
            }
        } else {
            $packet = (new SswQuestionFetcher())->buildOfficialExamPacket($levelOrSector);
            foreach ($packet as $section) {
                $raw = array_merge($raw, $section);
            }
            $questions = [];
            foreach ($raw as $q) {
                $sourceId = (string) ($q['id'] ?? '');
                $text = trim((string) ($q['question_jp'] ?? '') . ' ' . (string) ($q['question_id'] ?? ''));
                $questions[] = [
                    'question_key' => hash('sha256', implode('|', [
                        $levelOrSector,
                        (string) ($q['section_type'] ?? ''),
                        $text,
                        (string) ($q['correct_answer'] ?? ''),
                    ])),
                    'section' => (string) ($q['section_type'] ?? 'teori_k3'),
                    'source' => (str_starts_with($sourceId, 'api_') || str_starts_with($sourceId, 'tatoeba_')) ? 'API' : 'Lokal',
                    'question' => $text,
                    'options' => (array) ($q['options'] ?? []),
                    'correct_answer' => (string) ($q['correct_answer'] ?? ''),
                    'explanation' => (string) ($q['explanation'] ?? ''),
                ];
            }
        }

        $unique = [];
        foreach ($questions as $question) {
            if (
                $question['question'] !== ''
                && count($question['options']) >= 2
                && $question['correct_answer'] !== ''
                && in_array($question['correct_answer'], $question['options'], true)
            ) {
                $unique[$question['question_key']] = $question;
            }
        }

        return array_values($unique);
    }

    /**
     * @param array<int, array<string, mixed>> $pool
     * @return array<int, array<string, mixed>>
     */
    public function buildDailySet(array $pool, string $date, int $userId, string $module, int $limit = 10): array
    {
        if ($pool === [] || $limit < 1) {
            return [];
        }

        $seed = sprintf('%u', crc32($date . '_' . $userId . '_' . $module));
        $previousSeed = sprintf('%u', crc32(date('Y-m-d', strtotime($date . ' -1 day')) . '_' . $userId . '_' . $module));
        $previousPreviousSeed = sprintf('%u', crc32(date('Y-m-d', strtotime($date . ' -2 day')) . '_' . $userId . '_' . $module));
        $pool = $this->orderPool($pool, $seed);

        $selected = [];
        for ($i = 0; $i < $limit; $i++) {
            $question = $pool[$i % count($pool)];
            $question['options'] = $this->deterministicOptions(
                $question['options'],
                $seed,
                $previousSeed,
                $previousPreviousSeed,
                $question['question_key']
            );
            $question['number'] = $i + 1;
            $selected[] = $question;
        }

        if (count($pool) > 1) {
            $previousPool = $this->orderPool($pool, $previousSeed);
            $previousPreviousPool = $this->orderPool($pool, $previousPreviousSeed);
            if (array_column($previousPool, 'question_key') === array_column($previousPreviousPool, 'question_key')) {
                $previousPool = $this->rotate($previousPool);
            }
            $previousKeys = [];
            for ($i = 0; $i < $limit; $i++) {
                $previousKeys[] = $previousPool[$i % count($previousPool)]['question_key'];
            }
            $currentKeys = array_column($selected, 'question_key');
            if ($currentKeys === $previousKeys) {
                $selected = $this->rotate($selected);
                foreach ($selected as $index => &$question) {
                    $question['number'] = $index + 1;
                }
                unset($question);
            }
        }

        return $selected;
    }

    /**
     * @param array<int, array<string, mixed>> $pool
     * @return array<int, array<string, mixed>>
     */
    private function orderPool(array $pool, string $seed): array
    {
        usort($pool, static function (array $left, array $right) use ($seed): int {
            return strcmp(
                hash('sha256', $seed . '_' . $left['question_key']),
                hash('sha256', $seed . '_' . $right['question_key'])
            );
        });
        return $pool;
    }

    /**
     * @param array<int, string> $options
     * @return array<int, string>
     */
    private function deterministicOptions(
        array $options,
        string $seed,
        string $previousSeed,
        string $previousPreviousSeed,
        string $questionKey
    ): array
    {
        $today = $this->orderOptions($options, $seed, $questionKey);
        $yesterday = $this->orderOptions($options, $previousSeed, $questionKey);
        $twoDaysAgo = $this->orderOptions($options, $previousPreviousSeed, $questionKey);
        if (count($yesterday) > 1 && $yesterday === $twoDaysAgo) {
            $yesterday = $this->rotate($yesterday);
        }
        if (count($today) > 1 && $today === $yesterday) {
            $today = $this->rotate($today);
        }
        return $today;
    }

    /**
     * @param array<int, string> $options
     * @return array<int, string>
     */
    private function orderOptions(array $options, string $seed, string $questionKey): array
    {
        usort($options, static function ($left, $right) use ($seed, $questionKey): int {
            return strcmp(
                hash('sha256', $seed . '_' . $questionKey . '_' . (string) $left),
                hash('sha256', $seed . '_' . $questionKey . '_' . (string) $right)
            );
        });
        return $options;
    }

    /**
     * @param array<int, mixed> $items
     * @return array<int, mixed>
     */
    private function rotate(array $items): array
    {
        $first = array_shift($items);
        $items[] = $first;
        return $items;
    }

    public function getTodayLog(int $userId, string $module): ?array
    {
        return $this->db->table('daily_practice_logs')
            ->where('user_id', $userId)
            ->where('module_type', $module)
            ->where('practice_date', date('Y-m-d'))
            ->get()
            ->getRowArray();
    }

    public function getStreak(int $userId, string $module): int
    {
        $today = $this->getTodayLog($userId, $module);
        if ($today !== null) {
            return (int) $today['streak_count'];
        }

        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $previous = $this->db->table('daily_practice_logs')
            ->where('user_id', $userId)
            ->where('module_type', $module)
            ->where('practice_date', $yesterday)
            ->get()
            ->getRowArray();

        return (int) ($previous['streak_count'] ?? 0);
    }

    /**
     * @param array<int, array<string, mixed>> $review
     */
    public function saveResult(
        int $userId,
        string $module,
        string $levelOrSector,
        int $score,
        int $total,
        array $review
    ): void {
        $date = date('Y-m-d');
        $existing = $this->getTodayLog($userId, $module);
        if ($existing !== null) {
            $streak = (int) $existing['streak_count'];
        } else {
            $previous = $this->db->table('daily_practice_logs')
                ->where('user_id', $userId)
                ->where('module_type', $module)
                ->where('practice_date', date('Y-m-d', strtotime('-1 day')))
                ->get()
                ->getRowArray();
            $streak = $previous === null ? 1 : (int) $previous['streak_count'] + 1;
        }

        $data = [
            'score' => $score,
            'total_questions' => $total,
            'streak_count' => $streak,
            'detail_json' => json_encode($review, JSON_UNESCAPED_UNICODE),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        if ($existing === null) {
            $data += [
                'user_id' => $userId,
                'module_type' => $module,
                'level_or_sector' => $levelOrSector,
                'practice_date' => $date,
            ];
            $this->db->table('daily_practice_logs')->insert($data);
        } else {
            $this->db->table('daily_practice_logs')
                ->where('id', $existing['id'])
                ->where('user_id', $userId)
                ->update($data);
        }
    }

    /**
     * @return array<string, string>
     */
    public function getQuestionStatuses(int $userId, string $module): array
    {
        $rows = $this->db->table('bank_question_attempts')
            ->select('question_key, question_status')
            ->where('user_id', $userId)
            ->where('module_type', $module)
            ->get()
            ->getResultArray();

        $statuses = [];
        foreach ($rows as $row) {
            $statuses[$row['question_key']] = $row['question_status'];
        }
        return $statuses;
    }

    public function saveQuestionAttempt(int $userId, string $module, string $questionKey, bool $correct): void
    {
        $builder = $this->db->table('bank_question_attempts');
        $existing = $builder->where('user_id', $userId)
            ->where('module_type', $module)
            ->where('question_key', $questionKey)
            ->get()
            ->getRowArray();
        $data = [
            'question_status' => $correct ? 'correct' : 'wrong',
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        if ($existing === null) {
            $data += ['user_id' => $userId, 'module_type' => $module, 'question_key' => $questionKey];
            $builder->insert($data);
        } else {
            $builder->where('id', $existing['id'])
                ->where('user_id', $userId)
                ->where('module_type', $module)
                ->where('question_key', $questionKey)
                ->update($data);
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getLatestLog(int $userId, string $module): ?array
    {
        return $this->db->table('daily_practice_logs')
            ->where('user_id', $userId)
            ->where('module_type', $module)
            ->orderBy('practice_date', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();
    }
}
