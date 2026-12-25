<?php

namespace App\Models;

use CodeIgniter\Model;

class GamificationModel extends Model
{
    protected $table = 'daily_quests';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id', 'quest_date', 'quest_code', 'title',
        'target_count', 'current_count', 'reward_xp', 'claimed',
    ];

    public const BADGE_CATALOG = [
        'first_step'    => ['name' => 'Langkah Pertama', 'desc' => 'Menyelesaikan aktivitas belajar atau ulasan SRS pertama.', 'icon' => '🌱'],
        'streak_7'      => ['name' => 'Api 7 Hari',      'desc' => 'Mempertahankan Daily Streak minimal 7 hari berturut-turut.', 'icon' => '🔥'],
        'master_kana'   => ['name' => 'Master Kana',     'desc' => 'Mengulas minimal 25 karakter Hiragana atau Katakana di SRS.', 'icon' => 'あ'],
        'srs_100'       => ['name' => '100 Kartu SRS',   'desc' => 'Menguasai dan mengulas minimal 100 kartu SRS.', 'icon' => '📚'],
        'siap_mensetsu' => ['name' => 'Siap Mensetsu',   'desc' => 'Menyelesaikan minimal 1 simulasi skenario Kaiwa atau Mensetsu.', 'icon' => '💼'],
        'penakluk_jlpt' => ['name' => 'Penakluk JLPT',   'desc' => 'Lulus dalam Simulasi atau Ujian Resmi JLPT.', 'icon' => '🏆'],
    ];

    /**
     * @return list<array<string, mixed>>
     */
    public function getOrInitTodayQuests(int $userId): array
    {
        $today = date('Y-m-d');
        $defaults = [
            ['quest_code' => 'srs_10',   'title' => 'Selesaikan 10 ulasan SRS',            'target_count' => 10, 'reward_xp' => 30],
            ['quest_code' => 'kaiwa_1',  'title' => 'Latih 1 skenario Kaiwa / Mensetsu',   'target_count' => 1,  'reward_xp' => 35],
            ['quest_code' => 'study_10', 'title' => 'Belajar minimal 10 menit hari ini',   'target_count' => 10, 'reward_xp' => 40],
        ];

        $existing = $this->where('user_id', $userId)
            ->where('quest_date', $today)
            ->findAll();

        $existingCodes = array_column($existing, 'quest_code');
        foreach ($defaults as $q) {
            if (!in_array($q['quest_code'], $existingCodes, true)) {
                $this->insert([
                    'user_id'       => $userId,
                    'quest_date'    => $today,
                    'quest_code'    => $q['quest_code'],
                    'title'         => $q['title'],
                    'target_count'  => $q['target_count'],
                    'current_count' => 0,
                    'reward_xp'     => $q['reward_xp'],
                    'claimed'       => 0,
                ]);
            }
        }

        return $this->where('user_id', $userId)
            ->where('quest_date', $today)
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    public function incrementQuest(int $userId, string $questCode, int $amount = 1): void
    {
        if ($amount <= 0) {
            return;
        }
        $this->getOrInitTodayQuests($userId);
        $today = date('Y-m-d');
        $quest = $this->where('user_id', $userId)
            ->where('quest_date', $today)
            ->where('quest_code', $questCode)
            ->first();

        if ($quest !== null) {
            $nextCount = min((int) $quest['target_count'], (int) $quest['current_count'] + $amount);
            $this->update($quest['id'], ['current_count' => $nextCount]);
        }
    }

    /**
     * @return array{ok:bool, message:string, reward_xp?:int, user?:array<string,mixed>|null}
     */
    public function claimQuest(int $userId, int $questId): array
    {
        $quest = $this->where('id', $questId)->where('user_id', $userId)->first();
        if ($quest === null) {
            return ['ok' => false, 'message' => 'Misi tidak ditemukan.'];
        }
        if ((int) $quest['claimed'] === 1) {
            return ['ok' => false, 'message' => 'Bonus misi sudah diklaim.'];
        }
        if ((int) $quest['current_count'] < (int) $quest['target_count']) {
            return ['ok' => false, 'message' => 'Misi belum selesai.'];
        }

        $this->update($questId, ['claimed' => 1]);
        $reward = (int) $quest['reward_xp'];
        $updatedUser = $userId > 0 ? (new UserModel())->addXp($userId, $reward) : null;

        return [
            'ok'        => true,
            'message'   => "Berhasil klaim +{$reward} XP!",
            'reward_xp' => $reward,
            'user'      => $updatedUser,
        ];
    }

    public function awardActivityXp(int $userId, string $activityType): void
    {
        $xpMap = [
            'srs'   => 10,
            'drill' => 20,
            'kaiwa' => 25,
            'jlpt'  => 100,
        ];
        $xp = $xpMap[$activityType] ?? 0;

        if ($userId > 0 && $xp > 0) {
            (new UserModel())->addXp($userId, $xp);
        }

        if ($activityType === 'srs') {
            $this->incrementQuest($userId, 'srs_10', 1);
        } elseif ($activityType === 'kaiwa') {
            $this->incrementQuest($userId, 'kaiwa_1', 1);
        }

        $this->checkAndUnlockBadges($userId, $activityType);
    }

    public function checkAndUnlockBadges(int $userId, string $trigger = ''): void
    {
        $this->unlockBadge($userId, 'first_step');

        if ($trigger === 'kaiwa') {
            $this->unlockBadge($userId, 'siap_mensetsu');
        }

        $kanaReviewed = $this->db->table('srs_progress')
            ->where('user_id', $userId)
            ->whereIn('item_type', ['hiragana', 'katakana'])
            ->countAllResults();
        if ($kanaReviewed >= 25) {
            $this->unlockBadge($userId, 'master_kana');
        }

        $streakSummary = (new UserStreakModel())->getDashboardSummary($userId);
        if (($streakSummary['current_streak'] ?? 0) >= 7) {
            $this->unlockBadge($userId, 'streak_7');
        }

        $passedJlpt = $this->db->table('jlpt_hasil_ujian')
            ->where('lulus', 1)
            ->where('user_id', $userId)
            ->countAllResults();
        if ($passedJlpt > 0) {
            $this->unlockBadge($userId, 'penakluk_jlpt');
        }

        $totalSrs = $this->db->table('srs_progress')
            ->where('user_id', $userId)
            ->countAllResults();
        if ($totalSrs >= 100) {
            $this->unlockBadge($userId, 'srs_100');
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getWeeklyLeaderboard(int $limit = 8): array
    {
        $weekStart = date('Y-m-d', strtotime('-6 days'));
        $rows = $this->db->table('users u')
            ->select('u.id, u.nama, u.level_user, u.total_xp, COALESCE(SUM(s.reviews_done), 0) AS weekly_reviews, COALESCE(SUM(s.minutes_spent), 0) AS weekly_minutes')
            ->join('user_streaks s', 's.user_id = u.id AND s.activity_date >= ' . $this->db->escape($weekStart), 'left')
            ->groupBy('u.id')
            ->orderBy('u.total_xp', 'DESC')
            ->orderBy('weekly_reviews', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();

        return $rows;
    }

    public function unlockBadge(int $userId, string $code): void
    {
        if (!isset(self::BADGE_CATALOG[$code])) {
            return;
        }
        $exists = $this->db->table('user_achievements')
            ->where('user_id', $userId)
            ->where('badge_code', $code)
            ->countAllResults();

        if ($exists > 0) {
            return;
        }

        $meta = self::BADGE_CATALOG[$code];
        $this->db->table('user_achievements')->insert([
            'user_id'     => $userId,
            'badge_code'  => $code,
            'badge_name'  => $meta['name'],
            'badge_desc'  => $meta['desc'],
            'unlocked_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getBadgesWithStatus(int $userId): array
    {
        $rows = $this->db->table('user_achievements')
            ->where('user_id', $userId)
            ->get()
            ->getResultArray();
        $unlockedMap = [];
        foreach ($rows as $r) {
            $unlockedMap[$r['badge_code']] = $r['unlocked_at'];
        }

        $result = [];
        foreach (self::BADGE_CATALOG as $code => $meta) {
            $result[] = [
                'code'        => $code,
                'name'        => $meta['name'],
                'desc'        => $meta['desc'],
                'icon'        => $meta['icon'],
                'unlocked'    => isset($unlockedMap[$code]),
                'unlocked_at' => $unlockedMap[$code] ?? null,
            ];
        }
        return $result;
    }
}
