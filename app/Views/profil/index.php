<?php
$xp = (int) ($user['total_xp'] ?? 0);
$levelUser = (int) ($user['level_user'] ?? 1);
$xpInLevel = $xp % 100;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil &amp; Statistik — Nihongo Manabu</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'profil', 'glyph' => 'あ']) ?>

<main class="shell module-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Profil &amp; Progres Akun</p>
            <h1><?= esc($user['nama']) ?></h1>
            <p><?= esc($user['email']) ?> · Target JLPT: <strong><?= esc($user['target_jlpt']) ?></strong></p>
        </div>
        <span class="progress-chip">Level <?= esc($levelUser) ?> · <?= esc($xp) ?> XP</span>
    </section>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="mistake-good" style="margin-bottom:16px;"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="mistake-bad" style="margin-bottom:16px;"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <section class="stats" aria-label="Ringkasan Akun">
        <article class="stat-card">
            <span class="stat-label">Level &amp; XP</span>
            <strong>Lv. <?= esc($levelUser) ?></strong>
            <small><?= esc($xpInLevel) ?> / 100 XP menuju Level <?= esc($levelUser + 1) ?></small>
            <div class="progress-track"><div class="progress-fill" style="width:<?= esc($xpInLevel) ?>%;"></div></div>
        </article>
        <article class="stat-card">
            <span class="stat-label">Kartu SRS Diulas</span>
            <strong><?= esc($srsReviewedCount) ?></strong>
            <small>total kartu tersimpan di akun Anda</small>
        </article>
        <article class="stat-card accent">
            <span class="stat-label">Daily Streak</span>
            <strong>🔥 <?= esc($streak['current_streak'] ?? 0) ?> Hari</strong>
            <small>Hari ini: <?= esc($streak['today_minutes'] ?? 0) ?> / <?= esc($user['target_menit_harian']) ?> menit</small>
        </article>
    </section>

    <section class="streak-grid" style="margin-bottom:24px;">
        <article class="jlpt-item-card">
            <h2 style="margin-top:0;">Pengaturan Target Belajar</h2>
            <form method="post" action="<?= site_url('profil/update') ?>" style="display:grid; gap:12px;">
                <?= csrf_field() ?>
                <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                    Nama Lengkap
                    <input type="text" name="nama" value="<?= esc($user['nama']) ?>" required class="vocab-search">
                </label>
                <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                    Target Level JLPT
                    <select name="target_jlpt" class="vocab-search">
                        <?php foreach (['N5', 'N4', 'N3', 'N2', 'N1'] as $lvl): ?>
                            <option value="<?= $lvl ?>" <?= $user['target_jlpt'] === $lvl ? 'selected' : '' ?>><?= $lvl ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                    Target Menit Belajar Harian
                    <input type="number" name="target_menit_harian" min="5" max="180" value="<?= esc($user['target_menit_harian']) ?>" required class="vocab-search">
                </label>
                <button type="submit" class="button primary">Simpan Pengaturan</button>
            </form>
        </article>

        <article class="jlpt-item-card">
            <h2 style="margin-top:0;">Aktivitas 7 Hari Terakhir (Menit)</h2>
            <canvas id="activityChart" height="190"></canvas>
        </article>
    </section>

    <section class="jlpt-item-card" style="margin-bottom:24px;">
        <h2 style="margin-top:0;">Perkembangan Skor Simulasi JLPT (0–180)</h2>
        <?php if ($examChartScores === []): ?>
            <p style="color:var(--muted);">Belum ada riwayat simulasi JLPT pada akun ini. <a href="<?= site_url('jlpt') ?>" style="color:var(--red-dark); font-weight:800;">Mulai Simulasi JLPT →</a></p>
        <?php else: ?>
            <canvas id="jlptChart" height="100"></canvas>
        <?php endif; ?>
    </section>

    <section class="jlpt-item-card">
        <h2 style="margin-top:0;">Galeri Lencana (Achievements)</h2>
        <div class="badge-gallery">
            <?php foreach ($badges as $b): ?>
                <div class="badge-card <?= $b['unlocked'] ? 'unlocked' : 'locked' ?>">
                    <span class="badge-icon"><?= esc($b['icon']) ?></span>
                    <div>
                        <strong><?= esc($b['name']) ?></strong>
                        <p><?= esc($b['desc']) ?></p>
                        <?php if ($b['unlocked']): ?>
                            <small class="badge-date">✓ Diraih: <?= esc(substr((string) $b['unlocked_at'], 0, 10)) ?></small>
                        <?php else: ?>
                            <small class="badge-date">🔒 Belum terbuka</small>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    if (typeof window.Chart === 'undefined') return;

    const actCtx = document.getElementById('activityChart');
    if (actCtx) {
        new Chart(actCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($activityLabels) ?>,
                datasets: [{
                    label: 'Menit Belajar',
                    data: <?= json_encode($activityMinutes) ?>,
                    backgroundColor: '#C84337',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    const jlptCtx = document.getElementById('jlptChart');
    if (jlptCtx) {
        new Chart(jlptCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($examChartLabels) ?>,
                datasets: [{
                    label: 'Skor JLPT (0-180)',
                    data: <?= json_encode($examChartScores) ?>,
                    borderColor: '#102039',
                    backgroundColor: 'rgba(16,32,57,0.1)',
                    fill: true,
                    tension: 0.3,
                }]
            },
            options: {
                responsive: true,
                scales: { y: { min: 0, max: 180 } }
            }
        });
    }
}());
</script>
</body>
</html>
