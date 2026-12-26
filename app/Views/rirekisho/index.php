<?php
$activeId = (int) ($draft['id'] ?? 0);
$documents = $documents ?? [];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rirekisho Builder (CV Jepang JIS) — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261226' ?>">
    <style>
        .rk-history-grid { display: grid; gap: 10px; }
        .rk-history-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding: 12px 14px; border: 1px solid var(--line); border-radius: 10px; background: #FAF8F5; }
        .rk-history-row.active { border-color: var(--red); background: #fff7f6; }
        .rk-input-with-btn { display: flex; gap: 8px; align-items: center; }
        .rk-input-with-btn input, .rk-input-with-btn textarea { flex: 1; }
        .rk-tr-btn { min-height: 36px; padding: 6px 12px; font-size: 0.78rem; white-space: nowrap; flex-shrink: 0; }
        .rk-tr-box { display: grid; gap: 10px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 12px; padding: 16px; margin-bottom: 18px; }
    </style>
</head>
<body>
<?= view('partials/navbar', ['active' => 'rirekisho', 'glyph' => '履']) ?>

<main class="shell module-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Dokumen Persiapan Kerja Jepang</p>
            <h1>Rirekisho Builder (履歴書)</h1>
            <p>Kelola beberapa versi CV standar resmi JIS Jepang lengkap dengan foto 3×4 cm, terjemahan otomatis ID → JP, dan cetak PDF presisi.</p>
        </div>
        <div class="hero-actions rk-mobile-actions" style="margin-top:0;">
            <a class="button secondary" href="<?= site_url('rirekisho?new=1') ?>">+ Buat Rirekisho Baru</a>
            <?php if ($activeId > 0): ?>
                <a class="button primary" href="<?= site_url('rirekisho/preview/' . $activeId) ?>">Pratinjau &amp; Cetak JIS</a>
            <?php endif; ?>
        </div>
    </section>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="mistake-good" style="margin-bottom:16px;"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="mistake-bad" style="margin-bottom:16px;"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <!-- RIWAYAT DOKUMEN RIREKISHO SAYA -->
    <section class="jlpt-item-card" style="margin-bottom:18px;">
        <div class="vocab-head" style="justify-content:space-between; margin-bottom:10px;">
            <h2 style="margin:0;">Riwayat Dokumen Rirekisho Saya (<?= count($documents) ?>)</h2>
            <a class="button secondary" href="<?= site_url('rirekisho?new=1') ?>">+ Dokumen Baru</a>
        </div>
        <?php if ($documents === []): ?>
            <p style="margin:0; color:var(--muted);">Belum ada dokumen Rirekisho tersimpan. Isi formulir di bawah lalu klik Simpan.</p>
        <?php else: ?>
            <div class="rk-history-grid">
                <?php foreach ($documents as $doc): ?>
                    <div class="rk-history-row <?= ((int) $doc['id'] === $activeId && empty($isNew)) ? 'active' : '' ?>">
                        <div>
                            <strong><?= esc($doc['judul_dokumen'] ?: 'Rirekisho Utama') ?></strong>
                            <small style="display:block; color:var(--muted);">
                                <?= esc($doc['nama_kanji'] ?: '-') ?> · Diperbarui: <?= esc($doc['updated_at'] ?: '-') ?>
                            </small>
                        </div>
                        <div style="display:flex; gap:8px; flex-wrap:wrap;">
                            <a class="button secondary" style="min-height:36px; padding:6px 12px;" href="<?= site_url('rirekisho?edit=' . $doc['id']) ?>">Edit</a>
                            <a class="button primary" style="min-height:36px; padding:6px 12px;" href="<?= site_url('rirekisho/preview/' . $doc['id']) ?>">Pratinjau &amp; Cetak PDF</a>
                            <form method="post" action="<?= site_url('rirekisho/delete/' . $doc['id']) ?>" onsubmit="return confirm('Hapus dokumen Rirekisho ini secara permanen?');" style="margin:0;">
                                <?= csrf_field() ?>
                                <button type="submit" class="button secondary" style="min-height:36px; padding:6px 12px; color:#b42318;">Hapus</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- ASISTEN TERJEMAH CEPAT (ID -> JP) -->
    <section class="rk-tr-box" aria-label="Asisten Terjemah Cepat Indonesia ke Jepang">
        <div class="vocab-head" style="justify-content:space-between;">
            <strong>Asisten Terjemah Cepat (Indonesia → Jepang Bisnis / Katakana)</strong>
            <span class="badge-category">ID → JP</span>
        </div>
        <div class="rk-input-with-btn" style="flex-wrap:wrap;">
            <input type="text" id="quickTrInput" class="vocab-search" placeholder="Ketik kalimat/frasa bahasa Indonesia (misal: Saya bekerja sebagai operator produksi selama 2 tahun)">
            <button type="button" class="button primary rk-tr-btn" id="quickTrBtn">Terjemahkan ID → JP</button>
            <button type="button" class="button secondary rk-tr-btn" id="quickKataBtn">→ Katakana</button>
        </div>
        <div id="quickTrResultWrap" style="display:none; gap:8px; align-items:center; flex-wrap:wrap;">
            <input type="text" id="quickTrOutput" class="vocab-search" readonly style="background:#fff; font-weight:700;">
            <button type="button" class="button secondary rk-tr-btn" id="quickCopyBtn">Salin Hasil</button>
            <button type="button" class="button secondary rk-tr-btn" id="quickInsertShibouBtn">Sisipkan ke Motivasi</button>
        </div>
    </section>

    <form id="rirekishoForm" method="post" action="<?= site_url('rirekisho/save') ?>" enctype="multipart/form-data" style="display:grid; gap:18px;">
        <?= csrf_field() ?>
        <input type="hidden" name="rirekisho_id" value="<?= esc($activeId) ?>">
        <input type="hidden" name="action_mode" id="rkActionMode" value="save">

        <!-- 1. BIODATA & KONTAK -->
        <section class="jlpt-item-card">
            <h2 style="margin-top:0;">1. Identitas Dokumen &amp; Biodata (基本情報)</h2>
            <div class="rirekisho-form-grid">
                <label style="grid-column:1 / -1;">Judul Dokumen / Target Perusahaan
                    <input type="text" name="judul_dokumen" required class="vocab-search" value="<?= esc($draft['judul_dokumen'] ?? 'Rirekisho Utama') ?>" placeholder="Contoh: Rirekisho - PT Sakura Tech">
                </label>

                <label>Nama Lengkap (氏名)
                    <div class="rk-input-with-btn">
                        <input type="text" name="nama_kanji" id="rkNama" required class="vocab-search" value="<?= esc($draft['nama_kanji'] ?? '') ?>" placeholder="Contoh: Ihsan Pratama">
                        <button type="button" class="button secondary rk-tr-btn" onclick="convertToKatakana('rkNama', 'rkNamaFuri', this)">→ Katakana</button>
                    </div>
                </label>
                <label>Furigana Katakana (フリガナ)
                    <input type="text" name="nama_furigana" id="rkNamaFuri" class="vocab-search" value="<?= esc($draft['nama_furigana'] ?? '') ?>" placeholder="Contoh: イフサン プラタマ">
                </label>
                <label>Tanggal Lahir (生年月日) <span id="rkAgeBadge" class="romaji-pill" style="margin-left:6px;"></span>
                    <input type="date" name="tanggal_lahir" id="rkDob" class="vocab-search" value="<?= esc($draft['tanggal_lahir'] ?? '') ?>">
                </label>
                <label>Jenis Kelamin (性別)
                    <select name="jenis_kelamin" class="vocab-search">
                        <option value="Laki-laki" <?= ($draft['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki (男)</option>
                        <option value="Perempuan" <?= ($draft['jenis_kelamin'] ?? '') === 'Perempuan' ? 'selected' : '' ?>>Perempuan (女)</option>
                    </select>
                </label>
                <label>Kewarganegaraan (国籍)
                    <input type="text" name="kewarganegaraan" class="vocab-search" value="<?= esc($draft['kewarganegaraan'] ?? 'Indonesia') ?>">
                </label>
                <label>Kode Pos (郵便番号)
                    <input type="text" name="kode_pos" class="vocab-search" value="<?= esc($draft['kode_pos'] ?? '') ?>" placeholder="Contoh: 12345">
                </label>
                <label style="grid-column:1 / -1;">Alamat Lengkap (現住所)
                    <div class="rk-input-with-btn">
                        <input type="text" name="alamat" id="rkAlamat" class="vocab-search" value="<?= esc($draft['alamat'] ?? '') ?>" placeholder="Alamat lengkap sesuai KTP / domisili">
                        <button type="button" class="button secondary rk-tr-btn" onclick="translateField('rkAlamat', 'rkAlamat', this)">ID → JP</button>
                    </div>
                </label>
                <label style="grid-column:1 / -1;">Furigana Alamat (住所フリガナ)
                    <div class="rk-input-with-btn">
                        <input type="text" name="alamat_furigana" id="rkAlamatFuri" class="vocab-search" value="<?= esc($draft['alamat_furigana'] ?? '') ?>" placeholder="Contoh: ジャカルタ シ...">
                        <button type="button" class="button secondary rk-tr-btn" onclick="convertToKatakana('rkAlamat', 'rkAlamatFuri', this)">→ Katakana</button>
                    </div>
                </label>
                <label>Nomor Telepon (電話番号)
                    <input type="text" name="telepon" class="vocab-search" value="<?= esc($draft['telepon'] ?? '') ?>" placeholder="+62 812-xxxx-xxxx">
                </label>
                <label>Email
                    <input type="email" name="email" class="vocab-search" value="<?= esc($draft['email'] ?? '') ?>">
                </label>
                <label>Status Visa / Rencana Visa
                    <input type="text" name="status_visa" class="vocab-search" value="<?= esc($draft['status_visa'] ?? '') ?>" placeholder="Tokutei Ginou / Gijinkoku / Magang">
                </label>
                <label>Sertifikat JLPT / Bahasa
                    <input type="text" name="sertifikat_jlpt" class="vocab-search" value="<?= esc($draft['sertifikat_jlpt'] ?? '') ?>" placeholder="JLPT N4 / JFT-Basic A2">
                </label>
                <label style="grid-column:1 / -1;">Pasfoto Formal 3×4 cm (JPG/PNG/WEBP, maks 2MB)
                    <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" class="vocab-search">
                    <?php if (!empty($draft['foto_url'])): ?>
                        <img src="<?= base_url($draft['foto_url']) ?>" alt="Pasfoto" style="width:75px; height:100px; object-fit:cover; border:1px solid var(--line); border-radius:6px; margin-top:8px;">
                    <?php endif; ?>
                </label>
            </div>
        </section>

        <!-- 2. RIWAYAT PENDIDIKAN (学歴) -->
        <section class="jlpt-item-card">
            <div class="vocab-head" style="justify-content:space-between;">
                <h2 style="margin:0;">2. Riwayat Pendidikan (学歴 / Gakureki)</h2>
                <button type="button" class="button secondary add-rk-row" data-target="eduRows" data-prefix="edu">+ Tambah Pendidikan</button>
            </div>
            <div id="eduRows" class="rk-dynamic-list">
                <?php $eduList = !empty($draft['pendidikan_list']) ? $draft['pendidikan_list'] : [['tahun' => '', 'bulan' => '', 'nama' => '', 'status' => 'Lulus (卒業)']]; ?>
                <?php foreach ($eduList as $row): ?>
                    <div class="rk-row">
                        <input type="text" name="edu_tahun[]" class="vocab-search" placeholder="Tahun (2020)" value="<?= esc($row['tahun'] ?? '') ?>">
                        <input type="text" name="edu_bulan[]" class="vocab-search" placeholder="Bulan (07)" value="<?= esc($row['bulan'] ?? '') ?>">
                        <div class="rk-input-with-btn">
                            <input type="text" name="edu_nama[]" class="vocab-search rk-row-name" placeholder="Nama Sekolah / Jurusan" value="<?= esc($row['nama'] ?? '') ?>">
                            <button type="button" class="button secondary rk-tr-btn" onclick="translateRowInput(this)">ID → JP</button>
                        </div>
                        <input type="text" name="edu_status[]" class="vocab-search" placeholder="Status (入学 / 卒業)" value="<?= esc($row['status'] ?? '') ?>">
                        <button type="button" class="button secondary remove-rk-row" style="min-height:38px;">✕</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- 3. RIWAYAT PEKERJAAN (職歴) -->
        <section class="jlpt-item-card">
            <div class="vocab-head" style="justify-content:space-between;">
                <h2 style="margin:0;">3. Riwayat Pekerjaan &amp; Magang (職歴 / Shokureki)</h2>
                <button type="button" class="button secondary add-rk-row" data-target="workRows" data-prefix="work">+ Tambah Pekerjaan</button>
            </div>
            <div id="workRows" class="rk-dynamic-list">
                <?php $workList = !empty($draft['pekerjaan_list']) ? $draft['pekerjaan_list'] : [['tahun' => '', 'bulan' => '', 'nama' => '', 'status' => 'Bergabung (入社)']]; ?>
                <?php foreach ($workList as $row): ?>
                    <div class="rk-row">
                        <input type="text" name="work_tahun[]" class="vocab-search" placeholder="Tahun (2022)" value="<?= esc($row['tahun'] ?? '') ?>">
                        <input type="text" name="work_bulan[]" class="vocab-search" placeholder="Bulan (01)" value="<?= esc($row['bulan'] ?? '') ?>">
                        <div class="rk-input-with-btn">
                            <input type="text" name="work_nama[]" class="vocab-search rk-row-name" placeholder="Nama Perusahaan &amp; Posisi" value="<?= esc($row['nama'] ?? '') ?>">
                            <button type="button" class="button secondary rk-tr-btn" onclick="translateRowInput(this)">ID → JP</button>
                        </div>
                        <input type="text" name="work_status[]" class="vocab-search" placeholder="Status (入社 / 現在に至る)" value="<?= esc($row['status'] ?? '') ?>">
                        <button type="button" class="button secondary remove-rk-row" style="min-height:38px;">✕</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- 4. LISENSI & SERTIFIKASI (免許・資格) -->
        <section class="jlpt-item-card">
            <div class="vocab-head" style="justify-content:space-between;">
                <h2 style="margin:0;">4. Lisensi &amp; Sertifikasi (免許・資格)</h2>
                <button type="button" class="button secondary add-rk-row" data-target="licRows" data-prefix="lic">+ Tambah Sertifikat</button>
            </div>
            <div id="licRows" class="rk-dynamic-list">
                <?php $licList = !empty($draft['lisensi_list']) ? $draft['lisensi_list'] : [['tahun' => '', 'bulan' => '', 'nama' => '', 'status' => 'Lulus (合格)']]; ?>
                <?php foreach ($licList as $row): ?>
                    <div class="rk-row">
                        <input type="text" name="lic_tahun[]" class="vocab-search" placeholder="Tahun (2024)" value="<?= esc($row['tahun'] ?? '') ?>">
                        <input type="text" name="lic_bulan[]" class="vocab-search" placeholder="Bulan (12)" value="<?= esc($row['bulan'] ?? '') ?>">
                        <div class="rk-input-with-btn">
                            <input type="text" name="lic_nama[]" class="vocab-search rk-row-name" placeholder="Nama Sertifikat (JLPT N4 / SIM A / BNSP)" value="<?= esc($row['nama'] ?? '') ?>">
                            <button type="button" class="button secondary rk-tr-btn" onclick="translateRowInput(this)">ID → JP</button>
                        </div>
                        <input type="text" name="lic_status[]" class="vocab-search" placeholder="Status (合格 / 取得)" value="<?= esc($row['status'] ?? '') ?>">
                        <button type="button" class="button secondary remove-rk-row" style="min-height:38px;">✕</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- 5. MOTIVASI & TEMPLATE FRASA JEPANG -->
        <section class="jlpt-item-card">
            <h2 style="margin-top:0;">5. Motivasi Melamar (志望動機), Keahlian (特技), &amp; Harapan</h2>
            <div class="vocab-head" style="margin-bottom:10px;">
                <strong style="font-size:.86rem; color:var(--muted);">Sisipkan Template Frasa Jepang:</strong>
                <button type="button" class="filter-button rk-tpl-btn" data-tpl="it">IT / Software</button>
                <button type="button" class="filter-button rk-tpl-btn" data-tpl="hotel">Perhotelan / Restoran</button>
                <button type="button" class="filter-button rk-tpl-btn" data-tpl="manufaktur">Manufaktur / Tokutei Ginou</button>
            </div>

            <div style="display:grid; gap:12px;">
                <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                    <span style="display:flex; justify-content:space-between; align-items:center;">
                        <span>Motivasi Melamar (志望動機)</span>
                        <button type="button" class="button secondary rk-tr-btn" onclick="translateField('rkShibou', 'rkShibou', this)">Terjemahkan ID → JP</button>
                    </span>
                    <textarea name="shibou_douki" id="rkShibou" rows="4" class="analyzer-textarea" style="font-size:1rem;"><?= esc($draft['shibou_douki'] ?? '') ?></textarea>
                </label>
                <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                    <span style="display:flex; justify-content:space-between; align-items:center;">
                        <span>Keahlian &amp; Promosi Diri (特技・自己PR)</span>
                        <button type="button" class="button secondary rk-tr-btn" onclick="translateField('rkTokugi', 'rkTokugi', this)">Terjemahkan ID → JP</button>
                    </span>
                    <textarea name="tokugi" id="rkTokugi" rows="3" class="analyzer-textarea" style="font-size:1rem;"><?= esc($draft['tokugi'] ?? '') ?></textarea>
                </label>
                <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                    <span style="display:flex; justify-content:space-between; align-items:center;">
                        <span>Permintaan Khusus (本人希望記入欄)</span>
                        <button type="button" class="button secondary rk-tr-btn" onclick="translateField('rkPermintaan', 'rkPermintaan', this)">Terjemahkan ID → JP</button>
                    </span>
                    <textarea name="permintaan_khusus" id="rkPermintaan" rows="2" class="analyzer-textarea" style="font-size:1rem;"><?= esc($draft['permintaan_khusus'] ?? '貴社の規定に従います。') ?></textarea>
                </label>
            </div>
        </section>

        <div class="hero-actions rk-mobile-actions" style="margin-top:0;">
            <button type="submit" class="button primary" onclick="document.getElementById('rkActionMode').value='save'">Simpan Rirekisho</button>
            <button type="submit" class="button secondary" onclick="document.getElementById('rkActionMode').value='preview'">Simpan &amp; Pratinjau Cetak JIS</button>
        </div>
    </form>

    <!-- 6. GENERATOR SHOKUMU KEIREKISHO & JIKOSHOUKAI BUILDER -->
    <section class="jlpt-item-card" style="margin-top:22px;" id="keirekishoBuilder">
        <p class="eyebrow">Pelengkap Lamaran Kerja Jepang</p>
        <h2 style="margin-top:0;">Generator Shokumu Keirekisho &amp; Jikoshoukai 1 Menit</h2>
        <p style="color:var(--muted); margin-top:0;">Isi ringkasan singkat di bawah untuk membuat draf <strong>Shokumu Keirekisho (職務経歴書)</strong> serta teks perkenalan diri (<strong>Jikoshoukai</strong>) versi <em>Desu/Masu</em> dan <em>Keigo</em>.</p>

        <div class="rirekisho-form-grid">
            <label>Nama Lengkap <input type="text" id="skNama" class="vocab-search" value="<?= esc($draft['nama_kanji'] ?? (session()->get('user_name') ?? '')) ?>" placeholder="Contoh: Budi Santoso"></label>
            <label>Pendidikan / Jurusan <input type="text" id="skPendidikan" class="vocab-search" placeholder="Contoh: SMK Teknik Mesin / S1 Teknik Informatika"></label>
            <label>Pengalaman Kerja / Magang <input type="text" id="skPengalaman" class="vocab-search" placeholder="Contoh: 2 tahun operator produksi / magang manufaktur"></label>
            <label>Skill / Sertifikasi <input type="text" id="skSkill" class="vocab-search" placeholder="Contoh: JLPT N4, SSW Pengolahan Makanan"></label>
            <label>Target Bidang Kerja <input type="text" id="skTarget" class="vocab-search" placeholder="Contoh: Industri Pengolahan Makanan / Manufaktur"></label>
        </div>

        <div style="margin-top:12px;">
            <button type="button" class="button primary" id="btnGenKeirekisho">✨ Generate Shokumu Keirekisho &amp; Jikoshoukai</button>
        </div>

        <div id="skOutputWrap" hidden style="display:grid; gap:14px; margin-top:16px;">
            <div style="border:1px solid var(--line); border-radius:12px; padding:14px; background:#fbfcfa;">
                <div class="vocab-head" style="justify-content:space-between; margin-bottom:6px;">
                    <strong>1. Draf Shokumu Keirekisho (職務経歴書)</strong>
                    <button type="button" class="button secondary sk-copy-btn" data-copy-target="skOutShokumu" style="min-height:34px; padding:4px 10px; font-size:.8rem;">Salin Teks</button>
                </div>
                <textarea id="skOutShokumu" rows="7" class="analyzer-textarea" style="font-size:.92rem;"></textarea>
            </div>
            <div style="border:1px solid var(--line); border-radius:12px; padding:14px; background:#fbfcfa;">
                <div class="vocab-head" style="justify-content:space-between; margin-bottom:6px;">
                    <strong>2. Jikoshoukai 1 Menit (Versi Desu / Masu)</strong>
                    <button type="button" class="button secondary sk-copy-btn" data-copy-target="skOutDesu" style="min-height:34px; padding:4px 10px; font-size:.8rem;">Salin Teks</button>
                </div>
                <textarea id="skOutDesu" rows="4" class="analyzer-textarea" style="font-size:.92rem;"></textarea>
            </div>
            <div style="border:1px solid var(--line); border-radius:12px; padding:14px; background:#fbfcfa;">
                <div class="vocab-head" style="justify-content:space-between; margin-bottom:6px;">
                    <strong>3. Jikoshoukai 1 Menit (Versi Keigo Formal)</strong>
                    <button type="button" class="button secondary sk-copy-btn" data-copy-target="skOutKeigo" style="min-height:34px; padding:4px 10px; font-size:.8rem;">Salin Teks</button>
                </div>
                <textarea id="skOutKeigo" rows="4" class="analyzer-textarea" style="font-size:.92rem;"></textarea>
            </div>
        </div>
    </section>
</main>

<script>
let skCsrfHash = <?= json_encode(csrf_hash()) ?>;
document.getElementById('btnGenKeirekisho')?.addEventListener('click', () => {
    const btn = document.getElementById('btnGenKeirekisho');
    const nama = document.getElementById('skNama').value.trim();
    if (!nama) { alert('Isi nama terlebih dahulu.'); return; }
    btn.disabled = true;
    btn.textContent = 'Membuat draf...';
    fetch(<?= json_encode(site_url('rirekisho/generate-keirekisho')) ?>, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': skCsrfHash,
        },
        body: JSON.stringify({
            nama,
            pendidikan: document.getElementById('skPendidikan').value.trim() || 'Sekolah Menengah / Universitas',
            pengalaman: document.getElementById('skPengalaman').value.trim() || 'Proyek & pelatihan praktis',
            skill: document.getElementById('skSkill').value.trim() || 'JLPT N4 / Dasar Bahasa Jepang',
            target: document.getElementById('skTarget').value.trim() || 'Perusahaan Jepang',
        }),
    })
    .then(async (r) => {
        const res = await r.json().catch(() => ({}));
        if (res && res.csrfHash) skCsrfHash = res.csrfHash;
        if (!r.ok) {
            alert(res.message || 'Gagal membuat draf.');
            return;
        }
        if (res && res.ok) {
            document.getElementById('skOutputWrap').hidden = false;
            document.getElementById('skOutShokumu').value = res.shokumu || '';
            document.getElementById('skOutDesu').value = res.desu_masu || '';
            document.getElementById('skOutKeigo').value = res.keigo || '';
        }
    })
    .finally(() => {
        btn.disabled = false;
        btn.textContent = '✨ Generate Shokumu Keirekisho & Jikoshoukai';
    });
});

document.querySelectorAll('.sk-copy-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
        const el = document.getElementById(btn.dataset.copyTarget);
        if (!el) return;
        navigator.clipboard?.writeText(el.value);
        const orig = btn.textContent;
        btn.textContent = '✓ Tersalin!';
        setTimeout(() => { btn.textContent = orig; }, 1500);
    });
});
</script>

