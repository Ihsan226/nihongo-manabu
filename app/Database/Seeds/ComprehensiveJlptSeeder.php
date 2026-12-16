<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ComprehensiveJlptSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->query('SET NAMES utf8mb4');

        // Catatan: Tidak menyentuh tabel users, kanji, kosakata, partikel, atau tabel progres/riwayat ujian.
        $this->db->query('SET FOREIGN_KEY_CHECKS=0');
        foreach (['jlpt_soal', 'jlpt_choukai', 'jlpt_dokkai', 'jlpt_bunpou', 'jlpt_kanji', 'jlpt_kosakata'] as $t) {
            $this->db->table($t)->truncate();
        }
        $this->db->query('SET FOREIGN_KEY_CHECKS=1');

        $now = date('Y-m-d H:i:s');

        // === 1. SINKRONISASI JLPT_KOSAKATA DARI TABEL KOSAKATA (465 kata N5-N1) ===
        $kosakataRows = $this->db->table('kosakata')
            ->select('jlpt_level, kanji, kata, hiragana, romaji, arti')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $jlptVocabBatch = [];
        foreach ($kosakataRows as $v) {
            $lvl = in_array($v['jlpt_level'], ['N5', 'N4', 'N3', 'N2', 'N1'], true) ? $v['jlpt_level'] : 'N5';
            $jlptVocabBatch[] = [
                'level'      => $lvl,
                'word'       => $v['kanji'] ?: $v['kata'],
                'furigana'   => $v['hiragana'],
                'romaji'     => $v['romaji'],
                'meaning'    => $v['arti'],
                'source'     => 'local_sync',
                'created_at' => $now,
            ];
        }
        foreach (array_chunk($jlptVocabBatch, 100) as $chunk) {
            $this->db->table('jlpt_kosakata')->insertBatch($chunk);
        }

        // === 2. SINKRONISASI JLPT_KANJI DARI TABEL KANJI (308 kanji N5-N1) ===
        $kanjiRows = $this->db->table('kanji')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $jlptKanjiBatch = [];
        foreach ($kanjiRows as $k) {
            $lvl = in_array($k['jlpt_level'], ['N5', 'N4', 'N3', 'N2', 'N1'], true) ? $k['jlpt_level'] : 'N5';
            $jlptKanjiBatch[] = [
                'level'        => $lvl,
                'karakter'     => $k['karakter'],
                'meanings'     => $k['arti'],
                'readings_on'  => $k['onyomi'] ?? '-',
                'readings_kun' => $k['kunyomi'] ?? '-',
                'stroke_count' => (int) ($k['strokes'] ?? $k['jumlah_guratan'] ?? 0),
                'source'       => 'local_sync',
                'created_at'   => $now,
            ];
        }
        foreach (array_chunk($jlptKanjiBatch, 100) as $chunk) {
            $this->db->table('jlpt_kanji')->insertBatch($chunk);
        }

        // === 3. JLPT BUNPOU (60 pola: 12 per level N5-N1) ===
        $bunpouData = [
            // N5 (12)
            ['N5','〜は〜です','~wa ~desu','... adalah ...','Menghubungkan topik kalimat dengan predikat kata benda atau kata sifat secara sopan.','私はエンジニアです。','Watashi wa enjinia desu.','Saya adalah seorang insinyur.',1],
            ['N5','〜ています','~te imasu','Sedang ... / Kondisi berlangsung','Menyatakan aksi yang sedang berlangsung sekarang atau kondisi yang menetap.','今、日本語を勉強しています。','Ima, Nihongo o benkyou shite imasu.','Sekarang saya sedang belajar bahasa Jepang.',2],
            ['N5','〜てください','~te kudasai','Tolong ...','Meminta seseorang melakukan sesuatu dengan sopan.','ゆっくり話してください。','Yukkuri hanashite kudasai.','Tolong berbicara dengan pelan.',3],
            ['N5','〜てもいいですか','~te mo ii desu ka','Bolehkah ...?','Meminta izin untuk melakukan suatu tindakan.','ここで写真を撮ってもいいですか。','Koko de shashin o totte mo ii desu ka.','Bolehkah saya mengambil foto di sini?',4],
            ['N5','〜たいです','~tai desu','Ingin ...','Menyatakan keinginan pembicara untuk melakukan suatu kata kerja.','日本へ行きたいです。','Nihon e ikitai desu.','Saya ingin pergi ke Jepang.',5],
            ['N5','〜てはいけません','~te wa ikemasen','Dilarang / Tidak boleh ...','Menyatakan larangan melakukan sesuatu.','ここでタバコを吸ってはいけません。','Koko de tabako o sutte wa ikemasen.','Dilarang merokok di sini.',6],
            ['N5','〜ないでください','~naide kudasai','Tolong jangan ...','Meminta seseorang untuk tidak melakukan suatu tindakan.','写真を撮らないでください。','Shashin o toranaide kudasai.','Tolong jangan mengambil foto.',7],
            ['N5','〜から〜まで','~kara ~made','Dari ... sampai ...','Menunjukkan rentang waktu atau jarak tempat awal hingga akhir.','仕事は九時から五時までです。','Shigoto wa kuji kara goji made desu.','Pekerjaan dari pukul 9 sampai pukul 5.',8],
            ['N5','〜前に','~mae ni','Sebelum ...','Menyatakan aksi yang dilakukan sebelum aksi lain.','寝る前に歯を磨きます。','Neru mae ni ha o migakimasu.','Sebelum tidur saya menggosok gigi.',9],
            ['N5','〜あとで','~ato de','Setelah ...','Menyatakan aksi setelah aksi sebelumnya selesai (V-ta + ato de).','仕事が終わったあとで、食事します。','Shigoto ga owatta ato de, shokuji shimasu.','Setelah pekerjaan selesai, saya makan.',10],
            ['N5','〜ほうがいいです','~hou ga ii desu','Sebaiknya ...','Memberikan saran positif (V-ta) atau larangan halus (V-nai).','毎日復習したほうがいいです。','Mainichi fukushuu shita hou ga ii desu.','Sebaiknya mengulang pelajaran setiap hari.',11],
            ['N5','〜ましょうか','~mashou ka','Bagaimana kalau saya ...? / Mari kita ...','Menawarkan bantuan kepada lawan bicara atau mengajak melakukan sesuatu bersama.','荷物をお持ちしましょうか。','Nimotsu o omochi shimashou ka.','Bolehkah saya bantu bawakan barangnya?',12],

            // N4 (12)
            ['N4','〜ことができます','~koto ga dekimasu','Bisa / Dapat ...','Menyatakan kemampuan atau kemungkinan melakukan suatu tindakan.','私は漢字を読むことができます。','Watashi wa kanji o yomu koto ga dekimasu.','Saya bisa membaca kanji.',13],
            ['N4','〜たことがあります','~ta koto ga arimasu','Pernah ...','Menyatakan pengalaman hidup di masa lampau.','東京へ行ったことがありますか。','Toukyou e itta koto ga arimasu ka.','Apakah Anda pernah pergi ke Tokyo?',14],
            ['N4','〜なければなりません','~nakereba narimasen','Harus ...','Menyatakan kewajiban melakukan suatu hal.','規則を守らなければなりません。','Kisoku o mamoranakereba narimasen.','Harus mematuhi peraturan.',15],
            ['N4','〜つもりです','~tsumori desu','Berencana untuk ...','Menyatakan niat atau rencana yang sudah diputuskan.','来年、日本で働くつもりです。','Rainen, Nihon de hataraku tsumori desu.','Tahun depan saya berencana bekerja di Jepang.',16],
            ['N4','〜てみます','~te mimasu','Mencoba melakukan ...','Mencoba suatu hal untuk melihat hasilnya.','日本語で話してみます。','Nihongo de hanashite mimasu.','Saya akan mencoba berbicara dalam bahasa Jepang.',17],
            ['N4','〜てしまいます','~te shimaimasu','Selesai tuntas / Terlanjur ...','Menyatakan penyelesaian tuntas atau penyesalan karena ketidaksengajaan.','財布を電車に忘れてしまいました。','Saifu o densha ni wasurete shimaimashita.','Saya terlanjur melupakan dompet di kereta.',18],
            ['N4','〜ておきます','~te okimasu','Melakukan persiapan sebelumnya','Melakukan suatu tindakan terlebih dahulu agar siap untuk nanti.','会議の前に資料を読んでおきます。','Kaigi no mae ni shiryou o yonde okimasu.','Saya membaca materi terlebih dahulu sebelum rapat.',19],
            ['N4','〜てあります','~te arimasu','Sudah dalam keadaan ter-...','Menunjukkan kondisi hasil tindakan seseorang yang masih terlihat.','壁にカレンダーが貼ってあります。','Kabe ni karendaa ga hatte arimasu.','Di dinding sudah tertempel kalender.',20],
            ['N4','〜そうです (Kabar / Kelihatan)','~sou desu','Katanya ... / Kelihatannya ...','Bentuk kamus + そうです berarti "katanya"; V-masu/Adj stem + そうです berarti "tampak akan...".','雨が降りそうです。','Ame ga furisou desu.','Sepertinya akan turun hujan.',21],
            ['N4','〜ために','~tame ni','Demi / Untuk / Karena','Menyatakan tujuan (V-kamus/KBの) atau penyebab.','家族のために一生懸命働きます。','Kazoku no tame ni isshoukenmei hatarakimasu.','Saya bekerja keras demi keluarga.',22],
            ['N4','〜ように','~you ni','Agar / Supaya','Menyatakan tujuan dengan kata kerja potensial atau negatif.','忘れないようにメモを取ります。','Wasurenai you ni memo o torimasu.','Saya mencatat agar tidak lupa.',23],
            ['N4','〜ていただけますか','~te itadakemasu ka','Bisakah Anda tolong ...? (sopan)','Meminta bantuan lawan bicara dengan tingkat kesopanan tinggi.','もう一度説明していただけますか。','Mou ichido setsumei shite itadakemasu ka.','Bisakah Anda menjelaskan sekali lagi?',24],

            // N3 (12)
            ['N3','〜おかげで','~okage de','Berkat ...','Menyatakan penyebab dari hasil yang positif/menguntungkan.','先生のおかげで合格できました。','Sensei no okage de goukaku dekimashita.','Berkat guru, saya bisa lulus.',25],
            ['N3','〜せいで','~sei de','Gara-gara / Akibat ...','Menyatakan penyebab dari hasil yang negatif/merugikan.','雨のせいで電車が遅れました。','Ame no sei de densha ga okuremashita.','Gara-gara hujan, kereta terlambat.',26],
            ['N3','〜ようにしています','~you ni shite imasu','Berusaha membiasakan diri ...','Menunjukkan upaya rutin yang dilakukan dengan sadar.','毎日水をたくさん飲むようにしています。','Mainichi mizu o takusan nomu you ni shite imasu.','Saya berusaha membiasakan minum banyak air setiap hari.',27],
            ['N3','〜ことになります','~koto ni narimasu','Diputuskan bahwa / Jadinya ...','Keputusan yang dibuat oleh organisasi atau keadaan eksternal.','来月から大阪で働くことになりました。','Raigetsu kara Oosaka de hataraku koto ni narimashita.','Diputuskan bahwa mulai bulan depan saya bekerja di Osaka.',28],
            ['N3','〜わけにはいかない','~wake ni wa ikanai','Tidak bisa begitu saja ... (secara moral/aturan)','Tidak dapat melakukan sesuatu karena tanggung jawab atau norma sosial.','大事な会議があるので、休むわけにはいかない。','Daiji na kaigi ga aru node, yasumu wake ni wa ikanai.','Karena ada rapat penting, saya tidak bisa absen begitu saja.',29],
            ['N3','〜はずだ','~hazu da','Seharusnya / Pasti (berdasarkan logika)','Keyakinan kuat berdasarkan bukti atau perhitungan logis.','彼は5年も日本に住んでいるから、日本語が上手なはずだ。','Kare wa gonen mo Nihon ni sunde iru kara, Nihongo ga jouzu na hazu da.','Karena sudah tinggal di Jepang 5 tahun, dia pasti mahir bahasa Jepang.',30],
            ['N3','〜ばかりに','~bakari ni','Hanya gara-gara ... (hasil buruk)','Menyatakan penyesalan bahwa hanya karena satu hal kecil terjadi akibat buruk.','寝坊したばかりに、大切な面接に遅れてしまった。','Nebou shita bakari ni, taisetsu na mensetsu ni okurete shimatta.','Hanya gara-gara kesiangan, saya terlambat wawancara penting.',31],
            ['N3','〜最中に','~saichuu ni','Tepat di tengah-tengah ...','Menunjukkan kejadian mendadak saat sedang sibuk melakukan sesuatu.','会議の最中に電話が鳴った。','Kaigi no saichuu ni denwa ga natta.','Di tengah-tengah rapat, telepon berdering.',32],
            ['N3','〜によって','~ni yotte','Oleh / Tergantung / Melalui','Menunjukkan pelaku, variasi/keragaman, atau metode.','習慣は国によって違います。','Shuukan wa kuni ni yotte chigaimasu.','Kebiasaan berbeda tergantung negaranya.',33],
            ['N3','〜にとって','~ni totte','Bagi / Menurut sudut pandang ...','Menunjukkan pihak yang merasakan atau menilai sesuatu.','私にとって健康が一番大切です。','Watashi ni totte kenkou ga ichiban taisetsu desu.','Bagi saya, kesehatan adalah yang terpenting.',34],
            ['N3','〜うちに','~uchi ni','Selagi masih ...','Melakukan sesuatu sebelum kondisi berubah atau terjadi sesuatu selama kondisi berlangsung.','忘れないうちにメモしておこう。','Wasurenai uchi ni memo shite okou.','Mari catat selagi belum lupa.',35],
            ['N3','〜てばかりいる','~te bakari iru','Melulu melakukan ...','Melakukan satu tindakan berulang kali secara berlebihan.','弟はスマホを見てばかりいる。','Otouto wa sumaho o mite bakari iru.','Adik laki-laki saya melihat HP melulu.',36],

            // N2 (12)
            ['N2','〜にもかかわらず','~ni mo kakawarazu','Meskipun / Terlepas dari ...','Menunjukkan hasil yang berlawanan dengan kondisi sebelumnya secara formal.','大雪にもかかわらず、列車は運行している。','Ooyuki ni mo kakawarazu, ressha wa unkou shite iru.','Meskipun salju lebat, kereta tetap beroperasi.',37],
            ['N2','〜に違いない','~ni chigainai','Pasti / Tidak diragukan lagi','Dugaan yang sangat kuat dari pembicara.','この問題は時間がかかるに違いない。','Kono mondai wa jikan ga kakaru ni chigainai.','Masalah ini pasti memakan waktu.',38],
            ['N2','〜をもとに','~o moto ni','Berdasarkan / Berlandaskan ...','Menggunakan data atau pengalaman sebagai bahan dasar.','調査結果をもとに報告書を作成した。','Chousa kekka o moto ni houkokusho o sakusei shita.','Saya membuat laporan berdasarkan hasil survei.',39],
            ['N2','〜ざるを得ない','~zaru o enai','Mau tidak mau harus ...','Menyatakan situasi di mana tidak ada pilihan lain selain melakukan sesuatu.','台風なので、旅行を中止せざるを得ない。','Taifuu na node, ryokou o chuushi sezaru o enai.','Karena topan, mau tidak mau perjalanan harus dibatalkan.',40],
            ['N2','〜ばかりでなく','~bakari de naku','Tidak hanya ..., tetapi juga ...','Menambahkan informasi lain di luar hal yang sudah disebutkan.','彼は英語ばかりでなく、日本語も話せる。','Kare wa eigo bakari de naku, Nihongo mo hanaseru.','Dia tidak hanya bisa bahasa Inggris, tetapi juga bahasa Jepang.',41],
            ['N2','〜に際して','~ni saishite','Pada kesempatan / Saat menghadapi ...','Menandai momentum resmi dimulainya kegiatan atau peristiwa penting.','新商品の発売に際して、説明会を開いた。','Shinshouhin no hatsubai ni saishite, setsumeikai o hiraita.','Pada kesempatan peluncuran produk baru, diadakan sesi penjelasan.',42],
            ['N2','〜を問わず','~o towazu','Tanpa memandang ...','Menunjukkan tidak ada batasan syarat tertentu.','経験の有無を問わず応募できます。','Keiken no umu o towazu oubou dekimasu.','Dapat melamar tanpa memandang ada tidaknya pengalaman.',43],
            ['N2','〜どころか','~dokoro ka','Jangankan ..., justru ...','Menyangkal klaim awal dan menekankan kondisi sebaliknya yang ekstrem.','休めるどころか、毎日残業が続いている。','Yasumeru dokoro ka, mainichi zangyou ga tsuzuite iru.','Jangankan istirahat, lembur justru berlanjut tiap hari.',44],
            ['N2','〜わりに','~wari ni','Untuk ukuran / Dibandingkan dengan ...','Menyatakan hasil tidak sesuai standar pembandingnya.','この店は値段のわりに料理が美味しい。','Kono mise wa nedan no wari ni ryouri ga oishii.','Untuk ukuran harganya, masakan toko ini enak.',45],
            ['N2','〜にあたって','~ni atatte','Menjelang / Dalam rangka ...','Menandai persiapan menghadapi proyek atau fase baru yang positif.','プロジェクトの開始にあたって方針を確認する。','Purojekuto no kaishi ni atatte houshin o kakunin suru.','Menjelang dimulainya proyek, kami memastikan arah kebijakan.',46],
            ['N2','〜かねない','~kanenai','Bisa saja / Berisiko menimbulkan ...','Menunjukkan kekhawatiran bahwa situasi bisa berujung pada hal buruk.','このまま放置すると、大きな事故になりかねない。','Kono mama houchi suru to, ookina jiko ni narikanenai.','Jika dibiarkan begini, bisa berisiko menjadi kecelakaan besar.',47],
            ['N2','〜つつある','~tsutsu aru','Sedang dalam proses berubah menuju ...','Menyatakan tren perubahan yang sedang berlangsung secara bertahap.','リモートワークが社会に定着しつつある。','Rimooto waaku ga shakai ni teichaku shitsutsu aru.','Kerja jarak jauh sedang berangsur mapan di masyarakat.',48],

            // N1 (12)
            ['N1','〜を余儀なくされる','~o yogi naku sareru','Terpaksa harus ... (karena keadaan)','Ungkapan sangat formal bahwa kondisi eksternal memaksa tindakan tertentu.','不況により、計画の見直しを余儀なくされた。','Fukyou ni yori, keikaku no minaoshi o yogi naku sareta.','Akibat resesi, terpaksa dilakukan peninjauan ulang rencana.',49],
            ['N1','〜に至っては','~ni itatte wa','Adapun sampai pada tahap ...','Menyoroti kasus ekstrem sebagai contoh paling parah atau puncak dari suatu hal.','会議の遅刻に至っては許されない。','Kaigi no chikoku ni itatte wa yurusarenai.','Adapun keterlambatan rapat tidak dapat ditoleransi.',50],
            ['N1','〜ならでは','~nara dewa','Khas / hanya dimiliki oleh ...','Menunjukkan keunikan atau keunggulan positif yang hanya ada pada subjek tersebut.','京都ならではの伝統文化を体験した。','Kyouto nara dewa no dentou bunka o taiken shita.','Saya merasakan budaya tradisional khas Kyoto.',51],
            ['N1','〜といえども','~to iedomo','Sekalipun / meskipun ...','Ungkapan tulis formal yang mengakui suatu status tetapi menegaskan pengecualiannya.','ベテランといえども、油断は禁物だ。','Beteran to iedomo, yudan wa kinmotsu da.','Sekalipun seorang veteran, kelengahan tetap dilarang.',52],
            ['N1','〜に即して','~ni sokushite','Sesuai dengan / berlandaskan ...','Bertindak selaras dengan aturan, kenyataan, atau kondisi lapangan.','現場の実態に即してルールを改定した。','Genba no jittai ni sokushite ruuru o kaitei shita.','Aturan direvisi sesuai dengan kondisi nyata di lapangan.',53],
            ['N1','〜にほかならない','~ni hoka naranai','Tidak lain adalah ...','Menegaskan penyebab atau esensi tunggal dengan sangat kuat.','成功の要因は日々の努力にほかならない。','Seikou no youin wa hibi no doryoku ni hoka naranai.','Faktor keberhasilan tidak lain adalah usaha harian.',54],
            ['N1','〜いかんにかかわらず','~ikan ni kakawarazu','Bagaimana pun keadaan/hasilnya ...','Menyatakan aturan berlaku mutlak terlepas dari kondisi apa pun.','理由のいかんにかかわらず、無断欠勤は厳禁だ。','Riyuu no ikan ni kakawarazu, mudan kekkin wa genkin da.','Apa pun alasannya, absen tanpa izin dilarang keras.',55],
            ['N1','〜ともなると','~tomo naru to','Kalau sudah mencapai tingkat ...','Menunjukkan konsekuensi alami ketika mencapai posisi/skala tinggi.','管理職ともなると責任の重さが違う。','Kanrishoku tomo naru to sekinin no omosa ga chigau.','Kalau sudah posisi manajerial, berat tanggung jawabnya berbeda.',56],
            ['N1','〜極まりない','~kiwamarinai','Amat sangat / Tidak ada batasnya','Menekankan sifat ekstrem hingga puncak (sering bernada kritik/emosi).','安全確認を怠るのは無責任極まりない。','Anzen kakunin o okotaru no wa musekinin kiwamarinai.','Mengabaikan cek keselamatan benar-benar sangat tidak bertanggung jawab.',57],
            ['N1','〜を禁じ得ない','~o kinjienai','Tak kuasa menahan rasa ...','Ungkapan formal bahwa emosi seperti terkejut, sedih, atau kagum tak tertahankan.','そのニュースを聞いて驚きを禁じ得なかった。','Sono nyuusu o kiite odoroki o kinjienakatta.','Mendengar berita itu, saya tak kuasa menahan rasa terkejut.',58],
            ['N1','〜だに','~da ni','Bahkan sekadar ... pun tidak','Menekankan sesuatu bahkan tidak terbayangkan sedikit pun (想像だにしない).','こんな結果になるとは想像だにしなかった。','Konna kekka ni naru towa souzou da ni shinakatta.','Tak pernah terbayangkan sedikit pun akan berakhir seperti ini.',59],
            ['N1','〜てやまない','~te yamanai','Sangat berharap / tiada henti ...','Mengekspresikan harapan atau doa tulus yang mendalam dalam surat/pidato resmi.','皆様のご健康とご活躍を願ってやみません。','Minasama no go-kenkou to go-katsuyaku o negatte yamimasen.','Saya senantiasa mendoakan kesehatan dan kesuksesan Anda sekalian.',60],
        ];

        $this->db->table('jlpt_bunpou')->insertBatch(array_map(static fn($r) => [
            'level' => $r[0], 'pola' => $r[1], 'romaji' => $r[2], 'makna' => $r[3],
            'penjelasan' => $r[4], 'contoh_jepang' => $r[5], 'contoh_romaji' => $r[6],
            'contoh_arti' => $r[7], 'urutan' => $r[8],
        ], $bunpouData));

        // === 4. JLPT DOKKAI (15 bacaan: 3 per level N5-N1) + 15 SOAL DOKKAI ===
        $dokkaiItems = [
            // N5 (3)
            ['level' => 'N5', 'judul' => 'わたしの一日 (Hari Saya)', 'teks' => "私は毎日朝六時に起きます。朝ごはんはパンとコーヒーです。七時半に電車で会社へ行きます。会社は九時から五時までです。夜、家で一時間日本語を勉強します。", 'terjemahan' => "Setiap hari saya bangun pukul 6 pagi. Sarapan saya roti dan kopi. Pukul 7.30 saya pergi ke kantor naik kereta. Jam kerja kantor dari pukul 9 sampai pukul 5. Malam hari, saya belajar bahasa Jepang selama satu jam di rumah.", 'vocab' => [['毎日 (まいにち)','setiap hari'],['電車 (でんしゃ)','kereta listrik'],['会社 (かいしゃ)','perusahaan/kantor']], 'q' => ['この人は何時に会社へ行きますか。', ['六時', '七時半', '九時', '五時'], '七時半', 'Pada teks disebutkan 「七時半に電車で会社へ行きます」 (Pukul 7.30 berangkat ke kantor).']],
            ['level' => 'N5', 'judul' => '日曜日の予定 (Rencana Hari Minggu)', 'teks' => "今週の日曜日は友達と京都へ行きます。京都で古いお寺を見ます。昼ごはんはおいしいうどんを食べるつもりです。夕方五時に帰ります。", 'terjemahan' => "Hari Minggu minggu ini saya akan pergi ke Kyoto bersama teman. Di Kyoto saya akan melihat kuil tua. Untuk makan siang saya berencana makan udon yang enak. Sore pukul 5 saya pulang.", 'vocab' => [['お寺 (おてら)','kuil Buddha'],['つもり','berencana'],['夕方 (ゆうがた)','sore']], 'q' => ['日曜日に誰と京都へ行きますか。', ['家族', '先生', '友達', '一人'], '友達', 'Disebutkan 「友達と京都へ行きます」 (Pergi ke Kyoto bersama teman).']],
            ['level' => 'N5', 'judul' => '新しい部屋 (Kamar Baru)', 'teks' => "私の新しい部屋は駅の近くにあります。あまり広くないですが、とても静かです。部屋の窓から小さい公園が見えます。近くにスーパーと病院もありますから、便利です。", 'terjemahan' => "Kamar baru saya ada di dekat stasiun. Tidak terlalu luas, tetapi sangat tenang. Dari jendela kamar terlihat taman kecil. Di dekatnya ada supermarket dan rumah sakit juga, jadi praktis.", 'vocab' => [['静か (しずか)','tenang'],['公園 (こうえん)','taman'],['便利 (べんり)','praktis']], 'q' => ['この人の部屋はどうですか。', ['広くてにぎやか', '狭くて不便', '静かで便利', '駅から遠い'], '静かで便利', 'Teks menyebut kamar tersebut tenang (とても静か) dan praktis (便利です).']],

            // N4 (3)
            ['level' => 'N4', 'judul' => '日本のゴミ分別 (Pemilahan Sampah di Jepang)', 'teks' => "日本では、ゴミを種類ごとに分けて出さなければなりません。燃えるゴミは火曜日と金曜日に出します。プラスチックやペットボトルは別の日に出します。最初は少し大変でしたが、今は慣れました。", 'terjemahan' => "Di Jepang, sampah harus dipilah menurut jenisnya sebelum dibuang. Sampah yang bisa dibakar dibuang pada hari Selasa dan Jumat. Plastik dan botol PET dibuang di hari yang berbeda. Awalnya agak merepotkan, tetapi sekarang sudah terbiasa.", 'vocab' => [['種類 (しゅるい)','jenis'],['燃えるゴミ','sampah mudah terbakar'],['慣れる (なれる)','terbiasa']], 'q' => ['燃えるゴミはいつ出しますか。', ['毎日', '月曜日と水曜日', '火曜日と金曜日', '土曜日'], '火曜日と金曜日', 'Teks menjelaskan 「燃えるゴミは火曜日と金曜日に出します」.']],
            ['level' => 'N4', 'judul' => 'アルバイトの初日 (Hari Pertama Kerja Paruh Waktu)', 'teks' => "昨日、コンビニのアルバイトを始めました。店長はとても親切で、レジの使い方を丁寧に教えてくれました。最初は緊張しましたが、お客さんが「ありがとう」と言ってくれたので、嬉しかったです。", 'terjemahan' => "Kemarin saya memulai kerja paruh waktu di minimarket. Manajer toko sangat ramah dan mengajari cara memakai mesin kasir dengan teliti. Awalnya saya gugup, tapi karena pelanggan mengucapkan terima kasih, saya merasa senang.", 'vocab' => [['親切 (しんせつ)','ramah/baik hati'],['丁寧 (ていねい)','teliti/sopan'],['緊張 (きんちょう)','gugup']], 'q' => ['この人が嬉しかった理由は何ですか。', ['給料が高かったから', '仕事が早く終わったから', 'お客さんが「ありがとう」と言ったから', '友達が店に来たから'], 'お客さんが「ありがとう」と言ったから', 'Pada kalimat terakhir disebutkan pelanggan mengucapkan terima kasih sehingga ia senang.']],
            ['level' => 'N4', 'judul' => '安全第一のルール (Aturan Keselamatan Utama)', 'teks' => "工場で働く時は、必ずヘルメットと安全靴を着用してください。もし機械が変な音を出したら、自分で直そうとしないで、すぐに機械を止めて班長を呼んでください。", 'terjemahan' => "Saat bekerja di pabrik, pastikan memakai helm dan sepatu keselamatan. Jika mesin mengeluarkan suara aneh, jangan mencoba memperbaikinya sendiri, melainkan segera matikan mesin dan panggil kepala regu.", 'vocab' => [['着用 (ちゃくよう)','pemakaian (APD)'],['班長 (はんちょう)','kepala regu'],['直す (なおす)','memperbaiki']], 'q' => ['機械が変な音を出したら、まずどうしますか。', ['自分で分解して直す', 'そのまま使い続ける', '機械を止めて班長を呼ぶ', '家に帰る'], '機械を止めて班長を呼ぶ', 'Diinstruksikan 「すぐに機械を止めて班長を呼んでください」.']],

            // N3 (3)
            ['level' => 'N3', 'judul' => '睡眠と集中力 (Tidur dan Konsentrasi)', 'teks' => "最近、仕事や勉強の効率を上げるために、睡眠時間を大切にする人が増えています。夜遅くまで起きていると、次の日の集中力が下がってしまいます。たとえ忙しくても、毎日同じ時間に寝るようにすることが効果的です。", 'terjemahan' => "Akhir-akhir ini, orang yang mementingkan waktu tidur demi meningkatkan efisiensi kerja atau belajar semakin bertambah. Jika begadang sampai larut malam, konsentrasi keesokan harinya akan menurun. Meskipun sibuk, berusaha tidur di jam yang sama setiap hari sangatlah efektif.", 'vocab' => [['効率 (こうりつ)','efisiensi'],['集中力 (しゅうちゅうりょく)','daya konsentrasi'],['効果的 (こうかてき)','efektif']], 'q' => ['筆者が勧めている習慣は何ですか。', ['夜遅くまで勉強すること', '毎日同じ時間に寝ること', '昼寝を長くすること', '仕事を減らすこと'], '毎日同じ時間に寝ること', 'Kalimat terakhir menegaskan 「毎日同じ時間に寝るようにすることが効果的です」.']],
            ['level' => 'N3', 'judul' => 'メモを取る習慣 (Kebiasaan Mencatat)', 'teks' => "新しい職場に入ったばかりの頃は、覚えることがたくさんあります。人の記憶には限界があるため、説明を聞く時は必ずメモを取ることが大切です。後からメモを見直すことで、同じ質問を繰り返さずに済みます。", 'terjemahan' => "Saat baru masuk tempat kerja baru, ada banyak hal yang harus dihafal. Karena ingatan manusia terbatas, penting untuk selalu mencatat saat mendengar penjelasan. Dengan meninjau catatan nanti, kita tidak perlu mengulang pertanyaan yang sama.", 'vocab' => [['限界 (げんかい)','batas'],['見直す (みなおす)','meninjau ulang'],['繰り返す','mengulang']], 'q' => ['メモを取ることの利点として述べられているのはどれか。', ['仕事が半分に減ること', '同じ質問を繰り返さずに済むこと', '給料がすぐ上がること', 'メモを人に売れること'], '同じ質問を繰り返さずに済むこと', 'Teks menjelaskan dengan meninjau catatan, kita terhindar dari mengulang pertanyaan yang sama.']],
            ['level' => 'N3', 'judul' => '日本の季節と引っ越し (Musim Jepang & Pindah Rumah)', 'teks' => "日本では3月から4月にかけて引っ越しをする人が非常に多くなります。新入社員の入社や大学の入学がこの時期に集中しているからです。そのため、この時期は引っ越し会社の予約が取りにくく、料金も普段より高くなる傾向があります。", 'terjemahan' => "Di Jepang, orang yang pindah rumah sangat banyak dari Maret hingga April. Karena masuknya karyawan baru dan mahasiswa baru terpusat di periode ini. Akibatnya, reservasi perusahaan pindahan sulit didapat dan biayanya cenderung lebih mahal dari biasanya.", 'vocab' => [['集中 (しゅうちゅう)','terpusat'],['予約 (よやく)','reservasi'],['傾向 (けいこう)','kecenderungan']], 'q' => ['3月〜4月に引っ越し料金が高くなる理由は何ですか。', ['天気が悪いから', '新入社や入学で引っ越しが集中するから', 'トラックが少ないから', '法律で決まっているから'], '新入社や入学で引っ越しが集中するから', 'Disebutkan bahwa masuk kerja dan masuk universitas terpusat di periode tersebut.']],

            // N2 (3)
            ['level' => 'N2', 'judul' => 'テレワークの課題と工夫 (Tantangan & Strategi Kerja Jarak Jauh)', 'teks' => "テレワークが普及したことで、通勤時間が減り、自分の時間を確保しやすくなった。その一方で、同僚との雑談が減ったせいで、相談しづらいと感じる社員も少なくない。そのため、短いオンライン朝礼を取り入れる企業が増えている。", 'terjemahan' => "Dengan meluasnya telework, waktu komuter berkurang dan waktu pribadi lebih mudah diatur. Di sisi lain, akibat berkurangnya obrolan ringan dengan rekan kerja, tidak sedikit karyawan yang merasa sulit berkonsultasi. Oleh karena itu, perusahaan yang menerapkan apel pagi online singkat semakin bertambah.", 'vocab' => [['普及 (ふきゅう)','penyebaran luas'],['雑談 (ざつだん)','obrolan ringan'],['取り入れる','menerapkan']], 'q' => ['オンライン朝礼を取り入れる理由は何ですか。', ['通勤時間を増やすため', '相談しやすい環境を作るため', '残業時間を延ばすため', '会議をなくすため'], '相談しやすい環境を作るため', 'Karena berkurangnya obrolan ringan membuat karyawan sulit berkonsultasi, maka dibuat apel pagi online.']],
            ['level' => 'N2', 'judul' => 'キャッシュレス決済の普及 (Meluasnya Pembayaran Nontunai)', 'teks' => "近年、日本でもスマートフォンやICカードを使ったキャッシュレス決済が急速に広がっている。レジでの支払いが迅速になるだけでなく、購入履歴を自動で家計簿に記録できる点も支持されている。一方で、停電時や通信障害への備えとして、少額の現金を持ち歩く人も依然として多い。", 'terjemahan' => "Belakangan ini di Jepang pembayaran nontunai lewat ponsel dan kartu IC menyebar pesat. Selain mempercepat pembayaran di kasir, kemampuan mencatat riwayat belanja ke buku anggaran otomatis juga disukai. Di sisi lain, sebagai persiapan saat mati listrik atau gangguan jaringan, banyak orang masih membawa uang tunai secukupnya.", 'vocab' => [['急速に','secara pesat'],['家計簿 (かけいぼ)','buku catatan keuangan rumah tangga'],['依然として','masih tetap']], 'q' => ['現金を持ち歩く人がいる理由として正しいものはどれか。', ['ポイントが貯まるから', '停電や通信障害に備えるため', 'カードが使えない店が多いから', 'お釣りが欲しいから'], '停電や通信障害に備えるため', 'Teks menyebut 「停電時や通信障害への備えとして」.']],
            ['level' => 'N2', 'judul' => '異文化理解とコミュニケーション (Pemahaman Lintas Budaya)', 'teks' => "海外から来た人材と共に働く職場では、「言わなくても分かるだろう」という前提は通用しない。日本の職場特有の曖昧な表現を避け、目的や期限を明確に言語化することが、双方の誤解を防ぎ、円滑なチームワークにつながる。", 'terjemahan' => "Di tempat kerja yang berkolaborasi dengan talenta mancanegara, asumsi 'pasti mengerti tanpa perlu diucapkan' tidak berlaku. Menghindari ungkapan ambigu khas tempat kerja Jepang serta menyatakan tujuan dan tenggat secara jelas mencegah salah paham kedua pihak dan menghasilkan kerja tim yang lancar.", 'vocab' => [['前提 (ぜんてい)','asumsi/prasyarat'],['言語化 (げんごか)','mengungkapkan dengan kata-kata jelas'],['円滑 (えんかつ)','lancar/harmonis']], 'q' => ['筆者が職場で重要だと述べていることは何ですか。', ['曖昧な表現を増やすこと', '目的や期限を明確に言葉で伝えること', 'すべてメールで済ませること', '話さずに察すること'], '目的や期限を明確に言葉で伝えること', 'Teks menekankan perlunya menyatakan tujuan dan tenggat secara jelas (明確に言語化する).']],

            // N1 (3)
            ['level' => 'N1', 'judul' => 'AI時代における人間の役割 (Peran Manusia di Era AI)', 'teks' => "生成AIの進歩により、定型的な文書作成やデータ分析は自動化されつつある。しかし、技術がどれほど高度化しようとも、現場の文脈を踏まえて最終的な責任を負うのは人間にほかならない。したがって、今後は単なる作業能力よりも、適切な問いを立てる力が問われるだろう。", 'terjemahan' => "Berkat kemajuan AI generatif, penyusunan dokumen rutin dan analisis data mulai terotomatisasi. Namun, secanggih apa pun teknologinya, yang memikul tanggung jawab akhir berdasarkan konteks lapangan tak lain adalah manusia. Oleh sebab itu, ke depannya kemampuan merumuskan pertanyaan yang tepat akan lebih dituntut daripada sekadar kemampuan kerja rutin.", 'vocab' => [['定型的 (ていけいてき)','bersifat rutin/pola tetap'],['踏まえて','mempertimbangkan/berpijak pada'],['問われる','dipertanyakan/dituntut']], 'q' => ['筆者の主張に最も近いものはどれか。', ['AIがすべての責任を負うべきだ', '作業能力だけが最も重要になる', '文脈を判断し問いを立てる力が重要だ', '文書作成の自動化は止めるべきだ'], '文脈を判断し問いを立てる力が重要だ', 'Paragraf menyimpulkan manusia tetap memikul tanggung jawab konteks dan dituntut mampu merumuskan pertanyaan yang tepat.']],
            ['level' => 'N1', 'judul' => '情報の信頼性と批判的思考 (Kredibilitas Informasi & Berpikir Kritis)', 'teks' => "SNSの普及により誰もが情報を発信できる時代にあって、情報の真偽を見極めるリテラシーが不可欠となっている。一見すると客観的に見える統計データであっても、切り取り方次第で印象は大きく変わる。ゆえに、複数の一次情報に当たり、前提条件を検証する姿勢が求められる。", 'terjemahan' => "Di era di mana siapa pun bisa menyebarkan informasi lewat medsos, literasi untuk memilah kebenaran informasi menjadi mutlak diperlukan. Bahkan data statistik yang sepintas tampak objektif pun kesannya bisa berubah drastis tergantung cara pemotongannya. Oleh karenanya, dituntut sikap memeriksa beberapa sumber primer dan memverifikasi prasyaratnya.", 'vocab' => [['真偽 (しんぎ)','benar atau palsunya'],['見極める','menilai dengan jeli'],['一次情報','sumber informasi primer']], 'q' => ['筆者が統計データを見る際に注意すべきだとしている点はどれか。', ['文字の大きさだけを見ること', 'SNSのいいね数で判断すること', '切り取り方に惑わされず前提条件を検証すること', '匿名の発信をすべて信じること'], '切り取り方に惑わされず前提条件を検証すること', 'Teks menekankan pentingnya mengecek sumber primer dan memverifikasi kondisi/konteks data.']],
            ['level' => 'N1', 'judul' => '長期的な人材育成の意義 (Makna Pengembangan SDM Jangka Panjang)', 'teks' => "目先の業績向上を急ぐあまり、若手社員への教育投資を削減する企業は少なくない。だが、現場のノウハウが次世代へ継承されなければ、組織の競争力は徐々に失われていく。短期的な効率を追求しつつも、人を育てる余力を残すことこそ、持続的な成長の要なのである。", 'terjemahan' => "Karena terlalu tergesa mengejar peningkatan kinerja jangka pendek, tidak sedikit perusahaan yang memangkas investasi pelatihan bagi karyawan muda. Namun, jika keahlian lapangan tidak diwariskan ke generasi berikutnya, daya saing organisasi perlahan akan hilang. Menyisakan ruang untuk membina manusia sembari mengejar efisiensi jangka pendek adalah inti pertumbuhan berkelanjutan.", 'vocab' => [['目先の (めさきの)','jangka pendek/di depan mata'],['継承 (けいしょう)','pewarisan'],['要 (かなめ)','inti/poros utama']], 'q' => ['組織の持続的な成長に不可欠なものとして筆者が挙げているのはどれか。', ['教育投資を完全に廃止すること', '次世代へノウハウを継承し人を育てること', '若手社員を採用しないこと', '短期的な利益だけを最優先すること'], '次世代へノウハウを継承し人を育てること', 'Kalimat terakhir menegaskan membina SDM dan mewariskan keahlian adalah kunci pertumbuhan berkelanjutan.']],
        ];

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

        // === 5. JLPT CHOUKAI (15 audio latihan: 3 per level N5-N1) ===
        $choukaiItems = [
            ['N5','Percakapan di Toko','男：すみません、このりんごはいくらですか。 女：一つ百五十円です。 男：じゃあ、二つください。','1.0','男の人はいくら払いますか。',['百五十円','三百円','二百円','四百円'],'三百円','Satu apel 150 yen, laki-laki membeli dua buah (二つください), jadi 300 yen.',1],
            ['N5','Jadwal Berangkat','女：明日の電車は何時ですか。 男：朝の八時十五分です。 女：分かりました。八時に駅で会いましょう。','0.9','二人は何時に駅で会いますか。',['七時十五分','八時','八時十五分','九時'],'八時','Mereka sepakat bertemu di stasiun pukul 8.00.',2],
            ['N5','Memesan Minuman','女：コーヒーと紅茶、どちらがいいですか。 男：今日は暑いですね。冷たいお茶をお願いします。','0.9','男の人は何を飲みますか。',['熱いコーヒー','紅茶','冷たいお茶','牛乳'],'冷たいお茶','Laki-laki meminta teh dingin (冷たいお茶をお願いします).',3],

            ['N4','Rencana Akhir Pekan','男：今週の日曜日、映画を見に行きませんか。 女：すみません、日曜日は友達の引っ越しを手伝うんです。土曜日なら大丈夫ですよ。','1.0','女の人はどうして日曜日に行けませんか。',['仕事があるから','病気だから','友達の手伝いをするから','試験があるから'],'友達の手伝いをするから','Perempuan berkata akan membantu pindahan teman pada hari Minggu.',4],
            ['N4','Aturan Pabrik','工場長：明日から新しい機械を使います。作業の前に必ず手袋とヘルメットをつけてください。安全第一です。','0.9','作業の前に何をしなければなりませんか。',['機械を洗う','手袋とヘルメットをつける','報告書を書く','休憩する'],'手袋とヘルメットをつける','Wajib memakai sarung tangan dan helm sebelum bekerja.',5],
            ['N4','Pesanan Restoran','女：すみません、ラーメンを二つお願いします。 男：かしこまりました。お飲み物はいかがですか。 女：お水で結構です。','1.0','女の人は飲み物に何を頼みましたか。',['ビール','お茶','お水','コーヒー'],'お水','Perempuan memilih air putih saja (お水で結構です).',6],

            ['N3','Perubahan Jadwal Rapat','女：田中さん、今日の三時の会議ですが、部長が急に出張になったので、明日の午前十時に変更になりました。 男：承知しました。資料も明日までに直しておきます。','1.0','会議はいつになりましたか。',['今日の午後三時','今日の午前十時','明日の午前十時','明日の午後三時'],'明日の午前十時','Rapat dipindahkan ke besok jam 10 pagi.',7],
            ['N3','Pengingat Dokumen','男：佐藤さん、来週の研修の申込書はもう出しましたか。 女：あ、すみません、今日中に書いて提出します。 男：締切は明日の正午までだから忘れないでね。','1.0','申込書の締切はいつですか。',['今日中','明日の正午','来週の月曜日','昨日の夕方'],'明日の正午','Tenggatnya besok siang jam 12 (明日の正午まで).',8],
            ['N3','Laporan Gangguan Printer','女：あれ、2階のコピー機が動かなくなりましたね。 男：紙が詰まったのかもしれません。まず電源を切って、総務部に連絡しましょう。','1.0','二人はこれからまず何をしますか。',['新しいコピー機を買う','電源を切って総務部に連絡する','そのまま帰る','3階へ行く'],'電源を切って総務部に連絡する','Mematikan daya lalu menghubungi bagian umum (総務部).',9],

            ['N2','Pengumuman Stasiun','アナウンス：まもなく二番線に東京行きの急行がまいります。この電車は途中の横浜には止まりませんのでご注意ください。','1.0','この電車について正しいものはどれですか。',['一番線に来る','横浜に止まる','横浜には止まらない','各駅停車である'],'横浜には止まらない','Kereta ekspres ini tidak berhenti di Yokohama.',10],
            ['N2','Diskusi Proyek IT','男：新機能のテストは順調ですか。 女：基本機能は問題ありませんが、アクセスが集中した時の処理速度をもう少し改善する必要があります。','1.0','女の人によると、何が課題ですか。',['デザインの色','アクセス集中時の処理速度','予算の不足','社員の遅刻'],'アクセス集中時の処理速度','Kecepatan pemrosesan saat akses memuncak perlu ditingkatkan.',11],
            ['N2','Konfirmasi Pengiriman','男：御社から届いた部品を確認したところ、注文した数より2箱足りませんでした。 女：大変申し訳ございません。すぐに在庫を確認し、本日中に追加発送いたします。','1.0','女の人はこの後どうしますか。',['注文をキャンセルする','在庫を確認して本日中に追加発送する','来月まで待ってもらう','返品を求める'],'在庫を確認して本日中に追加発送する','Mengecek stok dan mengirim kekurangannya hari ini juga.',12],

            ['N1','Diskusi Kebijakan','男：新システムの導入で一時的にコストは増えますが、長期的には残業時間の削減につながります。 女：確かに初期投資は必要ですが、現場の負担軽減を優先すべきですね。','1.0','二人の意見として最も合っているのはどれか。',['コストが増えるので導入を見送るべきだ','負担軽減のため導入に前向きである','残業時間を増やす必要がある','現場の意見は無視してよい'],'負担軽減のため導入に前向きである','Keduanya sepakat memprioritaskan pengurangan beban kerja lapangan.',13],
            ['N1','Evaluasi Pasar','女：今回の調査では、価格の安さよりもアフターサービスの充実度を重視する消費者が過半数を占めました。 男：なるほど。では、購入後のサポート体制を前面に打ち出す戦略に切り替えましょう。','1.0','今後の戦略として決まったのはどれか。',['大幅な値下げを行う','購入後のサポート体制をアピールする','調査をやり直す','広告をすべて止める'],'購入後のサポート体制をアピールする','Strategi diarahkan menonjolkan dukungan purnajual (サポート体制).',14],
            ['N1','Rapat Krisis Sistem','男：セキュリティの脆弱性が報告された以上、たとえ利用者に一時的な不便を強いることになっても、メンテナンスを即座に実施せざるを得ません。 女：異論はありません。周知文を至急作成します。','1.0','二人はメンテナンスについてどう判断したか。',['来月まで延期する','利用者の苦情を恐れて中止する','不便が生じても即座に実施する','一部の社員だけで秘密にする'],'不便が生じても即座に実施する','Sepakat melaksanakan pemeliharaan segera demi keamanan.',15],
        ];

        $this->db->table('jlpt_choukai')->insertBatch(array_map(static fn($r) => [
            'level' => $r[0], 'judul' => $r[1], 'audio_script' => $r[2],
            'kecepatan_default' => $r[3], 'pertanyaan' => $r[4],
            'pilihan' => json_encode($r[5], JSON_UNESCAPED_UNICODE),
            'jawaban_benar' => $r[6], 'pembahasan' => $r[7], 'urutan' => $r[8],
        ], $choukaiItems));

        // === 6. BANK SOAL UJIAN (Moji-Goi, Bunpou, Choukai) N5 - N1 (60 soal + 15 Dokkai = 75 soal) ===
        $soalData = [
            // N5 (12)
            ['N5','moji_goi','Bacaan Kanji Dasar','「学校」の読み方はどれですか。',['がっこう','がくこう','かっこう','がこ'],'がっこう','学校 dibaca がっこう (gakkou).',null,1],
            ['N5','moji_goi','Kosakata Sehari-hari','毎朝、六時に［ ］。',['おきます','ねます','いきます','かえります'],'おきます','Pada pagi hari jam 6 yang paling tepat adalah 起きます (bangun tidur).',null,2],
            ['N5','moji_goi','Bacaan Kanji Waktu','「日曜日」の読み方はどれですか。',['にちようび','ひようび','にちよび','かようび'],'にちようび','日曜日 dibaca にちようび (hari Minggu).',null,3],
            ['N5','moji_goi','Bacaan Kanji Angka','「一万円」の読み方はどれですか。',['いちまんえん','ひとまんえん','いっせんえん','いちえん'],'いちまんえん','一万円 dibaca いちまんえん (10.000 yen).',null,4],
            ['N5','bunpou','Partikel Dasar','私は毎日バス［ ］会社へ行きます。',['に','で','を','が'],'で','Alat transportasi ditandai dengan partikel で.',null,5],
            ['N5','bunpou','Bentuk -te Izin','ここで写真を［ ］もいいですか。',['とる','とって','とった','とらない'],'とって','Pola izin menggunakan bentuk-te + もいいですか.',null,6],
            ['N5','bunpou','Partikel Keberadaan','机の上に本［ ］あります。',['を','に','が','で'],'が','Pola keberadaan benda memakai [Benda] が あります.',null,7],
            ['N5','bunpou','Larangan Halus','ここに車を［ ］ください。',['とめないで','とめて','とめる','とめない'],'とめないで','Tolong jangan parkir = とめないでください.',null,8],
            ['N5','bunpou','Bentuk Lampau Sifat','昨日の試験は［ ］です。',['むずかしかった','むずかしいかった','むずかしく','むずかしいだ'],'むずかしかった','Lampau positif kata sifat-i: 難しい → 難しかった.',null,9],
            ['N5','choukai','Menyimak Harga','（音声を聞いて答えてください）男の人はりんごをいくつ買いましたか。',['一つ','二つ','三つ','四つ'],'二つ','Dalam percakapan laki-laki berkata 「じゃあ、二つください」.', '男：このりんごはいくらですか。女：百五十円です。男：じゃあ、二つください。',10],
            ['N5','choukai','Menyimak Waktu','（音声を聞いて答えてください）二人は何時に会いますか。',['七時','八時','八時十五分','九時'],'八時','Mereka sepakat bertemu pukul 8.00 di stasiun.', '女：明日の電車は何時ですか。男：八時十五分です。女：じゃあ、八時に駅で会いましょう。',11],
            ['N5','choukai','Menyimak Minuman','（音声を聞いて答えてください）男の人は何を飲みますか。',['コーヒー','紅茶','冷たいお茶','水'],'冷たいお茶','Laki-laki memesan 「冷たいお茶をお願いします」.', '女：コーヒーと紅茶、どちらがいいですか。男：暑いですね。冷たいお茶をお願いします。',12],

            // N4 (12)
            ['N4','moji_goi','Kosakata Kerja','仕事が終わったら、上司に［ ］します。',['ほうこく','しつもん','りょこう','けっこん'],'ほうこく','Setelah selesai bekerja, melapor kepada atasan (報告します).',null,13],
            ['N4','moji_goi','Bacaan Kanji N4','「経験」の読み方はどれですか。',['けいけん','きけん','けいかく','けいさつ'],'けいけん','経験 dibaca けいけん (pengalaman).',null,14],
            ['N4','moji_goi','Bacaan Kanji N4','「準備」の読み方はどれですか。',['じゅんび','じゅうび','しゅんび','じゅんぴ'],'じゅんび','準備 dibaca じゅんび (persiapan).',null,15],
            ['N4','moji_goi','Kosakata Sifat N4','この機械はとても［ ］ですから、気をつけてください。',['きけん','あんぜん','しんせつ','べんり'],'きけん','Karena harus berhati-hati, berarti berbahaya (危険).',null,16],
            ['N4','bunpou','Pengalaman Lampau','私は日本へ行った［ ］があります。',['こと','もの','つもり','よう'],'こと','Menyatakan "pernah" memakai kata kerja bentuk-ta + ことがあります.',null,17],
            ['N4','bunpou','Kewajiban','工場ではヘルメットをかぶら［ ］。',['なければなりません','てもいいです','つもりです','ことができます'],'なければなりません','Menyatakan kewajiban di pabrik memakai bentuk-nai + なければなりません.',null,18],
            ['N4','bunpou','Persiapan Awal','お客さんが来る前に、部屋を掃除して［ ］。',['おきます','みます','しまいます','あります'],'おきます','Melakukan sesuatu sebagai persiapan sebelumnya memakai 〜ておきます.',null,19],
            ['N4','bunpou','Tujuan','日本語が上手になる［ ］、毎日練習しています。',['ように','ために','そうに','ことに'],'ように','Diikuti kata kerja potensial/keadaan (上手になる) menggunakan ように.',null,20],
            ['N4','bunpou','Perbandingan Negatif','今年の夏は去年［ ］暑くないです。',['ほど','より','しか','だけ'],'ほど','Perbandingan pada kalimat negatif memakai ほど ("tidak sepanas").',null,21],
            ['N4','choukai','Menyimak Rencana','（音声を聞いて答えてください）女の人は何曜日に映画に行けますか。',['金曜日','土曜日','日曜日','月曜日'],'土曜日','Perempuan berkata 「土曜日なら大丈夫ですよ」.', '男：日曜日、映画に行きませんか。女：日曜日は引っ越しを手伝うんです。土曜日なら大丈夫ですよ。',22],
            ['N4','choukai','Menyimak Aturan','（音声を聞いて答えてください）作業の前に何をつけますか。',['帽子と靴','手袋とヘルメット','めがねとマスク','エプロン'],'手袋とヘルメット','Diinstruksikan memakai sarung tangan dan helm.', '工場長：作業の前に必ず手袋とヘルメットをつけてください。',23],
            ['N4','choukai','Menyimak Restoran','（音声を聞いて答えてください）女の人は飲み物に何を頼みましたか。',['お茶','コーヒー','お水','ジュース'],'お水','Perempuan berkata 「お水で結構です」.', '男：お飲み物はいかがですか。女：お水で結構です。',24],

            // N3 (12)
            ['N3','moji_goi','Kosakata N3','問題を［ ］するために話し合いました。',['かいけつ','けいさん','あんない','そつぎょう'],'かいけつ','Menyelesaikan masalah = 問題を解決する (kaiketsu suru).',null,25],
            ['N3','moji_goi','Bacaan Kanji N3','「責任」の読み方はどれですか。',['せきにん','せいにん','しゃくにん','せきじん'],'せきにん','責任 dibaca せきにん (tanggung jawab).',null,26],
            ['N3','moji_goi','Bacaan Kanji N3','「提出」の読み方はどれですか。',['ていしゅつ','ていしゅう','だいしゅつ','ていしゅ'],'ていしゅつ','提出 dibaca ていしゅつ (penyerahan dokumen).',null,27],
            ['N3','moji_goi','Kosakata Kerja N3','作業の［ ］を締切までに提出してください。',['ほうこくしょ','きゅうりょう','ざんぎょう','ちこく'],'ほうこくしょ','Menyerahkan laporan (報告書) sebelum tenggat waktu.',null,28],
            ['N3','bunpou','Sebab Positif','皆さんの協力の［ ］、イベントは成功しました。',['おかげで','せいで','ために','わりに'],'おかげで','Hasil positif memakai 〜のおかげで ("berkat...").',null,29],
            ['N3','bunpou','Upaya Rutin','健康のために毎日歩く［ ］しています。',['ように','ことに','そうに','だけに'],'ように','Kebiasaan yang diusahakan memakai ようにしています.',null,30],
            ['N3','bunpou','Keputusan Organisasi','来月から東京支社で働く［ ］。',['ことになりました','ことにしました','わけがありません','ばかりです'],'ことになりました','Keputusan dari perusahaan/luar memakai ことになりました.',null,31],
            ['N3','bunpou','Kewajiban Moral','大切な会議があるので、休む［ ］。',['わけにはいかない','はずがない','に違いない','かもしれない'],'わけにはいかない','Tidak bisa absen begitu saja karena tanggung jawab = わけにはいかない.',null,32],
            ['N3','bunpou','Logika Kuat','彼は毎日練習しているから、合格する［ ］だ。',['はず','せい','おかげ','もの'],'はず','Keyakinan logis ("seharusnya/pasti") memakai はずだ.',null,33],
            ['N3','choukai','Menyimak Jadwal Kantor','（音声を聞いて答えてください）会議はいつになりましたか。',['今日の三時','明日の十時','明日の三時','来週の十時'],'明日の十時','Rapat diubah menjadi besok pukul 10 pagi.', '女：今日の三時の会議ですが、明日の午前十時に変更になりました。男：承知しました。',34],
            ['N3','choukai','Menyimak Deadline','（音声を聞いて答えてください）申込書の締切はいつですか。',['今日中','明日の正午','来週','昨日'],'明日の正午','Batas waktu hingga besok tengah hari (明日の正午).', '男：締切は明日の正午までだから忘れないでね。',35],
            ['N3','choukai','Menyimak Masalah Kantor','（音声を聞いて答えてください）コピー機が動かない時、二人はまず何をしますか。',['修理屋を呼ぶ','電源を切って総務部に連絡する','放置する','買い替える'],'電源を切って総務部に連絡する','Mematikan daya dan melapor ke bagian umum.', '男：まず電源を切って、総務部に連絡しましょう。',36],

            // N2 (12)
            ['N2','moji_goi','Kosakata Kerja N2','作業の［ ］を上げるために手順を見直した。',['こうりつ','きょり','けっせき','しっぱい'],'こうりつ','Meningkatkan efisiensi kerja = 作業の効率 (kouritsu) を上げる.',null,37],
            ['N2','moji_goi','Bacaan Kanji N2','「把握」の読み方はどれですか。',['はあく','ぱあく','はあき','ばあく'],'はあく','把握 dibaca はあく (memahami situasi).',null,38],
            ['N2','moji_goi','Bacaan Kanji N2','「迅速」の読み方はどれですか。',['じんそく','しんそく','じんぞく','じそく'],'じんそく','迅速 dibaca じんそく (cepat dan tanggap).',null,39],
            ['N2','moji_goi','Kosakata Bisnis N2','お忙しいところ［ ］ですが、ご確認をお願いいたします。',['きょうしゅく','しょうち','はいけん','ていあん'],'きょうしゅく','Ungkapan sopan bisnis: お忙しいところ恐縮ですが.',null,40],
            ['N2','bunpou','Kontras Formal','台風［ ］、飛行機は予定通り出発した。',['にもかかわらず','に違いない','をもとに','せざるを得ない'],'にもかかわらず','Meskipun ada topan, pesawat tetap berangkat.',null,41],
            ['N2','bunpou','Keterpaksaan','予算が足りないので、計画を変更［ ］。',['せざるを得ない','ばかりでなく','に違いない','おかげだ'],'せざるを得ない','Mau tidak mau harus mengubah rencana = 変更せざるを得ない.',null,42],
            ['N2','bunpou','Tanpa Memandang','経験の有無［ ］、やる気のある人を募集しています。',['を問わず','に際して','どころか','をもとに'],'を問わず','Tanpa memandang ada tidaknya pengalaman = を問わず.',null,43],
            ['N2','bunpou','Kontras Ekstrem','漢字が書ける［ ］、読むことさえできない。',['どころか','ばかりか','わりに','にあたって'],'どころか','Jangankan menulis, membaca pun tidak bisa = どころか.',null,44],
            ['N2','bunpou','Berdasarkan Data','顧客のアンケート［ ］、新しいサービスを開発した。',['をもとに','をめぐって','にかかわらず','かねて'],'をもとに','Berdasarkan hasil survei pelanggan = をもとに.',null,45],
            ['N2','choukai','Menyimak Pengumuman','（音声を聞いて答えてください）この急行電車について正しいのはどれですか。',['横浜に止まる','横浜に止まらない','一番線に来る','大阪行きだ'],'横浜に止まらない','Pengumuman jelas menyebut 「横浜には止まりません」.', 'アナウンス：まもなく二番線に東京行きの急行がまいります。途中の横浜には止まりませんのでご注意ください。',46],
            ['N2','choukai','Menyimak Proyek IT','（音声を聞いて答えてください）新機能で改善が必要な点は何ですか。',['デザイン','アクセス集中時の処理速度','文字の大きさ','サーバーの値段'],'アクセス集中時の処理速度','Kecepatan saat akses tinggi perlu diperbaiki.', '女：アクセスが集中した時の処理速度をもう少し改善する必要があります。',47],
            ['N2','choukai','Menyimak Pengiriman','（音声を聞いて答えてください）足りない部品はどう対応されますか。',['来週送る','本日中に追加発送する','返金する','キャンセルする'],'本日中に追加発送する','Akan dikirim tambahannya hari ini juga.', '女：すぐに在庫を確認し、本日中に追加発送いたします。',48],

            // N1 (12)
            ['N1','moji_goi','Kosakata N1','今回の発見は医学界において［ ］な成果だ。',['かっきてき','あいまい','ぶじ','きゅうくつ'],'かっきてき','Terobosan revolusioner = 画期的な成果.',null,49],
            ['N1','moji_goi','Bacaan Kanji N1','「懸念」の読み方はどれですか。',['けねん','けんねん','がねん','けいねん'],'けねん','懸念 dibaca けねん (kekhawatiran).',null,50],
            ['N1','moji_goi','Bacaan Kanji N1','「遵守」の読み方はどれですか。',['じゅんしゅ','そんしゅ','じゅんしゅう','じゅうしゅ'],'じゅんしゅ','遵守 dibaca じゅんしゅ (kepatuhan hukum/aturan).',null,51],
            ['N1','moji_goi','Kosakata N1','前職で［ ］分析力を御社で活かしたい。',['つちかった','ほどこした','まぬがれた','あざむいた'],'つちかった','Memupuk kemampuan/pengalaman = 培う (つちかう).',null,52],
            ['N1','bunpou','Ungkapan Formal N1','不況により、多くの企業が事業縮小［ ］。',['を余儀なくされた','ならではだ','といえども','に即した'],'を余儀なくされた','Terpaksa melakukan penyusutan bisnis akibat resesi.',null,53],
            ['N1','bunpou','Keunikan Khas','職人技［ ］繊細な仕上がりだ。',['ならではの','といえども','に至っては','を余儀なくされた'],'ならではの','Hasil halus khas keahlian pengrajin = ならではの.',null,54],
            ['N1','bunpou','Mutlak Berlaku','理由の［ ］、無断欠勤は認められない。',['いかんにかかわらず','ごとき','だに','ともなると'],'いかんにかかわらず','Apa pun alasannya = 理由のいかんにかかわらず.',null,55],
            ['N1','bunpou','Tak Terbayangkan','自分が日本で働くとは、当時は想像［ ］しなかった。',['だに','ごとく','ならでは','をもって'],'だに','Tidak pernah terbayangkan sedikit pun = 想像だにしなかった.',null,56],
            ['N1','bunpou','Penegasan Esensi','この成功はチーム全員の努力［ ］。',['にほかならない','極まりない','を禁じ得ない','てやまない'],'にほかならない','Tidak lain adalah usaha seluruh tim = にほかならない.',null,57],
            ['N1','choukai','Menyimak Diskusi','（音声を聞いて答えてください）女の人は新システムの導入についてどう考えていますか。',['反対している','負担軽減のため賛成している','興味がない','延期すべきだと思っている'],'負担軽減のため賛成している','Sepakat memprioritaskan pengurangan beban kerja lapangan.', '男：コストは増えますが、長期的には残業削減につながります。女：初期投資は必要ですが、現場の負担軽減を優先すべきですね。',58],
            ['N1','choukai','Menyimak Evaluasi Pasar','（音声を聞いて答えてください）今後の戦略として何が選ばれましたか。',['値下げ','購入後のサポート体制のアピール','店舗の削減','広告停止'],'購入後のサポート体制のアピール','Menonjolkan dukungan purnajual kepada konsumen.', '男：購入後のサポート体制を前面に打ち出す戦略に切り替えましょう。',59],
            ['N1','choukai','Menyimak Krisis Sistem','（音声を聞いて答えてください）メンテナンスについて二人はどう決めましたか。',['来月に延期する','不便が生じても即座に実施する','中止する','秘密にする'],'不便が生じても即座に実施する','Tetap dilaksanakan segera demi keamanan.', '男：一時的な不便を強いることになっても、メンテナンスを即座に実施せざるを得ません。女：異論はありません。',60],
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
