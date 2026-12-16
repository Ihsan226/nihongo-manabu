<?php

namespace App\Libraries;

class JapaneseConjugator
{
    /**
     * Menghitung 8 bentuk konjugasi untuk kata kerja (godan/ichidan/irregular)
     * dan kata sifat (i_adj/na_adj).
     *
     * @return array<string, array{label:string, jp:string, romaji:string}>
     */
    public static function conjugate(string $word, string $hiragana, string $romaji, string $group): array
    {
        $baseJp = trim($word);
        $baseHira = trim($hiragana) !== '' ? trim($hiragana) : $baseJp;
        $baseRm = trim($romaji);

        return match ($group) {
            'ichidan'   => self::conjugateIchidan($baseJp, $baseHira, $baseRm),
            'godan'     => self::conjugateGodan($baseJp, $baseHira, $baseRm),
            'irregular' => self::conjugateIrregular($baseJp, $baseHira, $baseRm),
            'i_adj'     => self::conjugateIAdj($baseJp, $baseRm),
            'na_adj'    => self::conjugateNaAdj($baseJp, $baseRm),
            default     => [],
        };
    }

    private static function conjugateIchidan(string $jp, string $hira, string $rm): array
    {
        $stemJp = mb_substr($jp, 0, -1);
        $stemRm = substr($rm, 0, -2); // hapus 'ru'

        return [
            'kamus'     => ['label' => 'Bentuk Kamus',       'jp' => $jp,                   'romaji' => $rm],
            'masu'      => ['label' => 'Sopan (~masu)',      'jp' => $stemJp . 'ます',      'romaji' => $stemRm . 'masu'],
            'te'        => ['label' => 'Sambung (~te)',      'jp' => $stemJp . 'て',        'romaji' => $stemRm . 'te'],
            'nai'       => ['label' => 'Negatif (~nai)',     'jp' => $stemJp . 'ない',      'romaji' => $stemRm . 'nai'],
            'ta'        => ['label' => 'Lampau (~ta)',       'jp' => $stemJp . 'た',        'romaji' => $stemRm . 'ta'],
            'nakatta'   => ['label' => 'Lampau Negatif',     'jp' => $stemJp . 'なかった',  'romaji' => $stemRm . 'nakatta'],
            'potential' => ['label' => 'Potensial (Bisa)',   'jp' => $stemJp . 'られる',    'romaji' => $stemRm . 'rareru'],
            'mashou'    => ['label' => 'Ajakan (~mashou)',   'jp' => $stemJp . 'ましょう',  'romaji' => $stemRm . 'mashou'],
        ];
    }

