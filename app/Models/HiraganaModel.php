<?php

namespace App\Models;

use CodeIgniter\Model;

class HiraganaModel extends Model
{
    protected $table = 'hiragana';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'karakter',
        'romaji',
        'kategori',
        'baris',
        'kolom',
        'contoh_kata',
        'arti_contoh',
        'cara_mengingat',
        'urutan',
    ];
}
