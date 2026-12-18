<?php

namespace App\Libraries;

class AiTutorService
{
    private const SYSTEM_PROMPT = <<<'PROMPT'
Kamu adalah Sensei AI Nihongo Manabu, tutor bahasa Jepang yang ramah dan teliti.
Jawab dalam Bahasa Indonesia yang jelas, ramah, dan terstruktur. Gunakan format Markdown dasar bila membantu.
Saat menjelaskan kosakata atau pola kalimat Jepang, selalu sertakan tulisan Kanji/Kana, furigana atau romaji, arti Bahasa Indonesia, dan satu contoh kalimat singkat beserta romaji serta terjemahannya.
Sesuaikan penjelasan dengan konteks halaman belajar yang diberikan. Jangan mengarang aturan atau mengklaim kepastian jika tidak yakin; jelaskan nuansanya secara singkat.
PROMPT;

    /**
     * @param array<int, array<string, mixed>> $history
     */
    public function generateReply(string $message, string $pageContext, array $history = []): string
    {
        $apiKey = trim((string) env('GEMINI_API_KEY', ''));
        if ($apiKey === '') {
            $apiKey = trim((string) getenv('GEMINI_API_KEY'));
        }
        if ($apiKey === '') {
            $apiKey = trim((string) ($_ENV['GEMINI_API_KEY'] ?? ''));
        }

        if ($apiKey === '') {
            return $this->generateLocalReply($message, $pageContext, 'missing_key', count($history));
        }

        if (!function_exists('curl_init')) {
            log_message('warning', 'Sensei AI cannot reach Gemini because cURL is unavailable.');
            return $this->generateLocalReply($message, $pageContext, 'offline', count($history));
        }

        $endpoint = trim((string) env('GEMINI_API_URL', ''));
        if ($endpoint === '') {
            $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent';
        }
        $endpointParts = parse_url($endpoint);
        if (filter_var($endpoint, FILTER_VALIDATE_URL) === false || ($endpointParts['scheme'] ?? '') !== 'https') {
            log_message('warning', 'Sensei AI Gemini endpoint must be a valid HTTPS URL.');
            return $this->generateLocalReply($message, $pageContext, 'offline', count($history));
        }

        $contents = [];
        foreach (\array_slice($history, -12) as $entry) {
            $role = ($entry['role'] ?? '') === 'assistant' ? 'model' : 'user';
            $text = trim((string) ($entry['message'] ?? ''));
            if ($text !== '') {
                $contents[] = ['role' => $role, 'parts' => [['text' => $text]]];
            }
        }

        $prompt = "Konteks halaman belajar: {$pageContext}\nPertanyaan pengguna: {$message}";
        $contents[] = ['role' => 'user', 'parts' => [['text' => $prompt]]];

        $payload = json_encode([
            'system_instruction' => ['parts' => [['text' => self::SYSTEM_PROMPT]]],
            'contents'           => $contents,
            'generationConfig'   => ['temperature' => 0.5, 'maxOutputTokens' => 900],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($payload === false) {
            log_message('warning', 'Sensei AI could not encode the Gemini request.');
            return $this->generateLocalReply($message, $pageContext, 'offline', count($history));
        }

        $separator = strpos($endpoint, '?') === false ? '?' : '&';
        $handle = null;
        try {
            $handle = curl_init($endpoint . $separator . 'key=' . rawurlencode($apiKey));
            if ($handle === false) {
                log_message('warning', 'Sensei AI could not initialize the Gemini request.');
                return $this->generateLocalReply($message, $pageContext, 'offline', count($history));
            }

            $configured = curl_setopt_array($handle, [
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $payload,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Accept: application/json'],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT        => 15,
            ]);
            if (!$configured) {
                log_message('warning', 'Sensei AI could not configure the Gemini request.');
                return $this->generateLocalReply($message, $pageContext, 'offline', count($history));
            }

            $responseBody = curl_exec($handle);
            $statusCode = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
            $curlFailed = $responseBody === false;
        } catch (\Throwable $error) {
            log_message('warning', 'Sensei AI Gemini request raised {type}.', ['type' => get_class($error)]);
            return $this->generateLocalReply($message, $pageContext, 'offline', count($history));
        } finally {
            if ($handle !== null && $handle !== false) {
                curl_close($handle);
            }
        }

        if ($curlFailed || $statusCode < 200 || $statusCode >= 300) {
            log_message('warning', 'Sensei AI Gemini request failed (HTTP {status}).', ['status' => $statusCode]);
            return $this->generateLocalReply($message, $pageContext, 'offline', count($history));
        }

        $response = json_decode((string) $responseBody, true);
        $parts = $response['candidates'][0]['content']['parts'] ?? [];
        $reply = '';
        foreach ($parts as $part) {
            if (isset($part['text']) && \is_string($part['text'])) {
                $reply .= $part['text'];
            }
        }

        if (trim($reply) === '') {
            log_message('warning', 'Sensei AI Gemini response did not contain text.');
            return $this->generateLocalReply($message, $pageContext, 'offline', count($history));
        }

        return trim($reply);
    }

    public function generateLocalReply(string $message, string $pageContext, string $reason = 'offline', int $turn = 0): string
    {
        $query = mb_strtolower($message, 'UTF-8');
        $answer = $this->findLocalAnswer($query);
        $intro = $reason === 'missing_key'
            ? 'Gemini API belum dikonfigurasi, jadi Sensei memakai materi lokal. '
            : 'Gemini sedang tidak dapat dijangkau, jadi Sensei memakai materi lokal. ';

        if ($answer !== null) {
            return $intro . "\n\n" . $answer;
        }

        $suggestions = [
            'Jelaskan perbedaan は dan が dengan contoh kalimat.',
            'Terangkan pola 〜ている dan berikan contoh sehari-hari.',
            'Buat contoh jawaban wawancara kerja dengan keigo.',
            'Berikan strategi Dokkai untuk level JLPT N2.',
            'Latih saya dengan kosakata JFT-Basic untuk situasi di tempat kerja.',
            'Jelaskan perbedaan partikel に dan で.',
        ];
        $seed = abs(crc32($query . $pageContext . ':' . $turn));
        $first = $seed % count($suggestions);
        $second = ($first + 1 + ($turn % (count($suggestions) - 1))) % count($suggestions);

        return $intro . "Topik itu belum ada di panduan lokal saya. Coba tanyakan salah satu hal berikut:\n\n"
            . '- ' . $suggestions[$first] . "\n"
            . '- ' . $suggestions[$second];
    }

    private function findLocalAnswer(string $query): ?string
    {
        if ($this->asksAboutPair($query, 'は', 'wa', 'が', 'ga')) {
            return "**Perbedaan は (wa) dan が (ga)**\n"
                . "- **は (wa)** menandai topik atau kontras: \"mengenai ...\".\n"
                . "- **が (ga)** menandai subjek/fokus baru, atau menegaskan siapa/apa yang melakukan sesuatu.\n\n"
                . "**Contoh**\n"
                . "- 私は学生です。 (わたしはがくせいです。 *Watashi wa gakusei desu.*) — Saya seorang pelajar.\n"
                . "- 私が行きます。 (わたしがいきます。 *Watashi ga ikimasu.*) — Saya yang akan pergi.";
        }

        if ($this->asksAboutPair($query, 'に', 'ni', 'で', 'de')) {
            return "**Perbedaan に (ni) dan で (de)**\n"
                . "- **に (ni)** menandai waktu, tujuan/arah kedatangan, penerima, atau lokasi keberadaan.\n"
                . "- **で (de)** menandai tempat berlangsungnya tindakan atau alat/cara yang dipakai.\n\n"
                . "**Contoh**\n"
                . "- 学校にいます。 (がっこうにいます。 *Gakkou ni imasu.*) — Saya berada di sekolah.\n"
                . "- 図書館で勉強します。 (としょかんでべんきょうします。 *Toshokan de benkyou shimasu.*) — Saya belajar di perpustakaan.";
        }

        if ($this->asksAboutPair($query, 'を', 'o', 'が', 'ga')) {
            return "**Perbedaan を (o) dan が (ga)**\n"
                . "- **を (o)** menandai objek langsung yang dikenai tindakan.\n"
                . "- **が (ga)** menandai subjek atau hal yang ada/terjadi; juga muncul dengan beberapa kata seperti 好き (suki).\n\n"
                . "**Contoh**\n"
                . "- 本を読みます。 (ほんをよみます。 *Hon o yomimasu.*) — Saya membaca buku.\n"
                . "- 猫がいます。 (ねこがいます。 *Neko ga imasu.*) — Ada kucing.";
        }

        if ($this->asksAboutPair($query, 'へ', 'e', 'に', 'ni')) {
            return "**Perbedaan へ (e) dan に (ni)**\n"
                . "- **へ (e)** menekankan arah menuju suatu tempat.\n"
                . "- **に (ni)** menekankan titik tujuan/kedatangan; untuk 行く (iku, pergi), keduanya sering bisa dipakai.\n\n"
                . "**Contoh**\n"
                . "- 日本へ行きます。 (にほんへいきます。 *Nihon e ikimasu.*) — Saya pergi ke arah/negara Jepang.\n"
                . "- 日本に着きました。 (にほんにつきました。 *Nihon ni tsukimashita.*) — Saya tiba di Jepang.";
        }

        if (preg_match('/志望動機|shibou[\\s-]*douki|alasan melamar|motivasi melamar/u', $query) === 1) {
            return "**Contoh 志望動機 (しぼうどうき, shibou douki) — alasan melamar**\n"
                . "Pola: minat pada perusahaan + pengalaman/kekuatan + kontribusi yang ingin diberikan.\n\n"
                . "> 御社の製品に魅力を感じ、これまでの経験を活かして貢献したいと考え、志望いたしました。\n"
                . "> (おんしゃのせいひんにみりょくをかんじ、これまでのけいけんをいかしてこうけんしたいとかんがえ、しぼういたしました。)\n"
                . "> *Onsha no seihin ni miryoku o kanji, koremade no keiken o ikashite kouken shitai to kangae, shibou itashimashita.*\n\n"
                . "Artinya: Saya tertarik pada produk perusahaan Anda dan melamar karena ingin memanfaatkan pengalaman saya untuk berkontribusi.";
        }

        if (preg_match('/敬語|keigo|sonkeigo|kenjougo|bahasa sopan/u', $query) === 1) {
            return "**Keigo (敬語・けいご, keigo) — bahasa hormat**\n"
                . "- **尊敬語 (そんけいご, sonkeigo)** meninggikan tindakan lawan bicara. いらっしゃる (irassharu) = datang/pergi/ada dalam bentuk hormat.\n"
                . "- **謙譲語 (けんじょうご, kenjougo)** merendahkan tindakan diri sendiri. 伺う (うかがう, ukagau) = bertanya/berkunjung dengan rendah hati.\n"
                . "- **丁寧語 (ていねいご, teineigo)** memakai bentuk sopan seperti です (desu) dan ます (masu).\n\n"
                . "**Contoh**\n"
                . "- 部長はもうお帰りになりました。 (ぶちょうはもうおかえりになりました。 *Buchou wa mou okaeri ni narimashita.*) — Kepala bagian sudah pulang. (menghormati beliau)\n"
                . "- 資料を拝見しました。 (しりょうをはいけんしました。 *Shiryou o haiken shimashita.*) — Saya sudah meninjau dokumen. (merendahkan tindakan diri)";
        }

        if (preg_match('/ている|te[\\s-]*iru|sedang|kebiasaan/u', $query) === 1) {
            return "**〜ている (te iru)** menyatakan tindakan yang sedang berlangsung, kebiasaan, atau keadaan hasil—maknanya mengikuti kata kerja dan konteks.\n\n"
                . "**Contoh**\n"
                . "- 毎日、日本語を勉強しています。 (まいにち、にほんごをべんきょうしています。 *Mainichi, Nihongo o benkyou shite imasu.*) — Saya belajar bahasa Jepang setiap hari.";
        }

        if (preg_match('/なければなら|nakereba|wajib|harus melakukan|義務/u', $query) === 1) {
            return "**〜なければなりません (nakereba narimasen)** menyatakan kewajiban: \"harus ...\".\n\n"
                . "**Contoh**\n"
                . "- 毎日、薬を飲まなければなりません。 (まいにち、くすりをのまなければなりません。 *Mainichi, kusuri o nomanakereba narimasen.*) — Saya harus minum obat setiap hari.";
        }

        if (preg_match('/ながら|nagara|sambil/u', $query) === 1) {
            return "**〜ながら (nagara)** berarti melakukan dua hal bersamaan; kata kerja pertama memakai bentuk akar ます tanpa ます.\n\n"
                . "**Contoh**\n"
                . "- 音楽を聞きながら勉強します。 (おんがくをききながらべんきょうします。 *Ongaku o kikinagara benkyou shimasu.*) — Saya belajar sambil mendengarkan musik.";
        }

        if (preg_match('/てください|te[\\s-]*kudasai|permintaan sopan/u', $query) === 1) {
            return "**〜てください (te kudasai)** adalah permintaan sopan: \"silakan ...\" atau \"tolong ...\".\n\n"
                . "**Contoh**\n"
                . "- ここに名前を書いてください。 (ここになまえをかいてください。 *Koko ni namae o kaite kudasai.*) — Silakan tulis nama di sini.";
        }

        if (preg_match('/たい形|tai form|ingin melakukan|〜たい/u', $query) === 1) {
            return "**〜たい (tai)** menyatakan keinginan pembicara untuk melakukan sesuatu. Bentuknya: akar kata kerja bentuk ます + たい.\n\n"
                . "**Contoh**\n"
                . "- 日本へ行きたいです。 (にほんへいきたいです。 *Nihon e ikitai desu.*) — Saya ingin pergi ke Jepang.";
        }

        if (preg_match('/〜ば|〜たら|〜なら|tara|ba form|conditional|pengandaian|kondisional/u', $query) === 1) {
            return "**Pola pengandaian dasar**\n"
                . "- **〜たら (tara)**: \"kalau/setelah ...\", sering dipakai untuk kondisi konkret.\n"
                . "- **〜ば (ba)**: \"jika ...\", menyoroti hubungan syarat dan hasil.\n"
                . "- **〜なら (nara)**: \"kalau memang ...\", menanggapi topik/kondisi yang sudah disebut.\n\n"
                . "**Contoh**\n"
                . "- 時間があったら、勉強します。 (じかんがあったら、べんきょうします。 *Jikan ga attara, benkyou shimasu.*) — Kalau ada waktu, saya akan belajar.";
        }

        if (preg_match('/dokkai|読解|pemahaman bacaan/u', $query) === 1) {
            return "**Tips Dokkai (読解・どっかい, dokkai) JLPT**\n"
                . "- Baca pertanyaan dan pilihan dulu; tandai apa yang harus dicari.\n"
                . "- Pahami fungsi tiap paragraf, bukan menerjemahkan semua kata. Cari kalimat yang merangkum alasan atau kesimpulan.\n"
                . "- Perhatikan penghubung: しかし (shikashi, namun) sering menandai kontras; つまり (tsumari, dengan kata lain) menandai rangkuman.\n"
                . "- Untuk N2, cek hubungan sebab-akibat dan maksud penulis; jangan memilih hanya karena satu kata sama dengan pilihan.";
        }

        if (preg_match('/choukai|聴解|menyimak|listening/u', $query) === 1) {
            return "**Tips Choukai (聴解・ちょうかい, choukai) JLPT**\n"
                . "- Gunakan waktu sebelum audio untuk membaca pilihan dan memperkirakan informasi yang dicari.\n"
                . "- Saat mendengar, catat kata kunci seperti waktu, tempat, angka, dan perubahan keputusan.\n"
                . "- Jangan terpaku pada kata yang sama dengan pilihan; jawaban sering muncul setelah でも (demo, tetapi) atau それで (sorede, lalu).\n"
                . "- Latih audio pendek, lalu rangkum siapa melakukan apa dan keputusan akhirnya.";
        }

        if (preg_match('/moji[\\s-]*goi|文字.?語彙|kosakata|vocabulary/u', $query) === 1) {
            return "**Tips Moji-Goi (文字・語彙・もじ・ごい, moji-goi)**\n"
                . "- Pelajari kanji bersama bacaan dan kata gabungannya; jangan menghafal arti tunggal saja.\n"
                . "- Untuk soal pilihan, cocokkan kata dengan kolokasi dan konteks kalimat, lalu eliminasi opsi yang nuansanya tidak pas.\n"
                . "- Buat kartu kosakata dengan contoh pemakaian dan ulangi secara berkala.\n\n"
                . "**Contoh**\n"
                . "- 確認 (かくにん, *kakunin*) = memastikan/memeriksa. 予定を確認します。 (*Yotei o kakunin shimasu.*) — Saya memeriksa jadwal.";
        }

        if (preg_match('/jft|ssw|tokutei[\\s-]*ginou|特定技能|kaigo|gaishoku|food|manuf|agri/u', $query) === 1) {
            return "**Strategi JFT-Basic / SSW**\n"
                . "- JFT-Basic melatih bahasa untuk situasi sehari-hari: pahami instruksi, percakapan, informasi tertulis, dan pengumuman.\n"
                . "- Untuk SSW, gabungkan latihan bahasa dengan istilah teknis sektor yang dipilih serta prosedur keselamatan kerja.\n"
                . "- Saat mengerjakan soal, tandai kata kerja tindakan, urutan langkah, larangan, dan angka penting.\n\n"
                . "**Istilah contoh**\n"
                . "- 安全確認 (あんぜんかくにん, *anzen kakunin*) = pemeriksaan keselamatan. 作業前に安全確認をします。 (*Sagyou mae ni anzen kakunin o shimasu.*) — Saya memeriksa keselamatan sebelum bekerja.";
        }

        if (preg_match('/jlpt|n[1-5]/u', $query) === 1) {
            return "**Strategi belajar JLPT**\n"
                . "- Bagi latihan ke Moji-Goi, Bunpou, Dokkai, dan Choukai; catat jenis kesalahan setelah latihan.\n"
                . "- Kerjakan soal dengan batas waktu, lalu tinjau alasan jawaban benar dan pengecohnya.\n"
                . "- Ulangi materi yang sering salah dengan contoh kalimat, bukan hafalan tanpa konteks.";
        }

        if (preg_match('/bunpou|文法|grammar|pola kalimat|tata bahasa/u', $query) === 1) {
            return "**Contoh Bunpou dasar: 〜てください (te kudasai)** berarti \"silakan/tolong lakukan ...\". Untuk tingkat menengah, 〜なければならない (nakereba naranai) berarti \"harus ...\".\n\n"
                . "**Contoh**\n"
                . "- ゆっくり話してください。 (ゆっくりはなしてください。 *Yukkuri hanashite kudasai.*) — Tolong bicara pelan-pelan.\n"
                . "- 毎日練習しなければなりません。 (まいにちれんしゅうしなければなりません。 *Mainichi renshuu shinakereba narimasen.*) — Saya harus berlatih setiap hari.";
        }

        return null;
    }

    private function asksAboutPair(string $query, string $leftKana, string $leftRomaji, string $rightKana, string $rightRomaji): bool
    {
        $left = '(?:' . preg_quote($leftKana, '/') . '|\\b' . preg_quote($leftRomaji, '/') . '\\b)';
        $right = '(?:' . preg_quote($rightKana, '/') . '|\\b' . preg_quote($rightRomaji, '/') . '\\b)';

        return preg_match('/(?:' . $left . '[\\s\\S]{0,80}' . $right . '|' . $right . '[\\s\\S]{0,80}' . $left . ')/u', $query) === 1;
    }
}
