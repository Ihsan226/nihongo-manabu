<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdvancedFeaturesSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->query('SET NAMES utf8mb4');

        // 1. Klasifikasikan golongan_kata pada tabel kosakata
        $this->db->table('kosakata')->where('jenis_kata', 'Kata Sifat-i')->update(['golongan_kata' => 'i_adj']);
        $this->db->table('kosakata')->whereIn('jenis_kata', ['Kata Sifat-na', 'Kata Benda / Sifat-na'])->update(['golongan_kata' => 'na_adj']);

        $ichidanWords = ['食べる', '起きる', '寝る', '見る', '覚える', '忘れる', '教える'];
        $godanWords   = ['飲む', '行く', '帰る', '働く', '休む', '聞く', '読む', '書く', '話す', '買う', '作る', '使う', '洗う', '歩く', '待つ', '手伝う', '頑張る'];
        $irregularWords = ['来る', '勉強する'];

        $this->db->table('kosakata')->whereIn('kanji', $ichidanWords)->update(['golongan_kata' => 'ichidan']);
        $this->db->table('kosakata')->whereIn('kanji', $godanWords)->update(['golongan_kata' => 'godan']);
        $this->db->table('kosakata')->whereIn('kanji', $irregularWords)->update(['golongan_kata' => 'irregular']);

        // 2. Seed Skenario Kaiwa & Mensetsu (7 skenario bercabang)
        $this->db->table('kaiwa_scenarios')->truncate();

        $scenarios = [
            [
                'slug'      => 'mensetsu-jikoshoukai',
                'kategori'  => 'mensetsu',
                'judul'     => 'Wawancara: Jikoshoukai (Perkenalan Diri)',
                'deskripsi' => 'Latihan membuka wawancara kerja, memperkenalkan diri dengan keigo, dan menutup dengan sopan.',
                'level'     => 'N4',
                'urutan'    => 1,
                'dialog_tree' => [
                    [
                        'npc_name'   => 'Pewawancara (部長)',
                        'npc_jp'     => 'どうぞ、お座りください。では、自己紹介をお願いします。',
                        'npc_romaji' => 'Douzo, osuwari kudasai. Dewa, jikoshoukai o onegaishimasu.',
                        'npc_arti'   => 'Silakan duduk. Baiklah, silakan perkenalkan diri Anda.',
                        'options'    => [
                            ['tone' => 'Keigo (Sangat Sopan)', 'score' => 10, 'jp' => '失礼いたします。初めまして、イフサンと申します。インドネシアから参りました。よろしくお願いいたします。', 'romaji' => 'Shitsurei itashimasu. Hajimemashite, Ifusan to moushimasu. Indoneshia kara mairimashita. Yoroshiku onegai itashimasu.', 'arti' => 'Permisi. Salam kenal, nama saya Ihsan. Saya datang dari Indonesia. Mohon bimbingannya.', 'feedback' => 'Sempurna! Menggunakan bentuk merendah (謙譲語) "moushimasu" dan "mairimashita" sangat tepat untuk wawancara resmi.'],
                            ['tone' => 'Teineigo (Standar)', 'score' => 7, 'jp' => '初めまして、私の名前はイフサンです。インドネシアから来ました。よろしくお願いします。', 'romaji' => 'Hajimemashite, watashi no namae wa Ifusan desu. Indoneshia kara kimashita. Yoroshiku onegaishimasu.', 'arti' => 'Salam kenal, nama saya Ihsan. Saya datang dari Indonesia. Mohon bantuannya.', 'feedback' => 'Cukup baik dan sopan untuk percakapan umum, namun dalam mensetsu lebih baik memakai "to moushimasu".'],
                            ['tone' => 'Kasual (Kurang Tepat)', 'score' => 2, 'jp' => 'やあ、イフサンだよ。インドネシアから来た。よろしくね！', 'romaji' => 'Yaa, Ifusan da yo. Indoneshia kara kita. Yoroshiku ne!', 'arti' => 'Hai, aku Ihsan. Datang dari Indonesia. Salam kenal ya!', 'feedback' => 'Terlalu santai! Bahasa kasual tidak boleh dipakai kepada pewawancara di Jepang.'],
                        ],
                    ],
                    [
                        'npc_name'   => 'Pewawancara (部長)',
                        'npc_jp'     => 'これまでの職歴や経験を簡単に教えてください。',
                        'npc_romaji' => 'Kore made no shokureki ya keiken o kantan ni oshiete kudasai.',
                        'npc_arti'   => 'Tolong jelaskan secara singkat riwayat pekerjaan dan pengalaman Anda selama ini.',
                        'options'    => [
                            ['tone' => 'Keigo (Sangat Sopan)', 'score' => 10, 'jp' => 'はい。インドネシアの食品工場で三年間、品質管理を担当しておりました。', 'romaji' => 'Hai. Indoneshia no shokuhin koujou de sannenkan, hinshitsu kanri o tantou shite orimashita.', 'arti' => 'Baik. Di pabrik makanan di Indonesia selama tiga tahun, saya bertugas di bagian kontrol kualitas.', 'feedback' => 'Bagus sekali! Kata "orimashita" menunjukkan kerendahan hati profesional.'],
                            ['tone' => 'Teineigo (Standar)', 'score' => 7, 'jp' => 'はい、工場で三年働きました。チェックの仕事をしました。', 'romaji' => 'Hai, koujou de sannen hatarakimashita. Chekku no shigoto o shimashita.', 'arti' => 'Ya, saya bekerja di pabrik 3 tahun. Saya melakukan pekerjaan pengecekan.', 'feedback' => 'Sudah jelas dan sopan, meski bisa dibuat lebih profesional dengan kosakata bidang kerja.'],
                            ['tone' => 'Kasual (Kurang Tepat)', 'score' => 2, 'jp' => '前の仕事はまあまあだったよ。三年くらいかな。', 'romaji' => 'Mae no shigoto wa maamaa datta yo. Sannen kurai kana.', 'arti' => 'Kerjaan sebelumnya lumayan lah. Sekitar tiga tahun kayaknya.', 'feedback' => 'Hindari kata "maamaa" atau nada ragu-ragu saat wawancara kerja.'],
                        ],
                    ],
                    [
                        'npc_name'   => 'Pewawancara (部長)',
                        'npc_jp'     => '分かりました。最後に何か質問はありますか。',
                        'npc_romaji' => 'Wakarimashita. Saigo ni nanika shitsumon wa arimasu ka.',
                        'npc_arti'   => 'Baik, saya mengerti. Terakhir, apakah ada pertanyaan?',
                        'options'    => [
                            ['tone' => 'Keigo (Sangat Sopan)', 'score' => 10, 'jp' => 'はい、入社までに勉強しておくべき専門用語はございますか。', 'romaji' => 'Hai, nyuusha made ni benkyou shite oku beki senmon yougo wa gozaimasu ka.', 'arti' => 'Ya, apakah ada istilah teknis khusus yang sebaiknya saya pelajari sebelum mulai bekerja?', 'feedback' => 'Luar biasa! Menunjukkan antusiasme belajar dan menggunakan "gozaimasu ka".'],
                            ['tone' => 'Teineigo (Standar)', 'score' => 7, 'jp' => 'いいえ、特にありません。今日はありがとうございました。', 'romaji' => 'Iie, toku ni arimasen. Kyou wa arigatou gozaimashita.', 'arti' => 'Tidak, tidak ada pertanyaan khusus. Terima kasih untuk hari ini.', 'feedback' => 'Sopan dan aman, namun mengajukan satu pertanyaan positif memberi nilai tambah.'],
                            ['tone' => 'Kasual (Kurang Tepat)', 'score' => 2, 'jp' => '残業代はいくら？休みは多い？', 'romaji' => 'Zangyoudai wa ikura? Yasumi wa ooi?', 'arti' => 'Uang lemburnya berapa? Liburnya banyak?', 'feedback' => 'Bertanya langsung dengan gaya kasual tentang uang dan libur di awal terkesan kurang sopan.'],
                        ],
                    ],
                ],
            ],
            [
                'slug'      => 'mensetsu-shibou-douki',
                'kategori'  => 'mensetsu',
                'judul'     => 'Wawancara: Alasan Melamar (Shibou Douki)',
                'deskripsi' => 'Menjawab alasan ingin bekerja di Jepang dan memilih perusahaan tersebut.',
                'level'     => 'N4',
                'urutan'    => 2,
                'dialog_tree' => [
                    [
                        'npc_name'   => 'Pewawancara (人事)',
                        'npc_jp'     => 'なぜ日本で働きたいと思いましたか。',
                        'npc_romaji' => 'Naze Nihon de hatarakitai to omoimashita ka.',
                        'npc_arti'   => 'Mengapa Anda ingin bekerja di Jepang?',
                        'options'    => [
                            ['tone' => 'Keigo (Sangat Sopan)', 'score' => 10, 'jp' => '日本の高い技術力と安全管理を現場で学び、自分のスキルを高めたいと考えたからです。', 'romaji' => 'Nihon no takai gijutsuryoku to anzen kanri o genba de manabi, jibun no sukiru o takametai to kangaeta kara desu.', 'arti' => 'Karena saya ingin mempelajari teknologi tinggi dan manajemen keselamatan Jepang di lapangan untuk meningkatkan skill saya.', 'feedback' => 'Alasan yang kuat, konkret, dan sangat disukai perusahaan Jepang!'],
                            ['tone' => 'Teineigo (Standar)', 'score' => 7, 'jp' => '日本の文化が好きで、日本で働いてみたいと思いました。', 'romaji' => 'Nihon no bunka ga suki de, Nihon de hataraite mitai to omoimashita.', 'arti' => 'Karena saya suka budaya Jepang dan ingin mencoba bekerja di Jepang.', 'feedback' => 'Sopan, tetapi sebaiknya hubungkan juga dengan bidang pekerjaannya.'],
                            ['tone' => 'Kasual (Kurang Tepat)', 'score' => 2, 'jp' => 'お金がたくさんもらえるからだよ。', 'romaji' => 'Okane ga takusan moraeru kara da yo.', 'arti' => 'Soalnya bisa dapat banyak uang.', 'feedback' => 'Meskipun gaji penting, mengatakannya secara kasual dan blak-blakan sebagai satu-satunya alasan kurang tepat.'],
                        ],
                    ],
                    [
                        'npc_name'   => 'Pewawancara (人事)',
                        'npc_jp'     => '弊社を選んだ理由を教えてください。',
                        'npc_romaji' => 'Heisha o eranda riyuu o oshiete kudasai.',
                        'npc_arti'   => 'Tolong jelaskan alasan Anda memilih perusahaan kami.',
                        'options'    => [
                            ['tone' => 'Keigo (Sangat Sopan)', 'score' => 10, 'jp' => '御社の教育制度が充実しており、外国人も安心して長く働ける環境だと感じたからです。', 'romaji' => 'Onsha no kyouiku seido ga juujitsu shite ori, gaikokujin mo anshin shite nagaku hatarakeru kankyou da to kanjita kara desu.', 'arti' => 'Karena sistem pelatihan perusahaan Anda sangat lengkap dan saya merasa ini lingkungan yang aman bagi pekerja asing untuk berkarier jangka panjang.', 'feedback' => 'Sangat baik! Menggunakan "Onsha" (御社) saat menyebut perusahaan lawan bicara secara lisan.'],
                            ['tone' => 'Teineigo (Standar)', 'score' => 7, 'jp' => 'この会社は大きくて有名だから、働きたいと思いました。', 'romaji' => 'Kono kaisha wa ookikute yuumei dakara, hatarakitai to omoimashita.', 'arti' => 'Karena perusahaan ini besar dan terkenal, saya ingin bekerja di sini.', 'feedback' => 'Cukup sopan, tapi menyebutnya sebagai "Onsha" terdengar jauh lebih profesional.'],
                            ['tone' => 'Kasual (Kurang Tepat)', 'score' => 2, 'jp' => 'エージェントに勧められたから。', 'romaji' => 'Eejento ni susumerareta kara.', 'arti' => 'Soalnya direkomendasikan sama agen.', 'feedback' => 'Memberi kesan tidak melakukan riset sendiri tentang perusahaan.'],
                        ],
                    ],
                ],
            ],
            [
                'slug'      => 'mensetsu-chousho-tansho',
                'kategori'  => 'mensetsu',
                'judul'     => 'Wawancara: Kelebihan & Kekurangan',
                'deskripsi' => 'Menjelaskan kelebihan diri serta cara mengatasi kekurangan secara positif.',
                'level'     => 'N4',
                'urutan'    => 3,
                'dialog_tree' => [
                    [
                        'npc_name'   => 'Pewawancara',
                        'npc_jp'     => 'あなたの長所と短所は何ですか。',
                        'npc_romaji' => 'Anata no chousho to tansho wa nan desu ka.',
                        'npc_arti'   => 'Apa kelebihan dan kekurangan Anda?',
                        'options'    => [
                            ['tone' => 'Keigo (Sangat Sopan)', 'score' => 10, 'jp' => '長所は時間を厳守することです。短所は緊張しやすい点ですが、事前準備を徹底して克服しております。', 'romaji' => 'Chousho wa jikan o genshu suru koto desu. Tansho wa kinchou shiyasui ten desu ga, jizen junbi o tettei shite kokufuku shite orimasu.', 'arti' => 'Kelebihan saya adalah disiplin waktu. Kekurangan saya mudah gugup, tetapi saya mengatasinya dengan persiapan matang.', 'feedback' => 'Tepat sekali! Menyebut kekurangan yang disertai solusi konkret menunjukkan kedewasaan kerja.'],
                            ['tone' => 'Teineigo (Standar)', 'score' => 7, 'jp' => '長所は真面目なところです。短所は少し心配性なところです。', 'romaji' => 'Chousho wa majime na tokoro desu. Tansho wa sukoshi shinpaishou na tokoro desu.', 'arti' => 'Kelebihan saya adalah tekun. Kekurangan saya agak mudah khawatir.', 'feedback' => 'Baik dan jujur, akan lebih bagus lagi jika ditambah cara mengatasinya.'],
                            ['tone' => 'Kasual (Kurang Tepat)', 'score' => 2, 'jp' => '短所はないよ！いつも完璧だし。', 'romaji' => 'Tansho wa nai yo! Itsumo kanpeki da shi.', 'arti' => 'Nggak ada kekurangan dong! Selalu sempurna.', 'feedback' => 'Mengaku tidak punya kekurangan terkesan sombong dan kurang reflektif.'],
                        ],
                    ],
                ],
            ],
            [
                'slug'      => 'mensetsu-kesiapan-lembur',
                'kategori'  => 'mensetsu',
                'judul'     => 'Wawancara: Kesiapan Shift & Lembur',
                'deskripsi' => 'Menanggapi pertanyaan tentang jam kerja shift, lembur, dan kerja tim.',
                'level'     => 'N4',
                'urutan'    => 4,
                'dialog_tree' => [
                    [
                        'npc_name'   => 'Pewawancara',
                        'npc_jp'     => '忙しい時期には残業や夜勤がありますが、大丈夫ですか。',
                        'npc_romaji' => 'Isogashii jiki ni wa zangyou ya yakin ga arimasu ga, daijoubu desu ka.',
                        'npc_arti'   => 'Pada musim sibuk ada lembur dan shift malam, apakah tidak masalah?',
                        'options'    => [
                            ['tone' => 'Keigo (Sangat Sopan)', 'score' => 10, 'jp' => 'はい、全く問題ございません。体力には自信がありますので、しっかり対応いたします。', 'romaji' => 'Hai, mattaku mondai gozaimasen. Tairyoku ni wa jishin ga arimasu node, shikkari taiou itashimasu.', 'arti' => 'Ya, sama sekali tidak masalah. Saya percaya diri dengan stamina saya dan siap menanganinya dengan baik.', 'feedback' => 'Sangat meyakinkan dan menggunakan bahasa bisnis yang rapi ("mondai gozaimasen", "taiou itashimasu").'],
                            ['tone' => 'Teineigo (Standar)', 'score' => 7, 'jp' => 'はい、大丈夫です。頑張ります。', 'romaji' => 'Hai, daijoubu desu. Ganbarimasu.', 'arti' => 'Ya, tidak apa-apa. Saya akan berusaha.', 'feedback' => 'Sopan dan jelas, meski agak singkat.'],
                            ['tone' => 'Kasual (Kurang Tepat)', 'score' => 2, 'jp' => 'うーん、夜勤はちょっときついなあ。', 'romaji' => 'Uun, yakin wa chotto kitsui naa.', 'arti' => 'Hmm, shift malam agak berat sih.', 'feedback' => 'Menunjukkan keengganan dengan gaya kasual bisa menurunkan penilaian wawancara.'],
                        ],
                    ],
                ],
            ],
            [
                'slug'      => 'harian-tanya-arah',
                'kategori'  => 'harian',
                'judul'     => 'Harian: Bertanya Arah di Stasiun',
                'deskripsi' => 'Menanyakan peron kereta dan jalur menuju tujuan dengan sopan kepada petugas stasiun.',
                'level'     => 'N5',
                'urutan'    => 5,
                'dialog_tree' => [
                    [
                        'npc_name'   => 'Petugas Stasiun (駅員)',
                        'npc_jp'     => 'はい、どうなさいましたか。',
                        'npc_romaji' => 'Hai, dou nasaimashita ka.',
                        'npc_arti'   => 'Ya, ada yang bisa saya bantu?',
                        'options'    => [
                            ['tone' => 'Sopan (Teineigo)', 'score' => 10, 'jp' => 'すみません、東京駅へ行きたいのですが、何番線ですか。', 'romaji' => 'Sumimasen, Toukyou-eki e ikitai no desu ga, nanbansen desu ka.', 'arti' => 'Permisi, saya ingin pergi ke Stasiun Tokyo, peron nomor berapa ya?', 'feedback' => 'Sangat natural dan sopan! Pola "~tai no desu ga" membuat permintaan terdengar halus.'],
                            ['tone' => 'Standar', 'score' => 7, 'jp' => '東京駅はどの電車ですか。', 'romaji' => 'Toukyou-eki wa dono densha desu ka.', 'arti' => 'Stasiun Tokyo naik kereta yang mana?', 'feedback' => 'Cukup sopan, sebaiknya diawali "Sumimasen".'],
                            ['tone' => 'Kasual (Kurang Tepat)', 'score' => 2, 'jp' => '東京どこ？教えて！', 'romaji' => 'Toukyou doko? Oshiete!', 'arti' => 'Tokyo di mana? Kasih tahu dong!', 'feedback' => 'Terlalu mendadak dan kasar untuk berbicara dengan petugas stasiun.'],
                        ],
                    ],
                    [
                        'npc_name'   => 'Petugas Stasiun (駅員)',
                        'npc_jp'     => '三番線から快速に乗ってください。',
                        'npc_romaji' => 'Sanbansen kara kaisoku ni notte kudasai.',
                        'npc_arti'   => 'Silakan naik kereta cepat dari peron nomor 3.',
                        'options'    => [
                            ['tone' => 'Sopan (Teineigo)', 'score' => 10, 'jp' => '分かりました。どうもありがとうございます。', 'romaji' => 'Wakarimashita. Doumo arigatou gozaimasu.', 'arti' => 'Saya mengerti. Terima kasih banyak.', 'feedback' => 'Sopan dan lengkap setelah mendapat bantuan.'],
                            ['tone' => 'Standar', 'score' => 7, 'jp' => 'はい、ありがとう。', 'romaji' => 'Hai, arigatou.', 'arti' => 'Ya, terima kasih.', 'feedback' => 'Cukup ramah, namun untuk orang yang baru dikenal lebih baik "arigatou gozaimasu".'],
                            ['tone' => 'Kasual (Kurang Tepat)', 'score' => 2, 'jp' => 'オッケー、じゃあね。', 'romaji' => 'Okkee, jaa ne.', 'arti' => 'Oke, dadah.', 'feedback' => 'Terlalu santai untuk petugas umum.'],
                        ],
                    ],
                ],
            ],
            [
                'slug'      => 'harian-konbini',
                'kategori'  => 'harian',
                'judul'     => 'Harian: Berbelanja di Konbini',
                'deskripsi' => 'Merespons pertanyaan kasir konbini soal kantong plastik dan penghangatan bekal.',
                'level'     => 'N5',
                'urutan'    => 6,
                'dialog_tree' => [
                    [
                        'npc_name'   => 'Kasir Konbini',
                        'npc_jp'     => 'お弁当、温めますか。レジ袋はご利用ですか。',
                        'npc_romaji' => 'Obentou, atatamemasu ka. Rejibukuro wa goriyou desu ka.',
                        'npc_arti'   => 'Apakah bekalnya mau dihangatkan? Apakah perlu kantong plastik?',
                        'options'    => [
                            ['tone' => 'Sopan (Teineigo)', 'score' => 10, 'jp' => 'はい、温めてください。袋は大丈夫です。', 'romaji' => 'Hai, atatamete kudasai. Fukuro wa daijoubu desu.', 'arti' => 'Ya, tolong hangatkan. Kantong plastiknya tidak usah.', 'feedback' => 'Tepat sekali! "Daijoubu desu" adalah cara sopan menolak kantong plastik di Jepang.'],
                            ['tone' => 'Standar', 'score' => 7, 'jp' => 'お願いします。袋はいりません。', 'romaji' => 'Onegaishimasu. Fukuro wa irimasen.', 'arti' => 'Tolong ya. Tidak perlu kantong.', 'feedback' => 'Benar dan jelas, walau "daijoubu desu" terdengar lebih halus daripada "irimasen".'],
                            ['tone' => 'Kasual (Kurang Tepat)', 'score' => 2, 'jp' => 'うん、温めて。袋いらない。', 'romaji' => 'Un, atatamete. Fukuro iranai.', 'arti' => 'Iya, hangatkan. Nggak usah plastik.', 'feedback' => 'Gaya kasual kurang pas dipakai kepada staf kasir.'],
                        ],
                    ],
                ],
            ],
            [
                'slug'      => 'harian-hou-ren-sou',
                'kategori'  => 'harian',
                'judul'     => 'Tempat Kerja: Melapor ke Atasan (Hou-Ren-Sou)',
                'deskripsi' => 'Budaya Hou-Ren-Sou (Houkoku/Lapor, Renraku/Hubungi, Soudan/Konsultasi) di tempat kerja Jepang.',
                'level'     => 'N4',
                'urutan'    => 7,
                'dialog_tree' => [
                    [
                        'npc_name'   => 'Atasan (課長)',
                        'npc_jp'     => 'イフサンさん、午前の作業は終わりましたか。',
                        'npc_romaji' => 'Ifusan-san, gozen no sagyou wa owarimashita ka.',
                        'npc_arti'   => 'Ihsan, apakah pekerjaan pagi ini sudah selesai?',
                        'options'    => [
                            ['tone' => 'Keigo (Sangat Sopan)', 'score' => 10, 'jp' => 'はい、先ほど完了いたしました。一点、機械の音についてご相談がございます。', 'romaji' => 'Hai, sakihodo kanryou itashimashita. Itten, kikai no oto ni tsuite gosoudan ga gozaimasu.', 'arti' => 'Ya, baru saja selesai. Ada satu hal mengenai suara mesin yang ingin saya konsultasikan.', 'feedback' => 'Sempurna! Menggabungkan Houkoku (lapor selesai) dan Soudan (konsultasi potensi masalah) dengan bahasa kerja yang sangat sopan.'],
                            ['tone' => 'Teineigo (Standar)', 'score' => 7, 'jp' => 'はい、終わりました。ちょっと機械の音が変です。', 'romaji' => 'Hai, owarimashita. Chotto kikai no oto ga hen desu.', 'arti' => 'Ya, sudah selesai. Suara mesinnya agak aneh.', 'feedback' => 'Sudah baik karena melapor, namun memakai "gosoudan" lebih profesional.'],
                            ['tone' => 'Kasual (Kurang Tepat)', 'score' => 2, 'jp' => '終わったよ。機械はたぶん大丈夫かな。', 'romaji' => 'Owatta yo. Kikai wa tabun daijoubu kana.', 'arti' => 'Udah kelar. Mesinnya kayaknya aman deh.', 'feedback' => 'Bahaya di tempat kerja Jepang! Jangan menebak "tabun daijoubu" dan jangan bicara kasual ke atasan.'],
                        ],
                    ],
                ],
            ],
        ];

        $this->db->table('kaiwa_scenarios')->insertBatch(array_map(static fn($s) => [
            'slug'        => $s['slug'],
            'kategori'    => $s['kategori'],
            'judul'       => $s['judul'],
            'deskripsi'   => $s['deskripsi'],
            'level'       => $s['level'],
            'dialog_tree' => json_encode($s['dialog_tree'], JSON_UNESCAPED_UNICODE),
            'urutan'      => $s['urutan'],
        ], $scenarios));
    }
}
