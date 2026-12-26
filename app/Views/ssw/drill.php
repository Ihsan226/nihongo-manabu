<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Latihan Bagian SSW — <?= esc($sectorMeta['title']) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261226' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'ssw', 'glyph' => '練']) ?>

<main class="shell module-page">
    <a class="back-link" href="<?= site_url('ssw?sektor=' . $sector) ?>">← Kembali ke SSW Hub (<?= esc($sectorMeta['code']) ?>)</a>

    <section class="page-heading">
        <div>
            <p class="eyebrow">Section Drill · <?= esc($sectorMeta['title']) ?></p>
            <h1>Latihan Bagian: <?= esc(strtoupper(str_replace('_', ' ', $sectionType))) ?></h1>
            <p>Klik jawaban untuk langsung melihat koreksi dan pembahasan lengkap.</p>
        </div>
    </section>

    <div class="function-list">
        <?php foreach ($questions as $idx => $q): ?>
            <article class="jlpt-item-card" id="drill-<?= $idx ?>">
                <div class="vocab-head">
                    <span class="function-num"><?= $idx + 1 ?></span>
                    <span class="badge-category"><?= esc(strtoupper($q['section_type'])) ?></span>
                    <?php if (!empty($q['image_scenario']) && $q['section_type'] === 'choukai'): ?>
                        <button type="button" class="button secondary" style="margin-left:auto;" onclick="speakJp(<?= esc(json_encode($q['image_scenario']), 'attr') ?>)">Putar Audio Soal</button>
                    <?php elseif (!empty($q['image_scenario'])): ?>
                        <span class="romaji-pill" style="margin-left:auto;"><?= esc($q['image_scenario']) ?></span>
                    <?php endif; ?>
                </div>
                <?php if ($q['section_type'] !== 'choukai'): ?>
                    <p style="font-size:1.08rem; font-weight:700; margin:10px 0 4px;"><?= esc($q['question_jp']) ?></p>
                    <?php if (!empty($q['furigana_hint'])): ?>
                        <small style="color:var(--muted); display:block; margin-bottom:8px;"><?= esc($q['furigana_hint']) ?></small>
                    <?php endif; ?>
                <?php endif; ?>
                <p style="font-weight:600; margin:8px 0 12px;"><?= esc($q['question_id']) ?></p>

                <div style="display:grid; gap:8px;">
                    <?php foreach ($q['options'] as $opt): ?>
                        <button type="button" class="quiz-option" style="text-align:left;"
                            onclick="checkDrill(<?= $idx ?>, this, <?= esc(json_encode($opt), 'attr') ?>, <?= esc(json_encode($q['correct_answer']), 'attr') ?>)">
                            <?= esc($opt) ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div id="drill-fb-<?= $idx ?>" style="display:none; margin-top:12px; padding:12px; border-radius:8px;">
                    <strong id="drill-status-<?= $idx ?>"></strong>
                    <p style="margin:6px 0 0; font-size:0.9rem;"><?= esc($q['explanation']) ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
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
function checkDrill(idx, btn, chosen, correct) {
    const card = document.getElementById('drill-' + idx);
    const fb = document.getElementById('drill-fb-' + idx);
    const st = document.getElementById('drill-status-' + idx);
    card.querySelectorAll('.quiz-option').forEach(b => b.disabled = true);
    const isOk = chosen === correct;
    btn.classList.add(isOk ? 'correct' : 'wrong');
    fb.style.display = 'block';
    fb.className = isOk ? 'mistake-good' : 'mistake-bad';
    st.textContent = isOk ? 'Benar!' : 'Kurang tepat. Jawaban benar: ' + correct;
}
</script>
</body>
</html>
