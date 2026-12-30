<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persiapan Keberangkatan &amp; Kalkulator Gaji Jepang — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261230' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'persiapan', 'glyph' => '旅']) ?>

<main class="shell module-page persiapan-page">
    <section class="page-heading persiapan-heading">
        <div>
            <p class="eyebrow">Karier &amp; Kehidupan di Jepang</p>
            <h1>Persiapan Keberangkatan &amp; Kalkulator Gaji</h1>
            <p>Pantau kelengkapan dokumen keberangkatan (SSW / Kerja / Studi) dan hitung estimasi gaji bersih bulanan di Jepang sesuai aturan potongan resmi.</p>
        </div>
    </section>

    <div class="panel-tabs persiapan-main-tabs" role="tablist" aria-label="Menu persiapan keberangkatan">
        <button type="button" class="panel-tab active" role="tab" aria-selected="true" data-prep-tab="checklist"><?= ui_icon('clipboard-check', 16) ?><span>Checklist Dokumen Keberangkatan</span></button>
        <button type="button" class="panel-tab" role="tab" aria-selected="false" data-prep-tab="calculator"><?= ui_icon('banknote', 16) ?><span>Kalkulator Gaji Bersih Jepang</span></button>
        <button type="button" class="panel-tab" role="tab" aria-selected="false" data-prep-tab="talang"><?= ui_icon('wallet', 16) ?><span>Simulasi Dana Talang (LPK)</span></button>
    </div>

    <!-- =========================================================
         TAB 1: CHECKLIST DOKUMEN KEBERANGKATAN
         ========================================================= -->
    <section id="prepTabChecklist" class="jlpt-item-card persiapan-card">
        <div class="prep-checklist-header">
            <div>
                <h2 style="margin:0;">Checklist Dokumen Keberangkatan</h2>
                <small class="prep-storage-hint">
                    <?= $userId > 0 ? 'Status, catatan, tanggal target, dan dokumen kustom tersimpan otomatis ke akun Anda.' : 'Mode tamu: tersimpan di browser (masuk untuk sinkronisasi antar perangkat).' ?>
                </small>
            </div>
            <div class="prep-header-right">
                <span class="prep-save-status" id="prepSaveStatus" aria-live="polite"></span>
                <span class="progress-chip" id="prepProgressChip">0 / <?= count($items) ?> selesai (0%)</span>
                <button type="button" class="button primary prep-add-btn" id="btnOpenCustomDoc"><?= ui_icon('plus', 15) ?><span>Tambah Dokumen Kustom</span></button>
            </div>
        </div>

        <div class="progress-track prep-progress-track">
            <div class="progress-fill prep-progress-fill" id="prepProgressBar" style="width:0%;"></div>
        </div>

        <div class="filter-bar prep-pathway-bar" role="group" aria-label="Filter jalur keberangkatan">
            <?php foreach ($pathways as $pKey => $pLabel): ?>
                <button type="button" class="filter-button <?= $pKey === 'all' ? 'active' : '' ?>" data-pathway-filter="<?= esc($pKey) ?>">
                    <?= esc($pLabel) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div id="prepChecklistList" class="prep-checklist-list"></div>
    </section>

    <!-- =========================================================
         TAB 2: KALKULATOR GAJI BERSIH JEPANG
         ========================================================= -->
    <section id="prepTabCalculator" class="jlpt-item-card persiapan-card" hidden>
        <div class="prep-calc-header">
            <div>
                <h2 style="margin:0;">Kalkulator Estimasi Gaji Bersih Jepang</h2>
                <small class="prep-kurs-meta" id="kursMetaText">
                    Kurs <?= !empty($kursData['is_fallback']) ? 'cadangan/offline' : 'real-time' ?>:
                    <strong>Rp <?= esc(number_format((float) $kursData['rate'], 2, ',', '.')) ?> / ¥1</strong>
                    · Diperbarui <?= esc($kursData['updated_at']) ?> (<?= esc($kursData['source']) ?>)
                </small>
            </div>
            <button type="button" class="button secondary prep-refresh-btn" id="btnRefreshKurs">
                <?= ui_icon('refresh', 15) ?><span>Perbarui Kurs</span>
            </button>
        </div>

        <div class="filter-bar prep-wage-mode-bar" role="group" aria-label="Pilih mode perhitungan gaji">
            <button type="button" class="filter-button active" data-wage-mode="hourly">Mode Per Jam (UMR 47 Prefektur / Tarif Manual)</button>
            <button type="button" class="filter-button" data-wage-mode="monthly">Mode Gaji Bulanan Tetap (Kihonkyuu)</button>
        </div>

        <div class="prep-calc-grid">
            <label id="wrapPref" class="prep-field">
                <span class="prep-field-label">
                    <span>Prefektur (Saitei Chingin / Jam)</span>
                    <small class="prep-year-note"><?= esc($prefEffectiveLabel) ?></small>
                </span>
                <select id="calcPref" class="form-control">
                    <?php foreach ($prefectures as $slug => $p): ?>
                        <option value="<?= esc((string) $p['umr']) ?>"><?= esc($p['name']) ?> — ¥<?= number_format($p['umr']) ?>/jam</option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label id="wrapHourlyManual" class="prep-field">
                <span class="prep-field-label">
                    <span>Tarif Upah per Jam (¥/jam)</span>
                    <span class="prep-manual-badge" id="badgeTarifManual" hidden>Tarif Manual</span>
                </span>
                <input type="text" inputmode="numeric" id="calcHourlyRate" class="form-control" value="<?= esc((string) ($prefectures['tokyo']['umr'] ?? 1163)) ?>" min="0" step="1" placeholder="Contoh: 1200">
                <small class="prep-field-warn" id="warnHourlyRate" hidden>Periksa kembali nominal tarif per jam (contoh format tanpa titik: 1200).</small>
            </label>

            <label id="wrapBaseMonthly" class="prep-field" hidden>
                <span class="prep-field-label"><span>Gaji Pokok Bulanan / Kihonkyuu (¥/bln)</span></span>
                <input type="text" inputmode="numeric" id="calcBaseMonthly" class="form-control" value="200000" min="0" step="1" placeholder="Contoh: 200000">
            </label>

            <label class="prep-field">
                <span class="prep-field-label"><span>Jam Kerja Normal / Bulan</span></span>
                <input type="number" id="calcHours" class="form-control" value="160" min="1" max="300" step="1">
            </label>

            <label class="prep-field">
                <span class="prep-field-label"><span>Jam Lembur Biasa / Bulan (1.25×)</span></span>
                <input type="number" id="calcOvertime" class="form-control" value="20" min="0" max="150" step="0.5">
            </label>

            <label class="prep-field">
                <span class="prep-field-label"><span>Lembur Larut Malam 22:00–05:00 (1.50×)</span></span>
                <input type="number" id="calcNightOt" class="form-control" value="0" min="0" max="100" step="0.5">
            </label>

            <label class="prep-field">
                <span class="prep-field-label"><span>Tunjangan Lain / Tetap (¥/bln)</span></span>
                <input type="text" inputmode="numeric" id="calcAllowance" class="form-control" value="0" min="0" step="1" placeholder="Contoh: 10000">
            </label>

            <label class="prep-field">
                <span class="prep-field-label"><span>Tunjangan Transportasi (¥/bln, bebas pajak)</span></span>
                <input type="text" inputmode="numeric" id="calcTransport" class="form-control" value="0" min="0" step="1" placeholder="Contoh: 5000">
            </label>

            <label class="prep-field">
                <span class="prep-field-label"><span>Potongan Asrama &amp; Utilitas (¥/bln)</span></span>
                <input type="text" inputmode="numeric" id="calcRent" class="form-control" value="35000" min="0" step="1" placeholder="Contoh: 35000">
            </label>

            <label class="prep-field">
                <span class="prep-field-label"><span>Potongan Lainnya / Makan / Serikat (¥/bln)</span></span>
                <input type="text" inputmode="numeric" id="calcOtherDeduct" class="form-control" value="0" min="0" step="1" placeholder="Contoh: 5000">
            </label>

            <label class="prep-field">
                <span class="prep-field-label"><span>Kurs Yen ke Rupiah (Rp / ¥1)</span></span>
                <input type="text" inputmode="decimal" id="calcRate" class="form-control" value="<?= esc((string) $kursData['rate']) ?>" min="10" max="500" step="0.01" placeholder="Contoh: 113.79">
            </label>
        </div>

        <label class="vocab-toggle prep-juminzei-toggle">
            <input type="checkbox" id="calcIncludeJuminzei">
            <span>Termasuk Pajak Penduduk / <strong>Jūminzei (住民税)</strong> ~¥8.000–¥12.000/bln (umumnya dipotong mulai tahun ke-2)</span>
        </label>

        <div class="stats prep-stats-grid">
            <article class="stat-card">
                <span class="stat-label">Gaji Kotor (Gross)</span>
                <strong id="outGrossJp">¥0</strong>
                <small id="outGrossId">Rp 0</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">Total Potongan Wajib &amp; Asrama</span>
                <strong id="outDeductJp">¥0</strong>
                <small id="outDeductId">Rp 0</small>
            </article>
            <article class="stat-card accent">
                <span class="stat-label">Estimasi Gaji Bersih (Take-Home)</span>
                <strong id="outNetJp">¥0</strong>
                <small id="outNetId">Rp 0 / bulan</small>
            </article>
        </div>

        <details class="jlpt-item-card prep-breakdown-details" open>
            <summary class="prep-breakdown-summary">
                <?= ui_icon('bar-chart', 16) ?><span>Rincian Potongan Shakai Hoken, Pajak, &amp; Asrama</span>
            </summary>
            <div class="prep-breakdown-list" id="deductionBreakdownList">
                <div class="prep-breakdown-row">
                    <span>Asuransi Kesehatan (<em>Kenkou Hoken</em> / ~4.95%)</span>
                    <strong id="bdKenkou">¥0 (Rp 0)</strong>
                </div>
                <div class="prep-breakdown-row">
                    <span>Dana Pensiun (<em>Kousei Nenkin</em> / 9.15%)</span>
                    <strong id="bdNenkin">¥0 (Rp 0)</strong>
                </div>
                <div class="prep-breakdown-row">
                    <span>Asuransi Ketenagakerjaan (<em>Koyou Hoken</em> / 0.60%)</span>
                    <strong id="bdKoyou">¥0 (Rp 0)</strong>
                </div>
                <div class="prep-breakdown-row">
                    <span>Pajak Penghasilan (<em>Shotokuzei</em> / progresif)</span>
                    <strong id="bdShotoku">¥0 (Rp 0)</strong>
                </div>
                <div class="prep-breakdown-row">
                    <span>Pajak Penduduk (<em>Jūminzei</em> / tahun ke-2+)</span>
                    <strong id="bdJumin">¥0 (Rp 0)</strong>
                </div>
                <div class="prep-breakdown-row">
                    <span>Asrama / Apartemen &amp; Utilitas</span>
                    <strong id="bdRent">¥0 (Rp 0)</strong>
                </div>
                <div class="prep-breakdown-row">
                    <span>Potongan Lainnya (Makan / Serikat / dll.)</span>
                    <strong id="bdOtherDeduct">¥0 (Rp 0)</strong>
                </div>
            </div>
        </details>

        <p class="prep-disclaimer">
            *Catatan: Angka di atas adalah estimasi simulasi berdasarkan tarif umum Jepang (Shakai Hoken &amp; pajak penghasilan dasar). Nominal aktual dapat sedikit berbeda tergantung perusahaan, tarif <em>Kyoukai Kenpo</em> tiap prefektur, serta status tanggungan keluarga.
        </p>
    </section>

    <!-- =========================================================
         TAB 3: SIMULASI PELUNASAN DANA TALANG (LPK)
         ========================================================= -->
    <section id="prepTabTalang" class="jlpt-item-card persiapan-card" hidden>
        <div class="prep-calc-header">
            <div>
                <h2 style="margin:0;">Simulasi Pelunasan Dana Talang (LPK)</h2>
                <small class="prep-kurs-meta">
                    Rencanakan cicilan dana keberangkatan dari gaji bersih Jepang agar arus kas bulanan tetap aman.
                </small>
            </div>
            <button type="button" class="button primary prep-add-btn" id="btnSaveTalangSim">
                <?= ui_icon('save', 15) ?><span><?= $userId > 0 ? 'Simpan Simulasi ke Akun' : 'Simpan Simulasi (Browser)' ?></span>
            </button>
        </div>

        <div class="filter-bar prep-wage-mode-bar" role="group" aria-label="Pilih mode simulasi dana talang">
            <button type="button" class="filter-button active" data-talang-mode="installment">1. Berdasarkan Target Cicilan / Bulan</button>
            <button type="button" class="filter-button" data-talang-mode="tenor">2. Berdasarkan Target Tenor (Bulan)</button>
        </div>

        <div class="talang-form-sections">
            <div class="talang-section-block">
                <div class="talang-section-head">
                    <h3>Pokok Dana Talang</h3>
                    <span class="talang-principal-pill">Pokok Pinjaman: <strong id="talangPrincipalPreview">Rp 35.000.000</strong></span>
                </div>
                <div class="prep-calc-grid">
                    <label class="prep-field">
                        <span class="prep-field-label"><span>Nama LPK / Program (Opsional)</span></span>
                        <input type="text" id="talangLpkName" class="form-control" maxlength="160" placeholder="Contoh: LPK Sakura / SSW Kaigo">
                    </label>

                    <label class="prep-field">
                        <span class="prep-field-label"><span>Total Biaya Program / Pendidikan (IDR)</span></span>
                        <input type="text" inputmode="numeric" id="talangTotalIdr" class="form-control" value="35.000.000" placeholder="Contoh: 35.000.000">
                    </label>

                    <label class="prep-field">
                        <span class="prep-field-label"><span>Pembayaran Awal / DP di Indonesia (IDR)</span></span>
                        <input type="text" inputmode="numeric" id="talangDpIdr" class="form-control" value="0" placeholder="Contoh: 10.000.000">
                    </label>
                </div>
            </div>

            <div class="talang-two-col-grid">
                <div class="talang-section-block">
                    <div class="talang-section-head">
                        <h3>1. Bunga Pinjaman</h3>
                    </div>
                    <div class="prep-calc-grid talang-sub-grid">
                        <label class="prep-field">
                            <span class="prep-field-label"><span>Metode Bunga</span></span>
                            <select id="talangInterestMethod" class="form-control">
                                <option value="none" selected>Tanpa Bunga (0%)</option>
                                <option value="flat">Flat (berdasarkan pokok awal)</option>
                                <option value="effective">Efektif (berdasarkan sisa pokok)</option>
                            </select>
                        </label>

                        <label id="wrapTalangInterestPct" class="prep-field" hidden>
                            <span class="prep-field-label"><span>Bunga per Bulan (%)</span></span>
                            <input type="text" inputmode="decimal" id="talangInterestPct" class="form-control" value="0" placeholder="Contoh: 1 atau 1.5">
                        </label>
                    </div>
                </div>

                <div class="talang-section-block">
                    <div class="talang-section-head">
                        <h3>2. Biaya Administrasi</h3>
                    </div>
                    <div class="prep-calc-grid talang-sub-grid">
                        <label class="prep-field">
                            <span class="prep-field-label"><span>Jenis Biaya Admin</span></span>
                            <select id="talangAdminType" class="form-control">
                                <option value="none" selected>Tanpa Biaya Admin</option>
                                <option value="fixed_once">Nominal Tetap Sekali Bayar (Rp)</option>
                                <option value="percent_once">Persentase Sekali Bayar (% dari pokok pinjaman)</option>
                                <option value="percent_monthly">Persentase per Bulan (% dari pokok)</option>
                            </select>
                        </label>

                        <label id="wrapTalangAdminValue" class="prep-field" hidden>
                            <span class="prep-field-label"><span id="talangAdminValueLabel">Nilai Biaya Admin</span></span>
                            <input type="text" inputmode="decimal" id="talangAdminValue" class="form-control" value="0" placeholder="Contoh: 500000 atau 1.5">
                        </label>

                        <label id="wrapTalangAdminBasis" class="prep-field" hidden>
                            <span class="prep-field-label"><span>Dasar Perhitungan Admin Bulanan</span></span>
                            <select id="talangAdminBasis" class="form-control">
                                <option value="initial" selected>Dihitung dari Pokok Awal</option>
                                <option value="remaining">Dihitung dari Sisa Pokok</option>
                            </select>
                        </label>
                    </div>
                </div>
            </div>

            <div class="talang-section-block">
                <div class="talang-section-head">
                    <h3>Target Cicilan &amp; Arus Kas Bulanan</h3>
                </div>
                <div class="prep-calc-grid">
                    <label id="wrapTalangInstallment" class="prep-field">
                        <span class="prep-field-label">
                            <span>Target Cicilan per Bulan</span>
                            <select id="talangCurrency" class="prep-inline-select" aria-label="Mata uang cicilan">
                                <option value="IDR" selected>IDR (Rp)</option>
                                <option value="JPY">JPY (¥)</option>
                            </select>
                        </span>
                        <input type="text" inputmode="numeric" id="talangInstallment" class="form-control" value="3.000.000" placeholder="Contoh: 3.000.000">
                    </label>

                    <label id="wrapTalangTenor" class="prep-field" hidden>
                        <span class="prep-field-label"><span>Target Tenor Pelunasan (Bulan)</span></span>
                        <input type="number" id="talangTenor" class="form-control" value="18" min="1" max="120" step="1" placeholder="Contoh: 18">
                    </label>

                    <label class="prep-field">
                        <span class="prep-field-label"><span>Biaya Hidup Pribadi di Jepang (¥/bln)</span></span>
                        <input type="text" inputmode="numeric" id="talangLivingJpy" class="form-control" value="40000" placeholder="Makan, internet, pulsa (Contoh: 40000)">
                    </label>

                    <label class="prep-field">
                        <span class="prep-field-label">
                            <span>Estimasi Gaji Bersih (¥/bln)</span>
                            <button type="button" class="prep-sync-link" id="btnSyncTalangSalary" title="Ambil ulang dari Kalkulator Gaji Bersih"><?= ui_icon('refresh', 12) ?> Sinkron Gaji</button>
                        </span>
                        <input type="text" inputmode="numeric" id="talangNetSalaryJpy" class="form-control" value="141608" placeholder="Contoh: 141608">
                    </label>

                    <label class="prep-field">
                        <span class="prep-field-label"><span>Kurs JPY → IDR (Rp / ¥1)</span></span>
                        <input type="text" inputmode="decimal" id="talangRate" class="form-control" value="<?= esc((string) $kursData['rate']) ?>" placeholder="Contoh: 113.79">
                    </label>

                    <label class="prep-field">
                        <span class="prep-field-label"><span>Mulai Cicilan (Bulan, Opsional)</span></span>
                        <input type="month" id="talangStartMonth" class="form-control">
                    </label>
                </div>
            </div>
        </div>

        <div id="talangAlertBanner" class="talang-alert" hidden role="alert"></div>

        <div class="talang-summary-grid">
            <article class="stat-card">
                <span class="stat-label">1. Total Pokok Pinjaman</span>
                <strong id="talangOutPrincipalId">Rp 0</strong>
                <small id="talangOutPrincipalJp">¥0 (Total biaya - DP)</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">2. Total Bunga</span>
                <strong id="talangOutInterestId">Rp 0</strong>
                <small id="talangOutInterestJp">¥0 (Tanpa bunga)</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">3. Total Biaya Administrasi</span>
                <strong id="talangOutAdminId">Rp 0</strong>
                <small id="talangOutAdminJp">¥0 (Tanpa biaya admin)</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">4. Total Kewajiban Pembayaran</span>
                <strong id="talangOutTotalReturnId">Rp 0</strong>
                <small id="talangOutTotalReturnJp">¥0 (Pokok + Bunga + Admin)</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">5. Estimasi Cicilan Bulanan</span>
                <strong id="talangOutInstallmentId">Rp 0</strong>
                <small id="talangOutInstallmentJp">¥0 / bulan</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">6. Estimasi Waktu Pelunasan</span>
                <strong id="talangOutMonths">0 bulan</strong>
                <small id="talangOutPayoffNote">Berdasarkan target cicilan</small>
            </article>
            <article class="stat-card">
                <span class="stat-label">Estimasi Gaji Bersih</span>
                <strong id="talangOutSalaryJp">¥0</strong>
                <small id="talangOutSalaryId">Rp 0 / bulan</small>
            </article>
            <article class="stat-card accent" id="talangOutRemainingCard">
                <span class="stat-label">7. Sisa Pendapatan / Bulan</span>
                <strong id="talangOutRemainingJp">¥0</strong>
                <small id="talangOutRemainingId">Rp 0 (setelah cicilan &amp; biaya hidup)</small>
            </article>
        </div>

        <details class="jlpt-item-card prep-breakdown-details" id="talangScheduleDetails">
            <summary class="prep-breakdown-summary">
                <?= ui_icon('calendar', 16) ?><span>Lihat Rincian Jadwal Pelunasan per Bulan (<span id="talangScheduleCount">0</span> bulan)</span>
            </summary>
            <div class="talang-table-wrap">
                <table class="talang-table">
                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th>Cicilan Pokok</th>
                            <th>Bunga</th>
                            <th>Biaya Admin</th>
                            <th>Total Bayar</th>
                            <th>Sisa Pokok</th>
                        </tr>
                    </thead>
                    <tbody id="talangScheduleBody"></tbody>
                </table>
            </div>
        </details>

        <div class="talang-saved-section">
            <div class="vocab-head" style="justify-content:space-between; margin-bottom:10px;">
                <div>
                    <h3 style="margin:0; font-size:1.05rem;">Simulasi LPK Tersimpan</h3>
                    <small class="prep-storage-hint" style="margin-top:2px;">
                        <?= $userId > 0 ? 'Bandingkan beberapa skenario LPK dari akun Anda.' : 'Tersimpan di browser (masuk akun untuk sinkronisasi permanen).' ?>
                    </small>
                </div>
                <span class="prep-save-status" id="talangSaveStatus" aria-live="polite"></span>
            </div>
            <div id="talangSavedList" class="talang-saved-list"></div>
        </div>
    </section>
