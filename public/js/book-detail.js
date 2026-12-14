(() => {
    const {
        apiFetch,
        escapeHtml,
        getBookAura,
        getMasteryMeta,
        renderCoverInnerHtml,
        clearFormErrors,
        showFormErrors,
        setButtonPending,
        toast,
        confirmAction,
        formatDate,
        updateStatusBar,
    } = window.BookVocab;

    const root = document.getElementById('book-detail-root');
    if (!root) return;

    const bookId = Number(root.dataset.bookId);
    const loadingEl = document.getElementById('detail-loading');
    const contentEl = document.getElementById('detail-content');
    const errorEl = document.getElementById('detail-error');

    const coverFrameEl = document.getElementById('detail-cover-frame');
    const coverInnerEl = document.getElementById('detail-cover-inner');
    const titleEl = document.getElementById('detail-title');
    const authorEl = document.getElementById('detail-author');
    const pagesMetaEl = document.getElementById('detail-pages-meta');
    const progressTextEl = document.getElementById('detail-progress-text');
    const activityTextEl = document.getElementById('detail-activity-text');
    const progressBarEl = document.getElementById('detail-progress-bar');
    const quickStatusSelect = document.getElementById('quick-status-select');
    const deleteBookBtn = document.getElementById('delete-book-btn');

    const logForm = document.getElementById('reading-log-form');
    const toggleSessionBtn = document.getElementById('toggle-session-form-btn');
    const logStartInput = document.getElementById('log-start-input');
    const logEndInput = document.getElementById('log-end-input');
    const logDateInput = document.getElementById('log-date-input');
    const logNotesInput = document.getElementById('log-notes-input');
    const logSubmitBtn = document.getElementById('log-submit-btn');
    const logsLoadingEl = document.getElementById('logs-loading');
    const logsEmptyEl = document.getElementById('logs-empty');
    const logsListEl = document.getElementById('logs-list');

    const qvForm = document.getElementById('quick-vocab-form');
    const toggleQvBtn = document.getElementById('toggle-quick-vocab-btn');
    const qvWordInput = document.getElementById('qv-word-input');
    const qvPosInput = document.getElementById('qv-pos-input');
    const qvMeaningInput = document.getElementById('qv-meaning-input');
    const qvDefInput = document.getElementById('qv-definition-input');
    const qvExampleInput = document.getElementById('qv-example-input');
    const qvSubmitBtn = document.getElementById('qv-submit-btn');

    const codexCountEl = document.getElementById('codex-count');
    const vocabLoadingEl = document.getElementById('linked-vocab-loading');
    const vocabEmptyEl = document.getElementById('linked-vocab-empty');
    const vocabListEl = document.getElementById('linked-vocab-list');

    const parchmentTitleEl = document.getElementById('parchment-chapter-title');
    const parchmentBodyEl = document.getElementById('parchment-body');
    const leafIndicatorEl = document.getElementById('leaf-indicator');
    const prevLeafBtn = document.getElementById('prev-leaf-btn');
    const nextLeafBtn = document.getElementById('next-leaf-btn');

    const passageToggleBtn = document.getElementById('toggle-passage-editor-btn');
    const passageEditorBox = document.getElementById('passage-editor-box');
    const passageTextarea = document.getElementById('passage-textarea');
    const passageSaveBtn = document.getElementById('passage-save-btn');
    const passageCancelBtn = document.getElementById('passage-cancel-btn');

    const tooltipEl = document.getElementById('scriptorium-tooltip');
    const tooltipWordEl = document.getElementById('tooltip-word');
    const tooltipPosEl = document.getElementById('tooltip-pos');
    const tooltipCloseBtn = document.getElementById('tooltip-close-btn');
    const tooltipExistingView = document.getElementById('tooltip-existing-view');
    const tooltipExistingMeaning = document.getElementById('tooltip-existing-meaning');
    const tooltipExistingDef = document.getElementById('tooltip-existing-def');
    const tooltipExistingExampleWrap = document.getElementById('tooltip-existing-example-wrap');
    const tooltipExistingExample = document.getElementById('tooltip-existing-example');
    const tooltipExistingStatus = document.getElementById('tooltip-existing-status');
    const tooltipInscribeForm = document.getElementById('tooltip-inscribe-form');
    const ttWordInput = document.getElementById('tt-word-input');
    const ttPosInput = document.getElementById('tt-pos-input');
    const ttMeaningInput = document.getElementById('tt-meaning-input');
    const ttDefInput = document.getElementById('tt-definition-input');
    const ttExampleInput = document.getElementById('tt-example-input');
    const ttSubmitBtn = document.getElementById('tt-submit-btn');

    const DEFAULT_EXCERPT = `Stars darklick stone above the citadel, where secrets of ephemeral beauty drift through the tenebrous halls of the grand archives. Those who seek forgotten lore must kindle the ember of curiosity, for every sepulchral corridor holds a whisper of ancient wisdom.\n\nThe keepers of the codex were resolute, though the world outside grew somber and austere. They placed each parchment upon the lectern with meticulous care, preserving esoteric knowledge against the relentless tide of oblivion.\n\nYet even the most arcane scripture yields its meaning to a patient scholar. Click any word upon this leaf to inspect its lore or inscribe it directly into your Grimoire.`;

    let currentBook = null;
    let linkedVocabs = [];
    let vocabByNormalized = new Map();
    let leaves = [];
    let currentLeafIdx = 0;

    if (logDateInput) {
        logDateInput.value = new Date().toISOString().slice(0, 10);
    }

    function getPassageStorageKey() {
        return `archives_scriptorium_passage_${bookId}`;
    }

    function getPassageText() {
        try {
            const saved = localStorage.getItem(getPassageStorageKey());
            if (saved && saved.trim()) return saved;
        } catch (_) {}
        if (currentBook?.description && currentBook.description.trim().length > 40) {
            return currentBook.description;
        }
        return DEFAULT_EXCERPT;
    }

    function buildLeaves(text) {
        const paragraphs = text
            .split(/\n\s*\n/)
            .map((p) => p.trim())
            .filter(Boolean);

        if (!paragraphs.length) return [[DEFAULT_EXCERPT]];

        const chunks = [];
        for (let i = 0; i < paragraphs.length; i += 3) {
            chunks.push(paragraphs.slice(i, i + 3));
        }
        return chunks;
    }

    function renderParchment() {
        const text = getPassageText();
        leaves = buildLeaves(text);
        if (currentLeafIdx >= leaves.length) currentLeafIdx = Math.max(0, leaves.length - 1);

        const paragraphs = leaves[currentLeafIdx] || [];
        parchmentTitleEl.textContent = `LEAF ${currentLeafIdx + 1}: ${currentBook ? currentBook.title.toUpperCase() : 'MANUSCRIPT'}`;
        leafIndicatorEl.textContent = `Leaf ${currentLeafIdx + 1} / ${leaves.length}`;
        prevLeafBtn.disabled = currentLeafIdx <= 0;
        nextLeafBtn.disabled = currentLeafIdx >= leaves.length - 1;

        parchmentBodyEl.innerHTML = paragraphs
            .map((para) => {
                const tokens = para.split(/(\s+)/);
                const htmlTokens = tokens
                    .map((tok) => {
                        if (/^\s+$/.test(tok)) return tok;
                        const match = tok.match(/^([^A-Za-zÀ-ÿ'-]*)([A-Za-zÀ-ÿ'-]+)([^A-Za-zÀ-ÿ'-]*)$/);
                        if (!match) return escapeHtml(tok);
                        const [, lead, core, trail] = match;
                        const norm = core.toLowerCase();
                        const existing = vocabByNormalized.get(norm);
                        let cls = 'scriptorium-word';
                        if (existing) {
                            cls += existing.latest_review?.result === 'known' ? ' is-mastered' : ' is-inscribed';
                        }
                        return `${escapeHtml(lead)}<span class="${cls}" data-word="${escapeHtml(core)}" data-sentence="${escapeHtml(para)}">${escapeHtml(core)}</span>${escapeHtml(trail)}`;
                    })
                    .join('');
                return `<p>${htmlTokens}</p>`;
            })
            .join('');
    }

    function renderBookHeader(book) {
        currentBook = book;
        const prefs = getBookAura(book.id, book.status);
        const coverSrc = prefs.localCover || book.cover_url || '';

        coverFrameEl.className = `tome-cover-frame !w-14 !h-20 shrink-0 aura-${prefs.aura} aura-intensity-${prefs.intensity}`;
        coverInnerEl.innerHTML = renderCoverInnerHtml(coverSrc, book.title);

        titleEl.textContent = book.title;
        authorEl.textContent = book.author;
        pagesMetaEl.textContent = `${book.highest_page_reached || 0} / ${book.total_pages} pp`;
        quickStatusSelect.value = book.status;

        const progress = Number(book.completion_progress || 0);
        progressTextEl.textContent = `${progress}%`;
        progressBarEl.style.width = `${progress}%`;
        activityTextEl.textContent = `${book.total_pages_read || 0} pages read`;

        if (!logStartInput.value) {
            logStartInput.value = String(Math.min(book.total_pages, (book.highest_page_reached || 0) + 1));
        }

        updateStatusBar({ focusLabel: book.title });
        renderParchment();
    }

    function renderLogs(logs) {
        if (!logs.length) {
            logsListEl.innerHTML = '';
            logsEmptyEl.hidden = false;
            return;
        }

        logsEmptyEl.hidden = true;
        logsListEl.innerHTML = logs
            .map((log) => `
                <div class="stone-panel-inner p-2.5 flex items-start justify-between gap-2 text-xs">
                    <div class="min-w-0">
                        <div class="font-semibold text-[#EAE0CE]">pp. ${log.started_page}&ndash;${log.ended_page} <span class="text-[#C8A96E]">(${log.pages_read} pp)</span></div>
                        <div class="text-[10px] text-[#9E9484]">${escapeHtml(formatDate(log.reading_date))}</div>
                        ${log.notes ? `<div class="text-[11px] text-[#C8B99E] mt-1 italic font-manuscript">${escapeHtml(log.notes)}</div>` : ''}
                    </div>
                    <button type="button" class="text-[#9E9484] hover:text-red-400 px-1" data-delete-log="${log.id}" title="Delete session">&times;</button>
                </div>
            `)
            .join('');
    }

    function renderLinkedVocab(items) {
        linkedVocabs = items;
        vocabByNormalized.clear();
        items.forEach((v) => {
            vocabByNormalized.set((v.normalized_word || v.word || '').toLowerCase(), v);
        });

        codexCountEl.textContent = String(items.length);

        if (!items.length) {
            vocabListEl.innerHTML = '';
            vocabEmptyEl.hidden = false;
        } else {
            vocabEmptyEl.hidden = true;
            vocabListEl.innerHTML = items
                .map((v) => {
                    const meta = getMasteryMeta(v);
                    return `
                        <div class="grimoire-item-card" data-vocab-id="${v.id}">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="font-cinzel text-xs font-bold uppercase tracking-wider text-[#F2E6CE]">
                                        ${escapeHtml(v.word)}
                                    </div>
                                    <div class="text-[11px] text-[#C8A96E] mt-0.5">${escapeHtml(v.meaning)}</div>
                                    <div class="text-[11px] text-[#9E9484] mt-0.5 line-clamp-2">${escapeHtml(v.definition)}</div>
                                </div>
                                <div class="flex flex-col items-end shrink-0 ${meta.colorClass}">
                                    ${meta.icon}
                                    <span class="text-[9px] mt-0.5">${meta.label}</span>
                                </div>
                            </div>
                            <div class="mt-2 h-1 w-full bg-[#09080B] rounded-full overflow-hidden border border-[#4A3E28]/40">
                                <div class="h-full bg-gradient-to-r ${meta.barColor}" style="width: ${meta.percent}%"></div>
                            </div>
                        </div>
                    `;
                })
                .join('');
        }

        renderParchment();
    }

    function openWordTooltip(wordEl) {
        const word = wordEl.dataset.word || '';
        const sentence = wordEl.dataset.sentence || '';
        const norm = word.toLowerCase();
        const existing = vocabByNormalized.get(norm);

        tooltipWordEl.textContent = word;
        clearFormErrors(tooltipInscribeForm);

        if (existing) {
            tooltipPosEl.textContent = existing.part_of_speech ? `[${existing.part_of_speech}]` : 'Inscribed Word';
            tooltipExistingMeaning.textContent = existing.meaning;
            tooltipExistingDef.textContent = existing.definition;
            if (existing.example_sentence) {
                tooltipExistingExample.textContent = existing.example_sentence;
                tooltipExistingExampleWrap.hidden = false;
            } else {
                tooltipExistingExampleWrap.hidden = true;
            }
            tooltipExistingStatus.textContent = getMasteryMeta(existing).label;
            tooltipExistingView.hidden = false;
            tooltipInscribeForm.hidden = true;
        } else {
            tooltipPosEl.textContent = 'Uninscribed Word';
            tooltipExistingView.hidden = true;
            tooltipInscribeForm.hidden = false;
            tooltipInscribeForm.reset();
            ttWordInput.value = word;
            ttExampleInput.value = sentence.slice(0, 240);
        }

        tooltipEl.hidden = false;
        const rect = wordEl.getBoundingClientRect();
        const ttWidth = 320;
        const left = Math.min(window.innerWidth - ttWidth - 16, Math.max(16, rect.left));
        const top = Math.min(window.innerHeight - 280, rect.bottom + 8);
        tooltipEl.style.left = `${left}px`;
        tooltipEl.style.top = `${Math.max(70, top)}px`;

        if (!existing) {
            ttMeaningInput.focus();
        }
    }

    function closeWordTooltip() {
        tooltipEl.hidden = true;
    }

    async function loadBook() {
        const res = await apiFetch(`/books/${bookId}`);
        renderBookHeader(res.data);
    }

    async function loadLogs() {
        logsLoadingEl.hidden = false;
        try {
            const res = await apiFetch(`/books/${bookId}/reading-logs?per_page=30`);
            renderLogs(res.data?.items || []);
        } finally {
            logsLoadingEl.hidden = true;
        }
    }

    async function loadLinkedVocab() {
        vocabLoadingEl.hidden = false;
        try {
            const res = await apiFetch(`/vocabularies?book_id=${bookId}&per_page=50`);
            renderLinkedVocab(res.data?.items || []);
        } finally {
            vocabLoadingEl.hidden = true;
        }
    }

    async function init() {
        try {
            await Promise.all([loadBook(), loadLogs(), loadLinkedVocab()]);
            loadingEl.hidden = true;
            contentEl.hidden = false;
        } catch (err) {
            loadingEl.hidden = true;
            errorEl.textContent = err.message || 'Failed to unseal this tome.';
            errorEl.hidden = false;
        }
    }

    parchmentBodyEl?.addEventListener('click', (e) => {
        const wordEl = e.target.closest('.scriptorium-word');
        if (!wordEl) return;
        e.stopPropagation();
        openWordTooltip(wordEl);
    });

    tooltipCloseBtn?.addEventListener('click', closeWordTooltip);
    document.addEventListener('click', (e) => {
        if (!tooltipEl.hidden && !tooltipEl.contains(e.target) && !e.target.closest('.scriptorium-word')) {
            closeWordTooltip();
        }
    });

    tooltipInscribeForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearFormErrors(tooltipInscribeForm);

        const payload = {
            book_id: bookId,
            word: ttWordInput.value.trim(),
            part_of_speech: ttPosInput.value.trim() || null,
            meaning: ttMeaningInput.value.trim(),
            definition: ttDefInput.value.trim(),
            example_sentence: ttExampleInput.value.trim() || null,
        };

        setButtonPending(ttSubmitBtn, true, 'Inscribing...');
        try {
            await apiFetch('/vocabularies', {
                method: 'POST',
                body: JSON.stringify(payload),
            });
            toast(`"${payload.word}" inscribed into The Grimoire!`);
            closeWordTooltip();
            await loadLinkedVocab();
        } catch (err) {
            showFormErrors(tooltipInscribeForm, err);
        } finally {
            setButtonPending(ttSubmitBtn, false);
        }
    });

    quickStatusSelect?.addEventListener('change', async () => {
        if (!currentBook) return;
        const previous = currentBook.status;
        try {
            const res = await apiFetch(`/books/${bookId}`, {
                method: 'PUT',
                body: JSON.stringify({ status: quickStatusSelect.value }),
            });
            renderBookHeader(res.data);
            toast('Tome status updated.');
        } catch (err) {
            quickStatusSelect.value = previous;
            toast(err.message || 'Cannot update status.', 'error');
        }
    });

    deleteBookBtn?.addEventListener('click', async () => {
        const ok = await confirmAction({
            title: 'Banish Tome',
            message: `Banish "${currentBook?.title || 'this tome'}" from The Archives?`,
            confirmText: 'Banish Tome',
        });
        if (!ok) return;

        try {
            await apiFetch(`/books/${bookId}`, { method: 'DELETE' });
            toast('Tome banished.');
            window.location.href = '/books';
        } catch (err) {
            toast(err.message || 'Failed to banish tome.', 'error');
        }
    });

    toggleSessionBtn?.addEventListener('click', () => {
        logForm.hidden = !logForm.hidden;
    });

    toggleQvBtn?.addEventListener('click', () => {
        qvForm.hidden = !qvForm.hidden;
    });

    logForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearFormErrors(logForm);

        const payload = {
            started_page: logStartInput.value ? Number(logStartInput.value) : null,
            ended_page: logEndInput.value ? Number(logEndInput.value) : null,
            reading_date: logDateInput.value,
            notes: logNotesInput.value.trim() || null,
        };

        setButtonPending(logSubmitBtn, true, 'Inscribing...');
        try {
            const res = await apiFetch(`/books/${bookId}/reading-logs`, {
                method: 'POST',
                body: JSON.stringify(payload),
            });
            toast('Reading session inscribed.');
            logNotesInput.value = '';
            logStartInput.value = '';
            logEndInput.value = '';
            if (res.data?.book) renderBookHeader(res.data.book);
            await loadLogs();
        } catch (err) {
            showFormErrors(logForm, err);
        } finally {
            setButtonPending(logSubmitBtn, false);
        }
    });

    logsListEl?.addEventListener('click', async (e) => {
        const btn = e.target.closest('button[data-delete-log]');
        if (!btn) return;
        const ok = await confirmAction({
            title: 'Erase Session',
            message: 'Remove this reading session from the chronicle?',
            confirmText: 'Erase',
        });
        if (!ok) return;

        try {
            await apiFetch(`/reading-logs/${btn.dataset.deleteLog}`, { method: 'DELETE' });
            toast('Session erased.');
            await Promise.all([loadBook(), loadLogs()]);
        } catch (err) {
            toast(err.message || 'Failed to erase session.', 'error');
        }
    });

    qvForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearFormErrors(qvForm);

        const payload = {
            book_id: bookId,
            word: qvWordInput.value.trim(),
            part_of_speech: qvPosInput.value.trim() || null,
            meaning: qvMeaningInput.value.trim(),
            definition: qvDefInput.value.trim(),
            example_sentence: qvExampleInput.value.trim() || null,
        };

        setButtonPending(qvSubmitBtn, true, 'Inscribing...');
        try {
            await apiFetch('/vocabularies', {
                method: 'POST',
                body: JSON.stringify(payload),
            });
            toast('Word inscribed into Codex.');
            qvForm.reset();
            await loadLinkedVocab();
        } catch (err) {
            showFormErrors(qvForm, err);
        } finally {
            setButtonPending(qvSubmitBtn, false);
        }
    });

    prevLeafBtn?.addEventListener('click', () => {
        if (currentLeafIdx > 0) {
            currentLeafIdx -= 1;
            renderParchment();
        }
    });

    nextLeafBtn?.addEventListener('click', () => {
        if (currentLeafIdx < leaves.length - 1) {
            currentLeafIdx += 1;
            renderParchment();
        }
    });

    passageToggleBtn?.addEventListener('click', () => {
        passageEditorBox.hidden = !passageEditorBox.hidden;
        if (!passageEditorBox.hidden) {
            passageTextarea.value = getPassageText();
            passageTextarea.focus();
        }
    });

    passageCancelBtn?.addEventListener('click', () => {
        passageEditorBox.hidden = true;
    });

    passageSaveBtn?.addEventListener('click', () => {
        try {
            localStorage.setItem(getPassageStorageKey(), passageTextarea.value.trim());
        } catch (_) {}
        currentLeafIdx = 0;
        passageEditorBox.hidden = true;
        renderParchment();
        toast('Manuscript parchment updated.');
    });

    init();
})();
