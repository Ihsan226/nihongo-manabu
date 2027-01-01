<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Peluang Kerja Jepang &amp; Job Matcher — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css')?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20270101' ?> ?>">
    <style>
        .loker-profile-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px; margin-bottom: 20px; }
        .loker-profile-card { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 14px 16px; }
        .loker-profile-card small { display: block; color: var(--muted); font-size: 0.78rem; margin-bottom: 4px; }
        .loker-profile-card strong { font-size: 1rem; color: var(--ink); }
        .loker-filter-bar { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 16px; margin-bottom: 20px; display: grid; gap: 12px; }
        .loker-filter-controls { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 10px; align-items: end; }
        .loker-job-grid { display: grid; gap: 14px; }
        .loker-job-card { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 18px 20px; display: grid; gap: 10px; }
        .loker-job-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; }
        .loker-match-pill { display: inline-flex; align-items: center; padding: 5px 12px; border-radius: 999px; font-size: 0.8rem; font-weight: 800; white-space: nowrap; }
        .loker-match-pill.high { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .loker-match-pill.mid { background: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
        .loker-match-pill.low { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
        .loker-meta-tags { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .loker-reasons { margin: 0; padding: 10px 14px; background: #FAF8F5; border-radius: 8px; border: 1px solid #ebe5dc; font-size: 0.85rem; list-style: none; display: grid; gap: 4px; }
        .loker-actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; justify-content: space-between; border-top: 1px solid #f1f5f9; padding-top: 12px; }
        .loker-modal-backdrop { position: fixed; inset: 0; z-index: 120; background: rgba(15, 23, 42, 0.65); display: none; align-items: center; justify-content: center; padding: 16px; }
        .loker-modal { background: #fff; border: 1px solid var(--line); border-radius: 14px; max-width: 640px; width: 100%; max-height: 90vh; overflow-y: auto; padding: 24px; display: grid; gap: 14px; }
        .loker-disclaimer { margin-top: 24px; padding: 14px 16px; border-radius: 10px; background: #f8fafc; border: 1px solid #cbd5e1; font-size: 0.84rem; color: #475569; }
    </style>
</head>
<body>
<?= view('partials/navbar', ['active' => 'loker', 'glyph' => '職']) ?>

<main class="shell module-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Informasi Karier &amp; Pencocokan Kompetensi · 日本の求人情報</p>
            <h1>Peluang Kerja Jepang (Job Matcher)</h1>
            <p>Bandingkan profil JLPT, SSW, dan Rirekisho Anda dengan peluang kerja di Jepang secara otomatis (media informasi &amp; kesiapan belajar, tanpa lamaran internal).</p>
        </div>
        <div class="hero-actions" style="margin-top:0;">
            <a class="button secondary" href="<?= site_url('loker/refresh') ?>">Perbarui Data</a>
            <a class="button primary" href="<?= site_url('loker?tersimpan=' . ($filters['tersimpan'] ? '0' : '1')) ?>">
                Tersimpan (<span id="savedCounter"><?= esc($savedCount) ?></span>)
            </a>
        </div>
    </section>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="mistake-good" style="margin-bottom:14px;"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <!-- RINGKASAN PROFIL KOMPETENSI PENGGUNA -->
    <section class="loker-profile-grid" aria-label="Profil Kompetensi Anda">
        <article class="loker-profile-card">
            <small>Kompetensi JLPT Anda</small>
            <strong><?= esc($profile['jlpt_level']) ?></strong>
            <small style="margin-top:4px; margin-bottom:0;">Target: <?= esc($profile['target_jlpt']) ?></small>
        </article>
        <article class="loker-profile-card">
            <small>Kompetensi SSW (Tokutei Ginou)</small>
            <?php
            $sswSectors = !empty($profile['ssw_passed_sectors'])
                ? (array) $profile['ssw_passed_sectors']
                : (!empty($profile['ssw_trained_sectors']) ? (array) $profile['ssw_trained_sectors'] : []);
            $sswIsTrainedOnly = empty($profile['ssw_passed_sectors']) && !empty($profile['ssw_trained_sectors']);
            ?>
            <?php if ($sswSectors !== []): ?>
                <div class="ssw-sector-pills">
                    <?php if ($sswIsTrainedOnly): ?>
                        <span class="ssw-sector-prefix">Latihan:</span>
                    <?php endif; ?>
                    <?php foreach ($sswSectors as $sec): ?>
                        <span class="ssw-sector-pill"><?= esc(ucwords(str_replace(['_', '-'], ' ', (string) $sec))) ?></span>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <strong>Belum Lulus Simulasi</strong>
            <?php endif; ?>
            <div>
                <a class="card-action-pill" href="<?= site_url('ssw') ?>">
                    <span>Tingkatkan skor SSW</span><?= ui_icon('arrow-right', 14) ?>
                </a>
            </div>
        </article>
        <article class="loker-profile-card">
            <small>Latar Belakang Rirekisho</small>
            <strong><?= esc($profile['rirekisho_summary']) ?></strong>
            <div>
                <a class="card-action-pill" href="<?= site_url('rirekisho') ?>">
                    <span>Kelola Rirekisho</span><?= ui_icon('arrow-right', 14) ?>
                </a>
            </div>
        </article>
    </section>

    <!-- FILTER & PENCARIAN -->
    <form class="loker-filter-bar" method="get" action="<?= site_url('loker') ?>">
        <div class="loker-filter-controls">
            <label>Jalur Peluang
                <select name="jalur" class="vocab-search">
                    <option value="all" <?= $filters['jalur'] === 'all' ? 'selected' : '' ?>>Semua Jalur (<?= esc($totalAll) ?>)</option>
                    <option value="best" <?= $filters['jalur'] === 'best' ? 'selected' : '' ?>>Paling Cocok Untuk Saya (≥60%)</option>
                    <option value="ssw" <?= $filters['jalur'] === 'ssw' ? 'selected' : '' ?>>Jalur SSW (Tokutei Ginou)</option>
                    <option value="engineer" <?= $filters['jalur'] === 'engineer' ? 'selected' : '' ?>>Jalur Engineer / Spesialis</option>
                </select>
            </label>
            <label>Syarat JLPT
                <select name="jlpt" class="vocab-search">
                    <option value="all" <?= $filters['jlpt'] === 'ALL' ? 'selected' : '' ?>>Semua Level</option>
                    <?php foreach (['N5', 'N4', 'N3', 'N2', 'N1'] as $lvl): ?>
                        <option value="<?= $lvl ?>" <?= $filters['jlpt'] === $lvl ? 'selected' : '' ?>><?= $lvl ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Wilayah Jepang
                <select name="wilayah" class="vocab-search">
                    <option value="all" <?= $filters['wilayah'] === 'all' ? 'selected' : '' ?>>Semua Wilayah</option>
                    <?php foreach (['Tokyo / Kanto', 'Ibaraki', 'Osaka / Kansai', 'Aichi / Chubu', 'Remote'] as $reg): ?>
                        <option value="<?= esc($reg) ?>" <?= $filters['wilayah'] === $reg ? 'selected' : '' ?>><?= esc($reg) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Cari Posisi / Perusahaan
                <input type="text" name="q" class="vocab-search" value="<?= esc($filters['q']) ?>" placeholder="Misal: CNC, Kaigo, PHP, Tokyo...">
            </label>
            <div style="display:flex; gap:8px;">
                <button type="submit" class="button primary" style="width:100%;">Terapkan</button>
                <a href="<?= site_url('loker') ?>" class="button secondary">Reset</a>
            </div>
        </div>
    </form>

    <!-- DAFTAR LOWONGAN (TERURUT DARI MATCH SCORE TERTINGGI) -->
    <?php if ($jobs === []): ?>
        <div class="jlpt-item-card">
            <p style="margin:0; color:var(--muted);">Tidak ada peluang kerja yang sesuai dengan filter saat ini.</p>
        </div>
    <?php else: ?>
        <section class="loker-job-grid" aria-label="Daftar Peluang Kerja Jepang">
            <?php foreach ($jobs as $idx => $job):
                $isSaved = in_array($job['job_key'], $savedKeys, true);
            ?>
                <article class="loker-job-card">
                    <div class="loker-job-head">
                        <div>
                            <h2 style="margin:0 0 4px; font-size:1.12rem;"><?= esc($job['title']) ?></h2>
                            <small style="color:var(--muted); font-size:0.88rem;">
                                <strong><?= esc($job['company']) ?></strong> · <?= esc($job['location']) ?>
                            </small>
                        </div>
                        <span class="loker-match-pill <?= esc($job['match_tier']) ?>"><?= esc($job['match_badge']) ?></span>
                    </div>

                    <div class="loker-meta-tags">
                        <span class="badge-category"><?= esc($job['visa_type']) ?></span>
                        <span class="romaji-pill">Syarat JLPT <?= esc($job['jlpt_required']) ?></span>
                        <span class="badge-category"><?= esc($job['salary']) ?></span>
                        <span class="badge-category" style="background:#eef2ff; color:#3730a3;"><?= esc($job['source_type']) ?></span>
                    </div>

                    <ul class="loker-reasons">
                        <?php foreach ($job['match_reasons'] as $rs): ?>
                            <li><?= esc($rs) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="loker-actions">
                        <div style="display:flex; gap:8px; flex-wrap:wrap;">
                            <button type="button" class="button secondary" onclick='openJobDetail(<?= json_encode($job, JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                Detail Peluang
                            </button>
                            <button type="button" class="button secondary save-job-btn <?= $isSaved ? 'active' : '' ?>"
                                data-key="<?= esc($job['job_key']) ?>"
                                onclick='toggleSaveJob(this, <?= json_encode($job, JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                <?= $isSaved ? 'Tersimpan' : 'Simpan' ?>
                            </button>
                        </div>
                        <a class="button primary" href="<?= esc($job['source_url']) ?>" target="_blank" rel="noopener noreferrer">
                            Kunjungi Sumber Resmi ↗
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <div class="loker-disclaimer">
        <strong>Catatan Informasi:</strong> Fitur Peluang Kerja Jepang ini adalah <strong>media informasi &amp; pencocokan kompetensi belajar</strong> di Nihongo Step. Tidak ada pengiriman lamaran internal; gunakan tombol <em>Kunjungi Sumber Resmi</em> untuk melihat informasi resmi pada portal terkait.
    </div>
</main>

<!-- MODAL DETAIL PELUANG KERJA -->
<div class="loker-modal-backdrop" id="lokerDetailBackdrop">
    <div class="loker-modal" role="dialog" aria-label="Detail Peluang Kerja">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px;">
            <div>
                <small id="mdSource" style="color:var(--muted); font-weight:700;"></small>
                <h2 id="mdTitle" style="margin:4px 0 0;"></h2>
                <small id="mdCompany" style="color:var(--muted);"></small>
            </div>
            <button type="button" class="button secondary" onclick="closeJobDetail()" style="min-height:36px; padding:4px 12px;">✕</button>
        </div>

        <div id="mdTags" class="loker-meta-tags"></div>
        <p id="mdDesc" style="margin:0; line-height:1.6; color:var(--ink);"></p>

        <div style="background:#FAF8F5; border:1px solid var(--line); border-radius:10px; padding:14px;">
            <strong style="display:block; margin-bottom:8px;">Daftar Periksa Kesiapan Anda</strong>
            <ul id="mdChecklist" style="margin:0; padding-left:18px; display:grid; gap:6px; font-size:0.9rem;"></ul>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:10px; flex-wrap:wrap;">
            <button type="button" class="button secondary" onclick="closeJobDetail()">Tutup</button>
            <a id="mdSourceLink" href="#" target="_blank" rel="noopener noreferrer" class="button primary">Lihat Sumber Lowongan ↗</a>
        </div>
    </div>
</div>

<script>
const SAVE_JOB_URL = <?= json_encode(site_url('loker/save')) ?>;

function openJobDetail(job) {
    document.getElementById('mdSource').textContent = `${job.source_type} · ${job.source_name}`;
    document.getElementById('mdTitle').textContent = job.title;
    document.getElementById('mdCompany').textContent = `${job.company} · ${job.location} · ${job.salary}`;
    document.getElementById('mdDesc').textContent = job.description;
    document.getElementById('mdSourceLink').href = job.source_url;

    const tagsEl = document.getElementById('mdTags');
    tagsEl.innerHTML = `
        <span class="badge-category">${job.visa_type}</span>
        <span class="romaji-pill">JLPT ${job.jlpt_required}</span>
        <span class="loker-match-pill ${job.match_tier}">${job.match_badge}</span>
    `;

    const cl = document.getElementById('mdChecklist');
    cl.innerHTML = '';
    (job.readiness_checklist || []).forEach((item) => {
        const li = document.createElement('li');
        li.textContent = (item.ok ? '[Siap] ' : '[Perlu Disiapkan] ') + item.label;
        li.style.color = item.ok ? '#166534' : '#9a3412';
        li.style.fontWeight = '600';
        cl.appendChild(li);
    });

    document.getElementById('lokerDetailBackdrop').style.display = 'flex';
}

function closeJobDetail() {
    document.getElementById('lokerDetailBackdrop').style.display = 'none';
}

document.getElementById('lokerDetailBackdrop')?.addEventListener('click', (e) => {
    if (e.target.id === 'lokerDetailBackdrop') closeJobDetail();
});

async function toggleSaveJob(btn, job) {
    btn.disabled = true;
    try {
        const res = await fetch(SAVE_JOB_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ job_key: job.job_key, job: job }),
        });
        const json = await res.json();
        if (res.status === 401) {
            alert(json.message || 'Silakan login terlebih dahulu.');
            return;
        }
        if (json.ok) {
            btn.textContent = json.saved ? 'Tersimpan' : 'Simpan';
            btn.classList.toggle('active', Boolean(json.saved));
            const counter = document.getElementById('savedCounter');
            if (counter) counter.textContent = String(json.savedCount ?? 0);
        }
    } finally {
        btn.disabled = false;
    }
}
</script>
</body>
</html>
