<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dokkai JLPT <?= esc($level) ?> — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'jlpt', 'glyph' => '読']) ?>

<main class="shell module-page">
    <a class="back-link" href="<?= site_url('jlpt?level=' . $level) ?>">← Kembali ke Hub JLPT <?= esc($level) ?></a>
    <section class="page-heading">
        <div>
            <p class="eyebrow">Membaca (Dokkai) JLPT <?= esc($level) ?></p>
            <h1>Latihan Pemahaman Bacaan</h1>
            <p>Baca wacana di bawah, gunakan tombol terjemahan jika perlu, lalu jawab soal pemahaman.</p>
        </div>
    </section>

    <div class="level-filter-row">
        <?php foreach ($levels as $lvl): ?>
            <a class="level-pill <?= $lvl === $level ? 'active' : '' ?>" href="<?= site_url('jlpt/' . $lvl . '/dokkai') ?>"><?= esc($lvl) ?></a>
        <?php endforeach; ?>
    </div>

    <?php foreach ($passages as $pIdx => $p): ?>
        <article class="dokkai-card">
            <div class="vocab-head">
                <span class="badge-category">Wacana <?= $pIdx + 1 ?></span>
                <h2 style="margin:0;"><?= esc($p['judul']) ?></h2>
                <button type="button" class="audio-btn small" data-speak="<?= esc($p['teks_jepang']) ?>" title="Bacakan teks">🔊</button>
            </div>
            <div class="dokkai-text"><?= nl2br(esc($p['teks_jepang'])) ?></div>

            <button type="button" class="button secondary dokkai-toggle-trans" data-target="trans-<?= esc($p['id']) ?>">
                Tampilkan Terjemahan
            </button>
            <div class="dokkai-translation" id="trans-<?= esc($p['id']) ?>" hidden>
                <?= nl2br(esc($p['terjemahan'])) ?>
            </div>

            <?php if (!empty($p['vocab_list'])): ?>
                <div style="margin-top:12px;">
                    <strong style="font-size:.88rem; color:var(--muted);">Kosakata Penting:</strong>
                    <div class="jlpt-rules-tags">
                        <?php foreach ($p['vocab_list'] as $v): ?>
                            <span class="badge-category"><?= esc($v[0] ?? '') ?>: <?= esc($v[1] ?? '') ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($p['questions'])): ?>
                <div class="quiz-list" style="margin-top:16px;">
                    <?php foreach ($p['questions'] as $q): ?>
                        <div class="quiz-card jlpt-inline-quiz"
                             data-level="<?= esc($level) ?>"
                             data-section="dokkai"
                             data-topik="<?= esc($q['topik']) ?>"
                             data-soal-id="<?= esc($q['id']) ?>"
                             data-pertanyaan="<?= esc($q['pertanyaan']) ?>"
                             data-pilihan='<?= esc(json_encode($q['pilihan_list'], JSON_UNESCAPED_UNICODE)) ?>'
                             data-answer="<?= esc($q['jawaban_benar']) ?>"
                             data-explanation="<?= esc($q['pembahasan']) ?>">
                            <p class="quiz-question"><?= esc($q['pertanyaan']) ?></p>
                            <div class="quiz-options">
                                <?php foreach ($q['pilihan_list'] as $opt): ?>
                                    <button type="button" class="quiz-option" data-choice="<?= esc($opt) ?>"><?= esc($opt) ?></button>
                                <?php endforeach; ?>
                            </div>
                            <div class="quiz-feedback" hidden></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</main>

<script>
window.jlptMistakeSaveUrl = <?= json_encode(site_url('jlpt/bank-salah/save')) ?>;
</script>
<script src="<?= base_url('assets/js/modules.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/modules.js') ?: '20270101' ?>"></script>
</body>
</html>
