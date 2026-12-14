<?php

namespace App\Controllers;

use App\Models\KanaModel;

class Home extends BaseController
{
    public function index(): string
    {
        $db = \Config\Database::connect();
        return view('welcome_message', [
            'counts' => [
                'kanji' => $db->table('kanji')->countAllResults(),
                'kosakata' => $db->table('kosakata')->countAllResults(),
                'partikel' => $db->table('partikel')->countAllResults(),
            ],
        ]);
    }

    public function hiragana(): string
    {
        return $this->kanaPage('hiragana');
    }

    public function katakana(): string
    {
        return $this->kanaPage('katakana');
    }

    private function kanaPage(string $type): string
    {
        $model = new KanaModel();
        $letters = $model->where('jenis', $type)
            ->orderBy('urutan', 'ASC')
            ->findAll();

        $rows = [];
        foreach ($letters as $letter) {
            $rows[$letter['baris']][] = $letter;
        }

        return view('kana', [
            'type' => $type,
            'rows' => $rows,
            'letters' => $letters,
        ]);
    }
}
