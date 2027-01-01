<?php

namespace App\Controllers;

use App\Libraries\AiEndpointGuard;
use App\Libraries\AiTutorService;
use App\Models\AiChatMessageModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class AiTutorController extends BaseController
{
    private const MAX_IMAGE_BYTES = 4 * 1024 * 1024; // 4 MB
    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    public function index(): string|RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId < 1) {
            return redirect()->to(site_url('login'));
        }

        $context = $this->normalizeContext((string) ($this->request->getGet('page_context') ?? 'Tutor Nihongo'));
        $history = [];
        try {
            $history = (new AiChatMessageModel())->getConversationForUser($userId);
        } catch (\Throwable $e) {
            log_message('error', 'Sensei AI history load failed ({type}): {msg}', [
                'type' => get_class($e),
                'msg'  => $e->getMessage(),
            ]);
        }

        return view('ai_tutor/index', [
            'history'      => $history,
            'pageContext'  => $context,
            'prefillQuery' => mb_substr(trim((string) ($this->request->getGet('q') ?? '')), 0, 500, 'UTF-8'),
        ]);
    }

    public function history(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId < 1) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'  => 'error',
                'message' => 'Silakan masuk ke akun terlebih dahulu untuk menggunakan fitur Sensei AI.',
                'error'   => 'Silakan masuk untuk melihat riwayat chat.',
            ]);
        }

        $limit = (int) ($this->request->getGet('limit') ?? 12);
        try {
            $messages = (new AiChatMessageModel())->getRecentConversationForUser($userId, $limit);
        } catch (\Throwable $e) {
            log_message('error', 'Sensei AI history API failed ({type}): {msg}', [
                'type' => get_class($e),
                'msg'  => $e->getMessage(),
            ]);
            return $this->jsonError(500, 'Riwayat percakapan Sensei AI belum dapat dimuat saat ini.');
        }

        foreach ($messages as &$entry) {
            $img = trim((string) ($entry['image_path'] ?? ''));
            $entry['image_url'] = $img !== '' ? base_url($img) : null;
        }
        unset($entry);

        return $this->response->setJSON([
            'messages' => $messages,
        ]);
    }

    public function send(): ResponseInterface
    {
        $blocked = AiEndpointGuard::enforce($this->request, $this->response);
        if ($blocked !== null) {
            return $blocked;
        }

        $userId = (int) session()->get('user_id');
        $message = trim((string) ($this->request->getPost('message') ?? ''));
        if (mb_strlen($message, 'UTF-8') > 2000) {
            return $this->jsonError(422, 'Tulis pertanyaan maksimal 2.000 karakter.');
        }

        $uploadedFile = $this->request->getFile('image');
        $hasImage = $uploadedFile !== null && $uploadedFile->getError() !== UPLOAD_ERR_NO_FILE;

        if ($message === '' && !$hasImage) {
            return $this->jsonError(422, 'Tulis pertanyaan atau lampirkan gambar terlebih dahulu.');
        }

        $imagePath = null;
        $imageAttachment = null;

        if ($hasImage) {
            $processed = $this->processUploadedImage($uploadedFile);
            if (isset($processed['error'])) {
                return $this->jsonError(422, $processed['error']);
            }
            $imagePath = $processed['image_path'];
            $imageAttachment = $processed['inline_data'];
        }

        $storedMessage = $message !== '' ? $message : '[Mengirim gambar untuk dianalisis Sensei AI]';
        $context = $this->normalizeContext((string) ($this->request->getPost('page_context') ?? 'Tutor Nihongo'));
        $model = null;
        $history = [];

        try {
            $model = new AiChatMessageModel();
            $history = $model->getRecentConversationForUser($userId, 10);
            $model->addMessageForUser($userId, 'user', $storedMessage, $context, $imagePath);
        } catch (\Throwable $e) {
            log_message('error', 'Sensei AI failed to persist user message ({type}): {msg}', [
                'type' => get_class($e),
                'msg'  => $e->getMessage(),
            ]);
        }

        // Lepas session lock PHP sebelum memanggil cURL ke Gemini API agar request lain tidak ikut antre/timeout.
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        $service = new AiTutorService();
        try {
            $reply = $service->generateReply($message, $context, $history, $imageAttachment);
        } catch (\Throwable $error) {
            log_message('error', 'Sensei AI response failed ({type}).', ['type' => get_class($error)]);
            $reply = $service->generateLocalReply($message, $context, 'offline', count($history), $hasImage);
        }

        try {
            if ($model !== null) {
                $model->addMessageForUser($userId, 'assistant', $reply, $context);
            }
        } catch (\Throwable $e) {
            log_message('error', 'Sensei AI failed to persist assistant message ({type}): {msg}', [
                'type' => get_class($e),
                'msg'  => $e->getMessage(),
            ]);
        }

        return $this->response->setJSON([
            'status'    => 'ok',
            'reply'     => $reply,
            'image_url' => $imagePath !== null ? base_url($imagePath) : null,
            'context'   => $context,
            'csrfToken' => csrf_token(),
            'csrfHash'  => csrf_hash(),
        ]);
    }

    public function deleteHistory(): RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId < 1) {
            return redirect()->to(site_url('login'));
        }

        $model = new AiChatMessageModel();
        $entries = $model->getConversationForUser($userId);

        if (!$model->deleteConversationForUser($userId)) {
            return redirect()->to(site_url('tutor'))->with('error', 'Riwayat chat belum dapat dihapus. Silakan coba lagi.');
        }

        foreach ($entries as $entry) {
            $rel = ltrim(str_replace(['\\', '..'], ['/', ''], (string) ($entry['image_path'] ?? '')), '/');
            if ($rel !== '' && str_starts_with($rel, 'uploads/ai_chat/')) {
                $full = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
                if (is_file($full)) {
                    @unlink($full);
                }
            }
        }

        return redirect()->to(site_url('tutor'))->with('success', 'Riwayat chat Sensei AI berhasil dihapus.');
    }

    /**
     * @return array{image_path?:string, inline_data?:array{mime_type:string, data:string}, error?:string}
     */
    private function processUploadedImage(UploadedFile $file): array
    {
        if (!$file->isValid() || $file->hasMoved()) {
            return ['error' => 'File gambar gagal diunggah. Coba pilih ulang gambar.'];
        }

        $size = $file->getSize();
        if ($size === false || $size <= 0) {
            return ['error' => 'File gambar kosong atau tidak dapat dibaca.'];
        }
        if ($size > self::MAX_IMAGE_BYTES) {
            return ['error' => 'Ukuran gambar maksimal 4MB.'];
        }

        $tempPath = $file->getTempName();
        if ($tempPath === '' || !is_file($tempPath)) {
            return ['error' => 'File sementara tidak ditemukan.'];
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = (string) $finfo->file($tempPath);
        if (!isset(self::ALLOWED_MIMES[$realMime])) {
            return ['error' => 'Format file tidak didukung. Unggah gambar JPG, PNG, atau WEBP.'];
        }

        $rawBytes = @file_get_contents($tempPath);
        if ($rawBytes === false || $rawBytes === '') {
            return ['error' => 'Gagal membaca isi file gambar.'];
        }

        $uploadDir = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'ai_chat';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            log_message('error', 'Failed to create ai_chat upload directory.');
            return ['error' => 'Direktori penyimpanan gambar belum siap.'];
        }

        $randomName = $file->getRandomName();
        $ext = pathinfo($randomName, PATHINFO_EXTENSION);
        $expectedExt = self::ALLOWED_MIMES[$realMime];
        if (!in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $randomName = pathinfo($randomName, PATHINFO_FILENAME) . '.' . $expectedExt;
        }

        try {
            $file->move($uploadDir, $randomName);
        } catch (\Throwable $e) {
            log_message('error', 'Failed to move uploaded ai_chat image ({type}).', ['type' => get_class($e)]);
            return ['error' => 'Gagal menyimpan file gambar di server.'];
        }

        return [
            'image_path'  => 'uploads/ai_chat/' . $randomName,
            'inline_data' => [
                'mime_type' => $realMime,
                'data'      => base64_encode($rawBytes),
            ],
        ];
    }

    private function jsonError(int $statusCode, string $message): ResponseInterface
    {
        return $this->response->setStatusCode($statusCode)->setJSON([
            'status'    => 'error',
            'message'   => $message,
            'error'     => $message,
            'csrfToken' => csrf_token(),
            'csrfHash'  => csrf_hash(),
        ]);
    }

    private function normalizeContext(string $context): string
    {
        $context = strip_tags(trim($context));
        $context = preg_replace('/\s+/u', ' ', $context) ?? '';
        return mb_substr($context !== '' ? $context : 'Tutor Nihongo', 0, 160, 'UTF-8');
    }
}
