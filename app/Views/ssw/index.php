<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Persiapan &amp; Ujian SSW (Tokutei Ginou) — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css')?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?> ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'ssw', 'glyph' => '技']) ?>

<main class="shell module-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Specified Skilled Worker · 特定技能評価試験</p>
            <h1>Pusat Persiapan &amp; Ujian SSW</h1>
            <p>Pilih jalur <strong>JFT-Basic</strong> atau <strong>5 Sektor Keterampilan SSW</strong> untuk mempelajari glosarium lapangan, latihan per bagian, simulasi santai, hingga Simulasi Standar Resmi CBT.</p>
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
                <span class="romaji-pill"><?= esc($sectorMeta['passing_label']) ?></span>
            </div>
        </div>
        <a class="button primary" href="<?= site_url('ssw/' . $sector . '/ujian') ?>">Mulai Simulasi Standar Resmi</a>
    </section>

    <section class="jlpt-rules-banner" style="margin-top:16px;">
        <div>
            <p class="eyebrow">Daily Drill · 10 Soal · ~5 Menit</p>
            <strong>Latihan Harian <?= esc($sectorMeta['code']) ?> · Streak <?= esc($dailyStreak) ?> Hari Berturut-turut</strong>
            <?php if ($dailyLog !== null): ?>
                <p style="margin:6px 0 0;">Skor hari ini: <?= esc($dailyLog['score']) ?> / <?= esc($dailyLog['total_questions']) ?></p>
            <?php else: ?>
                <p style="margin:6px 0 0;">Soal campuran khusus sektor aktif, diacak untuk akun dan tanggal hari ini.</p>
            <?php endif; ?>
        </div>
        <?php if ((int) (session()->get('user_id') ?? 0) > 0): ?>
            <a class="button primary" href="<?= site_url('ssw/latihan-harian?sektor=' . $sector . ($dailyLog !== null ? '&ulang=1' : '')) ?>"><?= $dailyLog !== null ? 'Kerjakan Lagi' : 'Mulai Latihan Harian' ?></a>
        <?php else: ?>
            <a class="button primary" href="<?= site_url('login') ?>">Masuk untuk mulai</a>
        <?php endif; ?>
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

        <a class="jlpt-module-card" href="<?= site_url('ssw/bank-soal?sektor=' . $sector) ?>">
            <div class="jlpt-module-top">
                <span class="jlpt-module-icon">問</span>
                <span class="badge-category">Lokal + API</span>
            </div>
            <div>
                <h3>Bank Soal SSW</h3>
                <p>Filter JFT-Basic dan sektor FOOD, GAISHOKU, KAIGO, MANUF, serta AGRI.</p>
            </div>
        </a>

        <a class="jlpt-module-card" href="<?= site_url('ssw/' . $sector . '/simulasi') ?>">
            <div class="jlpt-module-top">
                <span class="jlpt-module-icon">練</span>
                <span class="badge-category">20 soal · <?= esc($sectorMeta['total_minutes']) ?> mnt</span>
            </div>
            <div>
                <h3>4. Simulasi Ujian SSW (Santai)</h3>
                <p>Latihan campuran 20 soal dinamis (API + Lokal) tanpa kamera/GPS untuk evaluasi mandiri.</p>
            </div>
        </a>

        <a class="jlpt-module-card official" href="<?= site_url('ssw/' . $sector . '/ujian') ?>">
            <div class="jlpt-module-top">
                <span class="jlpt-module-icon">試</span>
                <span class="romaji-pill">Proctored CBT · <?= esc($sectorMeta['total_minutes']) ?> mnt<?= !empty($sectorMeta['shared_timer']) ? ' (Shared Timer)' : ' (2 Komponen)' ?></span>
            </div>
            <div>
                <h3>5. Simulasi Standar Resmi (Proctored CBT Mock Exam)</h3>
                <?php if ($sector === 'jft_basic'): ?>
                    <p>Simulasi CBT Mock (60 mnt · 4 Bagian Shared Timer: Moji to Goi, Kaiwa to Hyougen, Choukai, Dokkai), bukan ujian negara; dengan Kamera, GPS, Fullscreen, skor 10–250 &amp; Laporan Hasil A4.</p>
                <?php elseif ($sector === 'kaigo'): ?>
                    <p>Simulasi CBT Mock 2 Komponen (Keterampilan Kaigo 60 mnt + Kaigo Nihongo 30 mnt; <?= esc($sectorMeta['passing_label']) ?>), bukan ujian negara; dengan Kamera, GPS, Fullscreen &amp; Laporan Hasil A4.</p>
                <?php else: ?>
                    <p>Simulasi CBT Mock (Total <?= esc($sectorMeta['total_minutes']) ?> mnt<?= !empty($sectorMeta['shared_timer']) ? ' Shared Timer' : ' dalam 2 komponen' ?>; <?= esc($sectorMeta['passing_label']) ?>), bukan ujian negara; dengan Kamera, GPS, Fullscreen &amp; Laporan Hasil A4.</p>
                <?php endif; ?>
            </div>
        </a>
    </section>

    <section class="jlpt-item-card">
        <p class="eyebrow">Video Referensi JLPT &amp; SSW</p>
        <div class="jlpt-module-grid">
            <?php foreach ($learningVideos as $video): ?>
                <article class="jlpt-module-card">
                    <div style="aspect-ratio:16/9; overflow:hidden; border-radius:12px;">
                        <iframe src="https://www.youtube-nocookie.com/embed/<?= esc($video['id']) ?>?playsinline=1" title="<?= esc($video['title']) ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="width:100%;height:100%;border:0;"></iframe>
                    </div>
                    <h3><?= esc($video['title']) ?></h3>
                    <p><?= esc($video['channel']) ?> · <?= esc($video['duration']) ?></p>
                    <p><?= esc($video['summary']) ?></p>
                    <?php if ((int) (session()->get('user_id') ?? 0) > 0 && !$video['watched']): ?>
                        <form method="post" action="<?= site_url('video-history/mark') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="video_id" value="<?= esc($video['id']) ?>">
                            <input type="hidden" name="context" value="ssw">
                            <input type="hidden" name="return_to" value="ssw?sektor=<?= esc($sector) ?>">
                            <button class="button secondary" type="submit">Sudah Ditonton</button>
                        </form>
                    <?php elseif (!empty($video['watched'])): ?><span class="romaji-pill">Sudah Ditonton</span><?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="jlpt-item-card">
        <h2 style="margin-top:0;">Riwayat Simulasi &amp; Ujian SSW Terakhir</h2>
        <?php if ($recent === []): ?>
            <p style="color:var(--muted); margin:6px 0 0;">Belum ada riwayat ujian pada sektor ini. Mulai Simulasi Santai atau Simulasi Standar Resmi di atas.</p>
        <?php else: ?>
            <div class="vocab-list">
                <?php foreach ($recent as $r): ?>
                    <div class="vocab-row" style="min-height:64px;">
                        <div>
                            <strong><?= esc($r['registration_no']) ?> (<?= ($r['exam_mode'] ?? '') === 'resmi' ? 'Simulasi Standar Resmi' : 'Simulasi Santai' ?>)</strong>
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
