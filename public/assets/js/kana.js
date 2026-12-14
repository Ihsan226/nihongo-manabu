(function () {
    const type = window.kanaConfig.type;
    const storageKey = `nihongo-mastered-${type}`;
    let mastered = [];

    try {
        mastered = JSON.parse(localStorage.getItem(storageKey) || '[]');
    } catch (_error) {
        mastered = [];
    }

    const detailLetter = document.getElementById('detailLetter');
    const detailRomaji = document.getElementById('detailRomaji');
    const detailWord = document.getElementById('detailWord');
    const detailMeaning = document.getElementById('detailMeaning');
    const detailMemory = document.getElementById('detailMemory');
    const masteredButton = document.getElementById('masteredButton');
    const masteredCount = document.getElementById('masteredCount');
    let selectedLetter = null;

    function updateProgress() {
        if (masteredCount) {
            masteredCount.textContent = `${mastered.length} / ${document.querySelectorAll('.kana-cell:not(.empty)').length} dikuasai`;
        }
        document.querySelectorAll('.kana-cell:not(.empty)').forEach((cell) => {
            cell.classList.toggle('mastered', mastered.includes(cell.dataset.letter));
        });
    }

    function selectCell(cell) {
        document.querySelectorAll('.kana-cell.selected').forEach((item) => item.classList.remove('selected'));
        cell.classList.add('selected');
        selectedLetter = cell.dataset.letter;
        detailLetter.textContent = cell.dataset.letter;
        detailRomaji.textContent = cell.dataset.romaji;
        detailWord.textContent = cell.dataset.word || '—';
        detailMeaning.textContent = cell.dataset.meaning || '—';
        const exceptions = {
            shi: 'Bunyi khusus untuk bentuk し; dibaca "shi", bukan "si".',
            chi: 'Bunyi khusus untuk bentuk ち; dibaca "chi", bukan "ti".',
            tsu: 'Bunyi khusus untuk bentuk つ; dibaca "tsu", dengan lidah mendekati langit-langit.',
            fu: 'Bunyi khusus untuk bentuk ふ; dibaca di antara "fu" dan "hu".',
        };
        detailMemory.textContent = cell.dataset.memory
            || exceptions[cell.dataset.romaji]
            || `Hafalkan bentuk ${cell.dataset.letter} sambil mengucapkan "${cell.dataset.romaji}" berulang kali.`;
        masteredButton.disabled = false;
        masteredButton.textContent = mastered.includes(selectedLetter) ? 'Batalkan tanda hafal' : 'Tandai sudah hafal';
    }

    document.querySelectorAll('.kana-cell:not(.empty)').forEach((cell) => {
        cell.addEventListener('click', () => selectCell(cell));
    });

    masteredButton?.addEventListener('click', () => {
        if (!selectedLetter) return;
        mastered = mastered.includes(selectedLetter)
            ? mastered.filter((letter) => letter !== selectedLetter)
            : [...mastered, selectedLetter];
        localStorage.setItem(storageKey, JSON.stringify(mastered));
        updateProgress();
        masteredButton.textContent = mastered.includes(selectedLetter) ? 'Batalkan tanda hafal' : 'Tandai sudah hafal';
    });

    updateProgress();
}());
