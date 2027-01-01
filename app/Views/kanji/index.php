<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kanji JLPT N5 — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css')?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?> ?>">
</head>
<body>
    <?= view('partials/navbar', ['active' => 'kanji', 'glyph' => '日']) ?>

    <main class="shell kana-page">
        <section class="page-heading">
            <div>
                <p class="eyebrow">Kanji Dasar JLPT N5</p>
                <h1>Kanji</h1>
                <p>Ketuk sebuah karakter Kanji untuk melihat onyomi, kunyomi, arti, contoh kata, dan cara mengingatnya.</p>
            </div>
            <div class="progress-chip" id="kanjiMasteredCount">0 / <?= count($kanji) ?> dikuasai</div>
        </section>

        <div class="level-filter-row" aria-label="Filter Level JLPT">
            <span class="level-label">Level JLPT:</span>
            <a class="level-pill <?= ($activeLevel ?? null) === null ? 'active' : '' ?>" href="<?= site_url('kanji') ?>">Semua</a>
            <?php foreach (($levels ?? ['N5','N4','N3','N2','N1']) as $lvl): ?>
                <a class="level-pill <?= ($activeLevel ?? null) === $lvl ? 'active' : '' ?>" href="<?= site_url('kanji?level=' . $lvl) ?>"><?= esc($lvl) ?></a>
            <?php endforeach; ?>
        </div>

        <?php if ($kanji === []): ?>
            <div class="empty-state">
                <strong>Data belum tersedia.</strong>
                <p>Jalankan seeder <code>KanjiSeeder</code> untuk mengisi 104 karakter Kanji.</p>
            </div>
        <?php else: ?>
            <div class="filter-bar" aria-label="Filter kategori Kanji">
                <button class="filter-button active" type="button" data-kanji-filter="all">Semua (<?= count($kanji) ?>)</button>
                <?php foreach ($categories as $category): ?>
                    <button class="filter-button" type="button" data-kanji-filter="<?= esc($category) ?>">
                        <?= esc($category) ?> (<?= esc($categoryCounts[$category] ?? 0) ?>)
                    </button>
                <?php endforeach; ?>
                <button class="filter-button srs-due-btn" type="button" data-kanji-filter="due" id="kanjiDueBtn">
                    🔔 Ulasan Jatuh Tempo (<span id="kanjiDueCount"><?= esc($dueCount ?? 0) ?></span>)
                </button>
            </div>

            <div class="kana-layout">
                <section class="kanji-panel-grid" aria-label="Daftar Kanji">
                    <div class="kanji-grid-cards" id="kanjiGridCards">
                        <?php foreach ($kanji as $kIdx => $item): ?>
                            <?php
                            $kat = $item['kategori'] ?? $item['category'] ?? 'Angka & Waktu';
                            $on = $item['onyomi'] ?? $item['bacaan_on'] ?? '—';
                            $kun = $item['kunyomi'] ?? $item['bacaan_kun'] ?? '—';
                            $memory = $item['cara_mengingat'] ?? '';
                            ?>
                            <button
                                type="button"
                                class="kanji-cell"
                                <?= $kIdx >= 120 ? 'hidden data-paged-hidden="1"' : '' ?>
                                data-id="<?= esc($item['id']) ?>"
                                data-karakter="<?= esc($item['karakter']) ?>"
                                data-onyomi="<?= esc($on ?: '—') ?>"
                                data-kunyomi="<?= esc($kun ?: '—') ?>"
                                data-arti="<?= esc($item['arti']) ?>"
                                data-word="<?= esc($item['contoh_kata'] ?? '—') ?>"
                                data-meaning="<?= esc($item['arti_contoh'] ?? '—') ?>"
                                data-memory="<?= esc($memory) ?>"
                                data-category="<?= esc($kat) ?>"
                            >
                                <span class="kanji-glyph"><?= esc($item['karakter']) ?></span>
                                <span class="kanji-cell-arti"><?= esc($item['arti']) ?></span>
                                <span class="mastered-dot" aria-hidden="true"></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($kanji) > 120): ?>
                        <div id="kanjiLoadMoreWrap" style="margin-top:16px; text-align:center;">
                            <button type="button" class="button secondary" id="kanjiLoadMoreBtn">Muat Lebih Banyak Kanji (<?= count($kanji) - 120 ?> tersisa)</button>
                        </div>
                    <?php endif; ?>
                </section>

                <aside class="detail-panel" id="kanjiDetailPanel" aria-live="polite">
                    <div class="panel-tabs">
                        <button type="button" class="panel-tab active" data-kanji-tab="info">Detail &amp; SRS</button>
                        <button type="button" class="panel-tab" data-kanji-tab="draw">Latihan Menulis</button>
                    </div>

                    <div id="kanjiTabInfo">
                        <p class="detail-kicker">Huruf dipilih</p>
                        <div class="detail-letter" id="kanjiDetailLetter">—</div>
                        <dl>
                            <div><dt>Onyomi &amp; Kunyomi</dt><dd id="kanjiDetailReadings">—</dd></div>
                            <div><dt>Arti</dt><dd id="kanjiDetailArti">—</dd></div>
                            <div><dt>Contoh kata</dt><dd id="kanjiDetailWord">—</dd></div>
                            <div><dt>Cara mengingat</dt><dd id="kanjiDetailMemory">Ketuk salah satu karakter Kanji di sebelah kiri.</dd></div>
                        </dl>
                        <div class="srs-box">
                            <p class="srs-status" id="kanjiSrsStatus">Pilih tingkat kemudahan ulasan (SRS):</p>
                            <div class="srs-actions">
                                <button type="button" class="srs-btn hard" data-kanji-srs="hard" disabled>Sulit<small>1 hr</small></button>
                                <button type="button" class="srs-btn good" data-kanji-srs="good" disabled>Lumayan<small>3 hr</small></button>
                                <button type="button" class="srs-btn easy" data-kanji-srs="easy" disabled>Mudah<small>7/30 hr</small></button>
                            </div>
                        </div>
                        <div style="margin-top:12px;">
                            <a class="card-action-pill" id="kanjiAskAiBtn" href="<?= site_url('tutor') ?>" style="width:100%; justify-content:center;">
                                <?= ui_icon('bot', 14) ?><span>Tanya Sensei AI</span><?= ui_icon('arrow-right', 13) ?>
                            </a>
                        </div>
                        <div id="kanjiNotesMount"></div>
                    </div>

                    <div id="kanjiTabDraw" hidden>
                        <p class="detail-kicker">Latihan Menulis &amp; Urutan Guratan</p>
                        <div class="draw-stage">
                            <span class="draw-guide-char" id="kanjiGuideChar">日</span>
                            <div class="hanzi-anim-overlay" id="kanjiHanziBox" hidden></div>
                            <canvas id="kanjiDrawCanvas" width="240" height="240"></canvas>
                        </div>
                        <div class="draw-controls">
                            <button type="button" class="button secondary" id="kanjiUndoBtn">↩ Undo</button>
                            <button type="button" class="button secondary" id="kanjiClearBtn">Hapus</button>
                            <button type="button" class="button secondary" id="kanjiGuideBtn">Panduan: On</button>
                            <button type="button" class="button primary" id="kanjiAnimateBtn">▶ Kakijun</button>
                        </div>
                    </div>
                </aside>
            </div>
        <?php endif; ?>
    </main>

    <script>
        window.kanjiSrsConfig = <?= json_encode([
            'srsMap' => $srsMap ?? [],
            'srsReviewUrl' => site_url('api/srs/review'),
            'activityUrl' => site_url('api/user/activity'),
        ], JSON_UNESCAPED_UNICODE) ?>;
    </script>
    <script src="https://cdn.jsdelivr.net/npm/hanzi-writer@3.5/dist/hanzi-writer.min.js"></script>
    <script src="<?= base_url('assets/js/drawing-pad.js')?v=<?= @filemtime(FCPATH . 'assets/js/drawing-pad.js') ?: '20270101' ?> ?>"></script>
    <script src="<?= base_url('assets/js/modules.js')?v=<?= @filemtime(FCPATH . 'assets/js/modules.js') ?: '20270101' ?> ?>"></script>
</body>
</html>
