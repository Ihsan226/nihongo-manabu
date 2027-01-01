<?php

namespace App\Models;

use CodeIgniter\Model;

class VocabularyModel extends Model
{
    protected $table = 'kosakata';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'kata', 'kanji', 'hiragana', 'romaji', 'arti', 'jenis_kata', 'golongan_kata',
        'bentuk_sopan', 'tema', 'contoh_kalimat', 'romaji_contoh',
        'arti_kalimat', 'arti_contoh', 'level', 'urutan', 'jlpt_level',
    ];

    /**
     * @return array<string, int>
     */
    public function getCategoryCounts(): array
    {
        $ordered = [
            'sapaan', 'kegiatan', 'waktu', 'tempat', 'kerja', 'sifat', 'keluarga', 'makanan', 'mensetsu',
            'onomatope', 'keigo_bisnis', 'ssw_kaigo', 'ssw_restoran', 'ssw_makanan', 'ssw_pertanian', 'ssw_manufaktur',
        ];
        $counts = array_fill_keys($ordered, 0);

        $rows = $this->select('tema, COUNT(*) AS total')
            ->groupBy('tema')
            ->findAll();

        foreach ($rows as $row) {
            $tema = (string) ($row['tema'] ?? '');
            if ($tema !== '') {
                $counts[$tema] = (int) ($row['total'] ?? 0);
            }
        }

        return array_filter($counts, static fn(int $cnt): bool => $cnt > 0);
    }
}
