<?php

namespace App\Controllers;

use Config\Database;

class DokkaiController extends BaseController
{
    public function index(): string
    {
        $level = strtoupper((string) $this->request->getGet('level'));
        if (!in_array($level, ['N5', 'N4', 'N3', 'N2', 'N1'], true)) {
            $level = 'ALL';
        }

        $db = Database::connect();
        $builder = $db->table('dokkai_readings')->orderBy('FIELD(level_jlpt, "N5", "N4", "N3", "N2", "N1")', '', false)->orderBy('id', 'ASC');
        if ($level !== 'ALL') {
            $builder->where('level_jlpt', $level);
        }
        $readings = $builder->get()->getResultArray();

        foreach ($readings as &$row) {
            $row['paragraphs'] = json_decode((string) ($row['paragraphs_json'] ?? '[]'), true) ?: [];
            $row['vocabulary'] = json_decode((string) ($row['vocabulary_json'] ?? '[]'), true) ?: [];
            $row['questions']  = json_decode((string) ($row['questions_json'] ?? '[]'), true) ?: [];
        }
        unset($row);

        return view('dokkai/index', [
            'activeLevel' => $level,
            'readings'    => $readings,
        ]);
    }
}