    private static function conjugateGodan(string $jp, string $hira, string $rm): array
    {
        $last = mb_substr($hira, -1);
        $stemJp = mb_substr($jp, 0, -1);

        $map = [
            'う' => ['i' => 'い', 'a' => 'わ', 'e' => 'え', 'te' => 'って', 'ta' => 'った', 'r_stem' => substr($rm, 0, -1), 'r_i' => 'i', 'r_a' => 'wa', 'r_e' => 'e', 'r_te' => 'tte', 'r_ta' => 'tta'],
            'つ' => ['i' => 'ち', 'a' => 'た', 'e' => 'て', 'te' => 'って', 'ta' => 'った', 'r_stem' => substr($rm, 0, -3), 'r_i' => 'chi', 'r_a' => 'ta', 'r_e' => 'te', 'r_te' => 'tte', 'r_ta' => 'tta'],
            'る' => ['i' => 'り', 'a' => 'ら', 'e' => 'れ', 'te' => 'って', 'ta' => 'った', 'r_stem' => substr($rm, 0, -2), 'r_i' => 'ri', 'r_a' => 'ra', 'r_e' => 're', 'r_te' => 'tte', 'r_ta' => 'tta'],
            'む' => ['i' => 'み', 'a' => 'ま', 'e' => 'め', 'te' => 'んで', 'ta' => 'んだ', 'r_stem' => substr($rm, 0, -2), 'r_i' => 'mi', 'r_a' => 'ma', 'r_e' => 'me', 'r_te' => 'nde', 'r_ta' => 'nda'],
            'ぶ' => ['i' => 'び', 'a' => 'ば', 'e' => 'べ', 'te' => 'んで', 'ta' => 'んだ', 'r_stem' => substr($rm, 0, -2), 'r_i' => 'bi', 'r_a' => 'ba', 'r_e' => 'be', 'r_te' => 'nde', 'r_ta' => 'nda'],
            'ぬ' => ['i' => 'に', 'a' => 'な', 'e' => 'ね', 'te' => 'んで', 'ta' => 'んだ', 'r_stem' => substr($rm, 0, -2), 'r_i' => 'ni', 'r_a' => 'na', 'r_e' => 'ne', 'r_te' => 'nde', 'r_ta' => 'nda'],
            'く' => ['i' => 'き', 'a' => 'か', 'e' => 'け', 'te' => 'いて', 'ta' => 'いた', 'r_stem' => substr($rm, 0, -2), 'r_i' => 'ki', 'r_a' => 'ka', 'r_e' => 'ke', 'r_te' => 'ite', 'r_ta' => 'ita'],
            'ぐ' => ['i' => 'ぎ', 'a' => 'が', 'e' => 'げ', 'te' => 'いで', 'ta' => 'いだ', 'r_stem' => substr($rm, 0, -2), 'r_i' => 'gi', 'r_a' => 'ga', 'r_e' => 'ge', 'r_te' => 'ide', 'r_ta' => 'ida'],
            'す' => ['i' => 'し', 'a' => 'さ', 'e' => 'せ', 'te' => 'して', 'ta' => 'した', 'r_stem' => substr($rm, 0, -2), 'r_i' => 'shi', 'r_a' => 'sa', 'r_e' => 'se', 'r_te' => 'shite', 'r_ta' => 'shita'],
        ];

        $m = $map[$last] ?? $map['る'];

        // Pengecualian khusus 行く (iku -> itte / itta)
        if ($jp === '行く' || $hira === 'いく') {
            $m['te'] = 'って';
            $m['ta'] = 'った';
            $m['r_te'] = 'tte';
            $m['r_ta'] = 'tta';
        }

        return [
            'kamus'     => ['label' => 'Bentuk Kamus',       'jp' => $jp,                          'romaji' => $rm],
            'masu'      => ['label' => 'Sopan (~masu)',      'jp' => $stemJp . $m['i'] . 'ます',   'romaji' => $m['r_stem'] . $m['r_i'] . 'masu'],
            'te'        => ['label' => 'Sambung (~te)',      'jp' => $stemJp . $m['te'],           'romaji' => $m['r_stem'] . $m['r_te']],
            'nai'       => ['label' => 'Negatif (~nai)',     'jp' => $stemJp . $m['a'] . 'ない',   'romaji' => $m['r_stem'] . $m['r_a'] . 'nai'],
            'ta'        => ['label' => 'Lampau (~ta)',       'jp' => $stemJp . $m['ta'],           'romaji' => $m['r_stem'] . $m['r_ta']],
            'nakatta'   => ['label' => 'Lampau Negatif',     'jp' => $stemJp . $m['a'] . 'なかった', 'romaji' => $m['r_stem'] . $m['r_a'] . 'nakatta'],
            'potential' => ['label' => 'Potensial (Bisa)',   'jp' => $stemJp . $m['e'] . 'る',     'romaji' => $m['r_stem'] . $m['r_e'] . 'ru'],
            'mashou'    => ['label' => 'Ajakan (~mashou)',   'jp' => $stemJp . $m['i'] . 'ましょう', 'romaji' => $m['r_stem'] . $m['r_i'] . 'mashou'],
        ];
    }

