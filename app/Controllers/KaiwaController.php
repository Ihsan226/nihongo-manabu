<?php

namespace App\Controllers;

use App\Libraries\VideoLearningFetcher;
use App\Models\KaiwaModel;

class KaiwaController extends BaseController
{
    public function index(): string
    {
        $kategori = $this->request->getGet('kategori');
        $activeCat = in_array($kategori, ['mensetsu', 'harian', 'video'], true) ? $kategori : null;
        $model = new KaiwaModel();
        $videoFetcher = new VideoLearningFetcher();
        $videos = $activeCat === 'video' ? $videoFetcher->getVideos('kaiwa') : [];
        $userId = (int) (session()->get('user_id') ?? 0);
        foreach ($videos as &$video) {
            $video['watched'] = $userId > 0 && $videoFetcher->wasWatched($userId, $video['id'], 'kaiwa');
        }
        unset($video);

        return view('kaiwa/index', [
            'scenarios'      => $model->getAllOrdered($activeCat === 'video' ? null : $activeCat),
            'activeCategory' => $activeCat,
            'videos'         => $videos,
        ]);
    }

    public function play(string $slug): string
    {
        $scenario = (new KaiwaModel())->findBySlug($slug);
        if ($scenario === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $videoFetcher = new VideoLearningFetcher();
        $videos = $videoFetcher->getVideos(
            'kaiwa',
            'Japanese ' . ($scenario['kategori'] === 'mensetsu' ? 'job interview mensetsu ojigi' : 'daily conversation kaiwa') . ' ' . $scenario['judul']
        );
        $video = $videos[0] ?? null;
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($video !== null) {
            $video['watched'] = $userId > 0 && $videoFetcher->wasWatched($userId, $video['id'], 'kaiwa');
        }

        return view('kaiwa/play', ['scenario' => $scenario, 'video' => $video]);
    }

    public function voiceMensetsu(): string
    {
        $questions = [
            ['jp' => 'まず、自己紹介をお願いします。', 'romaji' => 'Mazu, jikoshoukai wo onegaishimasu.', 'arti' => 'Pertama, silakan perkenalkan diri Anda.'],
            ['jp' => 'どうして日本で働きたいと思いましたか。', 'romaji' => 'Doushite Nihon de hatarakitai to omoimashita ka.', 'arti' => 'Mengapa Anda ingin bekerja di Jepang?'],
            ['jp' => 'あなたの長所と短所を教えてください。', 'romaji' => 'Anata no chousho to tansho wo oshiete kudasai.', 'arti' => 'Sebutkan kelebihan dan kekurangan Anda.'],
            ['jp' => '残業やシフト勤務は大丈夫ですか。', 'romaji' => 'Zangyou ya shifuto kinmu wa daijoubu desu ka.', 'arti' => 'Apakah Anda bersedia lembur atau bekerja sistem shift?'],
        ];

        return view('kaiwa/voice_mensetsu', ['questions' => $questions]);
    }

    public function voiceEvaluate(): \CodeIgniter\HTTP\ResponseInterface
    {
        $blocked = \App\Libraries\AiEndpointGuard::enforce($this->request, $this->response);
        if ($blocked !== null) {
            return $blocked;
        }

        $payload = $this->request->getJSON(true) ?? [];
        $transcripts = $payload['transcripts'] ?? [];
        if (!is_array($transcripts) || $transcripts === []) {
            return $this->response->setStatusCode(400)->setJSON([
                'ok'        => false,
                'status'    => 'error',
                'message'   => 'Belum ada jawaban wawancara yang dikirim.',
                'csrfToken' => csrf_token(),
                'csrfHash'  => csrf_hash(),
            ]);
        }

        $summaryText = "Berikut transkrip simulasi Mensetsu (wawancara kerja bahasa Jepang) kandidat:\n";
        foreach ($transcripts as $idx => $row) {
            $q = trim((string) ($row['question'] ?? ''));
            $a = trim((string) ($row['answer'] ?? ''));
            $summaryText .= ($idx + 1) . ". Pewawancara: {$q}\n   Kandidat: " . ($a !== '' ? $a : '(tidak menjawab / teks kosong)') . "\n";
        }
        $summaryText .= "\nBerikan evaluasi terstruktur dalam Bahasa Indonesia mencakup: 1) Perkiraan Skor Kesopanan Keigo (0-100%), 2) Penilaian Kelancaran & Struktur Kalimat, 3) Poin Kuat Kandidat, dan 4) Saran Perbaikan Kalimat Keigo yang lebih natural.";

        $aiService = new \App\Libraries\AiTutorService();
        $evaluation = $aiService->generateReply($summaryText, 'Voice Mensetsu Simulator (Evaluasi Wawancara Kerja Jepang)');

        return $this->response->setJSON([
            'ok'         => true,
            'evaluation' => $evaluation,
            'csrfToken'  => csrf_token(),
            'csrfHash'   => csrf_hash(),
        ]);
    }
}
