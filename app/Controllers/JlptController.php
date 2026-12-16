<?php

namespace App\Controllers;

use App\Models\JlptModel;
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
        $level = $this->normalizeLevel($this->request->getGet('level') ?? 'N5');
        $model = new JlptModel();

        return view('jlpt/index', [
            'level'        => $level,
            'levels'       => JlptModel::LEVELS,
            'rules'        => $model->getExamRules($level),
            'stats'        => $model->getLevelStats($level),
            'mistakeCount' => $model->getMistakeCount(),
            'recent'       => $model->getRecentResults(5),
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

        return view('jlpt/exam', [
            'level'        => $lvl,
            'mode'         => 'resmi',
            'section'      => 'all',
            'totalMinutes' => (int) $rules['total_minutes'],
            'rules'        => $rules,
            'questions'    => $model->getExamQuestions($lvl, 'all'),
        ]);
    }

    public function submitUjian(string $level): RedirectResponse
    {
        $lvl = $this->normalizeLevel($level);
        $mode = $this->request->getPost('mode') === 'resmi' ? 'resmi' : 'simulasi';
        $sectionFilter = (string) ($this->request->getPost('section') ?? 'all');
        $durasiDetik = max(1, (int) ($this->request->getPost('durasi_detik') ?? 1));
        $answers = (array) ($this->request->getPost('answers') ?? []);

        $model = new JlptModel();
        $questions = $model->getExamQuestions($lvl, $mode === 'resmi' ? 'all' : $sectionFilter);
        $rules = $model->getExamRules($lvl);

        $secStats = [
            'moji_goi' => ['correct' => 0, 'total' => 0],
            'bunpou'   => ['correct' => 0, 'total' => 0],
            'dokkai'   => ['correct' => 0, 'total' => 0],
            'choukai'  => ['correct' => 0, 'total' => 0],
        ];
        $detailList = [];
        $now = date('Y-m-d H:i:s');

        foreach ($questions as $q) {
            $sec = $q['section'];
            $secStats[$sec]['total']++;
            $userAns = trim((string) ($answers[$q['id']] ?? ''));
            $isCorrect = $userAns !== '' && $userAns === $q['jawaban_benar'];
            if ($isCorrect) {
                $secStats[$sec]['correct']++;
            } else {
                $model->addMistake([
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

        $userId = (int) (session()->get('user_id') ?? 0);
        $resultId = $model->saveExamResult([
            'user_id'            => $userId > 0 ? $userId : null,
            'level'              => $lvl,
            'mode'               => $mode,
            'skor_total'         => $skorTotal,
            'skor_moji_goi'      => $skorMoji,
            'skor_bunpou_dokkai' => $skorBunpouDokkai,
            'skor_choukai'       => $skorChoukai,
            'lulus'              => $lulus ? 1 : 0,
            'durasi_detik'       => $durasiDetik,
            'waktu_per_seksi'    => json_encode($secStats, JSON_UNESCAPED_UNICODE),
            'detail_jawaban'     => json_encode($detailList, JSON_UNESCAPED_UNICODE),
            'created_at'         => $now,
        ]);

        (new \App\Models\GamificationModel())->awardActivityXp($userId, 'jlpt');

        return redirect()->to(site_url("jlpt/evaluasi/{$resultId}"));
    }

    public function evaluasi(int $id): string
    {
        $model = new JlptModel();
        $result = $model->getExamResult($id);
        if ($result === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = $model->getExamRules($result['level']);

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

        return view('jlpt/evaluasi', [
            'result'     => $result,
            'rules'      => $rules,
            'weakTopics' => array_slice($weakTopics, 0, 4),
        ]);
    }

    public function bankSalah(): string
    {
        $level = $this->request->getGet('level');
        $levelNorm = $level ? $this->normalizeLevel($level) : null;
        $model = new JlptModel();

        return view('jlpt/bank_salah', [
            'activeLevel' => $levelNorm,
            'levels'      => JlptModel::LEVELS,
            'mistakes'    => $model->getMistakes($levelNorm, false),
        ]);
    }

    public function saveMistake(): ResponseInterface
    {
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $model = new JlptModel();

        $model->addMistake([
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

        return $this->response->setJSON(['ok' => true, 'count' => $model->getMistakeCount()]);
    }

    public function resolveMistake(): ResponseInterface
    {
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $id = (int) ($payload['id'] ?? 0);
        if ($id > 0) {
            (new JlptModel())->resolveMistake($id);
        }
        return $this->response->setJSON(['ok' => true]);
    }
}
