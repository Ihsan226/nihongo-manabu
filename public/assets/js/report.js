(function () {
    'use strict';

    const cfg = window.NIHONGO_REPORT_CONFIG || {};
    let csrfHash = cfg.csrfHash || '';
    let isGenerating = false;

    const btn = document.getElementById('btnGenerateRaportAi');
    const statusEl = document.getElementById('raportAiStatus');
    const metaEl = document.getElementById('raportAiMeta');
    const emptyEl = document.getElementById('raportAiEmpty');
    const bodyEl = document.getElementById('raportAiBody');

    const perfEl = document.getElementById('raportPerfSummary');
    const areasEl = document.getElementById('raportAreasList');
    const actionsEl = document.getElementById('raportActionList');
    const readinessEl = document.getElementById('raportReadinessNote');

    const printPdfBtn = document.getElementById('btnPrintRaportPdf');
    const downloadPngBtn = document.getElementById('btnDownloadRaportPng');

    function setBtnState(loading) {
        if (!btn) return;
        btn.disabled = loading;
        if (window.NihongoIcons) {
            window.NihongoIcons.setLabel(
                btn,
                loading ? 'loader' : 'bot',
                loading ? 'Sensei AI sedang menganalisis...' : 'Perbarui Evaluasi Sensei AI',
                15
            );
            if (loading) {
                btn.querySelector('svg')?.classList.add('ui-icon-spin');
            }
        } else {
            btn.textContent = loading ? 'Sensei AI sedang menganalisis...' : 'Perbarui Evaluasi Sensei AI';
        }
    }

    function renderList(ul, items) {
        if (!ul) return;
        ul.replaceChildren();
        (Array.isArray(items) ? items : []).forEach((txt) => {
            const li = document.createElement('li');
            li.textContent = String(txt);
            ul.appendChild(li);
        });
    }

    async function generateReport() {
        if (isGenerating || !cfg.generateUrl) return;
        isGenerating = true;
        setBtnState(true);
        if (statusEl) {
            statusEl.hidden = true;
            statusEl.textContent = '';
        }

        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 45000);

        try {
            const resp = await fetch(cfg.generateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfHash,
                },
                body: JSON.stringify({
                    period_type: cfg.periodType || 'weekly',
                    offset: Number(cfg.offset || 0),
                }),
                signal: controller.signal,
            });
            const res = await resp.json().catch(() => ({}));
            if (res && res.csrfHash) csrfHash = res.csrfHash;

            if (!resp.ok || !res.ok || !res.ai_summary) {
                throw new Error(res.message || res.error || 'Gagal membuat evaluasi Sensei AI. Silakan coba lagi.');
            }

            const ai = res.ai_summary;
            if (perfEl) perfEl.textContent = ai.performance_summary || '';
            renderList(areasEl, ai.areas_to_improve);
            renderList(actionsEl, ai.action_plan);
            if (readinessEl) readinessEl.textContent = ai.readiness_note || '';

            if (emptyEl) emptyEl.hidden = true;
            if (bodyEl) bodyEl.hidden = false;
            if (metaEl) {
                const srcLabel = ai.source === 'gemini' ? 'Sensei AI (Gemini)' : 'Evaluasi Lokal';
                metaEl.textContent = `Diperbarui: ${res.updated_at || 'baru saja'} · Sumber: ${srcLabel}`;
            }
        } catch (err) {
            if (statusEl) {
                statusEl.hidden = false;
                const msg = err && err.name === 'AbortError'
                    ? 'Koneksi ke Sensei AI melebihi batas waktu. Silakan klik tombol di atas untuk mencoba lagi.'
                    : (err && err.message ? err.message : 'Terjadi kendala saat membuat raport.');
                if (window.NihongoIcons) {
                    window.NihongoIcons.setLabel(statusEl, 'alert-triangle', msg, 16);
                } else {
                    statusEl.textContent = msg;
                }
            }
        } finally {
            clearTimeout(timeoutId);
            isGenerating = false;
            setBtnState(false);
        }
    }

    function exportRaportPng() {
        const aspects = Array.isArray(cfg.aspects) ? cfg.aspects : [];
        const width = 1080;
        const height = 740;
        const canvas = document.createElement('canvas');
        canvas.width = width;
        canvas.height = height;
        const ctx = canvas.getContext('2d');
        if (!ctx) return;

        // Background
        ctx.fillStyle = '#f8fafc';
        ctx.fillRect(0, 0, width, height);

        // Card container
        ctx.fillStyle = '#ffffff';
        ctx.strokeStyle = '#cbd5e1';
        ctx.lineWidth = 2;
        ctx.fillRect(32, 32, width - 64, height - 64);
        ctx.strokeRect(32, 32, width - 64, height - 64);

        // Top accent bar
        ctx.fillStyle = '#b91c1c';
        ctx.fillRect(32, 32, width - 64, 10);

        // Header
        ctx.fillStyle = '#0f172a';
        ctx.font = 'bold 26px system-ui, -apple-system, sans-serif';
        ctx.fillText('TRANSKRIP NILAI NIHONGO STEP', 64, 92);

        ctx.fillStyle = '#475569';
        ctx.font = '16px system-ui, -apple-system, sans-serif';
        ctx.fillText(`Peserta: ${cfg.studentName || '-'}   |   Target: ${cfg.targetLabel || '-'}`, 64, 124);
        ctx.fillText(`Periode: ${cfg.periodLabel || '-'}   |   Terbit: ${cfg.issuedAt || '-'}`, 64, 148);

        // Overall badge box
        ctx.fillStyle = '#fef2f2';
        ctx.strokeStyle = '#fecaca';
        ctx.fillRect(width - 280, 64, 216, 86);
        ctx.strokeRect(width - 280, 64, 216, 86);
        ctx.fillStyle = '#991b1b';
        ctx.font = 'bold 13px system-ui, -apple-system, sans-serif';
        ctx.fillText('RATA-RATA AKHIR', width - 262, 90);
        ctx.font = 'bold 26px system-ui, -apple-system, sans-serif';
        const avgText = cfg.overallAvg !== null && cfg.overallAvg !== undefined ? `${cfg.overallAvg}/100 (${cfg.overallPred})` : 'Belum Dinilai';
        ctx.fillText(avgText, width - 262, 128);

        // Table header
        let y = 190;
        ctx.fillStyle = '#f1f5f9';
        ctx.fillRect(64, y, width - 128, 40);
        ctx.fillStyle = '#0f172a';
        ctx.font = 'bold 14px system-ui, -apple-system, sans-serif';
        ctx.fillText('No', 78, y + 25);
        ctx.fillText('Aspek / Mata Pelajaran', 120, y + 25);
        ctx.fillText('Aktivitas', 470, y + 25);
        ctx.fillText('Nilai', 740, y + 25);
        ctx.fillText('Predikat', 835, y + 25);

        y += 40;
        aspects.forEach((a, idx) => {
            ctx.fillStyle = idx % 2 === 0 ? '#ffffff' : '#f8fafc';
            ctx.fillRect(64, y, width - 128, 48);
            ctx.strokeStyle = '#e2e8f0';
            ctx.beginPath();
            ctx.moveTo(64, y + 48);
            ctx.lineTo(width - 64, y + 48);
            ctx.stroke();

            ctx.fillStyle = '#0f172a';
            ctx.font = '14px system-ui, -apple-system, sans-serif';
            ctx.fillText(String(a.no || idx + 1), 78, y + 30);
            ctx.font = 'bold 14px system-ui, -apple-system, sans-serif';
            ctx.fillText(String(a.name || '').slice(0, 38), 120, y + 30);
            ctx.font = '13px system-ui, -apple-system, sans-serif';
            ctx.fillStyle = '#475569';
            ctx.fillText(String(a.activity || '').slice(0, 28), 470, y + 30);
            ctx.fillStyle = '#0f172a';
            ctx.font = 'bold 15px system-ui, -apple-system, sans-serif';
            ctx.fillText(a.score !== null && a.score !== undefined ? String(a.score) : '—', 748, y + 30);
            ctx.fillText(String(a.predicate || '-'), 835, y + 30);
            y += 48;
        });

        // Sensei summary snippet
        const summary = (perfEl?.textContent || '').trim();
        ctx.fillStyle = '#334155';
        ctx.font = 'bold 14px system-ui, -apple-system, sans-serif';
        ctx.fillText('Catatan Sensei AI:', 64, y + 42);
        ctx.font = '14px system-ui, -apple-system, sans-serif';
        const snippet = summary ? summary.slice(0, 145) + (summary.length > 145 ? '...' : '') : 'Terus jaga konsistensi belajar harian dan tinjau Mistake Vault.';
        ctx.fillText(snippet, 64, y + 68);

        const link = document.createElement('a');
        link.download = `raport-nihongo-step-${cfg.periodType || 'weekly'}.png`;
        link.href = canvas.toDataURL('image/png');
        link.click();
    }

    btn?.addEventListener('click', generateReport);
    printPdfBtn?.addEventListener('click', () => window.print());
    downloadPngBtn?.addEventListener('click', exportRaportPng);
}());
