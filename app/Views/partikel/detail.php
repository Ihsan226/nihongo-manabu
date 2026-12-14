<?php
$examples = [];
if (!empty($item['examples'])) {
    $decoded = json_decode($item['examples'], true);
    if (is_array($decoded)) $examples = $decoded;
}
if ($examples === []) {
    $examples = [[
        'jepang' => $item['contoh_kalimat'],
        'romaji' => $item['romaji'] . ' — contoh',
        'arti' => $item['arti_kalimat'],
    ]];
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($item['partikel']) ?> — Partikel</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark"><?= esc($item['partikel']) ?></span><span>Nihongo Manabu</span></a>
    <nav class="nav" aria-label="Navigasi utama">
        <a href="<?= site_url('/') ?>">Beranda</a><a href="<?= site_url('hiragana') ?>">Hiragana</a><a href="<?= site_url('katakana') ?>">Katakana</a>
        <a href="<?= site_url('kanji') ?>">Kanji</a><a href="<?= site_url('kosakata') ?>">Kosakata</a><a class="active" href="<?= site_url('partikel') ?>">Partikel</a>
    </nav>
</header>
<main class="shell module-page">
    <a class="back-link" href="<?= site_url('partikel') ?>">← Kembali ke daftar Partikel</a>
    <article class="particle-detail">
        <header><span class="particle-letter large"><?= esc($item['partikel']) ?></span><div><p class="eyebrow"><?= esc($item['romaji']) ?></p><h1><?= esc($item['fungsi']) ?></h1></div></header>
        <section><h2>Fungsi Utama</h2><p><?= esc($item['penjelasan']) ?></p></section>
        <section><h2>Pola Kalimat</h2><code class="pattern"><?= esc($item['pattern'] ?: $item['fungsi']) ?></code></section>
        <section>
            <h2>Contoh Kalimat</h2>
            <?php foreach ($examples as $example): ?>
                <?php
                $japanese = esc($example['jepang'] ?? '');
                $particle = esc($item['partikel']);
                $highlighted = str_replace($item['partikel'], '<mark>' . $particle . '</mark>', $japanese);
                ?>
                <div class="sentence-example">
                    <strong><?= $highlighted ?></strong>
                    <span><?= esc($example['romaji'] ?? '') ?></span>
                    <p><?= esc($example['arti'] ?? '') ?></p>
                </div>
            <?php endforeach; ?>
        </section>
        <?php if (!empty($item['notes'])): ?>
            <aside class="note-box"><strong>Catatan penting</strong><p><?= esc($item['notes']) ?></p></aside>
        <?php endif; ?>
    </article>
</main>
</body>
</html>
