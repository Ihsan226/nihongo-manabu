<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atur Ulang Password — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270102' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'login', 'glyph' => 'あ']) ?>

<main class="auth-page-wrap">
    <section class="jlpt-item-card auth-card">
        <p class="eyebrow">Pemulihan Akun</p>
        <h1 style="margin:0 0 8px;">Buat Password Baru</h1>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mistake-bad" style="margin-bottom:14px;"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php if (empty($valid)): ?>
            <div class="mistake-bad" style="margin-bottom:16px;">
                Tautan reset password tidak valid atau sudah kedaluwarsa. Silakan ajukan permintaan reset password baru.
            </div>
            <a href="<?= site_url('forgot-password') ?>" class="button primary" style="display:block; text-align:center; text-decoration:none;">
                Minta Tautan Baru
            </a>
        <?php else: ?>
            <p style="color:var(--muted); margin:0 0 18px;">
                Mengatur ulang password untuk <strong><?= esc($email) ?></strong>.
            </p>

            <form method="post" action="<?= site_url('reset-password') ?>" style="display:grid; gap:12px;">
                <?= csrf_field() ?>
                <input type="hidden" name="token" value="<?= esc($token) ?>">
                <input type="hidden" name="email" value="<?= esc($email) ?>">

                <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                    Password Baru
                    <input type="password" name="password" required minlength="6" class="vocab-search" placeholder="Minimal 6 karakter">
                </label>
                <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                    Konfirmasi Password Baru
                    <input type="password" name="password_confirm" required minlength="6" class="vocab-search" placeholder="Ulangi password baru">
                </label>
                <button type="submit" class="button primary" style="margin-top:6px;">Simpan Password Baru</button>
            </form>
        <?php endif; ?>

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
