<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Flashcard Kosakata — Nihongo Manabu</title>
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
<main class="shell module-page flashcard-page">
    <section class="page-heading">
        <div><p class="eyebrow">Latihan Mandiri</p><h1>Kartu Kilat</h1></div>
        <a class="back-link" href="<?= site_url('kosakata') ?>">Kembali ke daftar</a>
    </section>
    <div class="flashcard" id="flashcard" role="button" tabindex="0" aria-label="Balik kartu kosakata">
        <div class="flashcard-inner">
            <div class="flashcard-face flashcard-front"><span id="flashFront">—</span></div>
            <div class="flashcard-face flashcard-back">
                <strong id="flashRomaji">—</strong><span id="flashMeaning">—</span>
            </div>
        </div>
    </div>
    <div class="flashcard-controls">
        <button class="button secondary" id="flashPrev" type="button">← Sebelumnya</button>
        <span id="flashCount">1 / 1</span>
        <button class="button primary" id="flashNext" type="button">Berikutnya →</button>
    </div>
</main>
<script>
window.vocabCards = <?= json_encode(array_map(static fn(array $item): array => [
    'word' => $item['kata'], 'romaji' => $item['romaji'], 'meaning' => $item['arti'],
], $items), JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= base_url('assets/js/modules.js') ?>"></script>
</body>
</html>