</main>

<!-- MODAL TAMBAH / EDIT DOKUMEN KUSTOM -->
<div class="modal-backdrop" id="customDocModal" hidden>
    <div class="modal-card prep-modal-card" role="dialog" aria-labelledby="customDocModalTitle">
        <div class="modal-head">
            <h2 id="customDocModalTitle" style="margin:0;">Tambah Dokumen Kustom</h2>
            <button type="button" class="button secondary" id="btnCloseCustomDoc" style="min-height:36px; padding:4px 12px;" aria-label="Tutup"><?= ui_icon('x', 16) ?></button>
        </div>
        <form id="customDocForm" class="prep-custom-form">
            <input type="hidden" id="customDocKey" value="">
            <label class="prep-field">
                <span>Nama Dokumen *</span>
                <input type="text" id="customDocTitle" class="form-control" maxlength="160" required placeholder="Contoh: Surat Izin Orang Tua / Apostille Akta Lahir">
            </label>
            <label class="prep-field">
                <span>Keterangan Singkat</span>
                <input type="text" id="customDocDesc" class="form-control" maxlength="255" placeholder="Contoh: Diminta oleh LPK sebelum pengajuan CoE">
            </label>
            <div class="prep-custom-row-2">
                <label class="prep-field">
                    <span>Jalur Keberangkatan</span>
                    <select id="customDocPathway" class="form-control">
                        <option value="all">Semua Jalur</option>
                        <option value="ssw">SSW (Tokutei Ginou)</option>
                        <option value="kerja">Kerja (Gijinkoku / IT)</option>
                        <option value="studi">Studi / Beasiswa</option>
                    </select>
                </label>
                <label class="prep-field">
                    <span>Target / Kedaluwarsa (Opsional)</span>
                    <input type="date" id="customDocDate" class="form-control">
                </label>
            </div>
            <label class="prep-field">
                <span>Catatan Tambahan (Opsional)</span>
                <input type="text" id="customDocNotes" class="form-control" maxlength="255" placeholder="Contoh: Jadwal pengurusan di Disdukcapil">
            </label>
            <label class="vocab-toggle" style="width:fit-content;">
                <input type="checkbox" id="customDocRequired" checked>
                <span>Tandai sebagai Dokumen <strong>Wajib</strong></span>
            </label>
            <div class="prep-modal-actions">
                <button type="button" class="button secondary" id="btnCancelCustomDoc">Batal</button>
                <button type="submit" class="button primary" id="btnSaveCustomDoc">Simpan Dokumen</button>
            </div>
        </form>
    </div>
</div>

<script>
window.persiapanConfig = <?= json_encode([
    'userId'       => $userId,
    'items'        => $items,
    'pathways'     => $pathways,
    'kursUrl'           => site_url('persiapan-jepang/kurs?refresh=1'),
    'checklistUrl'      => site_url('persiapan-jepang/checklist'),
    'customUrl'         => site_url('persiapan-jepang/checklist/custom'),
    'deleteUrl'         => site_url('persiapan-jepang/checklist/custom/delete'),
    'talangSaveUrl'     => site_url('persiapan-jepang/talang/save'),
    'talangDeleteUrl'   => site_url('persiapan-jepang/talang/delete'),
    'talangSimulations' => $talangSimulations ?? [],
    'csrfToken'         => csrf_token(),
    'csrfHash'          => csrf_hash(),
], JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= base_url('assets/js/persiapan.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/persiapan.js') ?: '20261230' ?>" defer></script>
</body>
</html>
