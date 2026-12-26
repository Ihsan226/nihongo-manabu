(function () {
    'use strict';

    const cfg = window.writingConfig || {};
    const allItems = Array.isArray(cfg.writingItems) ? cfg.writingItems : [];
    const topics = Array.isArray(cfg.sakubunTopics) ? cfg.sakubunTopics : [];
    const userId = Number(cfg.userId || 0);

    const PRACTICED_KEY = 'nihongo-writing-practiced-v1';
    const GUEST_HISTORY_KEY = 'nihongo-sakubun-history-v1';

    function speakJapanese(text, rate) {
        const clean = String(text || '').trim();
        if (!clean) return;
        const speed = Number(rate) || 0.9;
        if (window.NihongoAudio && typeof window.NihongoAudio.speak === 'function') {
            window.NihongoAudio.speak(clean, { rate: speed });
            return;
        }
        if ('speechSynthesis' in window && typeof window.SpeechSynthesisUtterance === 'function') {
            try {
                window.speechSynthesis.cancel();
                const utter = new SpeechSynthesisUtterance(clean);
                utter.lang = 'ja-JP';
                utter.rate = speed;
                window.speechSynthesis.speak(utter);
            } catch (_) {}
        }
    }

    function escapeHtml(value) {
        return String(value || '').replace(/[&<>"']/g, (ch) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;',
        })[ch]);
    }

    function inlineMarkdown(value) {
        return value
            .replace(/`([^`]+)`/g, '<code>$1</code>')
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
            .replace(/\*(.+?)\*/g, '<em>$1</em>');
    }

    function renderMarkdownInto(element, rawText) {
        if (!element) return;
        const lines = escapeHtml(rawText || '').split(/\r?\n/);
        const output = [];
        let listOpen = false;
        lines.forEach((line) => {
            const bullet = line.match(/^\s*[-*]\s+(.+)$/);
            if (bullet) {
                if (!listOpen) {
                    output.push('<ul>');
                    listOpen = true;
                }
                output.push(`<li>${inlineMarkdown(bullet[1])}</li>`);
            } else {
                if (listOpen) {
                    output.push('</ul>');
                    listOpen = false;
                }
                if (line.trim() !== '') {
                    output.push(`<p>${inlineMarkdown(line)}</p>`);
                }
            }
        });
        if (listOpen) output.push('</ul>');
        element.innerHTML = output.join('');
    }

    function syncCsrf(payload) {
        if (!payload || !payload.csrfToken || !payload.csrfHash) return;
        document.querySelectorAll('input[type="hidden"]').forEach((field) => {
            if (field.name === payload.csrfToken) {
                field.value = payload.csrfHash;
            }
        });
    }

    // =========================================================
    // 0. MAIN TABS (GENKOUYOUSHI VS SAKUBUN)
    // =========================================================
    const tabBtns = document.querySelectorAll('[data-writing-tab]');
    const genkouTabEl = document.getElementById('writingTabGenkou');
    const sakubunTabEl = document.getElementById('writingTabSakubun');

    function switchMainTab(tabName) {
        const isSakubun = tabName === 'sakubun';
        tabBtns.forEach((btn) => {
            const active = btn.dataset.writingTab === (isSakubun ? 'sakubun' : 'genkou');
            btn.classList.toggle('active', active);
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        if (genkouTabEl) genkouTabEl.hidden = isSakubun;
        if (sakubunTabEl) sakubunTabEl.hidden = !isSakubun;
    }

    tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            switchMainTab(btn.dataset.writingTab);
        });
    });
    if (window.location.hash === '#sakubun') {
        switchMainTab('sakubun');
    }

    // =========================================================
    // 1. MODE MULTI-KOTAK GENKOUYOUSHI
    // =========================================================
    const practicedChip = document.getElementById('writingPracticedChip');
    const counterEl = document.getElementById('genkouCounter');
    const levelPillEl = document.getElementById('genkouLevelPill');
    const jenisPillEl = document.getElementById('genkouJenisPill');
    const charCountPillEl = document.getElementById('genkouCharCountPill');
    const useKanaToggle = document.getElementById('genkouUseKanaToggle');

    const guidedTargetBox = document.getElementById('genkouGuidedTarget');
    const targetWordEl = document.getElementById('genkouTargetWord');
    const targetReadingEl = document.getElementById('genkouTargetReading');
    const targetRomajiEl = document.getElementById('genkouTargetRomaji');
    const targetMeaningEl = document.getElementById('genkouTargetMeaning');

    const dictationMaskBox = document.getElementById('genkouDictationMask');
    const maskDotsEl = document.getElementById('genkouMaskDots');
    const dictationClueEl = document.getElementById('genkouDictationClue');

    const audioBtn = document.getElementById('genkouAudioBtn');
    const slowAudioBtn = document.getElementById('genkouSlowAudioBtn');
    const guideBtn = document.getElementById('genkouGuideBtn');
    const checkBtn = document.getElementById('genkouCheckBtn');
    const prevBtn = document.getElementById('genkouPrevBtn');
    const shuffleBtn = document.getElementById('genkouShuffleBtn');
    const nextBtn = document.getElementById('genkouNextBtn');
    const feedbackEl = document.getElementById('genkouFeedback');

    let practicedWords = [];
    try {
        practicedWords = JSON.parse(localStorage.getItem(PRACTICED_KEY) || '[]');
        if (!Array.isArray(practicedWords)) practicedWords = [];
    } catch (_) {
        practicedWords = [];
    }

    function updatePracticedBadge() {
        if (practicedChip) {
            practicedChip.textContent = `${practicedWords.length} kata dilatih`;
        }
    }

    function markPracticed(wordKey) {
        if (!wordKey) return;
        if (!practicedWords.includes(wordKey)) {
            practicedWords.push(wordKey);
            try {
                localStorage.setItem(PRACTICED_KEY, JSON.stringify(practicedWords.slice(-200)));
            } catch (_) {}
            updatePracticedBadge();
        }
        if (cfg.activityUrl) {
            fetch(cfg.activityUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ minutes: 0, reviews: 1 }),
            }).catch(() => {});
        }
    }

    let currentFilter = 'all';
    let deck = [...allItems];
    let currentIndex = 0;
    let genkouMode = 'guided'; // 'guided' | 'dictation'
    let preferredGuide = true;
    let answerRevealed = false;

    const multiPad = window.NihongoDrawingPad ? window.NihongoDrawingPad.initMulti({
        containerId: 'genkouyoushiGrid',
        clearBtnId: 'genkouClearBtn',
        undoBtnId: 'genkouUndoBtn',
        guideBtnId: 'genkouGuideBtn',
        initialShowGuide: true,
        onGuideToggle: (nextVisible) => {
            if (genkouMode === 'dictation' && !answerRevealed) {
                return;
            }
            preferredGuide = nextVisible;
            multiPad.setShowGuide(preferredGuide);
            syncGuideButton();
        },
    }) : null;

    function getActiveItem() {
        return deck[currentIndex] || null;
    }

    function getActiveTargetText(item) {
        if (!item) return '';
        if (useKanaToggle && useKanaToggle.checked && item.reading) {
            return item.reading;
        }
        return item.target || '';
    }

    function syncGuideButton() {
        if (!guideBtn || !multiPad) return;
        if (genkouMode === 'dictation' && !answerRevealed) {
            guideBtn.disabled = true;
            guideBtn.textContent = '🔒 Panduan Tersembunyi (Dikte)';
            guideBtn.setAttribute('aria-pressed', 'false');
            return;
        }
        guideBtn.disabled = false;
        const active = multiPad.getShowGuide();
        guideBtn.textContent = active ? '👁️ Panduan Bayangan: On' : '👁️ Panduan Bayangan: Off';
        guideBtn.setAttribute('aria-pressed', active ? 'true' : 'false');
    }

    function renderCurrentItem() {
        const item = getActiveItem();
        if (!item) {
            if (counterEl) counterEl.textContent = '0 / 0';
            if (targetWordEl) targetWordEl.textContent = '—';
            if (multiPad) multiPad.setText('');
            return;
        }

        const drawText = getActiveTargetText(item);
        const charCount = Array.from(drawText.normalize('NFC').replace(/\s+/g, '')).length;
        const isHiddenDictation = genkouMode === 'dictation' && !answerRevealed;

        if (counterEl) counterEl.textContent = `${currentIndex + 1} / ${deck.length}`;
        if (levelPillEl) levelPillEl.textContent = item.level || 'N5';
        if (jenisPillEl) jenisPillEl.textContent = item.jenis || 'Kosakata';
        if (charCountPillEl) charCountPillEl.textContent = `${charCount} kotak`;

        if (targetWordEl) targetWordEl.textContent = drawText;
        if (targetReadingEl) {
            targetReadingEl.textContent = item.reading && item.reading !== drawText ? item.reading : drawText;
        }
        if (targetRomajiEl) targetRomajiEl.textContent = item.romaji || '';
        if (targetMeaningEl) targetMeaningEl.textContent = item.arti || '';

        if (maskDotsEl) {
            maskDotsEl.textContent = Array.from({ length: charCount }, () => '●').join(' ');
        }
        if (dictationClueEl) {
            dictationClueEl.textContent = item.arti ? `Petunjuk arti: ${item.arti}` : 'Dengarkan audio dengan saksama.';
        }

        if (guidedTargetBox) guidedTargetBox.hidden = isHiddenDictation;
        if (dictationMaskBox) dictationMaskBox.hidden = !isHiddenDictation;

        if (multiPad) {
            multiPad.setText(drawText, {
                showGuide: isHiddenDictation ? false : preferredGuide,
            });
        }

        if (feedbackEl) {
            feedbackEl.hidden = true;
            feedbackEl.textContent = '';
        }
        syncGuideButton();
    }

    function applyFilter(filterKey) {
        currentFilter = filterKey;
        if (filterKey === 'word_n5') {
            deck = allItems.filter((it) => it.kind === 'word' && it.level === 'N5');
        } else if (filterKey === 'word_n4') {
            deck = allItems.filter((it) => it.kind === 'word' && it.level === 'N4');
        } else if (filterKey === 'sentence') {
            deck = allItems.filter((it) => it.kind === 'sentence');
        } else {
            deck = [...allItems];
        }
        if (!deck.length) deck = [...allItems];
        currentIndex = 0;
        answerRevealed = false;
        renderCurrentItem();
    }

    document.querySelectorAll('[data-genkou-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('[data-genkou-filter]').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            applyFilter(btn.dataset.genkouFilter || 'all');
        });
    });

    document.querySelectorAll('[data-genkou-mode]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('[data-genkou-mode]').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            genkouMode = btn.dataset.genkouMode === 'dictation' ? 'dictation' : 'guided';
            answerRevealed = false;
            renderCurrentItem();
            if (genkouMode === 'dictation') {
                const item = getActiveItem();
                if (item) speakJapanese(item.reading || item.target, 0.88);
            }
        });
    });

    useKanaToggle?.addEventListener('change', () => {
        answerRevealed = false;
        renderCurrentItem();
    });

    audioBtn?.addEventListener('click', () => {
        const item = getActiveItem();
        if (item) speakJapanese(item.reading || item.target, 0.9);
    });

    slowAudioBtn?.addEventListener('click', () => {
        const item = getActiveItem();
        if (item) speakJapanese(item.reading || item.target, 0.66);
    });

    checkBtn?.addEventListener('click', () => {
        const item = getActiveItem();
        if (!item) return;
        const drawText = getActiveTargetText(item);

        answerRevealed = true;
        if (guidedTargetBox) guidedTargetBox.hidden = false;
        if (dictationMaskBox) dictationMaskBox.hidden = true;

        if (multiPad) {
            multiPad.setShowGuide(true);
        }
        syncGuideButton();

        if (feedbackEl) {
            const wroteSomething = multiPad ? multiPad.hasStrokes() : true;
            feedbackEl.className = wroteSomething ? 'quiz-feedback correct' : 'quiz-feedback wrong';
            feedbackEl.innerHTML = wroteSomething
                ? `✅ Jawaban target: <strong>${escapeHtml(drawText)}</strong> (${escapeHtml(item.romaji || '')} — ${escapeHtml(item.arti || '')}). Bandingkan tulisanmu dengan bayangan panduan di tiap kotak!`
                : `💡 Jawaban target: <strong>${escapeHtml(drawText)}</strong> (${escapeHtml(item.romaji || '')}). Kamu belum menggambar di kotak—coba tulis mengikuti bayangan panduan!`;
            feedbackEl.hidden = false;
        }

        markPracticed(item.target);
        speakJapanese(item.reading || item.target, 0.9);
    });

    prevBtn?.addEventListener('click', () => {
        if (!deck.length) return;
        currentIndex = (currentIndex - 1 + deck.length) % deck.length;
        answerRevealed = false;
        renderCurrentItem();
    });

    nextBtn?.addEventListener('click', () => {
        if (!deck.length) return;
        currentIndex = (currentIndex + 1) % deck.length;
        answerRevealed = false;
        renderCurrentItem();
        if (genkouMode === 'dictation') {
            const item = getActiveItem();
            if (item) speakJapanese(item.reading || item.target, 0.88);
        }
    });

    shuffleBtn?.addEventListener('click', () => {
        if (deck.length < 2) return;
        for (let i = deck.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [deck[i], deck[j]] = [deck[j], deck[i]];
        }
        currentIndex = 0;
        answerRevealed = false;
        renderCurrentItem();
    });

    updatePracticedBadge();
    renderCurrentItem();

    // =========================================================
    // 2. MODE SAKUBUN (KOREKSI SENSEI AI)
    // =========================================================
    const topicTitleEl = document.getElementById('sakubunTopicTitle');
    const topicLevelEl = document.getElementById('sakubunTopicLevel');
    const topicPromptEl = document.getElementById('sakubunTopicPrompt');
    const hintsRowEl = document.getElementById('sakubunHintsRow');
    const topicPillBtns = document.querySelectorAll('[data-topic-index]');

    const sakubunForm = document.getElementById('sakubunForm');
    const sakubunInput = document.getElementById('sakubunInput');
    const sakubunCharCount = document.getElementById('sakubunCharCount');
    const sakubunSampleBtn = document.getElementById('sakubunSampleBtn');
    const sakubunSpeakInputBtn = document.getElementById('sakubunSpeakInputBtn');
    const sakubunSubmitBtn = document.getElementById('sakubunSubmitBtn');
    const sakubunResetBtn = document.getElementById('sakubunResetBtn');

    const resultCard = document.getElementById('sakubunResultCard');
    const sourceBadgeEl = document.getElementById('sakubunSourceBadge');
    const correctedTextEl = document.getElementById('sakubunCorrectedText');
    const translationTextEl = document.getElementById('sakubunTranslationText');
    const explanationBodyEl = document.getElementById('sakubunExplanationBody');
    const speakCorrectedBtn = document.getElementById('sakubunSpeakCorrectedBtn');
    const copyCorrectedBtn = document.getElementById('sakubunCopyCorrectedBtn');

    const historyListEl = document.getElementById('sakubunHistoryList');
    const clearHistoryBtn = document.getElementById('sakubunClearHistoryBtn');

    let activeTopicIndex = Number(cfg.dailyTopicIndex || 0);
    if (activeTopicIndex < 0 || activeTopicIndex >= topics.length) activeTopicIndex = 0;

    function insertIntoTextarea(snippet) {
        if (!sakubunInput) return;
        const start = sakubunInput.selectionStart ?? sakubunInput.value.length;
        const end = sakubunInput.selectionEnd ?? sakubunInput.value.length;
        const before = sakubunInput.value.slice(0, start);
        const after = sakubunInput.value.slice(end);
        sakubunInput.value = before + snippet + after;
        const nextPos = start + snippet.length;
        sakubunInput.focus();
        if (typeof sakubunInput.setSelectionRange === 'function') {
            sakubunInput.setSelectionRange(nextPos, nextPos);
        }
        updateCharCount();
    }

    function updateCharCount() {
        if (sakubunCharCount && sakubunInput) {
            sakubunCharCount.textContent = String(sakubunInput.value.length);
        }
    }

    function renderActiveTopic() {
        const topic = topics[activeTopicIndex];
        if (!topic) return;
        if (topicTitleEl) topicTitleEl.textContent = topic.title || '';
        if (topicLevelEl) topicLevelEl.textContent = `JLPT ${topic.level || 'N5'}`;
        if (topicPromptEl) topicPromptEl.textContent = topic.prompt || '';

        if (hintsRowEl) {
            hintsRowEl.replaceChildren();
            (topic.hints || []).forEach((hint) => {
                const chip = document.createElement('button');
                chip.type = 'button';
                chip.className = 'sakubun-hint-chip';
                chip.textContent = hint;
                chip.title = 'Ketuk untuk menyisipkan ke teks';
                chip.addEventListener('click', () => {
                    insertIntoTextarea(hint.replace(/^〜/, ''));
                });
                hintsRowEl.appendChild(chip);
            });
        }

        topicPillBtns.forEach((btn) => {
            btn.classList.toggle('active', Number(btn.dataset.topicIndex) === activeTopicIndex);
        });
    }

    topicPillBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeTopicIndex = Number(btn.dataset.topicIndex || 0);
            renderActiveTopic();
        });
    });

    document.querySelectorAll('.sakubun-insert-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            insertIntoTextarea(btn.dataset.insert || '');
        });
    });

    sakubunInput?.addEventListener('input', updateCharCount);

    sakubunSampleBtn?.addEventListener('click', () => {
        const topic = topics[activeTopicIndex];
        if (topic && topic.sample && sakubunInput) {
            sakubunInput.value = topic.sample;
            updateCharCount();
            sakubunInput.focus();
        }
    });

    sakubunSpeakInputBtn?.addEventListener('click', () => {
        if (sakubunInput && sakubunInput.value.trim()) {
            speakJapanese(sakubunInput.value.trim(), 0.9);
        }
    });

    sakubunResetBtn?.addEventListener('click', () => {
        if (sakubunInput) {
            sakubunInput.value = '';
            updateCharCount();
            sakubunInput.focus();
        }
    });

    speakCorrectedBtn?.addEventListener('click', () => {
        if (correctedTextEl && correctedTextEl.textContent.trim()) {
            speakJapanese(correctedTextEl.textContent.trim(), 0.9);
        }
    });

    copyCorrectedBtn?.addEventListener('click', () => {
        const text = correctedTextEl ? correctedTextEl.textContent.trim() : '';
        if (!text) return;
        if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
            navigator.clipboard.writeText(text).then(() => {
                copyCorrectedBtn.textContent = '✓ Tersalin';
                setTimeout(() => { copyCorrectedBtn.textContent = '📋 Salin'; }, 1600);
            }).catch(() => {});
        }
    });

    // Riwayat Sakubun (DB untuk user login, localStorage untuk guest / cadangan offline)
    let historyEntries = Array.isArray(cfg.sakubunHistory) ? [...cfg.sakubunHistory] : [];
    function loadGuestHistory() {
        try {
            const raw = JSON.parse(localStorage.getItem(GUEST_HISTORY_KEY) || '[]');
            return Array.isArray(raw) ? raw : [];
        } catch (_) {
            return [];
        }
    }
    if (!historyEntries.length) {
        const localRows = loadGuestHistory();
        if (localRows.length) {
            historyEntries = localRows;
        }
    }

    function saveGuestHistory(entries) {
        try {
            localStorage.setItem(GUEST_HISTORY_KEY, JSON.stringify(entries.slice(0, 20)));
        } catch (_) {}
    }

    function showSakubunResult(data) {
        if (!resultCard) return;
        const source = data.source === 'gemini' ? 'Sensei AI · Gemini' : 'Sensei AI · Analisis Kaidah Lokal';
        if (sourceBadgeEl) sourceBadgeEl.textContent = source;
        if (correctedTextEl) correctedTextEl.textContent = data.corrected_text || '';
        if (translationTextEl) {
            if (data.translation_id) {
                translationTextEl.textContent = `Arti: ${data.translation_id}`;
                translationTextEl.hidden = false;
            } else {
                translationTextEl.hidden = true;
                translationTextEl.textContent = '';
            }
        }
        renderMarkdownInto(explanationBodyEl, data.explanation_md || '');
        resultCard.hidden = false;
    }

    function renderHistoryList() {
        if (!historyListEl) return;
        historyListEl.replaceChildren();

        if (!historyEntries.length) {
            if (clearHistoryBtn) clearHistoryBtn.hidden = true;
            const empty = document.createElement('p');
            empty.className = 'sakubun-history-empty';
            empty.textContent = 'Belum ada riwayat Sakubun. Tulis kalimat di atas lalu klik "Periksa dengan Sensei AI".';
            historyListEl.appendChild(empty);
            return;
        }

        if (clearHistoryBtn) clearHistoryBtn.hidden = false;

        historyEntries.slice(0, 15).forEach((entry) => {
            const card = document.createElement('article');
            card.className = 'sakubun-history-item';

            const head = document.createElement('div');
            head.className = 'vocab-head';
            head.style.justifyContent = 'space-between';

            const titleWrap = document.createElement('div');
            const topicBadge = document.createElement('span');
            topicBadge.className = 'badge-category';
            topicBadge.textContent = entry.topic_title || 'Sakubun';
            const dateSmall = document.createElement('small');
            dateSmall.style.color = 'var(--muted)';
            dateSmall.style.marginLeft = '8px';
            dateSmall.textContent = entry.created_at || '';
            titleWrap.append(topicBadge, dateSmall);

            const actionWrap = document.createElement('div');
            actionWrap.style.display = 'flex';
            actionWrap.style.gap = '6px';

            const listenBtn = document.createElement('button');
            listenBtn.type = 'button';
            listenBtn.className = 'audio-btn small';
            listenBtn.textContent = '🔊';
            listenBtn.title = 'Dengarkan versi perbaikan';
            listenBtn.addEventListener('click', () => {
                speakJapanese(entry.corrected_text || entry.original_text || '', 0.9);
            });

            const loadBtn = document.createElement('button');
            loadBtn.type = 'button';
            loadBtn.className = 'vocab-detail-btn';
            loadBtn.textContent = 'Lihat Koreksi';
            loadBtn.addEventListener('click', () => {
                if (sakubunInput) {
                    sakubunInput.value = entry.original_text || '';
                    updateCharCount();
                }
                showSakubunResult({
                    source: entry.source || 'local',
                    corrected_text: entry.corrected_text || '',
                    translation_id: '',
                    explanation_md: entry.feedback_md || '',
                });
                resultCard?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });

            actionWrap.append(listenBtn, loadBtn);
            head.append(titleWrap, actionWrap);

            const origP = document.createElement('p');
            origP.className = 'sakubun-hist-orig';
            origP.innerHTML = `<small>Tulisanmu:</small> ${escapeHtml(entry.original_text || '')}`;

            const corrP = document.createElement('p');
            corrP.className = 'sakubun-hist-corr';
            corrP.innerHTML = `<small>Perbaikan:</small> ${escapeHtml(entry.corrected_text || '')}`;

            card.append(head, origP, corrP);
            historyListEl.appendChild(card);
        });
    }

    clearHistoryBtn?.addEventListener('click', () => {
        if (userId > 0 && cfg.deleteUrl) {
            fetch(cfg.deleteUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({}),
            })
            .then((r) => r.json())
            .then((res) => syncCsrf(res))
            .catch(() => {});
        }
        historyEntries = [];
        saveGuestHistory([]);
        renderHistoryList();
    });

    sakubunForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const text = (sakubunInput?.value || '').trim();
        if (!text) {
            sakubunInput?.focus();
            return;
        }

        const topic = topics[activeTopicIndex] || {
            key: 'custom',
            title: 'Latihan Sakubun',
            prompt: 'Periksa kalimat bahasa Jepang berikut.',
            level: 'N5-N4',
        };

        const originalBtnText = sakubunSubmitBtn ? sakubunSubmitBtn.textContent : '';
        if (sakubunSubmitBtn) {
            sakubunSubmitBtn.disabled = true;
            sakubunSubmitBtn.textContent = '⏳ Sensei AI sedang memeriksa...';
        }

        try {
            const formData = new FormData(sakubunForm);
            formData.set('text', text);
            formData.set('topic_key', topic.key || 'custom');
            formData.set('topic_title', topic.title || 'Sakubun');
            formData.set('topic_prompt', topic.prompt || '');
            formData.set('level', topic.level || 'N5-N4');

            const response = await fetch(sakubunForm.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
            });
            const payload = await response.json().catch(() => null);
            syncCsrf(payload);

            if (!response.ok || !payload || !payload.ok || !payload.result) {
                throw new Error((payload && payload.error) ? payload.error : 'Gagal memeriksa kalimat. Silakan coba lagi.');
            }

            showSakubunResult(payload.result);
            resultCard?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

            if (payload.entry) {
                historyEntries.unshift(payload.entry);
                historyEntries = historyEntries.slice(0, 20);
                if (userId <= 0 || !payload.saved_to_db) {
                    saveGuestHistory(historyEntries);
                }
                renderHistoryList();
            }
        } catch (err) {
            showSakubunResult({
                source: 'local',
                corrected_text: text,
                translation_id: '',
                explanation_md: `- **Kendala Pemeriksaan**: ${err.message || 'Tidak dapat menghubungi server.'}`,
            });
        } finally {
            if (sakubunSubmitBtn) {
                sakubunSubmitBtn.disabled = false;
                sakubunSubmitBtn.textContent = originalBtnText;
            }
        }
    });

    renderActiveTopic();
    updateCharCount();
    renderHistoryList();
}());
