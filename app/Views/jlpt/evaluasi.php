<?php
$isResmi = ($result['mode'] ?? '') === 'resmi';
$isDisqualified = str_contains((string) ($result['status'] ?? ''), 'DISKUALIFIKASI');
$proctorLog = json_decode((string) ($result['proctoring_log'] ?? '{}'), true) ?: [];
$kijunten = (int) ($rules['kijunten'] ?? 19);
$regNo = (string) ($result['registration_number'] ?? ('SIM-JLPT-' . $result['level'] . '-' . date('Ymd', strtotime((string) ($result['created_at'] ?? 'now'))) . '-' . str_pad((string) $result['id'], 4, '0', STR_PAD_LEFT)));
$verifyCode = strtoupper(substr(hash('sha256', $regNo . '|' . ($result['created_at'] ?? '') . '|' . $result['skor_total']), 0, 12));
$proctorVerifiedText = $isDisqualified
    ? 'Disqualified (' . ($proctorLog['reason'] ?? 'Pelanggaran') . ')'
    : ('Verified (' . (!empty($proctorLog['camera_verified']) ? 'Kamera Aktif' : 'Kamera Terverifikasi') . (!empty($proctorLog['gps_lat']) ? ' & GPS ' . $proctorLog['gps_lat'] . ', ' . $proctorLog['gps_lng'] : ' & GPS Terverifikasi') . ')');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Evaluasi JLPT <?= esc($result['level']) ?> — Nihongo Manabu</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'jlpt', 'glyph' => '試']) ?>

