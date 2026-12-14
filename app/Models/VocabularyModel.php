<?php

namespace App\Models;

use CodeIgniter\Model;

class VocabularyModel extends Model
{
    protected $table = 'kosakata';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'kata', 'romaji', 'arti', 'tema', 'contoh_kalimat',
        'arti_kalimat', 'level', 'urutan',
    ];
}
