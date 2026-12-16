<?php

namespace App\Controllers;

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

        return view('partikel/index', [
            'items'       => $items,
            'activeLevel' => $activeLevel,
            'levels'      => $validLevels,
        ]);
    }

    public function detail(string $romaji): string
    {
        $item = (new ParticleModel())->findDetailByRomaji($romaji);
        if ($item === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('partikel/detail', ['item' => $item]);
    }
}
