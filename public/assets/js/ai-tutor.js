(function () {
    'use strict';

    const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/webp'];
    const MAX_IMAGE_BYTES = 4 * 1024 * 1024; // 4 MB
    const IMAGE_PROMPTS = [
        { label: 'Terjemahkan teks di gambar ini', prompt: 'Terjemahkan teks bahasa Jepang di gambar ini ke Bahasa Indonesia lengkap dengan furigana dan romaji.' },
        { label: 'Jelaskan tata bahasa / partikelnya', prompt: 'Jelaskan tata bahasa, partikel, dan kosakata penting yang ada pada gambar ini.' },
        { label: 'Bantu jawab soal & alasannya', prompt: 'Bantu jawab soal pada gambar ini dan jelaskan alasan jawaban yang benar secara bertahap.' },
    ];

    const escapeHtml = (value) => String(value || '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    })[character]);

    const inlineMarkdown = (escaped) => escaped
        .replace(/`([^`]+)`/g, '<code>$1</code>')
        .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.+?)\*/g, '<em>$1</em>');

    const iconHtml = (name, size) => (window.NihongoIcons ? window.NihongoIcons.svg(name, size || 15) : '');

    const setBtnLabel = (btn, iconName, text, size) => {
        if (!btn) return;
        if (window.NihongoIcons) {
            window.NihongoIcons.setLabel(btn, iconName, text, size || 15);
        } else {
            btn.textContent = text;
        }
    };

    const JP_RUN_REGEX = /([\u3040-\u309F\u30A0-\u30FF\u4E00-\u9FAF\u3005\u30FC]+(?:[、。！？・「」『』\u3000\s]*[\u3040-\u309F\u30A0-\u30FF\u4E00-\u9FAF\u3005\u30FC]+)*)/g;

    const decorateJapaneseInlineSpeakers = (container) => {
        if (!container || typeof document.createTreeWalker !== 'function') return;
        const walker = document.createTreeWalker(container, NodeFilter.SHOW_TEXT, null);
        const textNodes = [];
        let node;
        while ((node = walker.nextNode())) {
            if (!node.nodeValue || !/[\u3040-\u309F\u30A0-\u30FF\u4E00-\u9FAF]/.test(node.nodeValue)) continue;
            if (node.parentElement && node.parentElement.closest('.ai-jp-speak-btn')) continue;
            textNodes.push(node);
        }

        textNodes.forEach((textNode) => {
            const val = textNode.nodeValue;
            JP_RUN_REGEX.lastIndex = 0;
            let lastIdx = 0;
            let match;
            const frag = document.createDocumentFragment();
            let replaced = false;

            while ((match = JP_RUN_REGEX.exec(val)) !== null) {
                const jpChunk = match[0].trim();
                if (jpChunk.length < 1) continue;
                replaced = true;
                if (match.index > lastIdx) {
                    frag.appendChild(document.createTextNode(val.slice(lastIdx, match.index)));
                }
                frag.appendChild(document.createTextNode(match[0]));

                const speakBtn = document.createElement('button');
                speakBtn.type = 'button';
                speakBtn.className = 'ai-jp-speak-btn';
                speakBtn.innerHTML = iconHtml('volume-2', 13);
                speakBtn.title = `Dengarkan "${jpChunk}" (ja-JP)`;
                speakBtn.setAttribute('aria-label', `Dengarkan pelafalan ${jpChunk}`);
                speakBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    stopActiveTts();
                    speakSingleSegment(jpChunk, 'ja-JP', 0.9);
                });
                frag.appendChild(speakBtn);
                lastIdx = match.index + match[0].length;
            }

            if (replaced) {
                if (lastIdx < val.length) {
                    frag.appendChild(document.createTextNode(val.slice(lastIdx)));
                }
                textNode.parentNode.replaceChild(frag, textNode);
            }
        });
    };

    const renderMarkdown = (element) => {
        if (!element) return;
        const raw = element.dataset.rawText !== undefined ? element.dataset.rawText : (element.textContent || '');
        element.dataset.rawText = raw;

        const lines = escapeHtml(raw).split(/\r?\n/);
        const output = [];
        let listOpen = false;
        let tableRows = [];

        const flushList = () => {
            if (listOpen) {
                output.push('</ul>');
                listOpen = false;
            }
        };

        const flushTable = () => {
            if (!tableRows.length) return;
            const rows = tableRows.filter((row) => !/^\s*\|?[\s:-]+\|[\s|:-]*$/.test(row));
            if (rows.length) {
                output.push('<div class="ai-md-table-wrap"><table class="ai-md-table">');
                rows.forEach((row, idx) => {
                    const cells = row.replace(/^\|/, '').replace(/\|$/, '').split('|').map((c) => c.trim());
                    const tag = idx === 0 ? 'th' : 'td';
                    output.push('<tr>' + cells.map((c) => `<${tag}>${inlineMarkdown(c)}</${tag}>`).join('') + '</tr>');
                });
                output.push('</table></div>');
            }
            tableRows = [];
        };

        lines.forEach((line) => {
            const trimmed = line.trim();
            if (trimmed.startsWith('|') && trimmed.includes('|', 1)) {
                flushList();
                tableRows.push(trimmed);
                return;
            }
            flushTable();

            const heading = line.match(/^\s{0,3}(#{1,3})\s+(.+)$/);
            if (heading) {
                flushList();
                output.push(`<p class="ai-md-heading">${inlineMarkdown(heading[2])}</p>`);
                return;
            }

            const quote = line.match(/^\s*&gt;\s*(.+)$/);
            if (quote) {
                flushList();
                output.push(`<blockquote class="ai-md-quote">${inlineMarkdown(quote[1])}</blockquote>`);
                return;
            }

            const bullet = line.match(/^\s*[-*]\s+(.+)$/);
            if (bullet) {
                if (!listOpen) {
                    output.push('<ul>');
                    listOpen = true;
                }
                output.push(`<li>${inlineMarkdown(bullet[1])}</li>`);
                return;
            }

            flushList();
            if (trimmed !== '') {
                output.push(`<p>${inlineMarkdown(line)}</p>`);
            }
        });

        flushList();
        flushTable();
        element.innerHTML = output.join('');
        decorateJapaneseInlineSpeakers(element);
    };

    const cleanTextForTts = (rawText) => {
        let text = String(rawText || '');
        // Hapus blok kode/backtick, heading markdown, bold/italic, blockquote, garis pemisah, dan pipe tabel
        text = text
            .replace(/```[\s\S]*?```/g, ' ')
            .replace(/`([^`]+)`/g, '$1')
            .replace(/^\s{0,3}#{1,6}\s+/gm, '')
            .replace(/^\s*[-*_]{3,}\s*$/gm, ' ')
            .replace(/^\s*[-*•]\s+/gm, '')
            .replace(/^\s*>\s?/gm, '')
            .replace(/\*\*([^*]+)\*\*/g, '$1')
            .replace(/\*([^*]+)\*/g, '$1')
            .replace(/\|/g, ', ');

        // Hapus emoji / simbol piktografis agar tidak ikut dieja
        try {
            text = text.replace(/[\p{Extended_Pictographic}\uFE0F\u200D]/gu, '');
        } catch (_) {
            text = text.replace(/[\uD83C-\uDBFF][\uDC00-\uDFFF]/g, '');
        }

        // Hapus duplikat bacaan dalam kurung tepat setelah kata Jepang, misal 独学 (dokugaku) atau 独学 (どくがく, dokugaku)
        text = text.replace(
            /([\u3040-\u309F\u30A0-\u30FF\u4E00-\u9FAF\u3005\u30FC]+)\s*[（(][\u3040-\u309F\u30A0-\u30FFA-Za-z0-9\s,・\/\-ー]+[)）]/g,
            '$1'
        );

        return text.replace(/\s+/g, ' ').trim();
    };

    const segmentTextByLanguage = (cleanText) => {
        const text = String(cleanText || '').trim();
        if (!text) return [];

        const segments = [];
        const regex = /([\u3040-\u309F\u30A0-\u30FF\u4E00-\u9FAF\u3005\u30FC]+(?:[、。！？\s]*[\u3040-\u309F\u30A0-\u30FF\u4E00-\u9FAF\u3005\u30FC]+)*[、。！？]*)/g;
        let lastIndex = 0;
        let match;

        while ((match = regex.exec(text)) !== null) {
            if (match.index > lastIndex) {
                const idPart = text.slice(lastIndex, match.index).replace(/^[,;:\s]+|[,;:\s]+$/g, '').trim();
                if (idPart) {
                    segments.push({ text: idPart, lang: 'id-ID' });
                }
            }
            const jpPart = match[0].trim();
            if (jpPart) {
                segments.push({ text: jpPart, lang: 'ja-JP' });
            }
            lastIndex = match.index + match[0].length;
        }

        if (lastIndex < text.length) {
            const tail = text.slice(lastIndex).replace(/^[,;:\s]+|[,;:\s]+$/g, '').trim();
            if (tail) {
                segments.push({ text: tail, lang: 'id-ID' });
            }
        }

        return segments;
    };

    const resolveVoiceForLang = (lang) => {
        if (!('speechSynthesis' in window) || typeof window.speechSynthesis.getVoices !== 'function') {
            return null;
        }
        const voices = window.speechSynthesis.getVoices() || [];
        if (!voices.length) return null;
        const prefix = String(lang || 'id-ID').toLowerCase().slice(0, 2);
        return voices.find((v) => v.lang && v.lang.toLowerCase() === lang.toLowerCase())
            || voices.find((v) => v.lang && v.lang.toLowerCase().startsWith(prefix))
            || null;
    };

    let activeTtsBtn = null;
    let ttsPlaybackToken = 0;

    const resetActiveTtsButton = () => {
        if (activeTtsBtn) {
            setBtnLabel(activeTtsBtn, 'volume-2', 'Dengarkan', 14);
            activeTtsBtn.classList.remove('is-speaking');
            activeTtsBtn.setAttribute('aria-pressed', 'false');
            activeTtsBtn = null;
        }
    };

    const stopActiveTts = () => {
        ttsPlaybackToken += 1;
        if (window.NihongoAudio && typeof window.NihongoAudio.stop === 'function') {
            window.NihongoAudio.stop();
        } else if ('speechSynthesis' in window) {
            try {
                window.speechSynthesis.cancel();
            } catch (_) {}
        }
        resetActiveTtsButton();
    };

    const speakSingleSegment = (text, lang, rate) => {
        if (!text) return;
        // Segmen Jepang selalu lewat NihongoAudio: ia punya fallback audio
        // bila speechSynthesis perangkat diam (tidak ada voice ja-JP).
        if (lang === 'ja-JP' && window.NihongoAudio) {
            window.NihongoAudio.speak(text, { rate: rate || 0.9 });
            return;
        }
        if (!('speechSynthesis' in window) || typeof window.SpeechSynthesisUtterance !== 'function') {
            return;
        }

        try {
            window.speechSynthesis.cancel();
            if (window.speechSynthesis.paused) window.speechSynthesis.resume();
            const utter = new SpeechSynthesisUtterance(text);
            utter.lang = lang;
            utter.rate = rate || 0.95;
            const voice = resolveVoiceForLang(lang);
            if (voice) utter.voice = voice;
            window.speechSynthesis.speak(utter);
        } catch (_) {}
    };

    // Proxy TTS membatasi teks per permintaan, jadi segmen panjang
    // dipecah per kalimat/koma menjadi potongan <= 180 karakter.
    const chunkSegmentsForTts = (segments) => {
        const out = [];
        segments.forEach((seg) => {
            let rest = String(seg.text || '').trim();
            while (rest.length > 180) {
                let cut = -1;
                const windowText = rest.slice(0, 180);
                ['\u3002', '.', '\uFF01', '!', '\uFF1F', '?', '\u3001', ',', ';'].forEach((mark) => {
                    const at = windowText.lastIndexOf(mark);
                    if (at > cut) cut = at;
                });
                if (cut < 40) cut = windowText.lastIndexOf(' ');
                if (cut < 40) cut = 179;
                out.push({ text: rest.slice(0, cut + 1).trim(), lang: seg.lang });
                rest = rest.slice(cut + 1).trim();
            }
            if (rest) out.push({ text: rest, lang: seg.lang });
        });
        return out;
    };

    const playTtsSegments = (segments, btn) => {
        segments = chunkSegmentsForTts(segments);
        if (!segments.length) return;

        const token = ++ttsPlaybackToken;
        activeTtsBtn = btn;
        setBtnLabel(btn, 'square', 'Berhenti', 14);
        btn.classList.add('is-speaking');
        btn.setAttribute('aria-pressed', 'true');

        try {
            window.speechSynthesis.cancel();
            if (window.speechSynthesis.paused) window.speechSynthesis.resume();
        } catch (_) {}

        let idx = 0;
        const speakNext = () => {
            if (token !== ttsPlaybackToken) return;
            if (idx >= segments.length) {
                resetActiveTtsButton();
                return;
            }
            const seg = segments[idx++];
            if (window.NihongoAudio) {
                let advanced = false;
                const advance = () => {
                    if (advanced || token !== ttsPlaybackToken) return;
                    advanced = true;
                    speakNext();
                };
                window.NihongoAudio.speak(seg.text, { rate: seg.lang === 'ja-JP' ? 0.9 : 1.0, lang: seg.lang === 'ja-JP' ? 'ja' : 'id', onEnd: advance, onError: advance });
                // Jaga-jaga bila callback tidak pernah datang.
                setTimeout(advance, Math.max(6000, seg.text.length * (seg.lang === 'ja-JP' ? 350 : 140)));
                return;
            }
            if (!('speechSynthesis' in window) || typeof window.SpeechSynthesisUtterance !== 'function') {
                speakNext();
                return;
            }
            const utter = new SpeechSynthesisUtterance(seg.text);
            utter.lang = seg.lang;
            utter.rate = seg.lang === 'ja-JP' ? 0.9 : 1.0;
            const voice = resolveVoiceForLang(seg.lang);
            if (voice) utter.voice = voice;

            utter.onend = () => {
                if (token !== ttsPlaybackToken) return;
                speakNext();
            };
            utter.onerror = () => {
                if (token !== ttsPlaybackToken) return;
                speakNext();
            };

            try {
                window.speechSynthesis.speak(utter);
            } catch (_) {
                resetActiveTtsButton();
            }
        };

        speakNext();
    };

    const attachAssistantActions = (article) => {
        if (!article || !article.classList.contains('assistant')) return;
        const contentEl = article.querySelector('.ai-message-content');
        if (!contentEl) return;

        let actionsBar = article.querySelector('[data-ai-msg-actions]');
        if (!actionsBar) {
            actionsBar = document.createElement('div');
            actionsBar.className = 'ai-msg-actions';
            actionsBar.setAttribute('data-ai-msg-actions', '');
            contentEl.insertAdjacentElement('afterend', actionsBar);
        }

        actionsBar.replaceChildren();

        const copyBtn = document.createElement('button');
        copyBtn.type = 'button';
        copyBtn.className = 'ai-msg-action-btn';
        setBtnLabel(copyBtn, 'copy', 'Salin', 14);
        copyBtn.addEventListener('click', () => {
            const raw = contentEl.dataset.rawText || contentEl.textContent || '';
            if (!raw || !navigator.clipboard) return;
            navigator.clipboard.writeText(raw).then(() => {
                setBtnLabel(copyBtn, 'check', 'Tersalin', 14);
                setTimeout(() => { setBtnLabel(copyBtn, 'copy', 'Salin', 14); }, 1500);
            }).catch(() => {});
        });

        const ttsBtn = document.createElement('button');
        ttsBtn.type = 'button';
        ttsBtn.className = 'ai-msg-action-btn';
        setBtnLabel(ttsBtn, 'volume-2', 'Dengarkan', 14);
        ttsBtn.setAttribute('aria-pressed', 'false');
        ttsBtn.addEventListener('click', () => {
            const wasThisButton = activeTtsBtn === ttsBtn;
            stopActiveTts();
            if (wasThisButton) {
                return;
            }

            const raw = contentEl.dataset.rawText || contentEl.textContent || '';
            const cleaned = cleanTextForTts(raw);
            if (!cleaned) return;

            const segments = segmentTextByLanguage(cleaned);
            if (!segments.length) return;
            playTtsSegments(segments, ttsBtn);
        });

        actionsBar.append(copyBtn, ttsBtn);
    };

    const appendMessage = (container, role, message, imageUrl, skipActions) => {
        const article = document.createElement('article');
        article.className = `ai-chat-message ${role}`;

        const label = document.createElement('strong');
        label.textContent = role === 'user' ? 'Kamu' : 'Sensei AI';
        article.append(label);

        if (imageUrl) {
            const img = document.createElement('img');
            img.className = 'ai-chat-image';
            img.src = imageUrl;
            img.alt = 'Gambar yang dikirim ke Sensei AI';
            img.loading = 'lazy';
            article.append(img);
        }

        const content = document.createElement('div');
        content.className = 'ai-message-content';
        content.textContent = message;
        content.dataset.rawText = message;
        article.append(content);

        if (role === 'assistant' && !skipActions) {
            renderMarkdown(content);
            attachAssistantActions(article);
        } else if (role === 'assistant') {
            renderMarkdown(content);
        }

        container.append(article);
        container.scrollTop = container.scrollHeight;
        return article;
    };

    const appendTypingIndicator = (container) => {
        const article = document.createElement('article');
        article.className = 'ai-chat-message assistant ai-typing-bubble';

        const label = document.createElement('strong');
        label.textContent = 'Sensei AI';

        const indicator = document.createElement('div');
        indicator.className = 'ai-typing-indicator';
        indicator.innerHTML = '<span>Sensei sedang menyiapkan jawaban</span><i class="ai-dot"></i><i class="ai-dot"></i><i class="ai-dot"></i>';

        article.append(label, indicator);
        container.append(article);
        container.scrollTop = container.scrollHeight;
        return article;
    };

    const formatBytes = (bytes) => {
        if (!bytes) return '0 KB';
        if (bytes < 1024 * 1024) return `${Math.max(1, Math.round(bytes / 1024))} KB`;
        return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
    };

    const compressImageIfNeeded = (file) => new Promise((resolve, reject) => {
        if (!file || !ALLOWED_MIME.includes(file.type)) {
            reject(new Error('Format gambar harus JPG, PNG, atau WEBP.'));
            return;
        }

        const img = new Image();
        const objectUrl = URL.createObjectURL(file);
        img.onload = () => {
            URL.revokeObjectURL(objectUrl);
            const maxDim = 1280;
            let { width, height } = img;
            const needsResize = width > maxDim || height > maxDim;
            if (!needsResize && file.size <= 300 * 1024) {
                resolve(file);
                return;
            }
            if (needsResize) {
                const ratio = Math.min(maxDim / width, maxDim / height);
                width = Math.max(1, Math.round(width * ratio));
                height = Math.max(1, Math.round(height * ratio));
            }
            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            const ctx = canvas.getContext('2d');
            if (!ctx) {
                resolve(file);
                return;
            }
            ctx.drawImage(img, 0, 0, width, height);
            const outMime = file.type === 'image/webp' ? 'image/webp' : 'image/jpeg';
            const ext = outMime === 'image/webp' ? 'webp' : 'jpg';
            const baseName = (file.name || 'upload').replace(/\.[^.]+$/, '');
            canvas.toBlob((blob) => {
                if (!blob || blob.size > MAX_IMAGE_BYTES) {
                    if (file.size <= MAX_IMAGE_BYTES) {
                        resolve(file);
                    } else {
                        reject(new Error('Ukuran gambar terlalu besar (maksimal 4MB).'));
                    }
                    return;
                }
                const compressed = new File([blob], `${baseName}.${ext}`, { type: outMime });
                resolve(compressed.size < file.size || file.size > MAX_IMAGE_BYTES ? compressed : file);
            }, outMime, 0.8);
        };
        img.onerror = () => {
            URL.revokeObjectURL(objectUrl);
            reject(new Error('File gambar tidak valid atau rusak.'));
        };
        img.src = objectUrl;
    });

    const autoResizeTextarea = (textarea) => {
        if (!textarea) return;
        textarea.style.height = 'auto';
        textarea.style.height = Math.min(130, Math.max(40, textarea.scrollHeight)) + 'px';
    };

    const syncCsrf = (payload) => {
        if (!payload || !payload.csrfToken || !payload.csrfHash) return;
        document.querySelectorAll('input[type="hidden"]').forEach((field) => {
            if (field.name === payload.csrfToken) field.value = payload.csrfHash;
        });
    };

    document.querySelectorAll('[data-ai-chat-root]').forEach((root) => {
        const messages = root.querySelector('[data-ai-messages]');
        const form = root.querySelector('.ai-chat-form');
        const input = form?.querySelector('textarea[name="message"]');
        const submit = form?.querySelector('button[type="submit"]');
        const fileInput = form?.querySelector('[data-ai-file-input]');
        const attachBtn = form?.querySelector('[data-ai-attach-btn]');
        const previewBar = form?.querySelector('[data-ai-preview]');
        const previewImg = form?.querySelector('[data-ai-preview-img]');
        const previewName = form?.querySelector('[data-ai-preview-name]');
        const previewSize = form?.querySelector('[data-ai-preview-size]');
        const previewClear = form?.querySelector('[data-ai-preview-clear]');
        const quickBar = root.querySelector('[data-ai-quick-bar]');
        const loginUrl = root.dataset.loginUrl || '/login';

        if (!form || !input || !submit || !messages) return;

        const defaultQuickHtml = quickBar ? quickBar.innerHTML : '';
        let pendingImageFile = null;
        let previewObjectUrl = null;

        const bindQuickButtons = () => {
            if (!quickBar) return;
            quickBar.querySelectorAll('[data-ai-quick-prompt]').forEach((button) => {
                button.addEventListener('click', () => {
                    input.value = button.dataset.aiQuickPrompt || '';
                    autoResizeTextarea(input);
                    input.focus();
                });
            });
        };

        const setQuickPromptsForImage = (hasImage) => {
            if (!quickBar) return;
            if (!hasImage) {
                quickBar.innerHTML = defaultQuickHtml;
                bindQuickButtons();
                return;
            }
            quickBar.replaceChildren();
            IMAGE_PROMPTS.forEach((item) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.dataset.aiQuickPrompt = item.prompt;
                btn.textContent = item.label;
                quickBar.appendChild(btn);
            });
            bindQuickButtons();
        };

        const clearPendingImage = () => {
            pendingImageFile = null;
            if (previewObjectUrl) {
                URL.revokeObjectURL(previewObjectUrl);
                previewObjectUrl = null;
            }
            if (fileInput) fileInput.value = '';
            if (previewBar) previewBar.hidden = true;
            if (previewImg) previewImg.removeAttribute('src');
            setQuickPromptsForImage(false);
        };

        const handleSelectedFile = async (file) => {
            if (!file) return;
            try {
                const processed = await compressImageIfNeeded(file);
                if (processed.size > MAX_IMAGE_BYTES) {
                    throw new Error('Ukuran gambar maksimal 4MB.');
                }
                pendingImageFile = processed;
                if (previewObjectUrl) URL.revokeObjectURL(previewObjectUrl);
                previewObjectUrl = URL.createObjectURL(processed);
                if (previewImg) previewImg.src = previewObjectUrl;
                if (previewName) previewName.textContent = processed.name || 'gambar.jpg';
                if (previewSize) previewSize.textContent = formatBytes(processed.size);
                if (previewBar) previewBar.hidden = false;
                setQuickPromptsForImage(true);
                input.focus();
            } catch (err) {
                appendMessage(messages, 'assistant', err.message || 'File gambar tidak valid.', null, true);
                clearPendingImage();
            }
        };

        attachBtn?.addEventListener('click', () => fileInput?.click());
        fileInput?.addEventListener('change', () => {
            const file = fileInput.files?.[0];
            if (file) handleSelectedFile(file);
        });
        previewClear?.addEventListener('click', clearPendingImage);

        // Paste screenshot / gambar (Ctrl+V)
        form.addEventListener('paste', (event) => {
            const items = event.clipboardData?.items;
            if (!items) return;
            for (const item of items) {
                if (item.type && item.type.startsWith('image/')) {
                    const file = item.getAsFile();
                    if (file) {
                        event.preventDefault();
                        handleSelectedFile(file);
                        break;
                    }
                }
            }
        });

        // Drag & Drop gambar ke area form atau panel chat
        const dropTarget = form;
        ['dragenter', 'dragover'].forEach((ev) => {
            dropTarget.addEventListener(ev, (e) => {
                e.preventDefault();
                dropTarget.classList.add('is-drag-over');
            });
        });
        ['dragleave', 'drop'].forEach((ev) => {
            dropTarget.addEventListener(ev, (e) => {
                e.preventDefault();
                dropTarget.classList.remove('is-drag-over');
            });
        });
        dropTarget.addEventListener('drop', (e) => {
            const file = e.dataTransfer?.files?.[0];
            if (file) handleSelectedFile(file);
        });

        input.addEventListener('input', () => autoResizeTextarea(input));
        input.addEventListener('keydown', (event) => {
            if (event.key !== 'Enter' || event.shiftKey || event.isComposing || event.keyCode === 229 || submit.disabled) return;
            event.preventDefault();
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit(submit);
            } else {
                submit.click();
            }
        });

        let isSubmitting = false;

        const sendTutorAttempt = async (messageText, imageFile, skipUserBubble) => {
            if (isSubmitting) return;
            if (!messageText && !imageFile) return;

            isSubmitting = true;
            const formData = new FormData(form);
            formData.set('message', messageText);
            if (imageFile) {
                formData.set('image', imageFile, imageFile.name || 'image.jpg');
            } else {
                formData.delete('image');
            }

            if (!skipUserBubble) {
                const localThumbUrl = previewObjectUrl;
                appendMessage(messages, 'user', messageText || '[Mengirim gambar]', localThumbUrl);
                input.value = '';
                autoResizeTextarea(input);
                pendingImageFile = null;
                previewObjectUrl = null;
                if (fileInput) fileInput.value = '';
                if (previewBar) previewBar.hidden = true;
                setQuickPromptsForImage(false);
            }

            input.disabled = true;
            submit.disabled = true;
            if (attachBtn) attachBtn.disabled = true;

            const typing = appendTypingIndicator(messages);
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 45000);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData,
                    signal: controller.signal,
                });
                const payload = await response.json().catch(() => ({}));
                syncCsrf(payload);

                if (response.status === 401) {
                    typing.remove();
                    appendMessage(
                        messages,
                        'assistant',
                        (payload.message || 'Silakan masuk ke akun terlebih dahulu.') + ' Mengalihkan ke halaman masuk...',
                        null,
                        true
                    );
                    setTimeout(() => { window.location.href = loginUrl; }, 1400);
                    return;
                }

                if (response.status === 429) {
                    typing.remove();
                    const errBubble = appendMessage(
                        messages,
                        'assistant',
                        payload.message || 'Terlalu banyak permintaan. Tunggu sebentar lalu coba lagi.',
                        null,
                        true
                    );
                    attachRetryButton(errBubble, messageText, imageFile);
                    return;
                }

                if (!response.ok) {
                    throw new Error(payload.message || payload.error || 'Koneksi ke Sensei sedang padat, silakan coba lagi.');
                }

                typing.remove();
                appendMessage(messages, 'assistant', payload.reply || 'Maaf, belum ada jawaban.');
            } catch (error) {
                typing.remove();
                const friendlyMsg = (error && error.name === 'AbortError')
                    ? 'Koneksi ke Sensei sedang padat atau waktu tunggu habis. Silakan coba lagi.'
                    : (error && error.message ? error.message : 'Koneksi ke Sensei sedang padat, silakan coba lagi.');
                const errBubble = appendMessage(messages, 'assistant', friendlyMsg, null, true);
                attachRetryButton(errBubble, messageText, imageFile);
            } finally {
                clearTimeout(timeoutId);
                isSubmitting = false;
                input.disabled = false;
                submit.disabled = false;
                if (attachBtn) attachBtn.disabled = false;
                input.focus();
            }
        };

        const attachRetryButton = (bubbleEl, retryMessage, retryImage) => {
            if (!bubbleEl) return;
            const wrap = document.createElement('div');
            wrap.className = 'ai-msg-actions';
            const retryBtn = document.createElement('button');
            retryBtn.type = 'button';
            retryBtn.className = 'ai-msg-action-btn ai-retry-btn';
            if (window.NihongoIcons) {
                window.NihongoIcons.setLabel(retryBtn, 'refresh', 'Coba Lagi', 14);
            } else {
                retryBtn.textContent = 'Coba Lagi';
            }
            retryBtn.addEventListener('click', () => {
                wrap.remove();
                sendTutorAttempt(retryMessage, retryImage, true);
            });
            wrap.appendChild(retryBtn);
            bubbleEl.appendChild(wrap);
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const message = input.value.trim();
            const imageToSend = pendingImageFile;
            await sendTutorAttempt(message, imageToSend, false);
        });

        bindQuickButtons();
        autoResizeTextarea(input);
    });

    // Widget launcher & history loader
    document.querySelectorAll('[data-ai-tutor-widget]').forEach((widget) => {
        const panel = widget.querySelector('[data-ai-widget-panel]');
        const toggle = widget.querySelector('[data-ai-toggle]');
        const close = widget.querySelector('[data-ai-close]');
        const messages = widget.querySelector('[data-ai-messages]');
        const form = widget.querySelector('.ai-chat-form');

        const setOpen = (open) => {
            if (!panel || !toggle) return;
            panel.hidden = !open;
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) form?.querySelector('textarea')?.focus();
        };
        toggle?.addEventListener('click', () => setOpen(panel.hidden));
        close?.addEventListener('click', () => setOpen(false));

        const historyUrl = form?.dataset.aiHistoryUrl;
        if (historyUrl && messages) {
            fetch(historyUrl, { headers: { Accept: 'application/json' } })
                .then((response) => {
                    if (!response.ok) throw new Error('Riwayat chat belum dapat dimuat.');
                    return response.json();
                })
                .then((payload) => {
                    if (!Array.isArray(payload.messages) || payload.messages.length === 0) return;
                    messages.replaceChildren();
                    payload.messages.forEach((entry) => {
                        appendMessage(
                            messages,
                            entry.role === 'user' ? 'user' : 'assistant',
                            entry.message || '',
                            entry.image_url || null
                        );
                    });
                })
                .catch(() => {});
        }
    });

    // Render existing SSR messages
    document.querySelectorAll('[data-ai-messages]').forEach((container) => {
        container.querySelectorAll('.ai-chat-message').forEach((article) => {
            const content = article.querySelector('.ai-message-content');
            if (content) renderMarkdown(content);
            if (article.classList.contains('assistant')) {
                attachAssistantActions(article);
            }
        });
    });
}());
