(() => {
    const {
        apiFetch,
        escapeHtml,
        statusBadge,
        getBookAura,
        setBookAura,
        renderCoverInnerHtml,
        clearFormErrors,
        showFormErrors,
        setButtonPending,
        toast,
        confirmAction,
    } = window.BookVocab;

    const state = {
        page: 1,
        search: '',
        status: '',
        booksById: new Map(),
    };

    const gridEl = document.getElementById('books-grid');
    if (!gridEl) return;

    const loadingEl = document.getElementById('books-loading');
    const emptyEl = document.getElementById('books-empty');
    const errorEl = document.getElementById('books-error');
    const paginationEl = document.getElementById('books-pagination');
    const pageInfoEl = document.getElementById('books-page-info');
    const prevBtn = document.getElementById('books-prev-page');
    const nextBtn = document.getElementById('books-next-page');

    const filterForm = document.getElementById('book-filter-form');
    const searchInput = document.getElementById('book-search-input');
    const statusFilter = document.getElementById('book-status-filter');
    const resetBtn = document.getElementById('book-filter-reset');

    const modal = document.getElementById('book-modal');
    const modalTitle = document.getElementById('book-modal-title');
    const bookForm = document.getElementById('book-form');
    const submitBtn = document.getElementById('book-form-submit');

    const idInput = document.getElementById('book-id-input');
    const titleInput = document.getElementById('book-title-input');
    const authorInput = document.getElementById('book-author-input');
    const pagesInput = document.getElementById('book-pages-input');
    const statusInput = document.getElementById('book-status-input');
    const coverInput = document.getElementById('book-cover-input');
    const descInput = document.getElementById('book-description-input');
    const auraInput = document.getElementById('book-aura-input');
    const intensityInput = document.getElementById('book-aura-intensity');
    const localCoverInput = document.getElementById('book-local-cover-data');
    const fileInput = document.getElementById('book-cover-file');

    function syncModalPreview(detail) {
        window.dispatchEvent(new CustomEvent('tome-modal-sync', { detail }));
    }

    function openBookModal(book = null) {
        clearFormErrors(bookForm);
        bookForm.reset();
        if (fileInput) fileInput.value = '';

        if (book) {
            const prefs = getBookAura(book.id, book.status);
            modalTitle.textContent = 'Amend Tome Inscription';
            submitBtn.textContent = 'Save Changes';
            idInput.value = book.id;
            titleInput.value = book.title || '';
            authorInput.value = book.author || '';
            pagesInput.value = book.total_pages || '';
            statusInput.value = book.status || 'want_to_read';
            coverInput.value = book.cover_url || '';
            descInput.value = book.description || '';
            if (auraInput) auraInput.value = prefs.aura;
            if (intensityInput) intensityInput.value = prefs.intensity;

            syncModalPreview({
                title: book.title || 'Untitled Tome',
                coverUrl: book.cover_url || '',
                localCover: prefs.localCover || '',
                aura: prefs.aura,
                intensity: prefs.intensity,
            });
        } else {
            modalTitle.textContent = 'Inscribe New Tome';
            submitBtn.textContent = 'Inscribe Tome';
            idInput.value = '';
            statusInput.value = 'reading';
            if (auraInput) auraInput.value = 'ember';
            if (intensityInput) intensityInput.value = 'medium';

            syncModalPreview({
                title: 'Untitled Tome',
                coverUrl: '',
                localCover: '',
                aura: 'ember',
                intensity: 'medium',
            });
        }

        modal.classList.add('open');
        titleInput.focus();
    }

    function closeBookModal() {
        modal.classList.remove('open');
    }

    function renderBooks(books) {
        state.booksById.clear();

        if (!books.length) {
            gridEl.hidden = true;
            emptyEl.hidden = false;
            return;
        }

        emptyEl.hidden = true;
        gridEl.hidden = false;

        gridEl.innerHTML = books
            .map((book) => {
                state.booksById.set(book.id, book);
                const prefs = getBookAura(book.id, book.status);
                const coverSrc = prefs.localCover || book.cover_url || '';
                const progress = Number(book.completion_progress || 0);
                const vocabCount = Number(book.vocabularies_count || 0);
                const highestPage = Number(book.highest_page_reached || 0);
                const totalPages = Number(book.total_pages || 0);

                return `
                    <article class="tome-card flex gap-4 items-stretch" data-book-id="${book.id}">
                        <a href="/books/${book.id}" class="tome-cover-frame aura-${escapeHtml(prefs.aura)} aura-intensity-${escapeHtml(prefs.intensity)} block" aria-label="Open ${escapeHtml(book.title)}">
                            <div class="tome-cover-inner">
                                ${renderCoverInnerHtml(coverSrc, book.title)}
                            </div>
                        </a>

                        <div class="flex-1 min-w-0 flex flex-col justify-between">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <a href="/books/${book.id}" class="font-cinzel text-sm font-bold text-[#F2E6CE] hover:text-[#E5C98B] transition line-clamp-2 leading-snug">
                                        ${escapeHtml(book.title)}
                                    </a>
                                </div>
                                <p class="text-xs text-[#9E9484] mt-0.5 truncate">${escapeHtml(book.author)}</p>

                                <div class="mt-2 flex flex-wrap items-center gap-2">
                                    ${statusBadge(book.status)}
                                    <span class="text-[11px] text-[#C8B99E]">${progress}% Complete</span>
                                </div>

                                <div class="mt-2 ember-progress-track !h-1.5">
                                    <div class="ember-progress-fill" style="width: ${progress}%;"></div>
                                </div>

                                <div class="mt-1.5 flex items-center justify-between text-[11px] text-[#9E9484]">
                                    <span>${vocabCount} Words Inscribed</span>
                                    <span>${highestPage} / ${totalPages} pp</span>
                                </div>
                            </div>

                            <div class="mt-3 flex items-center justify-between gap-2">
                                <a href="/books/${book.id}" class="btn-archive btn-archive-gold !py-1.5 !px-3 !text-[10px]">
                                    Resume Scriptorium
                                </a>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" class="btn-archive !py-1 !px-2 !text-[10px]" data-action="edit" data-id="${book.id}" title="Edit Tome">
                                        Edit
                                    </button>
                                    <button type="button" class="btn-archive btn-archive-danger !py-1 !px-2 !text-[10px]" data-action="delete" data-id="${book.id}" title="Banish Tome">
                                        &times;
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>
                `;
            })
            .join('');
    }

    async function loadBooks() {
        loadingEl.hidden = false;
        gridEl.hidden = true;
        emptyEl.hidden = true;
        errorEl.hidden = true;
        paginationEl.hidden = true;

        try {
            const params = new URLSearchParams({
                page: String(state.page),
                per_page: '8',
            });
            if (state.search) params.set('search', state.search);
            if (state.status) params.set('status', state.status);

            const res = await apiFetch(`/books?${params.toString()}`);
            const books = res.data?.items || [];
            const meta = res.data?.meta || {};

            renderBooks(books);

            if (meta.last_page > 1) {
                paginationEl.hidden = false;
                pageInfoEl.textContent = `Leaf ${meta.current_page} of ${meta.last_page} (${meta.total} tomes)`;
                prevBtn.disabled = meta.current_page <= 1;
                nextBtn.disabled = meta.current_page >= meta.last_page;
            }
        } catch (err) {
            errorEl.textContent = err.message || 'Failed to unseal the Grand Shelves.';
            errorEl.hidden = false;
        } finally {
            loadingEl.hidden = true;
        }
    }

    bookForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearFormErrors(bookForm);

        const id = idInput.value.trim();
        const isEdit = Boolean(id);
        const payload = {
            title: titleInput.value.trim(),
            author: authorInput.value.trim(),
            total_pages: pagesInput.value ? Number(pagesInput.value) : null,
            status: statusInput.value,
            cover_url: coverInput.value.trim() || null,
            description: descInput.value.trim() || null,
        };

        setButtonPending(submitBtn, true, isEdit ? 'Amending...' : 'Inscribing...');
        try {
            const res = await apiFetch(isEdit ? `/books/${id}` : '/books', {
                method: isEdit ? 'PUT' : 'POST',
                body: JSON.stringify(payload),
            });

            const savedBook = res?.data;
            if (savedBook?.id) {
                setBookAura(savedBook.id, {
                    aura: auraInput?.value || 'ember',
                    intensity: intensityInput?.value || 'medium',
                    localCover: localCoverInput?.value || null,
                });
            }

            toast(res.message || (isEdit ? 'Tome amended.' : 'New tome inscribed!'));
            closeBookModal();
            if (!isEdit) state.page = 1;
            await loadBooks();
        } catch (err) {
            showFormErrors(bookForm, err);
        } finally {
            setButtonPending(submitBtn, false);
        }
    });

    gridEl.addEventListener('click', async (e) => {
        const btn = e.target.closest('button[data-action]');
        if (!btn) return;
        const id = Number(btn.dataset.id);
        const book = state.booksById.get(id);
        if (!book) return;

        if (btn.dataset.action === 'edit') {
            openBookModal(book);
        } else if (btn.dataset.action === 'delete') {
            const ok = await confirmAction({
                title: 'Banish Tome',
                message: `Banish "${book.title}" from The Archives? All linked reading logs and inscribed vocabulary will be lost.`,
                confirmText: 'Banish Tome',
            });
            if (!ok) return;

            try {
                await apiFetch(`/books/${id}`, { method: 'DELETE' });
                toast('Tome banished from The Archives.');
                await loadBooks();
            } catch (err) {
                toast(err.message || 'Failed to banish tome.', 'error');
            }
        }
    });

    filterForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        state.search = searchInput.value.trim();
        state.status = statusFilter.value;
        state.page = 1;
        loadBooks();
    });

    resetBtn?.addEventListener('click', () => {
        searchInput.value = '';
        statusFilter.value = '';
        state.search = '';
        state.status = '';
        state.page = 1;
        loadBooks();
    });

    prevBtn?.addEventListener('click', () => {
        if (state.page > 1) {
            state.page -= 1;
            loadBooks();
        }
    });

    nextBtn?.addEventListener('click', () => {
        state.page += 1;
        loadBooks();
    });

    document.getElementById('open-add-book-btn')?.addEventListener('click', () => openBookModal(null));
    document.getElementById('empty-add-book-btn')?.addEventListener('click', () => openBookModal(null));
    document.getElementById('book-modal-cancel')?.addEventListener('click', closeBookModal);
    document.getElementById('book-modal-close-x')?.addEventListener('click', closeBookModal);
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) closeBookModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal?.classList.contains('open')) {
            closeBookModal();
        }
    });

    loadBooks();
})();
