<?php

namespace App\Controllers;

use App\Models\ParticleModel;

class ParticleController extends BaseController
{
    public function index(): string
    {
        $items = (new ParticleModel())->orderBy('urutan', 'ASC')->findAll();
        return view('partikel/index', ['items' => $items]);
    }

    public function detail(string $particle): string
    {
        $romajiMap = [
            'wa' => 'は', 'ga' => 'が', 'o' => 'を', 'wo' => 'を',
            'ni' => 'に', 'de' => 'で', 'e' => 'へ', 'no' => 'の',
            'mo' => 'も', 'to' => 'と', 'ka' => 'か',
        ];
        $particle = rawurldecode($particle);
        $particleKana = $romajiMap[$particle] ?? $particle;
        $item = (new ParticleModel())->where('partikel', $particleKana)->first();
        if ($item === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('partikel/detail', ['item' => $item]);
    }
}
