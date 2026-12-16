(function () {
    const cfg = window.kaiwaConfig || {};
    const turns = cfg.turns || [];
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
    let totalScore = 0;
    let history = [];

    function speak(text) {
        if (!text || !('speechSynthesis' in window)) return;
        window.speechSynthesis.cancel();
        const u = new SpeechSynthesisUtterance(text);
        u.lang = 'ja-JP';
        u.rate = parseFloat(rateSelect?.value || '1.0') || 1.0;
        window.speechSynthesis.speak(u);
    }

    function appendBubble(who, name, jp, romaji, arti) {
        const div = document.createElement('div');
        div.className = `kaiwa-bubble ${who}`;
        div.innerHTML = `
            <div class="kaiwa-bubble-head">
                <strong>${name}</strong>
                <button type="button" class="audio-btn small" title="Putar suara">🔊</button>
            </div>
            <p class="kaiwa-jp">${jp}</p>
            <div class="kaiwa-sub">
                <small class="kaiwa-rm">${romaji}</small>
                <small class="kaiwa-id">${arti}</small>
            </div>
        `;
        div.querySelector('.audio-btn').addEventListener('click', () => speak(jp));
        chatBox.appendChild(div);
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    function updateSubVisibility() {
        chatBox.classList.toggle('hide-sub', !(showSubToggle?.checked ?? true));
        optionsEl.classList.toggle('hide-sub', !(showSubToggle?.checked ?? true));
    }

    function renderTurn() {
        const turn = turns[turnIndex];
        progressEl.textContent = `Giliran ${turnIndex + 1} / ${turns.length}`;
        feedbackEl.hidden = true;
        nextBtn.hidden = true;

        appendBubble('npc', turn.npc_name, turn.npc_jp, turn.npc_romaji, turn.npc_arti);
        speak(turn.npc_jp);

        optionsEl.innerHTML = '';
        const shuffled = [...turn.options].sort(() => Math.random() - 0.5);
        shuffled.forEach((opt) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'kaiwa-option-card';
            btn.innerHTML = `
                <div class="vocab-head" style="justify-content:space-between; margin-bottom:4px;">
                    <span class="badge-category">${opt.tone}</span>
                    <span class="button secondary kaiwa-mic-btn" role="button" tabindex="0" style="min-height:28px; padding:3px 10px; font-size:.78rem;">🎤 Latih Ucap</span>
                </div>
                <strong class="kaiwa-jp">${opt.jp}</strong>
                <div class="kaiwa-sub">
                    <small>${opt.romaji}</small>
                    <small>${opt.arti}</small>
                </div>
                <div class="speech-result" hidden></div>
            `;
            const micBtn = btn.querySelector('.kaiwa-mic-btn');
            const speechRes = btn.querySelector('.speech-result');
            micBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (window.NihongoSpeechChecker) {
                    window.NihongoSpeechChecker.check(opt.jp, speechRes, micBtn);
                }
            });
            btn.addEventListener('click', () => chooseOption(turn, opt, btn));
            optionsEl.appendChild(btn);
        });
        updateSubVisibility();
    }

    function chooseOption(turn, opt, clickedBtn) {
        optionsEl.querySelectorAll('button').forEach((b) => { b.disabled = true; });
        clickedBtn.classList.add(opt.score >= 10 ? 'best' : (opt.score >= 7 ? 'ok' : 'poor'));

        appendBubble('user', 'Anda', opt.jp, opt.romaji, opt.arti);
        speak(opt.jp);

        totalScore += Number(opt.score || 0);
        const bestOpt = turn.options.reduce((a, b) => (b.score > a.score ? b : a), turn.options[0]);
        history.push({ npc: turn.npc_jp, chosen: opt, best: bestOpt });

        feedbackEl.className = `quiz-feedback ${opt.score >= 7 ? 'correct' : 'wrong'}`;
        feedbackEl.textContent = `[${opt.tone}] ${opt.feedback}`;
        feedbackEl.hidden = false;

        nextBtn.textContent = turnIndex + 1 < turns.length ? 'Lanjut ke Giliran Berikutnya →' : 'Lihat Evaluasi Akhir →';
        nextBtn.hidden = false;
    }

    function showResult() {
        controlsEl.hidden = true;
        resultEl.hidden = false;
        const maxScore = turns.length * 10;
        const pct = Math.round((totalScore / maxScore) * 100);
        finalScoreEl.textContent = `${pct}%`;

        summaryList.innerHTML = '';
        history.forEach((h, i) => {
            const card = document.createElement('div');
            card.className = 'jlpt-item-card';
            card.innerHTML = `
                <div class="vocab-head">
                    <span class="function-num">${i + 1}</span>
                    <strong>${h.npc}</strong>
                </div>
                <div class="${h.chosen.score >= 7 ? 'mistake-good' : 'mistake-bad'}" style="margin-top:8px;">
                    <strong>Pilihan Anda (${h.chosen.tone}):</strong> ${h.chosen.jp}
                </div>
                ${h.chosen.jp !== h.best.jp ? `<div class="mistake-good"><strong>Saran Paling Sopan (${h.best.tone}):</strong> ${h.best.jp}</div>` : ''}
                <p style="margin:6px 0 0; color:var(--muted); font-size:.9rem;">${h.chosen.feedback}</p>
            `;
            summaryList.appendChild(card);
        });

        if (cfg.activityUrl) {
            fetch(cfg.activityUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ minutes: 2, reviews: 1, activity_type: 'kaiwa' }),
            }).catch(() => {});
        }
    }

    nextBtn?.addEventListener('click', () => {
        turnIndex++;
        if (turnIndex < turns.length) {
            renderTurn();
        } else {
            showResult();
        }
    });

    retryBtn?.addEventListener('click', () => {
        turnIndex = 0;
        totalScore = 0;
        history = [];
        chatBox.innerHTML = '';
        resultEl.hidden = true;
        controlsEl.hidden = false;
        renderTurn();
    });

    showSubToggle?.addEventListener('change', updateSubVisibility);
    renderTurn();
}());
