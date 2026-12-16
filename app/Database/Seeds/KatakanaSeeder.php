<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KatakanaSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->query('SET NAMES utf8mb4');
        $this->db->query('ALTER TABLE `katakana` MODIFY `karakter` VARCHAR(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL');
        $this->db->table('katakana')->truncate();

        $rows = [
            // === 1. DASAR / GOJUON (46) ===
            ['ア','a','dasar','vokal','a','アイス','es krim','Seperti kapak (Axe) mengarah ke bawah.',1],
            ['イ','i','dasar','vokal','i','イス','kursi','Seperti tiang penyangga papan lukis (Easel).',2],
            ['ウ','u','dasar','vokal','u','ウール','wol','Mirip hiragana う tetapi bersudut tegas.',3],
            ['エ','e','dasar','vokal','e','エアコン','AC','Seperti balok I besar atau huruf E.',4],
            ['オ','o','dasar','vokal','o','オレンジ','jeruk','Seperti penyanyi opera mengangkat tangan.',5],
            ['カ','ka','dasar','ka','a','カメラ','kamera','Mirip hiragana か tanpa titik.',6],
            ['キ','ki','dasar','ka','i','キス','ciuman','Seperti bagian atas kunci (Key).',7],
            ['ク','ku','dasar','ka','u','クッキー','kue kering','Seperti paruh burung bersudut tajam.',8],
            ['ケ','ke','dasar','ka','e','ケーキ','kue','Seperti huruf K miring.',9],
            ['コ','ko','dasar','ka','o','コーヒー','kopi','Dua sudut siku membentuk kotak terbuka.',10],
            ['サ','sa','dasar','sa','a','サラダ','salad','Seperti pagar dengan tiang kanan lebih panjang.',11],
            ['シ','shi','dasar','sa','i','シャツ','kemeja','Dua titik vertikal menghadap ke atas (senyum).',12],
            ['ス','su','dasar','sa','u','スーパー','supermarket','Seperti orang bermain ski (Ski/Su).',13],
            ['セ','se','dasar','sa','e','セーター','sweter','Mirip hiragana せ dengan garis tegas.',14],
            ['ソ','so','dasar','sa','o','ソファ','sofa','Satu titik dan satu garis turun dari atas.',15],
            ['タ','ta','dasar','ta','a','タクシー','taksi','Seperti ク dengan satu garis melintang.',16],
            ['チ','chi','dasar','ta','i','チーズ','keju','Seperti penari ceria (Cheerleader).',17],
            ['ツ','tsu','dasar','ta','u','ツアー','tur','Dua titik di atas dan garis turun dari atas.',18],
            ['テ','te','dasar','ta','e','テレビ','televisi','Seperti tiang telepon (Telephone).',19],
            ['ト','to','dasar','ta','o','トマト','tomat','Seperti tiang totem dengan cabang ke kanan.',20],
            ['ナ','na','dasar','na','a','ナイフ','pisau','Seperti tanda tambah melengkung ke kiri.',21],
            ['ニ','ni','dasar','na','i','ニュース','berita','Dua garis horizontal seperti angka dua (Ni).',22],
            ['ヌ','nu','dasar','na','u','ヌードル','mi','Seperti sumpit menyilang di atas mangkuk.',23],
            ['ネ','ne','dasar','na','e','ネクタイ','dasi','Seperti sarang (Nest) di atas tiang.',24],
            ['ノ','no','dasar','na','o','ノート','buku catatan','Satu garis miring dari kanan atas ke kiri bawah.',25],
            ['ハ','ha','dasar','ha','a','ハンバーガー','hamburger','Dua garis terbuka seperti atap rumah.',26],
            ['ヒ','hi','dasar','ha','i','ヒーター','pemanas','Seperti orang menyeringai ke samping.',27],
            ['フ','fu','dasar','ha','u','フォーク','garpu','Satu sudut melengkung seperti tudung.',28],
            ['ヘ','he','dasar','ha','e','ヘリコプター','helikopter','Bentuknya sama persis dengan hiragana へ.',29],
            ['ホ','ho','dasar','ha','o','ホテル','hotel','Seperti salib suci (Holy) dengan dua titik.',30],
            ['マ','ma','dasar','ma','a','マスク','masker','Seperti sudut tajam dengan titik di bawah.',31],
            ['ミ','mi','dasar','ma','i','ミルク','susu','Tiga garis miring sejajar seperti angka tiga.',32],
            ['ム','mu','dasar','ma','u','ムービー','film','Seperti segitiga terbuka di kiri.',33],
            ['メ','me','dasar','ma','e','メニュー','menu','Seperti tanda silang pedang.',34],
            ['モ','mo','dasar','ma','o','モデル','model','Mirip hiragana も tetapi bersudut kotak.',35],
            ['ヤ','ya','dasar','ya','a','ヤクルト','yakult','Mirip hiragana や tanpa titik.',36],
            ['ユ','yu','dasar','ya','u','ユニフォーム','seragam','Seperti huruf U yang diputar ke kiri.',37],
            ['ヨ','yo','dasar','ya','o','ヨーグルト','yogurt','Seperti huruf E terbalik.',38],
            ['ラ','ra','dasar','ra','a','ラーメン','ramen','Seperti kursi malas (Relax).',39],
            ['リ','ri','dasar','ra','i','リモコン','remote','Mirip hiragana り tetapi lurus tegas.',40],
            ['ル','ru','dasar','ra','u','ルール','aturan','Dua kaki berdiri terpisah.',41],
            ['レ','re','dasar','ra','e','レストラン','restoran','Seperti tanda centang tajam.',42],
            ['ロ','ro','dasar','ra','o','ロボット','robot','Bentuk kotak sempurna seperti mulut robot.',43],
            ['ワ','wa','dasar','wa','a','ワイン','anggur','Seperti gelas anggur (Wine).',44],
            ['ヲ','wo','dasar','wa','o','ヲ','partikel objek','Seperti フ dengan satu garis horizontal di dalam.',45],
            ['ン','n','dasar','n','a','パン','roti','Satu titik dan satu garis naik dari bawah.',46],

            // === 2. DAKUTEN & HANDAKUTEN (25) ===
            ['ガ','ga','dakuten','ga','a','ガラス','kaca','カ ditambah tanda tenten menjadi ga.',47],
            ['ギ','gi','dakuten','ga','i','ギター','gitar','キ ditambah tanda tenten menjadi gi.',48],
            ['グ','gu','dakuten','ga','u','グループ','grup','ク ditambah tanda tenten menjadi gu.',49],
            ['ゲ','ge','dakuten','ga','e','ゲーム','game','ケ ditambah tanda tenten menjadi ge.',50],
            ['ゴ','go','dakuten','ga','o','ゴミ','sampah','コ ditambah tanda tenten menjadi go.',51],
            ['ザ','za','dakuten','za','a','デザイン','desain (za)','サ ditambah tanda tenten menjadi za.',52],
            ['ジ','ji','dakuten','za','i','ジュース','jus','シ ditambah tanda tenten dibaca ji.',53],
            ['ズ','zu','dakuten','za','u','チーズ','keju (zu)','ス ditambah tanda tenten menjadi zu.',54],
            ['ゼ','ze','dakuten','za','e','ゼロ','nol','セ ditambah tanda tenten menjadi ze.',55],
            ['ゾ','zo','dakuten','za','o','ゾーン','zona','ソ ditambah tanda tenten menjadi zo.',56],
            ['ダ','da','dakuten','da','a','ダンス','tarian','タ ditambah tanda tenten menjadi da.',57],
            ['ヂ','ji','dakuten','da','i','ヂ','bunyi ji','チ ditambah tenten dibaca ji.',58],
            ['ヅ','zu','dakuten','da','u','ヅ','bunyi zu','ツ ditambah tenten dibaca zu.',59],
            ['デ','de','dakuten','da','e','デパート','department store','テ ditambah tanda tenten menjadi de.',60],
            ['ド','do','dakuten','da','o','ドア','pintu','ト ditambah tanda tenten menjadi do.',61],
            ['バ','ba','dakuten','ba','a','バス','bus','ハ ditambah tanda tenten menjadi ba.',62],
            ['ビ','bi','dakuten','ba','i','ビール','bir','ヒ ditambah tanda tenten menjadi bi.',63],
            ['ブ','bu','dakuten','ba','u','テーブル','meja (bu)','フ ditambah tanda tenten menjadi bu.',64],
            ['ベ','be','dakuten','ba','e','ベッド','tempat tidur','ヘ ditambah tanda tenten menjadi be.',65],
            ['ボ','bo','dakuten','ba','o','ボール','bola','ホ ditambah tanda tenten menjadi bo.',66],
            ['パ','pa','dakuten','pa','a','パン','roti','ハ ditambah tanda maru menjadi pa.',67],
            ['ピ','pi','dakuten','pa','i','ピアノ','piano','ヒ ditambah tanda maru menjadi pi.',68],
            ['プ','pu','dakuten','pa','u','プール','kolam renang','フ ditambah tanda maru menjadi pu.',69],
            ['ペ','pe','dakuten','pa','e','ペン','pulpen','ヘ ditambah tanda maru menjadi pe.',70],
            ['ポ','po','dakuten','pa','o','ポスト','kotak pos','ホ ditambah tanda maru menjadi po.',71],

            // === 3. KOMBINASI / YOON (33) ===
            ['キャ','kya','yoon','kya','a','キャンプ','berkemah','キ + ャ kecil digabung menjadi kya.',72],
            ['キュ','kyu','yoon','kya','u','キュー','antrean / isyarat','キ + ュ kecil digabung menjadi kyu.',73],
            ['キョ','kyo','yoon','kya','o','キョリ','jarak (katakana)','キ + ョ kecil digabung menjadi kyo.',74],
            ['シャ','sha','yoon','sha','a','シャツ','kemeja','シ + ャ kecil dibaca sha.',75],
            ['シュ','shu','yoon','sha','u','シューズ','sepatu','シ + ュ kecil dibaca shu.',76],
            ['ショ','sho','yoon','sha','o','ショッピング','belanja','シ + ョ kecil dibaca sho.',77],
            ['チャ','cha','yoon','cha','a','チャンス','kesempatan','チ + ャ kecil dibaca cha.',78],
            ['チュ','chu','yoon','cha','u','チューリップ','bunga tulip','チ + ュ kecil dibaca chu.',79],
            ['チョ','cho','yoon','cha','o','チョコレート','cokelat','チ + ョ kecil dibaca cho.',80],
            ['ニャ','nya','yoon','nya','a','ニャー','suara kucing','ニ + ャ kecil digabung menjadi nya.',81],
            ['ニュ','nyu','yoon','nya','u','ニュース','berita','ニ + ュ kecil digabung menjadi nyu.',82],
            ['ニョ','nyo','yoon','nya','o','ニョッキ','gnocchi','ニ + ョ kecil digabung menjadi nyo.',83],
            ['ヒャ','hya','yoon','hya','a','ヒャク','seratus (katakana)','ヒ + ャ kecil digabung menjadi hya.',84],
            ['ヒュ','hyu','yoon','hya','u','ヒューズ','sekring','ヒ + ュ kecil digabung menjadi hyu.',85],
            ['ヒョ','hyo','yoon','hya','o','ヒョウ','macan tutul','ヒ + ョ kecil digabung menjadi hyo.',86],
            ['ミャ','mya','yoon','mya','a','ミャンマー','Myanmar','ミ + ャ kecil digabung menjadi mya.',87],
            ['ミュ','myu','yoon','mya','u','ミュージック','musik','ミ + ュ kecil digabung menjadi myu.',88],
            ['ミョ','myo','yoon','mya','o','ミョウバン','tawas','ミ + ョ kecil digabung menjadi myo.',89],
            ['リャ','rya','yoon','rya','a','リャク','singkatan (katakana)','リ + ャ kecil digabung menjadi rya.',90],
            ['リュ','ryu','yoon','rya','u','リュック','ransel','リ + ュ kecil digabung menjadi ryu.',91],
            ['リョ','ryo','yoon','rya','o','リョウリ','masakan (katakana)','リ + ョ kecil digabung menjadi ryo.',92],
            ['ギャ','gya','yoon','gya','a','ギャラリー','galeri','ギ + ャ kecil digabung menjadi gya.',93],
            ['ギュ','gyu','yoon','gya','u','レギュラー','reguler (gyu)','ギ + ュ kecil digabung menjadi gyu.',94],
            ['ギョ','gyo','yoon','gya','o','ギョーザ','gyoza','ギ + ョ kecil digabung menjadi gyo.',95],
            ['ジャ','ja','yoon','ja','a','ジャケット','jaket','ジ + ャ kecil dibaca ja.',96],
            ['ジュ','ju','yoon','ja','u','ジュース','jus','ジ + ュ kecil dibaca ju.',97],
            ['ジョ','jo','yoon','ja','o','ジョギング','joging','ジ + ョ kecil dibaca jo.',98],
            ['ビャ','bya','yoon','bya','a','ビャクヤ','malam putih','ビ + ャ kecil digabung menjadi bya.',99],
            ['ビュ','byu','yoon','bya','u','ビューティー','kecantikan','ビ + ュ kecil digabung menjadi byu.',100],
            ['ビョ','byo','yoon','bya','o','ビョウイン','rumah sakit (katakana)','ビ + ョ kecil digabung menjadi byo.',101],
            ['ピャ','pya','yoon','pya','a','ピャ','bunyi pya','ピ + ャ kecil digabung menjadi pya.',102],
            ['ピュ','pyu','yoon','pya','u','コンピュータ','komputer','ピ + ュ kecil digabung menjadi pyu.',103],
            ['ピョ','pyo','yoon','pya','o','ピョン','melompat','ピ + ョ kecil digabung menjadi pyo.',104],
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

        $this->db->table('katakana')->insertBatch($data);
    }
}
