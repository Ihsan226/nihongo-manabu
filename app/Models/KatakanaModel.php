<?php

namespace App\Models;

use CodeIgniter\Model;

class KatakanaModel extends Model
{
    protected $table = 'katakana';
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
