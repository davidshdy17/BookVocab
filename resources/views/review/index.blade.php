<x-layouts.archive title="Trials of Memory — The Archives" focus-label="TRIALS OF MEMORY">
    <div class="max-w-3xl mx-auto">
        <!-- Header & Trial Stats -->
        <div class="stone-panel p-5 mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-cinzel text-2xl sm:text-3xl font-bold tracking-[0.1em] text-[#E5C98B]">
                    TRIALS OF MEMORY
                </h1>
                <p class="font-manuscript italic text-base text-[#C8B99E] mt-0.5">
                    Test your recall of inscribed words. Kindle the embers of knowledge.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2" id="review-stats-badges">
                <span class="px-2.5 py-1 text-xs font-cinzel border border-[#4A3E28] bg-[#0E0D10] text-[#EAE0CE] rounded-sm" id="review-stat-total">0 Words</span>
                <span class="px-2.5 py-1 text-xs font-cinzel border border-[#EAB308]/50 bg-[#EAB308]/10 text-[#FDE047] rounded-sm" id="review-stat-known">0 Kindled</span>
                <span class="px-2.5 py-1 text-xs font-cinzel border border-[#4A8FE7]/50 bg-[#4A8FE7]/10 text-[#93C5FD] rounded-sm" id="review-stat-practice">0 Fading</span>
                <button type="button" id="review-reset-btn" class="btn-archive !py-1.5 !px-2.5 !text-[10px]">Reset Game</button>
            </div>
        </div>

        <div id="review-error" class="mb-4 p-3 rounded border border-red-500/50 bg-red-950/40 text-red-200 text-sm" hidden></div>
        <div id="review-loading" class="stone-panel p-14 text-center font-cinzel text-sm tracking-wider text-[#9E9484]">
            Drawing a Tarot Card from the Ash...
        </div>

        <div id="review-empty" class="stone-panel p-12 text-center" hidden>
            <p id="review-empty-message" class="font-manuscript italic text-lg text-[#C8B99E]">Your Grimoire holds no inscribed words to test yet.</p>
            <a href="{{ route('vocabularies.index') }}" class="btn-archive btn-archive-gold mt-4">Inscribe Words in The Grimoire</a>
        </div>

        <!-- 3D Flip Tarot / Stone Flashcard -->
        <div id="review-card-wrap" class="tarot-perspective" hidden>
            <div id="tarot-card-inner" class="tarot-card-inner">
                <!-- Front Face -->
                <section class="tarot-face p-7 sm:p-10 flex flex-col items-center justify-between text-center" aria-live="polite">
                    <div class="w-full flex items-center justify-between text-[11px] font-cinzel uppercase tracking-widest text-[#9E9484]">
                        <span id="review-source-book">Tome</span>
                        <span>ARCANA OF RECALL</span>
                    </div>

                    <div class="my-auto py-8">
                        <div class="w-12 h-12 mx-auto mb-5 rounded-full border border-[#C8A96E]/50 bg-[#1B1712] flex items-center justify-center shadow-[0_0_20px_rgba(200,169,110,0.2)]">
                            <svg class="w-6 h-6 text-[#C8A96E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M12 3v18M7.5 7.5L12 3l4.5 4.5M7.5 16.5L12 21l4.5-4.5M5 12h14"/>
                            </svg>
                        </div>
                        <h2 id="review-word" class="font-cinzel text-3xl sm:text-5xl font-bold uppercase tracking-[0.12em] text-[#E5C98B] drop-shadow-[0_2px_16px_rgba(200,169,110,0.3)]"></h2>
                        <div id="review-pos" class="mt-2 text-xs font-mono text-[#9E9484]"></div>
                    </div>

                    <div class="w-full pt-4 border-t border-[#4A3E28]/60 flex justify-center">
                        <button type="button" id="reveal-btn" class="btn-archive btn-archive-gold !px-6 !py-2.5">
                            Turn the Tarot &amp; Reveal Lore
                        </button>
                    </div>
                </section>

                <!-- Back Face -->
                <section class="tarot-face tarot-face-back p-7 sm:p-10 flex flex-col justify-between" aria-live="polite">
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <h3 id="review-word-back" class="font-cinzel text-xl sm:text-2xl font-bold uppercase tracking-wider text-[#E5C98B]"></h3>
                            <button type="button" id="flip-back-btn" class="text-xs font-cinzel text-[#9E9484] hover:text-[#E5C98B]">
                                &larr; Front
                            </button>
                        </div>
                        <div class="gothic-divider !my-3">
                            <svg class="w-3 h-3 text-[#C8A96E]" viewBox="0 0 16 16" fill="currentColor"><path d="M8 0l4 8-4 8-4-8z"/></svg>
                        </div>

                        <div class="space-y-3 text-left">
                            <div>
                                <div class="archive-label">Indonesian Meaning</div>
                                <p id="review-meaning" class="text-base sm:text-lg font-semibold text-[#F2E6CE]"></p>
                            </div>
                            <div>
                                <div class="archive-label">Lexicon Definition</div>
                                <p id="review-definition" class="font-manuscript text-lg text-[#EAE0CE]/90 leading-relaxed"></p>
                            </div>
                            <div id="review-example-wrap" class="parchment-sheet p-3.5 !text-[#1E1914]" hidden>
                                <p id="review-example" class="font-manuscript italic text-base"></p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-5 mt-4 border-t border-[#4A3E28]/60 flex flex-wrap items-center justify-center gap-3">
                        <button type="button" id="mark-known-btn" class="btn-archive btn-archive-ember !px-5 !py-2.5">
                            Kindled (Remembered)
                        </button>
                        <button type="button" id="mark-practice-btn" class="btn-archive !px-5 !py-2.5 border-[#4A8FE7]/60 text-[#93C5FD] hover:border-[#4A8FE7]">
                            Fading (Need Practice)
                        </button>
                        <button type="button" id="skip-word-btn" class="btn-archive !px-4 !py-2.5">
                            Skip / Next
                        </button>
                    </div>
                </section>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('js/review.js') }}"></script>
    @endpush
</x-layouts.archive>