<script>
const TR_URL = <?= json_encode(site_url('rirekisho/translate')) ?>;

async function callTranslateApi(text, mode) {
    const res = await fetch(TR_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ text, mode }),
    });
    return res.json();
}

window.translateField = async function (sourceId, targetId, btn) {
    const src = document.getElementById(sourceId);
    const dst = document.getElementById(targetId);
    if (!src || !dst || !src.value.trim()) return;
    const orig = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Menerjemahkan...';
    try {
        const json = await callTranslateApi(src.value.trim(), 'translate');
        if (json.ok && json.translated) {
            dst.value = json.translated;
        }
    } finally {
        btn.disabled = false;
        btn.textContent = orig;
    }
};

window.convertToKatakana = async function (sourceId, targetId, btn) {
    const src = document.getElementById(sourceId);
    const dst = document.getElementById(targetId);
    if (!src || !dst || !src.value.trim()) return;
    const orig = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Konversi...';
    try {
        const json = await callTranslateApi(src.value.trim(), 'katakana');
        if (json.ok && json.translated) {
            dst.value = json.translated;
        }
    } finally {
        btn.disabled = false;
        btn.textContent = orig;
    }
};

window.translateRowInput = async function (btn) {
    const wrap = btn.closest('.rk-input-with-btn');
    const input = wrap ? wrap.querySelector('input') : null;
    if (!input || !input.value.trim()) return;
    const orig = btn.textContent;
    btn.disabled = true;
    btn.textContent = '...';
    try {
        const json = await callTranslateApi(input.value.trim(), 'translate');
        if (json.ok && json.translated) {
            input.value = json.translated;
        }
    } finally {
        btn.disabled = false;
        btn.textContent = orig;
    }
};

