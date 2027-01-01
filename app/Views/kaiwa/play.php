<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($scenario['judul']) ?> — Kaiwa</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'kaiwa', 'glyph' => '話']) ?>

<main class="shell module-page kaiwa-play-page">
    <a class="back-link" href="<?= site_url('kaiwa') ?>">← Kembali ke daftar Skenario</a>

    <section class="page-heading kaiwa-play-heading">
        <div>
            <p class="eyebrow"><?= $scenario['kategori'] === 'mensetsu' ? 'Wawancara Kerja (Mensetsu)' : 'Percakapan Harian' ?> · JLPT <?= esc($scenario['level']) ?></p>
            <h1><?= esc($scenario['judul']) ?></h1>
            <p><?= esc($scenario['deskripsi']) ?></p>
        </div>
        <span class="progress-chip" id="kaiwaProgress">Giliran 1 / <?= count($scenario['turns']) ?></span>
    </section>

    <div class="kaiwa-play-grid <?= empty($video) ? 'no-video' : '' ?>">
        <?php if (!empty($video)): ?>
            <aside class="kaiwa-play-aside">
                <section class="jlpt-item-card kaiwa-ref-card">
                    <p class="eyebrow" style="margin-bottom:6px;">Video Referensi Skenario</p>
                    <strong style="display:block; font-size:1.05rem; margin-bottom:4px;"><?= esc($video['title']) ?></strong>
                    <small style="display:block; color:var(--muted); margin-bottom:10px;"><?= esc($video['channel']) ?> · <?= esc($video['duration']) ?></small>
                    <p style="margin:0 0 14px; font-size:.92rem; line-height:1.55; color:var(--muted);"><?= esc($video['summary']) ?></p>
                    <div class="kaiwa-ref-actions">
                        <button type="button" class="button primary" id="openReferenceVideo"><?= ui_icon('play', 15) ?><span>Tonton Video Referensi</span></button>
                        <?php if ((int) (session()->get('user_id') ?? 0) > 0): ?>
                            <?php if ($video['watched']): ?>
                                <span class="romaji-pill"><?= ui_icon('check', 13) ?><span>Sudah Ditonton</span></span>
                            <?php else: ?>
                                <form method="post" action="<?= site_url('video-history/mark') ?>" style="margin:0;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="video_id" value="<?= esc($video['id']) ?>">
                                    <input type="hidden" name="context" value="kaiwa">
                                    <input type="hidden" name="return_to" value="kaiwa/<?= rawurlencode($scenario['slug']) ?>">
                                    <button class="button secondary" type="submit">Tandai Sudah Ditonton</button>
                                </form>
                            <?php endif; ?>
                        <?php else: ?>
                            <a class="button secondary" href="<?= site_url('login') ?>">Masuk untuk simpan riwayat</a>
                        <?php endif; ?>
                    </div>
                </section>
            </aside>

            <dialog id="referenceVideoModal" aria-label="Video referensi Kaiwa">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:10px;">
                    <strong><?= esc($video['title']) ?></strong>
                    <button type="button" class="button secondary" id="closeReferenceVideo">Tutup</button>
                </div>
                <div style="aspect-ratio:16/9;">
                    <iframe id="referenceVideoFrame" title="<?= esc($video['title']) ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="width:100%;height:100%;border:0;"></iframe>
                </div>
                <p>Amati intonasi, ekspresi, dan ojigi sebagai referensi budaya komunikasi.</p>
            </dialog>
        <?php endif; ?>

        <div class="kaiwa-play-main">
            <div class="vocab-toolbar kaiwa-play-toolbar">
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
            </div>

            <div class="kaiwa-arena" id="kaiwaArena">
                <div class="kaiwa-chat" id="kaiwaChatBox"></div>

                <div id="kaiwaControls">
                    <p style="margin:14px 0 8px; font-weight:800; color:var(--muted); font-size:.88rem;">Pilih respons yang paling tepat dan sopan:</p>
                    <div class="kaiwa-options" id="kaiwaOptions"></div>
                    <div class="quiz-feedback" id="kaiwaFeedback" hidden></div>
                    <div style="margin-top:12px; text-align:right;">
                        <button type="button" class="button primary" id="kaiwaNextBtn" hidden disabled style="display:none;">Lanjut ke Giliran Berikutnya →</button>
                    </div>
                </div>

                <section id="kaiwaResult" hidden>
                    <div class="eval-hero" style="margin-top:14px;">
                        <div>
                            <p class="eyebrow">Evaluasi Simulasi Kaiwa</p>
                            <div class="eval-score" id="kaiwaFinalScore">0%</div>
                            <p style="margin:6px 0 0; color:var(--muted);">Skor Kesopanan &amp; Ketepatan Konteks</p>
                        </div>
                        <button type="button" class="button primary" id="kaiwaRetryBtn"><?= ui_icon('rotate-ccw', 15) ?><span>Ulangi Skenario</span></button>
                    </div>
                    <h3>Rangkuman Pilihan &amp; Rekomendasi</h3>
                    <div class="function-list" id="kaiwaSummaryList"></div>
                </section>
            </div>
        </div>
    </div>
</main>

<?php if (!empty($video)): ?>
<script>
(() => {
    const modal = document.getElementById('referenceVideoModal');
    const frame = document.getElementById('referenceVideoFrame');
    const open = document.getElementById('openReferenceVideo');
    const close = document.getElementById('closeReferenceVideo');
    open.addEventListener('click', () => {
        frame.src = 'https://www.youtube-nocookie.com/embed/<?= esc($video['id']) ?>?autoplay=1&playsinline=1';
        modal.showModal();
    });
    const stop = () => { frame.removeAttribute('src'); modal.close(); };
    close.addEventListener('click', stop);
    modal.addEventListener('cancel', () => { frame.removeAttribute('src'); });
    modal.addEventListener('close', () => { frame.removeAttribute('src'); });
    modal.addEventListener('click', event => { if (event.target === modal) stop(); });
})();
</script>
<?php endif; ?>
<script>
window.kaiwaConfig = <?= json_encode([
    'turns' => $scenario['turns'],
    'activityUrl' => site_url('api/user/activity'),
], JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= base_url('assets/js/speech-checker.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/speech-checker.js') ?: '20270101' ?> ?v=<?= @filemtime(FCPATH . 'assets/js/speech-checker.js') ?: '1' ?>"></script>
<script src="<?= base_url('assets/js/kaiwa.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/kaiwa.js') ?: '20270101' ?> ?v=<?= @filemtime(FCPATH . 'assets/js/kaiwa.js') ?: '2' ?>"></script>
</body>
</html>
