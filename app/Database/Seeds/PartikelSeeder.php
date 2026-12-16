<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PartikelSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->query('SET NAMES utf8mb4');
        $this->db->query('SET FOREIGN_KEY_CHECKS=0');
        $this->db->table('partikel_latihan')->truncate();
        $this->db->table('partikel_contoh')->truncate();
        $this->db->table('partikel')->truncate();
        $this->db->query('SET FOREIGN_KEY_CHECKS=1');

        $particles = [
            [
                'partikel' => 'は',
                'romaji' => 'wa',
                'kategori' => 'Partikel Dasar JLPT N5',
                'cara_baca' => 'Ditulis dengan huruf hiragana は (ha), tetapi sebagai partikel selalu dibaca "wa".',
                'fungsi' => 'Penanda topik kalimat & kontras',
                'penjelasan' => 'Menandai topik utama yang sedang dibicarakan dalam kalimat.',
                'penjelasan_mendalam' => 'Partikel は (wa) berfungsi memperkenalkan topik pembicaraan—"mengenai X, begini keadaannya". Topik yang ditandai は bisa berupa subjek, objek, maupun keterangan waktu yang sudah diketahui oleh pembicara dan pendengar. Selain itu, は juga sering dipakai untuk membandingkan atau mengontraskan dua hal secara tersirat maupun langsung.',
                'pattern' => '[Topik] は [Keterangan / Predikat] です',
                'notes' => 'Jika topik sudah jelas dari konteks sebelumnya, orang Jepang sering menghilangkan "[Topik] は" seluruhnya.',
                'urutan' => 1,
                'fungsi_pola' => [
                    ['fungsi' => 'Memperkenalkan Topik Kalimat', 'pola' => '[Kata Benda] は [Predikat]', 'keterangan' => 'Menjelaskan siapa atau apa yang sedang dibahas ("Mengenai A...").'],
                    ['fungsi' => 'Menunjukkan Kontras / Perbandingan', 'pola' => '[A] は ... が、[B] は ...', 'keterangan' => 'Membandingkan dua hal yang berbeda, misalnya suka A tetapi tidak suka B.'],
                    ['fungsi' => 'Penegasan Waktu / Tempat Tertentu', 'pola' => '[Waktu/Tempat] + は / には / では', 'keterangan' => 'Menekankan waktu atau tempat sebagai fokus pembicaraan.'],
                ],
                'perbandingan' => [
                    [
                        'judul' => 'は (wa) vs が (ga)',
                        'penjelasan' => 'は menandai topik yang sudah dikenal atau penekanan ada pada informasi setelahnya. が menandai subjek baru atau menekankan pelaku/subjek sebelum が.',
                        'contoh_a' => '私は学生です。(Watashi wa gakusei desu.) — Fokus: status saya adalah pelajar.',
                        'contoh_b' => '私が学生です。(Watashi ga gakusei desu.) — Fokus: SAYALAH yang pelajar (bukan orang lain).',
                    ],
                ],
                'kesalahan_umum' => [
                    [
                        'salah' => '誰は先生ですか。(Dare wa sensei desu ka?)',
                        'benar' => '誰が先生ですか。(Dare ga sensei desu ka?)',
                        'alasan' => 'Kata tanya seperti だれ (siapa), なに (apa), どこ (mana) tidak boleh diikuti は; gunakan が.',
                    ],
                    [
                        'salah' => 'Membaca "Watashi ha gakusei desu."',
                        'benar' => 'Watashi wa gakusei desu.',
                        'alasan' => 'Huruf は sebagai partikel wajib dibaca "wa", bukan "ha".',
                    ],
                ],
                'contoh' => [
                    ['jepang' => '私はイフサンです。', 'romaji' => 'Watashi wa Ifusan desu.', 'arti' => 'Saya adalah Ihsan.', 'catatan' => 'Memperkenalkan diri dengan は sebagai topik.'],
                    ['jepang' => 'これは日本語の本です。', 'romaji' => 'Kore wa Nihongo no hon desu.', 'arti' => 'Ini adalah buku bahasa Jepang.', 'catatan' => 'これ menjadi topik yang dijelaskan.'],
                    ['jepang' => 'コーヒーは飲みますが、紅茶は飲みません。', 'romaji' => 'Koohii wa nomimasu ga, koucha wa nomimasen.', 'arti' => 'Saya minum kopi, tetapi tidak minum teh.', 'catatan' => 'Penggunaan は untuk mengontraskan dua benda.'],
                    ['jepang' => '今日はとても暑いです。', 'romaji' => 'Kyou wa totemo atsui desu.', 'arti' => 'Hari ini sangat panas.', 'catatan' => 'Waktu 今日 dijadikan topik kalimat.'],
                ],
                'latihan' => [
                    ['pertanyaan' => '私 [ ... ] 会社員です。(Watashi ... kaishain desu.)', 'pilihan' => ['は', 'が', 'を', 'に'], 'jawaban_benar' => 'は', 'penjelasan' => 'は digunakan untuk menandai topik kalimat "Saya adalah karyawan".'],
                    ['pertanyaan' => 'A: 誰 [ ... ] 来ましたか。 B: 田中さんが来ました。', 'pilihan' => ['は', 'が', 'も', 'へ'], 'jawaban_benar' => 'が', 'penjelasan' => 'Kata tanya 誰 (dare) tidak memakai は, melainkan が.'],
                    ['pertanyaan' => 'リンゴ [ ... ] 好きですが、バナナは嫌いです。', 'pilihan' => ['を', 'に', 'は', 'で'], 'jawaban_benar' => 'は', 'penjelasan' => 'は dipakai untuk mengontraskan dua hal (suka apel, tidak suka pisang).'],
                ],
            ],
            [
                'partikel' => 'が',
                'romaji' => 'ga',
                'kategori' => 'Partikel Dasar JLPT N5',
                'cara_baca' => 'Selalu dibaca "ga".',
                'fungsi' => 'Penanda subjek, keberadaan, & preferensi',
                'penjelasan' => 'Menandai subjek kalimat, informasi baru, atau objek dari kata sifat suka/bisa.',
                'penjelasan_mendalam' => 'Partikel が (ga) menandai subjek gramatikal secara langsung. Berbeda dengan は yang bersifat topik luas, が sangat penting untuk memperkenalkan informasi baru ("Ada kucing!"), menjawab kata tanya ("Siapa yang datang?"), serta mendampingi kata kerja/sifat tertentu seperti あります/います (ada), 好き (suka), 分かります (mengerti), dan できます (bisa).',
                'pattern' => '[Subjek] が [あります / います / 好きです / Kata Kerja]',
                'notes' => 'Dalam kalimat dengan 好き (suka) atau 上手 (pandai), hal yang disukai/dikuasai ditandai dengan が, bukan を.',
                'urutan' => 2,
                'fungsi_pola' => [
                    ['fungsi' => 'Menandai Keberadaan (Ada)', 'pola' => '[Tempat] に [Benda/Orang] が あります／います', 'keterangan' => 'Memperkenalkan benda mati (あります) atau makhluk hidup (います).'],
                    ['fungsi' => 'Objek Kemampuan, Kesukaan, & Keinginan', 'pola' => '[Orang] は [Hal] が 好き／上手／分かります', 'keterangan' => 'Kata sifat emosional dan kata kerja potensial memakai が.'],
                    ['fungsi' => 'Menjawab Kata Tanya Subjek', 'pola' => '[Kata Tanya] が ... / [Jawaban] が ...', 'keterangan' => 'Menegaskan siapa atau apa pelakunya.'],
                ],
                'perbandingan' => [
                    [
                        'judul' => 'が (ga) vs を (o/wo)',
                        'penjelasan' => 'を menandai objek tindakan langsung (makan nasi), sedangkan が menandai hal yang dirasakan/dimiliki/dimengerti.',
                        'contoh_a' => '日本語が分かります。(Nihongo ga wakarimasu.) — Mengerti bahasa Jepang (memakai が).',
                        'contoh_b' => '日本語を勉強します。(Nihongo o benkyou shimasu.) — Belajar bahasa Jepang (memakai を).',
                    ],
                ],
                'kesalahan_umum' => [
                    [
                        'salah' => '私は音楽を好きです。(Watashi wa ongaku o suki desu.)',
                        'benar' => '私は音楽が好きです。(Watashi wa ongaku ga suki desu.)',
                        'alasan' => '好き (suki) adalah kata sifat-na, sehingga hal yang disukai harus ditandai dengan が, bukan を.',
                    ],
                ],
                'contoh' => [
                    ['jepang' => '部屋に猫がいます。', 'romaji' => 'Heya ni neko ga imasu.', 'arti' => 'Di dalam kamar ada kucing.', 'catatan' => 'Keberadaan makhluk hidup menggunakan がいます.'],
                    ['jepang' => '私は日本語が少し分かります。', 'romaji' => 'Watashi wa Nihongo ga sukoshi wakarimasu.', 'arti' => 'Saya mengerti sedikit bahasa Jepang.', 'catatan' => 'Kata kerja 分かります selalu berpasangan dengan が.'],
                    ['jepang' => '田中さんは料理が上手です。', 'romaji' => 'Tanaka-san wa ryouri ga jouzu desu.', 'arti' => 'Tanaka pandai memasak.', 'catatan' => 'Menandai keahlian dengan が上手です.'],
                    ['jepang' => '雨が降っています。', 'romaji' => 'Ame ga futte imasu.', 'arti' => 'Hujan sedang turun.', 'catatan' => 'Fenomena alam yang terjadi spontan memakai が.'],
                ],
                'latihan' => [
                    ['pertanyaan' => '机の上に本 [ ... ] あります。', 'pilihan' => ['を', 'が', 'に', 'で'], 'jawaban_benar' => 'が', 'penjelasan' => 'Pola keberadaan benda memakai [Benda] が あります.'],
                    ['pertanyaan' => '私は日本料理 [ ... ] 好きです。', 'pilihan' => ['を', 'が', 'へ', 'と'], 'jawaban_benar' => 'が', 'penjelasan' => 'Kata sifat 好き (suka) berpasangan dengan partikel が.'],
                ],
            ],
            [
                'partikel' => 'を',
                'romaji' => 'wo',
                'kategori' => 'Partikel Dasar JLPT N5',
                'cara_baca' => 'Ditulis hiragana を (wo), tetapi dalam percakapan modern hampir selalu dibaca "o".',
                'fungsi' => 'Penanda objek langsung & lintasan gerak',
                'penjelasan' => 'Menandai benda yang dikenai langsung oleh kata kerja transitif.',
                'penjelasan_mendalam' => 'Partikel を (wo/o) adalah penanda objek langsung yang menerima tindakan dari kata kerja aktif (seperti makan, minum, membaca, membeli). Selain itu, pada kata kerja perpindahan tertentu seperti 歩きます (berjalan), 渡ります (menyeberang), dan 出ます (keluar), を juga menandai tempat yang dilalui atau ditinggalkan.',
                'pattern' => '[Objek] を [Kata Kerja Transitif]',
                'notes' => 'Huruf hiragana を hanya digunakan sebagai partikel dalam bahasa Jepang modern, tidak dipakai untuk menulis kosakata biasa.',
                'urutan' => 3,
                'fungsi_pola' => [
                    ['fungsi' => 'Objek Langsung Kata Kerja', 'pola' => '[Kata Benda] を [Kata Kerja]', 'keterangan' => 'Menunjukkan benda yang dimakan, diminum, dilihat, atau dibeli.'],
                    ['fungsi' => 'Tempat yang Dilalui / Ditinggalkan', 'pola' => '[Tempat] を 歩きます／出ます', 'keterangan' => 'Berjalan menyusuri taman, atau keluar dari rumah/stasiun.'],
                ],
                'perbandingan' => [
                    [
                        'judul' => 'を (o) vs で (de) pada Tempat',
                        'penjelasan' => 'で menandai lokasi aktivitas dilakukan, sedangkan を menandai jalur/tempat yang dilewati atau ditinggalkan oleh kata kerja gerak.',
                        'contoh_a' => '公園を散歩します。(Kouen o sanpo shimasu.) — Berjalan-jalan menyusuri taman.',
                        'contoh_b' => '公園で遊びます。(Kouen de asobimasu.) — Bermain di taman.',
                    ],
                ],
                'kesalahan_umum' => [
                    [
                        'salah' => '毎日水を飲みますが、テレビを見ます。(Salah pakai を dengan kata sifat/intransitif: 日本語を分かります)',
                        'benar' => '日本語が分かります。(Nihongo ga wakarimasu.)',
                        'alasan' => 'Jangan memakai を untuk 分かります, あります, atau 好きです karena kata-kata tersebut memakai が.',
                    ],
                ],
                'contoh' => [
                    ['jepang' => '毎朝ごはんを食べます。', 'romaji' => 'Maiasa gohan o tabemasu.', 'arti' => 'Setiap pagi saya makan nasi.', 'catatan' => 'Objek makanan ditandai dengan を.'],
                    ['jepang' => '図書館で本を読みます。', 'romaji' => 'Toshokan de hon o yomimasu.', 'arti' => 'Saya membaca buku di perpustakaan.', 'catatan' => '本 adalah objek dari 読みます.'],
                    ['jepang' => '駅で友達を待ちます。', 'romaji' => 'Eki de tomodachi o machimasu.', 'arti' => 'Saya menunggu teman di stasiun.', 'catatan' => 'Orang yang ditunggu juga memakai を.'],
                    ['jepang' => '朝七時に家を出ます。', 'romaji' => 'Asa shichiji ni ie o demasu.', 'arti' => 'Saya keluar dari rumah pukul tujuh pagi.', 'catatan' => 'を menandai titik yang ditinggalkan ( keluar rumah ).'],
                ],
                'latihan' => [
                    ['pertanyaan' => '私は毎日コーヒー [ ... ] 飲みます。', 'pilihan' => ['が', 'を', 'に', 'へ'], 'jawaban_benar' => 'を', 'penjelasan' => 'コーヒー adalah objek langsung dari kata kerja 飲みます (minum), sehingga memakai を.'],
                    ['pertanyaan' => 'スーパーでりんご [ ... ] 買いました。', 'pilihan' => ['を', 'で', 'と', 'から'], 'jawaban_benar' => 'を', 'penjelasan' => 'りんご adalah objek yang dibeli (買いました).'],
                ],
            ],
            [
                'partikel' => 'に',
                'romaji' => 'ni',
                'kategori' => 'Partikel Dasar JLPT N5',
                'cara_baca' => 'Selalu dibaca "ni".',
                'fungsi' => 'Tujuan, waktu spesifik, & keberadaan',
                'penjelasan' => 'Menandai titik tujuan perpindahan, waktu tertentu (jam/hari), serta lokasi keberadaan.',
                'penjelasan_mendalam' => 'Partikel に (ni) adalah salah satu partikel paling serbaguna di JLPT N5. Inti maknanya adalah menunjuk suatu "titik target" — baik titik di waktu (pukul 7, hari Senin), titik tujuan kedatangan (pergi ke sekolah), maupun titik keberadaan diam (ada di kamar).',
                'pattern' => '[Waktu] に / [Tujuan] に 行きます / [Tempat] に います',
                'notes' => 'Kata waktu relatif seperti 今日 (hari ini), 明日 (besok), 毎日 (setiap hari) TIDAK memakai に.',
                'urutan' => 4,
                'fungsi_pola' => [
                    ['fungsi' => 'Waktu Spesifik (Angka/Tanggal/Hari)', 'pola' => '[Jam / Tanggal] に [Kata Kerja]', 'keterangan' => 'Menunjuk waktu pasti terjadinya aktivitas.'],
                    ['fungsi' => 'Tujuan Perpindahan & Titik Tiba', 'pola' => '[Tempat] に 行きます／来ます／帰ります', 'keterangan' => 'Menekankan tempat tujuan akhir yang dicapai.'],
                    ['fungsi' => 'Lokasi Keberadaan (Statis)', 'pola' => '[Tempat] に [Orang/Benda] が います／あります', 'keterangan' => 'Menunjukkan posisi diam seseorang atau benda.'],
                    ['fungsi' => 'Penerima Tindakan (Kepada)', 'pola' => '[Orang] に あげます／会います／電話します', 'keterangan' => 'Menunjukkan orang yang menerima pemberian atau ditemui.'],
                ],
                'perbandingan' => [
                    [
                        'judul' => 'に (ni) vs で (de) untuk Tempat',
                        'penjelasan' => 'に dipakai untuk keberadaan statis (ada/tinggal) atau tujuan masuk, sedangkan で dipakai untuk tempat berlangsungnya aktivitas.',
                        'contoh_a' => '東京に住んでいます。(Toukyou ni sunde imasu.) — Tinggal di Tokyo (statis = に).',
                        'contoh_b' => '東京で働いています。(Toukyou de hataraite imasu.) — Bekerja di Tokyo (aktivitas = で).',
                    ],
                    [
                        'judul' => 'に (ni) vs へ (e) untuk Tujuan',
                        'penjelasan' => 'Keduanya bisa dipakai dengan 行きます/来ます/帰ります. に menekankan titik tujuan tiba, sedangkan へ menekankan arah perjalanan.',
                        'contoh_a' => '学校に行きます。(Gakkou ni ikimasu.) — Pergi ke sekolah (tujuan akhir).',
                        'contoh_b' => '学校へ行きます。(Gakkou e ikimasu.) — Pergi menuju sekolah (arah).',
                    ],
                ],
                'kesalahan_umum' => [
                    [
                        'salah' => '明日に日本へ行きます。(Ashita ni Nihon e ikimasu.)',
                        'benar' => '明日日本へ行きます。(Ashita Nihon e ikimasu.)',
                        'alasan' => 'Kata waktu relatif seperti 明日 (besok), 今日 (hari ini), 昨日 (kemarin) tidak boleh diberi に.',
                    ],
                ],
                'contoh' => [
                    ['jepang' => '毎朝六時に起きます。', 'romaji' => 'Maiasa rokuji ni okimasu.', 'arti' => 'Setiap pagi saya bangun pukul enam.', 'catatan' => 'に menandai waktu spesifik (jam 6).'],
                    ['jepang' => '来月日本に行きます。', 'romaji' => 'Raigetsu Nihon ni ikimasu.', 'arti' => 'Bulan depan saya pergi ke Jepang.', 'catatan' => '日本 adalah tujuan perpindahan, sedangkan 来月 tanpa に.'],
                    ['jepang' => '駅前に銀行があります。', 'romaji' => 'Ekimae ni ginkou ga arimasu.', 'arti' => 'Di depan stasiun ada bank.', 'catatan' => 'Keberadaan statis bangunan memakai にあります.'],
                    ['jepang' => '友達にプレゼントをあげました。', 'romaji' => 'Tomodachi ni purezento o agemashita.', 'arti' => 'Saya memberi hadiah kepada teman.', 'catatan' => '友達 sebagai penerima ditandai dengan に.'],
                ],
                'latihan' => [
                    ['pertanyaan' => '日曜日の午前九時 [ ... ] 会いましょう。', 'pilihan' => ['を', 'に', 'で', 'は'], 'jawaban_benar' => 'に', 'penjelasan' => 'Waktu spesifik (pukul 9) memakai partikel に.'],
                    ['pertanyaan' => '庭 [ ... ] きれいな花があります。', 'pilihan' => ['を', 'へ', 'に', 'で'], 'jawaban_benar' => 'に', 'penjelasan' => 'Menyatakan keberadaan benda (花があります) menggunakan に.'],
                    ['pertanyaan' => '今日 [ ... ] 病院へ行きます。(Pilih yang tepat)', 'pilihan' => ['に', 'は', 'を', '(tanpa partikel / は)'], 'jawaban_benar' => '(tanpa partikel / は)', 'penjelasan' => '今日 adalah waktu relatif sehingga tidak boleh memakai に; bisa tanpa partikel atau pakai は.'],
                ],
            ],
            [
                'partikel' => 'で',
                'romaji' => 'de',
                'kategori' => 'Partikel Dasar JLPT N5',
                'cara_baca' => 'Selalu dibaca "de".',
                'fungsi' => 'Tempat aktivitas, alat, & cara',
                'penjelasan' => 'Menandai lokasi berlangsungnya aksi, serta alat, bahasa, atau sarana yang digunakan.',
                'penjelasan_mendalam' => 'Partikel で (de) menunjukkan "tempat terjadinya suatu aksi" serta "sarana/alat/bahan/bahasa" yang dipakai untuk melakukan aksi tersebut. Jika kata kerjanya berupa aktivitas aktif (makan, belajar, bekerja, bermain), lokasinya selalu memakai で.',
                'pattern' => '[Tempat] で [Aktivitas] / [Alat/Transportasi] で [Kata Kerja]',
                'notes' => 'Jika pergi dengan berjalan kaki, gunakan 歩いて (aruite) tanpa で, bukan 歩いで.',
                'urutan' => 5,
                'fungsi_pola' => [
                    ['fungsi' => 'Lokasi Aktivitas', 'pola' => '[Tempat] で [Kata Kerja Aksi]', 'keterangan' => 'Tempat di mana suatu kegiatan dilakukan.'],
                    ['fungsi' => 'Alat, Transportasi, & Bahasa', 'pola' => '[Alat / Kendaraan / Bahasa] で [Kata Kerja]', 'keterangan' => 'Makan dengan sumpit, pergi dengan kereta, bicara dalam bahasa Jepang.'],
                    ['fungsi' => 'Batas Jumlah / Harga / Durasi', 'pola' => '[Angka/Orang] で ...', 'keterangan' => 'Misalnya: 一人で (sendirian), 三つで五百円 (3 buah 500 yen).'],
                ],
                'perbandingan' => [
                    [
                        'judul' => 'で (de) vs に (ni)',
                        'penjelasan' => 'で dipakai jika ada aksi/kegiatan di tempat itu. に dipakai jika hanya menyatakan keberadaan diam.',
                        'contoh_a' => '図書館で勉強します。(Toshokan de benkyou shimasu.) — Belajar di perpustakaan (aksi).',
                        'contoh_b' => '図書館に本があります。(Toshokan ni hon ga arimasu.) — Ada buku di perpustakaan (keberadaan).',
                    ],
                ],
                'kesalahan_umum' => [
                    [
                        'salah' => '学校に日本語を勉強します。(Gakkou ni Nihongo o benkyou shimasu.)',
                        'benar' => '学校で日本語を勉強します。(Gakkou de Nihongo o benkyou shimasu.)',
                        'alasan' => '勉強します (belajar) adalah aktivitas aktif, sehingga tempatnya wajib memakai で, bukan に.',
                    ],
                ],
                'contoh' => [
                    ['jepang' => '家で日本語を勉強します。', 'romaji' => 'Ie de Nihongo o benkyou shimasu.', 'arti' => 'Saya belajar bahasa Jepang di rumah.', 'catatan' => 'で menandai tempat kegiatan belajar.'],
                    ['jepang' => '電車で会社へ行きます。', 'romaji' => 'Densha de kaisha e ikimasu.', 'arti' => 'Saya pergi ke kantor naik kereta.', 'catatan' => 'で menandai alat transportasi.'],
                    ['jepang' => 'はしでごはんを食べます。', 'romaji' => 'Hashi de gohan o tabemasu.', 'arti' => 'Saya makan nasi menggunakan sumpit.', 'catatan' => 'で menandai alat makan.'],
                    ['jepang' => '日本語で話しましょう。', 'romaji' => 'Nihongo de hanashimashou.', 'arti' => 'Mari berbicara dalam bahasa Jepang.', 'catatan' => 'で menandai bahasa yang digunakan.'],
                ],
                'latihan' => [
                    ['pertanyaan' => 'レストラン [ ... ] 昼ごはんを食べました。', 'pilihan' => ['に', 'で', 'を', 'へ'], 'jawaban_benar' => 'で', 'penjelasan' => 'Makan siang adalah aktivitas yang dilakukan di restoran, jadi memakai で.'],
                    ['pertanyaan' => 'ペン [ ... ] 名前を書いてください。', 'pilihan' => ['を', 'に', 'で', 'が'], 'jawaban_benar' => 'で', 'penjelasan' => 'ペン (pulpen) adalah alat untuk menulis, sehingga memakai で.'],
                ],
            ],
            [
                'partikel' => 'へ',
                'romaji' => 'e',
                'kategori' => 'Partikel Dasar JLPT N5',
                'cara_baca' => 'Ditulis dengan huruf hiragana へ (he), tetapi sebagai partikel selalu dibaca "e".',
                'fungsi' => 'Penanda arah tujuan perjalanan',
                'penjelasan' => 'Menunjukkan arah menuju suatu tempat pada kata kerja perpindahan.',
                'penjelasan_mendalam' => 'Partikel へ (e) digunakan bersama kata kerja perpindahan seperti 行きます (pergi), 来ます (datang), dan 帰ります (pulang). Fokus utamanya adalah "arah gerak" menuju tempat tersebut, sehingga sering terasa lebih halus atau puitis (misalnya pada ucapan selamat datang: 日本へようこそ).',
                'pattern' => '[Tempat] へ [行きます / 来ます / 帰ります]',
                'notes' => 'へ tidak pernah digunakan untuk waktu atau lokasi keberadaan diam (hanya に yang bisa).',
                'urutan' => 6,
                'fungsi_pola' => [
                    ['fungsi' => 'Arah Perpindahan', 'pola' => '[Tempat] へ 行きます／来ます／帰ります', 'keterangan' => 'Menunjukkan arah tujuan perjalanan.'],
                    ['fungsi' => 'Gabungan dengan の (Menuju...)', 'pola' => '[Tempat] への [Kata Benda]', 'keterangan' => 'Misalnya: 日本への手紙 (surat ke Jepang), 成功への道 (jalan menuju sukses).'],
                ],
                'perbandingan' => [
                    [
                        'judul' => 'へ (e) vs に (ni)',
                        'penjelasan' => 'Untuk kata kerja pergi/datang/pulang, keduanya benar. へ menekankan arah gerak, sedangkan に menekankan titik tujuan.',
                        'contoh_a' => '日本へようこそ！(Nihon e youkoso!) — Selamat datang ke Jepang! (selalu memakai へ).',
                        'contoh_b' => '七時に会社に着きます。(Shichiji ni kaisha ni tsukimasu.) — Tiba di kantor jam 7 (memakai に).',
                    ],
                ],
                'kesalahan_umum' => [
                    [
                        'salah' => 'Membaca "Gakkou he ikimasu."',
                        'benar' => 'Gakkou e ikimasu.',
                        'alasan' => 'Sebagai partikel arah, huruf へ wajib dibaca "e", bukan "he".',
                    ],
                ],
                'contoh' => [
                    ['jepang' => '来年日本へ行きます。', 'romaji' => 'Rainen Nihon e ikimasu.', 'arti' => 'Tahun depan saya pergi ke Jepang.', 'catatan' => 'へ menandai arah tujuan perjalanan.'],
                    ['jepang' => '夏休みに国へ帰ります。', 'romaji' => 'Natsuyasumi ni kuni e kaerimasu.', 'arti' => 'Pada liburan musim panas saya pulang ke negara asal.', 'catatan' => '国へ帰ります berarti pulang menuju tanah air.'],
                    ['jepang' => 'こちらへどうぞ。', 'romaji' => 'Kochira e douzo.', 'arti' => 'Silakan ke sebelah sini.', 'catatan' => 'Ungkapan sopan mengarahkan tamu.'],
                ],
                'latihan' => [
                    ['pertanyaan' => '明日、友達と京都 [ ... ] 行きます。', 'pilihan' => ['で', 'を', 'へ', 'が'], 'jawaban_benar' => 'へ', 'penjelasan' => 'へ menunjukkan arah tujuan perjalanan menuju Kyoto bersama 行きます.'],
                    ['pertanyaan' => '日本 [ ... ] ようこそ！', 'pilihan' => ['へ', 'で', 'を', 'が'], 'jawaban_benar' => 'へ', 'penjelasan' => 'Ungkapan standar selamat datang memakai partikel へ.'],
                ],
            ],
            [
                'partikel' => 'の',
                'romaji' => 'no',
                'kategori' => 'Partikel Dasar JLPT N5',
                'cara_baca' => 'Selalu dibaca "no".',
                'fungsi' => 'Kepemilikan & penghubung kata benda',
                'penjelasan' => 'Menghubungkan dua kata benda untuk menyatakan kepemilikan, asal, bahan, atau keterangan.',
                'penjelasan_mendalam' => 'Partikel の (no) berfungsi sebagai perekat antara dua kata benda (KB1 の KB2), di mana KB1 menerangkan KB2. Hubungannya bisa berupa kepemilikan (buku saya), asal/afiliasi (guru sekolah), isi/topik (buku bahasa Jepang), maupun pengganti kata benda yang sudah disebutkan sebelumnya (yang berwarna merah).',
                'pattern' => '[Kata Benda 1] の [Kata Benda 2]',
                'notes' => 'Jangan menyisipkan の di antara kata sifat-i (misal: 大きい本, bukan 大きいの本).',
                'urutan' => 7,
                'fungsi_pola' => [
                    ['fungsi' => 'Kepemilikan', 'pola' => '[Pemilik] の [Benda]', 'keterangan' => '私の本 = buku milik saya.'],
                    ['fungsi' => 'Keterangan Isi, Asal, atau Posisi', 'pola' => '[Keterangan] の [Kata Benda]', 'keterangan' => '日本語の先生 (guru bahasa Jepang), 机の上 (atas meja).'],
                    ['fungsi' => 'Pengganti Kata Benda ("Yang ...")', 'pola' => '[Kata Sifat / Pemilik] の', 'keterangan' => '赤いのが欲しい (Saya mau yang merah).'],
                ],
                'perbandingan' => [
                    [
                        'judul' => 'Kata Benda + の vs Kata Sifat-na + な',
                        'penjelasan' => 'Penghubung antar kata benda memakai の, sedangkan kata sifat-na memakai な sebelum kata benda.',
                        'contoh_a' => '日本の車 (Nihon no kuruma) — Mobil buatan Jepang (kata benda + の).',
                        'contoh_b' => 'きれいな花 (kirei na hana) — Bunga yang indah (kata sifat-na + な).',
                    ],
                ],
                'kesalahan_umum' => [
                    [
                        'salah' => '大きいのかばん (Ookii no kaban)',
                        'benar' => '大きいかばん (Ookii kaban)',
                        'alasan' => '大きい adalah kata sifat-i, sehingga langsung menempel pada kata benda tanpa の.',
                    ],
                ],
                'contoh' => [
                    ['jepang' => 'これは私の本です。', 'romaji' => 'Kore wa watashi no hon desu.', 'arti' => 'Ini adalah buku saya.', 'catatan' => 'Menyatakan kepemilikan.'],
                    ['jepang' => '田中さんは東京大学の先生です。', 'romaji' => 'Tanaka-san wa Toukyou Daigaku no sensei desu.', 'arti' => 'Tanaka adalah dosen Universitas Tokyo.', 'catatan' => 'Menyatakan afiliasi tempat kerja.'],
                    ['jepang' => 'かばんの中に財布があります。', 'romaji' => 'Kaban no naka ni saifu ga arimasu.', 'arti' => 'Di dalam tas ada dompet.', 'catatan' => 'Menghubungkan benda dengan kata posisi (中).'],
                    ['jepang' => 'その青いのはいくらですか。', 'romaji' => 'Sono aoi no wa ikura desu ka?', 'arti' => 'Yang berwarna biru itu berapa harganya?', 'catatan' => 'の menggantikan kata benda yang sudah dipahami.'],
                ],
                'latihan' => [
                    ['pertanyaan' => 'あれは山田さん [ ... ] 車です。', 'pilihan' => ['は', 'の', 'を', 'に'], 'jawaban_benar' => 'の', 'penjelasan' => 'の menghubungkan pemilik (山田さん) dengan bendanya (車).'],
                    ['pertanyaan' => '机 [ ... ] 上にスマホがあります。', 'pilihan' => ['の', 'で', 'に', 'と'], 'jawaban_benar' => 'の', 'penjelasan' => 'Posisi benda memakai pola [Benda] の [Posisi].'],
                ],
            ],
            [
                'partikel' => 'も',
                'romaji' => 'mo',
                'kategori' => 'Partikel Dasar JLPT N5',
                'cara_baca' => 'Selalu dibaca "mo".',
                'fungsi' => 'Penanda "juga" / "pun" / penegasan',
                'penjelasan' => 'Menggantikan は, が, atau を untuk menyatakan kesamaan ("juga"), atau "tidak ... sama sekali" pada kalimat negatif.',
                'penjelasan_mendalam' => 'Partikel も (mo) berarti "juga" ketika pembicara menyatakan bahwa hal yang sama berlaku untuk subjek atau objek lain. Dalam kalimat negatif bersama kata tanya (誰も〜ません, 何も〜ません), も berubah makna menjadi "tidak seorang pun" atau "tidak ada apa pun".',
                'pattern' => '[Subjek/Objek] も [Predikat sama]',
                'notes' => 'も menggantikan は, が, dan を (jangan menulis はも atau をも). Namun bisa digabung di belakang に/で/へ (にも, でも, へも).',
                'urutan' => 8,
                'fungsi_pola' => [
                    ['fungsi' => 'Menyatakan "Juga"', 'pola' => '[A] は ... です。[B] も ... です。', 'keterangan' => 'Menunjukkan B memiliki kondisi yang sama dengan A.'],
                    ['fungsi' => 'Keduanya / Baik A maupun B', 'pola' => '[A] も [B] も', 'keterangan' => 'パンもごはんも好きです (Suka roti maupun nasi).'],
                    ['fungsi' => 'Penegasan Negatif Total', 'pola' => '[Kata Tanya] も ～ません', 'keterangan' => '何も食べません (Tidak makan apa-apa).'],
                ],
                'perbandingan' => [
                    [
                        'judul' => 'も (mo) vs は (wa)',
                        'penjelasan' => 'は dipakai untuk topik pertama atau kontras yang berbeda; も dipakai untuk menambahkan hal yang sama.',
                        'contoh_a' => '私は学生です。妹も学生です。(Watashi wa gakusei desu. Imouto mo gakusei desu.)',
                        'contoh_b' => '私は学生ですが、妹は高校生です。(Kontras berbeda memakai は).',
                    ],
                ],
                'kesalahan_umum' => [
                    [
                        'salah' => '私もも行きます / 私はも行きます。',
                        'benar' => '私も行きます。(Watashi mo ikimasu.)',
                        'alasan' => 'も menggantikan は, が, dan を sepenuhnya; tidak boleh digabung menjadi はも atau がも.',
                    ],
                ],
                'contoh' => [
                    ['jepang' => '私も日本へ行きます。', 'romaji' => 'Watashi mo Nihon e ikimasu.', 'arti' => 'Saya juga pergi ke Jepang.', 'catatan' => 'も menggantikan は untuk arti "juga".'],
                    ['jepang' => '昨日も今日も雨が降りました。', 'romaji' => 'Kinou mo kyou mo ame ga furimashita.', 'arti' => 'Baik kemarin maupun hari ini turun hujan.', 'catatan' => 'Menghubungkan dua hal yang sama.'],
                    ['jepang' => '部屋には誰もいません。', 'romaji' => 'Heya ni wa dare mo imasen.', 'arti' => 'Di kamar tidak ada siapa-siapa.', 'catatan' => 'Kata tanya 誰 + も + negatif.'],
                ],
                'latihan' => [
                    ['pertanyaan' => 'アリさんはインドネシア人です。ブディさん [ ... ] インドネシア人です。', 'pilihan' => ['は', 'も', 'が', 'と'], 'jawaban_benar' => 'も', 'penjelasan' => 'Karena statusnya sama dengan Ari, gunakan も ("juga").'],
                    ['pertanyaan' => '冷蔵庫の中に何 [ ... ] ありません。', 'pilihan' => ['が', 'を', 'も', 'は'], 'jawaban_benar' => 'も', 'penjelasan' => 'Pola kalimat negatif total memakai [Kata Tanya] + も + ありません.'],
                ],
            ],
            [
                'partikel' => 'と',
                'romaji' => 'to',
                'kategori' => 'Partikel Dasar JLPT N5',
                'cara_baca' => 'Selalu dibaca "to".',
                'fungsi' => 'Menghubungkan daftar lengkap ("dan") & "bersama"',
                'penjelasan' => 'Menyebutkan semua kata benda secara lengkap ("A dan B"), atau menandai teman melakukan aktivitas ("bersama").',
                'penjelasan_mendalam' => 'Partikel と (to) memiliki dua peran utama di tingkat dasar: (1) sebagai kata hubung "dan" untuk daftar benda yang lengkap (hanya item yang disebut saja), dan (2) menyatakan partner/rekan dalam melakukan tindakan ("bersama seseorang"). Selain itu, と juga dipakai untuk mengutip ucapan atau pikiran (〜と言います).',
                'pattern' => '[A] と [B] / [Orang] と [Kata Kerja]',
                'notes' => 'Jika daftar benda hanya sebagian contoh saja (dan lain-lain), gunakan や, bukan と.',
                'urutan' => 9,
                'fungsi_pola' => [
                    ['fungsi' => 'Menghubungkan Semua Kata Benda ("dan")', 'pola' => '[KB1] と [KB2]', 'keterangan' => 'Daftar bersifat lengkap/tertutup.'],
                    ['fungsi' => 'Melakukan Sesuatu Bersama ("bersama")', 'pola' => '[Orang] と [Kata Kerja]', 'keterangan' => 'Pergi, makan, atau berbicara bersama seseorang.'],
                ],
                'perbandingan' => [
                    [
                        'judul' => 'と (to) vs や (ya)',
                        'penjelasan' => 'と menyebutkan seluruh benda yang ada (A dan B saja). や menyebutkan sebagian sebagai contoh (A, B, dan lain-lain).',
                        'contoh_a' => '机の上に本とペンがあります。(Hanya ada buku dan pulpen.)',
                        'contoh_b' => '机の上に本やペンなどがあります。(Ada buku, pulpen, dll.)',
                    ],
                ],
                'kesalahan_umum' => [
                    [
                        'salah' => '食べるといく (menghubungkan dua kata kerja dengan と)',
                        'benar' => '食べて、行きます (memakai bentuk -te)',
                        'alasan' => 'と hanya menghubungkan kata benda (nomina), bukan kata kerja atau kata sifat.',
                    ],
                ],
                'contoh' => [
                    ['jepang' => '友達と映画を見ます。', 'romaji' => 'Tomodachi to eiga o mimasu.', 'arti' => 'Saya menonton film bersama teman.', 'catatan' => 'と berarti "bersama".'],
                    ['jepang' => 'パンと卵を買いました。', 'romaji' => 'Pan to tamago o kaimashita.', 'arti' => 'Saya membeli roti dan telur.', 'catatan' => 'Daftar lengkap barang yang dibeli.'],
                    ['jepang' => '家族と日本に住んでいます。', 'romaji' => 'Kazoku to Nihon ni sunde imasu.', 'arti' => 'Saya tinggal di Jepang bersama keluarga.', 'catatan' => 'Menyatakan tinggal bersama keluarga.'],
                ],
                'latihan' => [
                    ['pertanyaan' => '日曜日、妹 [ ... ] 買い物に行きます。', 'pilihan' => ['を', 'と', 'に', 'で'], 'jawaban_benar' => 'と', 'penjelasan' => 'と menandai partner ("bersama adik perempuan").'],
                    ['pertanyaan' => '朝ごはんはパン [ ... ] 牛乳だけです。', 'pilihan' => ['と', 'や', 'も', 'へ'], 'jawaban_benar' => 'と', 'penjelasan' => 'Karena ada だけ (hanya), daftar bersifat lengkap sehingga memakai と.'],
                ],
            ],
            [
                'partikel' => 'か',
                'romaji' => 'ka',
                'kategori' => 'Partikel Dasar JLPT N5',
                'cara_baca' => 'Selalu dibaca "ka".',
                'fungsi' => 'Penanda kalimat tanya & pilihan ("atau")',
                'penjelasan' => 'Diletakkan di akhir kalimat untuk membentuk pertanyaan, atau di antara dua kata benda untuk arti "atau".',
                'penjelasan_mendalam' => 'Partikel か (ka) di akhir kalimat sopan (desu/masu) berfungsi seperti tanda tanya (?). Karena か sudah menandai pertanyaan, kalimat bahasa Jepang yang diakhiri か sebenarnya tidak wajib memakai tanda tanya dalam tulisan resmi. Selain itu, "[A] か [B]" berarti "A atau B".',
                'pattern' => '[Kalimat] か / [A] か [B]',
                'notes' => 'Dalam percakapan kasual bersama teman dekat, か sering dihilangkan dan diganti intonasi naik saja.',
                'urutan' => 10,
                'fungsi_pola' => [
                    ['fungsi' => 'Membentuk Kalimat Tanya', 'pola' => '[Kalimat です / ます] か', 'keterangan' => 'Mengubah pernyataan sopan menjadi pertanyaan.'],
                    ['fungsi' => 'Menyatakan Pilihan ("atau")', 'pola' => '[Kata Benda 1] か [Kata Benda 2]', 'keterangan' => 'コーヒーかお茶 (kopi atau teh).'],
                ],
                'perbandingan' => [
                    [
                        'judul' => 'か (ka) vs と (to)',
                        'penjelasan' => 'か di antara kata benda berarti pilihan ("atau"), sedangkan と berarti gabungan ("dan").',
                        'contoh_a' => 'バスか電車で行きます。(Basu ka densha de ikimasu.) — Naik bus ATAU kereta.',
                        'contoh_b' => 'バスと電車で行きます。(Basu to densha de ikimasu.) — Naik bus DAN kereta.',
                    ],
                ],
                'kesalahan_umum' => [
                    [
                        'salah' => 'どこですか？(dalam gaya kasual: どこだか？)',
                        'benar' => 'どこですか / どこ？ (kasual)',
                        'alasan' => 'Jangan menempelkan か langsung setelah bentuk kasual だ.',
                    ],
                ],
                'contoh' => [
                    ['jepang' => 'これは何ですか。', 'romaji' => 'Kore wa nan desu ka?', 'arti' => 'Ini apa?', 'catatan' => 'Kalimat tanya dasar dengan か di akhir.'],
                    ['jepang' => '明日学校へ行きますか。', 'romaji' => 'Ashita gakkou e ikimasu ka?', 'arti' => 'Apakah besok kamu pergi ke sekolah?', 'catatan' => 'Pertanyaan Ya/Tidak dengan か.'],
                    ['jepang' => 'コーヒーかお茶を飲みませんか。', 'romaji' => 'Koohii ka ocha o nomimasen ka?', 'arti' => 'Maukah minum kopi atau teh?', 'catatan' => 'か pertama berarti "atau", か kedua penanda tanya.'],
                ],
                'latihan' => [
                    ['pertanyaan' => 'トイレはどこです [ ... ]。', 'pilihan' => ['ね', 'よ', 'か', 'も'], 'jawaban_benar' => 'か', 'penjelasan' => 'Kalimat tanya sopan selalu diakhiri dengan partikel か.'],
                    ['pertanyaan' => '土曜日 [ ... ] 日曜日に会いましょう。', 'pilihan' => ['か', 'を', 'に', 'で'], 'jawaban_benar' => 'か', 'penjelasan' => 'Menyatakan pilihan "Sabtu atau Minggu" menggunakan か.'],
                ],
            ],
            [
                'partikel' => 'や',
                'romaji' => 'ya',
                'kategori' => 'Partikel Penghubung JLPT N5',
                'cara_baca' => 'Selalu dibaca "ya".',
                'fungsi' => 'Daftar contoh tidak lengkap ("..., ..., dan lain-lain")',
                'penjelasan' => 'Menghubungkan kata benda sebagai beberapa contoh dari daftar yang lebih luas.',
                'penjelasan_mendalam' => 'Partikel や (ya) dipakai untuk menyebutkan beberapa contoh benda, yang menyiratkan bahwa masih ada benda-benda lain selain yang disebutkan. Sangat sering dipasangkan dengan など (nado = "dan lain-lain") di akhir daftar.',
                'pattern' => '[A] や [B] (など)',
                'notes' => 'Seperti と, partikel や hanya menghubungkan kata benda.',
                'urutan' => 11,
                'fungsi_pola' => [
                    ['fungsi' => 'Menyebutkan Beberapa Contoh', 'pola' => '[KB1] や [KB2] など', 'keterangan' => 'Artinya "KB1, KB2, dan lain-lain".'],
                ],
                'perbandingan' => [
                    [
                        'judul' => 'や (ya) vs と (to)',
                        'penjelasan' => 'や untuk daftar terbuka (masih ada barang lain); と untuk daftar tertutup (hanya itu saja).',
                        'contoh_a' => 'かばんの中に本やノートなどがあります。(Ada buku, catatan, dll.)',
                        'contoh_b' => 'かばんの中に本とノートがあります。(Hanya ada buku dan catatan.)',
                    ],
                ],
                'kesalahan_umum' => [
                    [
                        'salah' => '両親や兄が二人います。(Jika anggota keluarga sudah pasti jumlahnya)',
                        'benar' => '父と母と兄がいます。',
                        'alasan' => 'Jika daftar lengkap dan pasti, gunakan と bukan や.',
                    ],
                ],
                'contoh' => [
                    ['jepang' => 'スーパーでりんごやバナナなどを買いました。', 'romaji' => 'Suupaa de ringo ya banana nado o kaimashita.', 'arti' => 'Saya membeli apel, pisang, dan lain-lain di supermarket.', 'catatan' => 'Menyebut sebagian buah yang dibeli.'],
                    ['jepang' => '休みの日は映画を見たり、本や雑誌を読みます。', 'romaji' => 'Yasumi no hi wa eiga o mitari, hon ya zasshi o yomimasu.', 'arti' => 'Di hari libur saya menonton film, membaca buku, majalah, dll.', 'catatan' => 'や menghubungkan contoh bacaan.'],
                    ['jepang' => '箱の中にペンや消しゴムがあります。', 'romaji' => 'Hako no naka ni pen ya keshigomu ga arimasu.', 'arti' => 'Di dalam kotak ada pulpen, penghapus, dan lainnya.', 'catatan' => 'Menyiratkan masih ada alat tulis lain.'],
                ],
                'latihan' => [
                    ['pertanyaan' => '部屋にテレビ [ ... ] パソコンなどがあります。', 'pilihan' => ['と', 'や', 'か', 'も'], 'jawaban_benar' => 'や', 'penjelasan' => 'Adanya kata など (dll.) menandakan daftar contoh terbuka, sehingga memakai や.'],
                    ['pertanyaan' => '日本料理では寿司 [ ... ] 天ぷらが有名です。', 'pilihan' => ['や', 'を', 'に', 'で'], 'jawaban_benar' => 'や', 'penjelasan' => 'Sushi dan tempura hanyalah dua contoh makanan terkenal Jepang.'],
                ],
            ],
            [
                'partikel' => 'から',
                'romaji' => 'kara',
                'kategori' => 'Partikel JLPT N5–N4',
                'cara_baca' => 'Selalu dibaca "kara".',
                'fungsi' => 'Titik awal ("dari") & alasan ("karena")',
                'penjelasan' => 'Menandai titik mulai waktu/tempat/pemberi ("dari"), serta alasan ("karena") setelah kalimat.',
                'penjelasan_mendalam' => 'Partikel から (kara) memiliki dua fungsi penting. Pertama, di belakang kata benda/waktu/tempat untuk menunjukkan titik awal ("dari jam 9", "dari Indonesia", "dari teman"). Kedua, di belakang klausa/kalimat untuk menyatakan sebab atau alasan ("karena sibuk, saya tidak pergi").',
                'pattern' => '[Waktu/Tempat/Orang] から / [Alasan] から、[Akibat]',
                'notes' => 'Sering berpasangan dengan まで (sampai) untuk menyatakan rentang waktu atau jarak.',
                'urutan' => 12,
                'fungsi_pola' => [
                    ['fungsi' => 'Titik Awal Waktu atau Tempat ("dari")', 'pola' => '[Waktu/Tempat] から [Waktu/Tempat] まで', 'keterangan' => 'Dari jam 9 sampai jam 5; dari Jakarta ke Tokyo.'],
                    ['fungsi' => 'Sumber Pemberian ("dari orang")', 'pola' => '[Orang] から もらいます', 'keterangan' => 'Menerima sesuatu dari seseorang.'],
                    ['fungsi' => 'Menyatakan Alasan ("karena")', 'pola' => '[Kalimat Alasan] から、[Kalimat Akibat]', 'keterangan' => '暑いですから (Karena panas...).'],
                ],
                'perbandingan' => [
                    [
                        'judul' => 'から (kara) vs まで (made)',
                        'penjelasan' => 'から menandai titik awal ("dari"), sedangkan まで menandai titik akhir ("sampai").',
                        'contoh_a' => '九時から働きます。(Kuji kara hatarakimasu.) — Bekerja mulai pukul 9.',
                        'contoh_b' => '五時まで働きます。(Goji made hatarakimasu.) — Bekerja sampai pukul 5.',
                    ],
                ],
                'kesalahan_umum' => [
                    [
                        'salah' => '忙しいからで、行きません。',
                        'benar' => '忙しいですから、行きません。 / 忙しいから、行きません。',
                        'alasan' => 'から sebagai "karena" langsung ditempelkan setelah kata sifat/kata kerja tanpa で.',
                    ],
                ],
                'contoh' => [
                    ['jepang' => '授業は八時から始まります。', 'romaji' => 'Jugyou wa hachiji kara hajimarimasu.', 'arti' => 'Pelajaran dimulai dari pukul delapan.', 'catatan' => 'Titik awal waktu.'],
                    ['jepang' => 'インドネシアから来ました。', 'romaji' => 'Indoneshia kara kimashita.', 'arti' => 'Saya berasal dari Indonesia.', 'catatan' => 'Titik asal tempat.'],
                    ['jepang' => '時間がないから、急ぎましょう。', 'romaji' => 'Jikan ga nai kara, isogimashou.', 'arti' => 'Karena tidak ada waktu, ayo bergegas.', 'catatan' => 'から menyatakan alasan.'],
                ],
                'latihan' => [
                    ['pertanyaan' => 'インドネシア [ ... ] 来ました。', 'pilihan' => ['まで', 'から', 'を', 'へ'], 'jawaban_benar' => 'から', 'penjelasan' => 'Menyatakan asal negara ("dari Indonesia") menggunakan から.'],
                    ['pertanyaan' => '今日は寒い [ ... ]、家にいます。', 'pilihan' => ['から', 'まで', 'より', 'と'], 'jawaban_benar' => 'から', 'penjelasan' => 'から menghubungkan alasan (dingin) dengan akibatnya (tinggal di rumah).'],
                ],
            ],
            [
                'partikel' => 'まで',
                'romaji' => 'made',
                'kategori' => 'Partikel JLPT N5–N4',
                'cara_baca' => 'Selalu dibaca "made".',
                'fungsi' => 'Batas akhir waktu, tempat, & jarak ("sampai")',
                'penjelasan' => 'Menunjukkan batas akhir suatu rentang waktu, lokasi tujuan akhir, atau tingkat tertentu.',
                'penjelasan_mendalam' => 'Partikel まで (made) menyatakan batas akhir ("sampai" / "hingga") dari waktu maupun tempat. Bisa berdiri sendiri ("sampai besok", "sampai stasiun") atau berpasangan dengan から ("dari ... sampai ...").',
                'pattern' => '[Waktu/Tempat] まで / [A] から [B] まで',
                'notes' => 'Bentuk までに (made ni) berarti "paling lambat sebelum..." (tenggat waktu/deadline), berbeda dengan まで yang berarti "terus berlangsung sampai...".',
                'urutan' => 13,
                'fungsi_pola' => [
                    ['fungsi' => 'Batas Akhir Waktu / Tempat ("sampai")', 'pola' => '[Waktu/Tempat] まで [Kata Kerja]', 'keterangan' => 'Aktivitas berlangsung terus hingga batas tersebut.'],
                    ['fungsi' => 'Tenggat Waktu ("paling lambat")', 'pola' => '[Waktu] までに [Kata Kerja]', 'keterangan' => 'Harus selesai sebelum batas waktu tiba.'],
                ],
                'perbandingan' => [
                    [
                        'judul' => 'まで (made) vs までに (made ni)',
                        'penjelasan' => 'まで berarti melakukan aksi terus-menerus sampai waktu tersebut. までに berarti batas waktu terakhir untuk menyelesaikan aksi.',
                        'contoh_a' => '五時まで図書館にいます。(Berada di perpustakaan terus sampai jam 5.)',
                        'contoh_b' => '五時までに本を返します。(Mengembalikan buku paling lambat jam 5.)',
                    ],
                ],
                'kesalahan_umum' => [
                    [
                        'salah' => '金曜日までレポートを出してください。(jika maksudnya deadline)',
                        'benar' => '金曜日までにレポートを出してください。',
                        'alasan' => 'Untuk tenggat pengumpulan tugas, gunakan までに.',
                    ],
                ],
                'contoh' => [
                    ['jepang' => '九時から五時まで働きます。', 'romaji' => 'Kuji kara goji made hatarakimasu.', 'arti' => 'Saya bekerja dari pukul sembilan sampai pukul lima.', 'catatan' => 'Rentang waktu kerja.'],
                    ['jepang' => '家から駅まで歩きます。', 'romaji' => 'Ie kara eki made arukimasu.', 'arti' => 'Saya berjalan kaki dari rumah sampai stasiun.', 'catatan' => 'Batas jarak perjalanan.'],
                    ['jepang' => '来週まで待ちます。', 'romaji' => 'Raishuu made machimasu.', 'arti' => 'Saya akan menunggu sampai minggu depan.', 'catatan' => 'Batas akhir waktu menunggu.'],
                ],
                'latihan' => [
                    ['pertanyaan' => '銀行は午後三時 [ ... ] 開いています。', 'pilihan' => ['から', 'まで', 'に', 'で'], 'jawaban_benar' => 'まで', 'penjelasan' => 'Menunjukkan bank buka terus sampai pukul 3 sore.'],
                    ['pertanyaan' => '家から学校 [ ... ] 二十分かかります。', 'pilihan' => ['から', 'まで', 'へ', 'を'], 'jawaban_benar' => 'まで', 'penjelasan' => 'Menunjukkan jarak tempuh dari rumah sampai sekolah.'],
                ],
            ],
            [
                'partikel' => 'ね',
                'romaji' => 'ne',
                'kategori' => 'Partikel Akhir Kalimat JLPT N5',
                'cara_baca' => 'Selalu dibaca "ne".',
                'fungsi' => 'Meminta persetujuan & konfirmasi ("ya, kan?")',
                'penjelasan' => 'Diletakkan di akhir kalimat untuk mencari persetujuan pendengar atau menunjukkan empati.',
                'penjelasan_mendalam' => 'Partikel ね (ne) adalah partikel akhir kalimat (shuujoshi) yang membuat percakapan terasa ramah dan akrab. Fungsi utamanya adalah mengajak pendengar setuju ("Cuacanya bagus, ya?"), mengonfirmasi informasi ("Jam 8, kan?"), atau mengekspresikan kekaguman bersama.',
                'pattern' => '[Kalimat] ね',
                'notes' => 'Hindari menambahkan ね jika pendengar jelas tidak mengetahui informasi yang baru Anda beritahukan (gunakan よ).',
                'urutan' => 14,
                'fungsi_pola' => [
                    ['fungsi' => 'Mencari Persetujuan ("..., ya")', 'pola' => '[Pendapat/Cuaca] です ね', 'keterangan' => 'Mengajak lawan bicara merasakan hal yang sama.'],
                    ['fungsi' => 'Konfirmasi Ulang ("..., kan?")', 'pola' => '[Informasi] です ね', 'keterangan' => 'Memastikan pemahaman bersama lawan bicara.'],
                ],
                'perbandingan' => [
                    [
                        'judul' => 'ね (ne) vs よ (yo)',
                        'penjelasan' => 'ね dipakai saat kedua pihak sudah tahu atau merasakan hal yang sama ("ya, kan?"). よ dipakai saat memberi tahu informasi baru yang belum diketahui pendengar ("lho!").',
                        'contoh_a' => '今日は暑いですね。(Kyou wa atsui desu ne.) — Hari ini panas, ya! (sama-sama merasakan).',
                        'contoh_b' => '明日は寒いですよ。(Ashita wa samui desu yo.) — Besok dingin, lho! (memberi tahu).',
                    ],
                ],
                'kesalahan_umum' => [
                    [
                        'salah' => '私のお母さんは先生ですね。(saat baru memperkenalkan ibu sendiri ke orang lain)',
                        'benar' => '私のお母さんは先生です。(atau ...先生ですよ)',
                        'alasan' => 'Jangan memakai ね untuk informasi pribadi yang lawan bicara belum tahu.',
                    ],
                ],
                'contoh' => [
                    ['jepang' => '今日はいい天気ですね。', 'romaji' => 'Kyou wa ii tenki desu ne.', 'arti' => 'Hari ini cuacanya cerah, ya.', 'catatan' => 'Basa-basi ramah mencari persetujuan.'],
                    ['jepang' => 'このケーキはおいしいですね。', 'romaji' => 'Kono keeki wa oishii desu ne.', 'arti' => 'Kue ini enak, ya.', 'catatan' => 'Berbagi kesan yang sama.'],
                    ['jepang' => '明日はテストですね。', 'romaji' => 'Ashita wa tesuto desu ne.', 'arti' => 'Besok ujian, kan?', 'catatan' => 'Mengonfirmasi jadwal yang sudah sama-sama diketahui.'],
                ],
                'latihan' => [
                    ['pertanyaan' => 'A: 今日はとても暑いですね。 B: ええ、本当に暑い [ ... ]。', 'pilihan' => ['よ', 'ね', 'か', 'を'], 'jawaban_benar' => 'ね', 'penjelasan' => 'Menyetujui ucapan lawan bicara memakai ね.'],
                    ['pertanyaan' => 'A: 田中さんは親切です [ ... ]。 (Mengajak lawan bicara sepakat)', 'pilihan' => ['ね', 'か', 'が', 'に'], 'jawaban_benar' => 'ね', 'penjelasan' => 'ね digunakan untuk mencari persetujuan lawan bicara.'],
                ],
            ],
            [
                'partikel' => 'よ',
                'romaji' => 'yo',
                'kategori' => 'Partikel Akhir Kalimat JLPT N5',
                'cara_baca' => 'Selalu dibaca "yo".',
                'fungsi' => 'Memberi informasi baru & penegasan ("lho!")',
                'penjelasan' => 'Diletakkan di akhir kalimat untuk menyampaikan informasi baru, mengingatkan, atau menegaskan.',
                'penjelasan_mendalam' => 'Partikel よ (yo) digunakan ketika pembicara merasa memiliki informasi yang belum diketahui oleh pendengar ("lho", "nih", "ya"). Juga sering dipakai untuk meyakinkan atau mengingatkan lawan bicara dengan nada ramah apabila diucapkan lembut.',
                'pattern' => '[Kalimat] よ',
                'notes' => 'Jika diucapkan dengan intonasi terlalu keras pada kalimat perintah, よ bisa terdengar memaksa; ucapkan dengan nada ringan.',
                'urutan' => 15,
                'fungsi_pola' => [
                    ['fungsi' => 'Menyampaikan Informasi Baru ("lho")', 'pola' => '[Informasi] です／ます よ', 'keterangan' => 'Memberi tahu sesuatu yang belum diketahui pendengar.'],
                    ['fungsi' => 'Mengingatkan / Mengajak', 'pola' => '[Kalimat] ましょう よ', 'keterangan' => 'Ayo kita lakukan bersama!'],
                ],
                'perbandingan' => [
                    [
                        'judul' => 'よ (yo) vs よね (yo ne)',
                        'penjelasan' => 'よ murni memberi tahu hal baru. よね gabungan memberi tahu sekaligus memastikan persetujuan ("benar begitu, kan?").',
                        'contoh_a' => 'この電車は東京に行きますよ。(Memberi tahu penumpang lain.)',
                        'contoh_b' => 'この電車は東京に行きますよね。(Memastikan dengan sedikit ragu.)',
                    ],
                ],
                'kesalahan_umum' => [
                    [
                        'salah' => '今日はいい天気ですよ。(jika sama-sama sedang berdiri di luar melihat langit cerah)',
                        'benar' => '今日はいい天気ですね。',
                        'alasan' => 'Jika lawan bicara sudah melihat hal yang sama, gunakan ね bukan よ.',
                    ],
                ],
                'contoh' => [
                    ['jepang' => 'この店は安いですよ。', 'romaji' => 'Kono mise wa yasui desu yo.', 'arti' => 'Toko ini murah, lho.', 'catatan' => 'Memberi rekomendasi/info baru.'],
                    ['jepang' => '傘を忘れましたよ。', 'romaji' => 'Kasa o wasuremashita yo.', 'arti' => 'Payungmu ketinggalan, lho!', 'catatan' => 'Mengingatkan pendengar.'],
                    ['jepang' => 'もうすぐ電車が来ますよ。', 'romaji' => 'Mou sugu densha ga kimasu yo.', 'arti' => 'Sebentar lagi keretanya datang, lho.', 'catatan' => 'Menyampaikan info yang menenangkan.'],
                ],
                'latihan' => [
                    ['pertanyaan' => 'A: その本、おもしろいですか。 B: はい、とてもおもしろいです [ ... ]。', 'pilihan' => ['よ', 'か', 'を', 'に'], 'jawaban_benar' => 'よ', 'penjelasan' => 'Pembicara memberi tahu informasi baru kepada penanya, sehingga memakai よ.'],
                    ['pertanyaan' => 'あそこにポストがあります [ ... ]。(Menunjukkan letak kotak pos ke teman yang mencari)', 'pilihan' => ['ね', 'よ', 'が', 'は'], 'jawaban_benar' => 'よ', 'penjelasan' => 'Menunjukkan info baru yang belum dilihat lawan bicara memakai よ.'],
                ],
            ],
        ];

        foreach ($particles as $p) {
            $contohList = $p['contoh'];
            $latihanList = $p['latihan'];
            $firstContoh = $contohList[0] ?? ['jepang' => '', 'arti' => ''];

            $this->db->table('partikel')->insert([
                'partikel'            => $p['partikel'],
                'romaji'              => $p['romaji'],
                'kategori'            => $p['kategori'],
                'cara_baca'           => $p['cara_baca'],
                'fungsi'              => $p['fungsi'],
                'contoh_kalimat'      => $firstContoh['jepang'],
                'arti_kalimat'        => $firstContoh['arti'],
                'penjelasan'          => $p['penjelasan'],
                'penjelasan_mendalam' => $p['penjelasan_mendalam'],
                'urutan'              => $p['urutan'],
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
            foreach ($latihanList as $idx => $q) {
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
