<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bank Soal <?= strtoupper(esc($module)) ?> — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261230' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => $module, 'glyph' => '問']) ?>
<?php
$base = $module . '/bank-soal';
$selectedValue = $module === 'jlpt' ? 'level' : 'sektor';
$sections = $module === 'jlpt'
    ? ['moji_goi' => 'Moji-Goi', 'bunpou' => 'Bunpou', 'dokkai' => 'Dokkai', 'choukai' => 'Choukai']
    : ['' => 'Semua bagian'];
?>
<main class="shell module-page">
    <a class="back-link" href="<?= site_url($module . ($module === 'jlpt' ? '?level=' : '?sektor=') . rawurlencode($value)) ?>">← Kembali</a>
    <section class="page-heading">
        <div>
            <p class="eyebrow"><?= $module === 'jlpt' ? 'N5–N1 · Lokal + API' : 'JFT-Basic · FOOD · GAISHOKU · KAIGO · MANUF · AGRI' ?></p>
            <h1>Bank Soal <?= strtoupper(esc($module)) ?></h1>
            <p>Soal dinamis memadukan bank lokal dengan kosakata dan kalimat referensi API. Status jawaban tersimpan terpisah untuk akun Anda.</p>
        </div>
    </section>
    <form class="jlpt-item-card" method="get" action="<?= site_url($base) ?>" style="display:grid; grid-template-columns:repeat(auto-fit,minmax(170px,1fr)); gap:12px; align-items:end;">
        <label><?= $module === 'jlpt' ? 'Level' : 'Sektor' ?>
            <select name="<?= esc($selectedValue) ?>" class="form-control">
                <?php if ($module === 'jlpt'): foreach ($levels as $level): ?>
                    <option value="<?= esc($level) ?>" <?= $value === $level ? 'selected' : '' ?>><?= esc($level) ?></option>
                <?php endforeach; else: foreach ($sectors as $slug => $meta): ?>
                    <option value="<?= esc($slug) ?>" <?= $value === $slug ? 'selected' : '' ?>><?= esc($meta['code']) ?></option>
                <?php endforeach; endif; ?>
            </select>
        </label>
        <label>Kategori
            <select name="kategori" class="form-control">
                <option value="">Semua</option>
                <?php foreach ($sections as $slug => $label): ?>
                    <option value="<?= esc($slug) ?>" <?= $section === $slug && $slug !== '' ? 'selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Sumber
            <select name="source" class="form-control">
                <option value="">Semua sumber</option>
                <?php foreach (['Lokal', 'API'] as $src): ?>
                    <option value="<?= esc($src) ?>" <?= $source === $src ? 'selected' : '' ?>><?= esc($src) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Status
            <select name="status" class="form-control">
                <option value="">Semua status</option>
                <option value="unanswered" <?= $statusFilter === 'unanswered' ? 'selected' : '' ?>>Belum Dikerjakan</option>
                <option value="correct" <?= $statusFilter === 'correct' ? 'selected' : '' ?>>Sudah Benar</option>
                <option value="wrong" <?= $statusFilter === 'wrong' ? 'selected' : '' ?>>Pernah Salah</option>
            </select>
        </label>
        <button class="button primary" type="submit">Terapkan Filter</button>
    </form>

    <?php if ($message = session()->getFlashdata('bank_error')): ?><p class="note-box"><?= esc($message) ?></p><?php endif; ?>
    <?php if ($message = session()->getFlashdata('bank_result')): ?><p class="note-box"><?= esc($message) ?></p><?php endif; ?>
    <?php if (!(int) (session()->get('user_id') ?? 0)): ?><p class="note-box">Masuk untuk menyimpan status pengerjaan soal secara pribadi. <a href="<?= site_url('login') ?>">Masuk</a></p><?php endif; ?>
    <p class="eyebrow"><?= count($questions) ?> ditampilkan dari <?= esc($totalCount) ?> soal tersedia</p>

    <?php if ($questions === []): ?>
        <section class="jlpt-item-card"><p>Belum ada soal yang cocok dengan filter ini. Coba ubah kategori atau status.</p></section>
    <?php else: ?>
        <div class="function-list">
            <?php foreach ($questions as $index => $question): ?>
                <?php $status = $statuses[$question['question_key']] ?? 'unanswered'; ?>
                <article class="jlpt-item-card">
                    <div class="vocab-head" style="justify-content:space-between;">
                        <span class="badge-category"><?= esc($question['section']) ?> · <?= esc($question['source']) ?></span>
                        <span class="romaji-pill"><?= $status === 'correct' ? 'Sudah Benar' : ($status === 'wrong' ? 'Pernah Salah' : 'Belum Dikerjakan') ?></span>
                    </div>
                    <h3><?= esc($question['question']) ?></h3>
                    <?php if ((int) (session()->get('user_id') ?? 0) > 0): ?>
                        <form method="post" action="<?= site_url($base . '/jawab') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="question_key" value="<?= esc($question['question_key']) ?>">
                            <input type="hidden" name="<?= esc($selectedValue) ?>" value="<?= esc($value) ?>">
                            <?php foreach ($question['options'] as $option): ?>
                                <label style="display:block; padding:7px 0;">
                                    <input type="radio" name="answer" value="<?= esc($option) ?>" required>
                                    <?= esc($option) ?>
                                </label>
                            <?php endforeach; ?>
                            <button type="submit" class="button secondary">Periksa Jawaban</button>
                        </form>
                    <?php else: ?>
                        <p>Masuk untuk menjawab dan menyimpan progres.</p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
