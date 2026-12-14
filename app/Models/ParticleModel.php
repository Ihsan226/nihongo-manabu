<?php

namespace App\Models;

use CodeIgniter\Model;

class ParticleModel extends Model
{
    protected $table = 'partikel';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'partikel', 'romaji', 'fungsi', 'contoh_kalimat',
        'arti_kalimat', 'penjelasan', 'urutan', 'pattern', 'examples', 'notes',
    ];
}
