<?php
$flashcardBase = site_url('kosakata/flashcard');
$flashcardUrl = $activeCategory !== null
    ? $flashcardBase . '?kategori=' . rawurlencode($activeCategory)
    : $flashcardBase;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kosakata — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css')?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?> ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'kosakata', 'glyph' => '語']) ?>

<main class="shell module-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Tango Sehari-hari &amp; Kerja</p>
            <h1>Kosakata</h1>
            <p><?= count($items) ?> kata praktis lengkap dengan hiragana, bentuk sopan, contoh kalimat, dan audio pengucapan.</p>
        </div>
        <div class="hero-actions" style="margin-top:0;">
            <button type="button" class="button secondary" id="openConjDrillBtn">⚡ Mini Drill Konjugasi (60d)</button>
            <a class="button primary" id="flashcardLink" data-base-url="<?= esc($flashcardBase) ?>" data-category="<?= esc($activeCategory ?? '') ?>" href="<?= esc($flashcardUrl) ?>">
                Mode Kartu Kilat
            </a>
        </div>
    </section>

    <div class="level-filter-row" aria-label="Filter Level JLPT">
        <span class="level-label">Level JLPT:</span>
        <a class="level-pill <?= ($activeLevel ?? null) === null ? 'active' : '' ?>" href="<?= site_url('kosakata') ?>">Semua</a>
        <?php foreach (($levels ?? ['N5','N4','N3','N2','N1']) as $lvl): ?>
            <a class="level-pill <?= ($activeLevel ?? null) === $lvl ? 'active' : '' ?>" href="<?= site_url('kosakata?level=' . $lvl) ?>"><?= esc($lvl) ?></a>
        <?php endforeach; ?>
    </div>

    <div class="filter-bar" aria-label="Kategori kosakata">
        <a class="filter-button <?= $activeCategory === null ? 'active' : '' ?>" href="<?= site_url('kosakata') ?>">
            Semua (<?= esc($totalCount) ?>)
        </a>
        <?php foreach ($categoryCounts as $category => $cnt): ?>
            <a class="filter-button <?= $activeCategory === $category ? 'active' : '' ?>" href="<?= site_url('kosakata/kategori/' . rawurlencode($category)) ?>">
                <?= esc(ucfirst($category)) ?> (<?= esc($cnt) ?>)
            </a>
        <?php endforeach; ?>
    </div>

    <div class="vocab-toolbar">
        <input
            type="search"
            id="vocabSearch"
            class="vocab-search"
            placeholder="Cari arti Indonesia, romaji, atau kanji/hiragana..."
            aria-label="Cari kosakata"
        >
        <button type="button" class="filter-button" id="vocabFavFilter">
            ★ Tersimpan / Favorit (<span id="vocabFavCount">0</span>)
        </button>
        <button type="button" class="filter-button srs-due-btn" id="vocabDueFilter">
            🔔 Ulasan Jatuh Tempo (<span id="vocabDueCount"><?= esc($dueCount ?? 0) ?></span>)
        </button>
        <label class="vocab-toggle">
            <input type="checkbox" id="vocabHideToggle">
            <span>Sembunyikan Arti / Romaji</span>
        </label>
    </div>

    <section class="vocab-list" id="vocabList" aria-label="Daftar kosakata">
        <?php foreach ($items as $vIdx => $item): ?>
            <?php
            $kanji = $item['kanji'] ?: $item['kata'];
            $hiragana = $item['hiragana'] ?: '';
            $romaji = $item['romaji'] ?: '';
            $arti = $item['arti'] ?: '';
            $jenis = $item['jenis_kata'] ?: 'Kosakata';
            $sopan = $item['bentuk_sopan'] ?: '';
            $contoh = $item['contoh_kalimat'] ?: '';
            $romajiContoh = $item['romaji_contoh'] ?: '';
            $artiContoh = $item['arti_contoh'] ?: ($item['arti_kalimat'] ?: '');
            $golongan = $item['golongan_kata'] ?: 'other';
            $pitchRaw = trim((string) ($item['pitch_accent'] ?? ''));
            $pitchParts = $pitchRaw !== '' ? array_values(array_filter(explode('-', strtoupper($pitchRaw)))) : [];
            ?>
            <article
                class="vocab-row"
                <?= $vIdx >= 60 ? 'hidden data-paged-hidden="1"' : '' ?>
                data-id="<?= esc($item['id']) ?>"
                data-word="<?= esc($kanji) ?>"
                data-hiragana="<?= esc($hiragana) ?>"
                data-romaji="<?= esc($romaji) ?>"
                data-arti="<?= esc($arti) ?>"
                data-jenis="<?= esc($jenis) ?>"
                data-golongan="<?= esc($golongan) ?>"
                data-sopan="<?= esc($sopan) ?>"
                data-search="<?= esc(mb_strtolower($kanji . ' ' . $hiragana . ' ' . $romaji . ' ' . $arti)) ?>"
            >
                <div class="vocab-main">
                    <div class="vocab-head">
                        <strong class="vocab-kanji"><?= esc($kanji) ?></strong>
                        <?php if ($hiragana !== '' && $hiragana !== $kanji): ?>
                            <span class="vocab-hira"><?= esc($hiragana) ?></span>
                        <?php endif; ?>
                        <?php if ($pitchParts !== []): ?>
                            <span class="pitch-viz" title="Pola Pitch Accent: <?= esc($pitchRaw) ?>" aria-label="Pitch Accent <?= esc($pitchRaw) ?>">
                                <?php foreach ($pitchParts as $pIdx => $pLevel): ?>
                                    <span class="pitch-mora <?= $pLevel === 'H' ? 'high' : 'low' ?>"></span>
                                <?php endforeach; ?>
                            </span>
                        <?php endif; ?>
                        <span class="badge-category"><?= esc($jenis) ?></span>
                        <button type="button" class="audio-btn" data-speak="<?= esc($hiragana !== '' ? $hiragana : $kanji) ?>" title="Dengarkan pengucapan kata" aria-label="Putar audio kata">🔊</button>
                        <button type="button" class="audio-btn speech-inline-btn" data-target="<?= esc($kanji) ?>" data-alt="<?= esc($hiragana) ?>" title="Latih Pengucapan (Shadowing)" aria-label="Latih pengucapan">🎤</button>
                        <button type="button" class="vocab-detail-btn" title="Konjugasi &amp; Ulasan SRS"><?= $golongan !== 'other' ? 'Konjugasi &amp; SRS' : 'Ulas SRS' ?></button>
                    </div>
                    <div class="speech-result" hidden></div>
                    <?php if ($sopan !== ''): ?>
                        <small class="vocab-polite">Bentuk sopan: <strong><?= esc($sopan) ?></strong></small>
                    <?php endif; ?>
                    <?php if ($contoh !== ''): ?>
                        <div class="vocab-example">
                            <span class="vocab-example-jp">
                                <?= esc($contoh) ?>
                                <button type="button" class="audio-btn small" data-speak="<?= esc($contoh) ?>" title="Dengarkan contoh kalimat" aria-label="Putar audio kalimat">🔊</button>
                            </span>
                            <?php if ($romajiContoh !== ''): ?>
                                <small class="vocab-hideable"><?= esc($romajiContoh) ?></small>
                            <?php endif; ?>
                            <?php if ($artiContoh !== ''): ?>
                                <small class="vocab-hideable"><?= esc($artiContoh) ?></small>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="vocab-meaning">
                    <span class="romaji vocab-hideable"><?= esc($romaji) ?></span>
                    <span class="vocab-arti vocab-hideable"><?= esc($arti) ?></span>
                </div>

                <button class="memory-button" type="button" data-word="<?= esc($kanji) ?>" title="Simpan ke favorit" aria-label="Tandai kata favorit">☆</button>
            </article>
        <?php endforeach; ?>
    </section>
    <?php if (count($items) > 60): ?>
        <div id="vocabLoadMoreWrap" style="margin-top:16px; text-align:center;">
            <button type="button" class="button secondary" id="vocabLoadMoreBtn">Muat Lebih Banyak Kosakata (<?= count($items) - 60 ?> tersisa)</button>
        </div>
    <?php endif; ?>
