<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kamus Mini &amp; Pemecah Kalimat — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261226' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'analyzer', 'glyph' => '析']) ?>

<main class="shell module-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Furigana &amp; Token Analyzer</p>
            <h1>Kamus Mini &amp; Pemecah Kalimat</h1>
            <p>Tempel atau ketik kalimat bahasa Jepang untuk melihat Furigana, Romaji, sorotan jenis kata, dan arti per katanya.</p>
        </div>
    </section>

    <section class="jlpt-item-card" style="margin-bottom:20px;">
        <div class="vocab-head" style="margin-bottom:10px;">
            <strong style="font-size:.9rem; color:var(--muted);">Contoh Cepat:</strong>
            <?php foreach ($examples as $ex): ?>
                <button type="button" class="filter-button analyzer-sample-btn" data-sample="<?= esc($ex['text']) ?>">
                    <?= esc($ex['label']) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <form id="analyzerForm">
            <textarea id="analyzerInput" class="analyzer-textarea" rows="3" placeholder="Contoh: 私は毎日学校で日本語を勉強します。">私はイフサンです。毎日学校で日本語を勉強します。</textarea>
            <div class="hero-actions" style="margin-top:12px;">
                <button type="submit" class="button primary">Analisis Kalimat</button>
                <button type="button" class="button secondary" id="analyzerSpeakBtn">🔊 Dengarkan Kalimat</button>
            </div>
        </form>
    </section>

    <section id="analyzerResult" hidden>
        <article class="jlpt-item-card" style="margin-bottom:18px;">
            <p class="eyebrow">Hasil Furigana &amp; Romaji</p>
            <div class="analyzer-ruby-box" id="analyzerRubyBox"></div>
            <p class="analyzer-romaji" id="analyzerFullRomaji"></p>
        </article>

        <div class="analyzer-legend">
            <span class="token-pill pos-partikel">Partikel (Klik ke detail)</span>
            <span class="token-pill pos-kerja">Kata Kerja</span>
            <span class="token-pill pos-sifat">Kata Sifat</span>
            <span class="token-pill pos-benda">Kata Benda / Lainnya</span>
        </div>

        <h2>Rincian Kata per Kata</h2>
        <div class="analyzer-token-grid" id="analyzerTokenGrid"></div>
    </section>
</main>

<script>
window.analyzerConfig = <?= json_encode([
    'parseUrl' => site_url('api/analyzer/parse'),
    'particleBaseUrl' => site_url('partikel'),
], JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= base_url('assets/js/analyzer.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/analyzer.js') ?: '20261226' ?>"></script>
</body>
</html>
