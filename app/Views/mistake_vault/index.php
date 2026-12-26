<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mistake Vault (Bank Soal Salah) — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261226' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'mistake-vault', 'glyph' => '復']) ?>

<main class="shell module-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Review Bank Soal Salah</p>
            <h1>Mistake Vault</h1>
            <p>Kumpulan soal yang pernah dijawab salah pada Daily Drill maupun simulasi JLPT/SSW. Minta penjelasan Sensei AI atau ulangi kuis khusus soal salah.</p>
        </div>
        <?php if ($mistakes !== []): ?>
            <button type="button" class="button primary" id="mvStartRetryBtn">🔁 Ulangi Soal Salah (<?= count($mistakes) ?>)</button>
        <?php endif; ?>
    </section>

    <?php if ($userId <= 0): ?>
        <div class="jlpt-item-card" style="margin-bottom:16px;">
            <strong>Masuk untuk Menyimpan Riwayat Soal Salah</strong>
            <p style="color:var(--muted); margin:6px 0 12px;">Soal yang salah di Daily Drill &amp; Simulasi JLPT/SSW otomatis tercatat per akun Anda.</p>
            <a class="button primary" href="<?= site_url('login') ?>">Masuk Akun</a>
        </div>
    <?php elseif ($mistakes === []): ?>
        <div class="empty-state">
            <strong>Mistake Vault Bersih!</strong>
            <p>Belum ada soal salah yang tersimpan atau semua sudah Anda tandai paham.</p>
        </div>
    <?php else: ?>
        <!-- MODE KUIS ULANG -->
        <section class="jlpt-item-card" id="mvQuizPanel" hidden style="margin-bottom:18px; border-left:4px solid var(--red);">
            <div class="vocab-head" style="justify-content:space-between; margin-bottom:10px;">
                <span class="romaji-pill" id="mvQuizProgress">Soal 1</span>
                <button type="button" class="button secondary" id="mvCloseQuizBtn" style="min-height:34px; padding:4px 10px;">Tutup Kuis</button>
            </div>
            <p id="mvQuizQuestion" style="font-size:1.05rem; font-weight:700; margin:6px 0 12px;"></p>
            <div id="mvQuizOptions" style="display:grid; gap:8px;"></div>
            <p id="mvQuizFeedback" style="margin:12px 0 0; font-weight:700;"></p>
        </section>

        <!-- DAFTAR SOAL SALAH -->
        <div style="display:grid; gap:14px;" id="mvList">
            <?php foreach ($mistakes as $m): ?>
                <article class="jlpt-item-card" id="mvCard-<?= esc($m['id']) ?>">
                    <div class="vocab-head" style="justify-content:space-between; margin-bottom:8px;">
                        <div>
                            <span class="romaji-pill"><?= esc(strtoupper($m['module_type'])) ?> · <?= esc($m['level_or_sector']) ?></span>
                        </div>
                        <small style="color:var(--muted);"><?= esc($m['updated_at']) ?></small>
                    </div>
                    <p style="font-weight:700; margin:4px 0 10px;"><?= esc($m['question_text']) ?></p>
                    <div style="display:flex; gap:10px; flex-wrap:wrap; font-size:.88rem; margin-bottom:10px;">
                        <span class="badge-category" style="background:#fef2f2; color:#991b1b;">Jawaban Anda: <?= esc($m['user_answer'] ?: '—') ?></span>
                        <span class="badge-category" style="background:#f0fdf4; color:#166534;">Jawaban Benar: <?= esc($m['correct_answer']) ?></span>
                    </div>
                    <?php if (!empty($m['explanation'])): ?>
                        <p style="margin:0 0 10px; color:var(--muted); font-size:.88rem;"><?= esc($m['explanation']) ?></p>
                    <?php endif; ?>
                    <div class="hero-actions" style="margin-top:0;">
                        <button type="button" class="button secondary mv-explain-btn"
                            data-id="<?= esc($m['id']) ?>"
                            data-question="<?= esc($m['question_text']) ?>"
                            data-user="<?= esc($m['user_answer'] ?? '') ?>"
                            data-correct="<?= esc($m['correct_answer']) ?>">
                            🤖 Penjelasan Sensei AI
                        </button>
                        <button type="button" class="button primary mv-resolve-btn" data-id="<?= esc($m['id']) ?>">
                            ✓ Sudah Paham
                        </button>
                    </div>
                    <div class="jlpt-item-card" id="mvAiBox-<?= esc($m['id']) ?>" hidden style="margin-top:10px; background:#fbfcfa; white-space:pre-wrap; font-size:.9rem;"></div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<script>
