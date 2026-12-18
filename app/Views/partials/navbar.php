<?php
$active = $active ?? '';
$glyph = $glyph ?? 'あ';
$isHuruf = in_array($active, ['hiragana', 'katakana', 'kanji'], true);

$pageTitles = [
    'home'      => 'Nihongo Manabu',
    'hiragana'  => 'Hiragana',
    'katakana'  => 'Katakana',
    'kanji'     => 'Kanji JLPT',
    'kosakata'  => 'Kosakata',
    'partikel'  => 'Partikel',
    'tutor'     => 'Sensei AI',
    'jlpt'      => 'JLPT Hub',
    'ssw'       => 'SSW Tokutei Ginou',
    'kaiwa'     => 'Simulasi Kaiwa',
    'analyzer'  => 'Pemecah Kalimat',
    'rirekisho' => 'Rirekisho CV',
    'loker'     => 'Peluang Kerja Jepang',
    'profil'    => 'Profil & Lencana',
    'login'     => 'Masuk Akun',
    'register'  => 'Daftar Akun',
];
$mobileTitle = $pageTitles[$active] ?? 'Nihongo Manabu';

$userId = (int) (session()->get('user_id') ?? 0);
$streakDays = 0;
$userLv = 1;
try {
    $streakSummary = (new \App\Models\UserStreakModel())->getDashboardSummary($userId);
    $streakDays = (int) ($streakSummary['current_streak'] ?? 0);
    if ($userId > 0) {
        $uRow = (new \App\Models\UserModel())->find($userId);
        $userLv = (int) ($uRow['level_user'] ?? 1);
    }
} catch (\Throwable $e) {
    // Abaikan jika tabel belum dimigrasi
}
?>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="<?= site_url('/') ?>" aria-label="Beranda Nihongo Manabu">
            <span class="brand-mark"><?= esc($glyph) ?></span>
            <span class="brand-desktop-title">Nihongo Manabu</span>
            <span class="brand-mobile-title"><?= esc($mobileTitle) ?></span>
        </a>

        <div class="mobile-top-status">
            <span class="mobile-stat-chip" title="Daily Streak">🔥 <?= esc($streakDays) ?></span>
            <?php if ($userId > 0): ?>
                <span class="mobile-stat-chip">Lv.<?= esc($userLv) ?></span>
                <a class="mobile-profile-btn" href="<?= site_url('profil') ?>" aria-label="Profil">👤</a>
            <?php else: ?>
                <a class="mobile-profile-btn" href="<?= site_url('login') ?>" aria-label="Masuk">🔑</a>
            <?php endif; ?>
        </div>

        <nav class="nav" aria-label="Navigasi utama">
            <a class="<?= $active === 'home' ? 'active' : '' ?>" href="<?= site_url('/') ?>">Beranda</a>
            <div class="nav-dropdown">
                <button type="button" class="nav-drop-btn <?= $isHuruf ? 'active' : '' ?>" aria-haspopup="true">
                    Huruf ▾
                </button>
                <div class="nav-drop-menu">
                    <a class="<?= $active === 'hiragana' ? 'active' : '' ?>" href="<?= site_url('hiragana') ?>">Hiragana</a>
                    <a class="<?= $active === 'katakana' ? 'active' : '' ?>" href="<?= site_url('katakana') ?>">Katakana</a>
                    <a class="<?= $active === 'kanji' ? 'active' : '' ?>" href="<?= site_url('kanji') ?>">Kanji</a>
                </div>
            </div>
            <a class="<?= $active === 'kosakata' ? 'active' : '' ?>" href="<?= site_url('kosakata') ?>">Kosakata</a>
            <a class="<?= $active === 'partikel' ? 'active' : '' ?>" href="<?= site_url('partikel') ?>">Partikel</a>
            <a class="<?= $active === 'tutor' ? 'active' : '' ?>" href="<?= site_url('tutor') ?>">Sensei AI</a>
            <a class="<?= $active === 'jlpt' ? 'active' : '' ?>" href="<?= site_url('jlpt') ?>">JLPT</a>
            <a class="<?= $active === 'ssw' ? 'active' : '' ?>" href="<?= site_url('ssw') ?>">SSW</a>
            <a class="<?= $active === 'kaiwa' ? 'active' : '' ?>" href="<?= site_url('kaiwa') ?>">Kaiwa</a>
            <a class="<?= $active === 'analyzer' ? 'active' : '' ?>" href="<?= site_url('analyzer') ?>">Analyzer</a>
            <a class="<?= $active === 'rirekisho' ? 'active' : '' ?>" href="<?= site_url('rirekisho') ?>">Rirekisho</a>
            <a class="<?= $active === 'loker' ? 'active' : '' ?>" href="<?= site_url('loker') ?>">Loker</a>
            <?php if ($userId > 0): ?>
                <a class="<?= $active === 'profil' ? 'active' : '' ?>" href="<?= site_url('profil') ?>">
                    👤 <?= esc(session()->get('user_name')) ?>
                </a>
                <a href="<?= site_url('logout') ?>">Keluar</a>
            <?php else: ?>
                <a class="<?= $active === 'login' ? 'active' : '' ?>" href="<?= site_url('login') ?>">Masuk</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<!-- MOBILE BOTTOM NAVIGATION BAR (<= 768px) -->
