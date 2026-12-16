<?php

namespace App\Models;

use CodeIgniter\Model;

class SrsProgressModel extends Model
{
    protected $table = 'srs_progress';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id', 'item_type', 'item_id', 'label', 'ease_level',
        'interval_days', 'next_review_at', 'review_count',
        'streak_easy', 'updated_at',
    ];

    public function recordReview(string $itemType, string $itemId, string $label, string $ease, int $userId = 0): array
    {
        $existing = $this->where('user_id', $userId)
            ->where('item_type', $itemType)
            ->where('item_id', $itemId)
            ->first();

        $prevStreak = (int) ($existing['streak_easy'] ?? 0);
        $prevCount  = (int) ($existing['review_count'] ?? 0);

        if ($ease === 'hard') {
            $easeLevel = 1;
            $intervalDays = 1;
            $streakEasy = 0;
        } elseif ($ease === 'good') {
            $easeLevel = 2;
            $intervalDays = 3;
            $streakEasy = 0;
        } else {
            $easeLevel = 3;
            $intervalDays = $prevStreak >= 1 ? 30 : 7;
            $streakEasy = $prevStreak + 1;
        }

        $now = date('Y-m-d H:i:s');
        $nextReview = date('Y-m-d H:i:s', strtotime("+{$intervalDays} days"));

        $payload = [
            'user_id'        => $userId,
            'item_type'      => $itemType,
            'item_id'        => $itemId,
            'label'          => $label,
            'ease_level'     => $easeLevel,
            'interval_days'  => $intervalDays,
            'next_review_at' => $nextReview,
            'review_count'   => $prevCount + 1,
            'streak_easy'    => $streakEasy,
            'updated_at'     => $now,
        ];

        if ($existing !== null) {
            $this->update($existing['id'], $payload);
        } else {
            $this->insert($payload);
        }

        return $payload;
    }

    public function getDueItems(?string $itemType = null, int $userId = 0): array
    {
        $builder = $this->where('user_id', $userId)
            ->where('next_review_at <=', date('Y-m-d H:i:s'));
        if ($itemType !== null && in_array($itemType, ['hiragana', 'katakana', 'kanji', 'kosakata'], true)) {
            $builder->where('item_type', $itemType);
        }
        return $builder->orderBy('next_review_at', 'ASC')->findAll();
    }

    public function getDueCountsByType(int $userId = 0): array
    {
        $counts = ['hiragana' => 0, 'katakana' => 0, 'kanji' => 0, 'kosakata' => 0, 'total' => 0];
        $rows = $this->select('item_type, COUNT(*) AS cnt')
            ->where('user_id', $userId)
            ->where('next_review_at <=', date('Y-m-d H:i:s'))
            ->groupBy('item_type')
            ->findAll();

        foreach ($rows as $row) {
            $type = (string) ($row['item_type'] ?? '');
            if (isset($counts[$type])) {
                $counts[$type] = (int) $row['cnt'];
                $counts['total'] += (int) $row['cnt'];
            }
        }

        return $counts;
    }

    public function getProgressMapByType(string $itemType, int $userId = 0): array
    {
        $rows = $this->where('user_id', $userId)
            ->where('item_type', $itemType)
            ->findAll();
        $map = [];
        $now = time();
        foreach ($rows as $r) {
            $due = strtotime((string) $r['next_review_at']) <= $now;
            $map[(string) $r['item_id']] = [
                'ease_level'     => (int) $r['ease_level'],
                'interval_days'  => (int) $r['interval_days'],
                'next_review_at' => (string) $r['next_review_at'],
                'streak_easy'    => (int) $r['streak_easy'],
                'is_due'         => $due,
            ];
        }
        return $map;
    }
}
