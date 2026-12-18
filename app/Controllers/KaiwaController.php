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
}
