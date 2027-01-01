<?php
$backUrl = $activeCategory !== null
    ? site_url('kosakata/kategori/' . rawurlencode($activeCategory))
    : site_url('kosakata');
$cardsData = array_map(static fn(array $item): array => [
    'id'            => (string) $item['id'],
    'word'          => $item['kanji'] ?: $item['kata'],
    'hiragana'      => $item['hiragana'] ?: '',
    'romaji'        => $item['romaji'],
    'meaning'       => $item['arti'],
    'jenis'         => $item['jenis_kata'] ?: 'Kosakata',
    'sopan'         => $item['bentuk_sopan'] ?: '',
    'contoh'        => $item['contoh_kalimat'] ?: '',
    'romajiContoh'  => $item['romaji_contoh'] ?: '',
    'artiContoh'    => $item['arti_contoh'] ?: ($item['arti_kalimat'] ?: ''),
], $items);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Flashcard Kosakata — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'kosakata', 'glyph' => '語']) ?>

<main class="shell module-page flashcard-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">
                Latihan Mandiri
                <?php if ($onlyFavorites): ?>
                    · Kartu Favorit (★)
                <?php elseif ($activeCategory !== null): ?>
                    · Kategori <?= esc(ucfirst($activeCategory)) ?>
                <?php else: ?>
                    · Semua Kategori
                <?php endif; ?>
            </p>
            <h1>Kartu Kilat</h1>
        </div>
        <a class="back-link" href="<?= esc($backUrl) ?>">← Kembali ke daftar</a>
    </section>

    <div class="flashcard" id="flashcard" role="button" tabindex="0" aria-label="Balik kartu kosakata">
        <div class="flashcard-inner">
            <div class="flashcard-face flashcard-front">
                <span class="badge-category" id="flashJenis">—</span>
                <span class="flash-word" id="flashFront">—</span>
                <span class="flash-hira" id="flashHira"></span>
                <button type="button" class="button secondary flash-audio-btn" id="flashAudioWord">🔊 Dengarkan Kata</button>
            </div>
            <div class="flashcard-face flashcard-back">
                <strong id="flashRomaji">—</strong>
                <span class="flash-meaning" id="flashMeaning">—</span>
                <small class="flash-polite" id="flashSopan"></small>
                <div class="flash-example-box" id="flashExampleBox">
                    <p class="flash-ex-jp" id="flashContoh"></p>
                    <small class="flash-ex-rm" id="flashRomajiContoh"></small>
                    <small class="flash-ex-id" id="flashArtiContoh"></small>
                    <button type="button" class="button secondary flash-audio-btn" id="flashAudioSentence">🔊 Dengarkan Kalimat</button>
                    <button type="button" class="button secondary flash-audio-btn speech-btn" id="flashSpeechSentence">🎤 Latih Pelafalan</button>
                </div>
                <div class="speech-result" id="flashSpeechResult" hidden></div>
                <div class="srs-actions" id="flashSrsActions" style="margin-top:10px; width:100%; max-width:420px;">
                    <button type="button" class="srs-btn hard" data-flash-srs="hard">Sulit<small>1 hr</small></button>
                    <button type="button" class="srs-btn good" data-flash-srs="good">Lumayan<small>3 hr</small></button>
                    <button type="button" class="srs-btn easy" data-flash-srs="easy">Mudah<small>7/30 hr</small></button>
                </div>
            </div>
        </div>
    </div>

    <div class="flashcard-controls">
        <button class="button secondary" id="flashPrev" type="button">← Sebelumnya</button>
        <div class="flashcard-mid">
            <span id="flashCount">1 / 1</span>
            <button class="button secondary" id="flashShuffle" type="button">🔀 Acak Kartu</button>
        </div>
        <button class="button primary" id="flashNext" type="button">Berikutnya →</button>
    </div>
</main>

<script>
window.vocabCards = <?= json_encode($cardsData, JSON_UNESCAPED_UNICODE) ?>;
window.vocabFlashcardFavoritesOnly = <?= $onlyFavorites ? 'true' : 'false' ?>;
window.vocabSrsConfig = <?= json_encode([
    'srsMap' => $srsMap ?? [],
    'srsReviewUrl' => site_url('api/srs/review'),
    'activityUrl' => site_url('api/user/activity'),
], JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= base_url('assets/js/speech-checker.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/speech-checker.js') ?: '20270101' ?>"></script>
<script src="<?= base_url('assets/js/modules.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/modules.js') ?: '20270101' ?>"></script>
</body>
</html>
