<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($scenario['judul']) ?> — Kaiwa</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'kaiwa', 'glyph' => '話']) ?>

<main class="shell module-page" style="max-width:860px;">
    <a class="back-link" href="<?= site_url('kaiwa') ?>">← Kembali ke daftar Skenario</a>

    <section class="page-heading" style="margin-bottom:16px;">
        <div>
            <p class="eyebrow"><?= $scenario['kategori'] === 'mensetsu' ? 'Wawancara Kerja (Mensetsu)' : 'Percakapan Harian' ?> · JLPT <?= esc($scenario['level']) ?></p>
            <h1><?= esc($scenario['judul']) ?></h1>
            <p><?= esc($scenario['deskripsi']) ?></p>
        </div>
    </section>

    <div class="vocab-toolbar">
        <label class="vocab-toggle">
            <input type="checkbox" id="kaiwaShowSub" checked>
            <span>Tampilkan Romaji &amp; Terjemahan</span>
        </label>
        <label class="vocab-toggle">
            <span>Kecepatan Audio:</span>
            <select id="kaiwaRate" style="border:0; background:transparent; font-weight:800; color:var(--ink);">
                <option value="1.0" selected>1.0x (Normal)</option>
                <option value="0.85">0.85x (Pelan)</option>
            </select>
        </label>
        <span class="progress-chip" id="kaiwaProgress">Giliran 1 / <?= count($scenario['turns']) ?></span>
    </div>

    <div class="kaiwa-arena" id="kaiwaArena">
        <div class="kaiwa-chat" id="kaiwaChatBox"></div>

        <div id="kaiwaControls">
            <p style="margin:14px 0 8px; font-weight:800; color:var(--muted); font-size:.88rem;">Pilih respons yang paling tepat dan sopan:</p>
            <div class="kaiwa-options" id="kaiwaOptions"></div>
            <div class="quiz-feedback" id="kaiwaFeedback" hidden></div>
            <div style="margin-top:12px; text-align:right;">
                <button type="button" class="button primary" id="kaiwaNextBtn" hidden>Lanjut ke Giliran Berikutnya →</button>
            </div>
        </div>

        <section id="kaiwaResult" hidden>
            <div class="eval-hero" style="margin-top:14px;">
                <div>
                    <p class="eyebrow">Evaluasi Simulasi Kaiwa</p>
                    <div class="eval-score" id="kaiwaFinalScore">0%</div>
                    <p style="margin:6px 0 0; color:var(--muted);">Skor Kesopanan &amp; Ketepatan Konteks</p>
                </div>
                <button type="button" class="button primary" id="kaiwaRetryBtn">↻ Ulangi Skenario</button>
            </div>
            <h3>Rangkuman Pilihan &amp; Rekomendasi</h3>
            <div class="function-list" id="kaiwaSummaryList"></div>
        </section>
    </div>
</main>

<script>
window.kaiwaConfig = <?= json_encode([
    'turns' => $scenario['turns'],
    'activityUrl' => site_url('api/user/activity'),
], JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= base_url('assets/js/speech-checker.js') ?>"></script>
<script src="<?= base_url('assets/js/kaiwa.js') ?>"></script>
</body>
</html>
