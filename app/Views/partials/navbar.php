<?php
$active = $active ?? '';
$glyph = $glyph ?? 'あ';
$isHuruf = in_array($active, ['hiragana', 'katakana', 'kanji'], true);
$isBelajar = in_array($active, ['hiragana', 'katakana', 'kanji', 'kosakata', 'latihan-menulis', 'latihan-membaca', 'latihan-berbicara', 'latihan-membaca-berbicara', 'dokkai', 'partikel', 'mistake-vault', 'rekomendasi-buku', 'latihan-kurikulum'], true);
$isUjian = in_array($active, ['jlpt', 'ssw', 'kaiwa', 'analyzer'], true);
$isKarier = in_array($active, ['rirekisho', 'persiapan', 'loker'], true);

$userId = (int) (session()->get('user_id') ?? 0);
$streakDays = 0;
$userLv = 1;
$userName = (string) (session()->get('user_name') ?? '');
$userEmail = (string) (session()->get('user_email') ?? '');
$userAvatar = (string) (session()->get('user_avatar') ?? '');

try {
    $streakSummary = (new \App\Models\UserStreakModel())->getDashboardSummary($userId);
    $streakDays = (int) ($streakSummary['current_streak'] ?? 0);
    if ($userId > 0) {
        $uRow = (new \App\Models\UserModel())->find($userId);
        if ($uRow !== null) {
            $userLv = (int) ($uRow['level_user'] ?? 1);
            $userName = (string) ($uRow['nama'] ?? $userName);
            $userEmail = (string) ($uRow['email'] ?? $userEmail);
            $userAvatar = (string) ($uRow['avatar'] ?? $userAvatar);
        }
    }
} catch (\Throwable $e) {
    // Abaikan jika tabel belum dimigrasi
}
$userInitial = $userName !== '' ? mb_strtoupper(mb_substr($userName, 0, 1)) : 'U';
?>
<script>
(function(){
    try {
        if (localStorage.getItem('nihongo-step-theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
        var jpSize = localStorage.getItem('nihongo-step-jp-font') || 'normal';
        document.documentElement.setAttribute('data-jp-size', jpSize);
    } catch (e) {}
})();
</script>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="<?= site_url('/') ?>" aria-label="Beranda Nihongo Step">
            <span class="brand-mark"><?= esc($glyph) ?></span>
            <span class="brand-title">Nihongo Step</span>
        </a>

        <!-- MENU TENGAH DESKTOP (RINGKAS & TERSTRUKTUR) -->
        <nav class="nav nav-center" aria-label="Navigasi utama">
            <a class="<?= $active === 'home' ? 'active' : '' ?>" href="<?= site_url('/') ?>">Beranda</a>

            <div class="nav-dropdown">
                <button type="button" class="nav-drop-btn <?= $isBelajar ? 'active' : '' ?>" aria-haspopup="true" aria-expanded="false">
                    Belajar ▾
                </button>
                <div class="nav-drop-menu">
                    <a class="<?= $active === 'hiragana' ? 'active' : '' ?>" href="<?= site_url('hiragana') ?>">Hiragana</a>
                    <a class="<?= $active === 'katakana' ? 'active' : '' ?>" href="<?= site_url('katakana') ?>">Katakana</a>
                    <a class="<?= $active === 'kanji' ? 'active' : '' ?>" href="<?= site_url('kanji') ?>">Kanji</a>
                    <a class="<?= $active === 'kosakata' ? 'active' : '' ?>" href="<?= site_url('kosakata') ?>">Kosakata</a>
                    <a class="<?= $active === 'latihan-menulis' ? 'active' : '' ?>" href="<?= site_url('latihan-menulis') ?>">Latihan Menulis</a>
                    <a class="<?= $active === 'latihan-membaca' ? 'active' : '' ?>" href="<?= site_url('latihan-membaca') ?>">Latihan Membaca</a>
                    <a class="<?= $active === 'latihan-berbicara' ? 'active' : '' ?>" href="<?= site_url('latihan-berbicara') ?>">Latihan Berbicara</a>
                    <a class="<?= $active === 'dokkai' ? 'active' : '' ?>" href="<?= site_url('dokkai') ?>">Dokkai (Bacaan)</a>
                    <a class="<?= $active === 'partikel' ? 'active' : '' ?>" href="<?= site_url('partikel') ?>">Partikel</a>
                    <a class="<?= $active === 'rekomendasi-buku' ? 'active' : '' ?>" href="<?= site_url('rekomendasi-buku') ?>">Rekomendasi Buku</a>
                    <a class="<?= $active === 'latihan-kurikulum' ? 'active' : '' ?>" href="<?= site_url('latihan-kurikulum') ?>">Latihan Kurikulum AI</a>
                    <a class="<?= $active === 'mistake-vault' ? 'active' : '' ?>" href="<?= site_url('mistake-vault') ?>">Mistake Vault</a>
                </div>
            </div>

            <div class="nav-dropdown">
                <button type="button" class="nav-drop-btn <?= $isUjian ? 'active' : '' ?>" aria-haspopup="true" aria-expanded="false">
                    Ujian &amp; Latihan ▾
                </button>
                <div class="nav-drop-menu">
                    <a class="<?= $active === 'jlpt' ? 'active' : '' ?>" href="<?= site_url('jlpt') ?>">JLPT (N5–N1)</a>
                    <a class="<?= $active === 'ssw' ? 'active' : '' ?>" href="<?= site_url('ssw') ?>">SSW / JFT-Basic</a>
                    <a class="<?= $active === 'kaiwa' ? 'active' : '' ?>" href="<?= site_url('kaiwa') ?>">Kaiwa &amp; Voice Mensetsu</a>
                    <a class="<?= $active === 'analyzer' ? 'active' : '' ?>" href="<?= site_url('analyzer') ?>">Pemecah Kalimat</a>
                </div>
            </div>

            <div class="nav-dropdown">
                <button type="button" class="nav-drop-btn <?= $isKarier ? 'active' : '' ?>" aria-haspopup="true" aria-expanded="false">
                    Karier ▾
                </button>
                <div class="nav-drop-menu">
                    <a class="<?= $active === 'rirekisho' ? 'active' : '' ?>" href="<?= site_url('rirekisho') ?>">Rirekisho &amp; Jikoshoukai</a>
                    <a class="<?= $active === 'persiapan' ? 'active' : '' ?>" href="<?= site_url('persiapan-jepang') ?>">Persiapan Jepang</a>
                    <a class="<?= $active === 'loker' ? 'active' : '' ?>" href="<?= site_url('loker') ?>">Loker Jepang</a>
                </div>
            </div>

            <a class="<?= $active === 'tutor' ? 'active' : '' ?>" href="<?= site_url('tutor') ?>">Sensei AI</a>
        </nav>

        <!-- KANAN DESKTOP: PENCARIAN CEPAT & DROPDOWN AKUN -->
        <div class="nav-right-desktop">
            <button type="button" class="nav-search-trigger" id="globalSearchTriggerDesktop" aria-label="Pencarian Cepat (Ctrl+K)">
                <?= ui_icon('search', 15) ?>
                <span>Cari...</span>
                <kbd class="nav-search-kbd">Ctrl+K</kbd>
            </button>
            <div class="account-dropdown" id="accountDropdown">
                <button type="button" class="account-trigger" id="accountTriggerBtn" aria-haspopup="true" aria-expanded="false">
                    <?php if ($userId > 0): ?>
                        <?php if ($userAvatar !== ''): ?>
                            <img src="<?= base_url($userAvatar) ?>" alt="<?= esc($userName) ?>" class="avatar-circle-sm" width="28" height="28" style="width:28px;height:28px;max-width:28px;max-height:28px;object-fit:cover;border-radius:999px;flex-shrink:0;">
                        <?php else: ?>
                            <span class="avatar-circle-sm avatar-initial"><?= esc($userInitial) ?></span>
                        <?php endif; ?>
                        <span class="account-trigger-name"><?= esc($userName) ?></span>
                    <?php else: ?>
                        <span class="avatar-circle-sm avatar-initial"><?= ui_icon('user', 15) ?></span>
                        <span class="account-trigger-name">Akun / Masuk</span>
                    <?php endif; ?>
                    <span class="account-caret">▾</span>
                </button>

                <div class="account-menu" id="accountMenuPanel" role="menu">
                    <?php if ($userId > 0): ?>
                        <div class="account-menu-header">
                            <?php if ($userAvatar !== ''): ?>
                                <img src="<?= base_url($userAvatar) ?>" alt="<?= esc($userName) ?>" class="avatar-circle-md" width="44" height="44" style="width:44px;height:44px;max-width:44px;max-height:44px;object-fit:cover;border-radius:999px;flex-shrink:0;">
                            <?php else: ?>
                                <span class="avatar-circle-md avatar-initial"><?= esc($userInitial) ?></span>
                            <?php endif; ?>
                            <div class="account-menu-meta">
                                <strong><?= esc($userName) ?></strong>
                                <small><?= esc($userEmail) ?></small>
                            </div>
                        </div>
                        <div class="account-menu-links">
                            <a href="<?= site_url('profil') ?>" class="account-menu-link"><?= ui_icon('pencil', 15) ?><span>Edit Profil &amp; Statistik</span></a>
                            <a href="<?= site_url('raport') ?>" class="account-menu-link"><?= ui_icon('bar-chart', 15) ?><span>Raport Belajar (AI)</span></a>
                            <a href="<?= site_url('mistake-vault') ?>" class="account-menu-link"><?= ui_icon('shield-alert', 15) ?><span>Mistake Vault</span></a>
                        </div>
                    <?php else: ?>
                        <div class="account-menu-header" style="justify-content:space-between;">
                            <div class="account-menu-meta">
                                <strong>Mode Tamu</strong>
                                <small>Masuk untuk simpan progres &amp; profil</small>
                            </div>
                        </div>
                        <div class="account-menu-links" style="display:grid; grid-template-columns:1fr 1fr; gap:6px; padding:8px 12px;">
                            <a href="<?= site_url('login') ?>" class="button primary" style="min-height:36px; padding:6px 10px; font-size:.82rem;">Masuk</a>
                            <a href="<?= site_url('register') ?>" class="button secondary" style="min-height:36px; padding:6px 10px; font-size:.82rem;">Daftar</a>
                        </div>
                    <?php endif; ?>

                    <div class="account-menu-prefs">
                        <div class="pref-row">
                            <span><?= ui_icon('moon', 15) ?><span>Dark Mode</span></span>
                            <button type="button" class="theme-switch-btn" id="desktopThemeSwitch" role="switch" aria-checked="false" aria-label="Toggle Dark Mode">
                                <span class="theme-switch-knob"></span>
                            </button>
                        </div>
                        <div class="pref-row" style="flex-direction:column; align-items:stretch; gap:6px;">
                            <span>あ Ukuran Huruf Jepang</span>
                            <div class="font-pill-group" role="group" aria-label="Ukuran Huruf Jepang">
                                <button type="button" class="font-pill-btn" data-jp-font-opt="normal">Normal</button>
                                <button type="button" class="font-pill-btn" data-jp-font-opt="large">Besar</button>
                                <button type="button" class="font-pill-btn" data-jp-font-opt="xlarge">Sangat Besar</button>
                            </div>
                        </div>
                    </div>

                    <?php if ($userId > 0): ?>
                        <div class="account-menu-footer">
                            <a href="<?= site_url('logout') ?>" class="account-logout-btn">Keluar (Logout)</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- KANAN MOBILE (<= 768px) -->
        <div class="mobile-top-status">
            <button type="button" class="mobile-search-btn" id="globalSearchTriggerMobile" aria-label="Pencarian Cepat">
                <?= ui_icon('search', 17) ?>
            </button>
            <span class="mobile-stat-chip" title="Daily Streak"><?= ui_icon('flame', 14) ?><span><?= esc($streakDays) ?></span></span>
            <?php if ($userId > 0): ?>
                <a class="mobile-profile-btn" href="<?= site_url('profil') ?>" aria-label="Edit Profil">
                    <?php if ($userAvatar !== ''): ?>
                        <img src="<?= base_url($userAvatar) ?>" alt="<?= esc($userName) ?>" style="width:100%;height:100%;object-fit:cover;border-radius:10px;">
                    <?php else: ?>
                        <?= esc($userInitial) ?>
                    <?php endif; ?>
                </a>
            <?php else: ?>
                <a class="mobile-profile-btn" href="<?= site_url('login') ?>" aria-label="Masuk"><?= ui_icon('key-round', 16) ?></a>
            <?php endif; ?>
            <button type="button" class="mobile-hamburger-btn" id="mobileHeaderMenuBtn" aria-label="Menu Navigasi" aria-expanded="false" aria-controls="mobileBottomSheet">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
        </div>
    </div>
</header>

<!-- MOBILE BOTTOM NAVIGATION BAR (<= 768px) -->
<nav class="mobile-bottom-nav" aria-label="Navigasi bawah mobile">
    <a class="mobile-nav-item <?= $active === 'home' ? 'active' : '' ?>" href="<?= site_url('/') ?>">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
        <span>Beranda</span>
    </a>
    <a class="mobile-nav-item <?= $isHuruf ? 'active' : '' ?>" href="<?= site_url('hiragana') ?>">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 3v4m2 14c3-3 5-7 5-11H7c0 4 2 8 5 11z"/></svg>
        <span>Huruf</span>
    </a>
    <a class="mobile-nav-item <?= $active === 'kosakata' ? 'active' : '' ?>" href="<?= site_url('kosakata') ?>">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        <span>Kosakata</span>
    </a>
    <a class="mobile-nav-item <?= $active === 'jlpt' ? 'active' : '' ?>" href="<?= site_url('jlpt') ?>">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        <span>Latihan</span>
    </a>
    <button type="button" class="mobile-nav-item" id="mobileMoreBtn" aria-expanded="false" aria-controls="mobileBottomSheet">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
        <span>Menu Lain</span>
    </button>
</nav>

<!-- MOBILE BOTTOM SHEET DRAWER -->
<div class="bottom-sheet-backdrop" id="mobileSheetBackdrop" hidden>
    <div class="bottom-sheet" id="mobileBottomSheet" role="dialog" aria-label="Menu Lainnya" style="max-height:85vh; overflow-y:auto;">
        <div class="bottom-sheet-handle"></div>
        <div class="bottom-sheet-head">
            <strong>Menu Nihongo Step</strong>
            <button type="button" class="button secondary" id="mobileSheetClose" style="min-height:36px; padding:4px 12px;" aria-label="Tutup"><?= ui_icon('x', 16) ?></button>
        </div>

        <div class="bottom-sheet-grid">
            <a class="sheet-tile <?= $active === 'hiragana' ? 'active' : '' ?>" href="<?= site_url('hiragana') ?>"><span>あ</span><small>Hiragana</small></a>
            <a class="sheet-tile <?= $active === 'katakana' ? 'active' : '' ?>" href="<?= site_url('katakana') ?>"><span>ア</span><small>Katakana</small></a>
            <a class="sheet-tile <?= $active === 'kanji' ? 'active' : '' ?>" href="<?= site_url('kanji') ?>"><span>日</span><small>Kanji</small></a>
            <a class="sheet-tile <?= $active === 'latihan-menulis' ? 'active' : '' ?>" href="<?= site_url('latihan-menulis') ?>"><span>書</span><small>Menulis</small></a>
            <a class="sheet-tile <?= $active === 'latihan-membaca' ? 'active' : '' ?>" href="<?= site_url('latihan-membaca') ?>"><span><?= ui_icon('book-open', 22) ?></span><small>Membaca</small></a>
            <a class="sheet-tile <?= $active === 'latihan-berbicara' ? 'active' : '' ?>" href="<?= site_url('latihan-berbicara') ?>"><span><?= ui_icon('mic', 22) ?></span><small>Berbicara</small></a>
            <a class="sheet-tile <?= $active === 'dokkai' ? 'active' : '' ?>" href="<?= site_url('dokkai') ?>"><span>読</span><small>Dokkai</small></a>
            <a class="sheet-tile <?= $active === 'rekomendasi-buku' ? 'active' : '' ?>" href="<?= site_url('rekomendasi-buku') ?>"><span><?= ui_icon('library', 22) ?></span><small>Buku</small></a>
            <a class="sheet-tile <?= $active === 'latihan-kurikulum' ? 'active' : '' ?>" href="<?= site_url('latihan-kurikulum') ?>"><span><?= ui_icon('book-open', 22) ?></span><small>Kurikulum</small></a>
            <a class="sheet-tile <?= $active === 'partikel' ? 'active' : '' ?>" href="<?= site_url('partikel') ?>"><span>は</span><small>Partikel</small></a>
            <a class="sheet-tile <?= $active === 'mistake-vault' ? 'active' : '' ?>" href="<?= site_url('mistake-vault') ?>"><span>復</span><small>Mistake Vault</small></a>
            <a class="sheet-tile <?= $active === 'ssw' ? 'active' : '' ?>" href="<?= site_url('ssw') ?>"><span>技</span><small>SSW / JFT</small></a>
            <a class="sheet-tile <?= $active === 'kaiwa' ? 'active' : '' ?>" href="<?= site_url('kaiwa') ?>"><span>話</span><small>Kaiwa</small></a>
            <a class="sheet-tile <?= $active === 'tutor' ? 'active' : '' ?>" href="<?= site_url('tutor') ?>"><span><?= ui_icon('bot', 22) ?></span><small>Sensei AI</small></a>
            <a class="sheet-tile <?= $active === 'analyzer' ? 'active' : '' ?>" href="<?= site_url('analyzer') ?>"><span>析</span><small>Analyzer</small></a>
            <a class="sheet-tile <?= $active === 'rirekisho' ? 'active' : '' ?>" href="<?= site_url('rirekisho') ?>"><span>履</span><small>Rirekisho</small></a>
            <a class="sheet-tile <?= $active === 'persiapan' ? 'active' : '' ?>" href="<?= site_url('persiapan-jepang') ?>"><span>旅</span><small>Persiapan</small></a>
            <a class="sheet-tile <?= $active === 'loker' ? 'active' : '' ?>" href="<?= site_url('loker') ?>"><span><?= ui_icon('briefcase', 22) ?></span><small>Loker</small></a>
            <?php if ($userId > 0): ?>
                <a class="sheet-tile <?= $active === 'profil' ? 'active' : '' ?>" href="<?= site_url('profil') ?>"><span><?= ui_icon('pencil', 22) ?></span><small>Edit Profil</small></a>
                <a class="sheet-tile <?= $active === 'raport' ? 'active' : '' ?>" href="<?= site_url('raport') ?>"><span><?= ui_icon('bar-chart', 22) ?></span><small>Raport</small></a>
                <a class="sheet-tile" href="<?= site_url('logout') ?>"><span><?= ui_icon('log-out', 22) ?></span><small>Keluar</small></a>
            <?php else: ?>
                <a class="sheet-tile <?= $active === 'login' ? 'active' : '' ?>" href="<?= site_url('login') ?>"><span><?= ui_icon('key-round', 22) ?></span><small>Masuk</small></a>
                <a class="sheet-tile <?= $active === 'register' ? 'active' : '' ?>" href="<?= site_url('register') ?>"><span><?= ui_icon('user-plus', 22) ?></span><small>Daftar</small></a>
            <?php endif; ?>
        </div>

        <div class="account-menu-prefs" style="margin-top:14px; border-top:1px solid var(--line); padding-top:12px;">
            <div class="pref-row">
                <span><?= ui_icon('moon', 15) ?><span>Dark Mode</span></span>
                <button type="button" class="theme-switch-btn" id="mobileThemeSwitch" role="switch" aria-checked="false" aria-label="Toggle Dark Mode">
                    <span class="theme-switch-knob"></span>
                </button>
            </div>
            <div class="pref-row" style="flex-direction:column; align-items:stretch; gap:6px;">
                <span>あ Ukuran Huruf Jepang</span>
                <div class="font-pill-group" role="group" aria-label="Ukuran Huruf Jepang Mobile">
                    <button type="button" class="font-pill-btn" data-jp-font-opt="normal">Normal</button>
                    <button type="button" class="font-pill-btn" data-jp-font-opt="large">Besar</button>
                    <button type="button" class="font-pill-btn" data-jp-font-opt="xlarge">Sangat Besar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($userId > 0 && $active !== 'tutor'): ?>
    <?= view('partials/ai_tutor_widget', ['active' => $active]) ?>
<?php endif; ?>

<script src="<?= base_url('assets/js/ui-icons.js')?v=<?= @filemtime(FCPATH . 'assets/js/ui-icons.js') ?: '20270101' ?> ?>"></script>
<script src="<?= base_url('assets/js/tts-audio.js')?v=<?= @filemtime(FCPATH . 'assets/js/tts-audio.js') ?: '20270101' ?> ?>"></script>
<script src="<?= base_url('assets/js/user-notes.js')?v=<?= @filemtime(FCPATH . 'assets/js/user-notes.js') ?: '20270101' ?> ?>"></script>
<!-- GLOBAL SEARCH COMMAND PALETTE (Ctrl+K / Cmd+K) -->
<div class="global-search-backdrop" id="globalSearchBackdrop" hidden>
    <div class="global-search-modal" role="dialog" aria-modal="true" aria-label="Pencarian Cepat Nihongo Step">
        <div class="global-search-input-row">
            <?= ui_icon('search', 18) ?>
            <input type="search"
                   id="globalSearchInput"
                   class="global-search-input"
                   autocomplete="off"
                   spellcheck="false"
                   placeholder="Cari kanji, kosakata, partikel, dokkai, atau halaman fitur...">
            <button type="button" class="global-search-esc" id="globalSearchCloseBtn" aria-label="Tutup pencarian">Esc</button>
        </div>

        <div id="globalSearchResults" class="global-search-results" role="listbox" aria-label="Hasil pencarian"></div>

        <div class="global-search-footer">
            <span><kbd>&uarr;</kbd> <kbd>&darr;</kbd> navigasi</span>
            <span><kbd>Enter</kbd> buka</span>
            <span><kbd>Esc</kbd> tutup</span>
        </div>
    </div>
</div>
<script>
window.NIHONGO_GLOBAL_SEARCH_CONFIG = {
    searchUrl: <?= json_encode(site_url('api/search')) ?>,
    tutorUrl: <?= json_encode(site_url('tutor')) ?>
};
</script>
<script src="<?= base_url('assets/js/global-search.js')?v=<?= @filemtime(FCPATH . 'assets/js/global-search.js') ?: '20270101' ?> ?>" defer></script>

<script>
(function () {
    // 1. Mobile Bottom Sheet Drawer
    const moreBtn = document.getElementById('mobileMoreBtn');
    const headerMenuBtn = document.getElementById('mobileHeaderMenuBtn');
    const backdrop = document.getElementById('mobileSheetBackdrop');
    const closeBtn = document.getElementById('mobileSheetClose');

    const syncButtons = (expanded) => {
        const val = expanded ? 'true' : 'false';
        moreBtn?.setAttribute('aria-expanded', val);
        headerMenuBtn?.setAttribute('aria-expanded', val);
    };
    const closeSheet = () => {
        if (backdrop) backdrop.hidden = true;
        syncButtons(false);
    };
    const toggleSheet = () => {
        if (!backdrop) return;
        const opening = backdrop.hidden;
        backdrop.hidden = !opening;
        syncButtons(opening);
    };
    moreBtn?.addEventListener('click', toggleSheet);
    headerMenuBtn?.addEventListener('click', toggleSheet);
    closeBtn?.addEventListener('click', closeSheet);
    backdrop?.addEventListener('click', (e) => { if (e.target === backdrop) closeSheet(); });

    // 2. Desktop Kategori Dropdowns (Belajar, Ujian & Latihan, Karier)
    const navDrops = document.querySelectorAll('.nav-dropdown');
    navDrops.forEach((drop) => {
        const btn = drop.querySelector('.nav-drop-btn');
        btn?.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const willOpen = !drop.classList.contains('open');
            navDrops.forEach((d) => d.classList.remove('open'));
            accountDrop?.classList.remove('open');
            if (willOpen) drop.classList.add('open');
        });
    });

    // 3. Desktop Account Dropdown
    const accountDrop = document.getElementById('accountDropdown');
    const accountTrigger = document.getElementById('accountTriggerBtn');
    const accountPanel = document.getElementById('accountMenuPanel');

    accountTrigger?.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        const willOpen = !accountDrop.classList.contains('open');
        navDrops.forEach((d) => d.classList.remove('open'));
        accountDrop.classList.toggle('open', willOpen);
        accountTrigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    });

    // Cegah klik di dalam menu pengaturan menutup dropdown akun
    accountPanel?.addEventListener('click', (e) => {
        if (!e.target.closest('a')) {
            e.stopPropagation();
        }
    });

    document.addEventListener('click', (e) => {
        navDrops.forEach((d) => {
            if (!d.contains(e.target)) d.classList.remove('open');
        });
        if (accountDrop && !accountDrop.contains(e.target)) {
            accountDrop.classList.remove('open');
            accountTrigger?.setAttribute('aria-expanded', 'false');
        }
    });

    // 4. Dark Mode & Ukuran Huruf Jepang
    const deskSwitch = document.getElementById('desktopThemeSwitch');
    const mobSwitch = document.getElementById('mobileThemeSwitch');
    const fontBtns = document.querySelectorAll('[data-jp-font-opt]');

    function syncThemeSwitches() {
        const isDark = document.documentElement.classList.contains('dark');
        [deskSwitch, mobSwitch].forEach((sw) => {
            if (!sw) return;
            sw.classList.toggle('on', isDark);
            sw.setAttribute('aria-checked', isDark ? 'true' : 'false');
        });
    }

    function toggleTheme() {
        const isDark = document.documentElement.classList.toggle('dark');
        try { localStorage.setItem('nihongo-step-theme', isDark ? 'dark' : 'light'); } catch (_) {}
        syncThemeSwitches();
    }

    function applyFontSize(val) {
        const size = ['normal', 'large', 'xlarge'].includes(val) ? val : 'normal';
        document.documentElement.setAttribute('data-jp-size', size);
        try { localStorage.setItem('nihongo-step-jp-font', size); } catch (_) {}
        fontBtns.forEach((b) => {
            b.classList.toggle('active', b.dataset.jpFontOpt === size);
        });
    }

    deskSwitch?.addEventListener('click', toggleTheme);
    mobSwitch?.addEventListener('click', toggleTheme);
    fontBtns.forEach((b) => {
        b.addEventListener('click', () => applyFontSize(b.dataset.jpFontOpt));
    });
    syncThemeSwitches();
    applyFontSize(document.documentElement.getAttribute('data-jp-size') || 'normal');

    // 5. Live study timer di latar belakang (mencatat menit belajar setiap 60 detik)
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

    // 6. Pembersih otomatis sisa Service Worker & cache lama
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.getRegistrations().then((regs) => regs.forEach((r) => r.unregister()));
    }
    if ('caches' in window) {
        caches.keys().then((keys) => keys.forEach((k) => caches.delete(k)));
    }
}());
</script>
