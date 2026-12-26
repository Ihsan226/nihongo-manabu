<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261226' ?>">
</head>
<body>
    <?= view('partials/navbar', ['active' => 'home', 'glyph' => 'あ']) ?>

    <main class="home-container dashboard">
        <?php if ($proctorAlert = session()->getFlashdata('proctor_alert')): ?>
            <div style="background:#fef2f2; border:1px solid #C84337; color:#991b1b; padding:14px 18px; border-radius:12px; margin-bottom:18px; font-weight:600;">
                ⛔ <?= esc($proctorAlert) ?>
            </div>
        <?php endif; ?>
        <?php
        $totalDue = (int) ($dueCounts['total'] ?? 0);
        $todayMinutes = (int) ($streak['today_minutes'] ?? 0);
        $targetMinutes = (int) ($streak['target_minutes'] ?? 15);
        $targetPct = min(100, (int) round(($todayMinutes / max(1, $targetMinutes)) * 100));
        ?>
        <section class="srs-banner" aria-label="Ulasan SRS Hari Ini">
            <script>
                try {
                    if (window.AndroidNotify && typeof window.AndroidNotify.setDueSrsCount === 'function') {
                        window.AndroidNotify.setDueSrsCount(<?= (int) $totalDue ?>);
                    }
                } catch (_) {}
            </script>
            <div>
                <span class="eyebrow" style="margin-bottom:4px;">Spaced Repetition System (SRS)</span>
                <strong>🔔 Ulasan Hari Ini: <?= esc($totalDue) ?> Kartu Jatuh Tempo</strong>
                <small style="display:block; color:var(--muted); margin-top:4px;">
                    Hiragana: <?= esc($dueCounts['hiragana'] ?? 0) ?> ·
                    Katakana: <?= esc($dueCounts['katakana'] ?? 0) ?> ·
                    Kanji: <?= esc($dueCounts['kanji'] ?? 0) ?> ·
                    Kosakata: <?= esc($dueCounts['kosakata'] ?? 0) ?>
                </small>
            </div>
            <div class="hero-actions" style="margin-top:0;">
                <a class="button secondary" href="<?= site_url('hiragana') ?>">Ulas Hiragana</a>
                <a class="button secondary" href="<?= site_url('kanji') ?>">Ulas Kanji</a>
                <a class="button primary" href="<?= site_url('kosakata') ?>">Ulas Kosakata</a>
            </div>
        </section>

        <?php
        $jlptDrillLevel = $jlptDailyPractice['level_or_sector'] ?? 'N5';
        $sswDrillSector = $sswDailyPractice['level_or_sector'] ?? 'jft_basic';
        ?>
        <section class="streak-grid" aria-label="Latihan Harian JLPT dan SSW">
            <article class="jlpt-item-card">
                <p class="eyebrow">Daily Drill · JLPT <?= esc($jlptDrillLevel) ?></p>
                <strong><?= $jlptDailyPractice !== null ? 'Skor hari ini: ' . esc($jlptDailyPractice['score']) . ' / ' . esc($jlptDailyPractice['total_questions']) : '10 soal campuran · ~5 menit' ?></strong>
                <p><a class="button secondary" href="<?= site_url('jlpt/latihan-harian?level=' . rawurlencode($jlptDrillLevel) . ($jlptDailyPractice !== null ? '&ulang=1' : '')) ?>"><?= $jlptDailyPractice !== null ? 'Kerjakan Lagi' : 'Mulai Latihan Harian' ?></a></p>
            </article>
            <article class="jlpt-item-card">
                <p class="eyebrow">Daily Drill · SSW <?= esc(strtoupper(str_replace('_', ' ', $sswDrillSector))) ?></p>
                <strong><?= $sswDailyPractice !== null ? 'Skor hari ini: ' . esc($sswDailyPractice['score']) . ' / ' . esc($sswDailyPractice['total_questions']) : '10 soal campuran · ~5 menit' ?></strong>
                <p><a class="button secondary" href="<?= site_url('ssw/latihan-harian?sektor=' . rawurlencode($sswDrillSector) . ($sswDailyPractice !== null ? '&ulang=1' : '')) ?>"><?= $sswDailyPractice !== null ? 'Kerjakan Lagi' : 'Mulai Latihan Harian' ?></a></p>
            </article>
        </section>

        <section class="streak-grid" aria-label="Daily Streak & Kesiapan JLPT">
            <article class="jlpt-item-card">
                <div class="vocab-head" style="justify-content:space-between;">
                    <div>
                        <span class="eyebrow" style="margin:0;">Daily Streak</span>
                        <h2 style="margin:4px 0 0; font-size:1.8rem;">🔥 <?= esc($streak['current_streak'] ?? 0) ?> Hari Beruntun</h2>
                    </div>
                    <span class="romaji-pill"><?= esc($streak['today_reviews'] ?? 0) ?> ulasan hari ini</span>
                </div>
                <div class="week-dots" aria-label="Aktivitas minggu ini">
                    <?php foreach (($streak['week_days'] ?? []) as $day): ?>
                        <button type="button"
                                class="week-day <?= $day['active'] ? 'active' : '' ?> <?= $day['is_today'] ? 'today' : '' ?>"
                                data-date="<?= esc($day['date']) ?>"
                                data-label="<?= esc($day['label']) ?>"
                                data-mins="<?= esc($day['minutes'] ?? 0) ?>"
                                data-revs="<?= esc($day['reviews'] ?? 0) ?>"
                                title="<?= esc($day['label']) ?> (<?= esc($day['date']) ?>): <?= esc($day['minutes'] ?? 0) ?> mnt, <?= esc($day['reviews'] ?? 0) ?> ulasan">
                            <span><?= esc($day['label']) ?></span>
                            <i><?= $day['active'] ? '✓' : '·' ?></i>
                        </button>
                    <?php endforeach; ?>
                </div>
                <small id="streakDayDetail" style="display:block; margin-top:8px; color:var(--muted); font-weight:700;">
                    Ketuk salah satu hari untuk melihat detail menit &amp; ulasan.
                </small>
                <div style="margin-top:14px;">
                    <div class="vocab-head" style="justify-content:space-between; font-size:.84rem;">
                        <strong>Target Harian (10–15 Menit)</strong>
                        <span><?= esc($todayMinutes) ?> / <?= esc($targetMinutes) ?> menit (<?= esc($targetPct) ?>%)</span>
                    </div>
                    <div class="progress-track"><div class="progress-fill" style="width:<?= esc($targetPct) ?>%;"></div></div>
                </div>
            </article>

            <article class="jlpt-item-card">
                <div class="vocab-head" style="justify-content:space-between;">
                    <div>
                        <span class="eyebrow" style="margin:0;">Kesiapan Ujian</span>
                        <h2 style="margin:4px 0 0; font-size:1.35rem;">Grafik Kesiapan JLPT (N5–N1)</h2>
                    </div>
                    <a class="button secondary" href="<?= site_url('jlpt') ?>" style="min-height:36px; padding:6px 12px; font-size:.84rem;">Buka Hub JLPT</a>
                </div>
                <div class="readiness-list">
                    <?php foreach (($jlptReadiness ?? []) as $lvl => $r): ?>
                        <a class="readiness-row readiness-row-link" href="<?= site_url('jlpt?level=' . $lvl) ?>">
                            <span class="readiness-lvl"><?= esc($lvl) ?></span>
                            <div class="progress-track"><div class="progress-fill" data-target-width="<?= esc($r['percent']) ?>" style="width:0%;"></div></div>
                            <span class="readiness-pct">
                                <?= esc($r['percent']) ?>%
                                <?= $r['exam_avg'] !== null ? '· Avg ' . esc($r['exam_avg']) . '/180' : '' ?>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </article>
        </section>

        <section class="jlpt-item-card" style="margin-bottom:18px;" aria-label="Misi Harian & XP">
            <div class="vocab-head" style="justify-content:space-between; margin-bottom:12px;">
                <div>
                    <span class="eyebrow" style="margin:0;">Gamifikasi &amp; Misi Harian</span>
                    <h2 style="margin:4px 0 0; font-size:1.35rem;" id="userXpBadge">
                        <?php if (!empty($currentUser)): ?>
                            Level <?= esc($currentUser['level_user']) ?> · <?= esc($currentUser['total_xp']) ?> XP
                        <?php else: ?>
                            3 Misi Harian Hari Ini <small style="font-size:.82rem; color:var(--muted); font-weight:700;">(<a href="<?= site_url('login') ?>" style="color:var(--red-dark);">Masuk</a> untuk simpan XP &amp; Lencana)</small>
                        <?php endif; ?>
                    </h2>
                </div>
                <?php if (!empty($currentUser)): ?>
                    <a class="button secondary" href="<?= site_url('profil') ?>" style="min-height:36px; padding:6px 12px; font-size:.84rem;">Profil &amp; Lencana</a>
                <?php endif; ?>
            </div>
            <div class="quest-grid">
                <?php foreach (($dailyQuests ?? []) as $q): ?>
                    <?php
                    $done = (int) $q['current_count'] >= (int) $q['target_count'];
                    $claimed = (int) $q['claimed'] === 1;
                    $qPct = min(100, (int) round(((int) $q['current_count'] / max(1, (int) $q['target_count'])) * 100));
                    ?>
                    <div class="jlpt-item-card" style="background:#fbfcfa;">
                        <div class="vocab-head" style="justify-content:space-between;">
                            <strong style="font-size:.92rem;"><?= esc($q['title']) ?></strong>
                            <span class="romaji-pill">+<?= esc($q['reward_xp']) ?> XP</span>
                        </div>
                        <small style="color:var(--muted); font-weight:700;"><?= esc($q['current_count']) ?> / <?= esc($q['target_count']) ?></small>
                        <div class="progress-track" style="margin-bottom:10px;"><div class="progress-fill" style="width:<?= esc($qPct) ?>%;"></div></div>
                        <?php if ($claimed): ?>
                            <span class="badge-category" style="background:#dcfce7; color:#166534;">✓ Sudah Diklaim</span>
                        <?php elseif ($done): ?>
                            <button type="button" class="button primary claim-quest-btn" data-quest-id="<?= esc($q['id']) ?>" style="min-height:34px; padding:4px 12px; font-size:.82rem;">Klaim +<?= esc($q['reward_xp']) ?> XP</button>
                        <?php else: ?>
                            <span class="badge-category">Dalam Progres</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="streak-grid" aria-label="Leaderboard Mingguan dan Lencana">
            <article class="jlpt-item-card">
                <div class="vocab-head" style="justify-content:space-between; margin-bottom:10px;">
                    <div>
                        <span class="eyebrow" style="margin:0;">Komunitas</span>
                        <h2 style="margin:4px 0 0; font-size:1.25rem;">🏆 Weekly Leaderboard</h2>
                    </div>
                    <span class="badge-category">Top XP</span>
                </div>
                <?php if (empty($leaderboard)): ?>
                    <p style="color:var(--muted); margin:6px 0 0;">Belum ada data peserta di leaderboard.</p>
                <?php else: ?>
                    <div style="display:grid; gap:8px;">
                        <?php foreach ($leaderboard as $rank => $lb):
                            $isMe = !empty($currentUser) && (int) $currentUser['id'] === (int) $lb['id'];
                        ?>
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; padding:8px 10px; border-radius:10px; border:1px solid var(--line); background:<?= $isMe ? '#fff1ef' : '#fbfcfa' ?>;">
                                <div style="display:flex; align-items:center; gap:8px; min-width:0;">
                                    <span class="romaji-pill">#<?= $rank + 1 ?></span>
                                    <strong style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?= esc($lb['nama']) ?></strong>
                                    <small style="color:var(--muted);">Lv.<?= esc($lb['level_user']) ?></small>
                                </div>
                                <span style="font-weight:800; color:var(--red-dark); white-space:nowrap;"><?= esc($lb['total_xp']) ?> XP</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>

            <article class="jlpt-item-card">
                <div class="vocab-head" style="justify-content:space-between; margin-bottom:10px;">
                    <div>
                        <span class="eyebrow" style="margin:0;">Pencapaian</span>
                        <h2 style="margin:4px 0 0; font-size:1.25rem;">🎖️ Lencana Belajar</h2>
                    </div>
                    <a class="button secondary" href="<?= site_url('mistake-vault') ?>" style="min-height:34px; padding:4px 10px; font-size:.8rem;">Mistake Vault</a>
                </div>
                <?php if (empty($badges)): ?>
                    <p style="color:var(--muted); margin:6px 0 0;">Masuk akun untuk mengumpulkan lencana otomatis seperti <em>Langkah Pertama</em>, <em>Api 7 Hari</em>, <em>100 Kartu SRS</em>, dan <em>Penakluk JLPT</em>.</p>
                <?php else: ?>
                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(135px, 1fr)); gap:8px;">
                        <?php foreach ($badges as $b): ?>
                            <div style="padding:10px; border-radius:10px; border:1px solid var(--line); background:<?= $b['unlocked'] ? '#f0fdf4' : '#fbfcfa' ?>; opacity:<?= $b['unlocked'] ? '1' : '0.6' ?>;">
                                <div style="font-size:1.3rem;"><?= esc($b['icon']) ?></div>
                                <strong style="display:block; font-size:.84rem;"><?= esc($b['name']) ?></strong>
                                <small style="font-size:.72rem; color:var(--muted);"><?= $b['unlocked'] ? '✓ Terbuka' : 'Terkunci' ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        </section>

        <section class="hero">
            <p class="eyebrow">Latihan 10–15 menit</p>
            <h1>Belajar bahasa Jepang satu langkah sehari.</h1>
            <p>Pilih huruf dasar, baca romaji, dan tandai huruf yang sudah kamu kuasai.</p>
            <div class="hero-actions">
                <a class="button primary" href="<?= site_url('hiragana') ?>">Mulai Hiragana</a>
                <a class="button secondary" href="<?= site_url('katakana') ?>">Latih Katakana</a>
            </div>
        </section>

        <section class="stats stats-five" aria-label="Ringkasan belajar">
            <article class="stat-card">
                <span class="stat-label">Materi utama</span>
                <strong><?= esc($counts['hiragana'] ?? 104) ?></strong>
                <small>huruf hiragana lengkap</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">Lanjutan</span>
                <strong><?= esc($counts['katakana'] ?? 104) ?></strong>
                <small>huruf katakana lengkap</small>
            </article>
            <article class="stat-card accent">
                <span class="stat-label">Target</span>
                <strong>10–15</strong>
                <small>menit setiap hari</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">Kanji</span>
                <strong><?= esc($counts['kanji']) ?></strong>
                <small>karakter dasar tersedia</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">Kosakata</span>
                <strong><?= esc($counts['kosakata']) ?></strong>
                <small>kata praktis tersedia</small>
            </article>
        </section>

        <section class="lesson-list" aria-labelledby="next-title">
            <div>
                <p class="eyebrow">Lanjutkan belajar</p>
                <h2 id="next-title">Materi huruf dasar</h2>
            </div>
            <a class="lesson-card" href="<?= site_url('ssw') ?>">
                <span class="lesson-glyph">技</span>
                <span>
                    <strong>Ujian &amp; Persiapan SSW (Tokutei Ginou)</strong>
                    <small>
                        JFT-Basic (250) + 5 Sektor Keterampilan ·
                        <?= (int) ($sswSummary['total_attempts'] ?? 0) > 0
                            ? esc($sswSummary['passed_count']) . ' lulus dari ' . esc($sswSummary['total_attempts']) . ' ujian'
                            : 'Belum ada riwayat ujian SSW' ?>
                    </small>
                </span>
                <span class="lesson-arrow" aria-hidden="true">→</span>
            </a>
            <a class="lesson-card" href="<?= site_url('hiragana') ?>">
                <span class="lesson-glyph">あ</span>
                <span>
                    <strong>Hiragana</strong>
                    <small>Tabel 104 huruf (dasar, dakuten, yoon) dengan detail</small>
                </span>
                <span class="lesson-arrow" aria-hidden="true">→</span>
            </a>
            <a class="lesson-card" href="<?= site_url('katakana') ?>">
                <span class="lesson-glyph">ア</span>
                <span>
                    <strong>Katakana</strong>
                    <small>Huruf untuk kata serapan dan nama asing</small>
                </span>
                <span class="lesson-arrow" aria-hidden="true">→</span>
            </a>
            <a class="lesson-card" href="<?= site_url('kanji') ?>">
                <span class="lesson-glyph">日</span>
                <span>
                    <strong>Kanji Dasar</strong>
                    <small>Arti, Onyomi, Kunyomi, dan contoh kata</small>
                </span>
                <span class="lesson-arrow" aria-hidden="true">→</span>
            </a>
            <a class="lesson-card" href="<?= site_url('kosakata') ?>">
                <span class="lesson-glyph">語</span>
                <span>
                    <strong>Kosakata Sehari-hari</strong>
                    <small>Daftar tema dan latihan kartu kilat</small>
                </span>
                <span class="lesson-arrow" aria-hidden="true">→</span>
            </a>
            <a class="lesson-card" href="<?= site_url('partikel') ?>">
                <span class="lesson-glyph">は</span>
                <span>
                    <strong>Partikel Tata Bahasa</strong>
                    <small>Fungsi, pola kalimat, dan contoh</small>
                </span>
                <span class="lesson-arrow" aria-hidden="true">→</span>
            </a>
            <a class="lesson-card jlpt-highlight-card" href="<?= site_url('jlpt') ?>">
                <span class="lesson-glyph">試</span>
                <span>
                    <strong>Pusat Persiapan &amp; Simulasi JLPT (N5–N1)</strong>
                    <small>Moji-Goi, Bunpou, Dokkai, Choukai, Ujian Resmi ber-timer, Evaluasi &amp; Bank Salah</small>
                </span>
                <span class="lesson-arrow" aria-hidden="true">→</span>
            </a>
            <a class="lesson-card" href="<?= site_url('kaiwa') ?>">
                <span class="lesson-glyph">話</span>
                <span>
                    <strong>Simulasi Kaiwa &amp; Mensetsu</strong>
                    <small>Roleplay wawancara kerja (Keigo) &amp; percakapan harian dengan audio ja-JP</small>
                </span>
                <span class="lesson-arrow" aria-hidden="true">→</span>
            </a>
            <a class="lesson-card" href="<?= site_url('analyzer') ?>">
                <span class="lesson-glyph">析</span>
                <span>
                    <strong>Kamus Mini &amp; Pemecah Kalimat (Analyzer)</strong>
                    <small>Tempel kalimat Jepang untuk melihat Furigana, Romaji, warna jenis kata, dan arti</small>
                </span>
                <span class="lesson-arrow" aria-hidden="true">→</span>
            </a>
            <a class="lesson-card" href="<?= site_url('rirekisho') ?>">
                <span class="lesson-glyph">履</span>
                <span>
                    <strong>CV Jepang Builder (Rirekisho JIS)</strong>
                    <small>Buat CV standar resmi Jepang 2 halaman lengkap dengan foto 3×4 &amp; cetak PDF</small>
                </span>
                <span class="lesson-arrow" aria-hidden="true">→</span>
            </a>
        </section>
    </main>
    <div class="xp-toast" id="xpToast" hidden></div>

    <script>
        (function () {
            // Animasi progress bar saat halaman dimuat
            requestAnimationFrame(() => {
                document.querySelectorAll('.progress-fill[data-target-width]').forEach((bar) => {
                    bar.style.width = `${bar.dataset.targetWidth || 0}%`;
                });
            });

            // Interaksi tooltip detail 7 hari Daily Streak
            const streakDetail = document.getElementById('streakDayDetail');
            document.querySelectorAll('.week-day[data-date]').forEach((dayBtn) => {
                dayBtn.addEventListener('click', () => {
                    if (!streakDetail) return;
                    streakDetail.textContent = `${dayBtn.dataset.label} (${dayBtn.dataset.date}): ${dayBtn.dataset.mins} menit belajar · ${dayBtn.dataset.revs} ulasan SRS`;
                });
            });

            // Klaim misi harian via AJAX + update XP/Level & tampilkan toast
            const xpBadge = document.getElementById('userXpBadge');
            const toast = document.getElementById('xpToast');
            const showToast = (msg) => {
                if (!toast) return;
                toast.textContent = msg;
                toast.hidden = false;
                setTimeout(() => { toast.hidden = true; }, 3200);
            };

            document.querySelectorAll('.claim-quest-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    fetch(<?= json_encode(site_url('api/quests/claim')) ?>, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ quest_id: Number(btn.dataset.questId || 0) }),
                    })
                    .then((r) => r.json())
                    .then((res) => {
                        if (res && res.ok) {
                            btn.outerHTML = '<span class="badge-category" style="background:#dcfce7; color:#166534;">✓ Sudah Diklaim</span>';
                            if (res.user && xpBadge) {
                                xpBadge.textContent = `Level ${res.user.level_user} · ${res.user.total_xp} XP`;
                            }
                            showToast(`🎉 ${res.message || 'Bonus XP berhasil diklaim!'}`);
                        }
                    })
                    .catch(() => {});
                });
            });
        }());
    </script>
</body>
</html>
