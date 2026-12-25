<?php

namespace App\Models;

use CodeIgniter\Model;

class UserNoteModel extends Model
{
    protected $table = 'user_notes';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['user_id', 'item_type', 'item_id', 'note_text', 'is_bookmarked', 'updated_at'];

    public function getNote(int $userId, string $itemType, string $itemId): ?array
    {
        if ($userId <= 0 || $itemId === '') {
            return null;
        }
        return $this->where('user_id', $userId)
            ->where('item_type', $itemType)
            ->where('item_id', $itemId)
            ->first();
    }

    public function saveNote(int $userId, string $itemType, string $itemId, string $noteText, bool $isBookmarked): bool
    {
        if ($userId <= 0 || $itemId === '' || !in_array($itemType, ['kanji', 'kosakata', 'partikel'], true)) {
            return false;
        }
        $now = date('Y-m-d H:i:s');
        $existing = $this->getNote($userId, $itemType, $itemId);
        $data = [
            'user_id'       => $userId,
            'item_type'     => $itemType,
            'item_id'       => $itemId,
            'note_text'     => $noteText,
            'is_bookmarked' => $isBookmarked ? 1 : 0,
            'updated_at'    => $now,
        ];
        if ($existing !== null) {
            return (bool) $this->update($existing['id'], $data);
        }
        return (bool) $this->insert($data);
    }
}
