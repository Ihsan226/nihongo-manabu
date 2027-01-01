<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ParticleExpansionSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->query('SET NAMES utf8mb4');

        $rows = [
            [
                'partikel'            => 'には',
                'romaji'              => 'niwa',
                'jlpt_level'          => 'N4',
                'kategori'            => 'Partikel Gabungan JLPT N4',
                'cara_baca'           => "Dibaca 'ni wa' (に + は).",
                'fungsi'              => 'Menandai tempat/tujuan atau syarat tujuan yang ditekankan',
                'penjelasan'          => 'Gabungan に dan は untuk menekankan lokasi keberadaan atau tujuan tindakan ("untuk melakukan...").',
                'penjelasan_mendalam' => 'Digunakan pada pola V-kamus + には (untuk melakukan V, diperlukan...) serta menekankan tempat keberadaan dalam kalimat negatif atau kontras.',
                'pattern'             => 'Tempat + には / V-kamus + には',
                'notes'               => 'Sering muncul dalam soal N4–N3 dan instruksi kerja.',
                'examples'            => json_encode([
                    ['jepang' => '日本へ行くには、パスポートが必要です。', 'romaji' => 'Nihon e iku niwa, pasupooto ga hitsuyou desu.', 'indonesia' => 'Untuk pergi ke Jepang, diperlukan paspor.'],
                    ['jepang' => 'この部屋にはエアコンがありません。', 'romaji' => 'Kono heya niwa eakon ga arimasen.', 'indonesia' => 'Di ruangan ini tidak ada AC.'],
                ], JSON_UNESCAPED_UNICODE),
                'perbandingan'        => json_encode([
                    ['partikel' => 'に vs には', 'beda' => 'には memberi penekanan topik/kontras pada tempat atau tujuan ("untuk ...").'],
                ], JSON_UNESCAPED_UNICODE),
                'urutan'              => 40,
            ],
            [
                'partikel'            => 'では',
                'romaji'              => 'dewa',
                'jlpt_level'          => 'N4',
                'kategori'            => 'Partikel Gabungan JLPT N4',
                'cara_baca'           => "Dibaca 'de wa' (で + は).",
                'fungsi'              => 'Menandai tempat aktivitas/lingkup yang dikontraskan atau ditekankan',
                'penjelasan'          => 'Gabungan で (di/dengan) dan は (topik/kontras) untuk membatasi lingkup pembicaraan.',
                'penjelasan_mendalam' => 'Sering dipakai di tempat kerja/lingkungan ("Di perusahaan kami...", "Dalam situasi ini...").',
                'pattern'             => 'Tempat/Lingkup + では',
                'notes'               => 'Berbeda dengan kopula ではありません (bukan).',
                'examples'            => json_encode([
                    ['jepang' => '私の会社では、朝八時に始まります。', 'romaji' => 'Watashi no kaisha dewa, asa hachiji ni hajimarimasu.', 'indonesia' => 'Di perusahaan saya, dimulai pukul 8 pagi.'],
                ], JSON_UNESCAPED_UNICODE),
                'perbandingan'        => json_encode([
                    ['partikel' => 'では vs には', 'beda' => 'では menekankan tempat terjadinya aksi/lingkup, sedangkan には menekankan keberadaan atau tujuan.'],
                ], JSON_UNESCAPED_UNICODE),
                'urutan'              => 41,
            ],
            [
                'partikel'            => 'とは',
                'romaji'              => 'towa',
                'jlpt_level'          => 'N3',
                'kategori'            => 'Partikel Gabungan JLPT N3',
                'cara_baca'           => "Dibaca 'to wa'.",
                'fungsi'              => 'Mendefinisikan suatu istilah atau menyatakan keterkejutan',
                'penjelasan'          => 'Digunakan untuk menjelaskan arti/definisi ("yang dimaksud dengan X adalah...").',
                'penjelasan_mendalam' => 'Dalam bacaan N3–N1 dan manual SSW, とは sangat sering muncul saat mendefinisikan istilah teknis.',
                'pattern'             => 'Kata Benda + とは ～のことだ / ～という意味だ',
                'notes'               => 'Padanan ringkasnya dalam bahasa Indonesia adalah "yang disebut / artinya".',
                'examples'            => json_encode([
                    ['jepang' => '「報連相」とは、報告・連絡・相談のことです。', 'romaji' => '"Hourensou" towa, houkoku, renraku, soudan no koto desu.', 'indonesia' => 'Yang dimaksud dengan "Hourensou" adalah lapor, hubungi, dan konsultasi.'],
                ], JSON_UNESCAPED_UNICODE),
                'perbandingan'        => json_encode([]),
                'urutan'              => 42,
            ],
            [
                'partikel'            => 'にも',
                'romaji'              => 'nimo',
                'jlpt_level'          => 'N4',
                'kategori'            => 'Partikel Gabungan JLPT N4',
                'cara_baca'           => "Dibaca 'ni mo'.",
                'fungsi'              => 'Menyatakan "kepada/di ... juga"',
                'penjelasan'          => 'Gabungan に dan も untuk menambahkan target atau lokasi lain yang sama.',
                'penjelasan_mendalam' => 'Dapat dipakai untuk penerima ("kepada dia juga") atau tempat ("di Tokyo juga").',
                'pattern'             => 'Nomina + にも',
                'notes'               => 'Ingat urutannya selalu に lalu も, bukan もに.',
                'examples'            => json_encode([
                    ['jepang' => '大阪だけでなく、京都にも行きました。', 'romaji' => 'Oosaka dake de naku, Kyouto nimo ikimashita.', 'indonesia' => 'Tidak hanya ke Osaka, saya juga pergi ke Kyoto.'],
                ], JSON_UNESCAPED_UNICODE),
                'perbandingan'        => json_encode([]),
                'urutan'              => 43,
            ],
            [
                'partikel'            => 'ばかり',
                'romaji'              => 'bakari',
                'jlpt_level'          => 'N4',
                'kategori'            => 'Partikel Pembatas JLPT N4',
                'cara_baca'           => "Dibaca 'bakari'.",
                'fungsi'              => 'Menyatakan "hanya / melulu" atau "baru saja"',
                'penjelasan'          => 'Dengan kata benda/V-te berarti "melulu melakukan X"; dengan V-ta berarti "baru saja".',
                'penjelasan_mendalam' => 'Sering bernuansa keluhan ketika mengikuti kata benda atau V-てばかりいる.',
                'pattern'             => 'Nomina + ばかり / V-て + ばかりいる / V-た + ばかり',
                'notes'               => 'V-たばかり = baru saja selesai.',
                'examples'            => json_encode([
                    ['jepang' => '先月、日本に来たばかりです。', 'romaji' => 'Sengetsu, Nihon ni kita bakari desu.', 'indonesia' => 'Saya baru saja datang ke Jepang bulan lalu.'],
                ], JSON_UNESCAPED_UNICODE),
                'perbandingan'        => json_encode([
                    ['partikel' => 'ばかり vs だけ', 'beda' => 'だけ bersifat netral ("hanya/saja"), sedangkan ばかり sering bermakna "melulu/terus-menerus".'],
                ], JSON_UNESCAPED_UNICODE),
                'urutan'              => 44,
            ],
            [
                'partikel'            => 'だけ',
                'romaji'              => 'dake',
                'jlpt_level'          => 'N5',
                'kategori'            => 'Partikel Pembatas JLPT N5',
                'cara_baca'           => "Dibaca 'dake'.",
                'fungsi'              => 'Menyatakan pembatasan "hanya / saja"',
                'penjelasan'          => 'Membatasi jumlah atau hal ("hanya satu", "hanya hari ini") dan dapat dipakai di kalimat positif maupun negatif.',
                'penjelasan_mendalam' => 'Berbeda dengan しか yang wajib berpasangan dengan bentuk negatif, だけ bebas dipakai di kalimat positif.',
                'pattern'             => 'Nomina / Angka / V-kamus + だけ',
                'notes'               => 'できるだけ = sebisa mungkin.',
                'examples'            => json_encode([
                    ['jepang' => '水だけ飲みます。', 'romaji' => 'Mizu dake nomimasu.', 'indonesia' => 'Saya hanya minum air.'],
                ], JSON_UNESCAPED_UNICODE),
                'perbandingan'        => json_encode([
                    ['partikel' => 'だけ vs しか', 'beda' => 'だけ dipakai pada kalimat positif ("hanya X"), sedangkan しか wajib diikuti bentuk negatif ("tidak ada selain X").'],
                ], JSON_UNESCAPED_UNICODE),
                'urutan'              => 45,
            ],
            [
                'partikel'            => 'しか',
                'romaji'              => 'shika',
                'jlpt_level'          => 'N4',
                'kategori'            => 'Partikel Pembatas JLPT N4',
                'cara_baca'           => "Dibaca 'shika'.",
                'fungsi'              => 'Menyatakan "hanya / tidak selain ..." (wajib bentuk negatif)',
                'penjelasan'          => 'Selalu berpasangan dengan kata kerja negatif (~ません / ~ない) untuk menekankan keterbatasan.',
                'penjelasan_mendalam' => 'Memberi nuansa bahwa jumlah atau pilihan yang tersedia terasa sedikit/terbatas.',
                'pattern'             => 'Nomina + しか + V-negatif',
                'notes'               => 'Jangan pernah memakai しか dengan kata kerja positif!',
                'examples'            => json_encode([
                    ['jepang' => '千円しかありません。', 'romaji' => 'Sen-en shika arimasen.', 'indonesia' => 'Saya hanya punya seribu yen (tidak lebih).'],
                ], JSON_UNESCAPED_UNICODE),
                'perbandingan'        => json_encode([]),
                'urutan'              => 46,
            ],
            [
                'partikel'            => 'こそ',
                'romaji'              => 'koso',
                'jlpt_level'          => 'N3',
                'kategori'            => 'Partikel Penegas JLPT N3',
                'cara_baca'           => "Dibaca 'koso'.",
                'fungsi'              => 'Menekankan kata sebelumnya ("justru / inilah yang...")',
                'penjelasan'          => 'Memberikan penekanan kuat bahwa hal itulah yang paling utama atau paling tepat.',
                'penjelasan_mendalam' => 'Sangat umum pada ungkapan sopan こちらこそ (saya jugalah yang berterima kasih/mohon maaf).',
                'pattern'             => 'Nomina / Frasa + こそ',
                'notes'               => '今年こそ = tahun ini pasti!',
                'examples'            => json_encode([
                    ['jepang' => 'こちらこそ、よろしくお願いします。', 'romaji' => 'Kochira koso, yoroshiku onegaishimasu.', 'indonesia' => 'Justru saya yang mohon kerja samanya.'],
                ], JSON_UNESCAPED_UNICODE),
                'perbandingan'        => json_encode([]),
                'urutan'              => 47,
            ],
            [
                'partikel'            => 'さえ',
                'romaji'              => 'sae',
                'jlpt_level'          => 'N3',
                'kategori'            => 'Partikel Penegas JLPT N3–N2',
                'cara_baca'           => "Dibaca 'sae'.",
                'fungsi'              => 'Menyatakan "bahkan ... pun" atau "asalkan..."',
                'penjelasan'          => 'Menunjukkan contoh ekstrem ("bahkan hal semudah itu pun...") atau syarat minimum (～さえ～ば).',
                'penjelasan_mendalam' => 'Sering diujikan pada bagian Bunpou JLPT N3 dan N2.',
                'pattern'             => 'Nomina + さえ / Nomina + さえ + V-ba',
                'notes'               => 'Jika diikuti bentuk pengandaian -ba/-tara artinya "asalkan...".',
                'examples'            => json_encode([
                    ['jepang' => '忙しくて、昼ご飯さえ食べられません。', 'romaji' => 'Isogashikute, hirugohan sae taberaremasen.', 'indonesia' => 'Saking sibuknya, bahkan makan siang pun tidak bisa.'],
                ], JSON_UNESCAPED_UNICODE),
                'perbandingan'        => json_encode([
                    ['partikel' => 'さえ vs すら', 'beda' => 'Keduanya berarti "bahkan", namun すら lebih formal/literer (N2–N1).'],
                ], JSON_UNESCAPED_UNICODE),
                'urutan'              => 48,
            ],
            [
                'partikel'            => 'すら',
                'romaji'              => 'sura',
                'jlpt_level'          => 'N1',
                'kategori'            => 'Partikel Penegas JLPT N2–N1',
                'cara_baca'           => "Dibaca 'sura'.",
                'fungsi'              => 'Menyatakan "bahkan ... pun" (ragam tulis/formal)',
                'penjelasan'          => 'Mengangkat contoh yang paling minimum untuk menekankan situasi ekstrem.',
                'penjelasan_mendalam' => 'Banyak muncul dalam artikel opini, berita, dan bacaan Dokkai level N2–N1.',
                'pattern'             => 'Nomina + すら',
                'notes'               => 'Lebih formal daripada さえ dan も.',
                'examples'            => json_encode([
                    ['jepang' => '自分の名前すら書けないほど疲れていた。', 'romaji' => 'Jibun no namae sura kakenai hodo tsukarete ita.', 'indonesia' => 'Saya kelelahan sampai-sampai menulis nama sendiri pun tidak sanggup.'],
                ], JSON_UNESCAPED_UNICODE),
                'perbandingan'        => json_encode([]),
                'urutan'              => 49,
            ],
            [
                'partikel'            => 'など',
                'romaji'              => 'nado',
                'jlpt_level'          => 'N4',
                'kategori'            => 'Partikel Contoh JLPT N4',
                'cara_baca'           => "Dibaca 'nado'.",
                'fungsi'              => 'Menyatakan contoh ("...dan lain-lain / seperti...")',
                'penjelasan'          => 'Sering berpasangan dengan や (A や B など) untuk menyebutkan beberapa contoh perwakilan.',
                'penjelasan_mendalam' => 'Dapat juga memberi nuansa merendah atau meremehkan tergantung konteks.',
                'pattern'             => 'Nomina A + や + Nomina B + など',
                'notes'               => 'Bentuk lisan kasualnya adalah なんか.',
                'examples'            => json_encode([
                    ['jepang' => '机の上に本やノートなどがあります。', 'romaji' => 'Tsukue no ue ni hon ya nooto nado ga arimasu.', 'indonesia' => 'Di atas meja ada buku, catatan, dan lain-lain.'],
                ], JSON_UNESCAPED_UNICODE),
                'perbandingan'        => json_encode([]),
                'urutan'              => 50,
            ],
            [
                'partikel'            => 'やら',
                'romaji'              => 'yara',
                'jlpt_level'          => 'N2',
                'kategori'            => 'Partikel Daftar JLPT N2–N1',
                'cara_baca'           => "Dibaca 'yara'.",
                'fungsi'              => 'Menyebutkan beberapa hal/perasaan yang campur aduk atau tidak pasti',
                'penjelasan'          => 'Digunakan dalam pola A やら B やら untuk menggambarkan banyaknya hal sekaligus.',
                'penjelasan_mendalam' => 'Sering dipakai untuk mengekspresikan perasaan campur aduk ("senang bercampur cemas").',
                'pattern'             => 'A + やら + B + やら',
                'notes'               => 'Bernuansa ekspresif/emosional dibanding や〜など.',
                'examples'            => json_encode([
                    ['jepang' => '合格して、うれしいやらほっとするやらで涙が出た。', 'romaji' => 'Goukaku shite, ureshii yara hotto suru yara de namida ga deta.', 'indonesia' => 'Karena lulus, rasa senang bercampur lega membuat air mata saya menetes.'],
                ], JSON_UNESCAPED_UNICODE),
                'perbandingan'        => json_encode([]),
                'urutan'              => 51,
            ],
        ];

        $inserted = 0;
        foreach ($rows as $row) {
            $exists = $this->db->table('partikel')->where('romaji', $row['romaji'])->countAllResults();
            if ($exists === 0) {
                $this->db->table('partikel')->insert($row);
                $inserted++;
            }
        }
        echo "ParticleExpansionSeeder: {$inserted} partikel baru ditambahkan.\n";
    }
}
