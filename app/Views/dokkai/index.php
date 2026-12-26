<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini-Reading Dokkai &amp; Kamus Tap — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261226' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'dokkai', 'glyph' => '読']) ?>

<main class="shell module-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Mini-Reading · Tap-to-Translate</p>
            <h1>Dokkai Pendek (N5–N3)</h1>
            <p>Ketuk kosakata yang digarisbawahi untuk melihat arti, cara baca, audio pelafalan, dan simpan ke SRS Anda.</p>
        </div>
        <label class="vocab-toggle" style="flex-shrink:0;">
            <input type="checkbox" id="dokkaiFuriganaToggle" checked>
            <span>Tampilkan Furigana</span>
        </label>
    </section>

    <div class="level-filter-row" aria-label="Filter Level Dokkai">
        <span class="level-label">Level:</span>
        <?php foreach (['ALL' => 'Semua', 'N5' => 'JLPT N5', 'N4' => 'JLPT N4', 'N3' => 'JLPT N3'] as $lvlKey => $lvlLabel): ?>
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
                    <div class="vocab-head" style="justify-content:space-between; margin-bottom:10px;">
                        <div>
                            <span class="romaji-pill">JLPT <?= esc($r['level_jlpt']) ?></span>
                            <span class="badge-category"><?= esc($r['category']) ?></span>
                        </div>
                        <button type="button" class="button secondary dokkai-read-btn" data-text="<?= esc(implode('', array_map(static fn ($p) => implode('', array_column($p, 'jp')), $r['paragraphs']))) ?>" style="min-height:36px; padding:6px 12px; font-size:.82rem;">
                            🔊 Dengarkan Bacaan
                        </button>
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
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<!-- POP-UP / BOTTOM SHEET KAMUS TAP-TO-TRANSLATE -->
<div class="bottom-sheet-backdrop" id="dokkaiDictBackdrop" hidden style="display:grid; align-items:end; z-index:110;">
    <div class="bottom-sheet" role="dialog" aria-label="Detail Kosakata Dokkai" style="max-width:560px; margin:0 auto;">
        <div class="bottom-sheet-handle"></div>
        <div class="bottom-sheet-head">
            <strong id="dictWordJp" style="font-size:1.5rem;">—</strong>
            <button type="button" class="button secondary" id="dictCloseBtn" style="min-height:36px; padding:4px 12px;">✕</button>
        </div>
        <div style="display:grid; gap:6px; margin-bottom:14px;">
            <div><span class="badge-category" id="dictWordKana">—</span> <span class="romaji-pill" id="dictWordRomaji">—</span></div>
            <p id="dictWordArti" style="margin:6px 0 0; font-size:1.05rem; font-weight:700;">—</p>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <button type="button" class="button secondary" id="dictSpeakBtn">🔊 Putar Audio</button>
            <button type="button" class="button primary" id="dictSaveSrsBtn">＋ Simpan ke SRS</button>
        </div>
        <small id="dictSrsMsg" style="display:block; margin-top:8px; color:var(--muted); font-weight:700;"></small>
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
            if (window.NihongoAudio) window.NihongoAudio.speak(txt, { rate: 0.92 });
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

    document.querySelectorAll('.dokkai-tap-word').forEach((btn) => {
        btn.addEventListener('click', () => {
            activeWord = {
                jp: btn.dataset.jp || '',
                kana: btn.dataset.kana || '',
                romaji: btn.dataset.romaji || '',
                arti: btn.dataset.arti || '',
            };
            jpEl.textContent = activeWord.jp;
            kanaEl.textContent = activeWord.kana || activeWord.jp;
            romajiEl.textContent = activeWord.romaji || '—';
            artiEl.textContent = activeWord.arti;
            msgEl.textContent = '';
            saveBtn.disabled = false;
            backdrop.hidden = false;
        });
    });

    closeBtn?.addEventListener('click', () => { backdrop.hidden = true; });
    backdrop?.addEventListener('click', (e) => { if (e.target === backdrop) backdrop.hidden = true; });

    speakBtn?.addEventListener('click', () => {
        if (!activeWord) return;
        if (window.NihongoAudio) window.NihongoAudio.speak(activeWord.kana || activeWord.jp, { rate: 0.9 });
    });

    saveBtn?.addEventListener('click', () => {
        if (!activeWord) return;
        saveBtn.disabled = true;
        fetch(<?= json_encode(site_url('api/srs/review')) ?>, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                item_type: 'kosakata',
                item_id: 'dokkai_' + activeWord.jp,
                label: activeWord.jp + ' (' + activeWord.arti + ')',
                ease: 'hard',
            }),
        })
        .then((r) => r.json())
        .then((res) => {
            msgEl.textContent = res && res.ok
                ? '✅ Tersimpan ke antrean SRS Anda (ulasan 1 hari lagi)!'
                : 'Tersimpan sebagai latihan lokal.';
        })
        .catch(() => {
            msgEl.textContent = 'Gagal terhubung ke server, coba lagi nanti.';
            saveBtn.disabled = false;
        });
    });
}());
</script>
</body>
</html>
