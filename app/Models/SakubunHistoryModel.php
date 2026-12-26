<?php

namespace App\Models;

use CodeIgniter\Model;

class SakubunHistoryModel extends Model
{
    protected $table = 'sakubun_history';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id',
        'topic_key',
        'topic_title',
        'original_text',
        'corrected_text',
        'feedback_md',
        'source',
        'created_at',
    ];
    protected $useTimestamps = false;

    /**
     * @return list<array<string, mixed>>
     */
    public function getRecentForUser(int $userId, int $limit = 15): array
    {
        if ($userId < 1) {
            return [];
        }

        return $this->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll(max(1, min(50, $limit)));
    }

    /**
     * @param array<string, mixed> $data
     */
    public function saveEntry(int $userId, array $data): ?int
    {
        if ($userId < 1) {
            return null;
        }

        $id = $this->insert([
            'user_id'        => $userId,
            'topic_key'      => mb_substr((string) ($data['topic_key'] ?? 'custom'), 0, 60, 'UTF-8'),
            'topic_title'    => mb_substr((string) ($data['topic_title'] ?? 'Sakubun'), 0, 160, 'UTF-8'),
            'original_text'  => (string) ($data['original_text'] ?? ''),
            'corrected_text' => (string) ($data['corrected_text'] ?? ''),
            'feedback_md'    => (string) ($data['feedback_md'] ?? ''),
            'source'         => mb_substr((string) ($data['source'] ?? 'local'), 0, 20, 'UTF-8'),
            'created_at'     => date('Y-m-d H:i:s'),
        ], true);

        return $id !== false ? (int) $id : null;
    }

    public function deleteForUser(int $userId, ?int $entryId = null): bool
    {
        if ($userId < 1) {
            return false;
        }

        $builder = $this->where('user_id', $userId);
        if ($entryId !== null && $entryId > 0) {
            $builder->where('id', $entryId);
        }

        return (bool) $builder->delete();
    }
}
