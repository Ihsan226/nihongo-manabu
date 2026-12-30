(function () {
    const cfg = window.kaiwaConfig || {};
    const turns = Array.isArray(cfg.turns) ? cfg.turns : [];
    if (!turns.length) return;

    const chatBox = document.getElementById('kaiwaChatBox');
    const optionsEl = document.getElementById('kaiwaOptions');
    const feedbackEl = document.getElementById('kaiwaFeedback');
    const nextBtn = document.getElementById('kaiwaNextBtn');
    const progressEl = document.getElementById('kaiwaProgress');
    const controlsEl = document.getElementById('kaiwaControls');
    const resultEl = document.getElementById('kaiwaResult');
    const finalScoreEl = document.getElementById('kaiwaFinalScore');
    const summaryList = document.getElementById('kaiwaSummaryList');
    const retryBtn = document.getElementById('kaiwaRetryBtn');
    const showSubToggle = document.getElementById('kaiwaShowSub');
    const rateSelect = document.getElementById('kaiwaRate');

    let turnIndex = 0;
    let turnAnswered = false;
    let userAnswers = [];

    function escHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function normalizeOptions(turn) {
        const raw = Array.isArray(turn?.options)
            ? turn.options
            : (Array.isArray(turn?.choices) ? turn.choices : []);
        return raw.map((o) => ({
            tone: String(o.tone ?? o.register ?? 'Standar'),
            score: Number(o.score ?? o.points ?? 0),
            jp: String(o.jp ?? o.text ?? ''),
            romaji: String(o.romaji ?? ''),
            arti: String(o.arti ?? o.meaning ?? ''),
            feedback: String(o.feedback ?? o.explanation ?? ''),
        }));
    }

    function speak(text) {
        try {
            if (!text) return;
            const rate = parseFloat(rateSelect?.value || '1.0') || 1.0;
            if (window.NihongoAudio) {
                window.NihongoAudio.speak(text, { rate });
                return;
            }
            if (!('speechSynthesis' in window)) return;
            window.speechSynthesis.cancel();
            const u = new SpeechSynthesisUtterance(text);
            u.lang = 'ja-JP';
            u.rate = rate;
            window.speechSynthesis.speak(u);
        } catch (_) {
            // Abaikan error TTS agar alur dialog tidak terhenti
        }
    }

    function appendBubble(who, name, jp, romaji, arti) {
        const iconSpeaker = window.NihongoIcons ? window.NihongoIcons.svg('volume-2', 14) : '';
        const div = document.createElement('div');
        div.className = `kaiwa-bubble ${who}`;
        div.innerHTML = `
            <div class="kaiwa-bubble-head">
                <strong>${escHtml(name)}</strong>
                <button type="button" class="audio-btn small" title="Putar suara" aria-label="Putar suara">${iconSpeaker}</button>
            </div>
            <p class="kaiwa-jp">${escHtml(jp)}</p>
            <div class="kaiwa-sub">
                <small class="kaiwa-rm">${escHtml(romaji)}</small>
                <small class="kaiwa-id">${escHtml(arti)}</small>
            </div>
        `;
        div.querySelector('.audio-btn').addEventListener('click', () => speak(jp));
        chatBox.appendChild(div);
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    function updateSubVisibility() {
        const show = showSubToggle?.checked ?? true;
        chatBox.classList.toggle('hide-sub', !show);
        optionsEl.classList.toggle('hide-sub', !show);
    }

    function renderTurn() {
        const turn = turns[turnIndex];
        if (!turn) {
            showResult();
            return;
        }
        progressEl.textContent = `Giliran ${turnIndex + 1} / ${turns.length}`;
        turnAnswered = false;
        feedbackEl.hidden = true;
        nextBtn.hidden = true;
        nextBtn.disabled = true;
        nextBtn.style.display = 'none';

        appendBubble('npc', turn.npc_name || 'Lawan Bicara', turn.npc_jp || '', turn.npc_romaji || '', turn.npc_arti || '');
        speak(turn.npc_jp || '');

        optionsEl.innerHTML = '';
        const turnOptions = normalizeOptions(turn);
        const shuffled = [...turnOptions].sort(() => Math.random() - 0.5);

        shuffled.forEach((opt) => {
            const iconMic = window.NihongoIcons ? window.NihongoIcons.svg('mic', 14) : '';
            const card = document.createElement('div');
            card.className = 'kaiwa-option-card';
            card.setAttribute('role', 'button');
            card.setAttribute('tabindex', '0');
            card.innerHTML = `
                <div class="vocab-head" style="justify-content:space-between; margin-bottom:4px;">
                    <span class="badge-category">${escHtml(opt.tone)}</span>
                    <button type="button" class="button secondary kaiwa-mic-btn" style="min-height:30px; padding:4px 10px; font-size:.78rem;">${iconMic}<span>Latih Ucap</span></button>
                </div>
                <strong class="kaiwa-jp">${escHtml(opt.jp)}</strong>
                <div class="kaiwa-sub">
                    <small>${escHtml(opt.romaji)}</small>
                    <small>${escHtml(opt.arti)}</small>
                </div>
                <div class="speech-result" hidden></div>
                <div class="kaiwa-speech-action" hidden style="margin-top:8px; text-align:right;">
                    <button type="button" class="button primary kaiwa-pick-next-btn" style="min-height:34px; padding:6px 14px; font-size:.82rem;">Pilih &amp; Lanjut →</button>
                </div>
            `;
            const micBtn = card.querySelector('.kaiwa-mic-btn');
            const speechRes = card.querySelector('.speech-result');
            const speechAction = card.querySelector('.kaiwa-speech-action');
            const pickNextBtn = card.querySelector('.kaiwa-pick-next-btn');

            if (speechRes && speechAction) {
                const observer = new MutationObserver(() => {
                    if (!speechRes.hidden && speechRes.querySelector('.speech-badge')) {
                        speechAction.hidden = false;
                    }
                });
                observer.observe(speechRes, { attributes: true, childList: true, subtree: true });
            }

            micBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (window.NihongoSpeechChecker) {
                    window.NihongoSpeechChecker.check(opt.jp, speechRes, micBtn);
                }
            });

            pickNextBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                chooseOption(turn, turnOptions, opt, card, true);
            });

            card.addEventListener('click', () => chooseOption(turn, turnOptions, opt, card, false));
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    chooseOption(turn, turnOptions, opt, card, false);
                }
            });
            optionsEl.appendChild(card);
        });
        updateSubVisibility();
    }

    function chooseOption(turn, turnOptions, opt, clickedCard, autoAdvance) {
        if (turnAnswered) return;
        turnAnswered = true;

        optionsEl.querySelectorAll('.kaiwa-option-card').forEach((c) => {
            c.style.pointerEvents = 'none';
            c.classList.add('disabled');
        });
        optionsEl.querySelectorAll('button').forEach((b) => { b.disabled = true; });
        clickedCard.classList.add(opt.score >= 10 ? 'best' : (opt.score >= 7 ? 'ok' : 'poor'));

        appendBubble('user', 'Anda', opt.jp, opt.romaji, opt.arti);
        if (!autoAdvance) {
            speak(opt.jp);
        }

        const turnMax = turnOptions.reduce((mx, o) => Math.max(mx, o.score), 0) || 10;
        const bestOpt = turnOptions.reduce((a, b) => (b.score > a.score ? b : a), turnOptions[0]);

        userAnswers.push({
            npc: turn.npc_jp || '',
            chosen: opt,
            best: bestOpt,
            turnMax: turnMax,
        });

        feedbackEl.className = `quiz-feedback ${opt.score >= 7 ? 'correct' : 'wrong'}`;
        feedbackEl.textContent = `[${opt.tone} · +${opt.score}/${turnMax} poin] ${opt.feedback}`;
        feedbackEl.hidden = false;

        nextBtn.textContent = turnIndex + 1 < turns.length ? 'Lanjut ke Giliran Berikutnya →' : 'Lihat Evaluasi Akhir →';
        nextBtn.hidden = false;
        nextBtn.disabled = false;
        nextBtn.style.display = 'inline-flex';

        if (autoAdvance) {
            setTimeout(() => {
                turnIndex++;
                if (turnIndex < turns.length) {
                    renderTurn();
                } else {
                    showResult();
                }
            }, 650);
        } else {
            nextBtn.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    function showResult() {
        controlsEl.hidden = true;
        resultEl.hidden = false;

        const totalUserScore = userAnswers.reduce((sum, item) => sum + Number(item.chosen?.score || 0), 0);
        const maxPossibleScore = userAnswers.reduce((sum, item) => sum + Number(item.turnMax || 0), 0);

        const finalPercent = maxPossibleScore > 0
            ? Math.round((totalUserScore / maxPossibleScore) * 100)
            : 0;
        finalScoreEl.textContent = `${finalPercent}%`;

        const scoreDesc = resultEl.querySelector('.eval-hero p:last-child');
        if (scoreDesc) {
            scoreDesc.textContent = `Skor Kesopanan & Ketepatan Konteks (${totalUserScore} / ${maxPossibleScore} poin)`;
        }

        summaryList.innerHTML = '';
        if (!userAnswers.length) {
            summaryList.innerHTML = '<div class="jlpt-item-card"><p style="margin:0; color:var(--muted);">Belum ada jawaban yang tercatat.</p></div>';
        } else {
            userAnswers.forEach((h, i) => {
                const card = document.createElement('div');
                card.className = 'jlpt-item-card';
                const isBest = h.chosen.jp === h.best.jp;
                card.innerHTML = `
                    <div class="vocab-head">
                        <span class="function-num">${i + 1}</span>
                        <strong>${escHtml(h.npc)}</strong>
                        <span class="romaji-pill" style="margin-left:auto;">${h.chosen.score}/${h.turnMax} poin</span>
                    </div>
                    <div class="${h.chosen.score >= 7 ? 'mistake-good' : 'mistake-bad'}" style="margin-top:8px;">
                        <strong>Pilihan Anda (${escHtml(h.chosen.tone)}):</strong> ${escHtml(h.chosen.jp)}
                    </div>
                    ${!isBest ? `<div class="mistake-good" style="margin-top:6px;"><strong>Saran Paling Sopan (${escHtml(h.best.tone)}):</strong> ${escHtml(h.best.jp)}</div>` : ''}
                    <p style="margin:6px 0 0; color:var(--muted); font-size:.9rem;">${escHtml(h.chosen.feedback)}</p>
                `;
                summaryList.appendChild(card);
            });
        }

        if (cfg.activityUrl) {
            fetch(cfg.activityUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ minutes: 2, reviews: 1, activity_type: 'kaiwa' }),
            }).catch(() => {});
        }
    }

    nextBtn?.addEventListener('click', () => {
        if (!turnAnswered) return;
        turnIndex++;
        if (turnIndex < turns.length) {
            renderTurn();
        } else {
            showResult();
        }
    });

    retryBtn?.addEventListener('click', () => {
        turnIndex = 0;
        turnAnswered = false;
        userAnswers = [];
        chatBox.innerHTML = '';
        resultEl.hidden = true;
        controlsEl.hidden = false;
        renderTurn();
    });

    showSubToggle?.addEventListener('change', updateSubVisibility);
    renderTurn();
}());
