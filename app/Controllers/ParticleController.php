<?php

namespace App\Controllers;

use App\Libraries\VideoLearningFetcher;
use App\Models\ParticleModel;

class ParticleController extends BaseController
{
    public function index(): string
    {
        $activeLevel = strtoupper(trim((string) $this->request->getGet('level')));
        $validLevels = ['N5', 'N4', 'N3', 'N2', 'N1'];
        if (!in_array($activeLevel, $validLevels, true)) {
            $activeLevel = null;
        }

        $model = new ParticleModel();
        if ($activeLevel !== null) {
            $model->where('jlpt_level', $activeLevel);
        }
        $items = $model->orderBy('urutan', 'ASC')->findAll();
        $showVideos = $this->request->getGet('tab') === 'video';
        $videos = [];
        if ($showVideos) {
            $userId = (int) (session()->get('user_id') ?? 0);
            $fetcher = new VideoLearningFetcher();
            $videos = $fetcher->getVideos('partikel');
            foreach ($videos as &$video) {
                $video['watched'] = $userId > 0 && $fetcher->wasWatched($userId, $video['id'], 'partikel');
            }
            unset($video);
        }

        return view('partikel/index', [
            'items'       => $items,
            'activeLevel' => $activeLevel,
            'levels'      => $validLevels,
            'showVideos'  => $showVideos,
            'videos'      => $videos,
        ]);
    }

    public function detail(string $romaji): string
    {
        $item = (new ParticleModel())->findDetailByRomaji($romaji);
        if ($item === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $userId = (int) (session()->get('user_id') ?? 0);
        $videos = (new VideoLearningFetcher())->getVideos(
            'partikel',
            'Japanese particle ' . $item['romaji'] . ' JLPT grammar explanation'
        );
        $fetcher = new VideoLearningFetcher();
        foreach ($videos as &$video) {
            $video['watched'] = $userId > 0 && $fetcher->wasWatched($userId, $video['id'], 'partikel');
        }
        unset($video);

        return view('partikel/detail', ['item' => $item, 'videos' => $videos]);
    }
}
