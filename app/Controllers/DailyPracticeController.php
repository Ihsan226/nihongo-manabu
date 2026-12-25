<?php

namespace App\Controllers;

use App\Libraries\DailyPracticeService;
use App\Models\JlptModel;
use App\Models\SswModel;
use CodeIgniter\HTTP\RedirectResponse;

class DailyPracticeController extends BaseController
{
    public function bankJlpt(): string
    {
        return $this->bank('jlpt');
    }

    public function bankSsw(): string
    {
        return $this->bank('ssw');
    }

    public function answerBankJlpt(): RedirectResponse
    {
        return $this->answerBank('jlpt');
    }

    public function answerBankSsw(): RedirectResponse
    {
        return $this->answerBank('ssw');
    }

    public function jlpt(): string|RedirectResponse
    {
        return $this->daily('jlpt');
    }

    public function ssw(): string|RedirectResponse
    {
        return $this->daily('ssw');
    }

    public function submitJlpt(): RedirectResponse
    {
        return $this->submitDaily('jlpt');
    }

    public function submitSsw(): RedirectResponse
    {
        return $this->submitDaily('ssw');
    }

    private function bank(string $module): string
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $service = new DailyPracticeService();
        $value = $module === 'jlpt'
            ? $service->normalizeLevelOrSector($module, $this->request->getGet('level'))
            : $service->normalizeLevelOrSector($module, $this->request->getGet('sektor'));
        $pool = $service->getQuestionPool($module, $value);
        $sessionKey = "bank_pool_{$module}_{$userId}_{$value}";
        session()->set($sessionKey, $pool);

        $statuses = $userId > 0 ? $service->getQuestionStatuses($userId, $module) : [];
        $section = trim((string) $this->request->getGet('kategori'));
        $source = trim((string) $this->request->getGet('source'));
        $statusFilter = trim((string) $this->request->getGet('status'));
        $filtered = array_values(array_filter($pool, static function (array $question) use ($section, $source, $statusFilter, $statuses): bool {
            if ($section !== '' && $question['section'] !== $section) {
                return false;
            }
            if (in_array($source, ['Lokal', 'API'], true) && $question['source'] !== $source) {
                return false;
            }
            $status = $statuses[$question['question_key']] ?? 'unanswered';
            if ($statusFilter === 'correct' && $status !== 'correct') {
                return false;
            }
            if ($statusFilter === 'wrong' && $status !== 'wrong') {
                return false;
            }
            if ($statusFilter === 'unanswered' && $status !== 'unanswered') {
                return false;
            }
            return true;
        }));

