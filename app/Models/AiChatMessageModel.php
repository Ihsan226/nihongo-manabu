<?php

namespace App\Models;

use CodeIgniter\Model;
use InvalidArgumentException;
use RuntimeException;

class AiChatMessageModel extends Model
{
    protected $table = 'ai_chat_messages';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['user_id', 'role', 'message', 'image_path', 'page_context', 'created_at'];
    protected $useTimestamps = false;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getConversationForUser(int $userId): array
    {
        if ($userId < 1) {
            return [];
        }

        return $this->where('user_id', $userId)->orderBy('id', 'ASC')->findAll();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getRecentConversationForUser(int $userId, int $limit = 12): array
    {
        if ($userId < 1) {
            return [];
        }

        $messages = $this->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll(max(1, min(30, $limit)));

        return array_reverse($messages);
    }

    public function addMessageForUser(int $userId, string $role, string $message, string $pageContext, ?string $imagePath = null): int
    {
        if ($userId < 1 || !\in_array($role, ['user', 'assistant'], true)) {
            throw new InvalidArgumentException('Pengguna dan peran pesan tidak valid.');
        }

        $id = $this->insert([
            'user_id'      => $userId,
            'role'         => $role,
            'message'      => $message,
            'image_path'   => $imagePath,
            'page_context' => $pageContext,
            'created_at'   => date('Y-m-d H:i:s'),
        ], true);
        if ($id === false) {
            throw new RuntimeException('Pesan Sensei AI gagal disimpan.');
        }

        return (int) $id;
    }

    public function deleteConversationForUser(int $userId): bool
    {
        if ($userId < 1) {
            return false;
        }

        return $this->where('user_id', $userId)->delete();
    }
}
