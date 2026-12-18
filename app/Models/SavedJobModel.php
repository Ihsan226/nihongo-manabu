<?php

namespace App\Models;

use CodeIgniter\Model;

class SavedJobModel extends Model
{
    protected $table = 'saved_jobs';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['user_id', 'job_key', 'job_payload_json', 'created_at'];

    /**
     * @return list<string>
     */
    public function getSavedKeys(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }
        $rows = $this->select('job_key')
            ->where('user_id', $userId)
            ->findAll();
        return array_column($rows, 'job_key');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getSavedJobs(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }
        $rows = $this->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll();

        $jobs = [];
        foreach ($rows as $r) {
            $payload = json_decode((string) ($r['job_payload_json'] ?? '{}'), true);
            if (is_array($payload) && $payload !== []) {
                $jobs[] = $payload;
            }
        }
        return $jobs;
    }

    public function toggle(int $userId, string $jobKey, array $payload): bool
    {
        $existing = $this->where('user_id', $userId)
            ->where('job_key', $jobKey)
            ->first();

        if ($existing !== null) {
            $this->where('id', $existing['id'])->where('user_id', $userId)->delete();
            return false; // removed
        }

        $this->insert([
            'user_id'          => $userId,
            'job_key'          => $jobKey,
            'job_payload_json' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            'created_at'       => date('Y-m-d H:i:s'),
        ]);
        return true; // saved
    }
}
