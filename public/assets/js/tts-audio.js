(function () {
    'use strict';

    let unlocked = false;
    let cachedJaVoice = null;
    let fallbackAudio = null;

    function resolveJapaneseVoice() {
        if (!('speechSynthesis' in window) || typeof window.speechSynthesis.getVoices !== 'function') {
            return null;
        }
        const voices = window.speechSynthesis.getVoices() || [];
        if (!voices.length) return null;
        cachedJaVoice =
            voices.find((v) => v.lang && v.lang.toLowerCase() === 'ja-jp') ||
            voices.find((v) => v.lang && v.lang.toLowerCase().startsWith('ja')) ||
            null;
        return cachedJaVoice;
    }

    if ('speechSynthesis' in window) {
        resolveJapaneseVoice();
        if (typeof window.speechSynthesis.addEventListener === 'function') {
            window.speechSynthesis.addEventListener('voiceschanged', resolveJapaneseVoice);
        } else {
            window.speechSynthesis.onvoiceschanged = resolveJapaneseVoice;
        }
    }

    function unlockAudio() {
        if (unlocked) return;
        unlocked = true;
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (AudioCtx) {
                const ctx = new AudioCtx();
                if (ctx.state === 'suspended') {
                    ctx.resume().catch(() => {});
                }
            }
        } catch (_) {}

        try {
            if ('speechSynthesis' in window) {
                resolveJapaneseVoice();
                const silent = new SpeechSynthesisUtterance('');
                silent.volume = 0;
                silent.lang = 'ja-JP';
                window.speechSynthesis.speak(silent);
            }
        } catch (_) {}
    }

    ['touchstart', 'touchend', 'click'].forEach((ev) => {
        document.addEventListener(ev, unlockAudio, { passive: true, once: true });
    });

    function showAudioToast(message) {
        let toast = document.getElementById('nihongoAudioToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'nihongoAudioToast';
            toast.style.cssText = [
                'position:fixed',
                'left:50%',
                'bottom:84px',
                'transform:translateX(-50%)',
                'z-index:9999',
                'max-width:calc(100vw - 24px)',
                'padding:10px 14px',
                'border-radius:12px',
                'background:#102039',
                'color:#fff',
                'font-size:0.84rem',
                'font-weight:700',
                'box-shadow:0 8px 24px rgba(16,32,57,0.28)',
                'text-align:center',
            ].join(';');
            document.body.appendChild(toast);
        }
        toast.textContent = message;
        toast.hidden = false;
        clearTimeout(toast._hideTimer);
        toast._hideTimer = setTimeout(() => {
            toast.hidden = true;
        }, 3200);
    }

    function playHtml5Fallback(text, rate, onError, onEnd, lang) {
        try {
            if (!fallbackAudio) {
                fallbackAudio = new Audio();
                fallbackAudio.setAttribute('playsinline', '');
                fallbackAudio.playsInline = true;
                fallbackAudio.preload = 'metadata';
            }
            fallbackAudio.pause();
            fallbackAudio.playbackRate = Math.min(1.5, Math.max(0.6, Number(rate) || 1.0));
            const encoded = encodeURIComponent(String(text).slice(0, 200));
            fallbackAudio.onended = function () { if (typeof onEnd === 'function') onEnd(); };
            var base = window.location.pathname.indexOf('/index.php') !== -1 ? window.location.pathname.slice(0, window.location.pathname.indexOf('/index.php')) + '/index.php' : '';
            fallbackAudio.src = window.location.origin + base + '/api/tts?tl=' + (lang === 'id' ? 'id' : 'ja') + '&q=' + encoded;
            const playPromise = fallbackAudio.play();
            if (playPromise && typeof playPromise.catch === 'function') {
                playPromise.catch(() => {
                    showAudioToast('Audio pelafalan gagal diputar. Pastikan suara perangkat aktif.');
                    if (typeof onError === 'function') onError();
                });
            }
        } catch (_) {
            showAudioToast('Audio pelafalan tidak tersedia di perangkat ini.');
            if (typeof onError === 'function') onError();
        }
    }

    function stop() {
        try {
            if (window.AndroidTTS && typeof window.AndroidTTS.stop === 'function') {
                window.AndroidTTS.stop();
            }
        } catch (_) {}
        try {
            if ('speechSynthesis' in window) {
                window.speechSynthesis.cancel();
            }
        } catch (_) {}
        try {
            if (fallbackAudio) {
                fallbackAudio.pause();
                fallbackAudio.currentTime = 0;
            }
        } catch (_) {}
    }

    function speak(text, options) {
        const clean = String(text || '').trim();
        if (!clean) return;

        const opts = options || {};
        const rate = Number(opts.rate) || 0.92;
        const lang = opts.lang === 'id' ? 'id' : 'ja';
        unlockAudio();

        // 1. Native Android WebView TextToSpeech Bridge
        try {
            if (window.AndroidTTS && typeof window.AndroidTTS.speak === 'function') {
                const ok = window.AndroidTTS.speak(clean, rate);
                if (ok !== false) return;
            }
        } catch (_) {}

        // 2. Web Speech API (Browser Mobile & Desktop)
        if ('speechSynthesis' in window && typeof window.SpeechSynthesisUtterance === 'function') {
            try {
                window.speechSynthesis.cancel();
                if (window.speechSynthesis.paused) {
                    window.speechSynthesis.resume();
                }

                const utter = new SpeechSynthesisUtterance(clean);
                utter.lang = lang === 'id' ? 'id-ID' : 'ja-JP';
                utter.rate = rate;
                utter.volume = 1;

                let voice = null;
                if (lang === 'ja') {
                    voice = cachedJaVoice || resolveJapaneseVoice();
                } else {
                    const voices = window.speechSynthesis.getVoices() || [];
                    voice = voices.find((v) => v.lang && v.lang.toLowerCase().startsWith('id')) || null;
                }
                if (!voice) {
                    // Tidak ada voice Jepang di perangkat: speechSynthesis akan diam.
                    // Putar fallback sekarang juga, masih dalam gestur klik pengguna,
                    // supaya tidak diblokir kebijakan autoplay browser.
                    playHtml5Fallback(clean, rate, opts.onError, opts.onEnd, lang);
                    return;
                }
                if (voice) {
                    utter.voice = voice;
                }

                let settled = false;
                utter.onstart = () => {
                    settled = true;
                    if (typeof opts.onStart === 'function') opts.onStart();
                };
                utter.onend = () => {
                    settled = true;
                    if (typeof opts.onEnd === 'function') opts.onEnd();
                };
                utter.onerror = () => {
                    if (settled) return;
                    settled = true;
                    playHtml5Fallback(clean, rate, opts.onError, opts.onEnd, lang);
                };

                window.speechSynthesis.speak(utter);

                // Fallback jika speechSynthesis diam (sering terjadi di WebView/mobile tertentu)
                setTimeout(() => {
                    if (!settled && !window.speechSynthesis.speaking && !window.speechSynthesis.pending) {
                        settled = true;
                        playHtml5Fallback(clean, rate, opts.onError, opts.onEnd, lang);
                    }
                }, 450);
                return;
            } catch (_) {}
        }

        // 3. Fallback HTML5 <audio>
        playHtml5Fallback(clean, rate, opts.onError, opts.onEnd, lang);
    }

    window.NihongoAudio = {
        speak,
        stop,
        unlock: unlockAudio,
    };
}());
