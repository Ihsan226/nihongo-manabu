<?php
$isResmi = ($result['exam_mode'] ?? '') === 'resmi';
$isDisqualified = str_contains((string) ($result['status'] ?? ''), 'DISKUALIFIKASI');
$regNo = (string) ($result['registration_no'] ?? ('SSW-' . $result['id']));
$gpsCoords = trim((string) ($result['gps_coords'] ?? ''));
$verifyCode = strtoupper(substr(hash('sha256', $regNo . '|' . ($result['created_at'] ?? '') . '|' . $result['total_score']), 0, 12));
$secScores = $result['section_scores'] ?? [];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Evaluasi SSW <?= esc($sectorMeta['title']) ?> — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261230' ?>">
    <style>
        @media print {
            #officialSswCertificate {
                width: 100% !important;
                max-width: 190mm !important;
                margin: 0 auto !important;
                box-shadow: none !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>
<?= view('partials/navbar', ['active' => 'ssw', 'glyph' => '技']) ?>

<main class="shell module-page">
    <a class="back-link no-print" href="<?= site_url('ssw?sektor=' . $result['sector']) ?>">← Kembali ke SSW Hub (<?= esc($sectorMeta['code']) ?>)</a>

    <?php if ($isResmi): ?>
        <div class="cert-actions-bar no-print">
            <div>
                <strong>Pratinjau Sertifikat Simulasi Standar Resmi SSW (<?= esc($sectorMeta['code']) ?>)</strong>
                <small style="display:block; color:var(--muted);">Format cetak 1 halaman A4 Portrait presisi (tanpa navbar &amp; pembahasan soal).</small>
            </div>
            <button type="button" class="button primary" onclick="window.print()">Cetak / Simpan Sertifikat (PDF)</button>
        </div>

        <section id="officialSswCertificate" class="jlpt-cert-sheet" aria-label="Sertifikat Simulasi Standar Resmi SSW">
            <div class="jlpt-cert-inner">
                <div class="jlpt-cert-watermark" aria-hidden="true">特定技能評価試験</div>

                <header class="jlpt-cert-header">
                    <div class="jlpt-cert-meta-row">
                        <span class="jlpt-cert-issuer">Nihongo Step · INTERNAL SSW MOCK EXAM SCORE REPORT</span>
                        <span class="jlpt-cert-no">
                            No. <strong><?= esc($regNo) ?></strong><br>
                            Tanggal Simulasi: <strong><?= esc(date('d M Y', strtotime((string) ($result['created_at'] ?? 'now')))) ?></strong>
                        </span>
                    </div>
                    <h1 class="jlpt-cert-title-jp">特定技能評価試験 模擬試験成績記録書</h1>
                    <p class="jlpt-cert-title-en">MOCK TEST SCORE REPORT — SIMULASI STANDAR RESMI SSW</p>
                </header>

                <table class="jlpt-cert-table jlpt-cert-identity">
                    <tbody>
                        <tr>
                            <th>氏名 / Nama Peserta</th>
                            <td class="strong-cell"><?= esc($userName) ?></td>
                            <th>分野 / Sektor Bidang</th>
                            <td class="level-cell" style="font-size:0.92rem;"><?= esc($sectorMeta['title']) ?></td>
                        </tr>
                        <tr>
                            <th>合否 / Status Kelulusan</th>
                            <td>
                                <?php if ($isDisqualified): ?>
                                    <span class="cert-stamp fail">失格 / DISQUALIFIED</span>
                                <?php elseif ($result['is_passed']): ?>
                                    <span class="cert-stamp pass">合格 / PASSED</span>
                                <?php else: ?>
                                    <span class="cert-stamp fail">不合格 / NOT PASSED</span>
                                <?php endif; ?>
                            </td>
                            <th>監督認証 / Proctoring</th>
                            <td><?= $isDisqualified ? esc($result['status']) : ('Verified (Kamera Aktif & GPS ' . ($gpsCoords !== '' ? esc($gpsCoords) : 'Tercatat') . ')') ?></td>
                        </tr>
                    </tbody>
                </table>

                <h2 class="jlpt-cert-sec-heading">科目別成績・総合得点 / Section Breakdown &amp; Total Score</h2>
                <table class="jlpt-cert-table jlpt-cert-scores">
                    <thead>
                        <tr>
                            <th>Bagian Ujian (Scoring Section)</th>
                            <th>Jawaban Benar</th>
                            <th>Persentase</th>
                            <th>Ambang Komponen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($secScores as $secKey => $st): ?>
                            <tr>
                                <td><?= esc(strtoupper(str_replace('_', ' ', (string) $secKey))) ?></td>
                                <td class="num-cell"><?= esc($st['correct'] ?? 0) ?> / <?= esc($st['total'] ?? 0) ?></td>
                                <td class="num-cell"><?= esc($st['percent'] ?? 0) ?>%</td>
                                <td class="num-cell">
                                    <?= isset($componentPassingScores[$secKey]) ? '≥ ' . esc($componentPassingScores[$secKey]) . '%' : '—' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2">Total Skor Simulasi (<?= $result['sector'] === 'jft_basic' ? 'Skala 10–250' : 'Skala 0–100' ?>)</th>
                            <th class="num-cell total-num"><?= esc($result['total_score']) ?> / <?= esc($result['max_score']) ?></th>
                            <th class="num-cell">Ambang Total: ≥ <?= esc($result['passing_score']) ?></th>
                        </tr>
                    </tfoot>
                </table>

                <footer class="jlpt-cert-footer">
                    <div class="jlpt-cert-auth-text">
                        <p>
                            Dokumen ini adalah hasil <strong>Simulasi Standar Resmi (Mock Test Score Report)</strong> jalur <strong><?= esc($sectorMeta['jp_title']) ?></strong> yang diterbitkan secara internal oleh <strong>Nihongo Step</strong> sebagai tolok ukur kesiapan kerja, dan <strong>bukan sertifikat resmi</strong> dari Prometric, Japan Foundation, maupun instansi pemerintah Jepang.
                        </p>
                        <div class="jlpt-cert-verify-code">Kode Verifikasi Simulasi: <code><?= esc($verifyCode) ?></code></div>
                    </div>
                    <div class="jlpt-cert-sign-area">
                        <div class="jlpt-cert-hanko" aria-label="Stempel Simulasi">
                            <span>日本語学習<br>模擬試験<br>記録之印</span>
                        </div>
                        <div class="jlpt-cert-signature">
                            <span class="sig-script">Nihongo Step</span>
                            <small>Koordinator Simulasi SSW · Nihongo Step</small>
                        </div>
                    </div>
                </footer>
            </div>
        </section>
    <?php endif; ?>

    <section class="eval-hero no-print">
        <div>
            <p class="eyebrow">Hasil <?= $isResmi ? 'Simulasi Standar Resmi CBT' : 'Simulasi Santai' ?> SSW · <?= esc($sectorMeta['title']) ?></p>
            <div class="eval-score"><?= esc($result['total_score']) ?> <span style="font-size:1.3rem; color:var(--muted);">/ <?= esc($result['max_score']) ?></span></div>
            <p style="margin:8px 0 0; color:var(--muted);">
                Ambang lulus: <strong><?= esc($result['passing_score']) ?> / <?= esc($result['max_score']) ?></strong> ·
                Durasi: <strong><?= esc(gmdate('i\m s\d', (int) $result['duration_seconds'])) ?></strong>
            </p>
        </div>
        <div style="text-align:right;">
            <span class="eval-badge <?= $result['is_passed'] ? 'pass' : 'fail' ?>">
                <?= $isDisqualified ? 'DISKUALIFIKASI' : ($result['is_passed'] ? 'LULUS (合格)' : 'BELUM LULUS (不合格)') ?>
            </span>
            <div class="hero-actions" style="margin-top:12px;">
                <a class="button secondary" href="<?= site_url('ssw/bank-salah?sektor=' . $result['sector']) ?>">Buka Bank Jawaban Salah SSW</a>
            </div>
        </div>
    </section>

    <section class="no-print">
        <h2>Pembahasan Per Soal</h2>
        <div class="function-list">
            <?php foreach ($result['detail_list'] as $idx => $d): ?>
                <article class="jlpt-item-card">
                    <div class="vocab-head">
                        <span class="function-num"><?= $idx + 1 ?></span>
                        <span class="badge-category"><?= esc(strtoupper($d['section_type'])) ?></span>
                        <strong><?= $d['is_correct'] ? 'Benar' : 'Salah' ?></strong>
                    </div>
                    <p style="font-weight:700; margin:10px 0 4px;"><?= esc($d['question_jp']) ?></p>
                    <p style="margin:0 0 8px;"><?= esc($d['question_id']) ?></p>
                    <div class="<?= $d['is_correct'] ? 'mistake-good' : 'mistake-bad' ?>">
                        <strong>Jawaban Anda:</strong> <?= esc($d['user_answer']) ?>
                        <?php if (!$d['is_correct']): ?>
                            · <strong>Jawaban Benar:</strong> <?= esc($d['correct_answer']) ?>
                        <?php endif; ?>
                    </div>
                    <p style="margin:8px 0 0; color:var(--muted); font-size:0.9rem;"><?= esc($d['explanation']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
</body>
</html>
