<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ComprehensivePartikelSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->query('SET NAMES utf8mb4');

        // 1. Jalankan seeder dasar (15 partikel N5-N4)
        $this->call(PartikelSeeder::class);
        if ($this->db->fieldExists('jlpt_level', 'partikel')) {
            $this->db->table('partikel')->update(['jlpt_level' => 'N5']);
            $this->db->table('partikel')->whereIn('romaji', ['kara', 'made'])->update(['jlpt_level' => 'N4']);
        }

        // Helper ringkas agar kode bersih dan mudah dikelola
        $make = static function (
            string $partikel,
            string $romaji,
            string $level,
            string $fungsi,
            string $penjelasan,
            string $mendalam,
            string $pattern,
            string $notes,
            array $contoh,
            array $latihan,
            array $perbandingan = [],
            array $kesalahan = []
        ): array {
            return [
                'partikel'            => $partikel,
                'romaji'              => $romaji,
                'jlpt_level'          => $level,
                'kategori'            => 'Partikel JLPT ' . $level,
                'cara_baca'           => "Dibaca '{$romaji}' sesuai konteks kalimat {$level}.",
                'fungsi'              => $fungsi,
                'penjelasan'          => $penjelasan,
                'penjelasan_mendalam' => $mendalam,
                'pattern'             => $pattern,
                'notes'               => $notes,
                'fungsi_pola'         => [
                    ['fungsi' => $fungsi, 'pola' => $pattern, 'keterangan' => $penjelasan],
                ],
                'perbandingan'        => $perbandingan,
                'kesalahan_umum'      => $kesalahan,
                'contoh'              => $contoh,
                'latihan'             => $latihan,
            ];
        };

        $extra = [
            // ======================== JLPT N4 (8 partikel) ========================
            $make(
                'より', 'yori', 'N4',
                'Perbandingan ("daripada")',
                'Menandai pembanding dalam kalimat komparatif ("lebih ... daripada X").',
                'Partikel より diletakkan setelah objek pembanding. Dalam bahasa tertulis atau bisnis, より juga berarti "mulai dari" (seperti 今日より / sejak hari ini).',
                '[A] は [B] より [Kata Sifat]',
                'Sering dipasangkan dengan ずっと (jauh lebih) atau のほうが.',
                [
                    ['jepang' => '新幹線はバスより速いです。', 'romaji' => 'Shinkansen wa basu yori hayai desu.', 'arti' => 'Shinkansen lebih cepat daripada bus.'],
                    ['jepang' => '去年より日本語が上手になりました。', 'romaji' => 'Kyonen yori Nihongo ga jouzu ni narimashita.', 'arti' => 'Bahasa Jepang saya menjadi lebih mahir dibanding tahun lalu.'],
                ],
                [
                    ['pertanyaan' => '東京は大阪 [ ... ] 人が多くてにぎやかです。', 'pilihan' => ['より', 'ほど', 'しか', 'だけ'], 'jawaban_benar' => 0, 'penjelasan' => 'より digunakan untuk membandingkan ("lebih ramai daripada Osaka").'],
                ],
                [['judul' => 'より vs ほど', 'penjelasan' => 'より dipakai di kalimat positif ("lebih dari"), sedangkan ほど dipakai di kalimat negatif ("tidak se-...").', 'contoh_a' => '今日は昨日より暑い。(Hari ini lebih panas dari kemarin.)', 'contoh_b' => '今日は昨日ほど暑くない。(Hari ini tidak sepanas kemarin.)']]
            ),
            $make(
                'ほど', 'hodo', 'N4',
                'Tingkat / Perbandingan Negatif ("se-... / sampai...")',
                'Menunjukkan tingkat atau perbandingan negatif ("tidak se-... X").',
                'ほど memiliki dua fungsi utama: (1) dalam kalimat negatif berarti "tidak se-...", dan (2) menyatakan tingkat ekstrem ("sampai-sampai...").',
                '[B] は [A] ほど [Kata Sifat Negatif] / [Verba] ほど',
                'Jangan gunakan ほど pada kalimat perbandingan positif sederhana.',
                [
                    ['jepang' => '今年の冬は去年ほど寒くないです。', 'romaji' => 'Kotoshi no fuyu wa kyonen hodo samukunai desu.', 'arti' => 'Musim dingin tahun ini tidak sedingin tahun lalu.'],
                    ['jepang' => '涙が出るほど嬉しかったです。', 'romaji' => 'Namida ga deru hodo ureshikatta desu.', 'arti' => 'Saya senang sampai-sampai keluar air mata.'],
                ],
                [
                    ['pertanyaan' => 'この問題は思った [ ... ] 難しくありませんでした。', 'pilihan' => ['ほど', 'より', 'こそ', 'ばかり'], 'jawaban_benar' => 0, 'penjelasan' => 'Karena predikat berbentuk negatif (難しくありません), gunakan ほど.'],
                ]
            ),
            $make(
                'しか', 'shika', 'N4',
                'Pembatasan dengan Negatif ("hanya / tidak lain selain")',
                'Membatasi jumlah/hal dan WAJIB diikuti bentuk kata kerja/sifat negatif.',
                'しか memberikan nuansa bahwa jumlah atau pilihan tersebut terasa sedikit/kurang. Tidak seperti だけ yang bisa memakai predikat positif, しか selalu berpasangan dengan bentuk negatif (~ない / ~ません).',
                '[Kata Benda/Jumlah] + しか + [Predikat Negatif]',
                'Partikel が atau を hilang saat diganti しか.',
                [
                    ['jepang' => '財布に千円しかありません。', 'romaji' => 'Saifu ni sen-en shika arimasen.', 'arti' => 'Di dompet hanya ada seribu yen (tidak lebih).'],
                    ['jepang' => '日本語が少ししか話せません。', 'romaji' => 'Nihongo ga sukoshi shika hanasemasen.', 'arti' => 'Saya hanya bisa berbicara bahasa Jepang sedikit.'],
                ],
                [
                    ['pertanyaan' => '時間が5分 [ ... ] 残っていません。', 'pilihan' => ['しか', 'だけ', 'ばかり', 'も'], 'jawaban_benar' => 0, 'penjelasan' => 'Predikat berbentuk negatif (残っていません), sehingga memakai しか.'],
                ],
                [['judul' => 'しか vs だけ', 'penjelasan' => 'だけ netral dan biasanya diikuti kalimat positif; しか bernuansa "kurang/sedikit" dan wajib diikuti negatif.', 'contoh_a' => '水だけ飲みます。(Minum air saja.)', 'contoh_b' => '水しか飲みません。(Hanya minum air / tidak minum yang lain.)']]
            ),
            $make(
                'だけ', 'dake', 'N4',
                'Pembatasan Netral ("hanya / saja")',
                'Membatasi hal atau jumlah secara netral tanpa nuansa kekurangan.',
                'だけ dapat menempel pada kata benda, kata sifat, maupun kata kerja bentuk kamus. Bisa juga berarti "sebanyak yang bisa..." seperti できるだけ.',
                '[Kata Benda / Verba Kamus] + だけ',
                'Partikel を boleh dilesapkan atau diletakkan setelah だけ.',
                [
                    ['jepang' => '朝はコーヒーだけ飲みます。', 'romaji' => 'Asa wa koohii dake nomimasu.', 'arti' => 'Pagi hari saya hanya minum kopi.'],
                    ['jepang' => 'できるだけのことはやりました。', 'romaji' => 'Dekiru dake no koto wa yarimashita.', 'arti' => 'Saya sudah melakukan sebanyak yang saya bisa.'],
                ],
                [
                    ['pertanyaan' => '名前 [ ... ] ここに書いてください。', 'pilihan' => ['だけ', 'しか', 'すら', 'こそ'], 'jawaban_benar' => 0, 'penjelasan' => 'Kalimat perintah positif menggunakan だけ.'],
                ]
            ),
            $make(
                'ばかり', 'bakari', 'N4',
                'Terus-menerus melakukan hal sama / Baru saja',
                'Menyatakan melakukan satu hal melulu, atau baru saja selesai (~たばかり).',
                'Dengan kata benda atau kata kerja ~て, ばかり berarti "melulu/terus-terusan" (sering bernada keluhan). Dengan bentuk lampau ~た, berarti "baru saja terjadi".',
                '[KB] ばかり / [V-て] ばかりいる / [V-た] ばかり',
                'Dalam percakapan kasual sering diucapkan ばっかり.',
                [
                    ['jepang' => '弟はゲームばかりしています。', 'romaji' => 'Otouto wa geemu bakari shite imasu.', 'arti' => 'Adik laki-laki saya main gim melulu.'],
                    ['jepang' => '日本に来たばかりで、まだ慣れません。', 'romaji' => 'Nihon ni kita bakari de, mada naremasen.', 'arti' => 'Saya baru saja datang ke Jepang, jadi belum terbiasa.'],
                ],
                [
                    ['pertanyaan' => '先週入社した [ ... ] なので、まだ緊張しています。', 'pilihan' => ['ばかり', 'だけ', 'しか', 'ほど'], 'jawaban_benar' => 0, 'penjelasan' => 'V-た + ばかり menyatakan "baru saja".'],
                ]
            ),
            $make(
                'ながら', 'nagara', 'N4',
                'Dua aksi bersamaan ("sambil")',
                'Melakukan dua tindakan secara bersamaan oleh subjek yang sama.',
                'Sambungkan dengan akar kata kerja bentuk ~ます (hilangkan ます). Aksi utama berada di akhir kalimat.',
                '[V-masu stem] + ながら + [Aksi Utama]',
                'Di level N3/N2, ながら juga dapat berarti "meskipun" (seperti 残念ながら).',
                [
                    ['jepang' => '音楽を聞きながら勉強します。', 'romaji' => 'Ongaku o kikinagara benkyou shimasu.', 'arti' => 'Saya belajar sambil mendengarkan musik.'],
                    ['jepang' => '働きながら大学に通っています。', 'romaji' => 'Hatarakinagara daigaku ni kayotte imasu.', 'arti' => 'Saya kuliah sambil bekerja.'],
                ],
                [
                    ['pertanyaan' => 'テレビを [ ... ] ご飯を食べないでください。', 'pilihan' => ['見ながら', '見てながら', '見るながら', '見たながら'], 'jawaban_benar' => 0, 'penjelasan' => 'ながら menempel pada bentuk masu-stem: 見(ます) + ながら.'],
                ]
            ),
            $make(
                'ても', 'temo', 'N4',
                'Konsesif ("walaupun / meskipun")',
                'Menunjukkan hasil yang tetap terjadi meskipun ada kondisi berlawanan.',
                'Dibentuk dari bentuk ~て + も (untuk kata sifat-i: ~くても, kata sifat-na/kata benda: ~でも).',
                '[V-て / Adj-くて / KBでも] + も',
                'Sering dipadukan dengan いくら atau どんなに ("bagaimanapun... tetap...").',
                [
                    ['jepang' => '雨が降っても、試合は行われます。', 'romaji' => 'Ame ga futtemo, shiai wa okonawaremasu.', 'arti' => 'Meskipun hujan turun, pertandingan tetap dilaksanakan.'],
                    ['jepang' => '忙しくても、毎日漢字を練習します。', 'romaji' => 'Isogashikutemo, mainichi kanji o renshuu shimasu.', 'arti' => 'Walaupun sibuk, setiap hari saya berlatih kanji.'],
                ],
                [
                    ['pertanyaan' => '何度説明し [ ... ]、彼は理解してくれません。', 'pilihan' => ['ても', 'のに', 'から', 'ので'], 'jawaban_benar' => 0, 'penjelasan' => 'Bentuk ~ても menyatakan "meskipun sudah dijelaskan berkali-kali".'],
                ]
            ),
            $make(
                'のに', 'noni', 'N4',
                'Kontras dengan rasa kecewa/heran ("padahal")',
                'Menyatakan hasil yang bertentangan dengan ekspektasi, disertai nada kecewa atau heran.',
                'Menempel pada bentuk biasa (kata sifat-na dan kata benda memakai なのに). Berbeda dengan ても yang bisa dipakai untuk pengandaian, のに selalu merujuk pada kenyataan yang sudah/sedang terjadi.',
                '[Bentuk Biasa / KB・Adj-na + な] + のに',
                'Tidak boleh diikuti kalimat perintah atau ajakan di akhir kalimat.',
                [
                    ['jepang' => '一生懸命勉強したのに、試験に落ちました。', 'romaji' => 'Isshoukenmei benkyou shita noni, shiken ni ochimashita.', 'arti' => 'Padahal sudah belajar mati-matian, tetap gagal ujian.'],
                    ['jepang' => '日曜日なのに、仕事に行かなければなりません。', 'romaji' => 'Nichiyoubi nanoni, shigoto ni ikanakereba narimasen.', 'arti' => 'Padahal hari Minggu, saya harus pergi bekerja.'],
                ],
                [
                    ['pertanyaan' => '約束した [ ... ]、彼は時間通りに来なかった。', 'pilihan' => ['のに', 'ても', 'ので', 'ながら'], 'jawaban_benar' => 0, 'penjelasan' => 'Menyatakan kekecewaan atas fakta ("padahal sudah berjanji").'],
                ]
            ),

            // ======================== JLPT N3 (11 partikel) ========================
            $make(
                'こそ', 'koso', 'N3',
                'Penekanan mutlak ("justru / inilah yang...")',
                'Menegaskan bahwa suatu hal itulah yang paling tepat atau paling penting.',
                'こそ menonjolkan kata sebelumnya dengan kuat, seperti こちらこそ ("justru sayalah yang...") atau 今日こそ ("hari inilah pasti...").',
                '[Kata Benda / Frasa] + こそ',
                'Menggantikan partikel が atau を; partikel に/で/から tetap dipertahankan sebelum こそ.',
                [
                    ['jepang' => 'こちらこそ、よろしくお願いいたします。', 'romaji' => 'Kochira koso, yoroshiku onegai itashimasu.', 'arti' => 'Justru sayalah yang mohon bantuannya.'],
                    ['jepang' => '今年こそJLPT N2に合格したいです。', 'romaji' => 'Kotoshi koso JLPT N2 ni goukaku shitai desu.', 'arti' => 'Tahun inilah saya bertekad lulus JLPT N2.'],
                ],
                [
                    ['pertanyaan' => '失敗した時 [ ... ]、諦めずに挑戦するべきだ。', 'pilihan' => ['こそ', 'しか', 'さえ', 'すら'], 'jawaban_benar' => 0, 'penjelasan' => 'こそ menegaskan "justru saat gagal itulah...".'],
                ]
            ),
            $make(
                'さえ', 'sae', 'N3',
                'Contoh ekstrem ("bahkan ... pun") / Syarat minimal ("asalkan")',
                'Menunjukkan hal paling dasar atau ekstrem: "bahkan X saja..." atau pola ~さえ...ば ("asalkan...").',
                'Dalam kalimat biasa, さえ memberi penekanan bahwa jika hal ekstrem/mudah ini saja tidak bisa, apalagi yang lain. Dalam pola syarat ~さえ...ば, artinya "asalkan ada satu syarat ini saja, semuanya beres".',
                '[KB] さえ / [V-ます stem] さえすれば',
                'Untuk contoh ekstrem yang sangat formal/sastra, すら juga sering digunakan.',
                [
                    ['jepang' => '忙しくて、昼ご飯を食べる時間さえありません。', 'romaji' => 'Isogashikute, hirugohan o taberu jikan sae arimasen.', 'arti' => 'Saking sibuknya, bahkan waktu untuk makan siang pun tidak ada.'],
                    ['jepang' => '健康でさえあれば、何でもできます。', 'romaji' => 'Kenkou de sae areba, nandemo dekimasu.', 'arti' => 'Asalkan sehat, apa pun bisa dilakukan.'],
                ],
                [
                    ['pertanyaan' => '毎日練習 [ ... ] すれば、必ず上手になります。', 'pilihan' => ['さえ', 'こそ', 'ほど', 'しか'], 'jawaban_benar' => 0, 'penjelasan' => 'Pola [V-masu/KB] + さえすれば berarti "asalkan melakukan...".'],
                ]
            ),
            $make(
                'すら', 'sura', 'N3',
                'Penekanan ekstrem formal ("bahkan ... sekalipun")',
                'Menunjukkan contoh ekstrem yang tidak terduga dalam gaya bahasa agak formal/tulisan.',
                'Mirip dengan さえ dalam makna "bahkan... pun", tetapi すら tidak bisa dipakai untuk pola syarat (~さえ...ば) dan nuansanya lebih formal.',
                '[Kata Benda / Partikel] + すら',
                'Biasanya muncul dalam artikel berita, esai, dan pidato formal.',
                [
                    ['jepang' => '子供ですら知っている常識です。', 'romaji' => 'Kodomo desura shitte iru joushiki desu.', 'arti' => 'Ini pengetahuan umum yang bahkan anak kecil pun tahu.'],
                    ['jepang' => '自分の名前すら書けないほど疲れていた。', 'romaji' => 'Jibun no namae sura kakenai hodo tsukarete ita.', 'arti' => 'Saya lelah sampai-sampai menulis nama sendiri pun tidak sanggup.'],
                ],
                [
                    ['pertanyaan' => '彼はその基本ルール [ ... ] 理解していないようだ。', 'pilihan' => ['すら', 'だけ', 'ばかり', 'ながら'], 'jawaban_benar' => 0, 'penjelasan' => 'すら menegaskan contoh minimum yang bahkan tidak dipahami.'],
                ]
            ),
            $make(
                'くらい', 'kurai', 'N3',
                'Perkiraan / Tingkat ("kira-kira / sampai-sampai / setidaknya")',
                'Menunjukkan perkiraan jumlah, tingkat keadaan, atau meremehkan tingkat kesulitan.',
                'Dapat diucapkan くらい atau ぐらい. Selain untuk perkiraan waktu/angka, di N3 dipakai untuk menyatakan tingkat ("seperti ini saja pasti bisa").',
                '[Angka/KB/Verba Biasa] + くらい (ぐらい)',
                'Untuk meremehkan ("hal sepele seperti..."), sering diikuti なら atau は.',
                [
                    ['jepang' => '漢字の読み方くらい自分で調べてください。', 'romaji' => 'Kanji no yomikata kurai jibun de shirabete kudasai.', 'arti' => 'Hal seperti cara baca kanji saja, silakan cari tahu sendiri.'],
                    ['jepang' => '電話に出られないくらい忙しかった。', 'romaji' => 'Denwa ni derarenai kurai isogashikatta.', 'arti' => 'Saya sibuk sampai-sampai tidak bisa mengangkat telepon.'],
                ],
                [
                    ['pertanyaan' => '挨拶 [ ... ] 誰にでもできるはずです。', 'pilihan' => ['くらい', 'しか', 'ばかり', 'つつ'], 'jawaban_benar' => 0, 'penjelasan' => 'くらい di sini merujuk pada hal minimal ("hal semudah salam saja...").'],
                ]
            ),
            $make(
                'つつ', 'tsutsu', 'N3',
                'Sambil (formal) / Meskipun tahu (つつも)',
                'Versi formal dari ながら untuk aksi bersamaan, atau つつも yang berarti "walaupun sadar...".',
                'Menempel pada akar kata kerja ~ます. Sering muncul dalam tulisan berita, laporan bisnis, dan ungkapan refleksi diri seperti 分かっていながら / 知りつつも.',
                '[V-masu stem] + つつ (も)',
                'Pola ～つつある berarti "sedang dalam proses berubah menuju...".',
                [
                    ['jepang' => '健康に悪いと知りつつも、夜更かしをしてしまう。', 'romaji' => 'Kenkou ni warui to shiritsutsu mo, yofukashi o shite shimau.', 'arti' => 'Meskipun tahu buruk bagi kesehatan, saya tetap saja begadang.'],
                    ['jepang' => '状況を改善しつつ、次の計画を進めます。', 'romaji' => 'Joukyou o kaizen shitsutsu, tsugi no keikaku o susumemasu.', 'arti' => 'Sambil memperbaiki situasi, kami menjalankan rencana berikutnya.'],
                ],
                [
                    ['pertanyaan' => '環境に配慮し [ ... ]、経済成長を目指す必要がある。', 'pilihan' => ['つつ', 'のに', 'しか', 'こそ'], 'jawaban_benar' => 0, 'penjelasan' => 'し(ます) + つつ berarti "sambil mempertimbangkan lingkungan...".'],
                ]
            ),
            $make(
                'ものの', 'monono', 'N3',
                'Meskipun memang demikian ("memang... tetapi")',
                'Mengakui fakta di bagian pertama, lalu menyatakan kenyataan yang belum sesuai harapan.',
                'Nuansanya lembut dan tertulis. Sering digunakan saat menjelaskan situasi yang sudah dicoba tetapi hasilnya belum maksimal.',
                '[Bentuk Biasa (Adj-na: ~な)] + ものの',
                'Lebih formal dibanding けれど atau が.',
                [
                    ['jepang' => '日本語を勉強し始めたものの、なかなか上達しない。', 'romaji' => 'Nihongo o benkyou shihajimeta monono, nakanaka joutatsu shinai.', 'arti' => 'Meskipun sudah mulai belajar bahasa Jepang, kemajuannya tidak kunjung pesat.'],
                    ['jepang' => '春になったものの、まだ朝晩は寒い。', 'romaji' => 'Haru ni natta monono, mada asaban wa samui.', 'arti' => 'Memang sudah masuk musim semi, tetapi pagi dan malam masih dingin.'],
                ],
                [
                    ['pertanyaan' => '資格を取得した [ ... ]、実務で活かす機会がまだない。', 'pilihan' => ['ものの', 'から', 'ので', 'ほど'], 'jawaban_benar' => 0, 'penjelasan' => 'ものの menghubungkan fakta yang diakui dengan kenyataan yang kontras.'],
                ]
            ),
            $make(
                'ものを', 'monowo', 'N3',
                'Penyesalan ("seandainya saja... padahal")',
                'Mengungkapkan rasa sesal atau kritik karena sesuatu yang seharusnya dilakukan tidak terjadi.',
                'Biasanya mengikuti pola pengandaian (~ば / ~たら) dan menyiratkan "kalau saja melakukan A, pasti tidak begini jadinya".',
                '[V-ば / V-たら / Bentuk Biasa] + ものを',
                'Sering dipakai di akhir kalimat sebagai penekanan penyesalan.',
                [
                    ['jepang' => '一言謝ればいいものを、彼は黙っていた。', 'romaji' => 'Hitokoto ayamareba ii monowo, kare wa damatte ita.', 'arti' => 'Padahal cukup meminta maaf sepatah kata saja, dia malah diam.'],
                    ['jepang' => '早く相談してくれれば手伝えたものを。', 'romaji' => 'Hayaku soudan shite kurereba tetsudaeta monowo.', 'arti' => 'Seandainya kamu berkonsultasi lebih awal, aku pasti bisa membantu.'],
                ],
                [
                    ['pertanyaan' => 'メモを取っておけば忘れなかった [ ... ]。', 'pilihan' => ['ものを', 'ばかり', 'だけ', 'こそ'], 'jawaban_benar' => 0, 'penjelasan' => 'ものを mengekspresikan penyesalan terhadap kondisi yang sudah berlalu.'],
                ]
            ),
            $make(
                'なりに', 'narini', 'N3',
                'Dengan cara/kemampuan masing-masing ("sesuai kapasitasnya")',
                'Menunjukkan usaha atau hasil yang sesuai dengan tingkat kemampuan atau posisi subjek.',
                'Menempel langsung pada kata benda atau bentuk biasa. Sering digunakan secara rendah hati ("dengan cara saya sendiri yang masih terbatas...").',
                '[Kata Benda / Bentuk Biasa] + なりに',
                'Bisa diikuti の untuk menerangkan kata benda (私なりのやり方).',
                [
                    ['jepang' => '初心者ですが、私なりに精一杯頑張りました。', 'romaji' => 'Shoshinsha desu ga, watashi narini seiippai ganbarimashita.', 'arti' => 'Meski pemula, saya berusaha sekuat tenaga sesuai kemampuan saya.'],
                    ['jepang' => '子供には子供なりの悩みがある。', 'romaji' => 'Kodomo ni wa kodomo narini nayami ga aru.', 'arti' => 'Anak-anak memiliki kekhawatiran mereka sendiri sesuai usianya.'],
                ],
                [
                    ['pertanyaan' => '自分 [ ... ] 方法で毎日単語を覚えています。', 'pilihan' => ['なりの', 'こそ', 'しか', 'さえ'], 'jawaban_benar' => 0, 'penjelasan' => '自分なりの方法 berarti "dengan metode saya sendiri".'],
                ]
            ),
            $make(
                'にとって', 'nitotte', 'N3',
                'Bagi / Menurut sudut pandang ("bagi X...")',
                'Menyatakan sudut pandang evaluasi atau nilai dari seseorang/organisasi.',
                'Setelah にとって biasanya diikuti kata sifat evaluatif seperti 大切だ, 難しい, 必要だ, 嬉しい.',
                '[Kata Benda (Orang/Organisasi)] + にとって',
                'Jangan tertukar dengan にとって dengan について ("tentang").',
                [
                    ['jepang' => '外国人にとって、敬語はとても難しいです。', 'romaji' => 'Gaikokujin nitotte, keigo wa totemo muzukashii desu.', 'arti' => 'Bagi orang asing, bahasa hormat (Keigo) sangat sulit.'],
                    ['jepang' => '当社にとって、品質管理は最も重要な課題です。', 'romaji' => 'Tousha nitotte, hinshitsu kanri wa mottomo juuyou na kadai desu.', 'arti' => 'Bagi perusahaan kami, manajemen kualitas adalah isu terpenting.'],
                ],
                [
                    ['pertanyaan' => '私 [ ... ]、家族の健康が一番大切です。', 'pilihan' => ['にとって', 'について', 'によって', 'に際して'], 'jawaban_benar' => 0, 'penjelasan' => 'Menunjukkan sudut pandang nilai ("bagi saya").'],
                ]
            ),
            $make(
                'について', 'nitsuite', 'N3',
                'Mengenai / Tentang ("tentang X")',
                'Menandai topik yang dibahas, diteliti, dijelaskan, atau ditanyakan.',
                'Dipakai bersama kata kerja komunikasi/berpikir seperti 話す, 書く, 調べる, 考える, 説明する.',
                '[Kata Benda] + について / についての [KB]',
                'Bentuk lebih formalnya adalah に関して (nikanshite).',
                [
                    ['jepang' => '日本の労働環境について調べています。', 'romaji' => 'Nihon no roudou kankyou nitsuite shirabete imasu.', 'arti' => 'Saya sedang mencari tahu tentang lingkungan kerja di Jepang.'],
                    ['jepang' => '新しい計画についての会議を開きます。', 'romaji' => 'Atarashii keikaku nitsuite no kaigi o hirakimasu.', 'arti' => 'Kami mengadakan rapat mengenai rencana baru.'],
                ],
                [
                    ['pertanyaan' => '御社の事業内容 [ ... ] 詳しく教えてください。', 'pilihan' => ['について', 'にとって', 'ばかり', 'ほど'], 'jawaban_benar' => 0, 'penjelasan' => 'Menandai topik yang ditanyakan ("tentang isi bisnis perusahaan Anda").'],
                ]
            ),
            $make(
                'によって', 'niyotte', 'N3',
                'Oleh / Tergantung / Melalui ("karena / oleh / tergantung pada")',
                'Menandai pelaku kalimat pasif, penyebab, cara/metode, atau keragaman ("tergantung X").',
                'Partikel majemuk paling serbaguna di N3. Saat berarti "tergantung pada", predikatnya sering berupa 違う atau 異なる.',
                '[Kata Benda] + によって / による [KB]',
                'Untuk pelaku karya seni/penemuan, selalu gunakan によって (bukan に).',
                [
                    ['jepang' => '国によって生活習慣が大きく異なります。', 'romaji' => 'Kuni niyotte seikatsu shuukan ga ookiku kotonarimasu.', 'arti' => 'Kebiasaan hidup sangat berbeda tergantung negaranya.'],
                    ['jepang' => 'このアプリは日本のチームによって開発されました。', 'romaji' => 'Kono apuri wa Nihon no chiimu niyotte kaihatsu saremashita.', 'arti' => 'Aplikasi ini dikembangkan oleh tim dari Jepang.'],
                ],
                [
                    ['pertanyaan' => '人 [ ... ] 考え方が違います。', 'pilihan' => ['によって', 'について', 'にとって', 'しか'], 'jawaban_benar' => 0, 'penjelasan' => 'によって berarti "tergantung orangnya".'],
                ]
            ),

            // ======================== JLPT N2 (11 partikel) ========================
            $make(
                'に際して', 'nisaishite', 'N2',
                'Pada kesempatan / Saat menghadapi (formal)',
                'Menandai momen penting atau titik awal dilakukannya suatu tindakan resmi.',
                'Digunakan pada acara resmi, pengumuman bisnis, pembukaan proyek, atau perpisahan. Tidak digunakan untuk aktivitas sepele sehari-hari.',
                '[Kata Benda / Verba Kamus] + に際して (に際し)',
                'Mirip dengan にあたって, tetapi に際して bisa juga untuk situasi tidak terduga seperti keadaan darurat.',
                [
                    ['jepang' => '新製品の発売に際して、記者会見を行います。', 'romaji' => 'Shinseihin no hatsubai nisaishite, kisha kaiken o okonaimasu.', 'arti' => 'Pada kesempatan peluncuran produk baru, kami mengadakan konferensi pers.'],
                    ['jepang' => '契約を結ぶに際して、条件をよく確認してください。', 'romaji' => 'Keiyaku o musubu nisaishite, jouken o yoku kakunin shite kudasai.', 'arti' => 'Saat menandatangani kontrak, periksa syaratnya dengan saksama.'],
                ],
                [
                    ['pertanyaan' => '卒業 [ ... ]、お世話になった先生方に感謝を伝えた。', 'pilihan' => ['に際して', 'ばかりか', 'どころか', 'ざるを得ない'], 'jawaban_benar' => 0, 'penjelasan' => 'に際して tepat untuk momentum resmi seperti kelulusan.'],
                ]
            ),
            $make(
                'を問わず', 'wotowazu', 'N2',
                'Tanpa memandang / Tidak peduli ("terlepas dari X")',
                'Menyatakan bahwa kondisi X tidak menjadi penghalang atau syarat sama sekali.',
                'Sering dipakai pada pengumuman lowongan kerja, aturan layanan, atau syarat umum (seperti 年齢を問わず, 性別を問わず, 昼夜を問わず).',
                '[Kata Benda] + を問わず',
                'Lebih ringkas dan formal daripada に関係なく.',
                [
                    ['jepang' => '経験の有無を問わず、やる気のある方を募集しています。', 'romaji' => 'Keiken no umu wotowazu, yaruki no aru kata o boshuu shite imasu.', 'arti' => 'Tanpa memandang ada tidaknya pengalaman, kami merekrut kandidat yang bermotivasi.'],
                    ['jepang' => 'このコンビニは昼夜を問わず営業している。', 'romaji' => 'Kono konbini wa chuuya wotowazu eigyou shite iru.', 'arti' => 'Minimarket ini buka siang dan malam tanpa mengenal waktu.'],
                ],
                [
                    ['pertanyaan' => '国籍や年齢 [ ... ]、誰でも応募できます。', 'pilihan' => ['を問わず', 'に際して', 'をもとに', 'どころか'], 'jawaban_benar' => 0, 'penjelasan' => 'を問わず menyatakan "tanpa memandang kewarganegaraan maupun usia".'],
                ]
            ),
            $make(
                'にかかわらず', 'nikakawarazu', 'N2',
                'Terlepas dari / Tidak terpengaruh oleh',
                'Menunjukkan suatu keputusan atau hasil tetap berlaku terlepas dari dua sisi kondisi.',
                'Sering menempel pada pasangan berlawanan seperti 好き嫌いにかかわらず, 天候にかかわらず, 大小にかかわらず.',
                '[KB / Pasangan Kata Berlawanan / V-る・V-ない] + にかかわらず',
                'Berbeda dengan にもかかわらず yang berarti "meskipun (ada fakta kontras)".',
                [
                    ['jepang' => '天候にかかわらず、予定通り出発します。', 'romaji' => 'Tenkou nikakawarazu, yotei doori shuppatsu shimasu.', 'arti' => 'Terlepas dari kondisi cuaca, kami berangkat sesuai jadwal.'],
                    ['jepang' => '結果のいかんにかかわらず、努力した過程が大事だ。', 'romaji' => 'Kekka no ikannikakawarazu, doryoku shita katei ga daiji da.', 'arti' => 'Bagaimana pun hasilnya, proses kerja keras itulah yang penting.'],
                ],
                [
                    ['pertanyaan' => '参加するかどうか [ ... ]、金曜日までに連絡してください。', 'romaji' => '', 'pilihan' => ['にかかわらず', 'に際して', 'ばかりか', 'をめぐって'], 'jawaban_benar' => 0, 'penjelasan' => 'Pola "ikut atau tidak ikut, terlepas dari itu" menggunakan にかかわらず.'],
                ]
            ),
            $make(
                'どころか', 'dokoroka', 'N2',
                'Jangankan A, justru B (jauh bertolak belakang)',
                'Menyangkal A dan menekankan bahwa realitasnya justru B yang jauh lebih ekstrem.',
                'Dipakai baik untuk hasil yang jauh lebih buruk maupun jauh lebih baik dari dugaan awal.',
                '[KB / Bentuk Biasa] + どころか',
                'Sering berpasangan dengan さえ atau かえって di bagian kedua.',
                [
                    ['jepang' => '漢字が書けるどころか、読むことさえできません。', 'romaji' => 'Kanji ga kakeru dokoroka, yomu koto sae dekimasen.', 'arti' => 'Jangankan menulis kanji, membacanya saja tidak bisa.'],
                    ['jepang' => '休めるどころか、毎日残業が続いています。', 'romaji' => 'Yasumeru dokoroka, mainichi zangyou ga tsuzuite imasu.', 'arti' => 'Jangankan bisa istirahat, lembur justru berlanjut setiap hari.'],
                ],
                [
                    ['pertanyaan' => '彼は日本語が下手 [ ... ]、日本人より敬語が上手だ。', 'pilihan' => ['どころか', 'ばかりか', 'に際して', 'を問わず'], 'jawaban_benar' => 0, 'penjelasan' => 'Menunjukkan kontras total: jangankan payah, justru lebih mahir dari orang Jepang.'],
                ]
            ),
            $make(
                'ばかりか', 'bakarika', 'N2',
                'Tidak hanya A, bahkan B juga',
                'Menambahkan informasi yang tingkatannya lebih tinggi atau mengejutkan dari A.',
                'Berbeda dengan どころか yang menyangkal A, ばかりか mengakui bahwa A benar terjadi DAN ditambah B juga terjadi.',
                '[KB / Bentuk Biasa (Adj-na: ~な)] + ばかりか',
                'Sering diikuti も atau まで di klausa kedua.',
                [
                    ['jepang' => '彼は英語ばかりか、日本語と中国語も話せる。', 'romaji' => 'Kare wa eigo bakarika, Nihongo to Chuugokugo mo hanaseru.', 'arti' => 'Dia tidak hanya bisa bahasa Inggris, bahkan bahasa Jepang dan Mandarin juga bisa.'],
                    ['jepang' => '台風で電車が止まったばかりか、停電まで起きた。', 'romaji' => 'Taifuu de densha ga tomatta bakarika, teiden made okita.', 'arti' => 'Akibat topan, tidak hanya kereta berhenti, bahkan pemadaman listrik pun terjadi.'],
                ],
                [
                    ['pertanyaan' => 'このシステムは速い [ ... ]、セキュリティも非常に高い。', 'pilihan' => ['ばかりか', 'どころか', 'しか', 'ほど'], 'jawaban_benar' => 0, 'penjelasan' => 'Mengakui kelebihan pertama lalu menambahkan kelebihan kedua: ばかりか.'],
                ]
            ),
            $make(
                'にあたって', 'niatatte', 'N2',
                'Menjelang / Dalam rangka menghadapi (momen positif/penting)',
                'Menandai titik awal proyek, tugas baru, atau acara penting yang memerlukan persiapan.',
                'Biasanya diikuti kalimat yang bernada positif, persiapan, atau harapan ke depan.',
                '[Kata Benda / Verba Kamus] + にあたって (にあたり)',
                'Jarang dipakai untuk kejadian negatif seperti bencana atau kecelakaan.',
                [
                    ['jepang' => '新プロジェクトの開始にあたって、方針を確認します。', 'romaji' => 'Shin purojekuto no kaishi niatatte, houshin o kakunin shimasu.', 'arti' => 'Menjelang dimulainya proyek baru, kami memastikan arah kebijakan.'],
                    ['jepang' => '日本で働くにあたり、ビジネスマナーを学びました。', 'romaji' => 'Nihon de hataraku niatari, bijinesu manaa o manabimashita.', 'arti' => 'Dalam rangka bekerja di Jepang, saya mempelajari etika bisnis.'],
                ],
                [
                    ['pertanyaan' => '就職活動を進める [ ... ]、自己分析を行いました。', 'pilihan' => ['にあたって', 'どころか', 'を問わず', 'わりには'], 'jawaban_benar' => 0, 'penjelasan' => 'Menjelang memulai proses pencarian kerja memakai にあたって.'],
                ]
            ),
            $make(
                'をもとに', 'womotoni', 'N2',
                'Berdasarkan / Berlandaskan (data, pengalaman, kisah)',
                'Menunjukkan bahan dasar atau referensi utama dalam membuat sesuatu (karya, rencana, keputusan).',
                'Sangat sering dipakai dalam berita, pengembangan produk, atau presentasi kerja ("berdasarkan hasil survei...").',
                '[Kata Benda] + をもとに (して) / をもとにした [KB]',
                'Bisa juga ditulis dengan kanji を基に.',
                [
                    ['jepang' => 'アンケートの結果をもとに、サービスを改善しました。', 'romaji' => 'Ankeeto no kekka womotoni, saabisu o kaizen shimashita.', 'arti' => 'Berdasarkan hasil kuesioner, kami memperbaiki layanan.'],
                    ['jepang' => 'この映画は実際の出来事をもとに作られました。', 'romaji' => 'Kono eiga wa jissai no dekigoto womotoni tsukuraremashita.', 'arti' => 'Film ini dibuat berdasarkan peristiwa nyata.'],
                ],
                [
                    ['pertanyaan' => '顧客のフィードバック [ ... ]、新機能を設計した。', 'pilihan' => ['をもとに', 'をめぐって', 'どころか', 'にかかわらず'], 'jawaban_benar' => 0, 'penjelasan' => 'をもとに menandai referensi dasar perancangan fitur baru.'],
                ]
            ),
            $make(
                'をめぐって', 'womegutte', 'N2',
                'Mengenai / Seputar (isu yang diperdebatkan)',
                'Menandai topik kontroversial yang menjadi pusat perdebatan atau persaingan banyak pihak.',
                'Berbeda dengan について yang netral, をめぐって menyiratkan adanya perbedaan pendapat, diskusi hangat, atau konflik kepentingan.',
                '[Kata Benda] + をめぐって / をめぐる [KB]',
                'Sering dipakai bersama kata kerja 議論する, 争う, 対立する.',
                [
                    ['jepang' => '新しい制度の導入をめぐって、活発な議論が行われた。', 'romaji' => 'Atarashii seido no dounyuu womegutte, kappatsu na giron ga okonawareta.', 'arti' => 'Terjadi diskusi hangat seputar penerapan sistem baru.'],
                    ['jepang' => '遺産をめぐる争いが続いている。', 'romaji' => 'Isan womeguru arasoi ga tsuzuite iru.', 'arti' => 'Perselisihan mengenai warisan masih berlanjut.'],
                ],
                [
                    ['pertanyaan' => '環境税の引き上げ [ ... ]、賛否両論が出ている。', 'pilihan' => ['をめぐって', 'をもとに', 'にあたって', 'なりに'], 'jawaban_benar' => 0, 'penjelasan' => 'Karena ada pro dan kontra (賛否両論), gunakan をめぐって.'],
                ]
            ),
            $make(
                'に先立って', 'nisakidatte', 'N2',
                'Sebelum / Mendahului (suatu acara atau proses utama)',
                'Menunjukkan tindakan persiapan yang dilakukan tepat sebelum acara/tahap utama dimulai.',
                'Lebih formal daripada の前に, biasa dipakai pada pengumuman resmi, pembukaan acara, atau rilis sistem.',
                '[Kata Benda / Verba Kamus] + に先立って (に先立ち)',
                'Dalam tulisan berita sering muncul dalam bentuk に先立ち.',
                [
                    ['jepang' => '本番リリースに先立って、最終テストを実施します。', 'romaji' => 'Honban ririisu nisakidatte, saishuu tesuto o jisshi shimasu.', 'arti' => 'Sebelum rilis produksi, kami melaksanakan pengujian akhir.'],
                    ['jepang' => '会議の開始に先立ち、社長から挨拶がありました。', 'romaji' => 'Kaigi no kaishi nisakidachi, shachou kara aisatsu ga arimashita.', 'arti' => 'Sebelum rapat dimulai, ada sambutan dari direktur utama.'],
                ],
                [
                    ['pertanyaan' => '新工場の稼働 [ ... ]、安全祈願祭が行われた。', 'pilihan' => ['に先立って', 'をめぐって', 'ばかりか', 'ほど'], 'jawaban_benar' => 0, 'penjelasan' => 'Upacara keselamatan dilakukan sebelum pabrik mulai beroperasi (に先立って).'],
                ]
            ),
            $make(
                'かねて', 'kanete', 'N2',
                'Sekaligus / Merangkap ("dengan tujuan sekaligus...")',
                'Melakukan satu kegiatan dengan dua tujuan sekaligus (misal: perjalanan dinas sekaligus liburan).',
                'Ditulis ～を兼ねて (dengan kanji 兼ねる). Menunjukkan efisiensi dua fungsi dalam satu aktivitas.',
                '[Kata Benda] + を兼ねて',
                'Jangan tertukar dengan かねてより ("sejak lama").',
                [
                    ['jepang' => '出張を兼ねて、京都の友人に会ってきました。', 'romaji' => 'Shucchou o kanete, Kyouto no yuujin ni atte kimashita.', 'arti' => 'Sekalian perjalanan dinas, saya menemui teman di Kyoto.'],
                    ['jepang' => '新年の挨拶を兼ねて、取引先を訪問しました。', 'romaji' => 'Shinnen no aisatsu o kanete, torihikisaki o houmon shimashita.', 'arti' => 'Sekaligus menyampaikan salam tahun baru, saya mengunjungi mitra bisnis.'],
                ],
                [
                    ['pertanyaan' => '運動 [ ... ]、毎朝駅まで歩いて通っています。', 'pilihan' => ['を兼ねて', 'をもとに', 'どころか', 'について'], 'jawaban_benar' => 0, 'penjelasan' => 'Berjalan ke stasiun dengan tujuan sekaligus berolahraga (を兼ねて).'],
                ]
            ),
            $make(
                'わりに', 'warini', 'N2',
                'Dibandingkan dengan / Untuk ukuran ("lumayan... padahal...")',
                'Menunjukkan hasil yang di luar dugaan jika dibandingkan dengan standar atau syaratnya.',
                'Sering dipakai untuk memuji atau merasa heran ("untuk ukuran pemula, sangat mahir" atau "untuk harganya, rasanya biasa saja").',
                '[Bentuk Biasa / KBの] + わりに (は)',
                'Dapat ditambahkan は menjadi わりには untuk penekanan kontras.',
                [
                    ['jepang' => 'このレストランは値段のわりに、料理がとても美味しい。', 'romaji' => 'Kono resutoran wa nedan no warini, ryouri ga totemo oishii.', 'arti' => 'Restoran ini, untuk ukuran harganya, masakannya sangat enak.'],
                    ['jepang' => '彼は日本に住んで半年しか経っていないわりに、日本語が上手だ。', 'romaji' => 'Kare wa Nihon ni sunde hantoshi shika tatte inai warini, Nihongo ga jouzu da.', 'arti' => 'Untuk ukuran baru tinggal setengah tahun di Jepang, bahasa Jepangnya mahir.'],
                ],
                [
                    ['pertanyaan' => 'あの人はよく食べる [ ... ]、全然太りませんね。', 'pilihan' => ['わりに', 'ために', 'ばかりか', 'を問わず'], 'jawaban_benar' => 0, 'penjelasan' => 'Kontras antara makan banyak dan tidak gemuk memakai わりに.'],
                ]
            ),

            // ======================== JLPT N1 (10 partikel) ========================
            $make(
                'いかんにかかわらず', 'ikannikakawarazu', 'N1',
                'Bagaimana pun keadaan/hasilnya ("terlepas dari apa pun...")',
                'Bentuk sangat formal dari にかかわらず yang berarti "terlepas dari bagaimana kondisi X".',
                'Umum ditemukan dalam kontrak hukum, kebijakan perusahaan, pengumuman resmi pemerintah, dan pidato formal.',
                '[Kata Benda] + (の) いかんにかかわらず / いかんによらず',
                'Bentuk lain: ～いかんによっては ("tergantung bagaimana X").',
                [
                    ['jepang' => '理由のいかんにかかわらず、無断欠勤は認められません。', 'romaji' => 'Riyuu no ikannikakawarazu, mudan kekkin wa mitomeraremasen.', 'arti' => 'Apa pun alasannya, ketidakhadiran tanpa izin tidak dapat dibenarkan.'],
                    ['jepang' => '国籍のいかんにかかわらず、能力に応じて評価します。', 'romaji' => 'Kokuseki no ikannikakawarazu, nouryoku ni oujite hyouka shimasu.', 'arti' => 'Terlepas dari kewarganegaraannya, kami menilai sesuai kemampuan.'],
                ],
                [
                    ['pertanyaan' => '事情の [ ... ]、期限後の提出は受理いたしかねます。', 'pilihan' => ['いかんにかかわらず', 'ならではの', 'ごとき', 'ともなると'], 'jawaban_benar' => 0, 'penjelasan' => 'Konteks aturan resmi "bagaimanapun keadaannya" memakai いかんにかかわらず.'],
                ]
            ),
            $make(
                'ざるを得ない', 'zaruwoenai', 'N1',
                'Terpaksa harus / Tidak ada pilihan selain',
                'Menyatakan seseorang terpaksa melakukan sesuatu meskipun sebenarnya tidak menginginkannya.',
                'Menempel pada bentuk ない tanpa ない (kecuali する menjadi せざるを得ない). Bernuansa sangat formal dan objektif.',
                '[V-ない stem] + ざるを得ない (する → せざるを得ない)',
                'Jangan lupa pengecualian する → せざるを得ない.',
                [
                    ['jepang' => '予算が削減されたため、計画を変更せざるを得ない。', 'romaji' => 'Yosan ga sakugen sareta tame, keikaku o henkou sezaruwoenai.', 'arti' => 'Karena anggaran dipangkas, kami terpaksa mengubah rencana.'],
                    ['jepang' => '明らかな証拠があるので、ミスを認めざるを得なかった。', 'romaji' => 'Akiraka na shouko ga aru node, misu o mitomezaruwoenakatta.', 'arti' => 'Karena ada bukti jelas, ia terpaksa mengakui kesalahannya.'],
                ],
                [
                    ['pertanyaan' => '安全上の問題が見つかり、イベントを中止 [ ... ]。', 'pilihan' => ['せざるを得ない', 'しないを得ない', 'しざるを得ない', 'するを得ない'], 'jawaban_benar' => 0, 'penjelasan' => 'Bentuk ざるを得ない dari する adalah せざるを得ない.'],
                ]
            ),
            $make(
                'ならでは', 'naradewa', 'N1',
                'Khas / Hanya dimiliki oleh X (bernilai positif)',
                'Menyatakan keistimewaan unik yang hanya bisa ditemukan atau dilakukan oleh X.',
                'Selalu bermakna positif/pujian. Sering muncul sebagai ～ならではの [Kata Benda].',
                '[Kata Benda] + ならではの [KB] / ならではだ',
                'Tidak digunakan untuk sifat atau ciri khas yang bernada negatif.',
                [
                    ['jepang' => 'これは老舗の職人ならではの繊細な技術だ。', 'romaji' => 'Kore wa shinise no shokunin naradewa no sensai na gijutsu da.', 'arti' => 'Ini adalah teknik halus yang hanya dimiliki pengrajin toko legendaris.'],
                    ['jepang' => '京都ならではの伝統的な街並みを楽しんだ。', 'romaji' => 'Kyouto naradewa no dentouteki na machinami o tanoshinda.', 'arti' => 'Saya menikmati pemandangan kota tradisional khas Kyoto.'],
                ],
                [
                    ['pertanyaan' => '現場経験が豊富なベテラン [ ... ] の的確なアドバイスだ。', 'pilihan' => ['ならでは', 'ばかりか', 'ごとき', 'だに'], 'jawaban_benar' => 0, 'penjelasan' => 'Memuji keunikan positif milik veteran menggunakan ならでは.'],
                ]
            ),
            $make(
                'をもって', 'womotte', 'N1',
                'Dengan (cara/surat) / Terhitung mulai (batas waktu resmi)',
                'Menunjukkan sarana resmi ("melalui surat ini") atau batas waktu penutupan/berakhirnya sesuatu.',
                'Sering dipakai dalam pengumuman resmi perusahaan seperti 本日をもちまして閉店いたします ("terhitung hari ini kami tutup").',
                '[Kata Benda] + をもって (をもちまして)',
                'Dalam pengumuman kepada pelanggan digunakan bentuk sopan をもちまして.',
                [
                    ['jepang' => '本日をもちまして、今年度の受付を終了いたします。', 'romaji' => 'Honjitsu o mochimashite, konnendo no uketsuke o shuuryou itashimasu.', 'arti' => 'Terhitung hari ini, pendaftaran tahun anggaran ini resmi ditutup.'],
                    ['jepang' => '誠意をもって対応させていただきます。', 'romaji' => 'Seii womotte taiou sasete itadakimasu.', 'arti' => 'Kami akan menangani dengan penuh ketulusan.'],
                ],
                [
                    ['pertanyaan' => '書面 [ ... ] ご報告申し上げます。', 'pilihan' => ['をもって', 'にあって', 'ならでは', 'ともなると'], 'jawaban_benar' => 0, 'penjelasan' => 'をもって menandai sarana resmi ("melalui dokumen tertulis ini").'],
                ]
            ),
            $make(
                'にあって', 'niatte', 'N1',
                'Dalam situasi / Di tengah kondisi khusus',
                'Menunjukkan kondisi, zaman, atau situasi khusus tempat suatu hal terjadi.',
                'Bentuk sastra/formal dari で atau の中で, sering dipakai untuk situasi krisis, era perubahan, atau posisi khusus.',
                '[Kata Benda (Situasi/Zaman)] + にあって (にあっても)',
                'Saat diikuti も (にあっても), artinya "meskipun berada dalam situasi tersebut...".',
                [
                    ['jepang' => '厳しい経済状況にあっても、当社は成長を続けている。', 'romaji' => 'Kibishii keizai joukyou niattemo, tousha wa seichou o tsuzukete iru.', 'arti' => 'Meskipun berada dalam situasi ekonomi yang sulit, perusahaan kami terus bertumbuh.'],
                    ['jepang' => '非常時にあってこそ、冷静な判断が求められる。', 'romaji' => 'Hijouji niatte koso, reisei na handan ga motomerareru.', 'arti' => 'Justru dalam situasi darurat itulah diperlukan penilaian yang tenang.'],
                ],
                [
                    ['pertanyaan' => '急速に変化する時代 [ ... ]、学び続ける姿勢が重要だ。', 'pilihan' => ['にあって', 'をもって', 'ごとき', 'だに'], 'jawaban_benar' => 0, 'penjelasan' => 'Menunjukkan latar situasi zaman yang berubah cepat (にあって).'],
                ]
            ),
            $make(
                'を余儀なくされる', 'woyoginakusareru', 'N1',
                'Terpaksa harus (karena keadaan di luar kendali)',
                'Menunjukkan situasi di mana seseorang/organisasi terpaksa mengambil tindakan akibat faktor eksternal.',
                'Sering muncul dalam berita ekonomi, bencana, atau laporan bisnis. Subjeknya sering berupa perusahaan, pemerintah, atau penduduk.',
                '[Kata Benda (Perubahan/Penundaan/dll.)] + を余儀なくされる',
                'Bisa juga menjadi を余儀なくさせる (memaksa pihak lain untuk...).',
                [
                    ['jepang' => '原材料の高騰により、値上げを余儀なくされた。', 'romaji' => 'Genzairyou no koutou ni yori, neage woyoginakusareta.', 'arti' => 'Akibat lonjakan bahan baku, mereka terpaksa menaikkan harga.'],
                    ['jepang' => 'システム障害で業務の中断を余儀なくされた。', 'romaji' => 'Shisutemu shougai de gyoumu no chuudan woyoginakusareta.', 'arti' => 'Akibat gangguan sistem, operasional terpaksa dihentikan sementara.'],
                ],
                [
                    ['pertanyaan' => '洪水の影響で、工場は一時操業停止 [ ... ]。', 'pilihan' => ['を余儀なくされた', 'ならではだった', '極まりなかった', 'をもってした'], 'jawaban_benar' => 0, 'penjelasan' => 'Keadaan eksternal (banjir) memaksa pabrik berhenti beroperasi (を余儀なくされた).'],
                ]
            ),
            $make(
                'ともなると', 'tomonaruto', 'N1',
                'Begitu mencapai tingkat/posisi X ("kalau sudah selevel...")',
                'Menyatakan bahwa ketika sudah mencapai posisi, usia, atau skala tertentu, wajar jika muncul konsekuensi tertentu.',
                'Dapat digunakan sebagai ともなると atau ともなれば.',
                '[Kata Benda / Verba Kamus] + ともなると (ともなれば)',
                'Menyiratkan kesan "sudah di level tinggi/penting".',
                [
                    ['jepang' => '部長ともなると、責任の重さが全く違う。', 'romaji' => 'Buchou tomonaruto, sekinin no omosa ga mattaku chigau.', 'arti' => 'Kalau sudah menjabat Kepala Bagian, berat tanggung jawabnya sangat berbeda.'],
                    ['jepang' => 'JLPT N1ともなると、高度な読解力が必要になる。', 'romaji' => 'JLPT N1 tomonaruto, koudo na dokkairyoku ga hitsuyou ni naru.', 'arti' => 'Jika sudah level JLPT N1, diperlukan kemampuan membaca tingkat tinggi.'],
                ],
                [
                    ['pertanyaan' => '冬 [ ... ]、この地域は毎日雪が降り続く。', 'pilihan' => ['ともなると', 'を余儀なくされる', 'ごとき', 'だに'], 'jawaban_benar' => 0, 'penjelasan' => 'Menandai tibanya fase/musim dingin yang membawa konsekuensi alami.'],
                ]
            ),
            $make(
                '極まりない', 'kiwamarinai', 'N1',
                'Amat sangat / Tidak ada batasnya ("sangat... sekali")',
                'Menekankan tingkat sifat hingga titik paling ekstrem.',
                'Menempel pada akar kata sifat-na (seperti 失礼極まりない, 危険極まりない, 遺憾極まりない). Biasanya bernada emosi kuat atau kritis.',
                '[Adj-na stem] + 極まりない / 極まる',
                'Sangat formal dan sering muncul dalam editorial atau pernyataan resmi.',
                [
                    ['jepang' => '約束を無断で破るとは、失礼極まりない。', 'romaji' => 'Yakusoku o mudan de yaburu towa, shitsurei kiwamarinai.', 'arti' => 'Melanggar janji tanpa kabar benar-benar sangat tidak sopan.'],
                    ['jepang' => '安全装置を外して作業するのは危険極まりない。', 'romaji' => 'Anzen souchi o hazushite sagyou suru no wa kiken kiwamarinai.', 'arti' => 'Bekerja dengan melepas alat pengaman amat sangat berbahaya.'],
                ],
                [
                    ['pertanyaan' => '個人情報の管理が甘いのは、無責任 [ ... ]。', 'pilihan' => ['極まりない', 'ならでは', 'をもって', 'にあって'], 'jawaban_benar' => 0, 'penjelasan' => 'Adj-na stem (無責任) + 極まりない menyatakan "sangat tidak bertanggung jawab".'],
                ]
            ),
            $make(
                'ごとき', 'gotoki', 'N1',
                'Seperti / Sejenis (merendah atau meremehkan)',
                'Menunjukkan perbandingan ("seperti...") atau merendahkan diri/pihak lain ("orang seperti saya").',
                'Bentuk sastra klasik dari のような. Dipakai saat merendah (私ごときが) atau mengkritik keras.',
                '[Kata Benda + (の)] + ごとき [KB] / ごとく',
                'Dalam bahasa bisnis lisan modern jarang dipakai kecuali ungkapan merendah tingkat tinggi.',
                [
                    ['jepang' => '私ごときが意見を述べるのは恐縮ですが、一言申し上げます。', 'romaji' => 'Watashi gotoki ga iken o noberu no wa kyoushuku desu ga, hitokoto moushiagemasu.', 'arti' => 'Sungguh lancang orang seperti saya berpendapat, namun izinkan saya menyampaikan sepatah kata.'],
                    ['jepang' => '光陰矢のごとく過ぎ去っていく。', 'romaji' => 'Kouin ya no gotoku sugisatte iku.', 'arti' => 'Waktu berlalu bagaikan anak panah.'],
                ],
                [
                    ['pertanyaan' => '新人の私 [ ... ] にこのような大役をお任せいただき感謝いたします。', 'pilihan' => ['ごとき', 'ならでは', 'ともなると', '極まりない'], 'jawaban_benar' => 0, 'penjelasan' => 'ごとき digunakan untuk merendahkan diri secara formal.'],
                ]
            ),
            $make(
                'だに', 'dani', 'N1',
                'Bahkan sekadar ... pun tidak ("jangankan / bahkan membayangkan pun")',
                'Bentuk sastra kuno dari さえ yang berpasangan dengan kata kerja berpikir/membayangkan.',
                'Hampir selalu dipakai dengan kata kerja seperti 想像する (membayangkan), 夢見る (bermimpi), 考える (berpikir) dalam bentuk negatif.',
                '[Verba Kamus / KB] + だに + [Negatif]',
                'Contoh paling populer: 想像だにしなかった ("tidak pernah terbayangkan sedikit pun").',
                [
                    ['jepang' => '自分が日本で働くことになるとは、当時は想像だにしなかった。', 'romaji' => 'Jibun ga Nihon de hataraku koto ni naru towa, touji wa souzou dani shinakatta.', 'arti' => 'Saat itu saya tidak pernah membayangkan sedikit pun akan bekerja di Jepang.'],
                    ['jepang' => 'その悲惨な光景は思い出すだに恐ろしい。', 'romaji' => 'Sono hisan na koukei wa omoidasu dani osoroshii.', 'arti' => 'Pemandangan tragis itu bahkan sekadar mengingatnya saja sudah mengerikan.'],
                ],
                [
                    ['pertanyaan' => 'こんな大成功を収めるとは、夢 [ ... ] 見なかった。', 'pilihan' => ['だに', 'ごとく', 'ならでは', 'をもって'], 'jawaban_benar' => 0, 'penjelasan' => '夢だに見なかった adalah ungkapan baku N1 ("tidak pernah bermimpi sedikit pun").'],
                ]
            ),
        ];

        $urutan = 16;
        foreach ($extra as $p) {
            $contohList = $p['contoh'];
            $firstContoh = $contohList[0];

            $this->db->table('partikel')->insert([
                'partikel'            => $p['partikel'],
                'romaji'              => $p['romaji'],
                'jlpt_level'          => $p['jlpt_level'],
                'kategori'            => $p['kategori'],
                'cara_baca'           => $p['cara_baca'],
                'fungsi'              => $p['fungsi'],
                'contoh_kalimat'      => $firstContoh['jepang'],
                'arti_kalimat'        => $firstContoh['arti'],
                'penjelasan'          => $p['penjelasan'],
                'penjelasan_mendalam' => $p['penjelasan_mendalam'],
                'urutan'              => $urutan++,
                'pattern'             => $p['pattern'],
                'fungsi_pola'         => json_encode($p['fungsi_pola'], JSON_UNESCAPED_UNICODE),
                'perbandingan'        => json_encode($p['perbandingan'], JSON_UNESCAPED_UNICODE),
                'kesalahan_umum'      => json_encode($p['kesalahan_umum'], JSON_UNESCAPED_UNICODE),
                'examples'            => json_encode($contohList, JSON_UNESCAPED_UNICODE),
                'notes'               => $p['notes'],
            ]);

            $partikelId = $this->db->insertID();

            $contohRows = [];
            foreach ($contohList as $idx => $c) {
                $contohRows[] = [
                    'partikel_id' => $partikelId,
                    'jepang'      => $c['jepang'],
                    'romaji'      => $c['romaji'],
                    'arti'        => $c['arti'],
                    'catatan'     => $c['catatan'] ?? null,
                    'urutan'      => $idx + 1,
                ];
            }
            if ($contohRows !== []) {
                $this->db->table('partikel_contoh')->insertBatch($contohRows);
            }

            $latihanRows = [];
            foreach ($p['latihan'] as $idx => $q) {
                $latihanRows[] = [
                    'partikel_id'   => $partikelId,
                    'pertanyaan'    => $q['pertanyaan'],
                    'pilihan'       => json_encode($q['pilihan'], JSON_UNESCAPED_UNICODE),
                    'jawaban_benar' => $q['jawaban_benar'],
                    'penjelasan'    => $q['penjelasan'],
                    'urutan'        => $idx + 1,
                ];
            }
            if ($latihanRows !== []) {
                $this->db->table('partikel_latihan')->insertBatch($latihanRows);
            }
        }
    }
}
