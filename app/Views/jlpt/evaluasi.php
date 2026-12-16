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
    <a class="back-link" href="<?= site_url('jlpt?level=' . $result['level']) ?>">← Kembali ke Hub JLPT <?= esc($result['level']) ?></a>

    <section class="eval-hero">
        <div>
            <p class="eyebrow">Hasil <?= esc(ucfirst($result['mode'])) ?> JLPT <?= esc($result['level']) ?></p>
            <div class="eval-score"><?= esc($result['skor_total']) ?> <span style="font-size:1.3rem; color:var(--muted);">/ 180</span></div>
            <p style="margin:8px 0 0; color:var(--muted);">
                Ambang lulus total: <strong><?= esc($rules['pass_total']) ?>/180</strong> ·
                Durasi: <strong><?= esc(gmdate('i\m s\d', (int) $result['durasi_detik'])) ?></strong>
            </p>
        </div>
        <div style="text-align:right;">
            <span class="eval-badge <?= $result['lulus'] ? 'pass' : 'fail' ?>">
                <?= $result['lulus'] ? '✅ LULUS STANDAR JLPT' : '❌ BELUM LULUS' ?>
            </span>
            <div class="hero-actions" style="margin-top:12px;">
                <a class="button secondary" href="<?= site_url('jlpt/bank-salah?level=' . $result['level']) ?>">Buka Bank Jawaban Salah</a>
            </div>
        </div>
    </section>

    <section class="stats" aria-label="Breakdown Skor Per Seksi">
        <article class="stat-card">
            <span class="stat-label">Moji・Goi (Kosakata &amp; Kanji)</span>
            <strong><?= esc($result['skor_moji_goi']) ?> / 60</strong>
            <small>Benar: <?= esc($result['waktu_list']['moji_goi']['correct'] ?? 0) ?> / <?= esc($result['waktu_list']['moji_goi']['total'] ?? 0) ?> soal</small>
        </article>
        <article class="stat-card">
            <span class="stat-label">Bunpou &amp; Dokkai</span>
            <strong><?= esc($result['skor_bunpou_dokkai']) ?> / 60</strong>
            <small>
                Benar: <?= esc(($result['waktu_list']['bunpou']['correct'] ?? 0) + ($result['waktu_list']['dokkai']['correct'] ?? 0)) ?> /
                <?= esc(($result['waktu_list']['bunpou']['total'] ?? 0) + ($result['waktu_list']['dokkai']['total'] ?? 0)) ?> soal
                (Min. gabungan Moji+Bunpou: <?= esc($rules['pass_moji_bunpou']) ?>/120)
            </small>
        </article>
        <article class="stat-card">
            <span class="stat-label">Choukai (Menyimak)</span>
            <strong><?= esc($result['skor_choukai']) ?> / 60</strong>
            <small>Benar: <?= esc($result['waktu_list']['choukai']['correct'] ?? 0) ?> / <?= esc($result['waktu_list']['choukai']['total'] ?? 0) ?> soal (Min: <?= esc($rules['pass_choukai']) ?>/60)</small>
        </article>
    </section>

    <?php if ($weakTopics !== []): ?>
        <section class="jlpt-item-card" style="margin-bottom:24px;">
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

    <section>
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
