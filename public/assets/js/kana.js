(function () {
    const cfg = window.kanaConfig || {};
    const type = cfg.type || 'hiragana';
    const srsMap = cfg.srsMap || {};
    const storageKey = `nihongo-mastered-${type}`;
    let mastered = [];

    try {
        mastered = JSON.parse(localStorage.getItem(storageKey) || '[]');
    } catch (_error) {
        mastered = [];
    }
    // Sinkronkan item yang sudah pernah di-review di DB SRS ke status mastered
    Object.keys(srsMap).forEach((k) => {
        if (!mastered.includes(k)) mastered.push(k);
    });

    const detailLetter = document.getElementById('detailLetter');
    const detailRomaji = document.getElementById('detailRomaji');
    const detailWord = document.getElementById('detailWord');
    const detailMeaning = document.getElementById('detailMeaning');
    const detailMemory = document.getElementById('detailMemory');
    const masteredCount = document.getElementById('masteredCount');
    const srsStatusText = document.getElementById('srsStatusText');
    const kanaDueCount = document.getElementById('kanaDueCount');
    const srsButtons = document.querySelectorAll('[data-srs-ease]');
    let selectedLetter = null;

    const drawPad = window.NihongoDrawingPad ? window.NihongoDrawingPad.init({
        canvasId: 'kanaDrawCanvas',
        clearBtnId: 'kanaClearBtn',
        undoBtnId: 'kanaUndoBtn',
        guideBtnId: 'kanaGuideBtn',
        animateBtnId: 'kanaAnimateBtn',
        guideCharId: 'kanaGuideChar',
        isKanji: false,
    }) : null;

    // Panel Tabs (Detail & SRS vs Latihan Menulis)
    document.querySelectorAll('[data-panel-tab]').forEach((tab) => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('[data-panel-tab]').forEach((t) => t.classList.remove('active'));
            tab.classList.add('active');
            const isDraw = tab.dataset.panelTab === 'draw';
            const infoEl = document.getElementById('kanaTabInfo');
            const drawEl = document.getElementById('kanaTabDraw');
            if (infoEl) infoEl.hidden = isDraw;
            if (drawEl) drawEl.hidden = !isDraw;
        });
    });

    function updateProgress() {
        const allCells = document.querySelectorAll('.kana-cell:not(.empty)');
        if (masteredCount) {
            masteredCount.textContent = `${mastered.length} / ${allCells.length} dikuasai`;
        }
        let due = 0;
        allCells.forEach((cell) => {
            const letter = cell.dataset.letter;
            const info = srsMap[letter];
            const isMastered = mastered.includes(letter);
            cell.classList.toggle('mastered', isMastered);
            cell.classList.toggle('is-due', Boolean(info && info.is_due));
            if (info && info.is_due) due++;
        });
        if (kanaDueCount) {
            kanaDueCount.textContent = String(due);
        }
    }

    function renderSrsStatus(letter) {
        const info = srsMap[letter];
        if (!srsStatusText) return;
        if (!info) {
            srsStatusText.textContent = 'Belum diulas. Pilih tingkat kemudahan (SRS):';
            return;
        }
        const dateStr = (info.next_review_at || '').slice(0, 10);
        srsStatusText.textContent = info.is_due
            ? 'Jatuh tempo hari ini! Pilih hasil ulasan:'
            : `Jadwal ulasan berikut: ${dateStr} (${info.interval_days} hari)`;
    }

    const SIMILAR_MAP = {
        hiragana: ['わ', 'れ', 'ね', 'さ', 'き', 'る', 'ろ', 'ぬ', 'め', 'あ', 'お', 'は', 'ほ', 'ま'],
        katakana: ['シ', 'ツ', 'ソ', 'ン', 'ク', 'ケ', 'ア', 'マ', 'ウ', 'ワ', 'コ', 'ユ', 'ヨ'],
    };

    const kanaAskAiBtn = document.getElementById('kanaAskAiBtn');
    const tutorBaseUrl = kanaAskAiBtn ? kanaAskAiBtn.getAttribute('href').split('?')[0] : '/tutor';

    document.querySelectorAll('.kana-cell:not(.empty)').forEach((cell) => {
        cell.addEventListener('click', () => {
            selectedLetter = cell.dataset.letter || '';
            if (kanaAskAiBtn && selectedLetter) {
                const rom = cell.dataset.romaji || '';
                const q = `Buat 3 kata latihan dengan huruf ${type} "${selectedLetter}" (${rom}) serta tips membedakannya bila mirip huruf lain.`;
                kanaAskAiBtn.href = `${tutorBaseUrl}?q=${encodeURIComponent(q)}`;
            }
        });
    });

    // Mode Kuis Cepat Audio Recognition
    const quizToggle = document.getElementById('kanaQuickQuizToggle');
    const quizPanel = document.getElementById('kanaQuickQuizPanel');
    const quizPlayBtn = document.getElementById('kanaQuizPlayBtn');
    const quizOptsEl = document.getElementById('kanaQuizOptions');
    const quizFbEl = document.getElementById('kanaQuizFeedback');
    const quizScoreEl = document.getElementById('kanaQuizScore');
    let quizCorrect = 0;
    let quizTotal = 0;
    let currentQuizTarget = null;

    function loadNextKanaQuiz() {
        const pool = Array.from(document.querySelectorAll('.kana-cell:not(.empty)')).map((c) => ({
            letter: c.dataset.letter,
            romaji: c.dataset.romaji,
        }));
        if (pool.length < 4 || !quizOptsEl) return;
        const target = pool[Math.floor(Math.random() * pool.length)];
        currentQuizTarget = target;
        const choices = [target];
        while (choices.length < 4) {
            const pick = pool[Math.floor(Math.random() * pool.length)];
            if (!choices.some((x) => x.letter === pick.letter)) choices.push(pick);
        }
        choices.sort(() => Math.random() - 0.5);

        quizOptsEl.replaceChildren();
        if (quizFbEl) quizFbEl.hidden = true;
        choices.forEach((ch) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'quiz-option';
            b.style.fontSize = '1.5rem';
            b.style.textAlign = 'center';
            b.textContent = ch.letter;
            b.addEventListener('click', () => {
                quizTotal++;
                const ok = ch.letter === currentQuizTarget.letter;
                if (ok) quizCorrect++;
                if (quizScoreEl) quizScoreEl.textContent = `Skor: ${quizCorrect} / ${quizTotal}`;
                if (quizFbEl) {
                    quizFbEl.hidden = false;
                    quizFbEl.className = `quiz-feedback ${ok ? 'correct' : 'wrong'}`;
                    quizFbEl.textContent = ok
                        ? `Benar! "${currentQuizTarget.letter}" dibaca "${currentQuizTarget.romaji}".`
                        : `Kurang tepat. Huruf yang benar adalah "${currentQuizTarget.letter}" (${currentQuizTarget.romaji}).`;
                }
                setTimeout(loadNextKanaQuiz, 1100);
            });
            quizOptsEl.appendChild(b);
        });
        if (window.NihongoAudio) window.NihongoAudio.speak(target.letter, { rate: 0.9 });
    }

    quizToggle?.addEventListener('click', () => {
        if (!quizPanel) return;
        quizPanel.hidden = !quizPanel.hidden;
        if (!quizPanel.hidden && !currentQuizTarget) loadNextKanaQuiz();
    });
    quizPlayBtn?.addEventListener('click', () => {
        if (currentQuizTarget && window.NihongoAudio) {
            window.NihongoAudio.speak(currentQuizTarget.letter, { rate: 0.9 });
        }
    });

    function selectCell(cell) {
        document.querySelectorAll('.kana-cell.selected').forEach((item) => item.classList.remove('selected'));
        cell.classList.add('selected');
        selectedLetter = cell.dataset.letter;
        detailLetter.textContent = cell.dataset.letter;
        detailRomaji.textContent = cell.dataset.romaji;
        detailWord.textContent = cell.dataset.word || '—';
        detailMeaning.textContent = cell.dataset.meaning || '—';
        const exceptions = {
            shi: 'Bunyi khusus untuk bentuk し; dibaca "shi", bukan "si".',
            chi: 'Bunyi khusus untuk bentuk ち; dibaca "chi", bukan "ti".',
            tsu: 'Bunyi khusus untuk bentuk つ; dibaca "tsu", dengan lidah mendekati langit-langit.',
            fu: 'Bunyi khusus untuk bentuk ふ; dibaca di antara "fu" dan "hu".',
        };
        detailMemory.textContent = cell.dataset.memory
            || exceptions[cell.dataset.romaji]
            || `Hafalkan bentuk ${cell.dataset.letter} sambil mengucapkan "${cell.dataset.romaji}" berulang kali.`;

        srsButtons.forEach((b) => { b.disabled = false; });
        renderSrsStatus(selectedLetter);
        if (drawPad) drawPad.setCharacter(selectedLetter);
    }

    document.querySelectorAll('.kana-cell:not(.empty)').forEach((cell) => {
        cell.addEventListener('click', () => selectCell(cell));
    });

    srsButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!selectedLetter) return;
            const ease = btn.dataset.srsEase || 'good';
            if (!mastered.includes(selectedLetter)) {
                mastered.push(selectedLetter);
                localStorage.setItem(storageKey, JSON.stringify(mastered));
            }
            if (cfg.srsReviewUrl) {
                fetch(cfg.srsReviewUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        item_type: type,
                        item_id: selectedLetter,
                        label: selectedLetter,
                        ease,
                    }),
                })
                .then((r) => r.json())
                .then((res) => {
                    if (res && res.ok && res.item) {
                        srsMap[selectedLetter] = {
                            ease_level: res.item.ease_level,
                            interval_days: res.item.interval_days,
                            next_review_at: res.item.next_review_at,
                            streak_easy: res.item.streak_easy,
                            is_due: false,
                        };
                        updateProgress();
                        renderSrsStatus(selectedLetter);
                    }
                })
                .catch(() => {});
            }
            updateProgress();
        });
    });

    document.querySelectorAll('[data-kana-filter]').forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.dataset.kanaFilter;
            document.querySelectorAll('[data-kana-filter]').forEach((item) => item.classList.remove('active'));
            button.classList.add('active');

            document.querySelectorAll('.kana-section').forEach((section) => {
                if (filter === 'due') {
                    section.hidden = false;
                    section.querySelectorAll('.kana-cell:not(.empty)').forEach((cell) => {
                        const info = srsMap[cell.dataset.letter];
                        cell.hidden = !(info && info.is_due);
                    });
                } else if (filter === 'similar') {
                    const simSet = SIMILAR_MAP[type] || [];
                    section.hidden = false;
                    let anyVisible = false;
                    section.querySelectorAll('.kana-cell:not(.empty)').forEach((cell) => {
                        const show = simSet.includes(cell.dataset.letter);
                        cell.hidden = !show;
                        if (show) anyVisible = true;
                    });
                    section.hidden = !anyVisible;
                } else {
                    section.querySelectorAll('.kana-cell:not(.empty)').forEach((cell) => { cell.hidden = false; });
                    section.hidden = filter !== 'all' && section.dataset.kategori !== filter;
                }
            });
        });
    });

    if (cfg.activityUrl) {
        setInterval(() => {
            fetch(cfg.activityUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ minutes: 1, reviews: 0 }),
            }).catch(() => {});
        }, 60000);
    }

    updateProgress();
}());