        return view('learning/bank', [
            'module' => $module,
            'value' => $value,
            'questions' => array_slice($filtered, 0, 60),
            'totalCount' => count($filtered),
            'statuses' => $statuses,
            'section' => $section,
            'source' => $source,
            'statusFilter' => $statusFilter,
            'levels' => JlptModel::LEVELS,
            'sectors' => SswModel::SECTORS,
        ]);
    }

    private function answerBank(string $module): RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId < 1) {
            return redirect()->to(site_url('login'));
        }

        $questionKey = trim((string) $this->request->getPost('question_key'));
        $service = new DailyPracticeService();
        $value = $service->normalizeLevelOrSector(
            $module,
            (string) $this->request->getPost($module === 'jlpt' ? 'level' : 'sektor')
        );
        $answer = (string) $this->request->getPost('answer');
        $questions = session()->get("bank_pool_{$module}_{$userId}_{$value}");
        $question = null;
        if (is_array($questions)) {
            foreach ($questions as $candidate) {
                if (($candidate['question_key'] ?? '') === $questionKey) {
                    $question = $candidate;
                    break;
                }
            }
        }
        if ($question === null || !in_array($answer, $question['options'], true)) {
            session()->setFlashdata('bank_error', 'Soal tidak ditemukan atau pilihan jawaban tidak valid. Muat ulang Bank Soal lalu coba lagi.');
            return redirect()->to(site_url($module . '/bank-soal?' . ($module === 'jlpt' ? 'level=' : 'sektor=') . rawurlencode($value)));
        }

        $correct = $answer === $question['correct_answer'];
        $service->saveQuestionAttempt($userId, $module, $questionKey, $correct);
        session()->setFlashdata('bank_result', $correct ? 'Benar! ' . $question['explanation'] : 'Belum tepat. ' . $question['explanation']);

        return redirect()->to(site_url($module . '/bank-soal?' . ($module === 'jlpt' ? 'level=' : 'sektor=') . rawurlencode($value)));
    }

    private function daily(string $module): string|RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId < 1) {
            return redirect()->to(site_url('login'));
        }

        $service = new DailyPracticeService();
        $value = $module === 'jlpt'
            ? $service->normalizeLevelOrSector($module, $this->request->getGet('level'))
            : $service->normalizeLevelOrSector($module, $this->request->getGet('sektor'));
        $log = $service->getTodayLog($userId, $module);
        if ($log !== null && (string) $log['level_or_sector'] !== $value) {
            $log = null;
        }
        $isRetry = $this->request->getGet('ulang') === '1';
        $questions = [];

        if ($log === null || $isRetry) {
            $pool = $service->getQuestionPool($module, $value);
            $questions = $service->buildDailySet(
                $pool,
                date('Y-m-d'),
                $userId,
                $module . '_' . $value
            );
            session()->set("daily_practice_{$module}_{$userId}_" . date('Y-m-d') . "_{$value}", [
                'value' => $value,
                'questions' => $questions,
            ]);
        } elseif (!empty($log['detail_json'])) {
            $log['review'] = json_decode((string) $log['detail_json'], true) ?: [];
        }

        return view('learning/daily_practice', [
            'module' => $module,
            'value' => $value,
            'questions' => $questions,
            'log' => $log,
            'streak' => $service->getStreak($userId, $module),
        ]);
    }

    private function submitDaily(string $module): RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId < 1) {
            return redirect()->to(site_url('login'));
        }

        $service = new DailyPracticeService();
        $value = $service->normalizeLevelOrSector(
            $module,
            (string) $this->request->getPost($module === 'jlpt' ? 'level' : 'sektor')
        );
        $sessionKey = "daily_practice_{$module}_{$userId}_" . date('Y-m-d') . "_{$value}";
        $practiceSet = session()->get($sessionKey);
        $questions = is_array($practiceSet['questions'] ?? null) ? $practiceSet['questions'] : [];
        if ($questions === [] || ($practiceSet['value'] ?? null) !== $value) {
            session()->setFlashdata('practice_error', 'Sesi latihan tidak ditemukan. Silakan mulai ulang latihan harian.');
            return redirect()->to(site_url($module . '/latihan-harian'));
        }

        $answers = (array) ($this->request->getPost('answers') ?? []);
        $review = [];
        $score = 0;
        $db = db_connect();
        $db->transStart();
        $mistakeModel = new \App\Models\MistakeVaultModel();
        foreach ($questions as $question) {
            $answer = (string) ($answers[$question['question_key']] ?? '');
            $correct = $answer !== '' && $answer === $question['correct_answer'];
            if ($correct) {
                $score++;
            } else {
                $mistakeModel->recordMistake(
                    $userId,
                    $module,
                    $value,
                    (string) $question['question_key'],
                    (string) $question['question'],
                    $answer,
                    (string) $question['correct_answer'],
                    (array) ($question['options'] ?? []),
                    (string) ($question['explanation'] ?? '')
                );
            }
            $review[] = [
                'number' => $question['number'],
                'question' => $question['question'],
                'options' => $question['options'],
                'answer' => $answer,
                'correct_answer' => $question['correct_answer'],
                'is_correct' => $correct,
                'explanation' => $question['explanation'],
            ];
            $service->saveQuestionAttempt($userId, $module, $question['question_key'], $correct);
        }

        $value = (string) ($practiceSet['value'] ?? '');
        $service->saveResult($userId, $module, $value, $score, count($questions), $review);
        $db->transComplete();
        if (!$db->transStatus()) {
            throw new \RuntimeException('Latihan harian gagal disimpan. Silakan coba kembali.');
        }
        session()->remove($sessionKey);

        return redirect()->to(site_url($module . '/latihan-harian?' . ($module === 'jlpt' ? 'level=' : 'sektor=') . rawurlencode($value)));
    }
}