<nav class="mobile-bottom-nav" aria-label="Navigasi bawah mobile">
    <a class="mobile-nav-item <?= $active === 'home' ? 'active' : '' ?>" href="<?= site_url('/') ?>">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
        <span>Beranda</span>
    </a>
    <a class="mobile-nav-item <?= $isHuruf ? 'active' : '' ?>" href="<?= site_url('hiragana') ?>">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M10 3v4m2 14c3-3 5-7 5-11H7c0 4 2 8 5 11z"/></svg>
        <span>Huruf</span>
    </a>
    <a class="mobile-nav-item <?= $active === 'kosakata' ? 'active' : '' ?>" href="<?= site_url('kosakata') ?>">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        <span>Kosakata</span>
    </a>
    <a class="mobile-nav-item <?= $active === 'jlpt' ? 'active' : '' ?>" href="<?= site_url('jlpt') ?>">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        <span>Latihan</span>
    </a>
    <button type="button" class="mobile-nav-item" id="mobileMoreBtn" aria-expanded="false" aria-controls="mobileBottomSheet">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
        <span>Menu Lain</span>
    </button>
</nav>

<!-- MOBILE BOTTOM SHEET DRAWER -->
<div class="bottom-sheet-backdrop" id="mobileSheetBackdrop" hidden>
    <div class="bottom-sheet" id="mobileBottomSheet" role="dialog" aria-label="Menu Lainnya">
        <div class="bottom-sheet-handle"></div>
        <div class="bottom-sheet-head">
            <strong>Semua Fitur Nihongo Manabu</strong>
            <button type="button" class="button secondary" id="mobileSheetClose" style="min-height:36px; padding:4px 12px;">✕</button>
        </div>
        <div class="bottom-sheet-grid">
            <a class="sheet-tile <?= $active === 'hiragana' ? 'active' : '' ?>" href="<?= site_url('hiragana') ?>"><span>あ</span><small>Hiragana</small></a>
            <a class="sheet-tile <?= $active === 'katakana' ? 'active' : '' ?>" href="<?= site_url('katakana') ?>"><span>ア</span><small>Katakana</small></a>
            <a class="sheet-tile <?= $active === 'kanji' ? 'active' : '' ?>" href="<?= site_url('kanji') ?>"><span>日</span><small>Kanji</small></a>
            <a class="sheet-tile <?= $active === 'partikel' ? 'active' : '' ?>" href="<?= site_url('partikel') ?>"><span>は</span><small>Partikel</small></a>
            <a class="sheet-tile <?= $active === 'ssw' ? 'active' : '' ?>" href="<?= site_url('ssw') ?>">
                <span aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></span>
                <small>SSW</small>
            </a>
            <a class="sheet-tile <?= $active === 'kaiwa' ? 'active' : '' ?>" href="<?= site_url('kaiwa') ?>"><span>話</span><small>Kaiwa</small></a>
            <a class="sheet-tile <?= $active === 'tutor' ? 'active' : '' ?>" href="<?= site_url('tutor') ?>">
                <span aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 9 9 0 0 1-4-.9L3 21l1.9-5.5a9 9 0 0 1-.9-4A8.5 8.5 0 0 1 12.5 3h.5a8.5 8.5 0 0 1 8 8z"/></svg></span>
                <small>Sensei AI</small>
            </a>
            <a class="sheet-tile <?= $active === 'analyzer' ? 'active' : '' ?>" href="<?= site_url('analyzer') ?>"><span>析</span><small>Analyzer</small></a>
            <a class="sheet-tile <?= $active === 'rirekisho' ? 'active' : '' ?>" href="<?= site_url('rirekisho') ?>"><span>履</span><small>Rirekisho</small></a>
            <a class="sheet-tile <?= $active === 'loker' ? 'active' : '' ?>" href="<?= site_url('loker') ?>">
                <span aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
                <small>Loker</small>
            </a>
            <?php if ($userId > 0): ?>
                <a class="sheet-tile <?= $active === 'profil' ? 'active' : '' ?>" href="<?= site_url('profil') ?>"><span>👤</span><small>Profil</small></a>
                <a class="sheet-tile" href="<?= site_url('logout') ?>"><span>🚪</span><small>Keluar</small></a>
            <?php else: ?>
                <a class="sheet-tile <?= $active === 'login' ? 'active' : '' ?>" href="<?= site_url('login') ?>"><span>🔑</span><small>Masuk</small></a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if ($userId > 0): ?>
    <?= view('partials/ai_tutor_widget', ['active' => $active]) ?>
<?php endif; ?>

<script>
(function () {
    const moreBtn = document.getElementById('mobileMoreBtn');
    const backdrop = document.getElementById('mobileSheetBackdrop');
    const closeBtn = document.getElementById('mobileSheetClose');

    const closeSheet = () => {
        if (backdrop) backdrop.hidden = true;
        moreBtn?.setAttribute('aria-expanded', 'false');
    };

    moreBtn?.addEventListener('click', () => {
        if (!backdrop) return;
        const opening = backdrop.hidden;
        backdrop.hidden = !opening;
        moreBtn.setAttribute('aria-expanded', opening ? 'true' : 'false');
    });
    closeBtn?.addEventListener('click', closeSheet);
    backdrop?.addEventListener('click', (e) => { if (e.target === backdrop) closeSheet(); });

    // Live study timer di latar belakang (mencatat menit belajar setiap 60 detik)
    if (!window.__nihongoStudyTimerStarted) {
        window.__nihongoStudyTimerStarted = true;
        setInterval(() => {
            if (document.hidden) return;
            fetch(<?= json_encode(site_url('api/user/activity')) ?>, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ minutes: 1, reviews: 0 }),
            }).catch(() => {});
        }, 60000);
    }

    // Pembersih otomatis sisa Service Worker & cache lama
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.getRegistrations().then((regs) => regs.forEach((r) => r.unregister()));
    }
    if ('caches' in window) {
        caches.keys().then((keys) => keys.forEach((k) => caches.delete(k)));
    }
}());
</script>
