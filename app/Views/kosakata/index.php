<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kosakata — Nihongo Manabu</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark">語</span><span>Nihongo Manabu</span></a>
    <nav class="nav" aria-label="Navigasi utama">
        <a href="<?= site_url('/') ?>">Beranda</a><a href="<?= site_url('hiragana') ?>">Hiragana</a><a href="<?= site_url('katakana') ?>">Katakana</a>
        <a href="<?= site_url('kanji') ?>">Kanji</a><a class="active" href="<?= site_url('kosakata') ?>">Kosakata</a><a href="<?= site_url('partikel') ?>">Partikel</a>
    </nav>
</header>
<main class="shell module-page">
    <section class="page-heading">
        <div><p class="eyebrow">Tango Sehari-hari</p><h1>Kosakata</h1><p>Kata praktis untuk percakapan dan persiapan mensetsu.</p></div>
        <a class="button secondary" href="<?= site_url('kosakata/flashcard') ?>">Mode Kartu Kilat</a>
    </section>
    <div class="filter-bar" aria-label="Kategori kosakata">
        <a class="filter-button <?= $activeCategory === null ? 'active' : '' ?>" href="<?= site_url('kosakata') ?>">Semua</a>
        <?php foreach ($categories as $category): ?>
            <a class="filter-button <?= $activeCategory === $category ? 'active' : '' ?>" href="<?= site_url('kosakata/kategori/' . rawurlencode($category)) ?>"><?= esc($category) ?></a>
        <?php endforeach; ?>
    </div>
    <section class="vocab-list" aria-label="Daftar kosakata">
        <?php foreach ($items as $item): ?>
            <article class="vocab-row">
                <div><strong><?= esc($item['kata']) ?></strong><small><?= esc($item['contoh_kalimat'] ?: '') ?></small></div>
                <div><span class="romaji"><?= esc($item['romaji']) ?></span><span><?= esc($item['arti']) ?></span></div>
                <button class="memory-button" type="button" data-word="<?= esc($item['kata']) ?>" aria-label="Tandai kata hafal">☆</button>
            </article>
        <?php endforeach; ?>
    </section>
</main>
<script src="<?= base_url('assets/js/modules.js') ?>"></script>
</body>
</html>
