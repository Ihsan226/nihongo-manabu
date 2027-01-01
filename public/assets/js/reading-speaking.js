(function () {
    'use strict';

    const cfg = window.NIHONGO_READING_SPEAKING_CONFIG || {};
    const allItems = Array.isArray(cfg.items) ? cfg.items : [];
    const userId = Number(cfg.userId || 0);
    let csrfHash = cfg.csrfHash || '';

    const STORAGE_KEY = 'nihongo-step-rs-practiced-v1';
    let practicedIds = new Set();
    try {
        const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        if (Array.isArray(saved)) practicedIds = new Set(saved.map(String));
    } catch (_) {}

    let activeTab = cfg.activeTab === 'berbicara' ? 'berbicara' : 'membaca';
    let activeFilter = 'all';
    let filteredItems = [...allItems];
    let currentIndex = 0;
    let isUnlocked = false;

    const practicedChipEl = document.getElementById('rsPracticedChip');
    const tabBtns = document.querySelectorAll('[data-rs-tab]');
    const panelMembaca = document.getElementById('rsPanelMembaca');
    const panelBerbicara = document.getElementById('rsPanelBerbicara');
    const filterBtns = document.querySelectorAll('[data-rs-filter]');

    const furiganaToggle = document.getElementById('rsFuriganaToggle');
    const meaningToggle = document.getElementById('rsMeaningToggle');

    const counterEl = document.getElementById('rsCounter');
    const levelPillEl = document.getElementById('rsLevelPill');
    const categoryPillEl = document.getElementById('rsCategoryPill');
    const targetTextEl = document.getElementById('rsTargetText');
    const revealedMetaEl = document.getElementById('rsRevealedMeta');
    const readingTextEl = document.getElementById('rsReadingText');
    const romajiTextEl = document.getElementById('rsRomajiText');
    const meaningTextEl = document.getElementById('rsMeaningText');

    const audioBtn = document.getElementById('rsAudioBtn');
    const slowAudioBtn = document.getElementById('rsSlowAudioBtn');

    const readInputEl = document.getElementById('rsReadInput');
    const checkReadBtn = document.getElementById('rsCheckReadBtn');
    const readFeedbackEl = document.getElementById('rsReadFeedback');
    const markMasteredBtn = document.getElementById('rsMarkMasteredBtn');
    const markRepeatBtn = document.getElementById('rsMarkRepeatBtn');
    const srsStatusEl = document.getElementById('rsSrsStatus');

    const recordBtn = document.getElementById('rsRecordBtn');
    const micStatusEl = document.getElementById('rsMicStatus');
    const speechResultEl = document.getElementById('rsSpeechResult');
    const accuracyBadgeEl = document.getElementById('rsAccuracyBadge');
    const speechFeedbackEl = document.getElementById('rsSpeechFeedbackText');
    const transcriptEl = document.getElementById('rsTranscriptText');
    const unsupportedAlertEl = document.getElementById('rsSpeechUnsupportedAlert');

    const prevBtn = document.getElementById('rsPrevBtn');
    const shuffleBtn = document.getElementById('rsShuffleBtn');
    const nextBtn = document.getElementById('rsNextBtn');

    function setBtnIconText(btn, iconName, text, size) {
        if (!btn) return;
        if (window.NihongoIcons) {
            window.NihongoIcons.setLabel(btn, iconName, text, size || 15);
        } else {
            btn.textContent = text;
        }
    }

    function updatePracticedBadge() {
        if (practicedChipEl) {
            practicedChipEl.textContent = `${practicedIds.size} kata/kalimat dilatih`;
        }
    }

    function markItemPracticed(item) {
        if (!item) return;
        practicedIds.add(String(item.target));
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify([...practicedIds].slice(-300)));
        } catch (_) {}
        updatePracticedBadge();
    }

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function getCurrentItem() {
        if (!filteredItems.length) return null;
        if (currentIndex < 0) currentIndex = filteredItems.length - 1;
        if (currentIndex >= filteredItems.length) currentIndex = 0;
        return filteredItems[currentIndex];
    }

    function renderTargetDisplay(item) {
        if (!targetTextEl || !item) return;
        const showFurigana = Boolean(furiganaToggle?.checked) || isUnlocked;
        const hasDiffReading = item.reading && item.reading !== item.target;

        if (showFurigana && hasDiffReading) {
            targetTextEl.innerHTML = `<ruby>${escapeHtml(item.target)}<rt>${escapeHtml(item.reading)}</rt></ruby>`;
        } else {
            targetTextEl.textContent = item.target;
        }

        const showMeta = Boolean(meaningToggle?.checked) || isUnlocked;
        if (revealedMetaEl) revealedMetaEl.hidden = !showMeta;
        if (readingTextEl) readingTextEl.textContent = item.reading || item.target;
        if (romajiTextEl) romajiTextEl.textContent = item.romaji || '—';
        if (meaningTextEl) meaningTextEl.textContent = item.arti || '—';
    }

    function renderCard() {
        const item = getCurrentItem();
        if (!item) {
            if (counterEl) counterEl.textContent = '0 / 0';
            if (targetTextEl) targetTextEl.textContent = 'Tidak ada item untuk filter ini.';
            if (revealedMetaEl) revealedMetaEl.hidden = true;
            return;
        }

        if (counterEl) counterEl.textContent = `${currentIndex + 1} / ${filteredItems.length}`;
        if (levelPillEl) levelPillEl.textContent = item.level || 'N5';
        if (categoryPillEl) categoryPillEl.textContent = item.category || 'Kosakata';

        isUnlocked = false;
        if (readInputEl) readInputEl.value = '';
        if (readFeedbackEl) {
            readFeedbackEl.hidden = true;
            readFeedbackEl.className = 'quiz-feedback rs-feedback';
            readFeedbackEl.textContent = '';
        }
        if (srsStatusEl) srsStatusEl.textContent = '';
        if (speechResultEl) speechResultEl.hidden = true;

        if (cfg.tutorUrl) {
            const prompt = `Tolong jelaskan tata bahasa, partikel, dan tips pelafalan untuk kalimat/kata berikut (${item.level || 'N5'}): "${item.target}" (${item.reading || ''}) — "${item.arti || ''}".`;
            const aiHref = `${cfg.tutorUrl}?q=${encodeURIComponent(prompt)}`;
            document.querySelectorAll('.rs-ask-ai-link').forEach((lnk) => {
                lnk.setAttribute('href', aiHref);
            });
        }

        renderTargetDisplay(item);
    }

    function applyFilter(filterKey) {
        activeFilter = filterKey || 'all';
        filterBtns.forEach((b) => b.classList.toggle('active', b.dataset.rsFilter === activeFilter));

        if (activeFilter === 'all') {
            filteredItems = [...allItems];
        } else if (activeFilter === 'ssw') {
            filteredItems = allItems.filter((it) => Boolean(it.is_ssw));
        } else {
            filteredItems = allItems.filter((it) => it.level === activeFilter);
        }
        currentIndex = 0;
        renderCard();
    }

    function switchTab(tabName) {
        activeTab = tabName === 'berbicara' ? 'berbicara' : 'membaca';
        tabBtns.forEach((btn) => {
            const isTarget = btn.dataset.rsTab === activeTab;
            btn.classList.toggle('active', isTarget);
            btn.setAttribute('aria-selected', isTarget ? 'true' : 'false');
        });
        if (panelMembaca) panelMembaca.hidden = activeTab !== 'membaca';
        if (panelBerbicara) panelBerbicara.hidden = activeTab !== 'berbicara';
    }

    tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => switchTab(btn.dataset.rsTab));
    });

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => applyFilter(btn.dataset.rsFilter));
    });

    [furiganaToggle, meaningToggle].forEach((el) => {
        el?.addEventListener('change', () => {
            const item = getCurrentItem();
            if (item) renderTargetDisplay(item);
        });
    });

    function playCurrentAudio(rate) {
        const item = getCurrentItem();
        if (!item) return;
        const textToSpeak = item.reading || item.target;
        if (window.NihongoAudio) {
            window.NihongoAudio.speak(textToSpeak, { rate });
        }
    }

    audioBtn?.addEventListener('click', () => playCurrentAudio(0.92));
    slowAudioBtn?.addEventListener('click', () => playCurrentAudio(0.75));

    // =========================================================
    // TAB 1: LATIHAN MEMBACA (YOMU)
    // =========================================================
    function normalizeReadingInput(str) {
        return String(str || '')
            .toLowerCase()
            .trim()
            .replace(/[。、.,!?！？\s　\-・]/g, '')
            .replace(/[\u30a1-\u30f6]/g, (ch) => String.fromCharCode(ch.charCodeAt(0) - 0x60));
    }

    function checkReadingOrUnlock() {
        const item = getCurrentItem();
        if (!item) return;

        isUnlocked = true;
        renderTargetDisplay(item);
        markItemPracticed(item);

        const rawUser = (readInputEl?.value || '').trim();
        if (readFeedbackEl) {
            if (!rawUser) {
                readFeedbackEl.hidden = false;
                readFeedbackEl.className = 'quiz-feedback rs-feedback';
                readFeedbackEl.textContent = `Cara baca: ${item.reading} (${item.romaji}) — "${item.arti}"`;
            } else {
                const userNorm = normalizeReadingInput(rawUser);
                const kanaNorm = normalizeReadingInput(item.reading);
                const romajiNorm = normalizeReadingInput(item.romaji);
                const targetNorm = normalizeReadingInput(item.target);
                const isExact = userNorm === kanaNorm || userNorm === romajiNorm || userNorm === targetNorm;

                readFeedbackEl.hidden = false;
                readFeedbackEl.className = isExact
                    ? 'quiz-feedback rs-feedback correct'
                    : 'quiz-feedback rs-feedback wrong';
                readFeedbackEl.textContent = isExact
                    ? `Tepat! Cara bacanya "${item.reading}" (${item.romaji}).`
                    : `Belum tepat. Cara baca yang benar: "${item.reading}" (${item.romaji}).`;
            }
        }
        playCurrentAudio(0.92);
    }

    checkReadBtn?.addEventListener('click', checkReadingOrUnlock);
    readInputEl?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            checkReadingOrUnlock();
        }
    });

    async function submitSelfRate(ease) {
        const item = getCurrentItem();
        if (!item) return;
        markItemPracticed(item);
        isUnlocked = true;
        renderTargetDisplay(item);

        if (userId > 0 && cfg.srsReviewUrl) {
            if (srsStatusEl) srsStatusEl.textContent = 'Menyimpan progres ke SRS...';
            try {
                const resp = await fetch(cfg.srsReviewUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfHash,
                    },
                    body: JSON.stringify({
                        item_type: 'kosakata',
                        item_id: 'rs_' + item.target,
                        label: `${item.target} (${item.arti})`,
                        ease: ease,
                    }),
                });
                const res = await resp.json().catch(() => null);
                if (res && res.csrfHash) csrfHash = res.csrfHash;
                if (srsStatusEl) {
                    srsStatusEl.textContent = (res && res.ok)
                        ? (ease === 'good' ? 'Tercatat "Saya Bisa" ke SRS!' : 'Tercatat "Perlu Ulang" ke SRS!')
                        : 'Progres latihan dicatat secara lokal.';
                }
            } catch (_) {
                if (srsStatusEl) srsStatusEl.textContent = 'Progres latihan dicatat secara lokal.';
            }
        } else if (srsStatusEl) {
            srsStatusEl.textContent = ease === 'good'
                ? 'Ditandai "Saya Bisa". Masuk akun untuk sinkronisasi SRS.'
                : 'Ditandai "Perlu Ulang".';
        }
    }

    markMasteredBtn?.addEventListener('click', () => submitSelfRate('good'));
    markRepeatBtn?.addEventListener('click', () => submitSelfRate('hard'));

    // =========================================================
    // TAB 2: LATIHAN BERBICARA (HANASU / SHADOWING)
    // =========================================================
    const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
    let recognition = null;
    let isRecording = false;

    function normalizeJapaneseSpeech(str) {
        return String(str || '')
            .trim()
            .replace(/[。、.,!?！？\s　・〜～「」『』()（）]/g, '')
            .replace(/[\u30a1-\u30f6]/g, (ch) => String.fromCharCode(ch.charCodeAt(0) - 0x60));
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

    function calcSpeechAccuracy(transcript, item) {
        const normSpoken = normalizeJapaneseSpeech(transcript);
        if (!normSpoken) return 0;

        const candidates = [
            normalizeJapaneseSpeech(item.target),
            normalizeJapaneseSpeech(item.reading),
        ].filter(Boolean);

        let best = 0;
        candidates.forEach((cand) => {
            const maxLen = Math.max(normSpoken.length, cand.length);
            if (maxLen === 0) return;
            const dist = levenshtein(normSpoken, cand);
            const score = Math.max(0, Math.round((1 - dist / maxLen) * 100));
            if (score > best) best = score;
        });
        return best;
    }

    function showUnsupportedMessage(msg) {
        if (unsupportedAlertEl) {
            unsupportedAlertEl.hidden = false;
            if (window.NihongoIcons) {
                window.NihongoIcons.setLabel(unsupportedAlertEl, 'alert-triangle', msg, 16);
            } else {
                unsupportedAlertEl.textContent = msg;
            }
        }
    }

    function resetRecordBtn() {
        isRecording = false;
        recordBtn?.classList.remove('is-recording');
        setBtnIconText(recordBtn, 'mic', 'Mulai Rekam / Latih Ucap', 16);
    }

    if (!SpeechRec) {
        showUnsupportedMessage('Browser Anda belum mendukung Web Speech Recognition (disarankan Google Chrome / Edge). Anda tetap dapat berlatih shadowing dengan tombol Putar Audio & Audio Pelan.');
    }

    recordBtn?.addEventListener('click', () => {
        const item = getCurrentItem();
        if (!item) return;

        if (!SpeechRec) {
            showUnsupportedMessage('Fitur rekam suara tidak didukung di browser ini. Silakan gunakan Chrome/Edge atau lanjutkan latihan shadowing dengan audio contoh.');
            return;
        }

        if (isRecording && recognition) {
            try { recognition.stop(); } catch (_) {}
            resetRecordBtn();
            if (micStatusEl) micStatusEl.textContent = 'Perekaman dihentikan.';
            return;
        }

        if (unsupportedAlertEl) unsupportedAlertEl.hidden = true;
        recognition = new SpeechRec();
        recognition.lang = 'ja-JP';
        recognition.interimResults = false;
        recognition.maxAlternatives = 1;

        isRecording = true;
        recordBtn.classList.add('is-recording');
        setBtnIconText(recordBtn, 'square', 'Berhenti Rekam...', 15);
        if (micStatusEl) micStatusEl.textContent = 'Mendengarkan... silakan ucapkan kalimat Jepang sekarang.';

        recognition.onresult = (event) => {
            const transcript = event?.results?.[0]?.[0]?.transcript || '';
            const accuracy = calcSpeechAccuracy(transcript, item);
            markItemPracticed(item);

            if (speechResultEl) speechResultEl.hidden = false;
            if (transcriptEl) transcriptEl.textContent = transcript || '—';
            if (accuracyBadgeEl) {
                accuracyBadgeEl.textContent = `Skor Akurasi: ${accuracy}%`;
                accuracyBadgeEl.className = 'rs-score-badge ' + (accuracy >= 80 ? 'is-high' : (accuracy >= 50 ? 'is-mid' : 'is-low'));
            }
            if (speechFeedbackEl) {
                if (accuracy >= 85) {
                    speechFeedbackEl.textContent = 'Bagus sekali! Pelafalanmu sangat jelas.';
                } else if (accuracy >= 60) {
                    speechFeedbackEl.textContent = 'Hampir tepat! Coba ucapkan sedikit lebih jelas dan pelan.';
                } else {
                    speechFeedbackEl.textContent = 'Terus berlatih! Dengarkan Audio Pelan (0.75x) lalu ulangi sekali lagi.';
                }
            }
            if (micStatusEl) micStatusEl.textContent = 'Rekaman selesai. Kamu bisa rekam ulang kapan saja.';
        };

        recognition.onerror = (event) => {
            const err = event?.error || '';
            if (err === 'not-allowed' || err === 'service-not-allowed') {
                showUnsupportedMessage('Izin mikrofon ditolak. Aktifkan izin mikrofon di browser, atau lanjutkan latihan shadowing menggunakan audio contoh.');
            } else if (err === 'no-speech') {
                if (micStatusEl) micStatusEl.textContent = 'Suara belum terdeteksi. Coba dekatkan mikrofon dan ucapkan lebih jelas.';
            } else {
                if (micStatusEl) micStatusEl.textContent = 'Gagal memproses suara. Silakan coba lagi.';
            }
            resetRecordBtn();
        };

        recognition.onend = () => {
            resetRecordBtn();
        };

        try {
            recognition.start();
        } catch (_) {
            resetRecordBtn();
            showUnsupportedMessage('Tidak dapat memulai mikrofon saat ini. Pastikan tidak dipakai aplikasi lain.');
        }
    });

    // =========================================================
    // NAVIGASI SEBELUMNYA / ACAK / BERIKUTNYA
    // =========================================================
    prevBtn?.addEventListener('click', () => {
        if (!filteredItems.length) return;
        currentIndex = (currentIndex - 1 + filteredItems.length) % filteredItems.length;
        renderCard();
    });

    nextBtn?.addEventListener('click', () => {
        if (!filteredItems.length) return;
        currentIndex = (currentIndex + 1) % filteredItems.length;
        renderCard();
    });

    shuffleBtn?.addEventListener('click', () => {
        if (filteredItems.length <= 1) return;
        let nextIdx = currentIndex;
        while (nextIdx === currentIndex) {
            nextIdx = Math.floor(Math.random() * filteredItems.length);
        }
        currentIndex = nextIdx;
        renderCard();
    });

    updatePracticedBadge();
    switchTab(activeTab);
    renderCard();
}());
