<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270102' ?>">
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

        <div class="auth-divider"><span>atau</span></div>

        <a href="<?= site_url('auth/google') ?>" class="auth-google-btn">
            <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true" style="flex-shrink:0;">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            </svg>
            <span>Daftar / Masuk dengan Google</span>
        </a>

        <p style="margin:16px 0 0; text-align:center; color:var(--muted); font-size:.9rem;">
            Sudah punya akun? <a href="<?= site_url('login') ?>" style="color:var(--red-dark); font-weight:800;">Masuk di sini</a>
        </p>
    </section>
</main>
</body>
</html>
