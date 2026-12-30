<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Menulis Kata &amp; Kalimat — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261230' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'latihan-menulis', 'glyph' => '書']) ?>

<main class="shell module-page writing-page">
    <section class="page-heading writing-page-heading">
        <div class="writing-heading-copy">
            <p class="eyebrow">Menulis &amp; Mengarang · Genkouyoushi &amp; Sakubun</p>
            <h1>Latihan Menulis Kata &amp; Kalimat</h1>
            <p>Latih menulis kosakata dan kalimat pendek N5–N4 di kotak <em>genkouyoushi</em>, atau tulis karangan singkat dan periksa bersama Sensei AI.</p>
        </div>
        <div class="progress-chip writing-progress-chip" id="writingPracticedChip">0 kata dilatih</div>
    </section>

    <div class="panel-tabs writing-main-tabs" role="tablist" aria-label="Mode latihan menulis">
        <button type="button"
                class="panel-tab <?= $activeTab === 'genkou' ? 'active' : '' ?>"
                role="tab"
                aria-selected="<?= $activeTab === 'genkou' ? 'true' : 'false' ?>"
                data-writing-tab="genkou">
            ✍️ Kotak Genkouyoushi (Kata &amp; Kalimat)
        </button>
        <button type="button"
                class="panel-tab <?= $activeTab === 'sakubun' ? 'active' : '' ?>"
                role="tab"
                aria-selected="<?= $activeTab === 'sakubun' ? 'true' : 'false' ?>"
                data-writing-tab="sakubun">
            📝 Sakubun (Koreksi AI)
        </button>
    </div>

    <!-- =========================================================
         TAB 1: MODE MULTI-KOTAK GENKOUYOUSHI
         ========================================================= -->
    <section id="writingTabGenkou" class="writing-tab-panel" <?= $activeTab === 'genkou' ? '' : 'hidden' ?>>
        <div class="writing-toolbar">
            <div class="filter-bar writing-filter-bar" aria-label="Filter deck kata dan kalimat">
                <button type="button" class="filter-button active" data-genkou-filter="all">Semua (N5–N4)</button>
                <button type="button" class="filter-button" data-genkou-filter="word_n5">Kosakata N5</button>
                <button type="button" class="filter-button" data-genkou-filter="word_n4">Kosakata N4</button>
                <button type="button" class="filter-button" data-genkou-filter="sentence">Kalimat Pendek</button>
            </div>

            <div class="writing-mode-switch" role="group" aria-label="Pilih mode tampilan">
                <button type="button" class="writing-mode-btn active" data-genkou-mode="guided">✍️ Latihan Terpandu</button>
                <button type="button" class="writing-mode-btn" data-genkou-mode="dictation">🎧 Mode Dikte (Audio)</button>
            </div>
        </div>

        <section class="jlpt-item-card writing-workspace-card">
            <div class="writing-meta-row">
                <div class="writing-meta-pills">
                    <span class="romaji-pill" id="genkouCounter">1 / <?= count($writingItems) ?></span>
                    <span class="badge-category" id="genkouLevelPill">N5</span>
                    <span class="badge-category" id="genkouJenisPill">Ungkapan</span>
                    <span class="badge-category" id="genkouCharCountPill">5 kotak</span>
                </div>
                <label class="vocab-toggle writing-kana-toggle" title="Tulis bacaan hiragana/katakana untuk kata berkanji">
                    <input type="checkbox" id="genkouUseKanaToggle">
                    <span>Pakai Kana Saja</span>
                </label>
            </div>

            <div class="writing-target-panel">
                <div id="genkouGuidedTarget" class="writing-target-box">
                    <div class="writing-target-jp jp-readable" id="genkouTargetWord">ありがとう</div>
                    <div class="writing-target-meta">
                        <span id="genkouTargetReading">ありがとう</span>
                        <span aria-hidden="true">·</span>
                        <strong id="genkouTargetRomaji">arigatou</strong>
                    </div>
                    <p class="writing-target-meaning" id="genkouTargetMeaning">terima kasih</p>
                </div>

                <div id="genkouDictationMask" class="writing-dictation-mask" hidden>
                    <p class="eyebrow" style="margin-bottom:4px;">Mode Dikte Aktif</p>
                    <div class="writing-mask-dots" id="genkouMaskDots">● ● ● ● ●</div>
                    <p class="writing-mask-sub">Dengarkan audio pelafalan Jepang, tulis hurufnya di kotak <em>genkouyoushi</em>, lalu klik <strong>Cek Jawaban</strong>.</p>
                    <p class="writing-dictation-clue" id="genkouDictationClue">Petunjuk arti: terima kasih</p>
                </div>

                <div class="writing-audio-bar">
                    <button type="button" class="button secondary" id="genkouAudioBtn">🔊 Putar Audio (ja-JP)</button>
                    <button type="button" class="button secondary" id="genkouSlowAudioBtn">🐢 Audio Pelan</button>
                </div>
            </div>

            <div class="genkou-stage-section">
                <div class="genkou-grid" id="genkouyoushiGrid" aria-label="Area kotak latihan menulis genkouyoushi"></div>
                <p class="genkou-touch-hint">Sentuh dan tarik jari di dalam tiap kotak untuk menulis. Halaman tetap diam saat menulis di area kotak.</p>

                <div class="genkou-controls">
                    <button type="button" class="button secondary" id="genkouGuideBtn" aria-pressed="true">👁️ Panduan Bayangan: On</button>
                    <button type="button" class="button secondary" id="genkouUndoBtn">↩ Undo</button>
                    <button type="button" class="button secondary" id="genkouClearBtn">🗑 Hapus Semua</button>
                    <button type="button" class="button primary" id="genkouCheckBtn">✓ Cek Jawaban</button>
                </div>

                <div class="quiz-feedback" id="genkouFeedback" hidden></div>

                <div class="genkou-nav-row">
                    <div class="genkou-nav-secondary">
                        <button type="button" class="button secondary" id="genkouPrevBtn">← Sebelumnya</button>
                        <button type="button" class="button secondary" id="genkouShuffleBtn">🔀 Acak</button>
                    </div>
                    <button type="button" class="button primary" id="genkouNextBtn">Kata Berikutnya →</button>
                </div>
            </div>
        </section>
    </section>

    <!-- =========================================================
         TAB 2: MODE SAKUBUN (KOREKSI SENSEI AI)
         ========================================================= -->
    <section id="writingTabSakubun" class="writing-tab-panel" <?= $activeTab === 'sakubun' ? '' : 'hidden' ?>>
        <?php $dailyTopic = $sakubunTopics[$dailyTopicIndex] ?? $sakubunTopics[0]; ?>
        <article class="jlpt-item-card sakubun-topic-card">
            <div class="vocab-head" style="justify-content:space-between; margin-bottom:10px;">
                <div>
                    <span class="eyebrow" style="margin:0;">Topik Harian Sakubun</span>
                    <h2 id="sakubunTopicTitle" style="margin:4px 0 0; font-size:1.3rem;"><?= esc($dailyTopic['title']) ?></h2>
                </div>
                <span class="romaji-pill" id="sakubunTopicLevel">JLPT <?= esc($dailyTopic['level']) ?></span>
            </div>

            <p id="sakubunTopicPrompt" class="sakubun-prompt-text"><?= esc($dailyTopic['prompt']) ?></p>

            <div class="sakubun-hints-wrap">
                <small class="sakubun-hints-label">Kosakata bantu (ketuk untuk sisipkan):</small>
                <div class="sakubun-hints-row" id="sakubunHintsRow"></div>
            </div>

            <div class="sakubun-topic-pills" id="sakubunTopicPills" aria-label="Pilih topik Sakubun">
                <?php foreach ($sakubunTopics as $idx => $topic): ?>
                    <button type="button"
                            class="filter-button <?= $idx === $dailyTopicIndex ? 'active' : '' ?>"
                            data-topic-index="<?= esc((string) $idx) ?>">
                        <?= $idx === $dailyTopicIndex ? '★ ' : '' ?><?= esc($topic['title']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </article>

        <article class="jlpt-item-card sakubun-editor-card">
            <form id="sakubunForm" action="<?= site_url('latihan-menulis/sakubun/check') ?>" method="post">
                <?= csrf_field() ?>
                <div class="vocab-head" style="justify-content:space-between; margin-bottom:8px;">
                    <label for="sakubunInput" style="font-weight:800;">Tulisan Bahasa Jepangmu</label>
                    <small class="sakubun-char-count"><span id="sakubunCharCount">0</span> / 1000 karakter</small>
                </div>

                <textarea id="sakubunInput"
                          name="text"
                          class="analyzer-textarea sakubun-textarea jp-readable"
                          rows="4"
                          maxlength="1000"
                          placeholder="Ketik 2–3 kalimat bahasa Jepang di sini... Contoh: 初めまして。私はアディと申します。"></textarea>

                <div class="sakubun-helper-bar">
                    <div class="sakubun-punct-group" aria-label="Sisipkan tanda baca Jepang">
                        <button type="button" class="filter-button sakubun-insert-btn" data-insert="。">。</button>
                        <button type="button" class="filter-button sakubun-insert-btn" data-insert="、">、</button>
                        <button type="button" class="filter-button sakubun-insert-btn" data-insert="？">？</button>
                    </div>
                    <div class="sakubun-quick-actions">
                        <button type="button" class="button secondary" id="sakubunSampleBtn">💡 Isi Contoh</button>
                        <button type="button" class="button secondary" id="sakubunSpeakInputBtn">🔊 Dengarkan</button>
                    </div>
                </div>

                <div class="sakubun-submit-row">
                    <button type="submit" class="button primary" id="sakubunSubmitBtn">✨ Periksa dengan Sensei AI</button>
                    <button type="button" class="button secondary" id="sakubunResetBtn">Bersihkan</button>
                </div>
            </form>
        </article>

        <article class="jlpt-item-card sakubun-result-card" id="sakubunResultCard" hidden aria-live="polite">
            <div class="vocab-head" style="justify-content:space-between; margin-bottom:10px;">
                <div>
                    <span class="eyebrow" style="margin:0;">Hasil Evaluasi Sensei AI</span>
                    <h2 style="margin:4px 0 0; font-size:1.25rem;">Koreksi &amp; Penjelasan</h2>
                </div>
                <span class="badge-category" id="sakubunSourceBadge">Sensei AI</span>
            </div>

            <div class="sakubun-correction-box">
                <div class="vocab-head" style="justify-content:space-between; margin-bottom:6px;">
                    <small style="font-weight:800; color:var(--muted);">Versi Perbaikan (Lebih Natural &amp; Tepat):</small>
                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                        <button type="button" class="button secondary sakubun-mini-btn" id="sakubunSpeakCorrectedBtn">🔊 Putar Audio</button>
                        <button type="button" class="button secondary sakubun-mini-btn" id="sakubunCopyCorrectedBtn">📋 Salin</button>
                    </div>
                </div>
                <p class="sakubun-corrected-jp jp-readable" id="sakubunCorrectedText"></p>
                <p class="sakubun-translation-id" id="sakubunTranslationText" hidden></p>
            </div>

            <div class="sakubun-explanation-wrap">
                <h3 style="margin:0 0 8px; font-size:1rem;">Penjelasan Kesalahan &amp; Saran Perbaikan</h3>
                <div class="ai-message-content sakubun-explanation-body" id="sakubunExplanationBody"></div>
            </div>
        </article>

        <section class="jlpt-item-card sakubun-history-card" id="sakubunHistorySection">
            <div class="vocab-head" style="justify-content:space-between; margin-bottom:12px;">
                <div>
                    <span class="eyebrow" style="margin:0;">Arsip Latihan</span>
                    <h2 style="margin:4px 0 0; font-size:1.2rem;">Riwayat Sakubun</h2>
                </div>
                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                    <span class="badge-category" id="sakubunStorageModeBadge">
                        <?= $userId > 0 ? 'Tersimpan di Akun' : 'Tersimpan di Browser (Tamu)' ?>
                    </span>
                    <button type="button" class="button secondary sakubun-mini-btn" id="sakubunClearHistoryBtn" hidden>🗑 Hapus Riwayat</button>
                </div>
            </div>
            <div id="sakubunHistoryList" class="sakubun-history-list"></div>
        </section>
    </section>
</main>

<script>
window.writingConfig = <?= json_encode([
    'userId'          => $userId,
    'activeTab'       => $activeTab,
    'writingItems'    => $writingItems,
    'sakubunTopics'   => $sakubunTopics,
    'dailyTopicIndex' => $dailyTopicIndex,
    'sakubunHistory'  => $sakubunHistory,
    'checkUrl'        => site_url('latihan-menulis/sakubun/check'),
    'deleteUrl'       => site_url('latihan-menulis/sakubun/delete'),
    'activityUrl'     => site_url('api/user/activity'),
], JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= base_url('assets/js/drawing-pad.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/drawing-pad.js') ?: '20261230' ?>"></script>
<script src="<?= base_url('assets/js/writing.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/writing.js') ?: '20261230' ?>"></script>
</body>
</html>
