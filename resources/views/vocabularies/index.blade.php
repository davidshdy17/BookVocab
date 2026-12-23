<x-layouts.archive title="The Grimoire — The Archives" focus-label="THE GRIMOIRE">
    <div class="stone-panel p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
            <div>
                <h1 class="font-cinzel text-2xl sm:text-3xl font-bold tracking-[0.1em] text-[#E5C98B]">
                    THE GRIMOIRE (LEXICON)
                </h1>
                <p class="font-manuscript italic text-base text-[#C8B99E] mt-1">
                    Inspect inscribed words, their meanings, and the tomes from which they were bound.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('backup.download') }}" class="btn-archive">Download Backup</a>
                <a href="{{ route('exports.words.pdf') }}" target="_blank" class="btn-archive">Export PDF</a>
                <button type="button" id="open-add-vocab-btn" class="btn-archive btn-archive-gold">+ Inscribe Word(s)</button>
            </div>
        </div>

        <!-- Search & Filter Bar -->
        <form id="vocab-filter-form" class="stone-panel-inner p-3.5 mb-5 flex flex-wrap items-end gap-3" role="search">
            <div class="flex-1 min-w-[200px]">
                <label for="vocab-search-input" class="archive-label">Seek Word</label>
                <input type="search" id="vocab-search-input" class="archive-input" placeholder="e.g. tenebrous, ephemeral...">
            </div>
            <div class="w-56">
                <label for="vocab-book-filter" class="archive-label">Filter by Source Tome</label>
                <select id="vocab-book-filter" class="archive-input">
                    <option value="">All Tomes</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="btn-archive">Seek</button>
                <button type="button" id="vocab-filter-reset" class="btn-archive">Reset</button>
            </div>
        </form>

        <div id="vocab-error" class="mb-4 p-3 rounded border border-red-500/50 bg-red-950/40 text-red-200 text-sm" hidden></div>
        <div id="vocab-loading" class="stone-panel-inner p-12 text-center font-cinzel text-sm tracking-wider text-[#9E9484]">
            Opening The Grimoire...
        </div>
        <div id="vocab-empty" class="stone-panel-inner p-12 text-center" hidden>
            <p class="font-manuscript italic text-lg text-[#C8B99E]">No inscribed words match your inquiry.</p>
            <button type="button" id="empty-add-vocab-btn" class="btn-archive btn-archive-gold mt-4">Inscribe Your First Word</button>
        </div>

        <!-- Split-Screen Souls-like Inventory -->
        <div id="vocab-split-view" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start" hidden>
            <!-- Left: Inventory List -->
            <div class="lg:col-span-5 space-y-3">
                <div id="vocab-list" class="space-y-2.5"></div>

                <div id="vocab-pagination" class="pt-3 border-t border-[#4A3E28]/60 flex items-center justify-between gap-2" hidden>
                    <span id="vocab-page-info" class="text-xs text-[#9E9484]"></span>
                    <div class="flex items-center gap-2">
                        <button type="button" id="vocab-prev-page" class="btn-archive !py-1 !px-2.5 !text-[10px]">Prev</button>
                        <button type="button" id="vocab-next-page" class="btn-archive !py-1 !px-2.5 !text-[10px]">Next</button>
                    </div>
                </div>
            </div>

            <!-- Right: Selected Item Lore Inspection -->
            <div class="lg:col-span-7 stone-panel-inner p-6 min-h-[380px] flex flex-col justify-between" id="vocab-inspector">
                <div id="inspector-placeholder" class="my-auto text-center py-12">
                    <svg class="w-10 h-10 text-[#4A3E28] mx-auto mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4">
                        <path d="M12 3l8 4v6c0 4.5-3.4 7.7-8 9-4.6-1.3-8-4.5-8-9V7l8-4z"/>
                    </svg>
                    <p class="font-manuscript italic text-[#9E9484]">Select an inscribed word from the left ledger to inspect its lore.</p>
                </div>

                <div id="inspector-content" class="space-y-4" hidden>
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <h2 id="insp-word" class="font-cinzel text-2xl sm:text-3xl font-bold text-[#E5C98B] uppercase tracking-wider"></h2>
                                <span id="insp-pos" class="text-xs font-mono text-[#9E9484] px-2 py-0.5 border border-[#4A3E28] rounded-sm bg-[#0E0D10]"></span>
                            </div>
                            <div class="mt-1.5 text-xs text-[#9E9484]">
                                Source Tome: <a id="insp-book-link" href="#" class="text-[#C8A96E] hover:text-[#E5C98B] underline decoration-[#4A3E28]"></a>
                            </div>
                        </div>

                        <div id="insp-status-badge" class="shrink-0"></div>
                    </div>

                    <div class="gothic-divider">
                        <svg class="w-3.5 h-3.5 text-[#C8A96E]" viewBox="0 0 16 16" fill="currentColor"><path d="M8 0l4 8-4 8-4-8z"/></svg>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <div class="archive-label">Indonesian Meaning</div>
                            <p id="insp-meaning" class="text-base font-medium text-[#F2E6CE]"></p>
                        </div>

                        <div>
                            <div class="archive-label">Lexicon Definition</div>
                            <p id="insp-definition" class="font-manuscript text-lg text-[#EAE0CE]/90 leading-relaxed"></p>
                        </div>

                        <div id="insp-example-wrap" class="parchment-sheet p-4 !text-[#1E1914]" hidden>
                            <div class="font-cinzel text-[10px] uppercase tracking-widest text-[#5C4932] mb-1">Context from the Manuscript</div>
                            <p id="insp-example" class="font-manuscript italic text-base leading-relaxed"></p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-[#4A3E28]/60 flex items-center justify-between gap-3">
                        <span id="insp-updated" class="text-[11px] text-[#9E9484]"></span>
                        <div class="flex items-center gap-2">
                            <button type="button" id="insp-edit-btn" class="btn-archive !py-1.5 !px-3 !text-[10px]">Edit Inscription</button>
                            <button type="button" id="insp-delete-btn" class="btn-archive btn-archive-danger !py-1.5 !px-3 !text-[10px]">Banish</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Vocabulary Modal -->
    <div id="vocab-modal" class="archive-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="vocab-modal-title">
        <div class="stone-panel w-full max-w-lg p-6 max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between gap-4">
                <h2 id="vocab-modal-title" class="font-cinzel text-lg font-bold text-[#E5C98B] uppercase tracking-wider">Inscribe Word</h2>
                <button type="button" id="vocab-modal-close-x" class="text-[#9E9484] hover:text-[#E5C98B] text-xl leading-none px-2">&times;</button>
            </div>
            <div class="gothic-divider">
                <svg class="w-3 h-3 text-[#C8A96E]" viewBox="0 0 16 16" fill="currentColor"><path d="M8 0l4 8-4 8-4-8z"/></svg>
            </div>

            <form id="vocab-form" class="space-y-3" novalidate>
                <div class="p-3 rounded border border-red-500/50 bg-red-950/40 text-red-200 text-xs" data-form-error hidden></div>
                <input type="hidden" id="vocab-id-input">

                <div>
                    <label for="vocab-book-input" class="archive-label">Source Tome *</label>
                    <select id="vocab-book-input" name="book_id" class="archive-input" required>
                        <option value="">Select a tome...</option>
                    </select>
                    <div class="field-error" data-error-for="book_id"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="vocab-word-input" class="archive-label">Word(s) *</label>
                        <textarea id="vocab-word-input" name="word" rows="2" class="archive-input" required placeholder="One word per line or separated by commas"></textarea>
                        <div class="field-error" data-error-for="word"></div>
                    </div>
                    <div>
                        <label for="vocab-pos-input" class="archive-label">Part of Speech</label>
                        <input type="text" id="vocab-pos-input" name="part_of_speech" class="archive-input" placeholder="noun, verb, adj">
                        <div class="field-error" data-error-for="part_of_speech"></div>
                    </div>
                </div>

                <div>
                    <label for="vocab-meaning-input" class="archive-label">Indonesian Meaning *</label>
                    <input type="text" id="vocab-meaning-input" name="meaning" class="archive-input" required>
                    <div class="field-error" data-error-for="meaning"></div>
                </div>

                <div>
                    <label for="vocab-definition-input" class="archive-label">English Definition *</label>
                    <textarea id="vocab-definition-input" name="definition" rows="2" class="archive-input" required></textarea>
                    <div class="field-error" data-error-for="definition"></div>
                </div>

                <div>
                    <label for="vocab-example-input" class="archive-label">Example Sentence (optional)</label>
                    <textarea id="vocab-example-input" name="example_sentence" rows="2" class="archive-input"></textarea>
                    <div class="field-error" data-error-for="example_sentence"></div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#4A3E28]/60">
                    <button type="button" id="vocab-modal-cancel" class="btn-archive">Cancel</button>
                    <button type="submit" id="vocab-form-submit" class="btn-archive btn-archive-gold">Save Inscription</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('js/vocabularies.js') }}"></script>
    @endpush
</x-layouts.archive>
