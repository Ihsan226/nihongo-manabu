<?php

namespace App\Controllers;

use App\Libraries\AiEndpointGuard;
use App\Libraries\AiTutorService;
use App\Models\UserModel;
use App\Models\UserStreakModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class ReportController extends BaseController
{
    public function index(): string|RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to(site_url('login'));
        }

        $periodType = $this->request->getGet('period') === 'monthly' ? 'monthly' : 'weekly';
        $offset = max(0, min(12, (int) ($this->request->getGet('offset') ?? 0)));

        $window = $this->resolvePeriodWindow($periodType, $offset);
        $metrics = $this->collectUserMetrics($userId, $window['start'], $window['end']);

        $prevWindow = $this->resolvePeriodWindow($periodType, $offset + 1);
        $prevMetrics = $this->collectUserMetrics($userId, $prevWindow['start'], $prevWindow['end']);
        $trends = $this->buildTrendComparison($metrics, $prevMetrics);
        $metrics['aspects'] = $trends['aspects_with_trend'];

        $user = (new UserModel())->find($userId) ?? [];
        $studentInfo = [
            'name'           => trim((string) ($user['nama'] ?? session()->get('user_name') ?? 'Peserta Nihongo Step')),
            'target_jlpt'    => trim((string) ($user['jlpt_target'] ?? $user['target_jlpt'] ?? 'N5')),
            'target_goal'    => trim((string) ($user['target_goal'] ?? 'JLPT / Karier Jepang')),
            'target_minutes' => max(5, (int) ($user['target_menit_harian'] ?? 15)),
            'level_user'     => max(1, (int) ($user['level_user'] ?? 1)),
            'issued_at'      => date('d M Y'),
        ];

        $savedReport = null;
        $archiveList = [];
        try {
            $db = Database::connect();
            if ($db->tableExists('user_reports')) {
                $row = $db->table('user_reports')
                    ->where('user_id', $userId)
                    ->where('period_type', $periodType)
                    ->where('period_key', $window['key'])
                    ->get()
                    ->getRowArray();
                if ($row !== null) {
                    $row['ai_summary'] = json_decode((string) ($row['ai_summary_json'] ?? '{}'), true) ?: null;
                    $savedReport = $row;
                }

                $archiveList = $db->table('user_reports')
                    ->select('id, period_type, period_key, period_start, period_end, updated_at')
                    ->where('user_id', $userId)
                    ->orderBy('period_end', 'DESC')
                    ->limit(12)
                    ->get()
                    ->getResultArray();
            }
        } catch (\Throwable $e) {
            log_message('error', 'Failed to load user_reports: {msg}', ['msg' => $e->getMessage()]);
        }

        return view('report/index', [
            'userId'      => $userId,
            'periodType'  => $periodType,
            'offset'      => $offset,
            'window'      => $window,
            'metrics'     => $metrics,
            'trends'      => $trends,
            'studentInfo' => $studentInfo,
            'savedReport' => $savedReport,
            'archiveList' => $archiveList,
        ]);
    }

    public function generate(): ResponseInterface
    {
        $blocked = AiEndpointGuard::enforce($this->request, $this->response);
        if ($blocked !== null) {
            return $blocked;
        }

        $userId = (int) session()->get('user_id');
        $payload = $this->request->getJSON(true);
        if (!\is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $periodType = ($payload['period_type'] ?? 'weekly') === 'monthly' ? 'monthly' : 'weekly';
        $offset = max(0, min(12, (int) ($payload['offset'] ?? 0)));

        $window = $this->resolvePeriodWindow($periodType, $offset);
        $metrics = $this->collectUserMetrics($userId, $window['start'], $window['end']);

        $prevWindow = $this->resolvePeriodWindow($periodType, $offset + 1);
        $prevMetrics = $this->collectUserMetrics($userId, $prevWindow['start'], $prevWindow['end']);
        $trends = $this->buildTrendComparison($metrics, $prevMetrics);
        $metrics['aspects'] = $trends['aspects_with_trend'];

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        $service = new AiTutorService();
        try {
            $aiSummary = $service->generateLearningReport($metrics, $window['label']);
        } catch (\Throwable $e) {
            log_message('error', 'Report AI generation failed: {msg}', ['msg' => $e->getMessage()]);
            $aiSummary = $service->generateLearningReportLocal($metrics, $window['label']);
        }

        $now = date('Y-m-d H:i:s');
        try {
            $db = Database::connect();
            if ($db->tableExists('user_reports')) {
                $existing = $db->table('user_reports')
                    ->where('user_id', $userId)
                    ->where('period_type', $periodType)
                    ->where('period_key', $window['key'])
                    ->get()
                    ->getRowArray();

                $record = [
                    'user_id'         => $userId,
                    'period_type'     => $periodType,
                    'period_key'      => $window['key'],
                    'period_start'    => $window['start'],
                    'period_end'      => $window['end'],
                    'metrics_json'    => json_encode($metrics, JSON_UNESCAPED_UNICODE),
                    'ai_summary_json' => json_encode($aiSummary, JSON_UNESCAPED_UNICODE),
                    'updated_at'      => $now,
                ];

                if ($existing !== null) {
                    $db->table('user_reports')->where('id', $existing['id'])->update($record);
                } else {
                    $record['created_at'] = $now;
                    $db->table('user_reports')->insert($record);
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'Failed to persist user_reports: {msg}', ['msg' => $e->getMessage()]);
        }

        return $this->response->setJSON([
            'ok'         => true,
            'ai_summary' => $aiSummary,
            'updated_at' => $now,
            'csrfToken'  => csrf_token(),
            'csrfHash'   => csrf_hash(),
        ]);
    }

    /**
     * @return array{start:string, end:string, key:string, label:string}
     */
    private function resolvePeriodWindow(string $periodType, int $offset): array
    {
        if ($periodType === 'monthly') {
            $baseTs = strtotime("-{$offset} months");
            $start = date('Y-m-01', $baseTs);
            $end = $offset === 0 ? date('Y-m-d') : date('Y-m-t', $baseTs);
            $key = date('Y-m', $baseTs);
            $label = date('F Y', $baseTs) . " ({$start} s/d {$end})";
            return ['start' => $start, 'end' => $end, 'key' => $key, 'label' => $label];
        }

        $daysBackStart = 6 + ($offset * 7);
        $daysBackEnd = $offset * 7;
        $start = date('Y-m-d', strtotime("-{$daysBackStart} days"));
        $end = date('Y-m-d', strtotime("-{$daysBackEnd} days"));
        $key = $start . '_' . $end;
        $label = date('d M Y', strtotime($start)) . ' – ' . date('d M Y', strtotime($end));
        return ['start' => $start, 'end' => $end, 'key' => $key, 'label' => $label];
    }

    /**
     * @return array<string, mixed>
     */
    private function collectUserMetrics(int $userId, string $startDate, string $endDate): array
    {
        $db = Database::connect();
        $startDt = $startDate . ' 00:00:00';
        $endDt = $endDate . ' 23:59:59';

        $user = (new UserModel())->find($userId);
        $targetMinutes = max(5, (int) ($user['target_menit_harian'] ?? 15));
        $streakSummary = (new UserStreakModel())->getDashboardSummary($userId, $targetMinutes);

        // 1. Aktivitas, Kehadiran & Target Harian
        $activeDays = 0;
        $targetDaysMet = 0;
        $totalMinutes = 0;
        $totalReviews = 0;
        if ($db->tableExists('user_streaks')) {
            $streakRows = $db->table('user_streaks')
                ->where('user_id', $userId)
                ->where('activity_date >=', $startDate)
                ->where('activity_date <=', $endDate)
                ->get()
                ->getResultArray();
            foreach ($streakRows as $r) {
                $m = (int) ($r['minutes_spent'] ?? 0);
                $rev = (int) ($r['reviews_done'] ?? 0);
                if ($m > 0 || $rev > 0) {
                    $activeDays++;
                }
                if ($m >= $targetMinutes) {
                    $targetDaysMet++;
                }
                $totalMinutes += $m;
                $totalReviews += $rev;
            }
        }

        // 2. SRS Progress per item_type & Dokkai / Reading-Speaking
        $srsByType = [
            'hiragana' => 0,
            'katakana' => 0,
            'kanji'    => 0,
            'kosakata' => 0,
            'partikel' => 0,
        ];
        $easeSums = [
            'kana'     => ['sum' => 0, 'cnt' => 0],
            'mojigoi'  => ['sum' => 0, 'cnt' => 0],
            'partikel' => ['sum' => 0, 'cnt' => 0],
            'dokkai'   => ['sum' => 0, 'cnt' => 0],
            'speaking' => ['sum' => 0, 'cnt' => 0],
        ];
        $srsTotalReviewed = 0;
        $srsMastered = 0;
        $dokkaiCount = 0;
        $readingSpeakingCount = 0;

        if ($db->tableExists('srs_progress')) {
            $srsRows = $db->table('srs_progress')
                ->select('item_type, item_id, ease_level')
                ->where('user_id', $userId)
                ->where('updated_at >=', $startDt)
                ->where('updated_at <=', $endDt)
                ->get()
                ->getResultArray();

            foreach ($srsRows as $sr) {
                $srsTotalReviewed++;
                $ease = max(1, min(3, (int) ($sr['ease_level'] ?? 1)));
                if ($ease >= 2) {
                    $srsMastered++;
                }
                $t = strtolower((string) ($sr['item_type'] ?? ''));
                if (isset($srsByType[$t])) {
                    $srsByType[$t]++;
                }
                $itemId = (string) ($sr['item_id'] ?? '');

                if (in_array($t, ['hiragana', 'katakana'], true)) {
                    $easeSums['kana']['sum'] += $ease;
                    $easeSums['kana']['cnt']++;
                } elseif (in_array($t, ['kanji', 'kosakata'], true) && !str_starts_with($itemId, 'dokkai_') && !str_starts_with($itemId, 'rs_')) {
                    $easeSums['mojigoi']['sum'] += $ease;
                    $easeSums['mojigoi']['cnt']++;
                } elseif ($t === 'partikel') {
                    $easeSums['partikel']['sum'] += $ease;
                    $easeSums['partikel']['cnt']++;
                }

                if (str_starts_with($itemId, 'dokkai_')) {
                    $dokkaiCount++;
                    $easeSums['dokkai']['sum'] += $ease;
                    $easeSums['dokkai']['cnt']++;
                } elseif (str_starts_with($itemId, 'rs_')) {
                    $readingSpeakingCount++;
                    $easeSums['speaking']['sum'] += $ease;
                    $easeSums['speaking']['cnt']++;
                }
            }
        }

        // 3. Sakubun (Menulis)
        $sakubunCount = 0;
        $sakubunAiCount = 0;
        if ($db->tableExists('sakubun_history')) {
            $sakRows = $db->table('sakubun_history')
                ->select('source')
                ->where('user_id', $userId)
                ->where('created_at >=', $startDt)
                ->where('created_at <=', $endDt)
                ->get()
                ->getResultArray();
            $sakubunCount = count($sakRows);
            foreach ($sakRows as $sr) {
                if (($sr['source'] ?? '') === 'gemini') {
                    $sakubunAiCount++;
                }
            }
        }

        // 4. JLPT / Tryout
        $jlptAttempts = 0;
        $jlptAvgScore = 0;
        $jlptPassed = 0;
        $jlptMojiAvg = null;
        $jlptBunpouDokkaiAvg = null;
        if ($db->tableExists('jlpt_hasil_ujian')) {
            $examRows = $db->table('jlpt_hasil_ujian')
                ->select('skor_total, skor_moji_goi, skor_bunpou_dokkai, lulus')
                ->where('user_id', $userId)
                ->where('created_at >=', $startDt)
                ->where('created_at <=', $endDt)
                ->get()
                ->getResultArray();
            $jlptAttempts = count($examRows);
            if ($jlptAttempts > 0) {
                $sum = 0;
                $mojiSum = 0;
                $bdSum = 0;
                foreach ($examRows as $er) {
                    $sum += (int) ($er['skor_total'] ?? 0);
                    $mojiSum += (int) ($er['skor_moji_goi'] ?? 0);
                    $bdSum += (int) ($er['skor_bunpou_dokkai'] ?? 0);
                    if (!empty($er['lulus'])) {
                        $jlptPassed++;
                    }
                }
                $jlptAvgScore = (int) round($sum / $jlptAttempts);
                if ($mojiSum > 0) {
                    $jlptMojiAvg = (int) round($mojiSum / $jlptAttempts);
                }
                if ($bdSum > 0) {
                    $jlptBunpouDokkaiAvg = (int) round($bdSum / $jlptAttempts);
                }
            }
        }

        // 5. Simulasi Mensetsu AI
        $mensetsuCount = 0;
        $mensetsuAvgScore = 0;
        if ($db->tableExists('ai_mensetsu_sessions')) {
            $mRows = $db->table('ai_mensetsu_sessions')
                ->select('score_overall')
                ->where('user_id', $userId)
                ->where('status', 'completed')
                ->where('created_at >=', $startDt)
                ->where('created_at <=', $endDt)
                ->get()
                ->getResultArray();
            $mensetsuCount = count($mRows);
            if ($mensetsuCount > 0) {
                $mSum = 0;
                foreach ($mRows as $mr) {
                    $mSum += (int) ($mr['score_overall'] ?? 0);
                }
                $mensetsuAvgScore = (int) round($mSum / $mensetsuCount);
            }
        }

        // 6. Kelemahan / Mistake Vault
        $topMistakes = [];
        $activeMistakesCount = 0;
        $particleMistakes = 0;
        if ($db->tableExists('user_mistakes')) {
            $activeMistakesCount = $db->table('user_mistakes')
                ->where('user_id', $userId)
                ->where('is_resolved', 0)
                ->countAllResults();

            $particleMistakes = $db->table('user_mistakes')
                ->where('user_id', $userId)
                ->where('module_type', 'partikel')
                ->where('is_resolved', 0)
                ->countAllResults();

            $topMistakes = $db->table('user_mistakes')
                ->select('module_type, level_or_sector, question_text, user_answer, correct_answer, updated_at')
                ->where('user_id', $userId)
                ->where('updated_at >=', $startDt)
                ->where('updated_at <=', $endDt)
                ->orderBy('updated_at', 'DESC')
                ->limit(6)
                ->get()
                ->getResultArray();

            if ($topMistakes === []) {
                $topMistakes = $db->table('user_mistakes')
                    ->select('module_type, level_or_sector, question_text, user_answer, correct_answer, updated_at')
                    ->where('user_id', $userId)
                    ->where('is_resolved', 0)
                    ->orderBy('updated_at', 'DESC')
                    ->limit(5)
                    ->get()
                    ->getResultArray();
            }
        }

        // 7. Susun 6 Aspek Nilai Raport Formal
        $easeToScore = static function (array $bucket): ?int {
            if (($bucket['cnt'] ?? 0) <= 0) {
                return null;
            }
            $avgEase = $bucket['sum'] / $bucket['cnt']; // 1..3
            return (int) min(100, max(45, round(($avgEase / 3) * 100)));
        };

        $kanaScore = $easeToScore($easeSums['kana']);

        $mojiSrsScore = $easeToScore($easeSums['mojigoi']);
        $mojiScore = ($mojiSrsScore !== null && $jlptMojiAvg !== null)
            ? (int) round(($mojiSrsScore + min(100, $jlptMojiAvg)) / 2)
            : ($mojiSrsScore ?? ($jlptMojiAvg !== null ? min(100, $jlptMojiAvg) : null));

        $partikelSrsScore = $easeToScore($easeSums['partikel']);
        $bunpouScore = $partikelSrsScore ?? ($jlptBunpouDokkaiAvg !== null ? min(100, $jlptBunpouDokkaiAvg) : null);
        if ($bunpouScore !== null && $particleMistakes > 0) {
            $bunpouScore = max(40, $bunpouScore - min(15, $particleMistakes * 3));
        }

        $dokkaiSrsScore = $easeToScore($easeSums['dokkai']);
        $dokkaiScore = $dokkaiSrsScore ?? ($jlptBunpouDokkaiAvg !== null ? min(100, $jlptBunpouDokkaiAvg) : null);

        $sakubunScore = $sakubunCount > 0
            ? min(95, 72 + ($sakubunCount * 4) + ($sakubunAiCount > 0 ? 5 : 0))
            : null;

        $speakSrsScore = $easeToScore($easeSums['speaking']);
        $speakScore = ($mensetsuCount > 0 && $speakSrsScore !== null)
            ? (int) round(($mensetsuAvgScore + $speakSrsScore) / 2)
            : ($mensetsuCount > 0 ? $mensetsuAvgScore : $speakSrsScore);

        $rawAspects = [
            [
                'no'           => 1,
                'name'         => 'Huruf (Hiragana & Katakana)',
                'activity'     => ($srsByType['hiragana'] + $srsByType['katakana']) > 0
                    ? ($srsByType['hiragana'] + $srsByType['katakana']) . ' ulasan SRS'
                    : 'Belum ada ulasan',
                'score'        => $kanaScore,
                'action_url'   => site_url('hiragana'),
                'action_label' => ($kanaScore !== null && $kanaScore < 75) ? 'Latih Ulang' : 'Tingkatkan',
            ],
            [
                'no'           => 2,
                'name'         => 'Kanji & Kosakata (Moji-Goi / SRS)',
                'activity'     => ($srsByType['kanji'] + $srsByType['kosakata']) . ' ulasan' . ($jlptAttempts > 0 ? " · {$jlptAttempts} JLPT" : ''),
                'score'        => $mojiScore,
                'action_url'   => site_url('kanji'),
                'action_label' => ($mojiScore !== null && $mojiScore < 75) ? 'Latih Ulang' : 'Tingkatkan',
            ],
            [
                'no'           => 3,
                'name'         => 'Tata Bahasa & Partikel (Bunpou)',
                'activity'     => $srsByType['partikel'] . ' ulasan partikel' . ($particleMistakes > 0 ? " · {$particleMistakes} koreksi" : ''),
                'score'        => $bunpouScore,
                'action_url'   => site_url('partikel'),
                'action_label' => ($bunpouScore !== null && $bunpouScore < 75) ? 'Latih Ulang' : 'Tingkatkan',
            ],
            [
                'no'           => 4,
                'name'         => 'Membaca & Pemahaman (Dokkai / Yomu)',
                'activity'     => ($dokkaiCount > 0 || $readingSpeakingCount > 0)
                    ? "Dokkai {$dokkaiCount} · Baca {$readingSpeakingCount}"
                    : ($jlptAttempts > 0 ? "{$jlptAttempts} tryout JLPT" : 'Belum ada sesi'),
                'score'        => $dokkaiScore,
                'action_url'   => site_url('dokkai'),
                'action_label' => ($dokkaiScore !== null && $dokkaiScore < 75) ? 'Latih Ulang' : 'Tingkatkan',
            ],
            [
                'no'           => 5,
                'name'         => 'Menulis (Sakubun / Genkouyoushi)',
                'activity'     => $sakubunCount > 0 ? "{$sakubunCount} karangan Sakubun" : 'Belum ada latihan',
                'score'        => $sakubunScore,
                'action_url'   => site_url('latihan-menulis'),
                'action_label' => ($sakubunScore !== null && $sakubunScore < 75) ? 'Latih Ulang' : 'Tingkatkan',
            ],
            [
                'no'           => 6,
                'name'         => 'Berbicara & Wawancara (Hanasu / Mensetsu AI)',
                'activity'     => ($mensetsuCount > 0 || $readingSpeakingCount > 0)
                    ? "Mensetsu {$mensetsuCount} · Ucap {$readingSpeakingCount}"
                    : 'Belum ada sesi',
                'score'        => $speakScore,
                'action_url'   => site_url('kaiwa/ai-mensetsu'),
                'action_label' => ($speakScore !== null && $speakScore < 75) ? 'Latih Ulang' : 'Tingkatkan',
            ],
        ];

        $scoredValues = [];
        $aspects = [];
        foreach ($rawAspects as $asp) {
            $grade = $this->resolvePredicate($asp['score']);
            $asp['predicate'] = $grade['predicate'];
            $asp['status'] = $grade['status'];
            $asp['badge_class'] = $grade['badge_class'];
            $aspects[] = $asp;
            if ($asp['score'] !== null) {
                $scoredValues[] = $asp['score'];
            }
        }

        $overallAvg = $scoredValues !== [] ? (int) round(array_sum($scoredValues) / count($scoredValues)) : null;
        $overallGrade = $this->resolvePredicate($overallAvg);

        return [
            'current_streak'         => (int) ($streakSummary['current_streak'] ?? 0),
            'active_days'            => $activeDays,
            'target_days_met'        => $targetDaysMet,
            'total_minutes'          => $totalMinutes,
            'total_reviews'          => $totalReviews,
            'srs_total_reviewed'     => $srsTotalReviewed,
            'srs_mastered'           => $srsMastered,
            'srs_by_type'            => $srsByType,
            'sakubun_count'          => $sakubunCount,
            'dokkai_count'           => $dokkaiCount,
            'reading_speaking_count' => $readingSpeakingCount,
            'jlpt_attempts'          => $jlptAttempts,
            'jlpt_avg_score'         => $jlptAvgScore,
            'jlpt_passed'            => $jlptPassed,
            'mensetsu_count'         => $mensetsuCount,
            'mensetsu_avg_score'     => $mensetsuAvgScore,
            'active_mistakes_count'  => $activeMistakesCount,
            'top_mistakes'           => $topMistakes,
            'aspects'                => $aspects,
            'overall_average'        => $overallAvg,
            'overall_predicate'      => $overallGrade['predicate'],
            'overall_status'         => $overallGrade['status'],
            'overall_badge_class'    => $overallGrade['badge_class'],
        ];
    }

    /**
     * @return array{predicate:string, status:string, badge_class:string}
     */
    private function resolvePredicate(?int $score): array
    {
        if ($score === null) {
            return ['predicate' => 'Belum Dinilai', 'status' => 'Belum Ada Data', 'badge_class' => 'is-none'];
        }
        if ($score >= 85) {
            return ['predicate' => 'A', 'status' => 'Sangat Baik', 'badge_class' => 'is-a'];
        }
        if ($score >= 70) {
            return ['predicate' => 'B', 'status' => 'Baik', 'badge_class' => 'is-b'];
        }
        if ($score >= 55) {
            return ['predicate' => 'C', 'status' => 'Cukup / Perlu Latihan', 'badge_class' => 'is-c'];
        }
        return ['predicate' => 'D', 'status' => 'Perlu Pendampingan', 'badge_class' => 'is-d'];
    }

    /**
     * @param array<string, mixed> $curr
     * @param array<string, mixed> $prev
     * @return array<string, mixed>
     */
    private function buildTrendComparison(array $curr, array $prev): array
    {
        $fmtDelta = static function (int $diff, string $unit): array {
            if ($diff > 0) {
                return ['label' => "+{$diff} {$unit}", 'class' => 'is-up'];
            }
            if ($diff < 0) {
                return ['label' => "{$diff} {$unit}", 'class' => 'is-down'];
            }
            return ['label' => 'Stabil', 'class' => 'is-flat'];
        };

        $currSessions = (int) $curr['sakubun_count'] + (int) $curr['dokkai_count'] + (int) $curr['reading_speaking_count'];
        $prevSessions = (int) $prev['sakubun_count'] + (int) $prev['dokkai_count'] + (int) $prev['reading_speaking_count'];
        $currTests = (int) $curr['jlpt_attempts'] + (int) $curr['mensetsu_count'];
        $prevTests = (int) $prev['jlpt_attempts'] + (int) $prev['mensetsu_count'];

        $prevByNo = [];
        foreach ((array) ($prev['aspects'] ?? []) as $pa) {
            $prevByNo[(int) ($pa['no'] ?? 0)] = $pa['score'] ?? null;
        }

        $aspectsWithTrend = [];
        foreach ((array) ($curr['aspects'] ?? []) as $ca) {
            $no = (int) ($ca['no'] ?? 0);
            $cScore = $ca['score'] ?? null;
            $pScore = $prevByNo[$no] ?? null;

            if ($cScore !== null && $pScore !== null) {
                $diff = (int) $cScore - (int) $pScore;
                if ($diff > 0) {
                    $ca['trend_label'] = "+{$diff} poin";
                    $ca['trend_class'] = 'is-up';
                } elseif ($diff < 0) {
                    $ca['trend_label'] = "{$diff} poin";
                    $ca['trend_class'] = 'is-down';
                } else {
                    $ca['trend_label'] = 'Stabil';
                    $ca['trend_class'] = 'is-flat';
                }
            } elseif ($cScore !== null) {
                $ca['trend_label'] = 'Baru dimulai';
                $ca['trend_class'] = 'is-up';
            } else {
                $ca['trend_label'] = 'Belum ada pembanding';
                $ca['trend_class'] = 'is-flat';
            }
            $aspectsWithTrend[] = $ca;
        }

        return [
            'minutes'            => $fmtDelta((int) $curr['total_minutes'] - (int) $prev['total_minutes'], 'menit'),
            'srs'                => $fmtDelta((int) $curr['srs_total_reviewed'] - (int) $prev['srs_total_reviewed'], 'item'),
            'sessions'           => $fmtDelta($currSessions - $prevSessions, 'sesi'),
            'tests'              => $fmtDelta($currTests - $prevTests, 'tes'),
            'aspects_with_trend' => $aspectsWithTrend,
        ];
    }
}
