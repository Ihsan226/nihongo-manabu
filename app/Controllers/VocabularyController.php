<?php

namespace App\Controllers;

use App\Models\VocabularyModel;

class VocabularyController extends BaseController
{
    public function index(): string
    {
        $model = new VocabularyModel();
        $items = $model->orderBy('urutan', 'ASC')->findAll();
        $categories = array_values(array_unique(array_column($items, 'tema')));

        return view('kosakata/index', ['items' => $items, 'categories' => $categories, 'activeCategory' => null]);
    }

    public function byCategory(string $category): string
    {
        $model = new VocabularyModel();
        $items = $model->where('tema', rawurldecode($category))
            ->orderBy('urutan', 'ASC')->findAll();
        $categories = array_values(array_unique(array_column($model->orderBy('urutan', 'ASC')->findAll(), 'tema')));

        return view('kosakata/index', [
            'items' => $items,
            'categories' => $categories,
            'activeCategory' => rawurldecode($category),
        ]);
    }

    public function flashcard(): string
    {
        $items = (new VocabularyModel())->orderBy('urutan', 'ASC')->findAll();
        return view('kosakata/flashcard', ['items' => $items]);
    }
}
