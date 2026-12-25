window.NihongoNotes = (function () {
    'use strict';

    function lsKey(type, id) {
        return `nihongo-step-note-${type}-${id}`;
    }

    function mount(container, opts) {
        if (!container || !opts || !opts.itemType || !opts.itemId) return;
        const itemType = String(opts.itemType);
        const itemId = String(opts.itemId);
        const getUrl = opts.getUrl || '/api/notes';
        const saveUrl = opts.saveUrl || '/api/notes/save';

        container.innerHTML = `
            <div style="margin-top:12px; padding-top:12px; border-top:1px solid var(--line);">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:8px;">
                    <strong style="font-size:.86rem;">🔖 Bookmark &amp; Catatan Pribadi</strong>
                    <button type="button" class="button secondary note-bm-btn" style="min-height:32px; padding:4px 10px; font-size:.8rem;">☆ Bookmark</button>
                </div>
                <textarea class="analyzer-textarea note-text-input" rows="2" style="font-size:.88rem;" placeholder="Tulis mnemonic atau contoh kalimat pribadi..."></textarea>
                <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-top:6px;">
                    <small class="note-status" style="color:var(--muted); font-size:.76rem;"></small>
                    <button type="button" class="button primary note-save-btn" style="min-height:34px; padding:4px 12px; font-size:.8rem;">Simpan Catatan</button>
                </div>
            </div>
        `;

        const bmBtn = container.querySelector('.note-bm-btn');
        const txtEl = container.querySelector('.note-text-input');
        const saveBtn = container.querySelector('.note-save-btn');
        const statusEl = container.querySelector('.note-status');
        let isBookmarked = false;

        function renderBm() {
            bmBtn.textContent = isBookmarked ? '🔖 Tersimpan' : '☆ Bookmark';
            bmBtn.style.borderColor = isBookmarked ? 'var(--red)' : '';
        }

        function saveNow(msg) {
            const payload = {
                item_type: itemType,
                item_id: itemId,
                note_text: txtEl.value.trim(),
                is_bookmarked: isBookmarked,
            };
            try { localStorage.setItem(lsKey(itemType, itemId), JSON.stringify(payload)); } catch (_) {}
            fetch(saveUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            })
            .then((r) => r.json())
            .then((res) => {
                statusEl.textContent = (res && res.guest)
                    ? (msg || 'Tersimpan di perangkat (masuk untuk sinkronisasi).')
                    : (msg || '✅ Tersimpan ke akun.');
            })
            .catch(() => {
                statusEl.textContent = 'Tersimpan di perangkat.';
            });
        }

        // Load awal
        try {
            const cached = JSON.parse(localStorage.getItem(lsKey(itemType, itemId)) || 'null');
            if (cached) {
                isBookmarked = Boolean(cached.is_bookmarked);
                txtEl.value = cached.note_text || '';
                renderBm();
            }
        } catch (_) {}

        fetch(`${getUrl}?item_type=${encodeURIComponent(itemType)}&item_id=${encodeURIComponent(itemId)}`)
            .then((r) => r.json())
            .then((res) => {
                if (res && res.ok && !res.guest) {
                    isBookmarked = Boolean(res.is_bookmarked);
                    txtEl.value = res.note_text || '';
                    renderBm();
                }
            })
            .catch(() => {});

        bmBtn.addEventListener('click', () => {
            isBookmarked = !isBookmarked;
            renderBm();
            saveNow(isBookmarked ? '🔖 Ditambahkan ke bookmark.' : 'Bookmark dihapus.');
        });
        saveBtn.addEventListener('click', () => saveNow('✅ Catatan disimpan!'));
    }

    return { mount };
}());
