<?php

namespace App\Controllers;

use App\Libraries\SswQuestionFetcher;
use App\Libraries\DailyPracticeService;
use App\Libraries\VideoLearningFetcher;
use App\Models\GamificationModel;
use App\Models\SswModel;
use App\Models\UserModel;
use App\Models\UserStreakModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class SswController extends BaseController
{
    private function normalizeSector(?string $sector): string
    {
        $slug = strtolower(trim((string) $sector));
        return isset(SswModel::SECTORS[$slug]) ? $slug : 'jft_basic';
    }

    public function index(): string
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $sector = $this->normalizeSector($this->request->getGet('sektor') ?? 'jft_basic');
        $model  = new SswModel();
        $practice = new DailyPracticeService();
        $dailyLog = $userId > 0 ? $practice->getTodayLog($userId, 'ssw') : null;
        if ($dailyLog !== null && $dailyLog['level_or_sector'] !== $sector) {
            $dailyLog = null;
        }
        $videoFetcher = new VideoLearningFetcher();
        $learningVideos = $videoFetcher->getVideos('ssw');
        foreach ($learningVideos as &$video) {
            $video['watched'] = $userId > 0 && $videoFetcher->wasWatched($userId, $video['id'], 'ssw');
        }
        unset($video);

        return view('ssw/index', [
            'sector'     => $sector,
            'sectorMeta' => $model->getSectorMeta($sector),
            'sectors'    => SswModel::SECTORS,
            'counts'     => $model->getSectorQuestionCounts($sector),
            'wrongCount' => $model->getWrongCount($userId, $sector),
            'recent'     => $model->getRecentResults($userId, 6, $sector),
            'dailyLog'   => $dailyLog,
            'dailyStreak'=> $userId > 0 ? $practice->getStreak($userId, 'ssw') : 0,
            'learningVideos' => $learningVideos,
        ]);
    }

    public function glosarium(string $sector): string
    {
        $sec     = $this->normalizeSector($sector);
        $model   = new SswModel();
        $fetcher = new SswQuestionFetcher();

        return view('ssw/glosarium', [
            'sector'     => $sec,
            'sectorMeta' => $model->getSectorMeta($sec),
            'terms'      => $fetcher->getSectorGlossary($sec),
        ]);
    }

    public function drill(string $sector, string $sectionType): string
    {
        $sec   = $this->normalizeSector($sector);
        $model = new SswModel();

        $allowed = $sec === 'jft_basic'
            ? ['moji_goi', 'kaiwa_hyougen', 'choukai', 'dokkai']
            : ['teori_k3', 'studi_kasus'];

        $secType = in_array($sectionType, $allowed, true) ? $sectionType : $allowed[0];

        return view('ssw/drill', [
            'sector'      => $sec,
            'sectorMeta'  => $model->getSectorMeta($sec),
            'sectionType' => $secType,
            'questions'   => $model->getQuestionsBySection($sec, $secType),
        ]);
    }

    public function simulasi(string $sector): string
    {
        $sec     = $this->normalizeSector($sector);
        $model   = new SswModel();
        $fetcher = new SswQuestionFetcher();

        $questions = $fetcher->buildSimulationPacket($sec);
        $regNo     = 'SIM-' . strtoupper($model->getSectorMeta($sec)['code']) . '-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));

        session()->set("ssw_sim_{$sec}", [
            'reg_no'    => $regNo,
            'questions' => $questions,
        ]);

        return view('ssw/simulasi', [
            'sector'       => $sec,
            'sectorMeta'   => $model->getSectorMeta($sec),
            'regNumber'    => $regNo,
            'totalMinutes' => $model->getSectorMeta($sec)['total_minutes'],
            'questions'    => $questions,
        ]);
    }

    public function ujian(string $sector): string
    {
        $sec     = $this->normalizeSector($sector);
        $model   = new SswModel();
        $meta    = $model->getSectorMeta($sec);
        $fetcher = new SswQuestionFetcher();

        $packet = $fetcher->buildOfficialExamPacket($sec);
        $flat   = [];
        foreach ($packet as $secList) {
            $flat = array_merge($flat, $secList);
        }

        $regNo = 'SIM-SSW-' . strtoupper($meta['code']) . '-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
        session()->set("ssw_official_{$sec}", [
            'reg_no'    => $regNo,
            'questions' => $flat,
        ]);

        $userId   = (int) (session()->get('user_id') ?? 0);
        $userName = (string) (session()->get('user_name') ?? '');
        if ($userName === '' && $userId > 0) {
            $u = (new UserModel())->find($userId);
            $userName = (string) ($u['nama'] ?? 'Peserta Terdaftar');
        }

        return view('ssw/official_exam', [
            'sector'     => $sec,
            'sectorMeta' => $meta,
            'regNumber'  => $regNo,
            'packet'     => $packet,
            'userName'   => $userName !== '' ? $userName : 'Peserta Tamu',
        ]);
    }

    public function submit(string $sector): RedirectResponse
    {
        $sec      = $this->normalizeSector($sector);
        $mode     = $this->request->getPost('exam_mode') === 'resmi' ? 'resmi' : 'simulasi';
        $durasi   = max(1, (int) ($this->request->getPost('duration_seconds') ?? 1));
        $answers  = (array) ($this->request->getPost('answers') ?? []);
        $gpsLat   = trim((string) ($this->request->getPost('gps_lat') ?? ''));
        $gpsLng   = trim((string) ($this->request->getPost('gps_lng') ?? ''));
        $gpsCoord = ($gpsLat !== '' && $gpsLng !== '') ? "{$gpsLat}, {$gpsLng}" : null;

        $userId = (int) (session()->get('user_id') ?? 0);
        $model  = new SswModel();
        $meta   = $model->getSectorMeta($sec);

        $sessKey = $mode === 'resmi' ? "ssw_official_{$sec}" : "ssw_sim_{$sec}";
        $sess    = session()->get($sessKey);
        $fetcher = new SswQuestionFetcher();

        $questions = is_array($sess['questions'] ?? null) && $sess['questions'] !== []
            ? $sess['questions']
            : $fetcher->buildSimulationPacket($sec);

        $regNo = (string) ($sess['reg_no'] ?? ('SIM-SSW-' . strtoupper($meta['code']) . '-' . date('YmdHis')));

        $eval = $fetcher->evaluateExam($sec, $questions, $answers);
        $now  = date('Y-m-d H:i:s');

        foreach ($eval['mistakes'] as $m) {
            $model->addWrongAnswer([
                'user_id'         => $userId,
                'sector'          => $sec,
                'section_type'    => $m['section_type'],
                'question_id_ref' => $m['id'],
                'question_text'   => $m['question_jp'] . ' — ' . $m['question_id'],
                'options_json'    => json_encode($m['options'], JSON_UNESCAPED_UNICODE),
                'user_answer'     => $m['user_answer'],
                'correct_answer'  => $m['correct_answer'],
                'explanation'     => $m['explanation'],
                'is_mastered'     => 0,
                'created_at'      => $now,
            ]);
        }

        $resultId = $model->saveExamResult([
            'user_id'             => $userId,
            'registration_no'     => $regNo,
            'sector'              => $sec,
            'exam_mode'           => $mode,
            'section_scores_json' => json_encode($eval['section_scores'], JSON_UNESCAPED_UNICODE),
            'total_score'         => $eval['total_score'],
            'max_score'           => $eval['max_score'],
            'passing_score'       => $eval['passing_score'],
            'is_passed'           => $eval['is_passed'] ? 1 : 0,
            'status'              => 'SELESAI',
            'gps_coords'          => $gpsCoord,
            'duration_seconds'    => $durasi,
            'detail_json'         => json_encode($eval['detail_list'], JSON_UNESCAPED_UNICODE),
            'created_at'          => $now,
        ]);

        session()->remove($sessKey);

        // Tambah XP Gamifikasi, Daily Streak, dan Menit Belajar
        $studyMin = max(1, (int) ceil($durasi / 60));
        (new UserStreakModel())->logActivity($studyMin, 1, $userId);
        (new GamificationModel())->awardActivityXp($userId, 'jlpt');

        return redirect()->to(site_url("ssw/evaluasi/{$resultId}"));
    }

    public function disqualify(string $sector): ResponseInterface
    {
        $sec    = $this->normalizeSector($sector);
        $userId = (int) (session()->get('user_id') ?? 0);
        $reason = trim((string) ($this->request->getPost('reason') ?? 'Pelanggaran pengawasan ujian'));
        $gpsLat = trim((string) ($this->request->getPost('gps_lat') ?? ''));
        $gpsLng = trim((string) ($this->request->getPost('gps_lng') ?? ''));
        $durasi = max(1, (int) ($this->request->getPost('duration_seconds') ?? 1));

        $model = new SswModel();
        $meta  = $model->getSectorMeta($sec);
        $sess  = session()->get("ssw_official_{$sec}");
        $regNo = (string) ($sess['reg_no'] ?? ('SIM-SSW-' . strtoupper($meta['code']) . '-' . date('Ymd') . '-DQ'));

        $model->saveExamResult([
            'user_id'             => $userId,
            'registration_no'     => $regNo,
            'sector'              => $sec,
            'exam_mode'           => 'resmi',
            'section_scores_json' => json_encode([], JSON_UNESCAPED_UNICODE),
            'total_score'         => 0,
            'max_score'           => $meta['max_score'],
            'passing_score'       => $meta['passing_score'],
            'is_passed'           => 0,
            'status'              => 'DISKUALIFIKASI - ' . $reason,
            'gps_coords'          => ($gpsLat !== '' && $gpsLng !== '') ? "{$gpsLat}, {$gpsLng}" : null,
            'duration_seconds'    => $durasi,
            'detail_json'         => json_encode([], JSON_UNESCAPED_UNICODE),
            'created_at'          => date('Y-m-d H:i:s'),
        ]);

        session()->remove("ssw_official_{$sec}");
        session()->setFlashdata('proctor_alert', "Ujian Resmi SSW {$meta['title']} ({$regNo}) DIDISKUALIFIKASI: {$reason}.");

        return $this->response->setJSON([
            'ok'       => true,
            'redirect' => site_url('/'),
        ]);
    }

    public function evaluasi(int $id): string
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $model  = new SswModel();
        $result = $model->getExamResult($id);

        if ($result === null || (int) ($result['user_id'] ?? 0) !== $userId) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $userName = (string) (session()->get('user_name') ?? '');
        if ($userName === '' && $userId > 0) {
            $u = (new UserModel())->find($userId);
            $userName = (string) ($u['nama'] ?? 'Peserta Terdaftar');
        }

        $rawRegistration = (string) ($result['registration_no'] ?? '');
        if (!str_starts_with(strtoupper($rawRegistration), 'SIM-SSW-')) {
            $result['registration_no'] = 'SIM-SSW-' . strtoupper($model->getSectorMeta($result['sector'])['code'])
                . '-' . date('Ymd', strtotime((string) ($result['created_at'] ?? 'now')))
                . '-' . str_pad((string) $result['id'], 6, '0', STR_PAD_LEFT);
        }

        $sectorMeta = $model->getSectorMeta($result['sector']);
        return view('ssw/evaluasi', [
            'result'     => $result,
            'sectorMeta' => $sectorMeta,
            'componentPassingScores' => $sectorMeta['component_passing_scores'] ?? [],
            'userName'   => $userName !== '' ? $userName : 'Peserta Tamu',
        ]);
    }

    public function bankSalah(): string
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $sector = $this->request->getGet('sektor');
        $sec    = $sector ? $this->normalizeSector($sector) : null;
        $model  = new SswModel();

        return view('ssw/bank_salah', [
            'activeSector' => $sec,
            'sectors'      => SswModel::SECTORS,
            'mistakes'     => $model->getWrongAnswers($userId, $sec),
        ]);
    }

    public function resolveWrong(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $id     = (int) ($this->request->getPost('id') ?? 0);
        if ($id > 0) {
            (new SswModel())->resolveWrongAnswer($id, $userId);
            (new GamificationModel())->awardActivityXp($userId, 'srs');
        }
        return $this->response->setJSON(['ok' => true]);
    }
}
