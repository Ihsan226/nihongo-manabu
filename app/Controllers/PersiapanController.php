<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;
use Config\Services;

class PersiapanController extends BaseController
{
    private const CACHE_KEY_KURS = 'nihongo_step_jpy_idr_rate';
    private const CACHE_TTL_KURS = 21600; // 6 jam

    private const CHECKLIST_ITEMS = [
        ['key' => 'paspor',    'title' => 'Paspor Aktif (Min. 12 Bulan)',          'desc' => 'Siapkan paspor asli dan salinan halaman biodata.'],
        ['key' => 'jlpt_jft',  'title' => 'Sertifikat Bahasa (JLPT / JFT-Basic)',   'desc' => 'Minimal JLPT N4 atau JFT-Basic A2 (≥ 200 poin) untuk jalur SSW.'],
        ['key' => 'ssw_skill', 'title' => 'Sertifikat Keterampilan Sektor (SSW)',   'desc' => 'Lulus ujian keterampilan sektor (Food, Gaishoku, Kaigo, Manufaktur, atau Agri).'],
        ['key' => 'mcu',       'title' => 'Medical Check-Up (MCU) Lengkap',         'desc' => 'Pemeriksaan kesehatan standar klinik rujukan Jepang (paru-paru, darah, mata).'],
        ['key' => 'coe',       'title' => 'CoE (Certificate of Eligibility)',       'desc' => 'Diterbitkan oleh Imigrasi Jepang melalui perusahaan/TSK penerima.'],
        ['key' => 'visa',      'title' => 'Visa Kerja / Studi Jepang',              'desc' => 'Pengajuan stiker visa di Kedutaan/VFS Jepang setelah CoE terbit.'],
    ];

    /**
     * Daftar lengkap 47 Prefektur Jepang beserta Saitei Chingin (UMR/Jam terbaru dalam Yen).
     */
    private const PREFECTURES = [
        'tokyo'     => ['name' => 'Tokyo (東京都)',       'umr' => 1163],
        'kanagawa'  => ['name' => 'Kanagawa (神奈川県)',  'umr' => 1162],
        'osaka'     => ['name' => 'Osaka (大阪府)',       'umr' => 1114],
        'saitama'   => ['name' => 'Saitama (埼玉県)',     'umr' => 1078],
        'aichi'     => ['name' => 'Aichi (愛知県)',       'umr' => 1077],
        'chiba'     => ['name' => 'Chiba (千葉県)',       'umr' => 1076],
        'kyoto'     => ['name' => 'Kyoto (京都府)',       'umr' => 1058],
        'hyogo'     => ['name' => 'Hyogo (兵庫県)',       'umr' => 1052],
        'shizuoka'  => ['name' => 'Shizuoka (静岡県)',    'umr' => 1034],
        'mie'       => ['name' => 'Mie (三重県)',         'umr' => 1023],
        'hiroshima' => ['name' => 'Hiroshima (広島県)',   'umr' => 1020],
        'shiga'     => ['name' => 'Shiga (滋賀県)',       'umr' => 1017],
        'hokkaido'  => ['name' => 'Hokkaido (北海道)',    'umr' => 1010],
        'ibaraki'   => ['name' => 'Ibaraki (茨城県)',     'umr' => 1005],
        'tochigi'   => ['name' => 'Tochigi (栃木県)',     'umr' => 1004],
        'gifu'      => ['name' => 'Gifu (岐阜県)',        'umr' => 1001],
        'nagano'    => ['name' => 'Nagano (長野県)',      'umr' => 998],
        'toyama'    => ['name' => 'Toyama (富山県)',      'umr' => 998],
        'fukuoka'   => ['name' => 'Fukuoka (福岡県)',     'umr' => 992],
        'yamanashi' => ['name' => 'Yamanashi (山梨県)',   'umr' => 988],
        'nara'      => ['name' => 'Nara (奈良県)',        'umr' => 986],
        'gunma'     => ['name' => 'Gunma (群馬県)',       'umr' => 985],
        'niigata'   => ['name' => 'Niigata (新潟県)',     'umr' => 985],
        'ishikawa'  => ['name' => 'Ishikawa (石川県)',    'umr' => 984],
        'fukui'     => ['name' => 'Fukui (福井県)',       'umr' => 984],
        'okayama'   => ['name' => 'Okayama (岡山県)',     'umr' => 982],
        'wakayama'  => ['name' => 'Wakayama (和歌山県)',   'umr' => 980],
        'tokushima' => ['name' => 'Tokushima (徳島県)',   'umr' => 980],
        'yamaguchi' => ['name' => 'Yamaguchi (山口県)',   'umr' => 979],
        'miyagi'    => ['name' => 'Miyagi (宮城県)',      'umr' => 973],
        'kagawa'    => ['name' => 'Kagawa (香川県)',      'umr' => 970],
        'tottori'   => ['name' => 'Tottori (鳥取県)',     'umr' => 957],
        'ehime'     => ['name' => 'Ehime (愛媛県)',       'umr' => 956],
        'saga'      => ['name' => 'Saga (佐賀県)',        'umr' => 956],
        'fukushima' => ['name' => 'Fukushima (福島県)',   'umr' => 955],
        'yamagata'  => ['name' => 'Yamagata (山形県)',    'umr' => 955],
        'shimane'   => ['name' => 'Shimane (島根県)',     'umr' => 954],
        'oita'      => ['name' => 'Oita (大分県)',        'umr' => 954],
        'aomori'    => ['name' => 'Aomori (青森県)',      'umr' => 953],
        'nagasaki'  => ['name' => 'Nagasaki (長崎県)',    'umr' => 953],
        'kagoshima' => ['name' => 'Kagoshima (鹿児島県)', 'umr' => 953],
        'iwate'     => ['name' => 'Iwate (岩手県)',       'umr' => 952],
        'kochi'     => ['name' => 'Kochi (高知県)',       'umr' => 952],
        'kumamoto'  => ['name' => 'Kumamoto (熊本県)',    'umr' => 952],
        'miyazaki'  => ['name' => 'Miyazaki (宮崎県)',    'umr' => 952],
        'okinawa'   => ['name' => 'Okinawa (沖縄県)',     'umr' => 952],
        'akita'     => ['name' => 'Akita (秋田県)',       'umr' => 951],
    ];