    private static function conjugateIrregular(string $jp, string $hira, string $rm): array
    {
        if ($jp === '来る' || $hira === 'くる') {
            return [
                'kamus'     => ['label' => 'Bentuk Kamus',     'jp' => '来る',       'romaji' => 'kuru'],
                'masu'      => ['label' => 'Sopan (~masu)',    'jp' => '来ます',     'romaji' => 'kimasu'],
                'te'        => ['label' => 'Sambung (~te)',    'jp' => '来て',       'romaji' => 'kite'],
                'nai'       => ['label' => 'Negatif (~nai)',   'jp' => '来ない',     'romaji' => 'konai'],
                'ta'        => ['label' => 'Lampau (~ta)',     'jp' => '来た',       'romaji' => 'kita'],
                'nakatta'   => ['label' => 'Lampau Negatif',   'jp' => '来なかった', 'romaji' => 'konakatta'],
                'potential' => ['label' => 'Potensial (Bisa)', 'jp' => '来られる',   'romaji' => 'korareru'],
                'mashou'    => ['label' => 'Ajakan (~mashou)', 'jp' => '来ましょう', 'romaji' => 'kimashou'],
            ];
        }

        // Kata kerja berakhiran する (misal: 勉強する -> 勉強します)
        $prefixJp = str_ends_with($jp, 'する') ? mb_substr($jp, 0, -2) : '';
        $prefixRm = str_ends_with($rm, 'suru') ? trim(substr($rm, 0, -4)) : '';
        $sep = $prefixRm !== '' ? ' ' : '';

        return [
            'kamus'     => ['label' => 'Bentuk Kamus',     'jp' => $prefixJp . 'する',       'romaji' => $prefixRm . $sep . 'suru'],
            'masu'      => ['label' => 'Sopan (~masu)',    'jp' => $prefixJp . 'します',     'romaji' => $prefixRm . $sep . 'shimasu'],
            'te'        => ['label' => 'Sambung (~te)',    'jp' => $prefixJp . 'して',       'romaji' => $prefixRm . $sep . 'shite'],
            'nai'       => ['label' => 'Negatif (~nai)',   'jp' => $prefixJp . 'しない',     'romaji' => $prefixRm . $sep . 'shinai'],
            'ta'        => ['label' => 'Lampau (~ta)',     'jp' => $prefixJp . 'した',       'romaji' => $prefixRm . $sep . 'shita'],
            'nakatta'   => ['label' => 'Lampau Negatif',   'jp' => $prefixJp . 'しなかった', 'romaji' => $prefixRm . $sep . 'shinakatta'],
            'potential' => ['label' => 'Potensial (Bisa)', 'jp' => $prefixJp . 'できる',     'romaji' => $prefixRm . $sep . 'dekiru'],
            'mashou'    => ['label' => 'Ajakan (~mashou)', 'jp' => $prefixJp . 'しましょう', 'romaji' => $prefixRm . $sep . 'shimashou'],
        ];
    }

    private static function conjugateIAdj(string $jp, string $rm): array
    {
        if (str_contains($jp, '良い') || $rm === 'ii / yoi') {
            return [
                'kamus'   => ['label' => 'Bentuk Kamus',     'jp' => 'いい / よい', 'romaji' => 'ii / yoi'],
                'masu'    => ['label' => 'Sopan (Desu)',     'jp' => 'いいです',    'romaji' => 'ii desu'],
                'te'      => ['label' => 'Sambung (~kute)',  'jp' => 'よくて',      'romaji' => 'yokute'],
                'nai'     => ['label' => 'Negatif (~kunai)', 'jp' => 'よくない',    'romaji' => 'yokunai'],
                'ta'      => ['label' => 'Lampau (~katta)',  'jp' => 'よかった',    'romaji' => 'yokatta'],
                'nakatta' => ['label' => 'Lampau Negatif',   'jp' => 'よくなかった','romaji' => 'yokunakatta'],
            ];
        }

        $stemJp = mb_substr($jp, 0, -1);
        $stemRm = substr($rm, 0, -1);

        return [
            'kamus'   => ['label' => 'Bentuk Kamus',     'jp' => $jp,                 'romaji' => $rm],
            'masu'    => ['label' => 'Sopan (Desu)',     'jp' => $jp . 'です',        'romaji' => $rm . ' desu'],
            'te'      => ['label' => 'Sambung (~kute)',  'jp' => $stemJp . 'くて',    'romaji' => $stemRm . 'kute'],
            'nai'     => ['label' => 'Negatif (~kunai)', 'jp' => $stemJp . 'くない',  'romaji' => $stemRm . 'kunai'],
            'ta'      => ['label' => 'Lampau (~katta)',  'jp' => $stemJp . 'かった',  'romaji' => $stemRm . 'katta'],
            'nakatta' => ['label' => 'Lampau Negatif',   'jp' => $stemJp . 'くなかった','romaji' => $stemRm . 'kunakatta'],
        ];
    }

    private static function conjugateNaAdj(string $jp, string $rm): array
    {
        return [
            'kamus'   => ['label' => 'Bentuk Kamus',   'jp' => $jp . 'だ',           'romaji' => $rm . ' da'],
            'masu'    => ['label' => 'Sopan (Desu)',   'jp' => $jp . 'です',         'romaji' => $rm . ' desu'],
            'te'      => ['label' => 'Sambung (~de)',  'jp' => $jp . 'で',           'romaji' => $rm . ' de'],
            'nai'     => ['label' => 'Negatif',        'jp' => $jp . 'じゃない',     'romaji' => $rm . ' ja nai'],
            'ta'      => ['label' => 'Lampau',         'jp' => $jp . 'だった',       'romaji' => $rm . ' datta'],
            'nakatta' => ['label' => 'Lampau Negatif', 'jp' => $jp . 'じゃなかった', 'romaji' => $rm . ' ja nakatta'],
        ];
    }
}
