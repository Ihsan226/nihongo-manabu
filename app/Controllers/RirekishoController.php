<?php

namespace App\Controllers;

use App\Models\RirekishoModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class RirekishoController extends BaseController
{
    public function index(): string|RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to(site_url('login'));
        }

        $model = new RirekishoModel();
        $documents = $model->getAllByUserId($userId);
        $user = (new UserModel())->find($userId);

        $isNew = $this->request->getGet('new') === '1';
        $editId = (int) ($this->request->getGet('edit') ?? 0);

        $draft = null;
        if (!$isNew) {
            if ($editId > 0) {
                $draft = $model->findByIdForUser($editId, $userId);
            } elseif ($documents !== []) {
                $draft = $model->findByIdForUser((int) $documents[0]['id'], $userId);
            }
        }

        if ($draft === null) {
            $draft = [
                'id'                => null,
                'judul_dokumen'     => 'Rirekisho Utama',
                'nama_kanji'        => $user['nama'] ?? '',
                'nama_furigana'     => '',
                'tanggal_lahir'     => '',
                'jenis_kelamin'     => 'Laki-laki',
                'kewarganegaraan'   => 'Indonesia',
                'kode_pos'          => '',
                'alamat'            => '',
                'alamat_furigana'   => '',
                'telepon'           => '',
                'email'             => $user['email'] ?? '',
                'status_visa'       => 'Tokutei Ginou (SSW)',
                'sertifikat_jlpt'   => $user['target_jlpt'] ?? 'N4',
                'foto_url'          => '',
                'pendidikan_list'   => [],
                'pekerjaan_list'    => [],
                'lisensi_list'      => [],
                'shibou_douki'      => '',
                'tokugi'            => '',
                'permintaan_khusus' => '貴社の規定に従います。',
            ];
        }

        return view('rirekisho/index', [
            'draft'     => $draft,
            'documents' => $documents,
            'isNew'     => $isNew,
        ]);
    }

    public function save(): RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to(site_url('login'));
        }

        $model = new RirekishoModel();
        $rirekishoId = (int) ($this->request->getPost('rirekisho_id') ?? 0);
        $existing = $rirekishoId > 0 ? $model->findByIdForUser($rirekishoId, $userId) : null;
        $fotoUrl = $existing['foto_url'] ?? '';

        // Validasi & upload foto formal opsional ke public/uploads/rirekisho/
        $file = $this->request->getFile('foto');
        if ($file !== null && $file->isValid() && !$file->hasMoved()) {
            $mime = $file->getMimeType();
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (in_array($mime, $allowed, true) && $file->getSizeByUnit('kb') <= 2048) {
                $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'rirekisho';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $newName = 'foto_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(2)) . '.' . $file->getExtension();
                $file->move($uploadDir, $newName);
                $fotoUrl = 'uploads/rirekisho/' . $newName;
            } else {
                return redirect()->back()->withInput()->with('error', 'Format foto harus JPG/PNG/WEBP maksimal 2MB.');
            }
        }

        $buildRows = static function (array $years, array $months, array $names, array $statuses): array {
            $list = [];
            foreach ($names as $i => $name) {
                $n = trim((string) $name);
                if ($n === '') {
                    continue;
                }
                $list[] = [
                    'tahun'  => trim((string) ($years[$i] ?? '')),
                    'bulan'  => trim((string) ($months[$i] ?? '')),
                    'nama'   => $n,
                    'status' => trim((string) ($statuses[$i] ?? '')),
                ];
            }
            return $list;
        };

        $pendidikan = $buildRows(
            (array) $this->request->getPost('edu_tahun'),
            (array) $this->request->getPost('edu_bulan'),
            (array) $this->request->getPost('edu_nama'),
            (array) $this->request->getPost('edu_status')
        );
        $pekerjaan = $buildRows(
            (array) $this->request->getPost('work_tahun'),
            (array) $this->request->getPost('work_bulan'),
            (array) $this->request->getPost('work_nama'),
            (array) $this->request->getPost('work_status')
        );
        $lisensi = $buildRows(
            (array) $this->request->getPost('lic_tahun'),
            (array) $this->request->getPost('lic_bulan'),
            (array) $this->request->getPost('lic_nama'),
            (array) $this->request->getPost('lic_status')
        );

        $judul = trim((string) $this->request->getPost('judul_dokumen'));
        if ($judul === '') {
            $judul = 'Rirekisho ' . date('d/m/Y H:i');
        }

        $now = date('Y-m-d H:i:s');
        $data = [
            'user_id'           => $userId,
            'judul_dokumen'     => $judul,
            'nama_kanji'        => trim((string) $this->request->getPost('nama_kanji')),
            'nama_furigana'     => trim((string) $this->request->getPost('nama_furigana')),
            'tanggal_lahir'     => $this->request->getPost('tanggal_lahir') ?: null,
            'jenis_kelamin'     => $this->request->getPost('jenis_kelamin') === 'Perempuan' ? 'Perempuan' : 'Laki-laki',
            'kewarganegaraan'   => trim((string) ($this->request->getPost('kewarganegaraan') ?: 'Indonesia')),
            'kode_pos'          => trim((string) $this->request->getPost('kode_pos')),
            'alamat'            => trim((string) $this->request->getPost('alamat')),
            'alamat_furigana'   => trim((string) $this->request->getPost('alamat_furigana')),
            'telepon'           => trim((string) $this->request->getPost('telepon')),
            'email'             => trim((string) $this->request->getPost('email')),
            'status_visa'       => trim((string) $this->request->getPost('status_visa')),
            'sertifikat_jlpt'   => trim((string) $this->request->getPost('sertifikat_jlpt')),
            'foto_url'          => $fotoUrl,
            'pendidikan'        => json_encode($pendidikan, JSON_UNESCAPED_UNICODE),
            'pengalaman_kerja'  => json_encode($pekerjaan, JSON_UNESCAPED_UNICODE),
            'lisensi'           => json_encode($lisensi, JSON_UNESCAPED_UNICODE),
            'shibou_douki'      => trim((string) $this->request->getPost('shibou_douki')),
            'tokugi'            => trim((string) $this->request->getPost('tokugi')),
            'permintaan_khusus' => trim((string) $this->request->getPost('permintaan_khusus')),
            'updated_at'        => $now,
        ];

        if ($existing !== null) {
            $model->update($existing['id'], $data);
            $savedId = (int) $existing['id'];
        } else {
            $data['created_at'] = $now;
            $model->insert($data);
            $savedId = (int) $model->getInsertID();
        }

        if ($this->request->getPost('action_mode') === 'preview') {
            return redirect()->to(site_url('rirekisho/preview/' . $savedId));
        }

        return redirect()->to(site_url('rirekisho?edit=' . $savedId))->with('success', 'Dokumen Rirekisho "' . $judul . '" berhasil disimpan!');
    }

    public function preview(?int $id = null): string|RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to(site_url('login'));
        }

        $model = new RirekishoModel();
        $draft = $id !== null && $id > 0
            ? $model->findByIdForUser($id, $userId)
            : $model->findByUserId($userId);

        if ($draft === null) {
            return redirect()->to(site_url('rirekisho'))->with('error', 'Simpan data CV Anda terlebih dahulu sebelum melihat pratinjau JIS.');
        }

        return view('rirekisho/preview', ['r' => $draft]);
    }

    public function delete(int $id): RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to(site_url('login'));
        }

        (new RirekishoModel())->deleteForUser($id, $userId);
        return redirect()->to(site_url('rirekisho'))->with('success', 'Dokumen Rirekisho berhasil dihapus.');
    }

    public function translate(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);
        $text = trim((string) ($payload['text'] ?? $this->request->getPost('text') ?? ''));
        $mode = trim((string) ($payload['mode'] ?? $this->request->getPost('mode') ?? 'translate'));

        if ($text === '') {
            return $this->response->setJSON(['ok' => false, 'message' => 'Teks masih kosong.']);
        }

        if ($mode === 'katakana') {
            return $this->response->setJSON([
                'ok'         => true,
                'translated' => $this->toKatakana($text),
                'source'     => 'katakana_converter',
            ]);
        }

        // Terjemahkan via MyMemory Translated API (ID -> JA) dengan fallback lokal
        $translated = $this->callMyMemoryApi($text);
        $source = 'mymemory_api';

        if ($translated === '') {
            $translated = $this->localPhraseFallback($text);
            $source = 'local_fallback';
        }

        return $this->response->setJSON([
            'ok'         => true,
            'translated' => $translated,
            'source'     => $source,
        ]);
    }

    public function generateKeirekisho(): ResponseInterface
    {
        $blocked = \App\Libraries\AiEndpointGuard::enforce($this->request, $this->response);
        if ($blocked !== null) {
            return $blocked;
        }

        $payload = $this->request->getJSON(true) ?? [];
        $nama = trim((string) ($payload['nama'] ?? ''));
        $pendidikan = trim((string) ($payload['pendidikan'] ?? ''));
        $pengalaman = trim((string) ($payload['pengalaman'] ?? ''));
        $skill = trim((string) ($payload['skill'] ?? ''));
        $target = trim((string) ($payload['target'] ?? ''));

        if ($nama === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'ok'        => false,
                'status'    => 'error',
                'message'   => 'Nama wajib diisi.',
                'csrfToken' => csrf_token(),
                'csrfHash'  => csrf_hash(),
            ]);
        }

        // Template lokal yang selalu siap (fallback cepat) + pengayaan Sensei AI jika tersedia
        $shokumu = "【職務経歴書（SHOKUMU KEIREKISHO）】\n"
            . "氏名：{$nama}\n"
            . "希望職種・分野：{$target}\n\n"
            . "■ 最終学歴・専攻\n{$pendidikan}\n\n"
            . "■ 職務要約・実務経験\n{$pengalaman}\n\n"
            . "■ 保有資格・スキル\n{$skill}\n\n"
            . "■ 自己PR\nこれまで培った経験と責任感を活かし、日本の職場で報連相（報告・連絡・相談）を徹底しながら即戦力として貢献いたします。";

        $desuMasu = "はじめまして、{$nama}と申します。\n"
            . "{$pendidikan}を卒業しました。これまで{$pengalaman}の経験があります。\n"
            . "資格・スキルは{$skill}を持っています。\n"
            . "これから{$target}の分野で、一生懸命頑張りたいと思います。よろしくお願いいたします。";

        $keigo = "本日は貴重なお時間をいただき、誠にありがとうございます。{$nama}と申します。\n"
            . "私は{$pendidikan}を修了し、これまで{$pengalaman}に従事してまいりました。\n"
            . "現在、{$skill}を取得しており、{$target}の業務において貴社の発展に貢献いたしたく存じます。\n"
            . "何卒よろしくお願い申し上げます。";

        // Opsional: jika GEMINI_API_KEY aktif, minta Sensei AI menyempurnakan
        $apiKey = trim((string) env('GEMINI_API_KEY', ''));
        if ($apiKey !== '') {
            $prompt = "Buatkan draf singkat: 1) Shokumu Keirekisho Jepang, 2) Jikoshoukai 1 menit versi Desu/Masu, dan 3) Jikoshoukai 1 menit versi Keigo untuk kandidat: Nama={$nama}, Pendidikan={$pendidikan}, Pengalaman={$pengalaman}, Skill/Sertifikasi={$skill}, Target Bidang={$target}. Pisahkan tiap bagian dengan jelas.";
            $aiText = (new \App\Libraries\AiTutorService())->generateReply($prompt, 'Shokumu Keirekisho & Jikoshoukai Builder');
            if ($aiText !== '' && stripos($aiText, 'Sensei AI') === false) {
                $shokumu = $aiText;
            }
        }

        return $this->response->setJSON([
            'ok'        => true,
            'shokumu'   => $shokumu,
            'desu_masu' => $desuMasu,
            'keigo'     => $keigo,
            'csrfToken' => csrf_token(),
            'csrfHash'  => csrf_hash(),
        ]);
    }

    private function callMyMemoryApi(string $text): string
    {
        $url = 'https://api.mymemory.translated.net/get?q=' . urlencode($text) . '&langpair=id|ja';
        try {
            $client = Services::curlrequest(['timeout' => 4, 'connect_timeout' => 3]);
            $res = $client->get($url, ['headers' => ['Accept' => 'application/json']]);
            if ($res->getStatusCode() === 200) {
                $json = json_decode($res->getBody(), true);
                $out = trim((string) ($json['responseData']['translatedText'] ?? ''));
                if ($out !== '' && stripos($out, 'MYMEMORY WARNING') === false) {
                    return $out;
                }
            }
        } catch (\Throwable $e) {
            // Fallback di bawah
        }
        return '';
    }

    private function localPhraseFallback(string $text): string
    {
        $dict = [
            'indonesia'             => 'インドネシア',
            'jakarta'               => 'ジャカルタ',
            'bandung'               => 'バンドン',
            'surabaya'              => 'スラバヤ',
            'jawa barat'            => '西ジャワ',
            'jawa tengah'           => '中部ジャワ',
            'jawa timur'            => '東ジャワ',
            'teknik informatika'    => '情報工学',
            'sistem informasi'      => '情報システム',
            'teknik mesin'          => '機械工学',
            'teknik elektro'        => '電気工学',
            'ekonomi'               => '経済学',
            'akuntansi'             => '会計学',
            'smk'                   => '職業高校',
            'sma'                   => '高等学校',
            'universitas'           => '大学',
            'magang'                => '実習生・インターン',
            'operator produksi'     => '製造オペレーター',
            'perawat'               => '介護スタッフ',
            'koki'                  => '調理スタッフ',
            'pelayan'               => '接客スタッフ',
            'programmer'            => 'プログラマー',
            'pengembang perangkat lunak' => 'ソフトウェアエンジニア',
            'disiplin'              => '規律正しい',
            'pekerja keras'         => '努力家',
            'bertanggung jawab'     => '責任感が強い',
            'kerja sama tim'        => 'チームワーク',
            'saya ingin bekerja di jepang' => '日本で働きたいと考えております。',
            'sesuai ketentuan perusahaan'  => '貴社の規定に従います。',
        ];

        $lower = mb_strtolower(trim($text), 'UTF-8');
        if (isset($dict[$lower])) {
            return $dict[$lower];
        }

        $result = $text;
        foreach ($dict as $id => $jp) {
            $result = preg_replace('/\b' . preg_quote($id, '/') . '\b/iu', $jp, (string) $result);
        }
        if ($result !== $text) {
            return $result;
        }

        return $this->toKatakana($text);
    }

    private function toKatakana(string $text): string
    {
        $map = [
            'kya'=>'キャ','kyu'=>'キュ','kyo'=>'キョ','sha'=>'シャ','shu'=>'シュ','sho'=>'ショ',
            'cha'=>'チャ','chu'=>'チュ','cho'=>'チョ','nya'=>'ニャ','nyu'=>'ニュ','nyo'=>'ニョ',
            'hya'=>'ヒャ','hyu'=>'ヒュ','hyo'=>'ヒョ','mya'=>'ミャ','myu'=>'ミュ','myo'=>'ミョ',
            'rya'=>'リャ','ryu'=>'リュ','ryo'=>'リョ','gya'=>'ギャ','gyu'=>'ギュ','gyo'=>'ギョ',
            'jya'=>'ジャ','jyu'=>'ジュ','jyo'=>'ジョ','bya'=>'ビャ','byu'=>'ビュ','byo'=>'ビョ',
            'pya'=>'ピャ','pyu'=>'ピュ','pyo'=>'ピョ','sy'=>'シ','ti'=>'ティ','di'=>'ディ',
            'tsu'=>'ツ','shi'=>'シ','chi'=>'チ','fu'=>'フ','hu'=>'フ','ja'=>'ジャ','ju'=>'ジュ','jo'=>'ジョ',
            'ka'=>'カ','ki'=>'キ','ku'=>'ク','ke'=>'ケ','ko'=>'コ',
            'sa'=>'サ','si'=>'シ','su'=>'ス','se'=>'セ','so'=>'ソ',
            'ta'=>'タ','tu'=>'ツ','te'=>'テ','to'=>'ト',
            'na'=>'ナ','ni'=>'ニ','nu'=>'ヌ','ne'=>'ネ','no'=>'ノ',
            'ha'=>'ハ','hi'=>'ヒ','he'=>'ヘ','ho'=>'ホ',
            'ma'=>'マ','mi'=>'ミ','mu'=>'ム','me'=>'メ','mo'=>'モ',
            'ya'=>'ヤ','yu'=>'ユ','yo'=>'ヨ',
            'ra'=>'ラ','ri'=>'リ','ru'=>'ル','re'=>'レ','ro'=>'ロ',
            'wa'=>'ワ','wi'=>'ウィ','we'=>'ウェ','wo'=>'ウォ',
            'ga'=>'ガ','gi'=>'ギ','gu'=>'グ','ge'=>'ゲ','go'=>'ゴ',
            'za'=>'ザ','zi'=>'ジ','ji'=>'ジ','zu'=>'ズ','ze'=>'ゼ','zo'=>'ゾ',
            'da'=>'ダ','du'=>'ドゥ','de'=>'デ','do'=>'ド',
            'ba'=>'バ','bi'=>'ビ','bu'=>'ブ','be'=>'ベ','bo'=>'ボ',
            'pa'=>'パ','pi'=>'ピ','pu'=>'プ','pe'=>'ペ','po'=>'ポ',
            'fa'=>'ファ','fi'=>'フィ','fe'=>'フェ','fo'=>'フォ',
            'va'=>'ヴァ','vi'=>'ヴィ','vu'=>'ヴ','ve'=>'ヴェ','vo'=>'ヴォ',
            'la'=>'ラ','li'=>'リ','lu'=>'ル','le'=>'レ','lo'=>'ロ',
            'ca'=>'カ','ci'=>'チ','cu'=>'ク','ce'=>'セ','co'=>'コ',
            'a'=>'ア','i'=>'イ','u'=>'ウ','e'=>'エ','o'=>'オ',
            'n'=>'ン','m'=>'ム','k'=>'ク','s'=>'ス','t'=>'ト','r'=>'ル','p'=>'プ','b'=>'ブ','d'=>'ド','g'=>'グ','f'=>'フ','h'=>'フ','j'=>'ジ','l'=>'ル','v'=>'ヴ','y'=>'イ','z'=>'ズ','c'=>'ク','w'=>'ウ',
        ];

        $words = preg_split('/\s+/', trim($text)) ?: [];
        $outWords = [];
        foreach ($words as $word) {
            $w = mb_strtolower($word, 'UTF-8');
            $res = '';
            $len = strlen($w);
            $i = 0;
            while ($i < $len) {
                $ch = $w[$i];
                if (!ctype_alpha($ch)) {
                    $res .= $ch;
                    $i++;
                    continue;
                }
                $matched = false;
                foreach ([3, 2, 1] as $step) {
                    if ($i + $step <= $len) {
                        $sub = substr($w, $i, $step);
                        if (isset($map[$sub])) {
                            $res .= $map[$sub];
                            $i += $step;
                            $matched = true;
                            break;
                        }
                    }
                }
                if (!$matched) {
                    $i++;
                }
            }
            $outWords[] = $res;
        }
        return implode(' ', $outWords);
    }
}
