<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bank Jawaban Salah SSW — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261230' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'ssw', 'glyph' => '復']) ?>

<main class="shell module-page">
    <a class="back-link" href="<?= site_url('ssw' . ($activeSector ? '?sektor=' . $activeSector : '')) ?>">← Kembali ke SSW Hub</a>

    <section class="page-heading">
        <div>
            <p class="eyebrow">Review Mistake · Bank Jawaban Salah SSW</p>
            <h1>Latih Ulang Soal Salah</h1>
            <p>Soal yang dijawab salah pada Simulasi Santai atau Simulasi Standar Resmi tersimpan otomatis di akun Anda untuk dipelajari ulang.</p>
        </div>
    </section>

    <div class="jlpt-level-bar" style="margin-bottom:20px;">
        <a class="jlpt-level-tab <?= $activeSector === null ? 'active' : '' ?>" href="<?= site_url('ssw/bank-salah') ?>">Semua Sektor</a>
        <?php foreach ($sectors as $slug => $m): ?>
            <a class="jlpt-level-tab <?= $activeSector === $slug ? 'active' : '' ?>" href="<?= site_url('ssw/bank-salah?sektor=' . $slug) ?>"><?= esc($m['code']) ?></a>
        <?php endforeach; ?>
    </div>

    <?php if ($mistakes === []): ?>
        <div class="jlpt-item-card">
            <p style="margin:0; color:var(--muted);">Tidak ada soal salah yang belum dikuasai pada filter ini.</p>
        </div>
    <?php else: ?>
        <div class="function-list">
            <?php foreach ($mistakes as $idx => $m): ?>
                <article class="jlpt-item-card" id="wrong-card-<?= esc($m['id']) ?>">
                    <div class="vocab-head">
                        <span class="function-num"><?= $idx + 1 ?></span>
                        <span class="badge-category"><?= esc(strtoupper($m['sector'])) ?></span>
                        <span class="romaji-pill"><?= esc(strtoupper($m['section_type'])) ?></span>
                    </div>
                    <p style="font-weight:700; margin:10px 0;"><?= esc($m['question_text']) ?></p>
                    <p style="color:#C84337; font-size:0.9rem; margin:4px 0;">Jawaban sebelumnya: <strong><?= esc($m['user_answer']) ?></strong></p>

                    <div style="display:grid; gap:8px; margin-top:10px;">
                        <?php foreach ($m['options'] as $opt): ?>
                            <button type="button" class="quiz-option" style="text-align:left;"
                                onclick="retryWrong(<?= (int) $m['id'] ?>, this, <?= esc(json_encode($opt), 'attr') ?>, <?= esc(json_encode($m['correct_answer']), 'attr') ?>)">
                                <?= esc($opt) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <div id="wrong-fb-<?= (int) $m['id'] ?>" style="display:none; margin-top:10px; padding:10px; border-radius:8px;">
                        <strong id="wrong-st-<?= (int) $m['id'] ?>"></strong>
                        <p style="margin:4px 0 0; font-size:0.88rem;"><?= esc($m['explanation']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<script>
const RESOLVE_URL = <?= json_encode(site_url('ssw/bank-salah/resolve')) ?>;
function retryWrong(id, btn, chosen, correct) {
    const fb = document.getElementById('wrong-fb-' + id);
    const st = document.getElementById('wrong-st-' + id);
    const isOk = chosen === correct;
    fb.style.display = 'block';
    fb.className = isOk ? 'mistake-good' : 'mistake-bad';
    if (isOk) {
        btn.classList.add('correct');
        st.textContent = 'Benar! Soal ini ditandai sudah dikuasai (+XP).';
        const fd = new FormData();
        fd.append('id', String(id));
        fetch(RESOLVE_URL, { method: 'POST', body: fd }).catch(() => {});
    } else {
        btn.classList.add('wrong');
        st.textContent = 'Masih belum tepat. Coba lagi!';
    }
}
</script>
</body>
</html>
