<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulasi Kaiwa &amp; Mensetsu — Nihongo Manabu</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'kaiwa', 'glyph' => '話']) ?>

<main class="shell module-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Roleplay Interaktif</p>
            <h1>Simulasi Kaiwa &amp; Mensetsu</h1>
            <p>Latih percakapan harian dan wawancara kerja (Keigo vs Teineigo vs Kasual) dengan audio ja-JP dan evaluasi kesopanan.</p>
        </div>
    </section>

    <div class="filter-bar" aria-label="Kategori skenario kaiwa">
        <a class="filter-button <?= $activeCategory === null ? 'active' : '' ?>" href="<?= site_url('kaiwa') ?>">Semua (<?= count($scenarios) ?>)</a>
        <a class="filter-button <?= $activeCategory === 'mensetsu' ? 'active' : '' ?>" href="<?= site_url('kaiwa?kategori=mensetsu') ?>">Wawancara Kerja (Mensetsu)</a>
        <a class="filter-button <?= $activeCategory === 'harian' ? 'active' : '' ?>" href="<?= site_url('kaiwa?kategori=harian') ?>">Percakapan Harian</a>
    </div>

    <div class="jlpt-module-grid">
        <?php foreach ($scenarios as $sc): ?>
            <a class="jlpt-module-card <?= $sc['kategori'] === 'mensetsu' ? 'official' : '' ?>" href="<?= site_url('kaiwa/' . rawurlencode($sc['slug'])) ?>">
                <div class="jlpt-module-top">
                    <span class="jlpt-module-icon"><?= $sc['kategori'] === 'mensetsu' ? '面' : '話' ?></span>
                    <div class="vocab-head" style="margin:0;">
                        <span class="badge-category"><?= esc($sc['level']) ?></span>
                        <span class="romaji-pill"><?= count($sc['turns']) ?> giliran</span>
                    </div>
                </div>
                <div>
                    <h3><?= esc($sc['judul']) ?></h3>
                    <p><?= esc($sc['deskripsi']) ?></p>
                </div>
                <span style="color:var(--red-dark); font-weight:800; font-size:.9rem;">Mulai Simulasi →</span>
            </a>
        <?php endforeach; ?>
    </div>
</main>
</body>
</html>
