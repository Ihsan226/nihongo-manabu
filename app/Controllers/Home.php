<?php

namespace App\Controllers;

use App\Models\GamificationModel;
use App\Models\HiraganaModel;
use App\Models\KatakanaModel;
use App\Models\SrsProgressModel;
use App\Models\UserModel;
use App\Models\UserStreakModel;
use App\Libraries\DailyPracticeService;

class Home extends BaseController
{
    public function index(): string
    {
        $db = \Config\Database::connect();
        $userId = (int) (session()->get('user_id') ?? 0);
        $user = $userId > 0 ? (new UserModel())->find($userId) : null;
        $targetMinutes = (int) ($user['target_menit_harian'] ?? 15);

        $srsModel = new SrsProgressModel();
        $streakModel = new UserStreakModel();
        $gamification = new GamificationModel();

        $dueCounts = $srsModel->getDueCountsByType($userId);
        $streak = $streakModel->getDashboardSummary($userId, $targetMinutes);
        $dailyQuests = $gamification->getOrInitTodayQuests($userId);
        $dailyPractice = new DailyPracticeService();
        $jlptDaily = $userId > 0 ? $dailyPractice->getTodayLog($userId, 'jlpt') : null;
        $sswDaily = $userId > 0 ? $dailyPractice->getTodayLog($userId, 'ssw') : null;

        // Hitung kesiapan JLPT N5-N1 (gabungan progres SRS + rata-rata skor ujian JLPT)
        $totalSrs = $srsModel->where('user_id', $userId)->countAllResults();
        $srsBasePct = min(100, (int) round(($totalSrs / 200) * 100));

        $examRows = $db->table('jlpt_hasil_ujian')
            ->select('level, AVG(skor_total) AS avg_score')
            ->where('user_id', $userId)
            ->groupBy('level')
            ->get()
            ->getResultArray();
        $examAvg = [];
        foreach ($examRows as $er) {
            $examAvg[$er['level']] = (float) $er['avg_score'];
        }

        $jlptReadiness = [];
        foreach (['N5', 'N4', 'N3', 'N2', 'N1'] as $lvl) {
            $examPct = isset($examAvg[$lvl]) ? min(100, (int) round(($examAvg[$lvl] / 180) * 100)) : 0;
            $levelFactor = match ($lvl) {
                'N5' => $srsBasePct,
                'N4' => (int) round($srsBasePct * 0.6),
                'N3' => (int) round($srsBasePct * 0.35),
                'N2' => (int) round($srsBasePct * 0.2),
                'N1' => (int) round($srsBasePct * 0.1),
            };
            $score = $examPct > 0 ? (int) round(($levelFactor + $examPct) / 2) : $levelFactor;
            $jlptReadiness[$lvl] = [
                'percent'  => min(100, $score),
                'exam_avg' => isset($examAvg[$lvl]) ? (int) round($examAvg[$lvl]) : null,
            ];
        }

        $sswSummary = (new \App\Models\SswModel())->getReadinessSummary($userId);
        $leaderboard = $gamification->getWeeklyLeaderboard(6);
        $badges = $userId > 0 ? $gamification->getBadgesWithStatus($userId) : [];

        return view('welcome_message', [
            'counts' => [
                'hiragana' => $db->table('hiragana')->countAllResults(),
                'katakana' => $db->table('katakana')->countAllResults(),
                'kanji'    => $db->table('kanji')->countAllResults(),
                'kosakata' => $db->table('kosakata')->countAllResults(),
                'partikel' => $db->table('partikel')->countAllResults(),
            ],
            'dueCounts'     => $dueCounts,
            'streak'        => $streak,
            'jlptReadiness' => $jlptReadiness,
            'dailyQuests'   => $dailyQuests,
            'currentUser'   => $user,
            'sswSummary'    => $sswSummary,
            'jlptDailyPractice' => $jlptDaily,
            'sswDailyPractice' => $sswDaily,
            'leaderboard'   => $leaderboard,
            'badges'        => $badges,
        ]);
    }

    public function hiragana(): string
    {
        return $this->kanaPage('hiragana');
    }

    public function katakana(): string
    {
        return $this->kanaPage('katakana');
    }

    private function kanaPage(string $type): string
    {
        $model = $type === 'hiragana' ? new HiraganaModel() : new KatakanaModel();
        $letters = $model->orderBy('urutan', 'ASC')->findAll();

        $groups = [
            'dasar'    => [],
            'dakuten'  => [],
            'yoon'     => [],
            'ekstensi' => [],
        ];
        $counts = [
            'all'      => count($letters),
            'dasar'    => 0,
            'dakuten'  => 0,
            'yoon'     => 0,
            'ekstensi' => 0,
        ];

        foreach ($letters as $letter) {
            $kat = $letter['kategori'] ?? 'dasar';
            $groups[$kat][$letter['baris']][] = $letter;
            if (isset($counts[$kat])) {
                $counts[$kat]++;
            }
        }

        $userId = (int) (session()->get('user_id') ?? 0);
        $srsModel = new SrsProgressModel();
        $srsMap = $srsModel->getProgressMapByType($type, $userId);
        $dueCount = count(array_filter($srsMap, static fn(array $s): bool => (bool) ($s['is_due'] ?? false)));

        return view('kana', [
            'type'     => $type,
            'groups'   => $groups,
            'counts'   => $counts,
            'letters'  => $letters,
            'srsMap'   => $srsMap,
            'dueCount' => $dueCount,
        ]);
    }
}
