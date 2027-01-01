<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulasi Kaiwa &amp; Mensetsu — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css')?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?> ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'kaiwa', 'glyph' => '話']) ?>

<main class="shell module-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Roleplay Interaktif</p>
            <h1>Simulasi Kaiwa &amp; Mensetsu</h1>
            <p>Latih percakapan harian dan wawancara kerja (Keigo vs Teineigo vs Kasual) dengan audio ja-JP dan evaluasi kesopanan.</p>
        </div>
        <div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
            <a class="button primary" href="<?= site_url('kaiwa/ai-mensetsu') ?>"><?= ui_icon('sparkles', 16) ?><span>Simulasi Mensetsu AI (Sesuai CV)</span></a>
            <a class="button secondary" href="<?= site_url('kaiwa/voice-mensetsu') ?>"><?= ui_icon('mic', 16) ?><span>Voice Mensetsu</span></a>
        </div>
    </section>

    <div class="filter-bar" aria-label="Kategori skenario kaiwa">
        <a class="filter-button <?= $activeCategory === null ? 'active' : '' ?>" href="<?= site_url('kaiwa') ?>">Semua (<?= count($scenarios) ?>)</a>
        <a class="filter-button <?= $activeCategory === 'mensetsu' ? 'active' : '' ?>" href="<?= site_url('kaiwa?kategori=mensetsu') ?>">Wawancara Kerja (Mensetsu)</a>
        <a class="filter-button <?= $activeCategory === 'harian' ? 'active' : '' ?>" href="<?= site_url('kaiwa?kategori=harian') ?>">Percakapan Harian</a>
        <a class="filter-button <?= $activeCategory === 'video' ? 'active' : '' ?>" href="<?= site_url('kaiwa?kategori=video') ?>">Video Wawancara &amp; Praktik</a>
    </div>

    <?php if ($activeCategory === 'video'): ?>
        <div class="jlpt-module-grid">
            <?php foreach ($videos as $video): ?>
                <article class="jlpt-module-card">
                    <div style="aspect-ratio:16/9; overflow:hidden; border-radius:12px;">
                        <iframe src="https://www.youtube-nocookie.com/embed/<?= esc($video['id']) ?>?playsinline=1" title="<?= esc($video['title']) ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="width:100%;height:100%;border:0;"></iframe>
                    </div>
                    <h3><?= esc($video['title']) ?></h3>
                    <p><?= esc($video['channel']) ?> · <?= esc($video['duration']) ?></p>
                    <p><?= esc($video['summary']) ?></p>
                    <?php if ((int) (session()->get('user_id') ?? 0) > 0): ?>
                        <?php if ($video['watched']): ?><span class="romaji-pill">Sudah Ditonton</span><?php else: ?>
                            <form method="post" action="<?= site_url('video-history/mark') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="video_id" value="<?= esc($video['id']) ?>">
                                <input type="hidden" name="context" value="kaiwa">
                                <input type="hidden" name="return_to" value="kaiwa?kategori=video">
                                <button class="button secondary" type="submit">Sudah Ditonton</button>
                            </form>
                        <?php endif; ?>
                    <?php else: ?><a class="button secondary" href="<?= site_url('login') ?>">Masuk untuk menyimpan riwayat</a><?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
    <div class="jlpt-module-grid">
        <?php foreach ($scenarios as $sc): ?>
            <a class="jlpt-module-card <?= $sc['kategori'] === 'mensetsu' ? 'official' : '' ?>" href="<?= site_url('kaiwa/' . rawurlencode($sc['slug'])) ?>">
                <div class="jlpt-module-top">
                    <span class="jlpt-module-icon"><?= $sc['kategori'] === 'mensetsu' ? '面' : '話' ?></span>
                    <div class="vocab-head" style="margin:0;">
                        <span class="badge-category"><?= esc($sc['level']) ?></span>
                        <span class="romaji-pill"><?= count($sc['turns']) ?> giliran</span>
                    </div>
                </div>
                <div>
                    <h3><?= esc($sc['judul']) ?></h3>
                    <p><?= esc($sc['deskripsi']) ?></p>
                </div>
                <span style="color:var(--red-dark); font-weight:800; font-size:.9rem;">Mulai Simulasi →</span>
            </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</main>
</body>
</html>
