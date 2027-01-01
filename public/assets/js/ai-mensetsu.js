(function () {
    'use strict';

    const cfg = window.NIHONGO_AI_MENSETSU_CONFIG || {};
    let csrfHash = cfg.csrfHash || '';
    let activeSessionId = 0;
    let maxQuestions = 5;
    let currentQuestion = 1;
    let currentTurn = null;
    let showTranslation = false;
    let isBusy = false;

    let mediaStream = null;
    let cameraEnabled = false;
    let locationLabel = '';
    let meetingTimerId = null;
    let meetingSeconds = 0;

    const setupCard = document.getElementById('mensetsuSetupCard');
    const activeArea = document.getElementById('mensetsuActiveArea');
    const evalCard = document.getElementById('mensetsuEvalCard');

    const lobbyPreviewVideo = document.getElementById('lobbyPreviewVideo');
    const lobbyVideoPlaceholder = document.getElementById('lobbyVideoPlaceholder');
    const btnCheckDevices = document.getElementById('btnCheckDevices');
    const btnCheckLocation = document.getElementById('btnCheckLocation');
    const lobbyCamStatus = document.getElementById('lobbyCamStatus');
    const lobbyMicStatus = document.getElementById('lobbyMicStatus');
    const lobbyLocStatus = document.getElementById('lobbyLocStatus');

    const meetingUserVideo = document.getElementById('meetingUserVideo');
    const meetingUserPlaceholder = document.getElementById('meetingUserPlaceholder');
    const btnToggleCamera = document.getElementById('btnToggleCamera');
    const pipMicIndicator = document.getElementById('pipMicIndicator');
    const timerEl = document.getElementById('mensetsuTimer');
    const meetingLocTextEl = document.getElementById('meetingLocationText');
    const speakingRingEl = document.getElementById('mensetsuSpeakingRing');
    const waveformEl = document.getElementById('mensetsuWaveform');

    const jobSelect = document.getElementById('mensetsuJobSelect');
    const wrapCustomJob = document.getElementById('wrapMensetsuCustomJob');
    const customJobInput = document.getElementById('mensetsuCustomJobInput');
    const levelSelect = document.getElementById('mensetsuLevelSelect');
    const modeSelect = document.getElementById('mensetsuModeSelect');
    const countSelect = document.getElementById('mensetsuCountSelect');
    const cvFileEl = document.getElementById('mensetsuCvFile');
    const cvInputEl = document.getElementById('mensetsuCvInput');
    const setupErrEl = document.getElementById('mensetsuSetupError');
    const startBtn = document.getElementById('btnStartAiMensetsu');

    const statusJobBadge = document.getElementById('statusJobBadge');
    const progressPill = document.getElementById('mensetsuProgressPill');
    const changeScenarioBtn = document.getElementById('btnChangeScenario');
    const finishBtn = document.getElementById('btnFinishAiMensetsu');

    const interviewerNoteEl = document.getElementById('mensetsuInterviewerNote');
    const currentJpEl = document.getElementById('mensetsuCurrentJp');
    const currentHintEl = document.getElementById('mensetsuCurrentHint');
    const currentRomajiEl = document.getElementById('mensetsuCurrentRomaji');
    const currentIdEl = document.getElementById('mensetsuCurrentId');
    const playBtn = document.getElementById('btnInterviewerPlay');
    const slowBtn = document.getElementById('btnInterviewerSlow');
    const toggleTransBtn = document.getElementById('btnToggleTranslation');

    const replyComposer = document.getElementById('mensetsuReplyComposer');
    const answerInput = document.getElementById('mensetsuAnswerInput');
    const voiceBtn = document.getElementById('btnMensetsuVoice');
    const micStatusEl = document.getElementById('mensetsuMicStatus');
    const needHintBtn = document.getElementById('btnNeedHint');
    const skipBtn = document.getElementById('btnSkipQuestion');
    const sendReplyBtn = document.getElementById('btnSendMensetsuReply');

    const hintPanel = document.getElementById('mensetsuHintPanel');
    const closeHintBtn = document.getElementById('btnCloseHint');
    const hintTipsEl = document.getElementById('mensetsuHintTips');
    const hintSamplesEl = document.getElementById('mensetsuHintSamples');
    const arenaAlert = document.getElementById('mensetsuArenaAlert');

    const logDetails = document.getElementById('mensetsuLogDetails');
    const logCountEl = document.getElementById('mensetsuLogCount');
    const chatThread = document.getElementById('mensetsuChatThread');
    const restartBtn = document.getElementById('btnRestartAiMensetsu');

    const sideTargetJob = document.getElementById('sideTargetJob');
    const sideLevel = document.getElementById('sideLevel');
    const tipsListEl = document.getElementById('mensetsuTipsList');

    const SECTOR_TIPS = {
        'SSW Kaigo (Perawat Lansia)': [
            'Tekankan kesabaran, empati, dan kemampuan berkomunikasi lembut dengan lansia.',
            'Siapkan penjelasan mengapa Anda memilih bidang perawatan lansia (介護).',
            'Pahami kosakata dasar seperti 安全 (keselamatan), 清潔 (kebersihan), dan 協力 (kerja sama).',
        ],
        'SSW Pengolahan Makanan': [
            'Tonjolkan kedisiplinan terhadap kebersihan (衛生管理) dan ketelitian mengikuti SOP.',
            'Ceritakan pengalaman bekerja dalam tim atau berdiri lama dengan fokus tinggi.',
            'Gunakan kalimat sopan dan singkat saat mengonfirmasi instruksi kerja.',
        ],
        'IT Engineer / Software Developer': [
            'Jelaskan proyek teknis atau stack pemrograman yang pernah Anda kerjakan di CV.',
            'Tekankan kemampuan kolaborasi tim, dokumentasi, dan kemauan belajar teknologi baru.',
            'Siapkan jawaban tentang bagaimana Anda menyelesaikan bug atau kendala teknis.',
        ],
    };

    // =========================================================
    // ZONA WAKTU & LOKASI KASAR (TANPA KOORDINAT PRESISI)
    // =========================================================
    function detectTimezoneLabel() {
        try {
            const tz = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
            if (tz.includes('Tokyo') || tz.includes('Asia/Tokyo')) return 'Jepang (JST)';
            if (tz.includes('Jakarta') || tz.includes('Pontianak')) return 'Indonesia (WIB)';
            if (tz.includes('Makassar')) return 'Indonesia (WITA)';
            if (tz.includes('Jayapura')) return 'Indonesia (WIT)';
            return tz || 'Lokal';
        } catch (_) {
            return 'Indonesia (WIB)';
        }
    }

    locationLabel = detectTimezoneLabel();
    if (lobbyLocStatus) lobbyLocStatus.textContent = locationLabel;
    if (meetingLocTextEl) meetingLocTextEl.textContent = locationLabel;

    btnCheckLocation?.addEventListener('click', () => {
        if (!('geolocation' in navigator)) {
            if (lobbyLocStatus) lobbyLocStatus.textContent = `${locationLabel} (GPS tidak tersedia)`;
            return;
        }
        if (lobbyLocStatus) lobbyLocStatus.textContent = 'Mendeteksi wilayah...';
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                // Gunakan perkiraan wilayah kasar dari bujur/lintang tanpa menyimpan koordinat GPS ke server
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                if (lat >= 24 && lat <= 46 && lng >= 122 && lng <= 154) {
                    locationLabel = 'Jepang (JST)';
                } else if (lat >= -11 && lat <= 6 && lng >= 95 && lng <= 141) {
                    locationLabel = detectTimezoneLabel();
                } else {
                    locationLabel = detectTimezoneLabel();
                }
                if (lobbyLocStatus) lobbyLocStatus.textContent = `${locationLabel} (Terverifikasi)`;
                if (meetingLocTextEl) meetingLocTextEl.textContent = locationLabel;
            },
            () => {
                if (lobbyLocStatus) lobbyLocStatus.textContent = `${locationLabel} (Izin GPS dilewati)`;
            },
            { timeout: 6000 }
        );
    });

    // =========================================================
    // KAMERA & MIKROFON LOKAL (100% DI BROWSER, AUTO STOP)
    // =========================================================
    function syncVideoElements() {
        const hasVideo = Boolean(mediaStream && cameraEnabled && mediaStream.getVideoTracks().some((t) => t.enabled && t.readyState === 'live'));
        [
            [lobbyPreviewVideo, lobbyVideoPlaceholder],
            [meetingUserVideo, meetingUserPlaceholder],
        ].forEach(([vid, ph]) => {
            if (!vid || !ph) return;
            if (hasVideo) {
                if (vid.srcObject !== mediaStream) vid.srcObject = mediaStream;
                vid.hidden = false;
                ph.hidden = true;
            } else {
                vid.srcObject = null;
                vid.hidden = true;
                ph.hidden = false;
            }
        });

        if (btnToggleCamera && window.NihongoIcons) {
            window.NihongoIcons.setLabel(
                btnToggleCamera,
                hasVideo ? 'video' : 'video-off',
                hasVideo ? 'Kamera On' : 'Kamera Off',
                17
            );
        }
    }

    function stopAllMediaTracks() {
        if (mediaStream) {
            mediaStream.getTracks().forEach((track) => {
                try { track.stop(); } catch (_) {}
            });
            mediaStream = null;
        }
        cameraEnabled = false;
        syncVideoElements();
    }

    async function enableCameraAndMic() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            if (lobbyCamStatus) lobbyCamStatus.textContent = 'Kamera tidak didukung browser ini';
            return;
        }
        try {
            stopAllMediaTracks();
            mediaStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
            cameraEnabled = true;
            if (lobbyCamStatus) lobbyCamStatus.textContent = 'Aktif (Privat Lokal)';
            if (lobbyMicStatus) lobbyMicStatus.textContent = SpeechRec ? 'Siap (ja-JP)' : 'Browser pakai ketik teks';
            syncVideoElements();
        } catch (_) {
            cameraEnabled = false;
            if (lobbyCamStatus) lobbyCamStatus.textContent = 'Izin ditolak / Tidak ada kamera (Mode Avatar)';
            syncVideoElements();
        }
    }

    btnCheckDevices?.addEventListener('click', enableCameraAndMic);
    btnToggleCamera?.addEventListener('click', async () => {
        if (!mediaStream) {
            await enableCameraAndMic();
            return;
        }
        cameraEnabled = !cameraEnabled;
        mediaStream.getVideoTracks().forEach((t) => { t.enabled = cameraEnabled; });
        syncVideoElements();
    });

    window.addEventListener('beforeunload', stopAllMediaTracks);

    // =========================================================
    // TIMER MEETING & TTS JA-JP DENGAN ANIMASI WAVEFORM
    // =========================================================
    function startMeetingTimer() {
        stopMeetingTimer();
        meetingSeconds = 0;
        if (timerEl) timerEl.textContent = '00:00';
        meetingTimerId = setInterval(() => {
            meetingSeconds++;
            const mm = String(Math.floor(meetingSeconds / 60)).padStart(2, '0');
            const ss = String(meetingSeconds % 60).padStart(2, '0');
            if (timerEl) timerEl.textContent = `${mm}:${ss}`;
        }, 1000);
    }

    function stopMeetingTimer() {
        if (meetingTimerId) {
            clearInterval(meetingTimerId);
            meetingTimerId = null;
        }
    }

    function setSpeakingVisual(active) {
        speakingRingEl?.classList.toggle('is-speaking', active);
        waveformEl?.classList.toggle('is-speaking', active);
    }

    function cleanForJapaneseTts(text) {
        return String(text || '')
            .replace(/[*_`#>~]/g, '')
            .replace(/[\u{1F300}-\u{1FAFF}\u{2600}-\u{27BF}]/gu, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function speakJapanese(text, rate) {
        const clean = cleanForJapaneseTts(text);
        if (!clean) return;
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
            const u = new SpeechSynthesisUtterance(clean);
            u.lang = 'ja-JP';
            u.rate = rate || 0.92;
            const jaVoice = window.speechSynthesis.getVoices().find((v) => v.lang && v.lang.toLowerCase().startsWith('ja'));
            if (jaVoice) u.voice = jaVoice;
            u.onstart = () => setSpeakingVisual(true);
            u.onend = () => setSpeakingVisual(false);
            u.onerror = () => setSpeakingVisual(false);
            window.speechSynthesis.speak(u);
        } else if (window.NihongoAudio && typeof window.NihongoAudio.speak === 'function') {
            window.NihongoAudio.speak(clean, { rate: rate || 0.92 });
        }
    }

    function showError(el, msg) {
        if (!el) return;
        el.hidden = false;
        if (window.NihongoIcons) {
            window.NihongoIcons.setLabel(el, 'alert-triangle', msg, 16);
        } else {
            el.textContent = msg;
        }
    }

    function hideError(el) {
        if (!el) return;
        el.hidden = true;
        el.textContent = '';
    }

    async function postApi(url, payload) {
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

    function updateSidebarTips(jobName) {
        if (!tipsListEl) return;
        const tips = SECTOR_TIPS[jobName] || [
            'Awali dengan salam sopan (よろしくお願いいたします) dan arahkan pandangan ke kamera.',
            'Hubungkan jawaban dengan pengalaman kerja/magang nyata yang tertulis di CV Anda.',
            'Tekankan komitmen pada keselamatan kerja (安全), kedisiplinan waktu, dan kerja sama tim.',
        ];
        tipsListEl.replaceChildren();
        tips.forEach((t) => {
            const li = document.createElement('li');
            li.textContent = t;
            tipsListEl.appendChild(li);
        });
    }

    function syncTranslationVisibility() {
        if (currentHintEl) currentHintEl.hidden = !showTranslation;
        if (toggleTransBtn) {
            toggleTransBtn.setAttribute('aria-pressed', showTranslation ? 'true' : 'false');
            toggleTransBtn.classList.toggle('is-active', showTranslation);
            if (window.NihongoIcons) {
                window.NihongoIcons.setLabel(
                    toggleTransBtn,
                    showTranslation ? 'eye-off' : 'eye',
                    showTranslation ? 'Sembunyikan' : 'Subtitle',
                    17
                );
            }
        }
    }

    function renderActiveTurn(turn) {
        currentTurn = turn;
        if (!turn) return;
        if (interviewerNoteEl) {
            if (turn.interviewer_note) {
                interviewerNoteEl.hidden = false;
                interviewerNoteEl.textContent = turn.interviewer_note;
            } else {
                interviewerNoteEl.hidden = true;
                interviewerNoteEl.textContent = '';
            }
        }
        if (currentJpEl) currentJpEl.textContent = turn.interviewer_jp || '';
        if (currentRomajiEl) currentRomajiEl.textContent = turn.interviewer_romaji || '';
        if (currentIdEl) currentIdEl.textContent = turn.interviewer_id || '';
        if (hintPanel) hintPanel.hidden = true;
        syncTranslationVisibility();
    }

    function appendLogPair(questionJp, userAnswer) {
        if (!chatThread) return;
        if (logDetails) logDetails.hidden = false;

        const qCard = document.createElement('article');
        qCard.className = 'mensetsu-turn-card interviewer';
        const qStrong = document.createElement('strong');
        qStrong.textContent = 'Tanaka-san';
        const qP = document.createElement('p');
        qP.className = 'jp-readable';
        qP.style.margin = '0';
        qP.textContent = questionJp || '';
        qCard.append(qStrong, qP);
        chatThread.appendChild(qCard);

        if (userAnswer) {
            const aCard = document.createElement('article');
            aCard.className = 'mensetsu-turn-card candidate';
            const aStrong = document.createElement('strong');
            aStrong.textContent = 'Jawaban Anda';
            const aP = document.createElement('p');
            aP.className = 'jp-readable';
            aP.style.margin = '0';
            aP.textContent = userAnswer;
            aCard.append(aStrong, aP);
            chatThread.appendChild(aCard);
        }

        if (logCountEl) {
            logCountEl.textContent = String(chatThread.querySelectorAll('.mensetsu-turn-card.interviewer').length);
        }
    }

    function updateCriteriaBars(lang, rel, eti) {
        const setBar = (valId, barId, score) => {
            const valEl = document.getElementById(valId);
            const barEl = document.getElementById(barId);
            if (valEl) valEl.textContent = score !== null ? `${score}/100` : '—';
            if (barEl) barEl.style.width = score !== null ? `${Math.max(0, Math.min(100, score))}%` : '0%';
        };
        setBar('critLangVal', 'critLangBar', lang);
        setBar('critRelVal', 'critRelBar', rel);
        setBar('critEtiVal', 'critEtiBar', eti);
    }

    function renderEvaluation(ev) {
        if (!ev || !evalCard) return;
        evalCard.hidden = false;
        const overall = Number(ev.score_overall ?? 0);
        const rel = Number(ev.score_relevance ?? 0);
        const lang = Number(ev.score_language ?? 0);
        const eti = Number(ev.score_etiquette ?? 0);

        document.getElementById('evalScoreOverall').textContent = String(overall);
        document.getElementById('evalScoreRelevance').textContent = String(rel);
        document.getElementById('evalScoreLanguage').textContent = String(lang);
        document.getElementById('evalScoreEtiquette').textContent = String(eti);
        document.getElementById('evalSummaryText').textContent = ev.summary || '';
        updateCriteriaBars(lang, rel, eti);

        const goodUl = document.getElementById('evalGoodPoints');
        if (goodUl) {
            goodUl.replaceChildren();
            (ev.good_points || []).forEach((pt) => {
                const li = document.createElement('li');
                li.textContent = String(pt);
                goodUl.appendChild(li);
            });
        }

        const vocabWrap = document.getElementById('evalVocabList');
        if (vocabWrap) {
            vocabWrap.replaceChildren();
            (ev.vocabulary || []).forEach((v) => {
                const row = document.createElement('div');
                row.className = 'mensetsu-vocab-item';
                const strong = document.createElement('strong');
                strong.className = 'jp-readable';
                strong.textContent = `${v.jp || ''} (${v.reading || ''})`;
                const span = document.createElement('span');
                span.textContent = v.arti || '';
                row.append(strong, span);
                vocabWrap.appendChild(row);
            });
        }

        const corrWrap = document.getElementById('evalCorrectionsList');
        if (corrWrap) {
            corrWrap.replaceChildren();
            (ev.corrections || []).forEach((c) => {
                const box = document.createElement('div');
                box.className = 'mensetsu-corr-item';
                const orig = document.createElement('p');
                const origTag = document.createElement('span');
                origTag.className = 'badge-category';
                origTag.textContent = 'Jawaban Anda';
                const origTxt = document.createElement('span');
                origTxt.textContent = ' ' + (c.user_said || '');
                orig.append(origTag, origTxt);

                const better = document.createElement('p');
                better.className = 'jp-readable';
                const betTag = document.createElement('span');
                betTag.className = 'romaji-pill';
                betTag.textContent = 'Saran Keigo';
                const betTxt = document.createElement('strong');
                betTxt.textContent = ' ' + (c.better_jp || '');
                better.append(betTag, betTxt);

                const exp = document.createElement('small');
                exp.textContent = c.explanation_id || '';
                box.append(orig, better, exp);
                corrWrap.appendChild(box);
            });
        }
        evalCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    jobSelect?.addEventListener('change', () => {
        if (wrapCustomJob) wrapCustomJob.hidden = jobSelect.value !== '__custom__';
        const job = jobSelect.value === '__custom__' ? (customJobInput?.value || 'Kustom') : jobSelect.value;
        if (sideTargetJob) sideTargetJob.textContent = job;
        updateSidebarTips(job);
    });

    levelSelect?.addEventListener('change', () => {
        if (sideLevel) sideLevel.textContent = levelSelect.value;
    });

    cvFileEl?.addEventListener('change', () => {
        const file = cvFileEl.files?.[0];
        if (!file || !cvInputEl) return;
        const reader = new FileReader();
        reader.onload = () => {
            cvInputEl.value = String(reader.result || '').slice(0, 2500);
        };
        reader.readAsText(file);
    });

    toggleTransBtn?.addEventListener('click', () => {
        showTranslation = !showTranslation;
        syncTranslationVisibility();
    });

    playBtn?.addEventListener('click', () => speakJapanese(currentTurn?.interviewer_jp, 0.92));
    slowBtn?.addEventListener('click', () => speakJapanese(currentTurn?.interviewer_jp, 0.75));
    closeHintBtn?.addEventListener('click', () => { if (hintPanel) hintPanel.hidden = true; });

    startBtn?.addEventListener('click', async () => {
        if (isBusy) return;
        hideError(setupErrEl);

        const targetJob = jobSelect?.value === '__custom__'
            ? (customJobInput?.value || '').trim()
            : (jobSelect?.value || 'SSW Kaigo (Perawat Lansia)');
        if (!targetJob) {
            showError(setupErrEl, 'Isi nama pekerjaan/sektor terlebih dahulu.');
            return;
        }

        isBusy = true;
        startBtn.disabled = true;
        if (window.NihongoIcons) {
            window.NihongoIcons.setLabel(startBtn, 'loader', 'Memasuki ruang meeting...', 15);
            startBtn.querySelector('svg')?.classList.add('ui-icon-spin');
        }

        try {
            const level = levelSelect?.value || 'N5-N4';
            const mode = modeSelect?.value || 'voice';
            const res = await postApi(cfg.startUrl, {
                target_job: targetJob,
                language_level: level,
                answer_mode: mode,
                max_questions: Number(countSelect?.value || 5),
                cv_summary: cvInputEl?.value || '',
                location_label: locationLabel,
            });

            activeSessionId = Number(res.session_id || 0);
            maxQuestions = Number(res.max_questions || 5);
            currentQuestion = Number(res.question_num || 1);
            showTranslation = false;

            if (setupCard) setupCard.hidden = true;
            if (evalCard) evalCard.hidden = true;
            if (activeArea) activeArea.hidden = false;
            if (replyComposer) replyComposer.hidden = false;
            if (chatThread) chatThread.replaceChildren();
            if (logDetails) logDetails.hidden = true;
            if (voiceBtn) voiceBtn.hidden = mode === 'text';

            if (statusJobBadge) statusJobBadge.textContent = targetJob;
            if (progressPill) progressPill.textContent = `${currentQuestion} / ${maxQuestions}`;
            if (sideTargetJob) sideTargetJob.textContent = targetJob;
            if (sideLevel) sideLevel.textContent = level;
            updateSidebarTips(targetJob);
            updateCriteriaBars(null, null, null);
            syncVideoElements();
            startMeetingTimer();

            renderActiveTurn(res.turn);
            speakJapanese(res.turn?.interviewer_jp, 0.92);
        } catch (err) {
            showError(setupErrEl, err && err.name === 'AbortError' ? 'Waktu tunggu habis. Silakan coba lagi.' : (err.message || 'Gagal memulai simulasi.'));
        } finally {
            isBusy = false;
            startBtn.disabled = false;
            if (window.NihongoIcons) window.NihongoIcons.setLabel(startBtn, 'play', 'Masuk Ruang Wawancara', 15);
        }
    });

    async function sendCandidateReply(isSkip) {
        if (isBusy || !activeSessionId) return;
        const ans = isSkip ? '' : (answerInput?.value || '').trim();
        if (!isSkip && !ans) {
            showError(arenaAlert, 'Ucapkan atau ketik jawaban Anda terlebih dahulu.');
            return;
        }

        hideError(arenaAlert);
        isBusy = true;
        sendReplyBtn.disabled = true;
        skipBtn.disabled = true;
        finishBtn.disabled = true;

        const prevQuestionJp = currentTurn?.interviewer_jp || '';
        if (!isSkip) answerInput.value = '';

        try {
            const res = await postApi(cfg.respondUrl, {
                session_id: activeSessionId,
                user_answer: ans,
                skip: Boolean(isSkip),
            });
            appendLogPair(prevQuestionJp, res.recorded_text || ans);

            currentQuestion = Number(res.question_num || currentQuestion);
            if (progressPill) progressPill.textContent = `${currentQuestion} / ${maxQuestions}`;
            renderActiveTurn(res.turn);
            speakJapanese(res.turn?.interviewer_jp, 0.92);

            if (res.is_closing && replyComposer) {
                replyComposer.hidden = true;
            }
        } catch (err) {
            if (!isSkip) answerInput.value = ans;
            showError(arenaAlert, err && err.name === 'AbortError' ? 'Waktu tunggu habis. Silakan kirim ulang.' : (err.message || 'Gagal mengirim jawaban.'));
        } finally {
            isBusy = false;
            sendReplyBtn.disabled = false;
            skipBtn.disabled = false;
            finishBtn.disabled = false;
        }
    }

    sendReplyBtn?.addEventListener('click', () => sendCandidateReply(false));
    skipBtn?.addEventListener('click', () => sendCandidateReply(true));
    answerInput?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendCandidateReply(false);
        }
    });

    needHintBtn?.addEventListener('click', async () => {
        if (isBusy || !activeSessionId || !cfg.hintUrl) return;
        hideError(arenaAlert);
        needHintBtn.disabled = true;
        try {
            const res = await postApi(cfg.hintUrl, { session_id: activeSessionId });
            const hint = res.hint || {};
            if (hintPanel) hintPanel.hidden = false;
            if (hintTipsEl) hintTipsEl.textContent = hint.tips_id || '';
            if (hintSamplesEl) {
                hintSamplesEl.replaceChildren();
                (hint.samples || []).forEach((s) => {
                    const box = document.createElement('div');
                    box.className = 'mensetsu-hint-sample';
                    const jp = document.createElement('strong');
                    jp.className = 'jp-readable';
                    jp.textContent = s.jp || '';
                    const rom = document.createElement('small');
                    rom.textContent = `${s.romaji || ''} — ${s.arti || ''}`;
                    const useBtn = document.createElement('button');
                    useBtn.type = 'button';
                    useBtn.className = 'button secondary prep-mini-btn';
                    useBtn.textContent = 'Pakai Contoh';
                    useBtn.addEventListener('click', () => {
                        if (answerInput) answerInput.value = s.jp || '';
                    });
                    box.append(jp, rom, useBtn);
                    hintSamplesEl.appendChild(box);
                });
            }
        } catch (err) {
            showError(arenaAlert, err.message || 'Gagal memuat ide jawaban.');
        } finally {
            needHintBtn.disabled = false;
        }
    });

    finishBtn?.addEventListener('click', async () => {
        if (isBusy || !activeSessionId) return;
        hideError(arenaAlert);
        isBusy = true;
        finishBtn.disabled = true;
        sendReplyBtn.disabled = true;

        if ('speechSynthesis' in window) window.speechSynthesis.cancel();
        stopMeetingTimer();
        stopAllMediaTracks();

        if (window.NihongoIcons) {
            window.NihongoIcons.setLabel(finishBtn, 'loader', 'Menilai...', 17);
            finishBtn.querySelector('svg')?.classList.add('ui-icon-spin');
        }

        try {
            const res = await postApi(cfg.finishUrl, {
                session_id: activeSessionId,
                user_answer: (answerInput?.value || '').trim(),
            });
            if (replyComposer) replyComposer.hidden = true;
            if (activeArea) activeArea.hidden = true;
            renderEvaluation(res.evaluation);
        } catch (err) {
            showError(arenaAlert, err && err.name === 'AbortError' ? 'Waktu tunggu habis saat menilai. Silakan klik Akhiri & Evaluasi lagi.' : (err.message || 'Gagal menilai wawancara.'));
        } finally {
            isBusy = false;
            finishBtn.disabled = false;
            sendReplyBtn.disabled = false;
            if (window.NihongoIcons) window.NihongoIcons.setLabel(finishBtn, 'phone-off', 'Akhiri & Evaluasi', 17);
        }
    });

    function resetToSetup() {
        activeSessionId = 0;
        if ('speechSynthesis' in window) window.speechSynthesis.cancel();
        stopMeetingTimer();
        stopAllMediaTracks();
        if (evalCard) evalCard.hidden = true;
        if (activeArea) activeArea.hidden = true;
        if (setupCard) setupCard.hidden = false;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    changeScenarioBtn?.addEventListener('click', resetToSetup);
    restartBtn?.addEventListener('click', resetToSetup);

    // Web Speech API (ja-JP)
    const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
    let recognition = null;
    let isRecording = false;
    if (lobbyMicStatus && !SpeechRec) {
        lobbyMicStatus.textContent = 'Speech-to-Text tidak didukung browser ini (pakai ketik teks)';
    }

    voiceBtn?.addEventListener('click', () => {
        if (!SpeechRec) {
            showError(arenaAlert, 'Browser ini belum mendukung Speech-to-Text. Silakan ketik jawaban Anda langsung di kolom teks.');
            return;
        }
        if (isRecording && recognition) {
            try { recognition.stop(); } catch (_) {}
            return;
        }
        hideError(arenaAlert);
        recognition = new SpeechRec();
        recognition.lang = 'ja-JP';
        recognition.interimResults = true;
        isRecording = true;
        voiceBtn.classList.add('is-recording');
        if (window.NihongoIcons) {
            window.NihongoIcons.setLabel(voiceBtn, 'square', 'Berhenti Bicara', 17);
            if (pipMicIndicator) pipMicIndicator.innerHTML = window.NihongoIcons.svg('mic', 12);
        }
        if (micStatusEl) micStatusEl.textContent = 'Mikrofon aktif (ja-JP)... ucapkan jawaban Anda.';

        const baseText = answerInput?.value ? `${answerInput.value} ` : '';
        recognition.onresult = (event) => {
            let transcript = '';
            for (let i = 0; i < event.results.length; i++) {
                transcript += event.results[i][0].transcript;
            }
            if (answerInput) answerInput.value = (baseText + transcript).trim();
        };
        recognition.onerror = () => {
            showError(arenaAlert, 'Suara belum tertangkap atau izin mikrofon ditolak. Anda tetap bisa mengetik jawaban.');
        };
        recognition.onend = () => {
            isRecording = false;
            voiceBtn.classList.remove('is-recording');
            if (window.NihongoIcons) {
                window.NihongoIcons.setLabel(voiceBtn, 'mic', 'Bicara (ja-JP)', 17);
                if (pipMicIndicator) pipMicIndicator.innerHTML = window.NihongoIcons.svg('mic-off', 12);
            }
            if (micStatusEl) micStatusEl.textContent = 'Tekan tombol Bicara (ja-JP) atau ketik langsung jawaban Anda.';
        };
        try {
            recognition.start();
        } catch (_) {
            isRecording = false;
            voiceBtn.classList.remove('is-recording');
        }
    });

    // Hydrate active session if resumed from DB
    if (cfg.activeSession && cfg.activeSession.id) {
        const s = cfg.activeSession;
        activeSessionId = Number(s.id);
        maxQuestions = Number(s.max_questions || 5);
        currentQuestion = Number(s.questions_asked || 1);
        const msgs = Array.isArray(s.messages) ? s.messages : [];
        if (msgs.length > 1) {
            msgs.slice(0, -1).forEach((m) => appendLogPair(m.interviewer_jp, m.user_answer));
        }
        if (msgs.length > 0) {
            renderActiveTurn(msgs[msgs.length - 1]);
        }
        if (voiceBtn) voiceBtn.hidden = s.answer_mode === 'text';
        updateSidebarTips(s.target_job);
        startMeetingTimer();
    }

    // Lihat evaluasi riwayat lama
    document.querySelectorAll('.btn-view-mensetsu-session').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const sid = btn.dataset.sessionId;
            if (!sid || !cfg.sessionUrlBase) return;
            try {
                const resp = await fetch(`${cfg.sessionUrlBase}/${sid}`, { headers: { Accept: 'application/json' } });
                const data = await resp.json();
                if (data && data.ok && data.session && data.session.evaluation) {
                    renderEvaluation(data.session.evaluation);
                }
            } catch (_) {}
        });
    });
}());
