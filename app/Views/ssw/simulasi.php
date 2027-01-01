<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulasi Ujian SSW <?= esc($sectorMeta['title']) ?> — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css')?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?> ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'ssw', 'glyph' => '練']) ?>

<main class="shell module-page">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
        <div>
            <a class="back-link" href="<?= site_url('ssw?sektor=' . $sector) ?>">← Kembali ke SSW Hub</a>
            <h1 style="margin:4px 0 0;">Simulasi Ujian SSW: <?= esc($sectorMeta['title']) ?></h1>
            <small style="color:var(--muted);">Simulasi Santai / CBT Mock Practice (20 soal campuran · <?= esc($totalMinutes) ?> menit · Tanpa kamera/GPS; bukan ujian atau sertifikat negara)</small>
        </div>
        <div class="romaji-pill" id="simTimer" style="font-size:1.1rem; font-family:monospace;"><?= sprintf('%02d:%02d', intdiv((int) $totalMinutes, 60), (int) $totalMinutes % 60) ?></div>
    </div>

    <form id="simForm" method="post" action="<?= site_url('ssw/' . $sector . '/submit') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="exam_mode" value="simulasi">
        <input type="hidden" name="duration_seconds" id="simDurasi" value="1">

        <div class="function-list">
            <?php foreach ($questions as $idx => $q): ?>
                <article class="jlpt-item-card">
                    <div class="vocab-head">
                        <span class="function-num"><?= $idx + 1 ?></span>
                        <span class="badge-category"><?= esc(strtoupper($q['section_type'])) ?></span>
                        <?php if ($q['section_type'] === 'choukai' && !empty($q['image_scenario'])): ?>
                            <button type="button" class="button secondary" style="margin-left:auto;" onclick="speakJp(<?= esc(json_encode($q['image_scenario']), 'attr') ?>)">Putar Audio</button>
                        <?php endif; ?>
                    </div>
                    <?php if ($q['section_type'] !== 'choukai'): ?>
                        <p style="font-weight:700; margin:10px 0 4px;"><?= esc($q['question_jp']) ?></p>
                    <?php endif; ?>
                    <p style="font-weight:600; margin:6px 0 12px;"><?= esc($q['question_id']) ?></p>

                    <div style="display:grid; gap:8px;">
                        <?php foreach ($q['options'] as $opt): ?>
                            <label class="exam-opt" style="display:flex; align-items:center; gap:10px; padding:10px 14px; border:1px solid #e5dfd5; border-radius:10px; cursor:pointer; background:#FAF8F5;">
                                <input type="radio" name="answers[<?= esc($q['id']) ?>]" value="<?= esc($opt) ?>">
                                <span><?= esc($opt) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div style="margin-top:24px; text-align:right;">
            <button type="submit" class="button primary" onclick="finishSim()">Selesai &amp; Lihat Skor Simulasi</button>
        </div>
    </form>
</main>

<script>
let remaining = <?= (int) $totalMinutes * 60 ?>;
let elapsed = 0;
const timerEl = document.getElementById('simTimer');
const iv = setInterval(() => {
    elapsed++;
    remaining--;
    const m = Math.floor(Math.max(0, remaining) / 60);
    const s = Math.max(0, remaining) % 60;
    timerEl.textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
    if (remaining <= 0) {
        clearInterval(iv);
        finishSim();
        document.getElementById('simForm').submit();
    }
}, 1000);
function finishSim() {
    document.getElementById('simDurasi').value = String(Math.max(1, elapsed));
}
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
