<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bank Jawaban Salah JLPT — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css')?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?> ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'jlpt', 'glyph' => '復']) ?>

<main class="shell module-page">
    <a class="back-link" href="<?= site_url('jlpt') ?>">← Kembali ke Hub JLPT</a>
    <section class="page-heading">
        <div>
            <p class="eyebrow">Review Mistake</p>
            <h1>Bank Jawaban Salah</h1>
            <p>Latih ulang soal yang pernah Anda jawab salah hingga benar. Jika berhasil menjawab benar, soal otomatis ditandai dikuasai.</p>
        </div>
        <span class="progress-chip" id="mistakeRemaining"><?= count($mistakes) ?> soal tersisa</span>
    </section>

    <div class="level-filter-row">
        <a class="level-pill <?= $activeLevel === null ? 'active' : '' ?>" href="<?= site_url('jlpt/bank-salah') ?>">Semua Level</a>
        <?php foreach ($levels as $lvl): ?>
            <a class="level-pill <?= $activeLevel === $lvl ? 'active' : '' ?>" href="<?= site_url('jlpt/bank-salah?level=' . $lvl) ?>"><?= esc($lvl) ?></a>
        <?php endforeach; ?>
    </div>

    <?php if ($mistakes === []): ?>
        <div class="empty-state">
            <strong>Belum ada soal salah yang tersimpan.</strong>
            <p>Bagus! Soal yang salah saat latihan Dokkai, Choukai, atau Simulasi/Ujian Resmi akan otomatis muncul di sini untuk dilatih ulang.</p>
        </div>
    <?php else: ?>
        <div class="quiz-list">
            <?php foreach ($mistakes as $m): ?>
                <article class="quiz-card mistake-drill-card"
                         data-mistake-id="<?= esc($m['id']) ?>"
                         data-answer="<?= esc($m['jawaban_benar']) ?>"
                         data-explanation="<?= esc($m['pembahasan']) ?>">
                    <div class="vocab-head">
                        <span class="badge-category"><?= esc($m['level']) ?></span>
                        <span class="romaji-pill"><?= esc(strtoupper($m['section'])) ?> · <?= esc($m['topik']) ?></span>
                        <small style="color:var(--muted);">Jawaban sebelumnya: <?= esc($m['jawaban_user'] ?: '—') ?></small>
                    </div>

                    <?php if (!empty($m['audio_script'])): ?>
                        <div style="margin:8px 0;">
                            <button type="button" class="button secondary choukai-play-btn" data-script="<?= esc($m['audio_script']) ?>" data-rate="1.0" style="min-height:36px;">
                                ▶ Putar Audio Soal
                            </button>
                        </div>
                    <?php endif; ?>

                    <p class="quiz-question" style="margin-top:8px;"><?= esc($m['pertanyaan']) ?></p>
                    <div class="quiz-options">
                        <?php foreach ($m['pilihan_list'] as $opt): ?>
                            <button type="button" class="quiz-option" data-choice="<?= esc($opt) ?>"><?= esc($opt) ?></button>
                        <?php endforeach; ?>
                    </div>
                    <div class="quiz-feedback" hidden></div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<script>
window.jlptMistakeResolveUrl = <?= json_encode(site_url('jlpt/bank-salah/resolve')) ?>;
</script>
<script src="<?= base_url('assets/js/modules.js')?v=<?= @filemtime(FCPATH . 'assets/js/modules.js') ?: '20270101' ?> ?>"></script>
</body>
</html>
