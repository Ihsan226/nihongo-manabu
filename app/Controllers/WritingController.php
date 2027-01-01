<?php

namespace App\Controllers;

use App\Libraries\AiTutorService;
use App\Models\GamificationModel;
use App\Models\SakubunHistoryModel;
use App\Models\UserStreakModel;
use App\Models\VocabularyModel;
use CodeIgniter\HTTP\ResponseInterface;

class WritingController extends BaseController
{
    public function index(): string
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $writingItems = $this->buildWritingDeck();
        $topics = $this->getSakubunTopics();
        $dailyTopicIndex = abs(crc32(date('Y-m-d'))) % count($topics);

        $history = [];
        if ($userId > 0) {
            try {
                $history = (new SakubunHistoryModel())->getRecentForUser($userId, 15);
            } catch (\Throwable $e) {
                $history = [];
            }
        }

        $activeTab = $this->request->getGet('tab') === 'sakubun' ? 'sakubun' : 'genkou';

        return view('writing/index', [
            'userId'          => $userId,
            'writingItems'    => $writingItems,
            'sakubunTopics'   => $topics,
            'dailyTopicIndex' => $dailyTopicIndex,
            'sakubunHistory'  => $history,
            'activeTab'       => $activeTab,
        ]);
    }

    public function checkSakubun(): ResponseInterface
    {
        $blocked = \App\Libraries\AiEndpointGuard::enforce($this->request, $this->response);
        if ($blocked !== null) {
            return $blocked;
        }

        $userId = (int) (session()->get('user_id') ?? 0);
        $payload = $this->request->getJSON(true);
        if (!\is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $text = trim((string) ($payload['text'] ?? ''));
        if ($text === '' || mb_strlen($text, 'UTF-8') > 1000) {
            return $this->response->setStatusCode(422)->setJSON([
                'ok'        => false,
                'error'     => 'Tuliskan kalimat bahasa Jepang antara 1 hingga 1.000 karakter.',
                'csrfToken' => csrf_token(),
                'csrfHash'  => csrf_hash(),
            ]);
        }

        $topicKey = $this->sanitizeShort((string) ($payload['topic_key'] ?? 'custom'), 60, 'custom');
        $topicTitle = $this->sanitizeShort((string) ($payload['topic_title'] ?? 'Latihan Sakubun'), 140, 'Latihan Sakubun');
        $topicPrompt = $this->sanitizeShort((string) ($payload['topic_prompt'] ?? 'Periksa kalimat bahasa Jepang berikut.'), 280, 'Periksa kalimat bahasa Jepang berikut.');
        $level = $this->sanitizeShort((string) ($payload['level'] ?? 'N5-N4'), 20, 'N5-N4');

        $service = new AiTutorService();
        try {
            $evaluation = $service->evaluateSakubun($topicTitle, $topicPrompt, $text, $level);
        } catch (\Throwable $e) {
            log_message('error', 'Sakubun evaluation failed: {msg}', ['msg' => $e->getMessage()]);
            $evaluation = $service->evaluateSakubunLocal($topicTitle, $topicPrompt, $text);
        }

        $savedEntry = null;
        $savedToDb = false;

        if ($userId > 0) {
            try {
                $historyModel = new SakubunHistoryModel();
                $entryId = $historyModel->saveEntry($userId, [
                    'topic_key'      => $topicKey,
                    'topic_title'    => $topicTitle,
                    'original_text'  => $text,
                    'corrected_text' => $evaluation['corrected_text'],
                    'feedback_md'    => $evaluation['explanation_md'],
                    'source'         => $evaluation['source'],
                ]);
                if ($entryId !== null) {
                    $savedToDb = true;
                    $savedEntry = $historyModel->find($entryId);
                }
            } catch (\Throwable $e) {
                $savedToDb = false;
            }

            try {
                (new UserStreakModel())->logActivity(1, 1, $userId);
                (new GamificationModel())->awardActivityXp($userId, 'drill');
            } catch (\Throwable $e) {
                // Abaikan jika tabel gamifikasi belum dimigrasi
            }
        }

        if ($savedEntry === null) {
            $savedEntry = [
                'id'             => null,
                'topic_key'      => $topicKey,
                'topic_title'    => $topicTitle,
                'original_text'  => $text,
                'corrected_text' => $evaluation['corrected_text'],
                'feedback_md'    => $evaluation['explanation_md'],
                'source'         => $evaluation['source'],
                'created_at'     => date('Y-m-d H:i:s'),
            ];
        }

        return $this->response->setJSON([
            'ok'          => true,
            'result'      => $evaluation,
            'entry'       => $savedEntry,
            'saved_to_db' => $savedToDb,
            'csrfToken'   => csrf_token(),
            'csrfHash'    => csrf_hash(),
        ]);
    }

    public function sakubunHistory(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId < 1) {
            return $this->response->setJSON(['ok' => true, 'entries' => []]);
        }

        try {
            $entries = (new SakubunHistoryModel())->getRecentForUser($userId, 15);
        } catch (\Throwable $e) {
            $entries = [];
        }

        return $this->response->setJSON([
            'ok'      => true,
            'entries' => $entries,
        ]);
    }

    public function deleteSakubunHistory(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId < 1) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false]);
        }

        $payload = $this->request->getJSON(true);
        if (!\is_array($payload)) {
            $payload = $this->request->getPost();
        }
        $entryId = isset($payload['id']) ? (int) $payload['id'] : null;

        try {
            $ok = (new SakubunHistoryModel())->deleteForUser($userId, $entryId);
        } catch (\Throwable $e) {
            $ok = false;
        }

        return $this->response->setJSON([
            'ok'        => $ok,
            'csrfToken' => csrf_token(),
            'csrfHash'  => csrf_hash(),
        ]);
    }

    /**
     * @return list<array<string, string>>
     */
    private function buildWritingDeck(): array
    {
        $items = [];
        $seen = [];

        $addItem = static function (array $item) use (&$items, &$seen): void {
            $target = preg_replace('/\s+/u', '', trim((string) ($item['target'] ?? ''))) ?? '';
            if ($target === '') {
                return;
            }
            $charLen = mb_strlen($target, 'UTF-8');
            if ($charLen < 2 || $charLen > 12) {
                return;
            }
            if (preg_match('/[\/／()（）\[\]A-Za-z0-9]/u', $target) === 1) {
                return;
            }
            $key = ($item['kind'] ?? 'word') . ':' . $target;
            if (isset($seen[$key])) {
                return;
            }
            $seen[$key] = true;
            $item['target'] = $target;
            $item['char_count'] = (string) $charLen;
            $items[] = $item;
        };

        // Kata pembuka unggulan (termasuk ありがとう sebagai contoh utama)
        $starterWords = [
            ['target' => 'ありがとう', 'reading' => 'ありがとう', 'romaji' => 'arigatou', 'arti' => 'terima kasih', 'level' => 'N5', 'kind' => 'word', 'jenis' => 'Ungkapan'],
            ['target' => 'おはよう', 'reading' => 'おはよう', 'romaji' => 'ohayou', 'arti' => 'selamat pagi', 'level' => 'N5', 'kind' => 'word', 'jenis' => 'Ungkapan'],
            ['target' => 'すみません', 'reading' => 'すみません', 'romaji' => 'sumimasen', 'arti' => 'permisi / maaf', 'level' => 'N5', 'kind' => 'word', 'jenis' => 'Ungkapan'],
            ['target' => '日本語', 'reading' => 'にほんご', 'romaji' => 'nihongo', 'arti' => 'bahasa Jepang', 'level' => 'N5', 'kind' => 'word', 'jenis' => 'Kata Benda'],
            ['target' => '学校', 'reading' => 'がっこう', 'romaji' => 'gakkou', 'arti' => 'sekolah', 'level' => 'N5', 'kind' => 'word', 'jenis' => 'Kata Benda'],
            ['target' => '先生', 'reading' => 'せんせい', 'romaji' => 'sensei', 'arti' => 'guru / pengajar', 'level' => 'N5', 'kind' => 'word', 'jenis' => 'Kata Benda'],
            ['target' => '食べる', 'reading' => 'たべる', 'romaji' => 'taberu', 'arti' => 'makan', 'level' => 'N5', 'kind' => 'word', 'jenis' => 'Kata Kerja'],
            ['target' => '勉強する', 'reading' => 'べんきょうする', 'romaji' => 'benkyou suru', 'arti' => 'belajar', 'level' => 'N5', 'kind' => 'word', 'jenis' => 'Kata Kerja'],
        ];
        foreach ($starterWords as $sw) {
            $addItem($sw);
        }

        // Ambil kosakata N5, N4 & N3 dari database (jika tersedia)
        try {
            $rows = (new VocabularyModel())
                ->whereIn('jlpt_level', ['N5', 'N4', 'N3'])
                ->orderBy('FIELD(jlpt_level, "N5", "N4", "N3")', '', false)
                ->orderBy('urutan', 'ASC')
                ->findAll(240);

            foreach ($rows as $row) {
                $kanji = trim((string) ($row['kanji'] ?: $row['kata'] ?: ''));
                $hira = trim((string) ($row['hiragana'] ?: $kanji));
                $lvl = strtoupper(trim((string) ($row['jlpt_level'] ?? 'N5')));
                if (!in_array($lvl, ['N5', 'N4', 'N3'], true)) {
                    $lvl = 'N5';
                }
                $addItem([
                    'target'  => $kanji,
                    'reading' => $hira,
                    'romaji'  => trim((string) ($row['romaji'] ?? '')),
                    'arti'    => trim((string) ($row['arti'] ?? '')),
                    'level'   => $lvl,
                    'kind'    => 'word',
                    'jenis'   => trim((string) ($row['jenis_kata'] ?? 'Kosakata')),
                ]);
            }
        } catch (\Throwable $e) {
            // Gunakan fallback bawaan bila DB belum tersedia
        }

        // Tambahan kosakata N5-N3 & Kanji Penting / SSW
        $fallbackWords = [
            ['target' => 'こんにちは', 'reading' => 'こんにちは', 'romaji' => 'konnichiwa', 'arti' => 'selamat siang / halo', 'level' => 'N5', 'kind' => 'word', 'jenis' => 'Ungkapan'],
            ['target' => 'おやすみ', 'reading' => 'おやすみ', 'romaji' => 'oyasumi', 'arti' => 'selamat tidur', 'level' => 'N5', 'kind' => 'word', 'jenis' => 'Ungkapan'],
            ['target' => 'ただいま', 'reading' => 'ただいま', 'romaji' => 'tadaima', 'arti' => 'saya pulang', 'level' => 'N5', 'kind' => 'word', 'jenis' => 'Ungkapan'],
            ['target' => '会社', 'reading' => 'かいしゃ', 'romaji' => 'kaisha', 'arti' => 'perusahaan / kantor', 'level' => 'N5', 'kind' => 'word', 'jenis' => 'Kata Benda'],
            ['target' => '電車', 'reading' => 'でんしゃ', 'romaji' => 'densha', 'arti' => 'kereta listrik', 'level' => 'N5', 'kind' => 'word', 'jenis' => 'Kata Benda'],
            ['target' => '毎日', 'reading' => 'まいにち', 'romaji' => 'mainichi', 'arti' => 'setiap hari', 'level' => 'N5', 'kind' => 'word', 'jenis' => 'Waktu'],
            ['target' => '約束', 'reading' => 'やくそく', 'romaji' => 'yakusoku', 'arti' => 'janji', 'level' => 'N4', 'kind' => 'word', 'jenis' => 'Kata Benda'],
            ['target' => '準備', 'reading' => 'じゅんび', 'romaji' => 'junbi', 'arti' => 'persiapan', 'level' => 'N4', 'kind' => 'word', 'jenis' => 'Kata Benda'],
            ['target' => '確認', 'reading' => 'かくにん', 'romaji' => 'kakunin', 'arti' => 'konfirmasi / pemeriksaan', 'level' => 'N4', 'kind' => 'word', 'jenis' => 'Kata Benda'],
            ['target' => '連絡', 'reading' => 'れんらく', 'romaji' => 'renraku', 'arti' => 'menghubungi / kabar', 'level' => 'N4', 'kind' => 'word', 'jenis' => 'Kata Benda'],
            ['target' => '安全', 'reading' => 'あんぜん', 'romaji' => 'anzen', 'arti' => 'aman / keselamatan', 'level' => 'N4', 'kind' => 'word', 'jenis' => 'Kata Sifat-na'],
            ['target' => '丁寧', 'reading' => 'ていねい', 'romaji' => 'teinei', 'arti' => 'sopan / teliti', 'level' => 'N4', 'kind' => 'word', 'jenis' => 'Kata Sifat-na'],
            ['target' => '経験', 'reading' => 'けいけん', 'romaji' => 'keiken', 'arti' => 'pengalaman', 'level' => 'N4', 'kind' => 'word', 'jenis' => 'Kata Benda'],
            ['target' => '頑張る', 'reading' => 'がんばる', 'romaji' => 'ganbaru', 'arti' => 'berusaha keras', 'level' => 'N4', 'kind' => 'word', 'jenis' => 'Kata Kerja'],
            ['target' => '報告', 'reading' => 'ほうこく', 'romaji' => 'houkoku', 'arti' => 'laporan', 'level' => 'N3', 'kind' => 'word', 'jenis' => 'Kanji Kerja'],
            ['target' => '相談', 'reading' => 'そうだん', 'romaji' => 'soudan', 'arti' => 'konsultasi / diskusi', 'level' => 'N3', 'kind' => 'word', 'jenis' => 'Kanji Kerja'],
            ['target' => '清潔', 'reading' => 'せいけつ', 'romaji' => 'seiketsu', 'arti' => 'kebersihan / higienis', 'level' => 'N3', 'kind' => 'word', 'jenis' => 'Kanji Kerja'],
            ['target' => '責任', 'reading' => 'せきにん', 'romaji' => 'sekinin', 'arti' => 'tanggung jawab', 'level' => 'N3', 'kind' => 'word', 'jenis' => 'Kanji Kerja'],
            ['target' => '協力', 'reading' => 'きょうりょく', 'romaji' => 'kyouryoku', 'arti' => 'kerja sama', 'level' => 'N3', 'kind' => 'word', 'jenis' => 'Kanji Kerja'],
            ['target' => '介護', 'reading' => 'かいご', 'romaji' => 'kaigo', 'arti' => 'perawatan lansia', 'level' => 'N3', 'kind' => 'word', 'jenis' => 'SSW'],
            ['target' => '検品', 'reading' => 'けんぴん', 'romaji' => 'kenpin', 'arti' => 'inspeksi barang', 'level' => 'N3', 'kind' => 'word', 'jenis' => 'SSW'],
            ['target' => '衛生', 'reading' => 'えいせい', 'romaji' => 'eisei', 'arti' => 'higienis / sanitasi', 'level' => 'N3', 'kind' => 'word', 'jenis' => 'SSW'],
            ['target' => '改善', 'reading' => 'かいぜん', 'romaji' => 'kaizen', 'arti' => 'perbaikan berkelanjutan', 'level' => 'N3', 'kind' => 'word', 'jenis' => 'Kanji Kerja'],
            ['target' => '挨拶', 'reading' => 'あいさつ', 'romaji' => 'aisatsu', 'arti' => 'salam / tegur sapa', 'level' => 'N4', 'kind' => 'word', 'jenis' => 'SSW'],
        ];
        foreach ($fallbackWords as $fw) {
            $addItem($fw);
        }

        // Kalimat pendek N5-N4 untuk latihan multi-kotak
        $shortSentences = [
            ['target' => 'お元気ですか', 'reading' => 'おげんきですか', 'romaji' => 'ogenki desu ka', 'arti' => 'Apa kabar?', 'level' => 'N5', 'kind' => 'sentence', 'jenis' => 'Kalimat Pendek'],
            ['target' => '初めまして', 'reading' => 'はじめまして', 'romaji' => 'hajimemashite', 'arti' => 'Salam kenal.', 'level' => 'N5', 'kind' => 'sentence', 'jenis' => 'Kalimat Pendek'],
            ['target' => '私は学生です', 'reading' => 'わたしはがくせいです', 'romaji' => 'watashi wa gakusei desu', 'arti' => 'Saya adalah pelajar.', 'level' => 'N5', 'kind' => 'sentence', 'jenis' => 'Kalimat Pendek'],
            ['target' => '水を飲みます', 'reading' => 'みずをのみます', 'romaji' => 'mizu o nomimasu', 'arti' => 'Saya minum air.', 'level' => 'N5', 'kind' => 'sentence', 'jenis' => 'Kalimat Pendek'],
            ['target' => '本を読みます', 'reading' => 'ほんをよみます', 'romaji' => 'hon o yomimasu', 'arti' => 'Saya membaca buku.', 'level' => 'N5', 'kind' => 'sentence', 'jenis' => 'Kalimat Pendek'],
            ['target' => '駅へ行きます', 'reading' => 'えきへいきます', 'romaji' => 'eki e ikimasu', 'arti' => 'Saya pergi ke stasiun.', 'level' => 'N5', 'kind' => 'sentence', 'jenis' => 'Kalimat Pendek'],
            ['target' => '六時に起きます', 'reading' => 'ろくじにおきます', 'romaji' => 'rokuji ni okimasu', 'arti' => 'Saya bangun pukul enam.', 'level' => 'N5', 'kind' => 'sentence', 'jenis' => 'Kalimat Pendek'],
            ['target' => '日本語を勉強します', 'reading' => 'にほんごをべんきょうします', 'romaji' => 'nihongo o benkyou shimasu', 'arti' => 'Saya belajar bahasa Jepang.', 'level' => 'N5', 'kind' => 'sentence', 'jenis' => 'Kalimat Pendek'],
            ['target' => '今日はいい天気です', 'reading' => 'きょうはいいてんきです', 'romaji' => 'kyou wa ii tenki desu', 'arti' => 'Hari ini cuacanya bagus.', 'level' => 'N5', 'kind' => 'sentence', 'jenis' => 'Kalimat Pendek'],
            ['target' => '明日会社へ行きます', 'reading' => 'あしたかいしゃへいきます', 'romaji' => 'ashita kaisha e ikimasu', 'arti' => 'Besok saya pergi ke kantor.', 'level' => 'N5', 'kind' => 'sentence', 'jenis' => 'Kalimat Pendek'],
            ['target' => '確認をお願いします', 'reading' => 'かくにんをおねがいします', 'romaji' => 'kakunin o onegaishimasu', 'arti' => 'Mohon bantuannya untuk memeriksa.', 'level' => 'N4', 'kind' => 'sentence', 'jenis' => 'Kalimat Pendek'],
            ['target' => '時間がありますか', 'reading' => 'じかんがありますか', 'romaji' => 'jikan ga arimasu ka', 'arti' => 'Apakah Anda ada waktu?', 'level' => 'N4', 'kind' => 'sentence', 'jenis' => 'Kalimat Pendek'],
            ['target' => '約束を守ります', 'reading' => 'やくそくをまもります', 'romaji' => 'yakusoku o mamorimasu', 'arti' => 'Saya menepati janji.', 'level' => 'N4', 'kind' => 'sentence', 'jenis' => 'Kalimat Pendek'],
            ['target' => '後で連絡します', 'reading' => 'あとでれんらくします', 'romaji' => 'ato de renraku shimasu', 'arti' => 'Saya akan menghubungi nanti.', 'level' => 'N4', 'kind' => 'sentence', 'jenis' => 'Kalimat Pendek'],
            ['target' => '仕事を頑張ります', 'reading' => 'しごとをがんばります', 'romaji' => 'shigoto o ganbarimasu', 'arti' => 'Saya akan bekerja dengan semangat.', 'level' => 'N4', 'kind' => 'sentence', 'jenis' => 'Kalimat Pendek'],
        ];
        foreach ($shortSentences as $ss) {
            $addItem($ss);
        }

        return $items;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function getSakubunTopics(): array
    {
        return [
            [
                'key'     => 'jikoshoukai',
                'title'   => 'Perkenalan Diri (自己紹介)',
                'level'   => 'N5',
                'prompt'  => 'Perkenalkan diri dalam 2–3 kalimat (nama, asal/pekerjaan, dan hobi atau tujuan belajar bahasa Jepang).',
                'hints'   => ['初めまして', '私は〜と申します', 'インドネシアから来ました', '日本語を勉強しています', 'よろしくお願いします'],
                'sample'  => '初めまして。私はアディと申します。インドネシアから来ました。毎日日本語を勉強しています。よろしくお願いします。',
            ],
            [
                'key'     => 'aktivitas_hari_ini',
                'title'   => 'Aktivitas Hari Ini (今日の活動)',
                'level'   => 'N5',
                'prompt'  => 'Ceritakan aktivitasmu hari ini dalam 2–4 kalimat (jam bangun, kegiatan pagi/siang, dan rencana malam).',
                'hints'   => ['今日', '朝六時に起きます', '会社へ行きます', '〜で勉強します', '夜', '寝ます'],
                'sample'  => '今日、私は朝六時に起きました。七時に朝ご飯を食べて、電車で会社へ行きました。夜、家で日本語を勉強します。',
            ],
            [
                'key'     => 'makanan_favorit',
                'title'   => 'Makanan Kesukaan (好きな食べ物)',
                'level'   => 'N5',
                'prompt'  => 'Ceritakan makanan atau minuman yang kamu sukai dan kapan atau di mana kamu sering menikmatinya.',
                'hints'   => ['〜が好きです', 'おいしいです', 'よく食べます', '自分で作ります', '週末'],
                'sample'  => '私はラーメンと緑茶が好きです。週末に友達と駅の近くのレストランで食べます。とてもおいしいです。',
            ],
            [
                'key'     => 'akhir_pekan',
                'title'   => 'Kegiatan Akhir Pekan (週末の過ごし方)',
                'level'   => 'N5',
                'prompt'  => 'Tulis 2–3 kalimat tentang hal yang biasanya kamu lakukan saat akhir pekan.',
                'hints'   => ['週末', '土曜日', '日曜日', '友達と', '買い物します', '休みます'],
                'sample'  => '土曜日にスーパーで食料品を買います。日曜日は家でゆっくり休んで、映画を見ます。',
            ],
            [
                'key'     => 'pesan_terlambat',
                'title'   => 'Pesan Izin Terlambat (連絡メッセージ)',
                'level'   => 'N4',
                'prompt'  => 'Tulis pesan singkat sopan untuk rekan kerja atau atasan bahwa kamu terlambat karena kereta mengalami gangguan.',
                'hints'   => ['お疲れ様です', '申し訳ございません', '電車が遅れて', '十分くらい遅れます', 'よろしくお願いします'],
                'sample'  => 'お疲れ様です。申し訳ございませんが、電車が遅れているため、会社に十分くらい遅れます。よろしくお願いいたします。',
            ],
            [
                'key'     => 'tujuan_jepang',
                'title'   => 'Rencana & Tujuan di Jepang (日本での目標)',
                'level'   => 'N4',
                'prompt'  => 'Ceritakan tujuanmu belajar bahasa Jepang atau bekerja di Jepang dalam 2–3 kalimat.',
                'hints'   => ['日本の技術', '学びたいです', '一生懸命', '頑張ります', '経験を活かします'],
                'sample'  => '私は日本で新しい技術を学びたいです。仕事では安全と礼儀を大切にして、一生懸命頑張ります。',
            ],
            [
                'key'     => 'hourensou_n3',
                'title'   => 'Pentingnya Hourensou di Tempat Kerja (報連相)',
                'level'   => 'N3',
                'prompt'  => 'Jelaskan pendapatmu dalam 2–3 kalimat mengenai pentingnya melapor, menghubungi, dan berkonsultasi (報連相) saat bekerja.',
                'hints'   => ['報連相', 'ミスを防ぐ', '早めに報告します', 'チームワーク', '大切だと思います'],
                'sample'  => '職場では報連相がとても大切だと思います。問題が起きた時は早めに報告して、チームでミスを防ぎたいです。',
            ],
            [
                'key'     => 'opini_n2_n1',
                'title'   => 'Adaptasi Budaya Kerja & Efisiensi (N2–N1)',
                'level'   => 'N2-N1',
                'prompt'  => 'Tulis paragraf singkat (3–4 kalimat) mengenai cara beradaptasi di lingkungan kerja multikultural dan meningkatkan efisiensi kerja.',
                'hints'   => ['異文化理解', '業務の効率化', '互いに尊重し合う', '積極的に', '努めております'],
                'sample'  => '異文化の職場で働く際は、互いの価値観を尊重し合うことが不可欠です。また、日々の業務の効率化を図るため、積極的に提案を行うよう努めております。',
            ],
        ];
    }

    private function sanitizeShort(string $value, int $maxLen, string $fallback): string
    {
        $clean = strip_tags(trim($value));
        $clean = preg_replace('/\s+/u', ' ', $clean) ?? '';
        if ($clean === '') {
            return $fallback;
        }
        return mb_substr($clean, 0, $maxLen, 'UTF-8');
    }
}
