<?php

namespace App\Models;

use CodeIgniter\Model;

class RirekishoModel extends Model
{
    protected $table = 'user_rirekisho';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id', 'nama_kanji', 'nama_furigana', 'tanggal_lahir', 'jenis_kelamin',
        'kewarganegaraan', 'kode_pos', 'alamat', 'alamat_furigana', 'telepon',
        'email', 'status_visa', 'sertifikat_jlpt', 'foto_url',
        'pendidikan', 'pengalaman_kerja', 'lisensi', 'shibou_douki',
        'tokugi', 'permintaan_khusus', 'updated_at',
    ];

    /**
     * @return array<string, mixed>|null
     */
    public function findByUserId(int $userId): ?array
    {
        $row = $this->where('user_id', $userId)->first();
        if ($row === null) {
            return null;
        }
        $row['pendidikan_list'] = json_decode((string) ($row['pendidikan'] ?? '[]'), true) ?: [];
        $row['pekerjaan_list']  = json_decode((string) ($row['pengalaman_kerja'] ?? '[]'), true) ?: [];
        $row['lisensi_list']    = json_decode((string) ($row['lisensi'] ?? '[]'), true) ?: [];
        return $row;
    }
}
