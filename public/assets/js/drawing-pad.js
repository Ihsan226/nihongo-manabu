window.NihongoDrawingPad = (function () {
    const themeListeners = new Set();
    let observerStarted = false;

    function isDarkMode() {
        return document.documentElement.classList.contains('dark');
    }

    function getThemeColors() {
        if (isDarkMode()) {
            return {
                grid: '#334155',
                ink: '#f8fafc',
            };
        }
        return {
            grid: '#d5dce3',
            ink: '#102039',
        };
    }

    function ensureThemeObserver() {
        if (observerStarted || typeof MutationObserver === 'undefined') return;
        observerStarted = true;
        const observer = new MutationObserver(() => {
            themeListeners.forEach((cb) => {
                try {
                    cb();
                } catch (_) {}
            });
        });
        observer.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['class'],
        });
    }

    function drawGenkouGrid(ctx, w, h) {
        const colors = getThemeColors();
        ctx.save();
        ctx.strokeStyle = colors.grid;
        ctx.lineWidth = 1;
        ctx.setLineDash([5, 5]);
        ctx.beginPath();
        ctx.moveTo(w / 2, 0);
        ctx.lineTo(w / 2, h);
        ctx.moveTo(0, h / 2);
        ctx.lineTo(w, h / 2);
        ctx.stroke();
        ctx.restore();
    }

    function drawStrokeList(ctx, strokes, lineWidth) {
        const colors = getThemeColors();
        ctx.save();
        ctx.strokeStyle = colors.ink;
        ctx.fillStyle = colors.ink;
        ctx.lineWidth = lineWidth;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        strokes.forEach((stroke) => {
            const pts = stroke.points || [];
            if (!pts.length) return;
            if (pts.length === 1) {
                ctx.beginPath();
                ctx.arc(pts[0].x, pts[0].y, lineWidth / 2, 0, Math.PI * 2);
                ctx.fill();
                return;
            }
            ctx.beginPath();
            ctx.moveTo(pts[0].x, pts[0].y);
            for (let i = 1; i < pts.length; i++) {
                ctx.lineTo(pts[i].x, pts[i].y);
            }
            ctx.stroke();
        });
        ctx.restore();
    }

    function getCanvasPos(e, canvas) {
        const rect = canvas.getBoundingClientRect();
        const w = rect.width || canvas.width || 1;
        const h = rect.height || canvas.height || 1;
        const scaleX = canvas.width / w;
        const scaleY = canvas.height / h;
        const point = (e.touches && e.touches.length)
            ? e.touches[0]
            : ((e.changedTouches && e.changedTouches.length) ? e.changedTouches[0] : e);

        return {
            x: (point.clientX - rect.left) * scaleX,
            y: (point.clientY - rect.top) * scaleY,
        };
    }

    function attachDrawingEvents(canvas, getLineWidth, onStrokeStart, onStrokePoint, onStrokeEnd) {
        let drawing = false;
        let lastTouchTime = 0;

        function begin(e, isTouch) {
            if (!isTouch && Date.now() - lastTouchTime < 450) return;
            if (isTouch) lastTouchTime = Date.now();
            e.preventDefault();
            drawing = true;
            const pos = getCanvasPos(e, canvas);
            onStrokeStart(pos, getLineWidth());
        }

        function move(e, isTouch) {
            if (!drawing) return;
            if (!isTouch && Date.now() - lastTouchTime < 450) return;
            e.preventDefault();
            const pos = getCanvasPos(e, canvas);
            onStrokePoint(pos, getLineWidth());
        }

        function end(e, isTouch) {
            if (!drawing) return;
            if (isTouch) lastTouchTime = Date.now();
            if (e && e.cancelable) e.preventDefault();
            drawing = false;
            onStrokeEnd();
        }

        canvas.addEventListener('mousedown', (e) => begin(e, false));
        canvas.addEventListener('mousemove', (e) => move(e, false));
        window.addEventListener('mouseup', (e) => end(e, false));

        canvas.addEventListener('touchstart', (e) => begin(e, true), { passive: false });
        canvas.addEventListener('touchmove', (e) => move(e, true), { passive: false });
        canvas.addEventListener('touchend', (e) => end(e, true), { passive: false });
        canvas.addEventListener('touchcancel', (e) => end(e, true), { passive: false });
    }

    function initSingle(options) {
        const canvas = document.getElementById(options.canvasId);
        if (!canvas) return null;

        const ctx = canvas.getContext('2d');
        const clearBtn = options.clearBtnId ? document.getElementById(options.clearBtnId) : null;
        const undoBtn = options.undoBtnId ? document.getElementById(options.undoBtnId) : null;
        const guideBtn = options.guideBtnId ? document.getElementById(options.guideBtnId) : null;
        const animateBtn = options.animateBtnId ? document.getElementById(options.animateBtnId) : null;
        const guideCharEl = options.guideCharId ? document.getElementById(options.guideCharId) : null;
        const hanziBox = options.hanziBoxId ? document.getElementById(options.hanziBoxId) : null;
        const isKanji = Boolean(options.isKanji);

        let showGuide = true;
        let currentChar = '';
        let writer = null;
        let strokes = [];
        let activeStroke = null;

        function redraw() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            drawGenkouGrid(ctx, canvas.width, canvas.height);
            drawStrokeList(ctx, strokes, 6);
        }

        function clearCanvas() {
            strokes = [];
            activeStroke = null;
            redraw();
        }

        function undoStroke() {
            if (!strokes.length) {
                clearCanvas();
                return;
            }
            strokes.pop();
            redraw();
        }

        attachDrawingEvents(
            canvas,
            () => 6,
            (pos, lw) => {
                activeStroke = { points: [pos] };
                strokes.push(activeStroke);
                if (strokes.length > 60) strokes.shift();
                const colors = getThemeColors();
                ctx.save();
                ctx.fillStyle = colors.ink;
                ctx.beginPath();
                ctx.arc(pos.x, pos.y, lw / 2, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
            },
            (pos, lw) => {
                if (!activeStroke) return;
                const pts = activeStroke.points;
                const prev = pts[pts.length - 1];
                pts.push(pos);
                const colors = getThemeColors();
                ctx.save();
                ctx.strokeStyle = colors.ink;
                ctx.lineWidth = lw;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                ctx.beginPath();
                ctx.moveTo(prev.x, prev.y);
                ctx.lineTo(pos.x, pos.y);
                ctx.stroke();
                ctx.restore();
            },
            () => {
                activeStroke = null;
            }
        );

        clearBtn?.addEventListener('click', clearCanvas);
        undoBtn?.addEventListener('click', undoStroke);

        guideBtn?.addEventListener('click', () => {
            showGuide = !showGuide;
            if (guideCharEl) guideCharEl.hidden = !showGuide;
            guideBtn.textContent = showGuide ? 'Panduan: On' : 'Panduan: Off';
        });

        animateBtn?.addEventListener('click', () => {
            if (!currentChar) return;
            if (isKanji && typeof window.HanziWriter !== 'undefined' && hanziBox) {
                hanziBox.hidden = false;
                hanziBox.innerHTML = '';
                writer = window.HanziWriter.create(hanziBox, currentChar, {
                    width: 190,
                    height: 190,
                    padding: 8,
                    strokeColor: '#C84337',
                    radicalColor: isDarkMode() ? '#e2e8f0' : '#102039',
                    showOutline: true,
                    strokeAnimationSpeed: 1.1,
                    delayBetweenStrokes: 220,
                });
                writer.animateCharacter({
                    onComplete: () => {
                        setTimeout(() => {
                            if (hanziBox) hanziBox.hidden = true;
                        }, 1200);
                    },
                });
                return;
            }

            if (guideCharEl) {
                guideCharEl.hidden = false;
                guideCharEl.classList.remove('stroke-pulse');
                void guideCharEl.offsetWidth;
                guideCharEl.classList.add('stroke-pulse');
            }
        });

        function setCharacter(char) {
            currentChar = char || '';
            if (guideCharEl) {
                guideCharEl.textContent = currentChar;
                guideCharEl.hidden = !showGuide;
            }
            if (hanziBox) {
                hanziBox.hidden = true;
                hanziBox.innerHTML = '';
            }
            clearCanvas();
        }

        ensureThemeObserver();
        themeListeners.add(redraw);
        clearCanvas();
        return { setCharacter, clearCanvas, undoStroke };
    }

    function initMulti(options) {
        const container = document.getElementById(options.containerId);
        if (!container) return null;

        const clearBtn = options.clearBtnId ? document.getElementById(options.clearBtnId) : null;
        const undoBtn = options.undoBtnId ? document.getElementById(options.undoBtnId) : null;
        const guideBtn = options.guideBtnId ? document.getElementById(options.guideBtnId) : null;
        const resolution = Number(options.resolution) || 220;
        const lineWidth = Number(options.lineWidth) || 7;
        const onStrokeChange = typeof options.onStrokeChange === 'function' ? options.onStrokeChange : null;

        let showGuide = options.initialShowGuide !== false;
        let currentText = '';
        let boxes = [];
        let globalHistory = [];

        function notifyChange() {
            if (onStrokeChange) {
                onStrokeChange(globalHistory.length > 0, boxes.length, globalHistory.length);
            }
        }

        function redrawBox(box) {
            const { ctx, canvas, strokes } = box;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            drawGenkouGrid(ctx, canvas.width, canvas.height);
            drawStrokeList(ctx, strokes, lineWidth);
        }

        function redrawAll() {
            boxes.forEach(redrawBox);
        }

        function syncGuideVisibility() {
            boxes.forEach((box) => {
                box.guideEl.hidden = !showGuide;
            });
            if (guideBtn) {
                guideBtn.textContent = showGuide ? '👁️ Panduan Bayangan: On' : '👁️ Panduan Bayangan: Off';
                guideBtn.setAttribute('aria-pressed', showGuide ? 'true' : 'false');
            }
        }

        function setShowGuide(visible) {
            showGuide = Boolean(visible);
            syncGuideVisibility();
        }

        function clearAll() {
            globalHistory = [];
            boxes.forEach((box) => {
                box.strokes = [];
                box.activeStroke = null;
            });
            redrawAll();
            notifyChange();
        }

        function undo() {
            if (!globalHistory.length) {
                return false;
            }
            const last = globalHistory.pop();
            const box = boxes[last.boxIndex];
            if (box && box.strokes.length) {
                box.strokes.pop();
                redrawBox(box);
            }
            notifyChange();
            return true;
        }

        function setText(text, extraOpts) {
            const opts = extraOpts || {};
            if (typeof opts.showGuide === 'boolean') {
                showGuide = opts.showGuide;
            }

            const normalized = String(text || '').normalize('NFC').replace(/\s+/g, '');
            const chars = Array.from(normalized);
            currentText = normalized;
            globalHistory = [];
            boxes = [];
            container.replaceChildren();

            chars.forEach((ch, idx) => {
                const boxEl = document.createElement('div');
                boxEl.className = 'genkou-box';
                boxEl.dataset.boxIndex = String(idx);

                const indexBadge = document.createElement('span');
                indexBadge.className = 'genkou-box-index';
                indexBadge.setAttribute('aria-hidden', 'true');
                indexBadge.textContent = String(idx + 1);

                const guideEl = document.createElement('span');
                guideEl.className = 'genkou-guide-char';
                guideEl.setAttribute('aria-hidden', 'true');
                guideEl.textContent = ch;
                guideEl.hidden = !showGuide;

                const canvas = document.createElement('canvas');
                canvas.className = 'genkou-canvas';
                canvas.width = resolution;
                canvas.height = resolution;
                canvas.setAttribute('aria-label', `Kotak genkouyoushi ke-${idx + 1}`);

                boxEl.append(indexBadge, guideEl, canvas);
                container.appendChild(boxEl);

                const ctx = canvas.getContext('2d');
                const boxState = {
                    index: idx,
                    char: ch,
                    boxEl,
                    guideEl,
                    canvas,
                    ctx,
                    strokes: [],
                    activeStroke: null,
                };
                boxes.push(boxState);

                attachDrawingEvents(
                    canvas,
                    () => lineWidth,
                    (pos, lw) => {
                        boxState.activeStroke = { points: [pos] };
                        boxState.strokes.push(boxState.activeStroke);
                        globalHistory.push({ boxIndex: idx });
                        if (globalHistory.length > 300) globalHistory.shift();

                        const colors = getThemeColors();
                        ctx.save();
                        ctx.fillStyle = colors.ink;
                        ctx.beginPath();
                        ctx.arc(pos.x, pos.y, lw / 2, 0, Math.PI * 2);
                        ctx.fill();
                        ctx.restore();
                        notifyChange();
                    },
                    (pos, lw) => {
                        if (!boxState.activeStroke) return;
                        const pts = boxState.activeStroke.points;
                        const prev = pts[pts.length - 1];
                        pts.push(pos);

                        const colors = getThemeColors();
                        ctx.save();
                        ctx.strokeStyle = colors.ink;
                        ctx.lineWidth = lw;
                        ctx.lineCap = 'round';
                        ctx.lineJoin = 'round';
                        ctx.beginPath();
                        ctx.moveTo(prev.x, prev.y);
                        ctx.lineTo(pos.x, pos.y);
                        ctx.stroke();
                        ctx.restore();
                    },
                    () => {
                        boxState.activeStroke = null;
                    }
                );

                redrawBox(boxState);
            });

            syncGuideVisibility();
            notifyChange();
        }

        clearBtn?.addEventListener('click', clearAll);
        undoBtn?.addEventListener('click', undo);
        guideBtn?.addEventListener('click', () => {
            if (typeof options.onGuideToggle === 'function') {
                options.onGuideToggle(!showGuide);
            } else {
                setShowGuide(!showGuide);
            }
        });

        ensureThemeObserver();
        themeListeners.add(redrawAll);

        return {
            setText,
            setShowGuide,
            getShowGuide: () => showGuide,
            getBoxCount: () => boxes.length,
            getText: () => currentText,
            hasStrokes: () => globalHistory.length > 0,
            clearAll,
            undo,
            redrawAll,
        };
    }

    function init(options) {
        if (options && !options.canvasId && options.containerId) {
            return initMulti(options);
        }
        return initSingle(options || {});
    }

    return {
        init,
        initMulti,
    };
}());
