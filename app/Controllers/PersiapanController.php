<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;
use Config\JapanPrefectures;

class PersiapanController extends BaseController
{
    private const CACHE_KEY_KURS = 'nihongo_step_jpy_idr_rate';
    private const CACHE_KEY_KURS_LAST = 'nihongo_step_jpy_idr_rate_last';
    private const CACHE_TTL_KURS = 21600; // 6 jam
    private const CACHE_TTL_KURS_LAST = 604800; // 7 hari (cadangan offline)

    private const PATHWAYS = [
        'all'   => 'Semua Jalur',
        'ssw'   => 'SSW (Tokutei Ginou)',
        'kerja' => 'Kerja (Gijinkoku / IT)',
        'studi' => 'Studi / Beasiswa',
    ];

    /**
     * Daftar dokumen bawaan per jalur keberangkatan (mempertahankan 6 item_key lama agar non-destructive).
     */
    private const CHECKLIST_ITEMS = [
        [
            'key'      => 'paspor',
            'title'    => 'Paspor Aktif (Min. 12 Bulan)',
            'desc'     => 'Siapkan paspor asli dan salinan halaman biodata.',
            'pathways' => ['ssw', 'kerja', 'studi'],
            'required' => true,
        ],
        [
            'key'      => 'jlpt_jft',
            'title'    => 'Sertifikat Bahasa (JLPT / JFT-Basic)',
            'desc'     => 'Minimal JLPT N4 atau JFT-Basic A2 (≥ 200 poin) untuk jalur SSW; N3–N2 untuk Kerja/Studi.',
            'pathways' => ['ssw', 'kerja', 'studi'],
            'required' => true,
        ],
        [
            'key'      => 'ssw_skill',
            'title'    => 'Sertifikat Keterampilan Sektor (SSW)',
            'desc'     => 'Lulus ujian keterampilan sektor (Food, Gaishoku, Kaigo, Manufaktur, atau Agri).',
            'pathways' => ['ssw'],
            'required' => true,
        ],
        [
            'key'      => 'ijazah_transkrip',
            'title'    => 'Ijazah & Transkrip Nilai Terlegalisir',
            'desc'     => 'Ijazah D3/S1 + terjemahan Jepang/Inggris untuk verifikasi Visa Gijinkoku atau pendaftaran kampus.',
            'pathways' => ['kerja', 'studi'],
            'required' => true,
        ],
        [
            'key'      => 'kontrak_naitei',
            'title'    => 'Kontrak Kerja (Koyou Keiyakusho / Naitei)',
            'desc'     => 'Surat penawaran kerja resmi atau kontrak yang ditandatangani perusahaan Jepang.',
            'pathways' => ['ssw', 'kerja'],
            'required' => true,
        ],
        [
            'key'      => 'loa_beasiswa',
            'title'    => 'LoA Kampus / Surat Penerimaan Beasiswa',
            'desc'     => 'Letter of Acceptance dari sekolah bahasa/universitas atau surat penetapan beasiswa (MEXT/JASSO/dll).',
            'pathways' => ['studi'],
            'required' => true,
        ],
        [
            'key'      => 'mcu',
            'title'    => 'Medical Check-Up (MCU) Lengkap',
            'desc'     => 'Pemeriksaan kesehatan standar klinik rujukan Jepang (paru-paru/X-ray, darah, mata).',
            'pathways' => ['ssw', 'kerja', 'studi'],
            'required' => true,
        ],
        [
            'key'      => 'coe',
            'title'    => 'CoE (Certificate of Eligibility)',
            'desc'     => 'Diterbitkan oleh Imigrasi Jepang melalui perusahaan, TSK, atau institusi pendidikan penerima.',
            'pathways' => ['ssw', 'kerja', 'studi'],
            'required' => true,
        ],
        [
            'key'      => 'visa',
            'title'    => 'Visa Kerja / Studi Jepang',
            'desc'     => 'Pengajuan stiker visa di Kedutaan/VFS Jepang setelah CoE terbit (berlaku 3 bulan sejak terbit).',
            'pathways' => ['ssw', 'kerja', 'studi'],
            'required' => true,
        ],
        [
            'key'      => 'skck_apostille',
            'title'    => 'SKCK & Dokumen Pendukung (Opsional)',
            'desc'     => 'Beberapa perusahaan/LPK meminta SKCK, kartu BPJS, atau buku rekening tabungan.',
            'pathways' => ['ssw', 'kerja', 'studi'],
            'required' => false,
        ],
    ];

