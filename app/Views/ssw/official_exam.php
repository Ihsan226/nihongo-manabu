<?php
$timers = $sectorMeta['session_timers'] ?? ['sesi_1' => 30, 'sesi_2' => 30];
$isSharedTimer = !empty($sectorMeta['shared_timer']);
$totalMinutes = (int) ($sectorMeta['total_minutes'] ?? 60);
$isJft = ($sector === 'jft_basic');
$sessionKeys = array_keys($packet);
$totalSessions = count($sessionKeys);
$totalSoal = 0;
foreach ($packet as $list) {
    $totalSoal += count($list);
}
if ($isJft) {
    $sessionLabels = [
        'sesi_1' => '1. Moji to Goi',
        'sesi_2' => '2. Kaiwa to Hyougen',
        'sesi_3' => '3. Choukai',
        'sesi_4' => '4. Dokkai',
    ];
} elseif ($sector === 'kaigo') {
    $sessionLabels = [
        'sesi_1' => '1. Keterampilan Kaigo',
        'sesi_2' => '2. Kaigo Nihongo',
    ];
} else {
    $sessionLabels = [
        'sesi_1' => '1. Pengetahuan Teknis & K3',
        'sesi_2' => '2. Analisis Situasi & Studi Kasus',
    ];
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulasi Standar Resmi SSW <?= esc($sectorMeta['title']) ?> — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261226' ?>">
    <script src="<?= base_url('assets/js/tts-audio.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/tts-audio.js') ?: '20261226' ?>"></script>
    <style>
        body.proctored-exam { background: #FAF8F5; color: #0F172A; user-select: none; -webkit-user-select: none; }
        .exam-topbar { position: sticky; top: 0; z-index: 90; background: #102039; color: #fff; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; border-bottom: 3px solid #C84337; }
        .exam-session-pills { display: flex; gap: 8px; flex-wrap: wrap; }
        .exam-session-pill { padding: 6px 12px; border-radius: 999px; font-size: 0.8rem; font-weight: 700; background: rgba(255,255,255,0.12); color: rgba(255,255,255,0.75); }
        .exam-session-pill.active { background: #C84337; color: #fff; }
        .exam-session-pill.done { background: #16a34a; color: #fff; }
        .exam-timer-box { font-family: monospace; font-size: 1.25rem; font-weight: 800; background: rgba(255,255,255,0.12); padding: 6px 14px; border-radius: 8px; }
        .exam-timer-box.warn { background: #C84337; }
        .floating-webcam { position: fixed; top: 76px; right: 16px; z-index: 95; width: 148px; background: #102039; border: 2px solid #C84337; border-radius: 10px; overflow: hidden; box-shadow: 0 8px 24px rgba(0,0,0,0.22); }
        .floating-webcam video { width: 100%; height: 105px; object-fit: cover; display: block; transform: scaleX(-1); }
        .floating-webcam-label { font-size: 0.68rem; font-weight: 700; color: #fff; text-align: center; padding: 4px; background: #C84337; letter-spacing: 0.04em; }
        .exam-workspace { max-width: 1120px; margin: 22px auto 80px; padding: 0 20px; display: grid; grid-template-columns: 1fr 280px; gap: 20px; align-items: start; }
        .exam-q-card { background: #fff; border: 1px solid #e5dfd5; border-radius: 14px; padding: 20px; margin-bottom: 16px; }
        .exam-opt { display: flex; align-items: center; gap: 10px; padding: 11px 14px; border: 1px solid #e5dfd5; border-radius: 10px; margin-top: 8px; cursor: pointer; background: #FAF8F5; }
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

<!-- GERBANG PRA-UJIAN ENTERPRISE -->
<div id="proctorGate" class="proctor-portal-wrap">
    <section class="proctor-portal-card" aria-label="Verifikasi Perangkat dan Pengawasan Ujian SSW">
        <header class="proctor-portal-header">
            <div>
                <p class="proctor-portal-kicker">Nihongo Step SSW MOCK ASSESSMENT · <?= esc($sectorMeta['code']) ?></p>
                <h1 class="proctor-portal-title">Verifikasi Perangkat &amp; Simulasi Standar Resmi SSW</h1>
            </div>
            <div class="proctor-reg-badge">REG: <?= esc($regNumber) ?></div>
        </header>

        <div class="proctor-split-grid">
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
                            <th>Sektor Ujian</th>
                            <td><strong><?= esc($sectorMeta['title']) ?></strong></td>
                        </tr>
                        <tr>
                            <th>Struktur Ujian</th>
                            <td><strong><?= esc($totalSessions) ?> Sesi Bertahap (<?= esc($totalSoal) ?> Soal · <?= esc($sectorMeta['total_minutes']) ?> Menit)</strong></td>
                        </tr>
                        <tr>
                            <th>Koordinat Lokasi</th>
                            <td class="mono-coord"><span id="gpsCoordText">Menunggu verifikasi...</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="proctor-right-col">
                <div class="proctor-checklist">
                    <div class="proctor-check-row">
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

                    <div class="proctor-check-row">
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

                    <div class="proctor-check-row">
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
                        <strong>Tata Tertib Simulasi Standar Resmi (CBT Mock Exam)</strong>
                        <p>Ini simulasi internal Nihongo Step, bukan ujian negara atau sertifikat resmi. Peserta dilarang berpindah tab browser, meminimalkan aplikasi, keluar dari mode layar penuh, atau menonaktifkan kamera selama simulasi; pelanggaran membatalkan percobaan dengan skor 0.</p>
                    </div>
                </div>
            </div>
        </div>

        <footer class="proctor-portal-footer">
            <a href="<?= site_url('ssw?sektor=' . $sector) ?>" class="proctor-back-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Kembali ke SSW Hub
            </a>
            <button type="button" id="btnStartOfficial" class="proctor-start-btn" disabled>
                <span>Lengkapi Verifikasi untuk Memulai</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
        </footer>
    </section>
</div>

<!-- ARENA UJIAN RESMI SSW -->
<div id="examArena" style="display:none;">
    <header class="exam-topbar">
        <div>
            <strong style="font-size:1.05rem;">Simulasi Standar Resmi SSW <?= esc($sectorMeta['code']) ?></strong>
            <span style="font-size:0.82rem; opacity:0.8; margin-left:8px;"><?= esc($regNumber) ?></span>
        </div>
        <div class="exam-session-pills">
            <?php foreach ($sessionKeys as $sIdx => $sKey): ?>
                <span class="exam-session-pill <?= $sIdx === 0 ? 'active' : '' ?>" id="pillSesi<?= $sIdx + 1 ?>">
                    <?= esc($sessionLabels[$sKey] ?? ('Sesi ' . ($sIdx + 1))) ?><?= !$isSharedTimer ? ' (' . esc($timers[$sKey] ?? 30) . 'm)' : '' ?>
                </span>
            <?php endforeach; ?>
        </div>
        <div class="exam-timer-box" id="sectionTimer">00:00</div>
    </header>

    <div class="floating-webcam">
        <div class="floating-webcam-label">PROCTORING AKTIF</div>
        <video id="liveVideo" autoplay playsinline muted></video>
    </div>

    <form id="officialSswForm" method="post" action="<?= site_url('ssw/' . $sector . '/submit') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="exam_mode" value="resmi">
        <input type="hidden" name="duration_seconds" id="inputDurasi" value="1">
        <input type="hidden" name="gps_lat" id="inputGpsLat" value="">
        <input type="hidden" name="gps_lng" id="inputGpsLng" value="">

        <div class="exam-workspace">
            <div>
                <?php foreach ($sessionKeys as $sIdx => $sKey):
                    $secNum = $sIdx + 1;
                    $qList = $packet[$sKey] ?? [];
                ?>
                    <section id="secPanel<?= $secNum ?>" class="session-panel" style="<?= $secNum > 1 ? 'display:none;' : '' ?>">
                        <div class="jlpt-item-card" style="margin-bottom:16px; border-left:4px solid #C84337;">
                            <h2 style="margin:0 0 4px;"><?= esc($sessionLabels[$sKey] ?? ('Sesi ' . $secNum)) ?></h2>
                            <?php if ($isSharedTimer): ?>
                                <p style="margin:0; color:var(--muted);"><?= count($qList) ?> soal · Shared CBT Timer (Total <?= $totalMinutes ?> menit untuk seluruh bagian).</p>
                            <?php else: ?>
                                <p style="margin:0; color:var(--muted);"><?= count($qList) ?> soal · Waktu komponen: <?= esc($timers[$sKey] ?? 30) ?> menit.</p>
                            <?php endif; ?>
                        </div>

                        <?php foreach ($qList as $qIdx => $q): ?>
                            <article class="exam-q-card" id="qcard-<?= $secNum ?>-<?= $qIdx ?>">
                                <div class="vocab-head">
                                    <span class="function-num"><?= $secNum ?>.<?= $qIdx + 1 ?></span>
                                    <span class="badge-category"><?= esc(strtoupper($q['section_type'])) ?></span>
                                    <button type="button" class="button secondary" style="margin-left:auto; padding:4px 10px; font-size:0.78rem;" onclick="toggleFlag('<?= $secNum ?>-<?= $qIdx ?>')">Ragu</button>
                                </div>

                                <?php if ($q['section_type'] === 'choukai' && !empty($q['image_scenario'])): ?>
                                    <div style="display:flex; align-items:center; gap:12px; margin:10px 0; flex-wrap:wrap;">
                                        <button type="button" class="button primary" id="audioBtn-<?= $secNum ?>-<?= $qIdx ?>"
                                            data-script="<?= esc($q['image_scenario']) ?>" data-plays="0"
                                            onclick="playChoukaiLimited('<?= $secNum ?>-<?= $qIdx ?>')">
                                            Putar Audio (Sisa 2/2)
                                        </button>
                                        <small id="audioStatus-<?= $secNum ?>-<?= $qIdx ?>" style="color:var(--muted);">Maksimal 2x putar</small>
                                    </div>
                                <?php elseif (!empty($q['question_jp'])): ?>
                                    <p style="font-weight:700; font-size:1.05rem; margin:10px 0 4px;"><?= esc($q['question_jp']) ?></p>
                                <?php endif; ?>

                                <p style="font-weight:600; margin:6px 0 12px;"><?= esc($q['question_id']) ?></p>

                                <?php foreach ($q['options'] as $opt): ?>
                                    <label class="exam-opt">
                                        <input type="radio" name="answers[<?= esc($q['id']) ?>]" value="<?= esc($opt) ?>" onchange="markAnswered('<?= $secNum ?>-<?= $qIdx ?>')">
                                        <span><?= esc($opt) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </article>
                        <?php endforeach; ?>

                        <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-top:18px;">
                            <div>
                                <?php if ($isJft && $secNum === 2): ?>
                                    <button type="button" class="button secondary" onclick="switchSharedSection(1)">← Kembali ke Bagian 1</button>
                                <?php elseif ($isSharedTimer && !$isJft && $secNum === 2): ?>
                                    <button type="button" class="button secondary" onclick="switchSharedSection(1)">← Kembali ke Sesi 1</button>
                                <?php endif; ?>
                            </div>
                            <div>
                                <?php if ($isJft && $secNum === 1): ?>
                                    <button type="button" class="button primary" onclick="switchSharedSection(2)">
                                        Lanjut ke Bagian 2: Kaiwa to Hyougen →
                                    </button>
                                <?php elseif ($isJft && $secNum === 2): ?>
                                    <button type="button" class="button primary" onclick="advanceSection(3, 'Kunci Bagian 1–2 & Masuk Bagian 3 (Choukai)?', 'Setelah masuk Bagian 3 (Choukai), Anda tidak dapat kembali ke Bagian 1 & 2.')">
                                        Kunci Bagian 1–2 &amp; Masuk Bagian 3: Choukai →
                                    </button>
                                <?php elseif ($isSharedTimer && !$isJft && $secNum === 1 && $totalSessions > 1): ?>
                                    <button type="button" class="button primary" onclick="switchSharedSection(2)">
                                        Lanjut ke Sesi 2 →
                                    </button>
                                <?php elseif ($secNum < $totalSessions): ?>
                                    <button type="button" class="button primary" onclick="advanceSection(<?= $secNum + 1 ?>)">
                                        Kumpulkan <?= $sector === 'kaigo' ? 'Komponen' : 'Sesi' ?> <?= $secNum ?> &amp; Lanjut →
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="button primary" onclick="finishOfficialExam()">
                                        Selesai &amp; Kumpulkan Simulasi SSW
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>

            <aside class="exam-nav-panel">
                <strong id="navPanelTitle">Navigasi Sesi 1</strong>
                <?php foreach ($sessionKeys as $sIdx => $sKey):
                    $secNum = $sIdx + 1;
                    $qList = $packet[$sKey] ?? [];
                ?>
                    <div class="exam-num-grid" id="navGrid<?= $secNum ?>" style="<?= $secNum > 1 ? 'display:none;' : '' ?>">
                        <?php foreach ($qList as $qIdx => $q): ?>
                            <button type="button" class="exam-num-btn" id="navbtn-<?= $secNum ?>-<?= $qIdx ?>" onclick="jumpTo('qcard-<?= $secNum ?>-<?= $qIdx ?>')"><?= $qIdx + 1 ?></button>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
                <p style="font-size:0.78rem; color:var(--muted); margin:8px 0 0;">
                    <?php if ($isJft): ?>
                        Bagian 1 &amp; 2 dapat berpindah bebas. Setelah masuk Bagian 3 (Choukai), Bagian 1–2 terkunci.
                    <?php elseif ($isSharedTimer): ?>
                        Sesi 1 &amp; 2 menggunakan 1 timer bersama dan dapat berpindah bebas.
                    <?php else: ?>
                        Setelah berpindah komponen, Anda tidak dapat kembali ke komponen sebelumnya.
                    <?php endif; ?>
                </p>
            </aside>
        </div>
    </form>

    <!-- MODAL KONFIRMASI INLINE -->
    <div id="sessionConfirmModal" style="display:none; position:fixed; inset:0; z-index:120; background:rgba(15,23,42,0.65); align-items:center; justify-content:center; padding:20px;">
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; max-width:440px; width:100%; padding:24px;">
            <h3 id="confirmModalTitle" style="margin:0 0 8px; color:#0F172A;">Konfirmasi</h3>
            <p id="confirmModalBody" style="margin:0 0 18px; color:#475569; line-height:1.5;"></p>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="button secondary" id="confirmModalCancel">Batal</button>
                <button type="button" class="button primary" id="confirmModalOk">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const DISQUALIFY_URL = <?= json_encode(site_url('ssw/' . $sector . '/disqualify')) ?>;
    const HOME_URL = <?= json_encode(site_url('/')) ?>;
    const TOTAL_SESSIONS = <?= (int) $totalSessions ?>;
    const IS_SHARED_TIMER = <?= $isSharedTimer ? 'true' : 'false' ?>;
    const TOTAL_SHARED_MINUTES = <?= (int) $totalMinutes ?>;
    const SESSION_MINUTES = {
        <?php foreach ($sessionKeys as $sIdx => $sKey): ?>
        <?= $sIdx + 1 ?>: <?= (int) ($timers[$sKey] ?? 30) ?>,
        <?php endforeach; ?>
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
    let sectionRemainingSec = (IS_SHARED_TIMER ? TOTAL_SHARED_MINUTES : SESSION_MINUTES[1]) * 60;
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
            status.textContent = 'Browser tidak mendukung akses kamera.';
            updateStartButton();
            return;
        }
        try {
            if (mediaStream) mediaStream.getTracks().forEach(t => t.stop());
            mediaStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: { ideal: 480 }, height: { ideal: 360 } }, audio: false });
            gateVideo.srcObject = mediaStream;
            liveVideo.srcObject = mediaStream;
            camOk = true;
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
            status.textContent = 'Izin kamera ditolak. Aktifkan kamera untuk melanjutkan.';
            retryBtn.style.display = 'inline-flex';
            pill.style.display = 'none';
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
        fd.append('duration_seconds', String(Math.max(1, totalElapsedSec)));
        const csrfInput = document.querySelector('#officialSswForm input[name="<?= csrf_token() ?>"]');
        if (csrfInput) fd.append(csrfInput.name, csrfInput.value);

        if (navigator.sendBeacon) {
            navigator.sendBeacon(DISQUALIFY_URL, fd);
        } else {
            fetch(DISQUALIFY_URL, { method: 'POST', body: fd, keepalive: true }).catch(() => {});
        }
        if (document.fullscreenElement && document.exitFullscreen) {
            document.exitFullscreen().catch(() => {});
        }
        alert('UJIAN SSW DIBATALKAN (DISKUALIFIKASI)\n\nAlasan: ' + reason);
        window.location.href = HOME_URL;
    }

    window.triggerProctorDisqualify = triggerDisqualification;

    function attachSecurityListeners() {
        document.addEventListener('visibilitychange', () => {
            if (isTransitioningSession || isSubmittingFinal) return;
            if (document.hidden) triggerDisqualification('Berpindah tab atau meminimalkan aplikasi saat ujian.');
        });
        window.addEventListener('blur', () => {
            if (isTransitioningSession || isSubmittingFinal) return;
            setTimeout(() => {
                if (isTransitioningSession || isSubmittingFinal) return;
                if (examStarted && !examDisqualified && !document.hasFocus()) {
                    triggerDisqualification('Jendela ujian kehilangan fokus.');
                }
            }, 150);
        });
        document.addEventListener('fullscreenchange', () => {
            if (isTransitioningSession || isSubmittingFinal) return;
            if (examStarted && !examDisqualified && !document.fullscreenElement) {
                triggerDisqualification('Keluar dari mode Layar Penuh (Fullscreen).');
            }
        });
        ['contextmenu', 'copy', 'cut', 'paste'].forEach(ev => document.addEventListener(ev, e => e.preventDefault()));
        history.pushState(null, '', location.href);
        window.addEventListener('popstate', () => {
            if (isTransitioningSession || isSubmittingFinal) return;
            if (examStarted && !examDisqualified) {
                history.pushState(null, '', location.href);
                triggerDisqualification('Menekan tombol Kembali saat ujian berlangsung.');
            }
        });
    }

    function formatTime(sec) {
        return String(Math.floor(sec / 60)).padStart(2, '0') + ':' + String(sec % 60).padStart(2, '0');
    }

    function startSectionTimer(secNum) {
        currentSection = secNum;
        if (IS_SHARED_TIMER && timerInterval) {
            return;
        }
        sectionRemainingSec = (IS_SHARED_TIMER ? TOTAL_SHARED_MINUTES : SESSION_MINUTES[secNum]) * 60;
        const timerEl = document.getElementById('sectionTimer');
        timerEl.textContent = formatTime(sectionRemainingSec);
        timerEl.classList.remove('warn');
        if (timerInterval) clearInterval(timerInterval);
        timerInterval = setInterval(() => {
            if (!examStarted || isSubmittingFinal || examDisqualified) return;
            totalElapsedSec++;
            sectionRemainingSec--;
            timerEl.textContent = formatTime(Math.max(0, sectionRemainingSec));
            if (sectionRemainingSec <= 60) timerEl.classList.add('warn');
            if (sectionRemainingSec <= 0) {
                clearInterval(timerInterval);
                if (!IS_SHARED_TIMER && currentSection < TOTAL_SESSIONS) {
                    executeAdvanceSection(currentSection + 1);
                } else {
                    executeFinishExam();
                }
            }
        }, 1000);
    }

    function openInlineConfirm(title, body, onConfirm) {
        const modal = document.getElementById('sessionConfirmModal');
        document.getElementById('confirmModalTitle').textContent = title;
        document.getElementById('confirmModalBody').textContent = body;
        modal.style.display = 'flex';
        document.getElementById('confirmModalOk').onclick = () => { modal.style.display = 'none'; onConfirm(); };
        document.getElementById('confirmModalCancel').onclick = () => { modal.style.display = 'none'; };
    }

    window.switchSharedSection = (targetSec) => {
        if (window.speechSynthesis) window.speechSynthesis.cancel();
        document.getElementById('secPanel' + currentSection).style.display = 'none';
        document.getElementById('navGrid' + currentSection).style.display = 'none';
        document.getElementById('pillSesi' + currentSection).classList.remove('active');
        document.getElementById('secPanel' + targetSec).style.display = 'block';
        document.getElementById('navGrid' + targetSec).style.display = 'grid';
        document.getElementById('pillSesi' + targetSec).classList.add('active');
        document.getElementById('navPanelTitle').textContent = 'Navigasi Sesi ' + targetSec;
        currentSection = targetSec;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    function executeAdvanceSection(nextSec) {
        isTransitioningSession = true;
        if (window.speechSynthesis) window.speechSynthesis.cancel();
        document.getElementById('secPanel' + currentSection).style.display = 'none';
        document.getElementById('navGrid' + currentSection).style.display = 'none';
        document.getElementById('pillSesi' + currentSection).classList.remove('active');
        document.getElementById('pillSesi' + currentSection).classList.add('done');
        if (IS_SHARED_TIMER && nextSec === 3) {
            const p1 = document.getElementById('pillSesi1');
            if (p1) { p1.classList.remove('active'); p1.classList.add('done'); }
        }
        document.getElementById('secPanel' + nextSec).style.display = 'block';
        document.getElementById('navGrid' + nextSec).style.display = 'grid';
        document.getElementById('pillSesi' + nextSec).classList.add('active');
        document.getElementById('navPanelTitle').textContent = 'Navigasi Sesi ' + nextSec;
        window.scrollTo({ top: 0, behavior: 'smooth' });
        startSectionTimer(nextSec);
        setTimeout(() => { isTransitioningSession = false; }, 600);
    }

    window.advanceSection = (nextSec, customTitle, customBody) => openInlineConfirm(
        customTitle || `Kumpulkan Sesi ${currentSection}?`,
        customBody || `Anda akan masuk ke Sesi ${nextSec}. Sesi sebelumnya akan dikunci.`,
        () => executeAdvanceSection(nextSec)
    );

    function executeFinishExam() {
        isSubmittingFinal = true;
        isTransitioningSession = true;
        clearInterval(timerInterval);
        if (window.speechSynthesis) window.speechSynthesis.cancel();
        document.getElementById('inputDurasi').value = String(Math.max(1, totalElapsedSec));
        if (document.fullscreenElement && document.exitFullscreen) {
            document.exitFullscreen().catch(() => {});
        }
        document.getElementById('officialSswForm').submit();
    }

    window.finishOfficialExam = () => openInlineConfirm(
        'Selesaikan Simulasi Standar Resmi SSW?',
        'Seluruh jawaban akan dikumpulkan dan dinilai sesuai standar resmi SSW.',
        executeFinishExam
    );

    window.playChoukaiLimited = (key) => {
        const btn = document.getElementById('audioBtn-' + key);
        const st = document.getElementById('audioStatus-' + key);
        let plays = parseInt(btn.dataset.plays || '0', 10);
        if (plays >= 2) return;
        plays++;
        btn.dataset.plays = String(plays);
        const sisa = 2 - plays;
        btn.textContent = sisa <= 0 ? 'Batas Putar 2/2 Terpakai' : `Putar Audio (Sisa ${sisa}/2)`;
        if (sisa <= 0) btn.disabled = true;
        st.textContent = `Diputar ${plays}x`;
        const script = btn.dataset.script || '';
        if (window.NihongoAudio) {
            window.NihongoAudio.speak(script, { rate: 0.95 });
        } else if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
            const u = new SpeechSynthesisUtterance(script);
            u.lang = 'ja-JP';
            u.rate = 0.95;
            window.speechSynthesis.speak(u);
        }
    };

    window.markAnswered = (k) => { const b = document.getElementById('navbtn-' + k); if (b) b.classList.add('answered'); };
    window.toggleFlag = (k) => { const b = document.getElementById('navbtn-' + k); if (b) b.classList.toggle('flagged'); };
    window.jumpTo = (id) => { const e = document.getElementById(id); if (e) e.scrollIntoView({ behavior: 'smooth', block: 'center' }); };

    btnStart.addEventListener('click', async () => {
        if (!camOk || !gpsOk) return;
        try { if (document.documentElement.requestFullscreen) await document.documentElement.requestFullscreen(); } catch (e) {}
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
