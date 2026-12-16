<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class HiraganaSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->query('SET NAMES utf8mb4');
        $this->db->query('ALTER TABLE `hiragana` MODIFY `karakter` VARCHAR(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL');
        $this->db->table('hiragana')->truncate();

        $rows = [
            // === 1. DASAR / GOJUON (46) ===
            ['あ','a','dasar','vokal','a','あさ','pagi','Bentuk seperti huruf a dengan topi melengkung.',1],
            ['い','i','dasar','vokal','i','いえ','rumah','Dua garis berdiri sejajar seperti huruf i.',2],
            ['う','u','dasar','vokal','u','うえ','atas','Seperti telinga menghadap ke kiri berbunyi u.',3],
            ['え','e','dasar','vokal','e','えき','stasiun','Seperti burung bangau yang sedang melangkah.',4],
            ['お','o','dasar','vokal','o','おかね','uang','Seperti orang menendang bola membentuk huruf o.',5],
            ['か','ka','dasar','ka','a','かさ','payung','Seperti pisau memotong dengan satu titik di kanan.',6],
            ['き','ki','dasar','ka','i','き','pohon','Seperti kunci (key) bergerigi dua.',7],
            ['く','ku','dasar','ka','u','くち','mulut','Seperti paruh burung berkicau ku-ku.',8],
            ['け','ke','dasar','ka','e','けさ','pagi ini','Seperti tiang dan tongkat kayu.',9],
            ['こ','ko','dasar','ka','o','ここ','di sini','Dua garis horizontal seperti dua koin.',10],
            ['さ','sa','dasar','sa','a','さかな','ikan','Seperti tangan memegang tongkat.',11],
            ['し','shi','dasar','sa','i','しごと','pekerjaan','Seperti kail pancing panjang.',12],
            ['す','su','dasar','sa','u','すし','sushi','Ada simpul melingkar di tengah garis.',13],
            ['せ','se','dasar','sa','e','せかい','dunia','Seperti orang duduk di kursi.',14],
            ['そ','so','dasar','sa','o','そら','langit','Satu tarikan zig-zag seperti huruf Z dan C.',15],
            ['た','ta','dasar','ta','a','たべもの','makanan','Seperti huruf t dan a bergabung.',16],
            ['ち','chi','dasar','ta','i','ちから','kekuatan','Mirip angka 5 yang melengkung.',17],
            ['つ','tsu','dasar','ta','u','つき','bulan','Seperti ombak tsunami melengkung.',18],
            ['て','te','dasar','ta','e','て','tangan','Seperti huruf T melengkung di bawah.',19],
            ['と','to','dasar','ta','o','ともだち','teman','Seperti kaki dengan duri kecil.',20],
            ['な','na','dasar','na','a','なまえ','nama','Tanda tambah dengan simpul di kanan bawah.',21],
            ['に','ni','dasar','na','i','にほん','Jepang','Seperti lutut (knee) dilihat dari samping.',22],
            ['ぬ','nu','dasar','na','u','ぬの','kain','Dua garis saling melingkar seperti mie (noodle).',23],
            ['ね','ne','dasar','na','e','ねこ','kucing','Seperti kucing melingkarkan ekornya.',24],
            ['の','no','dasar','na','o','のみもの','minuman','Satu lingkaran seperti rambu dilarang (No).',25],
            ['は','ha','dasar','ha','a','はな','bunga','Seperti huruf H dengan simpul di kanan.',26],
            ['ひ','hi','dasar','ha','i','ひと','orang','Seperti senyum lebar berbunyi hi-hi.',27],
            ['ふ','fu','dasar','ha','u','ふね','kapal','Seperti Gunung Fuji dengan dua awan.',28],
            ['へ','he','dasar','ha','e','へや','kamar','Seperti atap rumah atau gunung kecil.',29],
            ['ほ','ho','dasar','ha','o','ほん','buku','Seperti は dengan tambahan garis atas.',30],
            ['ま','ma','dasar','ma','a','まち','kota','Dua garis horizontal dan satu simpul di bawah.',31],
            ['み','mi','dasar','ma','i','みず','air','Seperti angka 21 yang menyambung.',32],
            ['む','mu','dasar','ma','u','むら','desa','Seperti wajah sapi yang berbunyi moo.',33],
            ['め','me','dasar','ma','e','め','mata','Mirip ぬ tetapi tanpa simpul ekor.',34],
            ['も','mo','dasar','ma','o','もり','hutan','Seperti kail dengan dua umpan (more).',35],
            ['や','ya','dasar','ya','a','やま','gunung','Seperti kepala yak dengan tanduk.',36],
            ['ゆ','yu','dasar','ya','u','ゆき','salju','Seperti ikan berenang ke kiri.',37],
            ['よ','yo','dasar','ya','o','よる','malam','Seperti yo-yo tergantung di tali.',38],
            ['ら','ra','dasar','ra','a','らいねん','tahun depan','Seperti angka 5 yang terbuka.',39],
            ['り','ri','dasar','ra','i','りんご','apel','Dua garis vertikal panjang (reed).',40],
            ['る','ru','dasar','ra','u','るす','tidak di rumah','Seperti angka 3 dengan simpul di bawah.',41],
            ['れ','re','dasar','ra','e','れきし','sejarah','Seperti わ yang kakinya melengkung keluar.',42],
            ['ろ','ro','dasar','ra','o','ろく','enam','Seperti る tanpa simpul di ujung.',43],
            ['わ','wa','dasar','wa','a','わたし','saya','Seperti angsa berleher panjang di atas air.',44],
            ['を','wo','dasar','wa','o','を','partikel objek','Seperti orang melompati rintangan.',45],
            ['ん','n','dasar','n','a','ほん','buku','Seperti huruf n sambung.',46],

            // === 2. DAKUTEN & HANDAKUTEN (25) ===
            ['が','ga','dakuten','ga','a','がっこう','sekolah','か ditambah tanda tenten menjadi ga.',47],
            ['ぎ','gi','dakuten','ga','i','ぎんこう','bank','き ditambah tanda tenten menjadi gi.',48],
            ['ぐ','gu','dakuten','ga','u','ぐあい','kondisi','く ditambah tanda tenten menjadi gu.',49],
            ['げ','ge','dakuten','ga','e','げんき','sehat','け ditambah tanda tenten menjadi ge.',50],
            ['ご','go','dakuten','ga','o','ごはん','nasi','こ ditambah tanda tenten menjadi go.',51],
            ['ざ','za','dakuten','za','a','ざっし','majalah','さ ditambah tanda tenten menjadi za.',52],
            ['じ','ji','dakuten','za','i','じかん','waktu','し ditambah tanda tenten dibaca ji.',53],
            ['ず','zu','dakuten','za','u','ずいぶん','cukup','す ditambah tanda tenten menjadi zu.',54],
            ['ぜ','ze','dakuten','za','e','ぜんぶ','semua','せ ditambah tanda tenten menjadi ze.',55],
            ['ぞ','zo','dakuten','za','o','ぞう','gajah','そ ditambah tanda tenten menjadi zo.',56],
            ['だ','da','dakuten','da','a','だいがく','universitas','た ditambah tanda tenten menjadi da.',57],
            ['ぢ','ji','dakuten','da','i','はなぢ','mimisan','ち ditambah tenten dibaca ji.',58],
            ['づ','zu','dakuten','da','u','つづく','berlanjut','つ ditambah tenten dibaca zu.',59],
            ['で','de','dakuten','da','e','でんしゃ','kereta','て ditambah tanda tenten menjadi de.',60],
            ['ど','do','dakuten','da','o','どこ','di mana','と ditambah tanda tenten menjadi do.',61],
            ['ば','ba','dakuten','ba','a','ばしょ','tempat','は ditambah tanda tenten menjadi ba.',62],
            ['び','bi','dakuten','ba','i','びょういん','rumah sakit','ひ ditambah tanda tenten menjadi bi.',63],
            ['ぶ','bu','dakuten','ba','u','ぶたにく','daging babi','ふ ditambah tanda tenten menjadi bu.',64],
            ['べ','be','dakuten','ba','e','べんきょう','belajar','へ ditambah tanda tenten menjadi be.',65],
            ['ぼ','bo','dakuten','ba','o','ぼうし','topi','ほ ditambah tanda tenten menjadi bo.',66],
            ['ぱ','pa','dakuten','pa','a','ぱっと','seketika','は ditambah tanda maru (lingkaran) menjadi pa.',67],
            ['ぴ','pi','dakuten','pa','i','ぴかぴか','berkilau','ひ ditambah tanda maru menjadi pi.',68],
            ['ぷ','pu','dakuten','pa','u','ぷん','menit (variasi)','ふ ditambah tanda maru menjadi pu.',69],
            ['ぺ','pe','dakuten','pa','e','ぺこぺこ','lapar sekali','へ ditambah tanda maru menjadi pe.',70],
            ['ぽ','po','dakuten','pa','o','ぽかぽか','hangat','ほ ditambah tanda maru menjadi po.',71],

            // === 3. KOMBINASI / YOON (33) ===
            ['きゃ','kya','yoon','kya','a','きゃく','tamu','き + や kecil digabung menjadi kya.',72],
            ['きゅ','kyu','yoon','kya','u','きゅう','sembilan','き + ゆ kecil digabung menjadi kyu.',73],
            ['きょ','kyo','yoon','kya','o','きょう','hari ini','き + よ kecil digabung menjadi kyo.',74],
            ['しゃ','sha','yoon','sha','a','しゃしん','foto','し + や kecil dibaca sha.',75],
            ['しゅ','shu','yoon','sha','u','しゅみ','hobi','し + ゆ kecil dibaca shu.',76],
            ['しょ','sho','yoon','sha','o','しょうゆ','kecap asin','し + よ kecil dibaca sho.',77],
            ['ちゃ','cha','yoon','cha','a','おちゃ','teh','ち + や kecil dibaca cha.',78],
            ['ちゅ','chu','yoon','cha','u','ちゅうい','perhatian','ち + ゆ kecil dibaca chu.',79],
            ['ちょ','cho','yoon','cha','o','ちょっと','sebanyak sedikit','ち + よ kecil dibaca cho.',80],
            ['にゃ','nya','yoon','nya','a','にゃんこ','kucing (imut)','に + や kecil digabung menjadi nya.',81],
            ['にゅ','nyu','yoon','nya','u','にゅうがく','masuk sekolah','に + ゆ kecil digabung menjadi nyu.',82],
            ['にょ','nyo','yoon','nya','o','にょうぼう','istri','に + よ kecil digabung menjadi nyo.',83],
            ['ひゃ','hya','yoon','hya','a','ひゃく','seratus','ひ + や kecil digabung menjadi hya.',84],
            ['ひゅ','hyu','yoon','hya','u','ひゅう','suara angin','ひ + ゆ kecil digabung menjadi hyu.',85],
            ['ひょ','hyo','yoon','hya','o','ひょう','tabel / macan tutul','ひ + よ kecil digabung menjadi hyo.',86],
            ['みゃ','mya','yoon','mya','a','みゃく','denyut nadi','み + や kecil digabung menjadi mya.',87],
            ['みゅ','myu','yoon','mya','u','みゅう','bunyi myu','み + ゆ kecil digabung menjadi myu.',88],
            ['みょ','myo','yoon','mya','o','みょうじ','nama keluarga','み + よ kecil digabung menjadi myo.',89],
            ['りゃ','rya','yoon','rya','a','りゃくご','singkatan','り + や kecil digabung menjadi rya.',90],
            ['りゅ','ryu','yoon','rya','u','りゅうがく','studi luar negeri','り + ゆ kecil digabung menjadi ryu.',91],
            ['りょ','ryo','yoon','rya','o','りょこう','perjalanan','り + よ kecil digabung menjadi ryo.',92],
            ['ぎゃ','gya','yoon','gya','a','ぎゃく','kebalikan','ぎ + や kecil digabung menjadi gya.',93],
            ['ぎゅ','gyu','yoon','gya','u','ぎゅうにゅう','susu sapi','ぎ + ゆ kecil digabung menjadi gyu.',94],
            ['ぎょ','gyo','yoon','gya','o','ぎょうざ','gyoza','ぎ + よ kecil digabung menjadi gyo.',95],
            ['じゃ','ja','yoon','ja','a','じゃがいも','kentang','じ + や kecil dibaca ja.',96],
            ['じゅ','ju','yoon','ja','u','じゅう','sepuluh','じ + ゆ kecil dibaca ju.',97],
            ['じょ','jo','yoon','ja','o','じょうず','pandai','じ + よ kecil dibaca jo.',98],
            ['びゃ','bya','yoon','bya','a','さんびゃく','tiga ratus','び + や kecil digabung menjadi bya.',99],
            ['びゅ','byu','yoon','bya','u','びゅう','suara angin kencang','び + ゆ kecil digabung menjadi byu.',100],
            ['びょ','byo','yoon','bya','o','びょうき','sakit','び + よ kecil digabung menjadi byo.',101],
            ['ぴゃ','pya','yoon','pya','a','ろっぴゃく','enam ratus','ぴ + や kecil digabung menjadi pya.',102],
            ['ぴゅ','pyu','yoon','pya','u','ぴゅう','tiupan angin','ぴ + ゆ kecil digabung menjadi pyu.',103],
            ['ぴょ','pyo','yoon','pya','o','はっぴょう','presentasi','ぴ + よ kecil digabung menjadi pyo.',104],

            // === 4. EKSTENSI: SOKUON & CHOU-ON / VOKAL PANJANG (6) ===
            ['っ','sokuon (konsonan rangkap)','ekstensi','sokuon','a','きって','prangko','つ kecil (sokuon) menggandakan konsonan huruf berikutnya (kitte, zasshi).',105],
            ['ああ','aa (vokal panjang a)','ekstensi','chouon','a','おかあさん','ibu','Vokal a dipanjangkan dua ketukan.',106],
            ['いい','ii (vokal panjang i)','ekstensi','chouon','i','おにいさん','kakak laki-laki','Vokal i dipanjangkan dua ketukan.',107],
            ['うう','uu (vokal panjang u)','ekstensi','chouon','u','くうこう','bandara','Vokal u dipanjangkan dua ketukan.',108],
            ['えい','ei (vokal panjang e)','ekstensi','chouon','e','せんせい','guru','え + い umumnya dibaca ee panjang (sensee).',109],
            ['おう','ou (vokal panjang o)','ekstensi','chouon','o','ありがとう','terima kasih','お + う umumnya dibaca oo panjang (arigatoo).',110],
        ];

        $data = array_map(static fn(array $r): array => [
            'karakter'       => $r[0],
            'romaji'         => $r[1],
            'kategori'       => $r[2],
            'baris'          => $r[3],
            'kolom'          => $r[4],
            'contoh_kata'    => $r[5],
            'arti_contoh'    => $r[6],
            'cara_mengingat' => $r[7],
            'urutan'         => $r[8],
        ], $rows);

        $this->db->table('hiragana')->insertBatch($data);
    }
}
