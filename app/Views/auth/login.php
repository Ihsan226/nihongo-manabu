<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261230' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'login', 'glyph' => 'あ']) ?>

<main class="auth-page-wrap">
    <section class="jlpt-item-card auth-card">
        <p class="eyebrow">Akun Nihongo Step</p>
        <h1 style="margin:0 0 8px;">Masuk</h1>
        <p style="color:var(--muted); margin:0 0 18px;">Simpan progres SRS, Daily Streak, XP, dan riwayat JLPT di akun Anda.</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mistake-bad" style="margin-bottom:14px;"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('login') ?>" style="display:grid; gap:12px;">
            <?= csrf_field() ?>
            <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                Email
                <input type="email" name="email" value="<?= esc(old('email')) ?>" required class="vocab-search" placeholder="nama@email.com">
            </label>
            <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                Password
                <input type="password" name="password" required class="vocab-search" placeholder="Minimal 6 karakter">
            </label>
            <button type="submit" class="button primary" style="margin-top:6px;">Masuk</button>
        </form>

        <p style="margin:16px 0 0; text-align:center; color:var(--muted); font-size:.9rem;">
            Belum punya akun? <a href="<?= site_url('register') ?>" style="color:var(--red-dark); font-weight:800;">Daftar sekarang</a>
        </p>
    </section>
</main>
</body>
</html>
