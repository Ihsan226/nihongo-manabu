window.NihongoDrawingPad = (function () {
    function init(options) {
        const canvas = document.getElementById(options.canvasId);
        if (!canvas) return null;

        const ctx = canvas.getContext('2d');
        const clearBtn = document.getElementById(options.clearBtnId);
        const undoBtn = options.undoBtnId ? document.getElementById(options.undoBtnId) : null;
        const guideBtn = document.getElementById(options.guideBtnId);
        const animateBtn = document.getElementById(options.animateBtnId);
        const guideCharEl = document.getElementById(options.guideCharId);
        const hanziBox = document.getElementById(options.hanziBoxId);
        const isKanji = Boolean(options.isKanji);

        let drawing = false;
        let showGuide = true;
        let currentChar = '';
        let writer = null;
        let historyStack = [];

        function drawGrid() {
            const w = canvas.width;
            const h = canvas.height;
            ctx.save();
            ctx.strokeStyle = '#d5dce3';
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

        function clearCanvas() {
            historyStack = [];
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            drawGrid();
        }

        function saveSnapshot() {
            try {
                historyStack.push(ctx.getImageData(0, 0, canvas.width, canvas.height));
                if (historyStack.length > 25) historyStack.shift();
            } catch (_) {}
        }

        function undoStroke() {
            if (!historyStack.length) {
                clearCanvas();
                return;
            }
            const prev = historyStack.pop();
            if (prev) ctx.putImageData(prev, 0, 0);
        }

        function getPos(e) {
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            return {
                x: (clientX - rect.left) * scaleX,
                y: (clientY - rect.top) * scaleY,
            };
        }

        function startDraw(e) {
            e.preventDefault();
            saveSnapshot();
            drawing = true;
            const pos = getPos(e);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
        }

        function moveDraw(e) {
            if (!drawing) return;
            e.preventDefault();
            const pos = getPos(e);
            ctx.lineWidth = 6;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            ctx.strokeStyle = '#102039';
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
        }

        function endDraw(e) {
            if (!drawing) return;
            e.preventDefault();
            drawing = false;
        }

        canvas.addEventListener('mousedown', startDraw);
        canvas.addEventListener('mousemove', moveDraw);
        window.addEventListener('mouseup', endDraw);
        canvas.addEventListener('touchstart', startDraw, { passive: false });
        canvas.addEventListener('touchmove', moveDraw, { passive: false });
        canvas.addEventListener('touchend', endDraw, { passive: false });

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
                    radicalColor: '#102039',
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

            // Animasi visual guratan untuk Kana (atau fallback jika offline)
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

        clearCanvas();
        return { setCharacter, clearCanvas };
    }

    return { init };
}());
