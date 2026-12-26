<?php

namespace App\Controllers;

use App\Models\JlptModel;
use App\Libraries\DailyPracticeService;
use App\Libraries\VideoLearningFetcher;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class JlptController extends BaseController
{
    private function normalizeLevel(?string $level): string
    {
        $upper = strtoupper(trim((string) $level));
        return in_array($upper, JlptModel::LEVELS, true) ? $upper : 'N5';
    }

    public function index(): string
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $level = $this->normalizeLevel($this->request->getGet('level') ?? 'N5');
        $model = new JlptModel();
        $practice = new DailyPracticeService();
        $videoFetcher = new VideoLearningFetcher();
        $learningVideos = $videoFetcher->getVideos('jlpt');
        foreach ($learningVideos as &$video) {
            $video['watched'] = $userId > 0 && $videoFetcher->wasWatched($userId, $video['id'], 'jlpt');
        }
        unset($video);
        $dailyLog = $userId > 0 ? $practice->getTodayLog($userId, 'jlpt') : null;
        if ($dailyLog !== null && $dailyLog['level_or_sector'] !== $level) {
            $dailyLog = null;
        }

        return view('jlpt/index', [
            'level'        => $level,
            'levels'       => JlptModel::LEVELS,
            'rules'        => $model->getExamRules($level),
            'stats'        => $model->getLevelStats($level),
            'mistakeCount' => $model->getMistakeCount($userId),
            'recent'       => $model->getRecentResults(5, $userId),
            'dailyLog'     => $dailyLog,
            'dailyStreak'  => $userId > 0 ? $practice->getStreak($userId, 'jlpt') : 0,
            'learningVideos' => $learningVideos,
        ]);
    }

    public function kosakata(string $level): string
    {
        $lvl = $this->normalizeLevel($level);
        $model = new JlptModel();

        return view('jlpt/kosakata', [
            'level'  => $lvl,
            'levels' => JlptModel::LEVELS,
            'vocab'  => $model->getKosakata($lvl),
            'kanji'  => $model->getKanji($lvl),
        ]);
    }

    public function bunpou(string $level): string
    {
        $lvl = $this->normalizeLevel($level);
        $model = new JlptModel();

        return view('jlpt/bunpou', [
            'level'  => $lvl,
            'levels' => JlptModel::LEVELS,
            'items'  => $model->getBunpou($lvl),
        ]);
    }

    public function dokkai(string $level): string
    {
        $lvl = $this->normalizeLevel($level);
        $model = new JlptModel();

        return view('jlpt/dokkai', [
            'level'    => $lvl,
            'levels'   => JlptModel::LEVELS,
            'passages' => $model->getDokkaiWithQuestions($lvl),
        ]);
    }

    public function choukai(string $level): string
    {
        $lvl = $this->normalizeLevel($level);
        $model = new JlptModel();

        return view('jlpt/choukai', [
            'level'  => $lvl,
            'levels' => JlptModel::LEVELS,
            'items'  => $model->getChoukai($lvl),
        ]);
    }

    public function simulasi(string $level): string
    {
        $lvl = $this->normalizeLevel($level);
        $section = (string) ($this->request->getGet('section') ?? 'all');
        $minutes = max(5, min(180, (int) ($this->request->getGet('menit') ?? 15)));

        $model = new JlptModel();
        return view('jlpt/exam', [
            'level'        => $lvl,
            'mode'         => 'simulasi',
            'section'      => $section,
            'totalMinutes' => $minutes,
            'rules'        => $model->getExamRules($lvl),
            'questions'    => $model->getExamQuestions($lvl, $section),
        ]);
    }

    public function ujian(string $level): string
    {
        $lvl = $this->normalizeLevel($level);
        $model = new JlptModel();
        $rules = $model->getExamRules($lvl);

        $fetcher = new \App\Libraries\JlptQuestionFetcher();
        $packet  = $fetcher->buildOfficialExamPacket($lvl);
        $allQuestions = [];
        foreach ($packet as $secQuestions) {
            $allQuestions = array_merge($allQuestions, $secQuestions);
        }

        $regNumber = 'SIM-JLPT-' . $lvl . '-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
        session()->set("official_exam_{$lvl}", [
            'reg_number' => $regNumber,
            'questions'  => $allQuestions,
            'started_at' => date('Y-m-d H:i:s'),
        ]);

        return view('jlpt/official_exam', [
            'level'     => $lvl,
            'regNumber' => $regNumber,
            'rules'     => $rules,
            'packet'    => $packet,
            'userName'  => (string) (session()->get('user_name') ?? 'Peserta Tamu'),
        ]);
    }

    public function submitUjianGet(string $level): RedirectResponse
    {
        // Hosting gratis kadang mengubah POST submit menjadi GET (?i=1) saat
        // pemeriksaan anti-bot, sehingga route POST tidak cocok dan muncul 404.
        // Jawaban pada request itu tidak sampai ke server; arahkan kembali ke
        // halaman JLPT level yang sama dengan penjelasan, bukan halaman 404.
        $lvl = $this->normalizeLevel($level);
        return redirect()->to(site_url('jlpt?level=' . $lvl . '&submit_terputus=1'));
    }

    public function submitUjian(string $level): RedirectResponse
    {
        $lvl = $this->normalizeLevel($level);
        $mode = $this->request->getPost('mode') === 'resmi' ? 'resmi' : 'simulasi';
        $sectionFilter = (string) ($this->request->getPost('section') ?? 'all');
        $durasiDetik = max(1, (int) ($this->request->getPost('durasi_detik') ?? 1));
        $answers = (array) ($this->request->getPost('answers') ?? []);

        $model  = new JlptModel();
        $rules  = $model->getExamRules($lvl);
        $now    = date('Y-m-d H:i:s');
        $userId = (int) (session()->get('user_id') ?? 0);

        if ($mode === 'resmi') {
            $examSession = session()->get("official_exam_{$lvl}");
            $questions   = is_array($examSession['questions'] ?? null) && $examSession['questions'] !== []
                ? $examSession['questions']
                : $model->getExamQuestions($lvl, 'all');
            $regNumber   = (string) ($examSession['reg_number'] ?? ('SIM-JLPT-' . $lvl . '-' . date('Ymd') . '-MOCK'));

            $fetcher = new \App\Libraries\JlptQuestionFetcher();
            $eval    = $fetcher->evaluateScaledScore($questions, $answers, $rules);

            foreach ($eval['mistakes'] as $m) {
                $model->addMistake([
                    'user_id'        => $userId,
                    'level'          => $lvl,
                    'section'        => $m['section'],
                    'topik'          => $m['topik'],
                    'soal_id'        => $m['db_id'] ?? null,
                    'pertanyaan'     => $m['pertanyaan'],
                    'pilihan'        => json_encode($m['pilihan_list'] ?? [], JSON_UNESCAPED_UNICODE),
                    'jawaban_user'   => $m['jawaban_user'],
                    'jawaban_benar'  => $m['jawaban_benar'],
                    'pembahasan'     => $m['pembahasan'],
                    'audio_script'   => $m['audio_script'] ?? null,
                    'sudah_dikuasai' => 0,
                    'created_at'     => $now,
                ]);
            }

            $proctoringData = [
                'gps_lat'          => $this->request->getPost('gps_lat'),
                'gps_lng'          => $this->request->getPost('gps_lng'),
                'camera_verified'  => $this->request->getPost('camera_verified') === '1',
                'fullscreen_used'  => true,
                'scaled_sections'  => [
                    'moji_bunpou' => $eval['skor_moji_bunpou'],
                    'dokkai'      => $eval['skor_dokkai'],
                    'choukai'     => $eval['skor_choukai'],
                ],
                'submitted_at'     => $now,
            ];

            $resultId = $model->saveExamResult([
                'user_id'             => $userId,
                'level'               => $lvl,
                'mode'                => 'resmi',
                'skor_total'          => $eval['skor_total'],
                'skor_moji_goi'       => $eval['skor_moji_bunpou'],
                'skor_bunpou_dokkai'  => $eval['skor_dokkai'],
                'skor_choukai'        => $eval['skor_choukai'],
                'lulus'               => $eval['lulus'] ? 1 : 0,
                'status'              => 'SELESAI',
                'registration_number' => $regNumber,
                'durasi_detik'        => $durasiDetik,
                'waktu_per_seksi'     => json_encode($eval['sec_stats'], JSON_UNESCAPED_UNICODE),
                'detail_jawaban'      => json_encode($eval['detail_list'], JSON_UNESCAPED_UNICODE),
                'proctoring_log'      => json_encode($proctoringData, JSON_UNESCAPED_UNICODE),
                'created_at'          => $now,
            ]);

            session()->remove("official_exam_{$lvl}");
            (new \App\Models\GamificationModel())->awardActivityXp($userId, 'jlpt');

            return redirect()->to(site_url("jlpt/evaluasi/{$resultId}"));
        }

        // Mode Simulasi Santai
        $questions = $model->getExamQuestions($lvl, $sectionFilter);

        $secStats = [
            'moji_goi' => ['correct' => 0, 'total' => 0],
            'bunpou'   => ['correct' => 0, 'total' => 0],
            'dokkai'   => ['correct' => 0, 'total' => 0],
            'choukai'  => ['correct' => 0, 'total' => 0],
        ];
        $detailList = [];

        foreach ($questions as $q) {
            $sec = $q['section'];
            $secStats[$sec]['total']++;
            $userAns = trim((string) ($answers[$q['id']] ?? ''));
            $isCorrect = $userAns !== '' && $userAns === $q['jawaban_benar'];
            if ($isCorrect) {
                $secStats[$sec]['correct']++;
            } else {
                $model->addMistake([
                    'user_id'        => $userId,
                    'level'          => $lvl,
                    'section'        => $sec,
                    'topik'          => $q['topik'],
                    'soal_id'        => $q['id'],
                    'pertanyaan'     => $q['pertanyaan'],
                    'pilihan'        => $q['pilihan'],
                    'jawaban_user'   => $userAns !== '' ? $userAns : '(Tidak dijawab)',
                    'jawaban_benar'  => $q['jawaban_benar'],
                    'pembahasan'     => $q['pembahasan'],
                    'audio_script'   => $q['audio_script'],
                    'sudah_dikuasai' => 0,
                    'created_at'     => $now,
                ]);
            }

            $detailList[] = [
                'soal_id'       => (int) $q['id'],
                'section'       => $sec,
                'topik'         => $q['topik'],
                'pertanyaan'    => $q['pertanyaan'],
                'pilihan'       => $q['pilihan_list'],
                'jawaban_user'  => $userAns !== '' ? $userAns : '(Tidak dijawab)',
                'jawaban_benar' => $q['jawaban_benar'],
                'is_correct'    => $isCorrect,
                'pembahasan'    => $q['pembahasan'],
            ];
        }

        $scoreScale = static function (int $correct, int $total, int $max): int {
            return $total > 0 ? (int) round(($correct / $total) * $max) : 0;
        };

        $skorMoji = $scoreScale($secStats['moji_goi']['correct'], $secStats['moji_goi']['total'], 60);
        $bdCorrect = $secStats['bunpou']['correct'] + $secStats['dokkai']['correct'];
        $bdTotal = $secStats['bunpou']['total'] + $secStats['dokkai']['total'];
        $skorBunpouDokkai = $scoreScale($bdCorrect, $bdTotal, 60);
        $skorChoukai = $scoreScale($secStats['choukai']['correct'], $secStats['choukai']['total'], 60);

        $skorTotal = $skorMoji + $skorBunpouDokkai + $skorChoukai;
        $lulus = ($skorTotal >= $rules['pass_total'])
            && (($skorMoji + $skorBunpouDokkai) >= $rules['pass_moji_bunpou'])
            && ($skorChoukai >= $rules['pass_choukai']);

        $resultId = $model->saveExamResult([
            'user_id'            => $userId,
            'level'              => $lvl,
            'mode'               => 'simulasi',
            'skor_total'         => $skorTotal,
            'skor_moji_goi'      => $skorMoji,
            'skor_bunpou_dokkai' => $skorBunpouDokkai,
            'skor_choukai'       => $skorChoukai,
            'lulus'              => $lulus ? 1 : 0,
            'status'             => 'SELESAI',
            'durasi_detik'       => $durasiDetik,
            'waktu_per_seksi'    => json_encode($secStats, JSON_UNESCAPED_UNICODE),
            'detail_jawaban'     => json_encode($detailList, JSON_UNESCAPED_UNICODE),
            'created_at'         => $now,
        ]);

        (new \App\Models\GamificationModel())->awardActivityXp($userId, 'jlpt');

        return redirect()->to(site_url("jlpt/evaluasi/{$resultId}"));
    }

    public function disqualifyUjian(string $level): ResponseInterface
    {
        $lvl    = $this->normalizeLevel($level);
        $userId = (int) (session()->get('user_id') ?? 0);
        $reason = trim((string) ($this->request->getPost('reason') ?? 'Meninggalkan halaman ujian / pelanggaran pengawasan'));
        $gpsLat = $this->request->getPost('gps_lat');
        $gpsLng = $this->request->getPost('gps_lng');
        $durasi = max(1, (int) ($this->request->getPost('durasi_detik') ?? 1));

        $examSession = session()->get("official_exam_{$lvl}");
        $regNumber   = (string) ($examSession['reg_number'] ?? ('SIM-JLPT-' . $lvl . '-' . date('Ymd') . '-DQ'));

        $model = new JlptModel();
        $model->saveExamResult([
            'user_id'             => $userId,
            'level'               => $lvl,
            'mode'                => 'resmi',
            'skor_total'          => 0,
            'skor_moji_goi'       => 0,
            'skor_bunpou_dokkai'  => 0,
            'skor_choukai'        => 0,
            'lulus'               => 0,
            'status'              => 'DISKUALIFIKASI - PELANGGARAN PENGAWASAN',
            'registration_number' => $regNumber,
            'durasi_detik'        => $durasi,
            'waktu_per_seksi'     => json_encode([], JSON_UNESCAPED_UNICODE),
            'detail_jawaban'      => json_encode([], JSON_UNESCAPED_UNICODE),
            'proctoring_log'      => json_encode([
                'disqualified' => true,
                'reason'       => $reason,
                'gps_lat'      => $gpsLat,
                'gps_lng'      => $gpsLng,
                'timestamp'    => date('Y-m-d H:i:s'),
            ], JSON_UNESCAPED_UNICODE),
            'created_at'          => date('Y-m-d H:i:s'),
        ]);

        session()->remove("official_exam_{$lvl}");
        session()->setFlashdata('proctor_alert', "Ujian Resmi JLPT {$lvl} ({$regNumber}) DIBATALKAN & DIDISKUALIFIKASI: {$reason}.");

        return $this->response->setJSON([
            'ok'       => true,
            'redirect' => site_url('/'),
        ]);
    }

    public function evaluasi(int $id): string
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $model = new JlptModel();
        $result = $model->getExamResult($id);
        if ($result === null || (int) ($result['user_id'] ?? 0) !== $userId) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = $model->getExamRules($result['level']);
        $isTwoSessions = in_array($result['level'], ['N2', 'N1'], true);
        $scoreComponents = $model->getDisplayScoreComponents($result);
        if ($isTwoSessions && !str_contains((string) ($result['status'] ?? ''), 'DISKUALIFIKASI')) {
            $result['lulus'] = (int) $result['skor_total'] >= (int) $rules['pass_total']
                && $scoreComponents['gengo_chishiki'] >= (int) $rules['kijunten']
                && $scoreComponents['dokkai'] >= (int) $rules['kijunten']
                && $scoreComponents['choukai'] >= (int) $rules['kijunten'];
        }

        // Hitung topik terlemah dari detail_list
        $weakTopics = [];
        foreach ($result['detail_list'] as $d) {
            if (!$d['is_correct']) {
                $key = $d['section'] . '|' . $d['topik'];
                if (!isset($weakTopics[$key])) {
                    $weakTopics[$key] = ['section' => $d['section'], 'topik' => $d['topik'], 'count' => 0];
                }
                $weakTopics[$key]['count']++;
            }
        }
        usort($weakTopics, static fn($a, $b) => $b['count'] <=> $a['count']);

        $userName = (string) (session()->get('user_name') ?? '');
        if ($userName === '' && $userId > 0) {
            $userRow = (new \App\Models\UserModel())->find($userId);
            $userName = (string) ($userRow['nama'] ?? 'Peserta Terdaftar');
        }
        if ($userName === '') {
            $userName = 'Peserta Tamu';
        }

        $calcGrade = static function (int $correct, int $total): string {
            if ($total <= 0) {
                return 'C';
            }
            $pct = ($correct / $total) * 100;
            if ($pct >= 67) {
                return 'A';
            }
            if ($pct >= 34) {
                return 'B';
            }
            return 'C';
        };

        $wList = $result['waktu_list'] ?? [];
        $refGrades = [
            'vocabulary' => $calcGrade((int) ($wList['moji_goi']['correct'] ?? 0), (int) ($wList['moji_goi']['total'] ?? 0)),
            'grammar'    => $calcGrade((int) ($wList['bunpou']['correct'] ?? 0), (int) ($wList['bunpou']['total'] ?? 0)),
            'reading'    => $calcGrade((int) ($wList['dokkai']['correct'] ?? 0), (int) ($wList['dokkai']['total'] ?? 0)),
        ];

        return view('jlpt/evaluasi', [
            'result'     => $result,
            'rules'      => $rules,
            'isTwoSessions' => $isTwoSessions,
            'scoreComponents' => $scoreComponents,
            'weakTopics' => array_slice($weakTopics, 0, 4),
            'userName'   => $userName,
            'refGrades'  => $refGrades,
        ]);
    }

    public function bankSalah(): string
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $level = $this->request->getGet('level');
        $levelNorm = $level ? $this->normalizeLevel($level) : null;
        $model = new JlptModel();

        return view('jlpt/bank_salah', [
            'activeLevel' => $levelNorm,
            'levels'      => JlptModel::LEVELS,
            'mistakes'    => $model->getMistakes($levelNorm, false, $userId),
        ]);
    }

    public function saveMistake(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $model = new JlptModel();

        $model->addMistake([
            'user_id'        => $userId,
            'level'          => $this->normalizeLevel($payload['level'] ?? 'N5'),
            'section'        => (string) ($payload['section'] ?? 'latihan'),
            'topik'          => (string) ($payload['topik'] ?? 'Latihan Modul'),
            'soal_id'        => isset($payload['soal_id']) ? (int) $payload['soal_id'] : null,
            'pertanyaan'     => (string) ($payload['pertanyaan'] ?? ''),
            'pilihan'        => json_encode($payload['pilihan'] ?? [], JSON_UNESCAPED_UNICODE),
            'jawaban_user'   => (string) ($payload['jawaban_user'] ?? ''),
            'jawaban_benar'  => (string) ($payload['jawaban_benar'] ?? ''),
            'pembahasan'     => (string) ($payload['pembahasan'] ?? ''),
            'audio_script'   => $payload['audio_script'] ?? null,
            'sudah_dikuasai' => 0,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON(['ok' => true, 'count' => $model->getMistakeCount($userId)]);
    }

    public function resolveMistake(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $id = (int) ($payload['id'] ?? 0);
        if ($id > 0) {
            (new JlptModel())->resolveMistake($id, $userId);
        }
        return $this->response->setJSON(['ok' => true]);
    }
}
