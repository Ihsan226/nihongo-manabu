<?php

namespace App\Models;

use CodeIgniter\Model;

class JlptModel extends Model
{
    protected $table = 'jlpt_soal';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    public const LEVELS = ['N5', 'N4', 'N3', 'N2', 'N1'];

    /**
     * Aturan resmi waktu & ambang batas kelulusan JLPT per level.
     *
     * @return array<string, mixed>
     */
    public function getExamRules(string $level): array
    {
        $rules = [
            'N5' => [
                'sections'       => ['Moji-Goi (20 mnt)', 'Bunpou & Dokkai (40 mnt)', 'Choukai (30 mnt)'],
                'total_minutes'  => 90,
                'pass_total'     => 80,
                'pass_moji_bunpou' => 38, // dari 120
                'pass_choukai'   => 19,   // dari 60
                'desc'           => 'Level pemula: kosakata & tata bahasa dasar kehidupan sehari-hari.',
            ],
            'N4' => [
                'sections'       => ['Moji-Goi (25 mnt)', 'Bunpou & Dokkai (55 mnt)', 'Choukai (35 mnt)'],
                'total_minutes'  => 115,
                'pass_total'     => 90,
                'pass_moji_bunpou' => 38,
                'pass_choukai'   => 19,
                'desc'           => 'Level dasar-lanjutan: percakapan rutin, kerja dasar, dan bacaan sederhana.',
            ],
            'N3' => [
                'sections'       => ['Moji-Goi (30 mnt)', 'Bunpou & Dokkai (70 mnt)', 'Choukai (40 mnt)'],
                'total_minutes'  => 140,
                'pass_total'     => 95,
                'pass_moji_bunpou' => 38,
                'pass_choukai'   => 19,
                'desc'           => 'Level menengah: memahami artikel berita pendek & percakapan natural.',
            ],
            'N2' => [
                'sections'       => ['Moji-Goi, Bunpou & Dokkai (105 mnt)', 'Choukai (50 mnt)'],
                'total_minutes'  => 155,
                'pass_total'     => 90,
                'pass_moji_bunpou' => 38,
                'pass_choukai'   => 19,
                'desc'           => 'Level bisnis/profesional: wacana formal dan diskusi kerja.',
            ],
            'N1' => [
                'sections'       => ['Moji-Goi, Bunpou & Dokkai (110 mnt)', 'Choukai (55 mnt)'],
                'total_minutes'  => 165,
                'pass_total'     => 100,
                'pass_moji_bunpou' => 38,
                'pass_choukai'   => 19,
                'desc'           => 'Level mahir: esai kritis, nuansa kompleks, dan kecepatan native.',
            ],
        ];

        return $rules[$level] ?? $rules['N5'];
    }

    public function getLevelStats(string $level): array
    {
        return [
            'kosakata' => $this->db->table('jlpt_kosakata')->where('level', $level)->countAllResults(),
            'kanji'    => $this->db->table('jlpt_kanji')->where('level', $level)->countAllResults(),
            'bunpou'   => $this->db->table('jlpt_bunpou')->where('level', $level)->countAllResults(),
            'dokkai'   => $this->db->table('jlpt_dokkai')->where('level', $level)->countAllResults(),
            'choukai'  => $this->db->table('jlpt_choukai')->where('level', $level)->countAllResults(),
            'soal'     => $this->db->table('jlpt_soal')->where('level', $level)->countAllResults(),
        ];
    }

