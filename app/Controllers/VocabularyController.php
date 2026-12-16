<?php

namespace App\Controllers;

use App\Models\SrsProgressModel;
use App\Models\VocabularyModel;

class VocabularyController extends BaseController
{
    public function index(): string
    {
        $activeLevel = strtoupper(trim((string) $this->request->getGet('level')));
        $validLevels = ['N5', 'N4', 'N3', 'N2', 'N1'];
        if (!in_array($activeLevel, $validLevels, true)) {
            $activeLevel = null;
        }

        $model = new VocabularyModel();
        if ($activeLevel !== null) {
            $model->where('jlpt_level', $activeLevel);
        }
        $items = $model->orderBy('urutan', 'ASC')->findAll();
        $categoryCounts = (new VocabularyModel())->getCategoryCounts();

        $userId = (int) (session()->get('user_id') ?? 0);
        $srsMap = (new SrsProgressModel())->getProgressMapByType('kosakata', $userId);
        $dueCount = count(array_filter($srsMap, static fn(array $s): bool => (bool) ($s['is_due'] ?? false)));

        return view('kosakata/index', [
            'items'          => $items,
            'categoryCounts' => $categoryCounts,
            'totalCount'     => array_sum($categoryCounts),
            'activeCategory' => null,
            'activeLevel'    => $activeLevel,
            'levels'         => $validLevels,
            'srsMap'         => $srsMap,
            'dueCount'       => $dueCount,
        ]);
    }

    public function byCategory(string $category): string
    {
        $decoded = rawurldecode($category);
        $model = new VocabularyModel();
        $items = $model->where('tema', $decoded)
            ->orderBy('urutan', 'ASC')
            ->findAll();
        $categoryCounts = $model->getCategoryCounts();

        $userId = (int) (session()->get('user_id') ?? 0);
        $srsMap = (new SrsProgressModel())->getProgressMapByType('kosakata', $userId);
        $dueCount = count(array_filter($srsMap, static fn(array $s): bool => (bool) ($s['is_due'] ?? false)));

        return view('kosakata/index', [
            'items'          => $items,
            'categoryCounts' => $categoryCounts,
            'totalCount'     => array_sum($categoryCounts),
            'activeCategory' => $decoded,
            'activeLevel'    => null,
            'levels'         => ['N5', 'N4', 'N3', 'N2', 'N1'],
            'srsMap'         => $srsMap,
            'dueCount'       => $dueCount,
        ]);
    }

    public function flashcard(): string
    {
        $kategori = trim((string) $this->request->getGet('kategori'));
        $onlyFavorites = $this->request->getGet('favorit') === '1';

        $model = new VocabularyModel();
        if ($kategori !== '') {
            $model->where('tema', $kategori);
        }
        $items = $model->orderBy('urutan', 'ASC')->findAll();

        $userId = (int) (session()->get('user_id') ?? 0);
        $srsMap = (new SrsProgressModel())->getProgressMapByType('kosakata', $userId);

        return view('kosakata/flashcard', [
            'items'          => $items,
            'activeCategory' => $kategori !== '' ? $kategori : null,
            'onlyFavorites'  => $onlyFavorites,
            'srsMap'         => $srsMap,
        ]);
    }
}
