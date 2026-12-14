<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nihongo Manabu</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="<?= site_url('/') ?>" aria-label="Beranda Nihongo Manabu">
            <span class="brand-mark">あ</span>
            <span>Nihongo Manabu</span>
        </a>
        <nav class="nav" aria-label="Navigasi utama">
            <a class="active" href="<?= site_url('/') ?>">Beranda</a>
            <a href="<?= site_url('hiragana') ?>">Hiragana</a>
            <a href="<?= site_url('katakana') ?>">Katakana</a>
            <a href="<?= site_url('kanji') ?>">Kanji</a>
            <a href="<?= site_url('kosakata') ?>">Kosakata</a>
            <a href="<?= site_url('partikel') ?>">Partikel</a>
        </nav>
    </header>

    <main class="home-container dashboard">
        <section class="hero">
            <p class="eyebrow">Latihan 10–15 menit</p>
            <h1>Belajar bahasa Jepang satu langkah sehari.</h1>
            <p>Pilih huruf dasar, baca romaji, dan tandai huruf yang sudah kamu kuasai.</p>
            <div class="hero-actions">
                <a class="button primary" href="<?= site_url('hiragana') ?>">Mulai Hiragana</a>
                <a class="button secondary" href="<?= site_url('katakana') ?>">Latih Katakana</a>
            </div>
        </section>

        <section class="stats stats-five" aria-label="Ringkasan belajar">
            <article class="stat-card">
                <span class="stat-label">Materi utama</span>
                <strong>46</strong>
                <small>huruf hiragana dasar</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">Lanjutan</span>
                <strong>46</strong>
                <small>huruf katakana dasar</small>
            </article>
            <article class="stat-card accent">
                <span class="stat-label">Target</span>
                <strong>10–15</strong>
                <small>menit setiap hari</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">Kanji</span>
                <strong><?= esc($counts['kanji']) ?></strong>
                <small>karakter dasar tersedia</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">Kosakata</span>
                <strong><?= esc($counts['kosakata']) ?></strong>
                <small>kata praktis tersedia</small>
            </article>
        </section>

        <section class="lesson-list" aria-labelledby="next-title">
            <div>
                <p class="eyebrow">Lanjutkan belajar</p>
                <h2 id="next-title">Materi huruf dasar</h2>
            </div>
            <a class="lesson-card" href="<?= site_url('hiragana') ?>">
                <span class="lesson-glyph">あ</span>
                <span>
                    <strong>Hiragana</strong>
                    <small>Tabel 46 huruf dengan detail dan contoh kata</small>
                </span>
                <span class="lesson-arrow" aria-hidden="true">→</span>
            </a>
            <a class="lesson-card" href="<?= site_url('katakana') ?>">
                <span class="lesson-glyph">ア</span>
                <span>
                    <strong>Katakana</strong>
                    <small>Huruf untuk kata serapan dan nama asing</small>
                </span>
                <span class="lesson-arrow" aria-hidden="true">→</span>
            </a>
            <a class="lesson-card" href="<?= site_url('kanji') ?>">
                <span class="lesson-glyph">日</span>
                <span>
                    <strong>Kanji Dasar</strong>
                    <small>Arti, Onyomi, Kunyomi, dan contoh kata</small>
                </span>
                <span class="lesson-arrow" aria-hidden="true">→</span>
            </a>
            <a class="lesson-card" href="<?= site_url('kosakata') ?>">
                <span class="lesson-glyph">語</span>
                <span>
                    <strong>Kosakata Sehari-hari</strong>
                    <small>Daftar tema dan latihan kartu kilat</small>
                </span>
                <span class="lesson-arrow" aria-hidden="true">→</span>
            </a>
            <a class="lesson-card" href="<?= site_url('partikel') ?>">
                <span class="lesson-glyph">は</span>
                <span>
                    <strong>Partikel Tata Bahasa</strong>
                    <small>Fungsi, pola kalimat, dan contoh</small>
                </span>
                <span class="lesson-arrow" aria-hidden="true">→</span>
            </a>
        </section>
    </main>
</body>
</html>
