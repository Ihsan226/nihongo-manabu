<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raport Belajar Mingguan &amp; Bulanan — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css')?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?> ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'raport', 'glyph' => '績']) ?>

<main class="shell module-page">
    <section class="page-heading writing-page-heading no-print">
        <div class="writing-heading-copy">
            <p class="eyebrow">TRANSKRIP &amp; EVALUASI BELAJAR &bull; NIHONGO STEP</p>
            <h1>Raport Belajar Mingguan &amp; Bulanan</h1>
            <p>Lembar evaluasi resmi perkembangan bahasa Jepang berdasarkan aktivitas nyata dan analisis Sensei AI.</p>
        </div>
        <div class="progress-chip writing-progress-chip">
            <?= ui_icon('flame', 15) ?><span>Streak: <?= (int) $metrics['current_streak'] ?> hari</span>
        </div>
    </section>

    <!-- TAB PERIODE (SEGMENTED CONTROL) & NAVIGASI -->
    <div class="raport-period-bar no-print">
        <div class="raport-segmented-tabs" role="tablist" aria-label="Pilih periode raport">
            <a class="raport-seg-tab <?= $periodType === 'weekly' ? 'active' : '' ?>" href="<?= site_url('raport?period=weekly&offset=0') ?>">
                <?= ui_icon('calendar', 15) ?><span>Mingguan (7 Hari)</span>
            </a>
            <a class="raport-seg-tab <?= $periodType === 'monthly' ? 'active' : '' ?>" href="<?= site_url('raport?period=monthly&offset=0') ?>">
                <?= ui_icon('bar-chart', 15) ?><span>Bulanan (30 Hari)</span>
            </a>
        </div>

        <div class="raport-period-right">
            <div class="raport-period-info">
                <span class="badge-category"><?= $periodType === 'monthly' ? 'Periode Bulanan' : 'Periode Mingguan' ?></span>
                <strong><?= esc($window['label']) ?></strong>
            </div>
            <div class="raport-period-nav">
                <a class="back-pill-btn" style="margin-bottom:0;" href="<?= site_url('raport?period=' . $periodType . '&offset=' . min(12, $offset + 1)) ?>">
                    <?= ui_icon('chevron-left', 14) ?><span>Sebelumnya</span>
                </a>
                <?php if ($offset > 0): ?>
                    <a class="back-pill-btn" style="margin-bottom:0;" href="<?= site_url('raport?period=' . $periodType . '&offset=' . max(0, $offset - 1)) ?>">
                        <span>Berikutnya</span><?= ui_icon('chevron-right', 14) ?>
                    </a>
                    <a class="back-pill-btn" style="margin-bottom:0;" href="<?= site_url('raport?period=' . $periodType . '&offset=0') ?>">Periode Ini</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- =========================================================
         LEMBAR RAPORT NILAI RESMI
         ========================================================= -->
    <article class="jlpt-item-card raport-sheet" id="raportSheet">
        <!-- HEADER IDENTITAS PESERTA -->
        <header class="raport-sheet-header">
            <div class="raport-sheet-brand">
                <span class="raport-seal" aria-hidden="true">績</span>
                <div>
                    <p class="eyebrow" style="margin:0;">LEMBAR EVALUASI HASIL BELAJAR</p>
                    <h2 style="margin:2px 0 0; font-size:1.28rem;">Transkrip Nilai Nihongo Step</h2>
                </div>
            </div>
            <div class="raport-overall-box">
                <span class="stat-label">Nilai Rata-Rata &amp; Predikat</span>
                <div class="raport-overall-score">
                    <strong><?= $metrics['overall_average'] !== null ? (int) $metrics['overall_average'] . ' / 100' : '—' ?></strong>
                    <span class="raport-grade-badge <?= esc($metrics['overall_badge_class']) ?>">
                        <?= $metrics['overall_average'] !== null ? 'Predikat ' . esc($metrics['overall_predicate']) : esc($metrics['overall_predicate']) ?>
                    </span>
                </div>
            </div>
        </header>

        <div class="raport-identity-grid">
            <div class="raport-id-item">
                <span>Nama Peserta</span>
                <strong><?= esc($studentInfo['name']) ?></strong>
            </div>
            <div class="raport-id-item">
                <span>Target Level / Karier</span>
                <strong><?= esc($studentInfo['target_jlpt']) ?> &middot; <?= esc($studentInfo['target_goal']) ?></strong>
            </div>
            <div class="raport-id-item">
                <span>Periode Raport</span>
                <strong><?= esc($window['label']) ?></strong>
            </div>
            <div class="raport-id-item">
                <span>Status Keaktifan</span>
                <strong>Streak <?= (int) $metrics['current_streak'] ?> hari (Level <?= (int) $studentInfo['level_user'] ?>)</strong>
            </div>
        </div>

        <!-- 4 KARTU STATISTIK SEJAJAR 4 KOLOM -->
        <section class="raport-stats-grid" aria-label="Ringkasan statistik periode ini">
            <article class="stat-card">
                <span class="stat-label">Hari Aktif &amp; Durasi</span>
                <strong><?= (int) $metrics['active_days'] ?> hari</strong>
                <small><?= (int) $metrics['total_minutes'] ?> menit &middot; <?= (int) $metrics['total_reviews'] ?> ulasan</small>
                <span class="raport-trend-pill <?= esc($trends['minutes']['class'] ?? 'is-flat') ?>"><?= esc($trends['minutes']['label'] ?? 'Stabil') ?> vs lalu</span>
            </article>
            <article class="stat-card">
                <span class="stat-label">Item SRS Diulas / Dikuasai</span>
                <strong><?= (int) $metrics['srs_total_reviewed'] ?> item</strong>
                <small><?= (int) $metrics['srs_mastered'] ?> item dikuasai (Good/Easy)</small>
                <span class="raport-trend-pill <?= esc($trends['srs']['class'] ?? 'is-flat') ?>"><?= esc($trends['srs']['label'] ?? 'Stabil') ?> vs lalu</span>
            </article>
            <article class="stat-card">
                <span class="stat-label">Menulis, Membaca &amp; Dokkai</span>
                <strong><?= (int) $metrics['sakubun_count'] + (int) $metrics['dokkai_count'] + (int) $metrics['reading_speaking_count'] ?> sesi</strong>
                <small>Sakubun <?= (int) $metrics['sakubun_count'] ?> &middot; Dokkai <?= (int) $metrics['dokkai_count'] ?> &middot; Yomu/Hanasu <?= (int) $metrics['reading_speaking_count'] ?></small>
                <span class="raport-trend-pill <?= esc($trends['sessions']['class'] ?? 'is-flat') ?>"><?= esc($trends['sessions']['label'] ?? 'Stabil') ?> vs lalu</span>
            </article>
            <article class="stat-card accent">
                <span class="stat-label">Tryout JLPT &amp; Mensetsu AI</span>
                <strong><?= (int) $metrics['jlpt_attempts'] + (int) $metrics['mensetsu_count'] ?> tes</strong>
                <small>JLPT: <?= (int) $metrics['jlpt_avg_score'] ?> &middot; Mensetsu: <?= (int) $metrics['mensetsu_avg_score'] ?></small>
                <span class="raport-trend-pill on-accent"><?= esc($trends['tests']['label'] ?? 'Stabil') ?> vs lalu</span>
            </article>
        </section>

        <!-- TABEL NILAI PER ASPEK -->
        <section class="raport-table-section" aria-label="Tabel nilai per aspek">
            <div class="vocab-head" style="justify-content:space-between; margin-bottom:10px;">
                <h3 style="margin:0; font-size:1.05rem;">Daftar Nilai per Aspek Bahasa Jepang</h3>
                <small style="color:var(--muted);">Skala A (&ge;85) &middot; B (70–84) &middot; C (55–69) &middot; D (&lt;55)</small>
            </div>
            <div class="talang-table-wrap">
                <table class="talang-table raport-grade-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Aspek / Mata Pelajaran</th>
                            <th>Aktivitas / Sumber Data</th>
                            <th>Nilai (0–100)</th>
                            <th>Trend</th>
                            <th>Predikat</th>
                            <th>Status / Keterangan</th>
                            <th class="no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($metrics['aspects'] as $asp): ?>
                            <tr>
                                <td><?= (int) $asp['no'] ?></td>
                                <td><strong><?= esc($asp['name']) ?></strong></td>
                                <td><?= esc($asp['activity']) ?></td>
                                <td class="raport-score-cell">
                                    <strong><?= $asp['score'] !== null ? (int) $asp['score'] : '—' ?></strong>
                                </td>
                                <td>
                                    <span class="raport-trend-pill <?= esc($asp['trend_class'] ?? 'is-flat') ?>">
                                        <?= esc($asp['trend_label'] ?? 'Belum ada pembanding') ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="raport-grade-badge <?= esc($asp['badge_class']) ?>">
                                        <?= esc($asp['predicate']) ?>
                                    </span>
                                </td>
                                <td><?= esc($asp['status']) ?></td>
                                <td class="no-print">
                                    <a class="card-action-pill" style="margin-top:0;" href="<?= esc($asp['action_url'] ?? '#') ?>">
                                        <span><?= esc($asp['action_label'] ?? 'Latih') ?></span><?= ui_icon('arrow-right', 13) ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="raport-total-row">
                            <td colspan="3"><strong>Total / Rata-Rata Akhir (Aspek Ternilai)</strong></td>
                            <td class="raport-score-cell">
                                <strong><?= $metrics['overall_average'] !== null ? (int) $metrics['overall_average'] : '—' ?></strong>
                            </td>
                            <td>—</td>
                            <td>
                                <span class="raport-grade-badge <?= esc($metrics['overall_badge_class']) ?>">
                                    <?= esc($metrics['overall_predicate']) ?>
                                </span>
                            </td>
                            <td colspan="2"><strong><?= esc($metrics['overall_status']) ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        <!-- KEHADIRAN (1/3) & CATATAN EVALUASI SENSEI AI (2/3) -->
        <section class="raport-bottom-grid">
            <!-- KOLOM KIRI (1/3) -->
            <div class="raport-attendance-col">
                <div class="raport-ai-block">
                    <h3>Rekap Kehadiran &amp; Target</h3>
                    <div class="raport-breakdown-list">
                        <div class="raport-breakdown-row">
                            <span>Hari Aktif Belajar</span>
                            <strong><?= (int) $metrics['active_days'] ?> hari</strong>
                        </div>
                        <div class="raport-breakdown-row">
                            <span>Total Menit Belajar</span>
                            <strong><?= (int) $metrics['total_minutes'] ?> menit</strong>
                        </div>
                        <div class="raport-breakdown-row">
                            <span>Target Harian (&ge;<?= (int) $studentInfo['target_minutes'] ?>m)</span>
                            <strong><?= (int) $metrics['target_days_met'] ?> hari tercapai</strong>
                        </div>
                    </div>
                </div>

                <div class="raport-ai-block">
                    <div class="vocab-head" style="justify-content:space-between; margin-bottom:8px;">
                        <h3 style="margin:0;">Kelemahan Utama</h3>
                        <a class="prep-sync-link no-print" href="<?= site_url('mistake-vault') ?>">Vault (<?= (int) $metrics['active_mistakes_count'] ?>)</a>
                    </div>
                    <?php if (empty($metrics['top_mistakes'])): ?>
                        <p style="margin:0; font-size:.88rem; color:var(--muted);">Belum ada catatan kesalahan aktif pada periode ini.</p>
                    <?php else: ?>
                        <div class="raport-mistake-list">
                            <?php foreach (array_slice($metrics['top_mistakes'], 0, 5) as $mk): ?>
                                <?php
                                $qTxt = trim((string) ($mk['question_text'] ?? ''));
                                $ansTxt = trim((string) ($mk['correct_answer'] ?? ''));
                                $askPrompt = 'Tolong jelaskan soal ini dan kenapa jawabannya "' . $ansTxt . '": ' . mb_substr($qTxt, 0, 140, 'UTF-8');
                                ?>
                                <div class="raport-mistake-item">
                                    <div class="raport-mistake-badges">
                                        <span class="badge-category"><?= esc(strtoupper((string) ($mk['module_type'] ?? 'quiz'))) ?></span>
                                        <span class="romaji-pill"><?= esc((string) ($mk['level_or_sector'] ?? 'Umum')) ?></span>
                                    </div>
                                    <p class="jp-readable"><?= esc(mb_substr($qTxt, 0, 95, 'UTF-8')) ?></p>
                                    <div class="raport-mistake-foot">
                                        <small>Benar: <strong><?= esc($ansTxt !== '' ? $ansTxt : '-') ?></strong></small>
                                        <a class="card-action-pill no-print" style="margin-top:0; padding:4px 9px; font-size:.72rem;" href="<?= site_url('tutor?q=' . rawurlencode($askPrompt)) ?>">
                                            <?= ui_icon('bot', 13) ?><span>Tanya Sensei AI</span>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- KOLOM KANAN (2/3) -->
            <div class="raport-sensei-col">
                <div class="raport-sensei-box">
                    <div class="prep-calc-header" style="margin-bottom:12px;">
                        <div>
                            <h3 style="margin:0; font-size:1.05rem; display:flex; align-items:center; gap:8px;">
                                <?= ui_icon('award', 17) ?><span>Catatan Wali Kelas / Evaluasi Sensei AI</span>
                            </h3>
                            <small class="prep-kurs-meta" id="raportAiMeta">
                                <?php if ($savedReport !== null): ?>
                                    Diperbarui: <?= esc((string) ($savedReport['updated_at'] ?? '')) ?>
                                <?php else: ?>
                                    Klik tombol di samping untuk menghasilkan catatan evaluasi personal.
                                <?php endif; ?>
                            </small>
                        </div>
                        <button type="button" class="button primary no-print" id="btnGenerateRaportAi">
                            <?= ui_icon('bot', 15) ?><span><?= $savedReport !== null ? 'Perbarui Evaluasi Sensei AI' : 'Buat Evaluasi Sensei AI' ?></span>
                        </button>
                    </div>

                    <div id="raportAiStatus" class="talang-alert" hidden role="status"></div>

                    <?php $ai = $savedReport['ai_summary'] ?? null; ?>
                    <div id="raportAiEmpty" <?= $ai !== null ? 'hidden' : '' ?> class="raport-ai-empty">
                        <p style="margin:0; color:var(--muted);">Belum ada catatan evaluasi Sensei AI tersimpan untuk periode <strong><?= esc($window['label']) ?></strong>. Klik <strong>Buat Evaluasi Sensei AI</strong> agar Sensei menuliskan ringkasan performa dan rencana belajar.</p>
                    </div>

                    <div id="raportAiBody" class="raport-ai-body" <?= $ai === null ? 'hidden' : '' ?>>
                        <div class="raport-ai-block">
                            <h3>Pencapaian Terbaik</h3>
                            <p id="raportPerfSummary"><?= esc((string) ($ai['performance_summary'] ?? '')) ?></p>
                        </div>
                        <div class="raport-two-col">
                            <div class="raport-ai-block">
                                <h3>Prioritas Perbaikan Utama</h3>
                                <ul id="raportAreasList">
                                    <?php foreach ((array) ($ai['areas_to_improve'] ?? []) as $area): ?>
                                        <li><?= esc((string) $area) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="raport-ai-block">
                                <h3>Target Latihan 7 Hari ke Depan</h3>
                                <ul id="raportActionList" class="raport-checklist">
                                    <?php foreach ((array) ($ai['action_plan'] ?? []) as $act): ?>
                                        <li><?= esc((string) $act) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                        <div class="raport-ai-block raport-readiness-box">
                            <h3>Catatan Kesiapan JLPT / SSW</h3>
                            <p id="raportReadinessNote"><?= esc((string) ($ai['readiness_note'] ?? '')) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER LEMBAR RAPORT -->
        <footer class="raport-sheet-footer">
            <div class="raport-issued-info">
                <small>Tanggal Terbit Raport: <strong><?= esc($studentInfo['issued_at']) ?></strong></small>
                <small>Nihongo Step &bull; Sistem Evaluasi Belajar Bahasa Jepang</small>
            </div>
            <div class="raport-export-actions no-print">
                <button type="button" class="button secondary" id="btnPrintRaportPdf">
                    <?= ui_icon('printer', 15) ?><span>Unduh Raport PDF</span>
                </button>
                <button type="button" class="button secondary" id="btnDownloadRaportPng">
                    <?= ui_icon('download', 15) ?><span>Simpan Gambar (PNG)</span>
                </button>
            </div>
        </footer>
    </article>

    <!-- ARSIP RAPORT TERSIMPAN -->
    <?php if (!empty($archiveList)): ?>
        <section class="jlpt-item-card no-print" style="margin-top:18px;">
            <h2 style="margin:0 0 12px; font-size:1.05rem;">Arsip Raport Tersimpan</h2>
            <div class="talang-saved-list">
                <?php foreach ($archiveList as $arch): ?>
                    <div class="talang-saved-card">
                        <div>
                            <strong><?= $arch['period_type'] === 'monthly' ? 'Raport Bulanan' : 'Raport Mingguan' ?> &middot; <?= esc($arch['period_key']) ?></strong>
                            <small><?= esc($arch['period_start']) ?> s/d <?= esc($arch['period_end']) ?> &middot; Diperbarui <?= esc((string) $arch['updated_at']) ?></small>
                        </div>
                        <span class="badge-category">Tersimpan</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<script>
window.NIHONGO_REPORT_CONFIG = {
    generateUrl: <?= json_encode(site_url('raport/generate')) ?>,
    periodType: <?= json_encode($periodType) ?>,
    offset: <?= json_encode((int) $offset) ?>,
    studentName: <?= json_encode($studentInfo['name']) ?>,
    targetLabel: <?= json_encode($studentInfo['target_jlpt'] . ' · ' . $studentInfo['target_goal']) ?>,
    periodLabel: <?= json_encode($window['label']) ?>,
    overallAvg: <?= json_encode($metrics['overall_average']) ?>,
    overallPred: <?= json_encode($metrics['overall_predicate']) ?>,
    aspects: <?= json_encode($metrics['aspects'], JSON_UNESCAPED_UNICODE) ?>,
    issuedAt: <?= json_encode($studentInfo['issued_at']) ?>,
    csrfToken: <?= json_encode(csrf_token()) ?>,
    csrfHash: <?= json_encode(csrf_hash()) ?>
};
</script>
<script src="<?= base_url('assets/js/report.js')?v=<?= @filemtime(FCPATH . 'assets/js/report.js') ?: '20270101' ?> ?>"></script>
</body>
</html>
