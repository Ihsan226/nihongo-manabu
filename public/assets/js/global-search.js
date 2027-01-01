(function () {
    'use strict';

    const cfg = window.NIHONGO_GLOBAL_SEARCH_CONFIG || {};
    const searchUrl = cfg.searchUrl || '/api/search';
    const tutorUrl = cfg.tutorUrl || '/tutor';

    const backdrop = document.getElementById('globalSearchBackdrop');
    const inputEl = document.getElementById('globalSearchInput');
    const resultsEl = document.getElementById('globalSearchResults');
    const closeBtn = document.getElementById('globalSearchCloseBtn');
    const desktopTrigger = document.getElementById('globalSearchTriggerDesktop');
    const mobileTrigger = document.getElementById('globalSearchTriggerMobile');

    if (!backdrop || !inputEl || !resultsEl) return;

    let debounceTimer = null;
    let activeController = null;
    let activeIndex = -1;
    let cachedPopular = [];

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function getSelectableItems() {
        return Array.from(resultsEl.querySelectorAll('.global-search-item'));
    }

    function setActiveIndex(nextIdx) {
        const items = getSelectableItems();
        if (!items.length) {
            activeIndex = -1;
            return;
        }
        if (nextIdx < 0) nextIdx = items.length - 1;
        if (nextIdx >= items.length) nextIdx = 0;

        items.forEach((el, idx) => {
            const isActive = idx === nextIdx;
            el.classList.toggle('is-active', isActive);
            el.setAttribute('aria-selected', isActive ? 'true' : 'false');
            if (isActive) {
                el.scrollIntoView({ block: 'nearest' });
            }
        });
        activeIndex = nextIdx;
    }

    function createItemEl(item) {
        const a = document.createElement('a');
        a.className = 'global-search-item';
        a.href = item.url || '#';
        a.setAttribute('role', 'option');
        a.setAttribute('aria-selected', 'false');

        const main = document.createElement('div');
        main.className = 'global-search-item-main';

        const title = document.createElement('strong');
        title.className = 'jp-readable';
        title.textContent = item.title || '';

        const sub = document.createElement('small');
        sub.textContent = item.subtitle || '';

        main.append(title, sub);

        const right = document.createElement('div');
        right.className = 'global-search-item-right';

        if (item.badge) {
            const badge = document.createElement('span');
            badge.className = 'global-search-badge';
            badge.textContent = item.badge;
            right.appendChild(badge);
        }

        if (window.NihongoIcons) {
            right.insertAdjacentHTML('beforeend', window.NihongoIcons.svg('arrow-right', 14));
        }

        a.append(main, right);
        a.addEventListener('mouseenter', () => {
            const idx = getSelectableItems().indexOf(a);
            if (idx !== -1) setActiveIndex(idx);
        });
        a.addEventListener('click', () => {
            closeModal();
        });
        return a;
    }

    function renderGroup(label, items) {
        const sec = document.createElement('div');
        sec.className = 'global-search-group';

        const heading = document.createElement('div');
        heading.className = 'global-search-group-title';
        heading.textContent = label;
        sec.appendChild(heading);

        items.forEach((item) => {
            sec.appendChild(createItemEl(item));
        });

        resultsEl.appendChild(sec);
    }

    function renderResults(payload) {
        resultsEl.replaceChildren();
        activeIndex = -1;

        const q = (payload.query || '').trim();
        const groups = Array.isArray(payload.groups) ? payload.groups : [];
        const popular = Array.isArray(payload.popular) ? payload.popular : cachedPopular;
        if (popular.length) cachedPopular = popular;

        if (!q) {
            if (popular.length) {
                renderGroup('Akses Cepat Populer', popular);
                setActiveIndex(0);
            }
            return;
        }

        if (!groups.length) {
            const empty = document.createElement('div');
            empty.className = 'global-search-empty';

            const p = document.createElement('p');
            p.innerHTML = `Tidak ditemukan hasil yang cocok untuk <strong>"${escapeHtml(q)}"</strong>.`;

            const aiBtn = document.createElement('a');
            aiBtn.className = 'button primary global-search-item';
            aiBtn.href = `${tutorUrl}${tutorUrl.includes('?') ? '&' : '?'}q=${encodeURIComponent(q)}`;
            if (window.NihongoIcons) {
                window.NihongoIcons.setLabel(aiBtn, 'bot', `Tanyakan "${q}" ke Sensei AI`, 15);
            } else {
                aiBtn.textContent = `Tanyakan "${q}" ke Sensei AI`;
            }

            empty.append(p, aiBtn);
            resultsEl.appendChild(empty);
            setActiveIndex(0);
            return;
        }

        groups.forEach((grp) => {
            if (Array.isArray(grp.items) && grp.items.length) {
                renderGroup(grp.label || grp.key || 'Hasil', grp.items);
            }
        });
        setActiveIndex(0);
    }

    async function fetchSearch(query) {
        if (activeController) {
            activeController.abort();
        }
        activeController = new AbortController();

        try {
            const sep = searchUrl.includes('?') ? '&' : '?';
            const resp = await fetch(`${searchUrl}${sep}q=${encodeURIComponent(query)}`, {
                headers: { Accept: 'application/json' },
                signal: activeController.signal,
            });
            const data = await resp.json().catch(() => null);
            if (data && data.ok) {
                renderResults(data);
            }
        } catch (err) {
            if (err && err.name === 'AbortError') return;
        }
    }

    function openModal() {
        backdrop.hidden = false;
        document.body.style.overflow = 'hidden';
        inputEl.focus();
        inputEl.select();
        if (!inputEl.value.trim()) {
            fetchSearch('');
        }
    }

    function closeModal() {
        backdrop.hidden = true;
        document.body.style.overflow = '';
    }

    desktopTrigger?.addEventListener('click', openModal);
    mobileTrigger?.addEventListener('click', openModal);
    closeBtn?.addEventListener('click', closeModal);
    backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) closeModal();
    });

    inputEl.addEventListener('input', () => {
        const q = inputEl.value.trim();
        if (debounceTimer) clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            fetchSearch(q);
        }, 250);
    });

    inputEl.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            setActiveIndex(activeIndex + 1);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            setActiveIndex(activeIndex - 1);
        } else if (e.key === 'Enter') {
            const items = getSelectableItems();
            if (activeIndex >= 0 && items[activeIndex]) {
                e.preventDefault();
                items[activeIndex].click();
            }
        } else if (e.key === 'Escape') {
            e.preventDefault();
            closeModal();
        }
    });

    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            if (backdrop.hidden) openModal();
            else closeModal();
        } else if (e.key === 'Escape' && !backdrop.hidden) {
            e.preventDefault();
            closeModal();
        }
    });
}());
