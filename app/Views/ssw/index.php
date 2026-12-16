<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Persiapan &amp; Ujian SSW (Tokutei Ginou) — Nihongo Manabu</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'ssw', 'glyph' => '技']) ?>

<main class="shell module-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Specified Skilled Worker · 特定技能評価試験</p>
            <h1>Pusat Persiapan &amp; Ujian SSW</h1>
            <p>Pilih jalur <strong>JFT-Basic</strong> atau <strong>5 Sektor Keterampilan SSW</strong> untuk mempelajari glosarium lapangan, latihan per bagian, simulasi santai, hingga Ujian Resmi CBT Proctored.</p>
        </div>
        <a class="button secondary" href="<?= site_url('ssw/bank-salah?sektor=' . $sector) ?>">
            Bank Jawaban Salah (<?= esc($wrongCount) ?>)
        </a>
    </section>

    <!-- PEMILIH SEKTOR SSW -->
    <div class="jlpt-level-bar" aria-label="Pilih Jalur atau Sektor Ujian SSW" style="grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));">
        <?php foreach ($sectors as $slug => $meta): ?>
            <a class="jlpt-level-tab <?= $slug === $sector ? 'active' : '' ?>" href="<?= site_url('ssw?sektor=' . $slug) ?>" style="text-align:left; align-items:flex-start; padding:12px 14px;">
                <span style="font-size:0.75rem; opacity:0.75; font-weight:700; letter-spacing:0.04em;"><?= esc($meta['code']) ?></span>
                <strong style="font-size:0.95rem; line-height:1.3; margin:2px 0;"><?= esc($meta['title']) ?></strong>
                <small><?= esc($meta['jp_title']) ?></small>
            </a>
        <?php endforeach; ?>
    </div>

    <section class="jlpt-rules-banner">
        <div>
            <p class="eyebrow">Standar Ujian · <?= esc($sectorMeta['jp_title']) ?></p>
            <strong><?= esc($sectorMeta['desc']) ?></strong>
            <div class="jlpt-rules-tags">
                <?php foreach ($sectorMeta['sessions_desc'] as $sd): ?>
                    <span class="badge-category"><?= esc($sd) ?></span>
                <?php endforeach; ?>
                <span class="romaji-pill">Ambang Lulus: <?= esc($sectorMeta['passing_score']) ?> / <?= esc($sectorMeta['max_score']) ?></span>
            </div>
        </div>
        <a class="button primary" href="<?= site_url('ssw/' . $sector . '/ujian') ?>">Mulai Simulasi Standar Resmi</a>
    </section>

    <!-- MODUL PEMBELAJARAN & DUA JENIS UJIAN -->
    <section class="jlpt-module-grid" aria-label="Modul SSW <?= esc($sectorMeta['title']) ?>">
        <a class="jlpt-module-card" href="<?= site_url('ssw/' . $sector . '/glosarium') ?>">
            <div class="jlpt-module-top">
                <span class="jlpt-module-icon">語</span>
                <span class="badge-category">Istilah Teknis + Audio</span>
            </div>
            <div>
                <h3>1. Glosarium &amp; Istilah Lapangan</h3>
                <p>Daftar kosakata wajib <?= esc($sectorMeta['title']) ?> lengkap dengan Kanji, Furigana, dan audio pelafalan.</p>
            </div>
        </a>

        <?php if ($sector === 'jft_basic'): ?>
            <a class="jlpt-module-card" href="<?= site_url('ssw/jft_basic/drill/moji_goi') ?>">
                <div class="jlpt-module-top">
                    <span class="jlpt-module-icon">文</span>
                    <span class="badge-category"><?= esc($counts['moji_goi'] ?? 0) ?> soal</span>
                </div>
                <div>
                    <h3>2A. Latihan Moji to Goi</h3>
                    <p>Huruf Kanji, papan peringatan kerja, dan kosakata dasar tempat kerja Jepang.</p>
                </div>
            </a>
            <a class="jlpt-module-card" href="<?= site_url('ssw/jft_basic/drill/kaiwa_hyougen') ?>">
                <div class="jlpt-module-top">
                    <span class="jlpt-module-icon">会</span>
                    <span class="badge-category"><?= esc($counts['kaiwa_hyougen'] ?? 0) ?> soal</span>
                </div>
                <div>
                    <h3>2B. Latihan Kaiwa to Hyougen</h3>
                    <p>Percakapan sopan dengan atasan, izin kerja, dan ekspresi Hou-Ren-Sou.</p>
                </div>
            </a>
            <a class="jlpt-module-card" href="<?= site_url('ssw/jft_basic/drill/choukai') ?>">
                <div class="jlpt-module-top">
                    <span class="jlpt-module-icon">聴</span>
                    <span class="badge-category"><?= esc($counts['choukai'] ?? 0) ?> audio</span>
                </div>
                <div>
                    <h3>2C. Latihan Choukai (Menyimak)</h3>
                    <p>Audio instruksi pengawas, jadwal shift, dan pengumuman kerja dengan Web Speech API.</p>
                </div>
            </a>
            <a class="jlpt-module-card" href="<?= site_url('ssw/jft_basic/drill/dokkai') ?>">
                <div class="jlpt-module-top">
                    <span class="jlpt-module-icon">読</span>
                    <span class="badge-category"><?= esc($counts['dokkai'] ?? 0) ?> wacana</span>
                </div>
                <div>
                    <h3>2D. Latihan Dokkai (Membaca)</h3>
                    <p>Membaca memo kantor, tabel shift, instruksi mesin, dan peraturan asrama.</p>
                </div>
            </a>
        <?php else: ?>
            <a class="jlpt-module-card" href="<?= site_url('ssw/' . $sector . '/drill/teori_k3') ?>">
                <div class="jlpt-module-top">
                    <span class="jlpt-module-icon">安</span>
                    <span class="badge-category"><?= esc($counts['teori_k3'] ?? 0) ?> soal</span>
                </div>
                <div>
                    <h3>2A. Teori Keterampilan &amp; K3</h3>
                    <p>Prosedur kerja baku, sanitasi/HACCP, alat kerja, dan standar keselamatan kerja Jepang.</p>
                </div>
            </a>
            <a class="jlpt-module-card" href="<?= site_url('ssw/' . $sector . '/drill/studi_kasus') ?>">
                <div class="jlpt-module-top">
                    <span class="jlpt-module-icon">例</span>
                    <span class="badge-category"><?= esc($counts['studi_kasus'] ?? 0) ?> kasus</span>
                </div>
                <div>
                    <h3>2B. Studi Kasus &amp; Situasi Lapangan</h3>
                    <p>Analisis situasi darurat, penanganan insiden, dan pengambilan keputusan praktis di lapangan.</p>
                </div>
            </a>
        <?php endif; ?>

        <a class="jlpt-module-card" href="<?= site_url('ssw/bank-salah?sektor=' . $sector) ?>">
            <div class="jlpt-module-top">
                <span class="jlpt-module-icon">復</span>
                <span class="badge-category"><?= esc($wrongCount) ?> belum dikuasai</span>
            </div>
            <div>
                <h3>3. Bank Jawaban Salah SSW</h3>
                <p>Review soal sektor <?= esc($sectorMeta['code']) ?> yang pernah salah beserta pembahasan dan latihan ulang.</p>
            </div>
        </a>

        <a class="jlpt-module-card" href="<?= site_url('ssw/' . $sector . '/simulasi') ?>">
            <div class="jlpt-module-top">
                <span class="jlpt-module-icon">練</span>
                <span class="badge-category">20 soal · 30 mnt</span>
            </div>
            <div>
                <h3>4. Simulasi Ujian SSW (Santai)</h3>
                <p>Latihan campuran 20 soal dinamis (API + Lokal) tanpa kamera/GPS untuk evaluasi mandiri.</p>
            </div>
        </a>

        <a class="jlpt-module-card official" href="<?= site_url('ssw/' . $sector . '/ujian') ?>">
            <div class="jlpt-module-top">
                <span class="jlpt-module-icon">試</span>
                <span class="romaji-pill">Proctored CBT · <?= esc($sectorMeta['total_minutes']) ?> mnt</span>
            </div>
            <div>
                <h3>5. Simulasi Standar Resmi (Proctored CBT Mock Exam)</h3>
                <p>Simulasi berformat CBT resmi dengan Kamera, GPS, Fullscreen, skor <?= $sector === 'jft_basic' ? '10–250' : '0–100' ?> &amp; Laporan Hasil A4.</p>
            </div>
        </a>
    </section>

    <section class="jlpt-item-card">
        <h2 style="margin-top:0;">Riwayat Simulasi &amp; Ujian SSW Terakhir</h2>
        <?php if ($recent === []): ?>
            <p style="color:var(--muted); margin:6px 0 0;">Belum ada riwayat ujian pada sektor ini. Mulai Simulasi atau Ujian Resmi di atas.</p>
        <?php else: ?>
            <div class="vocab-list">
                <?php foreach ($recent as $r): ?>
                    <div class="vocab-row" style="min-height:64px;">
                        <div>
                            <strong><?= esc($r['registration_no']) ?> (<?= esc(ucfirst($r['exam_mode'])) ?>)</strong>
                            <small><?= esc($r['created_at']) ?></small>
                        </div>
                        <div>
                            <span class="romaji"><?= esc($r['total_score']) ?> / <?= esc($r['max_score']) ?></span>
                            <?php if (str_contains((string) ($r['status'] ?? ''), 'DISKUALIFIKASI')): ?>
                                <span style="color:#C84337; font-weight:700;">DISKUALIFIKASI</span>
                            <?php else: ?>
                                <span><?= $r['is_passed'] ? 'LULUS (合格)' : 'BELUM LULUS' ?></span>
                            <?php endif; ?>
                        </div>
                        <a class="button secondary" href="<?= site_url('ssw/evaluasi/' . $r['id']) ?>">Lihat Hasil</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
