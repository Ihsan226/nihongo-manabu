<?php

namespace App\Controllers;

use App\Models\RirekishoModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class RirekishoController extends BaseController
{
    public function index(): string|RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to(site_url('login'));
        }

        $draft = (new RirekishoModel())->findByUserId($userId);
        $user = (new UserModel())->find($userId);

        if ($draft === null) {
            $draft = [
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

        return view('rirekisho/index', ['draft' => $draft]);
    }

    public function save(): RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to(site_url('login'));
        }

        $model = new RirekishoModel();
        $existing = $model->where('user_id', $userId)->first();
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
                $newName = 'foto_' . $userId . '_' . time() . '.' . $file->getExtension();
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

        $data = [
            'user_id'           => $userId,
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
            'updated_at'        => date('Y-m-d H:i:s'),
        ];

        if ($existing !== null) {
            $model->update($existing['id'], $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to(site_url('rirekisho'))->with('success', 'Draf Rirekisho berhasil disimpan!');
    }

    public function preview(): string|RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to(site_url('login'));
        }

        $draft = (new RirekishoModel())->findByUserId($userId);
        if ($draft === null) {
            return redirect()->to(site_url('rirekisho'))->with('error', 'Simpan data CV Anda terlebih dahulu sebelum melihat pratinjau JIS.');
        }

        return view('rirekisho/preview', ['r' => $draft]);
    }
}
