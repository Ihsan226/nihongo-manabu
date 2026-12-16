<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ComprehensiveKaiwaSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->query('SET NAMES utf8mb4');
        $this->db->table('kaiwa_scenarios')->truncate();

        $turn = static function (string $npc, string $jp, string $romaji, string $arti, array $keigo, array $teineigo, array $kasual): array {
            return [
                'npc_name'   => $npc,
                'npc_jp'     => $jp,
                'npc_romaji' => $romaji,
                'npc_arti'   => $arti,
                'options'    => [
                    ['tone' => $keigo[0],    'score' => 10, 'jp' => $keigo[1],    'romaji' => $keigo[2],    'arti' => $keigo[3],    'feedback' => $keigo[4]],
                    ['tone' => $teineigo[0], 'score' => 7,  'jp' => $teineigo[1], 'romaji' => $teineigo[2], 'arti' => $teineigo[3], 'feedback' => $teineigo[4]],
                    ['tone' => $kasual[0],   'score' => 2,  'jp' => $kasual[1],   'romaji' => $kasual[2],   'arti' => $kasual[3],   'feedback' => $kasual[4]],
                ],
            ];
        };

        $scenarios = [
            // ======================== MENSETSU SPESIFIK (10 Skenario, 4-5 turns) ========================
            [
                'slug' => 'mensetsu-etika-masuk-keluar',
                'kategori' => 'mensetsu',
                'judul' => 'Mensetsu: Etika Masuk & Keluar Ruang (Nyuu-Taishitsu)',
                'deskripsi' => 'Simulasi etika ketuk pintu, salam pembuka, duduk, hingga keluar ruangan wawancara standar perusahaan Jepang.',
                'level' => 'N4',
                'dialog_tree' => [
                    $turn('Pewawancara (人事部)', 'どうぞ、お入りください。', 'Douzo, ohairi kudasai.', 'Silakan masuk.',
                        ['Keigo (Tepat)', '失礼いたします。', 'Shitsurei itashimasu.', 'Permisi (masuk).', 'Sempurna! Mengucapkan "Shitsurei itashimasu" setelah mengetuk 3x adalah standar wajib nyuu-shitsu di Jepang.'],
                        ['Teineigo (Standar)', '失礼します。入ります。', 'Shitsurei shimasu. Hairimasu.', 'Permisi. Saya masuk.', 'Cukup sopan, namun "Shitsurei itashimasu" (Kenjougo) lebih berkelas saat wawancara.'],
                        ['Kasual (Kurang Tepat)', 'こんにちは！お邪魔します。', 'Konnichiwa! Ojama shimasu.', 'Halo! Permisi bertamu.', '"Ojama shimasu" hanya dipakai saat berkunjung ke rumah orang, bukan wawancara kerja.']
                    ),
                    $turn('Pewawancara (人事部)', 'お名前を教えていただけますか。お荷物はそちらに置いて、どうぞお座りください。', 'Onamae o oshiete itadakemasu ka. Onimotsu wa sochira ni oite, douzo osuwari kudasai.', 'Boleh beri tahu nama Anda? Taruh tas di sebelah sana dan silakan duduk.',
                        ['Keigo (Tepat)', 'イフサンと申します。本日はお時間をいただき、誠にありがとうございます。失礼いたします。', 'Ifusan to moushimasu. Honjitsu wa ojikan o itadaki, makoto ni arigatou gozaimasu. Shitsurei itashimasu.', 'Nama saya Ihsan. Terima kasih banyak atas waktu Anda hari ini. Permisi (duduk).', 'Luar biasa! Menyebutkan nama + ucapan terima kasih + "Shitsurei itashimasu" sebelum duduk menunjukkan penguasaan etika bisnis Jepang.'],
                        ['Teineigo (Standar)', 'イフサンです。ありがとうございます。座ります。', 'Ifusan desu. Arigatou gozaimasu. Suwarimasu.', 'Saya Ihsan. Terima kasih. Saya duduk.', 'Sudah sopan, tetapi jangan berkata "suwarimasu"; ucapkan "shitsurei shimasu/itashimasu" sambil membungkuk sebelum duduk.'],
                        ['Kasual (Kurang Tepat)', 'イフサンだよ。ありがとう、座るね。', 'Ifusan da yo. Arigatou, suwaru ne.', 'Aku Ihsan. Makasih, aku duduk ya.', 'Hindari bentuk kasual dan duduk tanpa izin sopan dalam budaya kerja Jepang.']
                    ),
                    $turn('Pewawancara (人事部)', '緊張していますか。リラックスして話してくださいね。', 'Kinchou shite imasu ka. Rirakkusu shite hanashite kudasai ne.', 'Apakah Anda gugup? Silakan bicara dengan santai saja ya.',
                        ['Keigo (Tepat)', 'ありがとうございます。少し緊張しておりますが、精一杯お答えいたします。', 'Arigatou gozaimasu. Sukoshi kinchou shite orimasu ga, seiippai okotae itashimasu.', 'Terima kasih. Saya sedikit gugup, namun akan menjawab semaksimal mungkin.', 'Bagus sekali! Menggunakan "shite orimasu" dan "okotae itashimasu" menjaga kesopanan meski pewawancara bersikap ramah.'],
                        ['Teineigo (Standar)', 'はい、少し緊張していますが、頑張ります。', 'Hai, sukoshi kinchou shite imasu ga, ganbarimasu.', 'Ya, saya sedikit gugup, tapi akan berusaha.', 'Baik dan natural, sudah cukup aman untuk wawancara N4.'],
                        ['Kasual (Kurang Tepat)', 'うん、めっちゃ緊張してる！', 'Un, meccha kinchou shiteru!', 'Iya, gugup banget!', 'Kata "un" dan "meccha" adalah bahasa gaul yang tidak pantas di ruang wawancara.']
                    ),
                    $turn('Pewawancara (人事部)', '本日の面接は以上です。お疲れ様でした。', 'Honjitsu no mensetsu wa ijou desu. Otsukaresama deshita.', 'Wawancara hari ini sekian. Terima kasih atas waktunya.',
                        ['Keigo (Tepat)', '本日は貴重なお時間をいただき、誠にありがとうございました。失礼いたします。', 'Honjitsu wa kichou na ojikan o itadaki, makoto ni arigatou gozaimasu. Shitsurei itashimasu.', 'Terima kasih banyak atas waktu berharga Anda hari ini. Permisi.', 'Tepat! Berdiri di samping kursi, membungkuk (Ojigi 45 derajat), lalu ucapkan "Shitsurei itashimasu" sebelum keluar pintu.'],
                        ['Teineigo (Standar)', 'ありがとうございました。失礼します。', 'Arigatou gozaimasu. Shitsurei shimasu.', 'Terima kasih. Permisi.', 'Cukup sopan, namun bentuk "-itashimasu" lebih disarankan saat menutup wawancara.'],
                        ['Kasual (Kurang Tepat)', 'じゃあ、また連絡してね。バイバイ。', 'Jaa, mata renraku shite ne. Baibai.', 'Oke, nanti hubungi ya. Dadah.', 'Sangat tidak profesional dan melanggar etika kerja Jepang.']
                    ),
                ],
            ],
            [
                'slug' => 'mensetsu-it-software-engineer',
                'kategori' => 'mensetsu',
                'judul' => 'Mensetsu IT: Pengalaman Proyek & Tech Stack',
                'deskripsi' => 'Wawancara khusus posisi Software Engineer / IT di perusahaan Jepang membahas pengalaman coding, tim, dan pemecahan bug.',
                'level' => 'N3',
                'dialog_tree' => [
                    $turn('Tech Lead (開発部長)', 'これまでの開発経験と、得意なプログラミング言語を教えてください。', 'Kore made no kaihatsu keiken to, tokui na puroguramingu gengo o oshiete kudasai.', 'Ceritakan pengalaman pengembangan Anda sejauh ini dan bahasa pemrograman yang dikuasai.',
                        ['Keigo (Tepat)', 'これまで3年間、PHPとJavaScriptを用いたWebシステム開発に携わってまいりました。特にバックエンドの設計が得意でございます。', 'Kore made sannenkan, PHP to JavaScript o mochiita Web shisutemu kaihatsu ni tazusawatte mairimashita. Toku ni bakkuendo no sekkei ga tokui de gozaimasu.', 'Selama 3 tahun terakhir saya terlibat dalam pengembangan sistem web menggunakan PHP dan JavaScript. Khususnya saya mahir di desain backend.', 'Sempurna! Kosakata "tazusawatte mairimashita" (terlibat) dan "sekkei" sangat tepat untuk wawancara IT tingkat N3–N2.'],
                        ['Teineigo (Standar)', '3年間、PHPとJavaScriptでWeb開発をしました。バックエンドが得意です。', 'Sannenkan, PHP to JavaScript de Web kaihatsu o shimashita. Bakkuendo ga tokui desu.', 'Selama 3 tahun saya membuat web dengan PHP dan JS. Saya mahir di backend.', 'Jelas dan mudah dipahami, cukup baik untuk wawancara teknis.'],
                        ['Kasual (Kurang Tepat)', 'PHPとかJSなら何でも作れるよ。', 'PHP toka JS nara nandemo tsukureru yo.', 'Kalau PHP atau JS sih apa aja bisa kubuat.', 'Terlalu sombong dan tidak sopan dalam budaya kerja Jepang yang menghargai kerendahan hati.']
                    ),
                    $turn('Tech Lead (開発部長)', '開発中に大きなバグやトラブルが起きた時、どのように対応しますか。', 'Kaihatsuchuu ni ookina bagu ya toraburu ga okita toki, dono you ni taiou shimasu ka.', 'Saat terjadi bug besar atau masalah saat pengembangan, bagaimana Anda menanganinya?',
                        ['Keigo (Tepat)', 'まず原因を特定して影響範囲を調査し、速やかにリーダーへ報告・相談いたします。再発防止のテストも徹底しております。', 'Mazu gen\'in o tokutei shite eikyou han\'i o chousa shi, sumiyaka ni riidaa e houkoku・soudan itashimasu. Saihatsu boushi no tesuto mo tettei shite orimasu.', 'Pertama saya identifikasi penyebab dan dampaknya, lalu segera melapor dan berkonsultasi ke pemimpin tim. Saya juga memastikan tes pencegahan berulang.', 'Sangat baik! Budaya Hou-Ren-Sou (lapor-komunikasi-konsultasi) sangat dicari oleh manajer IT Jepang.'],
                        ['Teineigo (Standar)', 'ログを確認して原因を探し、自分で直してから報告します。', 'Rogu o kakunin shite gen\'in o sagashi, jibun de naoshite kara houkoku shimasu.', 'Saya cek log untuk mencari penyebab, perbaiki sendiri, baru melapor.', 'Waspada: jika bug besar, di Jepang lebih baik segera melapor kondisi awal dulu sebelum terlalu lama memperbaiki sendiri.'],
                        ['Kasual (Kurang Tepat)', 'とりあえず再起動して様子を見るかな。', 'Toriaezu saikidou shite yousu o miru kana.', 'Paling restart dulu dan lihat situasinya.', 'Menunjukkan kurangnya pendekatan sistematis dan tanggung jawab teknis.']
                    ),
                    $turn('Tech Lead (開発部長)', '日本の開発現場ではドキュメント作成も多いですが、大丈夫ですか。', 'Nihon no kaihatsu genba dewa dokyumento sakusei mo ooi desu ga, daijoubu desu ka.', 'Di tim pengembangan Jepang banyak pembuatan dokumen spesifikasi, apakah Anda tidak keberatan?',
                        ['Keigo (Tepat)', 'はい、問題ございません。前職でも仕様書やテスト仕様書の作成を担当しておりましたので、丁寧に対応いたします。', 'Hai, mondai gozaimasen. Zenshoku demo shiyousho ya tesuto shiyousho no sakusei o tantou shite orimashita node, teinei ni taiou itashimasu.', 'Ya, tidak ada masalah. Di tempat kerja sebelumnya saya juga menangani pembuatan dokumen spesifikasi dan tes, jadi akan saya kerjakan dengan teliti.', 'Hebat! Menyebutkan "shiyousho" (dokumen spesifikasi) dan "teinei ni" sangat meyakinkan pewawancara.'],
                        ['Teineigo (Standar)', 'はい、大丈夫です。日本語で書くのも勉強しながら頑張ります。', 'Hai, daijoubu desu. Nihongo de kaku no mo benkyou shinagara ganbarimasu.', 'Ya, tidak masalah. Menulis dalam bahasa Jepang juga akan saya usahakan sambil belajar.', 'Jujur dan positif, cukup baik.'],
                        ['Kasual (Kurang Tepat)', '正直ドキュメントは面倒くさいけど、まあやるよ。', 'Shoujiki dokyumento wa mendoukusai kedo, maa yaru yo.', 'Jujur dokumen itu merepotkan sih, tapi ya dikerjain deh.', 'Mengeluh saat wawancara langsung membuat nilai turun drastis.']
                    ),
                    $turn('Tech Lead (開発部長)', '入社後、どのようなエンジニアを目指したいですか。', 'Nyuusha go, dono you na enjinia o mezashitai desu ka.', 'Setelah bergabung, insinyur seperti apa yang ingin Anda capai?',
                        ['Keigo (Tepat)', '技術力だけでなく、チームの架け橋となって品質向上に貢献できるエンジニアを目指して精進いたします。', 'Gijutsuryoku dake de naku, chiimu no kakehashi to natte hinshitsu koujou ni kouken dekiru enjinia o mezashite shoujin itashimasu.', 'Tidak hanya kemampuan teknis, saya bertekad menjadi insinyur yang menjembatani tim dan berkontribusi meningkatkan kualitas.', 'Jawaban berkelas tinggi! Menggabungkan kemampuan teknis, kerja tim, dan kualitas sangat disukai perusahaan Jepang.'],
                        ['Teineigo (Standar)', 'もっと日本語と新しい技術を学んで、役に立つエンジニアになりたいです。', 'Motto Nihongo to atarashii gijutsu o manande, yaku ni tatsu enjinia ni naritai desu.', 'Saya ingin belajar lebih banyak bahasa Jepang dan teknologi baru agar menjadi insinyur yang bermanfaat.', 'Positif dan tulus, cukup baik.'],
                        ['Kasual (Kurang Tepat)', '高い給料がもらえるエンジニアになりたいです。', 'Takai kyuuryou ga moraeru enjinia ni naritai desu.', 'Saya ingin menjadi insinyur yang digaji tinggi.', 'Terlalu berfokus pada uang tanpa menjelaskan kontribusi ke perusahaan.']
                    ),
                ],
            ],
            [
                'slug' => 'mensetsu-tokutei-ginou-manufaktur',
                'kategori' => 'mensetsu',
                'judul' => 'Mensetsu Tokutei Ginou: Manufaktur & Pabrik',
                'deskripsi' => 'Simulasi wawancara visa Tokutei Ginou bidang manufaktur/pabrik: keselamatan kerja (K3), shift, dan ketelitian.',
                'level' => 'N4',
                'dialog_tree' => [
                    $turn('Kepala Pabrik (工場長)', '日本の工場では安全ルールがとても厳しいですが、守れますか。', 'Nihon no koujou dewa anzen ruuru ga totemo kibishii desu ga, mamoremasu ka.', 'Di pabrik Jepang aturan keselamatan sangat ketat, apakah Anda bisa mematuhinya?',
                        ['Keigo (Tepat)', 'はい、必ず守ります。安全第一を心がけ、指差し確認や保護具の着用を徹底いたします。', 'Hai, kanarazu mamorimasu. Anzen daiichi o kokorogake, yubisashi kakunin ya hogogu no chakuyou o tettei itashimasu.', 'Ya, saya pasti mematuhinya. Saya mengutamakan keselamatan dan selalu melakukan pengecekan tunjuk serta memakai APD.', 'Luar biasa! Menyebutkan "Anzen daiichi" dan "yubisashi kakunin" (pengecekan sambil menunjuk) adalah nilai plus besar di pabrik Jepang.'],
                        ['Teineigo (Standar)', 'はい、守れます。ルールをよく聞いて気をつけます。', 'Hai, mamoremasu. Ruuru o yoku kiite ki o tsukemasu.', 'Ya, saya bisa mematuhinya. Saya akan mendengarkan aturan dan berhati-hati.', 'Sudah baik dan jelas untuk level N4.'],
                        ['Kasual (Kurang Tepat)', '大丈夫だと思う。危ないことはしないよ。', 'Daijoubu da to omou. Abunai koto wa shinai yo.', 'Kayaknya aman kok. Aku nggak bakal ngelakuin hal bahaya.', 'Selain tidak sopan, kata "kayaknya" terkesan kurang serius terhadap keselamatan kerja.']
                    ),
                    $turn('Kepala Pabrik (工場長)', '立ち仕事や夜勤（シフト勤務）もありますが、体力に自信はありますか。', 'Tachishigoto ya yakin (shifuto kinmu) mo arimasu ga, tairyoku ni jishin wa arimasu ka.', 'Ada pekerjaan berdiri dan shift malam juga, apakah Anda percaya diri dengan stamina Anda?',
                        ['Keigo (Tepat)', 'はい、自信がございます。毎日運動して体力を維持しており、夜勤の経験もございます。', 'Hai, jishin ga gozaimasu. Mainichi undou shite tairyoku o iji shite ori, yakin no keiken mo gozaimasu.', 'Ya, saya percaya diri. Saya menjaga stamina dengan berolahraga setiap hari dan juga memiliki pengalaman shift malam.', 'Sempurna! Memberikan bukti konkret (olahraga rutin/pengalaman) membuat pewawancara yakin.'],
                        ['Teineigo (Standar)', 'はい、体力には自信があります。大丈夫です。', 'Hai, tairyoku ni wa jishin ga arimasu. Daijoubu desu.', 'Ya, saya percaya diri dengan stamina saya. Tidak masalah.', 'Baik dan meyakinkan.'],
                        ['Kasual (Kurang Tepat)', '夜勤はちょっと眠いかも。でも頑張る。', 'Yakin wa chotto nemui kamo. Demo ganbaru.', 'Shift malam mungkin agak ngantuk sih. Tapi kuusahain.', 'Memberi kesan ragu dan tidak siap bekerja shift.']
                    ),
                    $turn('Kepala Pabrik (工場長)', '作業中に分からないことがあったら、どうしますか。', 'Sagyou chuu ni wakaranai koto ga attara, dou shimasu ka.', 'Kalau ada hal yang tidak Anda pahami saat bekerja, apa yang akan Anda lakukan?',
                        ['Keigo (Tepat)', '自分の判断で進めず、すぐに手を止めて班長や先輩に確認いたします。', 'Jibun no handan de susumezu, sugu ni te o tomete hanchou ya senpai ni kakunin itashimasu.', 'Saya tidak akan melanjutkan menurut perkiraan sendiri, melainkan langsung berhenti dan bertanya ke kepala regu atau senior.', 'Sangat tepat! Di manufaktur Jepang, menebak-nebak sendiri sangat dilarang karena bisa merusak kualitas atau menyebabkan kecelakaan.'],
                        ['Teineigo (Standar)', 'すぐに先輩に聞いて、教えてもらいます。', 'Sugu ni senpai ni kiite, oshiete moraimasu.', 'Saya langsung bertanya kepada senior agar diajari.', 'Bagus, inti sikapnya sudah benar.'],
                        ['Kasual (Kurang Tepat)', 'とりあえず自分でやってみて、ダメなら聞くよ。', 'Toriaezu jibun de yatte mite, dame nara kiku yo.', 'Coba kerjain sendiri dulu, kalau gagal baru tanya.', 'Berbahaya dalam standar pabrik Jepang karena berisiko menghasilkan produk cacat (furyouhin).']
                    ),
                    $turn('Kepala Pabrik (工場長)', '何年くらい日本で働きたいと考えていますか。', 'Nannen kurai Nihon de hatarakitai to kangaete imasu ka.', 'Anda berencana ingin bekerja di Jepang kira-kira berapa tahun?',
                        ['Keigo (Tepat)', 'まずは5年間、御社で技術をしっかり身につけ、長く貢献したいと考えております。', 'Mazu wa gonenkan, onsha de gijutsu o shikkari mi ni tsuke, nagaku kouken shitai to kangaete orimasu.', 'Pertama selama 5 tahun saya ingin menguasai teknik di perusahaan Anda dan berkontribusi dalam jangka panjang.', 'Jawaban ideal untuk perusahaan Jepang yang mencari pekerja berkomitmen jangka panjang.'],
                        ['Teineigo (Standar)', 'できるだけ長く働きたいです。5年くらい頑張りたいです。', 'Dekiru dake nagaku hatarakitai desu. Gonen kurai ganbaritai desu.', 'Saya ingin bekerja selama mungkin. Sekitar 5 tahun ingin berusaha keras.', 'Positif dan jelas.'],
                        ['Kasual (Kurang Tepat)', '1年くらいお金を貯めたら帰るつもり。', 'Ichinen kurai okanetametara kaeru tsumori.', 'Kalau udah nabung sekitar setahun mau pulang.', 'Perusahaan akan enggan merekrut jika berniat berhenti terlalu cepat.']
                    ),
                ],
            ],
            [
                'slug' => 'mensetsu-restoran-perhotelan',
                'kategori' => 'mensetsu',
                'judul' => 'Mensetsu Perhotelan & Restoran (Gaishoku)',
                'deskripsi' => 'Wawancara kerja bidang pelayanan pelanggan (Omotenashi), kebersihan, dan senyuman di restoran/hotel Jepang.',
                'level' => 'N4',
                'dialog_tree' => [
                    $turn('Manajer Toko (店長)', '接客の仕事で一番大切だと思うことは何ですか。', 'Sekkyaku no shigoto de ichiban taisetsu da to omou koto wa nan desu ka.', 'Menurut Anda, apa hal terpenting dalam pekerjaan melayani pelanggan?',
                        ['Keigo (Tepat)', '明るい笑顔と丁寧な言葉遣い、そしてお客様の立場に立った思いやりだと考えております。', 'Akarui egao to teinei na kotobazukai, soshite okyakusama no tachiba ni tatta omoiyari da to kangaete orimasu.', 'Menurut saya adalah senyuman cerah, tutur kata sopan, serta kepedulian dari sudut pandang pelanggan.', 'Sempurna! Menggambarkan semangat "Omotenashi" (pelayanan sepenuh hati) khas Jepang.'],
                        ['Teineigo (Standar)', '笑顔で挨拶することと、速く料理を出すことだと思います。', 'Egao de aisatsu suru koto to, hayaku ryouri o dasu koto da to omoimasu.', 'Menurut saya menyapa dengan senyum dan menyajikan makanan dengan cepat.', 'Cukup bagus dan praktis.'],
                        ['Kasual (Kurang Tepat)', '間違えないで注文を取ることかな。', 'Machigaenaide chuumon o toru koto kana.', 'Mungkin mencatat pesanan tanpa salah ya.', 'Terlalu kasual dan hanya menyebut tugas dasar, bukan nilai pelayanan.']
                    ),
                    $turn('Manajer Toko (店長)', 'お客様からクレーム（苦情）を受けたら、最初にどう対応しますか。', 'Okyakusama kara kureemu o uketara, saisho ni dou taiou shimasu ka.', 'Jika menerima komplain dari pelanggan, apa hal pertama yang Anda lakukan?',
                        ['Keigo (Tepat)', 'まず「申し訳ございません」と誠意を持ってお詫びし、お客様のお話を最後まで伺った上で店長へ報告いたします。', 'Mazu "Moushiwake gozaimasen" to seii o motte owabi shi, okyakusama no ohanashi o saigo made ukagatta ue de tenchou e houkoku itashimasu.', 'Pertama saya meminta maaf dengan tulus, mendengarkan keluhan pelanggan sampai selesai, lalu melapor ke manajer.', 'Tepat sekali! Dalam pelayanan Jepang, mendengarkan dengan empati dan segera meminta maaf adalah kunci meredakan komplain.'],
                        ['Teineigo (Standar)', '「すみません」と謝って、すぐに店長を呼びます。', '"Sumimasen" to ayamatte, sugu ni tenchou o yobimasu.', 'Saya minta maaf "sumimasen" lalu segera memanggil manajer.', 'Cukup aman, namun gunakan "Moushiwake gozaimasen" untuk pelanggan, bukan "sumimasen".'],
                        ['Kasual (Kurang Tepat)', '自分のミスじゃなかったら、違うと説明します。', 'Jibun no misu janakattara, chigau to setsumei shimasu.', 'Kalau bukan salah saya, saya jelaskan bahwa itu bukan salah saya.', 'Membantah pelanggan langsung di awal adalah kesalahan fatal di industri jasa Jepang.']
                    ),
                    $turn('Manajer Toko (店長)', 'ピーク時はとても忙しいですが、焦らず動けますか。', 'Piiku ji wa totemo isogashii desu ga, aserazu ugokemasu ka.', 'Saat jam sibuk sangat ramai, bisakah Anda bekerja tanpa panik?',
                        ['Keigo (Tepat)', 'はい。優先順位を意識し、周囲のスタッフと声を掛け合いながら落ち着いて対応いたします。', 'Hai. Yuusen jun\'i o ishiki shi, shuui no sutaffu to koe o kakeainagara ochitsuite taiou itashimasu.', 'Ya. Saya memperhatikan skala prioritas dan tetap tenang sambil saling berkomunikasi dengan staf sekitar.', 'Mantap! Komunikasi tim ("koe-kake") sangat vital di dapur dan lantai restoran Jepang.'],
                        ['Teineigo (Standar)', 'はい、忙しい仕事に慣れていますので頑張ります。', 'Hai, isogashii shigoto ni narete imasu node ganbarimasu.', 'Ya, saya sudah terbiasa dengan pekerjaan sibuk jadi akan berusaha.', 'Baik dan percaya diri.'],
                        ['Kasual (Kurang Tepat)', '忙しいとパニックになるかもしれない。', 'Isogashii to panikku ni naru kamoshirenai.', 'Kalau sibuk mungkin aku bisa panik.', 'Terlalu jujur dengan cara yang merugikan diri sendiri.']
                    ),
                    $turn('Manajer Toko (店長)', '最後に、飲食店での清潔感について気をつけていることはありますか。', 'Saigo ni, inshokuten deno seiketsukan ni tsuite ki o tsukete iru koto wa arimasu ka.', 'Terakhir, apa yang Anda perhatikan soal kebersihan di restoran?',
                        ['Keigo (Tepat)', '爪を短く切り、制服の身だしなみと手洗い・消毒を徹底することを心がけております。', 'Tsume o mijikaku kiri, seifuku no midashinami to tearai・shoudoku o tettei suru koto o kokorogakete orimasu.', 'Saya selalu memotong kuku pendek, menjaga kerapian seragam, serta rutin mencuci tangan dan disinfeksi.', 'Sempurna! Kebersihan kuku, rambut, dan seragam (midashinami) adalah syarat mutlak di restoran Jepang.'],
                        ['Teineigo (Standar)', '毎日シャワーを浴びて、きれいな服を着ます。', 'Mainichi shawaa o abite, kirei na fuku o kimasu.', 'Setiap hari mandi dan memakai baju bersih.', 'Terlalu umum; lebih baik sebutkan standar higienitas makanan seperti kuku dan cuci tangan.'],
                        ['Kasual (Kurang Tepat)', '特にないけど、普通にしてます。', 'Toku ni nai kedo, futsuu ni shitemasu.', 'Nggak ada yang khusus sih, biasa aja.', 'Menunjukkan kurangnya kesadaran terhadap standar kebersihan kuliner Jepang.']
                    ),
                ],
            ],
            [
                'slug' => 'mensetsu-kaigo-perawat',
                'kategori' => 'mensetsu',
                'judul' => 'Mensetsu Kaigo (Perawat Lansia)',
                'deskripsi' => 'Wawancara kerja bidang keperawatan lansia (Kaigo) membahas kesabaran, komunikasi dengan lansia, dan motivasi.',
                'level' => 'N4',
                'dialog_tree' => [
                    $turn('Direktur Panti (施設長)', 'なぜ介護（かいご）の仕事をしたいと思ったのですか。', 'Naze kaigo no shigoto o shitai to omotta no desu ka.', 'Mengapa Anda ingin melakukan pekerjaan keperawatan lansia (Kaigo)?',
                        ['Keigo (Tepat)', 'お年寄りと話すのが好きで、日本の高い介護技術を学びながら、利用者様の笑顔を支えたいと思ったからです。', 'Otoshiyori to hanasu no ga suki de, Nihon no takai kaigo gijutsu o manabinagara, riyousha-sama no egao o sasaetai to omotta kara desu.', 'Karena saya suka berbicara dengan lansia, dan ingin mendukung senyuman para penghuni sambil mempelajari teknologi perawatan Jepang.', 'Sangat menyentuh dan tepat! Menyebut penghuni sebagai "riyousha-sama" menunjukkan pemahaman kultur panti Jepang.'],
                        ['Teineigo (Standar)', '家族の世話をしたことがあり、人の役に立つ仕事がしたいからです。', 'Kazoku no sewa o shita koto ga ari, hito no yaku ni tatsu shigoto ga shitai kara desu.', 'Karena saya pernah merawat keluarga dan ingin melakukan pekerjaan yang bermanfaat bagi orang lain.', 'Tulus dan baik.'],
                        ['Kasual (Kurang Tepat)', '介護は求人が多いと聞いたから選びました。', 'Kaigo wa kyuujin ga ooi to kiita kara erabimashita.', 'Saya pilih karena dengar lowongan Kaigo banyak.', 'Kurang menunjukkan empati yang sangat dibutuhkan di bidang Kaigo.']
                    ),
                    $turn('Direktur Panti (施設長)', '認知症（にんちしょう）の方が同じことを何度も聞いてきたら、どう接しますか。', 'Ninchishou no kata ga onaji koto o nando mo kiite kitara, dou sesshimashou ka.', 'Jika lansia dengan demensia menanyakan hal yang sama berkali-kali, bagaimana Anda menyikapinya?',
                        ['Keigo (Tepat)', '決して怒らず、初めて聞いたかのように優しい笑顔で何度でも丁寧にお答えいたします。', 'Kesshite okorazu, hajimete kiita ka no you ni yasashii egao de nando demo teinei ni okotae itashimasu.', 'Saya tidak akan pernah marah, dan akan menjawab dengan sabar disertai senyum lembut seolah baru mendengarnya pertama kali.', 'Luar biasa! Prinsip perawatan demensia di Jepang adalah menjaga perasaan nyaman penghuni tanpa mematahkan ingatan mereka.'],
                        ['Teineigo (Standar)', 'ゆっくり、優しい声で分かりやすく説明します。', 'Yukkuri, yasashii koe de wakariyasuku setsumei shimasu.', 'Saya jelaskan pelan-pelan dengan suara lembut agar mudah dipahami.', 'Baik, menunjukkan sikap sabar.'],
                        ['Kasual (Kurang Tepat)', '「さっきも言いましたよ」と教えます。', '"Sakki mo iimashita yo" to oshiemasu.', 'Saya beri tahu "tadi kan sudah saya bilang".', 'Mengatakan itu bisa membuat pasien demensia cemas atau tersinggung.']
                    ),
                    $turn('Direktur Panti (施設長)', '介護記録の日本語を書くこともありますが、勉強は続けていますか。', 'Kaigo kiroku no Nihongo o kaku koto mo arimasu ga, benkyou wa tsuzukete imasu ka.', 'Ada tugas menulis catatan perawatan dalam bahasa Jepang juga, apakah Anda terus belajar?',
                        ['Keigo (Tepat)', 'はい、毎日介護の専門用語と漢字を少しずつ覚えております。入社後も勉強を続けます。', 'Hai, mainichi kaigo no senmon yougo to kanji o sukoshi zutsu oboete orimasu. Nyuusha go mo benkyou o tsuzukemasu.', 'Ya, setiap hari saya menghafal istilah medis perawatan dan kanji sedikit demi sedikit. Setelah masuk pun saya akan terus belajar.', 'Komitmen belajar yang sangat meyakinkan!'],
                        ['Teineigo (Standar)', 'はい、毎日日本語を勉強しています。頑張ります。', 'Hai, mainichi Nihongo o benkyou shite imasu. Ganbarimasu.', 'Ya, saya belajar bahasa Jepang setiap hari. Saya akan berusaha.', 'Baik dan positif.'],
                        ['Kasual (Kurang Tepat)', '漢字は苦手だから誰かに書いてほしいな。', 'Kanji wa nigate dakara dareka ni kaite hoshii na.', 'Saya lemah kanji jadi inginnya orang lain yang tulis.', 'Tidak bertanggung jawab terhadap tugas pencatatan.']
                    ),
                    $turn('Direktur Panti (施設長)', '最後に、この仕事への意気込みを聞かせてください。', 'Saigo ni, kono shigoto e no ikigomi o kikasete kudasai.', 'Terakhir, ceritakan tekad Anda terhadap pekerjaan ini.',
                        ['Keigo (Tepat)', '利用者様に「あなたがいてくれて良かった」と思っていただけるよう、真心を込めてケアに努めます。', 'Riyousha-sama ni "Anata ga ite kurete yokatta" to omotte itadakeru you, magokoro o komete kea ni tsutomemasu.', 'Saya akan merawat dengan sepenuh hati agar para penghuni merasa senang dengan kehadiran saya.', 'Sangat mengesankan dan profesional!'],
                        ['Teineigo (Standar)', '元気に笑顔で一生懸命頑張ります。よろしくお願いします。', 'Genki ni egao de isshoukenmei ganbarimasu. Yoroshiku onegaishimasu.', 'Saya akan bekerja keras dengan semangat dan senyuman. Mohon bantuannya.', 'Cukup baik.'],
                        ['Kasual (Kurang Tepat)', 'とにかく頑張るだけです。', 'Tonikaku ganbaru dake desu.', 'Pokoknya berusaha aja deh.', 'Terlalu singkat dan kurang sopan.']
                    ),
                ],
            ],
            [
                'slug' => 'mensetsu-shibou-douki-alam',
                'kategori' => 'mensetsu',
                'judul' => 'Mensetsu: Menjawab Alasan Melamar (Shibou Douki)',
                'deskripsi' => 'Menjelaskan mengapa memilih perusahaan tersebut, kecocokan visi, dan motivasi jangka panjang.',
                'level' => 'N3',
                'dialog_tree' => [
                    $turn('Pewawancara (採用担当)', '数ある企業の中から、なぜ当社を志望されたのですか。', 'Kazu aru kigyou no naka kara, naze tousha o shibou sareta no desu ka.', 'Dari sekian banyak perusahaan, mengapa Anda melamar ke perusahaan kami?',
                        ['Keigo (Tepat)', '御社の高い技術力と人材育成を大切にする理念に深く共感し、ぜひ貢献したいと考え志望いたしました。', 'Onsha no takai gijutsuryoku to jinzai ikusei o taisetsu ni suru rinen ni fukaku kyoukan shi, zehi kouken shitai to kangae shibou itashimashita.', 'Saya sangat sejalan dengan kekuatan teknologi serta filosofi pengembangan SDM perusahaan Anda, sehingga ingin berkontribusi di sini.', 'Sempurna! Memakai "Onsha" (saat bicara lisan) dan menghubungkan nilai perusahaan dengan keinginan berkontribusi.'],
                        ['Teineigo (Standar)', '御社のホームページを見て、雰囲気が良さそうだと思ったからです。', 'Onsha no hoomupeegi o mite, fun\'iki ga yosasou da to omotta kara desu.', 'Karena saya melihat website perusahaan Anda dan suasananya tampak bagus.', 'Terlalu dangkal; pewawancara ingin melihat riset mendalam tentang produk/bisnis perusahaan.'],
                        ['Kasual (Kurang Tepat)', '家から近くて給料が良かったから。', 'Ie kara chikakute kyuuryou ga yokatta kara.', 'Karena dekat rumah dan gajinya bagus.', 'Alasan yang terlalu berfokus pada keuntungan pribadi tanpa nilai kontribusi.']
                    ),
                    $turn('Pewawancara (採用担当)', '当社の製品やサービスについて、どのような印象をお持ちですか。', 'Tousha no seihin ya saabisu ni tsuite, dono you na inshou o omochi desu ka.', 'Bagaimana kesan Anda mengenai produk atau layanan perusahaan kami?',
                        ['Keigo (Tepat)', '品質の安定性と顧客の声を素早く反映する改善力に、大変魅力を感じております。', 'Hinshitsu no anteisei to kokyaku no koe o subayaku han\'ei suru kaizenryoku ni, taihen miryoku o kanjite orimasu.', 'Saya merasa sangat tertarik dengan kestabilan kualitas serta daya perbaikan cepat berdasarkan masukan pelanggan.', 'Hebat! Menunjukkan Anda benar-benar mempelajari keunggulan kompetitif perusahaan.'],
                        ['Teineigo (Standar)', 'とても便利で人気があるサービスだと思います。', 'Totemo benri de ninki ga aru saabisu da to omoimasu.', 'Menurut saya layanannya sangat praktis dan populer.', 'Cukup sopan, meski agak umum.'],
                        ['Kasual (Kurang Tepat)', 'あまり詳しく知らないけど、すごいと思う。', 'Amari kuwashiku shiranai kedo, sugoi to omou.', 'Nggak terlalu tahu detailnya sih, tapi kayaknya keren.', 'Fatal! Tidak melakukan riset produk perusahaan menunjukkan kurangnya keseriusan melamar.']
                    ),
                    $turn('Pewawancara (採用担当)', '入社後、あなたの強みをどのように活かしたいですか。', 'Nyuusha go, anata no tsuyomi o dono you ni ikashitai desu ka.', 'Setelah bergabung, bagaimana Anda ingin memanfaatkan keunggulan diri Anda?',
                        ['Keigo (Tepat)', '前職で培った課題分析力とチーム協調性を活かし、業務効率化に貢献したいと考えております。', 'Zenshoku de tsuchikatta kadai bunsekiryoku to chiimu kyouchousei o ikashi, gyoumu kouritsuka ni kouken shitai to kangaete orimasu.', 'Dengan memanfaatkan kemampuan analisis masalah dan kerja sama tim dari pekerjaan sebelumnya, saya ingin berkontribusi pada efisiensi kerja.', 'Sangat terstruktur dan profesional!'],
                        ['Teineigo (Standar)', '真面目に働く強みを活かして、早く仕事を覚えたいです。', 'Majime ni hataraku tsuyomi o ikashite, hayaku shigoto o oboetai desu.', 'Dengan kesungguhan kerja saya, saya ingin cepat menguasai pekerjaan.', 'Baik, namun sedikit generik.'],
                        ['Kasual (Kurang Tepat)', '言われたことは何でもやります。', 'Iwareta koto wa nandemo yarimasu.', 'Apa pun yang disuruh pasti kulakukan.', 'Terkesan pasif dan tidak punya inisiatif.']
                    ),
                    $turn('Pewawancara (採用担当)', '他社の選考も受けていますか。', 'Tasha no senkou mo ukete imasu ka.', 'Apakah Anda juga mengikuti seleksi di perusahaan lain?',
                        ['Keigo (Tepat)', 'はい、数社応募しておりますが、御社が第一志望でございます。', 'Hai, suusha oubou shite orimasu ga, onsha ga daiichi shibou de gozaimasu.', 'Ya, saya melamar di beberapa perusahaan, namun perusahaan Anda adalah pilihan pertama saya.', 'Cerdas dan diplomatis! Jujur tetapi tetap menegaskan minat utama pada perusahaan tersebut.'],
                        ['Teineigo (Standar)', 'はい、他の会社も受けていますが、ここに入りたいです。', 'Hai, hoka no kaisha mo ukete imasu ga, koko ni hairitai desu.', 'Ya, ikut di perusahaan lain juga, tapi ingin masuk ke sini.', 'Cukup baik, gunakan "onsha" alih-alih "koko".'],
                        ['Kasual (Kurang Tepat)', 'いろいろ受けて、一番条件がいい所に行くつもり。', 'Iroiro ukete, ichiban jouken ga ii tokoro ni iku tsumori.', 'Ikut banyak, nanti pilih yang kondisinya paling enak.', 'Membuat pewawancara merasa Anda bisa mengundurkan diri kapan saja.']
                    ),
                ],
            ],
            [
                'slug' => 'mensetsu-kelebihan-kekurangan',
                'kategori' => 'mensetsu',
                'judul' => 'Mensetsu: Kelebihan, Kekurangan & Tekanan (Chousho/Tansho)',
                'deskripsi' => 'Menjawab pertanyaan jebakan seputar kelemahan diri dan cara mengatasinya secara positif dan meyakinkan.',
                'level' => 'N3',
                'dialog_tree' => [
                    $turn('Pewawancara (人事部)', 'ご自身の長所（強み）は何だと思いますか。', 'Gojishin no chousho (tsuyomi) wa nan da to omoimasu ka.', 'Menurut Anda, apa kelebihan diri Anda?',
                        ['Keigo (Tepat)', '私の長所は責任感が強く、困難な課題にも粘り強く取り組める点でございます。', 'Watashi no chousho wa sekininkan ga tsuyoku, konnan na kadai ni mo nebarizuyoku torikumeru ten de gozaimasu.', 'Kelebihan saya adalah rasa tanggung jawab yang kuat dan kegigihan menangani tugas sulit.', 'Sangat bagus! "Nebarizuyoku" (gigih/pantang menyerah) adalah sifat yang sangat dihargai perusahaan Jepang.'],
                        ['Teineigo (Standar)', '私の長所は真面目で、時間をしっかり守ることです。', 'Watashi no chousho wa majime de, jikan o shikkari mamoru koto desu.', 'Kelebihan saya adalah serius dan selalu menepati waktu.', 'Baik, namun menepati waktu dianggap standar dasar di Jepang; tambahkan nilai lebih kerja Anda.'],
                        ['Kasual (Kurang Tepat)', '友達からは優しいってよく言われるよ。', 'Tomodachi kara wa yasashii tte yoku iwareru yo.', 'Kata teman-teman sih aku orangnya baik hati.', 'Terlalu santai dan kurang relevan dengan kinerja profesional.']
                    ),
                    $turn('Pewawancara (人事部)', 'では逆に、短所（弱み）は何ですか。それをどう改善していますか。', 'Dewa gyaku ni, tansho (yowami) wa nan desu ka. Sore o dou kaizen shite imasu ka.', 'Lalu sebaliknya, apa kekurangan Anda dan bagaimana Anda memperbaikinya?',
                        ['Keigo (Tepat)', '細部にこだわりすぎる傾向がございますが、現在は優先順位と時間配分を決めて効率的に進めるよう意識しております。', 'Saibu ni kodawarisugiru keikou ga gozaimasu ga, genzai wa yuusen jun\'i to jikan haibun o kimete kouritsuteki ni susumeru you ishiki shite orimasu.', 'Saya cenderung terlalu perfeksionis pada detail, namun kini saya membiasakan menentukan prioritas dan pembagian waktu agar efisien.', 'Sempurna! Teknik klasik mensetsu: akui kelemahan yang masih positif bagi kerja, lalu jelaskan langkah perbaikannya.'],
                        ['Teineigo (Standar)', '少し心配性ですが、事前に確認リストを作って対策しています。', 'Sukoshi shinpaishou desu ga, jizen ni kakunin risuto o tsukutte taisaku shite imasu.', 'Saya agak pencemas, tapi saya mengatasinya dengan membuat daftar cek sebelumnya.', 'Bagus! Sudah menyertakan solusi nyata.'],
                        ['Kasual (Kurang Tepat)', '朝起きるのが苦手で、たまに遅刻しちゃうんだよね。', 'Asa okiru no ga nigate de, tama ni chikoku shichau nda yo ne.', 'Aku susah bangun pagi, jadi kadang suka telat.', 'Jangan pernah menyebut kelemahan yang melanggar disiplin kerja dasar (seperti telat atau malas)!']
                    ),
                    $turn('Pewawancara (人事部)', '大きな失敗をした経験はありますか。そこから何を学びましたか。', 'Ookina shippai o shita keiken wa arimasu ka. Soko kara nani o manabimashita ka.', 'Apakah Anda pernah mengalami kegagalan besar? Apa yang Anda pelajari darinya?',
                        ['Keigo (Tepat)', '以前、確認不足で納期に遅れそうになったことがあり、それ以来、進捗の早期共有とダブルチェックを徹底しております。', 'Izen, kakunin busoku de nouki ni okuresou ni natta koto ga ari, sore irai, shinchoku no souki kyouyuu to daburu chekku o tettei shite orimasu.', 'Dulu saya pernah hampir terlambat deadline karena kurang cek; sejak itu saya selalu berbagi progres lebih awal dan melakukan cek ganda.', 'Jawaban matang! Menunjukkan refleksi diri dan perbaikan sistem kerja.'],
                        ['Teineigo (Standar)', '一度ミスをしましたが、メモを取ることで直しました。', 'Ichido misu o shimashita ga, memo o toru koto de naoshimashita.', 'Saya pernah melakukan kesalahan, tapi memperbaikinya dengan mencatat.', 'Cukup baik, akan lebih kuat jika dijelaskan konteks pelajarannya.'],
                        ['Kasual (Kurang Tepat)', '失敗はほとんどしたことないです。', 'Shippai wa hotondo shita koto nai desu.', 'Hampir nggak pernah gagal sih.', 'Terkesan tidak jujur atau tidak pernah mengambil tantangan baru.']
                    ),
                    $turn('Pewawancara (人事部)', 'ストレスを感じた時は、どのように解消していますか。', 'Sutoresu o kanjita toki wa, dono you ni kaishou shite imasu ka.', 'Saat merasa stres, bagaimana cara Anda mengatasinya?',
                        ['Keigo (Tepat)', '休日にジョギングや読書をして気分を切り替え、翌週の仕事に前向きな気持ちで臨めるようにしております。', 'Kyuujitsu ni jogingu ya dokusho o shite kibun o kirikae, yokushuu no shigoto ni maemuki na kimochi de nozomeru you ni shite orimasu.', 'Di hari libur saya jogging atau membaca buku untuk menyegarkan pikiran agar siap menghadapi kerja minggu berikutnya dengan positif.', 'Sangat sehat dan meyakinkan! Perusahaan Jepang peduli pada ketahanan mental karyawan.'],
                        ['Teineigo (Standar)', '音楽を聞いたり、友達と話したりしてリラックスします。', 'Ongaku o kiitari, tomodachi to hanashitari shite rirakkusu shimasu.', 'Saya mendengarkan musik atau mengobrol dengan teman untuk bersantai.', 'Baik dan wajar.'],
                        ['Kasual (Kurang Tepat)', '寝て忘れることにしてるよ。', 'Nete wasureru koto ni shiteru yo.', 'Tidur aja biar lupa.', 'Terlalu kasual dan terkesan kurang konstruktif.']
                    ),
                ],
            ],
            [
                'slug' => 'mensetsu-pertanyaan-menjebak-kondisi',
                'kategori' => 'mensetsu',
                'judul' => 'Mensetsu: Pertanyaan Jebakan (Lembur, Pindah Tugas & Gaji)',
                'deskripsi' => 'Menghadapi pertanyaan sensitif seputar kesediaan lembur (Zangyou), mutasi (Tenkin), dan ekspektasi gaji.',
                'level' => 'N3',
                'dialog_tree' => [
                    $turn('Pewawancara (人事部)', '繁忙期には残業をお願いすることがありますが、問題ありませんか。', 'Hanbouki ni wa zangyou o onegai suru koto ga arimasu ga, mondai arimasen ka.', 'Pada musim sibuk kami mungkin meminta lembur, apakah tidak ada masalah?',
                        ['Keigo (Tepat)', 'はい、業務上必要であれば柔軟に対応いたします。普段は時間内に終えられるよう効率化を心がけております。', 'Hai, gyoumujou hitsuyou de areba juunan ni taiou itashimasu. Fudan wa jikannai ni oerareru you kouritsuka o kokorogakete orimasu.', 'Ya, jika diperlukan oleh pekerjaan, saya siap menyesuaikan secara fleksibel. Sehari-hari saya tetap berupaya efisien agar selesai tepat waktu.', 'Brilian! Menunjukkan kesediaan membantu saat darurat sekaligus kesadaran akan efisiensi kerja.'],
                        ['Teineigo (Standar)', 'はい、残業は大丈夫です。協力します。', 'Hai, zangyou wa daijoubu desu. Kyouryoku shimasu.', 'Ya, lembur tidak masalah. Saya akan bekerja sama.', 'Sudah cukup baik.'],
                        ['Kasual (Kurang Tepat)', '残業は絶対にやりたくないです。', 'Zangyou wa zettai ni yaritakunai desu.', 'Saya sama sekali nggak mau lembur.', 'Menolak mentah-mentah tanpa fleksibilitas bisa langsung menggugurkan lamaran.']
                    ),
                    $turn('Pewawancara (人事部)', '将来、他の支社への転勤（異動）の可能性もありますが、いかがですか。', 'Shourai, hoka no shisha e no tenkin (idou) no kanousei mo arimasu ga, ikaga desu ka.', 'Di masa depan ada kemungkinan mutasi ke cabang lain, bagaimana menurut Anda?',
                        ['Keigo (Tepat)', 'はい、承知しております。新しい環境で経験を積む良い機会として前向きに受け止めております。', 'Hai, shouchi shite orimasu. Atarashii kankyou de keiken o tsumu yoi kikai to shite maemuki ni uketomete orimasu.', 'Ya, saya memahaminya. Saya memandangnya secara positif sebagai kesempatan baik menambah pengalaman di lingkungan baru.', 'Sangat positif dan adaptif!'],
                        ['Teineigo (Standar)', 'はい、大丈夫です。どこでも働けます。', 'Hai, daijoubu desu. Doko demo hatarakemasu.', 'Ya, tidak apa-apa. Saya bisa bekerja di mana saja.', 'Aman dan jelas.'],
                        ['Kasual (Kurang Tepat)', '東京以外には行きたくないなあ。', 'Toukyou igai ni wa ikitakunai naa.', 'Nggak mau pindah ke luar Tokyo ah.', 'Terlalu kasual dan kaku.']
                    ),
                    $turn('Pewawancara (人事部)', 'ご希望の年収や待遇はございますか。', 'Go-kibou no nenshuu ya taiguu wa gozaimasu ka.', 'Apakah Anda memiliki harapan gaji tahunan atau fasilitas tertentu?',
                        ['Keigo (Tepat)', '御社の規定に従いますが、前職での経験とスキルを考慮してご提示いただければ幸いでございます。', 'Onsha no kitei ni shitagaimasu ga, zenshoku deno keiken to sukiru o kouryo shite go-teiji itadakereba saiwai de gozaimasu.', 'Saya mengikuti ketentuan perusahaan Anda, namun akan sangat berterima kasih apabila pengalaman dan keahlian saya turut dipertimbangkan.', 'Sangat elegan! Ini kalimat standar terbaik untuk negosiasi gaji secara halus di Jepang.'],
                        ['Teineigo (Standar)', '会社の規定に合わせます。よろしくお願いいたします。', 'Kaisha no kitei ni awasemasu. Yoroshiku onegaishimasu.', 'Saya menyesuaikan dengan peraturan perusahaan. Mohon bantuannya.', 'Sangat aman dan umum di Jepang.'],
                        ['Kasual (Kurang Tepat)', '最低でも月40万円は欲しいですね。', 'Saitei demo tsuki yonjuuman-en wa hoshii desu ne.', 'Minimal saya mau 400 ribu yen sebulan lah.', 'Terlalu blak-blakan tanpa melihat struktur gaji Jepang.']
                    ),
                    $turn('Pewawancara (人事部)', '内定が出た場合、いつ頃から入社できますか。', 'Naitei ga deta baai, itsugoro kara nyuusha dekimasu ka.', 'Jika Anda diterima, kira-kira kapan bisa mulai bergabung?',
                        ['Keigo (Tepat)', 'ビザの手続き等が完了次第、最短で来月から勤務可能でございます。', 'Biza no tetsuzuki tou ga kanryou shidai, saitan de raigetsu kara kinmu kanou de gozaimasu.', 'Segera setelah prosedur visa selesai, paling cepat bulan depan saya sudah dapat mulai bekerja.', 'Jelas, realistis, dan profesional!'],
                        ['Teineigo (Standar)', 'ビザが下りたら、いつでも働けます。', 'Biza ga oritara, itsudemo hatarakemasu.', 'Kalau visa sudah turun, kapan saja bisa bekerja.', 'Cukup jelas.'],
                        ['Kasual (Kurang Tepat)', 'まだ決めてないから後で連絡するよ。', 'Mada kimetanai kara ato de renraku suru yo.', 'Belum mutusin sih, nanti aku kabari lagi.', 'Tidak profesional.']
                    ),
                ],
            ],
            [
                'slug' => 'mensetsu-gyaku-shitsumon',
                'kategori' => 'mensetsu',
                'judul' => 'Mensetsu: Bertanya Balik ke Pewawancara (Gyaku-Shitsumon)',
                'deskripsi' => 'Cara mengajukan pertanyaan balik di akhir wawancara untuk menunjukkan antusiasme dan kecerdasan kandidat.',
                'level' => 'N3',
                'dialog_tree' => [
                    $turn('Pewawancara (部長)', 'こちらからの質問は以上です。最後に、何か質問はありますか。', 'Kochira kara no shitsumon wa ijou desu. Saigo ni, nani ka shitsumon wa arimasu ka.', 'Pertanyaan dari kami sudah selesai. Terakhir, apakah ada pertanyaan dari Anda?',
                        ['Keigo (Tepat)', 'はい、ありがとうございます。入社までに事前に勉強しておくべき知識や準備があれば、ぜひ教えていただけますでしょうか。', 'Hai, arigatou gozaimasu. Nyuusha made ni jizen ni benkyou shite okubeki chishiki ya junbi ga areba, zehi oshiete itadakemasu deshou ka.', 'Ya, terima kasih. Jika ada pengetahuan atau persiapan yang sebaiknya saya pelajari sebelum masuk, bolehkah Anda beri tahu?', 'Sempurna! Menunjukkan motivasi tinggi dan niat tulus untuk langsung berkontribusi sejak hari pertama.'],
                        ['Teineigo (Standar)', 'はい、1つ質問があります。一日の仕事の流れを教えてください。', 'Hai, hitotsu shitsumon ga arimasu. Ichinichi no shigoto no nagare o oshiete kudasai.', 'Ya, ada 1 pertanyaan. Tolong ceritakan alur kerja dalam sehari.', 'Bagus! Pertanyaan tentang alur kerja harian aman dan menunjukkan minat pada tugas nyata.'],
                        ['Kasual (Kurang Tepat)', '特にないです。全部分かりました。', 'Toku ni nai desu. Zenbu wakarimashita.', 'Nggak ada sih. Sudah ngerti semua.', 'Di Jepang, menjawab "tidak ada pertanyaan" di akhir wawancara sering dianggap kurang antusias!']
                    ),
                    $turn('Pewawancara (部長)', 'そうですね、業務で使う専門用語とビジネスマナーを復習しておくと安心ですよ。他にはありますか。', 'Sou desu ne, gyoumu de tsukau senmon yougo to bijinesu manaa o fukushuu shite oku to anshin desu yo. Hoka ni wa arimasu ka.', 'Ya, mengulang istilah khusus kerja dan etika bisnis akan sangat membantu. Ada pertanyaan lain?',
                        ['Keigo (Tepat)', 'かしこまりました。また、御社で活躍されている社員の方に共通する特徴がございましたら、お伺いできますでしょうか。', 'Kashikomarimashita. Mata, onsha de katsuyaku sarete iru shain no kata ni kyoutsuu suru tokuchou ga gozaimashitara, oukagai dekimasu deshou ka.', 'Baik, saya mengerti. Lalu, jika ada ciri khas karyawan yang berprestasi di perusahaan Anda, bolehkah saya mendengarnya?', 'Luar biasa! Pertanyaan cerdas yang sangat disukai oleh pimpinan departemen di Jepang.'],
                        ['Teineigo (Standar)', 'ありがとうございます。チームの人数は何人くらいですか。', 'Arigatou gozaimasu. Chiimu no ninzuu wa nannin kurai desu ka.', 'Terima kasih. Kira-kira berapa jumlah anggota timnya?', 'Pertanyaan yang baik dan wajar.'],
                        ['Kasual (Kurang Tepat)', '有給休暇は全部使えますか。', 'Yuukyuu kyuuka wa zenbu tsukaemasu ka.', 'Cuti berbayar bisa dipakai semua nggak?', 'Menanyakan cuti atau tunjangan terlalu frontal di tahap akhir wawancara terkesan kurang tepat; tunggu saat diskusi penawaran kerja.']
                    ),
                    $turn('Pewawancara (部長)', 'コミュニケーションを大切にし、自ら改善を提案できる人が活躍していますよ。', 'Komyunikeeshon o taisetsu ni shi, mizukara kaizen o teian dekiru hito ga katsuyaku shite imasu yo.', 'Orang yang menghargai komunikasi dan proaktif mengusulkan perbaikan sangat berkembang di sini.',
                        ['Keigo (Tepat)', '大変参考になりました。私もその姿勢を見習い、一日も早く戦力になれるよう努力いたします。', 'Taihen sankou ni narimashita. Watashi mo sono shisei o minarai, ichinichi mo hayaku senryoku ni nareru you doryoku itashimasu.', 'Sangat bermanfaat sekali. Saya juga akan meneladani sikap tersebut dan berusaha agar segera menjadi tenaga andalan.', 'Menggunakan kata "senryoku" (kekuatan tim/andalan) menunjukkan kesiapan profesional yang tinggi.'],
                        ['Teineigo (Standar)', '分かりました。私も頑張りたいと思います。', 'Wakarimashita. Watashi mo ganbaritai to omoimasu.', 'Saya mengerti. Saya juga ingin berusaha keras.', 'Cukup sopan.'],
                        ['Kasual (Kurang Tepat)', 'へえ、そうなんだ。難しそうだね。', 'Hee, sou nanda. Muzukashisou da ne.', 'Oh gitu ya. Kayaknya susah ya.', 'Komentar pasif dan terlalu santai.']
                    ),
                    $turn('Pewawancara (部長)', '結果は1週間以内にご連絡いたします。本日はありがとうございました。', 'Kekka wa isshuukan inai ni go-renraku itashimasu. Honjitsu wa arigatou gozaimasu.', 'Hasilnya akan kami kabari dalam 1 minggu. Terima kasih untuk hari ini.',
                        ['Keigo (Tepat)', '承知いたしました。お忙しい中、貴重なお時間をいただき誠にありがとうございました。', 'Shouchi itashimashita. Oisogashii naka, kichou na ojikan o itadaki makoto ni arigatou gozaimasu.', 'Baik, saya mengerti. Terima kasih banyak atas waktu berharga Anda di tengah kesibukan.', 'Penutupan wawancara yang sempurna!'],
                        ['Teineigo (Standar)', '分かりました。よろしくお願いいたします。', 'Wakarimashita. Yoroshiku onegaishimasu.', 'Baik, mohon kerja samanya.', 'Sopan dan aman.'],
                        ['Kasual (Kurang Tepat)', '早めに連絡ちょうだいね！', 'Hayame ni renraku choudai ne!', 'Kabari cepat ya!', 'Sangat tidak sopan.']
                    ),
                ],
            ],
            [
                'slug' => 'mensetsu-kerja-tim-konflik',
                'kategori' => 'mensetsu',
                'judul' => 'Mensetsu: Kerja Tim & Mengatasi Perbedaan Pendapat',
                'deskripsi' => 'Simulasi menjawab pertanyaan seputar kerja sama tim (Chiimuwaaku) dan cara menangani konflik di tempat kerja Jepang.',
                'level' => 'N2',
                'dialog_tree' => [
                    $turn('Manajer (マネージャー)', 'チームで仕事をする際、一番意識していることは何ですか。', 'Chiimu de shigoto o suru sai, ichiban ishiki shite iru koto wa nan desu ka.', 'Saat bekerja dalam tim, apa hal yang paling Anda perhatikan?',
                        ['Keigo (Tepat)', '情報共有の徹底と、互いの意見を尊重しながら同じ目標に向かって協力することを意識しております。', 'Jouhou kyouyuu no tettei to, tagai no iken o sonchou shinagara onaji mokuhyou ni mukatte kyouryoku suru koto o ishiki shite orimasu.', 'Saya memperhatikan berbagi informasi secara menyeluruh serta bekerja sama menuju target yang sama sambil menghormati pendapat satu sama lain.', 'Sempurna! Harmoni tim ("Wa") dan transparansi informasi sangat dijunjung tinggi di Jepang.'],
                        ['Teineigo (Standar)', 'みんなと仲良く話し合って、自分の仕事をしっかりやることです。', 'Minna to nakayoku hanashiatte, jibun no shigoto o shikkari yaru koto desu.', 'Berdiskusi dengan akrab bersama semua orang dan mengerjakan tugas sendiri dengan baik.', 'Cukup baik, meski frasa "nakayoku" terkesan agak kekanak-kanakan untuk bisnis N2.'],
                        ['Kasual (Kurang Tepat)', '自分のやり方で早く終わらせることかな。', 'Jibun no yarikata de hayaku owaraseru koto kana.', 'Menyelesaikan cepat dengan caraku sendiri sih.', 'Terdengar individualis dan sulit diajak bekerja sama.']
                    ),
                    $turn('Manajer (マネージャー)', 'もし同僚と意見が対立したら、どう解決しますか。', 'Moshi douryou to iken ga tairitsu shitara, dou kaiketsu shimasu ka.', 'Jika pendapat Anda bertentangan dengan rekan kerja, bagaimana Anda menyelesaikannya?',
                        ['Keigo (Tepat)', '感情的にならず相手の背景を丁寧に伺った上で、データや事実に基づいて双方が納得できる最適解を探ります。', 'Kanjouteki ni narazu aite no haikei o teinei ni ukagatta ue de, deeta ya jijitsu ni motozuite souhou ga nattoku dekiru saitekikai o sagurimasu.', 'Tanpa emosi, saya mendengarkan latar belakang pendapat rekan dengan saksama, lalu mencari solusi terbaik berdasarkan data dan fakta.', 'Luar biasa! Pendekatan berbasis data/fakta sambil menjaga hubungan baik adalah kunci manajemen konflik di Jepang.'],
                        ['Teineigo (Standar)', 'よく話し合って、上司に相談して決めます。', 'Yoku hanashiatte, joushi ni soudan shite kimemasu.', 'Berdiskusi baik-baik, lalu berkonsultasi dengan atasan untuk memutuskan.', 'Cukup baik dan realistis.'],
                        ['Kasual (Kurang Tepat)', '私の意見が正しいと思うまで説得します。', 'Watashi no iken ga tadashii to omou made settoku shimasu.', 'Membujuk terus sampai mereka sadar pendapatku yang benar.', 'Terkesan keras kepala dan tidak kolaboratif.']
                    ),
                    $turn('Manajer (マネージャー)', 'リーダーを任された経験はありますか。', 'Riidaa o makasareta keiken wa arimasu ka.', 'Apakah Anda pernah dipercaya menjadi pemimpin (leader)?',
                        ['Keigo (Tepat)', 'はい、5名のチームリーダーを務め、メンバーの進捗管理とフォローアップを担当した経験がございます。', 'Hai, gomei no chiimu riidaa o tsutome, menbaa no shinchoku kanri to foroo appu o tantou shita keiken ga gozaimasu.', 'Ya, saya pernah menjabat ketua tim beranggotakan 5 orang, menangani manajemen progres dan dukungan anggota.', 'Tepat dan terukur (menyebut jumlah anggota dan peran spesifik).'],
                        ['Teineigo (Standar)', 'はい、大学のサークルやバイトでリーダーをしたことがあります。', 'Hai, daigaku no saakuru ya baito de riidaa o shita koto ga arimasu.', 'Ya, saya pernah menjadi ketua di klub kampus atau kerja paruh waktu.', 'Baik, tinggal jelaskan apa yang dipelajari dari pengalaman itu.'],
                        ['Kasual (Kurang Tepat)', 'ないですね。リーダーは向いてないと思う。', 'Nai desu ne. Riidaa wa muitenai to omou.', 'Nggak pernah. Kayaknya aku nggak cocok jadi leader.', 'Meski belum pernah, hindari menutup diri secara negatif.']
                    ),
                    $turn('Manajer (マネージャー)', '異なる文化の人と働く上で不安はありますか。', 'Kotonaru bunka no hito to hataraku ue de fuan wa arimasu ka.', 'Apakah ada kekhawatiran saat bekerja dengan orang dari budaya berbeda?',
                        ['Keigo (Tepat)', '文化の違いを前向きに学び、丁寧なコミュニケーションを心がけることで乗り越えられると確信しております。', 'Bunka no chigai o maemuki ni manabi, teinei na komyunikeeshon o kokorogakeru koto de norikoerareru to kakushin shite orimasu.', 'Saya yakin dapat mengatasinya dengan mempelajari perbedaan budaya secara positif dan menjaga komunikasi yang santun.', 'Sangat meyakinkan dan menunjukkan kecerdasan antarbudaya.'],
                        ['Teineigo (Standar)', '少し不安はありますが、日本の文化を勉強しているので大丈夫です。', 'Sukoshi fuan wa arimasu ga, Nihon no bunka o benkyou shite iru node daijoubu desu.', 'Ada sedikit khawatir, tapi karena belajar budaya Jepang, tidak masalah.', 'Jujur dan baik.'],
                        ['Kasual (Kurang Tepat)', '日本のルールが細かすぎて大変そうだなとは思う。', 'Nihon no ruuru ga komakasugite taihensou da na towa omou.', 'Menurutku aturan Jepang terlalu ribet sih, kelihatannya berat.', 'Komentar negatif seperti ini membuat perusahaan ragu menerima Anda.']
                    ),
                ],
            ],
            [
                'slug' => 'mensetsu-motivasi-ke-jepang',
                'kategori' => 'mensetsu',
                'judul' => 'Mensetsu: Alasan Memilih Jepang & Rencana Masa Depan',
                'deskripsi' => 'Menjelaskan mengapa tertarik bekerja di Jepang, kesiapan adaptasi, dan rencana karier 3–5 tahun ke depan.',
                'level' => 'N4',
                'dialog_tree' => [
                    $turn('Pewawancara (採用担当)', 'どうして日本を選んで働きたいと思ったのですか。', 'Doushite Nihon o erande hatarakitai to omotta no desu ka.', 'Mengapa Anda memilih Jepang untuk bekerja?',
                        ['Keigo (Tepat)', '日本の高い技術力と「ものづくり」の精神に憧れており、直接現場で学びたいと思ったためでございます。', 'Nihon no takai gijutsuryoku to "monozukuri" no seishin ni akogarete ori, chokusetsu genba de manabitai to omotta tame de gozaimasu.', 'Karena saya mengagumi kekuatan teknologi Jepang serta semangat "monozukuri" dan ingin belajar langsung di lapangan.', 'Sangat tepat! Konsep "monozukuri" (etika manufaktur/berkarya teliti) sangat disukai pewawancara Jepang.'],
                        ['Teineigo (Standar)', '日本の文化と治安の良さが好きで、ぜひ日本で経験を積みたいです。', 'Nihon no bunka to chian no yosa ga suki de, zehi Nihon de keiken o tsumitai desu.', 'Saya suka budaya dan keamanan Jepang, dan ingin menimba pengalaman di sana.', 'Baik dan alami.'],
                        ['Kasual (Kurang Tepat)', 'アニメが好きだし、円を稼ぎたいから。', 'Anime ga suki da shi, en o kasegitai kara.', 'Suka anime dan mau cari uang yen aja.', 'Terlalu fokus pada hobi/uang tanpa tujuan profesional.']
                    ),
                    $turn('Pewawancara (採用担当)', '日本の冬は寒いですが、体調管理は大丈夫ですか。', 'Nihon no fuyu wa samui desu ga, taichou kanri wa daijoubu desu ka.', 'Musim dingin di Jepang dingin, apakah Anda bisa menjaga kondisi tubuh?',
                        ['Keigo (Tepat)', 'はい、防寒対策や栄養バランスの良い食事を心がけ、自己管理を徹底いたします。', 'Hai, boukan taisaku ya eiyou baransu no yoi shokuji o kokorogake, jiko kanri o tettei itashimasu.', 'Ya, saya akan menjaga diri dengan persiapan pakaian hangat dan pola makan bergizi seimbang.', 'Jawaban dewasa dan meyakinkan!'],
                        ['Teineigo (Standar)', 'はい、温かい服を着て気をつけます。', 'Hai, atatakai fuku o kite ki o tsukemasu.', 'Ya, saya akan memakai baju hangat dan berhati-hati.', 'Cukup baik.'],
                        ['Kasual (Kurang Tepat)', '寒いのは嫌いだけど、我慢するしかないね。', 'Samui no wa kirai da kedo, gaman suru shika nai ne.', 'Benci dingin sih, tapi ya terpaksa tahan aja.', 'Bernada negatif.']
                    ),
                    $turn('Pewawancara (採用担当)', 'ご家族は日本へ行くことに賛成していますか。', 'Gokazoku wa Nihon e iku koto ni sansei shite imasu ka.', 'Apakah keluarga Anda setuju Anda pergi ke Jepang?',
                        ['Keigo (Tepat)', 'はい、家族全員が私の夢を心から応援してくれております。', 'Hai, kazoku zen\'in ga watashi no yume o kokoro kara ouen shite kurete orimasu.', 'Ya, seluruh keluarga mendukung penuh impian saya.', 'Bagus! Dukungan keluarga penting bagi perusahaan Jepang karena mengurangi risiko pekerja pulang mendadak (kikoku).'],
                        ['Teineigo (Standar)', 'はい、両親も賛成しています。', 'Hai, ryoushin mo sansei shite imasu.', 'Ya, orang tua saya juga setuju.', 'Singkat dan jelas.'],
                        ['Kasual (Kurang Tepat)', 'まだちゃんと相談してないです。', 'Mada chanto soudan shitenai desu.', 'Belum diskusi serius sih.', 'Berisiko tinggi membuat perusahaan ragu memberi tawaran kerja.']
                    ),
                    $turn('Pewawancara (採用担当)', '5年後の目標を教えてください。', 'Gonengo no mokuhyou o oshiete kudasai.', 'Ceritakan target Anda 5 tahun dari sekarang.',
                        ['Keigo (Tepat)', '日本語能力試験N2に合格し、後輩の指導もできる頼れる存在になりたいと考えております。', 'Nihongo Nouryoku Shiken N2 ni goukaku shi, kouhai no shidou mo dekiru tayoreru sonzai ni naritai to kangaete orimasu.', 'Saya ingin lulus JLPT N2 dan menjadi sosok yang dapat diandalkan serta mampu membimbing junior.', 'Sangat visioner dan berkontribusi pada perusahaan!'],
                        ['Teineigo (Standar)', '仕事を完璧に覚えて、日本語ももっと上手になりたいです。', 'Shigoto o kanpeki ni oboete, Nihongo mo motto jouzu ni naritai desu.', 'Saya ingin menguasai pekerjaan dengan sempurna dan bahasa Jepang saya makin mahir.', 'Cukup baik.'],
                        ['Kasual (Kurang Tepat)', '5年後のことはまだ分からないよ。', 'Gonengo no koto wa mada wakaranai yo.', 'Hal 5 tahun lagi sih belum tahu.', 'Tidak memiliki rencana karier yang jelas.']
                    ),
                ],
            ],
            [
                'slug' => 'mensetsu-final-interview-direktur',
                'kategori' => 'mensetsu',
                'judul' => 'Mensetsu Final: Wawancara Direktur Utama (Shachou Mensetsu)',
                'deskripsi' => 'Wawancara tahap akhir (Saishuu Mensetsu) dengan Direktur Utama menggunakan Keigo tingkat N2–N1.',
                'level' => 'N2',
                'dialog_tree' => [
                    $turn('Direktur Utama (社長)', '本日はお越しいただきありがとうございます。最終面接ですので、率直なお気持ちを聞かせてください。', 'Honjitsu wa okoshi itadaki arigatou gozaimasu. Saishuu mensetsu desu node, socchoku na okimochi o kikasete kudasai.', 'Terima kasih telah hadir hari ini. Karena ini wawancara akhir, sampaikan perasaan jujur Anda.',
                        ['Keigo (Tepat)', '本日はこのような貴重な機会を賜り、心より感謝申し上げます。御社で働くことへの強い覚悟を持って参りました。', 'Honjitsu wa kono you na kichou na kikai o tamawari, kokoro yori kansha moushiagemasu. Onsha de hataraku koto e no tsuyoi kakugo o motte mairimashita.', 'Saya berterima kasih sebesar-besarnya atas kesempatan berharga hari ini. Saya datang dengan tekad kuat untuk bekerja di perusahaan Anda.', 'Luar biasa! "Tamawari" dan "kansha moushiagemasu" adalah Keigo bisnis tingkat tinggi untuk direktur.'],
                        ['Teineigo (Standar)', '本日はありがとうございます。ぜひ御社で働きたいと思っています。', 'Honjitsu wa arigatou gozaimasu. Zehi onsha de hatarakitai to omotte imasu.', 'Terima kasih untuk hari ini. Saya sangat ingin bekerja di perusahaan Anda.', 'Cukup sopan, meski terlalu sederhana untuk tahap akhir dengan CEO.'],
                        ['Kasual (Kurang Tepat)', '最終面接まで来れて嬉しいです！よろしくお願いします！', 'Saishuu mensetsu made korete ureshii desu! Yoroshiku onegaishimasu!', 'Senang banget bisa sampai wawancara akhir! Mohon bantuannya!', 'Terlalu kasual untuk berbicara dengan Direktur Utama.']
                    ),
                    $turn('Direktur Utama (社長)', 'あなたが人生で最も大切にしている価値観は何ですか。', 'Anata ga jinsei de mottomo taisetsu ni shite iru kachikan wa nan desu ka.', 'Apa nilai hidup yang paling Anda junjung tinggi?',
                        ['Keigo (Tepat)', '「誠実さ」と「継続する力」でございます。日々の小さな約束を守ることが、大きな信頼につながると信じております。', '"Seijitsusa" to "keizoku suru chikara" de gozaimasu. Hibi no chiisana yakusoku o mamoru koto ga, ookina shinrai ni tsunagaru to shinjite orimasu.', 'Yaitu "ketulusan/integritas" dan "ketekunan". Saya percaya menepati janji kecil setiap hari akan membangun kepercayaan besar.', 'Sangat filosofis dan selaras dengan budaya bisnis Jepang!'],
                        ['Teineigo (Standar)', '正直であることと、諦めないで頑張ることです。', 'Shoujiki de aru koto to, akiramenaide ganbaru koto desu.', 'Menjadi jujur dan terus berusaha tanpa menyerah.', 'Baik, namun bisa dibuat lebih formal.'],
                        ['Kasual (Kurang Tepat)', '楽しく自由に生きることですね。', 'Tanoshiku jiyuu ni ikiru koto desu ne.', 'Hidup senang dan bebas.', 'Kurang sesuai dengan ekspektasi komitmen perusahaan Jepang.']
                    ),
                    $turn('Direktur Utama (社長)', 'もし今日内定を出したら、他社の選考は辞退していただけますか。', 'Moshi kyou naitei o dashitara, tasha no senkou wa jitai shite itadakemasu ka.', 'Jika hari ini kami memberi tawaran kerja, maukah Anda mengundurkan diri dari seleksi perusahaan lain?',
                        ['Keigo (Tepat)', 'はい、御社が第一志望でございますので、喜んで承諾し、他社へは速やかに辞退の連絡をいたします。', 'Hai, onsha ga daiichi shibou de gozaimasu node, yorokonde shoudaku shi, tasha e wa sumiyaka ni jitai no renraku o itashimasu.', 'Ya, karena perusahaan Anda adalah pilihan pertama saya, saya akan menerimanya dengan senang hati dan segera menghubungi perusahaan lain untuk mengundurkan diri.', 'Tegas dan memuaskan direktur!'],
                        ['Teineigo (Standar)', 'はい、すぐに他の会社を断ります。', 'Hai, sugu ni hoka no kaisha o kotowarimasu.', 'Ya, saya akan langsung menolak perusahaan lain.', 'Gunakan "jitai suru" (mengundurkan diri dari seleksi), bukan "kotowaru".'],
                        ['Kasual (Kurang Tepat)', 'ちょっと1ヶ月くらい待ってもらえますか？', 'Chotto ikkagetsu kurai matte moraemasu ka?', 'Bisa tunggu sekitar 1 bulan dulu nggak?', 'Menunda terlalu lama di wawancara final berisiko membatalkan naitei.']
                    ),
                    $turn('Direktur Utama (社長)', '一緒に会社を盛り上げていきましょう。期待していますよ。', 'Issho ni kaisha o moriagete ikimashou. Kitai shite imasu yo.', 'Mari kita majukan perusahaan bersama-sama. Saya menaruh harapan pada Anda.',
                        ['Keigo (Tepat)', '身に余るお言葉をいただき光栄に存じます。ご期待にお応えできるよう全力で邁進いたします。', 'Mi ni amaru okotoba o itadaki kouei ni zonjimasu. Go-kitai ni okotae dekiru you zenryoku de maishin itashimasu.', 'Suatu kehormatan menerima kata-kata tersebut. Saya akan berusaha segenap tenaga memenuhi harapan Anda.', 'Keigo N1 yang mengagumkan ("kouei ni zonjimasu" & "maishin itashimasu").'],
                        ['Teineigo (Standar)', 'ありがとうございます。期待に応えられるように頑張ります。', 'Arigatou gozaimasu. Kitai ni kotaerareru you ni ganbarimasu.', 'Terima kasih. Saya akan berusaha memenuhi harapan Anda.', 'Baik dan sopan.'],
                        ['Kasual (Kurang Tepat)', '任せてくださいよ！', 'Makasete kudasai yo!', 'Serahkan saja pada saya!', 'Terlalu kasual untuk Direktur Utama.']
                    ),
                ],
            ],

            // ======================== KAIWA HARIAN & TEMPAT KERJA (12 Skenario, 4-5 turns) ========================
            [
                'slug' => 'kaiwa-hourensou-lapor-masalah',
                'kategori' => 'harian',
                'judul' => 'Kerja: Budaya Hou-Ren-Sou (Lapor Masalah Mesin/Tugas)',
                'deskripsi' => 'Simulasi melapor kepada atasan saat menemukan kesalahan atau kendala mendadak di tempat kerja.',
                'level' => 'N4',
                'dialog_tree' => [
                    $turn('Atasan (佐藤課長)', 'あ、イフサンさん。さっき頼んだ資料作成は順調ですか。', 'A, Ifusan-san. Sakki tanonda shiryou sakusei wa junchou desu ka.', 'Oh, Ihsan. Apakah pembuatan dokumen yang tadi saya minta berjalan lancar?',
                        ['Keigo (Tepat)', '課長、申し訳ございません。データの一部に不備が見つかり、只今確認しております。お時間を少しいただけますでしょうか。', 'Kachou, moushiwake gozaimasen. Deeta no ichibu ni fubi ga mitsukari, tadaima kakunin shite orimasu. Ojikan o sukoshi itadakemasu deshou ka.', 'Pak Kepala Seksi, mohon maaf. Ditemukan kekurangan pada sebagian data dan sedang saya periksa. Bolehkah saya meminta sedikit waktu tambahan?', 'Sempurna! Segera melapor fakta masalah, status penanganan, dan meminta izin waktu.'],
                        ['Teineigo (Standar)', 'すみません、データに間違いがありました。今直しています。', 'Sumimasen, deeta ni machigai ga arimashita. Ima naoshite imasu.', 'Maaf, ada kesalahan di data. Sekarang sedang saya perbaiki.', 'Sudah jujur, namun gunakan "Moushiwake gozaimasen" kepada atasan.'],
                        ['Kasual (Kurang Tepat)', 'ちょっと待って、今バタバタしてるから後で話すよ。', 'Chotto matte, ima batabata shiteru kara ato de hanasu yo.', 'Tunggu bentar, lagi sibuk nih nanti aja ngomongnya.', 'Menunda laporan ke atasan melanggar prinsip Hou-Ren-Sou.']
                    ),
                    $turn('Atasan (佐藤課長)', 'そうですか。今日の午後3時の会議に間に合いますか。', 'Sou desu ka. Kyou no gogo sanji no kaigi ni maniaimasu ka.', 'Begitu ya. Apakah sempat untuk rapat jam 3 sore hari ini?',
                        ['Keigo (Tepat)', 'はい、午後2時までには修正を完了し、事前に課長にご確認いただけるようにいたします。', 'Hai, gogo niji made ni wa shuusei o kanryou shi, jizen ni kachou ni go-kakunin itadakeru you ni itashimasu.', 'Ya, saya akan menyelesaikan revisi sebelum jam 2 siang agar Bapak dapat memeriksanya terlebih dahulu.', 'Hebat! Memberikan tenggat waktu yang lebih awal agar atasan bisa me-review adalah standar kerja terbaik di Jepang.'],
                        ['Teineigo (Standar)', 'はい、3時までには終わらせます。', 'Hai, sanji made ni wa owarasemasu.', 'Ya, akan saya selesaikan sebelum jam 3.', 'Baik, namun mepet jam rapat tidak memberi waktu atasan mengecek.'],
                        ['Kasual (Kurang Tepat)', 'たぶん間に合うんじゃないかな。', 'Tabun maniau njanai kana.', 'Mungkin sempat kali ya.', 'Atasan Jepang benci perkiraan yang tidak pasti ("tabun").']
                    ),
                    $turn('Atasan (佐藤課長)', '分かりました。一人では大変だったら、田中さんに手伝ってもらってください。', 'Wakarimashita. Hitori dewa taihen dattara, Tanaka-san ni tetsudatte moratte kudasai.', 'Mengerti. Kalau berat sendirian, minta tolong Tanaka untuk membantu.',
                        ['Keigo (Tepat)', 'お気遣いありがとうございます。必要に応じて田中さんにも相談させていただきます。', 'Okizukai arigatou gozaimasu. Hitsuyou ni oujite Tanaka-san ni mo soudan sasete itadakimasu.', 'Terima kasih atas perhatiannya. Jika diperlukan, saya akan berkonsultasi dengan Tanaka.', 'Sopan dan menghargai perhatian atasan.'],
                        ['Teineigo (Standar)', 'ありがとうございます。助かります。', 'Arigatou gozaimasu. Tasukarimasu.', 'Terima kasih. Itu sangat membantu.', 'Sopan dan natural.'],
                        ['Kasual (Kurang Tepat)', 'いや、一人で平気だからいいよ。', 'Iya, hitori de heiki dakara ii yo.', 'Nggak usah, sendirian juga beres kok.', 'Terlalu kasual.']
                    ),
                    $turn('Atasan (佐藤課長)', 'では、2時にまた報告をお願いしますね。', 'Dewa, niji ni mata houkoku o onegaishimasu ne.', 'Baiklah, jam 2 nanti tolong lapor lagi ya.',
                        ['Keigo (Tepat)', '承知いたしました。2時になりましたらご報告に伺います。', 'Shouchi itashimashita. Niji ni narimashitara go-houkoku ni ukagaimasu.', 'Baik, saya mengerti. Pada pukul 2 saya akan datang melapor.', 'Mantap! Memakai "Shouchi itashimashita" dan "ukagaimasu" sangat tepat.'],
                        ['Teineigo (Standar)', 'はい、分かりました。2時に報告します。', 'Hai, wakarimashita. Niji ni houkoku shimasu.', 'Ya, mengerti. Jam 2 saya lapor.', 'Aman dan sopan.'],
                        ['Kasual (Kurang Tepat)', '了解！またあとでね。', 'Ryoukai! Mata ato de ne.', 'Oke! Sampai nanti ya.', '"Ryoukai" tidak boleh dipakai ke atasan!']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-izin-sakit-absen',
                'kategori' => 'harian',
                'judul' => 'Kerja: Menelepon Kantor Saat Izin Sakit',
                'deskripsi' => 'Cara menelepon atasan di pagi hari saat demam/sakit sehingga tidak bisa masuk kerja.',
                'level' => 'N4',
                'dialog_tree' => [
                    $turn('Atasan (高橋さん)', 'はい、総務部の高橋です。', 'Hai, soumubu no Takahashi desu.', 'Halo, bagian umum dengan Takahashi.',
                        ['Keigo (Tepat)', 'おはようございます。イフサンと申します。朝早くから申し訳ございません。今お時間よろしいでしょうか。', 'Ohayou gozaimasu. Ifusan to moushimasu. Asa hayaku kara moushiwake gozaimasen. Ima ojikan yoroshii deshou ka.', 'Selamat pagi. Saya Ihsan. Mohon maaf menelepon pagi-pagi. Apakah Anda ada waktu sebentar?', 'Sangat sopan! Selalu sebutkan nama sendiri dan minta maaf menelepon pagi sebelum masuk ke inti izin.'],
                        ['Teineigo (Standar)', 'おはようございます、イフサンです。すみません、今話せますか。', 'Ohayou gozaimasu, Ifusan desu. Sumimasen, ima hanasemasu ka.', 'Selamat pagi, saya Ihsan. Maaf, bisakah bicara sekarang?', 'Cukup sopan untuk level dasar.'],
                        ['Kasual (Kurang Tepat)', 'あ、俺、イフサン。今日休みたいんだけど。', 'A, ore, Ifusan. Kyou yasumitai nda kedo.', 'Eh, aku Ihsan. Hari ini mau libur nih.', 'Sangat tidak sopan!']
                    ),
                    $turn('Atasan (高橋さん)', 'はい、大丈夫ですよ。どうしましたか。', 'Hai, daijoubu desu yo. Dou shimashita ka.', 'Ya, tidak apa-apa. Ada apa?',
                        ['Keigo (Tepat)', '誠に恐れ入りますが、昨夜から38度の熱がございまして、本日お休みをいただきたいのですが、よろしいでしょうか。', 'Makoto ni osoreirimasu ga, sakuya kara sanjuuhachido no netsu ga gozaimashite, honjitsu oyasumi o itadakitai no desu ga, yoroshii deshou ka.', 'Mohon maaf sebesar-besarnya, sejak semalam saya demam 38 derajat, bolehkah saya meminta izin libur hari ini?', 'Sempurna! Menjelaskan gejala spesifik dan meminta izin secara halus ("oyasumi o itadakitai").'],
                        ['Teineigo (Standar)', '熱があるので、今日会社を休んでもいいですか。', 'Netsu ga aru node, kyou kaisha o yasunde mo ii desu ka.', 'Karena demam, bolehkah saya libur kerja hari ini?', 'Cukup jelas, meski kurang bernuansa memohon maaf atas ketidaknyamanan tim.'],
                        ['Kasual (Kurang Tepat)', '熱出たから今日行けないや。', 'Netsu deta kara kyou ikenai ya.', 'Demam nih jadi hari ini nggak bisa masuk.', 'Tidak sopan dan terkesan memaksa sepihak.']
                    ),
                    $turn('Atasan (高橋さん)', 'それは大変ですね。病院へ行ってゆっくり休んでください。引き継ぎは大丈夫ですか。', 'Sore wa taihen desu ne. Byouin e itte yukkuri yasunde kudasai. Hikitsugi wa daijoubu desu ka.', 'Kasihan sekali. Pergilah ke rumah sakit dan istirahat. Apakah serah terima tugas aman?',
                        ['Keigo (Tepat)', 'ありがとうございます。本日の急ぎの件につきましては、チャットで鈴木さんに共有いたしました。', 'Arigatou gozaimasu. Honjitsu no isogi no ken ni tsukimashite wa, chatto de Suzuki-san ni kyouyuu itashimashita.', 'Terima kasih. Mengenai tugas mendesak hari ini, sudah saya bagikan melalui chat kepada Suzuki.', 'Luar biasa! Mengatur serah terima (hikitsugi) meski sedang sakit menunjukkan tanggung jawab tinggi.'],
                        ['Teineigo (Standar)', 'すみません、今日の仕事はメールで送ります。', 'Sumimasen, kyou no shigoto wa meeru de okurimasu.', 'Maaf, pekerjaan hari ini akan saya kirim lewat email.', 'Cukup baik.'],
                        ['Kasual (Kurang Tepat)', '明日に回してもいいよね？', 'Ashita ni mawashite mo ii yo ne?', 'Bisa digeser besok aja kan?', 'Tidak bertanggung jawab jika ada tugas mendesak.']
                    ),
                    $turn('Atasan (高橋さん)', '分かりました。お大事にしてください。', 'Wakarimashita. Odaiji ni shite kudasai.', 'Mengerti. Semoga lekas sembuh.',
                        ['Keigo (Tepat)', 'ご迷惑をおかけして申し訳ございません。明日は出社できるよう療養いたします。失礼いたします。', 'Go-meiwaku o okake shite moushiwake gozaimasen. Ashita wa shussha dekiru you ryouyou itashimasu. Shitsurei itashimasu.', 'Mohon maaf telah merepotkan. Saya akan beristirahat agar besok bisa masuk kerja. Permisi.', 'Penutup telepon izin sakit yang paling sesuai etika Jepang.'],
                        ['Teineigo (Standar)', 'ありがとうございます。すみませんでした。失礼します。', 'Arigatou gozaimasu. Sumimasen deshita. Shitsurei shimasu.', 'Terima kasih. Maaf merepotkan. Permisi.', 'Cukup sopan.'],
                        ['Kasual (Kurang Tepat)', 'じゃあね、おやすみ！', 'Jaa ne, oyasumi!', 'Dadah, selamat istirahat!', 'Tidak pantas untuk telepon kantor.']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-klinik-dokter',
                'kategori' => 'harian',
                'judul' => 'Harian: Reservasi & Konsultasi di Klinik Dokter',
                'deskripsi' => 'Menjelaskan gejala sakit di meja resepsionis dan ruang periksa dokter dalam bahasa Jepang.',
                'level' => 'N4',
                'dialog_tree' => [
                    $turn('Resepsionis Klinik (受付)', 'こんにちは。本日はどうなさいましたか。保険証はお持ちですか。', 'Konnichiwa. Honjitsu wa dou nasaimashita ka. Hokenshou wa omochi desu ka.', 'Halo. Ada keluhan apa hari ini? Apakah membawa kartu asuransi kesehatan?',
                        ['Sopan (Tepat)', 'こんにちは。昨日から喉が痛くて熱もあります。はい、保険証はこちらです。', 'Konnichiwa. Kinou kara nodo ga itakute netsu mo arimasu. Hai, hokenshou wa kochira desu.', 'Halo. Sejak kemarin tenggorokan saya sakit dan juga demam. Ya, ini kartu asuransi saya.', 'Jelas, lengkap, dan sopan!'],
                        ['Standar', '喉が痛いです。保険証あります。', 'Nodo ga itai desu. Hokenshou arimasu.', 'Tenggorokan sakit. Kartu asuransi ada.', 'Singkat namun masih bisa dipahami.'],
                        ['Kasual (Kurang Tepat)', '具合悪い。これ保険証ね。', 'Guai warui. Kore hokenshou ne.', 'Nggak enak badan. Nih kartunya.', 'Terlalu kasar kepada staf medis.']
                    ),
                    $turn('Dokter (医師)', 'いつ頃から症状が出ましたか。アレルギーや飲んでいる薬はありますか。', 'Itsugoro kara shoujou ga demashita ka. Arerugii ya nonde iru kusuri wa arimasu ka.', 'Sejak kapan gejalanya muncul? Apakah ada alergi atau obat yang sedang diminum?',
                        ['Sopan (Tepat)', '昨日の夜からです。薬のアレルギーはありませんが、市販の風邪薬を一度飲みました。', 'Kinou no yoru kara desu. Kusuri no arerugii wa arimasen ga, shihan no kazegusuri o ichido nomimashita.', 'Sejak tadi malam. Saya tidak punya alergi obat, namun sempat minum obat flu bebas sekali.', 'Sangat informatif bagi dokter untuk menentukan resep yang aman!'],
                        ['Standar)', '昨日からです。アレルギーはありません。', 'Kinou kara desu. Arerugii wa arimasen.', 'Sejak kemarin. Tidak ada alergi.', 'Cukup jelas.'],
                        ['Kasual (Kurang Tepat)', '忘れたけど、昨日からだよ。', 'Wasureta kedo, kinou kara da yo.', 'Lupa sih, tapi sejak kemarin.', 'Kurang sopan kepada dokter.']
                    ),
                    $turn('Dokter (医師)', '喉が赤いですね。お薬を3日分出しますので、食後に飲んでください。', 'Nodo ga akai desu ne. Okusuri o mikkabun dashimasu node, shokugo ni nonde kudasai.', 'Tenggorokan Anda merah ya. Saya resepkan obat untuk 3 hari, silakan diminum setelah makan.',
                        ['Sopan (Tepat)', '分かりました。ありがとうございます。仕事に行っても大丈夫でしょうか。', 'Wakarimashita. Arigatou gozaimasu. Shigoto ni ittemo daijoubu deshou ka.', 'Baik, terima kasih. Apakah saya boleh tetap pergi bekerja?', 'Bagus! Memastikan saran medis terkait aktivitas kerja.'],
                        ['Standar', 'はい、分かりました。ありがとうございます。', 'Hai, wakarimashita. Arigatou gozaimasu.', 'Ya, mengerti. Terima kasih.', 'Sopan dan baik.'],
                        ['Kasual (Kurang Tepat)', 'はーい、もらっとくね。', 'Haai, morattoku ne.', 'Oke deh, kuambil ya.', 'Terlalu santai.']
                    ),
                    $turn('Apoteker (薬剤師)', 'こちらのお薬は眠くなることがありますので、運転は控えてください。', 'Kochira no okusuri wa nemuku naru koto ga arimasu node, unten wa hikaete kudasai.', 'Obat ini bisa menyebabkan kantuk, jadi harap hindari mengemudi.',
                        ['Sopan (Tepat)', '承知いたしました。気をつけます。丁寧なご説明をありがとうございました。', 'Shouchi itashimashita. Ki o tsukemasu. Teinei na go-setsumei o arigatou gozaimasu.', 'Baik, saya mengerti. Saya akan berhati-hati. Terima kasih atas penjelasan yang teliti.', 'Sangat sopan!'],
                        ['Standar', '分かりました。気をつけます。ありがとうございます。', 'Wakarimashita. Ki o tsukemasu. Arigatou gozaimasu.', 'Mengerti. Saya akan hati-hati. Terima kasih.', 'Sudah sopan dan tepat.'],
                        ['Kasual (Kurang Tepat)', '大丈夫、寝ないから。', 'Daijoubu, nenai kara.', 'Aman kok, nggak bakal ketiduran.', 'Mengabaikan peringatan medis dan kurang sopan.']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-bank-buka-rekening',
                'kategori' => 'harian',
                'judul' => 'Harian: Membuka Rekening Bank di Jepang',
                'deskripsi' => 'Percakapan di loket bank Jepang untuk membuka rekening gaji dengan Residence Card (Zairyu Card).',
                'level' => 'N3',
                'dialog_tree' => [
                    $turn('Petugas Bank (行員)', 'いらっしゃいませ。本日はどのようなご用件でしょうか。', 'Irasshaimase. Honjitsu wa dono you na go-youken deshou ka.', 'Selamat datang. Ada keperluan apa hari ini?',
                        ['Sopan (Tepat)', '新しく口座を開設したいのですが、手続きをお願いできますでしょうか。', 'Atarashiku kouza o kaisetsu shitai no desu ga, tetsuzuki o onegai dekimasu deshou ka.', 'Saya ingin membuka rekening baru, bisakah saya meminta prosedurnya?', 'Istilah "kouza o kaisetsu suru" sangat tepat untuk pembukaan rekening bank.'],
                        ['Standar', '新しい銀行の口座を作りたいです。', 'Atarashii ginkou no kouza o tsukuritai desu.', 'Saya ingin membuat rekening bank baru.', 'Cukup jelas dan sopan.'],
                        ['Kasual (Kurang Tepat)', '口座作りたいんだけど。', 'Kouza tsukuritai nda kedo.', 'Mau bikin rekening nih.', 'Terlalu kasual untuk transaksi perbankan.']
                    ),
                    $turn('Petugas Bank (行員)', 'かしこまりました。在留カードと、お勤め先の情報が分かる書類はお持ちですか。', 'Kashikomarimashita. Zairyuu kaado to, otsutomesaki no jouhou ga wakaru shorui wa omochi desu ka.', 'Baik. Apakah Anda membawa Kartu Izin Tinggal dan dokumen keterangan tempat kerja?',
                        ['Sopan (Tepat)', 'はい、在留カードと雇用契約書を持参いたしました。こちらになります。', 'Hai, zairyuu kaado to koyou keiyakusho o jisan itashimashita. Kochira ni narimasu.', 'Ya, saya membawa Zairyu Card dan kontrak kerja. Ini dokumennya.', 'Hebat! Menyebutkan "koyou keiyakusho" (kontrak kerja) dan "jisan itashimashita".'],
                        ['Standar', 'はい、持っています。これです。', 'Hai, motte imasu. Kore desu.', 'Ya, saya bawa. Ini.', 'Cukup jelas, gunakan "kochira desu" alih-alih "kore desu".'],
                        ['Kasual (Kurang Tepat)', 'カードだけしかないよ。', 'Kaado dake shika nai yo.', 'Cuma ada kartu doang nih.', 'Dokumen tidak lengkap dan bahasa kasar.']
                    ),
                    $turn('Petugas Bank (行員)', 'ありがとうございます。キャッシュカードは約1週間後にご自宅へ郵送されます。', 'Arigatou gozaimasu. Kyasshu kaado wa yaku isshuukan go ni go-jitaku e yuusou saremasu.', 'Terima kasih. Kartu ATM akan dikirim ke rumah Anda sekitar 1 minggu lagi.',
                        ['Sopan (Tepat)', '承知いたしました。受け取りには本人確認が必要でしょうか。', 'Shouchi itashimashita. Uketori ni wa honnin kakunin ga hitsuyou deshou ka.', 'Baik, saya mengerti. Apakah saat menerima perlu verifikasi identitas?', 'Pertanyaan cerdas karena surat tercatat bank Jepang (Kan\'i Kakitome) memerlukan tanda tangan/ID.'],
                        ['Standar', '分かりました。よろしくお願いします。', 'Wakarimashita. Yoroshiku onegaishimasu.', 'Mengerti. Mohon bantuannya.', 'Cukup baik.'],
                        ['Kasual (Kurang Tepat)', '今日もらえないの？遅いなあ。', 'Kyou moraenai no? Osoi naa.', 'Nggak bisa dapat hari ini? Lama amat.', 'Tidak sopan.']
                    ),
                    $turn('Petugas Bank (行員)', 'はい、配達員に在留カードをご提示ください。他にご質問はありますか。', 'Hai, haitatsuin ni zairyuu kaado o go-teiji kudasai. Hoka ni go-shitsumon wa arimasu ka.', 'Ya, tunjukkan Zairyu Card ke kurir. Ada pertanyaan lain?',
                        ['Sopan (Tepat)', 'いいえ、よく分かりました。お手数をおかけし、ありがとうございました。', 'Iie, yoku wakarimashita. Otesuu o okake shi, arigatou gozaimasu.', 'Tidak, sudah sangat jelas. Terima kasih atas bantuan Anda.', 'Sangat sopan!'],
                        ['Standar', 'いいえ、大丈夫です。ありがとうございました。', 'Iie, daijoubu desu. Arigatou gozaimasu.', 'Tidak, sudah cukup. Terima kasih.', 'Sopan dan wajar.'],
                        ['Kasual (Kurang Tepat)', 'ないよ、バイバイ。', 'Nai yo, baibai.', 'Nggak ada, dadah.', 'Tidak pantas.']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-stasiun-tiket-tersesat',
                'kategori' => 'harian',
                'judul' => 'Harian: Bertanya Arah & Kereta di Stasiun Besar',
                'deskripsi' => 'Bertanya peron kereta, transfer jalur, dan isi ulang kartu IC (Suica/Pasmo) kepada petugas stasiun.',
                'level' => 'N5',
                'dialog_tree' => [
                    $turn('Petugas Stasiun (駅員)', 'はい、どうなさいましたか。', 'Hai, dou nasaimashita ka.', 'Ya, ada yang bisa dibantu?',
                        ['Sopan (Tepat)', 'すみません、新宿へ行く電車は何番線ですか。', 'Sumimasen, Shinjuku e iku densha wa nanbansen desu ka.', 'Permisi, kereta yang menuju Shinjuku ada di peron nomor berapa?', 'Sopan dan sangat tepat!'],
                        ['Standar', '新宿に行きたいんですが、どこですか。', 'Shinjuku ni ikitai ndesu ga, doko desu ka.', 'Saya mau ke Shinjuku, di sebelah mana ya?', 'Cukup jelas, meski menanyakan "nanbansen" lebih spesifik.'],
                        ['Kasual (Kurang Tepat)', '新宿の電車どれ？', 'Shinjuku no densha dore?', 'Kereta ke Shinjuku yang mana?', 'Terlalu kasual kepada petugas.']
                    ),
                    $turn('Petugas Stasiun (駅員)', '3番線です。ただし、快速に乗ると通り過ぎてしまいますから、各駅停車に乗ってください。', 'Sanbansen desu. Tadashi, kaisoku ni noru to toorisugite shimaimasu kara, kakueki teisha ni notte kudasai.', 'Peron 3. Namun kalau naik kereta ekspres (Kaisoku) akan terlewat, jadi naiklah kereta lokal (Kakueki Teisha).',
                        ['Sopan (Tepat)', '分かりました！各駅停車ですね。あと何分くらいで来ますか。', 'Wakarimashita! Kakueki teisha desu ne. Ato nanpun kurai de kimasu ka.', 'Mengerti! Kereta lokal ya. Kira-kira datang berapa menit lagi?', 'Respons yang sangat baik dan memastikan jadwal.'],
                        ['Standar', 'はい、分かりました。気をつけます。', 'Hai, wakarimashita. Ki o tsukemasu.', 'Ya, mengerti. Saya akan hati-hati.', 'Sopan dan jelas.'],
                        ['Kasual (Kurang Tepat)', 'えー、ややこしいなあ。', 'Ee, yayakoshii naa.', 'Yah, ribet banget sih.', 'Mengeluh tidak sopan.']
                    ),
                    $turn('Petugas Stasiun (駅員)', 'あと3分で来ますよ。ICカードの残高は足りていますか。', 'Ato sanpun de kimasu yo. IC kaado no zandaka wa tarite imasu ka.', 'Datang 3 menit lagi. Apakah saldo kartu IC Anda cukup?',
                        ['Sopan (Tepat)', 'ありがとうございます。少し足りないかもしれませんので、あちらの精算機でチャージします。', 'Arigatou gozaimasu. Sukoshi tarinai kamoshiremasen node, achira no seisanki de chaaji shimasu.', 'Terima kasih. Mungkin agak kurang, jadi saya isi saldo di mesin sebelah sana.', 'Hebat! Mengetahui istilah "chaaji" (isi ulang) dan "seisanki".'],
                        ['Standar', 'はい、大丈夫です。確認しました。', 'Hai, daijoubu desu. Kakunin shimashita.', 'Ya, cukup. Sudah saya cek.', 'Baik dan jelas.'],
                        ['Kasual (Kurang Tepat)', 'さあ、どうかな。', 'Saa, dou kana.', 'Entahlah, cukup nggak ya.', 'Terlalu acuh.']
                    ),
                    $turn('Petugas Stasiun (駅員)', '気をつけて行ってらっしゃいませ。', 'Ki o tsukete itterasshaimase.', 'Hati-hati di jalan.',
                        ['Sopan (Tepat)', 'ご親切にありがとうございました。助かりました。', 'Go-shinsetsu ni arigatou gozaimasu. Tasukarimashita.', 'Terima kasih atas kebaikan Anda. Sangat membantu.', 'Sopan dan ramah!'],
                        ['Standar', 'ありがとうございました。', 'Arigatou gozaimasu.', 'Terima kasih.', 'Aman dan sopan.'],
                        ['Kasual (Kurang Tepat)', 'サンキュー！', 'Sankyuu!', 'Makasih!', 'Kurang sopan di situasi formal.']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-konbini-belanja',
                'kategori' => 'harian',
                'judul' => 'Harian: Belanja, Bayar & Kirim Paket di Konbini',
                'deskripsi' => 'Percakapan praktis di minimarket Jepang: memanaskan bento, kantong plastik, dan metode pembayaran.',
                'level' => 'N5',
                'dialog_tree' => [
                    $turn('Kasir Konbini (店員)', 'いらっしゃいませ。お弁当は温めますか。', 'Irasshaimase. Obentou wa atatamemasu ka.', 'Selamat datang. Apakah bentonya mau dihangatkan?',
                        ['Sopan (Tepat)', 'はい、お願いします。', 'Hai, onegaishimasu.', 'Ya, tolong hangatkan.', 'Singkat, natural, dan sopan!'],
                        ['Standar', 'はい、温めてください。', 'Hai, atatamete kudasai.', 'Ya, tolong hangatkan.', 'Jelas dan sopan.'],
                        ['Kasual (Kurang Tepat)', 'うん、温めて。', 'Un, atatamete.', 'Iya, angetin.', 'Terlalu kasual kepada orang yang belum dikenal.']
                    ),
                    $turn('Kasir Konbini (店員)', 'レジ袋はご利用になりますか。', 'Rejibukuro wa goriyou ni narimasu ka.', 'Apakah Anda memerlukan kantong plastik?',
                        ['Sopan (Tepat)', 'いいえ、マイバッグがありますので大丈夫です。', 'Iie, maibaggu ga arimasu node daijoubu desu.', 'Tidak, saya punya tas belanja sendiri jadi tidak perlu.', 'Sangat natural dan ramah lingkungan!'],
                        ['Standar', 'はい、1枚お願いします。', 'Hai, ichimai onegaishimasu.', 'Ya, tolong satu lembar.', 'Sopan dan jelas.'],
                        ['Kasual (Kurang Tepat)', 'いらない。', 'Iranai.', 'Nggak butuh.', 'Terlalu ketus! Gunakan "Kekkou desu" atau "Daijoubu desu".']
                    ),
                    $turn('Kasir Konbini (店員)', 'お箸はお付けしますか。お支払いはいかがなさいますか。', 'Ohashi wa otsuke shimasu ka. Oshiharai wa ikaga nasaimasu ka.', 'Apakah perlu sumpit? Pembayarannya menggunakan apa?',
                        ['Sopan (Tepat)', 'お箸を1膳お願いします。支払いはSuica（スイカ）でお願いします。', 'Ohashi o ichizen onegaishimasu. Shiharai wa Suica de onegaishimasu.', 'Tolong satu pasang sumpit. Pembayarannya pakai Suica.', 'Sempurna! Menggunakan satuan sumpit "ichizen" dan menjawab kedua pertanyaan dengan rapi.'],
                        ['Standar', 'はい、お願いします。カードで払います。', 'Hai, onegaishimasu. Kaado de haraimasu.', 'Ya, tolong. Bayar pakai kartu.', 'Cukup jelas.'],
                        ['Kasual (Kurang Tepat)', '現金。', 'Genkin.', 'Tunai.', 'Terlalu pendek tanpa "de onegaishimasu".']
                    ),
                    $turn('Kasir Konbini (店員)', 'ありがとうございました。またお越しくださいませ。', 'Arigatou gozaimasu. Mata okoshi kudasaimase.', 'Terima kasih. Silakan datang kembali.',
                        ['Sopan (Tepat)', 'どうもありがとうございました。', 'Doumo arigatou gozaimasu.', 'Terima kasih banyak.', 'Sopan dan ramah.'],
                        ['Standar', 'ありがとうございます。', 'Arigatou gozaimasu.', 'Terima kasih.', 'Baik.'],
                        ['Kasual (Kurang Tepat)', '(Diam saja sambil pergi)', '(Mugon)', '(Pergi tanpa bicara)', 'Mengucapkan "arigatou" ringan atau mengangguk kecil lebih ramah di Jepang.']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-kantor-pos-kirim-paket',
                'kategori' => 'harian',
                'judul' => 'Harian: Mengirim Paket & Surat di Kantor Pos',
                'deskripsi' => 'Percakapan mengirim paket internasional (EMS) atau paket domestik (Yu-Pack) dan memilih asuransi.',
                'level' => 'N4',
                'dialog_tree' => [
                    $turn('Petugas Pos (郵便局員)', 'いらっしゃいませ。どのようなご用件ですか。', 'Irasshaimase. Dono you na go-youken desu ka.', 'Selamat datang. Ada keperluan apa?',
                        ['Sopan (Tepat)', 'この荷物をインドネシアまで送りたいのですが、EMSでお願いできますか。', 'Kono nimotsu o Indoneshia made okuritai no desu ga, EMS de onegai dekimasu ka.', 'Saya ingin mengirim paket ini ke Indonesia, apakah bisa dengan EMS?', 'Jelas, spesifik, dan sopan!'],
                        ['Standar', 'インドネシアに荷物を送りたいです。', 'Indoneshia ni nimotsu o okuritai desu.', 'Saya ingin kirim paket ke Indonesia.', 'Cukup baik.'],
                        ['Kasual (Kurang Tepat)', 'これ、インドネシアに送って。', 'Kore, Indoneshia ni okutte.', 'Ini, kirimin ke Indonesia.', 'Terlalu memerintah dan kasual.']
                    ),
                    $turn('Petugas Pos (郵便局員)', 'はい、可能です。中身は何が入っていますか。壊れ物はありますか。', 'Hai, kanou desu. Nakami wa nani ga haitte imasu ka. Kowaremono wa arimasu ka.', 'Ya, bisa. Isinya apa saja? Apakah ada barang mudah pecah?',
                        ['Sopan (Tepat)', '服とお菓子が入っています。壊れ物や危険物は入っていません。', 'Fuku to okashi ga haitte imasu. Kowaremono ya kikenbutsu wa haitte imasen.', 'Isinya pakaian dan makanan ringan. Tidak ada barang mudah pecah atau berbahaya.', 'Tepat! Pos Jepang sangat ketat soal barang terlarang/baterai lithium.'],
                        ['Standar', '服だけです。大丈夫です。', 'Fuku dake desu. Daijoubu desu.', 'Hanya baju. Aman.', 'Cukup baik.'],
                        ['Kasual (Kurang Tepat)', 'いろいろ入ってるから見てみて。', 'Iroiro haitteru kara mite mite.', 'Isinya macam-macam, lihat aja sendiri.', 'Tidak kooperatif.']
                    ),
                    $turn('Petugas Pos (郵便局員)', '航空便と船便がありますが、どちらになさいますか。', 'Koukuubin to funabin ga arimasu ga, dochira ni nasaimasu ka.', 'Ada pos udara dan pos laut, Anda pilih yang mana?',
                        ['Sopan (Tepat)', '少し早く着く航空便でお願いします。何日くらいかかりますか。', 'Sukoshi hayaku tsuku koukuubin de onegaishimasu. Nannichi kurai kakarimasu ka.', 'Tolong pakai pos udara yang lebih cepat. Kira-kira butuh berapa hari?', 'Sangat baik!'],
                        ['Standar', '安い方の船便でお願いします。', 'Yasui hou no funabin de onegaishimasu.', 'Tolong pos laut yang lebih murah.', 'Jelas dan sopan.'],
                        ['Kasual (Kurang Tepat)', '一番早いのでいいよ。', 'Ichiban hayai node ii yo.', 'Yang paling cepat aja deh.', 'Kurang sopan.']
                    ),
                    $turn('Petugas Pos (郵便局員)', '1週間ほどで届きます。料金は4,500円になります。', 'Isshuukan hodo de todokimasu. Ryoukin wa yonsen-gohyakuen ni narimasu.', 'Tiba dalam sekitar 1 minggu. Biayanya 4.500 yen.',
                        ['Sopan (Tepat)', '承知しました。こちらでお願いいたします。ありがとうございました。', 'Shouchi shimashita. Kochira de onegai itashimasu. Arigatou gozaimasu.', 'Baik, ini uangnya. Terima kasih.', 'Sangat sopan!'],
                        ['Standar', 'はい、お願いします。ありがとうございます。', 'Hai, onegaishimasu. Arigatou gozaimasu.', 'Ya, silakan. Terima kasih.', 'Cukup baik.'],
                        ['Kasual (Kurang Tepat)', '結構高いんだね。ほら、お金。', 'Kekkou takai nda ne. Hora, okane.', 'Lumayan mahal ya. Nih uangnya.', 'Komentar dan cara memberi uang kurang sopan.']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-apartemen-keluhan-tetangga',
                'kategori' => 'harian',
                'judul' => 'Harian: Melapor Kerusakan ke Agen Properti (Kanri-gaisha)',
                'deskripsi' => 'Menghubungi pengelola apartemen saat AC rusak atau air bocor di apato.',
                'level' => 'N3',
                'dialog_tree' => [
                    $turn('Pengelola Apato (管理会社)', 'お電話ありがとうございます。さくら不動産管理部です。', 'Odenwa arigatou gozaimasu. Sakura Fudousan kanribu desu.', 'Terima kasih telah menelepon. Bagian Pengelolaan Properti Sakura.',
                        ['Keigo (Tepat)', 'お忙しいところ失礼いたします。メゾン桜203号室に住んでいるイフサンと申します。', 'Oisogashii tokoro shitsurei itashimasu. Mezon Sakura niimarusangoushitsu ni sunde iru Ifusan to moushimasu.', 'Permisi mengganggu kesibukan Anda. Saya Ihsan yang tinggal di Maison Sakura kamar 203.', 'Sempurna! Langsung menyebut nama gedung dan nomor kamar sangat membantu pengelola.'],
                        ['Teineigo (Standar)', 'こんにちは、203号室のイフサンです。ちょっとお願いがあります。', 'Konnichiwa, niimarusangoushitsu no Ifusan desu. Chotto onegai ga arimasu.', 'Halo, saya Ihsan kamar 203. Ada sedikit permintaan.', 'Cukup baik, meski jangan lupa sebut nama gedung jika mereka mengelola banyak apartemen.'],
                        ['Kasual (Kurang Tepat)', 'もしもし、部屋のエアコン壊れたんだけど！', 'Moshimoshi, heya no eakon kowareta nda kedo!', 'Halo, AC kamarku rusak nih!', 'Tidak menyebut identitas dan bernada marah.']
                    ),
                    $turn('Pengelola Apato (管理会社)', 'いつもお世話になっております。どのような状況でしょうか。', 'Itsumo osewa ni natte orimasu. Dono you na joukyou deshou ka.', 'Terima kasih selalu. Bagaimana kondisinya?',
                        ['Keigo (Tepat)', '昨晩からエアコンの電源が入らなくなり、エラーコードが表示されております。修理の手配をお願いできますでしょうか。', 'Sakuban kara eakon no dengen ga hairanaku nari, eraa koodo ga hyouji sarete orimasu. Shuuri no tehai o onegai dekimasu deshou ka.', 'Sejak tadi malam AC tidak bisa menyala dan muncul kode error. Bisakah saya minta pengaturan perbaikan?', 'Sangat jelas! Menyebut kode error membantu teknisi datang dengan suku cadang yang tepat.'],
                        ['Teineigo (Standar)', 'エアコンが動かなくなりました。見に来てもらえますか。', 'Eakon ga ugokanakunari mashita. Mi ni kite moraemasu ka.', 'AC-nya tidak bergerak lagi. Bisa datang melihat?', 'Cukup jelas.'],
                        ['Kasual (Kurang Tepat)', 'とにかく涼しくならないから早く直して。', 'Tonikaku suzushiku naranai kara hayaku naoshite.', 'Pokoknya nggak dingin nih, cepetan perbaiki.', 'Terlalu memaksa dan tidak memberi detail masalah.']
                    ),
                    $turn('Pengelola Apato (管理会社)', '明日の午前10時に業者を向かわせますが、ご在宅でしょうか。', 'Ashita no gozen juuji ni gyousha o mukawasemasu ga, go-zaitaku deshou ka.', 'Besok jam 10 pagi kami kirim teknisi, apakah Anda ada di rumah?',
                        ['Keigo (Tepat)', 'はい、午前10時でしたら在宅しております。どうぞよろしくお願いいたします。', 'Hai, gozen juuji deshitara zaitaku shite orimasu. Douzo yoroshiku onegai itashimasu.', 'Ya, kalau jam 10 pagi saya berada di rumah. Mohon bantuannya.', 'Tepat dan sopan!'],
                        ['Teineigo (Standar)', 'はい、明日の10時は家にいます。お願いします。', 'Hai, ashita no juuji wa ie ni imasu. Onegaishimasu.', 'Ya, besok jam 10 saya di rumah. Tolong ya.', 'Aman dan jelas.'],
                        ['Kasual (Kurang Tepat)', '仕事だからいないよ。勝手に入っていいよ。', 'Shigoto dakara inai yo. Katte ni haitte ii yo.', 'Lagi kerja jadi nggak ada. Masuk aja sendiri.', 'Di Jepang teknisi tidak boleh masuk seenaknya tanpa izin tertulis/prosedur resmi.']
                    ),
                    $turn('Pengelola Apato (管理会社)', '承知いたしました。それでは明日よろしくお願いいたします。', 'Shouchi itashimashita. Soredewa ashita yoroshiku onegai itashimasu.', 'Baik, kalau begitu sampai besok.',
                        ['Keigo (Tepat)', 'ご対応いただき誠にありがとうございます。失礼いたします。', 'Go-taiou itadaki makoto ni arigatou gozaimasu. Shitsurei itashimasu.', 'Terima kasih banyak atas penanganannya. Permisi.', 'Sangat sopan!'],
                        ['Teineigo (Standar)', 'ありがとうございました。失礼します。', 'Arigatou gozaimasu. Shitsurei shimasu.', 'Terima kasih. Permisi.', 'Baik.'],
                        ['Kasual (Kurang Tepat)', 'よろしくね、じゃあね。', 'Yoroshiku ne, jaa ne.', 'Tolong ya, dadah.', 'Tidak pantas untuk telepon resmi.']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-bisnis-telepon-klien',
                'kategori' => 'harian',
                'judul' => 'Kerja Bisnis: Menerima Telepon Klien (Denwa Oushitsu)',
                'deskripsi' => 'Etika menerima telepon masuk dari mitra bisnis luar saat atasan sedang tidak berada di tempat.',
                'level' => 'N2',
                'dialog_tree' => [
                    $turn('Klien (ABC株式会社・鈴木)', 'お世話になっております。ABC株式会社の鈴木と申します。佐藤様はいらっしゃいますでしょうか。', 'Osewa ni natte orimasu. ABC Kabushikigaisha no Suzuki to moushimasu. Satou-sama wa irasshaimasu deshou ka.', 'Terima kasih atas kerja samanya. Saya Suzuki dari PT ABC. Apakah Bapak Sato ada di tempat?',
                        ['Keigo (Tepat)', 'いつもお世話になっております。申し訳ございません、佐藤は只今席を外しております。', 'Itsumo osewa ni natte orimasu. Moushiwake gozaimasen, Satou wa tadaima seki o hazushite orimasu.', 'Terima kasih selalu. Mohon maaf, Sato saat ini sedang meninggalkan tempat duduknya.', 'Sempurna! Saat bicara dengan pihak luar, jangan pakai "-san" pada rekan sekantor (Satou), dan pakai "seki o hazushite orimasu".'],
                        ['Teineigo (Standar)', 'お世話になっております。佐藤さんは今ここにいません。', 'Osewa ni natte orimasu. Satou-san wa ima koko ni imasen.', 'Terima kasih. Pak Sato sekarang tidak ada di sini.', 'Perhatian: jangan menyebut "Satou-san" ke klien luar (harus tanpa -san)!'],
                        ['Kasual (Kurang Tepat)', 'あ、佐藤さん今トイレかも。ちょっと待って。', 'A, Satou-san ima toire kamo. Chotto matte.', 'Eh, Pak Sato kayaknya lagi di toilet. Tunggu bentar.', 'Kesalahan fatal etika bisnis telepon Jepang!']
                    ),
                    $turn('Klien (ABC株式会社・鈴木)', 'そうですか。では、戻り次第お電話をいただけますでしょうか。', 'Sou desu ka. Dewa, modori shidai odenwa o itadakemasu deshou ka.', 'Begitu ya. Kalau begitu, bisakah meminta beliau menelepon balik begitu kembali?',
                        ['Keigo (Tepat)', 'かしこまりました。念のため、お電話番号とご用件をお伺いしてもよろしいでしょうか。', 'Kashikomarimashita. Nen no tame, odenwa bangou to go-youken o oukagai shite mo yoroshii deshou ka.', 'Baik, saya mengerti. Untuk berjaga-jaga, bolehkah saya mencatat nomor telepon dan keperluan Anda?', 'Luar biasa! Mengonfirmasi nomor dan pesan memastikan pesan tersampaikan akurat.'],
                        ['Teineigo (Standar)', 'はい、分かりました。伝えておきます。', 'Hai, wakarimashita. Tsutaete okimasu.', 'Ya, mengerti. Akan saya sampaikan.', 'Cukup aman, meski lebih baik konfirmasi nomor telepon balik.'],
                        ['Kasual (Kurang Tepat)', 'オッケー、戻ったら言っとくね。', 'Okkee, modottara ittoku ne.', 'Oke, nanti kalau balik kubilangin.', 'Tidak profesional.']
                    ),
                    $turn('Klien (ABC株式会社・鈴木)', '電話番号は 03-1234-5678 です。明日の会議の資料についてです。', 'Denwa bangou wa zero-san no ichi-ni-san-yon no go-roku-nana-hachi desu. Ashita no kaigi no shiryou ni tsuite desu.', 'Nomor teleponnya 03-1234-5678. Mengenai dokumen rapat besok.',
                        ['Keigo (Tepat)', '復唱いたします。03-1234-5678、明日の会議の資料の件でございますね。私、イフサンが確かに承りました。', 'Fukushou itashimasu. Zero-san no ichi-ni-san-yon no go-roku-nana-hachi, ashita no kaigi no shiryou no ken de gozaimasu ne. Watakushi, Ifusan ga tashika ni uketamawarimashita.', 'Saya ulangi: 03-1234-5678 mengenai dokumen rapat besok ya. Saya, Ihsan, telah mencatatnya dengan baik.', 'Standar emas Denwa Oushitsu! Mengulang nomor (Fukushou) + menyebut nama penerima pesan.'],
                        ['Teineigo (Standar)', '03-1234-5678ですね。確かに伝えました。', 'Zero-san no ichi-ni-san-yon no go-roku-nana-hachi desu ne. Tashika ni tsutaemashita.', '03-1234-5678 ya. Saya terima pesannya.', 'Gunakan "uketamawarimashita" alih-alih "tsutaemashita" (yang artinya sudah menyampaikan).'],
                        ['Kasual (Kurang Tepat)', 'はいはい、メモしたよ。', 'Hai hai, memo shita yo.', 'Iya iya, udah dicatat.', 'Sangat tidak sopan.']
                    ),
                    $turn('Klien (ABC株式会社・鈴木)', 'よろしくお願いします。失礼いたします。', 'Yoroshiku onegaishimasu. Shitsurei itashimasu.', 'Mohon bantuannya. Permisi.',
                        ['Keigo (Tepat)', '申し訳ございませんが、お電話を切らせていただきます。失礼いたします。', 'Moushiwake gozaimasen ga, odenwa o kirasete itadakimasu. Shitsurei itashimasu.', 'Mohon maaf, izin menutup teleponnya. Permisi.', 'Etika telepon sempurna (tunggu pihak penelepon menutup dulu jika memungkinkan, lalu tutup perlahan).'],
                        ['Teineigo (Standar)', 'よろしくお願いいたします。失礼します。', 'Yoroshiku onegaishimasu. Shitsurei shimasu.', 'Mohon bantuannya. Permisi.', 'Sopan dan baik.'],
                        ['Kasual (Kurang Tepat)', 'はーい、ガチャ。', 'Haai.', 'Yaa.', 'Menutup telepon mendadak tanpa salam penutup sangat kasar.']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-nomikai-pesta-kantor',
                'kategori' => 'harian',
                'judul' => 'Kerja: Pesta Ramah Tamah Kantor (Nomikai & Budaya Minum)',
                'deskripsi' => 'Berinteraksi di acara makan bersama rekan kerja Jepang, menolak alkohol dengan sopan, dan salam penutup.',
                'level' => 'N4',
                'dialog_tree' => [
                    $turn('Senior (山本先輩)', 'イフサンさん、今日のお疲れ様会へようこそ！まずビールでいいかな？', 'Ifusan-san, kyou no otsukaresamakai e youkoso! Mazu biiru de ii kana?', 'Ihsan, selamat datang di acara makan hari ini! Pertama pesan bir dulu ya?',
                        ['Sopan (Tepat)', 'ありがとうございます！申し訳ございませんが、私はお酒が飲めませんので、ウーロン茶をお願いできますでしょうか。', 'Arigatou gozaimasu! Moushiwake gozaimasen ga, watashi wa osake ga nomemasen node, uuroncha o onegai dekimasu deshou ka.', 'Terima kasih! Mohon maaf, saya tidak bisa minum alkohol, bolehkah saya pesan teh oolong saja?', 'Sangat tepat! Menolak alkohol dengan halus dan langsung menyebut minuman pengganti tidak akan merusak suasana.'],
                        ['Standar', 'すみません、お酒は飲めないので、お茶にします。', 'Sumimasen, osake wa nomenai node, ocha ni shimasu.', 'Maaf, karena tidak bisa minum alkohol, saya pesan teh.', 'Jelas dan sopan.'],
                        ['Kasual (Kurang Tepat)', 'いや、ビールは絶対ムリ！', 'Iya, biiru wa zettai muri!', 'Nggak ah, bir pasti nggak bisa!', 'Terlalu keras nadanya; sampaikan dengan senyum dan kalimat halus.']
                    ),
                    $turn('Senior (山本先輩)', 'あ、そうなんだね、了解！では、皆さんのご健康と今後の活躍を祝して、乾杯！', 'A, sou nanda ne, ryoukai! Dewa, minasan no go-kenkou to kongo no katsuyaku o shukushite, kanpai!', 'Oh begitu, siap! Baiklah, untuk kesehatan dan kesuksesan kita semua, bersulang (Kanpai)!',
                        ['Sopan (Tepat)', '乾杯！本日はお招きいただき、本当にありがとうございます。', 'Kanpai! Honjitsu wa omaneki itadaki, hontou ni arigatou gozaimasu.', 'Kanpai! Terima kasih banyak telah mengundang saya hari ini.', 'Sempurna! Jangan minum sebelum kata "Kanpai!" diucapkan, dan pegang gelas lebih rendah saat bersulang dengan atasan.'],
                        ['Standar', '乾杯！よろしくお願いします。', 'Kanpai! Yoroshiku onegaishimasu.', 'Kanpai! Mohon kerja samanya.', 'Natural dan sopan.'],
                        ['Kasual (Kurang Tepat)', 'カンパーイ！うまい！', 'Kanpaai! Umaai!', 'Kanpai! Enak!', 'Agak terlalu berisik jika bersama manajer/direktur.']
                    ),
                    $turn('Senior (山本先輩)', '日本の職場には少し慣れましたか。分からないことがあったら何でも聞いてね。', 'Nihon no shokuba ni wa sukoshi naremashita ka. Wakaranai koto ga attara nandemo kiite ne.', 'Sudah agak terbiasa dengan tempat kerja Jepang? Kalau ada yang tidak paham tanya saja ya.',
                        ['Sopan (Tepat)', 'お陰様で少しずつ慣れてまいりました。先輩方のご指導のおかげです。', 'Okagesama de sukoshi zutsu narete mairimashita. Senpaigata no go-shidou no okage desu.', 'Berkat dukungan Anda sekalian, saya mulai terbiasa sedikit demi sedikit. Semua berkat bimbingan para senior.', 'Sangat menghargai jasa senior ("okagesama de" & "go-shidou no okage desu")!'],
                        ['Standar', 'はい、おかげさまでだいぶ慣れました。ありがとうございます。', 'Hai, okagesama de daibu naremashita. Arigatou gozaimasu.', 'Ya, berkat bantuan Anda sudah cukup terbiasa. Terima kasih.', 'Sopan dan hangat.'],
                        ['Kasual (Kurang Tepat)', 'まだまだ大変だけどね。', 'Madamada taihen da kedo ne.', 'Masih berat banget sih.', 'Bernada mengeluh saat acara ramah tamah.']
                    ),
                    $turn('Senior (山本先輩)', 'そろそろお開きの時間ですね。気をつけて帰ってください。', 'Sorosoro ohiraki no jikan desu ne. Ki o tsukete kaette kudasai.', 'Sebentar lagi waktunya bubar (ohiraki) ya. Hati-hati di jalan pulang.',
                        ['Sopan (Tepat)', '本日はとても楽しい時間をありがとうございました。お先に失礼いたします。', 'Honjitsu wa totemo tanoshii jikan o arigatou gozaimasu. Osaki ni shitsurei itashimasu.', 'Terima kasih banyak atas waktu yang menyenangkan hari ini. Saya pamit duluan.', 'Sempurna! Istilah "ohiraki" berarti acara resmi selesai.'],
                        ['Standar', 'ありがとうございました。お疲れ様でした！', 'Arigatou gozaimasu. Otsukaresama deshita!', 'Terima kasih. Terima kasih atas kerja kerasnya!', 'Sangat baik dan natural.'],
                        ['Kasual (Kurang Tepat)', 'じゃあね、また明日！', 'Jaa ne, mata ashita!', 'Dadah, sampai besok!', 'Terlalu kasual kepada senior.']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-restoran-pesan-makanan',
                'kategori' => 'harian',
                'judul' => 'Harian: Memesan Makanan & Pantangan di Restoran',
                'deskripsi' => 'Memesan menu, menanyakan bahan makanan (halal/alergi), dan membayar terpisah (Betsu-betsu) di restoran.',
                'level' => 'N5',
                'dialog_tree' => [
                    $turn('Pelayan Restoran (店員)', 'いらっしゃいませ。何名様ですか。', 'Irasshaimase. Nanmeisama desu ka.', 'Selamat datang. Untuk berapa orang?',
                        ['Sopan (Tepat)', '二人です。禁煙席をお願いします。', 'Futari desu. Kin\'enseki o onegaishimasu.', 'Dua orang. Tolong meja bebas asap rokok.', 'Jelas, sopan, dan praktis!'],
                        ['Standar', '二人です。', 'Futari desu.', 'Dua orang.', 'Sudah baik dan umum.'],
                        ['Kasual (Kurang Tepat)', '二人だよ。', 'Futari da yo.', 'Berdua nih.', 'Terlalu kasual.']
                    ),
                    $turn('Pelayan Restoran (店員)', 'かしこまりました。お決まりになりましたらお呼びください。ご注文はお決まりですか。', 'Kashikomarimashita. Okimari ni narimashitara oyobi kudasai. Go-chuumon wa okimari desu ka.', 'Baik. Silakan panggil jika sudah menentukan. Apakah sudah siap memesan?',
                        ['Sopan (Tepat)', 'すみません、この料理に豚肉やアルコールは入っていますか。入っていなければ、これを一つお願いします。', 'Sumimasen, kono ryouri ni butaniku ya arukooru wa haitte imasu ka. Haitte inakereba, kore o hitotsu onegaishimasu.', 'Permisi, apakah masakan ini mengandung daging babi atau alkohol? Jika tidak ada, tolong pesan ini satu.', 'Sangat penting dan jelas untuk menanyakan kandungan bahan makanan di Jepang!'],
                        ['Standar', 'これを一つと、お水をください。', 'Kore o hitotsu to, omizu o kudasai.', 'Tolong ini satu dan air minum.', 'Sopan dan jelas.'],
                        ['Kasual (Kurang Tepat)', 'これ、ちょうだい。', 'Kore, choudai.', 'Minta yang ini dong.', 'Terlalu kasual.']
                    ),
                    $turn('Pelayan Restoran (店員)', '確認しましたが、豚肉もアルコールも入っておりません。少々お待ちください。', 'Kakunin shimashita ga, butaniku mo arukooru mo haitte orimasen. Shoushou omachi kudasai.', 'Sudah kami cek, tidak mengandung daging babi maupun alkohol. Mohon tunggu sebentar.',
                        ['Sopan (Tepat)', '調べていただいてありがとうございます。よろしくお願いします。', 'Shirabete itadaite arigatou gozaimasu. Yoroshiku onegaishimasu.', 'Terima kasih sudah mengecekkannya. Mohon bantuannya.', 'Sangat menghargai bantuan pelayan!'],
                        ['Standar', 'ありがとうございます。', 'Arigatou gozaimasu.', 'Terima kasih.', 'Sopan dan wajar.'],
                        ['Kasual (Kurang Tepat)', 'ふーん、早く持ってきてね。', 'Fuun, hayaku motte kite ne.', 'Oh, cepetan bawa sini ya.', 'Tidak sopan.']
                    ),
                    $turn('Pelayan Restoran (店員)', 'お会計は一緒になさいますか、別々になさいますか。', 'Okaikei wa issho ni nasaimasu ka, betsubetsu ni nasaimasu ka.', 'Pembayarannya dijadikan satu atau terpisah?',
                        ['Sopan (Tepat)', '別々でお願いいたします。とても美味しかったです、ごちそうさまでした。', 'Betsubetsu de onegai itashimasu. Totemo oishikatta desu, gochisousama deshita.', 'Tolong dipisah saja. Sangat enak, terima kasih atas hidangannya.', 'Sempurna! Mengucapkan "Gochisousama deshita" saat membayar membuat staf restoran sangat senang.'],
                        ['Standar', '別々でお願いします。', 'Betsubetsu de onegaishimasu.', 'Tolong bayar terpisah.', 'Jelas dan sopan.'],
                        ['Kasual (Kurang Tepat)', '別でいいよ。', 'Betsu de ii yo.', 'Pisah aja.', 'Terlalu singkat/kasual.']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-meeting-presentasi-ide',
                'kategori' => 'harian',
                'judul' => 'Kerja Bisnis: Mengajukan Pendapat di Rapat (Kaigi)',
                'deskripsi' => 'Cara memotong pembicaraan dengan sopan, setuju/tidak setuju secara halus, dan mengusulkan ide perbaikan (Kaizen).',
                'level' => 'N2',
                'dialog_tree' => [
                    $turn('Moderator Rapat (司会)', 'では、作業効率を上げるためのアイデアがある方はいらっしゃいますか。', 'Dewa, sagyou kouritsu o ageru tame no aidea ga aru kata wa irasshaimasu ka.', 'Baiklah, apakah ada yang memiliki ide untuk meningkatkan efisiensi kerja?',
                        ['Keigo (Tepat)', '恐れ入ります、一つ提案させていただいてもよろしいでしょうか。', 'Osoreirimasu, hitotsu teian sasete itadaite mo yoroshii deshou ka.', 'Mohon izin, bolehkah saya mengajukan satu usulan?', 'Sempurna! Menggunakan "Osoreirimasu" dan "~sasete itadaite mo..." adalah cara paling elegan membuka pendapat di rapat Jepang.'],
                        ['Teineigo (Standar)', 'はい、私にアイデアがあります。話してもいいですか。', 'Hai, watashi ni aidea ga arimasu. Hanashite mo ii desu ka.', 'Ya, saya punya ide. Bolehkah saya bicara?', 'Cukup sopan untuk level menengah.'],
                        ['Kasual (Kurang Tepat)', 'ねえ、僕の意見聞いてよ！', 'Nee, boku no iken kiite yo!', 'Eh, dengerin pendapatku dong!', 'Sangat mengganggu tata krama rapat resmi.']
                    ),
                    $turn('Moderator Rapat (司会)', 'はい、どうぞ。どのようなご提案でしょうか。', 'Hai, douzo. Dono you na go-teian deshou ka.', 'Ya, silakan. Usulan seperti apa?',
                        ['Keigo (Tepat)', 'チェックリストをデジタル化することで、入力ミスと確認時間を約30％削減できると考えております。', 'Chekku risuto o dejitaruka suru koto de, nyuuryoku misu to kakunin jikan o yaku sanjuppaasento sakugen dekiru to kangaete orimasu.', 'Dengan mendigitalkan daftar cek, saya rasa kita dapat memangkas kesalahan input dan waktu cek sekitar 30%.', 'Hebat! Menyajikan angka estimasi konkret (30%) membuat usulan Kaizen sangat meyakinkan.'],
                        ['Teineigo (Standar)', '紙のチェックリストをパソコンに変えたら、もっと早くなると思います。', 'Kami no chekku risuto o pasokon ni kaetara, motto hayaku naru to omoimasu.', 'Kalau daftar cek kertas diganti ke komputer, menurut saya akan lebih cepat.', 'Idenya bagus, namun bisa disampaikan lebih terstruktur.'],
                        ['Kasual (Kurang Tepat)', '今のやり方、古すぎるから変えようよ。', 'Ima no yarikata, furusugiru kara kaeyou yo.', 'Cara sekarang terlalu kuno, ayo ganti.', 'Mengkritik cara lama secara langsung dapat menyinggung pembuat prosedur sebelumnya.']
                    ),
                    $turn('Rekan Senior (鈴木)', 'なるほど。ただ、年配のスタッフにはパソコン操作が難しいかもしれませんね。', 'Naruhodo. Tada, nenpai no sutaffu ni wa pasokon sousa ga muzukashii kamoshiremasen ne.', 'Begitu ya. Namun, bagi staf senior pengoperasian komputer mungkin agak sulit.',
                        ['Keigo (Tepat)', 'おっしゃる通りでございます。その点につきましては、簡単な操作マニュアルと10分程度の研修を用意したいと考えております。', 'Ossharu toori de gozaimasu. Sono ten ni tsukimashite wa, kantan na sousa manyuaru to juppun teido no kenshuu o youi shitai to kangaete orimasu.', 'Apa yang Anda katakan sangat benar. Mengenai hal itu, saya berencana menyiapkan panduan mudah dan pelatihan singkat 10 menit.', 'Brilian! Mengakui kekhawatiran rekan ("Ossharu toori") lalu langsung memberi solusi konkret.'],
                        ['Teineigo (Standar)', 'そうですね。でも、すぐ慣れると思いますよ。', 'Sou desu ne. Demo, sugu nareru to omoimasu yo.', 'Benar juga. Tapi saya rasa akan cepat terbiasa kok.', 'Kurang meyakinkan karena tidak menawarkan solusi mitigasi.'],
                        ['Kasual (Kurang Tepat)', 'それくらい覚えてもらわないと困るよ。', 'Sore kurai oboete morawanai to komaru yo.', 'Hal segitu saja masa nggak mau belajar sih.', 'Menimbulkan konflik dan ketidaknyamanan di rapat.']
                    ),
                    $turn('Moderator Rapat (司会)', '素晴らしい配慮ですね。では、来週から試験的に導入してみましょう。', 'Subarashii hairyo desu ne. Dewa, raishuu kara shikenteki ni dounyuu shite mimashou.', 'Pertimbangan yang luar biasa. Baiklah, mari kita coba terapkan secara uji coba mulai minggu depan.',
                        ['Keigo (Tepat)', 'ありがとうございます。導入に向けて今週中に準備を進めてまいります。', 'Arigatou gozaimasu. Dounyuu ni mukete konshuuchuu ni junbi o susumete mairimasu.', 'Terima kasih. Saya akan menyiapkan penerapannya dalam minggu ini.', 'Profesional dan proaktif!'],
                        ['Teineigo (Standar)', 'ありがとうございます。頑張ります。', 'Arigatou gozaimasu. Ganbarimasu.', 'Terima kasih. Saya akan berusaha.', 'Sopan dan jelas.'],
                        ['Kasual (Kurang Tepat)', 'やった！決まりだね！', 'Yatta! Kimari da ne!', 'Asyik! Deal ya!', 'Terlalu kasual.']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-kantor-pos-kantor-kota',
                'kategori' => 'harian',
                'judul' => 'Harian: Lapor Alamat di Kantor Kota (Kuyakusho)',
                'deskripsi' => 'Mengurus pendaftaran alamat baru (Juminhyo / Tenshutsu-Tennyu) saat pindah tempat tinggal di Jepang.',
                'level' => 'N4',
                'dialog_tree' => [
                    $turn('Petugas Kantor Kota (職員)', 'こんにちは。本日はどのような手続きですか。', 'Konnichiwa. Honjitsu wa dono you na tetsuzuki desu ka.', 'Halo. Hari ini mau mengurus prosedur apa?',
                        ['Sopan (Tepat)', '引っ越しをしたので、住所変更（転入届）の手続きをお願いいたします。', 'Hikkoshi o shita node, juusho henkou (tennyuu todoke) no tetsuzuki o onegai itashimasu.', 'Karena saya pindah rumah, saya ingin mengurus perubahan alamat (lapor masuk).', 'Sangat tepat! Mengetahui istilah "juusho henkou" dan "tennyuu todoke" memperlancar urusan di balai kota.'],
                        ['Standar', '住所を変えたいです。引っ越しました。', 'Juusho o kaetai desu. Hikkoshimashita.', 'Saya mau ganti alamat. Saya baru pindah.', 'Cukup jelas untuk N4.'],
                        ['Kasual (Kurang Tepat)', '引っ越したからカード直して。', 'Hikkoshita kara kaado naoshite.', 'Pindah nih, benerin kartunya.', 'Tidak sopan.']
                    ),
                    $turn('Petugas Kantor Kota (職員)', 'こちらの用紙にお名前と新しいご住所をご記入ください。在留カードもお預かりします。', 'Kochira no youshi ni onamae to atarashii go-juusho o go-kinyuu kudasai. Zairyuu kaado mo oazukari shimasu.', 'Silakan isi nama dan alamat baru Anda di formulir ini. Saya pinjam Zairyu Card Anda juga.',
                        ['Sopan (Tepat)', 'はい、分かりました。こちらが在留カードです。よろしくお願いいたします。', 'Hai, wakarimashita. Kochira ga zairyuu kaado desu. Yoroshiku onegai itashimasu.', 'Ya, mengerti. Ini Zairyu Card saya. Mohon bantuannya.', 'Sopan dan rapi!'],
                        ['Standar', 'はい、書きます。これ、カードです。', 'Hai, kakimasu. Kore, kaado desu.', 'Ya, saya tulis. Ini kartunya.', 'Cukup baik.'],
                        ['Kasual (Kurang Tepat)', '書くの面倒だなあ。はい、カード。', 'Kaku no mendou da naa. Hai, kaado.', 'Males nulis nih. Nih kartunya.', 'Tidak sopan.']
                    ),
                    $turn('Petugas Kantor Kota (職員)', '国民健康保険の住所も同時に変更しますか。', 'Kokumin kenkou hoken no juusho mo douji ni henkou shimasu ka.', 'Apakah alamat Asuransi Kesehatan Nasional juga diubah sekalian?',
                        ['Sopan (Tepat)', 'はい、あわせて変更をお願いいたします。住民票の写しも1枚いただけますか。', 'Hai, awasete henkou o onegai itashimasu. Juuminhyou no utsushi mo ichimai itadakemasu ka.', 'Ya, mohon diubah sekalian. Bolehkah saya juga minta 1 lembar salinan Kartu Penduduk (Juminhyo)?', 'Hebat! Sangat praktis mengurus Juminhyo sekalian untuk keperluan bank/kantor.'],
                        ['Standar', 'はい、一緒にお願いします。', 'Hai, issho ni onegaishimasu.', 'Ya, tolong sekalian.', 'Jelas dan sopan.'],
                        ['Kasual (Kurang Tepat)', 'よく分からないけど適当にやっといて。', 'Yoku wakaranai kedo tekitou ni yattoite.', 'Nggak ngerti, urusin aja terserah.', 'Tidak bertanggung jawab atas dokumen resmi sendiri.']
                    ),
                    $turn('Petugas Kantor Kota (職員)', '手続きが終わりました。お待たせいたしました。', 'Tetsuzuki ga owarimashita. Omatase itashimashita.', 'Prosedurnya sudah selesai. Terima kasih telah menunggu.',
                        ['Sopan (Tepat)', 'ご丁寧にありがとうございました。失礼いたします。', 'Go-teinei ni arigatou gozaimasu. Shitsurei itashimasu.', 'Terima kasih banyak atas pelayanan telitinya. Permisi.', 'Sangat sopan!'],
                        ['Standar', 'ありがとうございました。', 'Arigatou gozaimasu.', 'Terima kasih.', 'Aman dan sopan.'],
                        ['Kasual (Kurang Tepat)', 'やっと終わった！じゃあね。', 'Yatto owatta! Jaa ne.', 'Akhirnya beres! Dadah.', 'Kurang sopan.']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-negosiasi-deadline-klien',
                'kategori' => 'harian',
                'judul' => 'Kerja Bisnis: Negosiasi Penundaan Deadline dengan Sopan',
                'deskripsi' => 'Meminta perpanjangan tenggat waktu proyek kepada klien/atasan secara profesional dengan solusi alternatif.',
                'level' => 'N2',
                'dialog_tree' => [
                    $turn('Klien (田中様)', '来週月曜日の納品予定ですが、準備は予定通り進んでいますか。', 'Raishuu getsuyoubi no nouhin yotei desu ga, junbi wa yotei doori susunde imasu ka.', 'Jadwal pengiriman adalah Senin depan, apakah persiapannya berjalan sesuai rencana?',
                        ['Keigo (Tepat)', '申し訳ございません。追加の品質テストが必要となり、納期についてご相談させていただきたいのですが、よろしいでしょうか。', 'Moushiwake gozaimasen. Tsuika no hinshitsu tesuto ga hitsuyou to nari, nouki ni tsuite go-soudan sasete itadakitai no desu ga, yoroshii deshou ka.', 'Mohon maaf. Diperlukan tes kualitas tambahan sehingga saya ingin berkonsultasi mengenai tenggat pengiriman, apakah berkenan?', 'Tepat! Mengawali dengan permintaan maaf dan alasan berorientasi kualitas ("hinshitsu tesuto") sebelum meminta perubahan.'],
                        ['Teineigo (Standar)', 'すみません、テストが終わらないので、納期を延ばしてもらえますか。', 'Sumimasen, tesuto ga owaranai node, nouki o nobashite moraemasu ka.', 'Maaf, karena tes belum selesai, bisakah tenggatnya diperpanjang?', 'Terlalu langsung meminta perpanjangan tanpa menjelaskan alasan profesional.'],
                        ['Kasual (Kurang Tepat)', '月曜日は無理そうです。水曜日に変えてよ。', 'Getsuyoubi wa murisou desu. Suiyoubi ni kaete yo.', 'Senin kayaknya nggak bisa. Ganti Rabu aja ya.', 'Sangat tidak profesional dan merusak kepercayaan klien!']
                    ),
                    $turn('Klien (田中様)', 'えっ、月曜日は難しいのですか。こちらも社内発表があるので困りますね。', 'E, getsuyoubi wa muzukashii no desu ka. Kochira mo shanai happyou ga arimasu node komarimasu ne.', 'Lho, Senin sulit ya? Kami juga ada presentasi internal jadi merepotkan.',
                        ['Keigo (Tepat)', 'ご迷惑をおかけし誠に申し訳ございません。基本機能のみ月曜日に先行納品し、残りを水曜日に納品する形ではいかがでしょうか。', 'Go-meiwaku o okake shi makoto ni moushiwake gozaimasen. Kihon kinou nomi getsuyoubi ni senkou nouhin shi, nokori o suiyoubi ni nouhin suru katachi dewa ikaga deshou ka.', 'Mohon maaf sebesar-besarnya telah merepotkan. Bagaimana jika fitur utama kami kirim lebih dulu hari Senin, dan sisanya hari Rabu?', 'Brilian! Ini negosiasi bisnis tingkat tinggi: menawarkan solusi bertahap agar presentasi klien tetap aman.'],
                        ['Teineigo (Standar)', '本当にすみません。火曜日の朝一番には必ず出します。', 'Hontou ni sumimasen. Kayoubi no asa ichiban ni wa kanarazu dashimasu.', 'Benar-benar minta maaf. Selasa pagi-pagi sekali pasti saya serahkan.', 'Cukup baik jika tidak memungkinkan pengiriman bertahap.'],
                        ['Kasual (Kurang Tepat)', 'そう言われても、できないものはできないよ。', 'Sou iwaretemo, dekinai mono wa dekinai yo.', 'Mau dibilang gitu juga, kalau nggak bisa ya nggak bisa.', 'Fatal! Bisa memutus kontrak kerja sama.']
                    ),
                    $turn('Klien (田中様)', 'なるほど、基本機能だけでも月曜日に見られるなら助かります。それでお願いします。', 'Naruhodo, kihon kinou dake demo getsuyoubi ni mirareru nara tasukarimasu. Sore de onegaishimasu.', 'Begitu ya, kalau fitur utamanya saja sudah bisa dilihat hari Senin sangat membantu. Kalau begitu, silakan lakukan demikian.',
                        ['Keigo (Tepat)', '寛大なご配慮をいただき、誠にありがとうございます。必ず高品質な状態でお届けいたします。', 'Kandai na go-hairyo o itadaki, makoto ni arigatou gozaimasu. Kanarazu kouhinshitsu na joutai de otodoke itashimasu.', 'Terima kasih banyak atas pertimbangan bijak Anda. Kami pasti akan mengirimkannya dalam kondisi berkualitas tinggi.', 'Luar biasa! "Kandai na go-hairyo" sangat dihargai dalam bahasa bisnis Jepang.'],
                        ['Teineigo (Standar)', 'ありがとうございます。必ず間に合わせます。', 'Arigatou gozaimasu. Kanarazu maniawasemasu.', 'Terima kasih. Pasti saya tepati.', 'Jelas dan sopan.'],
                        ['Kasual (Kurang Tepat)', 'よかった！じゃあ水曜日にまたね。', 'Yokatta! Jaa suiyoubi ni mata ne.', 'Syukurlah! Sampai Rabu ya.', 'Terlalu santai.']
                    ),
                    $turn('Klien (田中様)', 'よろしくお願いします。では、月曜日の朝お待ちしております。', 'Yoroshiku onegaishimasu. Dewa, getsuyoubi no asa omachi shite orimasu.', 'Mohon kerja samanya. Kami tunggu Senin pagi.',
                        ['Keigo (Tepat)', '承知いたしました。引き続きどうぞよろしくお願いいたします。', 'Shouchi itashimashita. Hikitsuzuki douzo yoroshiku onegai itashimasu.', 'Baik, saya mengerti. Mohon kerja samanya terus ke depan.', 'Penutup negosiasi yang sempurna!'],
                        ['Teineigo (Standar)', 'はい、よろしくお願いいたします。', 'Hai, yoroshiku onegaishimasu.', 'Ya, mohon bantuannya.', 'Sopan dan aman.'],
                        ['Kasual (Kurang Tepat)', 'はーい、お待たせー。', 'Haai.', 'Oke.', 'Tidak sopan.']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-keigo-bisnis-tamu',
                'kategori' => 'harian',
                'judul' => 'Kerja Bisnis: Menyambut Tamu Klien di Ruang Rapat',
                'deskripsi' => 'Simulasi menyambut tamu perusahaan, mengantar ke ruang rapat, dan menyajikan teh secara sopan.',
                'level' => 'N3',
                'dialog_tree' => [
                    $turn('Tamu (山田様)', 'こんにちは。本日14時にお約束しております、XYZ社の山田と申します。', 'Konnichiwa. Honjitsu juuyoji ni oyakusoku shite orimasu, XYZ-sha no Yamada to moushimasu.', 'Halo. Saya Yamada dari perusahaan XYZ yang sudah membuat janji pukul 14.00 hari ini.',
                        ['Keigo (Tepat)', 'いつも大変お世話になっております。山田様ですね、お待ちしておりました。応接室へご案内いたします。', 'Itsumo taihen osewa ni natte orimasu. Yamada-sama desu ne, omachi shite orimashita. Ousetsushitsu e go-annai itashimasu.', 'Terima kasih selalu atas kerja samanya. Bapak Yamada ya, kami sudah menunggu Anda. Mari saya antar ke ruang tamu.', 'Sempurna! Memakai "omachi shite orimashita" dan "go-annai itashimasu" langsung memberi kesan profesional.'],
                        ['Teineigo (Standar)', 'いらっしゃいませ。山田さんですね。こちらへどうぞ。', 'Irasshaimase. Yamada-san desu ne. Kochira e douzo.', 'Selamat datang. Pak Yamada ya. Silakan ke sebelah sini.', 'Catatan: jangan pakai "Irasshaimase" di kantor (itu untuk toko); gunakan "Osewa ni natte orimasu" dan "-sama".'],
                        ['Kasual (Kurang Tepat)', 'あ、山田さん？こっちこっち。', 'A, Yamada-san? Kocchi kocchi.', 'Oh, Pak Yamada? Sini sini.', 'Sangat tidak sopan!']
                    ),
                    $turn('Tamu (山田様)', 'ありがとうございます。綺麗なオフィスですね。', 'Arigatou gozaimasu. Kirei na ofisu desu ne.', 'Terima kasih. Kantornya bersih sekali ya.',
                        ['Keigo (Tepat)', '恐縮でございます。お荷物をお預かりいたしましょうか。どうぞ奥の席におかけください。', 'Kyoushuku de gozaimasu. Onimotsu o oazukari itashimashou ka. Douzo oku no seki ni okake kudasai.', 'Terima kasih atas pujiannya. Boleh saya bantu simpan barang Anda? Silakan duduk di kursi bagian dalam.', 'Luar biasa! Dalam etika tempat duduk (Kamiza), tamu selalu dipersilakan duduk di kursi terjauh dari pintu (oku no seki).'],
                        ['Teineigo (Standar)', 'ありがとうございます。どうぞお座りください。', 'Arigatou gozaimasu. Douzo osuwari kudasai.', 'Terima kasih. Silakan duduk.', 'Cukup sopan, meski "okake kudasai" lebih halus daripada "osuwari kudasai".'],
                        ['Kasual (Kurang Tepat)', 'でしょ！好きな所に座ってね。', 'Desho! Suki na tokoro ni suwatte ne.', 'Iya kan! Duduk di mana aja deh.', 'Tidak profesional.']
                    ),
                    $turn('Tamu (山田様)', 'ありがとうございます。では、担当の鈴木さんはどちらですか。', 'Arigatou gozaimasu. Dewa, tantou no Suzuki-san wa dochira desu ka.', 'Terima kasih. Kalau begitu, di mana Bapak Suzuki penanggung jawabnya?',
                        ['Keigo (Tepat)', '鈴木は只今参りますので、恐れ入りますが少々お待ちくださいませ。よろしければお茶をどうぞ。', 'Suzuki wa tadaima mairimasu node, osoreirimasu ga shoushou omachi kudasaimase. Yoroshikereba ocha o douzo.', 'Suzuki akan segera datang ke sini, mohon maaf harap tunggu sebentar. Silakan minum tehnya.', 'Sempurna! Menghilangkan "-san" pada Suzuki (rekan internal) dan memakai "mairimasu".'],
                        ['Teineigo (Standar)', '鈴木はすぐ来ます。少し待ってください。', 'Suzuki wa sugu kimasu. Sukoshi matte kudasai.', 'Suzuki segera datang. Tunggu sebentar.', 'Sudah benar tanpa -san, meski lebih halus memakai "mairimasu".'],
                        ['Kasual (Kurang Tepat)', 'ちょっと呼んでくるから待ってて。', 'Chotto yonde kuru kara mattete.', 'Kupanggilin bentar ya, tunggu.', 'Terlalu kasual.']
                    ),
                    $turn('Tamu (山田様)', 'お気遣いありがとうございます。いただきます。', 'Okizukai arigatou gozaimasu. Itadakimasu.', 'Terima kasih atas perhatiannya. Saya minum ya.',
                        ['Keigo (Tepat)', 'それでは、失礼いたします。', 'Soredewa, shitsurei itashimasu.', 'Kalau begitu, saya permisi dulu.', 'Sangat rapi dan sopan saat meninggalkan ruang rapat!'],
                        ['Teineigo (Standar)', 'ごゆっくりどうぞ。失礼します。', 'Go-yukkuri douzo. Shitsurei shimasu.', 'Silakan nikmati. Permisi.', 'Baik dan ramah.'],
                        ['Kasual (Kurang Tepat)', 'はーい。', 'Haai.', 'Yaa.', 'Kurang sopan.']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-wisata-hotel-checkin',
                'kategori' => 'harian',
                'judul' => 'Harian: Check-in Hotel & Menanyakan Fasilitas',
                'deskripsi' => 'Percakapan saat check-in di hotel Jepang, menanyakan sarapan, Wi-Fi, dan jam check-out.',
                'level' => 'N5',
                'dialog_tree' => [
                    $turn('Resepsionis Hotel (フロント)', 'いらっしゃいませ。ご予約のお名前をお願いいたします。', 'Irasshaimase. Go-yoyaku no onamae o onegai itashimasu.', 'Selamat datang. Boleh minta nama pemesanannya?',
                        ['Sopan (Tepat)', '本日予約しておりますイフサンと申します。チェックインをお願いできますか。', 'Honjitsu yoyaku shite orimasu Ifusan to moushimasu. Chekkuin o onegai dekimasu ka.', 'Saya Ihsan yang memesan untuk hari ini. Bisakah saya melakukan check-in?', 'Sempurna dan sangat sopan!'],
                        ['Standar', 'イフサンです。チェックインをお願いします。', 'Ifusan desu. Chekkuin o onegaishimasu.', 'Saya Ihsan. Tolong check-in.', 'Jelas dan sopan.'],
                        ['Kasual (Kurang Tepat)', 'イフサンだよ。部屋の鍵ちょうだい。', 'Ifusan da yo. Heya no kagi choudai.', 'Aku Ihsan. Minta kunci kamarnya.', 'Terlalu kasual.']
                    ),
                    $turn('Resepsionis Hotel (フロント)', 'イフサン様ですね、ありがとうございます。2泊の朝食付きプランでお間違いございませんか。', 'Ifusan-sama desu ne, arigatou gozaimasu. Nihaku no choushoku tsuki puran de omachigai gozaimasen ka.', 'Bapak Ihsan ya, terima kasih. Paket 2 malam termasuk sarapan sudah benar?',
                        ['Sopan (Tepat)', 'はい、間違いございません。朝食は何時から何時まででしょうか。', 'Hai, machigai gozaimasen. Choushoku wa nanji kara nanji made deshou ka.', 'Ya, benar sekali. Sarapannya dari jam berapa sampai jam berapa?', 'Tepat dan langsung menanyakan informasi penting.'],
                        ['Standar', 'はい、そうです。お願いします。', 'Hai, sou desu. Onegaishimasu.', 'Ya, betul. Tolong ya.', 'Aman dan sopan.'],
                        ['Kasual (Kurang Tepat)', '合ってると思うよ。', 'Atteru to omou yo.', 'Kayaknya bener sih.', 'Terlalu santai.']
                    ),
                    $turn('Resepsionis Hotel (フロント)', '朝食は朝6時半から9時半まで、1階のレストランでございます。チェックアウトは10時です。', 'Choushoku wa asa rokujihan kara kujihan made, ikkai no resutoran de gozaimasu. Chekkuauto wa juuji desu.', 'Sarapan pukul 6.30 sampai 9.30 pagi di restoran lantai 1. Check-out pukul 10.00.',
                        ['Sopan (Tepat)', '分かりました。Wi-Fiのパスワードは部屋に書いてありますか。', 'Wakarimashita. Wi-Fi no pasuwaado wa heya ni kaite arimasu ka.', 'Baik, mengerti. Apakah kata sandi Wi-Fi tertulis di kamar?', 'Praktis dan sopan!'],
                        ['Standar', 'はい、分かりました。ありがとうございます。', 'Hai, wakarimashita. Arigatou gozaimasu.', 'Ya, mengerti. Terima kasih.', 'Sopan dan baik.'],
                        ['Kasual (Kurang Tepat)', '10時ってちょっと早くない？', 'Juuji tte chotto hayakunai?', 'Jam 10 bukannya terlalu pagi ya?', 'Kurang sopan di meja resepsionis.']
                    ),
                    $turn('Resepsionis Hotel (フロント)', 'はい、テーブルの上のご案内カードに記載しております。ごゆっくりお過ごしください。', 'Hai, teeburu no ue no go-annai kaado ni kisai shite orimasu. Go-yukkuri osugoshi kudasai.', 'Ya, tertera di kartu panduan di atas meja. Selamat beristirahat.',
                        ['Sopan (Tepat)', 'ご親切にありがとうございます。失礼いたします。', 'Go-shinsetsu ni arigatou gozaimasu. Shitsurei itashimasu.', 'Terima kasih atas kebaikannya. Permisi.', 'Sangat sopan!'],
                        ['Standar', 'ありがとうございます。', 'Arigatou gozaimasu.', 'Terima kasih.', 'Baik.'],
                        ['Kasual (Kurang Tepat)', 'おっけー！', 'Okkee!', 'Oke!', 'Terlalu santai.']
                    ),
                ],
            ],
            [
                'slug' => 'kaiwa-keluhan-barang-rusak',
                'kategori' => 'harian',
                'judul' => 'Harian: Tukar Barang Rusak / Salah Beli di Toko',
                'deskripsi' => 'Meminta penukaran barang yang cacat atau salah ukuran di toko elektronik/pakaian Jepang dengan struk.',
                'level' => 'N4',
                'dialog_tree' => [
                    $turn('Staf Toko (店員)', 'いらっしゃいませ。何かお探しですか。', 'Irasshaimase. Nani ka osagashi desu ka.', 'Selamat datang. Ada yang sedang Anda cari?',
                        ['Sopan (Tepat)', 'すみません、昨日こちらで買った商品が動かないのですが、交換していただけますか。', 'Sumimasen, kinou kochira de katta shouhin ga ugokanai no desu ga, koukan shite itadakemasu ka.', 'Permisi, barang yang saya beli di sini kemarin tidak berfungsi, bisakah ditukar?', 'Sopan, jelas, dan langsung pada inti keperluan!'],
                        ['Standar', '昨日買ったこれが壊れています。交換したいです。', 'Kinou katta kore ga kowarete imasu. Koukan shitai desu.', 'Barang yang dibeli kemarin ini rusak. Saya mau tukar.', 'Cukup jelas, meski kurang kata pembuka "sumimasen".'],
                        ['Kasual (Kurang Tepat)', 'これ不良品なんだけど！金返して！', 'Kore furyouhin nanda kedo! Kane kaeshite!', 'Ini barang cacat nih! Balikin uangku!', 'Sangat kasar; di Jepang staf selalu siap membantu jika disampaikan dengan tenang.']
                    ),
                    $turn('Staf Toko (店員)', '大変申し訳ございません！レシートはお持ちでしょうか。', 'Taihen moushiwake gozaimasen! Reshiito wa omochi deshou ka.', 'Mohon maaf sebesar-besarnya! Apakah Anda membawa struk belanjanya?',
                        ['Sopan (Tepat)', 'はい、レシートと保証書を持ってきました。こちらです。', 'Hai, reshiito to hoshousho o motte kimashita. Kochira desu.', 'Ya, saya membawa struk dan kartu garansinya. Ini dia.', 'Sempurna! Membawa "reshiito" dan "hoshousho" (kartu garansi) adalah kunci penukaran di Jepang.'],
                        ['Standar', 'はい、あります。これです。', 'Hai, arimasu. Kore desu.', 'Ya, ada. Ini.', 'Cukup jelas.'],
                        ['Kasual (Kurang Tepat)', '捨てちゃったよ。なくてもいいでしょ？', 'Sutechatta yo. Nakutemo ii desho?', 'Udah kubuang. Nggak usah pakai struk juga bisa kan?', 'Menyulitkan proses verifikasi toko.']
                    ),
                    $turn('Staf Toko (店員)', '確認いたしました。新しい商品と交換いたしますので、少々お待ちください。', 'Kakunin itashimashita. Atarashii shouhin to koukan itashimasu node, shoushou omachi kudasai.', 'Sudah kami periksa. Kami akan menukarnya dengan produk baru, mohon tunggu sebentar.',
                        ['Sopan (Tepat)', 'ありがとうございます。助かります。', 'Arigatou gozaimasu. Tasukarimasu.', 'Terima kasih. Sangat membantu.', 'Sopan dan ramah!'],
                        ['Standar', 'はい、お願いします。', 'Hai, onegaishimasu.', 'Ya, silakan.', 'Baik.'],
                        ['Kasual (Kurang Tepat)', '早くしてね、急いでるから。', 'Hayaku shite ne, isoideru kara.', 'Cepetan ya, lagi buru-buru.', 'Kurang sopan.']
                    ),
                    $turn('Staf Toko (店員)', 'お待たせいたしました。この度はご不便をおかけし、誠に申し訳ございませんでした。', 'Omatase itashimashita. Kono tabi wa go-fuben o okake shi, makoto ni moushiwake gozaimasen deshita.', 'Terima kasih telah menunggu. Kami mohon maaf atas ketidaknyamanan kali ini.',
                        ['Sopan (Tepat)', 'いいえ、丁寧にご対応いただきありがとうございました。', 'Iie, teinei ni go-taiou itadaki arigatou gozaimasu.', 'Tidak apa-apa, terima kasih telah menangani dengan sangat baik.', 'Sikap yang sangat elegan dan berkelas!'],
                        ['Standar', '大丈夫です。ありがとうございました。', 'Daijoubu desu. Arigatou gozaimasu.', 'Tidak apa-apa. Terima kasih.', 'Sopan dan baik.'],
                        ['Kasual (Kurang Tepat)', 'まったく、気をつけてよ。', 'Mattaku, ki o tsukete yo.', 'Astaga, hati-hati dong lain kali.', 'Tidak ramah.']
                    ),
                ],
            ],
        ];

        foreach ($scenarios as $idx => $s) {
            $this->db->table('kaiwa_scenarios')->insert([
                'slug'        => $s['slug'],
                'kategori'    => $s['kategori'],
                'judul'       => $s['judul'],
                'deskripsi'   => $s['deskripsi'],
                'level'       => $s['level'],
                'dialog_tree' => json_encode($s['dialog_tree'], JSON_UNESCAPED_UNICODE),
                'urutan'      => $idx + 1,
            ]);
        }
    }
}
