(function () {
    const escapeHtml = (value) => value.replace(/[&<>"']/g, (character) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    })[character]);

    const inlineMarkdown = (value) => value
        .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.+?)\*/g, '<em>$1</em>');

    const renderMarkdown = (element) => {
        const lines = escapeHtml(element.textContent || '').split(/\r?\n/);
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
                if (line.trim() !== '') output.push(`<p>${inlineMarkdown(line)}</p>`);
            }
        });
        if (listOpen) output.push('</ul>');
        element.innerHTML = output.join('');
    };

    const renderAllMarkdown = (container) => {
        container.querySelectorAll('.ai-message-content').forEach(renderMarkdown);
    };

    const appendMessage = (container, role, message) => {
        const article = document.createElement('article');
        article.className = `ai-chat-message ${role}`;
        const label = document.createElement('strong');
        label.textContent = role === 'user' ? 'Kamu' : 'Sensei AI';
        const content = document.createElement('div');
        content.className = 'ai-message-content';
        content.textContent = message;
        article.append(label, content);
        container.append(article);
        renderMarkdown(content);
        container.scrollTop = container.scrollHeight;
        return article;
    };

    document.querySelectorAll('[data-ai-tutor-widget]').forEach((widget) => {
        const panel = widget.querySelector('[data-ai-widget-panel]');
        const toggle = widget.querySelector('[data-ai-toggle]');
        const close = widget.querySelector('[data-ai-close]');
        const messages = widget.querySelector('[data-ai-messages]');
        const form = widget.querySelector('.ai-chat-form');

        const setOpen = (open) => {
            panel.hidden = !open;
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) form.querySelector('textarea').focus();
        };
        toggle.addEventListener('click', () => setOpen(panel.hidden));
        close.addEventListener('click', () => setOpen(false));
        widget.querySelectorAll('[data-ai-quick-prompt]').forEach((button) => {
            button.addEventListener('click', () => {
                form.querySelector('textarea').value = button.dataset.aiQuickPrompt || '';
                form.querySelector('textarea').focus();
            });
        });

        const historyUrl = form.dataset.aiHistoryUrl;
        fetch(historyUrl, { headers: { Accept: 'application/json' } })
            .then((response) => {
                if (!response.ok) throw new Error('Riwayat chat belum dapat dimuat. Coba muat ulang halaman.');
                return response.json();
            })
            .then((payload) => {
                if (!Array.isArray(payload.messages) || payload.messages.length === 0) return;
                messages.replaceChildren();
                payload.messages.forEach((entry) => appendMessage(messages, entry.role === 'user' ? 'user' : 'assistant', entry.message));
            })
            .catch((error) => appendMessage(messages, 'assistant', error.message));
    });

    document.querySelectorAll('.ai-chat-form').forEach((form) => {
        const messages = form.closest('.ai-tutor-widget-panel, .ai-tutor-full-card').querySelector('[data-ai-messages]');
        const input = form.querySelector('textarea[name="message"]');
        const submit = form.querySelector('button[type="submit"]');

        input.addEventListener('keydown', (event) => {
            if (event.key !== 'Enter' || event.shiftKey || event.isComposing || event.keyCode === 229 || submit.disabled) return;

            event.preventDefault();
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit(submit);
            } else {
                submit.click();
            }
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const message = input.value.trim();
            if (!message) return;

            const formData = new FormData(form);
            formData.set('message', message);
            appendMessage(messages, 'user', message);
            input.value = '';
            input.disabled = true;
            submit.disabled = true;
            const typing = appendMessage(messages, 'assistant', 'Sensei sedang menyusun jawaban...');

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData,
                });
                const payload = await response.json().catch(() => ({ error: 'Respons Sensei AI tidak dapat dibaca. Coba lagi.' }));
                if (!response.ok) throw new Error(payload.error || 'Pertanyaan belum dapat dikirim.');
                typing.querySelector('.ai-message-content').textContent = payload.reply;
                renderMarkdown(typing.querySelector('.ai-message-content'));
                messages.scrollTop = messages.scrollHeight;
                const tokenName = payload.csrfToken;
                if (tokenName && payload.csrfHash) {
                    document.querySelectorAll('input[type="hidden"]').forEach((field) => {
                        if (field.name === tokenName) field.value = payload.csrfHash;
                    });
                }
            } catch (error) {
                typing.querySelector('.ai-message-content').textContent = error.message || 'Terjadi kendala saat mengirim pertanyaan.';
            } finally {
                input.disabled = false;
                submit.disabled = false;
                input.focus();
            }
        });
    });

    document.querySelectorAll('[data-ai-messages]').forEach(renderAllMarkdown);
}());
