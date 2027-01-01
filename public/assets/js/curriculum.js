(function () {
    'use strict';

    const cfg = window.NIHONGO_CURRICULUM_CONFIG || {};
    const books = cfg.books || {};
    let csrfHash = cfg.csrfHash || '';
    let isBusy = false;
    let currentExercises = [];
    let currentCorrectedJp = '';

    const STORAGE_KEY = 'nihongo-step-curriculum-last-v1';

    const bookSelect = document.getElementById('currBookSelect');
    const chapterSelect = document.getElementById('currChapterSelect');
    const activeBadge = document.getElementById('currActiveBadge');
    const modeTabs = document.querySelectorAll('[data-curr-mode]');
    const panelGenerate = document.getElementById('currPanelGenerate');
    const panelCheck = document.getElementById('currPanelCheck');

    const btnGenerate = document.getElementById('btnGenerateCurr');
    const chapterFocusEl = document.getElementById('currChapterFocus');
    const genErrorEl = document.getElementById('currGenError');
    const exercisesListEl = document.getElementById('currExercisesList');
    const checkAllWrap = document.getElementById('currCheckAllWrap');
    const scoreSummaryEl = document.getElementById('currScoreSummary');
    const btnGradeAll = document.getElementById('btnGradeExercises');

    const userAnswerEl = document.getElementById('currUserAnswer');
    const checkErrorEl = document.getElementById('currCheckError');
    const btnCheck = document.getElementById('btnCheckCurrAnswer');
    const corrResultEl = document.getElementById('currCorrectionResult');
    const corrStatusEl = document.getElementById('currCorrStatus');
    const corrAudioBtn = document.getElementById('btnCurrCorrAudio');
    const corrJpEl = document.getElementById('currCorrJp');
    const corrReadingEl = document.getElementById('currCorrReading');
    const corrExpEl = document.getElementById('currCorrExp');
    const examplesListEl = document.getElementById('currExamplesList');

    function cleanForTts(text) {
        return String(text || '')
            .replace(/[*_`#>~]/g, '')
            .replace(/[\u{1F300}-\u{1FAFF}\u{2600}-\u{27BF}]/gu, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function speakJapanese(text) {
        const clean = cleanForTts(text);
        if (!clean) return;
        if (window.NihongoAudio && typeof window.NihongoAudio.speak === 'function') {
            window.NihongoAudio.speak(clean, { rate: 0.9 });
        } else if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
            const u = new SpeechSynthesisUtterance(clean);
            u.lang = 'ja-JP';
            u.rate = 0.9;
            window.speechSynthesis.speak(u);
        }
    }

    function showErr(el, msg) {
        if (!el) return;
        el.hidden = false;
        if (window.NihongoIcons) {
            window.NihongoIcons.setLabel(el, 'alert-triangle', msg, 15);
        } else {
            el.textContent = msg;
        }
    }

    function hideErr(el) {
        if (!el) return;
        el.hidden = true;
        el.textContent = '';
    }

    function populateChapters(bookKey, preferredChapter) {
        const book = books[bookKey] || books.shokyu_1;
        if (!book || !chapterSelect) return;
        chapterSelect.replaceChildren();
        const start = Number(book.chapter_start || 1);
        const end = Number(book.chapter_end || 25);
        for (let c = start; c <= end; c++) {
            const opt = document.createElement('option');
            opt.value = String(c);
            opt.textContent = `Bab ${c}`;
            chapterSelect.appendChild(opt);
        }
        const target = (preferredChapter >= start && preferredChapter <= end) ? preferredChapter : start;
        chapterSelect.value = String(target);
        updateActiveBadge();
    }

    function updateActiveBadge() {
        const bk = books[bookSelect?.value];
        const ch = chapterSelect?.value || '1';
        if (activeBadge && bk) {
            activeBadge.textContent = `${bk.level} · Bab ${ch}`;
        }
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify({
                book: bookSelect?.value || 'shokyu_1',
                chapter: Number(ch),
            }));
        } catch (_) {}
    }

    // Inisialisasi pilihan buku & bab (prioritaskan query URL jika ada, lalu localStorage)
    const urlParams = new URLSearchParams(window.location.search);
    let initBook = cfg.selectedBook || 'shokyu_1';
    let initChapter = Number(cfg.selectedChapter || 1);
    if (!urlParams.has('buku')) {
        try {
            const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || 'null');
            if (saved && books[saved.book]) {
                initBook = saved.book;
                initChapter = Number(saved.chapter || books[initBook].chapter_start);
            }
        } catch (_) {}
    }
    if (bookSelect) bookSelect.value = initBook;
    populateChapters(initBook, initChapter);

    bookSelect?.addEventListener('change', () => {
        populateChapters(bookSelect.value, 0);
    });
    chapterSelect?.addEventListener('change', updateActiveBadge);

    modeTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const mode = tab.dataset.currMode === 'check' ? 'check' : 'generate';
            modeTabs.forEach((t) => {
                const active = t.dataset.currMode === mode;
                t.classList.toggle('active', active);
                t.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            if (panelGenerate) panelGenerate.hidden = mode !== 'generate';
            if (panelCheck) panelCheck.hidden = mode !== 'check';
        });
    });

    async function postJson(url, payload) {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 45000);
        try {
            const resp = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfHash,
                },
                body: JSON.stringify(payload),
                signal: controller.signal,
            });
            const data = await resp.json().catch(() => ({}));
            if (data && data.csrfHash) csrfHash = data.csrfHash;
            if (!resp.ok || !data.ok) {
                throw new Error(data.message || data.error || 'Koneksi ke Sensei AI sedang padat, silakan coba lagi.');
            }
            return data;
        } finally {
            clearTimeout(timeoutId);
        }
    }

    function renderExercises(exercises) {
        if (!exercisesListEl) return;
        currentExercises = Array.isArray(exercises) ? exercises : [];
        exercisesListEl.replaceChildren();
        if (scoreSummaryEl) scoreSummaryEl.textContent = '';

        if (!currentExercises.length) {
            if (checkAllWrap) checkAllWrap.hidden = true;
            return;
        }
        if (checkAllWrap) checkAllWrap.hidden = false;

        currentExercises.forEach((ex, idx) => {
            const card = document.createElement('article');
            card.className = 'curr-exercise-item';
            card.dataset.exIdx = String(idx);

            const qTitle = document.createElement('p');
            qTitle.className = 'curr-ex-prompt jp-readable';
            qTitle.textContent = `${idx + 1}. ${ex.prompt_id || ''}`;
            card.appendChild(qTitle);

            if (ex.type === 'mcq' && Array.isArray(ex.options) && ex.options.length) {
                const optGrid = document.createElement('div');
                optGrid.className = 'curr-mcq-grid';
                ex.options.forEach((optText) => {
                    const label = document.createElement('label');
                    label.className = 'curr-mcq-opt';
                    const radio = document.createElement('input');
                    radio.type = 'radio';
                    radio.name = `curr_ex_${idx}`;
                    radio.value = String(optText);
                    const span = document.createElement('span');
                    span.className = 'jp-readable';
                    span.textContent = String(optText);
                    label.append(radio, span);
                    optGrid.appendChild(label);
                });
                card.appendChild(optGrid);
            } else {
                const inp = document.createElement('input');
                inp.type = 'text';
                inp.className = 'form-control curr-ex-input';
                inp.placeholder = 'Tulis jawaban bahasa Jepang Anda di sini...';
                card.appendChild(inp);
            }

            const fb = document.createElement('div');
            fb.className = 'quiz-feedback curr-ex-fb';
            fb.hidden = true;
            card.appendChild(fb);

            exercisesListEl.appendChild(card);
        });
    }

    function normalizeAns(s) {
        return String(s || '').trim().toLowerCase().replace(/[。．.,!?！？\s　]/g, '');
    }

    btnGradeAll?.addEventListener('click', () => {
        if (!currentExercises.length) return;
        let correctCount = 0;

        currentExercises.forEach((ex, idx) => {
            const card = exercisesListEl?.querySelector(`[data-ex-idx="${idx}"]`);
            const fb = card?.querySelector('.curr-ex-fb');
            if (!card || !fb) return;

            let userVal = '';
            if (ex.type === 'mcq') {
                const checked = card.querySelector(`input[name="curr_ex_${idx}"]:checked`);
                userVal = checked ? checked.value : '';
            } else {
                userVal = card.querySelector('.curr-ex-input')?.value || '';
            }

            const isRight = normalizeAns(userVal) !== '' && normalizeAns(userVal) === normalizeAns(ex.answer);
            if (isRight) correctCount++;

            fb.hidden = false;
            fb.className = `quiz-feedback curr-ex-fb ${isRight ? 'correct' : 'wrong'}`;
            fb.textContent = `${isRight ? 'Benar!' : 'Kunci: ' + (ex.answer || '')} — ${ex.explanation_id || ''}`;
        });

        if (scoreSummaryEl) {
            scoreSummaryEl.textContent = `Skor Latihan: ${correctCount} / ${currentExercises.length} benar`;
        }
    });

    btnGenerate?.addEventListener('click', async () => {
        if (isBusy || !cfg.generateUrl) return;
        hideErr(genErrorEl);
        isBusy = true;
        btnGenerate.disabled = true;
        if (window.NihongoIcons) {
            window.NihongoIcons.setLabel(btnGenerate, 'loader', 'Membuat soal...', 15);
            btnGenerate.querySelector('svg')?.classList.add('ui-icon-spin');
        }

        try {
            const data = await postJson(cfg.generateUrl, {
                book: bookSelect?.value || 'shokyu_1',
                chapter: Number(chapterSelect?.value || 1),
            });
            if (chapterFocusEl && data.chapter_focus) {
                chapterFocusEl.textContent = data.chapter_focus;
            }
            renderExercises(data.exercises || []);
        } catch (err) {
            showErr(genErrorEl, err && err.name === 'AbortError' ? 'Waktu tunggu habis. Silakan coba lagi.' : (err.message || 'Gagal membuat soal.'));
        } finally {
            isBusy = false;
            btnGenerate.disabled = false;
            if (window.NihongoIcons) window.NihongoIcons.setLabel(btnGenerate, 'sparkles', 'Buat Soal Latihan', 15);
        }
    });

    btnCheck?.addEventListener('click', async () => {
        if (isBusy || !cfg.checkUrl) return;
        const ans = (userAnswerEl?.value || '').trim();
        if (!ans) {
            showErr(checkErrorEl, 'Tuliskan kalimat atau jawaban yang ingin dikoreksi.');
            return;
        }
        hideErr(checkErrorEl);
        isBusy = true;
        btnCheck.disabled = true;
        if (window.NihongoIcons) {
            window.NihongoIcons.setLabel(btnCheck, 'loader', 'Mengoreksi...', 15);
            btnCheck.querySelector('svg')?.classList.add('ui-icon-spin');
        }

        try {
            const data = await postJson(cfg.checkUrl, {
                book: bookSelect?.value || 'shokyu_1',
                chapter: Number(chapterSelect?.value || 1),
                answer: ans,
            });
            const r = data.result || {};
            currentCorrectedJp = r.corrected_jp || '';
            if (corrResultEl) corrResultEl.hidden = false;
            if (corrStatusEl) {
                const st = String(r.status || 'Hampir Tepat');
                corrStatusEl.textContent = st;
                corrStatusEl.className = 'raport-grade-badge ' + (st === 'Benar' ? 'is-a' : (st === 'Hampir Tepat' ? 'is-b' : 'is-c'));
            }
            if (corrJpEl) corrJpEl.textContent = currentCorrectedJp;
            if (corrReadingEl) corrReadingEl.textContent = `${r.reading || ''} ${r.romaji ? '· ' + r.romaji : ''}`.trim();
            if (corrExpEl) corrExpEl.textContent = r.explanation_id || '';

            if (examplesListEl) {
                examplesListEl.replaceChildren();
                (r.examples || []).forEach((ex) => {
                    const row = document.createElement('div');
                    row.className = 'curr-example-row';

                    const textWrap = document.createElement('div');
                    const jp = document.createElement('strong');
                    jp.className = 'jp-readable';
                    jp.textContent = ex.jp || '';
                    const sub = document.createElement('small');
                    sub.textContent = `${ex.romaji || ''} — ${ex.arti || ''}`;
                    textWrap.append(jp, sub);

                    const audioBtn = document.createElement('button');
                    audioBtn.type = 'button';
                    audioBtn.className = 'button secondary prep-mini-btn';
                    if (window.NihongoIcons) window.NihongoIcons.setLabel(audioBtn, 'volume-2', 'Audio', 13);
                    else audioBtn.textContent = 'Audio';
                    audioBtn.addEventListener('click', () => speakJapanese(ex.jp || ''));

                    row.append(textWrap, audioBtn);
                    examplesListEl.appendChild(row);
                });
            }
        } catch (err) {
            showErr(checkErrorEl, err && err.name === 'AbortError' ? 'Waktu tunggu habis. Silakan coba lagi.' : (err.message || 'Gagal mengoreksi jawaban.'));
        } finally {
            isBusy = false;
            btnCheck.disabled = false;
            if (window.NihongoIcons) window.NihongoIcons.setLabel(btnCheck, 'bot', 'Koreksi dengan Sensei AI', 15);
        }
    });

    corrAudioBtn?.addEventListener('click', () => speakJapanese(currentCorrectedJp));
}());
