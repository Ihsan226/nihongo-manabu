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

        $nama = trim((string) $this->request->getPost('nama'));
        $targetJlpt = strtoupper((string) ($this->request->getPost('target_jlpt') ?? 'N5'));
        $targetMinutes = max(5, min(180, (int) ($this->request->getPost('target_menit_harian') ?? 15)));

        if ($nama === '') {
            return redirect()->back()->with('error', 'Nama tidak boleh kosong.');
        }

        $validJlpt = in_array($targetJlpt, ['N5', 'N4', 'N3', 'N2', 'N1'], true) ? $targetJlpt : 'N5';
        (new UserModel())->update($userId, [
            'nama'                => $nama,
            'target_jlpt'         => $validJlpt,
            'target_menit_harian' => $targetMinutes,
        ]);

        session()->set('user_name', $nama);

        return redirect()->to(site_url('profil'))->with('success', 'Pengaturan profil dan target belajar berhasil disimpan!');
    }
}