</main>

<!-- MODAL DETAIL KOSAKATA & TABEL KONJUGASI -->
<div class="modal-backdrop" id="vocabModal" hidden>
    <div class="modal-card">
        <div class="modal-head">
            <div>
                <span class="badge-category" id="vmJenis">—</span>
                <h2 id="vmWord" style="margin:6px 0 0; font-size:2rem;">—</h2>
                <small id="vmReading" style="color:var(--muted); font-weight:700;">—</small>
            </div>
            <div class="hero-actions" style="margin-top:0;">
                <button type="button" class="audio-btn" id="vmAudioBtn" title="Dengarkan">🔊</button>
                <button type="button" class="audio-btn speech-btn" id="vmSpeechBtn" title="Latih Pelafalan">🎤</button>
                <a class="card-action-pill" id="vmAskAiBtn" href="<?= site_url('tutor') ?>" style="margin-top:0;">
                    <?= ui_icon('bot', 14) ?><span>Tanya Sensei AI</span>
                </a>
                <button type="button" class="button secondary" id="vmCloseBtn" style="min-height:36px; padding:6px 12px;">✕</button>
            </div>
        </div>
        <div class="speech-result" id="vmSpeechResult" hidden></div>
        <p id="vmArti" style="font-weight:800; font-size:1.1rem; margin:8px 0;"></p>

        <div id="vmConjugationWrap" hidden>
            <h3 style="margin:14px 0 8px; font-size:1rem;">Tabel Konjugasi Lengkap</h3>
            <div class="conj-grid" id="vmConjGrid"></div>
        </div>

        <div class="srs-box" style="margin-top:16px;">
            <p class="srs-status" id="vmSrsStatus">Simpan ke jadwal ulasan SRS:</p>
            <div class="srs-actions">
                <button type="button" class="srs-btn hard" data-vm-srs="hard">Sulit<small>1 hr</small></button>
                <button type="button" class="srs-btn good" data-vm-srs="good">Lumayan<small>3 hr</small></button>
                <button type="button" class="srs-btn easy" data-vm-srs="easy">Mudah<small>7/30 hr</small></button>
            </div>
        </div>
        <div id="vmNotesMount"></div>
    </div>
