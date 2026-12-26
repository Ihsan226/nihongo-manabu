<?php

namespace App\Controllers;

use App\Libraries\AiTutorService;
use App\Models\MistakeVaultModel;
use CodeIgniter\HTTP\ResponseInterface;

class MistakeVaultController extends BaseController
{
    public function index(): string
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $mistakes = (new MistakeVaultModel())->getActiveMistakes($userId);

        return view('mistake_vault/index', [
            'userId'   => $userId,
            'mistakes' => $mistakes,
        ]);
    }

    public function resolve(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $payload = $this->request->getJSON(true) ?? [];
        $id = (int) ($payload['id'] ?? 0);

        if ($userId <= 0 || $id <= 0) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false]);
        }

        $ok = (new MistakeVaultModel())->markResolved($userId, $id);
        return $this->response->setJSON(['ok' => $ok]);
    }

    public function explain(): ResponseInterface
    {
        $blocked = \App\Libraries\AiEndpointGuard::enforce($this->request, $this->response);
        if ($blocked !== null) {
            return $blocked;
        }

        $payload = $this->request->getJSON(true) ?? [];
        $question = trim((string) ($payload['question'] ?? ''));
        $userAnswer = trim((string) ($payload['user_answer'] ?? ''));
        $correctAnswer = trim((string) ($payload['correct_answer'] ?? ''));

        if ($question === '' || $correctAnswer === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'ok'        => false,
                'status'    => 'error',
                'message'   => 'Data soal tidak lengkap.',
                'csrfToken' => csrf_token(),
                'csrfHash'  => csrf_hash(),
            ]);
        }

        $prompt = "Jelaskan secara ringkas dan jelas mengapa jawaban yang benar untuk soal bahasa Jepang berikut adalah \"{$correctAnswer}\", bukan \"{$userAnswer}\".\nSoal: {$question}";
        $explanation = (new AiTutorService())->generateReply($prompt, 'Mistake Vault (Review Soal Salah)');

        return $this->response->setJSON([
            'ok'          => true,
            'explanation' => $explanation,
            'csrfToken'   => csrf_token(),
            'csrfHash'    => csrf_hash(),
        ]);
    }
}
