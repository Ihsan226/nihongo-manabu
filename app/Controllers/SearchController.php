<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class SearchController extends BaseController
{
    private const MAX_PER_GROUP = 5;

    public function index(): ResponseInterface
    {
        $rawQuery = trim((string) ($this->request->getGet('q') ?? ''));
        $q = mb_substr(preg_replace('/\s+/u', ' ', $rawQuery) ?? '', 0, 80, 'UTF-8');

        $popular = [
            [
                'title'    => 'Sensei AI',
                'subtitle' => 'Tanya tata bahasa, kosakata, atau kirim foto soal',
                'badge'    => 'AI Tutor',
                'url'      => site_url('tutor'),
            ],
            [
                'title'    => 'Kalkulator Gaji Bersih Jepang',
                'subtitle' => 'Hitung UMR 47 prefektur, lembur, pajak & konversi Rupiah',
                'badge'    => 'Persiapan',
                'url'      => site_url('persiapan-jepang#kalkulator'),
            ],
            [
                'title'    => 'Simulasi Dana Talang (LPK)',
                'subtitle' => 'Hitung pokok, DP, bunga, admin & jadwal cicilan',
                'badge'    => 'Persiapan',
                'url'      => site_url('persiapan-jepang#talang'),
            ],
            [
                'title'    => 'Simulasi Mensetsu AI (Sesuai CV)',
                'subtitle' => 'Latihan wawancara kerja Jepang Live Video Meeting',
                'badge'    => 'Karier',
                'url'      => site_url('kaiwa/ai-mensetsu'),
            ],
            [
                'title'    => 'Raport Belajar Mingguan & Bulanan',
                'subtitle' => 'Transkrip nilai per aspek & evaluasi Sensei AI',
                'badge'    => 'Evaluasi',
                'url'      => site_url('raport'),
            ],
        ];

        if ($q === '') {
            return $this->response->setJSON([
                'ok'      => true,
                'query'   => '',
                'groups'  => [],
                'popular' => $popular,
            ]);
        }

        $groups = [];

        // 1. Halaman & Fitur Statis
        $pageMatches = $this->searchStaticPages($q);
        if ($pageMatches !== []) {
            $groups[] = [
                'key'   => 'pages',
                'label' => 'Halaman & Fitur',
                'items' => $pageMatches,
            ];
        }

        // 2. Database Materi (aman dengan query binding & tableExists)
        try {
            $db = Database::connect();

            if ($db->tableExists('kanji')) {
                $kanjiRows = $db->table('kanji')
                    ->select('karakter, onyomi, kunyomi, bacaan_on, bacaan_kun, arti, level')
                    ->groupStart()
                        ->like('karakter', $q)
                        ->orLike('arti', $q)
                        ->orLike('onyomi', $q)
                        ->orLike('kunyomi', $q)
                        ->orLike('bacaan_on', $q)
                        ->orLike('bacaan_kun', $q)
                    ->groupEnd()
                    ->orderBy('id', 'ASC')
                    ->limit(self::MAX_PER_GROUP)
                    ->get()
                    ->getResultArray();

                if ($kanjiRows !== []) {
                    $items = [];
                    foreach ($kanjiRows as $r) {
                        $on = trim((string) ($r['onyomi'] ?: $r['bacaan_on'] ?: ''));
                        $kun = trim((string) ($r['kunyomi'] ?: $r['bacaan_kun'] ?: ''));
                        $reading = trim(implode(' · ', array_filter([$on, $kun])));
                        $items[] = [
                            'title'    => (string) ($r['karakter'] ?? ''),
                            'subtitle' => trim(($r['arti'] ?? '') . ($reading !== '' ? " ({$reading})" : '')),
                            'badge'    => (string) ($r['level'] ?: 'Kanji'),
                            'url'      => site_url('kanji?q=' . rawurlencode((string) ($r['karakter'] ?? ''))),
                        ];
                    }
                    $groups[] = ['key' => 'kanji', 'label' => 'Kanji', 'items' => $items];
                }
            }

            if ($db->tableExists('kosakata')) {
                $vocabRows = $db->table('kosakata')
                    ->select('kata, kanji, hiragana, romaji, arti, level, jlpt_level')
                    ->groupStart()
                        ->like('kanji', $q)
                        ->orLike('kata', $q)
                        ->orLike('hiragana', $q)
                        ->orLike('romaji', $q)
                        ->orLike('arti', $q)
                    ->groupEnd()
                    ->orderBy('id', 'ASC')
                    ->limit(self::MAX_PER_GROUP)
                    ->get()
                    ->getResultArray();

                if ($vocabRows !== []) {
                    $items = [];
                    foreach ($vocabRows as $r) {
                        $word = trim((string) ($r['kanji'] ?: $r['kata'] ?: $r['hiragana'] ?: ''));
                        $kana = trim((string) ($r['hiragana'] ?? ''));
                        $romaji = trim((string) ($r['romaji'] ?? ''));
                        $label = ($kana !== '' && $kana !== $word) ? "{$word} ({$kana})" : $word;
                        $sub = trim((string) ($r['arti'] ?? '')) . ($romaji !== '' ? " · {$romaji}" : '');
                        $lvl = trim((string) ($r['jlpt_level'] ?: $r['level'] ?: 'Kosakata'));
                        $items[] = [
                            'title'    => $label,
                            'subtitle' => $sub,
                            'badge'    => $lvl,
                            'url'      => site_url('kosakata?q=' . rawurlencode($word)),
                        ];
                    }
                    $groups[] = ['key' => 'kosakata', 'label' => 'Kosakata', 'items' => $items];
                }
            }

            if ($db->tableExists('partikel')) {
                $partRows = $db->table('partikel')
                    ->select('partikel, romaji, fungsi, penjelasan')
                    ->groupStart()
                        ->like('partikel', $q)
                        ->orLike('romaji', $q)
                        ->orLike('fungsi', $q)
                        ->orLike('penjelasan', $q)
                    ->groupEnd()
                    ->orderBy('urutan', 'ASC')
                    ->limit(self::MAX_PER_GROUP)
                    ->get()
                    ->getResultArray();

                if ($partRows !== []) {
                    $items = [];
                    foreach ($partRows as $r) {
                        $p = trim((string) ($r['partikel'] ?? ''));
                        $rom = trim((string) ($r['romaji'] ?? ''));
                        $desc = trim((string) ($r['fungsi'] ?: $r['penjelasan'] ?: ''));
                        $items[] = [
                            'title'    => $rom !== '' ? "{$p} ({$rom})" : $p,
                            'subtitle' => mb_substr($desc, 0, 90, 'UTF-8'),
                            'badge'    => 'Partikel',
                            'url'      => site_url('partikel/' . rawurlencode($rom !== '' ? $rom : $p)),
                        ];
                    }
                    $groups[] = ['key' => 'partikel', 'label' => 'Partikel', 'items' => $items];
                }
            }

            if ($db->tableExists('dokkai_readings')) {
                $dokkaiRows = $db->table('dokkai_readings')
                    ->select('title_jp, title_id, level_jlpt, category')
                    ->groupStart()
                        ->like('title_jp', $q)
                        ->orLike('title_id', $q)
                        ->orLike('paragraphs_json', $q)
                    ->groupEnd()
                    ->orderBy('id', 'ASC')
                    ->limit(self::MAX_PER_GROUP)
                    ->get()
                    ->getResultArray();

                if ($dokkaiRows !== []) {
                    $items = [];
                    foreach ($dokkaiRows as $r) {
                        $lvl = trim((string) ($r['level_jlpt'] ?? 'N5'));
                        $items[] = [
                            'title'    => (string) ($r['title_jp'] ?? $r['title_id'] ?? 'Bacaan Dokkai'),
                            'subtitle' => trim((string) ($r['title_id'] ?? '')) . ' · ' . trim((string) ($r['category'] ?? 'Dokkai')),
                            'badge'    => 'Dokkai ' . $lvl,
                            'url'      => site_url('dokkai?level=' . rawurlencode($lvl)),
                        ];
                    }
                    $groups[] = ['key' => 'dokkai', 'label' => 'Dokkai', 'items' => $items];
                }
            }

            if ($db->tableExists('kaiwa_scenarios')) {
                $kaiwaRows = $db->table('kaiwa_scenarios')
                    ->select('slug, judul, deskripsi, level, kategori')
                    ->groupStart()
                        ->like('judul', $q)
                        ->orLike('deskripsi', $q)
                        ->orLike('kategori', $q)
                    ->groupEnd()
                    ->orderBy('urutan', 'ASC')
                    ->limit(self::MAX_PER_GROUP)
                    ->get()
                    ->getResultArray();

                if ($kaiwaRows !== []) {
                    $items = [];
                    foreach ($kaiwaRows as $r) {
                        $items[] = [
                            'title'    => (string) ($r['judul'] ?? ''),
                            'subtitle' => mb_substr((string) ($r['deskripsi'] ?? ''), 0, 90, 'UTF-8'),
                            'badge'    => trim((string) ($r['level'] ?: 'Kaiwa')),
                            'url'      => site_url('kaiwa/' . rawurlencode((string) ($r['slug'] ?? ''))),
                        ];
                    }
                    $groups[] = ['key' => 'kaiwa', 'label' => 'Kaiwa & Mensetsu', 'items' => $items];
                }
            }
        } catch (\Throwable $e) {
            log_message('warning', 'Global search DB query warning: {msg}', ['msg' => $e->getMessage()]);
        }

        return $this->response->setJSON([
            'ok'      => true,
            'query'   => $q,
            'groups'  => $groups,
            'popular' => $popular,
        ]);
    }

    /**
     * @return list<array<string, string>>
     */
    private function searchStaticPages(string $query): array
    {
        $catalog = [
            ['title' => 'Hiragana', 'subtitle' => 'Tabel 46+ huruf dasar, dakuon, yoon & latihan kuis', 'badge' => 'Huruf', 'url' => site_url('hiragana'), 'keywords' => 'hiragana huruf kana a i u e o'],
            ['title' => 'Katakana', 'subtitle' => 'Huruf kata serapan asing & latihan baca', 'badge' => 'Huruf', 'url' => site_url('katakana'), 'keywords' => 'katakana huruf kana'],
            ['title' => 'Kanji', 'subtitle' => 'Daftar kanji JLPT N5–N1, onyomi, kunyomi & coretan', 'badge' => 'Huruf', 'url' => site_url('kanji'), 'keywords' => 'kanji onyomi kunyomi coretan'],
            ['title' => 'Kosakata', 'subtitle' => 'Bank kosakata Jepang N5–N1 berdasarkan tema & SRS', 'badge' => 'Materi', 'url' => site_url('kosakata'), 'keywords' => 'kosakata kata benda kerja sifat srs'],
            ['title' => 'Partikel Bahasa Jepang', 'subtitle' => 'Penjelasan lengkap partikel wa ga o ni de e & contoh', 'badge' => 'Tata Bahasa', 'url' => site_url('partikel'), 'keywords' => 'partikel bunpou tata bahasa wa ga o ni de'],
            ['title' => 'Dokkai Pendek (N5–N3)', 'subtitle' => 'Mini-reading dengan kamus tap-to-translate & audio', 'badge' => 'Bacaan', 'url' => site_url('dokkai'), 'keywords' => 'dokkai membaca bacaan cerita kamus'],
            ['title' => 'Latihan Menulis (Genkouyoushi & Sakubun)', 'subtitle' => 'Tulis kata/kalimat di kotak genkouyoushi & koreksi Sakubun AI', 'badge' => 'Latihan', 'url' => site_url('latihan-menulis'), 'keywords' => 'menulis genkouyoushi sakubun mengarang kanvas'],
            ['title' => 'Latihan Membaca & Berbicara (Yomu / Hanasu)', 'subtitle' => 'Baca cepat tanpa furigana & shadowing rekam suara ja-JP', 'badge' => 'Latihan', 'url' => site_url('latihan-membaca-berbicara'), 'keywords' => 'membaca berbicara yomu hanasu shadowing suara mic'],
            ['title' => 'Rekomendasi Buku Minna no Nihongo', 'subtitle' => 'Panduan resmi seri Shokyū I–II & Chūkyū I–II', 'badge' => 'Kurikulum', 'url' => site_url('rekomendasi-buku'), 'keywords' => 'buku minna no nihongo shokyu chukyu referensi'],
            ['title' => 'Latihan & Koreksi Kurikulum AI', 'subtitle' => 'Buat soal orisinal & koreksi jawaban per bab Minna no Nihongo', 'badge' => 'Kurikulum', 'url' => site_url('latihan-kurikulum'), 'keywords' => 'kurikulum bab minna no nihongo latihan soal koreksi'],
            ['title' => 'Simulasi Kaiwa & Mensetsu AI (Video Meeting)', 'subtitle' => 'Wawancara kerja Jepang dinamis sesuai CV & sektor kerja (Kaigo, SSW, IT)', 'badge' => 'Wawancara', 'url' => site_url('kaiwa/ai-mensetsu'), 'keywords' => 'kaiwa mensetsu wawancara kerja kaigo ssw cv video zoom'],
            ['title' => 'Kaiwa & Voice Mensetsu', 'subtitle' => 'Skenario percakapan harian & wawancara kerja', 'badge' => 'Wawancara', 'url' => site_url('kaiwa'), 'keywords' => 'kaiwa percakapan mensetsu keigo'],
            ['title' => 'Persiapan & Checklist Dokumen Keberangkatan', 'subtitle' => 'Checklist paspor, MCU, CoE, visa untuk SSW, Kerja & Studi', 'badge' => 'Persiapan', 'url' => site_url('persiapan-jepang#checklist'), 'keywords' => 'persiapan dokumen paspor visa mcu coe ssw keberangkatan'],
            ['title' => 'Kalkulator Estimasi Gaji Bersih Jepang', 'subtitle' => 'Hitung UMR 47 prefektur, lembur, pajak, asuransi & kurs JPY-IDR', 'badge' => 'Persiapan', 'url' => site_url('persiapan-jepang#kalkulator'), 'keywords' => 'gaji bersih kalkulator umr prefektur yen rupiah kurs lembur'],
            ['title' => 'Simulasi Pelunasan Dana Talang (LPK)', 'subtitle' => 'Hitung pokok, DP, bunga flat/efektif, biaya admin & cicilan bulanan', 'badge' => 'Persiapan', 'url' => site_url('persiapan-jepang#talang'), 'keywords' => 'dana talang lpk cicilan pinjaman utang bunga admin'],
            ['title' => 'Raport Belajar Mingguan & Bulanan', 'subtitle' => 'Transkrip nilai 6 aspek, kehadiran & evaluasi Sensei AI', 'badge' => 'Evaluasi', 'url' => site_url('raport'), 'keywords' => 'raport nilai evaluasi mingguan bulanan transkrip'],
            ['title' => 'Mistake Vault (Bank Kesalahan)', 'subtitle' => 'Ulangi soal & materi yang paling sering salah', 'badge' => 'Evaluasi', 'url' => site_url('mistake-vault'), 'keywords' => 'mistake vault kesalahan salah review'],
            ['title' => 'Sensei AI Tutor', 'subtitle' => 'Chat tanya jawab bahasa Jepang & analisis foto soal', 'badge' => 'AI Tutor', 'url' => site_url('tutor'), 'keywords' => 'sensei ai tutor chat tanya gambar foto'],
            ['title' => 'Simulasi & Ujian JLPT (N5–N1)', 'subtitle' => 'Latihan soal Moji-Goi, Bunpou, Dokkai & Choukai', 'badge' => 'Ujian', 'url' => site_url('jlpt'), 'keywords' => 'jlpt n5 n4 n3 n2 n1 ujian tryout'],
            ['title' => 'SSW / JFT-Basic', 'subtitle' => 'Materi & latihan ujian Tokutei Ginou / JFT-Basic', 'badge' => 'Ujian', 'url' => site_url('ssw'), 'keywords' => 'ssw jft basic tokutei ginou kaigo'],
            ['title' => 'Rirekisho & Jikoshoukai', 'subtitle' => 'Buat CV standar Jepang (履歴書) & perkenalan diri', 'badge' => 'Karier', 'url' => site_url('rirekisho'), 'keywords' => 'rirekisho cv lamaran jikoshoukai'],
            ['title' => 'Loker Jepang', 'subtitle' => 'Daftar lowongan kerja SSW & Engineer Jepang', 'badge' => 'Karier', 'url' => site_url('loker'), 'keywords' => 'loker lowongan kerja jepang'],
        ];

        $matches = [];
        foreach ($catalog as $entry) {
            $haystack = $entry['title'] . ' ' . $entry['subtitle'] . ' ' . $entry['keywords'];
            if (mb_stripos($haystack, $query, 0, 'UTF-8') !== false) {
                $matches[] = [
                    'title'    => $entry['title'],
                    'subtitle' => $entry['subtitle'],
                    'badge'    => $entry['badge'],
                    'url'      => $entry['url'],
                ];
                if (count($matches) >= self::MAX_PER_GROUP) {
                    break;
                }
            }
        }

        return $matches;
    }
}
