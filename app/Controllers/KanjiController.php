<?php

namespace App\Controllers;

use App\Models\KanjiModel;
use App\Models\SrsProgressModel;

class KanjiController extends BaseController
{
    public function index(): string
    {
        $activeLevel = strtoupper(trim((string) $this->request->getGet('level')));
        $validLevels = ['N5', 'N4', 'N3', 'N2', 'N1'];
        if (!in_array($activeLevel, $validLevels, true)) {
            $activeLevel = null;
        }

        $model = new KanjiModel();
        if ($activeLevel !== null) {
            $model->where('jlpt_level', $activeLevel);
        }
        $kanji = $model->orderBy('urutan', 'ASC')->findAll();

        $orderedCategories = [
            'Angka & Waktu',
            'Orang & Keluarga',
            'Alam & Tempat',
            'Kata Kerja & Sifat',
            'Kerja & Masyarakat',
        ];
        $categoryCounts = array_fill_keys($orderedCategories, 0);

        foreach ($kanji as $item) {
            $cat = (string) ($item['kategori'] ?? $item['category'] ?? '');
            if (isset($categoryCounts[$cat])) {
                $categoryCounts[$cat]++;
            }
        }

        $userId = (int) (session()->get('user_id') ?? 0);
        $srsMap = (new SrsProgressModel())->getProgressMapByType('kanji', $userId);
        $dueCount = count(array_filter($srsMap, static fn(array $s): bool => (bool) ($s['is_due'] ?? false)));

        return view('kanji/index', [
            'kanji'          => $kanji,
            'categories'     => $orderedCategories,
            'categoryCounts' => $categoryCounts,
            'activeLevel'    => $activeLevel,
            'levels'         => $validLevels,
            'srsMap'         => $srsMap,
            'dueCount'       => $dueCount,
        ]);
    }

    public function detail(int $id): string
    {
        $item = (new KanjiModel())->find($id);
        if ($item === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('kanji/detail', ['item' => $item]);
    }
}
