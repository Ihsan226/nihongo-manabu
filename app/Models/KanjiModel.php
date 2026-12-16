<?php

namespace App\Models;

use CodeIgniter\Model;

class KanjiModel extends Model
{
    protected $table = 'kanji';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'karakter', 'arti', 'onyomi', 'kunyomi', 'bacaan_on', 'bacaan_kun',
        'contoh_kata', 'arti_contoh', 'cara_mengingat', 'level', 'urutan',
        'kategori', 'category', 'strokes', 'examples',
    ];
}
