<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voice Mensetsu (Sensei AI) — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261230' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'kaiwa', 'glyph' => '話']) ?>

<main class="shell module-page" style="max-width:860px;">
    <a class="back-link" href="<?= site_url('kaiwa') ?>">← Kembali ke daftar Kaiwa</a>

    <section class="page-heading" style="margin-bottom:16px;">
        <div>
            <p class="eyebrow">Voice Interview Mode · Sensei AI</p>
            <h1>Simulasi Mensetsu Suara (ja-JP)</h1>
            <p>Dengarkan pertanyaan Pewawancara AI, lalu jawab menggunakan mikrofon (atau ketik manual jika perangkat tidak mendukung Speech-to-Text). Di akhir sesi, Sensei AI mengevaluasi Keigo &amp; kelancaran Anda.</p>
        </div>
    </section>

    <section class="jlpt-item-card" id="voiceMensetsuCard">
        <div class="vocab-head" style="justify-content:space-between; margin-bottom:12px;">
            <span class="romaji-pill" id="vmStepBadge">Pertanyaan 1 / <?= count($questions) ?></span>
            <button type="button" class="button secondary" id="vmPlayQBtn" style="min-height:38px; padding:6px 12px;"><?= ui_icon('volume-2', 15) ?><span>Putar Pertanyaan</span></button>
        </div>

        <div style="padding:16px; border-radius:14px; background:#fbfcfa; border:1px solid var(--line); margin-bottom:14px;">
            <strong id="vmQuestionJp" style="font-size:1.25rem; display:block; margin-bottom:4px;"></strong>
            <small id="vmQuestionRomaji" style="display:block; color:var(--muted);"></small>
            <small id="vmQuestionArti" style="display:block; color:var(--ink); margin-top:4px; font-weight:600;"></small>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
            <button type="button" class="button primary" id="vmRecordBtn"><?= ui_icon('mic', 16) ?><span>Rekam Jawaban (ja-JP)</span></button>
            <span id="vmRecStatus" style="align-self:center; font-size:.86rem; color:var(--muted); font-weight:700;"></span>
        </div>

        <label style="display:grid; gap:6px; font-weight:700; font-size:.88rem;">
            <span>Jawaban Anda (otomatis terisi suara atau ketik manual):</span>
            <textarea id="vmAnswerInput" rows="3" class="analyzer-textarea" style="font-size:1rem;" placeholder="Contoh: はい、わたしは..."></textarea>
        </label>

        <div style="display:flex; justify-content:space-between; gap:10px; margin-top:14px; flex-wrap:wrap;">
            <button type="button" class="button secondary" id="vmPrevBtn" disabled>← Sebelumnya</button>
            <button type="button" class="button primary" id="vmNextBtn">Simpan &amp; Lanjut →</button>
        </div>
    </section>

    <section class="jlpt-item-card" id="vmEvalCard" hidden style="margin-top:18px;">
        <p class="eyebrow">Evaluasi Sensei AI</p>
        <h2 style="margin-top:0;">Hasil Simulasi Voice Mensetsu</h2>
        <div id="vmEvalBody" style="white-space:pre-wrap; line-height:1.65;">Menganalisis jawaban Anda bersama Sensei AI...</div>
        <div style="margin-top:16px;">
            <a class="button secondary" href="<?= site_url('kaiwa/voice-mensetsu') ?>">Ulangi Wawancara</a>
        </div>
    </section>
</main>

<script>
(function () {
    const questions = <?= json_encode($questions, JSON_UNESCAPED_UNICODE) ?>;
    const answers = new Array(questions.length).fill('');
    let idx = 0;

    const badge = document.getElementById('vmStepBadge');
    const qJp = document.getElementById('vmQuestionJp');
    const qRomaji = document.getElementById('vmQuestionRomaji');
    const qArti = document.getElementById('vmQuestionArti');
    const ansInput = document.getElementById('vmAnswerInput');
    const recBtn = document.getElementById('vmRecordBtn');
    const recStatus = document.getElementById('vmRecStatus');
    const playBtn = document.getElementById('vmPlayQBtn');
    const prevBtn = document.getElementById('vmPrevBtn');
    const nextBtn = document.getElementById('vmNextBtn');
    const mainCard = document.getElementById('voiceMensetsuCard');
    const evalCard = document.getElementById('vmEvalCard');
    const evalBody = document.getElementById('vmEvalBody');

    function renderStep() {
        const q = questions[idx];
        badge.textContent = `Pertanyaan ${idx + 1} / ${questions.length}`;
        qJp.textContent = q.jp;
        qRomaji.textContent = q.romaji;
        qArti.textContent = q.arti;
        ansInput.value = answers[idx] || '';
        prevBtn.disabled = idx === 0;
        nextBtn.textContent = idx === questions.length - 1 ? 'Selesai & Evaluasi Sensei AI →' : 'Simpan & Lanjut →';
        recStatus.textContent = '';
    }

    playBtn?.addEventListener('click', () => {
        if (window.NihongoAudio) window.NihongoAudio.speak(questions[idx].jp, { rate: 0.9 });
    });

    recBtn?.addEventListener('click', () => {
        const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
        if (!SpeechRec) {
            recStatus.textContent = 'Browser/WebView belum mendukung Speech-to-Text. Silakan ketik jawaban Anda di bawah.';
            return;
        }
        const rec = new SpeechRec();
        rec.lang = 'ja-JP';
        rec.interimResults = false;
        recBtn.disabled = true;
        recStatus.textContent = 'Mendengarkan jawaban Anda...';
        rec.onresult = (ev) => {
            const text = ev.results?.[0]?.[0]?.transcript || '';
            ansInput.value = (ansInput.value ? ansInput.value + ' ' : '') + text;
            recStatus.textContent = 'Terekam.';
        };
        rec.onerror = () => {
            recStatus.textContent = 'Tidak ada suara terdeteksi, coba lagi atau ketik manual.';
        };
        rec.onend = () => { recBtn.disabled = false; };
        rec.start();
    });

    prevBtn?.addEventListener('click', () => {
        answers[idx] = ansInput.value.trim();
        if (idx > 0) { idx--; renderStep(); }
    });

    nextBtn?.addEventListener('click', () => {
        answers[idx] = ansInput.value.trim();
        if (idx < questions.length - 1) {
            idx++;
            renderStep();
            return;
        }
        mainCard.hidden = true;
        evalCard.hidden = false;
        const payload = questions.map((q, i) => ({ question: q.jp, answer: answers[i] }));
        let csrfHash = <?= json_encode(csrf_hash()) ?>;
        fetch(<?= json_encode(site_url('kaiwa/voice-evaluate')) ?>, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfHash,
            },
            body: JSON.stringify({ transcripts: payload }),
        })
        .then(async (r) => {
            const res = await r.json().catch(() => ({}));
            if (res && res.csrfHash) csrfHash = res.csrfHash;
            if (!r.ok) {
                throw new Error(res.message || 'Gagal memproses evaluasi Sensei AI.');
            }
            evalBody.textContent = res.evaluation || 'Evaluasi selesai.';
        })
        .catch((err) => {
            evalBody.textContent = err.message || 'Gagal menghubungi Sensei AI. Pastikan koneksi/server aktif.';
        });
    });

    renderStep();
}());
</script>
</body>
</html>
