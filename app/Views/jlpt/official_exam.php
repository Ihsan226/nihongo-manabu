<?php
$isTwoSessions = in_array($level, ['N2', 'N1'], true);
$totalSessions = $isTwoSessions ? 2 : 3;
$timers = $rules['session_timers'] ?? ($isTwoSessions ? ['sesi_1' => 105, 'sesi_2' => 50] : ['sesi_1' => 20, 'sesi_2' => 40, 'sesi_3' => 30]);
$sesi1 = $packet['sesi_1'] ?? [];
$sesi2 = $packet['sesi_2'] ?? [];
$sesi3 = $packet['sesi_3'] ?? [];
$totalSoal = count($sesi1) + count($sesi2) + count($sesi3);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulasi Standar Resmi JLPT <?= esc($level) ?> (Proctored Mock Exam) — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?>">
    <script src="<?= base_url('assets/js/tts-audio.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/tts-audio.js') ?: '20270101' ?>"></script>
    <style>
        body.proctored-exam { background: #FAF8F5; color: #0F172A; user-select: none; -webkit-user-select: none; }
        .exam-topbar { position: sticky; top: 0; z-index: 90; background: #102039; color: #fff; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; border-bottom: 3px solid #C84337; }
        .exam-session-pills { display: flex; gap: 8px; flex-wrap: wrap; }
        .exam-session-pill { padding: 6px 12px; border-radius: 999px; font-size: 0.82rem; font-weight: 700; background: rgba(255,255,255,0.12); color: rgba(255,255,255,0.75); }
        .exam-session-pill.active { background: #C84337; color: #fff; }
        .exam-session-pill.done { background: #16a34a; color: #fff; }
        .exam-timer-box { font-family: monospace; font-size: 1.3rem; font-weight: 800; background: rgba(255,255,255,0.12); padding: 6px 14px; border-radius: 8px; }
        .exam-timer-box.warn { background: #C84337; animation: pulseWarn 1s infinite; }
        @keyframes pulseWarn { 0%,100%{opacity:1} 50%{opacity:.75} }
        .floating-webcam { position: fixed; top: 76px; right: 16px; z-index: 95; width: 148px; background: #102039; border: 2px solid #C84337; border-radius: 10px; overflow: hidden; box-shadow: 0 8px 24px rgba(0,0,0,0.22); }
        .floating-webcam video { width: 100%; height: 105px; object-fit: cover; display: block; transform: scaleX(-1); }
        .floating-webcam-label { font-size: 0.68rem; font-weight: 700; color: #fff; text-align: center; padding: 4px; background: #C84337; letter-spacing: 0.04em; }
        .exam-workspace { max-width: 1120px; margin: 22px auto 80px; padding: 0 20px; display: grid; grid-template-columns: 1fr 280px; gap: 20px; align-items: start; }
        .exam-q-card { background: #fff; border: 1px solid #e5dfd5; border-radius: 14px; padding: 20px; margin-bottom: 16px; }
        .exam-opt { display: flex; align-items: center; gap: 10px; padding: 11px 14px; border: 1px solid #e5dfd5; border-radius: 10px; margin-top: 8px; cursor: pointer; transition: 0.15s; background: #FAF8F5; }
        .exam-opt:hover { border-color: #102039; background: #f2eee7; }
        .exam-opt input:checked + span { font-weight: 700; color: #C84337; }
        .exam-nav-panel { background: #fff; border: 1px solid #e5dfd5; border-radius: 14px; padding: 16px; position: sticky; top: 82px; margin-top: 120px; }
        .exam-num-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px; margin: 12px 0; }
        .exam-num-btn { height: 34px; border-radius: 7px; border: 1px solid #d4ccc0; background: #FAF8F5; font-weight: 700; cursor: pointer; font-size: 0.85rem; }
        .exam-num-btn.answered { background: #102039; color: #fff; border-color: #102039; }
        .exam-num-btn.flagged { background: #f59e0b; color: #fff; border-color: #d97706; }
        @media (max-width: 900px) {
            .exam-workspace { grid-template-columns: 1fr; }
            .exam-nav-panel { position: static; margin-top: 0; }
            .floating-webcam { width: 104px; top: auto; bottom: 14px; right: 12px; }
            .floating-webcam video { height: 74px; }
        }
    </style>
</head>
<body class="proctored-exam">

<!-- TAHAP PRA-UJIAN: ENTERPRISE ASSESSMENT PORTAL GATE -->
<div id="proctorGate" class="proctor-portal-wrap">
    <section class="proctor-portal-card" aria-label="Verifikasi Perangkat dan Pengawasan Ujian">
        <header class="proctor-portal-header">
            <div>
                <p class="proctor-portal-kicker">Nihongo Step MOCK ASSESSMENT · LEVEL <?= esc($level) ?></p>
                <h1 class="proctor-portal-title">Verifikasi Perangkat &amp; Simulasi Standar Resmi JLPT</h1>
            </div>
            <div class="proctor-reg-badge">REG: <?= esc($regNumber) ?></div>
        </header>

        <div class="proctor-split-grid">
            <!-- KOLOM KIRI (42%): FEED KAMERA & IDENTITAS KANDIDAT -->
            <div class="proctor-left-col">
                <div class="proctor-video-frame">
                    <video id="gateVideo" autoplay playsinline muted></video>
                    <div id="camLiveBadge" class="proctor-live-pill offline">
                        <span class="proctor-live-dot"></span>
                        <span id="camLiveText">STANDBY</span>
                    </div>
                </div>

                <table class="proctor-spec-table">
                    <tbody>
                        <tr>
                            <th>Nama Kandidat</th>
                            <td><strong><?= esc($userName) ?></strong></td>
                        </tr>
                        <tr>
                            <th>Struktur Ujian</th>
                            <td><strong><?= esc($totalSessions) ?> Sesi <?= $isTwoSessions ? 'Gabungan' : 'Bertahap' ?> (<?= esc($totalSoal) ?> Soal · <?= esc($rules['total_minutes']) ?> Menit)</strong></td>
                        </tr>
                        <tr>
                            <th>Koordinat Lokasi</th>
                            <td class="mono-coord"><span id="gpsCoordText">Menunggu verifikasi...</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- KOLOM KANAN (58%): CHECKLIST SISTEM & TATA TERTIB -->
            <div class="proctor-right-col">
                <div class="proctor-checklist">
                    <div class="proctor-check-row" id="rowCam">
                        <div class="proctor-check-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
                        </div>
                        <div class="proctor-check-info">
                            <strong>Kamera Pengawas (Webcam)</strong>
                            <small id="statusCam">Memeriksa akses kamera depan...</small>
                        </div>
                        <div class="proctor-check-action">
                            <button type="button" class="proctor-outline-btn" id="btnRetryCam">Izinkan Kamera</button>
                            <span class="proctor-verified-pill" id="pillCam" style="display:none;"><span class="dot"></span>Terverifikasi</span>
                        </div>
                    </div>

                    <div class="proctor-check-row" id="rowGps">
                        <div class="proctor-check-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div class="proctor-check-info">
                            <strong>Verifikasi Lokasi (GPS)</strong>
                            <small id="statusGps">Memeriksa izin lokasi perangkat...</small>
                        </div>
                        <div class="proctor-check-action">
                            <button type="button" class="proctor-outline-btn" id="btnRetryGps">Izinkan Lokasi</button>
                            <span class="proctor-verified-pill" id="pillGps" style="display:none;"><span class="dot"></span>Terverifikasi</span>
                        </div>
                    </div>

                    <div class="proctor-check-row" id="rowFs">
                        <div class="proctor-check-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"/></svg>
                        </div>
                        <div class="proctor-check-info">
                            <strong>Penguncian Layar Penuh (Fullscreen Lock)</strong>
                            <small>Mode layar penuh diaktifkan otomatis saat ujian dimulai.</small>
                        </div>
                        <div class="proctor-check-action">
                            <span class="proctor-verified-pill"><span class="dot"></span>Siap Dikunci</span>
                        </div>
                    </div>
                </div>

                <div class="proctor-rules-callout" role="note">
                    <div class="proctor-callout-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    </div>
                    <div>
                        <strong>Tata Tertib Pengawasan Ujian Resmi</strong>
                        <p>Selama sesi berlangsung, peserta dilarang berpindah tab browser, meminimalkan aplikasi, keluar dari mode layar penuh, atau menonaktifkan kamera. Pelanggaran terhadap ketentuan ini mengakibatkan pembatalan ujian secara otomatis dengan skor 0 dan tidak dapat kembali ke sesi sebelumnya.</p>
                    </div>
                </div>
            </div>
        </div>

        <footer class="proctor-portal-footer">
            <a href="<?= site_url('jlpt?level=' . $level) ?>" class="proctor-back-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Kembali ke Hub JLPT
            </a>
            <button type="button" id="btnStartOfficial" class="proctor-start-btn" disabled>
                <span>Lengkapi Verifikasi untuk Memulai</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
        </footer>
    </section>
</div>

<!-- ARENA UJIAN RESMI (TERSEMBUNYI HINGGA LOLOS VERIFIKASI) -->
<div id="examArena" style="display:none;">
    <header class="exam-topbar">
        <div>
            <strong style="font-size:1.05rem;">Simulasi Standar Resmi JLPT <?= esc($level) ?></strong>
            <span style="font-size:0.82rem; opacity:0.8; margin-left:8px;"><?= esc($regNumber) ?></span>
        </div>
        <div class="exam-session-pills">
            <?php if ($isTwoSessions): ?>
                <span class="exam-session-pill active" id="pillSesi1">1. Moji・Goi・Bunpou &amp; Dokkai (<?= esc($timers['sesi_1']) ?>m)</span>
                <span class="exam-session-pill" id="pillSesi2">2. Choukai (<?= esc($timers['sesi_2']) ?>m)</span>
            <?php else: ?>
                <span class="exam-session-pill active" id="pillSesi1">1. Moji-Goi (<?= esc($timers['sesi_1']) ?>m)</span>
                <span class="exam-session-pill" id="pillSesi2">2. Bunpou &amp; Dokkai (<?= esc($timers['sesi_2']) ?>m)</span>
                <span class="exam-session-pill" id="pillSesi3">3. Choukai (<?= esc($timers['sesi_3']) ?>m)</span>
            <?php endif; ?>
        </div>
        <div class="exam-timer-box" id="sectionTimer">00:00</div>
    </header>

    <div class="floating-webcam">
        <div class="floating-webcam-label">● PROCTORING AKTIF</div>
        <video id="liveVideo" autoplay playsinline muted></video>
    </div>

    <form id="officialExamForm" method="post" action="<?= site_url('jlpt/' . $level . '/submit') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="mode" value="resmi">
        <input type="hidden" name="durasi_detik" id="inputDurasi" value="1">
        <input type="hidden" name="gps_lat" id="inputGpsLat" value="">
        <input type="hidden" name="gps_lng" id="inputGpsLng" value="">
        <input type="hidden" name="camera_verified" id="inputCamVerified" value="0">

        <div class="exam-workspace">
            <div>
                <!-- SESI 1 -->
                <section id="secPanel1" class="session-panel">
                    <div class="jlpt-item-card" style="margin-bottom:16px; border-left:4px solid #C84337;">
                        <?php if ($isTwoSessions): ?>
                            <h2 style="margin:0 0 4px;">Sesi 1: Gengo Chishiki (Moji・Goi・Bunpou) &amp; Dokkai</h2>
                            <p style="margin:0 0 10px; color:var(--muted);">Kosakata, Kanji, Tata Bahasa &amp; Pemahaman Bacaan (<?= count($sesi1) ?> soal). Waktu sesi: <?= esc($timers['sesi_1']) ?> menit.</p>
                            <div class="filter-bar" style="margin:0;">
                                <button type="button" class="filter-button active s1-subfilter" onclick="filterSesi1Sub('all', this)">Semua Bagian</button>
                                <button type="button" class="filter-button s1-subfilter" onclick="filterSesi1Sub('moji_goi', this)">Moji・Goi</button>
                                <button type="button" class="filter-button s1-subfilter" onclick="filterSesi1Sub('bunpou', this)">Bunpou</button>
                                <button type="button" class="filter-button s1-subfilter" onclick="filterSesi1Sub('dokkai', this)">Dokkai</button>
                            </div>
                        <?php else: ?>
                            <h2 style="margin:0 0 4px;">Sesi 1: Gengo Chishiki (Moji・Goi)</h2>
                            <p style="margin:0; color:var(--muted);">Kosakata &amp; Kanji (<?= count($sesi1) ?> soal). Waktu sesi: <?= esc($timers['sesi_1']) ?> menit.</p>
                        <?php endif; ?>
                    </div>
                    <?php foreach ($sesi1 as $idx => $q): ?>
                        <article class="exam-q-card s1-card" id="qcard-1-<?= $idx ?>" data-subsec="<?= esc($q['section'] ?? 'moji_goi') ?>">
                            <div class="vocab-head">
                                <span class="function-num">1.<?= $idx + 1 ?></span>
                                <span class="badge-category"><?= esc(strtoupper(str_replace('_', '-', $q['section'] ?? 'moji_goi'))) ?> · <?= esc($q['topik']) ?></span>
                                <button type="button" class="button secondary" style="margin-left:auto; padding:4px 10px; font-size:0.78rem;" onclick="toggleFlag('1-<?= $idx ?>')">Ragu</button>
                            </div>
                            <?php if (!empty($q['dokkai_teks'])): ?>
                                <div style="background:#FAF8F5; border:1px solid #e5dfd5; border-radius:10px; padding:14px; margin:10px 0; line-height:1.8; font-size:1rem;">
                                    <?= nl2br(esc($q['dokkai_teks'])) ?>
                                </div>
                            <?php endif; ?>
                            <p style="font-weight:700; font-size:1.05rem; margin:10px 0;"><?= esc($q['pertanyaan']) ?></p>
                            <?php foreach (($q['pilihan_list'] ?? []) as $opt): ?>
                                <label class="exam-opt">
                                    <input type="radio" name="answers[<?= esc($q['id']) ?>]" value="<?= esc($opt) ?>" onchange="markAnswered('1-<?= $idx ?>')">
                                    <span><?= esc($opt) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </article>
                    <?php endforeach; ?>
                    <div style="text-align:right; margin-top:18px;">
                        <button type="button" class="button primary" onclick="advanceSection(2)">
                            <?= $isTwoSessions ? 'Lanjut ke Sesi 2: Choukai →' : 'Kumpulkan Sesi 1 &amp; Lanjut ke Sesi 2 →' ?>
                        </button>
                    </div>
                </section>

                <!-- SESI 2 (BUNPOU & DOKKAI UNTUK N5-N3, ATAU CHOUKAI UNTUK N2-N1) -->
                <section id="secPanel2" class="session-panel" style="display:none;">
                    <?php if ($isTwoSessions): ?>
                        <div class="jlpt-item-card" style="margin-bottom:16px; border-left:4px solid #C84337;">
                            <h2 style="margin:0 0 4px;">Sesi 2: Choukai (Menyimak)</h2>
                            <p style="margin:0; color:var(--muted);">Setiap soal audio hanya dapat diputar maksimal <strong>2 kali</strong> seperti ujian resmi JLPT. Waktu sesi: <?= esc($timers['sesi_2']) ?> menit.</p>
                        </div>
                        <?php foreach ($sesi2 as $idx => $q): ?>
                            <article class="exam-q-card" id="qcard-2-<?= $idx ?>">
                                <div class="vocab-head">
                                    <span class="function-num">2.<?= $idx + 1 ?></span>
                                    <span class="badge-category">CHOUKAI · <?= esc($q['topik']) ?></span>
                                    <button type="button" class="button secondary" style="margin-left:auto; padding:4px 10px; font-size:0.78rem;" onclick="toggleFlag('2-<?= $idx ?>')">Ragu</button>
                                </div>
                                <div style="display:flex; align-items:center; gap:12px; margin:10px 0; flex-wrap:wrap;">
                                    <button type="button" class="button primary" id="audioBtn-<?= $idx ?>"
                                        data-script="<?= esc($q['audio_script'] ?? '') ?>"
                                        data-rate="<?= esc($q['kecepatan'] ?? '1.0') ?>"
                                        data-plays="0"
                                        onclick="playChoukaiLimited(<?= $idx ?>)">
                                        Putar Audio (Sisa 2/2)
                                    </button>
                                    <small id="audioStatus-<?= $idx ?>" style="color:var(--muted);">Belum diputar</small>
                                </div>
                                <p style="font-weight:700; font-size:1.05rem; margin:10px 0;"><?= esc($q['pertanyaan']) ?></p>
                                <?php foreach (($q['pilihan_list'] ?? []) as $opt): ?>
                                    <label class="exam-opt">
                                        <input type="radio" name="answers[<?= esc($q['id']) ?>]" value="<?= esc($opt) ?>" onchange="markAnswered('2-<?= $idx ?>')">
                                        <span><?= esc($opt) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </article>
                        <?php endforeach; ?>
                        <div style="text-align:right; margin-top:18px;">
                            <button type="button" class="button primary" onclick="finishOfficialExam()">Selesai &amp; Lihat Hasil →</button>
                        </div>
                    <?php else: ?>
                        <div class="jlpt-item-card" style="margin-bottom:16px; border-left:4px solid #C84337;">
                            <h2 style="margin:0 0 4px;">Sesi 2: Bunpou &amp; Dokkai</h2>
                            <p style="margin:0; color:var(--muted);">Tata Bahasa &amp; Pemahaman Bacaan (<?= count($sesi2) ?> soal). Waktu sesi: <?= esc($timers['sesi_2']) ?> menit.</p>
                        </div>
                        <?php foreach ($sesi2 as $idx => $q): ?>
                            <article class="exam-q-card" id="qcard-2-<?= $idx ?>">
                                <div class="vocab-head">
                                    <span class="function-num">2.<?= $idx + 1 ?></span>
                                    <span class="badge-category"><?= esc(strtoupper($q['section'])) ?> · <?= esc($q['topik']) ?></span>
                                    <button type="button" class="button secondary" style="margin-left:auto; padding:4px 10px; font-size:0.78rem;" onclick="toggleFlag('2-<?= $idx ?>')">Ragu</button>
                                </div>
                                <?php if (!empty($q['dokkai_teks'])): ?>
                                    <div style="background:#FAF8F5; border:1px solid #e5dfd5; border-radius:10px; padding:14px; margin:10px 0; line-height:1.8; font-size:1rem;">
                                        <?= nl2br(esc($q['dokkai_teks'])) ?>
                                    </div>
                                <?php endif; ?>
                                <p style="font-weight:700; font-size:1.05rem; margin:10px 0;"><?= esc($q['pertanyaan']) ?></p>
                                <?php foreach (($q['pilihan_list'] ?? []) as $opt): ?>
                                    <label class="exam-opt">
                                        <input type="radio" name="answers[<?= esc($q['id']) ?>]" value="<?= esc($opt) ?>" onchange="markAnswered('2-<?= $idx ?>')">
                                        <span><?= esc($opt) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </article>
                        <?php endforeach; ?>
                        <div style="text-align:right; margin-top:18px;">
                            <button type="button" class="button primary" onclick="advanceSection(3)">Kumpulkan Sesi 2 &amp; Lanjut ke Sesi 3 (Choukai) →</button>
                        </div>
                    <?php endif; ?>
                </section>

                <?php if (!$isTwoSessions): ?>
                <!-- SESI 3: CHOUKAI UNTUK N5-N3 -->
                <section id="secPanel3" class="session-panel" style="display:none;">
                    <div class="jlpt-item-card" style="margin-bottom:16px; border-left:4px solid #C84337;">
                        <h2 style="margin:0 0 4px;">Sesi 3: Choukai (Menyimak)</h2>
                        <p style="margin:0; color:var(--muted);">Setiap soal audio hanya dapat diputar maksimal <strong>2 kali</strong> seperti ujian resmi JLPT. Waktu sesi: <?= esc($timers['sesi_3']) ?> menit.</p>
                    </div>
                    <?php foreach ($sesi3 as $idx => $q): ?>
                        <article class="exam-q-card" id="qcard-3-<?= $idx ?>">
                            <div class="vocab-head">
                                <span class="function-num">3.<?= $idx + 1 ?></span>
                                <span class="badge-category">CHOUKAI · <?= esc($q['topik']) ?></span>
                                <button type="button" class="button secondary" style="margin-left:auto; padding:4px 10px; font-size:0.78rem;" onclick="toggleFlag('3-<?= $idx ?>')">Ragu</button>
                            </div>
                            <div style="display:flex; align-items:center; gap:12px; margin:10px 0; flex-wrap:wrap;">
                                <button type="button" class="button primary" id="audioBtn-<?= $idx ?>"
                                    data-script="<?= esc($q['audio_script'] ?? '') ?>"
                                    data-rate="<?= esc($q['kecepatan'] ?? '1.0') ?>"
                                    data-plays="0"
                                    onclick="playChoukaiLimited(<?= $idx ?>)">
                                    Putar Audio (Sisa 2/2)
                                </button>
                                <small id="audioStatus-<?= $idx ?>" style="color:var(--muted);">Belum diputar</small>
                            </div>
                            <p style="font-weight:700; font-size:1.05rem; margin:10px 0;"><?= esc($q['pertanyaan']) ?></p>
                            <?php foreach (($q['pilihan_list'] ?? []) as $opt): ?>
                                <label class="exam-opt">
                                    <input type="radio" name="answers[<?= esc($q['id']) ?>]" value="<?= esc($opt) ?>" onchange="markAnswered('3-<?= $idx ?>')">
                                    <span><?= esc($opt) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </article>
                    <?php endforeach; ?>
                    <div style="text-align:right; margin-top:18px;">
                        <button type="button" class="button primary" onclick="finishOfficialExam()">Selesai &amp; Lihat Hasil →</button>
                    </div>
                </section>
                <?php endif; ?>
            </div>

            <!-- PANEL NAVIGASI NOMOR SOAL SESI AKTIF -->
            <aside class="exam-nav-panel">
                <strong id="navPanelTitle">Navigasi Sesi 1</strong>
                <div class="exam-num-grid" id="navGrid1">
                    <?php foreach ($sesi1 as $idx => $q): ?>
                        <button type="button" class="exam-num-btn" id="navbtn-1-<?= $idx ?>" onclick="jumpTo('qcard-1-<?= $idx ?>')"><?= $idx + 1 ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="exam-num-grid" id="navGrid2" style="display:none;">
                    <?php foreach ($sesi2 as $idx => $q): ?>
                        <button type="button" class="exam-num-btn" id="navbtn-2-<?= $idx ?>" onclick="jumpTo('qcard-2-<?= $idx ?>')"><?= $idx + 1 ?></button>
                    <?php endforeach; ?>
                </div>
                <?php if (!$isTwoSessions): ?>
                <div class="exam-num-grid" id="navGrid3" style="display:none;">
                    <?php foreach ($sesi3 as $idx => $q): ?>
                        <button type="button" class="exam-num-btn" id="navbtn-3-<?= $idx ?>" onclick="jumpTo('qcard-3-<?= $idx ?>')"><?= $idx + 1 ?></button>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <p style="font-size:0.78rem; color:var(--muted); margin:8px 0 0;">
                    Catatan: Setelah mengumpulkan sesi, Anda tidak dapat kembali ke sesi sebelumnya.
                </p>
            </aside>
        </div>
    </form>

    <!-- MODAL KONFIRMASI INLINE (TIDAK MEMICU WINDOW.BLUR / KELUAR FULLSCREEN) -->
    <div id="sessionConfirmModal" style="display:none; position:fixed; inset:0; z-index:120; background:rgba(16,32,57,0.65); align-items:center; justify-content:center; padding:20px;">
        <div style="background:#fff; border:1px solid #e5dfd5; border-radius:16px; max-width:440px; width:100%; padding:24px; box-shadow:0 20px 50px rgba(0,0,0,0.25);">
            <h3 id="confirmModalTitle" style="margin:0 0 8px; color:#102039;">Konfirmasi</h3>
            <p id="confirmModalBody" style="margin:0 0 18px; color:var(--muted); line-height:1.5;"></p>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="button secondary" id="confirmModalCancel">Batal</button>
                <button type="button" class="button primary" id="confirmModalOk">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const LEVEL = <?= json_encode($level) ?>;
    const DISQUALIFY_URL = <?= json_encode(site_url('jlpt/' . $level . '/disqualify')) ?>;
    const HOME_URL = <?= json_encode(site_url('/')) ?>;
    const TOTAL_SESSIONS = <?= (int) $totalSessions ?>;
    const SESSION_MINUTES = {
        1: <?= (int) ($timers['sesi_1'] ?? 20) ?>,
        2: <?= (int) ($timers['sesi_2'] ?? 40) ?>,
        <?php if (!$isTwoSessions): ?>
        3: <?= (int) ($timers['sesi_3'] ?? 30) ?>,
        <?php endif; ?>
    };

    let mediaStream = null;
    let camOk = false;
    let gpsOk = false;
    let gpsLat = '';
    let gpsLng = '';
    let examStarted = false;
    let isTransitioningSession = false;
    let isSubmittingFinal = false;
    let examDisqualified = false;
    let currentSection = 1;
    let sectionRemainingSec = SESSION_MINUTES[1] * 60;
    let totalElapsedSec = 0;
    let timerInterval = null;

    const btnStart = document.getElementById('btnStartOfficial');
    const gateVideo = document.getElementById('gateVideo');
    const liveVideo = document.getElementById('liveVideo');

    function updateStartButton() {
        const label = btnStart.querySelector('span');
        if (camOk && gpsOk) {
            btnStart.disabled = false;
            if (label) label.textContent = 'Mulai Ujian Sekarang';
        } else {
            btnStart.disabled = true;
            if (label) label.textContent = 'Lengkapi Verifikasi untuk Memulai';
        }
    }

    async function initCamera() {
        const status = document.getElementById('statusCam');
        const retryBtn = document.getElementById('btnRetryCam');
        const pill = document.getElementById('pillCam');
        const liveBadge = document.getElementById('camLiveBadge');
        const liveText = document.getElementById('camLiveText');

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            camOk = false;
            status.textContent = 'Perangkat atau browser tidak mendukung akses kamera.';
            retryBtn.style.display = 'inline-flex';
            pill.style.display = 'none';
            updateStartButton();
            return;
        }
        try {
            if (mediaStream) {
                mediaStream.getTracks().forEach(t => t.stop());
            }
            mediaStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: { ideal: 480 }, height: { ideal: 360 } }, audio: false });
            gateVideo.srcObject = mediaStream;
            liveVideo.srcObject = mediaStream;
            camOk = true;
            document.getElementById('inputCamVerified').value = '1';
            status.textContent = 'Kamera depan aktif dan siap melakukan pengawasan.';
            retryBtn.style.display = 'none';
            pill.style.display = 'inline-flex';
            liveBadge.classList.remove('offline');
            liveBadge.classList.add('live');
            liveText.textContent = 'LIVE';

            const track = mediaStream.getVideoTracks()[0];
            if (track) {
                track.onended = () => {
                    if (isTransitioningSession || isSubmittingFinal) return;
                    if (examStarted && !examDisqualified) {
                        triggerDisqualification('Kamera pengawas dimatikan atau terputus di tengah ujian.');
                    }
                };
            }
        } catch (err) {
            camOk = false;
            status.textContent = 'Izin kamera ditolak. Berikan izin akses kamera untuk melanjutkan.';
            retryBtn.style.display = 'inline-flex';
            pill.style.display = 'none';
            liveBadge.classList.remove('live');
            liveBadge.classList.add('offline');
            liveText.textContent = 'OFFLINE';
        }
        updateStartButton();
    }

    function initGps() {
        const status = document.getElementById('statusGps');
        const retryBtn = document.getElementById('btnRetryGps');
        const pill = document.getElementById('pillGps');
        const coordEl = document.getElementById('gpsCoordText');
        if (!navigator.geolocation) {
            gpsOk = false;
            status.textContent = 'Perangkat tidak mendukung layanan GPS.';
            retryBtn.style.display = 'inline-flex';
            pill.style.display = 'none';
            updateStartButton();
            return;
        }
        status.textContent = 'Mengambil koordinat lokasi perangkat...';
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                gpsLat = pos.coords.latitude.toFixed(6);
                gpsLng = pos.coords.longitude.toFixed(6);
                document.getElementById('inputGpsLat').value = gpsLat;
                document.getElementById('inputGpsLng').value = gpsLng;
                gpsOk = true;
                status.textContent = `Koordinat tercatat (${gpsLat}, ${gpsLng}).`;
                coordEl.textContent = `${gpsLat}, ${gpsLng}`;
                retryBtn.style.display = 'none';
                pill.style.display = 'inline-flex';
                updateStartButton();
            },
            () => {
                gpsOk = false;
                status.textContent = 'Izin lokasi ditolak atau GPS nonaktif.';
                coordEl.textContent = 'Tidak tersedia';
                retryBtn.style.display = 'inline-flex';
                pill.style.display = 'none';
                updateStartButton();
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    }

    document.getElementById('btnRetryCam').addEventListener('click', initCamera);
    document.getElementById('btnRetryGps').addEventListener('click', initGps);
    initCamera();
    initGps();

    function triggerDisqualification(reason) {
        if (!examStarted || isTransitioningSession || isSubmittingFinal || examDisqualified) return;
        examDisqualified = true;
        clearInterval(timerInterval);
        if (window.speechSynthesis) window.speechSynthesis.cancel();

        const fd = new FormData();
        fd.append('reason', reason);
        fd.append('gps_lat', gpsLat);
        fd.append('gps_lng', gpsLng);
        fd.append('durasi_detik', String(Math.max(1, totalElapsedSec)));

        const csrfInput = document.querySelector('#officialExamForm input[name="<?= csrf_token() ?>"]');
        if (csrfInput) {
            fd.append(csrfInput.name, csrfInput.value);
        }

        if (navigator.sendBeacon) {
            navigator.sendBeacon(DISQUALIFY_URL, fd);
        } else {
            fetch(DISQUALIFY_URL, { method: 'POST', body: fd, keepalive: true }).catch(() => {});
        }

        if (document.fullscreenElement && document.exitFullscreen) {
            document.exitFullscreen().catch(() => {});
        }
        alert('⛔ UJIAN DIBATALKAN (DISKUALIFIKASI)\n\nAlasan: ' + reason + '\n\nNilai tercatat 0 dan Anda dikembalikan ke Beranda.');
        window.location.href = HOME_URL;
    }

    // Expose hook untuk Android WebView (onPause / meninggalkan aplikasi)
    window.triggerProctorDisqualify = triggerDisqualification;

    function attachSecurityListeners() {
        document.addEventListener('visibilitychange', () => {
            if (isTransitioningSession || isSubmittingFinal) return;
            if (document.hidden) {
                triggerDisqualification('Berpindah tab atau meminimalkan aplikasi saat ujian berlangsung.');
            }
        });

        window.addEventListener('blur', () => {
            if (isTransitioningSession || isSubmittingFinal) return;
            setTimeout(() => {
                if (isTransitioningSession || isSubmittingFinal) return;
                if (examStarted && !examDisqualified && !document.hasFocus()) {
                    triggerDisqualification('Jendela ujian kehilangan fokus (membuka aplikasi/pop-up lain).');
                }
            }, 150);
        });

        document.addEventListener('fullscreenchange', () => {
            if (isTransitioningSession || isSubmittingFinal) return;
            if (examStarted && !examDisqualified && !document.fullscreenElement) {
                triggerDisqualification('Keluar dari mode Layar Penuh (Fullscreen).');
            }
        });

        window.addEventListener('beforeunload', (e) => {
            if (isTransitioningSession || isSubmittingFinal || examDisqualified) return;
            if (examStarted) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        ['contextmenu', 'copy', 'cut', 'paste'].forEach(ev => {
            document.addEventListener(ev, e => e.preventDefault());
        });

        history.pushState(null, '', location.href);
        window.addEventListener('popstate', () => {
            if (isTransitioningSession || isSubmittingFinal) return;
            if (examStarted && !examDisqualified) {
                history.pushState(null, '', location.href);
                triggerDisqualification('Mencoba menekan tombol Kembali / Back saat ujian resmi.');
            }
        });
    }

    function formatTime(sec) {
        const m = Math.floor(sec / 60);
        const s = sec % 60;
        return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
    }

    function startSectionTimer(secNum) {
        currentSection = secNum;
        sectionRemainingSec = SESSION_MINUTES[secNum] * 60;
        const timerEl = document.getElementById('sectionTimer');
        timerEl.textContent = formatTime(sectionRemainingSec);
        timerEl.classList.remove('warn');

        if (timerInterval) clearInterval(timerInterval);
        timerInterval = setInterval(() => {
            if (!examStarted || isSubmittingFinal || examDisqualified) return;
            totalElapsedSec++;
            sectionRemainingSec--;
            timerEl.textContent = formatTime(Math.max(0, sectionRemainingSec));
            if (sectionRemainingSec <= 60) {
                timerEl.classList.add('warn');
            }
            if (sectionRemainingSec <= 0) {
                clearInterval(timerInterval);
                if (currentSection < TOTAL_SESSIONS) {
                    advanceSection(currentSection + 1, true);
                } else {
                    finishOfficialExam(true);
                }
            }
        }, 1000);
    }

    function openInlineConfirm(title, body, onConfirm) {
        const modal = document.getElementById('sessionConfirmModal');
        document.getElementById('confirmModalTitle').textContent = title;
        document.getElementById('confirmModalBody').textContent = body;
        modal.style.display = 'flex';

        const okBtn = document.getElementById('confirmModalOk');
        const cancelBtn = document.getElementById('confirmModalCancel');

        const cleanup = () => { modal.style.display = 'none'; };
        okBtn.onclick = () => { cleanup(); onConfirm(); };
        cancelBtn.onclick = () => { cleanup(); };
    }

    function executeAdvanceSection(nextSec) {
        isTransitioningSession = true;
        if (window.speechSynthesis) window.speechSynthesis.cancel();
        document.getElementById('secPanel' + currentSection).style.display = 'none';
        document.getElementById('navGrid' + currentSection).style.display = 'none';
        document.getElementById('pillSesi' + currentSection).classList.remove('active');
        document.getElementById('pillSesi' + currentSection).classList.add('done');

        document.getElementById('secPanel' + nextSec).style.display = 'block';
        document.getElementById('navGrid' + nextSec).style.display = 'grid';
        document.getElementById('pillSesi' + nextSec).classList.add('active');
        document.getElementById('navPanelTitle').textContent = 'Navigasi Sesi ' + nextSec;
        window.scrollTo({ top: 0, behavior: 'smooth' });
        startSectionTimer(nextSec);

        setTimeout(() => {
            isTransitioningSession = false;
        }, 600);
    }

    window.advanceSection = function(nextSec, auto = false) {
        if (auto) {
            executeAdvanceSection(nextSec);
            return;
        }
        openInlineConfirm(
            `Kumpulkan Sesi ${currentSection}?`,
            `Anda akan berpindah ke Sesi ${nextSec}. Setelah dikumpulkan, Anda tidak dapat kembali ke Sesi ${currentSection}.`,
            () => executeAdvanceSection(nextSec)
        );
    };

    function executeFinishExam() {
        isSubmittingFinal = true;
        isTransitioningSession = true;
        clearInterval(timerInterval);
        if (window.speechSynthesis) window.speechSynthesis.cancel();
        document.getElementById('inputDurasi').value = String(Math.max(1, totalElapsedSec));
        if (document.fullscreenElement && document.exitFullscreen) {
            document.exitFullscreen().catch(() => {});
        }
        document.getElementById('officialExamForm').submit();
    }

    window.finishOfficialExam = function(auto = false) {
        if (auto) {
            executeFinishExam();
            return;
        }
        const summaryText = <?= json_encode($isTwoSessions
            ? 'Seluruh jawaban Sesi 1 dan Sesi 2 akan dikumpulkan dan dinilai dengan Scaled Score JLPT.'
            : 'Seluruh jawaban Sesi 1, Sesi 2, dan Sesi 3 akan dikumpulkan dan dinilai dengan Scaled Score JLPT.') ?>;
        openInlineConfirm(
            'Selesaikan Simulasi Standar Resmi?',
            summaryText,
            () => executeFinishExam()
        );
    };

    window.playChoukaiLimited = function(idx) {
        const btn = document.getElementById('audioBtn-' + idx);
        const status = document.getElementById('audioStatus-' + idx);
        let plays = parseInt(btn.dataset.plays || '0', 10);
        if (plays >= 2) {
            status.textContent = 'Batas pemutaran (2x) sudah tercapai.';
            return;
        }
        const script = btn.dataset.script || '';
        const rate = parseFloat(btn.dataset.rate || '1.0');
        if (!script || (!window.NihongoAudio && !('speechSynthesis' in window))) {
            status.textContent = 'Audio TTS tidak tersedia di browser ini.';
            return;
        }
        plays++;
        btn.dataset.plays = String(plays);
        const sisa = 2 - plays;
        if (sisa <= 0) {
            btn.disabled = true;
            btn.textContent = '🔇 Batas Putar 2/2 Terpakai';
            status.textContent = 'Pemutaran terakhir sedang berjalan...';
        } else {
            btn.textContent = `🔊 Putar Audio (Sisa ${sisa}/2)`;
            status.textContent = `Diputar ${plays}x (sisa ${sisa}x)`;
        }
        if (window.NihongoAudio) {
            window.NihongoAudio.speak(script, { rate });
        } else {
            window.speechSynthesis.cancel();
            const utter = new SpeechSynthesisUtterance(script);
            utter.lang = 'ja-JP';
            utter.rate = rate;
            window.speechSynthesis.speak(utter);
        }
    };

    window.markAnswered = function(key) {
        const b = document.getElementById('navbtn-' + key);
        if (b) b.classList.add('answered');
    };

    window.toggleFlag = function(key) {
        const b = document.getElementById('navbtn-' + key);
        if (b) b.classList.toggle('flagged');
    };

    window.jumpTo = function(id) {
        const el = document.getElementById(id);
        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    };

    window.filterSesi1Sub = function(sub, btn) {
        document.querySelectorAll('.s1-subfilter').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        document.querySelectorAll('.s1-card').forEach(card => {
            card.style.display = (sub === 'all' || card.dataset.subsec === sub) ? 'block' : 'none';
        });
    };

    btnStart.addEventListener('click', async () => {
        if (!camOk || !gpsOk) return;
        try {
            if (document.documentElement.requestFullscreen) {
                await document.documentElement.requestFullscreen();
            }
        } catch (e) {
            // Di sebagian WebView mobile, fullscreen API mungkin tidak diperlukan jika sudah full-screen native
        }
        document.getElementById('proctorGate').style.display = 'none';
        document.getElementById('examArena').style.display = 'block';
        examStarted = true;
        attachSecurityListeners();
        startSectionTimer(1);
    });
})();
</script>
</body>
</html>
