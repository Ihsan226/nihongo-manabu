<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini-Reading Dokkai &amp; Kamus Tap — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'dokkai', 'glyph' => '読']) ?>

<main class="shell module-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Mini-Reading &bull; Tap-to-Translate</p>
            <h1>Dokkai Pendek (N5–N1)</h1>
            <p>Ketuk kosakata yang digarisbawahi untuk melihat arti, cara baca, audio pelafalan, kerjakan kuis pemahaman, atau bedah bacaan bersama Sensei AI.</p>
        </div>
        <label class="vocab-toggle" style="flex-shrink:0;">
            <input type="checkbox" id="dokkaiFuriganaToggle" checked>
            <span>Tampilkan Furigana</span>
        </label>
    </section>

    <div class="level-filter-row" aria-label="Filter Level Dokkai">
        <span class="level-label">Level:</span>
        <?php foreach (['ALL' => 'Semua', 'N5' => 'JLPT N5', 'N4' => 'JLPT N4', 'N3' => 'JLPT N3', 'N2' => 'JLPT N2', 'N1' => 'JLPT N1'] as $lvlKey => $lvlLabel): ?>
            <a class="level-pill <?= $activeLevel === $lvlKey ? 'active' : '' ?>" href="<?= site_url('dokkai' . ($lvlKey === 'ALL' ? '' : '?level=' . $lvlKey)) ?>">
                <?= esc($lvlLabel) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if ($readings === []): ?>
        <div class="empty-state">
            <strong>Belum ada bacaan Dokkai.</strong>
            <p>Jalankan <code>php spark db:seed DokkaiReadingSeeder</code> untuk mengisi bacaan N5–N3.</p>
        </div>
    <?php else: ?>
        <div class="dokkai-grid" style="display:grid; gap:18px;">
            <?php foreach ($readings as $idx => $r): ?>
                <article class="dokkai-card">
                    <div class="vocab-head" style="justify-content:space-between; margin-bottom:10px; gap:10px; flex-wrap:wrap;">
                        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                            <span class="romaji-pill">JLPT <?= esc($r['level_jlpt']) ?></span>
                            <span class="badge-category"><?= esc($r['category']) ?></span>
                        </div>
                        <?php $fullPassageText = implode('', array_map(static fn ($p) => implode('', array_column($p, 'jp')), $r['paragraphs'])); ?>
                        <div class="dokkai-read-actions">
                            <button type="button" class="button secondary dokkai-read-btn" data-rate="0.92" data-text="<?= esc($fullPassageText) ?>" style="min-height:36px; padding:6px 12px; font-size:.82rem;">
                                <?= ui_icon('volume-2', 15) ?><span>Dengarkan Bacaan</span>
                            </button>
                            <button type="button" class="button secondary dokkai-read-btn" data-rate="0.75" data-text="<?= esc($fullPassageText) ?>" style="min-height:36px; padding:6px 12px; font-size:.82rem;">
                                <?= ui_icon('gauge', 15) ?><span>Audio Pelan (0.75x)</span>
                            </button>
                            <a class="button secondary" href="<?= site_url('tutor?q=' . rawurlencode('Tolong bedah tata bahasa, partikel, dan kosakata sulit dari bacaan Dokkai "' . $r['title_jp'] . '" (' . $r['level_jlpt'] . '): ' . mb_substr($fullPassageText, 0, 500, 'UTF-8'))) ?>" style="min-height:36px; padding:6px 12px; font-size:.82rem;">
                                <?= ui_icon('bot', 15) ?><span>Bedah Bacaan dengan Sensei AI</span>
                            </a>
                        </div>
                    </div>
                    <h2 style="margin:4px 0 2px; font-size:1.3rem;"><?= esc($r['title_jp']) ?></h2>
                    <p style="margin:0 0 14px; color:var(--muted); font-size:.9rem;"><?= esc($r['title_id']) ?></p>

                    <div class="dokkai-passage jp-readable" style="line-height:2.25; font-size:1.15rem;">
                        <?php foreach ($r['paragraphs'] as $para): ?>
                            <p style="margin:0 0 12px;">
                                <?php foreach ($para as $tok): ?>
                                    <?php
                                    $jp = (string) ($tok['jp'] ?? '');
                                    $kana = (string) ($tok['kana'] ?? '');
                                    $romaji = (string) ($tok['romaji'] ?? '');
                                    $arti = (string) ($tok['arti'] ?? '');
                                    $isVocab = !empty($tok['vocab']) && $arti !== '';
                                    ?>
                                    <?php if ($isVocab): ?>
                                        <button type="button"
                                            class="dokkai-tap-word"
                                            data-jp="<?= esc($jp) ?>"
                                            data-kana="<?= esc($kana) ?>"
                                            data-romaji="<?= esc($romaji) ?>"
                                            data-arti="<?= esc($arti) ?>">
                                            <?php if ($kana !== '' && $kana !== $jp): ?>
                                                <ruby><?= esc($jp) ?><rt class="dokkai-rt"><?= esc($kana) ?></rt></ruby>
                                            <?php else: ?>
                                                <?= esc($jp) ?>
                                            <?php endif; ?>
                                        </button>
                                    <?php else: ?>
                                        <?php if ($kana !== '' && $kana !== $jp): ?>
                                            <ruby><?= esc($jp) ?><rt class="dokkai-rt"><?= esc($kana) ?></rt></ruby>
                                        <?php else: ?>
                                            <?= esc($jp) ?>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </p>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!empty($r['questions'])): ?>
                        <div class="dokkai-quiz-box" style="margin-top:16px; padding-top:14px; border-top:1px solid var(--line); display:grid; gap:12px;">
                            <strong style="font-size:.95rem;">Soal Pemahaman Singkat</strong>
                            <?php foreach ($r['questions'] as $qIdx => $q): ?>
                                <div class="dokkai-q-item" data-answer="<?= esc((string) ($q['answer'] ?? '')) ?>">
                                    <p style="margin:0 0 8px; font-weight:700; font-size:.92rem;"><?= ($qIdx + 1) . '. ' . esc((string) ($q['q'] ?? '')) ?></p>
                                    <div class="quiz-options" style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:8px;">
                                        <?php foreach ((array) ($q['options'] ?? []) as $opt): ?>
                                            <button type="button" class="quiz-option dokkai-q-opt" data-choice="<?= esc((string) $opt) ?>">
                                                <?= esc((string) $opt) ?>
                                            </button>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="quiz-feedback dokkai-q-fb" hidden style="margin-top:8px;"></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<!-- POP-UP / MODAL KAMUS TAP-TO-TRANSLATE -->
