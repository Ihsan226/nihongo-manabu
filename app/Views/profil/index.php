<?php
$xp = (int) ($user['total_xp'] ?? 0);
$levelUser = (int) ($user['level_user'] ?? 1);
$xpInLevel = $xp % 100;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil &amp; Statistik — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css')?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?> ?>">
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
            <h2 style="margin-top:0;">Edit Profil &amp; Target Belajar</h2>
            <?php
            $avatarUrl = !empty($user['avatar']) ? base_url($user['avatar']) : '';
            $initial = mb_strtoupper(mb_substr((string) ($user['nama'] ?? 'U'), 0, 1));
            $currentGoal = (string) ($user['target_goal'] ?? 'Ujian JLPT');
            $currentTarget = (string) ($user['jlpt_target'] ?? ($user['target_jlpt'] ?? 'N5'));
            $goalOptions = ['Kerja SSW', 'Engineer / Tokutei', 'Studi / Beasiswa', 'Ujian JLPT', 'Hobi / Umum'];
            ?>
            <form method="post" action="<?= site_url('profil/update') ?>" enctype="multipart/form-data" style="display:grid; gap:12px;">
                <?= csrf_field() ?>

                <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap; padding:10px; border:1px solid var(--line); border-radius:12px;">
                    <?php if ($avatarUrl !== ''): ?>
                        <img id="avatarPreviewImg" src="<?= esc($avatarUrl) ?>" alt="Foto Profil" style="width:64px; height:64px; border-radius:999px; object-fit:cover; border:2px solid var(--red);">
                    <?php else: ?>
                        <div id="avatarPreviewInitial" style="width:64px; height:64px; border-radius:999px; background:var(--red); color:#fff; display:grid; place-items:center; font-size:1.5rem; font-weight:800;"><?= esc($initial) ?></div>
                        <img id="avatarPreviewImg" src="" alt="Preview Foto" hidden style="width:64px; height:64px; border-radius:999px; object-fit:cover; border:2px solid var(--red);">
                    <?php endif; ?>
                    <div style="display:grid; gap:4px; min-width:0; flex:1;">
                        <strong style="font-size:.9rem;">Foto Profil</strong>
                        <input type="file" name="avatar" id="avatarFileInput" accept="image/jpeg,image/png,image/webp" style="font-size:.82rem; max-width:100%;">
                        <small style="color:var(--muted); font-size:.75rem;">JPG, PNG, atau WEBP (maks. 2MB).</small>
                    </div>
                </div>

                <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                    Nama Lengkap
                    <input type="text" name="nama" value="<?= esc(old('nama', $user['nama'])) ?>" required class="vocab-search">
                </label>

                <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                    Email
                    <input type="email" name="email" value="<?= esc(old('email', $user['email'])) ?>" required class="vocab-search">
                </label>

                <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                    No. HP / WhatsApp
                    <input type="text" name="phone" value="<?= esc(old('phone', $user['phone'] ?? '')) ?>" placeholder="Contoh: 081234567890" class="vocab-search">
                </label>

                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px, 1fr)); gap:10px;">
                    <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                        Tujuan Belajar
                        <select name="target_goal" class="vocab-search">
                            <?php foreach ($goalOptions as $gOpt): ?>
                                <option value="<?= esc($gOpt) ?>" <?= $currentGoal === $gOpt ? 'selected' : '' ?>><?= esc($gOpt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                        Target Level
                        <select name="jlpt_target" class="vocab-search">
                            <?php foreach (['N5', 'N4', 'N3', 'N2', 'N1', 'JFT'] as $lvl): ?>
                                <option value="<?= $lvl ?>" <?= $currentTarget === $lvl ? 'selected' : '' ?>><?= $lvl ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>

                <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                    Target Menit Belajar Harian
                    <input type="number" name="target_menit_harian" min="5" max="180" value="<?= esc(old('target_menit_harian', $user['target_menit_harian'])) ?>" required class="vocab-search">
                </label>

                <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                    Bio / Catatan Singkat (Opsional)
                    <textarea name="bio" rows="2" class="analyzer-textarea" style="font-size:.9rem;" placeholder="Ceritakan target atau latar belakang belajar Anda..."><?= esc(old('bio', $user['bio'] ?? '')) ?></textarea>
                </label>

                <details style="padding:10px 12px; border:1px solid var(--line); border-radius:10px;">
                    <summary style="cursor:pointer; font-weight:800; font-size:.88rem;">🔒 Ubah Password (Opsional)</summary>
                    <div style="display:grid; gap:10px; margin-top:10px;">
                        <label style="display:grid; gap:4px; font-weight:700; font-size:.85rem;">
                            Password Baru (min. 6 karakter)
                            <input type="password" name="new_password" autocomplete="new-password" class="vocab-search">
                        </label>
                        <label style="display:grid; gap:4px; font-weight:700; font-size:.85rem;">
                            Konfirmasi Password Baru
                            <input type="password" name="confirm_password" autocomplete="new-password" class="vocab-search">
                        </label>
                    </div>
                </details>

                <button type="submit" class="button primary">Simpan Perubahan Profil</button>
            </form>
            <script>
                document.getElementById('avatarFileInput')?.addEventListener('change', function (e) {
                    const file = e.target.files?.[0];
                    if (!file) return;
                    const img = document.getElementById('avatarPreviewImg');
                    const init = document.getElementById('avatarPreviewInitial');
                    if (img) {
                        img.src = URL.createObjectURL(file);
                        img.hidden = false;
                    }
                    if (init) init.hidden = true;
                });
            </script>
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
