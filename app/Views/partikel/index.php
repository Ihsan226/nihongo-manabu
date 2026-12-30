<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Partikel — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261230' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'partikel', 'glyph' => 'は']) ?>
<main class="shell module-page">
    <section class="page-heading">
        <div><p class="eyebrow">Joshi</p><h1>Partikel Bahasa Jepang</h1><p>Pahami fungsi partikel sebelum menyusun kalimat sendiri.</p></div>
    </section>
    <div class="filter-bar" aria-label="Bagian partikel">
        <a class="filter-button <?= empty($showVideos) ? 'active' : '' ?>" href="<?= site_url('partikel') ?>">Daftar Partikel</a>
        <a class="filter-button <?= !empty($showVideos) ? 'active' : '' ?>" href="<?= site_url('partikel?tab=video') ?>">Video Pembelajaran</a>
    </div>
    <?php if (!empty($showVideos)): ?>
        <section class="jlpt-module-grid" aria-label="Video pembelajaran partikel">
            <?php foreach ($videos as $video): ?>
                <article class="jlpt-module-card">
                    <div class="video-frame" style="aspect-ratio:16/9; overflow:hidden; border-radius:12px;">
                        <iframe src="https://www.youtube-nocookie.com/embed/<?= esc($video['id']) ?>?playsinline=1" title="<?= esc($video['title']) ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="width:100%;height:100%;border:0;"></iframe>
                    </div>
                    <h3><?= esc($video['title']) ?></h3>
                    <p><?= esc($video['channel']) ?> · <?= esc($video['duration']) ?></p>
                    <p><?= esc($video['summary']) ?></p>
                    <?php if ((int) (session()->get('user_id') ?? 0) > 0 && !$video['watched']): ?>
                        <form method="post" action="<?= site_url('video-history/mark') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="video_id" value="<?= esc($video['id']) ?>">
                            <input type="hidden" name="context" value="partikel">
                            <input type="hidden" name="return_to" value="partikel?tab=video">
                            <button class="button secondary" type="submit">Sudah Ditonton</button>
                        </form>
                    <?php elseif (!empty($video['watched'])): ?><span class="romaji-pill">Sudah Ditonton</span><?php endif; ?>
                </article>
            <?php endforeach; ?>
        </section>
    <?php else: ?>
    <div class="level-filter-row" aria-label="Filter Level JLPT">
        <span class="level-label">Level JLPT:</span>
        <a class="level-pill <?= ($activeLevel ?? null) === null ? 'active' : '' ?>" href="<?= site_url('partikel') ?>">Semua</a>
        <?php foreach (($levels ?? ['N5','N4','N3','N2','N1']) as $lvl): ?>
            <a class="level-pill <?= ($activeLevel ?? null) === $lvl ? 'active' : '' ?>" href="<?= site_url('partikel?level=' . $lvl) ?>"><?= esc($lvl) ?></a>
        <?php endforeach; ?>
    </div>
    <section class="particle-grid">
        <?php foreach ($items as $item): ?>
        <?php
        $particleLength = mb_strlen((string) $item['partikel'], 'UTF-8');
        $particleSize = $particleLength <= 2 ? 'is-short' : ($particleLength <= 5 ? 'is-medium' : 'is-long');
        ?>
            <a class="particle-card" href="<?= base_url('partikel/' . rawurlencode($item['romaji'])) ?>">
            <span class="particle-letter <?= esc($particleSize) ?>"><?= esc($item['partikel']) ?></span>
                <div><strong><?= esc($item['fungsi']) ?></strong><small><?= esc($item['romaji']) ?></small></div>
                <span class="lesson-arrow">→</span>
            </a>
        <?php endforeach; ?>
    </section>
    <?php endif; ?>
</main>
</body>
</html>