<main class="shell module-page">
    <a class="back-link no-print" href="<?= site_url('jlpt?level=' . $result['level']) ?>">← Kembali ke Hub JLPT <?= esc($result['level']) ?></a>

    <?php if ($isResmi): ?>
        <div class="cert-actions-bar no-print">
            <div>
                <strong>Pratinjau Sertifikat Resmi JLPT <?= esc($result['level']) ?></strong>
                <small style="display:block; color:var(--muted);">Format cetak 1 halaman A4 Portrait presisi (tanpa pembahasan soal).</small>
            </div>
            <button type="button" class="button primary" onclick="window.print()">🖨️ Cetak / Unduh Sertifikat Resmi (PDF)</button>
        </div>

        <section id="officialJlptCertificate" class="jlpt-cert-sheet" aria-label="Sertifikat Resmi JLPT">
            <div class="jlpt-cert-inner">
                <div class="jlpt-cert-watermark" aria-hidden="true">日本語能力試験</div>

                <header class="jlpt-cert-header">
                    <div class="jlpt-cert-meta-row">
                        <span class="jlpt-cert-issuer">NIHONGO MANABU · INTERNAL MOCK EXAM SCORE REPORT</span>
                        <span class="jlpt-cert-no">
                            No. <strong><?= esc($regNo) ?></strong><br>
                            Tanggal Simulasi: <strong><?= esc(date('d M Y', strtotime((string) ($result['created_at'] ?? 'now')))) ?></strong>
                        </span>
                    </div>
                    <h1 class="jlpt-cert-title-jp">日本語能力試験 模擬試験成績記録書</h1>
                    <p class="jlpt-cert-title-en">MOCK TEST SCORE REPORT — SIMULASI STANDAR RESMI JLPT (<?= esc($result['level']) ?>)</p>
                </header>

                <table class="jlpt-cert-table jlpt-cert-identity">
                    <tbody>
                        <tr>
                            <th>氏名 / Nama Peserta</th>
                            <td class="strong-cell"><?= esc($userName ?? 'Peserta Terdaftar') ?></td>
                            <th>レベル / Level</th>
                            <td class="level-cell"><?= esc($result['level']) ?></td>
                        </tr>
                        <tr>
                            <th>合否 / Hasil Ujian</th>
                            <td>
                                <?php if ($isDisqualified): ?>
                                    <span class="cert-stamp fail">失格 / DISQUALIFIED</span>
                                <?php elseif ($result['lulus']): ?>
                                    <span class="cert-stamp pass">合格 / PASSED (LULUS)</span>
                                <?php else: ?>
                                    <span class="cert-stamp fail">不合格 / NOT PASSED (BELUM LULUS)</span>
                                <?php endif; ?>
                            </td>
                            <th>監督認証 / Proctoring</th>
                            <td><?= esc($proctorVerifiedText) ?></td>
                        </tr>
                    </tbody>
                </table>

                <h2 class="jlpt-cert-sec-heading">得点区分別得点・総合得点 / Scores by Scoring Section &amp; Total Score</h2>
                <table class="jlpt-cert-table jlpt-cert-scores">
                    <thead>
                        <tr>
                            <th>Bagian Penilaian (Scoring Section)</th>
                            <th>Skor Diperoleh</th>
                            <th>Skor Maksimum</th>
                            <th>Batas Minimum (Kijunten)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Pengetahuan Bahasa (Moji・Goi・Bunpou) / 言語知識（文字・語彙・文法）</td>
                            <td class="num-cell"><?= esc($result['skor_moji_goi']) ?></td>
                            <td class="num-cell">60</td>
                            <td class="num-cell"><?= esc($kijunten) ?> / 60</td>
                        </tr>
                        <tr>
                            <td>Membaca (Dokkai) / 読解</td>
                            <td class="num-cell"><?= esc($result['skor_bunpou_dokkai']) ?></td>
                            <td class="num-cell">60</td>
                            <td class="num-cell"><?= esc($kijunten) ?> / 60</td>
                        </tr>
                        <tr>
                            <td>Menyimak (Choukai) / 聴解</td>
                            <td class="num-cell"><?= esc($result['skor_choukai']) ?></td>
                            <td class="num-cell">60</td>
                            <td class="num-cell"><?= esc($kijunten) ?> / 60</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total Skor (Total Scaled Score / 総合得点)</th>
                            <th class="num-cell total-num"><?= esc($result['skor_total']) ?></th>
                            <th class="num-cell">180</th>
                            <th class="num-cell">Ambang Lulus: <?= esc($rules['pass_total']) ?> / 180</th>
                        </tr>
                    </tfoot>
                </table>

                <div class="jlpt-cert-ref-box">
                    <div class="jlpt-cert-ref-title">参考情報 / Reference Information (Persentase Penguasaan Materi)</div>
                    <div class="jlpt-cert-ref-grid">
                        <div class="jlpt-cert-ref-item">
                            <span>Vocabulary (文字・語彙)</span>
                            <strong><?= esc($refGrades['vocabulary'] ?? 'C') ?></strong>
                        </div>
                        <div class="jlpt-cert-ref-item">
                            <span>Grammar (文法)</span>
                            <strong><?= esc($refGrades['grammar'] ?? 'C') ?></strong>
                        </div>
                        <div class="jlpt-cert-ref-item">
                            <span>Reading (読解)</span>
                            <strong><?= esc($refGrades['reading'] ?? 'C') ?></strong>
                        </div>
                    </div>
                    <small class="jlpt-cert-ref-legend">Keterangan Nilai Huruf: A (≥ 67% benar) · B (34% – 66% benar) · C (&lt; 34% benar)</small>
                </div>

                <footer class="jlpt-cert-footer">
                    <div class="jlpt-cert-auth-text">
                        <p>
                            Dokumen ini adalah hasil <strong>Simulasi Standar Resmi (Mock Test Score Report)</strong> JLPT Level <?= esc($result['level']) ?> yang diterbitkan secara internal oleh <strong>Nihongo Manabu</strong> sebagai tolok ukur kesiapan belajar, dan <strong>bukan sertifikat resmi</strong> dari Japan Foundation maupun JEES.
                        </p>
                        <div class="jlpt-cert-verify-code">Kode Verifikasi Simulasi: <code><?= esc($verifyCode) ?></code></div>
                    </div>
                    <div class="jlpt-cert-sign-area">
                        <div class="jlpt-cert-hanko" aria-label="Stempel Simulasi">
                            <span>日本語学習<br>模擬試験<br>記録之印</span>
                        </div>
                        <div class="jlpt-cert-signature">
                            <span class="sig-script">Nihongo Manabu</span>
                            <small>Koordinator Simulasi · Nihongo Manabu</small>
                        </div>
                    </div>
                </footer>
            </div>
        </section>
    <?php endif; ?>

    <section class="eval-hero no-print">
        <div>
            <p class="eyebrow">Hasil <?= $isResmi ? 'Ujian Resmi (Scaled Score)' : 'Simulasi' ?> JLPT <?= esc($result['level']) ?></p>
            <div class="eval-score"><?= esc($result['skor_total']) ?> <span style="font-size:1.3rem; color:var(--muted);">/ 180</span></div>
            <p style="margin:8px 0 0; color:var(--muted);">
                Ambang lulus total: <strong><?= esc($rules['pass_total']) ?>/180</strong> (Kijunten min. <?= esc($kijunten) ?>/60 per bagian) ·
                Durasi: <strong><?= esc(gmdate('i\m s\d', (int) $result['durasi_detik'])) ?></strong>
            </p>
            <?php if ($isDisqualified): ?>
                <p style="color:#C84337; font-weight:700; margin:6px 0 0;">
                    ⛔ <?= esc($result['status']) ?> (<?= esc($proctorLog['reason'] ?? 'Pelanggaran pengawasan') ?>)
                </p>
            <?php endif; ?>
        </div>
        <div style="text-align:right;">
            <span class="eval-badge <?= $result['lulus'] ? 'pass' : 'fail' ?>">
                <?= $isDisqualified ? '⛔ DISKUALIFIKASI' : ($result['lulus'] ? '✅ LULUS (合格)' : '❌ TIDAK LULUS (不合格)') ?>
            </span>
            <div class="hero-actions" style="margin-top:12px;">
                <a class="button secondary" href="<?= site_url('jlpt/bank-salah?level=' . $result['level']) ?>">Buka Bank Jawaban Salah</a>
            </div>
        </div>
    </section>

    <section class="stats no-print" aria-label="Breakdown Skor Per Seksi">
        <article class="stat-card">
            <span class="stat-label"><?= $isResmi ? 'Moji・Goi &amp; Bunpou' : 'Moji・Goi (Kosakata &amp; Kanji)' ?></span>
            <strong><?= esc($result['skor_moji_goi']) ?> / 60</strong>
            <small>
                Benar: <?= esc(($result['waktu_list']['moji_goi']['correct'] ?? 0) + ($isResmi ? ($result['waktu_list']['bunpou']['correct'] ?? 0) : 0)) ?> /
                <?= esc(($result['waktu_list']['moji_goi']['total'] ?? 0) + ($isResmi ? ($result['waktu_list']['bunpou']['total'] ?? 0) : 0)) ?> soal
                <?= $isResmi ? " (Min: {$kijunten}/60)" : '' ?>
            </small>
        </article>
        <article class="stat-card">
            <span class="stat-label"><?= $isResmi ? 'Dokkai (Pemahaman Bacaan)' : 'Bunpou &amp; Dokkai' ?></span>
            <strong><?= esc($result['skor_bunpou_dokkai']) ?> / 60</strong>
            <small>
                Benar: <?= esc(($isResmi ? 0 : ($result['waktu_list']['bunpou']['correct'] ?? 0)) + ($result['waktu_list']['dokkai']['correct'] ?? 0)) ?> /
                <?= esc(($isResmi ? 0 : ($result['waktu_list']['bunpou']['total'] ?? 0)) + ($result['waktu_list']['dokkai']['total'] ?? 0)) ?> soal
                <?= $isResmi ? " (Min: {$kijunten}/60)" : " (Min. gabungan: {$rules['pass_moji_bunpou']}/120)" ?>
            </small>
        </article>
        <article class="stat-card">
            <span class="stat-label">Choukai (Menyimak)</span>
            <strong><?= esc($result['skor_choukai']) ?> / 60</strong>
            <small>Benar: <?= esc($result['waktu_list']['choukai']['correct'] ?? 0) ?> / <?= esc($result['waktu_list']['choukai']['total'] ?? 0) ?> soal (Min: <?= esc($kijunten) ?>/60)</small>
        </article>
    </section>

    <?php if ($weakTopics !== []): ?>
        <section class="jlpt-item-card no-print" style="margin-bottom:24px;">
            <h2 style="margin-top:0;">Rekomendasi Belajar Otomatis</h2>
            <p style="color:var(--muted);">Topik berikut perlu diperkuat berdasarkan jawaban yang salah:</p>
            <div class="function-list">
                <?php foreach ($weakTopics as $wt): ?>
                    <?php
                    $targetUrl = match ($wt['section']) {
                        'moji_goi' => site_url('jlpt/' . $result['level'] . '/kosakata'),
                        'bunpou'   => site_url('jlpt/' . $result['level'] . '/bunpou'),
                        'dokkai'   => site_url('jlpt/' . $result['level'] . '/dokkai'),
                        'choukai'  => site_url('jlpt/' . $result['level'] . '/choukai'),
                        default    => site_url('jlpt?level=' . $result['level']),
                    };
                    ?>
                    <div class="vocab-row" style="min-height:60px; grid-template-columns:1fr auto;">
                        <div>
                            <strong><?= esc($wt['topik']) ?></strong>
                            <small><?= esc($wt['count']) ?> soal salah pada seksi <?= esc(strtoupper($wt['section'])) ?></small>
                        </div>
                        <a class="button primary" href="<?= esc($targetUrl) ?>">Pelajari Modul →</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="no-print">
        <h2>Pembahasan Per Soal</h2>
        <div class="function-list">
            <?php foreach ($result['detail_list'] as $idx => $d): ?>
                <article class="jlpt-item-card">
                    <div class="vocab-head">
                        <span class="function-num"><?= $idx + 1 ?></span>
                        <span class="badge-category"><?= esc(strtoupper($d['section'])) ?></span>
                        <span class="romaji-pill"><?= esc($d['topik']) ?></span>
                        <strong><?= $d['is_correct'] ? '✅ Benar' : '❌ Salah' ?></strong>
                    </div>
                    <p style="font-weight:700; margin:10px 0;"><?= esc($d['pertanyaan']) ?></p>
                    <div class="<?= $d['is_correct'] ? 'mistake-good' : 'mistake-bad' ?>">
                        <strong>Jawaban Anda:</strong> <?= esc($d['jawaban_user']) ?>
                    </div>
                    <?php if (!$d['is_correct']): ?>
                        <div class="mistake-good">
                            <strong>Kunci Jawaban:</strong> <?= esc($d['jawaban_benar']) ?>
                        </div>
                    <?php endif; ?>
                    <p style="color:var(--muted); margin:8px 0 0;"><?= esc($d['pembahasan']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
</body>
</html>
