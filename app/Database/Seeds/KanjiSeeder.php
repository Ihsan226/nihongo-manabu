<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KanjiSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->query('SET NAMES utf8mb4');
        $this->db->table('kanji')->truncate();

        // Format: [karakter, onyomi, kunyomi, arti, kategori, contoh_kata, arti_contoh, cara_mengingat, strokes, urutan]
        $rows = [
            // === 1. ANGKA & WAKTU (29) ===
            ['一','ichi / itsu','hito(tsu)','satu','Angka & Waktu','一人 (hitori)','satu orang','Satu garis horizontal melambangkan angka satu.',1,1],
            ['二','ni','futa(tsu)','dua','Angka & Waktu','二人 (futari)','dua orang','Dua garis horizontal melambangkan angka dua.',2,2],
            ['三','san','mit(tsu)','tiga','Angka & Waktu','三人 (sannin)','tiga orang','Tiga garis horizontal melambangkan angka tiga.',3,3],
            ['四','shi','yon / yot(tsu)','empat','Angka & Waktu','四月 (shigatsu)','bulan April','Kotak dengan dua garis di dalam seperti 4 sisi.',5,4],
            ['五','go','itsu(tsu)','lima','Angka & Waktu','五円 (goen)','lima yen','Bentuk angka lima yang tersusun dari garis menyilang.',4,5],
            ['六','roku','mut(tsu)','enam','Angka & Waktu','六時 (rokuji)','jam enam','Atap dengan dua kaki terbuka melambangkan enam.',4,6],
            ['七','shichi','nana(tsu)','tujuh','Angka & Waktu','七日 (nanoka)','tanggal tujuh','Seperti angka 7 yang terbalik dan melengkung.',2,7],
            ['八','hachi','yat(tsu)','delapan','Angka & Waktu','八百屋 (yaoya)','toko sayur','Dua garis miring terbuka seperti gunung delapan.',2,8],
            ['九','kyuu / ku','kokono(tsu)','sembilan','Angka & Waktu','九月 (kugatsu)','bulan September','Seperti tangan menekuk menghitung sembilan.',2,9],
            ['十','juu','too','sepuluh','Angka & Waktu','十分 (juppun)','sepuluh menit','Tanda tambah (+) melambangkan sepuluh jari lengkap.',2,10],
            ['百','hyaku','—','seratus','Angka & Waktu','百円 (hyakuen)','seratus yen','Satu (一) di atas putih (白) berarti seratus.',6,11],
            ['千','sen','chi','seribu','Angka & Waktu','千円 (senen)','seribu yen','Satu garis miring di atas sepuluh (十).',3,12],
            ['万','man / ban','—','sepuluh ribu','Angka & Waktu','一万円 (ichiman-en)','sepuluh ribu yen','Bentuk sudut terbuka melambangkan jumlah besar.',3,13],
            ['日','nichi / jitsu','hi / ka','hari, matahari','Angka & Waktu','今日 (kyou)','hari ini','Kotak dengan garis tengah melambangkan matahari.',4,14],
            ['月','getsu / gatsu','tsuki','bulan','Angka & Waktu','月曜日 (getsuyoubi)','hari Senin','Bentuk bulan sabit dengan dua garis awan.',4,15],
            ['火','ka','hi','api','Angka & Waktu','火曜日 (kayoubi)','hari Selasa','Seperti orang berlari menjauhi kobaran api.',4,16],
            ['水','sui','mizu','air','Angka & Waktu','水曜日 (suiyoubi)','hari Rabu','Aliran sungai utama dengan percikan air di kiri kanan.',4,17],
            ['木','moku / boku','ki','pohon, kayu','Angka & Waktu','木曜日 (mokuyoubi)','hari Kamis','Batang pohon dengan dahan dan akar.',4,18],
            ['金','kin / kon','kane','emas, uang','Angka & Waktu','金曜日 (kinyoubi)','hari Jumat','Atap tambang dengan bongkahan emas di dalam tanah.',8,19],
            ['土','do / to','tsuchi','tanah','Angka & Waktu','土曜日 (doyoubi)','hari Sabtu','Tunas tumbuh di atas permukaan tanah.',3,20],
            ['年','nen','toshi','tahun','Angka & Waktu','今年 (kotoshi)','tahun ini','Tumbuhan padi yang dipanen sekali setahun.',6,21],
            ['時','ji','toki','jam, waktu','Angka & Waktu','時間 (jikan)','waktu','Matahari (日) di atas kuil (寺) penanda waktu.',10,22],
            ['分','fun / bun','wa(keru)','menit, membagi','Angka & Waktu','五分 (gofun)','lima menit','Pisau (刀) membagi sesuatu menjadi delapan (八).',4,23],
            ['半','han','naka(ba)','setengah','Angka & Waktu','一時半 (ichijihan)','jam setengah dua','Garis membelah bagian kanan dan kiri sama rata.',5,24],
            ['今','kon / kin','ima','sekarang','Angka & Waktu','今日 (kyou)','hari ini','Atap yang menampung momen saat ini.',4,25],
            ['午','go','—','siang, tengah hari','Angka & Waktu','午前 (gozen)','pagi / AM','Bentuk alu penumbuk saat matahari di puncak.',4,26],
            ['前','zen','mae','sebelum, depan','Angka & Waktu','名前 (namae)','nama','Bulan dan pisau melambangkan langkah ke depan.',9,27],
            ['後','go / kou','ushi(ro) / ato','sesudah, belakang','Angka & Waktu','午後 (gogo)','siang-sore / PM','Langkah kaki kecil mengikuti dari belakang.',9,28],
            ['週','shuu','—','minggu (pekan)','Angka & Waktu','来週 (raishuu)','minggu depan','Perputaran hari yang kembali setiap pekan.',11,29],

            // === 2. ORANG & KELUARGA (21) ===
            ['人','jin / nin','hito','orang','Orang & Keluarga','日本人 (nihonjin)','orang Jepang','Dua kaki orang yang sedang berjalan.',2,30],
            ['男','dan / nan','otoko','laki-laki','Orang & Keluarga','男の子 (otokonoko)','anak laki-laki','Tenaga (力) yang bekerja di sawah (田).',7,31],
            ['女','jo / nyo','onna','perempuan','Orang & Keluarga','女の人 (onnanohito)','wanita','Siluet perempuan yang sedang duduk anggun.',3,32],
            ['子','shi / su','ko','anak','Orang & Keluarga','子ども (kodomo)','anak-anak','Bayi dengan kedua tangan terentang.',3,33],
            ['父','fu','chichi','ayah','Orang & Keluarga','お父さん (otousan)','ayah (sopan)','Dua tangan memegang kapak pelindung keluarga.',4,34],
            ['母','bo','haha','ibu','Orang & Keluarga','お母さん (okaasan)','ibu (sopan)','Sosok ibu yang memeluk dan menyusui anak.',5,35],
            ['兄','kei / kyou','ani','kakak laki-laki','Orang & Keluarga','お兄さん (oniisan)','kakak laki-laki','Mulut (口) di atas kaki yang berbicara memimpin.',5,36],
            ['姉','shi','ane','kakak perempuan','Orang & Keluarga','お姉さん (oneesan)','kakak perempuan','Perempuan (女) yang menjaga pasar kota (市).',8,37],
            ['弟','tei / dai','otouto','adik laki-laki','Orang & Keluarga','弟 (otouto)','adik laki-laki','Urutan yang lebih muda mengikuti panah.',7,38],
            ['妹','mai','imouto','adik perempuan','Orang & Keluarga','妹 (imouto)','adik perempuan','Perempuan (女) yang belum dewasa (未).',8,39],
            ['友','yuu','tomo','teman','Orang & Keluarga','友達 (tomodachi)','teman','Dua tangan saling berjabatan erat.',4,40],
            ['先','sen','saki','lebih dulu, depan','Orang & Keluarga','先生 (sensei)','guru','Orang melangkah maju paling depan.',6,41],
            ['生','sei / shou','i(kiru) / u(mareru)','hidup, lahir','Orang & Keluarga','学生 (gakusei)','pelajar','Tunas tanaman tumbuh segar dari tanah.',5,42],
            ['私','shi','watashi','saya, pribadi','Orang & Keluarga','私 (watashi)','saya','Padi milik pribadi yang dipeluk sendiri.',7,43],
            ['目','moku','me','mata','Orang & Keluarga','目 (me)','mata','Bentuk bola mata yang berdiri vertikal.',5,44],
            ['耳','ji','mimi','telinga','Orang & Keluarga','耳 (mimi)','telinga','Bentuk daun telinga dilihat dari samping.',6,45],
            ['口','kou / ku','kuchi','mulut','Orang & Keluarga','入口 (iriguchi)','pintu masuk','Kotak terbuka seperti mulut yang mengucap.',3,46],
            ['手','shu','te','tangan','Orang & Keluarga','上手 (jouzu)','pandai','Jari-jari tangan dan pergelangan tangan.',4,47],
            ['足','soku','ashi / ta(riru)','kaki, cukup','Orang & Keluarga','足 (ashi)','kaki','Lutut dan telapak kaki yang melangkah.',7,48],
            ['力','ryoku / riki','chikara','tenaga, kekuatan','Orang & Keluarga','力 (chikara)','tenaga','Otot lengan yang sedang ditekuk.',2,49],
            ['気','ki / ke','—','semangat, udara','Orang & Keluarga','元気 (genki)','sehat, bersemangat','Uap nasi yang naik membawa energi.',6,50],

            // === 3. ALAM & TEMPAT (26) ===
            ['上','jou','ue / a(garu)','atas','Alam & Tempat','上手 (jouzu)','pandai','Garis pendek berdiri di atas garis dasar.',3,51],
            ['下','ka / ge','shita / sa(garu)','bawah','Alam & Tempat','地下鉄 (chikatetsu)','kereta bawah tanah','Garis menunjuk ke bawah garis dasar.',3,52],
            ['左','sa','hidari','kiri','Alam & Tempat','左 (hidari)','kiri','Tangan memegang penggaris tukang (工).',5,53],
            ['右','u / yuu','migi','kanan','Alam & Tempat','右 (migi)','kanan','Tangan yang menyuapkan makanan ke mulut (口).',5,54],
            ['中','chuu','naka','tengah, dalam','Alam & Tempat','中国 (chuugoku)','Tiongkok','Garis lurus menembus tepat di tengah kotak.',4,55],
            ['外','gai / ge','soto / hoka','luar','Alam & Tempat','外国 (gaikoku)','luar negeri','Bulan sabit dan ramalan di luar rumah.',5,56],
            ['東','tou','higashi','timur','Alam & Tempat','東京 (toukyou)','Tokyo','Matahari (日) terbit di balik pohon (木).',8,57],
            ['西','sei / sai','nishi','barat','Alam & Tempat','西口 (nishiguchi)','pintu barat','Burung kembali ke sarang saat matahari terbenam.',6,58],
            ['南','nan','minami','selatan','Alam & Tempat','南 (minami)','selatan','Rumah hangat menghadap ke arah selatan.',9,59],
            ['北','hoku','kita','utara','Alam & Tempat','北 (kita)','utara','Dua orang duduk saling memunggungi menahan dingin.',5,60],
            ['国','koku','kuni','negara','Alam & Tempat','外国 (gaikoku)','luar negeri','Permata (玉) yang dijaga oleh batas wilayah.',8,61],
            ['京','kyou / kei','miyako','ibu kota','Alam & Tempat','東京 (toukyou)','Tokyo','Menara tinggi di pusat ibu kota.',8,62],
            ['駅','eki','—','stasiun','Alam & Tempat','駅 (eki)','stasiun','Kuda (馬) pos pembawa surat di stasiun.',14,63],
            ['社','sha','yashiro','perusahaan, kuil','Alam & Tempat','会社 (kaisha)','perusahaan','Altar (示) dan tanah (土) tempat berkumpul.',7,64],
            ['校','kou','—','sekolah','Alam & Tempat','学校 (gakkou)','sekolah','Bangunan kayu (木) tempat belajar bersama.',10,65],
            ['店','ten','mise','toko','Alam & Tempat','店 (mise)','toko','Atap bangunan tempat meramal dan berjualan.',8,66],
            ['山','san','yama','gunung','Alam & Tempat','富士山 (fujisan)','Gunung Fuji','Tiga puncak gunung menjulang tinggi.',3,67],
            ['川','sen','kawa','sungai','Alam & Tempat','川 (kawa)','sungai','Tiga aliran air sungai yang mengalir.',3,68],
            ['田','den','ta','sawah','Alam & Tempat','山田 (yamada)','Yamada (nama)','Petak sawah yang terbagi empat bagian.',5,69],
            ['雨','u','ame','hujan','Alam & Tempat','雨 (ame)','hujan','Tetesan air hujan jatuh dari awan di langit.',8,70],
            ['空','kuu','sora / a(ku)','langit, kosong','Alam & Tempat','空港 (kuukou)','bandara','Lubang atap yang terbuka menghadap langit.',8,71],
            ['電','den','—','listrik','Alam & Tempat','電車 (densha)','kereta listrik','Kilat petir menyambar di bawah awan hujan (雨).',13,72],
            ['花','ka','hana','bunga','Alam & Tempat','花見 (hanami)','melihat bunga','Tumbuhan (艹) yang berubah (化) menjadi indah.',7,73],
            ['草','sou','kusa','rumput','Alam & Tempat','草 (kusa)','rumput','Tumbuhan (艹) yang tumbuh cepat sejak pagi (早).',9,74],
            ['林','rin','hayashi','hutan kecil','Alam & Tempat','林 (hayashi)','hutan kecil','Dua pohon (木) berdampingan membentuk rumpun.',8,75],
            ['森','shin','mori','hutan lebat','Alam & Tempat','森 (mori)','hutan lebat','Tiga pohon (木) berkumpul menjadi hutan lebat.',12,76],

            // === 4. KATA KERJA & SIFAT (28) ===
            ['行','kou / gyou','i(ku) / yu(ku)','pergi','Kata Kerja & Sifat','行く (iku)','pergi','Persimpangan jalan untuk melangkah pergi.',6,77],
            ['来','rai','ku(ru)','datang','Kata Kerja & Sifat','来る (kuru)','datang','Tanaman gandum yang datang saat panen.',7,78],
            ['帰','ki','kae(ru)','pulang','Kata Kerja & Sifat','帰る (kaeru)','pulang','Menyapu rumah menyambut kepulangan.',10,79],
            ['食','shoku','ta(beru)','makan','Kata Kerja & Sifat','食べる (taberu)','makan','Atap di atas mangkuk nasi hangat.',9,80],
            ['飲','in','no(mu)','minum','Kata Kerja & Sifat','飲む (nomu)','minum','Makanan/cairan (食) yang dihirup dengan mulut terbuka.',12,81],
            ['見','ken','mi(ru)','melihat','Kata Kerja & Sifat','見る (miru)','melihat','Mata besar (目) di atas dua kaki yang mengamati.',7,82],
            ['聞','bun / mon','ki(ku)','mendengar, bertanya','Kata Kerja & Sifat','聞く (kiku)','mendengar','Telinga (耳) menempel di balik pintu (門).',14,83],
            ['書','sho','ka(ku)','menulis','Kata Kerja & Sifat','書く (kaku)','menulis','Tangan memegang kuas menulis di atas kertas.',10,84],
            ['読','doku','yo(mu)','membaca','Kata Kerja & Sifat','読む (yomu)','membaca','Kata-kata (言) yang dijual dan dibaca.',14,85],
            ['話','wa','hana(su) / hanashi','berbicara, cerita','Kata Kerja & Sifat','話す (hanasu)','berbicara','Kata-kata (言) yang keluar dari lidah (舌).',13,86],
            ['買','bai','ka(u)','membeli','Kata Kerja & Sifat','買う (kau)','membeli','Jaring (罒) di atas kerang alat tukar uang (貝).',12,87],
            ['休','kyuu','yasu(mu)','istirahat, libur','Kata Kerja & Sifat','休む (yasumu)','beristirahat','Orang (亻) bersandar di bawah pohon (木).',6,88],
            ['入','nyuu','hai(ru) / i(reru)','masuk','Kata Kerja & Sifat','入口 (iriguchi)','pintu masuk','Seperti tenda terbuka untuk masuk ke dalam.',2,89],
            ['出','shutsu','de(ru) / da(su)','keluar','Kata Kerja & Sifat','出口 (deguchi)','pintu keluar','Dua gunung bertumpuk seperti tunas muncul keluar.',5,90],
            ['立','ritsu','ta(tsu)','berdiri','Kata Kerja & Sifat','立つ (tatsu)','berdiri','Orang berdiri tegak di atas garis lantai.',5,91],
            ['大','dai / tai','oo(kii)','besar','Kata Kerja & Sifat','大きい (ookii)','besar','Orang merentangkan kedua tangan selebar mungkin.',3,92],
            ['小','shou','chii(sai)','kecil','Kata Kerja & Sifat','小さい (chiisai)','kecil','Benda kecil yang terbelah menjadi tiga bagian.',3,93],
            ['高','kou','taka(i)','tinggi, mahal','Kata Kerja & Sifat','高い (takai)','tinggi / mahal','Menara bertingkat tinggi dengan gerbang di bawah.',10,94],
            ['安','an','yasu(i)','murah, aman','Kata Kerja & Sifat','安い (yasui)','murah','Perempuan (女) merasa aman di bawah atap (宀).',6,95],
            ['新','shin','atara(shii)','baru','Kata Kerja & Sifat','新しい (atarashii)','baru','Kapak memotong kayu baru yang segar.',13,96],
            ['古','ko','furu(i)','lama, tua','Kata Kerja & Sifat','古い (furui)','lama / tua','Cerita dari sepuluh (十) mulut (口) generasi.',5,97],
            ['長','chou','naga(i)','panjang, kepala','Kata Kerja & Sifat','長い (nagai)','panjang','Rambut panjang yang terurai ke bawah.',8,98],
            ['多','ta','oo(i)','banyak','Kata Kerja & Sifat','多い (ooi)','banyak','Dua bulan sabit bertumpuk menandakan jumlah banyak.',6,99],
            ['少','shou','suku(nai) / suko(shi)','sedikit','Kata Kerja & Sifat','少ない (sukunai)','sedikit','Garis miring memotong bagian kecil (小).',4,100],
            ['白','haku / byaku','shiro(i)','putih','Kata Kerja & Sifat','白い (shiroi)','putih','Sinar putih matahari yang memancar.',5,101],
            ['黒','koku','kuro(i)','hitam','Kata Kerja & Sifat','黒い (kuroi)','hitam','Jelaga asap api di atas tanah yang menghitam.',11,102],
            ['赤','seki','aka(i)','merah','Kata Kerja & Sifat','赤い (akai)','merah','Tanah (土) yang terbakar api membara merah.',7,103],
            ['青','sei / shou','ao(i)','biru, hijau','Kata Kerja & Sifat','青い (aoi)','biru','Tanaman hidup di bawah langit biru cerah.',8,104],
        ];

        $data = array_map(static fn(array $r): array => [
            'karakter'       => $r[0],
            'onyomi'         => $r[1],
            'kunyomi'        => $r[2],
            'bacaan_on'      => $r[1],
            'bacaan_kun'     => $r[2],
            'arti'           => $r[3],
            'kategori'       => $r[4],
            'category'       => $r[4],
            'contoh_kata'    => $r[5],
            'arti_contoh'    => $r[6],
            'cara_mengingat' => $r[7],
            'strokes'        => $r[8],
            'level'          => 'dasar',
            'urutan'         => $r[9],
        ], $rows);

        $this->db->table('kanji')->insertBatch($data);
    }
}
