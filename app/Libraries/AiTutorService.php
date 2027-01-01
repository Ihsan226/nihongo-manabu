<?php

namespace App\Libraries;

class AiTutorService
{
    private const DEFAULT_MODEL = 'gemini-2.5-flash';

    private const SYSTEM_PROMPT = <<<'PROMPT'
Kamu adalah Sensei AI Nihongo Step, tutor bahasa Jepang yang ramah, sabar, dan teliti.
Jawab dalam Bahasa Indonesia yang jelas, ramah, dan terstruktur. Gunakan format Markdown dasar (bold, bullet list, tabel sederhana, atau kutipan kalimat Jepang) bila membantu.
Saat menjelaskan kosakata, frasa, atau teks bahasa Jepang—baik dari pertanyaan teks maupun hasil membaca gambar (foto buku, soal, papan tulis, menu, rambu, screenshot)—selalu sertakan tulisan Kanji/Kana aslinya, Furigana atau Romaji, arti Bahasa Indonesia, serta penjelasan tata bahasa/partikel yang relevan.
Jika pengguna mengirim gambar soal latihan, bantu jelaskan langkah penyelesaian, arti tiap pilihan, dan alasan jawaban yang tepat.
Sesuaikan penjelasan dengan konteks halaman belajar yang diberikan. Jangan mengarang aturan atau mengklaim kepastian jika tulisan di gambar buram atau tidak terbaca; sampaikan bagian yang kurang jelas dengan jujur.
PROMPT;

    /**
     * @param array<int, array<string, mixed>> $history
     * @param array{mime_type:string, data:string}|null $imageAttachment
     */
    public function generateReply(string $message, string $pageContext, array $history = [], ?array $imageAttachment = null): string
    {
        $contents = [];
        $recentHistory = \array_slice($history, -8);
        $lastImageHistoryIndex = -1;
        foreach ($recentHistory as $idx => $entry) {
            if (!empty($entry['image_path'])) {
                $lastImageHistoryIndex = $idx;
            }
        }

        foreach ($recentHistory as $idx => $entry) {
            $role = ($entry['role'] ?? '') === 'assistant' ? 'model' : 'user';
            $text = trim((string) ($entry['message'] ?? ''));
            $parts = [];

            if ($idx === $lastImageHistoryIndex && $role === 'user' && !empty($entry['image_path'])) {
                $histImg = $this->loadImageInlineData((string) $entry['image_path']);
                if ($histImg !== null) {
                    $parts[] = ['inline_data' => $histImg];
                }
            }

            if ($text !== '') {
                $parts[] = ['text' => $text];
            } elseif ($parts !== []) {
                $parts[] = ['text' => 'Tolong jelaskan teks atau isi gambar ini.'];
            }

            if ($parts !== []) {
                $contents[] = ['role' => $role, 'parts' => $parts];
            }
        }

        $cleanMessage = trim($message);
        if ($cleanMessage === '' && $imageAttachment !== null) {
            $cleanMessage = 'Tolong baca dan jelaskan isi bahasa Jepang pada gambar ini lengkap dengan furigana/romaji dan artinya.';
        }

        $prompt = "Konteks halaman belajar: {$pageContext}\nPertanyaan pengguna: {$cleanMessage}";
        $userParts = [];
        if ($imageAttachment !== null && !empty($imageAttachment['mime_type']) && !empty($imageAttachment['data'])) {
            $userParts[] = [
                'inline_data' => [
                    'mime_type' => (string) $imageAttachment['mime_type'],
                    'data'      => (string) $imageAttachment['data'],
                ],
            ];
        }
        $userParts[] = ['text' => $prompt];
        $contents[] = ['role' => 'user', 'parts' => $userParts];

        $result = $this->requestGemini(self::SYSTEM_PROMPT, $contents, 0.45, 1200);
        if (!$result['ok']) {
            return $this->generateLocalReply(
                $cleanMessage,
                $pageContext,
                $result['reason'],
                count($history),
                $imageAttachment !== null
            );
        }

        return $result['text'];
    }

    /**
     * Evaluasi dan koreksi tulisan Sakubun (kalimat bahasa Jepang) beserta penjelasan Bahasa Indonesia.
     *
     * @return array{source:string, corrected_text:string, translation_id:string, explanation_md:string, raw_reply:string}
     */
    public function evaluateSakubun(string $topicTitle, string $topicPrompt, string $userText, string $targetLevel = 'N5-N4'): array
    {
        $cleanText = trim($userText);
        $systemPrompt = <<<'PROMPT'
Kamu adalah Sensei AI Nihongo Step, pengoreksi karangan bahasa Jepang (Sakubun) untuk pelajar Indonesia level pemula hingga menengah (JLPT N5–N4).
Tugasmu:
1. Perbaiki kalimat pengguna agar tata bahasa, partikel, konjugasi, dan pilihan kosakatanya akurat serta terdengar natural di Jepang (pertahankan makna asli pengguna).
2. Berikan terjemahan Bahasa Indonesia dari kalimat versi perbaikan.
3. Jelaskan setiap perbaikan (partikel, konjugasi, pilihan kata, tanda baca, atau kealamian) secara jelas, ramah, dan terstruktur dalam Bahasa Indonesia.

WAJIB balas dalam format JSON murni tanpa teks tambahan di luar JSON, dengan kunci berikut:
{
  "corrected_text": "versi kalimat Jepang yang sudah diperbaiki",
  "translation_id": "terjemahan Bahasa Indonesia dari versi perbaikan",
  "explanation_md": "penjelasan markdown (bullet points Bahasa Indonesia) mengenai partikel, konjugasi, kosakata, dan apresiasi"
}
PROMPT;

        $userPrompt = "Topik Sakubun: {$topicTitle} ({$targetLevel})\n"
            . "Instruksi: {$topicPrompt}\n"
            . "Tulisan siswa:\n{$cleanText}";

        $result = $this->requestGemini($systemPrompt, [
            ['role' => 'user', 'parts' => [['text' => $userPrompt]]],
        ], 0.35, 1100);

        if ($result['ok']) {
            $parsed = $this->parseSakubunGeminiJson($result['text'], $cleanText);
            if ($parsed !== null) {
                return $parsed;
            }
        }

        return $this->evaluateSakubunLocal($topicTitle, $topicPrompt, $cleanText);
    }

