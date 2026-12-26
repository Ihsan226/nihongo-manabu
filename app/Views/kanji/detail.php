<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($item['karakter']) ?> — Kanji</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261226' ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark">日</span><span>Nihongo Step</span></a>
    <nav class="nav" aria-label="Navigasi utama">
        <a href="<?= site_url('/') ?>">Beranda</a><a href="<?= site_url('hiragana') ?>">Hiragana</a><a href="<?= site_url('katakana') ?>">Katakana</a>
        <a class="active" href="<?= site_url('kanji') ?>">Kanji</a><a href="<?= site_url('kosakata') ?>">Kosakata</a><a href="<?= site_url('partikel') ?>">Partikel</a>
    </nav>
</header>
<main class="shell module-page">
    <a class="back-link" href="<?= site_url('kanji') ?>">← Kembali ke daftar Kanji</a>
    <section class="kanji-detail">
        <div class="kanji-hero">
            <span><?= esc($item['karakter']) ?></span>
            <small><?= esc($item['category'] ?? 'Kanji Dasar') ?></small>
        </div>
        <div class="detail-content">
            <p class="eyebrow">Arti</p><h1><?= esc($item['arti']) ?></h1>
            <dl class="reading-list">
                <div><dt>Onyomi</dt><dd><?= esc($item['bacaan_on'] ?: '—') ?></dd></div>
                <div><dt>Kunyomi</dt><dd><?= esc($item['bacaan_kun'] ?: '—') ?></dd></div>
                <div><dt>Jumlah goresan</dt><dd><?= esc($item['strokes'] ?? '—') ?></dd></div>
            </dl>
            <section class="example-box">
                <h2>Contoh Kosakata</h2>
                <strong><?= esc($item['contoh_kata'] ?: '—') ?></strong>
                <p><?= esc($item['arti_contoh'] ?: 'Contoh arti belum tersedia.') ?></p>
            </section>
            <button class="button primary" id="kanjiMastered" type="button" data-id="<?= esc($item['id']) ?>">Tandai Sudah Dikuasai</button>
        </div>
    </section>
</main>
<script src="<?= base_url('assets/js/modules.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/modules.js') ?: '20261226' ?>"></script>
</body>
</html>
