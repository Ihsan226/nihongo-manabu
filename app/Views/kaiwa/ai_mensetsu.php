<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulasi Kaiwa &amp; Mensetsu AI — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css')?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?> ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'kaiwa', 'glyph' => '面']) ?>

<main class="shell module-page">
    <a class="back-pill-btn" href="<?= site_url('kaiwa') ?>">
        <?= ui_icon('chevron-left', 14) ?><span>Kembali ke Daftar Kaiwa &amp; Mensetsu</span>
    </a>

    <section class="page-heading writing-page-heading">
        <div class="writing-heading-copy">
            <p class="eyebrow">KARIER &amp; PERSIAPAN KERJA &bull; LIVE VIDEO MENSETSU</p>
            <h1>Simulasi Kaiwa &amp; Mensetsu AI</h1>
            <p>Simulasi wawancara kerja Jepang dalam mode ruang video meeting ala Zoom/Google Meet bersama <em>Mensetsukan</em> berbasis CV dan target sektor Anda.</p>
        </div>
        <a class="button secondary" href="<?= site_url('rirekisho') ?>"><?= ui_icon('pencil', 15) ?><span>Kelola CV / Rirekisho</span></a>
    </section>

    <!-- =========================================================
         1. PRE-JOIN LOBBY (SETUP & CEK PERANGKAT / LOKASI)
         ========================================================= -->
    <section id="mensetsuSetupCard" class="mensetsu-lobby-grid" <?= $activeSession !== null ? 'hidden' : '' ?>>
        <div class="jlpt-item-card">
            <div class="vocab-head" style="justify-content:space-between; margin-bottom:14px;">
                <h2 style="margin:0; font-size:1.12rem;">Pengaturan Sesi Wawancara</h2>
                <span class="badge-category"><?= $hasSavedCv ? 'CV Akun Terhubung' : 'Input CV Manual' ?></span>
            </div>

            <div class="prep-calc-grid">
                <label class="prep-field">
                    <span class="prep-field-label"><span>Target Pekerjaan / Sektor</span></span>
                    <select id="mensetsuJobSelect" class="form-control">
                        <option value="SSW Kaigo (Perawat Lansia)">SSW Kaigo (Perawat Lansia)</option>
                        <option value="SSW Pengolahan Makanan">SSW Pengolahan Makanan</option>
                        <option value="SSW Pertanian">SSW Pertanian</option>
                        <option value="SSW Restoran / Gaishoku">SSW Restoran / Gaishoku</option>
                        <option value="IT Engineer / Software Developer">IT Engineer / Software Developer</option>
                        <option value="Manufaktur / Operator Pabrik">Manufaktur / Operator Pabrik</option>
                        <option value="__custom__">Kustom (Tulis Sendiri)</option>
                    </select>
                </label>

                <label id="wrapMensetsuCustomJob" class="prep-field" hidden>
                    <span class="prep-field-label"><span>Posisi / Sektor Kustom</span></span>
                    <input type="text" id="mensetsuCustomJobInput" class="form-control" maxlength="120" placeholder="Contoh: SSW Konstruksi / Perhotelan">
                </label>

                <label class="prep-field">
                    <span class="prep-field-label"><span>Level Bahasa Pewawancara</span></span>
                    <select id="mensetsuLevelSelect" class="form-control">
                        <option value="N5-N4" selected>Sederhana (N5–N4 / Pelan)</option>
                        <option value="N3">Standar Wawancara (N3)</option>
                        <option value="N2-N1">Profesional / Keigo (N2–N1)</option>
                    </select>
                </label>

                <label class="prep-field">
                    <span class="prep-field-label"><span>Mode Jawaban</span></span>
                    <select id="mensetsuModeSelect" class="form-control">
                        <option value="voice" selected>Kamera + Suara (ja-JP) &amp; Teks</option>
                        <option value="text">Ketik Teks Saja</option>
                    </select>
                </label>

                <label class="prep-field">
                    <span class="prep-field-label"><span>Jumlah Pertanyaan</span></span>
                    <select id="mensetsuCountSelect" class="form-control">
                        <option value="5" selected>5 Pertanyaan</option>
                        <option value="8">8 Pertanyaan</option>
                        <option value="10">10 Pertanyaan</option>
                    </select>
                </label>
            </div>

            <label class="prep-field" style="margin-top:14px;">
                <span class="prep-field-label">
                    <span>Konfirmasi Ringkasan CV / Rirekisho</span>
                    <label class="prep-sync-link" style="cursor:pointer;">
                        <span>Impor File .TXT</span>
                        <input type="file" id="mensetsuCvFile" accept=".txt,text/plain" hidden>
                    </label>
                </span>
                <textarea id="mensetsuCvInput" class="form-control" rows="5" maxlength="2500" placeholder="Tempelkan atau lengkapi ringkasan pendidikan, pengalaman kerja, sertifikat JLPT/SSW, dan motivasi melamar..."><?= esc($cvSummary) ?></textarea>
            </label>
        </div>

        <!-- KOLOM LOBBY KAMERA, MIC & GPS -->
        <div class="jlpt-item-card mensetsu-lobby-device-card">
            <div class="vocab-head" style="justify-content:space-between; margin-bottom:10px;">
                <h2 style="margin:0; font-size:1.05rem;">Cek Perangkat &amp; Lokasi</h2>
                <span class="romaji-pill">100% Lokal (Privat)</span>
            </div>

            <div class="mensetsu-lobby-preview">
                <video id="lobbyPreviewVideo" class="mensetsu-mirror-video" autoplay muted playsinline hidden></video>
                <div id="lobbyVideoPlaceholder" class="mensetsu-video-placeholder">
                    <div class="mensetsu-avatar-lg" aria-hidden="true"><?= esc(mb_substr($userName ?? 'K', 0, 1, 'UTF-8')) ?></div>
                    <span>Kamera belum aktif</span>
                    <small>Cek pencahayaan &amp; kerapian pakaian sebelum masuk room.</small>
                </div>
            </div>

            <div class="mensetsu-device-actions">
                <button type="button" class="button secondary" id="btnCheckDevices">
                    <?= ui_icon('video', 15) ?><span>Aktifkan Kamera &amp; Mic</span>
                </button>
                <button type="button" class="button secondary" id="btnCheckLocation">
                    <?= ui_icon('map-pin', 15) ?><span>Deteksi Lokasi (Opsional)</span>
                </button>
            </div>

            <div class="mensetsu-device-status-list">
                <div class="mensetsu-device-row">
                    <span><?= ui_icon('video', 14) ?> Kamera</span>
                    <strong id="lobbyCamStatus">Belum diaktifkan (opsional)</strong>
                </div>
                <div class="mensetsu-device-row">
                    <span><?= ui_icon('mic', 14) ?> Mikrofon (ja-JP)</span>
                    <strong id="lobbyMicStatus">Siap / Menunggu izin</strong>
                </div>
                <div class="mensetsu-device-row">
                    <span><?= ui_icon('map-pin', 14) ?> Konteks Zona Waktu</span>
                    <strong id="lobbyLocStatus">Terdeteksi otomatis</strong>
                </div>
            </div>

            <div id="mensetsuSetupError" class="talang-alert" hidden role="alert"></div>

            <button type="button" class="button primary" id="btnStartAiMensetsu" style="width:100%; margin-top:6px;">
                <?= ui_icon('play', 15) ?><span>Masuk Ruang Wawancara</span>
            </button>
        </div>
    </section>

    <!-- =========================================================
         2. LIVE VIDEO MEETING ROOM (ALA ZOOM / GOOGLE MEET)
         ========================================================= -->
    <div id="mensetsuActiveArea" class="mensetsu-meeting-shell" <?= $activeSession === null ? 'hidden' : '' ?>>
        <!-- TOP BAR MEETING -->
        <header class="mensetsu-meeting-topbar">
            <div class="mensetsu-topbar-left">
                <span class="mensetsu-rec-pill"><i class="mensetsu-rec-dot"></i>REC &bull; Simulasi Aktif</span>
                <span class="mensetsu-timer-pill" id="mensetsuTimer">00:00</span>
                <span class="badge-category" id="statusJobBadge"><?= esc((string) ($activeSession['target_job'] ?? 'SSW Kaigo')) ?></span>
                <span class="romaji-pill" id="mensetsuProgressPill">
                    <?= (int) ($activeSession['questions_asked'] ?? 1) ?> / <?= (int) ($activeSession['max_questions'] ?? 5) ?>
                </span>
                <span class="mensetsu-loc-badge" id="meetingLocationBadge">
                    <?= ui_icon('map-pin', 13) ?><span id="meetingLocationText">Indonesia (WIB)</span>
                </span>
            </div>
            <button type="button" class="button secondary prep-mini-btn" id="btnChangeScenario">
                <?= ui_icon('rotate-ccw', 14) ?><span>Keluar / Ganti Skenario</span>
            </button>
        </header>

        <!-- GRID 2 KOLOM: STAGE VIDEO + SIDEBAR KRITERIA -->
        <div class="mensetsu-layout-grid">
            <div class="mensetsu-main-col">
                <!-- STAGE UTAMA (MENSETSUKAN) + PIP KAMERA USER -->
                <div class="mensetsu-video-stage">
                    <div class="mensetsu-interviewer-stage">
                        <div class="mensetsu-speaking-ring" id="mensetsuSpeakingRing">
                            <div class="mensetsu-stage-avatar" aria-hidden="true">田</div>
                        </div>
                        <div class="mensetsu-stage-identity">
                            <strong>Tanaka-san &bull; Mensetsukan</strong>
                            <small id="mensetsuInterviewerSub">Pewawancara Perusahaan Jepang</small>
                        </div>
                        <div class="mensetsu-waveform" id="mensetsuWaveform" aria-hidden="true">
                            <span></span><span></span><span></span><span></span><span></span>
                        </div>
                    </div>

                    <!-- PICTURE-IN-PICTURE (KAMERA PENGGUNA POJOK KANAN BAWAH) -->
                    <div class="mensetsu-pip-box">
                        <video id="meetingUserVideo" class="mensetsu-mirror-video" autoplay muted playsinline hidden></video>
                        <div id="meetingUserPlaceholder" class="mensetsu-pip-placeholder">
                            <span><?= esc(mb_substr($userName ?? 'K', 0, 1, 'UTF-8')) ?></span>
                        </div>
                        <div class="mensetsu-pip-overlay">
                            <span class="mensetsu-pip-name"><?= esc($userName ?? 'Kandidat') ?></span>
                            <span class="mensetsu-pip-mic" id="pipMicIndicator" title="Status Mikrofon">
                                <?= ui_icon('mic-off', 12) ?>
                            </span>
                        </div>
                        <span class="mensetsu-pip-posture">Arahkan pandangan ke kamera &amp; jaga postur tegak</span>
                    </div>

                    <!-- LIVE SUBTITLE (CAPTION ALA ZOOM) -->
                    <div class="mensetsu-live-caption">
                        <p id="mensetsuInterviewerNote" class="mensetsu-caption-note" hidden></p>
                        <p id="mensetsuCurrentJp" class="mensetsu-caption-jp jp-readable">—</p>
                        <div id="mensetsuCurrentHint" class="mensetsu-caption-sub" hidden>
                            <small id="mensetsuCurrentRomaji">—</small>
                            <p id="mensetsuCurrentId">—</p>
                        </div>
                    </div>
                </div>

                <!-- BOTTOM CONTROL BAR (ALA ZOOM) -->
                <div class="mensetsu-control-bar" role="toolbar" aria-label="Kontrol Video Meeting">
                    <div class="mensetsu-control-group">
                        <button type="button" class="mensetsu-ctrl-btn rs-mic-btn" id="btnMensetsuVoice">
                            <?= ui_icon('mic', 17) ?><span>Bicara (ja-JP)</span>
                        </button>
                        <button type="button" class="mensetsu-ctrl-btn" id="btnToggleCamera">
                            <?= ui_icon('video-off', 17) ?><span>Kamera Off</span>
                        </button>
                        <button type="button" class="mensetsu-ctrl-btn" id="btnInterviewerPlay">
                            <?= ui_icon('volume-2', 17) ?><span>Putar Ulang</span>
                        </button>
                        <button type="button" class="mensetsu-ctrl-btn" id="btnInterviewerSlow">
                            <?= ui_icon('gauge', 17) ?><span>Pelan 0.75x</span>
                        </button>
                        <button type="button" class="mensetsu-ctrl-btn" id="btnToggleTranslation" aria-pressed="false">
                            <?= ui_icon('eye', 17) ?><span>Subtitle</span>
                        </button>
                        <button type="button" class="mensetsu-ctrl-btn" id="btnNeedHint">
                            <?= ui_icon('book-open', 17) ?><span>Ide Jawaban</span>
                        </button>
                    </div>
                    <button type="button" class="mensetsu-ctrl-btn is-end-call" id="btnFinishAiMensetsu">
                        <?= ui_icon('phone-off', 17) ?><span>Akhiri &amp; Evaluasi</span>
                    </button>
                </div>

                <!-- KOTAK REVIEW TRANSKRIP & KIRIM JAWABAN -->
                <section id="mensetsuReplyComposer" class="jlpt-item-card mensetsu-answer-card">
                    <div class="mensetsu-answer-head">
                        <h3 style="margin:0; font-size:.96rem;">Review Transkrip / Ketik Jawaban</h3>
                        <small id="mensetsuMicStatus" class="mensetsu-mic-status" style="margin:0;">Tekan tombol Bicara (ja-JP) atau ketik langsung jawaban Anda.</small>
                    </div>

                    <textarea id="mensetsuAnswerInput" class="form-control" rows="2" maxlength="1500" placeholder="Transkrip ucapan bahasa Jepang Anda akan tampil di sini dan dapat diedit sebelum dikirim..."></textarea>

                    <div id="mensetsuHintPanel" class="mensetsu-hint-panel" hidden>
                        <div class="mensetsu-hint-panel-head">
                            <strong>Ide Jawaban dari Sensei</strong>
                            <button type="button" class="button secondary prep-mini-btn" id="btnCloseHint" aria-label="Tutup ide jawaban"><?= ui_icon('x', 14) ?></button>
                        </div>
                        <p id="mensetsuHintTips" class="mensetsu-hint-tips"></p>
                        <div id="mensetsuHintSamples" class="mensetsu-hint-samples"></div>
                    </div>

                    <div id="mensetsuArenaAlert" class="talang-alert" hidden role="status"></div>

                    <div class="mensetsu-answer-actions">
                        <button type="button" class="button secondary" id="btnSkipQuestion">
                            <?= ui_icon('chevron-right', 15) ?><span>Lewati Pertanyaan</span>
                        </button>
                        <button type="button" class="button primary" id="btnSendMensetsuReply">
                            <span>Kirim Jawaban</span><?= ui_icon('chevron-right', 15) ?>
                        </button>
                    </div>
                </section>

                <!-- LOG TRANSKRIP GILIRAN SEBELUMNYA -->
                <details class="jlpt-item-card prep-breakdown-details" id="mensetsuLogDetails" hidden>
                    <summary class="prep-breakdown-summary">
                        <?= ui_icon('clipboard-check', 16) ?><span>Riwayat Tanya Jawab Sesi Ini (<span id="mensetsuLogCount">0</span>)</span>
                    </summary>
                    <div id="mensetsuChatThread" class="mensetsu-thread"></div>
                </details>
            </div>

            <!-- SIDEBAR KANAN (~30%) -->
            <aside class="mensetsu-sidebar">
                <section class="jlpt-item-card mensetsu-side-card">
                    <h3 style="margin:0 0 10px; font-size:.98rem;">Skenario &amp; Target Pekerjaan</h3>
                    <div class="mensetsu-side-rows">
                        <div class="mensetsu-side-row">
                            <span>Posisi / Sektor</span>
                            <strong id="sideTargetJob"><?= esc((string) ($activeSession['target_job'] ?? 'SSW Kaigo (Perawat Lansia)')) ?></strong>
                        </div>
                        <div class="mensetsu-side-row">
                            <span>Level Pewawancara</span>
                            <strong id="sideLevel"><?= esc((string) ($activeSession['language_level'] ?? 'N5-N4')) ?></strong>
                        </div>
                        <div class="mensetsu-side-row">
                            <span>Status CV</span>
                            <strong id="sideCvStatus"><?= $hasSavedCv ? 'Rirekisho Tersimpan' : 'Ringkasan Manual' ?></strong>
                        </div>
                    </div>
                </section>

                <section class="jlpt-item-card mensetsu-side-card">
                    <h3 style="margin:0 0 12px; font-size:.98rem;">Kriteria Penilaian Mensetsu</h3>
                    <div class="mensetsu-criteria-list">
                        <div class="mensetsu-criteria-item">
                            <div class="mensetsu-criteria-label">
                                <span>Bahasa &amp; Keigo</span>
                                <strong id="critLangVal">—</strong>
                            </div>
                            <div class="mensetsu-criteria-bar"><span id="critLangBar" style="width:0%"></span></div>
                        </div>
                        <div class="mensetsu-criteria-item">
                            <div class="mensetsu-criteria-label">
                                <span>Relevansi CV</span>
                                <strong id="critRelVal">—</strong>
                            </div>
                            <div class="mensetsu-criteria-bar"><span id="critRelBar" style="width:0%"></span></div>
                        </div>
                        <div class="mensetsu-criteria-item">
                            <div class="mensetsu-criteria-label">
                                <span>Etika &amp; Kelancaran</span>
                                <strong id="critEtiVal">—</strong>
                            </div>
                            <div class="mensetsu-criteria-bar"><span id="critEtiBar" style="width:0%"></span></div>
                        </div>
                    </div>
                </section>

                <section class="jlpt-item-card mensetsu-side-card">
                    <h3 style="margin:0 0 10px; font-size:.98rem;">Tips Wawancara</h3>
                    <ul id="mensetsuTipsList" class="mensetsu-tips-list">
                        <li>Awali dengan salam sopan (よろしくお願いいたします) dan jaga kontak mata ke kamera.</li>
                        <li>Hubungkan jawaban dengan pengalaman kerja/magang nyata yang tertulis di CV Anda.</li>
                        <li>Tekankan komitmen pada keselamatan kerja (安全), kedisiplinan waktu, dan kerja sama tim.</li>
                    </ul>
                </section>
            </aside>
        </div>
    </div>

    <!-- =========================================================
         3. TAMPILAN EVALUASI AKHIR
         ========================================================= -->
    <section id="mensetsuEvalCard" class="jlpt-item-card" hidden>
        <div class="prep-calc-header" style="margin-bottom:14px;">
            <div>
                <h2 style="margin:0; font-size:1.15rem;">Hasil Evaluasi Mensetsu</h2>
                <small class="prep-kurs-meta" id="mensetsuEvalMeta">Tersimpan ke riwayat dan terhubung ke Raport Mingguan / Bulanan Anda.</small>
            </div>
            <button type="button" class="button primary" id="btnRestartAiMensetsu">
                <?= ui_icon('rotate-ccw', 15) ?><span>Simulasi Baru</span>
            </button>
        </div>

        <div class="stats-grid" style="margin-bottom:16px;">
            <article class="stat-card accent">
                <span class="stat-label">Skor Keseluruhan</span>
                <strong id="evalScoreOverall">0</strong>
                <small>dari 100</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">Relevansi CV &amp; Job</span>
                <strong id="evalScoreRelevance">0</strong>
                <small>dari 100</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">Bahasa &amp; Keigo</span>
                <strong id="evalScoreLanguage">0</strong>
                <small>dari 100</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">Etika &amp; Kelancaran</span>
                <strong id="evalScoreEtiquette">0</strong>
                <small>dari 100</small>
            </article>
        </div>

        <div class="raport-ai-block" style="margin-bottom:14px;">
            <h3>Ringkasan Pewawancara</h3>
            <p id="evalSummaryText">—</p>
        </div>

        <div class="raport-two-col">
            <div class="raport-ai-block">
                <h3>Hal yang Sudah Baik</h3>
                <ul id="evalGoodPoints"></ul>
            </div>
            <div class="raport-ai-block">
                <h3>Kosakata Penting Sektor Ini</h3>
                <div id="evalVocabList" class="mensetsu-vocab-list"></div>
            </div>
        </div>

        <div class="raport-ai-block" style="margin-top:14px;">
            <h3>Koreksi &amp; Saran Jawaban Keigo</h3>
            <div id="evalCorrectionsList" class="mensetsu-corrections-list"></div>
        </div>
    </section>

    <!-- 4. RIWAYAT SIMULASI -->
    <section class="jlpt-item-card" style="margin-top:18px;">
        <h2 style="margin:0 0 12px; font-size:1.08rem;">Riwayat Simulasi Mensetsu AI</h2>
        <?php if (empty($pastSessions)): ?>
            <p style="margin:0; color:var(--muted);">Belum ada riwayat simulasi Mensetsu AI. Mulai simulasi pertamamu di atas.</p>
        <?php else: ?>
            <div class="talang-saved-list" id="mensetsuHistoryList">
                <?php foreach ($pastSessions as $ps): ?>
                    <div class="talang-saved-card">
                        <div>
                            <strong><?= esc($ps['target_job']) ?> &middot; Level <?= esc($ps['language_level']) ?></strong>
                            <small>
                                <?= esc((string) $ps['created_at']) ?> &middot;
                                Status: <?= $ps['status'] === 'completed' ? 'Selesai (Skor ' . (int) ($ps['score_overall'] ?? 0) . '/100)' : ($ps['status'] === 'in_progress' ? 'Sedang Berlangsung' : 'Dihentikan') ?>
                            </small>
                        </div>
                        <?php if ($ps['status'] === 'completed'): ?>
                            <button type="button" class="button secondary prep-mini-btn btn-view-mensetsu-session" data-session-id="<?= (int) $ps['id'] ?>">
                                <?= ui_icon('eye', 14) ?><span>Lihat Evaluasi</span>
                            </button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<script>
window.NIHONGO_AI_MENSETSU_CONFIG = {
    startUrl: <?= json_encode(site_url('kaiwa/ai-mensetsu/start')) ?>,
    respondUrl: <?= json_encode(site_url('kaiwa/ai-mensetsu/respond')) ?>,
    hintUrl: <?= json_encode(site_url('kaiwa/ai-mensetsu/hint')) ?>,
    finishUrl: <?= json_encode(site_url('kaiwa/ai-mensetsu/finish')) ?>,
    sessionUrlBase: <?= json_encode(site_url('kaiwa/ai-mensetsu/session')) ?>,
    activeSession: <?= json_encode($activeSession, JSON_UNESCAPED_UNICODE) ?>,
    csrfToken: <?= json_encode(csrf_token()) ?>,
    csrfHash: <?= json_encode(csrf_hash()) ?>
};
</script>
<script src="<?= base_url('assets/js/ai-mensetsu.js')?v=<?= @filemtime(FCPATH . 'assets/js/ai-mensetsu.js') ?: '20270101' ?> ?>"></script>
</body>
</html>