(function () {
    const mistakes = <?= json_encode($mistakes, JSON_UNESCAPED_UNICODE) ?>;

    document.querySelectorAll('.mv-resolve-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            btn.disabled = true;
            fetch(<?= json_encode(site_url('mistake-vault/resolve')) ?>, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id }),
            })
            .then((r) => r.json())
            .then((res) => {
                if (res && res.ok) {
                    const card = document.getElementById('mvCard-' + id);
                    if (card) card.remove();
                } else {
                    btn.disabled = false;
                }
            })
            .catch(() => { btn.disabled = false; });
        });
    });

    let mvCsrfHash = <?= json_encode(csrf_hash()) ?>;
    document.querySelectorAll('.mv-explain-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            const box = document.getElementById('mvAiBox-' + id);
            if (!box) return;
            box.hidden = false;
            box.textContent = 'Meminta penjelasan Sensei AI...';
            fetch(<?= json_encode(site_url('mistake-vault/explain')) ?>, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': mvCsrfHash,
                },
                body: JSON.stringify({
                    question: btn.dataset.question,
                    user_answer: btn.dataset.user,
                    correct_answer: btn.dataset.correct,
                }),
            })
            .then(async (r) => {
                const res = await r.json().catch(() => ({}));
                if (res && res.csrfHash) mvCsrfHash = res.csrfHash;
                if (!r.ok) {
                    throw new Error(res.message || 'Penjelasan tidak tersedia.');
                }
                box.textContent = res.explanation || 'Penjelasan tidak tersedia.';
            })
            .catch((err) => { box.textContent = err.message || 'Gagal menghubungi Sensei AI.'; });
        });
    });

    // Mode Kuis Ulang Soal Salah
    const startBtn = document.getElementById('mvStartRetryBtn');
    const quizPanel = document.getElementById('mvQuizPanel');
    const closeBtn = document.getElementById('mvCloseQuizBtn');
    const qEl = document.getElementById('mvQuizQuestion');
    const optsEl = document.getElementById('mvQuizOptions');
    const fbEl = document.getElementById('mvQuizFeedback');
    const progEl = document.getElementById('mvQuizProgress');
    let qIdx = 0;

    function renderQuiz() {
        if (qIdx >= mistakes.length) {
            progEl.textContent = 'Selesai!';
            qEl.textContent = 'Seluruh soal salah telah diulang.';
            optsEl.innerHTML = '';
            fbEl.textContent = 'Kerja bagus! Klik "Sudah Paham" pada soal yang sudah Anda kuasai.';
            return;
        }
        const m = mistakes[qIdx];
        progEl.textContent = `Soal ${qIdx + 1} / ${mistakes.length}`;
        qEl.textContent = m.question_text;
        fbEl.textContent = '';
        optsEl.innerHTML = '';

        let opts = Array.isArray(m.options) && m.options.length ? [...m.options] : [m.correct_answer, m.user_answer || 'Pilihan lain'];
        opts = [...new Set(opts)].sort(() => Math.random() - 0.5);

        opts.forEach((opt) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'quiz-option';
            b.textContent = opt;
            b.addEventListener('click', () => {
                optsEl.querySelectorAll('button').forEach((x) => { x.disabled = true; });
                const isOk = opt === m.correct_answer;
                b.classList.add(isOk ? 'is-correct' : 'is-wrong');
                fbEl.textContent = isOk
                    ? '✅ Benar! Lanjut ke soal berikutnya...'
                    : `❌ Kurang tepat. Jawaban benar: ${m.correct_answer}`;
                setTimeout(() => { qIdx++; renderQuiz(); }, 1100);
            });
            optsEl.appendChild(b);
        });
    }

    startBtn?.addEventListener('click', () => {
        qIdx = 0;
        quizPanel.hidden = false;
        renderQuiz();
        quizPanel.scrollIntoView({ behavior: 'smooth' });
    });
    closeBtn?.addEventListener('click', () => { quizPanel.hidden = true; });
}());
</script>
</body>
</html>
