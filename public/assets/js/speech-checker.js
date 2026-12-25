window.NihongoSpeechChecker = (function () {
    const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;

    function normalizeJapanese(str) {
        if (!str) return '';
        let s = str
            .replace(/[\s。、．，？！?!・「」『』（）()~〜\-]/g, '')
            .trim();
        // Konversi Katakana ke Hiragana agar perbandingan lebih adil
        s = s.replace(/[\u30a1-\u30f6]/g, (ch) => String.fromCharCode(ch.charCodeAt(0) - 0x60));
        return s;
    }

    function levenshtein(a, b) {
        const m = a.length;
        const n = b.length;
        if (m === 0) return n;
        if (n === 0) return m;
        const dp = Array.from({ length: m + 1 }, () => new Array(n + 1).fill(0));
        for (let i = 0; i <= m; i++) dp[i][0] = i;
        for (let j = 0; j <= n; j++) dp[0][j] = j;
        for (let i = 1; i <= m; i++) {
            for (let j = 1; j <= n; j++) {
                const cost = a[i - 1] === b[j - 1] ? 0 : 1;
                dp[i][j] = Math.min(
                    dp[i - 1][j] + 1,
                    dp[i][j - 1] + 1,
                    dp[i - 1][j - 1] + cost
                );
            }
        }
        return dp[m][n];
    }

    function similarityScore(heard, target, altTarget) {
        const h = normalizeJapanese(heard);
        const targets = [normalizeJapanese(target), normalizeJapanese(altTarget)].filter(Boolean);
        if (!h || !targets.length) return 0;

        let best = 0;
        targets.forEach((t) => {
            const maxLen = Math.max(h.length, t.length);
            if (maxLen === 0) return;
            const dist = levenshtein(h, t);
            const pct = Math.max(0, Math.round(((maxLen - dist) / maxLen) * 100));
            if (pct > best) best = pct;
        });
        return best;
    }

    function highlightTarget(target, heard) {
        const tRaw = String(target || '').trim();
        if (!tRaw) return '';
        const hNorm = normalizeJapanese(heard);
        let html = '';
        for (const ch of tRaw) {
            const cNorm = normalizeJapanese(ch);
            if (!cNorm) {
                html += ch;
            } else if (hNorm.includes(cNorm)) {
                html += `<span style="color:#166534;background:#dcfce7;padding:0 2px;border-radius:3px;">${ch}</span>`;
            } else {
                html += `<span style="color:#b42318;text-decoration:underline wavy #b42318;padding:0 2px;">${ch}</span>`;
            }
        }
        return html;
    }

    function renderResult(container, heard, score, targetText) {
        if (!container) return;
        let cls = 'score-low';
        let label = 'Coba Lagi';
        if (score >= 85) {
            cls = 'score-high';
            label = 'Sangat Bagus';
        } else if (score >= 60) {
            cls = 'score-mid';
            label = 'Cukup Baik';
        }
        const diffHtml = targetText ? `<div style="margin-top:4px;font-size:.88rem;">Target: ${highlightTarget(targetText, heard)}</div>` : '';
        container.hidden = false;
        container.innerHTML = `
            <span class="speech-heard">Yang terdengar: <strong>${heard}</strong></span>
            <span class="speech-badge ${cls}">${score}% · ${label}</span>
            ${diffHtml}
        `;
    }

    function check(targetText, resultContainer, btnEl, altTargetText) {
        if (!SpeechRec) {
            if (resultContainer) {
                resultContainer.hidden = false;
                resultContainer.innerHTML = '<span class="speech-badge score-low">Browser / WebView ini belum mendukung Speech Recognition (gunakan Chrome / Edge atau perangkat Android dengan Google Speech).</span>';
            }
            return;
        }

        const rec = new SpeechRec();
        rec.lang = 'ja-JP';
        rec.interimResults = false;
        rec.maxAlternatives = 1;

        const origText = btnEl ? btnEl.textContent : '';
        if (btnEl) {
            btnEl.classList.add('recording');
            btnEl.disabled = true;
            btnEl.textContent = '🎤 Mendengarkan...';
        }
        if (resultContainer) {
            resultContainer.hidden = false;
            resultContainer.innerHTML = '<span class="speech-heard">🎙️ Mendengarkan... silakan ucapkan dalam bahasa Jepang.</span>';
        }

        rec.onresult = (event) => {
            const transcript = event.results?.[0]?.[0]?.transcript || '';
            const score = similarityScore(transcript, targetText, altTargetText || '');
            renderResult(resultContainer, transcript, score, targetText);
        };

        rec.onerror = (event) => {
            if (resultContainer) {
                resultContainer.hidden = false;
                resultContainer.innerHTML = `<span class="speech-badge score-low">Gagal merekam (${event.error || 'izin mikrofon diperlukan'}).</span>`;
            }
        };

        rec.onend = () => {
            if (btnEl) {
                btnEl.classList.remove('recording');
                btnEl.disabled = false;
                btnEl.textContent = origText;
            }
        };

        rec.start();
    }

    return { check, similarityScore, normalizeJapanese };
}());
