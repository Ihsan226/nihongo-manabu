<?php

namespace App\Models;

use CodeIgniter\Model;

class KanaModel extends Model
{
    protected $table = 'kana';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'huruf',
        'romaji',
        'jenis',
        'baris',
        'kolom',
        'contoh_kata',
        'arti',
        'cara_mengingat',
        'urutan',
    ];
}
