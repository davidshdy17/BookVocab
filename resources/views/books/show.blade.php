<x-layouts.archive title="The Scriptorium — The Archives" focus-label="THE SCRIPTORIUM">
    <div id="book-detail-root" data-book-id="{{ $bookId }}">
        <div class="flex items-center justify-between gap-3 mb-4">
            <a href="{{ route('dashboard') }}" class="btn-archive !py-1.5 !px-3 !text-[11px]">
                &larr; Return to Grand Shelves
            </a>
            <div class="flex items-center gap-2">
                <button type="button" id="toggle-passage-editor-btn" class="btn-archive !py-1.5 !px-3 !text-[11px]">
                    Paste / Edit Manuscript Text
                </button>
            </div>
        </div>

        <div id="detail-error" class="mb-4 p-3 rounded border border-red-500/50 bg-red-950/40 text-red-200 text-sm" hidden></div>
        <div id="detail-loading" class="stone-panel p-12 text-center font-cinzel text-sm tracking-wider text-[#9E9484]">
            Unfurling the Manuscript...
        </div>

        <div id="detail-content" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start" hidden>
            <!-- LEFT SIDEBAR: LIBRARY ARCHIVE -->
            <aside class="lg:col-span-3 stone-panel p-4 space-y-5" aria-labelledby="library-archive-heading">
                <div class="text-center">
                    <h2 id="library-archive-heading" class="font-cinzel text-sm font-bold tracking-[0.12em] text-[#E5C98B]">
                        LIBRARY ARCHIVE
                    </h2>
                    <div class="gothic-divider !my-2.5">
                        <svg class="w-3 h-3 text-[#C8A96E]" viewBox="0 0 16 16" fill="currentColor"><path d="M8 0l4 8-4 8-4-8z"/></svg>
                    </div>
                </div>

                <!-- Active Tome Summary -->
                <div class="stone-panel-inner p-3 flex gap-3 items-start">
                    <div id="detail-cover-frame" class="tome-cover-frame !w-14 !h-20 shrink-0">
                        <div id="detail-cover-inner" class="tome-cover-inner"></div>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h1 id="detail-title" class="font-cinzel text-xs font-bold text-[#F2E6CE] leading-snug line-clamp-2"></h1>
                        <p id="detail-author" class="text-[11px] text-[#9E9484] truncate mt-0.5"></p>
                        <div class="mt-2">
                            <select id="quick-status-select" class="archive-input !py-1 !px-2 !text-[11px]" aria-label="Update book status">
                                <option value="want_to_read">Want to Read</option>
                                <option value="reading">Reading</option>
                                <option value="completed">Completed</option>
                                <option value="abandoned">Abandoned</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Reading Progress -->
                <div>
                    <div class="flex items-center justify-between text-[11px] mb-1.5">
                        <span class="font-cinzel tracking-wider uppercase text-[#C8A96E]">Reading Progress</span>
                        <span id="detail-progress-text" class="font-semibold text-[#F59E0B]">0%</span>
                    </div>
                    <div class="ember-progress-track">
                        <div id="detail-progress-bar" class="ember-progress-fill" style="width: 0%;"></div>
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-[#9E9484] mt-1.5">
                        <span id="detail-pages-meta">0 pp</span>
                        <span id="detail-activity-text">0 pages read</span>
                    </div>
                </div>

                <!-- Record Reading Session -->
                <div class="pt-3 border-t border-[#4A3E28]/60">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-cinzel text-xs tracking-wider uppercase text-[#E5C98B]">Reading Sessions</span>
                        <button type="button" id="toggle-session-form-btn" class="text-[11px] font-cinzel text-[#C8A96E] hover:text-[#E5C98B]">
                            + Record
                        </button>
                    </div>

                    <form id="reading-log-form" class="stone-panel-inner p-3 space-y-2.5 mb-3" hidden novalidate>
                        <div class="p-2 rounded border border-red-500/50 bg-red-950/40 text-red-200 text-[11px]" data-form-error hidden></div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label for="log-start-input" class="archive-label !text-[10px]">Start Page</label>
                                <input type="number" id="log-start-input" name="started_page" class="archive-input !py-1 !text-xs" min="1" required>
                                <div class="field-error" data-error-for="started_page"></div>
                            </div>
                            <div>
                                <label for="log-end-input" class="archive-label !text-[10px]">End Page</label>
                                <input type="number" id="log-end-input" name="ended_page" class="archive-input !py-1 !text-xs" min="1" required>
                                <div class="field-error" data-error-for="ended_page"></div>
                            </div>
                        </div>
                        <div>
                            <label for="log-date-input" class="archive-label !text-[10px]">Date</label>
                            <input type="date" id="log-date-input" name="reading_date" class="archive-input !py-1 !text-xs" required>
                            <div class="field-error" data-error-for="reading_date"></div>
                        </div>
                        <div>
                            <label for="log-notes-input" class="archive-label !text-[10px]">Notes / Bookmark</label>
                            <textarea id="log-notes-input" name="notes" rows="2" class="archive-input !py-1 !text-xs" placeholder="Chapter or reflection..."></textarea>
                            <div class="field-error" data-error-for="notes"></div>
                        </div>
                        <button type="submit" id="log-submit-btn" class="btn-archive btn-archive-gold w-full !py-1.5 !text-[10px]">
                            Inscribe Session
                        </button>
                    </form>

                    <div id="logs-loading" class="text-xs text-[#9E9484]">Loading sessions...</div>
                    <div id="logs-empty" class="stone-panel-inner p-3 text-center text-xs text-[#9E9484] italic font-manuscript" hidden>
                        No reading sessions recorded yet.
                    </div>
                    <div id="logs-list" class="space-y-2 max-h-64 overflow-y-auto pr-1"></div>
                </div>

                <div class="pt-3 border-t border-[#4A3E28]/60 flex justify-between items-center">
                    <button type="button" id="delete-book-btn" class="btn-archive btn-archive-danger !py-1 !px-2.5 !text-[10px] w-full">
                        Banish Tome
                    </button>
                </div>
            </aside>

            <!-- CENTER COLUMN: THE SCRIPTORIUM (AGED PARCHMENT) -->
            <section class="lg:col-span-6 stone-panel p-4 sm:p-5" aria-labelledby="scriptorium-heading">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h2 id="scriptorium-heading" class="font-cinzel text-sm font-bold tracking-[0.14em] text-[#E5C98B] mx-auto">
                        THE SCRIPTORIUM
                    </h2>
                </div>

                <!-- Optional Passage Editor Drawer -->
                <div id="passage-editor-box" class="stone-panel-inner p-3.5 mb-4 space-y-2.5" hidden>
                    <label for="passage-textarea" class="archive-label">Manuscript Text (Click any word below to look up or inscribe)</label>
                    <textarea id="passage-textarea" rows="5" class="archive-input !text-xs font-manuscript" placeholder="Paste or write a chapter excerpt here to read and click words to inscribe..."></textarea>
                    <div class="flex items-center justify-end gap-2">
                        <button type="button" id="passage-cancel-btn" class="btn-archive !py-1 !px-3 !text-[10px]">Cancel</button>
                        <button type="button" id="passage-save-btn" class="btn-archive btn-archive-gold !py-1 !px-3 !text-[10px]">Update Parchment</button>
                    </div>
                </div>

                <!-- Open Ancient Parchment -->
                <div class="parchment-sheet p-6 sm:p-9 min-h-[480px] flex flex-col justify-between">
                    <!-- Corner SVG Ornaments -->
                    <svg class="w-7 h-7 text-[#8C734B]/60 absolute top-2.5 left-2.5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                        <path d="M2 12V2h10M5 15V5h10"/>
                    </svg>
                    <svg class="w-7 h-7 text-[#8C734B]/60 absolute top-2.5 right-2.5 pointer-events-none rotate-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                        <path d="M2 12V2h10M5 15V5h10"/>
                    </svg>
                    <svg class="w-7 h-7 text-[#8C734B]/60 absolute bottom-2.5 left-2.5 pointer-events-none -rotate-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                        <path d="M2 12V2h10M5 15V5h10"/>
                    </svg>
                    <svg class="w-7 h-7 text-[#8C734B]/60 absolute bottom-2.5 right-2.5 pointer-events-none rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                        <path d="M2 12V2h10M5 15V5h10"/>
                    </svg>

                    <div>
                        <h3 id="parchment-chapter-title" class="font-cinzel text-lg sm:text-xl font-bold text-[#1E1914] text-center tracking-wider mb-5 pb-2 border-b border-[#8C734B]/40">
                            LEAF I: THE UNWRITTEN FOLIO
                        </h3>
                        <div id="parchment-body" class="parchment-text space-y-4"></div>
                    </div>

                    <div class="mt-8 pt-4 border-t border-[#8C734B]/35 flex items-center justify-between text-xs text-[#5C4932]">
                        <span class="italic font-manuscript">Click any word on the parchment to inspect or inscribe it.</span>
                        <span id="leaf-indicator" class="font-cinzel font-semibold">Leaf 1 / 1</span>
                    </div>
                </div>

                <!-- Leaf Pagination -->
                <div class="mt-4 flex items-center justify-between gap-3">
                    <button type="button" id="prev-leaf-btn" class="btn-archive !py-1.5 !px-3.5 !text-[11px]">
                        &larr; Previous Leaf
                    </button>
                    <button type="button" id="next-leaf-btn" class="btn-archive !py-1.5 !px-3.5 !text-[11px]">
                        Next Leaf &rarr;
                    </button>
                </div>
            </section>

            <!-- RIGHT SIDEBAR: THE GRIMOIRE / CODEX -->
            <aside class="lg:col-span-3 stone-panel p-4 space-y-4" aria-labelledby="codex-heading">
                <div class="text-center">
                    <h2 id="codex-heading" class="font-cinzel text-sm font-bold tracking-[0.12em] text-[#E5C98B]">
                        THE GRIMOIRE / CODEX
                    </h2>
                    <div class="gothic-divider !my-2.5">
                        <svg class="w-3 h-3 text-[#C8A96E]" viewBox="0 0 16 16" fill="currentColor"><path d="M8 0l4 8-4 8-4-8z"/></svg>
                    </div>
                </div>

                <div class="flex items-center justify-between text-[11px]">
                    <span class="font-cinzel uppercase tracking-wider text-[#9E9484]">
                        Active Lexicon (<span id="codex-count">0</span> Words)
                    </span>
                    <button type="button" id="toggle-quick-vocab-btn" class="font-cinzel text-[#C8A96E] hover:text-[#E5C98B]">
                        + Inscribe
                    </button>
                </div>

                <!-- Quick Add Word Form -->
                <form id="quick-vocab-form" class="stone-panel-inner p-3 space-y-2.5" hidden novalidate>
                    <div class="p-2 rounded border border-red-500/50 bg-red-950/40 text-red-200 text-[11px]" data-form-error hidden></div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label for="qv-word-input" class="archive-label !text-[10px]">Word *</label>
                            <input type="text" id="qv-word-input" name="word" class="archive-input !py-1 !text-xs" required>
                            <div class="field-error" data-error-for="word"></div>
                        </div>
                        <div>
                            <label for="qv-pos-input" class="archive-label !text-[10px]">Part of Speech</label>
                            <input type="text" id="qv-pos-input" name="part_of_speech" class="archive-input !py-1 !text-xs" placeholder="adj, noun">
                            <div class="field-error" data-error-for="part_of_speech"></div>
                        </div>
                    </div>
                    <div>
                        <label for="qv-meaning-input" class="archive-label !text-[10px]">Indonesian Meaning *</label>
                        <input type="text" id="qv-meaning-input" name="meaning" class="archive-input !py-1 !text-xs" required>
                        <div class="field-error" data-error-for="meaning"></div>
                    </div>
                    <div>
                        <label for="qv-definition-input" class="archive-label !text-[10px]">English Definition *</label>
                        <textarea id="qv-definition-input" name="definition" rows="2" class="archive-input !py-1 !text-xs" required></textarea>
                        <div class="field-error" data-error-for="definition"></div>
                    </div>
                    <div>
                        <label for="qv-example-input" class="archive-label !text-[10px]">Example Sentence</label>
                        <input type="text" id="qv-example-input" name="example_sentence" class="archive-input !py-1 !text-xs">
                        <div class="field-error" data-error-for="example_sentence"></div>
                    </div>
                    <button type="submit" id="qv-submit-btn" class="btn-archive btn-archive-gold w-full !py-1.5 !text-[10px]">
                        Inscribe to Codex
                    </button>
                </form>

                <div id="linked-vocab-loading" class="text-xs text-[#9E9484]">Loading codex...</div>
                <div id="linked-vocab-empty" class="stone-panel-inner p-4 text-center text-xs text-[#9E9484] italic font-manuscript" hidden>
                    No words inscribed from this tome yet. Click any word on the parchment to inscribe it.
                </div>
                <div id="linked-vocab-list" class="space-y-2.5 max-h-[420px] overflow-y-auto pr-1"></div>

                <a href="{{ route('review.index') }}" class="btn-archive btn-archive-ember w-full !py-2.5 !text-xs mt-2">
                    Quick Trial: Flashcards
                </a>
            </aside>
        </div>

        <!-- Floating Souls-like "Item Description" Word Tooltip -->
        <div id="scriptorium-tooltip" class="souls-tooltip fixed z-50 w-80 max-w-[92vw] p-4" hidden>
            <div class="flex items-start justify-between gap-2">
                <div>
                    <div id="tooltip-word" class="font-cinzel text-base font-bold uppercase tracking-wider text-[#E5C98B]"></div>
                    <div id="tooltip-pos" class="text-[11px] text-[#9E9484] font-mono mt-0.5"></div>
                </div>
                <button type="button" id="tooltip-close-btn" class="text-[#9E9484] hover:text-[#EAE0CE] text-lg leading-none px-1">&times;</button>
            </div>

            <div class="gothic-divider !my-2">
                <svg class="w-2.5 h-2.5 text-[#C8A96E]" viewBox="0 0 16 16" fill="currentColor"><path d="M8 0l4 8-4 8-4-8z"/></svg>
            </div>

            <!-- Existing Inscribed View -->
            <div id="tooltip-existing-view" class="space-y-2 text-xs" hidden>
                <p><strong class="text-[#C8A96E]">Meaning:</strong> <span id="tooltip-existing-meaning" class="text-[#EAE0CE]"></span></p>
                <p><strong class="text-[#C8A96E]">Definition:</strong> <span id="tooltip-existing-def" class="text-[#EAE0CE]/90"></span></p>
                <p id="tooltip-existing-example-wrap" class="italic font-manuscript text-[#C8B99E] border-l-2 border-[#4A3E28] pl-2" hidden>
                    "<span id="tooltip-existing-example"></span>"
                </p>
                <div class="pt-2 flex items-center justify-between text-[11px] text-[#9E9484] border-t border-[#4A3E28]/60">
                    <span>Inscribed in Codex</span>
                    <span id="tooltip-existing-status" class="font-cinzel text-[#D95B26]"></span>
                </div>
            </div>

            <!-- Inscribe New Word Form -->
            <form id="tooltip-inscribe-form" class="space-y-2 text-xs" hidden novalidate>
                <div class="p-2 rounded border border-red-500/50 bg-red-950/40 text-red-200 text-[11px]" data-form-error hidden></div>
                <input type="hidden" id="tt-word-input" name="word">
                <input type="hidden" id="tt-example-input" name="example_sentence">
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label for="tt-pos-input" class="archive-label !text-[10px]">Part of Speech</label>
                        <input type="text" id="tt-pos-input" name="part_of_speech" class="archive-input !py-1 !text-xs" placeholder="adj, noun">
                    </div>
                    <div>
                        <label for="tt-meaning-input" class="archive-label !text-[10px]">Meaning *</label>
                        <input type="text" id="tt-meaning-input" name="meaning" class="archive-input !py-1 !text-xs" required placeholder="gelap, suram">
                        <div class="field-error" data-error-for="meaning"></div>
                    </div>
                </div>
                <div>
                    <label for="tt-definition-input" class="archive-label !text-[10px]">Definition *</label>
                    <textarea id="tt-definition-input" name="definition" rows="2" class="archive-input !py-1 !text-xs" required placeholder="Dark, shadowy, or obscure..."></textarea>
                    <div class="field-error" data-error-for="definition"></div>
                </div>
                <button type="submit" id="tt-submit-btn" class="btn-archive btn-archive-gold w-full !py-1.5 !text-[10px]">
                    Inscribe to Grimoire [E]
                </button>
            </form>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('js/book-detail.js') }}"></script>
    @endpush
</x-layouts.archive>
