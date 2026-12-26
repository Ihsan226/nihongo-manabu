<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Choukai JLPT <?= esc($level) ?> — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261226' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'jlpt', 'glyph' => '聴']) ?>

<main class="shell module-page">
    <a class="back-link" href="<?= site_url('jlpt?level=' . $level) ?>">← Kembali ke Hub JLPT <?= esc($level) ?></a>
    <section class="page-heading">
        <div>
            <p class="eyebrow">Menyimak (Choukai) JLPT <?= esc($level) ?></p>
            <h1>Latihan Mendengarkan</h1>
            <p>Putar audio bahasa Jepang (0.8x atau 1.0x), jawab pertanyaan, lalu buka transkrip untuk memeriksa detailnya.</p>
        </div>
    </section>

    <div class="level-filter-row">
        <?php foreach ($levels as $lvl): ?>
            <a class="level-pill <?= $lvl === $level ? 'active' : '' ?>" href="<?= site_url('jlpt/' . $lvl . '/choukai') ?>"><?= esc($lvl) ?></a>
        <?php endforeach; ?>
    </div>

    <?php foreach ($items as $idx => $item): ?>
        <article class="choukai-card">
            <div class="vocab-head">
                <span class="badge-category">Audio <?= $idx + 1 ?></span>
                <h2 style="margin:0;"><?= esc($item['judul']) ?></h2>
            </div>

            <div class="hero-actions" style="margin:12px 0;">
                <button type="button" class="button primary choukai-play-btn" data-script="<?= esc($item['audio_script']) ?>" data-rate="1.0">
                    ▶ Putar Audio (1.0x)
                </button>
                <button type="button" class="button secondary choukai-play-btn" data-script="<?= esc($item['audio_script']) ?>" data-rate="0.8">
                    🐢 Putar Lambat (0.8x)
                </button>
            </div>

            <div class="quiz-card jlpt-inline-quiz"
                 data-level="<?= esc($level) ?>"
                 data-section="choukai"
                 data-topik="<?= esc($item['judul']) ?>"
                 data-pertanyaan="<?= esc($item['pertanyaan']) ?>"
                 data-pilihan='<?= esc(json_encode($item['pilihan_list'], JSON_UNESCAPED_UNICODE)) ?>'
                 data-answer="<?= esc($item['jawaban_benar']) ?>"
                 data-explanation="<?= esc($item['pembahasan']) ?>"
                 data-audio-script="<?= esc($item['audio_script']) ?>"
                 data-transcript-id="transcript-<?= esc($item['id']) ?>">
                <p class="quiz-question"><?= esc($item['pertanyaan']) ?></p>
                <div class="quiz-options">
                    <?php foreach ($item['pilihan_list'] as $opt): ?>
                        <button type="button" class="quiz-option" data-choice="<?= esc($opt) ?>"><?= esc($opt) ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="quiz-feedback" hidden></div>
            </div>

            <div class="dokkai-translation" id="transcript-<?= esc($item['id']) ?>" hidden>
                <strong>Transkrip Audio:</strong><br>
                <?= esc($item['audio_script']) ?>
            </div>
        </article>
    <?php endforeach; ?>
</main>

<script>
window.jlptMistakeSaveUrl = <?= json_encode(site_url('jlpt/bank-salah/save')) ?>;
</script>
<script src="<?= base_url('assets/js/modules.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/modules.js') ?: '20261226' ?>"></script>
</body>
</html>
