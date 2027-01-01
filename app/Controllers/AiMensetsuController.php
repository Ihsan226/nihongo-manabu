<?php

namespace App\Controllers;

use App\Libraries\AiEndpointGuard;
use App\Libraries\AiTutorService;
use App\Models\GamificationModel;
use App\Models\RirekishoModel;
use App\Models\UserModel;
use App\Models\UserStreakModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class AiMensetsuController extends BaseController
{
    public function index(): string|RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to(site_url('login'));
        }

        $cvSummary = $this->buildDefaultCvSummary($userId);
        $pastSessions = [];

        try {
            $db = Database::connect();
            if ($db->tableExists('ai_mensetsu_sessions')) {
                $pastSessions = $db->table('ai_mensetsu_sessions')
                    ->select('id, target_job, language_level, answer_mode, max_questions, questions_asked, status, score_overall, score_relevance, score_language, score_etiquette, created_at')
                    ->where('user_id', $userId)
                    ->orderBy('id', 'DESC')
                    ->limit(10)
                    ->get()
                    ->getResultArray();
            }
        } catch (\Throwable $e) {
            log_message('error', 'Failed to load ai_mensetsu_sessions: {msg}', ['msg' => $e->getMessage()]);
        }

        return view('kaiwa/ai_mensetsu', [
            'userId'       => $userId,
            'cvSummary'    => $cvSummary,
            'pastSessions' => $pastSessions,
        ]);
    }

    public function start(): ResponseInterface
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

        $targetJob = $this->cleanText((string) ($payload['target_job'] ?? 'SSW Kaigo (Perawat Lansia)'), 120);
        if ($targetJob === '') {
            $targetJob = 'SSW / Pekerja Umum';
        }

        $level = (string) ($payload['language_level'] ?? 'N5-N4');
        if (!\in_array($level, ['N5-N4', 'N3', 'N2-N1'], true)) {
            $level = 'N5-N4';
        }

        $answerMode = ($payload['answer_mode'] ?? 'text') === 'voice' ? 'voice' : 'text';
        $maxQuestions = (int) ($payload['max_questions'] ?? 5);
        if (!\in_array($maxQuestions, [5, 8, 10], true)) {
            $maxQuestions = 5;
        }

        $cvSummary = $this->cleanText((string) ($payload['cv_summary'] ?? ''), 2500);
        if ($cvSummary === '') {
            $cvSummary = $this->buildDefaultCvSummary($userId);
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        $context = [
            'target_job'     => $targetJob,
            'language_level' => $level,
            'cv_summary'     => $cvSummary,
        ];

        $service = new AiTutorService();
        $turn1 = $service->conductAiMensetsuTurn($context, [], '', 1, $maxQuestions);
        $messages = [[
            'turn'               => 1,
            'interviewer_jp'     => $turn1['interviewer_jp'],
            'interviewer_romaji' => $turn1['interviewer_romaji'],
            'interviewer_id'     => $turn1['interviewer_id'],
            'interviewer_note'   => $turn1['interviewer_note'],
            'user_answer'        => '',
        ]];

        $now = date('Y-m-d H:i:s');
        $sessionId = 0;
        try {
            $db = Database::connect();
            if ($db->tableExists('ai_mensetsu_sessions')) {
                $db->table('ai_mensetsu_sessions')->insert([
                    'user_id'         => $userId,
                    'target_job'      => $targetJob,
                    'language_level'  => $level,
                    'answer_mode'     => $answerMode,
                    'max_questions'   => $maxQuestions,
                    'questions_asked' => 1,
                    'cv_summary'      => $cvSummary,
                    'messages_json'   => json_encode($messages, JSON_UNESCAPED_UNICODE),
                    'status'          => 'in_progress',
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ]);
                $sessionId = (int) $db->insertID();
            }
        } catch (\Throwable $e) {
            log_message('error', 'Failed to create ai_mensetsu_sessions: {msg}', ['msg' => $e->getMessage()]);
            return $this->jsonError(500, 'Gagal memulai sesi wawancara.');
        }

        return $this->response->setJSON([
            'ok'            => true,
            'session_id'    => $sessionId,
            'question_num'  => 1,
            'max_questions' => $maxQuestions,
            'turn'          => $turn1,
            'csrfToken'     => csrf_token(),
            'csrfHash'      => csrf_hash(),
        ]);
    }

    public function reply(): ResponseInterface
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

        $sessionId = (int) ($payload['session_id'] ?? 0);
        $userAnswer = $this->cleanText((string) ($payload['user_answer'] ?? ''), 1500);
        if ($sessionId <= 0 || $userAnswer === '') {
            return $this->jsonError(422, 'Tuliskan atau rekam jawabanmu terlebih dahulu.');
        }

        $db = Database::connect();
        $row = $db->table('ai_mensetsu_sessions')
            ->where('id', $sessionId)
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        if ($row === null) {
            return $this->jsonError(404, 'Sesi wawancara tidak ditemukan.');
        }
        if (($row['status'] ?? '') === 'completed') {
            return $this->jsonError(409, 'Sesi wawancara ini sudah selesai.');
        }

        $messages = json_decode((string) ($row['messages_json'] ?? '[]'), true) ?: [];
        $lastIdx = count($messages) - 1;
        if ($lastIdx >= 0) {
            $messages[$lastIdx]['user_answer'] = $userAnswer;
        }

        $maxQuestions = max(1, (int) ($row['max_questions'] ?? 5));
        $nextNumber = ((int) ($row['questions_asked'] ?? count($messages))) + 1;

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        $context = [
            'target_job'     => (string) $row['target_job'],
            'language_level' => (string) $row['language_level'],
            'cv_summary'     => (string) ($row['cv_summary'] ?? ''),
        ];

        $service = new AiTutorService();
        $nextTurn = $service->conductAiMensetsuTurn($context, $messages, $userAnswer, $nextNumber, $maxQuestions);

        $isClosing = !empty($nextTurn['is_closing']) || $nextNumber > $maxQuestions;
        $messages[] = [
            'turn'               => $nextNumber,
            'interviewer_jp'     => $nextTurn['interviewer_jp'],
            'interviewer_romaji' => $nextTurn['interviewer_romaji'],
            'interviewer_id'     => $nextTurn['interviewer_id'],
            'interviewer_note'   => $nextTurn['interviewer_note'],
            'user_answer'        => '',
            'is_closing'         => $isClosing,
        ];

        $db->table('ai_mensetsu_sessions')
            ->where('id', $sessionId)
            ->where('user_id', $userId)
            ->update([
                'questions_asked' => $isClosing ? $maxQuestions : $nextNumber,
                'messages_json'   => json_encode($messages, JSON_UNESCAPED_UNICODE),
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);

        return $this->response->setJSON([
            'ok'            => true,
            'question_num'  => min($nextNumber, $maxQuestions),
            'max_questions' => $maxQuestions,
            'is_closing'    => $isClosing,
            'turn'          => $nextTurn,
            'csrfToken'     => csrf_token(),
            'csrfHash'      => csrf_hash(),
        ]);
    }

    public function finish(): ResponseInterface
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

        $sessionId = (int) ($payload['session_id'] ?? 0);
        if ($sessionId <= 0) {
            return $this->jsonError(422, 'ID sesi wawancara tidak valid.');
        }

        $db = Database::connect();
        $row = $db->table('ai_mensetsu_sessions')
            ->where('id', $sessionId)
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        if ($row === null) {
            return $this->jsonError(404, 'Sesi wawancara tidak ditemukan.');
        }

        $messages = json_decode((string) ($row['messages_json'] ?? '[]'), true) ?: [];
        $pendingAnswer = $this->cleanText((string) ($payload['user_answer'] ?? ''), 1500);
        $lastIdx = count($messages) - 1;
        if ($pendingAnswer !== '' && $lastIdx >= 0 && trim((string) ($messages[$lastIdx]['user_answer'] ?? '')) === '') {
            $messages[$lastIdx]['user_answer'] = $pendingAnswer;
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        $context = [
            'target_job'     => (string) $row['target_job'],
            'language_level' => (string) $row['language_level'],
            'cv_summary'     => (string) ($row['cv_summary'] ?? ''),
        ];

        $service = new AiTutorService();
        $evaluation = $service->evaluateAiMensetsuSession($context, $messages);

        $db->table('ai_mensetsu_sessions')
            ->where('id', $sessionId)
            ->where('user_id', $userId)
            ->update([
                'messages_json'   => json_encode($messages, JSON_UNESCAPED_UNICODE),
                'status'          => 'completed',
                'score_overall'   => (int) ($evaluation['score_overall'] ?? 0),
                'score_relevance' => (int) ($evaluation['score_relevance'] ?? 0),
                'score_language'  => (int) ($evaluation['score_language'] ?? 0),
                'score_etiquette' => (int) ($evaluation['score_etiquette'] ?? 0),
                'evaluation_json' => json_encode($evaluation, JSON_UNESCAPED_UNICODE),
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);

        try {
            (new UserStreakModel())->logActivity(5, 1, $userId);
            (new GamificationModel())->incrementQuest($userId, 'kaiwa_1', 1);
            (new GamificationModel())->unlockBadge($userId, 'siap_mensetsu');
        } catch (\Throwable $e) {
            log_message('warning', 'AiMensetsu gamification log skipped: {msg}', ['msg' => $e->getMessage()]);
        }

        return $this->response->setJSON([
            'ok'         => true,
            'evaluation' => $evaluation,
            'csrfToken'  => csrf_token(),
            'csrfHash'   => csrf_hash(),
        ]);
    }

    public function showSession(int $id): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return $this->jsonError(401, 'Silakan masuk terlebih dahulu.');
        }

        $db = Database::connect();
        $row = $db->table('ai_mensetsu_sessions')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        if ($row === null) {
            return $this->jsonError(404, 'Sesi wawancara tidak ditemukan.');
        }

        $row['messages'] = json_decode((string) ($row['messages_json'] ?? '[]'), true) ?: [];
        $row['evaluation'] = json_decode((string) ($row['evaluation_json'] ?? '{}'), true) ?: null;
        unset($row['messages_json'], $row['evaluation_json']);

        return $this->response->setJSON([
            'ok'      => true,
            'session' => $row,
        ]);
    }

    private function buildDefaultCvSummary(int $userId): string
    {
        $cv = (new RirekishoModel())->findByUserId($userId);
        if ($cv === null) {
            $user = (new UserModel())->find($userId);
            $name = trim((string) ($user['nama'] ?? session()->get('user_name') ?? 'Kandidat'));
            return "Nama: {$name}\nBelum ada Rirekisho tersimpan. Silakan tambahkan ringkasan pendidikan, pengalaman kerja/magang, sertifikat JLPT/SSW, dan motivasi kerja di sini.";
        }

        $parts = [];
        $nama = trim((string) ($cv['nama_kanji'] ?? ''));
        $furi = trim((string) ($cv['nama_furigana'] ?? ''));
        if ($nama !== '') {
            $parts[] = 'Nama: ' . $nama . ($furi !== '' ? " ({$furi})" : '');
        }
        if (!empty($cv['sertifikat_jlpt'])) {
            $parts[] = 'Sertifikat Bahasa: ' . $cv['sertifikat_jlpt'];
        }
        if (!empty($cv['status_visa'])) {
            $parts[] = 'Target / Status Visa: ' . $cv['status_visa'];
        }
        if (!empty($cv['pendidikan_list'])) {
            $eduText = [];
            foreach (array_slice($cv['pendidikan_list'], 0, 3) as $ed) {
                if (!empty($ed['institusi'])) {
                    $eduText[] = trim(($ed['tahun'] ?? '') . ' ' . $ed['institusi'] . ' ' . ($ed['jurusan'] ?? ''));
                }
            }
            if ($eduText !== []) {
                $parts[] = 'Pendidikan: ' . implode('; ', $eduText);
            }
        }
        if (!empty($cv['pekerjaan_list'])) {
            $jobText = [];
            foreach (array_slice($cv['pekerjaan_list'], 0, 4) as $jb) {
                if (!empty($jb['perusahaan'])) {
                    $jobText[] = trim(($jb['tahun'] ?? '') . ' ' . $jb['perusahaan'] . ' (' . ($jb['posisi'] ?? '') . ')');
                }
            }
            if ($jobText !== []) {
                $parts[] = 'Pengalaman Kerja/Magang: ' . implode('; ', $jobText);
            }
        }
        if (!empty($cv['lisensi_list'])) {
            $licText = [];
            foreach (array_slice($cv['lisensi_list'], 0, 4) as $lc) {
                if (!empty($lc['nama'])) {
                    $licText[] = trim(($lc['tahun'] ?? '') . ' ' . $lc['nama']);
                }
            }
            if ($licText !== []) {
                $parts[] = 'Lisensi / Sertifikat: ' . implode('; ', $licText);
            }
        }
        if (!empty($cv['tokugi'])) {
            $parts[] = 'Keahlian / Kelebihan: ' . trim((string) $cv['tokugi']);
        }
        if (!empty($cv['shibou_douki'])) {
            $parts[] = 'Motivasi Melamar: ' . trim((string) $cv['shibou_douki']);
        }

        return implode("\n", $parts);
    }

    private function cleanText(string $value, int $maxLen): string
    {
        $clean = strip_tags(trim($value));
        $clean = preg_replace('/[^\S\r\n]+/u', ' ', $clean) ?? '';
        return mb_substr($clean, 0, $maxLen, 'UTF-8');
    }

    private function jsonError(int $status, string $message): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON([
            'ok'        => false,
            'message'   => $message,
            'csrfToken' => csrf_token(),
            'csrfHash'  => csrf_hash(),
        ]);
    }
}
