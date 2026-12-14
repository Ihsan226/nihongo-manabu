<?php

namespace App\Controllers;

use App\Models\KanjiModel;

class KanjiController extends BaseController
{
    public function index(): string
    {
        $model = new KanjiModel();
        $kanji = $model->orderBy('urutan', 'ASC')->findAll();
        $categories = array_values(array_unique(array_filter(array_map(
            static fn(array $item): string => (string) ($item['category'] ?? 'Kanji Dasar'),
            $kanji
        ))));

        return view('kanji/index', ['kanji' => $kanji, 'categories' => $categories]);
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
