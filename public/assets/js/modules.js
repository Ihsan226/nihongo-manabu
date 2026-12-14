(function () {
    document.querySelectorAll('.filter-button[data-category]').forEach((button) => {
        button.addEventListener('click', () => {
            const category = button.dataset.category;
            document.querySelectorAll('.filter-button').forEach((item) => item.classList.remove('active'));
            button.classList.add('active');
            document.querySelectorAll('.kanji-card').forEach((card) => {
                card.hidden = category !== 'all' && card.dataset.category !== category;
            });
        });
    });

    const kanjiButton = document.getElementById('kanjiMastered');
    if (kanjiButton) {
        const key = 'nihongo-mastered-kanji';
        let mastered = JSON.parse(localStorage.getItem(key) || '[]');
        const id = String(kanjiButton.dataset.id);
        const render = () => {
            const saved = mastered.includes(id);
            kanjiButton.textContent = saved ? 'Batalkan Tanda Hafal' : 'Tandai Sudah Dikuasai';
        };
        kanjiButton.addEventListener('click', () => {
            mastered = mastered.includes(id) ? mastered.filter((value) => value !== id) : [...mastered, id];
            localStorage.setItem(key, JSON.stringify(mastered));
            render();
        });
        render();
    }

    const vocabKey = 'nihongo-mastered-vocabulary';
    let vocabMastered = JSON.parse(localStorage.getItem(vocabKey) || '[]');
    document.querySelectorAll('.memory-button').forEach((button) => {
        const word = button.dataset.word;
        const render = () => {
            const saved = vocabMastered.includes(word);
            button.classList.toggle('saved', saved);
            button.textContent = saved ? '★' : '☆';
        };
        button.addEventListener('click', () => {
            vocabMastered = vocabMastered.includes(word)
                ? vocabMastered.filter((value) => value !== word)
                : [...vocabMastered, word];
            localStorage.setItem(vocabKey, JSON.stringify(vocabMastered));
            render();
        });
        render();
    });

    const flashcard = document.getElementById('flashcard');
    if (flashcard && Array.isArray(window.vocabCards) && window.vocabCards.length) {
        let index = 0;
        const front = document.getElementById('flashFront');
        const romaji = document.getElementById('flashRomaji');
        const meaning = document.getElementById('flashMeaning');
        const count = document.getElementById('flashCount');

        const render = () => {
            flashcard.classList.remove('flipped');
            const card = window.vocabCards[index];
            front.textContent = card.word;
            romaji.textContent = card.romaji;
            meaning.textContent = card.meaning;
            count.textContent = `${index + 1} / ${window.vocabCards.length}`;
        };
        flashcard.addEventListener('click', () => flashcard.classList.toggle('flipped'));
        document.getElementById('flashPrev').addEventListener('click', () => {
            index = (index - 1 + window.vocabCards.length) % window.vocabCards.length;
            render();
        });
        document.getElementById('flashNext').addEventListener('click', () => {
            index = (index + 1) % window.vocabCards.length;
            render();
        });
        render();
    }
}());