</div>

<!-- MODAL MINI DRILL KONJUGASI 60 DETIK -->
<div class="modal-backdrop" id="drillModal" hidden>
    <div class="modal-card">
        <div class="modal-head">
            <div>
                <p class="eyebrow" style="margin:0;">Permainan Cepat</p>
                <h2 style="margin:4px 0 0;">Mini Drill Konjugasi (60 Detik)</h2>
            </div>
            <div class="hero-actions" style="margin-top:0;">
                <span class="exam-timer" id="drillTimer" style="padding:6px 12px; font-size:1.1rem; margin:0;">01:00</span>
                <button type="button" class="button secondary" id="drillCloseBtn" style="min-height:36px; padding:6px 12px;">✕</button>
            </div>
        </div>

        <div id="drillPlayArea" style="margin-top:14px;">
            <div class="vocab-head" style="justify-content:space-between;">
                <span class="romaji-pill" id="drillScoreBadge">Skor: 0 · Combo: 0x</span>
                <span class="badge-category" id="drillTargetForm">Bentuk: ~te</span>
            </div>
            <div class="drill-prompt">
                <strong id="drillBaseWord" style="font-size:2.4rem;">食べる</strong>
                <small id="drillBaseMeta" style="color:var(--muted);">たべる (taberu) — makan</small>
            </div>
            <form id="drillAnswerForm" style="display:flex; gap:8px; margin-top:12px;">
                <input type="text" id="drillInput" class="vocab-search" placeholder="Ketik jawaban (Hiragana/Kanji atau Romaji)..." autocomplete="off">
                <button type="submit" class="button primary">Cek</button>
            </form>
            <div class="quiz-options" id="drillQuickChoices" style="margin-top:10px;"></div>
            <div class="quiz-feedback" id="drillFeedback" hidden></div>
        </div>
    </div>
</div>

<script>
window.vocabSrsConfig = <?= json_encode([
    'srsMap' => $srsMap ?? [],
    'srsReviewUrl' => site_url('api/srs/review'),
    'activityUrl' => site_url('api/user/activity'),
], JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= base_url('assets/js/conjugator.js')?v=<?= @filemtime(FCPATH . 'assets/js/conjugator.js') ?: '20270101' ?> ?>"></script>
<script src="<?= base_url('assets/js/speech-checker.js')?v=<?= @filemtime(FCPATH . 'assets/js/speech-checker.js') ?: '20270101' ?> ?>"></script>
<script src="<?= base_url('assets/js/modules.js')?v=<?= @filemtime(FCPATH . 'assets/js/modules.js') ?: '20270101' ?> ?>"></script>
</body>
</html>
