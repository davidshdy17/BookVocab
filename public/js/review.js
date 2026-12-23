(() => {
    const { apiFetch, setButtonPending, toast, spawnEmberBurst } = window.BookVocab;

    const cardWrap = document.getElementById('review-card-wrap');
    if (!cardWrap) return;

    const cardInner = document.getElementById('tarot-card-inner');
    const loadingEl = document.getElementById('review-loading');
    const emptyEl = document.getElementById('review-empty');
    const errorEl = document.getElementById('review-error');

    const statTotalEl = document.getElementById('review-stat-total');
    const statKnownEl = document.getElementById('review-stat-known');
    const statPracticeEl = document.getElementById('review-stat-practice');

    const sourceBookEl = document.getElementById('review-source-book');
    const wordEl = document.getElementById('review-word');
    const wordBackEl = document.getElementById('review-word-back');
    const posEl = document.getElementById('review-pos');
    const revealBtn = document.getElementById('reveal-btn');
    const flipBackBtn = document.getElementById('flip-back-btn');

    const meaningEl = document.getElementById('review-meaning');
    const defEl = document.getElementById('review-definition');
    const exampleWrapEl = document.getElementById('review-example-wrap');
    const exampleEl = document.getElementById('review-example');

    const knownBtn = document.getElementById('mark-known-btn');
    const practiceBtn = document.getElementById('mark-practice-btn');
    const skipBtn = document.getElementById('skip-word-btn');
    const resetBtn = document.getElementById('review-reset-btn');
    const emptyMessageEl = document.getElementById('review-empty-message');

    let currentVocab = null;

    function updateStats(stats) {
        if (!stats) return;
        statTotalEl.textContent = `${stats.total_vocabularies || 0} Words`;
        statKnownEl.textContent = `${stats.known_count || 0} Kindled`;
        statPracticeEl.textContent = `${stats.need_practice_count || 0} Fading`;
    }

    function renderCard(vocab) {
        currentVocab = vocab;
        cardInner.classList.remove('is-flipped');

        sourceBookEl.textContent = vocab.book?.title || `Tome #${vocab.book_id}`;
        wordEl.textContent = vocab.word;
        wordBackEl.textContent = vocab.word;
        posEl.textContent = vocab.part_of_speech ? `[${vocab.part_of_speech}]` : '';
        meaningEl.textContent = vocab.meaning;
        defEl.textContent = vocab.definition;

        if (vocab.example_sentence) {
            exampleEl.textContent = `"${vocab.example_sentence}"`;
            exampleWrapEl.hidden = false;
        } else {
            exampleWrapEl.hidden = true;
        }
    }

    async function loadNextWord() {
        loadingEl.hidden = false;
        cardWrap.hidden = true;
        emptyEl.hidden = true;
        errorEl.hidden = true;

        try {
            const exclude = currentVocab?.id ? `?exclude_id=${currentVocab.id}` : '';
            const res = await apiFetch(`/review/random${exclude}`);
            const data = res.data || {};
            updateStats(data.stats);

            if (!data.vocabulary) {
                emptyMessageEl.textContent = data.stats?.total_vocabularies
                    ? 'You remembered every word. Reset the game to begin again.'
                    : 'Your Grimoire holds no inscribed words to test yet.';
                emptyEl.hidden = false;
                return;
            }

            renderCard(data.vocabulary);
            cardWrap.hidden = false;
        } catch (err) {
            errorEl.textContent = err.message || 'Failed to draw a trial card.';
            errorEl.hidden = false;
        } finally {
            loadingEl.hidden = true;
        }
    }

    async function submitResult(result, button) {
        if (!currentVocab) return;

        if (result === 'known') {
            spawnEmberBurst(button);
        }

        setButtonPending(button, true, 'Recording...');
        knownBtn.disabled = true;
        practiceBtn.disabled = true;
        skipBtn.disabled = true;

        try {
            const res = await apiFetch(`/review/${currentVocab.id}/result`, {
                method: 'POST',
                body: JSON.stringify({ result }),
            });
            updateStats(res.data?.stats);
            toast(result === 'known' ? 'Ember kindled! Word remembered.' : 'Marked for further study.');
            await loadNextWord();
        } catch (err) {
            toast(err.message || 'Failed to record trial result.', 'error');
        } finally {
            setButtonPending(button, false);
            knownBtn.disabled = false;
            practiceBtn.disabled = false;
            skipBtn.disabled = false;
        }
    }

    revealBtn?.addEventListener('click', () => {
        cardInner.classList.add('is-flipped');
    });

    flipBackBtn?.addEventListener('click', () => {
        cardInner.classList.remove('is-flipped');
    });

    knownBtn?.addEventListener('click', () => submitResult('known', knownBtn));
    practiceBtn?.addEventListener('click', () => submitResult('need_practice', practiceBtn));
    skipBtn?.addEventListener('click', () => loadNextWord());

    resetBtn?.addEventListener('click', async () => {
        if (!window.confirm('Reset all memory trial results and start a new game? Your words will stay saved.')) return;
        resetBtn.disabled = true;
        try {
            await apiFetch('/review/reset', { method: 'POST' });
            currentVocab = null;
            await loadNextWord();
        } catch (err) {
            toast(err.message || 'Could not reset the memory trial.', 'error');
        } finally {
            resetBtn.disabled = false;
        }
    });

    loadNextWord();
})();