<div class="dokkai-dict-backdrop" id="dokkaiDictBackdrop" hidden>
    <div class="dokkai-dict-sheet" role="dialog" aria-modal="true" aria-labelledby="dictWordJp">
        <div class="bottom-sheet-handle dokkai-dict-handle"></div>
        <div class="bottom-sheet-head" style="margin-bottom:10px;">
            <div class="dokkai-dict-word-wrap">
                <strong id="dictWordJp" style="font-size:1.55rem; line-height:1.25;">—</strong>
                <span class="badge-category" id="dictWordKana" style="margin-left:8px;">—</span>
            </div>
            <button type="button" class="button secondary" id="dictCloseBtn" style="min-height:36px; padding:4px 12px;" aria-label="Tutup"><?= ui_icon('x', 16) ?></button>
        </div>
        <div style="display:grid; gap:6px; margin-bottom:16px;">
            <div><span class="romaji-pill" id="dictWordRomaji">—</span></div>
            <p id="dictWordArti" style="margin:4px 0 0; font-size:1.06rem; font-weight:700;">—</p>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <button type="button" class="button secondary" id="dictSpeakBtn"><?= ui_icon('volume-2', 15) ?><span>Putar Audio (ja-JP)</span></button>
            <button type="button" class="button primary" id="dictSaveSrsBtn"><?= ui_icon('plus', 15) ?><span>Simpan ke SRS</span></button>
        </div>
        <small id="dictSrsMsg" style="display:flex; align-items:center; gap:6px; margin-top:10px; color:var(--muted); font-weight:700;"></small>
    </div>
</div>

