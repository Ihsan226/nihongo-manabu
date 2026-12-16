<?php

namespace App\Controllers;

use App\Libraries\JapaneseConjugator;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class AnalyzerController extends BaseController
{
    public function index(): string
    {
        $examples = [
            ['label' => 'N5 · Perkenalan', 'text' => '私はイフサンです。毎日学校で日本語を勉強します。'],
            ['label' => 'N5 · Aktivitas', 'text' => '朝六時に起きて、電車で会社へ行きます。'],
            ['label' => 'N4 · Mensetsu', 'text' => '日本の高い技術と安全管理を現場で学びたいです。'],
            ['label' => 'N3 · Bisnis', 'text' => '会議の予定を確認してから、上司に報告いたします。'],
        ];

        return view('analyzer/index', ['examples' => $examples]);
    }

    public function parse(): ResponseInterface
    {
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        $text = trim((string) ($payload['text'] ?? ''));

        if ($text === '') {
            return $this->response->setJSON(['ok' => true, 'tokens' => [], 'full_romaji' => '']);
        }

        $dict = $this->buildDictionary();
        $tokens = $this->tokenize($text, $dict);
        $fullRomaji = trim(implode(' ', array_filter(array_column($tokens, 'romaji'))));

        return $this->response->setJSON([
            'ok'          => true,
            'tokens'      => $tokens,
            'full_romaji' => $fullRomaji,
        ]);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function buildDictionary(): array
    {
        $db = Database::connect();
        $dict = [];

        // 1. Kosakata + bentuk konjugasi dasar
        $vocabs = $db->table('kosakata')->get()->getResultArray();
        foreach ($vocabs as $v) {
            $kanji = trim((string) ($v['kanji'] ?: $v['kata']));
            $hira  = trim((string) ($v['hiragana'] ?: $kanji));
            $rm    = trim((string) $v['romaji']);
            $jenis = (string) ($v['jenis_kata'] ?? 'Kata Benda');
            $gol   = (string) ($v['golongan_kata'] ?? 'other');

            $pos = 'benda';
            if (str_contains($jenis, 'Kerja')) {
                $pos = 'kerja';
            } elseif (str_contains($jenis, 'Sifat')) {
                $pos = 'sifat';
            } elseif (str_contains($jenis, 'Ungkapan')) {
                $pos = 'ungkapan';
            }

            $entry = [
                'hiragana'   => $hira,
                'romaji'     => $rm,
                'pos'        => $pos,
                'jenis_label'=> $jenis,
                'meaning'    => (string) $v['arti'],
                'base_word'  => $kanji,
                'golongan'   => $gol,
            ];

            if ($kanji !== '') {
                $dict[$kanji] = $entry;
            }
            if ($hira !== '' && !isset($dict[$hira])) {
                $dict[$hira] = $entry;
            }

            // Tambahkan bentuk konjugasi umum untuk kata kerja/sifat agar kalimat sopan ikut terdeteksi
            if ($gol !== 'other') {
                $conj = JapaneseConjugator::conjugate($kanji, $hira, $rm, $gol);
                $conjHira = JapaneseConjugator::conjugate($hira, $hira, $rm, $gol);
                foreach ($conj as $key => $form) {
                    if ($key === 'kamus') {
                        continue;
                    }
                    $fJp = $form['jp'];
                    $fHira = $conjHira[$key]['jp'] ?? $fJp;
                    if (!isset($dict[$fJp])) {
                        $dict[$fJp] = [
                            'hiragana'    => $fHira,
                            'romaji'      => $form['romaji'],
                            'pos'         => $pos,
                            'jenis_label' => $jenis . ' (' . $form['label'] . ')',
                            'meaning'     => (string) $v['arti'],
                            'base_word'   => $kanji,
                            'golongan'    => $gol,
                        ];
                    }
                }
            }
        }

        // 2. Kanji tunggal
        $kanjis = $db->table('kanji')->get()->getResultArray();
        foreach ($kanjis as $k) {
            $ch = trim((string) $k['karakter']);
            if ($ch !== '' && !isset($dict[$ch])) {
                $kun = trim((string) ($k['kunyomi'] ?: $k['bacaan_kun'] ?: ''));
                $on  = trim((string) ($k['onyomi'] ?: $k['bacaan_on'] ?: ''));
                $dict[$ch] = [
                    'hiragana'    => $ch,
                    'romaji'      => $kun ?: $on,
                    'pos'         => 'benda',
                    'jenis_label' => 'Kanji',
                    'meaning'     => (string) $k['arti'],
                    'base_word'   => $ch,
                    'golongan'    => 'other',
                ];
            }
        }

        // 3. Partikel
        $particles = $db->table('partikel')->get()->getResultArray();
        foreach ($particles as $p) {
            $ch = trim((string) $p['partikel']);
            if ($ch !== '') {
                $dict[$ch] = [
                    'hiragana'        => $ch,
                    'romaji'          => (string) $p['romaji'],
                    'pos'             => 'partikel',
                    'jenis_label'     => 'Partikel',
                    'meaning'         => (string) $p['fungsi'],
                    'base_word'       => $ch,
                    'particle_romaji' => (string) $p['romaji'],
                    'golongan'        => 'other',
                ];
            }
        }

        // 4. Kata umum & kopula tambahan
        $extras = [
            'です'     => ['です', 'desu', 'kerja', 'Kopula Sopan', 'adalah / (penutup sopan)'],
            'でした'   => ['でした', 'deshita', 'kerja', 'Kopula Lampau', 'adalah (lampau)'],
            'ます'     => ['ます', 'masu', 'kerja', 'Akhiran Sopan', 'bentuk sopan kata kerja'],
            'ました'   => ['ました', 'mashita', 'kerja', 'Akhiran Lampau', 'bentuk lampau sopan'],
            'ません'   => ['ません', 'masen', 'kerja', 'Akhiran Negatif', 'tidak (sopan)'],
            'たいです' => ['たいです', 'tai desu', 'kerja', 'Keinginan', 'ingin ...'],
            'イフサン' => ['イフサン', 'Ifusan', 'benda', 'Nama', 'Ihsan'],
            '日本語'   => ['にほんご', 'Nihongo', 'benda', 'Kata Benda', 'bahasa Jepang'],
            '安全管理' => ['あんぜんかんり', 'anzen kanri', 'benda', 'Kata Benda', 'manajemen keselamatan'],
            '現場'     => ['げんば', 'genba', 'benda', 'Kata Benda', 'lapangan / lokasi kerja'],
            '技術'     => ['ぎじゅつ', 'gijutsu', 'benda', 'Kata Benda', 'teknologi / keterampilan'],
            '学びたい' => ['まなびたい', 'manabitai', 'kerja', 'Kata Kerja (~tai)', 'ingin belajar'],
            '高い'     => ['たかい', 'takai', 'sifat', 'Kata Sifat-i', 'tinggi / mahal'],
            '六時'     => ['ろくじ', 'rokuji', 'benda', 'Waktu', 'pukul enam'],
            '毎日'     => ['まいにち', 'mainichi', 'benda', 'Waktu', 'setiap hari'],
            'てから'   => ['てから', 'te kara', 'partikel', 'Penghubung', 'setelah melakukan'],
            'いたし'   => ['いたし', 'itashi', 'kerja', 'Keigo (Merendah)', 'melakukan (sangat sopan)'],
        ];
        foreach ($extras as $k => $e) {
            if (!isset($dict[$k])) {
                $dict[$k] = [
                    'hiragana'    => $e[0],
                    'romaji'      => $e[1],
                    'pos'         => $e[2],
                    'jenis_label' => $e[3],
                    'meaning'     => $e[4],
                    'base_word'   => $k,
                    'golongan'    => 'other',
                ];
            }
        }

        return $dict;
    }

    /**
     * Longest-match greedy tokenizer.
     *
     * @param array<string, array<string, mixed>> $dict
     * @return list<array<string, mixed>>
     */
    private function tokenize(string $text, array $dict): array
    {
        $len = mb_strlen($text);
        $i = 0;
        $tokens = [];
        $maxLen = 8;

        while ($i < $len) {
            $ch = mb_substr($text, $i, 1);

            // Lewati spasi / tanda baca
            if (preg_match('/^[\s。、！？.,!?・「」『』（）()]+$/u', $ch)) {
                $tokens[] = [
                    'surface'     => $ch,
                    'hiragana'    => $ch,
                    'romaji'      => '',
                    'pos'         => 'tanda',
                    'jenis_label' => 'Tanda Baca',
                    'meaning'     => '',
                    'base_word'   => $ch,
                    'golongan'    => 'other',
                ];
                $i++;
                continue;
            }

            $matched = null;
            $matchLen = 0;
            for ($l = min($maxLen, $len - $i); $l >= 1; $l--) {
                $sub = mb_substr($text, $i, $l);
                if (isset($dict[$sub])) {
                    $matched = $dict[$sub];
                    $matchLen = $l;
                    break;
                }
            }

            if ($matched !== null) {
                $surface = mb_substr($text, $i, $matchLen);
                $tokens[] = array_merge(['surface' => $surface], $matched);
                $i += $matchLen;
            } else {
                $tokens[] = [
                    'surface'     => $ch,
                    'hiragana'    => $ch,
                    'romaji'      => $this->kanaToRomaji($ch),
                    'pos'         => 'benda',
                    'jenis_label' => 'Karakter',
                    'meaning'     => '—',
                    'base_word'   => $ch,
                    'golongan'    => 'other',
                ];
                $i++;
            }
        }

        return $tokens;
    }

    private function kanaToRomaji(string $kana): string
    {
        static $map = [
            'あ'=>'a','い'=>'i','う'=>'u','え'=>'e','お'=>'o',
            'か'=>'ka','き'=>'ki','く'=>'ku','け'=>'ke','こ'=>'ko',
            'さ'=>'sa','し'=>'shi','す'=>'su','せ'=>'se','そ'=>'so',
            'た'=>'ta','ち'=>'chi','つ'=>'tsu','て'=>'te','と'=>'to',
            'な'=>'na','に'=>'ni','ぬ'=>'nu','ね'=>'ne','の'=>'no',
            'は'=>'ha','ひ'=>'hi','ふ'=>'fu','へ'=>'he','ほ'=>'ho',
            'ま'=>'ma','み'=>'mi','む'=>'mu','め'=>'me','も'=>'mo',
            'や'=>'ya','ゆ'=>'yu','よ'=>'yo',
            'ら'=>'ra','り'=>'ri','る'=>'ru','れ'=>'re','ろ'=>'ro',
            'わ'=>'wa','を'=>'o','ん'=>'n',
            'が'=>'ga','ぎ'=>'gi','ぐ'=>'gu','げ'=>'ge','ご'=>'go',
            'ざ'=>'za','じ'=>'ji','ず'=>'zu','ぜ'=>'ze','ぞ'=>'zo',
            'だ'=>'da','ぢ'=>'ji','づ'=>'zu','で'=>'de','ど'=>'do',
            'ば'=>'ba','び'=>'bi','ぶ'=>'bu','べ'=>'be','ぼ'=>'bo',
            'ぱ'=>'pa','ぴ'=>'pi','ぷ'=>'pu','ぺ'=>'pe','ぽ'=>'po',
        ];
        return $map[$kana] ?? $kana;
    }
}
