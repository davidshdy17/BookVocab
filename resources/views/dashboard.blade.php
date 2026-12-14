<x-layouts.archive title="The Grand Shelves — The Archives" focus-label="THE GRAND SHELVES">
    <!-- Hero Banner -->
    <section class="stone-panel p-5 sm:p-7 mb-6 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_75%_25%,rgba(217,91,38,0.14),transparent_55%)] pointer-events-none"></div>
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div>
                <h1 class="font-cinzel text-2xl sm:text-3xl lg:text-4xl font-bold tracking-[0.1em] text-[#E5C98B] drop-shadow-[0_2px_12px_rgba(200,169,110,0.25)]">
                    THE GRAND ARCHIVES
                </h1>
                <p class="font-manuscript italic text-base sm:text-lg text-[#C8B99E] mt-1">
                    Seek the lost words, kindle the forgotten lore.
                </p>
            </div>

            <div class="stone-panel-inner p-4 min-w-[280px] sm:min-w-[360px]">
                <div class="flex items-center justify-between gap-3 mb-2">
                    <span class="font-cinzel text-xs tracking-[0.12em] uppercase text-[#C8A96E]">Total Progress</span>
                    <span class="font-cinzel text-xs font-bold tracking-wider text-[#F59E0B]" id="hero-progress-label">0% KINDLED</span>
                </div>
                <div class="ember-progress-track">
                    <div id="hero-progress-bar" class="ember-progress-fill" style="width: 0%;"></div>
                </div>
                <div class="mt-2.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-[#9E9484]">
                    <span><strong id="hero-words-count" class="text-[#EAE0CE]">0</strong> Words Inscribed</span>
                    <span class="text-[#4A3E28]">&bull;</span>
                    <span><strong id="hero-books-count" class="text-[#EAE0CE]">0</strong> Tomes Explored</span>
                    <span class="text-[#4A3E28]">&bull;</span>
                    <span id="hero-rank-text" class="text-[#E5C98B]">Level 1 Soul Keeper</span>
                </div>
            </div>
        </div>
    </section>

    <div id="dashboard-error" class="mb-4 p-3 rounded border border-red-500/50 bg-red-950/40 text-red-200 text-sm" hidden></div>

    <!-- Main 2-Column Workspace -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left: Forbidden Tomes & Chronicles -->
        <section class="lg:col-span-8 stone-panel p-5" aria-labelledby="shelves-heading">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-[#C8A96E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                    </svg>
                    <h2 id="shelves-heading" class="font-cinzel text-base sm:text-lg font-bold tracking-[0.1em] text-[#E5C98B]">
                        FORBIDDEN TOMES &amp; CHRONICLES
                    </h2>
                </div>
                <button type="button" id="open-add-book-btn" class="btn-archive btn-archive-gold">
                    + Inscribe New Tome
                </button>
            </div>

            <!-- Filter Toolbar -->
            <form id="book-filter-form" class="stone-panel-inner p-3 mb-5 flex flex-wrap items-end gap-3" role="search">
                <div class="flex-1 min-w-[180px]">
                    <label for="book-search-input" class="archive-label">Search Tomes</label>
                    <input type="search" id="book-search-input" class="archive-input !py-1.5" placeholder="Title or scribe...">
                </div>
                <div class="w-44">
                    <label for="book-status-filter" class="archive-label">Status</label>
                    <select id="book-status-filter" class="archive-input !py-1.5">
                        <option value="">All Statuses</option>
                        <option value="reading">Reading</option>
                        <option value="want_to_read">Want to Read</option>
                        <option value="completed">Completed</option>
                        <option value="abandoned">Abandoned</option>
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn-archive !py-1.5">Filter</button>
                    <button type="button" id="book-filter-reset" class="btn-archive !py-1.5">Reset</button>
                </div>
            </form>

            <div id="books-error" class="mb-4 p-3 rounded border border-red-500/50 bg-red-950/40 text-red-200 text-sm" hidden></div>
            <div id="books-loading" class="stone-panel-inner p-10 text-center text-sm text-[#9E9484] font-cinzel tracking-wider">
                Unsealing the Grand Shelves...
            </div>
            <div id="books-empty" class="stone-panel-inner p-10 text-center" hidden>
                <p class="font-manuscript italic text-lg text-[#C8B99E]">The shelves stand bare. No tomes match your inquiry.</p>
                <button type="button" id="empty-add-book-btn" class="btn-archive btn-archive-gold mt-4">Inscribe Your First Tome</button>
            </div>

            <div id="books-grid" class="grid grid-cols-1 md:grid-cols-2 gap-4" hidden></div>

            <div id="books-pagination" class="mt-5 pt-4 border-t border-[#4A3E28]/60 flex items-center justify-between gap-3" hidden>
                <span id="books-page-info" class="text-xs text-[#9E9484]"></span>
                <div class="flex items-center gap-2">
                    <button type="button" id="books-prev-page" class="btn-archive !py-1.5 !px-3 !text-[10px]">Previous</button>
                    <button type="button" id="books-next-page" class="btn-archive !py-1.5 !px-3 !text-[10px]">Next</button>
                </div>
            </div>
        </section>

        <!-- Right: The Daily Grimoire & Trials -->
        <aside class="lg:col-span-4 stone-panel p-5 space-y-5" aria-labelledby="daily-trials-heading">
            <div>
                <h2 id="daily-trials-heading" class="font-cinzel text-base font-bold tracking-[0.1em] text-[#E5C98B] text-center">
                    THE DAILY GRIMOIRE &amp; TRIALS
                </h2>
                <div class="gothic-divider !my-3">
                    <svg class="w-3 h-3 text-[#C8A96E]" viewBox="0 0 16 16" fill="currentColor"><path d="M8 0l4 8-4 8-4-8z"/></svg>
                </div>

                <!-- Daily Trials Launch Card -->
                <div class="text-[11px] font-cinzel tracking-wider uppercase text-[#9E9484] mb-2">Daily Trials of Memory</div>
                <a href="{{ route('review.index') }}" class="block stone-panel-inner p-4 border-[#D95B26]/50 hover:border-[#D95B26] transition group">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-14 rounded-sm border border-[#D95B26]/70 bg-gradient-to-b from-[#451D0D] to-[#1A0B05] flex items-center justify-center shrink-0 shadow-[0_0_15px_rgba(217,91,38,0.3)] group-hover:scale-105 transition">
                            <svg class="w-6 h-6 text-[#F59E0B]" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M13.5 2.5c.3 3.1-1.6 5.2-3.2 6.9-1.1 1.2-2.1 2.4-2.1 4.1a4.8 4.8 0 009.6 0c0-3.4-2.1-6.5-4.3-11z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="font-cinzel text-sm font-bold text-[#F6E6C4] group-hover:text-[#F59E0B] transition leading-snug">
                                BEGIN THE TRIAL OF EMBERS
                            </div>
                            <div class="text-xs text-[#9E9484] mt-1">
                                <span id="trial-awaiting-count">0</span> Words Awaiting Kindle
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Recently Inscribed Words -->
            <div>
                <div class="flex items-center justify-between mb-2.5">
                    <span class="text-[11px] font-cinzel tracking-wider uppercase text-[#9E9484]">Recently Inscribed Words</span>
                    <a href="{{ route('vocabularies.index') }}" class="text-[11px] font-cinzel text-[#C8A96E] hover:text-[#E5C98B]">View All &rarr;</a>
                </div>
                <div id="recent-words-list" class="space-y-2.5">
                    <div class="stone-panel-inner p-4 text-center text-xs text-[#9E9484]">Gathering inscriptions...</div>
                </div>
            </div>

            <!-- Compendium Quick Stats -->
            <div class="pt-3 border-t border-[#4A3E28]/60">
                <div class="text-[11px] font-cinzel tracking-wider uppercase text-[#9E9484] mb-3">Compendium Quick Stats</div>
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div class="stone-panel-inner p-2.5">
                        <div class="text-[10px] text-[#9E9484] uppercase">Mastered</div>
                        <div id="stat-known-words" class="font-cinzel text-lg font-bold text-[#EAB308] mt-0.5">0</div>
                    </div>
                    <div class="stone-panel-inner p-2.5">
                        <div class="text-[10px] text-[#9E9484] uppercase">In Memory</div>
                        <div id="stat-total-vocab" class="font-cinzel text-lg font-bold text-[#EAE0CE] mt-0.5">0</div>
                    </div>
                    <div class="stone-panel-inner p-2.5">
                        <div class="text-[10px] text-[#9E9484] uppercase">7d Pages</div>
                        <div id="stat-weekly-pages" class="font-cinzel text-lg font-bold text-[#D95B26] mt-0.5">0</div>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    @include('books._tome_modal')

    @push('scripts')
        <script src="{{ asset('js/books.js') }}"></script>
        <script src="{{ asset('js/dashboard.js') }}"></script>
    @endpush
</x-layouts.archive>
