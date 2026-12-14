<?php

namespace App\Models;

use CodeIgniter\Model;

class KanjiModel extends Model
{
    protected $table = 'kanji';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'karakter', 'arti', 'bacaan_on', 'bacaan_kun', 'contoh_kata',
        'arti_contoh', 'level', 'urutan', 'category', 'strokes', 'examples',
    ];
}