    public function index(): string
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $prefConfig = config(JapanPrefectures::class);

        $savedMap = [];
        $customItems = [];

        if ($userId > 0) {
            try {
                $rows = Database::connect()->table('departure_checklists')
                    ->where('user_id', $userId)
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getResultArray();

                foreach ($rows as $row) {
                    $key = (string) ($row['item_key'] ?? '');
                    if ($key === '') {
                        continue;
                    }
                    $isCustom = !empty($row['is_custom']);
                    if ($isCustom) {
                        $pathway = (string) ($row['pathway'] ?? 'all');
                        if (!array_key_exists($pathway, self::PATHWAYS)) {
                            $pathway = 'all';
                        }
                        $customItems[] = [
                            'key'          => $key,
                            'title'        => (string) ($row['custom_title'] ?? 'Dokumen Kustom'),
                            'desc'         => (string) ($row['custom_desc'] ?? ''),
                            'pathways'     => $pathway === 'all' ? ['ssw', 'kerja', 'studi'] : [$pathway],
                            'pathway'      => $pathway,
                            'required'     => !isset($row['is_required']) || (int) $row['is_required'] === 1,
                            'is_custom'    => true,
                            'is_completed' => (int) ($row['is_completed'] ?? 0) === 1,
                            'notes'        => (string) ($row['notes'] ?? ''),
                            'target_date'  => (string) ($row['target_date'] ?? ''),
                        ];
                    } else {
                        $savedMap[$key] = [
                            'is_completed' => (int) ($row['is_completed'] ?? 0) === 1,
                            'notes'        => (string) ($row['notes'] ?? ''),
                            'target_date'  => (string) ($row['target_date'] ?? ''),
                        ];
                    }
                }
            } catch (\Throwable $e) {
                log_message('error', 'PersiapanController failed to load checklist ({type}): {msg}', [
                    'type' => get_class($e),
                    'msg'  => $e->getMessage(),
                ]);
            }
        }

        $items = [];
        foreach (self::CHECKLIST_ITEMS as $item) {
            $saved = $savedMap[$item['key']] ?? null;
            $items[] = [
                'key'          => $item['key'],
                'title'        => $item['title'],
                'desc'         => $item['desc'],
                'pathways'     => $item['pathways'],
                'pathway'      => 'all',
                'required'     => $item['required'],
                'is_custom'    => false,
                'is_completed' => $saved['is_completed'] ?? false,
                'notes'        => $saved['notes'] ?? '',
                'target_date'  => $saved['target_date'] ?? '',
            ];
        }
        foreach ($customItems as $ci) {
            $items[] = $ci;
        }

        $kursData = $this->resolveExchangeRate(false);

        $talangSimulations = [];
        if ($userId > 0) {
            try {
                $db = Database::connect();
                if ($db->tableExists('dana_talang_simulations')) {
                    $talangSimulations = $db->table('dana_talang_simulations')
                        ->where('user_id', $userId)
                        ->orderBy('id', 'DESC')
                        ->limit(15)
                        ->get()
                        ->getResultArray();
                }
            } catch (\Throwable $e) {
                log_message('error', 'Failed to load Dana Talang simulations ({type}): {msg}', [
                    'type' => get_class($e),
                    'msg'  => $e->getMessage(),
                ]);
            }
        }