    public function index(): string
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $statusMap = [];

        if ($userId > 0) {
            $rows = Database::connect()->table('departure_checklists')
                ->where('user_id', $userId)
                ->get()
                ->getResultArray();
            foreach ($rows as $row) {
                $statusMap[$row['item_key']] = (int) $row['is_completed'] === 1;
            }
        }

        $kursData = $this->resolveExchangeRate(false);

        return view('persiapan/index', [
            'userId'      => $userId,
            'items'       => self::CHECKLIST_ITEMS,
            'statusMap'   => $statusMap,
            'prefectures' => self::PREFECTURES,
            'kursData'    => $kursData,
        ]);
    }

    public function kurs(): ResponseInterface
    {
        $forceRefresh = $this->request->getGet('refresh') === '1';
        $data = $this->resolveExchangeRate($forceRefresh);

        return $this->response->setJSON(array_merge(['ok' => true], $data));
    }

    public function toggleChecklist(): ResponseInterface
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $payload = $this->request->getJSON(true) ?? [];
        $itemKey = trim((string) ($payload['item_key'] ?? ''));
        $completed = !empty($payload['is_completed']) ? 1 : 0;

        $validKeys = array_column(self::CHECKLIST_ITEMS, 'key');
        if (!in_array($itemKey, $validKeys, true)) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'message' => 'Item checklist tidak valid.']);
        }

        if ($userId <= 0) {
            return $this->response->setJSON(['ok' => true, 'guest' => true, 'is_completed' => (bool) $completed]);
        }

        $db = Database::connect();
        $existing = $db->table('departure_checklists')
            ->where('user_id', $userId)
            ->where('item_key', $itemKey)
            ->get()
            ->getRowArray();

        $now = date('Y-m-d H:i:s');
        if ($existing) {
            $db->table('departure_checklists')
                ->where('id', $existing['id'])
                ->update(['is_completed' => $completed, 'updated_at' => $now]);
        } else {
            $db->table('departure_checklists')->insert([
                'user_id'      => $userId,
                'item_key'     => $itemKey,
                'is_completed' => $completed,
                'updated_at'   => $now,
            ]);
        }

        return $this->response->setJSON(['ok' => true, 'is_completed' => (bool) $completed]);
    }

    /**
     * @return array{rate:float, source:string, updated_at:string, is_fallback:bool}
     */
    private function resolveExchangeRate(bool $forceRefresh): array
    {
        $cache = cache();
        if (!$forceRefresh) {
            $cached = $cache->get(self::CACHE_KEY_KURS);
            if (is_array($cached) && !empty($cached['rate'])) {
                return $cached;
            }
        }

        $rate = $this->fetchRateFromUrl('https://open.er-api.com/v6/latest/JPY');
        $source = 'open.er-api.com';

        if ($rate === null) {
            $rate = $this->fetchRateFromUrl('https://api.frankfurter.app/latest?from=JPY&to=IDR');
            $source = 'frankfurter.app';
        }

        if ($rate !== null && $rate > 10.0) {
            $result = [
                'rate'        => round($rate, 2),
                'source'      => $source,
                'updated_at'  => date('d M Y, H:i'),
                'is_fallback' => false,
            ];
            $cache->save(self::CACHE_KEY_KURS, $result, self::CACHE_TTL_KURS);
            return $result;
        }

        // Jika offline & ada cache lama, pakai cache atau default aman
        $stale = $cache->get(self::CACHE_KEY_KURS);
        if (is_array($stale) && !empty($stale['rate'])) {
            return $stale;
        }

        return [
            'rate'        => 106.0,
            'source'      => 'Default Offline',
            'updated_at'  => date('d M Y, H:i'),
            'is_fallback' => true,
        ];
    }

    private function fetchRateFromUrl(string $url): ?float
    {
        try {
            $client = Services::curlrequest(['timeout' => 4, 'connect_timeout' => 3]);
            $res = $client->get($url, ['headers' => ['Accept' => 'application/json']]);
            if ($res->getStatusCode() !== 200) {
                return null;
            }
            $json = json_decode((string) $res->getBody(), true);
            $idr = $json['rates']['IDR'] ?? null;
            return is_numeric($idr) ? (float) $idr : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
