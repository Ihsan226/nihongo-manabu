<?php
$title = $type === 'hiragana' ? 'Hiragana' : 'Katakana';
$glyph = $type === 'hiragana' ? 'あ' : 'ア';
$rowNames = [
    'vokal' => 'Vokal', 'ka' => 'K', 'sa' => 'S', 'ta' => 'T', 'na' => 'N',
    'ha' => 'H', 'ma' => 'M', 'ya' => 'Y', 'ra' => 'R', 'wa' => 'W', 'n' => 'N',
    'ga' => 'G', 'za' => 'Z', 'da' => 'D', 'ba' => 'B', 'pa' => 'P',
    'kya' => 'KY', 'sha' => 'SH', 'cha' => 'CH', 'nya' => 'NY', 'hya' => 'HY',
    'mya' => 'MY', 'rya' => 'RY', 'gya' => 'GY', 'ja' => 'J', 'bya' => 'BY', 'pya' => 'PY',
    'sokuon' => 'ッ', 'chouon' => 'ー', 'fa' => 'F', 'fyu' => 'FY', 'ti' => 'T/D', 'dyu' => 'DY',
    'wi' => 'W', 'va' => 'V', 'she' => 'SH/J/CH', 'tsa' => 'TS', 'kwa' => 'KW', 'gwa' => 'EX', 'spesial' => 'SP',
];
$sectionTitles = [
    'dasar'    => 'Dasar / Gojuon (46)',
    'dakuten'  => 'Dakuten & Handakuten (25)',
    'yoon'     => 'Kombinasi / Yoon (33)',
    'ekstensi' => $type === 'hiragana' ? 'Sokuon & Vokal Panjang (6)' : 'Tokushuon / Katakana Ekstensi (34)',
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css')?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?> ?>">
</head>
<body>
    <?= view('partials/navbar', ['active' => $type, 'glyph' => $glyph]) ?>

    <main class="shell kana-page">
        <section class="page-heading">
            <div>
                <p class="eyebrow">Materi <?= esc($title) ?> Lengkap</p>
                <h1><?= esc($title) ?></h1>
                <p>Ketuk sebuah huruf untuk melihat romaji, contoh kata, arti, dan cara mengingatnya.</p>
            </div>
            <div class="progress-chip" id="masteredCount">0 / <?= count($letters) ?> dikuasai</div>
        </section>

        <?php if ($letters === []): ?>
            <div class="empty-state">
                <strong>Data belum tersedia.</strong>
                <p>Jalankan migrasi dan seeder <code><?= esc($title) ?>Seeder</code> untuk mengisi 104 karakter.</p>
            </div>
        <?php else: ?>
            <div class="filter-bar" aria-label="Filter kategori <?= esc($title) ?>">
                <button class="filter-button active" type="button" data-kana-filter="all">Semua (<?= esc($counts['all']) ?>)</button>
                <button class="filter-button" type="button" data-kana-filter="dasar">Dasar / Seion (<?= esc($counts['dasar']) ?>)</button>
                <button class="filter-button" type="button" data-kana-filter="dakuten">Dakuten &amp; Handakuten (<?= esc($counts['dakuten']) ?>)</button>
                <button class="filter-button" type="button" data-kana-filter="yoon">Kombinasi / Yoon (<?= esc($counts['yoon']) ?>)</button>
                <button class="filter-button" type="button" data-kana-filter="ekstensi">Ekstensi / Spesial (<?= esc($counts['ekstensi'] ?? 0) ?>)</button>
                <button class="filter-button" type="button" data-kana-filter="similar">Huruf Mirip / Rawan Tertukar</button>
                <button class="filter-button srs-due-btn" type="button" data-kana-filter="due" id="kanaDueBtn">
                    Ulasan Jatuh Tempo (<span id="kanaDueCount"><?= esc($dueCount ?? 0) ?></span>)
                </button>
                <button class="button secondary" type="button" id="kanaQuickQuizToggle" style="min-height:36px; padding:6px 12px; font-size:.82rem;">
                    <?= ui_icon('headphones', 14) ?><span>Kuis Cepat Audio</span>
                </button>
            </div>

            <section id="kanaQuickQuizPanel" class="jlpt-item-card" hidden style="margin-bottom:16px;">
                <div class="vocab-head" style="justify-content:space-between; margin-bottom:10px;">
                    <div>
                        <strong style="font-size:1rem;">Mode Kuis Cepat / Audio Recognition</strong>
                        <small style="display:block; color:var(--muted);">Dengarkan pelafalan huruf lalu pilih karakter yang tepat.</small>
                    </div>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <span class="romaji-pill" id="kanaQuizScore">Skor: 0 / 0</span>
                        <button type="button" class="button secondary prep-mini-btn" id="kanaQuizPlayBtn"><?= ui_icon('volume-2', 14) ?><span>Putar Audio</span></button>
                    </div>
                </div>
                <div id="kanaQuizOptions" class="quiz-options" style="display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:10px;"></div>
                <div id="kanaQuizFeedback" class="quiz-feedback" hidden style="margin-top:10px;"></div>
            </section>

            <div class="kana-layout">
                <div class="kana-sections">
                    <?php foreach ($groups as $kategori => $rows): ?>
                        <?php if ($rows === []) continue; ?>
                        <?php $isYoon = $kategori === 'yoon'; ?>
                        <section class="kana-grid kana-section" data-kategori="<?= esc($kategori) ?>" aria-label="<?= esc($sectionTitles[$kategori]) ?>">
                            <h2 class="kana-section-title"><?= esc($sectionTitles[$kategori]) ?></h2>
                            <?php foreach ($rows as $baris => $items): ?>
                                <?php $byColumn = array_column($items, null, 'kolom'); ?>
                                <div class="kana-row <?= $isYoon ? 'yoon-row' : '' ?>">
                                    <div class="row-label"><?= esc($rowNames[$baris] ?? strtoupper($baris)) ?></div>
                                    <?php $cols = $isYoon ? ['a', 'u', 'o'] : ['a', 'i', 'u', 'e', 'o']; ?>
                                    <?php foreach ($cols as $column): ?>
                                        <?php if (isset($byColumn[$column])): ?>
                                            <?php $item = $byColumn[$column]; ?>
                                            <button
                                                type="button"
                                                class="kana-cell"
                                                data-letter="<?= esc($item['karakter']) ?>"
                                                data-romaji="<?= esc($item['romaji']) ?>"
                                                data-word="<?= esc($item['contoh_kata'] ?? '') ?>"
                                                data-meaning="<?= esc($item['arti_contoh'] ?? '') ?>"
                                                data-memory="<?= esc($item['cara_mengingat'] ?? '') ?>"
                                            >
                                                <span class="kana-glyph"><?= esc($item['karakter']) ?></span>
                                                <span class="kana-romaji"><?= esc($item['romaji']) ?></span>
                                                <span class="mastered-dot" aria-hidden="true"></span>
                                                <?php if (in_array($item['romaji'], ['shi', 'chi', 'tsu', 'fu'], true)): ?>
                                                    <span class="exception-dot" title="Pengecualian bunyi"></span>
                                                <?php endif; ?>
                                            </button>
                                        <?php else: ?>
                                            <span class="kana-cell empty" aria-hidden="true"></span>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                            <div class="column-headings <?= $isYoon ? 'yoon-row' : '' ?>" aria-hidden="true">
                                <?php if ($isYoon): ?>
                                    <span></span><span>ya</span><span>yu</span><span>yo</span>
                                <?php else: ?>
                                    <span></span><span>a</span><span>i</span><span>u</span><span>e</span><span>o</span>
                                <?php endif; ?>
                            </div>
                        </section>
                    <?php endforeach; ?>
                </div>

                <aside class="detail-panel" id="detailPanel" aria-live="polite">
                    <div class="panel-tabs">
                        <button type="button" class="panel-tab active" data-panel-tab="info">Detail &amp; SRS</button>
                        <button type="button" class="panel-tab" data-panel-tab="draw">Latihan Menulis</button>
                    </div>

                    <div id="kanaTabInfo">
                        <p class="detail-kicker">Huruf dipilih</p>
                        <div class="detail-letter" id="detailLetter">—</div>
                        <dl>
                            <div><dt>Romaji</dt><dd id="detailRomaji">—</dd></div>
                            <div><dt>Contoh kata</dt><dd id="detailWord">—</dd></div>
                            <div><dt>Arti</dt><dd id="detailMeaning">—</dd></div>
                            <div><dt>Cara mengingat</dt><dd id="detailMemory">Ketuk salah satu huruf di sebelah kiri.</dd></div>
                        </dl>
                        <div class="srs-box">
                            <p class="srs-status" id="srsStatusText">Pilih tingkat kemudahan ulasan (SRS):</p>
                            <div class="srs-actions">
                                <button type="button" class="srs-btn hard" data-srs-ease="hard" disabled>Sulit<small>1 hr</small></button>
                                <button type="button" class="srs-btn good" data-srs-ease="good" disabled>Lumayan<small>3 hr</small></button>
                                <button type="button" class="srs-btn easy" data-srs-ease="easy" disabled>Mudah<small>7/30 hr</small></button>
                            </div>
                        </div>
                        <div style="margin-top:12px;">
                            <a class="card-action-pill" id="kanaAskAiBtn" href="<?= site_url('tutor') ?>" style="width:100%; justify-content:center;">
                                <?= ui_icon('bot', 14) ?><span>Tanya Sensei AI</span><?= ui_icon('arrow-right', 13) ?>
                            </a>
                        </div>
                    </div>

                    <div id="kanaTabDraw" hidden>
                        <p class="detail-kicker">Latihan Menulis (Drawing Pad)</p>
                        <div class="draw-stage">
                            <span class="draw-guide-char" id="kanaGuideChar">あ</span>
                            <canvas id="kanaDrawCanvas" width="240" height="240"></canvas>
                        </div>
                        <div class="draw-controls">
                            <button type="button" class="button secondary" id="kanaUndoBtn">↩ Undo</button>
                            <button type="button" class="button secondary" id="kanaClearBtn">Hapus</button>
                            <button type="button" class="button secondary" id="kanaGuideBtn">Panduan: On</button>
                            <button type="button" class="button primary" id="kanaAnimateBtn">▶ Animasi</button>
                        </div>
                    </div>
                </aside>
            </div>
        <?php endif; ?>
    </main>

    <script>
        window.kanaConfig = <?= json_encode([
            'type' => $type,
            'srsMap' => $srsMap ?? [],
            'srsReviewUrl' => site_url('api/srs/review'),
            'activityUrl' => site_url('api/user/activity'),
        ], JSON_UNESCAPED_UNICODE) ?>;
    </script>
    <script src="<?= base_url('assets/js/drawing-pad.js')?v=<?= @filemtime(FCPATH . 'assets/js/drawing-pad.js') ?: '20270101' ?> ?>"></script>
    <script src="<?= base_url('assets/js/kana.js')?v=<?= @filemtime(FCPATH . 'assets/js/kana.js') ?: '20270101' ?> ?>"></script>
</body>
</html>
