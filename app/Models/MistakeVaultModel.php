<?php

namespace App\Models;

use CodeIgniter\Model;

class MistakeVaultModel extends Model
{
    protected $table = 'user_mistakes';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id', 'module_type', 'level_or_sector', 'question_key',
        'question_text', 'user_answer', 'correct_answer', 'options_json',
        'explanation', 'is_resolved', 'created_at', 'updated_at',
    ];

    public function recordMistake(
        int $userId,
        string $moduleType,
        string $levelOrSector,
        string $questionKey,
        string $questionText,
        string $userAnswer,
        string $correctAnswer,
        array $options = [],
        string $explanation = ''
    ): void {
        if ($userId <= 0 || $questionKey === '') {
            return;
        }
        $now = date('Y-m-d H:i:s');
        $existing = $this->where('user_id', $userId)
            ->where('module_type', $moduleType)
            ->where('question_key', $questionKey)
            ->first();

        $data = [
            'user_id'         => $userId,
            'module_type'     => $moduleType,
            'level_or_sector' => $levelOrSector,
            'question_key'    => $questionKey,
            'question_text'   => $questionText,
            'user_answer'     => $userAnswer,
            'correct_answer'  => $correctAnswer,
            'options_json'    => json_encode(array_values($options), JSON_UNESCAPED_UNICODE),
            'explanation'     => $explanation,
            'is_resolved'     => 0,
            'updated_at'      => $now,
        ];

        if ($existing !== null) {
            $this->update($existing['id'], $data);
        } else {
            $data['created_at'] = $now;
            $this->insert($data);
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getActiveMistakes(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }
        $rows = $this->where('user_id', $userId)
            ->where('is_resolved', 0)
            ->orderBy('updated_at', 'DESC')
            ->findAll();

        foreach ($rows as &$row) {
            $row['options'] = json_decode((string) ($row['options_json'] ?? '[]'), true) ?: [];
        }
        unset($row);

        return $rows;
    }

    public function markResolved(int $userId, int $mistakeId): bool
    {
        $row = $this->where('id', $mistakeId)->where('user_id', $userId)->first();
        if ($row === null) {
            return false;
        }
        return (bool) $this->update($mistakeId, [
            'is_resolved' => 1,
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}
