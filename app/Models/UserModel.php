<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'nama', 'email', 'google_id', 'password_hash', 'target_jlpt',
        'target_menit_harian', 'total_xp', 'level_user', 'created_at',
        'avatar', 'phone', 'target_goal', 'jlpt_target', 'bio',
    ];

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', strtolower(trim($email)))->first();
    }

    public function findByGoogleId(string $googleId): ?array
    {
        return $this->where('google_id', trim($googleId))->first();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function addXp(int $userId, int $xp): ?array
    {
        if ($userId <= 0 || $xp <= 0) {
            return null;
        }
        $user = $this->find($userId);
        if ($user === null) {
            return null;
        }

        $newXp = (int) $user['total_xp'] + $xp;
        $newLevel = (int) floor($newXp / 100) + 1;

        $this->update($userId, [
            'total_xp'   => $newXp,
            'level_user' => $newLevel,
        ]);

        $user['total_xp'] = $newXp;
        $user['level_user'] = $newLevel;
        return $user;
    }
}
