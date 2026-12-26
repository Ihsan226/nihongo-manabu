<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Latihan Harian <?= strtoupper(esc($module)) ?> — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261226' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => $module, 'glyph' => '練']) ?>
<?php $label = $module === 'jlpt' ? 'JLPT ' . $value : (string) \App\Models\SswModel::SECTORS[$value]['code']; ?>
<main class="shell module-page">
    <a class="back-link" href="<?= site_url($module . ($module === 'jlpt' ? '?level=' : '?sektor=') . rawurlencode($value)) ?>">← Kembali ke <?= strtoupper(esc($module)) ?></a>
    <section class="page-heading">
        <div>
            <p class="eyebrow"><?= esc($label) ?> · Daily Drill</p>
            <h1>Latihan Harian (10 Soal · ~5 Menit)</h1>
            <p>Urutan soal dan pilihan jawaban diacak deterministik berdasarkan tanggal, akun, dan modul latihan.</p>
        </div>
        <span class="romaji-pill"><?= esc($streak) ?> Hari Berturut-turut</span>
    </section>

    <?php if ($message = session()->getFlashdata('practice_error')): ?><p class="note-box"><?= esc($message) ?></p><?php endif; ?>
    <?php if ($log !== null && empty($questions)): ?>
        <section class="eval-hero">
            <div>
                <p class="eyebrow">Skor Hari Ini · <?= esc($log['practice_date']) ?></p>
                <div class="eval-score"><?= esc($log['score']) ?> / <?= esc($log['total_questions']) ?></div>
                <p><?= esc($log['streak_count']) ?> hari berturut-turut</p>
            </div>
            <a class="button primary" href="<?= site_url($module . '/latihan-harian?' . ($module === 'jlpt' ? 'level=' : 'sektor=') . rawurlencode($value) . '&ulang=1') ?>">Kerjakan Lagi</a>
            <a class="button secondary" href="#dailyReview">Lihat Pembahasan</a>
        </section>
        <?php if (!empty($log['review'])): ?>
            <section class="jlpt-item-card" id="dailyReview">
                <h2>Pembahasan Jawaban</h2>
                <div class="function-list">
                    <?php foreach ($log['review'] as $item): ?>
                        <article class="function-card">
                            <strong>Soal <?= esc($item['number']) ?> · <?= $item['is_correct'] ? 'Benar' : 'Perlu dipelajari' ?></strong>
                            <p><?= esc($item['question']) ?></p>
                            <small>Jawaban Anda: <?= esc($item['answer'] !== '' ? $item['answer'] : 'Tidak dijawab') ?> · Jawaban benar: <?= esc($item['correct_answer']) ?></small>
                            <p><?= esc($item['explanation']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    <?php elseif ($questions === []): ?>
        <section class="jlpt-item-card">
            <h2>Soal belum tersedia</h2>
            <p>Bank soal lokal dan API belum menghasilkan soal yang dapat dipakai untuk latihan. Coba lagi nanti atau buka Bank Soal.</p>
            <a class="button secondary" href="<?= site_url($module . '/bank-soal') ?>">Buka Bank Soal</a>
        </section>
    <?php else: ?>
        <form class="jlpt-item-card" method="post" action="<?= site_url($module . '/latihan-harian/submit') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="<?= $module === 'jlpt' ? 'level' : 'sektor' ?>" value="<?= esc($value) ?>">
            <?php foreach ($questions as $question): ?>
                <section class="quiz-card">
                    <p class="quiz-question"><span class="quiz-num">Soal <?= esc($question['number']) ?>.</span> <?= esc($question['question']) ?></p>
                    <div class="quiz-options">
                        <?php foreach ($question['options'] as $optionIndex => $option): ?>
                            <label class="quiz-option" style="display:flex; align-items:flex-start; gap:8px; text-align:left;">
                                <input type="radio" name="answers[<?= esc($question['question_key']) ?>]" value="<?= esc($option) ?>">
                                <span><strong><?= esc(chr(65 + $optionIndex)) ?>.</strong> <?= esc($option) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
            <button type="submit" class="button primary">Selesaikan Latihan</button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
