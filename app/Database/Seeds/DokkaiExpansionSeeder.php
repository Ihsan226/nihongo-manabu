<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DokkaiExpansionSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->query('SET NAMES utf8mb4');
        $now = date('Y-m-d H:i:s');

        $tok = static function (string $jp, string $kana = '', string $romaji = '', string $arti = '', bool $vocab = false): array {
            return compact('jp', 'kana', 'romaji', 'arti', 'vocab');
        };

        $readings = [
            // === N5 (2 bacaan baru) ===
            [
                'level_jlpt' => 'N5',
                'title_jp'   => 'スーパーでのアルバイト',
                'title_id'   => 'Kerja Paruh Waktu di Supermarket',
                'category'   => 'Kerja Paruh Waktu',
                'paragraphs' => [
                    [
                        $tok('わたし', 'わたし', 'watashi', 'saya', true),
                        $tok('は'),
                        $tok('週末', 'しゅうまつ', 'shuumatsu', 'akhir pekan', true),
                        $tok('に'),
                        $tok('駅', 'えき', 'eki', 'stasiun', true),
                        $tok('の'),
                        $tok('近く', 'ちかく', 'chikaku', 'dekat', true),
                        $tok('のスーパーでアルバイトをしています。'),
                    ],
                    [
                        $tok('仕事', 'しごと', 'shigoto', 'pekerjaan', true),
                        $tok('は'),
                        $tok('野菜', 'やさい', 'yasai', 'sayuran', true),
                        $tok('や'),
                        $tok('果物', 'くだもの', 'kudamono', 'buah-buahan', true),
                        $tok('を'),
                        $tok('並べる', 'ならべる', 'naraberu', 'menyusun / menata', true),
                        $tok('ことです。'),
                        $tok('お客さん', 'おきゃくさん', 'okyakusan', 'pelanggan', true),
                        $tok('はとても'),
                        $tok('親切', 'しんせつ', 'shinsetsu', 'ramah', true),
                        $tok('です。'),
                    ],
                ],
                'questions' => [
                    ['q' => 'Kapan penulis bekerja paruh waktu?', 'options' => ['Setiap pagi', 'Akhir pekan', 'Hari Senin', 'Malam hari'], 'answer' => 'Akhir pekan'],
                    ['q' => 'Apa tugas penulis di supermarket?', 'options' => ['Membersihkan kasir', 'Menyusun sayuran dan buah-buahan', 'Memasak bento', 'Mengantar barang'], 'answer' => 'Menyusun sayuran dan buah-buahan'],
                ],
            ],
            [
                'level_jlpt' => 'N5',
                'title_jp'   => '駅のお知らせ',
                'title_id'   => 'Pengumuman di Stasiun',
                'category'   => 'Pengumuman Stasiun/Kantor',
                'paragraphs' => [
                    [
                        $tok('本日', 'ほんじつ', 'honjitsu', 'hari ini', true),
                        $tok('は'),
                        $tok('大雨', 'おおあめ', 'ooame', 'hujan deras', true),
                        $tok('のため、'),
                        $tok('東京', 'とうきょう', 'toukyou', 'Tokyo', true),
                        $tok('行き', 'いき', 'iki', 'tujuan / arah', true),
                        $tok('の'),
                        $tok('電車', 'でんしゃ', 'densha', 'kereta', true),
                        $tok('が十分ほど'),
                        $tok('遅れて', 'おくれて', 'okurete', 'terlambat', true),
                        $tok('います。'),
                    ],
                    [
                        $tok('お急ぎ', 'おいそぎ', 'oisogi', 'terburu-buru', true),
                        $tok('の'),
                        $tok('お客様', 'おきゃくさま', 'okyakusama', 'pelanggan / penumpang', true),
                        $tok('には大変ご迷惑をおかけします。二番ホームでお待ちください。'),
                    ],
                ],
                'questions' => [
                    ['q' => 'Mengapa kereta arah Tokyo terlambat?', 'options' => ['Gangguan sinyal', 'Hujan deras', 'Perbaikan rel', 'Salju tebal'], 'answer' => 'Hujan deras'],
                    ['q' => 'Di peron nomor berapa penumpang diminta menunggu?', 'options' => ['Peron 1', 'Peron 2', 'Peron 3', 'Peron 4'], 'answer' => 'Peron 2'],
                ],
            ],

            // === N4 (2 bacaan baru) ===
            [
                'level_jlpt' => 'N4',
                'title_jp'   => '工場の安全メモ',
                'title_id'   => 'Memo Keselamatan Pabrik (SSW)',
                'category'   => 'Memo Kerja/SSW',
                'paragraphs' => [
                    [
                        $tok('作業', 'さぎょう', 'sagyou', 'pekerjaan / operasi', true),
                        $tok('を'),
                        $tok('始める', 'はじめる', 'hajimeru', 'memulai', true),
                        $tok('前に、必ず'),
                        $tok('手袋', 'てぶくろ', 'tebukuro', 'sarung tangan', true),
                        $tok('と'),
                        $tok('安全靴', 'あんぜんぐつ', 'anzengutsu', 'sepatu keselamatan', true),
                        $tok('を'),
                        $tok('着用', 'ちゃくよう', 'chakuyou', 'mengenakan', true),
                        $tok('してください。'),
                    ],
                    [
                        $tok('機械', 'きかい', 'kikai', 'mesin', true),
                        $tok('から変な音が聞こえたら、自分で直さずにすぐ'),
                        $tok('担当者', 'たんとうしゃ', 'tantousha', 'penanggung jawab', true),
                        $tok('へ'),
                        $tok('連絡', 'れんらく', 'renraku', 'menghubungi / melapor', true),
                        $tok('しましょう。'),
                    ],
                ],
                'questions' => [
                    ['q' => 'Apa yang wajib dipakai sebelum mulai bekerja?', 'options' => ['Topi dan jaket', 'Sarung tangan dan sepatu keselamatan', 'Masker dan kacamata hitam', 'Jas hujan'], 'answer' => 'Sarung tangan dan sepatu keselamatan'],
                    ['q' => 'Apa yang harus dilakukan jika mesin berbunyi aneh?', 'options' => ['Langsung membongkar sendiri', 'Membiarkannya', 'Segera melapor ke penanggung jawab tanpa memperbaiki sendiri', 'Mematikan listrik gedung'], 'answer' => 'Segera melapor ke penanggung jawab tanpa memperbaiki sendiri'],
                ],
            ],
            [
                'level_jlpt' => 'N4',
                'title_jp'   => '会議日程変更のお知らせ',
                'title_id'   => 'Email Perubahan Jadwal Rapat',
                'category'   => 'Email Bisnis',
                'paragraphs' => [
                    [
                        $tok('お疲れ様', 'おつかれさま', 'otsukaresama', 'terima kasih atas kerja kerasnya', true),
                        $tok('です。'),
                        $tok('来週', 'らいしゅう', 'raishuu', 'minggu depan', true),
                        $tok('の'),
                        $tok('月曜日', 'げつようび', 'getsuyoubi', 'hari Senin', true),
                        $tok('に'),
                        $tok('予定', 'よてい', 'yotei', 'rencana / jadwal', true),
                        $tok('していた'),
                        $tok('会議', 'かいぎ', 'kaigi', 'rapat', true),
                        $tok('は、水曜日の午後二時に'),
                        $tok('変更', 'へんこう', 'henkou', 'perubahan', true),
                        $tok('になりました。'),
                    ],
                    [
                        $tok('資料', 'しりょう', 'shiryou', 'materi / dokumen', true),
                        $tok('は'),
                        $tok('前日', 'ぜんじつ', 'zenjitsu', 'sehari sebelumnya', true),
                        $tok('までにメールで送りますので、ご確認ください。'),
                    ],
                ],
                'questions' => [
                    ['q' => 'Kapan jadwal rapat yang baru?', 'options' => ['Senin pagi', 'Selasa siang', 'Rabu pukul 14.00', 'Kamis pukul 10.00'], 'answer' => 'Rabu pukul 14.00'],
                    ['q' => 'Kapan materi rapat akan dikirim?', 'options' => ['Sehari sebelum rapat', 'Saat rapat berlangsung', 'Seminggu setelah rapat', 'Bulan depan'], 'answer' => 'Sehari sebelum rapat'],
                ],
            ],

            // === N3 (2 bacaan baru) ===
            [
                'level_jlpt' => 'N3',
                'title_jp'   => '介護現場での声かけ',
                'title_id'   => 'Komunikasi di Tempat Perawatan Lansia',
                'category'   => 'Memo Kerja/SSW',
                'paragraphs' => [
                    [
                        $tok('介護', 'かいご', 'kaigo', 'perawatan lansia', true),
                        $tok('の'),
                        $tok('現場', 'げんば', 'genba', 'lapangan / lokasi kerja', true),
                        $tok('では、ご利用者様の'),
                        $tok('安心感', 'あんしんかん', 'anshinkan', 'rasa aman / tenang', true),
                        $tok('を大切にするため、後ろから急に声をかけず、必ず正面から'),
                        $tok('目線', 'めせん', 'mesen', 'arah pandangan mata', true),
                        $tok('を合わせて話しかけます。'),
                    ],
                    [
                        $tok('小さな'),
                        $tok('配慮', 'はいりょ', 'hairyo', 'perhatian / kepedulian', true),
                        $tok('が、強い'),
                        $tok('信頼関係', 'しんらいかんけい', 'shinrai kankei', 'hubungan saling percaya', true),
                        $tok('につながります。'),
                    ],
                ],
                'questions' => [
                    ['q' => 'Bagaimana cara menyapa pengguna layanan di fasilitas Kaigo?', 'options' => ['Berteriak dari belakang', 'Dari depan sambil menyamakan tinggi pandangan mata', 'Mengirim pesan tertulis', 'Langsung menyentuh bahu'], 'answer' => 'Dari depan sambil menyamakan tinggi pandangan mata'],
                    ['q' => 'Apa manfaat dari kepedulian kecil tersebut?', 'options' => ['Menghemat waktu kerja', 'Membangun hubungan saling percaya yang kuat', 'Mengurangi gaji lembur', 'Menghindari laporan'], 'answer' => 'Membangun hubungan saling percaya yang kuat'],
                ],
            ],
            [
                'level_jlpt' => 'N3',
                'title_jp'   => '日本のゴミ分別ルール',
                'title_id'   => 'Aturan Pemilahan Sampah di Jepang',
                'category'   => 'Kehidupan Sehari-hari',
                'paragraphs' => [
                    [
                        $tok('日本', 'にほん', 'nihon', 'Jepang', true),
                        $tok('では'),
                        $tok('地域', 'ちいき', 'chiiki', 'wilayah / daerah', true),
                        $tok('によって'),
                        $tok('ゴミ', 'ごみ', 'gomi', 'sampah', true),
                        $tok('の'),
                        $tok('分別', 'ぶんべつ', 'bunbetsu', 'pemilahan', true),
                        $tok('ルールが異なります。'),
                        $tok('燃えるゴミ', 'もえるごみ', 'moeru gomi', 'sampah mudah terbakar', true),
                        $tok('とプラスチック、ペットボトルを正しく分けないと回収してもらえません。'),
                    ],
                ],
                'questions' => [
                    ['q' => 'Apa yang terjadi jika sampah tidak dipilah dengan benar?', 'options' => ['Dapat bonus poin', 'Tidak akan diangkut petugas', 'Langsung didaur ulang', 'Dibakar di tempat'], 'answer' => 'Tidak akan diangkut petugas'],
                ],
            ],

            // === N2 (3 bacaan baru) ===
            [
                'level_jlpt' => 'N2',
                'title_jp'   => '取引先への日程調整メール',
                'title_id'   => 'Email Bisnis Penyesuaian Jadwal Klien',
                'category'   => 'Email Bisnis',
                'paragraphs' => [
                    [
                        $tok('平素', 'へいそ', 'heiso', 'sehari-hari / selama ini', true),
                        $tok('は大変お世話になっております。先日ご依頼いただきました'),
                        $tok('打ち合わせ', 'うちあわせ', 'uchiawase', 'rapat pembahasan', true),
                        $tok('の件ですが、来週の木曜日午後二時はいかがでしょうか。'),
                    ],
                    [
                        $tok('ご都合', 'ごつごう', 'gotsugou', 'kesempatan / keluangan waktu', true),
                        $tok('が悪い場合は、別の日時を'),
                        $tok('候補', 'こうほ', 'kouho', 'kandidat / opsi', true),
                        $tok('としていくつかお知らせいただけますと幸いです。'),
                    ],
                ],
                'questions' => [
                    ['q' => 'Apa tujuan utama email bisnis tersebut?', 'options' => ['Membatalkan kontrak kerja', 'Menawarkan jadwal rapat minggu depan hari Kamis pukul 14.00', 'Menagih pembayaran', 'Mengirim brosur produk'], 'answer' => 'Menawarkan jadwal rapat minggu depan hari Kamis pukul 14.00'],
                    ['q' => 'Apa yang diminta jika klien berhalangan pada waktu tersebut?', 'options' => ['Mengirim beberapa opsi waktu lain', 'Menghubungi bulan depan', 'Mengirim wakil saja', 'Membatalkan proyek'], 'answer' => 'Mengirim beberapa opsi waktu lain'],
                ],
            ],
            [
                'level_jlpt' => 'N2',
                'title_jp'   => '食品工場の衛生管理通知',
                'title_id'   => 'Pemberitahuan Manajemen Higienis Pabrik Makanan',
                'category'   => 'Memo Kerja/SSW',
                'paragraphs' => [
                    [
                        $tok('異物混入', 'いぶつこんにゅう', 'ibutsu konnyuu', 'kontaminasi benda asing', true),
                        $tok('を防ぐため、製造ラインに入る際はアクセサリー類をすべて外し、'),
                        $tok('粘着ローラー', 'ねんちゃくろーらー', 'nenchaku rooraa', 'rol perekat pembersih', true),
                        $tok('で作業服のほこりを確実に取り除いてください。'),
                    ],
                    [
                        $tok('手洗い', 'てあらい', 'tearai', 'cuci tangan', true),
                        $tok('とアルコール'),
                        $tok('消毒', 'しょうどく', 'shoudoku', 'disinfeksi / sterilisasi', true),
                        $tok('は規定の三十秒以上行うことが義務付けられています。'),
                    ],
                ],
                'questions' => [
                    ['q' => 'Berapa lama minimal waktu cuci tangan dan disinfeksi yang diwajibkan?', 'options' => ['10 detik', '20 detik', '30 detik atau lebih', '5 menit'], 'answer' => '30 detik atau lebih'],
                    ['q' => 'Untuk apa rol perekat digunakan sebelum masuk jalur produksi?', 'options' => ['Mendinginkan seragam', 'Membersihkan debu/rambut pada baju kerja', 'Menempelkan label kemasan', 'Mengeringkan tangan'], 'answer' => 'Membersihkan debu/rambut pada baju kerja'],
                ],
            ],
            [
                'level_jlpt' => 'N2',
                'title_jp'   => '働き方改革とテレワーク',
                'title_id'   => 'Reformasi Gaya Kerja & Telework',
                'category'   => 'Artikel Opini Pendek',
                'paragraphs' => [
                    [
                        $tok('近年', 'きんねん', 'kinnen', 'belakangan ini', true),
                        $tok('、通勤時間の削減や'),
                        $tok('育児', 'いくじ', 'ikuji', 'pengasuhan anak', true),
                        $tok('・介護との両立を目指し、テレワークを導入する企業が増えている。'),
                    ],
                    [
                        $tok('一方で、対面での'),
                        $tok('意思疎通', 'いしそつう', 'ishi sotsuu', 'komunikasi / saling pengertian', true),
                        $tok('が減り、新人の育成が難しくなるという課題も指摘されている。'),
                    ],
                ],
                'questions' => [
                    ['q' => 'Apa dampak negatif telework yang disebutkan dalam artikel?', 'options' => ['Biaya listrik kantor naik', 'Komunikasi tatap muka berkurang dan pembinaan pegawai baru menjadi sulit', 'Jam pulang menjadi terlalu cepat', 'Koneksi kereta terganggu'], 'answer' => 'Komunikasi tatap muka berkurang dan pembinaan pegawai baru menjadi sulit'],
                ],
            ],

            // === N1 (2 bacaan baru) ===
            [
                'level_jlpt' => 'N1',
                'title_jp'   => '多文化共生社会への課題',
                'title_id'   => 'Tantangan Masyarakat Multikultural',
                'category'   => 'Artikel Opini Pendek',
                'paragraphs' => [
                    [
                        $tok('外国人労働者', 'がいこくじんろうどうしゃ', 'gaikokujin roudousha', 'pekerja asing', true),
                        $tok('の増加に伴い、単なる言語支援にとどまらず、地域社会への'),
                        $tok('包摂', 'ほうせつ', 'housetsu', 'inklusi / penerimaan menyeluruh', true),
                        $tok('を促す制度設計が不可欠となっている。'),
                    ],
                    [
                        $tok('互いの文化や価値観を'),
                        $tok('尊重', 'そんちょう', 'sonchou', 'menghormati', true),
                        $tok('し合う姿勢こそが、持続可能な共生社会の礎となるだろう。'),
                    ],
                ],
                'questions' => [
                    ['q' => 'Menurut penulis, apa yang menjadi fondasi masyarakat multikultural yang berkelanjutan?', 'options' => ['Membatasi jumlah pekerja asing', 'Sikap saling menghormati budaya dan nilai satu sama lain', 'Menghapus bahasa daerah', 'Mewajibkan kerja lembur'], 'answer' => 'Sikap saling menghormati budaya dan nilai satu sama lain'],
                ],
            ],
            [
                'level_jlpt' => 'N1',
                'title_jp'   => '情報過多時代の読解力',
                'title_id'   => 'Literasi di Era Banjir Informasi',
                'category'   => 'Artikel Opini Pendek',
                'paragraphs' => [
                    [
                        $tok('インターネットの普及により誰もが即座に情報を発信できる現代において、情報の'),
                        $tok('真偽', 'しんぎ', 'shingi', 'kebenaran / autentisitas', true),
                        $tok('を見極める力はかつてないほど重要性を増している。'),
                    ],
                    [
                        $tok('断片的な見出しだけに'),
                        $tok('惑わされる', 'まどわされる', 'madowasareru', 'terkecoh / tersesat', true),
                        $tok('ことなく、一次資料に立ち返って多角的に検証する態度が求められる。'),
                    ],
                ],
                'questions' => [
                    ['q' => 'Sikap apa yang dituntut pembaca di era banjir informasi saat ini?', 'options' => ['Membaca judul berita saja', 'Kembali ke sumber primer dan memverifikasi dari berbagai sudut pandang', 'Mempercayai semua unggahan media sosial', 'Berhenti membaca berita'], 'answer' => 'Kembali ke sumber primer dan memverifikasi dari berbagai sudut pandang'],
                ],
            ],
        ];

        $hasQuestionsCol = $this->db->fieldExists('questions_json', 'dokkai_readings');
        $inserted = 0;

        foreach ($readings as $r) {
            $exists = $this->db->table('dokkai_readings')->where('title_jp', $r['title_jp'])->countAllResults();
            if ($exists > 0) {
                continue;
            }

            $vocabList = [];
            foreach ($r['paragraphs'] as $para) {
                foreach ($para as $t) {
                    if (!empty($t['vocab'])) {
                        $vocabList[$t['jp']] = [
                            'jp'     => $t['jp'],
                            'kana'   => $t['kana'],
                            'romaji' => $t['romaji'],
                            'arti'   => $t['arti'],
                        ];
                    }
                }
            }

            $insertData = [
                'level_jlpt'      => $r['level_jlpt'],
                'title_jp'        => $r['title_jp'],
                'title_id'        => $r['title_id'],
                'category'        => $r['category'],
                'paragraphs_json' => json_encode($r['paragraphs'], JSON_UNESCAPED_UNICODE),
                'vocabulary_json' => json_encode(array_values($vocabList), JSON_UNESCAPED_UNICODE),
                'created_at'      => $now,
            ];
            if ($hasQuestionsCol) {
                $insertData['questions_json'] = json_encode($r['questions'], JSON_UNESCAPED_UNICODE);
            }

            $this->db->table('dokkai_readings')->insert($insertData);
            $inserted++;
        }

        echo "DokkaiExpansionSeeder: {$inserted} bacaan Dokkai baru (N5–N1) ditambahkan.\n";
    }
}
