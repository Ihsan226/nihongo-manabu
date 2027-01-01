<?php
$examples = $item['contoh_list'] ?? [];
$fungsiPola = $item['fungsi_pola_list'] ?? [];
$perbandingan = $item['perbandingan_list'] ?? [];
$kesalahan = $item['kesalahan_list'] ?? [];
$latihan = $item['latihan_list'] ?? [];

$particleEsc = esc($item['partikel']);
$particleLength = mb_strlen((string) $item['partikel'], 'UTF-8');
$romajiKey = strtolower((string) $item['romaji']);
$romajiToken = $romajiKey === 'wo' ? '(?:wo|o)' : preg_quote($romajiKey, '/');

$highlightRomaji = static function (string $text) use ($romajiToken): string {
    $safe = esc($text);
    return (string) preg_replace(
        '/(?<![a-zA-Z])(' . $romajiToken . ')(?![a-zA-Z])/i',
        '<mark>$1</mark>',
        $safe
    );
};
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $particleEsc ?> (<?= esc($item['romaji']) ?>) — Partikel</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'partikel', 'glyph' => $item['partikel']]) ?>

<main class="shell module-page">
    <a class="back-link" href="<?= site_url('partikel') ?>">← Kembali ke daftar Partikel</a>

    <article class="particle-detail">
        <header class="particle-hero-header">
            <span class="particle-letter large<?= $particleLength > 3 ? ' is-long' : '' ?>"><?= $particleEsc ?></span>
            <div>
                <div class="particle-meta-row" style="justify-content:space-between; flex-wrap:wrap; gap:8px;">
                    <div style="display:flex; flex-wrap:wrap; gap:8px; align-items:center;">
                        <span class="badge-category"><?= esc($item['kategori'] ?: 'Partikel Dasar JLPT N5') ?></span>
                        <span class="romaji-pill">Romaji: <strong><?= esc($item['romaji']) ?></strong></span>
                    </div>
                    <a class="button secondary prep-mini-btn" href="<?= site_url('tutor?q=' . rawurlencode('Buatkan 3 soal latihan khusus partikel "' . $item['partikel'] . '" (' . $item['romaji'] . ') lengkap dengan pilihan ganda, kunci jawaban, dan penjelasannya.')) ?>">
                        <?= ui_icon('bot', 15) ?><span>Latihan &amp; Tanya Sensei AI</span>
                    </a>
                </div>
                <h1><?= esc($item['fungsi']) ?></h1>
                <?php if (!empty($item['cara_baca'])): ?>
                    <p class="reading-note"><?= esc($item['cara_baca']) ?></p>
                <?php endif; ?>
            </div>
        </header>

        <section>
            <h2>Penjelasan Mendalam &amp; Nuansa Penggunaan</h2>
            <p><?= esc($item['penjelasan_mendalam'] ?: $item['penjelasan']) ?></p>
            <?php if (!empty($item['notes'])): ?>
                <aside class="note-box">
                    <strong>Catatan penting</strong>
                    <p><?= esc($item['notes']) ?></p>
                </aside>
            <?php endif; ?>
        </section>

        <section>
            <h2>Fungsi &amp; Pola Kalimat</h2>
            <?php if ($fungsiPola !== []): ?>
                <div class="function-list">
                    <?php foreach ($fungsiPola as $idx => $fp): ?>
                        <div class="function-card">
                            <div class="function-head">
                                <span class="function-num"><?= $idx + 1 ?></span>
                                <strong><?= esc($fp['fungsi'] ?? '') ?></strong>
                            </div>
                            <code class="pattern"><?= esc($fp['pola'] ?? '') ?></code>
                            <?php if (!empty($fp['keterangan'])): ?>
                                <p><?= esc($fp['keterangan']) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <code class="pattern"><?= esc($item['pattern'] ?: $item['fungsi']) ?></code>
            <?php endif; ?>
        </section>

        <section>
            <h2>Contoh Kalimat Lengkap</h2>
            <div class="example-list">
                <?php foreach ($examples as $example): ?>
                    <?php
                    $japanese = esc($example['jepang'] ?? '');
                    $highlightedJp = str_replace($particleEsc, '<mark>' . $particleEsc . '</mark>', $japanese);
                    $highlightedRm = $highlightRomaji((string) ($example['romaji'] ?? ''));
                    ?>
                    <div class="sentence-example">
                        <div class="vocab-head" style="justify-content:space-between;">
                            <strong class="jp-sentence"><?= $highlightedJp ?></strong>
                            <button type="button" class="button secondary speech-btn partikel-speech-btn" data-target="<?= esc($example['jepang'] ?? '') ?>" style="min-height:32px; padding:4px 10px; font-size:.8rem;"><?= ui_icon('mic', 14) ?><span>Latih Ucap</span></button>
                        </div>
                        <span class="rm-sentence"><?= $highlightedRm ?></span>
                        <p class="id-sentence"><?= esc($example['arti'] ?? '') ?></p>
                        <div class="speech-result" hidden></div>
                        <?php if (!empty($example['catatan'])): ?>
                            <small class="example-note"><?= esc($example['catatan']) ?></small>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="jlpt-item-card">
            <p class="eyebrow">Video Pembelajaran</p>
            <h2>Video Penjelasan Partikel <?= $particleEsc ?></h2>
            <div class="jlpt-module-grid">
                <?php foreach ($videos as $video): ?>
                    <article class="jlpt-module-card">
                        <div style="aspect-ratio:16/9; overflow:hidden; border-radius:12px;">
                            <iframe src="https://www.youtube-nocookie.com/embed/<?= esc($video['id']) ?>?playsinline=1" title="<?= esc($video['title']) ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="width:100%;height:100%;border:0;"></iframe>
                        </div>
                        <h3><?= esc($video['title']) ?></h3>
                        <p><?= esc($video['channel']) ?> · <?= esc($video['duration']) ?></p>
                        <p><?= esc($video['summary']) ?></p>
                        <ul>
                            <li>Perhatikan fungsi partikel dalam konteks kalimat.</li>
                            <li>Bandingkan contoh lisan dengan pola dan contoh di halaman ini.</li>
                            <li>Catat perubahan nuansa ketika topik atau fokus kalimat berubah.</li>
                        </ul>
                        <?php if ((int) (session()->get('user_id') ?? 0) > 0): ?>
                            <?php if ($video['watched']): ?>
                                <span class="romaji-pill">Sudah Ditonton</span>
                            <?php else: ?>
                                <form method="post" action="<?= site_url('video-history/mark') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="video_id" value="<?= esc($video['id']) ?>">
                                    <input type="hidden" name="context" value="partikel">
                                    <input type="hidden" name="return_to" value="partikel/<?= rawurlencode($romajiKey) ?>">
                                    <button class="button secondary" type="submit">Sudah Ditonton</button>
                                </form>
                            <?php endif; ?>
                        <?php else: ?>
                            <a class="button secondary" href="<?= site_url('login') ?>">Masuk untuk menyimpan riwayat</a>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <?php if ($perbandingan !== []): ?>
            <section>
                <h2>Perbandingan Partikel Mirip (Jangan Tertukar!)</h2>
                <div class="compare-list">
                    <?php foreach ($perbandingan as $cmp): ?>
                        <div class="compare-card">
                            <h3><?= esc($cmp['judul'] ?? '') ?></h3>
                            <p><?= esc($cmp['penjelasan'] ?? '') ?></p>
                            <div class="compare-examples">
                                <div class="compare-item"><?= esc($cmp['contoh_a'] ?? '') ?></div>
                                <div class="compare-item"><?= esc($cmp['contoh_b'] ?? '') ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if ($kesalahan !== []): ?>
            <section>
                <h2>Kesalahan Umum Pemula</h2>
                <div class="mistake-list">
                    <?php foreach ($kesalahan as $err): ?>
                        <div class="mistake-card">
                            <div class="mistake-bad"><strong style="display:inline-flex; align-items:center; gap:5px;"><?= ui_icon('x', 14) ?> Salah:</strong> <?= esc($err['salah'] ?? '') ?></div>
                            <div class="mistake-good"><strong style="display:inline-flex; align-items:center; gap:5px;"><?= ui_icon('check', 14) ?> Benar:</strong> <?= esc($err['benar'] ?? '') ?></div>
                            <p class="mistake-reason"><?= esc($err['alasan'] ?? '') ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if ($latihan !== []): ?>
            <section class="quiz-section" id="particleQuiz" data-total="<?= count($latihan) ?>">
                <div class="quiz-header">
                    <h2>Mini Latihan Soal Interaktif</h2>
                    <span class="progress-chip" id="quizScore">Skor: 0 / <?= count($latihan) ?></span>
                </div>
                <div class="quiz-list">
                    <?php foreach ($latihan as $qIdx => $q): ?>
                        <div class="quiz-card" data-answer="<?= esc($q['jawaban_benar']) ?>" data-explanation="<?= esc($q['penjelasan']) ?>">
                            <p class="quiz-question">
                                <span class="quiz-num">Soal <?= $qIdx + 1 ?>.</span>
                                <?= esc($q['pertanyaan']) ?>
                            </p>
                            <div class="quiz-options">
                                <?php foreach ($q['pilihan_list'] as $opt): ?>
                                    <button type="button" class="quiz-option" data-choice="<?= esc($opt) ?>">
                                        <?= esc($opt) ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                            <div class="quiz-feedback" hidden></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <div id="partikelNotesMount"></div>
    </article>
</main>

<script src="<?= base_url('assets/js/speech-checker.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/speech-checker.js') ?: '20270101' ?>"></script>
<script src="<?= base_url('assets/js/modules.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/modules.js') ?: '20270101' ?>"></script>
<script>
if (window.NihongoNotes) {
    window.NihongoNotes.mount(document.getElementById('partikelNotesMount'), {
        itemType: 'partikel',
        itemId: <?= json_encode((string) ($item['romaji'] ?? $item['id'] ?? '')) ?>,
        getUrl: <?= json_encode(site_url('api/notes')) ?>,
        saveUrl: <?= json_encode(site_url('api/notes/save')) ?>
    });
}
</script>
</body>
</html>
