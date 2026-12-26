<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261226' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'register', 'glyph' => 'あ']) ?>

<main class="auth-page-wrap">
    <section class="jlpt-item-card auth-card">
        <p class="eyebrow">Mulai Perjalanan Belajar</p>
        <h1 style="margin:0 0 8px;">Buat Akun</h1>
        <p style="color:var(--muted); margin:0 0 18px;">Atur target JLPT Anda dan kumpulkan XP setiap hari.</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mistake-bad" style="margin-bottom:14px;"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('register') ?>" style="display:grid; gap:12px;">
            <?= csrf_field() ?>
            <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                Nama Lengkap
                <input type="text" name="nama" value="<?= esc(old('nama')) ?>" required class="vocab-search" placeholder="Contoh: Ihsan">
            </label>
            <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                Email
                <input type="email" name="email" value="<?= esc(old('email')) ?>" required class="vocab-search" placeholder="nama@email.com">
            </label>
            <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                Password
                <input type="password" name="password" required minlength="6" class="vocab-search" placeholder="Minimal 6 karakter">
            </label>
            <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                Target Level JLPT
                <select name="target_jlpt" class="vocab-search">
                    <?php foreach (['N5', 'N4', 'N3', 'N2', 'N1'] as $lvl): ?>
                        <option value="<?= $lvl ?>" <?= old('target_jlpt', 'N5') === $lvl ? 'selected' : '' ?>><?= $lvl ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit" class="button primary" style="margin-top:6px;">Daftar &amp; Mulai Belajar</button>
        </form>

        <p style="margin:16px 0 0; text-align:center; color:var(--muted); font-size:.9rem;">
            Sudah punya akun? <a href="<?= site_url('login') ?>" style="color:var(--red-dark); font-weight:800;">Masuk di sini</a>
        </p>
    </section>
</main>
</body>
</html>