    public function getKosakata(string $level): array
    {
        return $this->db->table('jlpt_kosakata')
            ->where('level', $level)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getKanji(string $level): array
    {
        return $this->db->table('jlpt_kanji')
            ->where('level', $level)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getBunpou(string $level): array
    {
        return $this->db->table('jlpt_bunpou')
            ->where('level', $level)
            ->orderBy('urutan', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getDokkaiWithQuestions(string $level): array
    {
        $passages = $this->db->table('jlpt_dokkai')
            ->where('level', $level)
            ->orderBy('urutan', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($passages as &$p) {
            $p['vocab_list'] = json_decode((string) ($p['kosakata_sulit'] ?? '[]'), true) ?: [];
            $questions = $this->db->table('jlpt_soal')
                ->where('dokkai_id', $p['id'])
                ->orderBy('urutan', 'ASC')
                ->get()
                ->getResultArray();
            foreach ($questions as &$q) {
                $q['pilihan_list'] = json_decode((string) ($q['pilihan'] ?? '[]'), true) ?: [];
            }
            unset($q);
            $p['questions'] = $questions;
        }
        unset($p);

        return $passages;
    }

    public function getChoukai(string $level): array
    {
        $items = $this->db->table('jlpt_choukai')
            ->where('level', $level)
            ->orderBy('urutan', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($items as &$item) {
            $item['pilihan_list'] = json_decode((string) ($item['pilihan'] ?? '[]'), true) ?: [];
        }
        unset($item);

        return $items;
    }

    public function getExamQuestions(string $level, ?string $section = null): array
    {
        $builder = $this->db->table('jlpt_soal')->where('level', $level);
        if ($section !== null && $section !== 'all') {
            $builder->where('section', $section);
        }
        $rows = $builder->orderBy('urutan', 'ASC')->get()->getResultArray();

        $dokkaiMap = [];
        $dokkaiRows = $this->db->table('jlpt_dokkai')->where('level', $level)->get()->getResultArray();
        foreach ($dokkaiRows as $d) {
            $dokkaiMap[$d['id']] = $d;
        }

        foreach ($rows as &$r) {
            $r['pilihan_list'] = json_decode((string) ($r['pilihan'] ?? '[]'), true) ?: [];
            $r['dokkai_teks'] = $r['dokkai_id'] && isset($dokkaiMap[$r['dokkai_id']])
                ? $dokkaiMap[$r['dokkai_id']]['teks_jepang']
                : null;
        }
        unset($r);

        return $rows;
    }

    public function saveExamResult(array $data): int
    {
        $this->db->table('jlpt_hasil_ujian')->insert($data);
        return $this->db->insertID();
    }

    public function getExamResult(int $id): ?array
    {
        $row = $this->db->table('jlpt_hasil_ujian')->where('id', $id)->get()->getRowArray();
        if ($row === null) {
            return null;
        }
        $row['detail_list'] = json_decode((string) ($row['detail_jawaban'] ?? '[]'), true) ?: [];
        $row['waktu_list'] = json_decode((string) ($row['waktu_per_seksi'] ?? '[]'), true) ?: [];
        return $row;
    }

    public function getRecentResults(int $limit = 6): array
    {
        return $this->db->table('jlpt_hasil_ujian')
            ->orderBy('id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function addMistake(array $data): void
    {
        $exists = $this->db->table('jlpt_jawaban_salah')
            ->where('level', $data['level'])
            ->where('pertanyaan', $data['pertanyaan'])
            ->where('sudah_dikuasai', 0)
            ->countAllResults();

        if ($exists > 0) {
            return;
        }

        $this->db->table('jlpt_jawaban_salah')->insert($data);
    }

    public function getMistakes(?string $level = null, bool $includeMastered = false): array
    {
        $builder = $this->db->table('jlpt_jawaban_salah');
        if ($level !== null && in_array($level, self::LEVELS, true)) {
            $builder->where('level', $level);
        }
        if (!$includeMastered) {
            $builder->where('sudah_dikuasai', 0);
        }
        $rows = $builder->orderBy('id', 'DESC')->get()->getResultArray();

        foreach ($rows as &$r) {
            $r['pilihan_list'] = json_decode((string) ($r['pilihan'] ?? '[]'), true) ?: [];
        }
        unset($r);

        return $rows;
    }

    public function resolveMistake(int $id): void
    {
        $this->db->table('jlpt_jawaban_salah')
            ->where('id', $id)
            ->update(['sudah_dikuasai' => 1]);
    }

    public function getMistakeCount(): int
    {
        return $this->db->table('jlpt_jawaban_salah')->where('sudah_dikuasai', 0)->countAllResults();
    }
}
