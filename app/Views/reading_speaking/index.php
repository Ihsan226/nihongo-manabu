<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Membaca &amp; Berbicara — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => $activeNav ?? 'latihan-membaca-berbicara', 'glyph' => '話']) ?>

<main class="shell module-page writing-page">
    <section class="page-heading writing-page-heading">
        <div class="writing-heading-copy">
            <p class="eyebrow">Membaca &amp; Berbicara · Yomu &amp; Hanasu</p>
            <h1>Latihan Membaca &amp; Berbicara</h1>
            <p>Latih kecepatan membaca kosakata serta kalimat N5–N3 tanpa furigana, dan asah pelafalan Jepang dengan metode <em>shadowing</em>.</p>
        </div>
        <div class="progress-chip writing-progress-chip" id="rsPracticedChip">0 kata/kalimat dilatih</div>
    </section>

    <div class="panel-tabs writing-main-tabs" role="tablist" aria-label="Mode latihan membaca dan berbicara">
        <button type="button"
                class="panel-tab <?= $activeTab === 'membaca' ? 'active' : '' ?>"
                role="tab"
                aria-selected="<?= $activeTab === 'membaca' ? 'true' : 'false' ?>"
                data-rs-tab="membaca">
            <?= ui_icon('book-open', 16) ?><span>Latihan Membaca (Yomu / Baca Cepat)</span>
        </button>
        <button type="button"
                class="panel-tab <?= $activeTab === 'berbicara' ? 'active' : '' ?>"
                role="tab"
                aria-selected="<?= $activeTab === 'berbicara' ? 'true' : 'false' ?>"
                data-rs-tab="berbicara">
            <?= ui_icon('mic', 16) ?><span>Latihan Berbicara (Hanasu / Shadowing)</span>
        </button>
    </div>

    <div class="writing-toolbar">
        <div class="filter-bar writing-filter-bar" aria-label="Filter level dan kategori">
            <button type="button" class="filter-button active" data-rs-filter="all">Semua (N5–N1)</button>
            <button type="button" class="filter-button" data-rs-filter="N5">N5</button>
            <button type="button" class="filter-button" data-rs-filter="N4">N4</button>
            <button type="button" class="filter-button" data-rs-filter="N3">N3</button>
            <button type="button" class="filter-button" data-rs-filter="N2">N2</button>
            <button type="button" class="filter-button" data-rs-filter="N1">N1</button>
            <button type="button" class="filter-button" data-rs-filter="ssw">Percakapan Kerja / SSW</button>
        </div>

        <div class="rs-toggles-wrap">
            <label class="vocab-toggle">
                <input type="checkbox" id="rsFuriganaToggle">
                <span>Tampilkan Furigana</span>
            </label>
            <label class="vocab-toggle">
                <input type="checkbox" id="rsMeaningToggle">
                <span>Tampilkan Romaji &amp; Arti</span>
            </label>
        </div>
    </div>

    <section class="jlpt-item-card writing-workspace-card rs-workspace-card">
        <div class="writing-meta-row">
            <div class="writing-meta-pills">
                <span class="romaji-pill" id="rsCounter">1 / <?= count($deckItems) ?></span>
                <span class="badge-category" id="rsLevelPill">N5</span>
                <span class="badge-category" id="rsCategoryPill">Kosakata</span>
            </div>
            <div class="writing-audio-bar" style="margin-top:0;">
                <button type="button" class="button secondary" id="rsAudioBtn">
                    <?= ui_icon('volume-2', 15) ?><span>Putar Audio (ja-JP)</span>
                </button>
                <button type="button" class="button secondary" id="rsSlowAudioBtn">
                    <?= ui_icon('gauge', 15) ?><span>Audio Pelan (0.75x)</span>
                </button>
            </div>
        </div>

        <div class="writing-target-panel rs-target-panel">
            <div class="writing-target-jp jp-readable rs-target-jp" id="rsTargetText">—</div>
            <div class="rs-revealed-meta" id="rsRevealedMeta" hidden>
                <div class="writing-target-meta" id="rsReadingRow">
                    <span id="rsReadingText">—</span>
                    <span aria-hidden="true">·</span>
                    <strong id="rsRomajiText">—</strong>
                </div>
                <p class="writing-target-meaning" id="rsMeaningText">—</p>
            </div>
        </div>

        <!-- =========================================================
             PANEL TAB 1: LATIHAN MEMBACA (YOMU / BACA CEPAT)
             ========================================================= -->
        <div id="rsPanelMembaca" class="rs-mode-panel" <?= $activeTab === 'membaca' ? '' : 'hidden' ?>>
            <div class="rs-read-form">
                <label class="rs-input-label" for="rsReadInput">Ketik cara baca (Hiragana atau Romaji), atau langsung buka kunci untuk cek pelafalan:</label>
                <div class="rs-input-row">
                    <input type="text"
                           id="rsReadInput"
                           class="form-control"
                           autocomplete="off"
                           placeholder="Contoh: densha atau でんしゃ">
                    <button type="button" class="button primary" id="rsCheckReadBtn">
                        <?= ui_icon('eye', 15) ?><span>Cek Bacaan / Buka Kunci</span>
                    </button>
                </div>
            </div>

            <div class="quiz-feedback rs-feedback" id="rsReadFeedback" hidden></div>

            <div class="rs-self-rate-row">
                <button type="button" class="button primary" id="rsMarkMasteredBtn">
                    <?= ui_icon('check', 15) ?><span>Saya Bisa</span>
                </button>
                <button type="button" class="button secondary" id="rsMarkRepeatBtn">
                    <?= ui_icon('rotate-ccw', 15) ?><span>Perlu Ulang</span>
                </button>
                <a class="button secondary rs-ask-ai-link" id="rsReadAskAiBtn" href="<?= site_url('tutor') ?>">
                    <?= ui_icon('bot', 15) ?><span>Evaluasi / Tanya Sensei AI</span>
                </a>
            </div>
            <small class="rs-srs-note" id="rsSrsStatus"></small>
        </div>

        <!-- =========================================================
             PANEL TAB 2: LATIHAN BERBICARA (HANASU / SHADOWING)
             ========================================================= -->
        <div id="rsPanelBerbicara" class="rs-mode-panel" <?= $activeTab === 'berbicara' ? '' : 'hidden' ?>>
            <div class="rs-speak-controls">
                <button type="button" class="button primary rs-mic-btn" id="rsRecordBtn">
                    <?= ui_icon('mic', 16) ?><span>Mulai Rekam / Latih Ucap</span>
                </button>
                <a class="button secondary rs-ask-ai-link" id="rsSpeakAskAiBtn" href="<?= site_url('tutor') ?>">
                    <?= ui_icon('bot', 15) ?><span>Evaluasi / Tanya Sensei AI</span>
                </a>
                <span class="rs-mic-hint" id="rsMicStatus">Dengarkan contoh audio, lalu tekan tombol rekam dan ucapkan dalam bahasa Jepang.</span>
            </div>

            <div class="rs-speech-result" id="rsSpeechResult" hidden>
                <div class="rs-speech-score-row">
                    <span class="rs-score-badge" id="rsAccuracyBadge">Skor Akurasi: 0%</span>
                    <span class="rs-speech-feedback-text" id="rsSpeechFeedbackText">—</span>
                </div>
                <div class="rs-transcript-box">
                    <small>Transkrip ucapanmu:</small>
                    <p id="rsTranscriptText" class="jp-readable">—</p>
                </div>
            </div>

            <div class="talang-alert" id="rsSpeechUnsupportedAlert" hidden role="status"></div>
        </div>

        <!-- =========================================================
             NAVIGASI KARTU (SEBELUMNYA / ACAK / BERIKUTNYA)
             ========================================================= -->
        <div class="genkou-nav-row rs-nav-row">
            <div class="genkou-nav-secondary">
                <button type="button" class="button secondary" id="rsPrevBtn">
                    <?= ui_icon('chevron-left', 15) ?><span>Sebelumnya</span>
                </button>
                <button type="button" class="button secondary" id="rsShuffleBtn">
                    <?= ui_icon('shuffle', 15) ?><span>Acak</span>
                </button>
            </div>
            <button type="button" class="button primary" id="rsNextBtn">
                <span>Berikutnya</span><?= ui_icon('chevron-right', 15) ?>
            </button>
        </div>
    </section>
</main>

<script>
window.NIHONGO_READING_SPEAKING_CONFIG = {
    userId: <?= json_encode((int) $userId) ?>,
    activeTab: <?= json_encode($activeTab) ?>,
    items: <?= json_encode($deckItems, JSON_UNESCAPED_UNICODE) ?>,
    srsReviewUrl: <?= json_encode(site_url('api/srs/review')) ?>,
    tutorUrl: <?= json_encode(site_url('tutor')) ?>,
    csrfToken: <?= json_encode(csrf_token()) ?>,
    csrfHash: <?= json_encode(csrf_hash()) ?>
};
</script>
<script src="<?= base_url('assets/js/reading-speaking.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/reading-speaking.js') ?: '20270101' ?>"></script>
</body>
</html>
