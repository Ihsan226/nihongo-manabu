<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Partikel — Nihongo Manabu</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'partikel', 'glyph' => 'は']) ?>
<main class="shell module-page">
    <section class="page-heading">
        <div><p class="eyebrow">Joshi</p><h1>Partikel Bahasa Jepang</h1><p>Pahami fungsi partikel sebelum menyusun kalimat sendiri.</p></div>
    </section>
    <div class="level-filter-row" aria-label="Filter Level JLPT">
        <span class="level-label">Level JLPT:</span>
        <a class="level-pill <?= ($activeLevel ?? null) === null ? 'active' : '' ?>" href="<?= site_url('partikel') ?>">Semua</a>
        <?php foreach (($levels ?? ['N5','N4','N3','N2','N1']) as $lvl): ?>
            <a class="level-pill <?= ($activeLevel ?? null) === $lvl ? 'active' : '' ?>" href="<?= site_url('partikel?level=' . $lvl) ?>"><?= esc($lvl) ?></a>
        <?php endforeach; ?>
    </div>
    <section class="particle-grid">
        <?php foreach ($items as $item): ?>
            <a class="particle-card" href="<?= base_url('partikel/' . rawurlencode($item['romaji'])) ?>">
                <span class="particle-letter"><?= esc($item['partikel']) ?></span>
                <div><strong><?= esc($item['fungsi']) ?></strong><small><?= esc($item['romaji']) ?></small></div>
                <span class="lesson-arrow">→</span>
            </a>
        <?php endforeach; ?>
    </section>
</main>
</body>
</html>
