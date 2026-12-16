<?php

namespace App\Controllers;

use App\Models\KaiwaModel;

class KaiwaController extends BaseController
{
    public function index(): string
    {
        $kategori = $this->request->getGet('kategori');
        $activeCat = in_array($kategori, ['mensetsu', 'harian'], true) ? $kategori : null;
        $model = new KaiwaModel();

        return view('kaiwa/index', [
            'scenarios'      => $model->getAllOrdered($activeCat),
            'activeCategory' => $activeCat,
        ]);
    }

    public function play(string $slug): string
    {
        $scenario = (new KaiwaModel())->findBySlug($slug);
        if ($scenario === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('kaiwa/play', [
            'scenario' => $scenario,
        ]);
    }
}
