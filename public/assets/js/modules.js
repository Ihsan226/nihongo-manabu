(function () {
    // === KANJI 2-KOLOM INTERAKTIF, SRS, DRAWING PAD, & FILTER ===
    const kanjiCells = document.querySelectorAll('.kanji-cell');
    const kanjiMasteredCount = document.getElementById('kanjiMasteredCount');
    const kanjiDetailLetter = document.getElementById('kanjiDetailLetter');
    const kanjiDetailReadings = document.getElementById('kanjiDetailReadings');
    const kanjiDetailArti = document.getElementById('kanjiDetailArti');
    const kanjiDetailWord = document.getElementById('kanjiDetailWord');
    const kanjiDetailMemory = document.getElementById('kanjiDetailMemory');
    const kanjiSrsStatus = document.getElementById('kanjiSrsStatus');
    const kanjiDueCount = document.getElementById('kanjiDueCount');
    const kanjiSrsButtons = document.querySelectorAll('[data-kanji-srs]');

    if (kanjiCells.length && kanjiDetailLetter) {
        const kanjiCfg = window.kanjiSrsConfig || {};
        const kanjiSrsMap = kanjiCfg.srsMap || {};
        const kanjiKey = 'nihongo-mastered-kanji';
        let masteredKanji = [];
        try {
            masteredKanji = JSON.parse(localStorage.getItem(kanjiKey) || '[]');
        } catch (_err) {
            masteredKanji = [];
        }
        Object.keys(kanjiSrsMap).forEach((id) => {
            if (!masteredKanji.includes(String(id))) masteredKanji.push(String(id));
        });
        let selectedKanjiCell = null;

        const kanjiDrawPad = window.NihongoDrawingPad ? window.NihongoDrawingPad.init({
            canvasId: 'kanjiDrawCanvas',
            clearBtnId: 'kanjiClearBtn',
            undoBtnId: 'kanjiUndoBtn',
            guideBtnId: 'kanjiGuideBtn',
            animateBtnId: 'kanjiAnimateBtn',
            guideCharId: 'kanjiGuideChar',
            hanziBoxId: 'kanjiHanziBox',
            isKanji: true,
        }) : null;

        document.querySelectorAll('[data-kanji-tab]').forEach((tab) => {
            tab.addEventListener('click', () => {
                document.querySelectorAll('[data-kanji-tab]').forEach((t) => t.classList.remove('active'));
                tab.classList.add('active');
                const isDraw = tab.dataset.kanjiTab === 'draw';
                const infoEl = document.getElementById('kanjiTabInfo');
                const drawEl = document.getElementById('kanjiTabDraw');
                if (infoEl) infoEl.hidden = isDraw;
                if (drawEl) drawEl.hidden = !isDraw;
            });
        });

        const updateKanjiProgress = () => {
            if (kanjiMasteredCount) {
                kanjiMasteredCount.textContent = `${masteredKanji.length} / ${kanjiCells.length} dikuasai`;
            }
            let due = 0;
            kanjiCells.forEach((cell) => {
                const id = String(cell.dataset.id);
                const info = kanjiSrsMap[id];
                cell.classList.toggle('mastered', masteredKanji.includes(id));
                cell.classList.toggle('is-due', Boolean(info && info.is_due));
                if (info && info.is_due) due++;
            });
            if (kanjiDueCount) kanjiDueCount.textContent = String(due);
        };

        const renderKanjiSrsStatus = (id) => {
            if (!kanjiSrsStatus) return;
            const info = kanjiSrsMap[id];
            if (!info) {
                kanjiSrsStatus.textContent = 'Belum diulas. Pilih tingkat kemudahan (SRS):';
                return;
            }
            const dateStr = (info.next_review_at || '').slice(0, 10);
            kanjiSrsStatus.textContent = info.is_due
                ? 'Jatuh tempo hari ini! Pilih hasil ulasan:'
                : `Jadwal ulasan berikut: ${dateStr} (${info.interval_days} hari)`;
        };

        const selectKanjiCell = (cell) => {
            kanjiCells.forEach((c) => c.classList.remove('selected'));
            cell.classList.add('selected');
            selectedKanjiCell = cell;

            kanjiDetailLetter.textContent = cell.dataset.karakter || '—';
            kanjiDetailReadings.textContent = `On: ${cell.dataset.onyomi || '—'} · Kun: ${cell.dataset.kunyomi || '—'}`;
            kanjiDetailArti.textContent = cell.dataset.arti || '—';
            const word = cell.dataset.word || '—';
            const meaning = cell.dataset.meaning || '';
            kanjiDetailWord.textContent = meaning && meaning !== '—' ? `${word} — ${meaning}` : word;
            kanjiDetailMemory.textContent = cell.dataset.memory || `Hafalkan kanji ${cell.dataset.karakter} (${cell.dataset.arti}).`;

            kanjiSrsButtons.forEach((b) => { b.disabled = false; });
            renderKanjiSrsStatus(String(cell.dataset.id));
            const kanjiAskAiBtn = document.getElementById('kanjiAskAiBtn');
            if (kanjiAskAiBtn) {
                const base = kanjiAskAiBtn.getAttribute('href').split('?')[0];
                const q = `Jelaskan kanji ${cell.dataset.karakter || ''} (${cell.dataset.arti || ''}) beserta contoh kalimat tambahan dan kanji yang mirip.`;
                kanjiAskAiBtn.href = `${base}?q=${encodeURIComponent(q)}`;
            }
            if (kanjiDrawPad) kanjiDrawPad.setCharacter(cell.dataset.karakter || '');
            const kanjiNotesEl = document.getElementById('kanjiNotesMount');
            if (kanjiNotesEl && window.NihongoNotes) {
                window.NihongoNotes.mount(kanjiNotesEl, {
                    itemType: 'kanji',
                    itemId: String(cell.dataset.id),
                });
            }
        };

        kanjiCells.forEach((cell) => {
            cell.addEventListener('click', () => selectKanjiCell(cell));
        });

        kanjiSrsButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!selectedKanjiCell) return;
                const id = String(selectedKanjiCell.dataset.id);
                const ease = btn.dataset.kanjiSrs || 'good';
                if (!masteredKanji.includes(id)) {
                    masteredKanji.push(id);
                    localStorage.setItem(kanjiKey, JSON.stringify(masteredKanji));
                }
                if (kanjiCfg.srsReviewUrl) {
                    fetch(kanjiCfg.srsReviewUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            item_type: 'kanji',
                            item_id: id,
                            label: selectedKanjiCell.dataset.karakter || id,
                            ease,
                        }),
                    })
                    .then((r) => r.json())
                    .then((res) => {
                        if (res && res.ok && res.item) {
                            kanjiSrsMap[id] = {
                                ease_level: res.item.ease_level,
                                interval_days: res.item.interval_days,
                                next_review_at: res.item.next_review_at,
                                streak_easy: res.item.streak_easy,
                                is_due: false,
                            };
                            updateKanjiProgress();
                            renderKanjiSrsStatus(id);
                        }
                    })
                    .catch(() => {});
                }
                updateKanjiProgress();
            });
        });

        document.querySelectorAll('[data-kanji-filter]').forEach((button) => {
            button.addEventListener('click', () => {
                const category = button.dataset.kanjiFilter;
                document.querySelectorAll('[data-kanji-filter]').forEach((item) => item.classList.remove('active'));
                button.classList.add('active');
                kanjiCells.forEach((cell) => {
                    if (category === 'due') {
                        const info = kanjiSrsMap[String(cell.dataset.id)];
                        cell.hidden = !(info && info.is_due);
                    } else {
                        cell.hidden = category !== 'all' && cell.dataset.category !== category;
                    }
                });
            });
        });

        if (kanjiCfg.activityUrl) {
            setInterval(() => {
                fetch(kanjiCfg.activityUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ minutes: 1, reviews: 0 }),
                }).catch(() => {});
            }, 60000);
        }

        updateKanjiProgress();
    }

    document.querySelectorAll('.filter-button[data-category]').forEach((button) => {
        button.addEventListener('click', () => {
            const category = button.dataset.category;
            document.querySelectorAll('.filter-button').forEach((item) => item.classList.remove('active'));
            button.classList.add('active');
            document.querySelectorAll('.kanji-card').forEach((card) => {
                card.hidden = category !== 'all' && card.dataset.category !== category;
            });
        });
    });

    const kanjiButton = document.getElementById('kanjiMastered');
    if (kanjiButton) {
        const key = 'nihongo-mastered-kanji';
        let mastered = JSON.parse(localStorage.getItem(key) || '[]');
        const id = String(kanjiButton.dataset.id);
        const render = () => {
            const saved = mastered.includes(id);
            kanjiButton.textContent = saved ? 'Batalkan Tanda Hafal' : 'Tandai Sudah Dikuasai';
        };
        kanjiButton.addEventListener('click', () => {
            mastered = mastered.includes(id) ? mastered.filter((value) => value !== id) : [...mastered, id];
            localStorage.setItem(key, JSON.stringify(mastered));
            render();
        });
        render();
    }

    // === WEB SPEECH API + MOBILE/WEBVIEW FALLBACK (ja-JP) ===
    const speakJapanese = (text, rate = 0.92) => {
        if (!text) return;
        if (window.NihongoAudio) {
            window.NihongoAudio.speak(text, { rate });
            return;
        }
        if (!('speechSynthesis' in window)) return;
        window.speechSynthesis.cancel();
        const utter = new SpeechSynthesisUtterance(text);
        utter.lang = 'ja-JP';
        utter.rate = rate;
        window.speechSynthesis.speak(utter);
    };

    document.querySelectorAll('.audio-btn[data-speak]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            speakJapanese(btn.dataset.speak || '');
        });
    });

    document.querySelectorAll('.speech-inline-btn').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const row = btn.closest('.vocab-main') || btn.closest('.vocab-row');
            const resBox = row ? row.querySelector('.speech-result') : null;
            if (window.NihongoSpeechChecker) {
                window.NihongoSpeechChecker.check(btn.dataset.target || '', resBox, btn, btn.dataset.alt || '');
            }
        });
    });

    // === KOSAKATA: FAVORIT, DUE SRS, SEARCH, HIDE TOGGLE, KONJUGASI MODAL, & DRILL 60D ===
    const vocabSrsCfg = window.vocabSrsConfig || {};
    const vocabSrsMap = vocabSrsCfg.srsMap || {};
    const vocabKey = 'nihongo-mastered-vocabulary';
    let vocabMastered = [];
    try {
        vocabMastered = JSON.parse(localStorage.getItem(vocabKey) || '[]');
    } catch (_err) {
        vocabMastered = [];
    }

    const vocabList = document.getElementById('vocabList');
    const vocabSearch = document.getElementById('vocabSearch');
    const vocabFavFilter = document.getElementById('vocabFavFilter');
    const vocabFavCount = document.getElementById('vocabFavCount');
    const vocabDueFilter = document.getElementById('vocabDueFilter');
    const vocabDueCount = document.getElementById('vocabDueCount');
    const vocabHideToggle = document.getElementById('vocabHideToggle');
    const flashcardLink = document.getElementById('flashcardLink');
    let onlyFavorites = false;
    let onlyDueVocab = false;

    const updateVocabFilter = () => {
        if (vocabFavCount) vocabFavCount.textContent = String(vocabMastered.length);
        if (vocabDueCount) {
            const dueN = Object.values(vocabSrsMap).filter((s) => s && s.is_due).length;
            vocabDueCount.textContent = String(dueN);
        }
        if (flashcardLink) {
            const base = flashcardLink.dataset.baseUrl || '';
            const cat = flashcardLink.dataset.category || '';
            const params = new URLSearchParams();
            if (cat) params.set('kategori', cat);
            if (onlyFavorites) params.set('favorit', '1');
            const qs = params.toString();
            flashcardLink.href = qs ? `${base}?${qs}` : base;
        }
        if (!vocabList) return;
        const q = (vocabSearch?.value || '').trim().toLowerCase();
        vocabList.querySelectorAll('.vocab-row').forEach((row) => {
            const id = String(row.dataset.id || '');
            const word = row.dataset.word || '';
            const text = row.dataset.search || '';
            const matchSearch = q === '' || text.includes(q);
            const matchFav = !onlyFavorites || vocabMastered.includes(word);
            const matchDue = !onlyDueVocab || Boolean(vocabSrsMap[id] && vocabSrsMap[id].is_due);
            row.hidden = !(matchSearch && matchFav && matchDue);
        });
    };

    document.querySelectorAll('.memory-button').forEach((button) => {
        const word = button.dataset.word;
        const render = () => {
            const saved = vocabMastered.includes(word);
            button.classList.toggle('saved', saved);
            button.textContent = saved ? '★' : '☆';
        };
        button.addEventListener('click', () => {
            vocabMastered = vocabMastered.includes(word)
                ? vocabMastered.filter((value) => value !== word)
                : [...vocabMastered, word];
            localStorage.setItem(vocabKey, JSON.stringify(vocabMastered));
            render();
            updateVocabFilter();
        });
        render();
    });

    vocabSearch?.addEventListener('input', updateVocabFilter);
    vocabFavFilter?.addEventListener('click', () => {
        onlyFavorites = !onlyFavorites;
        vocabFavFilter.classList.toggle('active', onlyFavorites);
        updateVocabFilter();
    });
    vocabDueFilter?.addEventListener('click', () => {
        onlyDueVocab = !onlyDueVocab;
        vocabDueFilter.classList.toggle('active', onlyDueVocab);
        updateVocabFilter();
    });
    vocabHideToggle?.addEventListener('change', () => {
        vocabList?.classList.toggle('hide-meanings', vocabHideToggle.checked);
    });
    updateVocabFilter();

    // Modal Detail Kosakata & Konjugasi
    const vocabModal = document.getElementById('vocabModal');
    let activeVocabRow = null;
    if (vocabModal) {
        const vmWord = document.getElementById('vmWord');
        const vmReading = document.getElementById('vmReading');
        const vmJenis = document.getElementById('vmJenis');
        const vmArti = document.getElementById('vmArti');
        const vmAudioBtn = document.getElementById('vmAudioBtn');
        const vmSpeechBtn = document.getElementById('vmSpeechBtn');
        const vmSpeechResult = document.getElementById('vmSpeechResult');
        const vmConjWrap = document.getElementById('vmConjugationWrap');
        const vmConjGrid = document.getElementById('vmConjGrid');
        const vmSrsStatus = document.getElementById('vmSrsStatus');

        const openVocabModal = (row) => {
            activeVocabRow = row;
            const id = String(row.dataset.id || '');
            const word = row.dataset.word || '';
            const hira = row.dataset.hiragana || '';
            const rm = row.dataset.romaji || '';
            const arti = row.dataset.arti || '';
            const jenis = row.dataset.jenis || 'Kosakata';
            const gol = row.dataset.golongan || 'other';

            vmJenis.textContent = jenis;
            vmWord.textContent = word;
            vmReading.textContent = hira && hira !== word ? `${hira} · ${rm}` : rm;
            vmArti.textContent = arti;
            vmAudioBtn.onclick = () => speakJapanese(hira || word);
            if (vmSpeechResult) vmSpeechResult.hidden = true;
            if (vmSpeechBtn) {
                vmSpeechBtn.onclick = () => {
                    window.NihongoSpeechChecker?.check(word, vmSpeechResult, vmSpeechBtn, hira);
                };
            }
            const vmAskAiBtn = document.getElementById('vmAskAiBtn');
            if (vmAskAiBtn) {
                const base = vmAskAiBtn.getAttribute('href').split('?')[0];
                const q = `Jelaskan nuansa pemakaian kosakata "${word}" (${hira}, arti: ${arti}) dalam kalimat bahasa Jepang sehari-hari maupun kerja.`;
                vmAskAiBtn.href = `${base}?q=${encodeURIComponent(q)}`;
            }
            const vmNotesEl = document.getElementById('vmNotesMount');
            if (vmNotesEl && window.NihongoNotes) {
                window.NihongoNotes.mount(vmNotesEl, {
                    itemType: 'kosakata',
                    itemId: id,
                });
            }

            if (gol !== 'other' && window.JapaneseConjugator) {
                const forms = window.JapaneseConjugator.conjugate(word, hira, rm, gol);
                vmConjGrid.innerHTML = '';
                forms.forEach((f) => {
                    const div = document.createElement('div');
                    div.className = 'conj-item';
                    div.innerHTML = `<div><small>${f.label}</small><strong>${f.jp}</strong><span>${f.romaji}</span></div>`;
                    const audio = document.createElement('button');
                    audio.type = 'button';
                    audio.className = 'audio-btn small';
                    audio.textContent = '🔊';
                    audio.addEventListener('click', () => speakJapanese(f.jp));
                    div.appendChild(audio);
                    vmConjGrid.appendChild(div);
                });
                vmConjWrap.hidden = forms.length === 0;
            } else {
                vmConjWrap.hidden = true;
            }

            const info = vocabSrsMap[id];
            vmSrsStatus.textContent = info
                ? `Jadwal ulasan berikut: ${(info.next_review_at || '').slice(0, 10)} (${info.interval_days} hari)`
                : 'Simpan ke jadwal ulasan SRS:';
            vocabModal.hidden = false;
        };

        document.querySelectorAll('.vocab-detail-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                const row = btn.closest('.vocab-row');
                if (row) openVocabModal(row);
            });
        });

        document.getElementById('vmCloseBtn')?.addEventListener('click', () => { vocabModal.hidden = true; });
        vocabModal.addEventListener('click', (e) => { if (e.target === vocabModal) vocabModal.hidden = true; });

        document.querySelectorAll('[data-vm-srs]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!activeVocabRow || !vocabSrsCfg.srsReviewUrl) return;
                const id = String(activeVocabRow.dataset.id || '');
                const ease = btn.dataset.vmSrs || 'good';
                fetch(vocabSrsCfg.srsReviewUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        item_type: 'kosakata',
                        item_id: id,
                        label: activeVocabRow.dataset.word || id,
                        ease,
                    }),
                })
                .then((r) => r.json())
                .then((res) => {
                    if (res && res.ok && res.item) {
                        vocabSrsMap[id] = {
                            ease_level: res.item.ease_level,
                            interval_days: res.item.interval_days,
                            next_review_at: res.item.next_review_at,
                            is_due: false,
                        };
                        vmSrsStatus.textContent = `Tersimpan! Ulas lagi: ${(res.item.next_review_at || '').slice(0, 10)} (${res.item.interval_days} hari)`;
                        updateVocabFilter();
                    }
                })
                .catch(() => {});
            });
        });
    }

    // Mini Drill Konjugasi 60 Detik
    const drillModal = document.getElementById('drillModal');
    const openDrillBtn = document.getElementById('openConjDrillBtn');
    if (drillModal && openDrillBtn && window.JapaneseConjugator) {
        const drillRows = Array.from(document.querySelectorAll('.vocab-row')).filter((r) => (r.dataset.golongan || 'other') !== 'other');
        const drillTimerEl = document.getElementById('drillTimer');
        const drillScoreBadge = document.getElementById('drillScoreBadge');
        const drillTargetForm = document.getElementById('drillTargetForm');
        const drillBaseWord = document.getElementById('drillBaseWord');
        const drillBaseMeta = document.getElementById('drillBaseMeta');
        const drillForm = document.getElementById('drillAnswerForm');
        const drillInput = document.getElementById('drillInput');
        const drillChoices = document.getElementById('drillQuickChoices');
        const drillFeedback = document.getElementById('drillFeedback');

        let drillTimerId = null;
        let drillSec = 60;
        let drillScore = 0;
        let drillCombo = 0;
        let currentAnswer = null;

        const nextDrillQuestion = () => {
            if (!drillRows.length) return;
            const row = drillRows[Math.floor(Math.random() * drillRows.length)];
            const forms = window.JapaneseConjugator.conjugate(
                row.dataset.word, row.dataset.hiragana, row.dataset.romaji, row.dataset.golongan
            ).filter((f) => f.key !== 'kamus');
            const target = forms[Math.floor(Math.random() * forms.length)];
            currentAnswer = target;

            drillTargetForm.textContent = `Ubah ke: ${target.label}`;
            drillBaseWord.textContent = row.dataset.word;
            drillBaseMeta.textContent = `${row.dataset.hiragana} (${row.dataset.romaji}) — ${row.dataset.arti}`;
            drillInput.value = '';
            drillFeedback.hidden = true;

            drillChoices.innerHTML = '';
            const opts = forms.slice(0, 4).sort(() => Math.random() - 0.5);
            if (!opts.some((o) => o.jp === target.jp)) opts[0] = target;
            opts.sort(() => Math.random() - 0.5).forEach((o) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'quiz-option';
                b.textContent = o.jp;
                b.addEventListener('click', () => checkDrill(o.jp));
                drillChoices.appendChild(b);
            });
            drillInput.focus();
        };

        const checkDrill = (val) => {
            if (!currentAnswer || drillSec <= 0) return;
            const norm = val.trim().toLowerCase();
            const ok = norm === currentAnswer.jp.toLowerCase() || norm === currentAnswer.romaji.toLowerCase();
            if (ok) {
                drillCombo++;
                drillScore += 10 + (drillCombo * 2);
                drillFeedback.className = 'quiz-feedback correct';
                drillFeedback.textContent = `✅ Benar! ${currentAnswer.jp} (${currentAnswer.romaji})`;
            } else {
                drillCombo = 0;
                drillFeedback.className = 'quiz-feedback wrong';
                drillFeedback.textContent = `❌ Jawaban tepat: ${currentAnswer.jp} (${currentAnswer.romaji})`;
            }
            drillFeedback.hidden = false;
            drillScoreBadge.textContent = `Skor: ${drillScore} · Combo: ${drillCombo}x`;
            setTimeout(nextDrillQuestion, 700);
        };

        const stopDrill = () => {
            if (drillTimerId) clearInterval(drillTimerId);
            drillTimerId = null;
            drillModal.hidden = true;
        };

        openDrillBtn.addEventListener('click', () => {
            drillSec = 60;
            drillScore = 0;
            drillCombo = 0;
            drillScoreBadge.textContent = 'Skor: 0 · Combo: 0x';
            drillTimerEl.textContent = '01:00';
            drillModal.hidden = false;
            nextDrillQuestion();

            if (drillTimerId) clearInterval(drillTimerId);
            drillTimerId = setInterval(() => {
                drillSec--;
                const m = Math.floor(drillSec / 60);
                const s = drillSec % 60;
                drillTimerEl.textContent = `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
                if (drillSec <= 0) {
                    clearInterval(drillTimerId);
                    drillTimerId = null;
                    drillFeedback.className = 'quiz-feedback correct';
                    drillFeedback.textContent = `⏱ Waktu habis! Skor akhir Anda: ${drillScore}`;
                    drillFeedback.hidden = false;
                    if (vocabSrsCfg.activityUrl) {
                        fetch(vocabSrsCfg.activityUrl, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ minutes: 1, reviews: 1, activity_type: 'drill' }),
                        }).catch(() => {});
                    }
                }
            }, 1000);
        });

        drillForm?.addEventListener('submit', (e) => {
            e.preventDefault();
            checkDrill(drillInput.value);
        });
        document.getElementById('drillCloseBtn')?.addEventListener('click', stopDrill);
        drillModal.addEventListener('click', (e) => { if (e.target === drillModal) stopDrill(); });
    }

    if (vocabSrsCfg.activityUrl && vocabList) {
        setInterval(() => {
            fetch(vocabSrsCfg.activityUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ minutes: 1, reviews: 0 }),
            }).catch(() => {});
        }, 60000);
    }

    // === FLASHCARD KOSAKATA ===
    const flashcard = document.getElementById('flashcard');
    if (flashcard && Array.isArray(window.vocabCards)) {
        let cards = [...window.vocabCards];
        if (window.vocabFlashcardFavoritesOnly) {
            cards = cards.filter((c) => vocabMastered.includes(c.word));
        }

        let index = 0;
        const front = document.getElementById('flashFront');
        const hira = document.getElementById('flashHira');
        const jenis = document.getElementById('flashJenis');
        const romaji = document.getElementById('flashRomaji');
        const meaning = document.getElementById('flashMeaning');
        const sopan = document.getElementById('flashSopan');
        const contoh = document.getElementById('flashContoh');
        const romajiContoh = document.getElementById('flashRomajiContoh');
        const artiContoh = document.getElementById('flashArtiContoh');
        const exampleBox = document.getElementById('flashExampleBox');
        const count = document.getElementById('flashCount');
        const audioWordBtn = document.getElementById('flashAudioWord');
        const audioSentenceBtn = document.getElementById('flashAudioSentence');
        const speechSentenceBtn = document.getElementById('flashSpeechSentence');
        const flashSpeechResult = document.getElementById('flashSpeechResult');

        const render = () => {
            flashcard.classList.remove('flipped');
            if (cards.length === 0) {
                front.textContent = 'Belum ada favorit';
                hira.textContent = 'Tandai kata dengan ★ di halaman Kosakata';
                jenis.textContent = 'Info';
                romaji.textContent = '—';
                meaning.textContent = '—';
                sopan.textContent = '';
                exampleBox.hidden = true;
                count.textContent = '0 / 0';
                return;
            }
            const card = cards[index];
            front.textContent = card.word;
            hira.textContent = card.hiragana && card.hiragana !== card.word ? card.hiragana : '';
            jenis.textContent = card.jenis || 'Kosakata';
            romaji.textContent = card.romaji || '—';
            meaning.textContent = card.meaning || '—';
            sopan.textContent = card.sopan ? `Bentuk sopan: ${card.sopan}` : '';
            if (card.contoh) {
                exampleBox.hidden = false;
                contoh.textContent = card.contoh;
                romajiContoh.textContent = card.romajiContoh || '';
                artiContoh.textContent = card.artiContoh || '';
            } else {
                exampleBox.hidden = true;
            }
            count.textContent = `${index + 1} / ${cards.length}`;
        };

        flashcard.addEventListener('click', () => flashcard.classList.toggle('flipped'));
        audioWordBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            if (!cards.length) return;
            const card = cards[index];
            speakJapanese(card.hiragana || card.word);
        });
        audioSentenceBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            if (!cards.length) return;
            speakJapanese(cards[index].contoh);
        });
        speechSentenceBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            if (!cards.length) return;
            const c = cards[index];
            window.NihongoSpeechChecker?.check(c.contoh || c.word, flashSpeechResult, speechSentenceBtn, c.hiragana);
        });
        document.getElementById('flashPrev')?.addEventListener('click', () => {
            if (!cards.length) return;
            index = (index - 1 + cards.length) % cards.length;
            render();
        });
        document.getElementById('flashNext')?.addEventListener('click', () => {
            if (!cards.length) return;
            index = (index + 1) % cards.length;
            render();
        });
        document.getElementById('flashShuffle')?.addEventListener('click', () => {
            if (cards.length < 2) return;
            for (let i = cards.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [cards[i], cards[j]] = [cards[j], cards[i]];
            }
            index = 0;
            render();
        });
        document.querySelectorAll('[data-flash-srs]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (!cards.length) return;
                const card = cards[index];
                const ease = btn.dataset.flashSrs || 'good';
                if (vocabSrsCfg.srsReviewUrl) {
                    fetch(vocabSrsCfg.srsReviewUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            item_type: 'kosakata',
                            item_id: card.id || card.word,
                            label: card.word,
                            ease,
                        }),
                    }).catch(() => {});
                }
                index = (index + 1) % cards.length;
                render();
            });
        });
        render();
    }

    // === MINI LATIHAN SOAL PARTIKEL ===
    const quizSection = document.getElementById('particleQuiz');
    if (quizSection) {
        const total = Number(quizSection.dataset.total || 0);
        const scoreEl = document.getElementById('quizScore');
        let correctCount = 0;

        quizSection.querySelectorAll('.quiz-card').forEach((card) => {
            const answer = card.dataset.answer || '';
            const explanation = card.dataset.explanation || '';
            const feedback = card.querySelector('.quiz-feedback');
            const options = card.querySelectorAll('.quiz-option');
            let answered = false;

            options.forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (answered) return;
                    answered = true;
                    const choice = btn.dataset.choice || '';
                    const isRight = choice === answer;

                    options.forEach((o) => {
                        o.disabled = true;
                        if (o.dataset.choice === answer) {
                            o.classList.add('is-correct');
                        }
                    });

                    if (isRight) {
                        correctCount++;
                        btn.classList.add('is-correct');
                        feedback.className = 'quiz-feedback correct';
                        feedback.textContent = `✅ Benar! ${explanation}`;
                    } else {
                        btn.classList.add('is-wrong');
                        feedback.className = 'quiz-feedback wrong';
                        feedback.textContent = `❌ Kurang tepat. Jawaban yang benar: "${answer}". ${explanation}`;
                    }
                    feedback.hidden = false;
                    if (scoreEl) {
                        scoreEl.textContent = `Skor: ${correctCount} / ${total}`;
                    }
                });
            });
        });
    }

    // === JLPT: DOKKAI TRANSLATION TOGGLE ===
    document.querySelectorAll('.dokkai-toggle-trans').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.dataset.target || '');
            if (!target) return;
            target.hidden = !target.hidden;
            btn.textContent = target.hidden ? 'Tampilkan Terjemahan' : 'Sembunyikan Terjemahan';
        });
    });

    // === JLPT: CHOUKAI AUDIO PLAYBACK (0.8x / 1.0x) ===
    document.querySelectorAll('.choukai-play-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const script = btn.dataset.script || '';
            const rate = parseFloat(btn.dataset.rate || '1.0') || 1.0;
            speakJapanese(script, rate);
        });
    });

    // === JLPT: INLINE QUIZ (DOKKAI & CHOUKAI) + AUTO SAVE MISTAKE ===
    document.querySelectorAll('.jlpt-inline-quiz').forEach((card) => {
        const answer = card.dataset.answer || '';
        const explanation = card.dataset.explanation || '';
        const feedback = card.querySelector('.quiz-feedback');
        const options = card.querySelectorAll('.quiz-option');
        const transcript = card.dataset.transcriptId ? document.getElementById(card.dataset.transcriptId) : null;
        let answered = false;

        options.forEach((btn) => {
            btn.addEventListener('click', () => {
                if (answered) return;
                answered = true;
                const choice = btn.dataset.choice || '';
                const isRight = choice === answer;

                options.forEach((o) => {
                    o.disabled = true;
                    if (o.dataset.choice === answer) o.classList.add('is-correct');
                });

                if (isRight) {
                    btn.classList.add('is-correct');
                    feedback.className = 'quiz-feedback correct';
                    feedback.textContent = `✅ Benar! ${explanation}`;
                } else {
                    btn.classList.add('is-wrong');
                    feedback.className = 'quiz-feedback wrong';
                    feedback.textContent = `❌ Salah. Jawaban benar: "${answer}". ${explanation} (Tersimpan ke Bank Jawaban Salah)`;

                    if (window.jlptMistakeSaveUrl) {
                        fetch(window.jlptMistakeSaveUrl, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({
                                level: card.dataset.level || 'N5',
                                section: card.dataset.section || 'latihan',
                                topik: card.dataset.topik || 'Latihan',
                                soal_id: card.dataset.soalId || null,
                                pertanyaan: card.dataset.pertanyaan || '',
                                pilihan: JSON.parse(card.dataset.pilihan || '[]'),
                                jawaban_user: choice,
                                jawaban_benar: answer,
                                pembahasan: explanation,
                                audio_script: card.dataset.audioScript || null,
                            }),
                        }).catch(() => {});
                    }
                }
                feedback.hidden = false;
                if (transcript) transcript.hidden = false;
            });
        });
    });

    // === JLPT: EXAM TIMER, NAVIGATOR, FLAG, & AUTO-SUBMIT ===
    const examForm = document.getElementById('jlptExamForm');
    const examTimer = document.getElementById('examTimer');
    const durationInput = document.getElementById('examDurationInput');
    if (examForm && examTimer) {
        const totalSeconds = Math.max(60, Number(examTimer.dataset.seconds || 900));
        let remaining = totalSeconds;

        const formatTime = (sec) => {
            const m = Math.floor(sec / 60);
            const s = sec % 60;
            return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
        };

        const tick = () => {
            examTimer.textContent = formatTime(remaining);
            if (durationInput) durationInput.value = String(Math.max(1, totalSeconds - remaining));
            if (remaining <= 120) examTimer.classList.add('warning');
            if (remaining <= 0) {
                examForm.submit();
                return;
            }
            remaining--;
        };
        tick();
        setInterval(tick, 1000);

        examForm.querySelectorAll('.exam-radio').forEach((radio) => {
            radio.addEventListener('change', () => {
                const idx = radio.dataset.qIndex;
                const navBtn = document.querySelector(`.exam-nav-btn[data-jump="${idx}"]`);
                if (navBtn) navBtn.classList.add('answered');
            });
        });

        examForm.querySelectorAll('.exam-flag-btn').forEach((flagBtn) => {
            flagBtn.addEventListener('click', () => {
                const idx = flagBtn.dataset.qIndex;
                const navBtn = document.querySelector(`.exam-nav-btn[data-jump="${idx}"]`);
                if (navBtn) navBtn.classList.toggle('flagged');
            });
        });

        document.querySelectorAll('.exam-nav-btn[data-jump]').forEach((navBtn) => {
            navBtn.addEventListener('click', () => {
                const target = document.getElementById(`soal-${navBtn.dataset.jump}`);
                target?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    }

    // === JLPT: BANK JAWABAN SALAH DRILL ===
    const remainingEl = document.getElementById('mistakeRemaining');
    document.querySelectorAll('.mistake-drill-card').forEach((card) => {
        const answer = card.dataset.answer || '';
        const explanation = card.dataset.explanation || '';
        const feedback = card.querySelector('.quiz-feedback');
        const options = card.querySelectorAll('.quiz-option');
        let resolved = false;

        options.forEach((btn) => {
            btn.addEventListener('click', () => {
                if (resolved) return;
                const choice = btn.dataset.choice || '';
                if (choice === answer) {
                    resolved = true;
                    options.forEach((o) => (o.disabled = true));
                    btn.classList.add('is-correct');
                    feedback.className = 'quiz-feedback correct';
                    feedback.textContent = `✅ Benar! Soal ditandai sudah dikuasai. ${explanation}`;
                    feedback.hidden = false;

                    if (window.jlptMistakeResolveUrl) {
                        fetch(window.jlptMistakeResolveUrl, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ id: Number(card.dataset.mistakeId || 0) }),
                        }).catch(() => {});
                    }
                    if (remainingEl) {
                        const left = Math.max(0, document.querySelectorAll('.mistake-drill-card').length - document.querySelectorAll('.mistake-drill-card .quiz-feedback.correct').length);
                        remainingEl.textContent = `${left} soal tersisa`;
                    }
                } else {
                    btn.classList.add('is-wrong');
                    feedback.className = 'quiz-feedback wrong';
                    feedback.textContent = '❌ Masih belum tepat, coba pilih jawaban lain!';
                    feedback.hidden = false;
                }
            });
        });
    });

    // === PARTIKEL: SPEECH CHECKER ===
    document.querySelectorAll('.partikel-speech-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const box = btn.closest('.sentence-example')?.querySelector('.speech-result');
            window.NihongoSpeechChecker?.check(btn.dataset.target || '', box, btn);
        });
    });

    // === PAGINASI / LOAD MORE KANJI & KOSAKATA ===
    const setupPagedReveal = (btnId, wrapId, selector, batchSize, labelWord) => {
        const btn = document.getElementById(btnId);
        const wrap = document.getElementById(wrapId);
        if (!btn) return;
        btn.addEventListener('click', () => {
            const hiddenItems = Array.from(document.querySelectorAll(`${selector}[data-paged-hidden="1"]`));
            hiddenItems.slice(0, batchSize).forEach((el) => {
                el.removeAttribute('data-paged-hidden');
                el.hidden = false;
            });
            const remaining = Math.max(0, hiddenItems.length - batchSize);
            if (remaining === 0 && wrap) {
                wrap.hidden = true;
            } else {
                btn.textContent = `Muat Lebih Banyak ${labelWord} (${remaining} tersisa)`;
            }
        });
    };
    setupPagedReveal('kanjiLoadMoreBtn', 'kanjiLoadMoreWrap', '.kanji-cell', 120, 'Kanji');
    setupPagedReveal('vocabLoadMoreBtn', 'vocabLoadMoreWrap', '.vocab-row', 60, 'Kosakata');
}());
