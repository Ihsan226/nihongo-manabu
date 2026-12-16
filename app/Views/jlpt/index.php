<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pusat Persiapan JLPT <?= esc($level) ?> — Nihongo Manabu</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'jlpt', 'glyph' => '試']) ?>

<main class="shell module-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Japanese-Language Proficiency Test</p>
            <h1>Pusat Persiapan JLPT</h1>
            <p>Pilih level N5 hingga N1 untuk berlatih Kosakata, Tata Bahasa, Membaca, Menyimak, hingga Ujian Resmi ber-timer.</p>
        </div>
        <a class="button secondary" href="<?= site_url('jlpt/bank-salah') ?>">
            Bank Jawaban Salah (<?= esc($mistakeCount) ?>)
        </a>
    </section>

    <div class="jlpt-level-bar" aria-label="Pilih Level JLPT">
        <?php foreach ($levels as $lvl): ?>
            <a class="jlpt-level-tab <?= $lvl === $level ? 'active' : '' ?>" href="<?= site_url('jlpt?level=' . $lvl) ?>">
                <?= esc($lvl) ?>
                <small><?= $lvl === 'N5' ? 'Pemula' : ($lvl === 'N4' ? 'Dasar' : ($lvl === 'N3' ? 'Menengah' : ($lvl === 'N2' ? 'Bisnis' : 'Mahir'))) ?></small>
            </a>
        <?php endforeach; ?>
    </div>

    <section class="jlpt-rules-banner">
        <div>
            <p class="eyebrow">Standar Resmi JLPT <?= esc($level) ?></p>
            <strong><?= esc($rules['desc']) ?></strong>
            <div class="jlpt-rules-tags">
                <?php foreach ($rules['sections'] as $sec): ?>
                    <span class="badge-category"><?= esc($sec) ?></span>
                <?php endforeach; ?>
                <span class="romaji-pill">Ambang Lulus: <?= esc($rules['pass_total']) ?> / 180</span>
            </div>
        </div>
        <a class="button primary" href="<?= site_url('jlpt/' . $level . '/ujian') ?>">Mulai Simulasi Standar Resmi <?= esc($level) ?></a>
    </section>

    <section class="jlpt-module-grid" aria-label="7 Modul Persiapan JLPT <?= esc($level) ?>">
        <a class="jlpt-module-card" href="<?= site_url('jlpt/' . $level . '/kosakata') ?>">
            <div class="jlpt-module-top">
                <span class="jlpt-module-icon">語</span>
                <span class="badge-category"><?= esc($stats['kosakata']) ?> kata · <?= esc($stats['kanji']) ?> kanji</span>
            </div>
            <div>
                <h3>1. Kosakata (Moji・Goi)</h3>
                <p>Daftar kosakata &amp; kanji standar <?= esc($level) ?> (hasil sinkronisasi API + lokal) lengkap dengan audio.</p>
            </div>
        </a>

        <a class="jlpt-module-card" href="<?= site_url('jlpt/' . $level . '/bunpou') ?>">
            <div class="jlpt-module-top">
                <span class="jlpt-module-icon">文</span>
                <span class="badge-category"><?= esc($stats['bunpou']) ?> pola</span>
            </div>
            <div>
                <h3>2. Tata Bahasa (Bunpou)</h3>
                <p>Pola kalimat (bunkei) <?= esc($level) ?>, rumus pembentukan, makna, dan contoh kalimat lengkap.</p>
            </div>
        </a>

        <a class="jlpt-module-card" href="<?= site_url('jlpt/' . $level . '/dokkai') ?>">
            <div class="jlpt-module-top">
                <span class="jlpt-module-icon">読</span>
                <span class="badge-category"><?= esc($stats['dokkai']) ?> wacana</span>
            </div>
            <div>
                <h3>3. Membaca (Dokkai)</h3>
                <p>Wacana bacaan <?= esc($level) ?> dengan terjemahan tersembunyi, kosakata sulit, dan kuis pemahaman.</p>
            </div>
        </a>

        <a class="jlpt-module-card" href="<?= site_url('jlpt/' . $level . '/choukai') ?>">
            <div class="jlpt-module-top">
                <span class="jlpt-module-icon">聴</span>
                <span class="badge-category"><?= esc($stats['choukai']) ?> audio</span>
            </div>
            <div>
                <h3>4. Menyimak (Choukai)</h3>
                <p>Latihan audio Web Speech API (0.8x / 1.0x) dengan transkrip tersembunyi yang terbuka setelah menjawab.</p>
            </div>
        </a>

        <a class="jlpt-module-card" href="<?= site_url('jlpt/' . $level . '/simulasi?menit=15') ?>">
            <div class="jlpt-module-top">
                <span class="jlpt-module-icon">練</span>
                <span class="badge-category"><?= esc($stats['soal']) ?> soal · Santai</span>
            </div>
            <div>
                <h3>5. Simulasi Ujian (Latihan Santai)</h3>
                <p>Latihan campuran 15 soal tanpa kamera/GPS, boleh jeda, cocok untuk pemanasan.</p>
            </div>
        </a>

        <a class="jlpt-module-card official" href="<?= site_url('jlpt/' . $level . '/ujian') ?>">
            <div class="jlpt-module-top">
                <span class="jlpt-module-icon">試</span>
                <span class="romaji-pill">Proctored · <?= esc($rules['total_minutes']) ?> mnt</span>
            </div>
            <div>
                <h3>6. Simulasi Standar Resmi (Proctored Mock Exam)</h3>
                <p>Simulasi berformat resmi 3 sesi bertahap dengan Kamera + GPS + Fullscreen dan Scaled Score 0–180.</p>
            </div>
        </a>

        <a class="jlpt-module-card" href="<?= site_url('jlpt/bank-salah?level=' . $level) ?>">
            <div class="jlpt-module-top">
                <span class="jlpt-module-icon">復</span>
                <span class="badge-category"><?= esc($mistakeCount) ?> belum dikuasai</span>
            </div>
            <div>
                <h3>7. Bank Jawaban Salah</h3>
                <p>Review semua soal yang pernah salah, baca pembahasan, dan latih ulang hingga benar.</p>
            </div>
        </a>
    </section>

    <section class="jlpt-item-card">
        <h2 style="margin-top:0;">Riwayat Simulasi &amp; Ujian Terakhir</h2>
        <?php if ($recent === []): ?>
            <p style="color:var(--muted); margin:6px 0 0;">Belum ada riwayat simulasi ujian. Mulai Simulasi atau Ujian Resmi di atas untuk melihat evaluasi skor Anda.</p>
        <?php else: ?>
            <div class="vocab-list">
                <?php foreach ($recent as $r): ?>
                    <div class="vocab-row" style="min-height:64px;">
                        <div>
                            <strong>JLPT <?= esc($r['level']) ?> (<?= esc(ucfirst($r['mode'])) ?>)</strong>
                            <small><?= esc($r['created_at']) ?></small>
                        </div>
                        <div>
                            <span class="romaji"><?= esc($r['skor_total']) ?> / 180</span>
                            <?php if (str_contains((string) ($r['status'] ?? ''), 'DISKUALIFIKASI')): ?>
                                <span style="color:#C84337; font-weight:700;">⛔ DISKUALIFIKASI</span>
                            <?php else: ?>
                                <span><?= $r['lulus'] ? '✅ LULUS' : '❌ BELUM LULUS' ?></span>
                            <?php endif; ?>
                        </div>
                        <a class="button secondary" href="<?= site_url('jlpt/evaluasi/' . $r['id']) ?>">Evaluasi</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
