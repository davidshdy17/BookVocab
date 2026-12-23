<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'The Archives — Book & Vocabulary Grimoire' }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    <!-- Google Fonts: Cinzel, Crimson Pro, Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Crimson+Pro:ital,wght@0,400;0,600;1,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS v4 Runtime + Archives Design System -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('css/archives.css') }}">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="flex flex-col min-h-screen text-[#EAE0CE] antialiased selection:bg-[#C8A96E]/30 selection:text-[#FFF5DC]">
    <!-- Subtle Ambient Dust & Ember Particles -->
    <div id="ambient-embers" aria-hidden="true"></div>

    <!-- Persistent Top Navbar -->
    <header class="archive-navbar sticky top-0 z-40">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 flex flex-wrap items-center justify-between gap-3">
            <!-- Brand Crest -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 py-2.5 group">
                <div class="w-9 h-9 rounded-sm border border-[#C8A96E]/60 bg-gradient-to-b from-[#2A2216] to-[#120F0B] flex items-center justify-center shadow-[0_0_12px_rgba(200,169,110,0.2)] group-hover:border-[#E5C98B] transition">
                    <svg class="w-5 h-5 text-[#C8A96E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <path d="M12 3l8 4v6c0 4.5-3.4 7.7-8 9-4.6-1.3-8-4.5-8-9V7l8-4z"/>
                        <path d="M12 7v10M8.5 10.5L12 7l3.5 3.5"/>
                    </svg>
                </div>
                <div>
                    <div class="font-cinzel text-base sm:text-lg font-bold tracking-[0.12em] text-[#E5C98B] leading-none">THE ARCHIVES</div>
                    <div class="text-[10px] tracking-[0.22em] uppercase text-[#9E9484] mt-1">Book &amp; Vocabulary</div>
                </div>
            </a>

            <!-- Navigation Tabs -->
            <nav class="flex items-center gap-1 sm:gap-2 overflow-x-auto" aria-label="Main navigation">
                <a href="{{ route('dashboard') }}"
                   class="archive-nav-tab {{ request()->routeIs('dashboard') || request()->routeIs('books.index') ? 'active' : '' }}">
                    <span class="block">The Grand</span>
                    <span class="block">Shelves</span>
                </a>
                <a href="{{ route('books.index') }}"
                   class="archive-nav-tab {{ request()->routeIs('books.show') ? 'active' : '' }}">
                    <span class="block">Reading</span>
                    <span class="block">Scriptorium</span>
                </a>
                <a href="{{ route('vocabularies.index') }}"
                   class="archive-nav-tab {{ request()->routeIs('vocabularies.*') ? 'active' : '' }}">
                    <span class="block">The Grimoire</span>
                    <span class="block">(Lexicon)</span>
                </a>
                <a href="{{ route('review.index') }}"
                   class="archive-nav-tab {{ request()->routeIs('review.*') ? 'active' : '' }}">
                    <span class="block">Trials of</span>
                    <span class="block">Memory</span>
                </a>
            </nav>

            <!-- Quick Search & Rank Badge -->
            <div class="flex items-center gap-3 py-2">
                <div class="relative hidden md:block w-56 lg:w-64">
                    <svg class="w-4 h-4 text-[#9E9484] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/>
                    </svg>
                    <input type="search"
                           id="global-quick-search"
                           placeholder="Seek forbidden words... (Ctrl+K)"
                           class="archive-input !pl-9 !py-1.5 !text-xs bg-[#0B0A0D]/90"
                           aria-label="Seek forbidden words">
                </div>

                <a href="{{ route('review.index') }}"
                   title="Trials of Memory"
                   class="hidden sm:inline-flex items-center justify-center w-8 h-8 rounded-sm border border-[#4A3E28] bg-[#161519] text-[#D95B26] hover:border-[#D95B26] transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M13.5 2.5c.3 3.1-1.6 5.2-3.2 6.9-1.1 1.2-2.1 2.4-2.1 4.1a4.8 4.8 0 009.6 0c0-3.4-2.1-6.5-4.3-11z"/>
                    </svg>
                </a>

                <div class="flex items-center gap-2 pl-2 border-l border-[#4A3E28]/70">
                    <div class="w-8 h-8 rounded-full border border-[#C8A96E] bg-gradient-to-b from-[#3A2B18] to-[#17120C] flex items-center justify-center shadow-[0_0_10px_rgba(200,169,110,0.25)]">
                        <svg class="w-4 h-4 text-[#E5C98B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 2l3 7 7 1-5 5 1 7-6-3-6 3 1-7-5-5 7-1 3-7z"/>
                        </svg>
                    </div>
                    <div class="hidden xl:block leading-tight">
                        <div class="font-cinzel text-[11px] font-semibold tracking-wider text-[#E5C98B]">SOUL KEEPER</div>
                        <div class="text-[10px] text-[#9E9484]" id="navbar-rank-level">LVL 1</div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Workspace -->
    <main class="relative z-10 flex-1 w-full max-w-[1440px] mx-auto px-4 sm:px-6 py-6 pb-16">
        {{ $slot }}
    </main>

    <!-- Persistent Bottom Status Bar -->
    <footer class="archive-statusbar fixed bottom-0 inset-x-0 z-40">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 py-2 flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#9E9484]">
            <div class="flex items-center gap-4">
                <span>
                    WORDS UNLOCKED:
                    <strong id="statusbar-words-unlocked" class="text-[#E5C98B] font-semibold">0</strong>
                </span>
                <span class="hidden sm:inline text-[#4A3E28]">|</span>
                <span class="hidden sm:inline">
                    ACTIVE SANCTUM:
                    <strong id="statusbar-focus" class="text-[#EAE0CE] font-medium uppercase tracking-wider">{{ $focusLabel ?? 'THE GRAND SHELVES' }}</strong>
                </span>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <span class="hidden md:inline text-[#9E9484]">KEYBOARD SHORTCUTS:</span>
                <a href="{{ route('vocabularies.index') }}" class="inline-flex items-center gap-1 hover:text-[#E5C98B] transition">
                    <span class="kbd-key">G</span> <span>GRIMOIRE</span>
                </a>
                <a href="{{ route('books.index') }}" class="inline-flex items-center gap-1 hover:text-[#E5C98B] transition">
                    <span class="kbd-key">S</span> <span>SHELVES</span>
                </a>
                <a href="{{ route('review.index') }}" class="inline-flex items-center gap-1 hover:text-[#E5C98B] transition">
                    <span class="kbd-key">T</span> <span>TRIALS</span>
                </a>
                <span class="hidden sm:inline-flex items-center gap-1">
                    <span class="kbd-key">E</span> <span>INSCRIBE</span>
                </span>
            </div>
        </div>
    </footer>

    <!-- Accessible Confirmation Modal -->
    <div id="confirm-modal" class="archive-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
        <div class="stone-panel w-full max-w-md p-6">
            <h2 id="confirm-modal-title" class="font-cinzel text-lg text-[#E5C98B] uppercase tracking-wider">Confirm Action</h2>
            <div class="gothic-divider">
                <svg class="w-3.5 h-3.5 text-[#C8A96E]" viewBox="0 0 16 16" fill="currentColor"><path d="M8 0l4 8-4 8-4-8z"/></svg>
            </div>
            <p id="confirm-modal-message" class="text-sm text-[#EAE0CE]/90 leading-relaxed"></p>
            <div class="flex items-center justify-end gap-3 mt-6">
                <button type="button" id="confirm-modal-cancel" class="btn-archive">Cancel</button>
                <button type="button" id="confirm-modal-ok" class="btn-archive btn-archive-danger">Banish</button>
            </div>
        </div>
    </div>

    <!-- Toast Notifications -->
    <div id="toast-container" class="archive-toast-container" aria-live="polite"></div>

    <script src="{{ asset('js/api.js') }}"></script>
    @stack('scripts')
</body>
</html>
