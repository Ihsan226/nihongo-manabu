<?php
$title = $type === 'hiragana' ? 'Hiragana' : 'Katakana';
$glyph = $type === 'hiragana' ? 'あ' : 'ア';
$rowNames = [
    'vokal' => 'Vokal',
    'ka' => 'K',
    'sa' => 'S',
    'ta' => 'T',
    'na' => 'N',
    'ha' => 'H',
    'ma' => 'M',
    'ya' => 'Y',
    'ra' => 'R',
    'wa' => 'W',
    'n' => 'N',
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> — Nihongo Manabu</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="<?= site_url('/') ?>" aria-label="Beranda Nihongo Manabu">
            <span class="brand-mark"><?= $glyph ?></span>
            <span>Nihongo Manabu</span>
        </a>
        <nav class="nav" aria-label="Navigasi utama">
            <a href="<?= site_url('/') ?>">Beranda</a>
            <a class="<?= $type === 'hiragana' ? 'active' : '' ?>" href="<?= site_url('hiragana') ?>">Hiragana</a>
            <a class="<?= $type === 'katakana' ? 'active' : '' ?>" href="<?= site_url('katakana') ?>">Katakana</a>
            <a href="<?= site_url('kanji') ?>">Kanji</a>
            <a href="<?= site_url('kosakata') ?>">Kosakata</a>
            <a href="<?= site_url('partikel') ?>">Partikel</a>
        </nav>
    </header>

    <main class="shell kana-page">
        <section class="page-heading">
            <div>
                <p class="eyebrow">Materi huruf dasar</p>
                <h1><?= esc($title) ?></h1>
                <p>Ketuk sebuah huruf untuk melihat romaji, contoh kata, arti, dan cara mengingatnya.</p>
            </div>
            <div class="progress-chip" id="masteredCount">0 / <?= count($letters) ?> dikuasai</div>
        </section>

        <?php if ($letters === []): ?>
            <div class="empty-state">
                <strong>Data belum tersedia.</strong>
                <p>Impor <code>database-nihongo-manabu.sql</code> melalui phpMyAdmin atau MySQL CLI.</p>
            </div>
        <?php else: ?>
            <div class="kana-layout">
                <section class="kana-grid" aria-label="Tabel <?= esc($title) ?>">
                    <?php foreach ($rows as $baris => $items): ?>
                        <?php $byColumn = array_column($items, null, 'kolom'); ?>
                        <div class="kana-row">
                            <div class="row-label"><?= esc($rowNames[$baris] ?? strtoupper($baris)) ?></div>
                            <?php foreach (['a', 'i', 'u', 'e', 'o'] as $column): ?>
                                <?php if (isset($byColumn[$column])): ?>
                                    <?php $item = $byColumn[$column]; ?>
                                    <button
                                        type="button"
                                        class="kana-cell"
                                        data-letter="<?= esc($item['huruf']) ?>"
                                        data-romaji="<?= esc($item['romaji']) ?>"
                                        data-word="<?= esc($item['contoh_kata'] ?? '') ?>"
                                        data-meaning="<?= esc($item['arti'] ?? '') ?>"
                                        data-memory="<?= esc($item['cara_mengingat'] ?? '') ?>"
                                    >
                                        <span class="kana-glyph"><?= esc($item['huruf']) ?></span>
                                        <span class="kana-romaji"><?= esc($item['romaji']) ?></span>
                                        <?php if (in_array($item['romaji'], ['shi', 'chi', 'tsu', 'fu'], true)): ?>
                                            <span class="exception-dot" title="Pengecualian bunyi"></span>
                                        <?php endif; ?>
                                    </button>
                                <?php else: ?>
                                    <span class="kana-cell empty" aria-hidden="true"></span>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                    <div class="column-headings" aria-hidden="true">
                        <span></span><span>a</span><span>i</span><span>u</span><span>e</span><span>o</span>
                    </div>
                </section>

                <aside class="detail-panel" id="detailPanel" aria-live="polite">
                    <p class="detail-kicker">Huruf dipilih</p>
                    <div class="detail-letter" id="detailLetter">—</div>
                    <dl>
                        <div><dt>Romaji</dt><dd id="detailRomaji">—</dd></div>
                        <div><dt>Contoh kata</dt><dd id="detailWord">—</dd></div>
                        <div><dt>Arti</dt><dd id="detailMeaning">—</dd></div>
                        <div><dt>Cara mengingat</dt><dd id="detailMemory">Belum ada catatan.</dd></div>
                    </dl>
                    <button class="button primary mastered-button" id="masteredButton" type="button" disabled>
                        Tandai sudah hafal
                    </button>
                </aside>
            </div>
        <?php endif; ?>
    </main>

    <script>
        window.kanaConfig = <?= json_encode(['type' => $type], JSON_UNESCAPED_UNICODE) ?>;
    </script>
    <script src="<?= base_url('assets/js/kana.js') ?>"></script>
</body>
</html>
