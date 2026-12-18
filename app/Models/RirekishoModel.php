<?php

namespace App\Models;

use CodeIgniter\Model;

class RirekishoModel extends Model
{
    protected $table = 'user_rirekisho';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id', 'judul_dokumen', 'nama_kanji', 'nama_furigana', 'tanggal_lahir', 'jenis_kelamin',
        'kewarganegaraan', 'kode_pos', 'alamat', 'alamat_furigana', 'telepon',
        'email', 'status_visa', 'sertifikat_jlpt', 'foto_url',
        'pendidikan', 'pengalaman_kerja', 'lisensi', 'shibou_douki',
        'tokugi', 'permintaan_khusus', 'created_at', 'updated_at',
    ];

    /**
     * @return list<array<string, mixed>>
     */
    public function getAllByUserId(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('updated_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findByUserId(int $userId): ?array
    {
        $row = $this->where('user_id', $userId)
            ->orderBy('updated_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->first();
        return $row !== null ? $this->decodeLists($row) : null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findByIdForUser(int $id, int $userId): ?array
    {
        $row = $this->where('id', $id)
            ->where('user_id', $userId)
            ->first();
        return $row !== null ? $this->decodeLists($row) : null;
    }

    public function deleteForUser(int $id, int $userId): bool
    {
        return (bool) $this->where('id', $id)
            ->where('user_id', $userId)
            ->delete();
    }

    private function decodeLists(array $row): array
    {
        $row['pendidikan_list'] = json_decode((string) ($row['pendidikan'] ?? '[]'), true) ?: [];
        $row['pekerjaan_list']  = json_decode((string) ($row['pengalaman_kerja'] ?? '[]'), true) ?: [];
        $row['lisensi_list']    = json_decode((string) ($row['lisensi'] ?? '[]'), true) ?: [];
        return $row;
    }
}
