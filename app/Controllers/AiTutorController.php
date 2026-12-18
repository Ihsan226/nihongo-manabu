<?php

namespace App\Controllers;

use App\Libraries\AiTutorService;
use App\Models\AiChatMessageModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class AiTutorController extends BaseController
{
    public function index(): string|RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId < 1) {
            return redirect()->to(site_url('login'));
        }

        $context = $this->normalizeContext((string) ($this->request->getGet('page_context') ?? 'Tutor Nihongo'));
        return view('ai_tutor/index', [
            'history'     => (new AiChatMessageModel())->getConversationForUser($userId),
            'pageContext' => $context,
        ]);
    }

    public function history(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId < 1) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Silakan masuk untuk melihat riwayat chat.']);
        }

        $limit = (int) ($this->request->getGet('limit') ?? 12);
        return $this->response->setJSON([
            'messages' => (new AiChatMessageModel())->getRecentConversationForUser($userId, $limit),
        ]);
    }

    public function send(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId < 1) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Silakan masuk untuk menggunakan Sensei AI.']);
        }

        $message = trim((string) ($this->request->getPost('message') ?? ''));
        if ($message === '' || mb_strlen($message, 'UTF-8') > 2000) {
            return $this->response->setStatusCode(422)->setJSON([
                'error' => 'Tulis pertanyaan maksimal 2.000 karakter.',
            ]);
        }

        $context = $this->normalizeContext((string) ($this->request->getPost('page_context') ?? 'Tutor Nihongo'));
        $model = new AiChatMessageModel();
        $history = $model->getRecentConversationForUser($userId, 12);
        $model->addMessageForUser($userId, 'user', $message, $context);

        $service = new AiTutorService();
        try {
            $reply = $service->generateReply($message, $context, $history);
        } catch (\Throwable $error) {
            log_message('error', 'Sensei AI response failed ({type}).', ['type' => get_class($error)]);
            $reply = $service->generateLocalReply($message, $context, 'offline', count($history));
        }
        $model->addMessageForUser($userId, 'assistant', $reply, $context);

        return $this->response->setJSON([
            'reply'          => $reply,
            'context'        => $context,
            'csrfToken'      => csrf_token(),
            'csrfHash'       => csrf_hash(),
        ]);
    }

    public function deleteHistory(): RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId < 1) {
            return redirect()->to(site_url('login'));
        }

        if (!(new AiChatMessageModel())->deleteConversationForUser($userId)) {
            return redirect()->to(site_url('tutor'))->with('error', 'Riwayat chat belum dapat dihapus. Silakan coba lagi.');
        }
        return redirect()->to(site_url('tutor'))->with('success', 'Riwayat chat Sensei AI berhasil dihapus.');
    }

    private function normalizeContext(string $context): string
    {
        $context = strip_tags(trim($context));
        $context = preg_replace('/\s+/u', ' ', $context) ?? '';
        return mb_substr($context !== '' ? $context : 'Tutor Nihongo', 0, 160, 'UTF-8');
    }
}
