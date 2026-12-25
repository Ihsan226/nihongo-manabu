(function () {
    const cfg = window.analyzerConfig || {};
    const form = document.getElementById('analyzerForm');
    const input = document.getElementById('analyzerInput');
    const resultEl = document.getElementById('analyzerResult');
    const rubyBox = document.getElementById('analyzerRubyBox');
    const fullRomajiEl = document.getElementById('analyzerFullRomaji');
    const tokenGrid = document.getElementById('analyzerTokenGrid');
    const speakBtn = document.getElementById('analyzerSpeakBtn');

    function speak(text) {
        if (!text) return;
        if (window.NihongoAudio) {
            window.NihongoAudio.speak(text, { rate: 0.92 });
            return;
        }
        if (!('speechSynthesis' in window)) return;
        window.speechSynthesis.cancel();
        const u = new SpeechSynthesisUtterance(text);
        u.lang = 'ja-JP';
        u.rate = 0.92;
        window.speechSynthesis.speak(u);
    }

    function renderTokens(tokens, fullRomaji) {
        resultEl.hidden = false;
        rubyBox.innerHTML = '';
        tokenGrid.innerHTML = '';
        fullRomajiEl.textContent = fullRomaji || '';

        tokens.forEach((t) => {
            if (t.pos === 'tanda') {
                const span = document.createElement('span');
                span.textContent = t.surface;
                rubyBox.appendChild(span);
                return;
            }

            // Furigana <ruby>
            const hasDiff = t.hiragana && t.hiragana !== t.surface;
            if (hasDiff) {
                const ruby = document.createElement('ruby');
                ruby.className = `ruby-token pos-${t.pos}`;
                ruby.innerHTML = `${t.surface}<rt>${t.hiragana}</rt>`;
                rubyBox.appendChild(ruby);
            } else {
                const span = document.createElement('span');
                span.className = `ruby-token pos-${t.pos}`;
                span.textContent = t.surface;
                rubyBox.appendChild(span);
            }

            // Kartu token
            const card = document.createElement(t.pos === 'partikel' && t.particle_romaji ? 'a' : 'div');
            card.className = `analyzer-token-card pos-${t.pos}`;
            if (t.pos === 'partikel' && t.particle_romaji) {
                card.href = `${cfg.particleBaseUrl}/${encodeURIComponent(t.particle_romaji)}`;
            }
            card.innerHTML = `
                <div class="vocab-head" style="justify-content:space-between;">
                    <strong style="font-size:1.45rem;">${t.surface}</strong>
                    <span class="token-pill pos-${t.pos}">${t.jenis_label || t.pos}</span>
                </div>
                <small style="color:var(--muted); display:block; font-weight:700;">
                    ${t.hiragana && t.hiragana !== t.surface ? t.hiragana + ' · ' : ''}${t.romaji || ''}
                </small>
                <p style="margin:8px 0 0; font-weight:700; font-size:.92rem;">${t.meaning || '—'}</p>
                ${t.base_word && t.base_word !== t.surface ? `<small style="color:var(--ink); display:block; margin-top:4px;">Bentuk dasar: <strong>${t.base_word}</strong></small>` : ''}
                ${t.pos === 'partikel' && t.particle_romaji ? `<small style="color:var(--red-dark); display:block; margin-top:4px; font-weight:800;">Buka detail partikel →</small>` : ''}
            `;
            tokenGrid.appendChild(card);
        });
    }

    function runAnalyze() {
        const text = (input?.value || '').trim();
        if (!text || !cfg.parseUrl) return;
        fetch(cfg.parseUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ text }),
        })
        .then((r) => r.json())
        .then((res) => {
            if (res && res.ok) {
                renderTokens(res.tokens || [], res.full_romaji || '');
            }
        })
        .catch(() => {});
    }

    document.querySelectorAll('.analyzer-sample-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            input.value = btn.dataset.sample || '';
            runAnalyze();
        });
    });

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        runAnalyze();
    });

    speakBtn?.addEventListener('click', () => speak(input?.value || ''));

    if (input && input.value.trim() !== '') {
        runAnalyze();
    }
}());
