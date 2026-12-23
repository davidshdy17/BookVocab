(() => {
    const {
        apiFetch,
        escapeHtml,
        getMasteryMeta,
        clearFormErrors,
        showFormErrors,
        setButtonPending,
        toast,
        confirmAction,
        formatDate,
    } = window.BookVocab;

    const listEl = document.getElementById('vocab-list');
    if (!listEl) return;

    const splitViewEl = document.getElementById('vocab-split-view');
    const loadingEl = document.getElementById('vocab-loading');
    const emptyEl = document.getElementById('vocab-empty');
    const errorEl = document.getElementById('vocab-error');
    const paginationEl = document.getElementById('vocab-pagination');
    const pageInfoEl = document.getElementById('vocab-page-info');
    const prevBtn = document.getElementById('vocab-prev-page');
    const nextBtn = document.getElementById('vocab-next-page');

    const filterForm = document.getElementById('vocab-filter-form');
    const searchInput = document.getElementById('vocab-search-input');
    const bookFilter = document.getElementById('vocab-book-filter');
    const resetBtn = document.getElementById('vocab-filter-reset');

    const inspPlaceholder = document.getElementById('inspector-placeholder');
    const inspContent = document.getElementById('inspector-content');
    const inspWord = document.getElementById('insp-word');
    const inspPos = document.getElementById('insp-pos');
    const inspBookLink = document.getElementById('insp-book-link');
    const inspStatusBadge = document.getElementById('insp-status-badge');
    const inspMeaning = document.getElementById('insp-meaning');
    const inspDef = document.getElementById('insp-definition');
    const inspExampleWrap = document.getElementById('insp-example-wrap');
    const inspExample = document.getElementById('insp-example');
    const inspUpdated = document.getElementById('insp-updated');
    const inspEditBtn = document.getElementById('insp-edit-btn');
    const inspDeleteBtn = document.getElementById('insp-delete-btn');

    const modal = document.getElementById('vocab-modal');
    const modalTitle = document.getElementById('vocab-modal-title');
    const vocabForm = document.getElementById('vocab-form');
    const submitBtn = document.getElementById('vocab-form-submit');
    const idInput = document.getElementById('vocab-id-input');
    const bookInput = document.getElementById('vocab-book-input');
    const wordInput = document.getElementById('vocab-word-input');
    const posInput = document.getElementById('vocab-pos-input');
    const meaningInput = document.getElementById('vocab-meaning-input');
    const defInput = document.getElementById('vocab-definition-input');
    const exampleInput = document.getElementById('vocab-example-input');

    const urlParams = new URLSearchParams(window.location.search);
    const state = {
        page: 1,
        search: urlParams.get('search') || '',
        bookId: urlParams.get('book_id') || '',
        selectedId: null,
        itemsById: new Map(),
        books: [],
    };

    if (searchInput && state.search) {
        searchInput.value = state.search;
    }

    function populateBookSelects() {
        const filterOptions = ['<option value="">All Tomes</option>'];
        const formOptions = ['<option value="">Select a tome...</option>'];

        state.books.forEach((b) => {
            const label = `${escapeHtml(b.title)} — ${escapeHtml(b.author)}`;
            filterOptions.push(`<option value="${b.id}">${label}</option>`);
            formOptions.push(`<option value="${b.id}">${label}</option>`);
        });

        bookFilter.innerHTML = filterOptions.join('');
        bookInput.innerHTML = formOptions.join('');
        if (state.bookId) bookFilter.value = state.bookId;
    }

    function selectItem(id) {
        const item = state.itemsById.get(Number(id));
        if (!item) return;

        state.selectedId = item.id;
        listEl.querySelectorAll('.grimoire-item-card').forEach((el) => {
            el.classList.toggle('active', Number(el.dataset.vocabId) === item.id);
        });

        const meta = getMasteryMeta(item);
        inspPlaceholder.hidden = true;
        inspContent.hidden = false;

        inspWord.textContent = item.word;
        inspPos.textContent = item.part_of_speech || 'lexicon';
        inspBookLink.textContent = item.book?.title || `Tome #${item.book_id}`;
        inspBookLink.href = `/books/${item.book_id}`;
        inspStatusBadge.innerHTML = `
            <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-sm border border-[#4A3E28] bg-[#0E0D10] ${meta.colorClass}">
                ${meta.icon}
                <span class="font-cinzel text-[11px] font-semibold uppercase">${meta.label}</span>
            </div>
        `;
        inspMeaning.textContent = item.meaning;
        inspDef.textContent = item.definition;

        if (item.example_sentence) {
            inspExample.textContent = `"${item.example_sentence}"`;
            inspExampleWrap.hidden = false;
        } else {
            inspExampleWrap.hidden = true;
        }

        inspUpdated.textContent = `Last inscribed ${formatDate(item.updated_at)}`;
    }

    function renderList(items) {
        state.itemsById.clear();

        if (!items.length) {
            splitViewEl.hidden = true;
            emptyEl.hidden = false;
            return;
        }

        emptyEl.hidden = true;
        splitViewEl.hidden = false;

        listEl.innerHTML = items
            .map((v) => {
                state.itemsById.set(v.id, v);
                const meta = getMasteryMeta(v);
                return `
                    <button type="button" class="grimoire-item-card w-full text-left block" data-vocab-id="${v.id}">
                        <div class="flex items-start justify-between gap-2.5">
                            <div class="min-w-0">
                                <div class="flex items-baseline gap-2 flex-wrap">
                                    <span class="font-cinzel text-xs sm:text-sm font-bold uppercase tracking-wider text-[#F2E6CE]">${escapeHtml(v.word)}</span>
                                    ${v.part_of_speech ? `<span class="text-[10px] font-mono text-[#9E9484]">[${escapeHtml(v.part_of_speech)}]</span>` : ''}
                                </div>
                                <div class="text-xs text-[#C8A96E] truncate mt-0.5">${escapeHtml(v.meaning)}</div>
                            </div>
                            <div class="flex items-center gap-1 shrink-0 ${meta.colorClass}">
                                ${meta.icon}
                                <span class="text-[10px]">${meta.label}</span>
                            </div>
                        </div>
                        <div class="mt-2 h-1 w-full bg-[#09080B] rounded-full overflow-hidden border border-[#4A3E28]/40">
                            <div class="h-full bg-gradient-to-r ${meta.barColor}" style="width: ${meta.percent}%"></div>
                        </div>
                    </button>
                `;
            })
            .join('');

        const nextSelection = state.itemsById.has(state.selectedId) ? state.selectedId : items[0].id;
        selectItem(nextSelection);
    }

    async function loadVocabularies() {
        loadingEl.hidden = false;
        splitViewEl.hidden = true;
        emptyEl.hidden = true;
        errorEl.hidden = true;
        paginationEl.hidden = true;

        try {
            const params = new URLSearchParams({
                page: String(state.page),
                per_page: '12',
            });
            if (state.search) params.set('search', state.search);
            if (state.bookId) params.set('book_id', state.bookId);

            const res = await apiFetch(`/vocabularies?${params.toString()}`);
            const items = res.data?.items || [];
            const meta = res.data?.meta || {};

            renderList(items);

            if (meta.last_page > 1) {
                paginationEl.hidden = false;
                pageInfoEl.textContent = `Leaf ${meta.current_page} of ${meta.last_page} (${meta.total})`;
                prevBtn.disabled = meta.current_page <= 1;
                nextBtn.disabled = meta.current_page >= meta.last_page;
            }
        } catch (err) {
            errorEl.textContent = err.message || 'Failed to open The Grimoire.';
            errorEl.hidden = false;
        } finally {
            loadingEl.hidden = true;
        }
    }

    function openModal(item = null) {
        clearFormErrors(vocabForm);
        vocabForm.reset();

        if (item) {
            modalTitle.textContent = 'Amend Inscription';
            submitBtn.textContent = 'Save Changes';
            idInput.value = item.id;
            bookInput.value = String(item.book_id);
            wordInput.value = item.word || '';
            posInput.value = item.part_of_speech || '';
            meaningInput.value = item.meaning || '';
            defInput.value = item.definition || '';
            exampleInput.value = item.example_sentence || '';
        } else {
            modalTitle.textContent = 'Inscribe Word';
            submitBtn.textContent = 'Save Inscription';
            idInput.value = '';
            if (state.bookId) bookInput.value = state.bookId;
        }

        modal.classList.add('open');
        wordInput.focus();
    }

    function closeModal() {
        modal.classList.remove('open');
    }

    listEl.addEventListener('click', (e) => {
        const card = e.target.closest('[data-vocab-id]');
        if (!card) return;
        selectItem(Number(card.dataset.vocabId));
    });

    inspEditBtn?.addEventListener('click', () => {
        const item = state.itemsById.get(state.selectedId);
        if (item) openModal(item);
    });

    inspDeleteBtn?.addEventListener('click', async () => {
        const item = state.itemsById.get(state.selectedId);
        if (!item) return;

        const ok = await confirmAction({
            title: 'Banish Inscription',
            message: `Remove "${item.word}" from The Grimoire?`,
            confirmText: 'Banish',
        });
        if (!ok) return;

        try {
            await apiFetch(`/vocabularies/${item.id}`, { method: 'DELETE' });
            toast('Inscription banished.');
            state.selectedId = null;
            await loadVocabularies();
        } catch (err) {
            toast(err.message || 'Failed to banish inscription.', 'error');
        }
    });

    vocabForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearFormErrors(vocabForm);

        const id = idInput.value.trim();
        const isEdit = Boolean(id);
        const payload = {
            book_id: bookInput.value ? Number(bookInput.value) : null,
            word: wordInput.value.trim(),
            part_of_speech: posInput.value.trim() || null,
            meaning: meaningInput.value.trim(),
            definition: defInput.value.trim(),
            example_sentence: exampleInput.value.trim() || null,
        };

        const words = wordInput.value.split(/[\n,;]+/).map((word) => word.trim()).filter(Boolean);
        const endpoint = isEdit ? `/vocabularies/${id}` : (words.length > 1 ? '/vocabularies/bulk' : '/vocabularies');
        const requestPayload = !isEdit && words.length > 1
            ? { ...payload, words }
            : payload;

        setButtonPending(submitBtn, true, isEdit ? 'Amending...' : 'Inscribing...');
        try {
            const res = await apiFetch(endpoint, {
                method: isEdit ? 'PUT' : 'POST',
                body: JSON.stringify(requestPayload),
            });
            toast(isEdit ? 'Inscription amended.' : (words.length > 1 ? `${res.data?.created_count || words.length} words inscribed.` : 'Word inscribed to Grimoire!'));
            closeModal();
            if (res.data?.id) state.selectedId = res.data.id;
            await loadVocabularies();
        } catch (err) {
            showFormErrors(vocabForm, err);
        } finally {
            setButtonPending(submitBtn, false);
        }
    });

    filterForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        state.search = searchInput.value.trim();
        state.bookId = bookFilter.value;
        state.page = 1;
        loadVocabularies();
    });

    resetBtn?.addEventListener('click', () => {
        searchInput.value = '';
        bookFilter.value = '';
        state.search = '';
        state.bookId = '';
        state.page = 1;
        loadVocabularies();
    });

    prevBtn?.addEventListener('click', () => {
        if (state.page > 1) {
            state.page -= 1;
            loadVocabularies();
        }
    });

    nextBtn?.addEventListener('click', () => {
        state.page += 1;
        loadVocabularies();
    });

    document.getElementById('open-add-vocab-btn')?.addEventListener('click', () => openModal(null));
    document.getElementById('empty-add-vocab-btn')?.addEventListener('click', () => openModal(null));
    document.getElementById('vocab-modal-cancel')?.addEventListener('click', closeModal);
    document.getElementById('vocab-modal-close-x')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal?.classList.contains('open')) closeModal();
    });

    async function init() {
        try {
            const booksRes = await apiFetch('/books?per_page=50');
            state.books = booksRes.data?.items || [];
            populateBookSelects();
        } catch (_) {}
        await loadVocabularies();
    }

    init();
})();
