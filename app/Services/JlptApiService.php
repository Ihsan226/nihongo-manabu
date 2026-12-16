<?php

namespace App\Services;

use CodeIgniter\HTTP\CURLRequest;
use Config\Database;
use Config\Services;
use Throwable;

class JlptApiService
{
    private CURLRequest $client;

    public function __construct(?CURLRequest $client = null)
    {
        $this->client = $client ?? Services::curlrequest([
            'timeout'     => 12,
            'http_errors' => false,
            'headers'     => ['Accept' => 'application/json'],
        ]);
    }

    public function syncVocab(string $level = 'N5', int $limit = 40): int
    {
        $num = $this->levelToNumber($level);
        $url = "https://jlpt-vocab-api.vercel.app/api/words?level={$num}&limit={$limit}";

        try {
            $response = $this->client->get($url);
            if ($response->getStatusCode() !== 200) {
                return 0;
            }
            $payload = json_decode((string) $response->getBody(), true);
            $items = $payload['words'] ?? (is_array($payload) ? $payload : []);
            if (!is_array($items) || $items === []) {
                return 0;
            }

            $db = Database::connect();
            $db->query('SET NAMES utf8mb4');
            $now = date('Y-m-d H:i:s');
            $inserted = 0;

            foreach (array_slice($items, 0, $limit) as $row) {
                $word = trim((string) ($row['word'] ?? ''));
                $meaning = trim((string) ($row['meaning'] ?? ''));
                if ($word === '' || $meaning === '') {
                    continue;
                }

                $exists = $db->table('jlpt_kosakata')
                    ->where('level', $level)
                    ->where('word', $word)
                    ->countAllResults();

                if ($exists > 0) {
                    continue;
                }

                $db->table('jlpt_kosakata')->insert([
                    'level'      => $level,
                    'word'       => $word,
                    'furigana'   => trim((string) ($row['furigana'] ?? '')),
                    'romaji'     => trim((string) ($row['romaji'] ?? '')),
                    'meaning'    => mb_substr($meaning, 0, 250),
                    'source'     => 'api',
                    'created_at' => $now,
                ]);
                $inserted++;
            }

            return $inserted;
        } catch (Throwable $e) {
            log_message('warning', 'JlptApiService::syncVocab failed: ' . $e->getMessage());
            return 0;
        }
    }

    public function syncKanji(string $level = 'N5', int $limit = 25): int
    {
        $num = $this->levelToNumber($level);
        $listUrl = "https://kanjiapi.dev/v1/kanji/jlpt-{$num}";

        try {
            $response = $this->client->get($listUrl);
            if ($response->getStatusCode() !== 200) {
                return 0;
            }
            $chars = json_decode((string) $response->getBody(), true);
            if (!is_array($chars) || $chars === []) {
                return 0;
            }

            $db = Database::connect();
            $db->query('SET NAMES utf8mb4');
            $now = date('Y-m-d H:i:s');
            $inserted = 0;

            foreach (array_slice($chars, 0, $limit) as $char) {
                $char = trim((string) $char);
                if ($char === '') {
                    continue;
                }

                $exists = $db->table('jlpt_kanji')
                    ->where('level', $level)
                    ->where('karakter', $char)
                    ->countAllResults();

                if ($exists > 0) {
                    continue;
                }

                $detailRes = $this->client->get('https://kanjiapi.dev/v1/kanji/' . rawurlencode($char));
                if ($detailRes->getStatusCode() !== 200) {
                    continue;
                }
                $detail = json_decode((string) $detailRes->getBody(), true);
                if (!is_array($detail)) {
                    continue;
                }

                $meanings = implode(', ', array_slice($detail['meanings'] ?? [], 0, 4));
                $on = implode(' / ', array_slice($detail['on_readings'] ?? [], 0, 3));
                $kun = implode(' / ', array_slice($detail['kun_readings'] ?? [], 0, 3));

                $db->table('jlpt_kanji')->insert([
                    'level'        => $level,
                    'karakter'     => $char,
                    'meanings'     => $meanings !== '' ? mb_substr($meanings, 0, 250) : '—',
                    'readings_on'  => $on !== '' ? $on : '—',
                    'readings_kun' => $kun !== '' ? $kun : '—',
                    'stroke_count' => (int) ($detail['stroke_count'] ?? 0) ?: null,
                    'source'       => 'api',
                    'created_at'   => $now,
                ]);
                $inserted++;
            }

            return $inserted;
        } catch (Throwable $e) {
            log_message('warning', 'JlptApiService::syncKanji failed: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * @param list<string> $levels
     * @return array<string, array{vocab:int, kanji:int}>
     */
    public function syncAll(array $levels = ['N5', 'N4', 'N3', 'N2', 'N1'], int $vocabLimit = 30, int $kanjiLimit = 20): array
    {
        $summary = [];
        foreach ($levels as $level) {
            $summary[$level] = [
                'vocab' => $this->syncVocab($level, $vocabLimit),
                'kanji' => $this->syncKanji($level, $kanjiLimit),
            ];
        }
        return $summary;
    }

    private function levelToNumber(string $level): int
    {
        return match (strtoupper(trim($level))) {
            'N5' => 5,
            'N4' => 4,
            'N3' => 3,
            'N2' => 2,
            'N1' => 1,
            default => 5,
        };
    }
}
