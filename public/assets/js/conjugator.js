window.JapaneseConjugator = (function () {
    function conjugate(word, hiragana, romaji, group) {
        const jp = (word || '').trim();
        const hira = (hiragana || '').trim() || jp;
        const rm = (romaji || '').trim();

        if (group === 'ichidan') {
            const sj = jp.slice(0, -1);
            const sr = rm.slice(0, -2);
            return [
                { key: 'kamus', label: 'Bentuk Kamus', jp, romaji: rm },
                { key: 'masu', label: 'Sopan (~masu)', jp: sj + 'ます', romaji: sr + 'masu' },
                { key: 'te', label: 'Sambung (~te)', jp: sj + 'て', romaji: sr + 'te' },
                { key: 'nai', label: 'Negatif (~nai)', jp: sj + 'ない', romaji: sr + 'nai' },
                { key: 'ta', label: 'Lampau (~ta)', jp: sj + 'た', romaji: sr + 'ta' },
                { key: 'nakatta', label: 'Lampau Negatif', jp: sj + 'なかった', romaji: sr + 'nakatta' },
                { key: 'potential', label: 'Potensial (Bisa)', jp: sj + 'られる', romaji: sr + 'rareru' },
                { key: 'mashou', label: 'Ajakan (~mashou)', jp: sj + 'ましょう', romaji: sr + 'mashou' },
            ];
        }

        if (group === 'godan') {
            const last = hira.slice(-1);
            const sj = jp.slice(0, -1);
            const map = {
                'う': { i: 'い', a: 'わ', e: 'え', te: 'って', ta: 'った', rs: rm.slice(0, -1), ri: 'i', ra: 'wa', re: 'e', rte: 'tte', rta: 'tta' },
                'つ': { i: 'ち', a: 'た', e: 'て', te: 'って', ta: 'った', rs: rm.slice(0, -3), ri: 'chi', ra: 'ta', re: 'te', rte: 'tte', rta: 'tta' },
                'る': { i: 'り', a: 'ら', e: 'れ', te: 'って', ta: 'った', rs: rm.slice(0, -2), ri: 'ri', ra: 'ra', re: 're', rte: 'tte', rta: 'tta' },
                'む': { i: 'み', a: 'ま', e: 'め', te: 'んで', ta: 'んだ', rs: rm.slice(0, -2), ri: 'mi', ra: 'ma', re: 'me', rte: 'nde', rta: 'nda' },
                'ぶ': { i: 'び', a: 'ば', e: 'べ', te: 'んで', ta: 'んだ', rs: rm.slice(0, -2), ri: 'bi', ra: 'ba', re: 'be', rte: 'nde', rta: 'nda' },
                'ぬ': { i: 'に', a: 'な', e: 'ね', te: 'んで', ta: 'んだ', rs: rm.slice(0, -2), ri: 'ni', ra: 'na', re: 'ne', rte: 'nde', rta: 'nda' },
                'く': { i: 'き', a: 'か', e: 'け', te: 'いて', ta: 'いた', rs: rm.slice(0, -2), ri: 'ki', ra: 'ka', re: 'ke', rte: 'ite', rta: 'ita' },
                'ぐ': { i: 'ぎ', a: 'が', e: 'げ', te: 'いで', ta: 'いだ', rs: rm.slice(0, -2), ri: 'gi', ra: 'ga', re: 'ge', rte: 'ide', rta: 'ida' },
                'す': { i: 'し', a: 'さ', e: 'せ', te: 'して', ta: 'した', rs: rm.slice(0, -2), ri: 'shi', ra: 'sa', re: 'se', rte: 'shite', rta: 'shita' },
            };
            const m = { ...(map[last] || map['る']) };
            if (jp === '行く' || hira === 'いく') {
                m.te = 'って'; m.ta = 'った'; m.rte = 'tte'; m.rta = 'tta';
            }
            return [
                { key: 'kamus', label: 'Bentuk Kamus', jp, romaji: rm },
                { key: 'masu', label: 'Sopan (~masu)', jp: sj + m.i + 'ます', romaji: m.rs + m.ri + 'masu' },
                { key: 'te', label: 'Sambung (~te)', jp: sj + m.te, romaji: m.rs + m.rte },
                { key: 'nai', label: 'Negatif (~nai)', jp: sj + m.a + 'ない', romaji: m.rs + m.ra + 'nai' },
                { key: 'ta', label: 'Lampau (~ta)', jp: sj + m.ta, romaji: m.rs + m.rta },
                { key: 'nakatta', label: 'Lampau Negatif', jp: sj + m.a + 'なかった', romaji: m.rs + m.ra + 'nakatta' },
                { key: 'potential', label: 'Potensial (Bisa)', jp: sj + m.e + 'る', romaji: m.rs + m.re + 'ru' },
                { key: 'mashou', label: 'Ajakan (~mashou)', jp: sj + m.i + 'ましょう', romaji: m.rs + m.ri + 'mashou' },
            ];
        }

        if (group === 'irregular') {
            if (jp === '来る' || hira === 'くる') {
                return [
                    { key: 'kamus', label: 'Bentuk Kamus', jp: '来る', romaji: 'kuru' },
                    { key: 'masu', label: 'Sopan (~masu)', jp: '来ます', romaji: 'kimasu' },
                    { key: 'te', label: 'Sambung (~te)', jp: '来て', romaji: 'kite' },
                    { key: 'nai', label: 'Negatif (~nai)', jp: '来ない', romaji: 'konai' },
                    { key: 'ta', label: 'Lampau (~ta)', jp: '来た', romaji: 'kita' },
                    { key: 'nakatta', label: 'Lampau Negatif', jp: '来なかった', romaji: 'konakatta' },
                    { key: 'potential', label: 'Potensial (Bisa)', jp: '来られる', romaji: 'korareru' },
                    { key: 'mashou', label: 'Ajakan (~mashou)', jp: '来ましょう', romaji: 'kimashou' },
                ];
            }
            const pj = jp.endsWith('する') ? jp.slice(0, -2) : '';
            const pr = rm.endsWith('suru') ? rm.slice(0, -4).trim() : '';
            const sp = pr ? ' ' : '';
            return [
                { key: 'kamus', label: 'Bentuk Kamus', jp: pj + 'する', romaji: pr + sp + 'suru' },
                { key: 'masu', label: 'Sopan (~masu)', jp: pj + 'します', romaji: pr + sp + 'shimasu' },
                { key: 'te', label: 'Sambung (~te)', jp: pj + 'して', romaji: pr + sp + 'shite' },
                { key: 'nai', label: 'Negatif (~nai)', jp: pj + 'しない', romaji: pr + sp + 'shinai' },
                { key: 'ta', label: 'Lampau (~ta)', jp: pj + 'した', romaji: pr + sp + 'shita' },
                { key: 'nakatta', label: 'Lampau Negatif', jp: pj + 'しなかった', romaji: pr + sp + 'shinakatta' },
                { key: 'potential', label: 'Potensial (Bisa)', jp: pj + 'できる', romaji: pr + sp + 'dekiru' },
                { key: 'mashou', label: 'Ajakan (~mashou)', jp: pj + 'しましょう', romaji: pr + sp + 'shimashou' },
            ];
        }

        if (group === 'i_adj') {
            if (jp.includes('良い') || rm === 'ii / yoi') {
                return [
                    { key: 'kamus', label: 'Bentuk Kamus', jp: 'いい', romaji: 'ii' },
                    { key: 'masu', label: 'Sopan (Desu)', jp: 'いいです', romaji: 'ii desu' },
                    { key: 'te', label: 'Sambung (~kute)', jp: 'よくて', romaji: 'yokute' },
                    { key: 'nai', label: 'Negatif (~kunai)', jp: 'よくない', romaji: 'yokunai' },
                    { key: 'ta', label: 'Lampau (~katta)', jp: 'よかった', romaji: 'yokatta' },
                    { key: 'nakatta', label: 'Lampau Negatif', jp: 'よくなかった', romaji: 'yokunakatta' },
                ];
            }
            const sj = jp.slice(0, -1);
            const sr = rm.slice(0, -1);
            return [
                { key: 'kamus', label: 'Bentuk Kamus', jp, romaji: rm },
                { key: 'masu', label: 'Sopan (Desu)', jp: jp + 'です', romaji: rm + ' desu' },
                { key: 'te', label: 'Sambung (~kute)', jp: sj + 'くて', romaji: sr + 'kute' },
                { key: 'nai', label: 'Negatif (~kunai)', jp: sj + 'くない', romaji: sr + 'kunai' },
                { key: 'ta', label: 'Lampau (~katta)', jp: sj + 'かった', romaji: sr + 'katta' },
                { key: 'nakatta', label: 'Lampau Negatif', jp: sj + 'くなかった', romaji: sr + 'kunakatta' },
            ];
        }

        if (group === 'na_adj') {
            return [
                { key: 'kamus', label: 'Bentuk Kamus', jp: jp + 'だ', romaji: rm + ' da' },
                { key: 'masu', label: 'Sopan (Desu)', jp: jp + 'です', romaji: rm + ' desu' },
                { key: 'te', label: 'Sambung (~de)', jp: jp + 'で', romaji: rm + ' de' },
                { key: 'nai', label: 'Negatif', jp: jp + 'じゃない', romaji: rm + ' ja nai' },
                { key: 'ta', label: 'Lampau', jp: jp + 'だった', romaji: rm + ' datta' },
                { key: 'nakatta', label: 'Lampau Negatif', jp: jp + 'じゃなかった', romaji: rm + ' ja nakatta' },
            ];
        }

        return [];
    }

    return { conjugate };
}());
