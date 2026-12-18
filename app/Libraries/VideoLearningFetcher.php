<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Services;

class VideoLearningFetcher
{
    private BaseConnection $db;

    private const QUERIES = [
        'partikel' => [
            'Japanese particle wa ga explanation JLPT grammar',
            'JLPT N5 N4 N3 N2 N1 grammar particle explanation',
        ],
        'kaiwa' => [
            'Japanese job interview mensetsu practice ojigi',
            'Tokutei Ginou interview Japanese',
            'IT engineer interview Japan keigo business Japanese',
        ],
        'jlpt' => [
            'JLPT N5-N1 choukai listening practice Japanese',
            'JLPT grammar and vocabulary study Japanese',
        ],
        'ssw' => [
            'JFT-Basic practice Tokutei Ginou',
            'Tokutei Ginou Food Kaigo Gaishoku Manufacturing Agriculture',
        ],
    ];

    private const SEEDS = [
        'partikel' => [
            [
                'id' => 'FknmUij6ZIk',
                'title' => 'The Ultimate Guide To: は vs が',
                'channel' => 'Japanese Ammo with Misa',
                'duration' => 'Durasi tidak tersedia',
                'summary' => 'Perbedaan fungsi は dan が serta konteks pemakaiannya.',
            ],
            [
                'id' => 'o_EuKawOZAw',
                'title' => 'The Ultimate Test/Guide to the Japanese Particles',
                'channel' => 'Japanese Ammo with Misa',
                'duration' => 'Durasi tidak tersedia',
                'summary' => 'Latihan memahami beberapa partikel dan penggunaannya dalam kalimat.',
            ],
        ],
        'kaiwa' => [
            [
                'id' => 'wq4Y_PKdP3Y',
                'title' => 'First Interview for a Part-Time Job · Japanese Listening Practice N5',
                'channel' => 'Learn Japanese Together',
                'duration' => 'Durasi tidak tersedia',
                'summary' => 'Simulasi tanya jawab wawancara; perhatikan ungkapan sopan dan jawaban kandidat.',
            ],
            [
                'id' => 'f8EgThdCbLY',
                'title' => '60 Minutes of Simple Japanese Conversations for Beginners: 30 Real-Life Moments in Japan (N5–N4)',
                'channel' => 'Talk Sakura Japanese',
                'duration' => '60:00',
                'summary' => 'Percakapan situasi sehari-hari di Jepang untuk latihan menyimak dan shadowing.',
            ],
        ],
        'jlpt' => [
            [
                'id' => 'FknmUij6ZIk',
                'title' => 'The Ultimate Guide To: は vs が',
                'channel' => 'Japanese Ammo with Misa',
                'duration' => 'Durasi tidak tersedia',
                'summary' => 'Referensi bunpou dan partikel sebagai pendamping persiapan JLPT.',
            ],
        ],
        'ssw' => [
            [
                'id' => 'wq4Y_PKdP3Y',
                'title' => 'First Interview for a Part-Time Job · Japanese Listening Practice N5',
                'channel' => 'Learn Japanese Together',
                'duration' => 'Video',
                'summary' => 'Contoh percakapan kerja dasar; gunakan sebagai referensi bahasa, bukan kisi-kisi ujian sektor.',
            ],
        ],
    ];

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    /**
     * @return array<int, array{id:string,title:string,channel:string,duration:string,summary:string}>
     */
    public function getVideos(string $context, string $query = ''): array
    {
        if (!isset(self::QUERIES[$context])) {
            return [];
        }

        $normalizedQuery = trim($query);
        $cacheKey = $context . '_' . substr(hash('sha256', strtolower($normalizedQuery)), 0, 24);
        $cached = $this->db->table('video_learning_cache')
            ->where('cache_key', $cacheKey)
            ->get()
            ->getRowArray();

        if ($cached !== null && strtotime((string) $cached['fetched_at']) > time() - 43200) {
            $videos = json_decode((string) $cached['videos_json'], true);
            if (is_array($videos) && $videos !== []) {
                return $videos;
            }
        }

        if ($cached !== null && strtotime((string) $cached['fetched_at']) > time() - 604800) {
            $videos = json_decode((string) $cached['videos_json'], true);
            if (is_array($videos) && $videos !== []) {
                return $videos;
            }
        }

        $videos = $this->fetchFromYouTube($context, $normalizedQuery);
        if ($videos !== []) {
            $row = [
                'cache_key'   => $cacheKey,
                'videos_json' => json_encode($videos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'fetched_at'  => date('Y-m-d H:i:s'),
            ];
            if ($cached === null) {
                $this->db->table('video_learning_cache')->insert($row);
            } else {
                $this->db->table('video_learning_cache')->where('cache_key', $cacheKey)->update($row);
            }
            return $videos;
        }

        if ($cached !== null) {
            $staleVideos = json_decode((string) $cached['videos_json'], true);
            if (is_array($staleVideos) && $staleVideos !== []) {
                return $staleVideos;
            }
        }

        return $this->getSeedVideos($context, $normalizedQuery);
    }

    /**
     * @return array<int, array{id:string,title:string,channel:string,duration:string,summary:string}>
     */
    private function fetchFromYouTube(string $context, string $query): array
    {
        $apiKey = trim((string) env('YOUTUBE_DATA_API_KEY'));
        if ($apiKey === '') {
            return [];
        }

        $searchTerms = $query !== '' ? [$query] : self::QUERIES[$context];
        $videos = [];
        $client = Services::curlrequest(['timeout' => 3, 'connect_timeout' => 2]);

        foreach ($searchTerms as $term) {
            try {
                $response = $client->get('https://www.googleapis.com/youtube/v3/search', [
                    'query' => [
                        'part' => 'snippet',
                        'type' => 'video',
                        'maxResults' => 4,
                        'q' => $term,
                        'key' => $apiKey,
                    ],
                    'headers' => ['Accept' => 'application/json'],
                ]);
                if ($response->getStatusCode() !== 200) {
                    log_message('warning', 'YouTube video search returned HTTP {status}', ['status' => $response->getStatusCode()]);
                    continue;
                }

                $payload = json_decode($response->getBody(), true);
                foreach (($payload['items'] ?? []) as $item) {
                    $id = (string) ($item['id']['videoId'] ?? '');
                    if ($id === '' || isset($videos[$id])) {
                        continue;
                    }
                    $videos[$id] = [
                        'id' => $id,
                        'title' => (string) ($item['snippet']['title'] ?? ''),
                        'channel' => (string) ($item['snippet']['channelTitle'] ?? ''),
                        'duration' => 'Video',
                        'summary' => 'Video referensi pembelajaran; gunakan sebagai pendamping materi.',
                    ];
                }
            } catch (\Throwable $e) {
                log_message('warning', 'YouTube video search failed ({type})', ['type' => get_class($e)]);
            }
        }

        if ($videos === []) {
            return [];
        }

        $ids = array_keys($videos);
        try {
            $response = $client->get('https://www.googleapis.com/youtube/v3/videos', [
                'query' => [
                    'part' => 'contentDetails',
                    'id' => implode(',', $ids),
                    'key' => $apiKey,
                ],
                'headers' => ['Accept' => 'application/json'],
            ]);
            if ($response->getStatusCode() === 200) {
                $payload = json_decode($response->getBody(), true);
                foreach (($payload['items'] ?? []) as $item) {
                    $id = (string) ($item['id'] ?? '');
                    $duration = (string) ($item['contentDetails']['duration'] ?? '');
                    if (isset($videos[$id]) && $duration !== '') {
                        $videos[$id]['duration'] = $this->formatDuration($duration);
                    }
                }
            } else {
                log_message('warning', 'YouTube duration lookup returned HTTP {status}', ['status' => $response->getStatusCode()]);
            }
        } catch (\Throwable $e) {
            log_message('warning', 'YouTube duration lookup failed ({type})', ['type' => get_class($e)]);
        }

        return array_slice(array_values($videos), 0, 6);
    }

    private function formatDuration(string $duration): string
    {
        try {
            $interval = new \DateInterval($duration);
            $seconds = ($interval->d * 86400) + ($interval->h * 3600) + ($interval->i * 60) + $interval->s;
            return sprintf('%d:%02d', intdiv($seconds, 60), $seconds % 60);
        } catch (\Exception $e) {
            log_message('warning', 'Unable to parse YouTube video duration: {message}', ['message' => $e->getMessage()]);
            return 'Durasi tidak tersedia';
        }
    }

    /**
     * @return array<int, array{id:string,title:string,channel:string,duration:string,summary:string}>
     */
    private function getSeedVideos(string $context, string $query): array
    {
        $videos = self::SEEDS[$context] ?? [];
        if ($context !== 'kaiwa' || $query === '') {
            return $videos;
        }

        if (stripos($query, 'daily conversation') !== false || stripos($query, 'daily life') !== false) {
            return array_slice($videos, 1, 1);
        }
        if (stripos($query, 'interview') !== false || stripos($query, 'mensetsu') !== false) {
            return array_slice($videos, 0, 1);
        }

        return $videos;
    }

    public function markWatched(int $userId, string $videoId, string $context): void
    {
        $table = $this->db->table('video_history');
        $existing = $table->where('user_id', $userId)
            ->where('video_id', $videoId)
            ->where('context', $context)
            ->get()
            ->getRowArray();

        $data = ['watched_at' => date('Y-m-d H:i:s')];
        if ($existing === null) {
            $data += ['user_id' => $userId, 'video_id' => $videoId, 'context' => $context];
            $table->insert($data);
        } else {
            $table->where('id', $existing['id'])
                ->where('user_id', $userId)
                ->where('video_id', $videoId)
                ->where('context', $context)
                ->update($data);
        }
    }

    public function wasWatched(int $userId, string $videoId, string $context): bool
    {
        return $this->db->table('video_history')
            ->where('user_id', $userId)
            ->where('video_id', $videoId)
            ->where('context', $context)
            ->countAllResults() > 0;
    }

    public function isKnownVideo(string $context, string $videoId): bool
    {
        foreach (self::SEEDS[$context] ?? [] as $video) {
            if ($video['id'] === $videoId) {
                return true;
            }
        }

        $rows = $this->db->table('video_learning_cache')
            ->like('cache_key', $context . '_', 'after')
            ->get()
            ->getResultArray();
        foreach ($rows as $row) {
            $videos = json_decode((string) $row['videos_json'], true);
            foreach (is_array($videos) ? $videos : [] as $video) {
                if (($video['id'] ?? '') === $videoId) {
                    return true;
                }
            }
        }
        return false;
    }
}
