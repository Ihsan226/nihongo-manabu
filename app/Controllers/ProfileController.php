<?php

namespace App\Controllers;

use App\Models\GamificationModel;
use App\Models\SrsProgressModel;
use App\Models\UserModel;
use App\Models\UserStreakModel;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Database;

class ProfileController extends BaseController
{
    public function index(): string|RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to(site_url('login'));
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);
        if ($user === null) {
            session()->destroy();
            return redirect()->to(site_url('login'));
        }

        $db = Database::connect();
        $targetMinutes = (int) ($user['target_menit_harian'] ?? 15);
        $streak = (new UserStreakModel())->getDashboardSummary($userId, $targetMinutes);
        $srsReviewedCount = (new SrsProgressModel())->where('user_id', $userId)->countAllResults();
        $badges = (new GamificationModel())->getBadgesWithStatus($userId);

        // Riwayat skor simulasi JLPT untuk grafik garis
        $examRows = $db->table('jlpt_hasil_ujian')
            ->where('user_id', $userId)
            ->orderBy('id', 'ASC')
            ->limit(15)
            ->get()
            ->getResultArray();

        $examChartLabels = [];
        $examChartScores = [];
        foreach ($examRows as $idx => $r) {
            $examChartLabels[] = $r['level'] . ' #' . ($idx + 1);
            $examChartScores[] = (int) $r['skor_total'];
        }

        // Data aktivitas 7 hari terakhir untuk grafik batang
        $activityLabels = [];
        $activityMinutes = [];
        $streakRows = $db->table('user_streaks')
            ->where('user_id', $userId)
            ->where('activity_date >=', date('Y-m-d', strtotime('-6 days')))
            ->get()
            ->getResultArray();
        $byDate = [];
        foreach ($streakRows as $sr) {
            $byDate[$sr['activity_date']] = (int) $sr['minutes_spent'];
        }
        for ($i = 6; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-{$i} days"));
            $activityLabels[] = date('d M', strtotime($d));
            $activityMinutes[] = $byDate[$d] ?? 0;
        }

        return view('profil/index', [
            'user'              => $user,
            'streak'            => $streak,
            'srsReviewedCount'  => $srsReviewedCount,
            'badges'            => $badges,
            'examChartLabels'   => $examChartLabels,
            'examChartScores'   => $examChartScores,
            'activityLabels'    => $activityLabels,
            'activityMinutes'   => $activityMinutes,
        ]);
    }

    public function update(): RedirectResponse
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        if ($userId <= 0) {
            return redirect()->to(site_url('login'));
        }

        $userModel = new UserModel();
        $currentUser = $userModel->find($userId);
        if ($currentUser === null) {
            session()->destroy();
            return redirect()->to(site_url('login'));
        }

        $nama = trim((string) $this->request->getPost('nama'));
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $phone = trim((string) $this->request->getPost('phone'));
        $targetGoal = trim((string) $this->request->getPost('target_goal'));
        $jlptTarget = strtoupper(trim((string) ($this->request->getPost('jlpt_target') ?? 'N5')));
        $bio = trim((string) $this->request->getPost('bio'));
        $targetMinutes = max(5, min(180, (int) ($this->request->getPost('target_menit_harian') ?? 15)));

        if ($nama === '') {
            return redirect()->back()->withInput()->with('error', 'Nama lengkap tidak boleh kosong.');
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Format email tidak valid.');
        }

        $dupEmail = $userModel->where('email', $email)->where('id !=', $userId)->first();
        if ($dupEmail !== null) {
            return redirect()->back()->withInput()->with('error', 'Email tersebut sudah digunakan akun lain.');
        }

        $allowedTargets = ['N5', 'N4', 'N3', 'N2', 'N1', 'JFT'];
        $safeTarget = in_array($jlptTarget, $allowedTargets, true) ? $jlptTarget : 'N5';
        $validJlpt = in_array($safeTarget, ['N5', 'N4', 'N3', 'N2', 'N1'], true) ? $safeTarget : ($currentUser['target_jlpt'] ?? 'N5');

        $updateData = [
            'nama'                => $nama,
            'email'               => $email,
            'phone'               => $phone !== '' ? mb_substr($phone, 0, 30) : null,
            'target_goal'         => $targetGoal !== '' ? mb_substr($targetGoal, 0, 100) : null,
            'jlpt_target'         => $safeTarget,
            'target_jlpt'         => $validJlpt,
            'bio'                 => $bio !== '' ? $bio : null,
            'target_menit_harian' => $targetMinutes,
        ];

        // Opsional: Ubah password
        $newPass = (string) $this->request->getPost('new_password');
        $confirmPass = (string) $this->request->getPost('confirm_password');
        if ($newPass !== '' || $confirmPass !== '') {
            if (mb_strlen($newPass) < 6) {
                return redirect()->back()->withInput()->with('error', 'Password baru minimal 6 karakter.');
            }
            if ($newPass !== $confirmPass) {
                return redirect()->back()->withInput()->with('error', 'Konfirmasi password tidak cocok.');
            }
            $updateData['password_hash'] = password_hash($newPass, PASSWORD_DEFAULT);
        }

        // Opsional: Upload Foto Profil (jpg/png/webp, maks 2MB)
        $avatarFile = $this->request->getFile('avatar');
        if ($avatarFile !== null && $avatarFile->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$avatarFile->isValid()) {
                return redirect()->back()->withInput()->with('error', 'Upload foto gagal: ' . $avatarFile->getErrorString());
            }
            if ($avatarFile->getSizeByUnit('kb') > 2048) {
                return redirect()->back()->withInput()->with('error', 'Ukuran foto maksimal 2MB.');
            }
            $ext = strtolower($avatarFile->getExtension());
            $mime = strtolower((string) $avatarFile->getMimeType());
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || !in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                return redirect()->back()->withInput()->with('error', 'Format foto harus JPG, PNG, atau WEBP.');
            }

            $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'avatars';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newName = 'av_' . $userId . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
            $avatarFile->move($uploadDir, $newName);

            // Hapus avatar lama jika ada
            $oldAvatar = (string) ($currentUser['avatar'] ?? '');
            if ($oldAvatar !== '' && str_starts_with($oldAvatar, 'uploads/avatars/')) {
                $oldPath = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $oldAvatar);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $updateData['avatar'] = 'uploads/avatars/' . $newName;
        }

        $userModel->update($userId, $updateData);

        session()->set('user_name', $nama);
        session()->set('user_email', $email);
        if (isset($updateData['avatar'])) {
            session()->set('user_avatar', $updateData['avatar']);
        }

        return redirect()->to(site_url('profil'))->with('success', 'Profil dan pengaturan belajar berhasil diperbarui!');
    }
}
