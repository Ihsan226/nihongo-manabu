<?php
$isTwoSections = in_array($level, ['N2', 'N1'], true);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $mode === 'resmi' ? 'Ujian Resmi' : 'Simulasi' ?> JLPT <?= esc($level) ?> — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css')?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?> ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'jlpt', 'glyph' => '試']) ?>

<main class="shell module-page">
    <a class="back-link" href="<?= site_url('jlpt?level=' . $level) ?>">← Kembali ke Hub JLPT <?= esc($level) ?></a>
    <section class="page-heading">
        <div>
            <p class="eyebrow"><?= $mode === 'resmi' ? 'Full Mock Test Resmi' : 'Simulasi Latihan' ?> · JLPT <?= esc($level) ?></p>
            <h1><?= $mode === 'resmi' ? 'Ujian Resmi' : 'Simulasi Ujian' ?> JLPT <?= esc($level) ?></h1>
            <p><?= count($questions) ?> soal · Alokasi waktu <?= esc($totalMinutes) ?> menit · Struktur: <?= $isTwoSections ? '2 Bagian (Pengetahuan Bahasa &amp; Membaca + Menyimak)' : '3 Bagian (Moji-Goi + Bunpou &amp; Dokkai + Choukai)' ?>.</p>
        </div>
    </section>

    <div class="filter-bar" style="margin-bottom:16px;">
        <?php if ($isTwoSections): ?>
            <button type="button" class="filter-button active sim-sec-filter" onclick="filterSimGroup('all', this)">Semua Bagian</button>
            <button type="button" class="filter-button sim-sec-filter" onclick="filterSimGroup('part1', this)">Bagian 1: Moji・Goi・Bunpou &amp; Dokkai</button>
            <button type="button" class="filter-button sim-sec-filter" onclick="filterSimGroup('part2', this)">Bagian 2: Choukai (Menyimak)</button>
        <?php else: ?>
            <button type="button" class="filter-button active sim-sec-filter" onclick="filterSimGroup('all', this)">Semua Bagian</button>
            <button type="button" class="filter-button sim-sec-filter" onclick="filterSimGroup('moji_goi', this)">Bagian 1: Moji-Goi</button>
            <button type="button" class="filter-button sim-sec-filter" onclick="filterSimGroup('bd', this)">Bagian 2: Bunpou &amp; Dokkai</button>
            <button type="button" class="filter-button sim-sec-filter" onclick="filterSimGroup('choukai', this)">Bagian 3: Choukai</button>
        <?php endif; ?>
    </div>

    <form id="jlptExamForm" method="post" action="<?= site_url('jlpt/' . $level . '/submit') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="mode" value="<?= esc($mode) ?>">
        <input type="hidden" name="section" value="<?= esc($section) ?>">
        <input type="hidden" name="durasi_detik" id="examDurationInput" value="1">

        <div class="exam-layout">
            <div>
                <?php foreach ($questions as $idx => $q):
                    $secCode = (string) ($q['section'] ?? 'moji_goi');
                    $simGroup = $isTwoSections
                        ? ($secCode === 'choukai' ? 'part2' : 'part1')
                        : (in_array($secCode, ['bunpou', 'dokkai'], true) ? 'bd' : $secCode);
                ?>
                    <article class="exam-question-card sim-q-card" id="soal-<?= $idx + 1 ?>" data-q-index="<?= $idx + 1 ?>" data-simgroup="<?= esc($simGroup) ?>">
                        <div class="vocab-head" style="justify-content:space-between;">
                            <div class="vocab-head">
                                <span class="function-num"><?= $idx + 1 ?></span>
                                <span class="badge-category"><?= esc(strtoupper(str_replace('_', '-', $q['section']))) ?></span>
                                <span class="romaji-pill"><?= esc($q['topik']) ?></span>
                            </div>
                            <button type="button" class="button secondary exam-flag-btn" data-q-index="<?= $idx + 1 ?>" style="min-height:32px; padding:4px 10px; font-size:.8rem;">
                                🚩 Ragu-ragu
                            </button>
                        </div>

                        <?php if (!empty($q['dokkai_teks'])): ?>
                            <div class="dokkai-text" style="font-size:1rem;"><?= nl2br(esc($q['dokkai_teks'])) ?></div>
                        <?php endif; ?>

                        <?php if (!empty($q['audio_script'])): ?>
                            <div class="hero-actions" style="margin:10px 0;">
                                <button type="button" class="button primary choukai-play-btn" data-script="<?= esc($q['audio_script']) ?>" data-rate="1.0" style="min-height:38px;">
                                    ▶ Putar Audio Soal (1.0x)
                                </button>
                                <button type="button" class="button secondary choukai-play-btn" data-script="<?= esc($q['audio_script']) ?>" data-rate="0.8" style="min-height:38px;">
                                    🐢 0.8x
                                </button>
                            </div>
                        <?php endif; ?>

                        <p class="quiz-question" style="margin-top:10px;"><?= esc($q['pertanyaan']) ?></p>

                        <?php foreach ($q['pilihan_list'] as $opt): ?>
                            <label class="exam-option-label">
                                <input type="radio"
                                       class="exam-radio"
                                       data-q-index="<?= $idx + 1 ?>"
                                       name="answers[<?= esc($q['id']) ?>]"
                                       value="<?= esc($opt) ?>">
                                <span><?= esc($opt) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </article>
                <?php endforeach; ?>
            </div>

            <aside class="exam-sidebar">
                <div class="exam-timer" id="examTimer" data-seconds="<?= (int) $totalMinutes * 60 ?>">
                    <?= sprintf('%02d:00', (int) $totalMinutes) ?>
                </div>
                <p style="margin:0 0 8px; font-size:.82rem; font-weight:800; color:var(--muted);">Navigasi Nomor Soal</p>
                <div class="exam-nav-grid">
                    <?php foreach ($questions as $idx => $q): ?>
                        <button type="button" class="exam-nav-btn" data-jump="<?= $idx + 1 ?>">
                            <?= $idx + 1 ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <button type="submit" class="button primary mastered-button">Selesai &amp; Nilai Ujian</button>
            </aside>
        </div>
    </form>
</main>

<script>
function filterSimGroup(group, btn) {
    document.querySelectorAll('.sim-sec-filter').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    document.querySelectorAll('.sim-q-card').forEach(card => {
        card.style.display = (group === 'all' || card.dataset.simgroup === group) ? 'block' : 'none';
    });
}
</script>
<script src="<?= base_url('assets/js/modules.js')?v=<?= @filemtime(FCPATH . 'assets/js/modules.js') ?: '20270101' ?> ?>"></script>
</body>
</html>
