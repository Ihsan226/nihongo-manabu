<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bunpou JLPT <?= esc($level) ?> — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261226' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'jlpt', 'glyph' => '文']) ?>

<main class="shell module-page">
    <a class="back-link" href="<?= site_url('jlpt?level=' . $level) ?>">← Kembali ke Hub JLPT <?= esc($level) ?></a>
    <section class="page-heading">
        <div>
            <p class="eyebrow">Tata Bahasa (Bunpou) JLPT <?= esc($level) ?></p>
            <h1>Pola Kalimat <?= esc($level) ?></h1>
            <p>Pelajari rumus pembentukan, makna, dan contoh kalimat sesuai standar JLPT <?= esc($level) ?>.</p>
        </div>
    </section>

    <div class="level-filter-row">
        <?php foreach ($levels as $lvl): ?>
            <a class="level-pill <?= $lvl === $level ? 'active' : '' ?>" href="<?= site_url('jlpt/' . $lvl . '/bunpou') ?>"><?= esc($lvl) ?></a>
        <?php endforeach; ?>
    </div>

    <div class="function-list">
        <?php foreach ($items as $idx => $b): ?>
            <article class="jlpt-item-card">
                <div class="function-head">
                    <span class="function-num"><?= $idx + 1 ?></span>
                    <strong style="font-size:1.2rem;"><?= esc($b['pola']) ?></strong>
                    <span class="romaji-pill"><?= esc($b['romaji']) ?></span>
                </div>
                <p style="font-weight:800; color:var(--red-dark); margin:6px 0;"><?= esc($b['makna']) ?></p>
                <p style="color:var(--muted); margin:0 0 10px; line-height:1.6;"><?= esc($b['penjelasan']) ?></p>
                <div class="sentence-example">
                    <div class="vocab-example-jp">
                        <strong><?= esc($b['contoh_jepang']) ?></strong>
                        <button type="button" class="audio-btn small" data-speak="<?= esc($b['contoh_jepang']) ?>">🔊</button>
                    </div>
                    <span><?= esc($b['contoh_romaji']) ?></span>
                    <p><?= esc($b['contoh_arti']) ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</main>
<script src="<?= base_url('assets/js/modules.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/modules.js') ?: '20261226' ?>"></script>
</body>
</html>
