<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Services;

/**
 * JapanJobFetcher
 * Menggabungkan lowongan Live API (Arbeitnow / Remotive dengan cache lokal)
 * dan data kurasi referensi (SSW 5 sektor + Engineer/IT Jepang),
 * serta menghitung Match Score (0-100%) berdasarkan profil kompetensi user_id.
 */
class JapanJobFetcher
{
    private BaseConnection $db;

    private const JLPT_RANK = [
        'N5' => 1,
        'N4' => 2,
        'N3' => 3,
        'N2' => 4,
        'N1' => 5,
    ];

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    /**
     * Tarik profil kompetensi aktual milik $userId dari JLPT, SSW, dan Rirekisho.
     *
     * @return array<string, mixed>
     */
    public function computeUserProfile(int $userId): array
    {
        $profile = [
            'user_id'            => $userId,
            'jlpt_level'         => 'Belum Lulus',
            'jlpt_rank'          => 0,
            'target_jlpt'        => 'N5',
            'ssw_passed_sectors' => [],
            'ssw_trained_sectors'=> [],
            'has_rirekisho'      => false,
            'rirekisho_skills'   => [],
            'rirekisho_summary'  => 'Belum ada dokumen Rirekisho tersimpan',
        ];

        if ($userId <= 0) {
            return $profile;
        }

        $user = $this->db->table('users')->where('id', $userId)->get()->getRowArray();
        if ($user !== null && !empty($user['target_jlpt'])) {
            $profile['target_jlpt'] = (string) $user['target_jlpt'];
        }

        // 1. JLPT tertinggi yang lulus
        $jlptPassed = $this->db->table('jlpt_hasil_ujian')
            ->select('level')
            ->where('user_id', $userId)
            ->where('lulus', 1)
            ->get()
            ->getResultArray();

        $bestRank = 0;
        $bestLevel = 'Belum Lulus';
        foreach ($jlptPassed as $row) {
            $lvl = strtoupper((string) ($row['level'] ?? ''));
            $rank = self::JLPT_RANK[$lvl] ?? 0;
            if ($rank > $bestRank) {
                $bestRank = $rank;
                $bestLevel = $lvl;
            }
        }

        // 2. SSW sektor yang lulus & dilatih
        $sswRows = $this->db->table('ssw_exam_results')
            ->select('sector, is_passed')
            ->where('user_id', $userId)
            ->get()
            ->getResultArray();

        $passedSectors = [];
        $trainedSectors = [];
        foreach ($sswRows as $sr) {
            $sec = (string) ($sr['sector'] ?? '');
            if ($sec === '') {
                continue;
            }
            $trainedSectors[$sec] = true;
            if ((int) ($sr['is_passed'] ?? 0) === 1) {
                $passedSectors[$sec] = true;
            }
        }

        // 3. Rirekisho terbaru
        $rk = $this->db->table('user_rirekisho')
            ->where('user_id', $userId)
            ->orderBy('updated_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $skills = [];
        if ($rk !== null) {
            $profile['has_rirekisho'] = true;
            // Cek klaim JLPT di Rirekisho jika belum ada hasil ujian
            $rkJlpt = strtoupper((string) ($rk['sertifikat_jlpt'] ?? ''));
            foreach (self::JLPT_RANK as $lvl => $rank) {
                if (str_contains($rkJlpt, $lvl) && $rank > $bestRank) {
                    $bestRank = $rank;
                    $bestLevel = $lvl . ' (Rirekisho)';
                }
            }

            $edu = json_decode((string) ($rk['pendidikan'] ?? '[]'), true) ?: [];
            $work = json_decode((string) ($rk['pengalaman_kerja'] ?? '[]'), true) ?: [];
            $lic = json_decode((string) ($rk['lisensi'] ?? '[]'), true) ?: [];

            $skillTextParts = [
                (string) ($rk['tokugi'] ?? ''),
                (string) ($rk['status_visa'] ?? ''),
                (string) ($rk['sertifikat_jlpt'] ?? ''),
            ];
            foreach (array_merge($edu, $work, $lic) as $item) {
                $skillTextParts[] = (string) ($item['nama'] ?? '');
            }
            $combined = mb_strtolower(implode(' ', $skillTextParts), 'UTF-8');
            $tokens = preg_split('/[\s,.\-\/・、。()]+/u', $combined) ?: [];
            $skills = array_values(array_unique(array_filter($tokens, static fn($t) => mb_strlen($t, 'UTF-8') >= 2)));

            $eduCount = count($edu);
            $workCount = count($work);
            $profile['rirekisho_summary'] = "Tersimpan ({$eduCount} pendidikan, {$workCount} pengalaman kerja)";
        }

        $profile['jlpt_level'] = $bestLevel;
        $profile['jlpt_rank'] = $bestRank;
        $profile['ssw_passed_sectors'] = array_keys($passedSectors);
        $profile['ssw_trained_sectors'] = array_keys($trainedSectors);
        $profile['rirekisho_skills'] = $skills;

        return $profile;
    }

    /**
     * Ambil daftar lowongan gabungan: Data Kurasi Referensi + Live API (cached 6 jam).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getJobs(bool $forceRefresh = false): array
    {
        $curated = $this->getCuratedReferenceJobs();
        $apiJobs = $this->fetchLiveApiJobs($forceRefresh);

        return array_merge($curated, $apiJobs);
    }

    /**
     * Hitung skor kecocokan (0-100%) dan alasan kecocokan per lowongan untuk $profile.
     *
     * @param array<int, array<string, mixed>> $jobs
     * @param array<string, mixed> $profile
     * @return array<int, array<string, mixed>>
     */
    public function matchJobs(array $jobs, array $profile): array
    {
        $userRank = (int) ($profile['jlpt_rank'] ?? 0);
        $passedSsw = (array) ($profile['ssw_passed_sectors'] ?? []);
        $trainedSsw = (array) ($profile['ssw_trained_sectors'] ?? []);
        $userSkills = (array) ($profile['rirekisho_skills'] ?? []);
        $hasRirekisho = (bool) ($profile['has_rirekisho'] ?? false);

        foreach ($jobs as &$job) {
            $score = 20; // baseline kecocokan umum
            $reasons = [];

            $reqJlpt = strtoupper((string) ($job['jlpt_required'] ?? 'N4'));
            $reqRank = self::JLPT_RANK[$reqJlpt] ?? 2;

            // 1. Evaluasi JLPT (bobot 40 poin)
            if ($userRank >= $reqRank && $userRank > 0) {
                $score += 40;
                $reasons[] = "✓ Level JLPT kamu ({$profile['jlpt_level']}) memenuhi syarat {$reqJlpt}";
            } elseif ($userRank > 0) {
                $diff = $reqRank - $userRank;
                $score += max(10, 40 - ($diff * 12));
                $reasons[] = "Butuh +{$diff} level JLPT (syarat {$reqJlpt})";
            } else {
                $reasons[] = "Target JLPT {$reqJlpt} (belum ada hasil simulasi JLPT lulus)";
            }

            // 2. Evaluasi SSW (bobot 25 poin)
            $jobSector = (string) ($job['ssw_sector'] ?? '');
            if ($jobSector !== '') {
                if (in_array($jobSector, $passedSsw, true)) {
                    $score += 25;
                    $reasons[] = "✓ Sertifikasi simulasi SSW sektor {$jobSector} sudah lulus";
                } elseif (in_array($jobSector, $trainedSsw, true)) {
                    $score += 14;
                    $reasons[] = "Sedang berlatih simulasi SSW sektor {$jobSector}";
                } elseif (in_array('jft_basic', $passedSsw, true)) {
                    $score += 15;
                    $reasons[] = "✓ JFT-Basic sudah lulus (tinggal ujian keterampilan sektor)";
                } else {
                    $reasons[] = "Disarankan lulus simulasi SSW sektor {$jobSector}";
                }
            } else {
                // Jalur Engineer/Office non-SSW: cek kesiapan Rirekisho
                if ($hasRirekisho) {
                    $score += 15;
                    $reasons[] = "✓ Rirekisho (CV Jepang) sudah tersedia";
                } else {
                    $reasons[] = "Lengkapi Rirekisho untuk meningkatkan kecocokan";
                }
            }

            // 3. Evaluasi kecocokan kata kunci keahlian Rirekisho (bobot 15 poin)
            $jobKeywords = (array) ($job['keywords'] ?? []);
            $matchedKw = [];
            foreach ($jobKeywords as $kw) {
                $kwLow = mb_strtolower((string) $kw, 'UTF-8');
                foreach ($userSkills as $us) {
                    if ($us !== '' && (str_contains($us, $kwLow) || str_contains($kwLow, $us))) {
                        $matchedKw[] = $kw;
                        break;
                    }
                }
            }
            $matchedKw = array_values(array_unique($matchedKw));
            if ($matchedKw !== []) {
                $score += min(15, count($matchedKw) * 5 + 5);
                $reasons[] = '✓ Keahlian di Rirekisho relevan: ' . implode(', ', array_slice($matchedKw, 0, 3));
            } elseif ($hasRirekisho) {
                $score += 5;
            }

            $finalScore = max(5, min(100, (int) round($score)));
            $job['match_score'] = $finalScore;
            $job['match_reasons'] = $reasons;

            if ($finalScore >= 75) {
                $job['match_badge'] = "Cocok {$finalScore}% · Sangat Direkomendasikan";
                $job['match_tier'] = 'high';
            } elseif ($finalScore >= 50) {
                $job['match_badge'] = "Cocok {$finalScore}% · Potensial";
                $job['match_tier'] = 'mid';
            } else {
                $job['match_badge'] = "Cocok {$finalScore}% · Perlu Persiapan";
                $job['match_tier'] = 'low';
            }

            $job['readiness_checklist'] = [
                ['label' => "Kemampuan Bahasa Minimal JLPT {$reqJlpt}", 'ok' => $userRank >= $reqRank && $userRank > 0],
                ['label' => 'Dokumen Rirekisho (CV Standar JIS) Siap', 'ok' => $hasRirekisho],
                ['label' => $jobSector !== '' ? "Lulus Simulasi SSW ({$jobSector})" : 'Pengalaman / Keahlian Teknis Relevan', 'ok' => $jobSector !== '' ? in_array($jobSector, $passedSsw, true) : $matchedKw !== []],
            ];
        }
        unset($job);

        usort($jobs, static fn($a, $b) => $b['match_score'] <=> $a['match_score']);

        return $jobs;
    }

    /**
     * Tarik lowongan dari Arbeitnow & Remotive API dengan cache file lokal 6 jam.
     *
     * @return array<int, array<string, mixed>>
     */
    private function fetchLiveApiJobs(bool $forceRefresh = false): array
    {
        $cacheDir = WRITEPATH . 'cache/';
        $cacheFile = $cacheDir . 'japan_jobs_api.json';

        if (!$forceRefresh && is_file($cacheFile) && (time() - filemtime($cacheFile)) < 21600) {
            $cached = json_decode((string) file_get_contents($cacheFile), true);
            if (is_array($cached)) {
                return $cached;
            }
        }

        $results = [];
        $client = Services::curlrequest(['timeout' => 4, 'connect_timeout' => 3]);

        // 1. Remotive API (Remote tech/engineer jobs)
        try {
            $res = $client->get('https://remotive.com/api/remote-jobs?limit=30', ['headers' => ['Accept' => 'application/json']]);
            if ($res->getStatusCode() === 200) {
                $json = json_decode($res->getBody(), true);
                foreach (($json['jobs'] ?? []) as $item) {
                    $title = (string) ($item['title'] ?? '');
                    $loc = (string) ($item['candidate_required_location'] ?? 'Remote');
                    $haystack = strtolower($title . ' ' . $loc . ' ' . ($item['category'] ?? ''));
                    if (
                        str_contains($haystack, 'japan') || str_contains($haystack, 'tokyo')
                        || str_contains($haystack, 'developer') || str_contains($haystack, 'engineer')
                        || str_contains($haystack, 'software') || str_contains($haystack, 'data')
                    ) {
                        $results[] = [
                            'job_key'       => 'remotive_' . ($item['id'] ?? md5($title)),
                            'title'         => $title,
                            'company'       => (string) ($item['company_name'] ?? 'Perusahaan Global'),
                            'location'      => $loc,
                            'region'        => str_contains(strtolower($loc), 'japan') ? 'Tokyo / Kanto' : 'Remote',
                            'salary'        => (string) ($item['salary'] ?: 'Kompetitif (Global Remote)'),
                            'visa_type'     => 'Engineer・Specialist in Humanities / Remote',
                            'pathway'       => 'engineer',
                            'jlpt_required' => 'N3',
                            'ssw_sector'    => '',
                            'keywords'      => ['software', 'engineer', 'developer', 'it', 'php', 'javascript', 'remote'],
                            'description'   => strip_tags(mb_substr((string) ($item['description'] ?? ''), 0, 500)) . '...',
                            'source_type'   => 'Live API',
                            'source_name'   => 'Remotive Jobs API',
                            'source_url'    => (string) ($item['url'] ?? 'https://remotive.com/'),
                        ];
                    }
                    if (count($results) >= 6) {
                        break;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Abaikan jika offline
        }

        // 2. Arbeitnow API
        try {
            $res = $client->get('https://www.arbeitnow.com/api/job-board-api', ['headers' => ['Accept' => 'application/json']]);
            if ($res->getStatusCode() === 200) {
                $json = json_decode($res->getBody(), true);
                foreach (array_slice($json['data'] ?? [], 0, 35) as $item) {
                    $title = (string) ($item['title'] ?? '');
                    $loc = (string) ($item['location'] ?? '');
                    $tags = implode(' ', (array) ($item['tags'] ?? []));
                    $haystack = strtolower($title . ' ' . $loc . ' ' . $tags);
                    if (
                        str_contains($haystack, 'japan') || str_contains($haystack, 'japanese')
                        || str_contains($haystack, 'tokyo') || str_contains($haystack, 'engineer')
                    ) {
                        $results[] = [
                            'job_key'       => 'arbeitnow_' . md5((string) ($item['slug'] ?? $title)),
                            'title'         => $title,
                            'company'       => (string) ($item['company_name'] ?? 'Global Tech'),
                            'location'      => $loc ?: 'Remote / International',
                            'region'        => !empty($item['remote']) ? 'Remote' : 'Tokyo / Kanto',
                            'salary'        => 'Sesuai Standar Perusahaan / Kontrak',
                            'visa_type'     => 'Engineer・Specialist in Humanities',
                            'pathway'       => 'engineer',
                            'jlpt_required' => 'N3',
                            'ssw_sector'    => '',
                            'keywords'      => array_merge(['engineer', 'it', 'developer'], array_map('strtolower', (array) ($item['tags'] ?? []))),
                            'description'   => strip_tags(mb_substr((string) ($item['description'] ?? ''), 0, 500)) . '...',
                            'source_type'   => 'Live API',
                            'source_name'   => 'Arbeitnow API',
                            'source_url'    => (string) ($item['url'] ?? 'https://www.arbeitnow.com/'),
                        ];
                    }
                    if (count($results) >= 10) {
                        break;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Abaikan jika offline
        }

        if ($results !== []) {
            if (!is_dir($cacheDir)) {
                @mkdir($cacheDir, 0775, true);
            }
            @file_put_contents($cacheFile, json_encode($results, JSON_UNESCAPED_UNICODE));
        } elseif (is_file($cacheFile)) {
            $old = json_decode((string) file_get_contents($cacheFile), true);
            if (is_array($old)) {
                return $old;
            }
        }

        return $results;
    }

    /**
     * Data kurasi referensi untuk sektor resmi SSW & jalur Engineer/Perkantoran Jepang.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getCuratedReferenceJobs(): array
    {
        return [
            [
                'job_key'       => 'ssw_food_ibaraki_01',
                'title'         => 'Operator Produksi & Sanitasi Makanan Siap Saji (SSW)',
                'company'       => 'Kanto Food Processing Co., Ltd.',
                'location'      => 'Tsukuba, Prefektur Ibaraki',
                'region'        => 'Ibaraki',
                'salary'        => '¥195.000 – ¥230.000 / bulan',
                'visa_type'     => 'Tokutei Ginou (SSW)',
                'pathway'       => 'ssw',
                'jlpt_required' => 'N4',
                'ssw_sector'    => 'food_manufacturing',
                'keywords'      => ['makanan', 'produksi', 'operator', 'pabrik', 'haccp', 'sanitasi', 'tokutei'],
                'description'   => 'Mengoperasikan lini pengemasan makanan siap saji, menjaga standar kebersihan HACCP, pemeriksaan suhu bahan, dan kontrol kualitas produk pangan.',
                'source_type'   => 'Data Kurasi Referensi',
                'source_name'   => 'Portal Resmi SSW Support (MOHLW / Hello Work)',
                'source_url'    => 'https://www.ssw.go.jp/id/',
            ],
            [
                'job_key'       => 'ssw_food_service_tokyo_02',
                'title'         => 'Staf Pelayanan & Dapur Restoran (Gaishoku SSW)',
                'company'       => 'Tokyo Omotenashi Dining Group',
                'location'      => 'Shinjuku, Tokyo',
                'region'        => 'Tokyo / Kanto',
                'salary'        => '¥210.000 – ¥250.000 / bulan',
                'visa_type'     => 'Tokutei Ginou (SSW)',
                'pathway'       => 'ssw',
                'jlpt_required' => 'N4',
                'ssw_sector'    => 'food_service',
                'keywords'      => ['restoran', 'pelayan', 'koki', 'dapur', 'hotel', 'omotenashi', 'kasir'],
                'description'   => 'Melayani tamu restoran dengan standar Omotenashi Jepang, menerima pesanan (fukushou), menyiapkan hidangan, serta menjaga higienitas dapur.',
                'source_type'   => 'Data Kurasi Referensi',
                'source_name'   => 'OTAFF Food Service SSW Info',
                'source_url'    => 'https://otaff1.jp/',
            ],
            [
                'job_key'       => 'ssw_kaigo_osaka_03',
                'title'         => 'Care Worker / Perawat Lansia Panti (Kaigo SSW)',
                'company'       => 'Sakura Welfare Care Facility',
                'location'      => 'Sakai, Prefektur Osaka',
                'region'        => 'Osaka / Kansai',
                'salary'        => '¥215.000 – ¥260.000 / bulan',
                'visa_type'     => 'Tokutei Ginou (SSW)',
                'pathway'       => 'ssw',
                'jlpt_required' => 'N4',
                'ssw_sector'    => 'kaigo',
                'keywords'      => ['kaigo', 'perawat', 'lansia', 'kesehatan', 'panti', 'medis'],
                'description'   => 'Pendampingan aktivitas harian lansia (makan, mandi, mobilitas kursi roda dengan Body Mechanics) serta pencatatan kondisi vital dalam bahasa Jepang.',
                'source_type'   => 'Data Kurasi Referensi',
                'source_name'   => 'Kaigo SSW Portal (JICWELS)',
                'source_url'    => 'https://www.ssw.go.jp/id/',
            ],
            [
                'job_key'       => 'ssw_manuf_aichi_04',
                'title'         => 'Teknisi Mesin CNC & Quality Control Komponen Otomotif (SSW)',
                'company'       => 'Chubu Precision Industries',
                'location'      => 'Toyota, Prefektur Aichi',
                'region'        => 'Aichi / Chubu',
                'salary'        => '¥220.000 – ¥270.000 / bulan',
                'visa_type'     => 'Tokutei Ginou (SSW)',
                'pathway'       => 'ssw',
                'jlpt_required' => 'N4',
                'ssw_sector'    => 'manufacturing',
                'keywords'      => ['cnc', 'mesin', 'manufaktur', 'pabrik', 'otomotif', 'teknik', 'inspeksi', '5s'],
                'description'   => 'Pengoperasian mesin bubut/press presisi, pengukuran dimensi komponen menggunakan jangka sorong (Nokisu), dan penerapan keselamatan kerja 5S & KY.',
                'source_type'   => 'Data Kurasi Referensi',
                'source_name'   => 'METI Manufacturing SSW Portal',
                'source_url'    => 'https://www.ssw.go.jp/id/',
            ],
            [
                'job_key'       => 'ssw_agri_ibaraki_05',
                'title'         => 'Staf Budidaya Sayuran Greenhouse & Pascapanen (SSW)',
                'company'       => 'Ibaraki Green Agri Farm',
                'location'      => 'Mito, Prefektur Ibaraki',
                'region'        => 'Ibaraki',
                'salary'        => '¥190.000 – ¥225.000 / bulan',
                'visa_type'     => 'Tokutei Ginou (SSW)',
                'pathway'       => 'ssw',
                'jlpt_required' => 'N5',
                'ssw_sector'    => 'agriculture',
                'keywords'      => ['pertanian', 'tanaman', 'sayur', 'greenhouse', 'panen', 'traktor', 'peternakan'],
                'description'   => 'Budidaya sayuran rumah kaca, pemupukan, sortasi kualitas panen sesuai standar koperasi pertanian Jepang (JA), serta perawatan alat pertanian.',
                'source_type'   => 'Data Kurasi Referensi',
                'source_name'   => 'NCA Agriculture SSW Info',
                'source_url'    => 'https://asat-nca.jp/',
            ],
            [
                'job_key'       => 'eng_it_tokyo_06',
                'title'         => 'Backend / Fullstack Software Engineer (PHP & JS)',
                'company'       => 'Nihon Cloud Systems K.K.',
                'location'      => 'Minato-ku, Tokyo',
                'region'        => 'Tokyo / Kanto',
                'salary'        => '¥4.200.000 – ¥6.500.000 / tahun',
                'visa_type'     => 'Engineer・Specialist in Humanities',
                'pathway'       => 'engineer',
                'jlpt_required' => 'N3',
                'ssw_sector'    => '',
                'keywords'      => ['php', 'javascript', 'web', 'software', 'engineer', 'it', 'informatika', 'sistem', 'programmer'],
                'description'   => 'Pengembangan aplikasi web skala bisnis menggunakan PHP/Laravel/CodeIgniter dan JavaScript modern dalam tim lintas negara di Tokyo.',
                'source_type'   => 'Data Kurasi Referensi',
                'source_name'   => 'TokyoDev Engineering Portal',
                'source_url'    => 'https://www.tokyodev.com/',
            ],
            [
                'job_key'       => 'eng_bilingual_osaka_07',
                'title'         => 'IT Bridge Coordinator / Bilingual Support (ID-JP)',
                'company'       => 'Kansai Global Solutions',
                'location'      => 'Umeda, Osaka',
                'region'        => 'Osaka / Kansai',
                'salary'        => '¥3.800.000 – ¥5.400.000 / tahun',
                'visa_type'     => 'Engineer・Specialist in Humanities',
                'pathway'       => 'engineer',
                'jlpt_required' => 'N2',
                'ssw_sector'    => '',
                'keywords'      => ['bridge', 'coordinator', 'it', 'manajemen', 'proyek', 'komunikasi', 'keigo', 'bisnis'],
                'description'   => 'Menjembatani komunikasi spesifikasi proyek antara tim bisnis di Osaka dan tim pengembang di Indonesia menggunakan bahasa Jepang bisnis (Keigo).',
                'source_type'   => 'Data Kurasi Referensi',
                'source_name'   => 'Japan Dev Career Portal',
                'source_url'    => 'https://japan-dev.com/',
            ],
            [
                'job_key'       => 'eng_ai_tokyo_08',
                'title'         => 'Senior Systems Architect / Tech Lead',
                'company'       => 'Shibuya FinTech Innovations',
                'location'      => 'Shibuya, Tokyo',
                'region'        => 'Tokyo / Kanto',
                'salary'        => '¥6.500.000 – ¥9.000.000 / tahun',
                'visa_type'     => 'Engineer・Specialist in Humanities',
                'pathway'       => 'engineer',
                'jlpt_required' => 'N1',
                'ssw_sector'    => '',
                'keywords'      => ['architect', 'system', 'it', 'security', 'database', 'informatika', 'engineer'],
                'description'   => 'Merancang arsitektur sistem berkeamanan tinggi, memimpin review kode, dan menyusun dokumen teknis tingkat eksekutif dalam bahasa Jepang.',
                'source_type'   => 'Data Kurasi Referensi',
                'source_name'   => 'Hello Work Foreign Employment Center',
                'source_url'    => 'https://www.mhlw.go.jp/',
            ],
        ];
    }
}
