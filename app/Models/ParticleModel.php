<?php

namespace App\Models;

use CodeIgniter\Model;

class ParticleModel extends Model
{
    protected $table = 'partikel';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'partikel', 'romaji', 'kategori', 'cara_baca', 'fungsi',
        'contoh_kalimat', 'arti_kalimat', 'penjelasan', 'penjelasan_mendalam',
        'urutan', 'pattern', 'fungsi_pola', 'perbandingan', 'kesalahan_umum',
        'examples', 'notes',
    ];

    public function findByRomaji(string $romaji): ?array
    {
        return $this->where('romaji', strtolower(trim($romaji)))->first();
    }

    public function findDetailByRomaji(string $romaji): ?array
    {
        $item = $this->findByRomaji($romaji);
        if ($item === null) {
            return null;
        }

        $item['fungsi_pola_list'] = $this->decodeJsonArray($item['fungsi_pola'] ?? null);
        $item['perbandingan_list'] = $this->decodeJsonArray($item['perbandingan'] ?? null);
        $item['kesalahan_list'] = $this->decodeJsonArray($item['kesalahan_umum'] ?? null);

        $contoh = $this->db->table('partikel_contoh')
            ->where('partikel_id', $item['id'])
            ->orderBy('urutan', 'ASC')
            ->get()
            ->getResultArray();

        if ($contoh === [] && !empty($item['examples'])) {
            $contoh = $this->decodeJsonArray($item['examples']);
        }
        $item['contoh_list'] = $contoh;

        $latihan = $this->db->table('partikel_latihan')
            ->where('partikel_id', $item['id'])
            ->orderBy('urutan', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($latihan as &$q) {
            $q['pilihan_list'] = $this->decodeJsonArray($q['pilihan'] ?? null);
        }
        unset($q);
        $item['latihan_list'] = $latihan;

        return $item;
    }

    /**
     * @return array<int, mixed>
     */
    private function decodeJsonArray(?string $raw): array
    {
        if (empty($raw)) {
            return [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }
}