(function () {
    const qIn = document.getElementById('quickTrInput');
    const qOut = document.getElementById('quickTrOutput');
    const qWrap = document.getElementById('quickTrResultWrap');

    async function runQuick(mode, btn) {
        if (!qIn.value.trim()) return;
        const orig = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Memproses...';
        try {
            const json = await callTranslateApi(qIn.value.trim(), mode);
            if (json.ok) {
                qOut.value = json.translated || '';
                qWrap.style.display = 'flex';
            }
        } finally {
            btn.disabled = false;
            btn.textContent = orig;
        }
    }

    document.getElementById('quickTrBtn')?.addEventListener('click', function () { runQuick('translate', this); });
    document.getElementById('quickKataBtn')?.addEventListener('click', function () { runQuick('katakana', this); });
    document.getElementById('quickCopyBtn')?.addEventListener('click', () => {
        if (qOut.value) {
            navigator.clipboard?.writeText(qOut.value);
        }
    });
    document.getElementById('quickInsertShibouBtn')?.addEventListener('click', () => {
        const sh = document.getElementById('rkShibou');
        if (sh && qOut.value) {
            sh.value = (sh.value ? sh.value + '\n' : '') + qOut.value;
        }
    });

    const dob = document.getElementById('rkDob');
    const ageBadge = document.getElementById('rkAgeBadge');
    const calcAge = () => {
        if (!dob || !dob.value || !ageBadge) return;
        const birth = new Date(dob.value);
        const now = new Date();
        let age = now.getFullYear() - birth.getFullYear();
        const m = now.getMonth() - birth.getMonth();
        if (m < 0 || (m === 0 && now.getDate() < birth.getDate())) age--;
        ageBadge.textContent = age > 0 ? `Usia: ${age} thn` : '';
    };
    dob?.addEventListener('change', calcAge);
    calcAge();

    document.querySelectorAll('.add-rk-row').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.dataset.target);
            const p = btn.dataset.prefix;
            if (!target || !p) return;
            const row = document.createElement('div');
            row.className = 'rk-row';
            row.innerHTML = `
                <input type="text" name="${p}_tahun[]" class="vocab-search" placeholder="Tahun">
                <input type="text" name="${p}_bulan[]" class="vocab-search" placeholder="Bulan">
                <div class="rk-input-with-btn">
                    <input type="text" name="${p}_nama[]" class="vocab-search rk-row-name" placeholder="Nama Institusi / Perusahaan / Sertifikat">
                    <button type="button" class="button secondary rk-tr-btn" onclick="translateRowInput(this)">ID → JP</button>
                </div>
                <input type="text" name="${p}_status[]" class="vocab-search" placeholder="Status">
                <button type="button" class="button secondary remove-rk-row" style="min-height:38px;">✕</button>
            `;
            target.appendChild(row);
        });
    });

    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-rk-row')) {
            const list = e.target.closest('.rk-dynamic-list');
            if (list && list.querySelectorAll('.rk-row').length > 1) {
                e.target.closest('.rk-row')?.remove();
            }
        }
    });

    const templates = {
        it: {
            shibou: '貴社の先進的なシステム開発とグローバルなチーム環境に強く惹かれ、応募いたしました。これまでのWeb開発経験と日本語力を活かし、品質の高いプロダクト開発に貢献したいと考えております。',
            tokugi: '私の強みは課題解決力と粘り強さです。PHPやJavaScriptを用いた開発が得意で、チームでの円滑な報連相を心がけております。',
        },
        hotel: {
            shibou: '日本の「おもてなし」の心に深く感銘を受け、貴社でお客様に最高のおもてなしを提供したいと考え志望いたしました。笑顔と丁寧な接客で、国内外のお客様に安心をお届けします。',
            tokugi: '語学力（インドネシア語・日本語・英語）と明るいコミュニケーション力が強みです。忙しい時間帯でも落ち着いて正確に対応できます。',
        },
        manufaktur: {
            shibou: '日本の高い製造技術と徹底した安全管理（5S）を現場で学び、長く貢献したいと考え志望いたしました。体力には自信があり、正確な作業とチームワークを大切にしております。',
            tokugi: '工場での品質管理・生産ラインの経験があり、安全第一でルールを厳守して作業に取り組むことができます。',
        },
    };

    document.querySelectorAll('.rk-tpl-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const tpl = templates[btn.dataset.tpl];
            if (!tpl) return;
            document.getElementById('rkShibou').value = tpl.shibou;
            document.getElementById('rkTokugi').value = tpl.tokugi;
        });
    });
}());
</script>
</body>
</html>
