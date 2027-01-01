<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekomendasi Buku Pembelajaran Resmi — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css')?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?> ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'rekomendasi-buku', 'glyph' => '本']) ?>

<main class="shell module-page">
    <section class="page-heading writing-page-heading">
        <div class="writing-heading-copy">
            <p class="eyebrow">REFERENSI BELAJAR MANDIRI &bull; KURIKULUM TERSTRUKTUR</p>
            <h1>Rekomendasi Buku Pembelajaran Resmi</h1>
            <p>Panduan seri buku utama bahasa Jepang (<em>Minna no Nihongo</em>) dari tingkat pemula N5 hingga menengah N3–N2, terhubung langsung dengan latihan &amp; koreksi Sensei AI.</p>
        </div>
        <a class="button primary" href="<?= site_url('latihan-kurikulum') ?>">
            <?= ui_icon('bot', 16) ?><span>Buka Latihan Kurikulum AI</span>
        </a>
    </section>

    <section class="books-catalog-grid" aria-label="Daftar seri buku Minna no Nihongo">
        <?php foreach ($books as $book): ?>
            <article class="jlpt-item-card book-card">
                <div class="book-card-head">
                    <div class="book-meta-badges">
                        <span class="romaji-pill"><?= esc($book['level']) ?></span>
                        <span class="badge-category"><?= esc($book['chapter_label']) ?></span>
                    </div>
                </div>

                <div>
                    <h2 class="book-title-romaji"><?= esc($book['title_romaji']) ?></h2>
                    <p class="book-title-jp jp-readable"><?= esc($book['title_jp']) ?></p>
                </div>

                <p class="book-summary"><?= esc($book['summary']) ?></p>

                <div class="book-audience-box">
                    <small>Cocok untuk:</small>
                    <p><?= esc($book['audience']) ?></p>
                </div>

                <div class="book-card-actions">
                    <a class="button secondary" href="<?= esc($book['official_url']) ?>" target="_blank" rel="noopener noreferrer">
                        <?= ui_icon('external-link', 15) ?><span>Kunjungi Halaman Resmi</span>
                    </a>
                    <a class="button primary" href="<?= site_url('latihan-kurikulum?buku=' . rawurlencode($book['key'])) ?>">
                        <?= ui_icon('bot', 15) ?><span>Latihan Bab Ini dengan Sensei AI</span>
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <footer class="book-disclaimer-box">
        <?= ui_icon('library', 16) ?>
        <p>Nihongo Step tidak berafiliasi dengan penerbit dan tidak menyediakan file PDF buku. Informasi ini disajikan sebagai referensi belajar mandiri.</p>
    </footer>
</main>
</body>
</html>
