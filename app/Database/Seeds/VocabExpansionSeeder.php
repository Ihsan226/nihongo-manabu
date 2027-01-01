<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class VocabExpansionSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->query('SET NAMES utf8mb4');

        // Format: [kanji, hiragana, romaji, arti, jenis_kata, golongan_kata, bentuk_sopan, tema, jlpt_level, contoh_kalimat, romaji_contoh, arti_contoh]
        $items = [
            // ======================== ONOMATOPE ========================
            ['ピカピカ','ぴかぴか','pikapika','mengkilap / bersih berkilau','Kata Keterangan','other','ピカピカです','onomatope','N4','床をピカピカに磨きました。','Yuka o pikapika ni migakimashita.','Saya menggosok lantai sampai mengkilap.'],
            ['どんどん','どんどん','dondon','terus-menerus / dengan cepat','Kata Keterangan','other','—','onomatope','N4','日本語がどんどん上手になりますね。','Nihongo ga dondon jouzu ni narimasu ne.','Bahasa Jepangmu semakin cepat mahir ya.'],
            ['ゆっくり','ゆっくり','yukkuri','pelan-pelan / santai','Kata Keterangan','other','—','onomatope','N5','もう少しゆっくり話してください。','Mou sukoshi yukkuri hanashite kudasai.','Tolong bicara sedikit lebih pelan.'],
            ['はっきり','はっきり','hakkiri','jelas / tegas','Kata Keterangan','other','—','onomatope','N4','はっきり発音しましょう。','Hakkiri hatsuon shimashou.','Mari ucapkan dengan jelas.'],
            ['しっかり','しっかり','shikkari','dengan mantap / sungguh-sungguh','Kata Keterangan','other','—','onomatope','N4','手すりをしっかり握ってください。','Tesuri o shikkari nigitte kudasai.','Tolong pegang pegangan tangga dengan erat.'],
            ['ぴったり','ぴったり','pittari','pas sekali / tepat','Kata Keterangan','other','—','onomatope','N3','この靴はサイズにぴったりです。','Kono kutsu wa saizu ni pittari desu.','Sepatu ini ukurannya pas sekali.'],
            ['ギリギリ','ぎりぎり','girigiri','nyaris / mepet sekali','Kata Keterangan','other','—','onomatope','N3','電車にギリギリ間に合いました。','Densha ni girigiri maniaimashita.','Saya nyaris tepat waktu mengejar kereta.'],
            ['ワクワク','わくわく','wakuwaku','berdebar senang / antusias','Kata Keterangan','other','ワクワクします','onomatope','N4','日本へ行くのがワクワクします。','Nihon e iku no ga wakuwaku shimasu.','Saya sangat antusias pergi ke Jepang.'],
            ['ドキドキ','どきどき','dokidoki','jantung berdebar (gugup/deg-degan)','Kata Keterangan','other','ドキドキします','onomatope','N4','面接の前はいつもドキドキします。','Mensetsu no mae wa itsumo dokidoki shimasu.','Sebelum wawancara saya selalu deg-degan.'],
            ['ニコニコ','にこにこ','nikoniko','tersenyum ramah','Kata Keterangan','other','ニコニコします','onomatope','N4','いつもニコニコして挨拶します。','Itsumo nikoniko shite aisatsu shimasu.','Selalu menyapa sambil tersenyum ramah.'],
            ['ペラペラ','ぺらぺら','perapera','fasih berbicara','Kata Sifat-na','na_adj','ペラペラです','onomatope','N4','先輩は日本語がペラペラです。','Senpai wa Nihongo ga perapera desu.','Senior sangat fasih berbahasa Jepang.'],
            ['フラフラ','ふらふら','furafura','pusing / sempoyongan','Kata Keterangan','other','フラフラします','onomatope','N3','熱があってフラフラします。','Netsu ga atte furafura shimasu.','Saya demam dan kepala terasa pusing sempoyongan.'],
            ['ズキズキ','ずきずき','zukizuki','nyeri berdenyut','Kata Keterangan','other','ズキズキします','onomatope','N3','朝から頭がズキズキ痛みます。','Asa kara atama ga zukizuki itamimasu.','Sejak pagi kepala saya nyeri berdenyut.'],
            ['ぐっすり','ぐっすり','gussuri','tidur nyenyak sekali','Kata Keterangan','other','—','onomatope','N3','昨日はぐっすり眠れました。','Kinou wa gussuri nemuremashita.','Kemarin saya bisa tidur dengan sangat nyenyak.'],
            ['さっぱり','さっぱり','sappari','segar / bersih / sama sekali tidak','Kata Keterangan','other','—','onomatope','N3','シャワーを浴びてさっぱりしました。','Shawaa o abite sappari shimashita.','Setelah mandi rasanya segar sekali.'],

            // ======================== KEIGO & BISNIS ========================
            ['拝見する','はいけんする','haiken suru','melihat / membaca (Kenjougo)','Kata Kerja','irregular','拝見します (haiken shimasu)','keigo_bisnis','N3','送っていただいた資料を拝見しました。','Okutte itadaita shiryou o haiken shimashita.','Saya telah membaca dokumen yang Anda kirimkan.'],
            ['伺う','うかがう','ukagau','bertanya / berkunjung (Kenjougo)','Kata Kerja','godan','伺います (ukagaimasu)','keigo_bisnis','N3','明日、御社へ伺います。','Ashita, onsha e ukagaimasu.','Besok saya akan berkunjung ke perusahaan Anda.'],
            ['申し上げる','もうしあげる','moushiageru','mengatakan (Kenjougo)','Kata Kerja','ichidan','申し上げます (moushiagemasu)','keigo_bisnis','N2','心よりお礼申し上げます。','Kokoro yori orei moushiagemasu.','Saya mengucapkan terima kasih dari lubuk hati.'],
            ['承知する','しょうちする','shouchi suru','memahami / menyetujui (Kenjougo)','Kata Kerja','irregular','承知いたしました','keigo_bisnis','N3','ご指示の件、承知いたしました。','Go-shiji no ken, shouchi itashimashita.','Mengenai instruksi Anda, baik saya mengerti.'],
            ['かしこまる','かしこまる','kashikomaru','siap melaksanakan (sangat sopan)','Kata Kerja','godan','かしこまりました','keigo_bisnis','N3','かしこまりました。すぐにお持ちします。','Kashikomarimashita. Sugu ni omochi shimasu.','Baik, segera saya bawakan.'],
            ['恐れ入る','おそれいる','osoreiru','mohon maaf / merasa segan','Kata Kerja','godan','恐れ入ります','keigo_bisnis','N2','恐れ入りますが、お名前をお伺いできますか。','Osoreirimasu ga, onamae o oukagai dekimasu ka.','Mohon maaf, bolehkah saya menanyakan nama Anda?'],
            ['おっしゃる','おっしゃる','ossharu','mengatakan (Sonkeigo)','Kata Kerja','godan','おっしゃいます','keigo_bisnis','N4','社長がおっしゃった通りです。','Shachou ga osshatta toori desu.','Benar persis seperti yang dikatakan direktur.'],
            ['いらっしゃる','いらっしゃる','irassharu','ada / pergi / datang (Sonkeigo)','Kata Kerja','godan','いらっしゃいます','keigo_bisnis','N4','田中部長はいらっしゃいますか。','Tanaka buchou wa irasshaimasu ka.','Apakah Kepala Bagian Tanaka ada di tempat?'],
            ['召し上がる','めしあがる','meshiagaru','makan / minum (Sonkeigo)','Kata Kerja','godan','召し上がります','keigo_bisnis','N4','どうぞお召し上がりください。','Douzo omeshiagari kudasai.','Silakan dinikmati makanannya.'],
            ['ご覧になる','ごらんになる','goran ni naru','melihat (Sonkeigo)','Kata Kerja','godan','ご覧になります','keigo_bisnis','N3','こちらの画面をご覧ください。','Kochira no gamen o goran kudasai.','Silakan lihat layar sebelah sini.'],
            ['弊社','へいしゃ','heisha','perusahaan kami (formal)','Kata Benda','other','弊社','keigo_bisnis','N2','弊社は製造業を中心に展開しております。','Heisha wa seizougyou o chuushin ni tenkai shite orimasu.','Perusahaan kami bergerak terutama di bidang manufaktur.'],
            ['御社','おんしゃ','onsha','perusahaan Anda (lisan)','Kata Benda','other','御社','keigo_bisnis','N3','御社の理念に共感し、応募いたしました。','Onsha no rinen ni kyoukan shi, oubo itashimashita.','Saya sejalan dengan visi perusahaan Anda sehingga melamar.'],
            ['報連相','ほうれんそう','hourensou','Lapor, Hubungi, Konsultasi (etika kerja)','Kata Benda','other','報連相を徹底します','keigo_bisnis','N3','職場では報連相を大切にしています。','Shokuba dewa hourensou o taisetsu ni shite imasu.','Di tempat kerja saya mengutamakan Hourensou.'],
            ['納期','のうき','nouki','batas waktu pengiriman / tenggat','Kata Benda','other','納期を守ります','keigo_bisnis','N2','納期に間に合うよう作業を進めます。','Nouki ni maniau you sagyou o susumemasu.','Saya memajukan pekerjaan agar tepat waktu sesuai tenggat.'],
            ['打ち合わせ','うちあわせ','uchiawase','rapat koordinasi / briefing','Kata Benda','other','打ち合わせをします','keigo_bisnis','N3','午後に取引先と打ち合わせがあります。','Gogo ni torihikisaki to uchiawase ga arimasu.','Siang ini ada rapat koordinasi dengan klien.'],

            // ======================== SSW KAIGO ========================
            ['介護','かいご','kaigo','perawatan lansia','Kata Benda','other','介護します','ssw_kaigo','N3','日本で介護の仕事を頑張りたいです。','Nihon de kaigo no shigoto o ganbaritai desu.','Saya ingin bekerja keras di bidang perawatan lansia di Jepang.'],
            ['ご利用者様','ごりようしゃさま','goriyoushasama','pengguna layanan / penghuni panti','Kata Benda','other','ご利用者様','ssw_kaigo','N3','ご利用者様の体調を毎日確認します。','Goriyoushasama no taichou o mainichi kakunin shimasu.','Setiap hari memeriksa kondisi fisik pengguna layanan.'],
            ['車椅子','くるまいす','kurumaisu','kursi roda','Kata Benda','other','車椅子','ssw_kaigo','N4','車椅子のブレーキをかけてから移動します。','Kurumaisu no bureeki o kakete kara idou shimasu.','Mengunci rem kursi roda terlebih dahulu sebelum memindahkan.'],
            ['移乗','いじょう','ijou','memindahkan pasien (misal ke kursi roda)','Kata Benda','other','移乗介助','ssw_kaigo','N2','ベッドから車椅子への移乗を手伝います。','Beddo kara kurumaisu e no ijou o tetsudaimasu.','Membantu pemindahan dari tempat tidur ke kursi roda.'],
            ['排泄','はいせつ','haisetsu','buang air (BAB/BAK)','Kata Benda','other','排泄介助','ssw_kaigo','N2','プライバシーに配慮して排泄介助を行います。','Puraibashii ni hairyo shite haisetsu kaijo o okonaimasu.','Melakukan bantuan ke toilet dengan menjaga privasi.'],
            ['入浴','にゅうよく','nyuuyoku','mandi / berendam','Kata Benda','other','入浴介助','ssw_kaigo','N3','入浴前にお湯の温度を確かめます。','Nyuuyoku mae ni oyu no ondo o tashikamemasu.','Memastikan suhu air hangat sebelum mandi.'],
            ['服薬','ふくやく','fukuyaku','minum obat','Kata Benda','other','服薬確認','ssw_kaigo','N2','食後の服薬を確認してください。','Shokugo no fukuyaku o kakunin shite kudasai.','Tolong pastikan lansia sudah minum obat setelah makan.'],
            ['バイタル','ばいたる','baitaru','tanda vital (tensi, suhu, nadi)','Kata Benda','other','バイタル測定','ssw_kaigo','N3','毎朝バイタルを記録します。','Maiasa baitaru o kiroku shimasu.','Setiap pagi mencatat tanda vital.'],
            ['転倒','てんとう','tentou','terjatuh','Kata Benda','other','転倒防止','ssw_kaigo','N2','廊下の転倒を防ぐため整理整頓します。','Rouka no tentou o fusegu tame seiri seiton shimasu.','Merapikan lorong untuk mencegah lansia terjatuh.'],
            ['褥瘡','じょくそう','jokusou','luka dekubitus / luka baring','Kata Benda','other','褥瘡予防','ssw_kaigo','N1','体位変換をして褥瘡を予防します。','Taii henkan o shite jokusou o yobou shimasu.','Mengubah posisi tidur untuk mencegah luka baring.'],
            ['認知症','にんちしょう','ninchishou','demensia / pikun','Kata Benda','other','認知症ケア','ssw_kaigo','N2','認知症の方には優しく目線を合わせて話します。','Ninchishou no kata niwa yasashiku mesen o awasete hanashimasu.','Berbicara lembut sejajar pandangan mata kepada penderita demensia.'],
            ['見守り','みまもり','mimamori','mengawasi / mendampingi dengan tenang','Kata Benda','other','見守りを行います','ssw_kaigo','N3','自立支援のため、必要以上に出すぎず見守ります。','Jiritsu shien no tame, hitsuyou ijou ni desugizu mimamorimasu.','Demi kemandirian, mengawasi tanpa terlalu mencampuri.'],

            // ======================== SSW RESTORAN / GAISHOKU ========================
            ['接客','せっきゃく','sekkyaku','melayani pelanggan','Kata Benda','other','接客します','ssw_restoran','N3','笑顔で丁寧な接客を心がけています。','Egao de teinei na sekkyaku o kokorogakete imasu.','Saya berusaha melayani pelanggan dengan senyum dan sopan.'],
            ['いらっしゃいませ','いらっしゃいませ','irasshaimase','selamat datang (di toko/restoran)','Ungkapan','other','いらっしゃいませ','ssw_restoran','N5','お客様が入店されたら「いらっしゃいませ」と言います。','Okyakusama ga nyuuten saretara "irasshaimase" to iimasu.','Saat pelanggan masuk, ucapkan "Irasshaimase".'],
            ['お会計','おかいけい','okaikei','pembayaran / kasir','Kata Benda','other','お会計いたします','ssw_restoran','N4','レジにてお会計をお願いいたします。','Reji nite okaikei o onegai itashimasu.','Silakan lakukan pembayaran di kasir.'],
            ['アレルギー','あれるぎー','arerugii','alergi makanan','Kata Benda','other','アレルギー確認','ssw_restoran','N4','食物アレルギーの有無を必ず確認します。','Shokumotsu arerugii no umu o kanarazu kakunin shimasu.','Selalu memastikan ada tidaknya alergi makanan.'],
            ['仕込み','しこみ','shikomi','persiapan bahan masakan sebelum buka','Kata Benda','other','仕込みをします','ssw_restoran','N3','開店前に野菜の仕込みを終わらせます。','Kaiten mae ni yasai no shikomi o owarasemasu.','Menyelesaikan persiapan sayuran sebelum toko buka.'],
            ['盛り付け','もりつけ','moritsuke','menata / menyajikan makanan di piring','Kata Benda','other','盛り付けます','ssw_restoran','N3','お皿に彩りよく盛り付けます。','Osara ni irodori yoku moritsukemasu.','Menata makanan dengan warna menarik di piring.'],
            ['お下げする','おさげする','osage suru','mengambil piring kosong (sopan)','Kata Kerja','irregular','お下げいたします','ssw_restoran','N3','空いたお皿をお下げしてもよろしいですか。','Aita osara o osage shite mo yoroshii desu ka.','Bolehkah saya mengangkat piring yang sudah kosong?'],
            ['領収書','りょうしゅうしょ','ryoushuusho','kuitansi resmi','Kata Benda','other','領収書を発行します','ssw_restoran','N3','領収書のお宛名はいかがいたしますか。','Ryoushuusho no oatenana wa ikaga itashimasu ka.','Atas nama siapa kuitansi ini ditulis?'],

            // ======================== SSW PENGOLAHAN MAKANAN ========================
            ['衛生管理','えいせいかんり','eisei kanri','manajemen higienis / sanitasi','Kata Benda','other','衛生管理を徹底します','ssw_makanan','N3','食品工場では衛生管理が最も重要です。','Shokuhin koujou dewa eisei kanri ga mottomo juuyou desu.','Di pabrik makanan, manajemen higienis adalah yang terpenting.'],
            ['異物混入','いぶつこんにゅう','ibutsu konnyuu','kontaminasi benda asing','Kata Benda','other','異物混入防止','ssw_makanan','N2','毛髪などの異物混入を防ぎます。','Mouhatsu nado no ibutsu konnyuu o fusegimasu.','Mencegah masuknya benda asing seperti rambut.'],
            ['加熱','かねつ','kanetsu','pemanasan / memasak hingga matang','Kata Benda','other','加熱処理','ssw_makanan','N3','中心温度が75度以上になるまで加熱します。','Chuushin ondo ga 75-do ijou ni naru made kanetsu shimasu.','Memanaskan hingga suhu bagian dalam mencapai 75°C ke atas.'],
            ['冷蔵','れいぞう','reizou','pendinginan (kulkas)','Kata Benda','other','冷蔵保存','ssw_makanan','N4','材料はすぐに冷蔵庫へ戻してください。','Zairyou wa sugu ni reizouko e modoshite kudasai.','Segera kembalikan bahan ke dalam kulkas.'],
            ['冷凍','れいとう','reitou','pembekuan (freezer)','Kata Benda','other','冷凍保存','ssw_makanan','N4','冷凍庫の温度はマイナス18度以下です。','Reitouko no ondo wa mainasu 18-do ika desu.','Suhu freezer di bawah minus 18 derajat.'],
            ['賞味期限','しょうみきげん','shoumi kigen','batas baik sebelum (best before)','Kata Benda','other','賞味期限を確認します','ssw_makanan','N3','先入れ先出しで賞味期限を管理します。','Sakiire sakidashi de shoumi kigen o kanri shimasu.','Mengelola tanggal kedaluwarsa dengan sistem FIFO.'],
            ['消費期限','しょうひきげん','shouhi kigen','tanggal kedaluwarsa aman konsumsi','Kata Benda','other','消費期限','ssw_makanan','N3','消費期限が過ぎた食品は廃棄します。','Shouhi kigen ga sugita shokuhin wa haiki shimasu.','Makanan yang lewat batas konsumsi harus dibuang.'],

            // ======================== SSW PERTANIAN & MANUFAKTUR ========================
            ['収穫','しゅうかく','shuukaku','panen','Kata Benda','other','収穫します','ssw_pertanian','N3','朝から畑でトマトを収穫します。','Asa kara hatake de tomato o shuukaku shimasu.','Dari pagi memanen tomat di ladang.'],
            ['肥料','ひりょう','hiryou','pupuk','Kata Benda','other','肥料をまく','ssw_pertanian','N2','野菜の成長に合わせて肥料をやります。','Yasai no seichou ni awasete hiryou o yarimasu.','Memberi pupuk sesuai pertumbuhan sayuran.'],
            ['農薬','のうやく','nouyaku','pestisida','Kata Benda','other','農薬散布','ssw_pertanian','N2','農薬を使う時はマスクと手袋を着用します。','Nouyaku o tsukau toki wa masuku to tebukuro o chakuyou shimasu.','Saat memakai pestisida wajib mengenakan masker dan sarung tangan.'],
            ['ビニールハウス','びにーるはうす','biniiru hausu','rumah kaca plastik (greenhouse)','Kata Benda','other','ビニールハウス','ssw_pertanian','N4','ビニールハウスの中の温度を管理します。','Biniiru hausu no naka no ondo o kanri shimasu.','Mengatur suhu di dalam rumah kaca plastik.'],
            ['検品','けんぴん','kenpin','inspeksi / pemeriksaan barang','Kata Benda','other','検品します','ssw_manufaktur','N3','出荷前に製品の検品を行います。','Shukka mae ni seihin no kenpin o okonaimasu.','Melakukan inspeksi produk sebelum pengiriman.'],
            ['不良品','ふりょうひん','furyouhin','produk cacat / reject','Kata Benda','other','不良品','ssw_manufaktur','N3','不良品を見つけたらすぐ報告してください。','Furyouhin o mitsuketara sugu houkoku shite kudasai.','Jika menemukan produk cacat, segera laporkan.'],
            ['保護具','ほぐぐ','hogogu','alat pelindung diri (APD)','Kata Benda','other','保護具を着用します','ssw_manufaktur','N2','作業中は必ず保護具を着用してください。','Sagyou chuu wa kanarazu hogogu o chakuyou shite kudasai.','Selama bekerja harap selalu memakai APD.'],
            ['溶接','ようせつ','yousetsu','pengelasan','Kata Benda','other','溶接します','ssw_manufaktur','N2','工場で金属の溶接作業を担当しています。','Koujou de kinzoku no yousetsu sagyou o tantou shite imasu.','Saya bertugas mengerjakan pengelasan logam di pabrik.'],
            ['効率化','こうりつか','kouritsuka','efisiensi / peningkatan efisiensi','Kata Benda','other','効率化を図ります','keigo_bisnis','N1','業務の効率化を図るため手順を見直しました。','Gyoumu no kouritsuka o hakaru tame tejun o minaoshimashita.','Meninjau ulang prosedur demi meningkatkan efisiensi kerja.'],
            ['徹底','てってい','tettei','penerapan menyeluruh / ketat','Kata Benda','other','徹底します','keigo_bisnis','N2','安全ルールの徹底をお願いいたします。','Anzen ruuru no tettei o onegai itashimasu.','Mohon penerapan aturan keselamatan secara ketat.'],
            ['消毒','しょうどく','shoudoku','disinfeksi / sterilisasi','Kata Benda','other','アルコール消毒','ssw_makanan','N3','手洗いのあと、アルコールで消毒します。','Tearai no ato, arukooru de shoudoku shimasu.','Setelah cuci tangan, lakukan disinfeksi dengan alkohol.'],

            // ======================== SSW PERTANIAN ========================
            ['収穫','しゅうかく','shuukaku','panen','Kata Benda','other','収穫します','ssw_pertanian','N3','朝早くからトマトを収穫します。','Asa hayaku kara tomato o shuukaku shimasu.','Memanen tomat sejak pagi hari.'],
            ['栽培','さいばい','saibai','budidaya tanaman','Kata Benda','other','栽培します','ssw_pertanian','N2','ビニールハウスで野菜を栽培しています。','Biniiru hausu de yasai o saibai shite imasu.','Membudidayakan sayuran di rumah kaca plastik.'],
            ['種まき','たねまき','tanemaki','menanam benih','Kata Benda','other','種まきをします','ssw_pertanian','N3','春に畑で種まきを行います。','Haru ni hatake de tanemaki o okonaimasu.','Melakukan penanaman benih di ladang saat musim semi.'],
            ['肥料','ひりょう','hiryou','pupuk','Kata Benda','other','肥料をまきます','ssw_pertanian','N3','土の状態を見て肥料を与えます。','Tsuchi no joutai o mite hiryou o ataemasu.','Melihat kondisi tanah lalu memberi pupuk.'],
            ['農薬','のうやく','nouyaku','pestisida','Kata Benda','other','農薬散布','ssw_pertanian','N2','農薬を使う時はマスクと手袋を着用します。','Nouyaku o tsukau toki wa masuku to tebukuro o chakuyou shimasu.','Saat memakai pestisida, kenakan masker dan sarung tangan.'],
            ['選別','せんべつ','senbetsu','penyortiran (ukuran/kualitas)','Kata Benda','other','選別します','ssw_pertanian','N3','収穫したリンゴを大きさごとに選別します。','Shuukaku shita ringo o ookisa goto ni senbetsu shimasu.','Menyortir apel hasil panen berdasarkan ukurannya.'],
            ['出荷','しゅっか','shukka','pengiriman hasil panen ke pasar','Kata Benda','other','出荷します','ssw_pertanian','N3','箱詰めした野菜を市場へ出荷します。','Hakozume shita yasai o ichiba e shukka shimasu.','Mengirim sayuran yang sudah dikemas ke pasar.'],
            ['熱中症','ねっちゅうしょう','necchuushou','heatstroke / sengatan panas','Kata Benda','other','熱中症対策','ssw_pertanian','N3','夏はこまめに水分補給をして熱中症を防ぎます。','Natsu wa komame ni suibun hokyuu o shite necchuushou o fusegimasu.','Saat musim panas sering minum air untuk mencegah heatstroke.'],

            // ======================== SSW MANUFAKTUR ========================
            ['安全第一','あんぜんだいいち','anzen daiichi','keselamatan adalah nomor satu','Kata Benda','other','安全第一','ssw_manufaktur','N4','工場では常に安全第一で行動します。','Koujou dewa tsune ni anzen daiichi de koudou shimasu.','Di pabrik selalu bertindak dengan prinsip keselamatan utama.'],
            ['保護具','ほごぐ','hogogu','alat pelindung diri (APD)','Kata Benda','other','保護具を着用します','ssw_manufaktur','N3','ヘルメットや安全眼鏡などの保護具を忘れないでください。','Herumetto ya anzen megane nado no hogogu o wasurenaide kudasai.','Jangan lupa APD seperti helm dan kacamata pelindung.'],
            ['指差し確認','ゆびさしかくにん','yubisashi kakunin','pengecekan sambil menunjuk & ucap','Kata Benda','other','指差し確認します','ssw_manufaktur','N3','作業前に必ず指差し確認を行います。','Sagyou mae ni kanarazu yubisashi kakunin o okonaimasu.','Sebelum bekerja selalu lakukan pengecekan menunjuk.'],
            ['整理整頓','せいりせいとん','seiri seiton','merapikan & menata (2S dari 5S)','Kata Benda','other','整理整頓します','ssw_manufaktur','N3','工具を使ったら元の場所に戻し、整理整頓します。','Kougu o tsukattara moto no basho ni modoshi, seiri seiton shimasu.','Setelah memakai perkakas, kembalikan ke tempat semula.'],
            ['溶接','ようせつ','yousetsu','pengelasan','Kata Benda','other','溶接作業','ssw_manufaktur','N2','溶接の資格を取得したいです。','Yousetsu no shikaku o shutoku shitai desu.','Saya ingin memperoleh sertifikat pengelasan.'],
            ['組み立て','くみたて','kumitate','perakitan','Kata Benda','other','組み立て作業','ssw_manufaktur','N3','部品の組み立てラインを担当しています。','Buhin no kumitate rain o tantou shite imasu.','Saya bertugas di jalur perakitan komponen.'],
            ['不良品','ふりょうひん','furyouhin','produk cacat','Kata Benda','other','不良品を取り除きます','ssw_manufaktur','N3','検査で不良品が見つかったら報告します。','Kensa de furyouhin ga mitsukattara houkoku shimasu.','Jika ditemukan produk cacat saat inspeksi, segera laporkan.'],
            ['非常停止','ひじょうていし','hijou teishi','tombol berhenti darurat','Kata Benda','other','非常停止ボタン','ssw_manufaktur','N3','異常があれば迷わず非常停止ボタンを押してください。','Ijou ga areba mayowazu hijou teishi botan o oshite kudasai.','Jika ada kejanggalan, jangan ragu menekan tombol stop darurat.'],

            // ======================== N3–N1 TAMBAHAN UMUM ========================
            ['改善','かいぜん','kaizen','perbaikan berkelanjutan','Kata Benda','other','改善します','kerja','N3','作業効率を上げるために改善案を出します。','Sagyou kouritsu o ageru tame ni kaizen-an o dashimasu.','Mengajukan usulan perbaikan untuk meningkatkan efisiensi kerja.'],
            ['効率','こうりつ','kouritsu','efisiensi','Kata Benda','other','効率が良い','kerja','N2','効率よく仕事を終わらせましょう。','Kouritsu yoku shigoto o owarasemashou.','Mari selesaikan pekerjaan dengan efisien.'],
            ['責任感','せきにんかん','sekininkan','rasa tanggung jawab','Kata Benda','other','責任感があります','kerja','N2','責任感を持って業務に取り組みます。','Sekininkan o motte gyoumu ni torikumimasu.','Menjalankan tugas dengan penuh rasa tanggung jawab.'],
            ['積極的','せっきょくてき','sekkyokuteki','proaktif / aktif','Kata Sifat-na','na_adj','積極的です','sifat','N3','分からないことは積極的に質問します。','Wakaranai koto wa sekkyokuteki ni shitsumon shimasu.','Saya proaktif bertanya mengenai hal yang belum dipahami.'],
            ['丁寧','ていねい','teinei','sopan / teliti','Kata Sifat-na','na_adj','丁寧です','sifat','N4','一つひとつの作業を丁寧に行います。','Hitotsu hitotsu no sagyou o teinei ni okonaimasu.','Mengerjakan setiap tugas satu per satu dengan teliti.'],
            ['正確','せいかく','seikaku','akurat / tepat','Kata Sifat-na','na_adj','正確です','sifat','N3','数値を正確に入力してください。','Suuchi o seikaku ni nyuuryoku shite kudasai.','Tolong masukkan angka dengan akurat.'],
            ['不可欠','ふかけつ','fukaketsu','mutlak diperlukan / esensial','Kata Sifat-na','na_adj','不可欠です','sifat','N1','チームワークは仕事の成功に不可欠です。','Chiimuwaaku wa shigoto no seikou ni fukaketsu desu.','Kerja sama tim mutlak diperlukan untuk kesuksesan kerja.'],
            ['尊重する','そんちょうする','sonchou suru','menghormati','Kata Kerja','irregular','尊重します','kegiatan','N2','互いの文化を尊重し合うことが大切です。','Tagai no bunka o sonchou shiau koto ga taisetsu desu.','Saling menghormati budaya satu sama lain itu penting.'],
            ['維持する','いじする','iji suru','mempertahankan / menjaga','Kata Kerja','irregular','維持します','kegiatan','N2','健康を維持するために毎日歩いています。','Kenkou o iji suru tame ni mainichi aruite imasu.','Saya berjalan kaki setiap hari untuk menjaga kesehatan.'],
            ['把握する','はあくする','haaku suru','memahami / menguasai situasi','Kata Kerja','irregular','把握します','kerja','N1','現場の状況を正確に把握しています。','Genba no joukyou o seikaku ni haaku shite imasu.','Memahami situasi lapangan secara akurat.'],
            ['柔軟','じゅうなん','juunan','fleksibel / luwes','Kata Sifat-na','na_adj','柔軟です','sifat','N1','状況に応じて柔軟に対応できます。','Joukyou ni oujite juunan ni taiou dekimasu.','Dapat merespons secara fleksibel sesuai situasi.'],
            ['徹底する','てっていする','tettei suru','menerapkan secara menyeluruh / ketat','Kata Kerja','irregular','徹底します','kerja','N1','安全ルールの遵守を徹底しています。','Anzen ruuru no junshu o tettei shite imasu.','Menerapkan kepatuhan aturan keselamatan secara ketat.'],
        ];

        $existingRows = $this->db->table('kosakata')->select('kata, kanji, hiragana')->get()->getResultArray();
        $existingSet = [];
        foreach ($existingRows as $er) {
            $k1 = trim((string) ($er['kanji'] ?: $er['kata']));
            $k2 = trim((string) ($er['hiragana'] ?? ''));
            $existingSet[$k1 . '|' . $k2] = true;
            $existingSet[$k1] = true;
        }

        $maxOrderRow = $this->db->table('kosakata')->selectMax('urutan')->get()->getRowArray();
        $order = (int) ($maxOrderRow['urutan'] ?? 500) + 1;

        $inserted = 0;
        foreach ($items as $it) {
            [$kanji, $hira, $rom, $arti, $jenis, $gol, $sopan, $tema, $lvl, $exJp, $exRom, $exId] = $it;
            if (isset($existingSet[$kanji . '|' . $hira]) || isset($existingSet[$kanji])) {
                continue;
            }
            $existingSet[$kanji . '|' . $hira] = true;

            $this->db->table('kosakata')->insert([
                'kata'           => $kanji,
                'kanji'          => $kanji,
                'hiragana'       => $hira,
                'romaji'         => $rom,
                'arti'           => $arti,
                'jenis_kata'     => $jenis,
                'golongan_kata'  => $gol,
                'bentuk_sopan'   => $sopan,
                'tema'           => $tema,
                'jlpt_level'     => $lvl,
                'level'          => $lvl,
                'contoh_kalimat' => $exJp,
                'romaji_contoh'  => $exRom,
                'arti_contoh'    => $exId,
                'arti_kalimat'   => $exId,
                'urutan'         => $order++,
            ]);
            $inserted++;
        }

        echo "VocabExpansionSeeder: {$inserted} kosakata baru ditambahkan.\n";
    }
}
