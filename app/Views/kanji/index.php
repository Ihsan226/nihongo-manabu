<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kanji Dasar — Nihongo Manabu</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark">日</span><span>Nihongo Manabu</span></a>
    <nav class="nav" aria-label="Navigasi utama">
        <a href="<?= site_url('/') ?>">Beranda</a><a href="<?= site_url('hiragana') ?>">Hiragana</a><a href="<?= site_url('katakana') ?>">Katakana</a>
        <a class="active" href="<?= site_url('kanji') ?>">Kanji</a><a href="<?= site_url('kosakata') ?>">Kosakata</a><a href="<?= site_url('partikel') ?>">Partikel</a>
    </nav>
</header>
<main class="shell module-page">
    <section class="page-heading">
        <div><p class="eyebrow">Kanji Dasar JLPT N5</p><h1>Kanji</h1><p>Pilih karakter untuk melihat arti, cara baca, dan contoh kata.</p></div>
    </section>
    <div class="filter-bar" aria-label="Filter kategori">
        <button class="filter-button active" type="button" data-category="all">Semua</button>
        <?php foreach ($categories as $category): ?>
            <button class="filter-button" type="button" data-category="<?= esc($category) ?>"><?= esc($category) ?></button>
        <?php endforeach; ?>
    </div>
    <section class="kanji-grid" aria-label="Daftar kanji">
        <?php foreach ($kanji as $item): ?>
            <?php $category = $item['category'] ?? 'Kanji Dasar'; ?>
            <a class="kanji-card" href="<?= site_url('kanji/' . $item['id']) ?>" data-category="<?= esc($category) ?>">
                <span class="kanji-character"><?= esc($item['karakter']) ?></span>
                <strong><?= esc($item['arti']) ?></strong>
                <small><?= esc($item['bacaan_on'] ?: '—') ?> · <?= esc($item['bacaan_kun'] ?: '—') ?></small>
            </a>
        <?php endforeach; ?>
    </section>
</main>
<script src="<?= base_url('assets/js/modules.js') ?>"></script>
</body>
</html>