    /**
     * @param list<array<string, mixed>> $contents
     * @return array{ok:bool, text:string, reason:string}
     */
    private function requestGemini(string $systemPrompt, array $contents, float $temperature = 0.5, int $maxOutputTokens = 900): array
    {
        $apiKey = trim((string) env('GEMINI_API_KEY', ''));
        if ($apiKey === '') {
            $apiKey = trim((string) getenv('GEMINI_API_KEY'));
        }
        if ($apiKey === '') {
            $apiKey = trim((string) ($_ENV['GEMINI_API_KEY'] ?? ''));
        }
        $apiKey = trim($apiKey, " \t\n\r\0\x0B\"'");

        if ($apiKey === '') {
            return ['ok' => false, 'text' => '', 'reason' => 'missing_key'];
        }

        if (!function_exists('curl_init')) {
            log_message('error', 'Sensei AI cannot reach Gemini because cURL extension is unavailable.');
            return ['ok' => false, 'text' => '', 'reason' => 'offline'];
        }

        $payload = json_encode([
            'system_instruction' => ['parts' => [['text' => $systemPrompt]]],
            'contents'           => $contents,
            'generationConfig'   => ['temperature' => $temperature, 'maxOutputTokens' => $maxOutputTokens],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($payload === false) {
            log_message('error', 'Sensei AI could not encode the Gemini request payload.');
            return ['ok' => false, 'text' => '', 'reason' => 'offline'];
        }

        $explicitUrl = trim((string) env('GEMINI_API_URL', ''), " \t\n\r\0\x0B\"'");
        $targets = [];

        if ($explicitUrl !== '') {
            $endpointParts = parse_url($explicitUrl);
            if (filter_var($explicitUrl, FILTER_VALIDATE_URL) === false || ($endpointParts['scheme'] ?? '') !== 'https') {
                log_message('error', 'Sensei AI Gemini endpoint must be a valid HTTPS URL.');
                return ['ok' => false, 'text' => '', 'reason' => 'offline'];
            }
            $targets[] = ['label' => 'custom_url', 'url' => $explicitUrl];
        } else {
            $models = $this->resolveCandidateModels();
            foreach ($models as $model) {
                $targets[] = [
                    'label' => $model,
                    'url'   => 'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($model) . ':generateContent',
                ];
            }
        }

        $lastReason = 'offline';
        foreach ($targets as $target) {
            $attempt = $this->sendGeminiCurlRequest($target['url'], $apiKey, $payload, $target['label']);
            if ($attempt['ok']) {
                return $attempt;
            }
            $lastReason = $attempt['reason'];
            // Lanjut ke model fallback untuk timeout/network error (status 0) atau HTTP 404, 429, 5xx
            if (empty($attempt['retryable'])) {
                break;
            }
        }

        return ['ok' => false, 'text' => '', 'reason' => $lastReason];
    }

    /**
     * @return list<string>
     */
    private function resolveCandidateModels(): array
    {
        $rawModels = trim((string) env('GEMINI_MODEL', ''), " \t\n\r\0\x0B\"'");
        if ($rawModels === '') {
            $rawModels = trim((string) getenv('GEMINI_MODEL'), " \t\n\r\0\x0B\"'");
        }

        $candidates = [];
        foreach (explode(',', $rawModels) as $part) {
            $clean = trim($part, " \t\n\r\0\x0B\"'");
            if ($clean !== '' && preg_match('/^[a-zA-Z0-9._-]{3,64}$/', $clean) === 1 && !in_array($clean, $candidates, true)) {
                $candidates[] = $clean;
            }
        }

        foreach ([self::DEFAULT_MODEL, 'gemini-3.5-flash-lite'] as $fallbackModel) {
            if (!in_array($fallbackModel, $candidates, true)) {
                $candidates[] = $fallbackModel;
            }
        }

        return $candidates;
    }

    /**
     * @return array{ok:bool, text:string, reason:string, status?:int, retryable?:bool}
     */
    private function sendGeminiCurlRequest(string $endpoint, string $apiKey, string $payload, string $modelLabel): array
    {
        $caBundle = $this->findLocalCaBundle();
        $verifySsl = true;

        for ($try = 0; $try < 2; $try++) {
            $handle = null;
            $startedAt = microtime(true);
            try {
                $handle = curl_init($endpoint);
                if ($handle === false) {
                    log_message('error', 'Sensei AI could not initialize the Gemini cURL request.');
                    return ['ok' => false, 'text' => '', 'reason' => 'offline', 'retryable' => true];
                }

                $curlOpts = [
                    CURLOPT_POST           => true,
                    CURLOPT_POSTFIELDS     => $payload,
                    CURLOPT_HTTPHEADER     => [
                        'Content-Type: application/json',
                        'Accept: application/json',
                        'x-goog-api-key: ' . $apiKey,
                    ],
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_CONNECTTIMEOUT => 5,
                    CURLOPT_TIMEOUT        => 18,
                    CURLOPT_SSL_VERIFYPEER => $verifySsl,
                    CURLOPT_SSL_VERIFYHOST => $verifySsl ? 2 : 0,
                ];
                if ($verifySsl && $caBundle !== null) {
                    $curlOpts[CURLOPT_CAINFO] = $caBundle;
                }

                if (!curl_setopt_array($handle, $curlOpts)) {
                    log_message('error', 'Sensei AI could not configure the Gemini cURL request.');
                    return ['ok' => false, 'text' => '', 'reason' => 'offline', 'retryable' => true];
                }

                $responseBody = curl_exec($handle);
                $statusCode = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
                $curlErrno = curl_errno($handle);
                $curlFailed = $responseBody === false;
            } catch (\Throwable $error) {
                $durationMs = (int) round((microtime(true) - $startedAt) * 1000);
                log_message('error', 'Sensei AI Gemini request raised {type} on model {model} after {ms}ms.', [
                    'type'  => get_class($error),
                    'model' => $modelLabel,
                    'ms'    => $durationMs,
                ]);
                return ['ok' => false, 'text' => '', 'reason' => 'offline', 'retryable' => true];
            } finally {
                if ($handle !== null && $handle !== false) {
                    curl_close($handle);
                }
            }

            $durationMs = (int) round((microtime(true) - $startedAt) * 1000);

            // Fallback SSL hanya di development lokal jika cURL error 60 (sertifikat lokal Windows/XAMPP)
            if ($curlFailed && $curlErrno === 60 && $verifySsl && ENVIRONMENT === 'development') {
                log_message('warning', 'Sensei AI hit cURL SSL error 60 in development on model {model} ({ms}ms); retrying without peer verify.', [
                    'model' => $modelLabel,
                    'ms'    => $durationMs,
                ]);
                $verifySsl = false;
                continue;
            }

            if ($curlFailed || $statusCode < 200 || $statusCode >= 300) {
                log_message('error', 'Sensei AI Gemini request failed on model {model} (HTTP {status}, cURL errno {errno}, {ms}ms).', [
                    'model'  => $modelLabel,
                    'status' => $statusCode,
                    'errno'  => $curlErrno,
                    'ms'     => $durationMs,
                ]);
                $retryable = $curlFailed || in_array($statusCode, [404, 429, 500, 502, 503, 504], true);
                return [
                    'ok'        => false,
                    'text'      => '',
                    'reason'    => $statusCode === 429 ? 'quota' : 'offline',
                    'status'    => $statusCode,
                    'retryable' => $retryable,
                ];
            }

            $response = json_decode((string) $responseBody, true);
            $parts = $response['candidates'][0]['content']['parts'] ?? [];
            $reply = '';
            foreach ($parts as $part) {
                if (isset($part['text']) && \is_string($part['text'])) {
                    $reply .= $part['text'];
                }
            }
            if (trim($reply) !== '') {
                log_message('info', 'Sensei AI Gemini request succeeded on model {model} in {ms}ms.', [
                    'model' => $modelLabel,
                    'ms'    => $durationMs,
                ]);
            }

            $reply = trim($reply);
            if ($reply === '') {
                log_message('error', 'Sensei AI Gemini response did not contain text candidates on model {model} ({ms}ms).', [
                    'model' => $modelLabel,
                    'ms'    => $durationMs,
                ]);
                return ['ok' => false, 'text' => '', 'reason' => 'offline', 'retryable' => true];
            }

            return ['ok' => true, 'text' => $reply, 'reason' => 'ok', 'status' => $statusCode];
        }

        return ['ok' => false, 'text' => '', 'reason' => 'offline', 'retryable' => true];
    }

    private function findLocalCaBundle(): ?string
    {
        foreach ([
            'C:\\xampp\\apache\\bin\\curl-ca-bundle.crt',
            'C:\\xampp\\php\\extras\\ssl\\cacert.pem',
        ] as $candidate) {
            if (is_file($candidate) && is_readable($candidate)) {
                return $candidate;
            }
        }
        return null;
    }

    /**
     * @return array{mime_type:string, data:string}|null
     */
    private function loadImageInlineData(string $relativePath): ?array
    {
        $clean = ltrim(str_replace(['\\', '..'], ['/', ''], $relativePath), '/');
        if (!str_starts_with($clean, 'uploads/ai_chat/')) {
            return null;
        }

        $fullPath = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean);
        if (!is_file($fullPath) || !is_readable($fullPath)) {
            return null;
        }

        $size = @filesize($fullPath);
        if ($size === false || $size <= 0 || $size > 4 * 1024 * 1024) {
            return null;
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($fullPath);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }

        $raw = @file_get_contents($fullPath);
        if ($raw === false || $raw === '') {
            return null;
        }

        return [
            'mime_type' => $mime,
            'data'      => base64_encode($raw),
        ];
    }

    /**
     * @return array{source:string, corrected_text:string, translation_id:string, explanation_md:string, raw_reply:string}|null
     */
    private function parseSakubunGeminiJson(string $rawText, string $fallbackOriginal): ?array
    {
        $trimmed = trim($rawText);
        if (preg_match('/```(?:json)?\s*([\s\S]*?)```/u', $trimmed, $m) === 1) {
            $trimmed = trim($m[1]);
        }

        $decoded = json_decode($trimmed, true);
        if (!\is_array($decoded)) {
            return [
                'source'         => 'gemini',
                'corrected_text' => $fallbackOriginal,
                'translation_id' => '',
                'explanation_md' => $rawText,
                'raw_reply'      => $rawText,
            ];
        }

        $corrected = trim((string) ($decoded['corrected_text'] ?? $fallbackOriginal));
        $translation = trim((string) ($decoded['translation_id'] ?? ''));
        $explanation = trim((string) ($decoded['explanation_md'] ?? ''));
        if ($corrected === '') {
            $corrected = $fallbackOriginal;
        }
        if ($explanation === '') {
            $explanation = 'Kalimatmu sudah diperiksa oleh Sensei AI.';
        }

        return [
            'source'         => 'gemini',
            'corrected_text' => $corrected,
            'translation_id' => $translation,
            'explanation_md' => $explanation,
            'raw_reply'      => $rawText,
        ];
    }

    /**
     * Analisis koreksi Sakubun lokal berbasis kaidah N5-N4 ketika API Gemini tidak aktif/terjangkau.
     *
     * @return array{source:string, corrected_text:string, translation_id:string, explanation_md:string, raw_reply:string}
     */
    public function evaluateSakubunLocal(string $topicTitle, string $topicPrompt, string $userText): array
    {
        $text = trim(preg_replace('/\r\n?/', "\n", $userText) ?? $userText);
        $hasJapanese = preg_match('/[\p{Hiragana}\p{Katakana}\p{Han}]/u', $text) === 1;

        if (!$hasJapanese) {
            $template = $this->suggestSakubunTemplate($topicTitle);
            $explanation = "- **Aksara Jepang Belum Terdeteksi**: Teks yang dikirim belum memakai Hiragana, Katakana, atau Kanji.\n"
                . "- **Saran Penulisan**: Aktifkan keyboard Jepang (IME) lalu susun kalimat menggunakan akhiran sopan **〜です** / **〜ます**.\n"
                . "- **Contoh Referensi**: Sensei menyiapkan contoh kalimat yang bisa kamu modifikasi pada kotak versi perbaikan di atas.";

            return [
                'source'         => 'local',
                'corrected_text' => $template['jp'],
                'translation_id' => $template['id'],
                'explanation_md' => $explanation,
                'raw_reply'      => $template['jp'] . "\n\n" . $explanation,
            ];
        }

        $corrected = $text;
        $notes = [];

        // 1. Partikel topik は yang tertulis わ
        if (preg_match('/(私|わたし|僕|ぼく|これ|それ|あれ|今日|きょう|昨日|きのう|明日|あした|名前|なまえ|趣味|しゅみ)わ/u', $corrected) === 1) {
            $corrected = preg_replace('/(私|わたし|僕|ぼく|これ|それ|あれ|今日|きょう|昨日|きのう|明日|あした|名前|なまえ|趣味|しゅみ)わ/u', '$1は', $corrected) ?? $corrected;
            $notes[] = '**Partikel Topik (`は` vs `わ`)**: Kata ganti atau keterangan waktu sebagai topik kalimat menggunakan partikel **は** (dibaca *wa*), bukan huruf **わ**.';
        }

        // 2. Sapaan こんにちは / こんばんは
        if (preg_match('/(こんにち|こんばん)わ/u', $corrected) === 1) {
            $corrected = preg_replace('/(こんにち|こんばん)わ/u', '$1は', $corrected) ?? $corrected;
            $notes[] = '**Ejaan Sapaan**: `こんにちは` dan `こんばんは` ditulis dengan huruf **は** di akhir, bukan **わ**.';
        }

        // 3. Partikel tujuan kata kerja gerak (を -> へ)
        if (preg_match('/(学校|がっこう|会社|かいしゃ|日本|にほん|駅|えき|病院|びょういん|家|いえ|うち|国|くに|部屋|へや|東京|とうきょう|スーパー|公園|こうえん)を(行き|いき|行っ|いっ|来|き|帰り|かえり|帰っ|かえっ)/u', $corrected) === 1) {
            $corrected = preg_replace(
                '/(学校|がっこう|会社|かいしゃ|日本|にほん|駅|えき|病院|びょういん|家|いえ|うち|国|くに|部屋|へや|東京|とうきょう|スーパー|公園|こうえん)を(行き|いき|行っ|いっ|来|き|帰り|かえり|帰っ|かえっ)/u',
                '$1へ$2',
                $corrected
            ) ?? $corrected;
            $notes[] = '**Partikel Arah/Tujuan (`へ` / `に` vs `を`)**: Kata kerja perpindahan seperti `行きます` (pergi), `来ます` (datang), dan `帰ります` (pulang) memakai partikel **へ** atau **に** untuk tempat tujuan, bukan **を**.';
        }

        // 4. Partikel lokasi tindakan (に -> で) untuk kata kerja aksi
        if (preg_match('/(学校|がっこう|図書館|としょかん|家|いえ|部屋|へや|会社|かいしゃ|食堂|しょくどう|レストラン|公園|こうえん|教室|きょうしつ|日本|にほん)に(勉強|べんきょう|仕事|しごと|働き|はたらき|働い|食べ|たべ|飲み|のみ|読み|よみ|書き|かき|遊び|あそび|買い|かい)/u', $corrected) === 1) {
            $corrected = preg_replace(
                '/(学校|がっこう|図書館|としょかん|家|いえ|部屋|へや|会社|かいしゃ|食堂|しょくどう|レストラン|公園|こうえん|教室|きょうしつ|日本|にほん)に(勉強|べんきょう|仕事|しごと|働き|はたらき|働い|食べ|たべ|飲み|のみ|読み|よみ|書き|かき|遊び|あそび|買い|かい)/u',
                '$1で$2',
                $corrected
            ) ?? $corrected;
            $notes[] = '**Partikel Tempat Aktivitas (`で` vs `に`)**: Lokasi berlangsungnya sebuah aktivitas (belajar, makan, bekerja, membaca) menggunakan partikel **で**, bukan **に**.';
        }

        // 5. Kata sifat/keadaan yang memakai が bukan を
        if (preg_match('/を(好き|すき|嫌い|きらい|上手|じょうず|下手|へた|あり|いり|分かり|わかり|出来|でき)/u', $corrected) === 1) {
            $corrected = preg_replace('/を(好き|すき|嫌い|きらい|上手|じょうず|下手|へた|あり|いり|分かり|わかり|出来|でき)/u', 'が$1', $corrected) ?? $corrected;
            $notes[] = '**Partikel Objek Perasaan & Kemampuan (`が` vs `を`)**: Kata seperti `好きです` (suka), `わかります` (mengerti), `できます` (bisa), dan `あります` (ada/punya) berpasangan dengan partikel **が**, bukan **を**.';
        }

        // 6. Konjugasi ganda ますです / ましたです
        if (preg_match('/(ます|ました|ません|ませんでした)です/u', $corrected) === 1) {
            $corrected = preg_replace('/(ます|ました|ません|ませんでした)です/u', '$1', $corrected) ?? $corrected;
            $notes[] = '**Konjugasi Sopan (`〜ます` + `です`)**: Akhiran `〜ます` / `〜ました` / `〜ません` sudah merupakan bentuk sopan kata kerja sehingga tidak boleh diikuti `です`.';
        }

        // 7. Bentuk kamus + です pada kata kerja umum
        $dictVerbMap = [
            '行くです' => '行きます', 'いくです' => 'いきます',
            '来るです' => '来ます', 'くるです' => 'きます',
            '帰るです' => '帰ります', 'かえるです' => 'かえります',
            '食べるです' => '食べます', 'たべるです' => '食べます',
            '飲むです' => '飲みます', 'のむです' => 'のみます',
            '見るです' => '見ます', 'みるです' => 'みます',
            'するです' => 'します',
            '勉強するです' => '勉強します', 'べんきょうするです' => 'べんきょうします',
            '働くです' => '働きます', 'はたらくです' => 'はたらきます',
            '起きるです' => '起きます', 'おきるです' => 'おきます',
            '寝るです' => '寝ます', 'ねるです' => 'ねます',
            '読むです' => '読みます', 'よむです' => 'よみます',
            '書くです' => '書きます', 'かくです' => 'かきます',
            '話すです' => '話します', 'はなすです' => 'はなします',
        ];
        $foundDictVerbDesu = false;
        foreach ($dictVerbMap as $bad => $good) {
            if (str_contains($corrected, $bad)) {
                $corrected = str_replace($bad, $good, $corrected);
                $foundDictVerbDesu = true;
            }
        }
        if ($foundDictVerbDesu) {
            $notes[] = '**Konjugasi Kata Kerja + `です`**: Kata kerja bentuk kamus (`行く`, `食べる`, `勉強する`, dll.) tidak langsung ditempeli `です`; ubah ke bentuk sopan **〜ます**.';
        }

        // 8. Kata sifat-i + だ
        if (preg_match('/(高い|たかい|おいしい|大きい|おおきい|小さい|ちいさい|楽しい|たのしい|忙しい|いそがしい|暑い|あつい|寒い|さむい|いい|よい|難しい|むずかしい|新しい|あたらしい|古い|ふるい)だ([。！？\s]|$)/u', $corrected) === 1) {
            $corrected = preg_replace(
                '/(高い|たかい|おいしい|大きい|おおきい|小さい|ちいさい|楽しい|たのしい|忙しい|いそがしい|暑い|あつい|寒い|さむい|いい|よい|難しい|むずかしい|新しい|あたらしい|古い|ふるい)だ([。！？\s]|$)/u',
                '$1です$2',
                $corrected
            ) ?? $corrected;
            $notes[] = '**Konjugasi Kata Sifat-i**: Kata sifat berakhiran `-い` tidak boleh memakai `だ`. Untuk bentuk sopan, gunakan langsung `〜いです`.';
        }

        // 9. Kesesuaian kala waktu (lampau vs masa depan)
        $sentences = preg_split('/(?<=[。！？\n])/u', $corrected, -1, PREG_SPLIT_NO_EMPTY) ?: [$corrected];
        $tensePastFixed = false;
        $tenseFutureFixed = false;
        foreach ($sentences as &$sentence) {
            if (preg_match('/(昨日|きのう|先週|せんしゅう|先月|せんげつ|去年|きょねん)/u', $sentence) === 1
                && preg_match('/(ます|ません|です)([。！？\s]*)$/u', $sentence) === 1
                && preg_match('/(ました|ませんでした|でした)([。！？\s]*)$/u', $sentence) === 0) {
                $sentence = preg_replace(
                    ['/ません([。！？\s]*)$/u', '/ます([。！？\s]*)$/u', '/です([。！？\s]*)$/u'],
                    ['ませんでした$1', 'ました$1', 'でした$1'],
                    $sentence
                ) ?? $sentence;
                $tensePastFixed = true;
            } elseif (preg_match('/(明日|あした|来週|らいしゅう|来月|らいげつ|来年|らいねん)/u', $sentence) === 1
                && preg_match('/(ました|ませんでした|でした)([。！？\s]*)$/u', $sentence) === 1) {
                $sentence = preg_replace(
                    ['/ませんでした([。！？\s]*)$/u', '/ました([。！？\s]*)$/u', '/でした([。！？\s]*)$/u'],
                    ['ません$1', 'ます$1', 'です$1'],
                    $sentence
                ) ?? $sentence;
                $tenseFutureFixed = true;
            }
        }
        unset($sentence);
        $corrected = implode('', $sentences);
        if ($tensePastFixed) {
            $notes[] = '**Konjugasi Kala Lampau**: Karena kalimat menyebut waktu lampau (`昨日`, `先週`, `去年`), akhir kalimat diubah ke bentuk lampau sopan (**〜ました / 〜でした**).';
        }
        if ($tenseFutureFixed) {
            $notes[] = '**Konjugasi Kala Non-Lampau**: Untuk waktu mendatang (`明日`, `来週`, `来年`), gunakan bentuk **〜ます / 〜です**, bukan lampau.';
        }

        // 10. Pengulangan "私は" berlebihan di beberapa kalimat
        $watashiCount = preg_match_all('/(?:私|わたし)は/u', $corrected);
        if ($watashiCount >= 2) {
            $firstSeen = false;
            $corrected = preg_replace_callback('/(?:^|(?<=[。！？\s]))(私|わたし)は[、,\s]*/u', static function (array $m) use (&$firstSeen): string {
                if (!$firstSeen) {
                    $firstSeen = true;
                    return $m[0];
                }
                return '';
            }, $corrected) ?? $corrected;
            $notes[] = '**Kealamian Kalimat (`私は`)**: Setelah subjek `私は` diperkenalkan pada kalimat awal, penutur asli biasanya tidak mengulang `私は` di kalimat berikutnya karena subjeknya sudah dipahami dari konteks.';
        }

        // 11. Partikel ganda yang tidak disengaja (をを, がが)
        if (preg_match('/([をがで])\1/u', $corrected) === 1) {
            $corrected = preg_replace('/([をがで])\1+/u', '$1', $corrected) ?? $corrected;
            $notes[] = '**Penulisan Partikel Ganda**: Ditemukan partikel yang tertulis dua kali berturut-turut dan sudah dirapikan menjadi satu.';
        }

        // 12. Tanda baca penutup 。
        if (preg_match('/[。！？.!?]$/u', $corrected) !== 1) {
            $corrected .= '。';
            $notes[] = '**Tanda Baca Jepang**: Kalimat bahasa Jepang ditutup dengan tanda titik bulat (**。**).';
        }

        if ($notes === []) {
            $notes[] = '**Struktur Sudah Baik!**: Secara umum penggunaan partikel, konjugasi sopan (`〜です／〜ます`), dan tanda baca pada karanganmu sudah rapi dan mudah dipahami.';
            $notes[] = '**Saran Pengembangan Kosakata**: Coba variasi kata penghubung seperti `それから` (lalu), `そして` (dan kemudian), atau keterangan frekuensi (`毎日`, `よく`, `時々`) agar kalimatmu makin kaya.';
        }

        $notes[] = '*Catatan: Evaluasi ini memakai analisis kaidah lokal Nihongo Step (Mode Offline / tanpa `GEMINI_API_KEY`).*';
        $explanationMd = '- ' . implode("\n- ", $notes);

        return [
            'source'         => 'local',
            'corrected_text' => $corrected,
            'translation_id' => '',
            'explanation_md' => $explanationMd,
            'raw_reply'      => $corrected . "\n\n" . $explanationMd,
        ];
    }

    /**
     * @return array{jp:string, id:string}
     */
    private function suggestSakubunTemplate(string $topicTitle): array
    {
        $lower = mb_strtolower($topicTitle, 'UTF-8');
        if (str_contains($lower, 'perkenal') || str_contains($lower, 'jiko')) {
            return [
                'jp' => '初めまして。私はアディと申します。インドネシアから来ました。毎日日本語を勉強しています。よろしくお願いします。',
                'id' => 'Salam kenal. Nama saya Adi. Saya berasal dari Indonesia. Setiap hari saya belajar bahasa Jepang. Mohon bimbingannya.',
            ];
        }
        if (str_contains($lower, 'aktivitas') || str_contains($lower, 'hari ini')) {
            return [
                'jp' => '今日、私は朝六時に起きました。七時に朝ご飯を食べて、会社へ行きました。夜、家で日本語を勉強します。',
                'id' => 'Hari ini saya bangun jam 6 pagi. Jam 7 saya makan sarapan lalu pergi ke kantor. Malam hari saya belajar bahasa Jepang di rumah.',
            ];
        }

        return [
            'jp' => '私は毎日コツコツ日本語を勉強しています。日本へ行くことが目標です。これからも頑張ります。',
            'id' => 'Saya belajar bahasa Jepang dengan tekun setiap hari. Target saya adalah pergi ke Jepang. Mulai sekarang pun saya akan terus bersemangat.',
        ];
    }

    public function generateLocalReply(string $message, string $pageContext, string $reason = 'offline', int $turn = 0, bool $hasImage = false): string
    {
        $query = mb_strtolower($message, 'UTF-8');
        $answer = $this->findLocalAnswer($query);
        $intro = match ($reason) {
            'missing_key' => 'Layanan Gemini Vision belum dikonfigurasi di server, jadi Sensei memakai materi lokal. ',
            'quota'       => 'Kuota atau batas permintaan Gemini API sedang penuh, jadi Sensei memakai materi lokal sementara. ',
            default       => 'Gemini sedang tidak dapat dijangkau, jadi Sensei memakai materi lokal. ',
        };

        if ($hasImage) {
            return $intro . "Untuk membaca teks dari gambar, koneksi ke Gemini Vision diperlukan.\n\n"
                . ($answer !== null
                    ? $answer
                    : "Sambil menunggu koneksi kembali normal, kamu bisa menuliskan teks Jepang yang ada di gambar secara langsung agar Sensei bantu jelaskan.");
        }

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

    /**
     * Evaluasi raport belajar mingguan/bulanan dari metrik database.
     *
     * @param array<string, mixed> $metrics
     * @return array<string, mixed>
     */
    public function generateLearningReport(array $metrics, string $periodLabel): array
    {
        $systemPrompt = <<<'PROMPT'
Kamu adalah Sensei AI Nihongo Step, mentor belajar bahasa Jepang untuk pelajar dan calon pekerja Indonesia (JLPT N5–N1 & SSW).
Berdasarkan data statistik belajar nyata pengguna pada periode tertentu, buatlah evaluasi raport belajar dalam Bahasa Indonesia yang memotivasi, spesifik pada angka/kelemahan pengguna, dan praktis.

WAJIB balas HANYA dalam format JSON murni tanpa teks lain di luar JSON:
{
  "performance_summary": "Pencapaian Terbaik: 2-3 kalimat ringkasan kekuatan & pencapaian utama pengguna berdasarkan angka",
  "areas_to_improve": ["Prioritas Perbaikan Utama 1 berdasarkan data/mistake vault", "Prioritas Perbaikan Utama 2"],
  "action_plan": ["Hari 1-2: target latihan singkat", "Hari 3-4: target latihan singkat", "Hari 5-6: target latihan singkat", "Hari 7: evaluasi & review mingguan"],
  "readiness_note": "catatan singkat kesiapan JLPT/SSW pengguna saat ini"
}
PROMPT;

        $metricsJson = json_encode($metrics, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}';
        $userPrompt = "Periode Raport: {$periodLabel}\nStatistik Belajar Pengguna:\n{$metricsJson}";

        $result = $this->requestGemini($systemPrompt, [
            ['role' => 'user', 'parts' => [['text' => $userPrompt]]],
        ], 0.4, 1100);

        if ($result['ok']) {
            $decoded = $this->decodeJsonObject($result['text']);
            if ($decoded !== null && !empty($decoded['performance_summary'])) {
                return [
                    'source'              => 'gemini',
                    'performance_summary' => trim((string) $decoded['performance_summary']),
                    'areas_to_improve'    => array_values(array_filter(array_map('strval', (array) ($decoded['areas_to_improve'] ?? [])))),
                    'action_plan'         => array_values(array_filter(array_map('strval', (array) ($decoded['action_plan'] ?? [])))),
                    'readiness_note'      => trim((string) ($decoded['readiness_note'] ?? '')),
                ];
            }
        }

        return $this->generateLearningReportLocal($metrics, $periodLabel);
    }

    /**
     * @param array<string, mixed> $metrics
     * @return array<string, mixed>
     */
    public function generateLearningReportLocal(array $metrics, string $periodLabel): array
    {
        $activeDays = (int) ($metrics['active_days'] ?? 0);
        $totalMinutes = (int) ($metrics['total_minutes'] ?? 0);
        $srsTotal = (int) ($metrics['srs_total_reviewed'] ?? 0);
        $jlptCount = (int) ($metrics['jlpt_attempts'] ?? 0);
        $jlptAvg = (int) ($metrics['jlpt_avg_score'] ?? 0);
        $mensetsuCount = (int) ($metrics['mensetsu_count'] ?? 0);
        $mistakes = (array) ($metrics['top_mistakes'] ?? []);

        $summary = "Pada periode {$periodLabel}, kamu mencatat {$activeDays} hari aktif belajar ({$totalMinutes} menit) dan mengulas {$srsTotal} item SRS.";
        if ($jlptCount > 0) {
            $summary .= " Kamu juga menyelesaikan {$jlptCount} latihan/tryout JLPT dengan skor rata-rata {$jlptAvg}.";
        }
        if ($mensetsuCount > 0) {
            $summary .= " Simulasi Mensetsu AI telah diikuti sebanyak {$mensetsuCount} kali.";
        }

        $areas = [];
        if ($activeDays < 3) {
            $areas[] = 'Konsistensi belajar harian masih perlu ditingkatkan (target minimal 10–15 menit setiap hari).';
        }
        if ($mistakes !== []) {
            $firstM = $mistakes[0];
            $areas[] = 'Masih ada catatan kesalahan di Mistake Vault (' . ($firstM['module_type'] ?? 'materi') . ') yang perlu diulang sampai tuntas.';
        }
        if ($mensetsuCount === 0) {
            $areas[] = 'Belum ada latihan wawancara Mensetsu AI pada periode ini untuk menguji kelancaran berbicara.';
        }
        if ($areas === []) {
            $areas[] = 'Pertahankan ritme ulasan SRS agar kosakata dan kanji yang sudah dikuasai tidak cepat lupa.';
        }

        $plan = [
            'Hari 1–2: Luangkan 15 menit/hari untuk menyelesaikan antrean ulasan SRS (Hiragana/Katakana/Kanji/Kosakata).',
            'Hari 3–4: Tinjau dan selesaikan minimal 5 item aktif di Mistake Vault agar kesalahan serupa tidak terulang.',
            'Hari 5–6: Lakukan 1 sesi Latihan Membaca/Berbicara atau Menulis Sakubun untuk melatih produksi kalimat.',
            'Hari 7: Ikuti 1 sesi Simulasi Mensetsu AI atau Tryout mini untuk mengukur peningkatan skor.',
        ];

        $readiness = $jlptAvg >= 70 || $srsTotal >= 40
            ? 'Fondasi belajarmu sudah cukup solid. Tingkatkan latihan soal berbatas waktu dan simulasi wawancara.'
            : 'Fokus memperkuat kosakata dasar, partikel, dan konsistensi harian sebelum mengikuti ujian resmi.';

        return [
            'source'              => 'local',
            'performance_summary' => $summary,
            'areas_to_improve'    => $areas,
            'action_plan'         => $plan,
            'readiness_note'      => $readiness,
        ];
    }

    /**
     * Satu giliran wawancara dinamis Mensetsu AI berbasis CV & target pekerjaan.
     *
     * @param array<string, mixed> $sessionContext
     * @param list<array<string, mixed>> $history
     * @return array{source:string, interviewer_jp:string, interviewer_romaji:string, interviewer_id:string, interviewer_note:string, is_closing:bool}
     */
    public function conductAiMensetsuTurn(
        array $sessionContext,
        array $history,
        string $userAnswer,
        int $questionNumber,
        int $maxQuestions
    ): array {
        $targetJob = trim((string) ($sessionContext['target_job'] ?? 'SSW / Pekerja Umum'));
        $level = trim((string) ($sessionContext['language_level'] ?? 'N5-N4'));
        $cvSummary = mb_substr(trim((string) ($sessionContext['cv_summary'] ?? '')), 0, 1800, 'UTF-8');
        $locationLabel = trim((string) ($sessionContext['location_label'] ?? ''));
        $locationLine = $locationLabel !== '' ? "\nKonteks Lokasi / Zona Waktu Kandidat saat ini: {$locationLabel}." : '';

        $levelInstruction = match ($level) {
            'N2-N1' => 'Gunakan bahasa Jepang bisnis formal / Keigo (Sonkeigo & Kenjougo) secara alami.',
            'N3'    => 'Gunakan bahasa Jepang wawancara standar (Teineigo / Desu-Masu) dengan kosakata kerja menengah.',
            default => 'Gunakan bahasa Jepang sederhana dan jelas (level N5–N4, Desu-Masu, kalimat pendek mudah dipahami).',
        };

        $systemPrompt = <<<PROMPT
Kamu adalah pewawancara (Mensetsukan / 面接官) perusahaan Jepang untuk posisi: {$targetJob}.
Tingkat bahasa wawancara: {$level}. {$levelInstruction}{$locationLine}

Profil / CV Kandidat:
{$cvSummary}

ATURAN KETAT:
1. Ajukan HANYA 1 pertanyaan per giliran. Jangan memborong beberapa pertanyaan sekaligus.
2. Pada pertanyaan ke-1, sapa kandidat dengan sopan dan minta kandidat memperkenalkan diri (Jikoshoukai).
3. Pada pertanyaan ke-2 hingga terakhir, gali isi CV asli kandidat (pengalaman kerja/magang, pendidikan, sertifikat, alasan melamar sektor {$targetJob}, kelebihan/kekurangan, atau studi kasus kerja) serta berikan follow-up yang nyambung dengan jawaban kandidat sebelumnya.
4. Saat ini adalah pertanyaan ke-{$questionNumber} dari total {$maxQuestions} pertanyaan. Jika {$questionNumber} > {$maxQuestions}, sampaikan penutup wawancara yang sopan dan set "is_closing": true.

WAJIB balas HANYA dalam format JSON murni:
{
  "interviewer_jp": "kalimat pewawancara dalam bahasa Jepang (Kanji/Kana natural)",
  "interviewer_romaji": "transkripsi romaji lengkap",
  "interviewer_id": "terjemahan Bahasa Indonesia yang akurat",
  "interviewer_note": "catatan singkat/tanggapan hangat 1 kalimat tentang jawaban kandidat sebelumnya (kosongkan jika pertanyaan ke-1)",
  "is_closing": false
}
PROMPT;

        $contents = [];
        $recent = \array_slice($history, -8);
        foreach ($recent as $turn) {
            $jp = trim((string) ($turn['interviewer_jp'] ?? ''));
            if ($jp !== '') {
                $contents[] = ['role' => 'model', 'parts' => [['text' => $jp]]];
            }
            $uAns = trim((string) ($turn['user_answer'] ?? ''));
            if ($uAns !== '') {
                $contents[] = ['role' => 'user', 'parts' => [['text' => $uAns]]];
            }
        }

        if ($questionNumber === 1 && $contents === []) {
            $contents[] = ['role' => 'user', 'parts' => [['text' => '面接を始めましょう。よろしくお願いいたします。']]];
        } elseif ($userAnswer !== '') {
            $contents[] = ['role' => 'user', 'parts' => [['text' => $userAnswer]]];
        }

        $result = $this->requestGemini($systemPrompt, $contents, 0.55, 850);
        if ($result['ok']) {
            $decoded = $this->decodeJsonObject($result['text']);
            if ($decoded !== null && !empty($decoded['interviewer_jp'])) {
                return [
                    'source'             => 'gemini',
                    'interviewer_jp'     => trim((string) $decoded['interviewer_jp']),
                    'interviewer_romaji' => trim((string) ($decoded['interviewer_romaji'] ?? '')),
                    'interviewer_id'     => trim((string) ($decoded['interviewer_id'] ?? '')),
                    'interviewer_note'   => trim((string) ($decoded['interviewer_note'] ?? '')),
                    'is_closing'         => !empty($decoded['is_closing']) || $questionNumber > $maxQuestions,
                ];
            }
        }

        return $this->conductAiMensetsuTurnLocal($targetJob, $questionNumber, $maxQuestions);
    }

    /**
     * @return array{source:string, interviewer_jp:string, interviewer_romaji:string, interviewer_id:string, interviewer_note:string, is_closing:bool}
     */
    private function conductAiMensetsuTurnLocal(string $targetJob, int $questionNumber, int $maxQuestions): array
    {
        if ($questionNumber > $maxQuestions) {
            return [
                'source'             => 'local',
                'interviewer_jp'     => 'ありがとうございました。これで面接を終わります。お疲れ様でした。',
                'interviewer_romaji' => 'Arigatou gozaimashita. Kore de mensetsu o owarimasu. Otsukaresama deshita.',
                'interviewer_id'     => 'Terima kasih banyak. Wawancara hari ini selesai sampai di sini.',
                'interviewer_note'   => 'Jawabanmu sudah dicatat. Silakan klik Akhiri & Nilai Wawancara.',
                'is_closing'         => true,
            ];
        }

        $bank = [
            1 => [
                'jp'     => '初めまして。本日はよろしくお願いいたします。まず、自己紹介をお願いします。',
                'romaji' => 'Hajimemashite. Honjitsu wa yoroshiku onegaishimasu. Mazu, jikoshoukai o onegaishimasu.',
                'id'     => 'Salam kenal. Mohon kerja samanya hari ini. Pertama-tama, silakan perkenalkan diri Anda.',
            ],
            2 => [
                'jp'     => "どうして{$targetJob}の仕事を選びましたか。",
                'romaji' => "Doushite {$targetJob} no shigoto o erabimashita ka.",
                'id'     => "Mengapa Anda memilih pekerjaan di bidang {$targetJob}?",
            ],
            3 => [
                'jp'     => '今までの経験の中で、一番頑張ったことは何ですか。',
                'romaji' => 'Ima made no keiken no naka de, ichiban ganbatta koto wa nan desu ka.',
                'id'     => 'Dari pengalaman Anda selama ini, hal apa yang paling Anda perjuangkan?',
            ],
            4 => [
                'jp'     => 'あなたの長所と短所を教えてください。',
                'romaji' => 'Anata no chousho to tansho o oshiete kudasai.',
                'id'     => 'Tolong beritahu kelebihan dan kekurangan Anda.',
            ],
        ];
        $pick = $bank[$questionNumber] ?? [
            'jp'     => '日本で働き始めたら、どのような目標を達成したいですか。',
            'romaji' => 'Nihon de hatarakihajimetara, dono you na mokuhyou o tassei shitai desu ka.',
            'id'     => 'Jika mulai bekerja di Jepang nanti, target seperti apa yang ingin Anda capai?',
        ];

        return [
            'source'             => 'local',
            'interviewer_jp'     => $pick['jp'],
            'interviewer_romaji' => $pick['romaji'],
            'interviewer_id'     => $pick['id'],
            'interviewer_note'   => $questionNumber > 1 ? 'Terima kasih atas jawabannya, mari lanjut ke pertanyaan berikutnya.' : '',
            'is_closing'         => false,
        ];
    }

    /**
     * Evaluasi akhir sesi wawancara Mensetsu AI.
     *
     * @param array<string, mixed> $sessionContext
     * @param list<array<string, mixed>> $history
     * @return array<string, mixed>
     */
    public function evaluateAiMensetsuSession(array $sessionContext, array $history): array
    {
        $targetJob = trim((string) ($sessionContext['target_job'] ?? 'SSW / Pekerja Umum'));
        $level = trim((string) ($sessionContext['language_level'] ?? 'N5-N4'));
        $cvSummary = mb_substr(trim((string) ($sessionContext['cv_summary'] ?? '')), 0, 1400, 'UTF-8');

        $transcriptLines = [];
        foreach (\array_slice($history, -10) as $idx => $turn) {
            $q = trim((string) ($turn['interviewer_jp'] ?? ''));
            $a = trim((string) ($turn['user_answer'] ?? ''));
            if ($q !== '' || $a !== '') {
                $num = $idx + 1;
                $transcriptLines[] = "Q{$num} (Pewawancara): {$q}\nA{$num} (Kandidat): " . ($a !== '' ? $a : '(tidak dijawab)');
            }
        }
        $transcriptText = implode("\n\n", $transcriptLines);

        $systemPrompt = <<<'PROMPT'
Kamu adalah Sensei AI Nihongo Step sekaligus asesor wawancara kerja Jepang (Mensetsu).
Evaluasi transkrip wawancara kandidat dibandingkan dengan CV dan target pekerjaannya secara objektif, suportif, dan edukatif dalam Bahasa Indonesia.

WAJIB balas HANYA dalam format JSON murni:
{
  "score_overall": 80,
  "score_relevance": 82,
  "score_language": 76,
  "score_etiquette": 85,
  "summary": "ringkasan evaluasi 2-3 kalimat",
  "good_points": ["hal bagus 1", "hal bagus 2"],
  "corrections": [
    {
      "user_said": "kutipan jawaban kandidat",
      "better_jp": "versi bahasa Jepang/Keigo yang lebih natural + (romaji)",
      "explanation_id": "alasan perbaikan dalam Bahasa Indonesia"
    }
  ],
  "vocabulary": [
    {"jp": "単語", "reading": "たんご (tango)", "arti": "arti bahasa Indonesia"}
  ]
}
PROMPT;

        $userPrompt = "Target Pekerjaan: {$targetJob}\nLevel Wawancara: {$level}\nRingkasan CV:\n{$cvSummary}\n\nTranskrip Wawancara:\n{$transcriptText}";

        $result = $this->requestGemini($systemPrompt, [
            ['role' => 'user', 'parts' => [['text' => $userPrompt]]],
        ], 0.35, 1300);

        if ($result['ok']) {
            $decoded = $this->decodeJsonObject($result['text']);
            if ($decoded !== null && isset($decoded['score_overall'])) {
                return [
                    'source'          => 'gemini',
                    'score_overall'   => max(0, min(100, (int) $decoded['score_overall'])),
                    'score_relevance' => max(0, min(100, (int) ($decoded['score_relevance'] ?? $decoded['score_overall']))),
                    'score_language'  => max(0, min(100, (int) ($decoded['score_language'] ?? $decoded['score_overall']))),
                    'score_etiquette' => max(0, min(100, (int) ($decoded['score_etiquette'] ?? $decoded['score_overall']))),
                    'summary'         => trim((string) ($decoded['summary'] ?? '')),
                    'good_points'     => array_values(array_filter(array_map('strval', (array) ($decoded['good_points'] ?? [])))),
                    'corrections'     => is_array($decoded['corrections'] ?? null) ? array_slice($decoded['corrections'], 0, 5) : [],
                    'vocabulary'      => is_array($decoded['vocabulary'] ?? null) ? array_slice($decoded['vocabulary'], 0, 6) : [],
                ];
            }
        }

        return $this->evaluateAiMensetsuLocal($targetJob, $history);
    }

    /**
     * @param list<array<string, mixed>> $history
     * @return array<string, mixed>
     */
    private function evaluateAiMensetsuLocal(string $targetJob, array $history): array
    {
        $answeredCount = 0;
        foreach ($history as $turn) {
            if (trim((string) ($turn['user_answer'] ?? '')) !== '') {
                $answeredCount++;
            }
        }
        $base = min(90, 55 + ($answeredCount * 7));

        return [
            'source'          => 'local',
            'score_overall'   => $base,
            'score_relevance' => $base,
            'score_language'  => max(50, $base - 4),
            'score_etiquette' => min(95, $base + 3),
            'summary'         => "Kamu menjawab {$answeredCount} pertanyaan wawancara untuk posisi {$targetJob}. Terus latih penggunaan pola sopan (Desu/Masu atau Keigo) dan hubungkan jawaban dengan pengalaman CV-mu.",
            'good_points'     => [
                'Berani merespons pertanyaan wawancara secara runtut.',
                'Mempraktikkan alur perkenalan dan penjelasan motivasi kerja.',
            ],
            'corrections'     => [
                [
                    'user_said'      => 'Saya ingin bekerja keras di Jepang.',
                    'better_jp'      => '日本の職場で安全とルールを守り、一生懸命頑張りたいと思います。(Nihon no shokuba de anzen to ruuru o mamori, isshoukenmei ganbaritai to omoimasu.)',
                    'explanation_id' => 'Menyebutkan komitmen pada keselamatan (安全) dan aturan kerja membuat jawaban lebih meyakinkan bagi pewawancara Jepang.',
                ],
            ],
            'vocabulary'      => [
                ['jp' => '志望動機', 'reading' => 'しぼうどうき (shibou douki)', 'arti' => 'alasan / motivasi melamar'],
                ['jp' => '一生懸命', 'reading' => 'いっしょうけんめい (isshoukenmei)', 'arti' => 'dengan sekuat tenaga'],
                ['jp' => '責任感', 'reading' => 'せきにんかん (sekininkan)', 'arti' => 'rasa tanggung jawab'],
            ],
        ];
    }

    /**
     * Ide jawaban singkat untuk membantu kandidat menjawab pertanyaan Mensetsu.
     *
     * @param array<string, mixed> $sessionContext
     * @return array{source:string, tips_id:string, samples:list<array{jp:string, romaji:string, arti:string}>}
     */
    public function generateMensetsuAnswerHint(array $sessionContext, string $questionJp): array
    {
        $targetJob = trim((string) ($sessionContext['target_job'] ?? 'SSW / Pekerja Umum'));
        $level = trim((string) ($sessionContext['language_level'] ?? 'N5-N4'));
        $cvSummary = mb_substr(trim((string) ($sessionContext['cv_summary'] ?? '')), 0, 900, 'UTF-8');

        $systemPrompt = <<<'PROMPT'
Kamu adalah Sensei AI Nihongo Step yang membantu kandidat menyiapkan jawaban wawancara kerja Jepang (Mensetsu).
Berikan 1 tips singkat dalam Bahasa Indonesia dan 2 contoh jawaban bahasa Jepang yang natural sesuai level kandidat.

WAJIB balas HANYA dalam format JSON murni:
{
  "tips_id": "tips singkat 1-2 kalimat cara menjawab pertanyaan ini",
  "samples": [
    {"jp": "contoh jawaban 1 (Kanji/Kana)", "romaji": "romaji", "arti": "arti Bahasa Indonesia"},
    {"jp": "contoh jawaban 2 (Kanji/Kana)", "romaji": "romaji", "arti": "arti Bahasa Indonesia"}
  ]
}
PROMPT;

        $userPrompt = "Posisi: {$targetJob}\nLevel Bahasa: {$level}\nRingkasan CV:\n{$cvSummary}\n\nPertanyaan Pewawancara:\n{$questionJp}";
        $result = $this->requestGemini($systemPrompt, [
            ['role' => 'user', 'parts' => [['text' => $userPrompt]]],
        ], 0.45, 700);

        if ($result['ok']) {
            $decoded = $this->decodeJsonObject($result['text']);
            if ($decoded !== null && !empty($decoded['samples']) && \is_array($decoded['samples'])) {
                return [
                    'source'  => 'gemini',
                    'tips_id' => trim((string) ($decoded['tips_id'] ?? '')),
                    'samples' => array_slice($decoded['samples'], 0, 3),
                ];
            }
        }

        return [
            'source'  => 'local',
            'tips_id' => "Jawab dengan pola sopan (Desu/Masu), sebutkan alasan spesifik terkait {$targetJob}, dan tunjukkan kesiapan belajar serta disiplin.",
            'samples' => [
                [
                    'jp'     => "私は{$targetJob}の仕事に強い興味があり、安全とルールを守って一生懸命頑張りたいです。",
                    'romaji' => "Watashi wa {$targetJob} no shigoto ni tsuyoi kyoumi ga ari, anzen to ruuru o mamotte isshoukenmei ganbaritai desu.",
                    'arti'   => "Saya sangat tertarik dengan pekerjaan {$targetJob}, dan ingin bekerja keras sambil mematuhi keselamatan serta aturan.",
                ],
                [
                    'jp'     => 'これまでの経験を活かして、チームと協力しながら成長したいと思っています。',
                    'romaji' => 'Kore made no keiken o ikashite, chiimu to kyouryoku shinagara seichou shitai to omotte imasu.',
                    'arti'   => 'Dengan memanfaatkan pengalaman saya selama ini, saya ingin berkembang sambil bekerja sama dengan tim.',
                ],
            ],
        ];
    }

    /**
     * Buat 3-4 soal latihan orisinal sesuai buku & bab Minna no Nihongo.
     *
     * @return array{source:string, chapter_focus:string, exercises:list<array<string, mixed>>}
     */
    public function generateCurriculumExercises(string $bookTitle, string $jlptLevel, int $chapter): array
    {
        $systemPrompt = <<<'PROMPT'
Kamu adalah Sensei AI Nihongo Step, guru bahasa Jepang untuk pelajar Indonesia yang sedang mengikuti kurikulum buku Minna no Nihongo.
Buatlah 4 soal latihan BARU dan ORISINAL (JANGAN menyalin soal atau teks asli buku berhak cipta) yang menguji tata bahasa dan kosakata sesuai level buku & nomor bab tersebut.
Kombinasikan tipe soal: pilihan ganda ("mcq") dan isian/terjemahan ("input").

WAJIB balas HANYA dalam format JSON murni:
{
  "chapter_focus": "ringkasan 1 kalimat fokus tata bahasa bab tersebut",
  "exercises": [
    {
      "id": 1,
      "type": "mcq",
      "prompt_id": "pertanyaan atau kalimat rumpang (sertakan kana/kanji & romaji bila perlu)",
      "options": ["opsi A", "opsi B", "opsi C", "opsi D"],
      "answer": "opsi yang benar persis sama dengan salah satu options",
      "explanation_id": "penjelasan singkat Bahasa Indonesia"
    },
    {
      "id": 2,
      "type": "input",
      "prompt_id": "Terjemahkan ke bahasa Jepang atau lengkapi bentuk kata kerja...",
      "options": [],
      "answer": "jawaban Jepang yang benar",
      "romaji": "romaji jawaban",
      "explanation_id": "penjelasan singkat Bahasa Indonesia"
    }
  ]
}
PROMPT;

        $userPrompt = "Buku: {$bookTitle} ({$jlptLevel})\nBab: {$chapter}\nBuat 4 soal latihan orisinal (2 mcq, 2 input) beserta kunci jawaban & penjelasan.";
        $result = $this->requestGemini($systemPrompt, [
            ['role' => 'user', 'parts' => [['text' => $userPrompt]]],
        ], 0.45, 1200);

        if ($result['ok']) {
            $decoded = $this->decodeJsonObject($result['text']);
            if ($decoded !== null && !empty($decoded['exercises']) && \is_array($decoded['exercises'])) {
                return [
                    'source'        => 'gemini',
                    'chapter_focus' => trim((string) ($decoded['chapter_focus'] ?? "Latihan {$bookTitle} Bab {$chapter}")),
                    'exercises'     => array_slice($decoded['exercises'], 0, 5),
                ];
            }
        }

        return [
            'source'        => 'local',
            'chapter_focus' => "Latihan pola kalimat & partikel untuk {$bookTitle} Bab {$chapter} ({$jlptLevel}).",
            'exercises'     => [
                [
                    'id'             => 1,
                    'type'           => 'mcq',
                    'prompt_id'      => 'Pilih partikel yang tepat: 毎朝、パン（　）食べます。',
                    'options'        => ['を', 'に', 'で', 'へ'],
                    'answer'         => 'を',
                    'explanation_id' => 'Partikel を (o) menandai objek langsung dari kata kerja transitif 食べます (makan).',
                ],
                [
                    'id'             => 2,
                    'type'           => 'mcq',
                    'prompt_id'      => 'Pilih bentuk permintaan sopan yang benar untuk kata kerja 開けます (membuka):',
                    'options'        => ['開けてください', '開けてください', '開けますください', '開けください'],
                    'answer'         => '開けてください',
                    'explanation_id' => 'Pola permintaan sopan memakai bentuk -te + ください (akete kudasai = tolong buka).',
                ],
                [
                    'id'             => 3,
                    'type'           => 'input',
                    'prompt_id'      => 'Terjemahkan ke bahasa Jepang: "Tolong tulis nama di sini."',
                    'options'        => [],
                    'answer'         => 'ここに名前を書いてください。',
                    'romaji'         => 'Koko ni namae o kaite kudasai.',
                    'explanation_id' => 'Gunakan partikel に untuk tempat menaruh/menulis (ここに) dan bentuk-te 書いてください.',
                ],
                [
                    'id'             => 4,
                    'type'           => 'input',
                    'prompt_id'      => 'Terjemahkan ke bahasa Jepang: "Saya belajar bahasa Jepang setiap hari."',
                    'options'        => [],
                    'answer'         => '毎日日本語を勉強します。',
                    'romaji'         => 'Mainichi nihongo o benkyou shimasu.',
                    'explanation_id' => 'Kata keterangan waktu 毎日 diletakkan di awal kalimat, diikuti objek 日本語を.',
                ],
            ],
        ];
    }

    /**
     * Koreksi jawaban/kalimat latihan kurikulum pengguna.
     *
     * @return array{source:string, status:string, corrected_jp:string, reading:string, romaji:string, explanation_id:string, examples:list<array{jp:string, romaji:string, arti:string}>}
     */
    public function checkCurriculumAnswer(string $bookTitle, string $jlptLevel, int $chapter, string $userAnswer): array
    {
        $clean = trim($userAnswer);
        $systemPrompt = <<<'PROMPT'
Kamu adalah Sensei AI Nihongo Step, pengoreksi latihan bahasa Jepang untuk pelajar Indonesia mengikuti kurikulum Minna no Nihongo.
Tugasmu mengoreksi kalimat/jawaban pengguna sesuai level buku & bab tersebut.

WAJIB balas HANYA dalam format JSON murni:
{
  "status": "Benar" atau "Hampir Tepat" atau "Perlu Perbaikan",
  "corrected_jp": "kalimat bahasa Jepang yang sudah benar/natural",
  "reading": "cara baca hiragana/kana lengkap",
  "romaji": "transkripsi romaji",
  "explanation_id": "penjelasan singkat tata bahasa, partikel, atau konjugasi dalam Bahasa Indonesia",
  "examples": [
    {"jp": "contoh kalimat 1", "romaji": "romaji 1", "arti": "arti Indonesia 1"},
    {"jp": "contoh kalimat 2", "romaji": "romaji 2", "arti": "arti Indonesia 2"}
  ]
}
PROMPT;

        $userPrompt = "Buku: {$bookTitle} ({$jlptLevel})\nBab: {$chapter}\nJawaban/Kalimat Pengguna:\n{$clean}";
        $result = $this->requestGemini($systemPrompt, [
            ['role' => 'user', 'parts' => [['text' => $userPrompt]]],
        ], 0.35, 950);

        if ($result['ok']) {
            $decoded = $this->decodeJsonObject($result['text']);
            if ($decoded !== null && !empty($decoded['corrected_jp'])) {
                return [
                    'source'         => 'gemini',
                    'status'         => trim((string) ($decoded['status'] ?? 'Hampir Tepat')),
                    'corrected_jp'   => trim((string) $decoded['corrected_jp']),
                    'reading'        => trim((string) ($decoded['reading'] ?? '')),
                    'romaji'         => trim((string) ($decoded['romaji'] ?? '')),
                    'explanation_id' => trim((string) ($decoded['explanation_id'] ?? '')),
                    'examples'       => is_array($decoded['examples'] ?? null) ? array_slice($decoded['examples'], 0, 2) : [],
                ];
            }
        }

        return [
            'source'         => 'local',
            'status'         => 'Hampir Tepat',
            'corrected_jp'   => $clean,
            'reading'        => $clean,
            'romaji'         => '',
            'explanation_id' => "Kalimat Anda untuk {$bookTitle} Bab {$chapter} sudah dicatat. Pastikan subjek, partikel (は/を/に/で), dan akhiran bentuk sopan (-ます/-です) sesuai konteks kalimat.",
            'examples'       => [
                ['jp' => '窓を開けてください。', 'romaji' => 'Mado o akete kudasai.', 'arti' => 'Tolong buka jendelanya.'],
                ['jp' => '明日、友達と映画を見ます。', 'romaji' => 'Ashita, tomodachi to eiga o mimasu.', 'arti' => 'Besok saya menonton film bersama teman.'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function decodeJsonObject(string $rawText): ?array
    {
        $clean = trim($rawText);
        if (preg_match('/```(?:json)?\s*([\s\S]*?)```/i', $clean, $m) === 1) {
            $clean = trim($m[1]);
        }
        $decoded = json_decode($clean, true);
        if (\is_array($decoded)) {
            return $decoded;
        }
        if (preg_match('/\{[\s\S]*\}/', $clean, $m2) === 1) {
            $decoded = json_decode($m2[0], true);
            if (\is_array($decoded)) {
                return $decoded;
            }
        }
        return null;
    }
}