        return view('persiapan/index', [
            'userId'             => $userId,
            'pathways'           => self::PATHWAYS,
            'items'              => $items,
            'prefectures'        => $prefConfig->prefectures,
            'prefEffectiveLabel' => $prefConfig->effectiveYearLabel,
            'kursData'           => $kursData,
            'talangSimulations'  => $talangSimulations,
        ]);
    }

    public function kurs(): ResponseInterface
    {
        $forceRefresh = $this->request->getGet('refresh') === '1';
        $data = $this->resolveExchangeRate($forceRefresh);

        return $this->response
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate')
            ->setJSON(array_merge(['ok' => true], $data));
    }

    public function toggleChecklist(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $payload = $this->request->getJSON(true);
        if (!\is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $itemKey = trim((string) ($payload['item_key'] ?? ''));
        $completed = !empty($payload['is_completed']) ? 1 : 0;
        $notes = $this->sanitizeText((string) ($payload['notes'] ?? ''), 255);
        $targetDate = $this->normalizeDate((string) ($payload['target_date'] ?? ''));

        $defaultKeys = array_column(self::CHECKLIST_ITEMS, 'key');
        $isDefaultKey = in_array($itemKey, $defaultKeys, true);

        if ($itemKey === '') {
            return $this->jsonError(400, 'Item checklist tidak valid.');
        }

        if ($userId <= 0) {
            return $this->response->setJSON([
                'ok'           => true,
                'guest'        => true,
                'is_completed' => (bool) $completed,
                'csrfToken'    => csrf_token(),
                'csrfHash'     => csrf_hash(),
            ]);
        }

        $db = Database::connect();
        $existing = $db->table('departure_checklists')
            ->where('user_id', $userId)
            ->where('item_key', $itemKey)
            ->get()
            ->getRowArray();

        if (!$isDefaultKey && $existing === null) {
            return $this->jsonError(403, 'Item checklist tidak ditemukan atau bukan milik akun ini.');
        }

        $now = date('Y-m-d H:i:s');
        $updateData = [
            'is_completed' => $completed,
            'notes'        => $notes !== '' ? $notes : null,
            'target_date'  => $targetDate,
            'updated_at'   => $now,
        ];

        try {
            if ($existing !== null) {
                $db->table('departure_checklists')
                    ->where('id', (int) $existing['id'])
                    ->where('user_id', $userId)
                    ->update($updateData);
            } else {
                $db->table('departure_checklists')->insert(array_merge($updateData, [
                    'user_id'   => $userId,
                    'item_key'  => $itemKey,
                    'is_custom' => 0,
                ]));
            }
        } catch (\Throwable $e) {
            log_message('error', 'Failed to save checklist item ({type}): {msg}', [
                'type' => get_class($e),
                'msg'  => $e->getMessage(),
            ]);
            return $this->jsonError(500, 'Gagal menyimpan perubahan checklist.');
        }

        return $this->response->setJSON([
            'ok'           => true,
            'is_completed' => (bool) $completed,
            'notes'        => $notes,
            'target_date'  => $targetDate ?? '',
            'csrfToken'    => csrf_token(),
            'csrfHash'     => csrf_hash(),
        ]);
    }

    public function saveCustomChecklist(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return $this->jsonError(401, 'Silakan masuk ke akun untuk menambah atau mengubah dokumen kustom.');
        }

        $payload = $this->request->getJSON(true);
        if (!\is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $itemKey = trim((string) ($payload['item_key'] ?? ''));
        $title = $this->sanitizeText((string) ($payload['title'] ?? ''), 160);
        $desc = $this->sanitizeText((string) ($payload['desc'] ?? ''), 255);
        $pathway = trim((string) ($payload['pathway'] ?? 'all'));
        $isRequired = !isset($payload['is_required']) || !empty($payload['is_required']) ? 1 : 0;
        $notes = $this->sanitizeText((string) ($payload['notes'] ?? ''), 255);
        $targetDate = $this->normalizeDate((string) ($payload['target_date'] ?? ''));

        if ($title === '') {
            return $this->jsonError(422, 'Nama dokumen kustom wajib diisi.');
        }
        if (!array_key_exists($pathway, self::PATHWAYS)) {
            $pathway = 'all';
        }

        $db = Database::connect();
        $now = date('Y-m-d H:i:s');

        try {
            if ($itemKey !== '') {
                $existing = $db->table('departure_checklists')
                    ->where('user_id', $userId)
                    ->where('item_key', $itemKey)
                    ->where('is_custom', 1)
                    ->get()
                    ->getRowArray();

                if ($existing === null) {
                    return $this->jsonError(404, 'Dokumen kustom tidak ditemukan.');
                }

                $db->table('departure_checklists')
                    ->where('id', (int) $existing['id'])
                    ->where('user_id', $userId)
                    ->update([
                        'custom_title' => $title,
                        'custom_desc'  => $desc !== '' ? $desc : null,
                        'pathway'      => $pathway,
                        'is_required'  => $isRequired,
                        'notes'        => $notes !== '' ? $notes : null,
                        'target_date'  => $targetDate,
                        'updated_at'   => $now,
                    ]);
                $isCompleted = (int) ($existing['is_completed'] ?? 0) === 1;
            } else {
                $itemKey = 'custom_' . bin2hex(random_bytes(5));
                $db->table('departure_checklists')->insert([
                    'user_id'      => $userId,
                    'item_key'     => $itemKey,
                    'is_completed' => 0,
                    'notes'        => $notes !== '' ? $notes : null,
                    'target_date'  => $targetDate,
                    'pathway'      => $pathway,
                    'custom_title' => $title,
                    'custom_desc'  => $desc !== '' ? $desc : null,
                    'is_custom'    => 1,
                    'is_required'  => $isRequired,
                    'updated_at'   => $now,
                ]);
                $isCompleted = false;
            }
        } catch (\Throwable $e) {
            log_message('error', 'Failed to save custom checklist ({type}): {msg}', [
                'type' => get_class($e),
                'msg'  => $e->getMessage(),
            ]);
            return $this->jsonError(500, 'Gagal menyimpan dokumen kustom.');
        }

        return $this->response->setJSON([
            'ok'        => true,
            'csrfToken' => csrf_token(),
            'csrfHash'  => csrf_hash(),
            'item'      => [
                'key'          => $itemKey,
                'title'        => $title,
                'desc'         => $desc,
                'pathway'      => $pathway,
                'pathways'     => $pathway === 'all' ? ['ssw', 'kerja', 'studi'] : [$pathway],
                'required'     => $isRequired === 1,
                'is_custom'    => true,
                'is_completed' => $isCompleted,
                'notes'        => $notes,
                'target_date'  => $targetDate ?? '',
            ],
        ]);
    }

    public function deleteCustomChecklist(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return $this->jsonError(401, 'Silakan masuk ke akun terlebih dahulu.');
        }

        $payload = $this->request->getJSON(true);
        if (!\is_array($payload)) {
            $payload = $this->request->getPost();
        }
        $itemKey = trim((string) ($payload['item_key'] ?? ''));

        if ($itemKey === '' || !str_starts_with($itemKey, 'custom_')) {
            return $this->jsonError(400, 'Item kustom tidak valid.');
        }

        try {
            $db = Database::connect();
            $existing = $db->table('departure_checklists')
                ->where('user_id', $userId)
                ->where('item_key', $itemKey)
                ->where('is_custom', 1)
                ->get()
                ->getRowArray();

            if ($existing === null) {
                return $this->jsonError(404, 'Dokumen kustom tidak ditemukan.');
            }

            $db->table('departure_checklists')
                ->where('id', (int) $existing['id'])
                ->where('user_id', $userId)
                ->delete();
        } catch (\Throwable $e) {
            log_message('error', 'Failed to delete custom checklist ({type}): {msg}', [
                'type' => get_class($e),
                'msg'  => $e->getMessage(),
            ]);
            return $this->jsonError(500, 'Gagal menghapus dokumen kustom.');
        }

        return $this->response->setJSON([
            'ok'        => true,
            'csrfToken' => csrf_token(),
            'csrfHash'  => csrf_hash(),
        ]);
    }

    public function saveTalangSimulation(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return $this->jsonError(401, 'Silakan masuk ke akun terlebih dahulu untuk menyimpan simulasi ke akun.');
        }

        $payload = $this->request->getJSON(true);
        if (!\is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $lpkName = $this->sanitizeText((string) ($payload['lpk_name'] ?? ''), 160);
        if ($lpkName === '') {
            $lpkName = 'Simulasi LPK ' . date('d M H:i');
        }

        $totalLoanIdr = max(0, (int) ($payload['total_loan_idr'] ?? 0));
        $downPaymentIdr = max(0, min($totalLoanIdr, (int) ($payload['down_payment_idr'] ?? 0)));
        $principalIdr = max(0, $totalLoanIdr - $downPaymentIdr);
        if ($totalLoanIdr <= 0 || $principalIdr <= 0) {
            return $this->jsonError(422, 'Pokok pinjaman (Total Biaya dikurangi DP) harus lebih dari Rp 0.');
        }

        $interestMethod = (string) ($payload['interest_method'] ?? 'none');
        if (!\in_array($interestMethod, ['none', 'flat', 'effective'], true)) {
            $interestMethod = 'none';
        }
        $interestPct = $interestMethod === 'none'
            ? 0.0
            : max(0.0, min(50.0, round((float) ($payload['monthly_interest_pct'] ?? 0), 2)));

        $adminFeeType = (string) ($payload['admin_fee_type'] ?? 'none');
        if (!\in_array($adminFeeType, ['none', 'fixed_once', 'percent_once', 'percent_monthly'], true)) {
            $adminFeeType = 'none';
        }
        $rawAdminVal = max(0.0, (float) ($payload['admin_fee_value'] ?? 0));
        if ($adminFeeType === 'none') {
            $adminFeeValue = 0.0;
        } elseif ($adminFeeType === 'fixed_once') {
            $adminFeeValue = (float) round($rawAdminVal);
        } else {
            $adminFeeValue = min(100.0, round($rawAdminVal, 2));
        }

        $adminMonthlyBasis = ($payload['admin_monthly_basis'] ?? 'initial') === 'remaining' ? 'remaining' : 'initial';

        $simMode = ($payload['sim_mode'] ?? 'installment') === 'tenor' ? 'tenor' : 'installment';
        $currency = ($payload['installment_currency'] ?? 'IDR') === 'JPY' ? 'JPY' : 'IDR';
        $targetInstallment = max(0, (int) ($payload['target_installment'] ?? 0));
        $targetTenor = max(1, min(120, (int) ($payload['target_tenor'] ?? 12)));
        $livingCostJpy = max(0, (int) ($payload['living_cost_jpy'] ?? 0));
        $netSalaryJpy = max(0, (int) ($payload['net_salary_jpy'] ?? 0));
        $exchangeRate = max(10.0, min(500.0, round((float) ($payload['exchange_rate'] ?? 106), 2)));
        $startMonth = trim((string) ($payload['start_month'] ?? ''));
        if (preg_match('/^\d{4}-\d{2}$/', $startMonth) !== 1) {
            $startMonth = null;
        }

        $now = date('Y-m-d H:i:s');
        $rowData = [
            'user_id'              => $userId,
            'lpk_name'             => $lpkName,
            'total_loan_idr'       => $totalLoanIdr,
            'down_payment_idr'     => $downPaymentIdr,
            'interest_method'      => $interestMethod,
            'monthly_interest_pct' => $interestPct,
            'admin_fee_type'       => $adminFeeType,
            'admin_fee_value'      => $adminFeeValue,
            'admin_monthly_basis'  => $adminMonthlyBasis,
            'sim_mode'             => $simMode,
            'installment_currency' => $currency,
            'target_installment'   => $targetInstallment,
            'target_tenor'         => $targetTenor,
            'living_cost_jpy'      => $livingCostJpy,
            'net_salary_jpy'       => $netSalaryJpy,
            'exchange_rate'        => $exchangeRate,
            'start_month'          => $startMonth,
            'updated_at'           => $now,
            'created_at'           => $now,
        ];

        try {
            $db = Database::connect();
            $db->table('dana_talang_simulations')->insert($rowData);
            $newId = (int) $db->insertID();
            $saved = $db->table('dana_talang_simulations')
                ->where('id', $newId)
                ->where('user_id', $userId)
                ->get()
                ->getRowArray();
        } catch (\Throwable $e) {
            log_message('error', 'Failed to save Dana Talang simulation ({type}): {msg}', [
                'type' => get_class($e),
                'msg'  => $e->getMessage(),
            ]);
            return $this->jsonError(500, 'Gagal menyimpan simulasi Dana Talang ke database.');
        }

        return $this->response->setJSON([
            'ok'         => true,
            'simulation' => $saved ?: array_merge(['id' => $newId ?? 0], $rowData),
            'csrfToken'  => csrf_token(),
            'csrfHash'   => csrf_hash(),
        ]);
    }

    public function deleteTalangSimulation(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return $this->jsonError(401, 'Silakan masuk ke akun terlebih dahulu.');
        }

        $payload = $this->request->getJSON(true);
        if (!\is_array($payload)) {
            $payload = $this->request->getPost();
        }
        $id = (int) ($payload['id'] ?? 0);
        if ($id <= 0) {
            return $this->jsonError(400, 'ID simulasi tidak valid.');
        }

        try {
            $db = Database::connect();
            $existing = $db->table('dana_talang_simulations')
                ->where('id', $id)
                ->where('user_id', $userId)
                ->get()
                ->getRowArray();

            if ($existing === null) {
                return $this->jsonError(404, 'Simulasi tidak ditemukan.');
            }

            $db->table('dana_talang_simulations')
                ->where('id', $id)
                ->where('user_id', $userId)
                ->delete();
        } catch (\Throwable $e) {
            log_message('error', 'Failed to delete Dana Talang simulation ({type}): {msg}', [
                'type' => get_class($e),
                'msg'  => $e->getMessage(),
            ]);
            return $this->jsonError(500, 'Gagal menghapus simulasi.');
        }

        return $this->response->setJSON([
            'ok'        => true,
            'csrfToken' => csrf_token(),
            'csrfHash'  => csrf_hash(),
        ]);
    }

    /**
     * @return array{rate:float, source:string, updated_at:string, is_fallback:bool}
     */
    private function resolveExchangeRate(bool $forceRefresh): array
    {
        $cache = cache();
        if (!$forceRefresh) {
            $cached = $cache->get(self::CACHE_KEY_KURS);
            if (\is_array($cached) && !empty($cached['rate'])) {
                return $cached;
            }
        }

        $providers = [
            [
                'name' => 'frankfurter.app',
                'url'  => 'https://api.frankfurter.app/latest?from=JPY&to=IDR',
                'path' => ['rates', 'IDR'],
            ],
            [
                'name' => 'fawazahmed0/currency-api',
                'url'  => 'https://cdn.jsdelivr.net/npm/@fawazahmed0/currency-api@latest/v1/currencies/jpy.json',
                'path' => ['jpy', 'idr'],
            ],
            [
                'name' => 'open.er-api.com',
                'url'  => 'https://open.er-api.com/v6/latest/JPY',
                'path' => ['rates', 'IDR'],
            ],
        ];

        foreach ($providers as $provider) {
            $rate = $this->fetchRateFromUrl($provider['url'], $provider['path']);
            if ($rate !== null && $rate > 10.0) {
                $result = [
                    'rate'        => round($rate, 2),
                    'source'      => $provider['name'],
                    'updated_at'  => date('d M Y, H:i:s'),
                    'is_fallback' => false,
                ];
                $cache->save(self::CACHE_KEY_KURS, $result, self::CACHE_TTL_KURS);
                $cache->save(self::CACHE_KEY_KURS_LAST, $result, self::CACHE_TTL_KURS_LAST);
                return $result;
            }
        }

        // Fallback ke cache terakhir yang pernah berhasil
        $stale = $cache->get(self::CACHE_KEY_KURS_LAST) ?: $cache->get(self::CACHE_KEY_KURS);
        if (\is_array($stale) && !empty($stale['rate'])) {
            $stale['is_fallback'] = true;
            $stale['source'] = ($stale['source'] ?? 'Cache') . ' (Cache Terakhir)';
            return $stale;
        }

        return [
            'rate'        => 106.0,
            'source'      => 'Default Offline',
            'updated_at'  => date('d M Y, H:i:s'),
            'is_fallback' => true,
        ];
    }

    /**
     * @param list<string> $jsonPath
     */
    private function fetchRateFromUrl(string $url, array $jsonPath): ?float
    {
        if (!function_exists('curl_init')) {
            return null;
        }

        $caBundle = $this->findLocalCaBundle();
        $verifySsl = true;

        for ($try = 0; $try < 2; $try++) {
            $handle = null;
            try {
                $handle = curl_init($url);
                if ($handle === false) {
                    return null;
                }

                $opts = [
                    CURLOPT_HTTPGET        => true,
                    CURLOPT_HTTPHEADER     => ['Accept: application/json'],
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_MAXREDIRS      => 2,
                    CURLOPT_CONNECTTIMEOUT => 5,
                    CURLOPT_TIMEOUT        => 10,
                    CURLOPT_SSL_VERIFYPEER => $verifySsl,
                    CURLOPT_SSL_VERIFYHOST => $verifySsl ? 2 : 0,
                ];
                if ($verifySsl && $caBundle !== null) {
                    $opts[CURLOPT_CAINFO] = $caBundle;
                }

                if (!curl_setopt_array($handle, $opts)) {
                    return null;
                }

                $body = curl_exec($handle);
                $statusCode = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
                $errno = curl_errno($handle);
                $failed = $body === false;
            } catch (\Throwable $e) {
                log_message('error', 'Kurs API fetch exception ({type})', ['type' => get_class($e)]);
                return null;
            } finally {
                if ($handle !== null && $handle !== false) {
                    curl_close($handle);
                }
            }

            if ($failed && $errno === 60 && $verifySsl && ENVIRONMENT === 'development') {
                $verifySsl = false;
                continue;
            }

            if ($failed || $statusCode !== 200) {
                log_message('warning', 'Kurs API failed for {url} (HTTP {status}, errno {errno}).', [
                    'url'    => $url,
                    'status' => $statusCode,
                    'errno'  => $errno,
                ]);
                return null;
            }

            $node = json_decode((string) $body, true);
            foreach ($jsonPath as $segment) {
                if (!\is_array($node) || !array_key_exists($segment, $node)) {
                    return null;
                }
                $node = $node[$segment];
            }

            return is_numeric($node) ? (float) $node : null;
        }

        return null;
    }

    private function findLocalCaBundle(): ?string
    {
        foreach ([
            'C:\\xampp\\apache\\bin\\curl-ca-bundle.crt',
            'C:\\xampp\\php\\extras\\ssl\\cacert.pem',
        ] as $candidate) {
            if (is_file($candidate) && is_readable($candidate)) {
                return $candidate;
            }
        }
        return null;
    }

    private function sanitizeText(string $value, int $maxLen): string
    {
        $clean = strip_tags(trim($value));
        $clean = preg_replace('/\s+/u', ' ', $clean) ?? '';
        return mb_substr($clean, 0, $maxLen, 'UTF-8');
    }

    private function normalizeDate(string $value): ?string
    {
        $clean = trim($value);
        if ($clean === '') {
            return null;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $clean) !== 1) {
            return null;
        }
        return $clean;
    }

    private function jsonError(int $statusCode, string $message): ResponseInterface
    {
        return $this->response->setStatusCode($statusCode)->setJSON([
            'ok'        => false,
            'message'   => $message,
            'csrfToken' => csrf_token(),
            'csrfHash'  => csrf_hash(),
        ]);
    }
}
