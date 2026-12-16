-- Database aplikasi web belajar bahasa Jepang (nihongo-manabu)
-- Stack: PHP + CodeIgniter 4 + MySQL (XAMPP)
-- Cara pakai: import file ini lewat phpMyAdmin, atau jalankan:
--   mysql -u root -p < database-nihongo-manabu.sql

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS nihongo_manabu
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE nihongo_manabu;

-- ============================================================
-- Tabel kana: hiragana dan katakana
-- ============================================================
CREATE TABLE IF NOT EXISTS kana (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  huruf VARCHAR(10) NOT NULL,
  romaji VARCHAR(10) NOT NULL,
  jenis ENUM('hiragana', 'katakana') NOT NULL,
  baris VARCHAR(20) NOT NULL,
  kolom ENUM('a', 'i', 'u', 'e', 'o') NOT NULL,
  contoh_kata VARCHAR(50) DEFAULT NULL,
  arti VARCHAR(100) DEFAULT NULL,
  cara_mengingat VARCHAR(255) DEFAULT NULL,
  urutan INT UNSIGNED NOT NULL DEFAULT 0,
  UNIQUE KEY uq_kana (jenis, huruf)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel kanji dasar
-- ============================================================
CREATE TABLE IF NOT EXISTS kanji (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  karakter VARCHAR(10) NOT NULL,
  arti VARCHAR(100) NOT NULL,
  bacaan_on VARCHAR(50) DEFAULT NULL,
  bacaan_kun VARCHAR(50) DEFAULT NULL,
  contoh_kata VARCHAR(50) DEFAULT NULL,
  arti_contoh VARCHAR(100) DEFAULT NULL,
  level ENUM('dasar', 'menengah', 'lanjut') NOT NULL DEFAULT 'dasar',
  urutan INT UNSIGNED NOT NULL DEFAULT 0,
  category VARCHAR(50) DEFAULT NULL,
  strokes INT UNSIGNED DEFAULT NULL,
  examples TEXT DEFAULT NULL,
  UNIQUE KEY uq_kanji (karakter)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel kosakata per tema
-- ============================================================
CREATE TABLE IF NOT EXISTS kosakata (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kata VARCHAR(100) NOT NULL,
  romaji VARCHAR(100) NOT NULL,
  arti VARCHAR(150) NOT NULL,
  tema VARCHAR(50) NOT NULL,
  contoh_kalimat VARCHAR(255) DEFAULT NULL,
  arti_kalimat VARCHAR(255) DEFAULT NULL,
  level ENUM('dasar', 'menengah', 'lanjut') NOT NULL DEFAULT 'dasar',
  urutan INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel kalimat sehari-hari
-- ============================================================
CREATE TABLE IF NOT EXISTS kalimat (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pola VARCHAR(100) NOT NULL,
  kalimat_jepang VARCHAR(255) NOT NULL,
  romaji VARCHAR(255) NOT NULL,
  arti VARCHAR(255) NOT NULL,
  penjelasan TEXT DEFAULT NULL,
  urutan INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel partikel
-- ============================================================
CREATE TABLE IF NOT EXISTS partikel (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  partikel VARCHAR(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  romaji VARCHAR(10) NOT NULL,
  fungsi VARCHAR(150) NOT NULL,
  contoh_kalimat VARCHAR(255) NOT NULL,
  arti_kalimat VARCHAR(255) NOT NULL,
  penjelasan TEXT DEFAULT NULL,
  urutan INT UNSIGNED NOT NULL DEFAULT 0,
  pattern VARCHAR(200) DEFAULT NULL,
  examples TEXT DEFAULT NULL,
  notes TEXT DEFAULT NULL,
  UNIQUE KEY uq_partikel (partikel)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabel pengguna, progres, dan hasil kuis
-- ============================================================
CREATE TABLE IF NOT EXISTS pengguna (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_pengguna_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS progres (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pengguna_id INT UNSIGNED NOT NULL,
  jenis_materi ENUM('hiragana', 'katakana', 'kanji', 'kosakata', 'kalimat', 'partikel') NOT NULL,
  materi_id INT UNSIGNED DEFAULT NULL,
  baris VARCHAR(20) DEFAULT NULL,
  skor INT UNSIGNED NOT NULL DEFAULT 0,
  terakhir_latihan TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_progres_pengguna FOREIGN KEY (pengguna_id)
    REFERENCES pengguna (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS hasil_kuis (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pengguna_id INT UNSIGNED NOT NULL,
  jenis_kuis VARCHAR(50) NOT NULL,
  skor INT UNSIGNED NOT NULL DEFAULT 0,
  total INT UNSIGNED NOT NULL DEFAULT 0,
  tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_hasil_kuis_pengguna FOREIGN KEY (pengguna_id)
    REFERENCES pengguna (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Data awal: hiragana dasar (46 huruf)
-- ============================================================
INSERT INTO kana (huruf, romaji, jenis, baris, kolom, contoh_kata, arti, urutan) VALUES
('あ','a','hiragana','vokal','a','あさ','pagi',1),
('い','i','hiragana','vokal','i','いえ','rumah',2),
('う','u','hiragana','vokal','u','うえ','atas',3),
('え','e','hiragana','vokal','e','えき','stasiun',4),
('お','o','hiragana','vokal','o','おかね','uang',5),
('か','ka','hiragana','ka','a','かさ','payung',6),
('き','ki','hiragana','ka','i','き','pohon',7),
('く','ku','hiragana','ka','u','くち','mulut',8),
('け','ke','hiragana','ka','e','けさ','pagi ini',9),
('こ','ko','hiragana','ka','o','ここ','di sini',10),
('さ','sa','hiragana','sa','a','さかな','ikan',11),
('し','shi','hiragana','sa','i','しごと','pekerjaan',12),
('す','su','hiragana','sa','u','すし','sushi',13),
('せ','se','hiragana','sa','e','せかい','dunia',14),
('そ','so','hiragana','sa','o','そら','langit',15),
('た','ta','hiragana','ta','a','たべもの','makanan',16),
('ち','chi','hiragana','ta','i','ちから','kekuatan',17),
('つ','tsu','hiragana','ta','u','つき','bulan',18),
('て','te','hiragana','ta','e','て','tangan',19),
('と','to','hiragana','ta','o','ともだち','teman',20),
('な','na','hiragana','na','a','なまえ','nama',21),
('に','ni','hiragana','na','i','にほん','Jepang',22),
('ぬ','nu','hiragana','na','u','ぬの','kain',23),
('ね','ne','hiragana','na','e','ねこ','kucing',24),
('の','no','hiragana','na','o','のみもの','minuman',25),
('は','ha','hiragana','ha','a','はな','bunga',26),
('ひ','hi','hiragana','ha','i','ひと','orang',27),
('ふ','fu','hiragana','ha','u','ふね','kapal',28),
('へ','he','hiragana','ha','e','へや','kamar',29),
('ほ','ho','hiragana','ha','o','ほん','buku',30),
('ま','ma','hiragana','ma','a','まち','kota',31),
('み','mi','hiragana','ma','i','みず','air',32),
('む','mu','hiragana','ma','u','むら','desa',33),
('め','me','hiragana','ma','e','め','mata',34),
('も','mo','hiragana','ma','o','もり','hutan',35),
('や','ya','hiragana','ya','a','やま','gunung',36),
('ゆ','yu','hiragana','ya','u','ゆき','salju',37),
('よ','yo','hiragana','ya','o','よる','malam',38),
('ら','ra','hiragana','ra','a','らいねん','tahun depan',39),
('り','ri','hiragana','ra','i','りんご','apel',40),
('る','ru','hiragana','ra','u','るす','tidak di rumah',41),
('れ','re','hiragana','ra','e','れきし','sejarah',42),
('ろ','ro','hiragana','ra','o','ろく','enam',43),
('わ','wa','hiragana','wa','a','わたし','saya',44),
('を','wo','hiragana','wa','o','を','partikel objek',45),
('ん','n','hiragana','n','a','ほん','buku',46);

-- ============================================================
-- Data awal: katakana dasar (46 huruf)
-- ============================================================
INSERT INTO kana (huruf, romaji, jenis, baris, kolom, contoh_kata, arti, urutan) VALUES
('ア','a','katakana','vokal','a','アイス','es krim',1),
('イ','i','katakana','vokal','i','イス','kursi',2),
('ウ','u','katakana','vokal','u','ウール','wol',3),
('エ','e','katakana','vokal','e','エアコン','AC',4),
('オ','o','katakana','vokal','o','オレンジ','jeruk',5),
('カ','ka','katakana','ka','a','カメラ','kamera',6),
('キ','ki','katakana','ka','i','キス','ciuman',7),
('ク','ku','katakana','ka','u','クッキー','kue kering',8),
('ケ','ke','katakana','ka','e','ケーキ','kue',9),
('コ','ko','katakana','ka','o','コーヒー','kopi',10),
('サ','sa','katakana','sa','a','サラダ','salad',11),
('シ','shi','katakana','sa','i','シャツ','kemeja',12),
('ス','su','katakana','sa','u','スーパー','supermarket',13),
('セ','se','katakana','sa','e','セーター','sweter',14),
('ソ','so','katakana','sa','o','ソファ','sofa',15),
('タ','ta','katakana','ta','a','タクシー','taksi',16),
('チ','chi','katakana','ta','i','チーズ','keju',17),
('ツ','tsu','katakana','ta','u','ツアー','tur',18),
('テ','te','katakana','ta','e','テレビ','televisi',19),
('ト','to','katakana','ta','o','トマト','tomat',20),
('ナ','na','katakana','na','a','ナイフ','pisau',21),
('ニ','ni','katakana','na','i','ニュース','berita',22),
('ヌ','nu','katakana','na','u','ヌードル','mi',23),
('ネ','ne','katakana','na','e','ネクタイ','dasi',24),
('ノ','no','katakana','na','o','ノート','buku catatan',25),
('ハ','ha','katakana','ha','a','ハンバーガー','hamburger',26),
('ヒ','hi','katakana','ha','i','ヒーター','pemanas',27),
('フ','fu','katakana','ha','u','フォーク','garpu',28),
('ヘ','he','katakana','ha','e','ヘリコプター','helikopter',29),
('ホ','ho','katakana','ha','o','ホテル','hotel',30),
('マ','ma','katakana','ma','a','マスク','masker',31),
('ミ','mi','katakana','ma','i','ミルク','susu',32),
('ム','mu','katakana','ma','u','ムービー','film',33),
('メ','me','katakana','ma','e','メニュー','menu',34),
('モ','mo','katakana','ma','o','モデル','model',35),
('ヤ','ya','katakana','ya','a','ヤクルト','yakult',36),
('ユ','yu','katakana','ya','u','ユニフォーム','seragam',37),
('ヨ','yo','katakana','ya','o','ヨーグルト','yogurt',38),
('ラ','ra','katakana','ra','a','ラーメン','ramen',39),
('リ','ri','katakana','ra','i','リモコン','remote',40),
('ル','ru','katakana','ra','u','ルール','aturan',41),
('レ','re','katakana','ra','e','レストラン','restoran',42),
('ロ','ro','katakana','ra','o','ロボット','robot',43),
('ワ','wa','katakana','wa','a','ワイン','anggur',44),
('ヲ','wo','katakana','wa','o','ヲ','partikel objek',45),
('ン','n','katakana','n','a','パン','roti',46);

-- Perbaiki romaji ノ yang tertulis huruf
UPDATE kana SET romaji = 'no' WHERE jenis = 'katakana' AND huruf = 'ノ';

-- ============================================================
-- Data awal: kanji dasar
-- ============================================================
INSERT INTO kanji (karakter, arti, bacaan_on, bacaan_kun, contoh_kata, arti_contoh, urutan) VALUES
('一','satu','ichi','hito','一人','satu orang',1),
('二','dua','ni','futa','二人','dua orang',2),
('三','tiga','san','mi','三人','tiga orang',3),
('日','hari, matahari','nichi','hi','今日','hari ini',4),
('月','bulan','getsu','tsuki','月曜日','hari Senin',5),
('人','orang','jin','hito','日本人','orang Jepang',6),
('大','besar','dai','oo','大きい','besar',7),
('小','kecil','shou','chii','小さい','kecil',8),
('山','gunung','san','yama','富士山','Gunung Fuji',9),
('川','sungai','sen','kawa','川','sungai',10),
('安全','keselamatan','anzen',NULL,'安全第一','keselamatan nomor satu',11),
('仕事','pekerjaan','shigoto',NULL,'仕事','pekerjaan',12),
('工場','pabrik','koujou',NULL,'工場','pabrik',13);

INSERT IGNORE INTO kanji (karakter, arti, bacaan_on, bacaan_kun, contoh_kata, arti_contoh, level, urutan, category, strokes) VALUES
('上','atas','jou','ue','上手','pandai', 'dasar',14,'Tempat & Arah',3),
('下','bawah','ka','shita','地下鉄','kereta bawah tanah','dasar',15,'Tempat & Arah',3),
('中','tengah','chuu','naka','中国','Tiongkok','dasar',16,'Tempat & Arah',4),
('水','air','sui','mizu','水曜日','hari Rabu','dasar',17,'Alam',4),
('火','api','ka','hi','火曜日','hari Selasa','dasar',18,'Alam',4),
('木','pohon','moku','ki','木曜日','hari Kamis','dasar',19,'Alam',4),
('金','emas, uang','kin','kane','金曜日','hari Jumat','dasar',20,'Waktu & Alam',8);

-- ============================================================
-- Data awal: kosakata per tema
-- ============================================================
INSERT INTO kosakata (kata, romaji, arti, tema, contoh_kalimat, arti_kalimat, urutan) VALUES
('おはよう','ohayou','selamat pagi','sapaan','おはようございます。','Selamat pagi.',1),
('こんにちは','konnichiwa','selamat siang','sapaan','こんにちは。','Selamat siang.',2),
('ありがとう','arigatou','terima kasih','sapaan','ありがとうございます。','Terima kasih.',3),
('すみません','sumimasen','permisi, maaf','sapaan','すみません。','Permisi.',4),
('食べる','taberu','makan','kegiatan','ごはんを食べます。','Saya makan nasi.',5),
('飲む','nomu','minum','kegiatan','水を飲みます。','Saya minum air.',6),
('行く','iku','pergi','kegiatan','学校へ行きます。','Saya pergi ke sekolah.',7),
('来る','kuru','datang','kegiatan','友達が来ます。','Teman datang.',8),
('見る','miru','melihat','kegiatan','テレビを見ます。','Saya menonton televisi.',9),
('今日','kyou','hari ini','waktu','今日は暑いです。','Hari ini panas.',10),
('明日','ashita','besok','waktu','明日行きます。','Besok saya pergi.',11),
('朝','asa','pagi','waktu','朝ごはんを食べます。','Saya makan sarapan.',12),
('夜','yoru','malam','waktu','夜は寒いです。','Malam dingin.',13),
('家','ie','rumah','tempat','家で勉強します。','Saya belajar di rumah.',14),
('学校','gakkou','sekolah','tempat','学校へ行きます。','Saya pergi ke sekolah.',15),
('駅','eki','stasiun','tempat','駅は近いです。','Stasiun dekat.',16),
('店','mise','toko','tempat','店で買います。','Saya membeli di toko.',17),
('安全','anzen','keselamatan','kerja','安全第一です。','Keselamatan nomor satu.',18),
('仕事','shigoto','pekerjaan','kerja','仕事をします。','Saya bekerja.',19),
('食べ物','tabemono','makanan','kerja','食べ物を作ります。','Saya membuat makanan.',20),
('機械','kikai','mesin','kerja','機械を使います。','Saya memakai mesin.',21),
('大きい','ookii','besar','sifat','大きい家です。','Rumah besar.',22),
('小さい','chiisai','kecil','sifat','小さい犬です。','Anjing kecil.',23),
('新しい','atarashii','baru','sifat','新しい本です。','Buku baru.',24),
('古い','furui','lama','sifat','古い車です。','Mobil lama.',25);

INSERT IGNORE INTO kosakata (kata, romaji, arti, tema, contoh_kalimat, arti_kalimat, urutan) VALUES
('おやすみ','oyasumi','selamat malam','sapaan','おやすみなさい。','Selamat tidur.',26),
('はい','hai','ya','sapaan','はい、分かります。','Ya, saya mengerti.',27),
('いいえ','iie','tidak','sapaan','いいえ、違います。','Tidak, itu tidak benar.',28),
('一','ichi','satu','waktu','一人です。','Satu orang.',29),
('二','ni','dua','waktu','二時です。','Jam dua.',30),
('三','san','tiga','waktu','三日です。','Tanggal tiga.',31),
('日曜日','nichiyoubi','hari Minggu','waktu','日曜日休みます。','Saya libur hari Minggu.',32),
('今','ima','sekarang','waktu','今行きます。','Saya pergi sekarang.',33),
('母','haha','ibu','keluarga','母は先生です。','Ibu adalah guru.',34),
('父','chichi','ayah','keluarga','父は会社員です。','Ayah adalah karyawan.',35),
('兄','ani','kakak laki-laki','keluarga','兄がいます。','Saya punya kakak laki-laki.',36),
('姉','ane','kakak perempuan','keluarga','姉と行きます。','Saya pergi bersama kakak perempuan.',37),
('友達','tomodachi','teman','keluarga','友達です。','Ini teman.',38),
('パン','pan','roti','makanan','パンを食べます。','Saya makan roti.',39),
('お茶','ocha','teh','makanan','お茶を飲みます。','Saya minum teh.',40),
('水','mizu','air','makanan','水を飲みます。','Saya minum air.',41),
('肉','niku','daging','makanan','肉を買います。','Saya membeli daging.',42),
('魚','sakana','ikan','makanan','魚が好きです。','Saya suka ikan.',43),
('右','migi','kanan','tempat','右へ行きます。','Pergi ke kanan.',44),
('左','hidari','kiri','tempat','左です。','Di sebelah kiri.',45),
('前','mae','depan','tempat','駅の前です。','Di depan stasiun.',46),
('後ろ','ushiro','belakang','tempat','後ろにいます。','Berada di belakang.',47),
('買う','kau','membeli','kegiatan','店で買います。','Saya membeli di toko.',48),
('見せる','miseru','menunjukkan','kegiatan','本を見せます。','Saya menunjukkan buku.',49),
('働く','hataraku','bekerja','kegiatan','工場で働きます。','Saya bekerja di pabrik.',50);

-- ============================================================
-- Data awal: kalimat sehari-hari
-- ============================================================
INSERT INTO kalimat (pola, kalimat_jepang, romaji, arti, penjelasan, urutan) VALUES
('A は B です','私はイフサンです。','Watashi wa Ihsan desu.','Saya Ihsan.','Pola perkenalan diri paling dasar.',1),
('A は B です','これは本です。','Kore wa hon desu.','Ini buku.','Kore untuk benda dekat pembicara.',2),
('A を V ます','朝ごはんを食べます。','Asa gohan wo tabemasu.','Saya makan sarapan.','Partikel wo menandai objek.',3),
('A へ V ます','明日学校へ行きます。','Ashita gakkou e ikimasu.','Besok saya pergi ke sekolah.','Partikel e menandai arah tujuan.',4),
('A は何ですか','これは何ですか。','Kore wa nan desu ka?','Ini apa?','Partikel ka di akhir membuat kalimat tanya.',5),
('A で V ます','家で勉強します。','Ie de benkyou shimasu.','Saya belajar di rumah.','Partikel de menandai tempat kegiatan.',6),
('A と V ます','友達と行きます。','Tomodachi to ikimasu.','Saya pergi bersama teman.','Partikel to berarti bersama.',7),
('A も V ます','私も行きます。','Watashi mo ikimasu.','Saya juga pergi.','Partikel mo berarti juga.',8);

-- ============================================================
-- Data awal: partikel
-- ============================================================
INSERT INTO partikel (partikel, romaji, fungsi, contoh_kalimat, arti_kalimat, penjelasan, urutan) VALUES
('は','wa','penanda topik kalimat','私はイフサンです。','Saya Ihsan.','Ditulis ha, dibaca wa. Menandai topik yang dibicarakan.',1),
('が','ga','penanda subjek, penekanan','猫がいます。','Ada kucing.','Menekankan subjek, sering untuk informasi baru.',2),
('を','wo','penanda objek','ごはんを食べます。','Saya makan nasi.','Objek yang dikenai kata kerja.',3),
('に','ni','tujuan, waktu, keberadaan','学校に行きます。','Saya pergi ke sekolah.','Untuk tujuan, jam, dan tempat keberadaan.',4),
('へ','e','arah tujuan','日本へ行きます。','Saya pergi ke Jepang.','Ditulis he, dibaca e. Fokus pada arah.',5),
('で','de','tempat kegiatan, cara','家で勉強します。','Saya belajar di rumah.','Tempat berlangsungnya kegiatan.',6),
('と','to','bersama, dan','友達と行きます。','Saya pergi bersama teman.','Juga menghubungkan dua kata benda.',7),
('も','mo','juga','私も行きます。','Saya juga pergi.','Menggantikan wa atau ga untuk arti juga.',8),
('の','no','kepemilikan, penghubung kata benda','私の本です。','Ini buku saya.','Menghubungkan dua kata benda.',9),
('か','ka','penanda pertanyaan','これは何ですか。','Ini apa?','Diletakkan di akhir kalimat tanya.',10);