<script>
(function () {
    const toggle = document.getElementById('dokkaiFuriganaToggle');
    toggle?.addEventListener('change', () => {
        document.querySelectorAll('.dokkai-rt').forEach((rt) => {
            rt.style.display = toggle.checked ? '' : 'none';
        });
    });

    document.querySelectorAll('.dokkai-read-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const txt = btn.dataset.text || '';
            const rate = parseFloat(btn.dataset.rate || '0.92') || 0.92;
            if (window.NihongoAudio) window.NihongoAudio.speak(txt, { rate });
        });
    });

    const backdrop = document.getElementById('dokkaiDictBackdrop');
    const jpEl = document.getElementById('dictWordJp');
    const kanaEl = document.getElementById('dictWordKana');
    const romajiEl = document.getElementById('dictWordRomaji');
    const artiEl = document.getElementById('dictWordArti');
    const msgEl = document.getElementById('dictSrsMsg');
    const speakBtn = document.getElementById('dictSpeakBtn');
    const saveBtn = document.getElementById('dictSaveSrsBtn');
    const closeBtn = document.getElementById('dictCloseBtn');
    let activeWord = null;
    let activeBtn = null;
    let csrfHash = <?= json_encode(csrf_hash()) ?>;

    function closeDictPopup() {
        if (backdrop) backdrop.hidden = true;
        if (activeBtn) {
            activeBtn.classList.remove('is-active');
            activeBtn = null;
        }
    }

    document.querySelectorAll('.dokkai-tap-word').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (activeBtn) activeBtn.classList.remove('is-active');
            activeBtn = btn;
            activeBtn.classList.add('is-active');

            const word = btn.dataset.word || btn.dataset.jp || '';
            const reading = btn.dataset.reading || btn.dataset.kana || '';
            const romaji = btn.dataset.romaji || '';
            const meaning = btn.dataset.meaning || btn.dataset.arti || '';

            activeWord = {
                jp: word,
                kana: reading || word,
                romaji: romaji,
                arti: meaning,
            };

            if (reading && reading !== word) {
                jpEl.innerHTML = `<ruby>${escapeHtml(word)}<rt>${escapeHtml(reading)}</rt></ruby>`;
            } else {
                jpEl.textContent = word;
            }
            kanaEl.textContent = activeWord.kana;
            romajiEl.textContent = activeWord.romaji || '—';
            artiEl.textContent = activeWord.arti;
            msgEl.textContent = '';
            saveBtn.disabled = false;
            backdrop.hidden = false;
        });
    });

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    closeBtn?.addEventListener('click', closeDictPopup);
    backdrop?.addEventListener('click', (e) => { if (e.target === backdrop) closeDictPopup(); });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && backdrop && !backdrop.hidden) closeDictPopup();
    });

    speakBtn?.addEventListener('click', () => {
        if (!activeWord) return;
        if (window.NihongoAudio) window.NihongoAudio.speak(activeWord.kana || activeWord.jp, { rate: 0.9 });
    });

    saveBtn?.addEventListener('click', () => {
        if (!activeWord) return;
        saveBtn.disabled = true;
        fetch(<?= json_encode(site_url('api/srs/review')) ?>, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfHash,
            },
            body: JSON.stringify({
                item_type: 'kosakata',
                item_id: 'dokkai_' + activeWord.jp,
                label: activeWord.jp + ' (' + activeWord.arti + ')',
                ease: 'hard',
            }),
        })
        .then((r) => r.json())
        .then((res) => {
            if (res && res.csrfHash) csrfHash = res.csrfHash;
            if (res && res.ok) {
                if (window.NihongoIcons) {
                    window.NihongoIcons.setLabel(msgEl, 'check', 'Tersimpan ke antrean SRS Anda (ulasan 1 hari lagi)!', 15);
                } else {
                    msgEl.textContent = 'Tersimpan ke antrean SRS Anda (ulasan 1 hari lagi)!';
                }
            } else {
                msgEl.textContent = 'Tersimpan sebagai latihan lokal.';
            }
        })
        .catch(() => {
            msgEl.textContent = 'Gagal terhubung ke server, coba lagi nanti.';
            saveBtn.disabled = false;
        });
    });

    document.querySelectorAll('.dokkai-q-opt').forEach((optBtn) => {
        optBtn.addEventListener('click', () => {
            const qBox = optBtn.closest('.dokkai-q-item');
            if (!qBox) return;
            const correct = (qBox.dataset.answer || '').trim();
            const chosen = (optBtn.dataset.choice || '').trim();
            const fb = qBox.querySelector('.dokkai-q-fb');
            qBox.querySelectorAll('.dokkai-q-opt').forEach((b) => {
                b.classList.remove('correct', 'wrong');
                if ((b.dataset.choice || '').trim() === correct) b.classList.add('correct');
            });
            if (chosen !== correct) optBtn.classList.add('wrong');
            if (fb) {
                fb.hidden = false;
                fb.className = `quiz-feedback dokkai-q-fb ${chosen === correct ? 'correct' : 'wrong'}`;
                fb.textContent = chosen === correct
                    ? 'Tepat! Jawabanmu sesuai dengan isi bacaan.'
                    : `Kurang tepat. Jawaban yang benar: "${correct}".`;
            }
        });
    });
}());
</script>
</body>
</html>
