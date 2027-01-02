<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270102' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'login', 'glyph' => 'あ']) ?>

<main class="auth-page-wrap">
    <section class="jlpt-item-card auth-card">
        <p class="eyebrow">Pemulihan Akun</p>
        <h1 style="margin:0 0 8px;">Lupa Password</h1>
        <p style="color:var(--muted); margin:0 0 18px;">Masukkan email akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang password.</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mistake-bad" style="margin-bottom:14px;"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="mistake-good" style="margin-bottom:14px;"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('dev_reset_link')): ?>
            <div class="auth-dev-box">
                <strong>Mode Development (SMTP lokal):</strong><br>
                <a href="<?= esc(session()->getFlashdata('dev_reset_link')) ?>" style="color:var(--red-dark); font-weight:700;">
                    <?= esc(session()->getFlashdata('dev_reset_link')) ?>
                </a>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('forgot-password') ?>" style="display:grid; gap:12px;">
            <?= csrf_field() ?>
            <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                Email Terdaftar
                <input type="email" name="email" value="<?= esc(old('email')) ?>" required class="vocab-search" placeholder="nama@email.com">
            </label>
            <button type="submit" class="button primary" style="margin-top:6px;">Kirim Tautan Reset</button>
        </form>

        <p style="margin:18px 0 0; text-align:center; font-size:.9rem;">
            <a href="<?= site_url('login') ?>" style="display:inline-flex; align-items:center; gap:6px; color:var(--muted); font-weight:700; text-decoration:none;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 12H5"></path>
                    <path d="M12 19l-7-7 7-7"></path>
                </svg>
                <span>Kembali ke halaman Masuk</span>
            </a>
        </p>
    </section>
</main>
</body>
</html>
