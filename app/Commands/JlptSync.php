<?php

namespace App\Commands;

use App\Services\JlptApiService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class JlptSync extends BaseCommand
{
    protected $group       = 'JLPT';
    protected $name        = 'jlpt:sync';
    protected $description = 'Menarik data kosakata dan kanji JLPT N5-N1 dari API publik ke database lokal.';
    protected $usage       = 'jlpt:sync [--level N5]';
    protected $options     = [
        '--level' => 'Level JLPT spesifik (N5, N4, N3, N2, N1). Kosongkan untuk semua level.',
    ];

    public function run(array $params): void
    {
        $levelOpt = strtoupper((string) ($params['level'] ?? CLI::getOption('level') ?? ''));
        $levels = in_array($levelOpt, ['N5', 'N4', 'N3', 'N2', 'N1'], true)
            ? [$levelOpt]
            : ['N5', 'N4', 'N3', 'N2', 'N1'];

        CLI::write('Menyinkronkan data JLPT dari API publik...', 'yellow');
        $service = new JlptApiService();
        $summary = $service->syncAll($levels, 30, 15);

        foreach ($summary as $lvl => $counts) {
            CLI::write("  {$lvl}: +{$counts['vocab']} kosakata, +{$counts['kanji']} kanji", 'green');
        }
        CLI::write('Sinkronisasi JLPT selesai.', 'cyan');
    }
}
