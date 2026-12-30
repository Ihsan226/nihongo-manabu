(function () {
    'use strict';

    const cfg = window.persiapanConfig || {};
    const userId = Number(cfg.userId || 0);
    const GUEST_STORAGE_KEY = 'nihongo-step-prep-checklist-v2';

    let csrfToken = cfg.csrfToken || 'csrf_test_name';
    let csrfHash = cfg.csrfHash || '';
    let items = Array.isArray(cfg.items) ? [...cfg.items] : [];
    let activePathway = 'all';

    function syncCsrf(payload) {
        if (payload && payload.csrfToken && payload.csrfHash) {
            csrfToken = payload.csrfToken;
            csrfHash = payload.csrfHash;
        }
    }

    async function postJson(url, bodyObj) {
        const headers = {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        };
        if (csrfHash) {
            headers['X-CSRF-TOKEN'] = csrfHash;
        }
        const res = await fetch(url, {
            method: 'POST',
            headers,
            body: JSON.stringify(bodyObj || {}),
        });
        const data = await res.json().catch(() => ({}));
        syncCsrf(data);
        if (!res.ok) {
            throw new Error(data.message || 'Gagal menyimpan perubahan.');
        }
        return data;
    }

    // =========================================================
    // 0. MAIN TABS
    // =========================================================
    const tabBtns = document.querySelectorAll('[data-prep-tab]');
    const secCheck = document.getElementById('prepTabChecklist');
    const secCalc = document.getElementById('prepTabCalculator');
    const secTalang = document.getElementById('prepTabTalang');

    function activateTab(tabName) {
        const target = ['calculator', 'talang'].includes(tabName) ? tabName : 'checklist';
        tabBtns.forEach((b) => {
            const active = b.dataset.prepTab === target;
            b.classList.toggle('active', active);
            b.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        if (secCheck) secCheck.hidden = target !== 'checklist';
        if (secCalc) secCalc.hidden = target !== 'calculator';
        if (secTalang) secTalang.hidden = target !== 'talang';
    }

    tabBtns.forEach((b) => {
        b.addEventListener('click', () => activateTab(b.dataset.prepTab));
    });
    if (window.location.hash === '#kalkulator') {
        activateTab('calculator');
    } else if (window.location.hash === '#talang') {
        activateTab('talang');
    }

    // =========================================================
    // 1. CHECKLIST DOKUMEN KEBERANGKATAN
    // =========================================================
    const listEl = document.getElementById('prepChecklistList');
    const chipEl = document.getElementById('prepProgressChip');
    const barEl = document.getElementById('prepProgressBar');
    const saveStatusEl = document.getElementById('prepSaveStatus');
    const pathwayBtns = document.querySelectorAll('[data-pathway-filter]');

    const modal = document.getElementById('customDocModal');
    const modalTitle = document.getElementById('customDocModalTitle');
    const customForm = document.getElementById('customDocForm');
    const customKeyInput = document.getElementById('customDocKey');
    const customTitleInput = document.getElementById('customDocTitle');
    const customDescInput = document.getElementById('customDocDesc');
    const customPathwayInput = document.getElementById('customDocPathway');
    const customDateInput = document.getElementById('customDocDate');
    const customNotesInput = document.getElementById('customDocNotes');
    const customReqInput = document.getElementById('customDocRequired');

    function loadGuestState() {
        if (userId > 0) return;
        try {
            const raw = JSON.parse(localStorage.getItem(GUEST_STORAGE_KEY) || '{}');
            const states = raw.states || {};
            const customs = Array.isArray(raw.customs) ? raw.customs : [];
            items.forEach((it) => {
                if (states[it.key]) {
                    it.is_completed = Boolean(states[it.key].is_completed);
                    it.notes = String(states[it.key].notes || '');
                    it.target_date = String(states[it.key].target_date || '');
                }
            });
            customs.forEach((c) => {
                if (c && c.key && !items.some((x) => x.key === c.key)) {
                    items.push(c);
                }
            });
        } catch (_) {}
    }

    function saveGuestState() {
        if (userId > 0) return;
        try {
            const states = {};
            const customs = [];
            items.forEach((it) => {
                states[it.key] = {
                    is_completed: Boolean(it.is_completed),
                    notes: it.notes || '',
                    target_date: it.target_date || '',
                };
                if (it.is_custom) {
                    customs.push(it);
                }
            });
            localStorage.setItem(GUEST_STORAGE_KEY, JSON.stringify({ states, customs }));
        } catch (_) {}
    }

    function setBtnWithIcon(btn, iconName, text, size) {
        if (!btn) return;
        if (window.NihongoIcons) {
            window.NihongoIcons.setLabel(btn, iconName, text, size || 14);
        } else {
            btn.textContent = text;
        }
    }

    let saveIndicatorTimer = null;
    function setSaveStatus(mode, text) {
        if (!saveStatusEl) return;
        clearTimeout(saveIndicatorTimer);
        saveStatusEl.className = `prep-save-status ${mode}`;
        const iconName = mode === 'saving' ? 'loader' : (mode === 'saved' ? 'check' : (mode === 'error' ? 'alert-triangle' : ''));
        const extra = mode === 'saving' ? 'ui-icon-spin' : '';
        if (iconName && window.NihongoIcons) {
            saveStatusEl.innerHTML = window.NihongoIcons.svg(iconName, 14, extra);
            const span = document.createElement('span');
            span.textContent = text;
            saveStatusEl.appendChild(span);
        } else {
            saveStatusEl.textContent = text;
        }
        if (mode === 'saved') {
            saveIndicatorTimer = setTimeout(() => {
                saveStatusEl.textContent = '';
                saveStatusEl.className = 'prep-save-status';
            }, 2600);
        }
    }

    function itemMatchesPathway(item) {
        if (activePathway === 'all') return true;
        const list = Array.isArray(item.pathways) ? item.pathways : ['ssw', 'kerja', 'studi'];
        return list.includes(activePathway);
    }

    function getExpiryBadgeInfo(dateStr, isCompleted) {
        if (!dateStr || !/^\d{4}-\d{2}-\d{2}$/.test(dateStr)) return null;
        const now = new Date();
        const todayUtc = Date.UTC(now.getFullYear(), now.getMonth(), now.getDate());
        const parts = dateStr.split('-').map(Number);
        const targetUtc = Date.UTC(parts[0], parts[1] - 1, parts[2]);
        const diffDays = Math.round((targetUtc - todayUtc) / 86400000);

        if (diffDays < 0 && !isCompleted) {
            return { text: `Kedaluwarsa (${Math.abs(diffDays)} hr lalu)`, cls: 'expired' };
        }
        if (diffDays >= 0 && diffDays <= 30) {
            const label = diffDays === 0 ? 'Hari Ini' : `${diffDays} hr lagi`;
            return { text: `Segera Kedaluwarsa (${label})`, cls: 'expiring' };
        }
        return null;
    }

    function updateProgress() {
        const visibleItems = items.filter(itemMatchesPathway);
        const total = visibleItems.length;
        const done = visibleItems.filter((it) => it.is_completed).length;
        const pct = total ? Math.round((done / total) * 100) : 0;
        if (chipEl) chipEl.textContent = `${done} / ${total} selesai (${pct}%)`;
        if (barEl) barEl.style.width = `${pct}%`;
    }

    async function persistItemState(item) {
        saveGuestState();
        if (userId <= 0) {
            setSaveStatus('saved', 'Tersimpan di browser');
            return;
        }
        setSaveStatus('saving', 'Menyimpan...');
        try {
            await postJson(cfg.checklistUrl, {
                item_key: item.key,
                is_completed: Boolean(item.is_completed),
                notes: item.notes || '',
                target_date: item.target_date || '',
            });
            setSaveStatus('saved', 'Tersimpan');
        } catch (err) {
            setSaveStatus('error', err.message || 'Gagal menyimpan');
        }
    }

    function renderChecklist() {
        if (!listEl) return;
        listEl.replaceChildren();

        const visibleItems = items.filter(itemMatchesPathway);
        if (!visibleItems.length) {
            const empty = document.createElement('p');
            empty.className = 'prep-empty-msg';
            empty.textContent = 'Belum ada dokumen pada jalur ini. Klik "+ Tambah Dokumen Kustom" untuk menambahkan.';
            listEl.appendChild(empty);
            updateProgress();
            return;
        }

        visibleItems.forEach((item) => {
            const card = document.createElement('article');
            card.className = 'prep-check-card' + (item.is_completed ? ' is-done' : '');

            const topRow = document.createElement('div');
            topRow.className = 'prep-check-top';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.className = 'prep-check-input';
            checkbox.checked = Boolean(item.is_completed);
            checkbox.setAttribute('aria-label', item.title);

            const body = document.createElement('div');
            body.className = 'prep-check-body';

            const titleLine = document.createElement('div');
            titleLine.className = 'prep-check-title-row';

            const titleEl = document.createElement('strong');
            titleEl.className = 'prep-check-title';
            titleEl.textContent = item.title || '';
            titleLine.appendChild(titleEl);

            const reqBadge = document.createElement('span');
            reqBadge.className = 'prep-badge ' + (item.required ? 'req' : 'opt');
            reqBadge.textContent = item.required ? 'Wajib' : 'Opsional';
            titleLine.appendChild(reqBadge);

            if (item.is_custom) {
                const custBadge = document.createElement('span');
                custBadge.className = 'prep-badge custom';
                custBadge.textContent = 'Kustom';
                titleLine.appendChild(custBadge);
            }

            const expInfo = getExpiryBadgeInfo(item.target_date, item.is_completed);
            const expBadge = document.createElement('span');
            expBadge.className = 'prep-badge ' + (expInfo ? expInfo.cls : '');
            expBadge.textContent = expInfo ? expInfo.text : '';
            expBadge.hidden = !expInfo;
            titleLine.appendChild(expBadge);

            body.appendChild(titleLine);

            if (item.desc) {
                const descEl = document.createElement('small');
                descEl.className = 'prep-check-desc';
                descEl.textContent = item.desc;
                body.appendChild(descEl);
            }

            const metaControls = document.createElement('div');
            metaControls.className = 'prep-item-meta-row';

            const noteInput = document.createElement('input');
            noteInput.type = 'text';
            noteInput.className = 'prep-meta-input';
            noteInput.maxLength = 255;
            noteInput.placeholder = 'Tambah catatan singkat (opsional)...';
            noteInput.value = item.notes || '';
            noteInput.setAttribute('aria-label', `Catatan untuk ${item.title}`);

            const dateWrap = document.createElement('label');
            dateWrap.className = 'prep-date-wrap';
            const dateLabel = document.createElement('span');
            dateLabel.textContent = 'Target / Exp:';
            const dateInput = document.createElement('input');
            dateInput.type = 'date';
            dateInput.className = 'prep-date-input';
            dateInput.value = item.target_date || '';
            dateWrap.append(dateLabel, dateInput);

            metaControls.append(noteInput, dateWrap);

            if (item.is_custom) {
                const customActions = document.createElement('div');
                customActions.className = 'prep-custom-actions';

                const editBtn = document.createElement('button');
                editBtn.type = 'button';
                editBtn.className = 'button secondary prep-mini-btn';
                setBtnWithIcon(editBtn, 'pencil', 'Edit', 13);
                editBtn.addEventListener('click', () => openCustomModal(item));

                const delBtn = document.createElement('button');
                delBtn.type = 'button';
                delBtn.className = 'button secondary prep-mini-btn prep-del-btn';
                setBtnWithIcon(delBtn, 'trash', 'Hapus', 13);
                delBtn.addEventListener('click', async () => {
                    if (!confirm(`Hapus dokumen "${item.title}"?`)) return;
                    if (userId > 0) {
                        setSaveStatus('saving', 'Menghapus...');
                        try {
                            await postJson(cfg.deleteUrl, { item_key: item.key });
                            setSaveStatus('saved', 'Dihapus');
                        } catch (err) {
                            setSaveStatus('error', err.message || 'Gagal menghapus');
                            return;
                        }
                    }
                    items = items.filter((x) => x.key !== item.key);
                    saveGuestState();
                    renderChecklist();
                });

                customActions.append(editBtn, delBtn);
                metaControls.appendChild(customActions);
            }

            body.appendChild(metaControls);
            topRow.append(checkbox, body);
            card.appendChild(topRow);
            listEl.appendChild(card);

            const refreshExpiryBadge = () => {
                const nextExp = getExpiryBadgeInfo(item.target_date, item.is_completed);
                expBadge.className = 'prep-badge ' + (nextExp ? nextExp.cls : '');
                expBadge.textContent = nextExp ? nextExp.text : '';
                expBadge.hidden = !nextExp;
            };

            checkbox.addEventListener('change', () => {
                item.is_completed = checkbox.checked;
                card.classList.toggle('is-done', item.is_completed);
                refreshExpiryBadge();
                updateProgress();
                persistItemState(item);
            });

            let noteTimer = null;
            noteInput.addEventListener('input', () => {
                item.notes = noteInput.value.trim();
                clearTimeout(noteTimer);
                noteTimer = setTimeout(() => persistItemState(item), 600);
            });
            noteInput.addEventListener('change', () => {
                clearTimeout(noteTimer);
                item.notes = noteInput.value.trim();
                persistItemState(item);
            });

            dateInput.addEventListener('change', () => {
                item.target_date = dateInput.value || '';
                refreshExpiryBadge();
                persistItemState(item);
            });
        });

        updateProgress();
    }

    pathwayBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            pathwayBtns.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            activePathway = btn.dataset.pathwayFilter || 'all';
            renderChecklist();
        });
    });

    function openCustomModal(existingItem) {
        if (!modal) return;
        if (existingItem) {
            modalTitle.textContent = 'Edit Dokumen Kustom';
            customKeyInput.value = existingItem.key || '';
            customTitleInput.value = existingItem.title || '';
            customDescInput.value = existingItem.desc || '';
            customPathwayInput.value = existingItem.pathway || 'all';
            customDateInput.value = existingItem.target_date || '';
            customNotesInput.value = existingItem.notes || '';
            customReqInput.checked = Boolean(existingItem.required);
        } else {
            modalTitle.textContent = 'Tambah Dokumen Kustom';
            customKeyInput.value = '';
            customTitleInput.value = '';
            customDescInput.value = '';
            customPathwayInput.value = activePathway || 'all';
            customDateInput.value = '';
            customNotesInput.value = '';
            customReqInput.checked = true;
        }
        modal.hidden = false;
        customTitleInput?.focus();
    }

    function closeCustomModal() {
        if (modal) modal.hidden = true;
    }

    document.getElementById('btnOpenCustomDoc')?.addEventListener('click', () => openCustomModal(null));
    document.getElementById('btnCloseCustomDoc')?.addEventListener('click', closeCustomModal);
    document.getElementById('btnCancelCustomDoc')?.addEventListener('click', closeCustomModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeCustomModal(); });

    customForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const title = (customTitleInput?.value || '').trim();
        if (!title) {
            customTitleInput?.focus();
            return;
        }
        const payload = {
            item_key: customKeyInput?.value || '',
            title,
            desc: (customDescInput?.value || '').trim(),
            pathway: customPathwayInput?.value || 'all',
            target_date: customDateInput?.value || '',
            notes: (customNotesInput?.value || '').trim(),
            is_required: Boolean(customReqInput?.checked),
        };

        if (userId > 0) {
            setSaveStatus('saving', 'Menyimpan dokumen...');
            try {
                const res = await postJson(cfg.customUrl, payload);
                if (res && res.item) {
                    const idx = items.findIndex((x) => x.key === res.item.key);
                    if (idx >= 0) {
                        items[idx] = res.item;
                    } else {
                        items.push(res.item);
                    }
                    setSaveStatus('saved', 'Dokumen tersimpan');
                }
            } catch (err) {
                setSaveStatus('error', err.message || 'Gagal menyimpan');
                return;
            }
        } else {
            const p = payload.pathway;
            const pathways = p === 'all' ? ['ssw', 'kerja', 'studi'] : [p];
            if (payload.item_key) {
                const idx = items.findIndex((x) => x.key === payload.item_key);
                if (idx >= 0) {
                    items[idx] = Object.assign({}, items[idx], {
                        title: payload.title,
                        desc: payload.desc,
                        pathway: p,
                        pathways,
                        target_date: payload.target_date,
                        notes: payload.notes,
                        required: payload.is_required,
                    });
                }
            } else {
                items.push({
                    key: 'custom_' + Date.now(),
                    title: payload.title,
                    desc: payload.desc,
                    pathway: p,
                    pathways,
                    required: payload.is_required,
                    is_custom: true,
                    is_completed: false,
                    notes: payload.notes,
                    target_date: payload.target_date,
                });
            }
            saveGuestState();
            setSaveStatus('saved', 'Tersimpan di browser');
        }

        closeCustomModal();
        renderChecklist();
    });

    loadGuestState();
    renderChecklist();

    // =========================================================
    // 2. KALKULATOR GAJI BERSIH JEPANG & KURS API
    // =========================================================
    let wageMode = 'hourly';
    const modeBtns = document.querySelectorAll('[data-wage-mode]');
    const wrapPref = document.getElementById('wrapPref');
    const wrapHourlyManual = document.getElementById('wrapHourlyManual');
    const wrapBase = document.getElementById('wrapBaseMonthly');

    const prefEl = document.getElementById('calcPref');
    const hourlyRateEl = document.getElementById('calcHourlyRate');
    const manualBadgeEl = document.getElementById('badgeTarifManual');
    const warnHourlyEl = document.getElementById('warnHourlyRate');
    const baseMonthlyEl = document.getElementById('calcBaseMonthly');
    const hoursEl = document.getElementById('calcHours');
    const otEl = document.getElementById('calcOvertime');
    const nightOtEl = document.getElementById('calcNightOt');
    const allowanceEl = document.getElementById('calcAllowance');
    const transportEl = document.getElementById('calcTransport');
    const rentEl = document.getElementById('calcRent');
    const otherDeductEl = document.getElementById('calcOtherDeduct');
    const rateEl = document.getElementById('calcRate');
    const juminEl = document.getElementById('calcIncludeJuminzei');
    const refreshBtn = document.getElementById('btnRefreshKurs');
    const kursMetaEl = document.getElementById('kursMetaText');

    function parseYenInput(rawValue, fallback) {
        const fb = fallback !== undefined ? fallback : 0;
        let clean = String(rawValue ?? '').trim().replace(/[\s_¥]/g, '');
        if (!clean) return fb;

        // Jika format pemisah ribuan valid (tepat 3 digit di belakang titik/koma, mis. 1.063, 1.200, 200.000, 1,200)
        if (/^\d{1,3}(?:\.\d{3})+$/.test(clean) || /^\d{1,3}(?:,\d{3})+$/.test(clean)) {
            const parsedInt = parseInt(clean.replace(/[.,]/g, ''), 10);
            return Number.isFinite(parsedInt) ? Math.max(0, parsedInt) : fb;
        }

        // Selain itu perlakukan titik/koma sebagai pemisah desimal lalu bulatkan ke bilangan bulat Yen
        clean = clean.replace(/,/g, '.').replace(/[^0-9.]/g, '');
        const firstDot = clean.indexOf('.');
        if (firstDot !== -1) {
            clean = clean.slice(0, firstDot + 1) + clean.slice(firstDot + 1).replace(/\./g, '');
        }
        const parsedFloat = parseFloat(clean);
        return Number.isFinite(parsedFloat) ? Math.max(0, Math.round(parsedFloat)) : fb;
    }

    function parseKursDecimal(rawValue, fallback) {
        let clean = String(rawValue ?? '').trim().replace(/\s+/g, '');
        if (!clean) return fallback !== undefined ? fallback : 106;
        // Jika format Indonesia "113,79", ubah koma ke titik
        if (clean.includes(',') && !clean.includes('.')) {
            clean = clean.replace(',', '.');
        } else if (clean.includes(',') && clean.includes('.')) {
            // Hapus pemisah ribuan koma jika ada (mis. 1,130.79)
            clean = clean.replace(/,/g, '');
        }
        const parsed = parseFloat(clean);
        return Number.isFinite(parsed) && parsed > 0 ? parsed : (fallback !== undefined ? fallback : 106);
    }

    function syncManualBadge() {
        if (!manualBadgeEl || !prefEl || !hourlyRateEl) return;
        const prefUmr = parseYenInput(prefEl.value, 0);
        const currentHourly = parseYenInput(hourlyRateEl.value, 0);
        manualBadgeEl.hidden = wageMode !== 'hourly' || currentHourly === prefUmr;
        if (warnHourlyEl) {
            const hasRaw = String(hourlyRateEl.value ?? '').trim() !== '';
            const outOfRange = hasRaw && (currentHourly < 500 || currentHourly > 10000);
            warnHourlyEl.hidden = wageMode !== 'hourly' || !outOfRange;
        }
    }

    prefEl?.addEventListener('change', () => {
        if (hourlyRateEl && prefEl) {
            hourlyRateEl.value = String(parseYenInput(prefEl.value, 1163));
        }
        syncManualBadge();
        recalc();
    });

    hourlyRateEl?.addEventListener('input', () => {
        syncManualBadge();
        recalc();
    });

    modeBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            modeBtns.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            wageMode = btn.dataset.wageMode === 'monthly' ? 'monthly' : 'hourly';
            if (wrapPref) wrapPref.hidden = wageMode === 'monthly';
            if (wrapHourlyManual) wrapHourlyManual.hidden = wageMode === 'monthly';
            if (wrapBase) wrapBase.hidden = wageMode !== 'monthly';
            syncManualBadge();
            recalc();
        });
    });

    function fmtY(n) {
        return '¥' + Math.round(n).toLocaleString('id-ID');
    }
    function fmtR(n, kurs) {
        return 'Rp ' + Math.round(n * kurs).toLocaleString('id-ID');
    }
    function fmtPair(n, kurs) {
        return `${fmtY(n)} (${fmtR(n, kurs)})`;
    }

    function recalc() {
        const hours = Math.max(1, parseFloat(String(hoursEl?.value ?? '160').replace(',', '.')) || 160);
        const ot = Math.max(0, parseFloat(String(otEl?.value ?? '0').replace(',', '.')) || 0);
        const nightOt = Math.max(0, parseFloat(String(nightOtEl?.value ?? '0').replace(',', '.')) || 0);
        const allowance = parseYenInput(allowanceEl?.value, 0);
        const transport = parseYenInput(transportEl?.value, 0);
        const rent = parseYenInput(rentEl?.value, 0);
        const otherDeduct = parseYenInput(otherDeductEl?.value, 0);
        const kurs = Math.max(10, parseKursDecimal(rateEl?.value, 106));

        let basePay = 0;
        let hourlyRef = 1163;
        if (wageMode === 'monthly') {
            basePay = Math.round(parseYenInput(baseMonthlyEl?.value, 200000));
            hourlyRef = basePay / hours;
        } else {
            hourlyRef = parseYenInput(hourlyRateEl?.value, parseYenInput(prefEl?.value, 1163));
            basePay = Math.round(hourlyRef * hours);
        }

        const otPay = Math.round(hourlyRef * 1.25 * ot);
        const nightOtPay = Math.round(hourlyRef * 1.50 * nightOt);
        const gross = Math.round(basePay + otPay + nightOtPay + allowance + transport);

        // Basis kena pajak/asuransi (tunjangan transport bebas pajak hingga ¥150.000)
        const taxableGross = Math.max(0, gross - Math.min(transport, 150000));

        // 1. Shakai Hoken
        const kenkou = Math.round(taxableGross * 0.0495);
        const nenkin = Math.round(taxableGross * 0.0915);
        const koyou = Math.round(taxableGross * 0.006);
        const shakaiTotal = kenkou + nenkin + koyou;

        // 2. Shotokuzei (estimasi progresif bulanan setelah Shakai Hoken & pengurangan dasar ¥48.000)
        const taxableIncome = Math.max(0, taxableGross - shakaiTotal - 48000);
        let shotoku = 0;
        if (taxableIncome > 0) {
            shotoku = taxableIncome <= 162500
                ? Math.round(taxableIncome * 0.05105)
                : Math.round((162500 * 0.05105) + ((taxableIncome - 162500) * 0.1021));
        }

        // 3. Juminzei (opsional tahun ke-2+)
        const jumin = juminEl && juminEl.checked ? Math.max(8000, Math.round(taxableIncome * 0.08)) : 0;

        const totalDeduct = shakaiTotal + shotoku + jumin + rent + otherDeduct;
        const net = Math.max(0, gross - totalDeduct);

        document.getElementById('outGrossJp').textContent = fmtY(gross);
        document.getElementById('outGrossId').textContent = fmtR(gross, kurs);
        document.getElementById('outDeductJp').textContent = fmtY(totalDeduct);
        document.getElementById('outDeductId').textContent = fmtR(totalDeduct, kurs);
        document.getElementById('outNetJp').textContent = fmtY(net);
        document.getElementById('outNetId').textContent = fmtR(net, kurs) + ' / bulan';

        document.getElementById('bdKenkou').textContent = fmtPair(kenkou, kurs);
        document.getElementById('bdNenkin').textContent = fmtPair(nenkin, kurs);
        document.getElementById('bdKoyou').textContent = fmtPair(koyou, kurs);
        document.getElementById('bdShotoku').textContent = fmtPair(shotoku, kurs);
        document.getElementById('bdJumin').textContent = fmtPair(jumin, kurs);
        document.getElementById('bdRent').textContent = fmtPair(rent, kurs);
        document.getElementById('bdOtherDeduct').textContent = fmtPair(otherDeduct, kurs);

        if (typeof window.__syncTalangFromCalculator === 'function') {
            window.__syncTalangFromCalculator(net, kurs);
        }
    }

    refreshBtn?.addEventListener('click', () => {
        refreshBtn.disabled = true;
        if (window.NihongoIcons) {
            refreshBtn.innerHTML = window.NihongoIcons.svg('loader', 15, 'ui-icon-spin') + '<span>Memperbarui...</span>';
        } else {
            refreshBtn.textContent = 'Memperbarui...';
        }
        fetch(cfg.kursUrl || '/persiapan-jepang/kurs?refresh=1', { cache: 'no-store' })
            .then((r) => r.json())
            .then((res) => {
                if (res && res.rate) {
                    if (rateEl) rateEl.value = res.rate;
                    const rateFmt = Number(res.rate).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    if (kursMetaEl) {
                        kursMetaEl.innerHTML = '';
                        const modeLabel = res.is_fallback ? 'Kurs cadangan/offline: ' : 'Kurs real-time: ';
                        const strong = document.createElement('strong');
                        strong.textContent = `Rp ${rateFmt} / ¥1`;
                        kursMetaEl.append(
                            document.createTextNode(modeLabel),
                            strong,
                            document.createTextNode(` · Diperbarui ${res.updated_at} (${res.source})`)
                        );
                    }
                    recalc();
                }
            })
            .catch(() => {})
            .finally(() => {
                refreshBtn.disabled = false;
                setBtnWithIcon(refreshBtn, 'refresh', 'Perbarui Kurs', 15);
            });
    });

    [baseMonthlyEl, hoursEl, otEl, nightOtEl, allowanceEl, transportEl, rentEl, otherDeductEl, rateEl, juminEl].forEach((el) => {
        el?.addEventListener('input', recalc);
        el?.addEventListener('change', recalc);
    });

    syncManualBadge();
    recalc();

    // =========================================================
    // 3. SIMULASI PELUNASAN DANA TALANG (LPK)
    // =========================================================
    const TALANG_GUEST_KEY = 'nihongo-step-dana-talang-v1';
    const talangModeBtns = document.querySelectorAll('[data-talang-mode]');
    const wrapTalangInst = document.getElementById('wrapTalangInstallment');
    const wrapTalangTenor = document.getElementById('wrapTalangTenor');

    const talangLpkEl = document.getElementById('talangLpkName');
    const talangTotalEl = document.getElementById('talangTotalIdr');
    const talangDpEl = document.getElementById('talangDpIdr');
    const talangPrincipalPreviewEl = document.getElementById('talangPrincipalPreview');
    const talangInterestMethodEl = document.getElementById('talangInterestMethod');
    const wrapTalangInterestPct = document.getElementById('wrapTalangInterestPct');
    const talangInterestEl = document.getElementById('talangInterestPct');
    const talangAdminTypeEl = document.getElementById('talangAdminType');
    const wrapTalangAdminValue = document.getElementById('wrapTalangAdminValue');
    const talangAdminValueLabelEl = document.getElementById('talangAdminValueLabel');
    const talangAdminValueEl = document.getElementById('talangAdminValue');
    const wrapTalangAdminBasis = document.getElementById('wrapTalangAdminBasis');
    const talangAdminBasisEl = document.getElementById('talangAdminBasis');
    const talangCurrencyEl = document.getElementById('talangCurrency');
    const talangInstallmentEl = document.getElementById('talangInstallment');
    const talangTenorEl = document.getElementById('talangTenor');
    const talangLivingEl = document.getElementById('talangLivingJpy');
    const talangSalaryEl = document.getElementById('talangNetSalaryJpy');
    const talangRateEl = document.getElementById('talangRate');
    const talangStartEl = document.getElementById('talangStartMonth');
    const talangSyncBtn = document.getElementById('btnSyncTalangSalary');
    const talangSaveBtn = document.getElementById('btnSaveTalangSim');
    const talangSaveStatusEl = document.getElementById('talangSaveStatus');
    const talangSavedListEl = document.getElementById('talangSavedList');
    const talangAlertEl = document.getElementById('talangAlertBanner');

    let talangMode = 'installment';
    let talangSalaryManual = false;
    let talangRateManual = false;
    let lastCalcNetJpy = 0;
    let lastCalcKurs = parseKursDecimal(rateEl?.value, 106);

    function parseIdrInput(rawValue, fallback) {
        const fb = fallback !== undefined ? fallback : 0;
        let clean = String(rawValue ?? '').trim().replace(/[\s_Rp]/gi, '');
        if (!clean) return fb;
        if (/^\d{1,3}(?:\.\d{3})+$/.test(clean) || /^\d{1,3}(?:,\d{3})+$/.test(clean)) {
            const parsed = parseInt(clean.replace(/[.,]/g, ''), 10);
            return Number.isFinite(parsed) ? Math.max(0, parsed) : fb;
        }
        clean = clean.replace(/,/g, '.').replace(/[^0-9.]/g, '');
        const firstDot = clean.indexOf('.');
        if (firstDot !== -1) {
            clean = clean.slice(0, firstDot + 1) + clean.slice(firstDot + 1).replace(/\./g, '');
        }
        const parsedFloat = parseFloat(clean);
        return Number.isFinite(parsedFloat) ? Math.max(0, Math.round(parsedFloat)) : fb;
    }

    function fmtRpOnly(idr) {
        return 'Rp ' + Math.round(idr).toLocaleString('id-ID');
    }

    function formatMonthLabel(startYm, offsetMonths) {
        if (!startYm || !/^\d{4}-\d{2}$/.test(startYm)) return null;
        const [y, m] = startYm.split('-').map(Number);
        const d = new Date(y, m - 1 + offsetMonths, 1);
        const names = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        return `${names[d.getMonth()]} ${d.getFullYear()}`;
    }

    window.__syncTalangFromCalculator = function (netJpy, kurs) {
        lastCalcNetJpy = Math.round(netJpy || 0);
        lastCalcKurs = kurs || 106;
        if (!talangSalaryManual && talangSalaryEl) {
            talangSalaryEl.value = String(lastCalcNetJpy);
        }
        if (!talangRateManual && talangRateEl) {
            talangRateEl.value = String(lastCalcKurs);
        }
        recalcTalang();
    };

    talangSalaryEl?.addEventListener('input', () => {
        talangSalaryManual = true;
        recalcTalang();
    });
    talangRateEl?.addEventListener('input', () => {
        talangRateManual = true;
        recalcTalang();
    });
    talangSyncBtn?.addEventListener('click', () => {
        talangSalaryManual = false;
        talangRateManual = false;
        if (talangSalaryEl) talangSalaryEl.value = String(lastCalcNetJpy);
        if (talangRateEl) talangRateEl.value = String(lastCalcKurs);
        recalcTalang();
    });

    talangModeBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            talangModeBtns.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            talangMode = btn.dataset.talangMode === 'tenor' ? 'tenor' : 'installment';
            if (wrapTalangInst) wrapTalangInst.hidden = talangMode !== 'installment';
            if (wrapTalangTenor) wrapTalangTenor.hidden = talangMode !== 'tenor';
            recalcTalang();
        });
    });

    function updateTalangMethodVisibility() {
        const iMethod = talangInterestMethodEl?.value || 'none';
        if (wrapTalangInterestPct) wrapTalangInterestPct.hidden = iMethod === 'none';

        const aType = talangAdminTypeEl?.value || 'none';
        if (wrapTalangAdminValue) wrapTalangAdminValue.hidden = aType === 'none';
        if (wrapTalangAdminBasis) wrapTalangAdminBasis.hidden = aType !== 'percent_monthly';

        if (talangAdminValueLabelEl && talangAdminValueEl) {
            if (aType === 'fixed_once') {
                talangAdminValueLabelEl.textContent = 'Nominal Biaya Admin Sekali Bayar (Rp)';
                talangAdminValueEl.placeholder = 'Contoh: 500.000';
                talangAdminValueEl.inputMode = 'numeric';
            } else if (aType === 'percent_once') {
                talangAdminValueLabelEl.textContent = 'Persentase Admin Sekali Bayar (% pokok)';
                talangAdminValueEl.placeholder = 'Contoh: 2.5';
                talangAdminValueEl.inputMode = 'decimal';
            } else if (aType === 'percent_monthly') {
                talangAdminValueLabelEl.textContent = 'Biaya Admin per Bulan (%)';
                talangAdminValueEl.placeholder = 'Contoh: 0.5';
                talangAdminValueEl.inputMode = 'decimal';
            }
        }
    }

    function computeTalangSchedule(params) {
        const totalCostIdr = Math.max(0, Math.round(params.totalLoanIdr || 0));
        const dpIdr = Math.max(0, Math.min(totalCostIdr, Math.round(params.downPaymentIdr || 0)));
        const principal = Math.max(0, totalCostIdr - dpIdr);

        const interestMethod = ['none', 'flat', 'effective'].includes(params.interestMethod) ? params.interestMethod : 'none';
        const monthlyRate = interestMethod === 'none' ? 0 : Math.max(0, Number(params.interestPct || 0)) / 100;

        const adminType = ['none', 'fixed_once', 'percent_once', 'percent_monthly'].includes(params.adminType) ? params.adminType : 'none';
        const rawAdminVal = Math.max(0, Number(params.adminValue || 0));
        const adminBasis = params.adminBasis === 'remaining' ? 'remaining' : 'initial';

        let upfrontAdminIdr = 0;
        let adminMonthlyRate = 0;
        if (adminType === 'fixed_once') {
            upfrontAdminIdr = Math.round(rawAdminVal);
        } else if (adminType === 'percent_once') {
            upfrontAdminIdr = Math.round(principal * (rawAdminVal / 100));
        } else if (adminType === 'percent_monthly') {
            adminMonthlyRate = rawAdminVal / 100;
        }

        const kurs = Math.max(10, Number(params.kurs || 106));
        const mode = params.mode === 'tenor' ? 'tenor' : 'installment';

        if (principal <= 0) {
            return {
                principalIdr: 0,
                months: 0,
                monthlyInstallmentIdr: 0,
                monthlyInstallmentJpy: 0,
                totalInterestIdr: 0,
                totalAdminIdr: 0,
                upfrontAdminIdr: 0,
                totalObligationIdr: 0,
                rows: [],
                error: totalCostIdr > 0 && dpIdr >= totalCostIdr
                    ? 'Pembayaran awal (DP) sudah menutupi seluruh biaya program sehingga pokok pinjaman Rp 0.'
                    : '',
            };
        }

        const rows = [];
        let balance = principal;
        let totalInterest = 0;
        let totalMonthlyAdmin = 0;
        let monthlyPayIdr = 0;

        if (mode === 'tenor') {
            const tenor = Math.max(1, Math.min(120, Math.round(Number(params.tenor || 12))));
            const effRate = (interestMethod === 'effective' ? monthlyRate : 0)
                + (adminType === 'percent_monthly' && adminBasis === 'remaining' ? adminMonthlyRate : 0);
            const fixedMonthlyAdd = (interestMethod === 'flat' ? Math.round(principal * monthlyRate) : 0)
                + (adminType === 'percent_monthly' && adminBasis === 'initial' ? Math.round(principal * adminMonthlyRate) : 0);

            if (effRate === 0) {
                monthlyPayIdr = Math.round(principal / tenor) + fixedMonthlyAdd;
            } else {
                const factor = Math.pow(1 + effRate, tenor);
                const annuity = Math.round((principal * effRate * factor) / (factor - 1));
                monthlyPayIdr = annuity + fixedMonthlyAdd;
            }

            for (let m = 1; m <= tenor; m++) {
                const interest = interestMethod === 'flat'
                    ? Math.round(principal * monthlyRate)
                    : (interestMethod === 'effective' ? Math.round(balance * monthlyRate) : 0);
                const monthlyAdmin = adminType === 'percent_monthly'
                    ? Math.round((adminBasis === 'remaining' ? balance : principal) * adminMonthlyRate)
                    : 0;

                let principalPay = monthlyPayIdr - interest - monthlyAdmin;
                if (m === tenor || principalPay >= balance) {
                    principalPay = balance;
                    balance = 0;
                } else {
                    balance -= principalPay;
                }

                const adminPay = monthlyAdmin + (m === 1 ? upfrontAdminIdr : 0);
                const totalPay = principalPay + interest + adminPay;

                totalInterest += interest;
                totalMonthlyAdmin += monthlyAdmin;
                rows.push({
                    month: m,
                    principalPay,
                    interestPay: interest,
                    adminPay,
                    totalPay,
                    remaining: balance,
                });
            }

            const totalAdminIdr = upfrontAdminIdr + totalMonthlyAdmin;
            const totalObligationIdr = principal + totalInterest + totalAdminIdr;

            return {
                principalIdr: principal,
                months: rows.length,
                monthlyInstallmentIdr: monthlyPayIdr,
                monthlyInstallmentJpy: Math.round(monthlyPayIdr / kurs),
                totalInterestIdr: totalInterest,
                totalAdminIdr,
                upfrontAdminIdr,
                totalObligationIdr,
                rows,
                error: '',
            };
        }

        // Mode 1: Target Cicilan per Bulan
        const rawInst = Math.max(0, Number(params.installment || 0));
        monthlyPayIdr = params.currency === 'JPY' ? Math.round(rawInst * kurs) : Math.round(rawInst);
        const firstMonthInterest = interestMethod === 'none' ? 0 : Math.round(principal * monthlyRate);
        const firstMonthAdmin = adminType === 'percent_monthly' ? Math.round(principal * adminMonthlyRate) : 0;
        const minRequired = firstMonthInterest + firstMonthAdmin;

        if (monthlyPayIdr <= 0 || monthlyPayIdr <= minRequired) {
            return {
                principalIdr: principal,
                months: 0,
                monthlyInstallmentIdr: monthlyPayIdr,
                monthlyInstallmentJpy: Math.round(monthlyPayIdr / kurs),
                totalInterestIdr: 0,
                totalAdminIdr: upfrontAdminIdr,
                upfrontAdminIdr,
                totalObligationIdr: 0,
                rows: [],
                error: monthlyPayIdr <= 0
                    ? 'Masukkan nominal cicilan per bulan lebih dari 0.'
                    : `Cicilan bulanan (${fmtRpOnly(monthlyPayIdr)}) harus lebih besar dari bunga + admin bulanan (${fmtRpOnly(minRequired)}) agar utang dapat lunas.`,
            };
        }

        const maxMonths = 120;
        for (let m = 1; m <= maxMonths && balance > 0; m++) {
            const interest = interestMethod === 'flat'
                ? Math.round(principal * monthlyRate)
                : (interestMethod === 'effective' ? Math.round(balance * monthlyRate) : 0);
            const monthlyAdmin = adminType === 'percent_monthly'
                ? Math.round((adminBasis === 'remaining' ? balance : principal) * adminMonthlyRate)
                : 0;

            let principalPay = monthlyPayIdr - interest - monthlyAdmin;
            if (principalPay <= 0) {
                return {
                    principalIdr: principal,
                    months: 0,
                    monthlyInstallmentIdr: monthlyPayIdr,
                    monthlyInstallmentJpy: Math.round(monthlyPayIdr / kurs),
                    totalInterestIdr: 0,
                    totalAdminIdr: upfrontAdminIdr,
                    upfrontAdminIdr,
                    totalObligationIdr: 0,
                    rows: [],
                    error: 'Cicilan bulanan terlalu kecil untuk menutupi bunga dan biaya admin bulanan.',
                };
            }

            if (principalPay >= balance) {
                principalPay = balance;
                balance = 0;
            } else {
                balance -= principalPay;
            }

            const adminPay = monthlyAdmin + (m === 1 ? upfrontAdminIdr : 0);
            const totalPay = principalPay + interest + adminPay;

            totalInterest += interest;
            totalMonthlyAdmin += monthlyAdmin;
            rows.push({
                month: m,
                principalPay,
                interestPay: interest,
                adminPay,
                totalPay,
                remaining: balance,
            });
        }

        const totalAdminIdr = upfrontAdminIdr + totalMonthlyAdmin;
        const totalObligationIdr = principal + totalInterest + totalAdminIdr;

        return {
            principalIdr: principal,
            months: rows.length,
            monthlyInstallmentIdr: monthlyPayIdr,
            monthlyInstallmentJpy: Math.round(monthlyPayIdr / kurs),
            totalInterestIdr: totalInterest,
            totalAdminIdr,
            upfrontAdminIdr,
            totalObligationIdr,
            rows,
            error: balance > 0 ? 'Tenor melebihi 120 bulan. Naikkan nominal cicilan per bulan.' : '',
        };
    }

    function recalcTalang() {
        updateTalangMethodVisibility();

        const totalLoanIdr = parseIdrInput(talangTotalEl?.value, 0);
        const downPaymentIdr = Math.min(totalLoanIdr, parseIdrInput(talangDpEl?.value, 0));
        const principalPreview = Math.max(0, totalLoanIdr - downPaymentIdr);
        if (talangPrincipalPreviewEl) {
            talangPrincipalPreviewEl.textContent = fmtRpOnly(principalPreview);
        }

        const interestMethod = talangInterestMethodEl?.value || 'none';
        const interestPct = interestMethod === 'none'
            ? 0
            : Math.max(0, Math.min(50, parseKursDecimal(talangInterestEl?.value, 0)));

        const adminType = talangAdminTypeEl?.value || 'none';
        const adminValue = adminType === 'none'
            ? 0
            : (adminType === 'fixed_once'
                ? parseIdrInput(talangAdminValueEl?.value, 0)
                : Math.max(0, Math.min(100, parseKursDecimal(talangAdminValueEl?.value, 0))));
        const adminBasis = talangAdminBasisEl?.value === 'remaining' ? 'remaining' : 'initial';

        const currency = talangCurrencyEl?.value === 'JPY' ? 'JPY' : 'IDR';
        const installmentVal = currency === 'JPY'
            ? parseYenInput(talangInstallmentEl?.value, 0)
            : parseIdrInput(talangInstallmentEl?.value, 0);
        const tenorVal = Math.max(1, Math.min(120, parseInt(talangTenorEl?.value || '18', 10) || 18));
        const livingJpy = parseYenInput(talangLivingEl?.value, 0);
        const netSalaryJpy = parseYenInput(talangSalaryEl?.value, lastCalcNetJpy);
        const kurs = Math.max(10, parseKursDecimal(talangRateEl?.value, lastCalcKurs));
        const startYm = (talangStartEl?.value || '').trim();

        const sim = computeTalangSchedule({
            totalLoanIdr,
            downPaymentIdr,
            interestMethod,
            interestPct,
            adminType,
            adminValue,
            adminBasis,
            mode: talangMode,
            currency,
            installment: installmentVal,
            tenor: tenorVal,
            kurs,
        });

        const salaryIdr = Math.round(netSalaryJpy * kurs);
        const remainingJpy = netSalaryJpy - sim.monthlyInstallmentJpy - livingJpy;
        const remainingIdr = Math.round(remainingJpy * kurs);

        document.getElementById('talangOutPrincipalId').textContent = fmtRpOnly(sim.principalIdr);
        document.getElementById('talangOutPrincipalJp').textContent = `${fmtY(Math.round(sim.principalIdr / kurs))} (Biaya - DP)`;

        document.getElementById('talangOutInterestId').textContent = fmtRpOnly(sim.totalInterestIdr);
        const iLabel = interestMethod === 'flat'
            ? `Flat ${interestPct}%/bln`
            : (interestMethod === 'effective' ? `Efektif ${interestPct}%/bln` : 'Tanpa bunga');
        document.getElementById('talangOutInterestJp').textContent = `${fmtY(Math.round(sim.totalInterestIdr / kurs))} (${iLabel})`;

        document.getElementById('talangOutAdminId').textContent = fmtRpOnly(sim.totalAdminIdr);
        let aLabel = 'Tanpa biaya admin';
        if (adminType === 'fixed_once') aLabel = 'Tetap sekali bayar';
        else if (adminType === 'percent_once') aLabel = `${adminValue}% sekali bayar`;
        else if (adminType === 'percent_monthly') aLabel = `${adminValue}%/bln (${adminBasis === 'remaining' ? 'sisa pokok' : 'pokok awal'})`;
        document.getElementById('talangOutAdminJp').textContent = `${fmtY(Math.round(sim.totalAdminIdr / kurs))} (${aLabel})`;

        document.getElementById('talangOutTotalReturnId').textContent = fmtRpOnly(sim.totalObligationIdr);
        document.getElementById('talangOutTotalReturnJp').textContent = `${fmtY(Math.round(sim.totalObligationIdr / kurs))} (Pokok + Bunga + Admin)`;

        document.getElementById('talangOutInstallmentId').textContent = fmtRpOnly(sim.monthlyInstallmentIdr);
        document.getElementById('talangOutInstallmentJp').textContent = `${fmtY(sim.monthlyInstallmentJpy)} / bln`
            + (sim.upfrontAdminIdr > 0 ? ` (+ admin awal ${fmtRpOnly(sim.upfrontAdminIdr)})` : '');

        const payoffMonthLabel = sim.months > 0 ? formatMonthLabel(startYm, sim.months - 1) : null;
        document.getElementById('talangOutMonths').textContent = sim.months > 0
            ? `${sim.months} bulan` + (payoffMonthLabel ? ` (${payoffMonthLabel})` : '')
            : '—';
        document.getElementById('talangOutPayoffNote').textContent = talangMode === 'tenor'
            ? `Sesuai target tenor ${tenorVal} bulan`
            : 'Berdasarkan target cicilan/bulan';

        document.getElementById('talangOutSalaryJp').textContent = fmtY(netSalaryJpy);
        document.getElementById('talangOutSalaryId').textContent = `${fmtRpOnly(salaryIdr)} / bulan`;

        const remCard = document.getElementById('talangOutRemainingCard');
        const remSign = remainingJpy < 0 ? '-' : '';
        document.getElementById('talangOutRemainingJp').textContent = `${remSign}${fmtY(Math.abs(remainingJpy))}`;
        document.getElementById('talangOutRemainingId').textContent = `${remSign}${fmtRpOnly(Math.abs(remainingIdr))} (setelah cicilan & biaya hidup)`;
        remCard?.classList.toggle('is-deficit', remainingJpy < 0);

        if (talangAlertEl) {
            if (sim.error) {
                talangAlertEl.hidden = false;
                setBtnWithIcon(talangAlertEl, 'alert-triangle', sim.error, 16);
            } else if (remainingJpy < 0) {
                talangAlertEl.hidden = false;
                setBtnWithIcon(
                    talangAlertEl,
                    'alert-triangle',
                    `Defisit ${fmtY(Math.abs(remainingJpy))} (${fmtRpOnly(Math.abs(remainingIdr))}) per bulan! Cicilan + biaya hidup melebihi estimasi gaji bersih. Pertimbangkan memperpanjang tenor atau menurunkan target cicilan.`,
                    16
                );
            } else {
                talangAlertEl.hidden = true;
                talangAlertEl.textContent = '';
            }
        }

        const countSpan = document.getElementById('talangScheduleCount');
        if (countSpan) countSpan.textContent = String(sim.rows.length);

        const tbody = document.getElementById('talangScheduleBody');
        if (tbody) {
            tbody.replaceChildren();
            if (!sim.rows.length) {
                const tr = document.createElement('tr');
                const td = document.createElement('td');
                td.colSpan = 6;
                td.style.textAlign = 'center';
                td.style.color = 'var(--muted)';
                td.textContent = sim.error || 'Isi nominal biaya program untuk melihat jadwal pelunasan.';
                tr.appendChild(td);
                tbody.appendChild(tr);
            } else {
                sim.rows.forEach((r) => {
                    const tr = document.createElement('tr');
                    const mLabel = formatMonthLabel(startYm, r.month - 1);
                    const cells = [
                        mLabel ? `Bulan ${r.month} (${mLabel})` : `Bulan ke-${r.month}`,
                        fmtRpOnly(r.principalPay),
                        fmtRpOnly(r.interestPay),
                        fmtRpOnly(r.adminPay),
                        fmtRpOnly(r.totalPay),
                        fmtRpOnly(r.remaining),
                    ];
                    cells.forEach((val, idx) => {
                        const td = document.createElement('td');
                        td.textContent = val;
                        if (idx === 4) td.style.fontWeight = '800';
                        tr.appendChild(td);
                    });
                    tbody.appendChild(tr);
                });
            }
        }
    }

    let savedTalangSims = Array.isArray(cfg.talangSimulations) ? [...cfg.talangSimulations] : [];
    if (userId <= 0) {
        try {
            const guestRows = JSON.parse(localStorage.getItem(TALANG_GUEST_KEY) || '[]');
            if (Array.isArray(guestRows)) savedTalangSims = guestRows;
        } catch (_) {}
    }

    function saveGuestTalangSims() {
        if (userId > 0) return;
        try {
            localStorage.setItem(TALANG_GUEST_KEY, JSON.stringify(savedTalangSims.slice(0, 15)));
        } catch (_) {}
    }

    function setTalangSaveStatus(mode, text) {
        if (!talangSaveStatusEl) return;
        talangSaveStatusEl.className = `prep-save-status ${mode}`;
        const iconName = mode === 'saving' ? 'loader' : (mode === 'saved' ? 'check' : (mode === 'error' ? 'alert-triangle' : ''));
        const extra = mode === 'saving' ? 'ui-icon-spin' : '';
        if (iconName && window.NihongoIcons) {
            talangSaveStatusEl.innerHTML = window.NihongoIcons.svg(iconName, 14, extra);
            const span = document.createElement('span');
            span.textContent = text;
            talangSaveStatusEl.appendChild(span);
        } else {
            talangSaveStatusEl.textContent = text;
        }
        if (mode === 'saved') {
            setTimeout(() => {
                talangSaveStatusEl.textContent = '';
                talangSaveStatusEl.className = 'prep-save-status';
            }, 2600);
        }
    }

    function loadSimulationIntoForm(sim) {
        if (!sim) return;
        if (talangLpkEl) talangLpkEl.value = sim.lpk_name || '';
        if (talangTotalEl) talangTotalEl.value = Number(sim.total_loan_idr || 0).toLocaleString('id-ID');
        if (talangDpEl) talangDpEl.value = Number(sim.down_payment_idr || 0).toLocaleString('id-ID');

        const legacyRate = Number(sim.monthly_interest_pct ?? 0);
        const iMethod = sim.interest_method || (legacyRate > 0 ? 'effective' : 'none');
        if (talangInterestMethodEl) talangInterestMethodEl.value = iMethod;
        if (talangInterestEl) talangInterestEl.value = String(legacyRate);

        if (talangAdminTypeEl) talangAdminTypeEl.value = sim.admin_fee_type || 'none';
        if (talangAdminValueEl) {
            talangAdminValueEl.value = (sim.admin_fee_type === 'fixed_once')
                ? Number(sim.admin_fee_value || 0).toLocaleString('id-ID')
                : String(sim.admin_fee_value ?? 0);
        }
        if (talangAdminBasisEl) talangAdminBasisEl.value = sim.admin_monthly_basis || 'initial';

        if (talangCurrencyEl) talangCurrencyEl.value = sim.installment_currency === 'JPY' ? 'JPY' : 'IDR';
        if (talangInstallmentEl) talangInstallmentEl.value = Number(sim.target_installment || 0).toLocaleString('id-ID');
        if (talangTenorEl) talangTenorEl.value = String(sim.target_tenor || 12);
        if (talangLivingEl) talangLivingEl.value = String(sim.living_cost_jpy ?? 40000);
        if (talangSalaryEl) {
            talangSalaryManual = true;
            talangSalaryEl.value = String(sim.net_salary_jpy || lastCalcNetJpy);
        }
        if (talangRateEl) {
            talangRateManual = true;
            talangRateEl.value = String(sim.exchange_rate || lastCalcKurs);
        }
        if (talangStartEl) talangStartEl.value = sim.start_month || '';

        talangMode = sim.sim_mode === 'tenor' ? 'tenor' : 'installment';
        talangModeBtns.forEach((b) => b.classList.toggle('active', b.dataset.talangMode === talangMode));
        if (wrapTalangInst) wrapTalangInst.hidden = talangMode !== 'installment';
        if (wrapTalangTenor) wrapTalangTenor.hidden = talangMode !== 'tenor';
        recalcTalang();
    }

    function renderSavedTalangList() {
        if (!talangSavedListEl) return;
        talangSavedListEl.replaceChildren();
        if (!savedTalangSims.length) {
            const p = document.createElement('p');
            p.className = 'prep-empty-msg';
            p.textContent = 'Belum ada simulasi LPK tersimpan. Klik "Simpan Simulasi" di atas untuk menyimpan skenario.';
            talangSavedListEl.appendChild(p);
            return;
        }

        savedTalangSims.forEach((sim) => {
            const row = document.createElement('article');
            row.className = 'talang-saved-card';

            const info = document.createElement('div');
            const title = document.createElement('strong');
            title.textContent = sim.lpk_name || 'Simulasi LPK';
            const sub = document.createElement('small');
            const dp = Number(sim.down_payment_idr || 0);
            const principal = Math.max(0, Number(sim.total_loan_idr || 0) - dp);
            const iMethod = sim.interest_method || (Number(sim.monthly_interest_pct || 0) > 0 ? 'effective' : 'none');
            const iText = iMethod === 'none' ? 'Bunga 0%' : `Bunga ${iMethod} ${sim.monthly_interest_pct}%/bln`;
            const modeDesc = sim.sim_mode === 'tenor'
                ? `Tenor ${sim.target_tenor} bln`
                : `Cicilan ${sim.installment_currency === 'JPY' ? fmtY(sim.target_installment) : fmtRpOnly(sim.target_installment)}/bln`;
            sub.textContent = `Pokok ${fmtRpOnly(principal)} · ${iText} · ${modeDesc} · Gaji ${fmtY(sim.net_salary_jpy)}`;
            info.append(title, sub);

            const actions = document.createElement('div');
            actions.className = 'prep-custom-actions';

            const loadBtn = document.createElement('button');
            loadBtn.type = 'button';
            loadBtn.className = 'button secondary prep-mini-btn';
            loadBtn.textContent = 'Muat';
            loadBtn.addEventListener('click', () => loadSimulationIntoForm(sim));

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'button secondary prep-mini-btn prep-del-btn';
            delBtn.textContent = 'Hapus';
            delBtn.addEventListener('click', async () => {
                if (userId > 0 && sim.id) {
                    setTalangSaveStatus('saving', 'Menghapus...');
                    try {
                        await postJson(cfg.talangDeleteUrl, { id: sim.id });
                        setTalangSaveStatus('saved', 'Dihapus');
                    } catch (err) {
                        setTalangSaveStatus('error', err.message || 'Gagal menghapus');
                        return;
                    }
                }
                savedTalangSims = savedTalangSims.filter((x) => String(x.id) !== String(sim.id));
                saveGuestTalangSims();
                renderSavedTalangList();
            });

            actions.append(loadBtn, delBtn);
            row.append(info, actions);
            talangSavedListEl.appendChild(row);
        });
    }

    talangSaveBtn?.addEventListener('click', async () => {
        const totalLoanIdr = parseIdrInput(talangTotalEl?.value, 0);
        const downPaymentIdr = Math.min(totalLoanIdr, parseIdrInput(talangDpEl?.value, 0));
        if (totalLoanIdr <= 0 || (totalLoanIdr - downPaymentIdr) <= 0) {
            talangTotalEl?.focus();
            return;
        }
        const interestMethod = talangInterestMethodEl?.value || 'none';
        const adminType = talangAdminTypeEl?.value || 'none';
        const adminValue = adminType === 'none'
            ? 0
            : (adminType === 'fixed_once'
                ? parseIdrInput(talangAdminValueEl?.value, 0)
                : Math.max(0, Math.min(100, parseKursDecimal(talangAdminValueEl?.value, 0))));
        const currency = talangCurrencyEl?.value === 'JPY' ? 'JPY' : 'IDR';
        const payload = {
            lpk_name: (talangLpkEl?.value || '').trim() || 'Simulasi LPK',
            total_loan_idr: totalLoanIdr,
            down_payment_idr: downPaymentIdr,
            interest_method: interestMethod,
            monthly_interest_pct: interestMethod === 'none'
                ? 0
                : Math.max(0, Math.min(50, parseKursDecimal(talangInterestEl?.value, 0))),
            admin_fee_type: adminType,
            admin_fee_value: adminValue,
            admin_monthly_basis: talangAdminBasisEl?.value === 'remaining' ? 'remaining' : 'initial',
            sim_mode: talangMode,
            installment_currency: currency,
            target_installment: currency === 'JPY'
                ? parseYenInput(talangInstallmentEl?.value, 0)
                : parseIdrInput(talangInstallmentEl?.value, 0),
            target_tenor: Math.max(1, Math.min(120, parseInt(talangTenorEl?.value || '18', 10) || 18)),
            living_cost_jpy: parseYenInput(talangLivingEl?.value, 0),
            net_salary_jpy: parseYenInput(talangSalaryEl?.value, lastCalcNetJpy),
            exchange_rate: Math.max(10, parseKursDecimal(talangRateEl?.value, lastCalcKurs)),
            start_month: (talangStartEl?.value || '').trim(),
        };

        if (userId > 0) {
            setTalangSaveStatus('saving', 'Menyimpan...');
            try {
                const res = await postJson(cfg.talangSaveUrl, payload);
                if (res && res.simulation) {
                    savedTalangSims.unshift(res.simulation);
                    savedTalangSims = savedTalangSims.slice(0, 15);
                    renderSavedTalangList();
                    setTalangSaveStatus('saved', 'Tersimpan ke akun');
                }
            } catch (err) {
                setTalangSaveStatus('error', err.message || 'Gagal menyimpan');
            }
        } else {
            savedTalangSims.unshift(Object.assign({ id: 'guest_' + Date.now() }, payload));
            savedTalangSims = savedTalangSims.slice(0, 15);
            saveGuestTalangSims();
            renderSavedTalangList();
            setTalangSaveStatus('saved', 'Tersimpan di browser');
        }
    });

    [
        talangLpkEl,
        talangTotalEl,
        talangDpEl,
        talangInterestMethodEl,
        talangInterestEl,
        talangAdminTypeEl,
        talangAdminValueEl,
        talangAdminBasisEl,
        talangCurrencyEl,
        talangInstallmentEl,
        talangTenorEl,
        talangLivingEl,
        talangStartEl,
    ].forEach((el) => {
        el?.addEventListener('input', recalcTalang);
        el?.addEventListener('change', recalcTalang);
    });

    // Inisialisasi awal dari hasil Kalkulator Gaji Bersih
    recalc();
    renderSavedTalangList();
}());
