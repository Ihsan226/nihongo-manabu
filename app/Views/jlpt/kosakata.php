<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Moji・Goi JLPT <?= esc($level) ?> — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261230' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'jlpt', 'glyph' => '語']) ?>

<main class="shell module-page">
    <a class="back-link" href="<?= site_url('jlpt?level=' . $level) ?>">← Kembali ke Hub JLPT <?= esc($level) ?></a>
    <section class="page-heading">
        <div>
            <p class="eyebrow">Moji・Goi JLPT <?= esc($level) ?></p>
            <h1>Kosakata &amp; Kanji <?= esc($level) ?></h1>
            <p><?= count($vocab) ?> kosakata dan <?= count($kanji) ?> kanji tersimpan lokal (sinkronisasi via <code>php spark jlpt:sync</code>).</p>
        </div>
    </section>

    <div class="level-filter-row">
        <?php foreach ($levels as $lvl): ?>
            <a class="level-pill <?= $lvl === $level ? 'active' : '' ?>" href="<?= site_url('jlpt/' . $lvl . '/kosakata') ?>"><?= esc($lvl) ?></a>
        <?php endforeach; ?>
    </div>

    <h2>Daftar Kosakata (<?= count($vocab) ?>)</h2>
    <div class="jlpt-card-grid" style="margin-bottom:28px;">
        <?php foreach ($vocab as $v): ?>
            <article class="jlpt-item-card">
                <div class="vocab-head">
                    <span class="jlpt-item-word"><?= esc($v['word']) ?></span>
                    <button type="button" class="audio-btn small" data-speak="<?= esc($v['furigana'] ?: $v['word']) ?>">🔊</button>
                </div>
                <?php if (!empty($v['furigana'])): ?>
                    <small style="color:var(--muted); display:block;"><?= esc($v['furigana']) ?> <?= !empty($v['romaji']) ? '· ' . esc($v['romaji']) : '' ?></small>
                <?php endif; ?>
                <p style="margin:8px 0 0; font-weight:700;"><?= esc($v['meaning']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>

    <h2>Daftar Kanji <?= esc($level) ?> (<?= count($kanji) ?>)</h2>
    <div class="jlpt-card-grid">
        <?php foreach ($kanji as $k): ?>
            <article class="jlpt-item-card">
                <div class="vocab-head">
                    <span class="kanji-glyph"><?= esc($k['karakter']) ?></span>
                    <?php if (!empty($k['stroke_count'])): ?>
                        <span class="badge-category"><?= esc($k['stroke_count']) ?> goresan</span>
                    <?php endif; ?>
                </div>
                <strong style="display:block; margin-top:6px;"><?= esc($k['meanings']) ?></strong>
                <small style="color:var(--muted); display:block; margin-top:4px;">On: <?= esc($k['readings_on'] ?: '—') ?></small>
                <small style="color:var(--muted); display:block;">Kun: <?= esc($k['readings_kun'] ?: '—') ?></small>
            </article>
        <?php endforeach; ?>
    </div>
</main>
<script src="<?= base_url('assets/js/modules.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/modules.js') ?: '20261230' ?>"></script>
</body>
</html>
