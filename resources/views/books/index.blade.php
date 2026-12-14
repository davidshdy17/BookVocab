<x-layouts.archive title="The Grand Shelves — The Archives" focus-label="THE GRAND SHELVES">
    <div class="stone-panel p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
            <div>
                <h1 class="font-cinzel text-2xl sm:text-3xl font-bold tracking-[0.1em] text-[#E5C98B]">
                    THE GRAND SHELVES
                </h1>
                <p class="font-manuscript italic text-base text-[#C8B99E] mt-1">
                    Manage your forbidden tomes, reading progress, and custom cover auras.
                </p>
            </div>
            <button type="button" id="open-add-book-btn" class="btn-archive btn-archive-gold">
                + Inscribe New Tome
            </button>
        </div>

        <form id="book-filter-form" class="stone-panel-inner p-3.5 mb-6 flex flex-wrap items-end gap-3" role="search">
            <div class="flex-1 min-w-[220px]">
                <label for="book-search-input" class="archive-label">Search by Title or Scribe</label>
                <input type="search" id="book-search-input" class="archive-input" placeholder="e.g. Pragmatic Programmer">
            </div>
            <div class="w-48">
                <label for="book-status-filter" class="archive-label">Status</label>
                <select id="book-status-filter" class="archive-input">
                    <option value="">All Statuses</option>
                    <option value="want_to_read">Want to Read</option>
                    <option value="reading">Reading</option>
                    <option value="completed">Completed</option>
                    <option value="abandoned">Abandoned</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="btn-archive">Filter</button>
                <button type="button" id="book-filter-reset" class="btn-archive">Reset</button>
            </div>
        </form>

        <div id="books-error" class="mb-4 p-3 rounded border border-red-500/50 bg-red-950/40 text-red-200 text-sm" hidden></div>
        <div id="books-loading" class="stone-panel-inner p-12 text-center text-sm text-[#9E9484] font-cinzel tracking-wider">
            Unsealing the Grand Shelves...
        </div>
        <div id="books-empty" class="stone-panel-inner p-12 text-center" hidden>
            <p class="font-manuscript italic text-lg text-[#C8B99E]">No tomes found matching your criteria.</p>
            <button type="button" id="empty-add-book-btn" class="btn-archive btn-archive-gold mt-4">Inscribe Your First Tome</button>
        </div>

        <div id="books-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4" hidden></div>

        <div id="books-pagination" class="mt-6 pt-4 border-t border-[#4A3E28]/60 flex items-center justify-between gap-3" hidden>
            <span id="books-page-info" class="text-xs text-[#9E9484]"></span>
            <div class="flex items-center gap-2">
                <button type="button" id="books-prev-page" class="btn-archive !py-1.5 !px-3 !text-[10px]">Previous</button>
                <button type="button" id="books-next-page" class="btn-archive !py-1.5 !px-3 !text-[10px]">Next</button>
            </div>
        </div>
    </div>

    @include('books._tome_modal')

    @push('scripts')
        <script src="{{ asset('js/books.js') }}"></script>
    @endpush
</x-layouts.archive>
