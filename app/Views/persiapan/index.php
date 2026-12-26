<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persiapan Keberangkatan &amp; Kalkulator Gaji Jepang — Nihongo Step</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/app.css') ?: '20261226' ?>">
</head>
<body>
<?= view('partials/navbar', ['active' => 'persiapan', 'glyph' => '旅']) ?>

<main class="shell module-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">Karier &amp; Kehidupan di Jepang</p>
            <h1>Persiapan Keberangkatan &amp; Kalkulator Gaji</h1>
            <p>Pantau kelengkapan dokumen keberangkatan (SSW / Kerja / Studi) dan hitung estimasi gaji bersih bulanan di Jepang sesuai aturan potongan resmi.</p>
        </div>
    </section>

    <div class="filter-bar" role="tablist">
        <button type="button" class="filter-button active" data-prep-tab="checklist">📋 Checklist Dokumen</button>
        <button type="button" class="filter-button" data-prep-tab="calculator">💴 Kalkulator Gaji Bersih</button>
    </div>

    <!-- TAB 1: CHECKLIST DOKUMEN -->
    <section id="prepTabChecklist" class="jlpt-item-card">
        <div class="vocab-head" style="justify-content:space-between; margin-bottom:10px;">
            <div>
                <h2 style="margin:0;">Checklist Dokumen Keberangkatan</h2>
                <small style="color:var(--muted);">
                    <?= $userId > 0 ? 'Status tersimpan otomatis ke akun Anda.' : 'Mode tamu: tersimpan di perangkat (masuk untuk sinkronisasi akun).' ?>
                </small>
            </div>
            <span class="progress-chip" id="prepProgressChip">0 / <?= count($items) ?> selesai</span>
        </div>
        <div class="progress-track" style="margin-bottom:16px;"><div class="progress-fill" id="prepProgressBar" style="width:0%;"></div></div>

        <div style="display:grid; gap:10px;">
            <?php foreach ($items as $item):
                $checked = !empty($statusMap[$item['key']]);
            ?>
                <label class="vocab-row" style="grid-template-columns:auto 1fr; align-items:start; gap:12px; cursor:pointer; padding:14px;">
                    <input type="checkbox" class="prep-check-input" data-key="<?= esc($item['key']) ?>" <?= $checked ? 'checked' : '' ?> style="width:20px; height:20px; margin-top:2px;">
                    <div>
                        <strong style="display:block;"><?= esc($item['title']) ?></strong>
                        <small style="color:var(--muted);"><?= esc($item['desc']) ?></small>
                    </div>
                </label>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- TAB 2: KALKULATOR GAJI BERSIH JEPANG -->
    <section id="prepTabCalculator" class="jlpt-item-card" hidden>
        <div class="vocab-head" style="justify-content:space-between; margin-bottom:12px;">
            <div>
                <h2 style="margin:0;">Kalkulator Estimasi Gaji Bersih Jepang</h2>
                <small style="color:var(--muted);" id="kursMetaText">
                    Kurs <?= !empty($kursData['is_fallback']) ? 'default offline' : 'real-time' ?>:
                    <strong>Rp <?= esc(number_format((float) $kursData['rate'], 2, ',', '.')) ?> / ¥1</strong>
                    · Diperbarui <?= esc($kursData['updated_at']) ?> (<?= esc($kursData['source']) ?>)
                </small>
            </div>
            <button type="button" class="button secondary" id="btnRefreshKurs" style="min-height:38px; padding:6px 12px; font-size:.84rem;">
                🔄 Perbarui Kurs
            </button>
        </div>

        <!-- Mode Gaji -->
        <div class="filter-bar" style="margin-bottom:14px;">
            <button type="button" class="filter-button active" data-wage-mode="hourly">Mode Per Jam (UMR 47 Prefektur)</button>
            <button type="button" class="filter-button" data-wage-mode="monthly">Mode Gaji Bulanan Tetap (Kihonkyuu)</button>
        </div>

        <div class="rirekisho-form-grid">
            <label id="wrapPref">
                Prefektur (Saitei Chingin / Jam)
                <select id="calcPref" class="form-control">
                    <?php foreach ($prefectures as $slug => $p): ?>
                        <option value="<?= esc($p['umr']) ?>"><?= esc($p['name']) ?> — ¥<?= number_format($p['umr']) ?>/jam</option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label id="wrapBaseMonthly" hidden>
                Gaji Pokok Bulanan / Kihonkyuu (¥/bln)
                <input type="number" id="calcBaseMonthly" class="form-control" value="200000" min="50000" step="5000">
            </label>
            <label>
                Jam Kerja Normal / Bulan
                <input type="number" id="calcHours" class="form-control" value="160" min="40" max="240">
            </label>
            <label>
                Jam Lembur Biasa / Bulan (1.25×)
                <input type="number" id="calcOvertime" class="form-control" value="20" min="0" max="120">
            </label>
            <label>
                Lembur Larut Malam 22:00–05:00 (1.50×)
                <input type="number" id="calcNightOt" class="form-control" value="0" min="0" max="80">
            </label>
            <label>
                Tunjangan Transportasi (¥/bln, bebas pajak)
                <input type="number" id="calcTransport" class="form-control" value="0" min="0" step="1000">
            </label>
            <label>
                Potongan Asrama &amp; Utilitas (¥/bln)
                <input type="number" id="calcRent" class="form-control" value="35000" min="0" step="1000">
            </label>
            <label>
                Kurs Yen ke Rupiah (Rp / ¥1)
                <input type="number" id="calcRate" class="form-control" value="<?= esc($kursData['rate']) ?>" min="10" max="500" step="0.01">
            </label>
        </div>

        <label class="vocab-toggle" style="margin-top:14px; display:inline-flex; max-width:100%;">
            <input type="checkbox" id="calcIncludeJuminzei">
            <span>Termasuk Pajak Penduduk / <strong>Jūminzei (住民税)</strong> ~¥8.000–¥12.000/bln (umumnya dipotong mulai tahun ke-2)</span>
        </label>

        <div class="stats" style="margin:18px 0 14px;">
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

        <!-- RINCIAN POTONGAN (COLLAPSIBLE) -->
        <details class="jlpt-item-card" style="padding:14px; margin-bottom:12px;" open>
            <summary style="cursor:pointer; font-weight:800; font-size:.95rem;">
                📊 Rincian Potongan Shakai Hoken, Pajak, &amp; Asrama
            </summary>
            <div style="margin-top:12px; display:grid; gap:8px;" id="deductionBreakdownList">
                <div style="display:flex; justify-content:space-between; gap:8px; padding:8px 0; border-bottom:1px solid var(--line); flex-wrap:wrap;">
                    <span>Asuransi Kesehatan (<em>Kenkou Hoken</em> / ~4.95%)</span>
                    <strong id="bdKenkou">¥0 (Rp 0)</strong>
                </div>
                <div style="display:flex; justify-content:space-between; gap:8px; padding:8px 0; border-bottom:1px solid var(--line); flex-wrap:wrap;">
                    <span>Dana Pensiun (<em>Kousei Nenkin</em> / 9.15%)</span>
                    <strong id="bdNenkin">¥0 (Rp 0)</strong>
                </div>
                <div style="display:flex; justify-content:space-between; gap:8px; padding:8px 0; border-bottom:1px solid var(--line); flex-wrap:wrap;">
                    <span>Asuransi Ketenagakerjaan (<em>Koyou Hoken</em> / 0.60%)</span>
                    <strong id="bdKoyou">¥0 (Rp 0)</strong>
                </div>
                <div style="display:flex; justify-content:space-between; gap:8px; padding:8px 0; border-bottom:1px solid var(--line); flex-wrap:wrap;">
                    <span>Pajak Penghasilan (<em>Shotokuzei</em> / progresif)</span>
                    <strong id="bdShotoku">¥0 (Rp 0)</strong>
                </div>
                <div style="display:flex; justify-content:space-between; gap:8px; padding:8px 0; border-bottom:1px solid var(--line); flex-wrap:wrap;">
                    <span>Pajak Penduduk (<em>Jūminzei</em> / tahun ke-2+)</span>
                    <strong id="bdJumin">¥0 (Rp 0)</strong>
                </div>
                <div style="display:flex; justify-content:space-between; gap:8px; padding:8px 0; flex-wrap:wrap;">
                    <span>Asrama / Apartemen &amp; Utilitas</span>
                    <strong id="bdRent">¥0 (Rp 0)</strong>
                </div>
            </div>
        </details>

        <p style="margin:0; font-size:.8rem; color:var(--muted); line-height:1.5;">
            *Catatan: Angka di atas adalah estimasi simulasi berdasarkan tarif umum Jepang (Shakai Hoken &amp; pajak penghasilan dasar). Nominal aktual dapat sedikit berbeda tergantung perusahaan, tarif <em>Kyoukai Kenpo</em> tiap prefektur, serta status tanggungan keluarga.
        </p>
    </section>
