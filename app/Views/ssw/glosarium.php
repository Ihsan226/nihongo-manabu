<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Glosarium SSW <?= esc($sectorMeta['title']) ?> — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'ssw', 'glyph' => '語']) ?>

<main class="shell module-page">
    <a class="back-link" href="<?= site_url('ssw?sektor=' . $sector) ?>">← Kembali ke SSW Hub (<?= esc($sectorMeta['code']) ?>)</a>

    <section class="page-heading">
        <div>
            <p class="eyebrow">Glosarium Teknis Lapangan · <?= esc($sectorMeta['jp_title']) ?></p>
            <h1><?= esc($sectorMeta['title']) ?></h1>
            <p>Pelajari istilah kerja dan kosakata keselamatan wajib sebelum menghadapi ujian CBT.</p>
        </div>
    </section>

    <section class="vocab-list">
        <?php foreach ($terms as $t): ?>
            <article class="vocab-row">
                <div>
                    <strong style="font-size:1.2rem;"><?= esc($t['jp']) ?></strong>
                    <small style="display:block; color:var(--muted);"><?= esc($t['furi']) ?></small>
                </div>
                <div>
                    <span><?= esc($t['arti']) ?></span>
                </div>
                <button type="button" class="button secondary" onclick="speakJp(<?= esc(json_encode($t['jp']), 'attr') ?>)">Putar Audio</button>
            </article>
        <?php endforeach; ?>
    </section>
</main>

<script>
function speakJp(text) {
    if (window.NihongoAudio) {
        window.NihongoAudio.speak(text, { rate: 0.95 });
        return;
    }
    if (!('speechSynthesis' in window)) return;
    window.speechSynthesis.cancel();
    const u = new SpeechSynthesisUtterance(text);
    u.lang = 'ja-JP';
    u.rate = 0.95;
    window.speechSynthesis.speak(u);
}
</script>
</body>
</html>
