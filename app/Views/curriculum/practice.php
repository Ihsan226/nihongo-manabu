<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan &amp; Koreksi Kurikulum (Sensei AI) — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css')?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?> ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'latihan-kurikulum', 'glyph' => '練']) ?>

<main class="shell module-page">
    <a class="back-pill-btn" href="<?= site_url('rekomendasi-buku') ?>">
        <?= ui_icon('chevron-left', 14) ?><span>Kembali ke Rekomendasi Buku</span>
    </a>

    <section class="page-heading writing-page-heading">
        <div class="writing-heading-copy">
            <p class="eyebrow">LATIHAN TERSTRUKTUR &bull; MINNA NO NIHONGO</p>
            <h1>Latihan &amp; Koreksi Kurikulum (Sensei AI)</h1>
            <p>Pilih seri buku dan bab yang sedang kamu pelajari untuk membuat soal latihan orisinal atau mengoreksi jawabanmu bersama Sensei AI.</p>
        </div>
        <span class="progress-chip writing-progress-chip" id="currActiveBadge">Bab <?= (int) $selectedChapter ?></span>
    </section>

    <!-- PANEL PENGATURAN KURIKULUM -->
    <section class="jlpt-item-card" style="margin-bottom:18px;">
        <div class="prep-calc-grid">
            <label class="prep-field">
                <span class="prep-field-label"><span>Pilih Seri Buku</span></span>
                <select id="currBookSelect" class="form-control">
                    <?php foreach ($books as $key => $bk): ?>
                        <option value="<?= esc($key) ?>" <?= $selectedBook === $key ? 'selected' : '' ?>>
                            <?= esc($bk['title_romaji']) ?> (<?= esc($bk['level']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="prep-field">
                <span class="prep-field-label"><span>Pilih Bab</span></span>
                <select id="currChapterSelect" class="form-control"></select>
            </label>
        </div>

        <div class="panel-tabs writing-main-tabs" style="margin-top:16px; margin-bottom:0;" role="tablist" aria-label="Pilih mode latihan kurikulum">
            <button type="button" class="panel-tab active" role="tab" aria-selected="true" data-curr-mode="generate">
                <?= ui_icon('book-open', 16) ?><span>1. Buat Soal Latihan (Orisinal)</span>
            </button>
            <button type="button" class="panel-tab" role="tab" aria-selected="false" data-curr-mode="check">
                <?= ui_icon('pencil', 16) ?><span>2. Koreksi Jawaban Saya</span>
            </button>
        </div>
    </section>

    <?php if ($userId <= 0): ?>
        <div class="talang-alert" role="status" style="margin-bottom:16px;">
            <?= ui_icon('key-round', 16) ?>
            <span>Fitur Sensei AI memerlukan login akun. <a href="<?= site_url('login') ?>" style="color:inherit; text-decoration:underline;">Masuk sekarang</a> untuk membuat soal dan mengoreksi jawaban.</span>
        </div>
    <?php endif; ?>

    <!-- =========================================================
         MODE 1: BUAT SOAL LATIHAN ORISINAL
         ========================================================= -->
    <section id="currPanelGenerate" class="jlpt-item-card">
        <div class="prep-calc-header" style="margin-bottom:14px;">
            <div>
                <h2 style="margin:0; font-size:1.1rem;">Buat Soal Latihan Sesuai Bab</h2>
                <small class="prep-kurs-meta" id="currChapterFocus">AI akan membuat 4 soal baru &amp; orisinal sesuai cakupan tata bahasa bab yang dipilih.</small>
            </div>
            <button type="button" class="button primary" id="btnGenerateCurr">
                <?= ui_icon('sparkles', 15) ?><span>Buat Soal Latihan</span>
            </button>
        </div>

        <div id="currGenError" class="talang-alert" hidden role="alert"></div>

        <div id="currExercisesList" class="curr-exercises-list">
            <p style="margin:0; color:var(--muted);">Pilih buku &amp; bab di atas, lalu klik <strong>Buat Soal Latihan</strong> untuk mulai berlatih.</p>
        </div>

        <div id="currCheckAllWrap" style="margin-top:16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;" hidden>
            <strong id="currScoreSummary"></strong>
            <button type="button" class="button primary" id="btnGradeExercises">
                <?= ui_icon('check', 15) ?><span>Periksa Semua Jawaban</span>
            </button>
        </div>
    </section>

    <!-- =========================================================
         MODE 2: KOREKSI JAWABAN SAYA
         ========================================================= -->
    <section id="currPanelCheck" class="jlpt-item-card" hidden>
        <h2 style="margin:0 0 6px; font-size:1.1rem;">Koreksi Jawaban atau Kalimat Latihan</h2>
        <p style="margin:0 0 12px; color:var(--muted); font-size:.9rem;">Tempelkan atau ketik kalimat bahasa Jepang dari latihan yang sedang kamu kerjakan agar dikoreksi Sensei AI.</p>

        <textarea id="currUserAnswer" class="form-control" rows="4" maxlength="800" placeholder="Contoh: 窓を開けてください。 / Watashi wa mainichi nihongo o benkyou shimasu."></textarea>

        <div id="currCheckError" class="talang-alert" hidden role="alert"></div>

        <div style="margin-top:12px; display:flex; justify-content:flex-end;">
            <button type="button" class="button primary" id="btnCheckCurrAnswer">
                <?= ui_icon('bot', 15) ?><span>Koreksi dengan Sensei AI</span>
            </button>
        </div>

        <div id="currCorrectionResult" class="curr-correction-card" hidden>
            <div class="curr-correction-head">
                <span class="raport-grade-badge" id="currCorrStatus">—</span>
                <button type="button" class="button secondary prep-mini-btn" id="btnCurrCorrAudio">
                    <?= ui_icon('volume-2', 14) ?><span>Putar Audio (ja-JP)</span>
                </button>
            </div>
            <div class="curr-corrected-jp jp-readable" id="currCorrJp">—</div>
            <div class="curr-corrected-meta" id="currCorrReading">—</div>
            <p class="curr-corrected-exp" id="currCorrExp">—</p>

            <div class="curr-examples-wrap">
                <h3 style="margin:0 0 8px; font-size:.95rem;">Contoh Kalimat Tambahan</h3>
                <div id="currExamplesList" class="curr-examples-list"></div>
            </div>
        </div>
    </section>
</main>

<script>
window.NIHONGO_CURRICULUM_CONFIG = {
    books: <?= json_encode($books, JSON_UNESCAPED_UNICODE) ?>,
    selectedBook: <?= json_encode($selectedBook) ?>,
    selectedChapter: <?= json_encode((int) $selectedChapter) ?>,
    generateUrl: <?= json_encode(site_url('latihan-kurikulum/generate')) ?>,
    checkUrl: <?= json_encode(site_url('latihan-kurikulum/check')) ?>,
    csrfToken: <?= json_encode(csrf_token()) ?>,
    csrfHash: <?= json_encode(csrf_hash()) ?>
};
</script>
<script src="<?= base_url('assets/js/curriculum.js')?v=<?= @filemtime(FCPATH . 'assets/js/curriculum.js') ?: '20270101' ?> ?>"></script>
</body>
</html>