</main>

<script>
(function () {
    const tabs = document.querySelectorAll('[data-prep-tab]');
    const secCheck = document.getElementById('prepTabChecklist');
    const secCalc = document.getElementById('prepTabCalculator');
    tabs.forEach((t) => {
        t.addEventListener('click', () => {
            tabs.forEach((b) => b.classList.remove('active'));
            t.classList.add('active');
            const isCalc = t.dataset.prepTab === 'calculator';
            secCheck.hidden = isCalc;
            secCalc.hidden = !isCalc;
        });
    });

    const userId = <?= (int) $userId ?>;
    const guestKey = 'nihongo-step-prep-checklist';
    const checks = document.querySelectorAll('.prep-check-input');
    const chip = document.getElementById('prepProgressChip');
    const bar = document.getElementById('prepProgressBar');

    if (userId <= 0) {
        try {
            const saved = JSON.parse(localStorage.getItem(guestKey) || '{}');
            checks.forEach((c) => {
                if (typeof saved[c.dataset.key] === 'boolean') c.checked = saved[c.dataset.key];
            });
        } catch (_) {}
    }

    function updateProgress() {
        const total = checks.length;
        let done = 0;
        const localObj = {};
        checks.forEach((c) => {
            if (c.checked) done++;
            localObj[c.dataset.key] = c.checked;
        });
        if (userId <= 0) localStorage.setItem(guestKey, JSON.stringify(localObj));
        const pct = total ? Math.round((done / total) * 100) : 0;
        chip.textContent = `${done} / ${total} selesai`;
        bar.style.width = pct + '%';
    }

    checks.forEach((c) => {
        c.addEventListener('change', () => {
            updateProgress();
            if (userId > 0) {
                fetch(<?= json_encode(site_url('persiapan-jepang/checklist')) ?>, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ item_key: c.dataset.key, is_completed: c.checked }),
                }).catch(() => {});
            }
        });
    });
    updateProgress();

    // === KALKULATOR GAJI & KURS REAL-TIME ===
    let wageMode = 'hourly';
    const modeBtns = document.querySelectorAll('[data-wage-mode]');
    const wrapPref = document.getElementById('wrapPref');
    const wrapBase = document.getElementById('wrapBaseMonthly');

    modeBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            modeBtns.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            wageMode = btn.dataset.wageMode || 'hourly';
            wrapPref.hidden = wageMode === 'monthly';
            wrapBase.hidden = wageMode !== 'monthly';
            recalc();
        });
    });

    const prefEl = document.getElementById('calcPref');
    const baseMonthlyEl = document.getElementById('calcBaseMonthly');
    const hoursEl = document.getElementById('calcHours');
    const otEl = document.getElementById('calcOvertime');
    const nightOtEl = document.getElementById('calcNightOt');
    const transportEl = document.getElementById('calcTransport');
    const rentEl = document.getElementById('calcRent');
    const rateEl = document.getElementById('calcRate');
    const juminEl = document.getElementById('calcIncludeJuminzei');
    const refreshBtn = document.getElementById('btnRefreshKurs');
    const kursMetaEl = document.getElementById('kursMetaText');

    function fmtY(n) {
        return '¥' + Math.round(n).toLocaleString('id-ID');
    }
    function fmtR(n, kurs) {
        return 'Rp ' + Math.round(n * kurs).toLocaleString('id-ID');
    }
    function fmtPair(n, kurs) {
        return `${fmtY(n)} (${fmtR(n, kurs)})`;
    }

    function recalc() {
        const hours = Math.max(1, Number(hoursEl.value) || 160);
        const ot = Math.max(0, Number(otEl.value) || 0);
        const nightOt = Math.max(0, Number(nightOtEl.value) || 0);
        const transport = Math.max(0, Number(transportEl.value) || 0);
        const rent = Math.max(0, Number(rentEl.value) || 0);
        const kurs = Math.max(10, Number(rateEl.value) || 106);

        let basePay = 0;
        let hourlyRef = 1163;
        if (wageMode === 'monthly') {
            basePay = Math.max(0, Number(baseMonthlyEl.value) || 200000);
            hourlyRef = basePay / hours;
        } else {
            hourlyRef = Math.max(500, Number(prefEl.value) || 1163);
            basePay = hourlyRef * hours;
        }

        const otPay = hourlyRef * 1.25 * ot;
        const nightOtPay = hourlyRef * 1.50 * nightOt;
        const gross = Math.round(basePay + otPay + nightOtPay + transport);

        // Basis kena pajak/asuransi (tunjangan transport bebas pajak hingga ¥150.000)
        const taxableGross = Math.max(0, gross - Math.min(transport, 150000));

        // 1. Shakai Hoken
        const kenkou = Math.round(taxableGross * 0.0495);
        const nenkin = Math.round(taxableGross * 0.0915);
        const koyou = Math.round(taxableGross * 0.006);
        const shakaiTotal = kenkou + nenkin + koyou;

        // 2. Shotokuzei (estimasi progresif bulanan setelah Shakai Hoken & pengurangan dasar ¥48.000)
        const taxableIncome = Math.max(0, taxableGross - shakaiTotal - 48000);
        let shotoku = 0;
        if (taxableIncome > 0) {
            shotoku = taxableIncome <= 162500
                ? Math.round(taxableIncome * 0.05105)
                : Math.round((162500 * 0.05105) + ((taxableIncome - 162500) * 0.1021));
        }

        // 3. Juminzei (opsional tahun ke-2+, estimasi ~5% dari penghasilan kena pajak)
        const jumin = juminEl.checked ? Math.max(8000, Math.round(taxableIncome * 0.08)) : 0;

        const totalDeduct = shakaiTotal + shotoku + jumin + rent;
        const net = Math.max(0, gross - totalDeduct);

        document.getElementById('outGrossJp').textContent = fmtY(gross);
        document.getElementById('outGrossId').textContent = fmtR(gross, kurs);
        document.getElementById('outDeductJp').textContent = fmtY(totalDeduct);
        document.getElementById('outDeductId').textContent = fmtR(totalDeduct, kurs);
        document.getElementById('outNetJp').textContent = fmtY(net);
        document.getElementById('outNetId').textContent = fmtR(net, kurs) + ' / bulan';

        document.getElementById('bdKenkou').textContent = fmtPair(kenkou, kurs);
        document.getElementById('bdNenkin').textContent = fmtPair(nenkin, kurs);
        document.getElementById('bdKoyou').textContent = fmtPair(koyou, kurs);
        document.getElementById('bdShotoku').textContent = fmtPair(shotoku, kurs);
        document.getElementById('bdJumin').textContent = fmtPair(jumin, kurs);
        document.getElementById('bdRent').textContent = fmtPair(rent, kurs);
    }

    refreshBtn?.addEventListener('click', () => {
        refreshBtn.disabled = true;
        refreshBtn.textContent = 'Memperbarui...';
        fetch(<?= json_encode(site_url('persiapan-jepang/kurs?refresh=1')) ?>)
            .then((r) => r.json())
            .then((res) => {
                if (res && res.rate) {
                    rateEl.value = res.rate;
                    const rateFmt = Number(res.rate).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    kursMetaEl.innerHTML = `Kurs ${res.is_fallback ? 'default offline' : 'real-time'}: <strong>Rp ${rateFmt} / ¥1</strong> · Diperbarui ${res.updated_at} (${res.source})`;
                    recalc();
                }
            })
            .catch(() => {})
            .finally(() => {
                refreshBtn.disabled = false;
                refreshBtn.textContent = '🔄 Perbarui Kurs';
            });
    });

    [prefEl, baseMonthlyEl, hoursEl, otEl, nightOtEl, transportEl, rentEl, rateEl, juminEl].forEach((el) => {
        el?.addEventListener('input', recalc);
        el?.addEventListener('change', recalc);
    });
    recalc();
}());
</script>
</body>
</html>
