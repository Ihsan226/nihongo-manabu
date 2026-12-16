<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JlptSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->query('SET NAMES utf8mb4');

        // Tandai jlpt_level pada tabel eksisting
        if ($this->db->fieldExists('jlpt_level', 'partikel')) {
            $this->db->table('partikel')->update(['jlpt_level' => 'N5']);
            $this->db->table('partikel')->whereIn('romaji', ['kara', 'made'])->update(['jlpt_level' => 'N4']);
        }
        if ($this->db->fieldExists('jlpt_level', 'kosakata')) {
            $this->db->table('kosakata')->update(['jlpt_level' => 'N5']);
            $this->db->table('kosakata')->where('tema', 'mensetsu')->update(['jlpt_level' => 'N4']);
        }
        if ($this->db->fieldExists('jlpt_level', 'kanji')) {
            $this->db->table('kanji')->update(['jlpt_level' => 'N5']);
        }

        $this->db->query('SET FOREIGN_KEY_CHECKS=0');
        foreach (['jlpt_soal', 'jlpt_choukai', 'jlpt_dokkai', 'jlpt_bunpou', 'jlpt_kanji', 'jlpt_kosakata'] as $t) {
            $this->db->table($t)->truncate();
        }
        $this->db->query('SET FOREIGN_KEY_CHECKS=1');

        $now = date('Y-m-d H:i:s');

        // === 1. JLPT KOSAKATA (N5 - N1) ===
        $vocabData = [
            // N5
            ['N5','学校','がっこう','gakkou','sekolah'],
            ['N5','先生','せんせい','sensei','guru'],
            ['N5','時間','じかん','jikan','waktu, jam'],
            ['N5','友達','ともだち','tomodachi','teman'],
            ['N5','電車','でんしゃ','densha','kereta listrik'],
            ['N5','買い物','かいもの','kaimono','belanja'],
            ['N5','天気','てんき','tenki','cuaca'],
            ['N5','図書館','としょかん','toshokan','perpustakaan'],
            // N4
            ['N4','経験','けいけん','keiken','pengalaman'],
            ['N4','約束','やくそく','yakusoku','janji'],
            ['N4','準備','じゅんび','junbi','persiapan'],
            ['N4','相談','そうだん','soudan','konsultasi, diskusi'],
            ['N4','予定','よてい','yotei','rencana, jadwal'],
            ['N4','習慣','しゅうかん','shuukan','kebiasaan'],
            ['N4','説明','せつめい','setsumei','penjelasan'],
            ['N4','技術','ぎじゅつ','gijutsu','teknologi, keterampilan'],
            // N3
            ['N3','努力','どりょく','doryoku','usaha keras'],
            ['N3','影響','えいきょう','eikyou','pengaruh, dampak'],
            ['N3','解決','かいけつ','kaiketsu','penyelesaian masalah'],
            ['N3','環境','かんきょう','kankyou','lingkungan'],
            ['N3','確認','かくにん','kakunin','konfirmasi, pengecekan'],
            ['N3','意識','いしき','ishiki','kesadaran'],
            ['N3','比較','ひかく','hikaku','perbandingan'],
            ['N3','責任','せきにん','sekinin','tanggung jawab'],
            // N2
            ['N2','効率','こうりつ','kouritsu','efisiensi'],
            ['N2','傾向','けいこう','keikou','kecenderungan, tren'],
            ['N2','維持','いじ','iji','pemeliharaan, mempertahankan'],
            ['N2','改善','かいぜん','kaizen','perbaikan berkelanjutan'],
            ['N2','対象','たいしょう','taishou','target, sasaran'],
            ['N2','検討','けんとう','kentou','pertimbangan, peninjauan'],
            ['N2','普及','ふきゅう','fukyuu','penyebaran luas'],
            ['N2','把握','はあく','haaku','pemahaman menyeluruh'],
            // N1
            ['N1','画期的','かっきてき','kakkiteki','revolusioner, terobosan'],
            ['N1','顕著','けんちょ','kencho','mencolok, signifikan'],
            ['N1','網羅','もうら','moura','mencakup keseluruhan'],
            ['N1','妥協','だきょう','dakyou','kompromi'],
            ['N1','葛藤','かっとう','kattou','konflik batin'],
            ['N1','緩和','かんわ','kanwa','pelonggaran, mitigasi'],
            ['N1','推進','すいしん','suishin','pendorongan, promosi'],
            ['N1','懸念','けねん','kenen','kekhawatiran'],
        ];
        $this->db->table('jlpt_kosakata')->insertBatch(array_map(static fn($r) => [
            'level' => $r[0], 'word' => $r[1], 'furigana' => $r[2], 'romaji' => $r[3],
            'meaning' => $r[4], 'source' => 'local', 'created_at' => $now,
        ], $vocabData));

        // === 2. JLPT KANJI (N5 - N1) ===
        $kanjiData = [
            ['N5','日','hari, matahari','nichi / jitsu','hi / ka',4],
            ['N5','本','buku, asal','hon','moto',5],
            ['N5','人','orang','jin / nin','hito',2],
            ['N5','学','belajar','gaku','mana(bu)',8],
            ['N5','校','sekolah','kou','—',10],
            ['N5','駅','stasiun','eki','—',14],
            ['N4','会','bertemu, perkumpulan','kai','a(u)',6],
            ['N4','社','perusahaan, kuil','sha','yashiro',7],
            ['N4','働','bekerja','dou','hatara(ku)',13],
            ['N4','業','pekerjaan, industri','gyou','waza',13],
            ['N4','試','mencoba, ujian','shi','kokoro(miru)',13],
            ['N4','験','uji, pengalaman','ken','—',18],
            ['N3','努','usaha keras','do','tsuto(meru)',7],
            ['N3','決','memutuskan','ketsu','ki(meru)',7],
            ['N3','対','berhadapan, terhadap','tai','—',7],
            ['N3','認','mengakui, memastikan','nin','mito(meru)',14],
            ['N3','責','tanggung jawab','seki','se(meru)',11],
            ['N3','任','tugas, kepercayaan','nin','maka(seru)',6],
            ['N2','効','efek, hasil','kou','ki(ku)',8],
            ['N2','率','rasio, tingkat','ritsu','hiki(iru)',11],
            ['N2','改','memperbarui, ubah','kai','arata(meru)',7],
            ['N2','善','kebaikan','zen','yo(i)',12],
            ['N2','維','memelihara','i','—',14],
            ['N2','持','memegang, memiliki','ji','mo(tsu)',9],
            ['N1','顕','jelas, tampak','ken','—',18],
            ['N1','著','menulis, nyata','cho','arawa(su)',11],
            ['N1','妥','damai, layak','da','—',7],
            ['N1','協','kerja sama','kyou','—',8],
            ['N1','緩','longgar, santai','kan','yuru(i)',15],
            ['N1','和','harmoni, Jepang','wa','yawa(ragu)',8],
        ];
        $this->db->table('jlpt_kanji')->insertBatch(array_map(static fn($r) => [
            'level' => $r[0], 'karakter' => $r[1], 'meanings' => $r[2],
            'readings_on' => $r[3], 'readings_kun' => $r[4], 'stroke_count' => $r[5],
            'source' => 'local', 'created_at' => $now,
        ], $kanjiData));

        // === 3. JLPT BUNPOU (N5 - N1) ===
        $bunpouData = [
            // N5
            ['N5','〜ています','~te imasu','Sedang berlangsung / kebiasaan','Menyatakan aksi yang sedang berlangsung saat ini atau kondisi/kebiasaan rutin.','今、日本語を勉強しています。','Ima, Nihongo o benkyou shite imasu.','Sekarang saya sedang belajar bahasa Jepang.',1],
            ['N5','〜たいです','~tai desu','Ingin melakukan ...','Ditempelkan pada bentuk-masu (tanpa ます) untuk menyatakan keinginan pembicara.','日本へ行きたいです。','Nihon e ikitai desu.','Saya ingin pergi ke Jepang.',2],
            ['N5','〜てください','~te kudasai','Tolong lakukan ...','Digunakan untuk meminta orang lain melakukan sesuatu secara sopan.','ここに名前を書いてください。','Koko ni namae o kaite kudasai.','Tolong tulis nama di sini.',3],
            ['N5','〜てもいいです','~te mo ii desu','Boleh melakukan ...','Meminta atau memberi izin untuk melakukan suatu tindakan.','写真を撮ってもいいですか。','Shashin o totte mo ii desu ka.','Bolehkah saya mengambil foto?',4],
            ['N5','〜てはいけません','~te wa ikemasen','Dilarang / tidak boleh ...','Menyatakan larangan atau aturan yang tidak boleh dilanggar.','ここでタバコを吸ってはいけません。','Koko de tabako o sutte wa ikemasen.','Di sini dilarang merokok.',5],
            // N4
            ['N4','〜ことができます','~koto ga dekimasu','Bisa / mampu melakukan ...','Ditempelkan setelah kata kerja bentuk kamus untuk menyatakan kemampuan atau kemungkinan.','漢字を読むことができます。','Kanji o yomu koto ga dekimasu.','Saya bisa membaca kanji.',6],
            ['N4','〜たことがあります','~ta koto ga arimasu','Pernah melakukan ...','Menyatakan pengalaman hidup di masa lampau.','富士山に登ったことがあります。','Fujisan ni nobotta koto ga arimasu.','Saya pernah mendaki Gunung Fuji.',7],
            ['N4','〜つもりです','~tsumori desu','Berencana / berniat ...','Menyatakan niat atau rencana yang sudah diputuskan pembicara.','来年、日本で働くつもりです。','Rainen, Nihon de hataraku tsumori desu.','Tahun depan saya berencana bekerja di Jepang.',8],
            ['N4','〜なければなりません','~nakereba narimasen','Harus melakukan ...','Menyatakan kewajiban yang harus dilakukan.','毎日薬を飲まなければなりません。','Mainichi kusuri o nomanakereba narimasen.','Setiap hari harus minum obat.',9],
            ['N4','〜と思います','~to omoimasu','Saya pikir / menurut saya ...','Menyatakan pendapat atau dugaan pembicara secara halus.','明日は雨が降ると思います。','Ashita wa ame ga furu to omoimasu.','Saya pikir besok akan turun hujan.',10],
            // N3
            ['N3','〜ようにする','~you ni suru','Berusaha agar ...','Menunjukkan upaya sadar untuk membiasakan atau menghindari sesuatu.','毎日野菜を食べるようにしています。','Mainichi yasai o taberu you ni shite imasu.','Saya berusaha makan sayur setiap hari.',11],
            ['N3','〜ことにする','~koto ni suru','Memutuskan untuk ...','Menyatakan keputusan yang diambil atas kemauan pembicara sendiri.','健康のために歩くことにしました。','Kenkou no tame ni aruku koto ni shimashita.','Demi kesehatan, saya memutuskan untuk berjalan kaki.',12],
            ['N3','〜おかげで','~okage de','Berkat ... (hasil positif)','Menyatakan sebab yang membawa hasil baik/syukur.','先生のおかげで合格できました。','Sensei no okage de goukaku dekimashita.','Berkat guru, saya bisa lulus.',13],
            ['N3','〜せいで','~sei de','Gara-gara / akibat ... (negatif)','Menyatakan penyebab dari hasil yang buruk atau tidak diinginkan.','雨のせいで電車が遅れました。','Ame no sei de densha ga okuremashita.','Gara-gara hujan, kereta terlambat.',14],
            ['N3','〜わけではない','~wake dewa nai','Bukan berarti ...','Menyangkal kesimpulan yang mungkin muncul dari pernyataan sebelumnya.','嫌いなわけではないが、今は食べたくない。','Kirai na wake dewa nai ga, ima wa tabetakunai.','Bukan berarti benci, hanya saja sekarang tidak ingin makan.',15],
            // N2
            ['N2','〜にもかかわらず','~ni mo kakawarazu','Meskipun / terlepas dari ...','Menunjukkan hasil yang bertolak belakang dengan kondisi sebelumnya (formal).','雨にもかかわらず、多くの人が集まった。','Ame ni mo kakawarazu, ooku no hito ga atsumatta.','Meskipun hujan, banyak orang berkumpul.',16],
            ['N2','〜に違いない','~ni chigai nai','Pasti / tidak salah lagi ...','Menyatakan keyakinan kuat pembicara berdasarkan bukti/situasi.','彼は毎日練習しているから、合格するに違いない。','Kare wa mainichi renshuu shite iru kara, goukaku suru ni chigai nai.','Karena dia berlatih setiap hari, pasti lulus.',17],
            ['N2','〜をもとに（して）','~o moto ni (shite)','Berdasarkan ...','Menjadikan suatu hal sebagai bahan dasar atau referensi pembuatan karya/rencana.','実話をもとに映画が作られた。','Jitsuwa o moto ni eiga ga tsukurareta.','Film tersebut dibuat berdasarkan kisah nyata.',18],
            ['N2','〜ざるを得ない','~zaru o enai','Mau tidak mau harus ...','Menyatakan situasi di mana tidak ada pilihan lain selain melakukan sesuatu.','台風なので、旅行を中止せざるを得ない。','Taifuu na node, ryokou o chuushi sezaru o enai.','Karena topan, mau tidak mau perjalanan harus dibatalkan.',19],
            ['N2','〜ばかりでなく','~bakari de naku','Tidak hanya ..., tetapi juga ...','Menambahkan informasi lain di luar hal yang sudah disebutkan.','彼は英語ばかりでなく、日本語も話せる。','Kare wa eigo bakari de naku, Nihongo mo hanaseru.','Dia tidak hanya bisa bahasa Inggris, tetapi juga bahasa Jepang.',20],
            // N1
            ['N1','〜を余儀なくされる','~o yogi naku sareru','Terpaksa harus ... (karena keadaan)','Ungkapan sangat formal bahwa kondisi memaksa seseorang mengambil tindakan tertentu.','不況により、計画の見直しを余儀なくされた。','Fukyou ni yori, keikaku no minaoshi o yogi naku sareta.','Akibat resesi, terpaksa dilakukan peninjauan ulang rencana.',21],
            ['N1','〜に至っては','~ni itatte wa','Adapun sampai pada tahap ...','Menyoroti kasus ekstrem sebagai contoh paling parah atau puncak dari suatu hal.','会議の遅刻に至っては許されない。','Kaigi no chikoku ni itatte wa yurusarenai.','Adapun keterlambatan rapat tidak dapat ditoleransi.',22],
            ['N1','〜ならでは','~nara dewa','Khas / hanya dimiliki oleh ...','Menunjukkan keunikan atau keunggulan yang hanya ada pada subjek tersebut.','京都ならではの伝統文化を体験した。','Kyouto nara dewa no dentou bunka o taiken shita.','Saya merasakan budaya tradisional khas Kyoto.',23],
            ['N1','〜といえども','~to iedomo','Sekalipun / meskipun ...','Ungkapan tulis formal yang mengakui suatu status tetapi menegaskan pengecualiannya.','ベテランといえども、油断は禁物だ。','Beteran to iedomo, yudan wa kinmotsu da.','Sekalipun seorang veteran, kelengahan tetap dilarang.',24],
            ['N1','〜に即して','~ni sokushite','Sesuai dengan / berlandaskan ...','Bertindak selaras dengan aturan, kenyataan, atau kondisi lapangan.','現場の実態に即してルールを改定した。','Genba no jittai ni sokushite ruuru o kaitei shita.','Aturan direvisi sesuai dengan kondisi nyata di lapangan.',25],
        ];
        $this->db->table('jlpt_bunpou')->insertBatch(array_map(static fn($r) => [
            'level' => $r[0], 'pola' => $r[1], 'romaji' => $r[2], 'makna' => $r[3],
            'penjelasan' => $r[4], 'contoh_jepang' => $r[5], 'contoh_romaji' => $r[6],
            'contoh_arti' => $r[7], 'urutan' => $r[8],
        ], $bunpouData));

        // === 4. JLPT DOKKAI (N5 - N1) + SOAL DOKKAI ===
        $dokkaiItems = [
            [
                'level' => 'N5',
                'judul' => 'わたしの一日 (Hari Saya)',
                'teks'  => "私は毎日朝六時に起きます。朝ごはんはパンとコーヒーです。七時半に電車で会社へ行きます。会社は九時から五時までです。夜、家で一時間日本語を勉強します。",
                'terjemahan' => "Setiap hari saya bangun pukul 6 pagi. Sarapan saya roti dan kopi. Pukul 7.30 saya pergi ke kantor naik kereta. Jam kerja kantor dari pukul 9 sampai pukul 5. Malam hari, saya belajar bahasa Jepang selama satu jam di rumah.",
                'vocab' => [['毎日 (まいにち)','setiap hari'],['電車 (でんしゃ)','kereta listrik'],['会社 (かいしゃ)','perusahaan/kantor']],
                'q'     => ['この人は何時に家を出ますか。（※会社へ行く時間）', ['六時', '七時半', '九時', '五時'], '七時半', 'Pada teks disebutkan 「七時半に電車で会社へ行きます」 (Pukul 7.30 berangkat ke kantor).'],
            ],
            [
                'level' => 'N5',
                'judul' => '日曜日の予定 (Rencana Hari Minggu)',
                'teks'  => "今週の日曜日は友達と京都へ行きます。京都で古いお寺を見ます。昼ごはんはおいしいうどんを食べるつもりです。夕方五時に帰ります。",
                'terjemahan' => "Hari Minggu minggu ini saya akan pergi ke Kyoto bersama teman. Di Kyoto saya akan melihat kuil tua. Untuk makan siang saya berencana makan udon yang enak. Sore pukul 5 saya pulang.",
                'vocab' => [['お寺 (おてら)','kuil Buddha'],['つもり','berencana'],['夕方 (ゆうがた)','sore']],
                'q'     => ['日曜日に誰と京都へ行きますか。', ['家族', '先生', '友達', '一人'], '友達', 'Disebutkan 「友達と京都へ行きます」 (Pergi ke Kyoto bersama teman).'],
            ],
            [
                'level' => 'N4',
                'judul' => '日本のゴミ分別 (Pemilahan Sampah di Jepang)',
                'teks'  => "日本では、ゴミを種類ごとに分けて出さなければなりません。燃えるゴミは火曜日と金曜日に出します。プラスチックやペットボトルは別の日に出します。最初は少し大変でしたが、今は慣れました。",
                'terjemahan' => "Di Jepang, sampah harus dipilah menurut jenisnya sebelum dibuang. Sampah yang bisa dibakar dibuang pada hari Selasa dan Jumat. Plastik dan botol PET dibuang di hari yang berbeda. Awalnya agak merepotkan, tetapi sekarang sudah terbiasa.",
                'vocab' => [['種類 (しゅるい)','jenis'],['燃えるゴミ','sampah mudah terbakar'],['慣れる (なれる)','terbiasa']],
                'q'     => ['燃えるゴミはいつ出しますか。', ['毎日', '月曜日と水曜日', '火曜日と金曜日', '土曜日'], '火曜日と金曜日', 'Teks menjelaskan 「燃えるゴミは火曜日と金曜日に出します」.'],
            ],
            [
                'level' => 'N3',
                'judul' => '睡眠と集中力 (Tidur dan Konsentrasi)',
                'teks'  => "最近、仕事や勉強の効率を上げるために、睡眠時間を大切にする人が増えています。夜遅くまで起きていると、次の日の集中力が下がってしまいます。たとえ忙しくても、毎日同じ時間に寝るようにすることが効果的です。",
                'terjemahan' => "Akhir-akhir ini, orang yang mementingkan waktu tidur demi meningkatkan efisiensi kerja atau belajar semakin bertambah. Jika begadang sampai larut malam, konsentrasi keesokan harinya akan menurun. Meskipun sibuk, berusaha tidur di jam yang sama setiap hari sangatlah efektif.",
                'vocab' => [['効率 (こうりつ)','efisiensi'],['集中力 (しゅうちゅうりょく)','daya konsentrasi'],['効果的 (こうかてき)','efektif']],
                'q'     => ['筆者が勧めている習慣は何ですか。', ['夜遅くまで勉強すること', '毎日同じ時間に寝ること', '昼寝を長くすること', '仕事を減らすこと'], '毎日同じ時間に寝ること', 'Kalimat terakhir menegaskan 「毎日同じ時間に寝るようにすることが効果的です」.'],
            ],
            [
                'level' => 'N2',
                'judul' => 'テレワークの課題と工夫 (Tantangan & Strategi Kerja Jarak Jauh)',
                'teks'  => "テレワークが普及したことで、通勤時間が減り、自分の時間を確保しやすくなった。その一方で、同僚との雑談が減ったせいで、相談しづらいと感じる社員も少なくない。そのため、短いオンライン朝礼を取り入れる企業が増えている。",
                'terjemahan' => "Dengan meluasnya telework, waktu komuter berkurang dan waktu pribadi lebih mudah diatur. Di sisi lain, akibat berkurangnya obrolan ringan dengan rekan kerja, tidak sedikit karyawan yang merasa sulit berkonsultasi. Oleh karena itu, perusahaan yang menerapkan apel pagi online singkat semakin bertambah.",
                'vocab' => [['普及 (ふきゅう)','penyebaran luas'],['雑談 (ざつだん)','obrolan ringan'],['取り入れる','menerapkan']],
                'q'     => ['オンライン朝礼を取り入れる理由は何ですか。', ['通勤時間を増やすため', '相談しやすい環境を作るため', '残業時間を延ばすため', '会議をなくすため'], '相談しやすい環境を作るため', 'Karena berkurangnya obrolan ringan membuat karyawan sulit berkonsultasi, maka dibuat apel pagi online.'],
            ],
            [
                'level' => 'N1',
                'judul' => 'AI時代における人間の役割 (Peran Manusia di Era AI)',
                'teks'  => "生成AIの進歩により、定型的な文書作成やデータ分析は自動化されつつある。しかし、技術がどれほど高度化しようとも、現場の文脈を踏まえて最終的な責任を負うのは人間にほかならない。したがって、今後は単なる作業能力よりも、適切な問いを立てる力が問われるだろう。",
                'terjemahan' => "Berkat kemajuan AI generatif, penyusunan dokumen rutin dan analisis data mulai terotomatisasi. Namun, secanggih apa pun teknologinya, yang memikul tanggung jawab akhir berdasarkan konteks lapangan tak lain adalah manusia. Oleh sebab itu, ke depannya kemampuan merumuskan pertanyaan yang tepat akan lebih dituntut daripada sekadar kemampuan kerja rutin.",
                'vocab' => [['定型的 (ていけいてき)','bersifat rutin/pola tetap'],['踏まえて','mempertimbangkan/berpijak pada'],['問われる','dipertanyakan/dituntut']],
                'q'     => ['筆者の主張に最も近いものはどれか。', ['AIがすべての責任を負うべきだ', '作業能力だけが最も重要になる', '文脈を判断し問いを立てる力が重要だ', '文書作成の自動化は止めるべきだ'], '文脈を判断し問いを立てる力が重要だ', 'Paragraf menyimpulkan manusia tetap memikul tanggung jawab konteks dan dituntut mampu merumuskan pertanyaan yang tepat.'],
            ],
        ];

        $dokkaiIdsByLevel = [];
        foreach ($dokkaiItems as $idx => $d) {
            $this->db->table('jlpt_dokkai')->insert([
                'level'          => $d['level'],
                'judul'          => $d['judul'],
                'teks_jepang'    => $d['teks'],
                'terjemahan'     => $d['terjemahan'],
                'kosakata_sulit' => json_encode($d['vocab'], JSON_UNESCAPED_UNICODE),
                'urutan'         => $idx + 1,
            ]);
            $dokkaiId = $this->db->insertID();
            $dokkaiIdsByLevel[$d['level']] = $dokkaiId;

            $this->db->table('jlpt_soal')->insert([
                'level'         => $d['level'],
                'section'       => 'dokkai',
                'topik'         => 'Pemahaman Bacaan (' . $d['level'] . ')',
                'dokkai_id'     => $dokkaiId,
                'pertanyaan'    => $d['judul'] . ' — ' . $d['q'][0],
                'pilihan'       => json_encode($d['q'][1], JSON_UNESCAPED_UNICODE),
                'jawaban_benar' => $d['q'][2],
                'pembahasan'    => $d['q'][3],
                'urutan'        => 100 + $idx,
            ]);
        }

        // === 5. JLPT CHOUKAI (N5 - N1) ===
        $choukaiItems = [
            ['N5','Percakapan di Toko','男：すみません、このりんごはいくらですか。 女：一つ百五十円です。 男：じゃあ、二つください。','1.0','男の人（おとこのひと）はいくら払いますか。',['百五十円','三百円','二百円','四百円'],'三百円','Satu apel 150 yen, laki-laki membeli dua buah (二つください), jadi 300 yen.',1],
            ['N5','Jadwal Berangkat','女：明日の電車は何時ですか。 男：朝の八時十五分です。 女：分かりました。八時に駅で会いましょう。','0.9','二人は何時に駅で会いますか。',['七時十五分','八時','八時十五分','九時'],'八時','Kereta berangkat jam 8.15, tetapi mereka sepakat bertemu di stasiun jam 8.00 (八時に駅で会いましょう).',2],
            ['N4','Rencana Akhir Pekan','男：今週の日曜日、映画を見に行きませんか。 女：すみません、日曜日は友達の引っ越しを手伝うんです。土曜日なら大丈夫ですよ。','1.0','女の人はどうして日曜日に行けませんか。',['仕事があるから','病気だから','友達の手伝いをするから','試験があるから'],'友達の手伝いをするから','Perempuan berkata akan membantu pindahan teman pada hari Minggu.',3],
            ['N4','Aturan Pabrik','工場長：明日から新しい機械を使います。作業の前に必ず手袋とヘルメットをつけてください。安全第一です。','0.9','作業の前に何をしなければなりませんか。',['機械を洗う','手袋とヘルメットをつける','報告書を書く','休憩する'],'手袋とヘルメットをつける','Kepala pabrik menginstruksikan wajib memakai sarung tangan dan helm sebelum bekerja.',4],
            ['N3','Perubahan Jadwal Rapat','女：田中さん、今日の三時の会議ですが、部長が急に出張になったので、明日の午前十時に変更になりました。 男：承知しました。資料も明日までに直しておきます。','1.0','会議はいつになりましたか。',['今日の午後三時','今日の午前十時','明日の午前十時','明日の午後三時'],'明日の午前十時','Rapat dipindahkan ke besok jam 10 pagi (明日の午前十時).',5],
            ['N2','Pengumuman Stasiun','アナウンス：まもなく二番線に東京行きの急行がまいります。この電車は途中の横浜には止まりませんのでご注意ください。','1.0','この電車について正しいものはどれですか。',['一番線に来る','横浜に止まる','横浜には止まらない','各駅停車である'],'横浜には止まらない','Pengumuman menyatakan kereta ekspres ini tidak berhenti di Yokohama (横浜には止まりません).',6],
            ['N1','Diskusi Kebijakan','男：新システムの導入で一時的にコストは増えますが、長期的には残業時間の削減につながります。 女：確かに初期投資は必要ですが、現場の負担軽減を優先すべきですね。','1.0','二人の意見として最も合っているのはどれか。',['コストが増えるので導入を見送るべきだ','負担軽減のため導入に前向きである','残業時間を増やす必要がある','現場の意見は無視してよい'],'負担軽減のため導入に前向きである','Keduanya sepakat meskipun ada biaya awal, pengurangan beban kerja lapangan dan lembur harus diprioritaskan.',7],
        ];
        $this->db->table('jlpt_choukai')->insertBatch(array_map(static fn($r) => [
            'level' => $r[0], 'judul' => $r[1], 'audio_script' => $r[2],
            'kecepatan_default' => $r[3], 'pertanyaan' => $r[4],
            'pilihan' => json_encode($r[5], JSON_UNESCAPED_UNICODE),
            'jawaban_benar' => $r[6], 'pembahasan' => $r[7], 'urutan' => $r[8],
        ], $choukaiItems));

        // === 6. BANK SOAL UJIAN (Moji-Goi, Bunpou, Choukai) N5 - N1 ===
        $soalData = [
            // N5
            ['N5','moji_goi','Bacaan Kanji Dasar','「学校」の読み方はどれですか。',['がっこう','がくこう','かっこう','がこ'],'がっこう','学校 dibaca がっこう (gakkou) dengan bunyi sokuon っ.',null,1],
            ['N5','moji_goi','Kosakata Sehari-hari','毎朝、六時に［ ］。',['おきます','ねます','いきます','かえります'],'おきます','Pada pagi hari jam 6 yang paling tepat adalah 起きます (bangun tidur).',null,2],
            ['N5','moji_goi','Bacaan Kanji Waktu','「日曜日」の読み方はどれですか。',['にちようび','ひようび','にちよび','かようび'],'にちようび','日曜日 dibaca にちようび (nichiyoubi = hari Minggu).',null,3],
            ['N5','bunpou','Partikel Dasar','私は毎日バス［ ］会社へ行きます。',['に','で','を','が'],'で','Alat transportasi ditandai dengan partikel で.',null,4],
            ['N5','bunpou','Bentuk -te Izin','ここで写真を［ ］もいいですか。',['とる','とって','とった','とらない'],'とって','Pola izin menggunakan bentuk-te + もいいですか.',null,5],
            ['N5','bunpou','Partikel Keberadaan','机の上に本［ ］あります。',['を','に','が','で'],'が','Pola keberadaan benda memakai [Benda] が あります.',null,6],
            ['N5','choukai','Menyimak Harga','（音声を聞いて答えてください）男の人はりんごをいくつ買いましたか。',['一つ','二つ','三つ','四つ'],'二つ','Dalam percakapan laki-laki berkata 「じゃあ、二つください」 (Kalau begitu, minta dua).','男：このりんごはいくらですか。女：百五十円です。男：じゃあ、二つください。',7],
            ['N5','choukai','Menyimak Waktu','（音声を聞いて答えてください）二人は何時に会いますか。',['七時','八時','八時十五分','九時'],'八時','Mereka sepakat bertemu pukul 8.00 di stasiun.','女：明日の電車は何時ですか。男：八時十五分です。女：じゃあ、八時に駅で会いましょう。',8],

            // N4
            ['N4','moji_goi','Kosakata Kerja','仕事が終わったら、上司に［ ］します。',['ほうこく','しつもん','りょこう','けっこん'],'ほうこく','Setelah selesai bekerja, melapor kepada atasan (報告します).',null,9],
            ['N4','moji_goi','Bacaan Kanji N4','「経験」の読み方はどれですか。',['けいけん','きけん','けいかく','けいさつ'],'けいけん','経験 dibaca けいけん (keiken = pengalaman).',null,10],
            ['N4','bunpou','Pengalaman Lampau','私は日本へ行った［ ］があります。',['こと','もの','つもり','よう'],'こと','Menyatakan "pernah" memakai kata kerja bentuk-ta + ことがあります.',null,11],
            ['N4','bunpou','Kewajiban','工場ではヘルメットをかぶら［ ］。',['なければなりません','てもいいです','つもりです','ことができます'],'なければなりません','Menyatakan kewajiban di pabrik memakai bentuk-nai + なければなりません.',null,12],
            ['N4','choukai','Menyimak Rencana','（音声を聞いて答えてください）女の人は何曜日に映画に行けますか。',['金曜日','土曜日','日曜日','月曜日'],'土曜日','Perempuan berkata 「土曜日なら大丈夫ですよ」 (Kalau hari Sabtu bisa).','男：日曜日、映画に行きませんか。女：日曜日は引っ越しを手伝うんです。土曜日なら大丈夫ですよ。',13],

            // N3
            ['N3','moji_goi','Kosakata N3','問題を［ ］するために話し合いました。',['かいけつ','けいさん','あんない','そつぎょう'],'かいけつ','Menyelesaikan masalah = 問題を解決する (kaiketsu suru).',null,14],
            ['N3','moji_goi','Bacaan Kanji N3','「責任」の読み方はどれですか。',['せきにん','せいにん','しゃくにん','せきじん'],'せきにん','責任 dibaca せきにん (sekinin = tanggung jawab).',null,15],
            ['N3','bunpou','Sebab Positif','皆さんの協力の［ ］、イベントは成功しました。',['おかげで','せいで','ために','わりに'],'おかげで','Hasil positif/berhasil memakai 〜のおかげで ("berkat...").',null,16],
            ['N3','bunpou','Upaya Rutin','健康のために毎日歩く［ ］しています。',['ように','ことに','そうに','だけに'],'ように','Menyatakan kebiasaan yang diusahakan memakai ようにしています.',null,17],
            ['N3','choukai','Menyimak Jadwal Kantor','（音声を聞いて答えてください）会議はいつになりましたか。',['今日の三時','明日の十時','明日の三時','来週の十時'],'明日の十時','Rapat diubah menjadi besok pukul 10 pagi (明日の午前十時).','女：今日の三時の会議ですが、明日の午前十時に変更になりました。男：承知しました。',18],

            // N2
            ['N2','moji_goi','Kosakata Kerja N2','作業の［ ］を上げるために手順を見直した。',['こうりつ','きょり','けっせき','しっぱい'],'こうりつ','Meningkatkan efisiensi kerja = 作業の効率 (kouritsu) を上げる.',null,19],
            ['N2','moji_goi','Bacaan Kanji N2','「把握」の読み方はどれですか。',['はあく','ぱあく','はあき','ばあく'],'はあく','把握 dibaca はあく (haaku = memahami/menguasai situasi).',null,20],
            ['N2','bunpou','Kontras Formal','台風［ ］、飛行機は予定通り出発した。',['にもかかわらず','に違いない','をもとに','せざるを得ない'],'にもかかわらず','Meskipun ada topan, pesawat tetap berangkat sesuai jadwal (〜にもかかわらず).',null,21],
            ['N2','bunpou','Keterpaksaan','予算が足りないので、計画を変更［ ］。',['せざるを得ない','ばかりでなく','に違いない','おかげだ'],'せざるを得ない','Mau tidak mau harus mengubah rencana = 変更せざるを得ない.',null,22],
            ['N2','choukai','Menyimak Pengumuman','（音声を聞いて答えてください）この急行電車について正しいのはどれですか。',['横浜に止まる','横浜に止まらない','一番線に来る','大阪行きだ'],'横浜に止まらない','Pengumuman jelas menyebut 「横浜には止まりません」.','アナウンス：まもなく二番線に東京行きの急行がまいります。途中の横浜には止まりませんのでご注意ください。',23],

            // N1
            ['N1','moji_goi','Kosakata N1','今回の発見は医学界において［ ］な成果だ。',['かっきてき','あいまい','ぶじ','きゅうくつ'],'かっきてき','Terobosan revolusioner = 画期的な成果 (kakkiteki na seika).',null,24],
            ['N1','moji_goi','Bacaan Kanji N1','「懸念」の読み方はどれですか。',['けねん','けんねん','がねん','けいねん'],'けねん','懸念 dibaca けねん (kenen = kekhawatiran).',null,25],
            ['N1','bunpou','Ungkapan Formal N1','不況により、多くの企業が事業縮小［ ］。',['を余儀なくされた','ならではだ','といえども','に即した'],'を余儀なくされた','Terpaksa melakukan penyusutan bisnis akibat resesi = 〜を余儀なくされた.',null,26],
            ['N1','bunpou','Keunikan Khas','職人技［ ］繊細な仕上がりだ。',['ならではの','といえども','に至っては','を余儀なくされた'],'ならではの','Hasil halus yang khas hanya dari keahlian pengrajin = ならではの.',null,27],
            ['N1','choukai','Menyimak Diskusi','（音声を聞いて答えてください）女の人は新システムの導入についてどう考えていますか。',['反対している','負担軽減のため賛成している','興味がない','延期すべきだと思っている'],'負担軽減のため賛成している','Perempuan sepakat memprioritaskan pengurangan beban kerja di lapangan (現場の負担軽減を優先すべき).','男：コストは増えますが、長期的には残業削減につながります。女：初期投資は必要ですが、現場の負担軽減を優先すべきですね。',28],
        ];

        $this->db->table('jlpt_soal')->insertBatch(array_map(static fn($r) => [
            'level'         => $r[0],
            'section'       => $r[1],
            'topik'         => $r[2],
            'dokkai_id'     => null,
            'pertanyaan'    => $r[3],
            'pilihan'       => json_encode($r[4], JSON_UNESCAPED_UNICODE),
            'jawaban_benar' => $r[5],
            'pembahasan'    => $r[6],
            'audio_script'  => $r[7],
            'urutan'        => $r[8],
        ], $soalData));
    }
}
