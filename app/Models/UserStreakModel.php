<?php

namespace App\Models;

use CodeIgniter\Model;

class UserStreakModel extends Model
{
    protected $table = 'user_streaks';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['user_id', 'activity_date', 'minutes_spent', 'reviews_done', 'created_at'];

    public function logActivity(int $minutes = 0, int $reviews = 0, int $userId = 0): void
    {
        $today = date('Y-m-d');
        $existing = $this->where('user_id', $userId)
            ->where('activity_date', $today)
            ->first();

        if ($existing !== null) {
            $this->update($existing['id'], [
                'minutes_spent' => (int) $existing['minutes_spent'] + max(0, $minutes),
                'reviews_done'  => (int) $existing['reviews_done'] + max(0, $reviews),
            ]);
            return;
        }

        $this->insert([
            'user_id'       => $userId,
            'activity_date' => $today,
            'minutes_spent' => max(0, $minutes),
            'reviews_done'  => max(0, $reviews),
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    }

    public function getDashboardSummary(int $userId = 0, int $targetMinutes = 15): array
    {
        $rows = $this->where('user_id', $userId)
            ->orderBy('activity_date', 'DESC')
            ->findAll(60);
        $byDate = [];
        foreach ($rows as $r) {
            $byDate[(string) $r['activity_date']] = $r;
        }

        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        $streak = 0;
        $cursor = isset($byDate[$today]) ? $today : (isset($byDate[$yesterday]) ? $yesterday : null);
        while ($cursor !== null && isset($byDate[$cursor])) {
            $row = $byDate[$cursor];
            if ((int) $row['minutes_spent'] > 0 || (int) $row['reviews_done'] > 0) {
                $streak++;
                $cursor = date('Y-m-d', strtotime($cursor . ' -1 day'));
            } else {
                break;
            }
        }

        $mondayTs = strtotime('monday this week');
        $dayNames = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $weekDays = [];
        for ($i = 0; $i < 7; $i++) {
            $d = date('Y-m-d', strtotime("+{$i} days", $mondayTs));
            $mins = (int) ($byDate[$d]['minutes_spent'] ?? 0);
            $revs = (int) ($byDate[$d]['reviews_done'] ?? 0);
            $active = $mins > 0 || $revs > 0;
            $weekDays[] = [
                'label'    => $dayNames[$i],
                'date'     => $d,
                'minutes'  => $mins,
                'reviews'  => $revs,
                'active'   => $active,
                'is_today' => $d === $today,
            ];
        }

        return [
            'current_streak' => $streak,
            'today_minutes'  => (int) ($byDate[$today]['minutes_spent'] ?? 0),
            'today_reviews'  => (int) ($byDate[$today]['reviews_done'] ?? 0),
            'target_minutes' => $targetMinutes,
            'week_days'      => $weekDays,
        ];
    }
}
