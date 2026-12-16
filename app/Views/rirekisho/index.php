<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rirekisho Builder (CV Jepang JIS) — Nihongo Manabu</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'rirekisho', 'glyph' => '履']) ?>

<main class="shell module-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Dokumen Persiapan Kerja Jepang</p>
            <h1>Rirekisho Builder (履歴書)</h1>
            <p>Susun CV standar resmi JIS Jepang lengkap dengan foto 3×4 cm, Gakureki, Shokureki, Lisensi, dan cetak langsung ke PDF.</p>
        </div>
        <div class="hero-actions rk-mobile-actions" style="margin-top:0;">
            <a class="button secondary" href="<?= site_url('rirekisho/preview') ?>">Pratinjau &amp; Cetak JIS</a>
        </div>
    </section>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="mistake-good" style="margin-bottom:16px;"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="mistake-bad" style="margin-bottom:16px;"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('rirekisho/save') ?>" enctype="multipart/form-data" style="display:grid; gap:18px;">
        <?= csrf_field() ?>

        <!-- 1. BIODATA & KONTAK -->
        <section class="jlpt-item-card">
            <h2 style="margin-top:0;">1. Biodata &amp; Kontak (基本情報)</h2>
            <div class="rirekisho-form-grid">
                <label>Nama Lengkap (氏名)
                    <input type="text" name="nama_kanji" required class="vocab-search" value="<?= esc($draft['nama_kanji'] ?? '') ?>" placeholder="Contoh: イフサン・プラタマ / Ihsan Pratama">
                </label>
                <label>Furigana Katakana (フリガナ)
                    <input type="text" name="nama_furigana" class="vocab-search" value="<?= esc($draft['nama_furigana'] ?? '') ?>" placeholder="Contoh: イフサン プラタマ">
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
                    <input type="text" name="alamat" class="vocab-search" value="<?= esc($draft['alamat'] ?? '') ?>" placeholder="Alamat lengkap sesuai KTP / domisili">
                </label>
                <label style="grid-column:1 / -1;">Furigana Alamat (住所フリガナ)
                    <input type="text" name="alamat_furigana" class="vocab-search" value="<?= esc($draft['alamat_furigana'] ?? '') ?>" placeholder="Contoh: ジャカルタ シ...">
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
                <button type="button" class="button secondary add-rk-row" data-target="eduRows" data-prefix="edu" data-statuses="Masuk (入学),Lulus (卒業)">+ Tambah Pendidikan</button>
            </div>
            <div id="eduRows" class="rk-dynamic-list">
                <?php $eduList = $draft['pendidikan_list'] ?: [['tahun' => '', 'bulan' => '', 'nama' => '', 'status' => 'Lulus (卒業)']]; ?>
                <?php foreach ($eduList as $row): ?>
                    <div class="rk-row">
                        <input type="text" name="edu_tahun[]" class="vocab-search" placeholder="Tahun (2020)" value="<?= esc($row['tahun'] ?? '') ?>">
                        <input type="text" name="edu_bulan[]" class="vocab-search" placeholder="Bulan (07)" value="<?= esc($row['bulan'] ?? '') ?>">
                        <input type="text" name="edu_nama[]" class="vocab-search" placeholder="Nama Sekolah / Universitas &amp; Jurusan" value="<?= esc($row['nama'] ?? '') ?>">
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
                <button type="button" class="button secondary add-rk-row" data-target="workRows" data-prefix="work" data-statuses="Bergabung (入社),Selesai (退社),Masih Bekerja (現在に至る)">+ Tambah Pekerjaan</button>
            </div>
            <div id="workRows" class="rk-dynamic-list">
                <?php $workList = $draft['pekerjaan_list'] ?: [['tahun' => '', 'bulan' => '', 'nama' => '', 'status' => 'Bergabung (入社)']]; ?>
                <?php foreach ($workList as $row): ?>
                    <div class="rk-row">
                        <input type="text" name="work_tahun[]" class="vocab-search" placeholder="Tahun (2022)" value="<?= esc($row['tahun'] ?? '') ?>">
                        <input type="text" name="work_bulan[]" class="vocab-search" placeholder="Bulan (01)" value="<?= esc($row['bulan'] ?? '') ?>">
                        <input type="text" name="work_nama[]" class="vocab-search" placeholder="Nama Perusahaan &amp; Posisi" value="<?= esc($row['nama'] ?? '') ?>">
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
                <?php $licList = $draft['lisensi_list'] ?: [['tahun' => '', 'bulan' => '', 'nama' => '', 'status' => 'Lulus (合格)']]; ?>
                <?php foreach ($licList as $row): ?>
                    <div class="rk-row">
                        <input type="text" name="lic_tahun[]" class="vocab-search" placeholder="Tahun (2024)" value="<?= esc($row['tahun'] ?? '') ?>">
                        <input type="text" name="lic_bulan[]" class="vocab-search" placeholder="Bulan (12)" value="<?= esc($row['bulan'] ?? '') ?>">
                        <input type="text" name="lic_nama[]" class="vocab-search" placeholder="Nama Sertifikat (JLPT N4 / SIM A / BNSP)" value="<?= esc($row['nama'] ?? '') ?>">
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
                    Motivasi Melamar (志望動機)
                    <textarea name="shibou_douki" id="rkShibou" rows="4" class="analyzer-textarea" style="font-size:1rem;"><?= esc($draft['shibou_douki'] ?? '') ?></textarea>
                </label>
                <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                    Keahlian &amp; Promosi Diri (特技・自己PR)
                    <textarea name="tokugi" id="rkTokugi" rows="3" class="analyzer-textarea" style="font-size:1rem;"><?= esc($draft['tokugi'] ?? '') ?></textarea>
                </label>
                <label style="display:grid; gap:4px; font-weight:700; font-size:.9rem;">
                    Permintaan Khusus (本人希望記入欄)
                    <textarea name="permintaan_khusus" rows="2" class="analyzer-textarea" style="font-size:1rem;"><?= esc($draft['permintaan_khusus'] ?? '貴社の規定に従います。') ?></textarea>
                </label>
            </div>
        </section>

        <div class="hero-actions rk-mobile-actions" style="margin-top:0;">
            <button type="submit" class="button primary">💾 Simpan Draf Rirekisho</button>
            <a class="button secondary" href="<?= site_url('rirekisho/preview') ?>">🖨️ Pratinjau &amp; Cetak PDF Standar JIS</a>
        </div>
    </form>
</main>

<script>
(function () {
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
                <input type="text" name="${p}_nama[]" class="vocab-search" placeholder="Nama Institusi / Perusahaan / Sertifikat">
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
