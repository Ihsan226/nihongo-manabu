<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Partikel — Nihongo Manabu</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark">は</span><span>Nihongo Manabu</span></a>
    <nav class="nav" aria-label="Navigasi utama">
        <a href="<?= site_url('/') ?>">Beranda</a><a href="<?= site_url('hiragana') ?>">Hiragana</a><a href="<?= site_url('katakana') ?>">Katakana</a>
        <a href="<?= site_url('kanji') ?>">Kanji</a><a href="<?= site_url('kosakata') ?>">Kosakata</a><a class="active" href="<?= site_url('partikel') ?>">Partikel</a>
    </nav>
</header>
<main class="shell module-page">
    <section class="page-heading">
        <div><p class="eyebrow">Joshi</p><h1>Partikel Bahasa Jepang</h1><p>Pahami fungsi partikel sebelum menyusun kalimat sendiri.</p></div>
    </section>
    <section class="particle-grid">
        <?php foreach ($items as $item): ?>
            <a class="particle-card" href="<?= site_url('partikel/' . rawurlencode($item['partikel'])) ?>">
                <span class="particle-letter"><?= esc($item['partikel']) ?></span>
                <div><strong><?= esc($item['fungsi']) ?></strong><small><?= esc($item['romaji']) ?></small></div>
                <span class="lesson-arrow">→</span>
            </a>
        <?php endforeach; ?>
    </section>
</main>
</body>
</html>
