<?php

namespace App\Controllers;

use Config\Database;

class ReadingSpeakingController extends BaseController
{
    public function index(): string
    {
        $tab = $this->request->getGet('tab') === 'berbicara' ? 'berbicara' : 'membaca';
        return $this->renderPage($tab, 'latihan-membaca-berbicara');
    }

    public function membaca(): string
    {
        return $this->renderPage('membaca', 'latihan-membaca');
    }

    public function berbicara(): string
    {
        return $this->renderPage('berbicara', 'latihan-berbicara');
    }

    private function renderPage(string $activeTab, string $activeNav): string
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $deck = $this->buildPracticeDeck();

        return view('reading_speaking/index', [
            'userId'    => $userId,
            'activeTab' => $activeTab,
            'activeNav' => $activeNav,
            'deckItems' => $deck,
        ]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function buildPracticeDeck(): array
    {
        $items = [];
        $seen = [];

        $addItem = static function (array $row) use (&$items, &$seen): void {
            $target = trim((string) ($row['target'] ?? ''));
            if ($target === '' || isset($seen[$target])) {
                return;
            }
            $seen[$target] = true;
            $items[] = [
                'id'       => count($items) + 1,
                'target'   => $target,
                'reading'  => trim((string) ($row['reading'] ?? $target)),
                'romaji'   => trim((string) ($row['romaji'] ?? '')),
                'arti'     => trim((string) ($row['arti'] ?? '')),
                'level'    => strtoupper(trim((string) ($row['level'] ?? 'N5'))),
                'category' => trim((string) ($row['category'] ?? 'Kosakata')),
                'is_ssw'   => !empty($row['is_ssw']),
            ];
        };

        // 1. Percakapan Kerja / SSW (prioritas untuk shadowing & baca cepat kerja)
        $sswItems = [
            ['target' => 'おはようございます。今日もよろしくお願いします。', 'reading' => 'おはようございます。きょうもよろしくおねがいします。', 'romaji' => 'ohayou gozaimasu. kyou mo yoroshiku onegaishimasu.', 'arti' => 'Selamat pagi. Mohon kerja samanya hari ini juga.', 'level' => 'N5', 'category' => 'Percakapan Kerja / SSW', 'is_ssw' => true],
            ['target' => 'お疲れ様です。先に失礼します。', 'reading' => 'おつかれさまです。さきにしつれいします。', 'romaji' => 'otsukaresama desu. saki ni shitsurei shimasu.', 'arti' => 'Terima kasih atas kerja kerasnya. Saya permisi pulang duluan.', 'level' => 'N4', 'category' => 'Percakapan Kerja / SSW', 'is_ssw' => true],
            ['target' => 'すみません、もう一度ゆっくり言ってください。', 'reading' => 'すみません、もういちどゆっくりいってください。', 'romaji' => 'sumimasen, mou ichido yukkuri itte kudasai.', 'arti' => 'Maaf, tolong ucapkan sekali lagi dengan pelan.', 'level' => 'N5', 'category' => 'Percakapan Kerja / SSW', 'is_ssw' => true],
            ['target' => '安全確認をお願いします。', 'reading' => 'あんぜんかくにんをおねがいします。', 'romaji' => 'anzen kakunin o onegaishimasu.', 'arti' => 'Mohon lakukan pemeriksaan keselamatan.', 'level' => 'N4', 'category' => 'Percakapan Kerja / SSW', 'is_ssw' => true],
            ['target' => '作業の準備ができました。', 'reading' => 'さぎょうのじゅんびができました。', 'romaji' => 'sagyou no junbi ga dekimashita.', 'arti' => 'Persiapan pekerjaan sudah selesai.', 'level' => 'N4', 'category' => 'Percakapan Kerja / SSW', 'is_ssw' => true],
            ['target' => '報告書を提出しました。ご確認ください。', 'reading' => 'ほうこくしょをていしゅつしました。ごかくにんください。', 'romaji' => 'houkokusho o teishutsu shimashita. gokakunin kudasai.', 'arti' => 'Saya sudah menyerahkan laporan. Mohon diperiksa.', 'level' => 'N3', 'category' => 'Percakapan Kerja / SSW', 'is_ssw' => true],
            ['target' => '体調が悪いので、少し休んでもいいですか。', 'reading' => 'たいちょうがわるいので、すこしやすんでもいいですか。', 'romaji' => 'taichou ga warui no de, sukoshi yasunde mo ii desu ka.', 'arti' => 'Karena kondisi badan kurang baik, bolehkah saya beristirahat sebentar?', 'level' => 'N4', 'category' => 'Percakapan Kerja / SSW', 'is_ssw' => true],
            ['target' => '機械の調子がおかしいと思います。', 'reading' => 'きかいのちょうしがおかしいとおもいます。', 'romaji' => 'kikai no choushi ga okashii to omoimasu.', 'arti' => 'Saya rasa kondisi mesinnya agak aneh / bermasalah.', 'level' => 'N3', 'category' => 'Percakapan Kerja / SSW', 'is_ssw' => true],
            ['target' => '手袋とヘルメットを必ず着用してください。', 'reading' => 'てぶくろとへるめっとをかならずちゃくようしてください。', 'romaji' => 'tebukuro to herumetto o kanarazu chakuyou shite kudasai.', 'arti' => 'Harap selalu kenakan sarung tangan dan helm.', 'level' => 'N3', 'category' => 'Percakapan Kerja / SSW', 'is_ssw' => true],
            ['target' => 'かしこまりました。すぐに対応します。', 'reading' => 'かしこまりました。すぐたいおうします。', 'romaji' => 'kashikomarimashita. sugu ni taiou shimasu.', 'arti' => 'Baik, saya mengerti. Akan segera saya tangani.', 'level' => 'N3', 'category' => 'Percakapan Kerja / SSW', 'is_ssw' => true],
        ];
        foreach ($sswItems as $row) {
            $addItem($row);
        }

        // 2. Kalimat & Frasa N5-N1
        $sentenceItems = [
            ['target' => '毎日六時に起きます。', 'reading' => 'まいにちろくじにおきます。', 'romaji' => 'mainichi rokuji ni okimasu.', 'arti' => 'Setiap hari saya bangun pukul enam.', 'level' => 'N5', 'category' => 'Kalimat'],
            ['target' => '駅まで歩いて十分かかります。', 'reading' => 'えきまであるいてじゅっぷんかかります。', 'romaji' => 'eki made aruite juppun kakarimasu.', 'arti' => 'Jalan kaki ke stasiun memakan waktu sepuluh menit.', 'level' => 'N5', 'category' => 'Kalimat'],
            ['target' => '休みの日に友達と映画を見ました。', 'reading' => 'やすみのひにともだちとえいがをみました。', 'romaji' => 'yasumi no hi ni tomodachi to eiga o mimashita.', 'arti' => 'Di hari libur saya menonton film bersama teman.', 'level' => 'N5', 'category' => 'Kalimat'],
            ['target' => '日本語の新聞が読めるようになりたいです。', 'reading' => 'にほんごのしんぶんがよめるようになりたいです。', 'romaji' => 'nihongo no shinbun ga yomeru you ni naritai desu.', 'arti' => 'Saya ingin bisa membaca koran bahasa Jepang.', 'level' => 'N4', 'category' => 'Kalimat'],
            ['target' => '明日は雨が降るかもしれません。', 'reading' => 'あしたはあめがふるかもしれません。', 'romaji' => 'ashita wa ame ga furu kamo shiremasen.', 'arti' => 'Besok mungkin akan turun hujan.', 'level' => 'N4', 'category' => 'Kalimat'],
            ['target' => '約束の時間に遅れないように気をつけます。', 'reading' => 'やくそくのじかんにおくれないようにきをつけます。', 'romaji' => 'yakusoku no jikan ni okurenai you ni ki o tsukemasu.', 'arti' => 'Saya akan berhati-hati agar tidak terlambat dari waktu janji.', 'level' => 'N4', 'category' => 'Kalimat'],
            ['target' => '日本の生活にも少しずつ慣れてきました。', 'reading' => 'にほんのせいかつにもすこしずつなれてきました。', 'romaji' => 'nihon no seikatsu ni mo sukoshizutsu narete kimashita.', 'arti' => 'Saya mulai terbiasa sedikit demi sedikit dengan kehidupan di Jepang.', 'level' => 'N3', 'category' => 'Kalimat'],
            ['target' => '新しい環境で経験を積みたいと思っています。', 'reading' => 'あたらしいかんきょうでけいけんをつみたいとおもっています。', 'romaji' => 'atarashii kankyou de keiken o tsumitai to omotte imasu.', 'arti' => 'Saya berencana ingin menimba pengalaman di lingkungan baru.', 'level' => 'N3', 'category' => 'Kalimat'],
            ['target' => '健康のために毎日運動するようにしています。', 'reading' => 'けんこうのためにまいにちうんどうするようにしています。', 'romaji' => 'kenkou no tame ni mainichi undou suru you ni shite imasu.', 'arti' => 'Demi kesehatan, saya berusaha berolahraga setiap hari.', 'level' => 'N3', 'category' => 'Kalimat'],
            ['target' => '会議の資料を事前に確認しておいてください。', 'reading' => 'かいぎのしりょうをじぜんにかくにんしておいてください。', 'romaji' => 'kaigi no shiryou o jizen ni kakunin shite oite kudasai.', 'arti' => 'Tolong periksa materi rapat terlebih dahulu sebelumnya.', 'level' => 'N2', 'category' => 'Kalimat'],
            ['target' => '努力を重ねた結果、目標を達成することができた。', 'reading' => 'どりょくをかさねたけっか、もくひょうをたっせいすることができた。', 'romaji' => 'doryoku o kasaneta kekka, mokuhyou o tassei suru koto ga dekita.', 'arti' => 'Hasil dari terus berusaha, saya berhasil mencapai target.', 'level' => 'N2', 'category' => 'Kalimat'],
            ['target' => 'ご多忙のところ恐れ入りますが、ご検討のほどよろしくお願いいたします。', 'reading' => 'ごたぼうのところおそれいりますが、ごけんとうのほどよろしくおねがいいたします。', 'romaji' => 'gotabou no tokoro osoreirimasu ga, gokentou no hodo yoroshiku onegai itashimasu.', 'arti' => 'Mohon maaf di tengah kesibukan Anda, mohon pertimbangannya.', 'level' => 'N2', 'category' => 'Keigo / Bisnis'],
            ['target' => '少子高齢化に伴い、介護現場の人材不足が深刻化している。', 'reading' => 'しょうしこうれいかにともない、かいごげんばのじんざいぶそくがしんこくかしている。', 'romaji' => 'shoushi koureika ni tomonai, kaigo genba no jinzaibusoku ga shinkokuka shite iru.', 'arti' => 'Seiring penuaan populasi, kekurangan tenaga kerja di bidang perawatan lansia semakin serius.', 'level' => 'N1', 'category' => 'Artikel / Opini'],
            ['target' => '多様な価値観を尊重しつつ、建設的な議論を進めるべきだ。', 'reading' => 'たようなかちかんをそんちょうしつつ、けんせつてきなぎろんをすすめるべきだ。', 'romaji' => 'tayou na kachikan o sonchou shitsutsu, kensetsuteki na giron o susumeru beki da.', 'arti' => 'Sambil menghormati beragam nilai, kita sebaiknya memajukan diskusi yang konstruktif.', 'level' => 'N1', 'category' => 'Artikel / Opini'],
            ['target' => '何卒ご理解とご協力を賜りますようお願い申し上げます。', 'reading' => 'なにとぞごりかいとごきょうりょくをたまわりますようおねがいもうしあげます。', 'romaji' => 'nanitozo gorikai to gokyouryoku o tamawarimasu you onegai moushiagemasu.', 'arti' => 'Kami mohon pengertian dan kerja sama Anda dengan sebesar-besarnya.', 'level' => 'N1', 'category' => 'Keigo / Bisnis'],
            ['target' => '安全第一を心がけ、毎日確認を徹底しています。', 'reading' => 'あんぜんだいいちをこころがけ、まいにちかくにんをてっていしています。', 'romaji' => 'anzen daiichi o kokorogake, mainichi kakunin o tettei shite imasu.', 'arti' => 'Saya selalu mengutamakan keselamatan dan menerapkan pemeriksaan setiap hari.', 'level' => 'N3', 'category' => 'Percakapan Kerja / SSW', 'is_ssw' => true],
            ['target' => 'チームワークを大切にして、お互いに助け合います。', 'reading' => 'ちーむわーくをたいせつにして、おたがいにたすけあいます。', 'romaji' => 'chiimuwaaku o taisetsu ni shite, otagai ni tasukeaimasu.', 'arti' => 'Saya menghargai kerja sama tim dan saling membantu satu sama lain.', 'level' => 'N4', 'category' => 'Percakapan Kerja / SSW', 'is_ssw' => true],
            ['target' => '報連相を意識し、ミスを防ぐように努めています。', 'reading' => 'ほうれんそうをいしきし、みすをふせぐようにつとめています。', 'romaji' => 'hourensou o ishiki shi, misu o fusegu you ni tsutomete imasu.', 'arti' => 'Saya sadar akan Hourensou dan berusaha mencegah kesalahan.', 'level' => 'N3', 'category' => 'Percakapan Kerja / SSW', 'is_ssw' => true],
        ];
        foreach ($sentenceItems as $row) {
            $addItem($row);
        }

        // 3. Kosakata N5-N1 dari DB (jika tersedia)
        try {
            $db = Database::connect();
            if ($db->tableExists('kosakata')) {
                $dbRows = $db->table('kosakata')
                    ->select('kanji, hiragana, romaji, arti, jlpt_level, jenis_kata')
                    ->whereIn('jlpt_level', ['N5', 'N4', 'N3', 'N2', 'N1'])
                    ->orderBy('FIELD(jlpt_level, "N5", "N4", "N3", "N2", "N1")', '', false)
                    ->orderBy('id', 'ASC')
                    ->limit(110)
                    ->get()
                    ->getResultArray();

                foreach ($dbRows as $r) {
                    $kanji = trim((string) ($r['kanji'] ?? ''));
                    $kana = trim((string) ($r['hiragana'] ?? ''));
                    $target = $kanji !== '' ? $kanji : $kana;
                    $reading = $kana !== '' ? $kana : $target;
                    if ($target === '') {
                        continue;
                    }
                    $addItem([
                        'target'   => $target,
                        'reading'  => $reading,
                        'romaji'   => (string) ($r['romaji'] ?? ''),
                        'arti'     => (string) ($r['arti'] ?? ''),
                        'level'    => (string) ($r['jlpt_level'] ?? 'N5'),
                        'category' => trim((string) ($r['jenis_kata'] ?? 'Kosakata')) ?: 'Kosakata',
                        'is_ssw'   => false,
                    ]);
                }
            }
        } catch (\Throwable $e) {
            log_message('warning', 'ReadingSpeakingController DB fallback: {msg}', ['msg' => $e->getMessage()]);
        }

        // 4. Fallback kosakata N5-N3 jika DB kosong/offline
        $fallbackVocab = [
            ['target' => '電車', 'reading' => 'でんしゃ', 'romaji' => 'densha', 'arti' => 'kereta listrik', 'level' => 'N5', 'category' => 'Kosakata'],
            ['target' => '図書館', 'reading' => 'としょかん', 'romaji' => 'toshokan', 'arti' => 'perpustakaan', 'level' => 'N5', 'category' => 'Kosakata'],
            ['target' => '病院', 'reading' => 'びょういん', 'romaji' => 'byouin', 'arti' => 'rumah sakit', 'level' => 'N5', 'category' => 'Kosakata'],
            ['target' => '仕事', 'reading' => 'しごと', 'romaji' => 'shigoto', 'arti' => 'pekerjaan', 'level' => 'N5', 'category' => 'Kosakata'],
            ['target' => '電話番号', 'reading' => 'でんわばんごう', 'romaji' => 'denwa bangou', 'arti' => 'nomor telepon', 'level' => 'N5', 'category' => 'Kosakata'],
            ['target' => '約束', 'reading' => 'やくそく', 'romaji' => 'yakusoku', 'arti' => 'janji', 'level' => 'N4', 'category' => 'Kosakata'],
            ['target' => '説明', 'reading' => 'せつめい', 'romaji' => 'setsumei', 'arti' => 'penjelasan', 'level' => 'N4', 'category' => 'Kosakata'],
            ['target' => '経験', 'reading' => 'けいけん', 'romaji' => 'keiken', 'arti' => 'pengalaman', 'level' => 'N4', 'category' => 'Kosakata'],
            ['target' => '丁寧', 'reading' => 'ていねい', 'romaji' => 'teinei', 'arti' => 'sopan / teliti', 'level' => 'N4', 'category' => 'Kosakata'],
            ['target' => '責任', 'reading' => 'せきにん', 'romaji' => 'sekinin', 'arti' => 'tanggung jawab', 'level' => 'N3', 'category' => 'Kosakata'],
            ['target' => '改善', 'reading' => 'かいぜん', 'romaji' => 'kaizen', 'arti' => 'perbaikan berkelanjutan', 'level' => 'N3', 'category' => 'Kosakata'],
            ['target' => '協力', 'reading' => 'きょうりょく', 'romaji' => 'kyouryoku', 'arti' => 'kerja sama', 'level' => 'N3', 'category' => 'Kosakata'],
        ];
        foreach ($fallbackVocab as $row) {
            $addItem($row);
        }

        return $items;
    }
}
