@props([
    'book' => null,
    'aura' => 'ember',
    'intensity' => 'medium',
    'title' => 'Untitled Tome',
    'author' => 'Unknown Scribe',
    'status' => 'want_to_read',
    'progress' => 0,
    'vocabCount' => 0,
    'coverUrl' => null,
    'href' => '#',
])

@php
    $bTitle = $book->title ?? $title;
    $bAuthor = $book->author ?? $author;
    $bStatus = $book->status ?? $status;
    $bCover = $book->cover_url ?? $coverUrl;
    $bProgress = $book ? $book->completionProgress() : $progress;
    $bVocabCount = $book?->vocabularies_count ?? $vocabCount;
    $bHref = $book ? route('books.show', $book->id) : $href;
    $auraClass = 'aura-' . ($aura ?: 'none');
    $intensityClass = 'aura-intensity-' . ($intensity ?: 'medium');
@endphp

<article {{ $attributes->merge(['class' => 'tome-card flex gap-4 items-stretch']) }}>
    <!-- Tome Cover with Custom Aura -->
    <a href="{{ $bHref }}" class="tome-cover-frame {{ $auraClass }} {{ $intensityClass }} block" aria-label="Open {{ $bTitle }}">
        <div class="tome-cover-inner">
            @if($bCover)
                <img src="{{ $bCover }}" alt="{{ $bTitle }} cover" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex flex-col items-center justify-center p-2 text-center bg-gradient-to-br from-[#2E2218] via-[#1C150F] to-[#110D09] relative">
                    <div class="absolute inset-1 border border-[#C8A96E]/30 rounded-[2px] pointer-events-none"></div>
                    <svg class="w-8 h-8 text-[#C8A96E]/80 mb-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M12 3v18M7.5 7.5L12 3l4.5 4.5M7.5 16.5L12 21l4.5-4.5M5 12h14"/>
                    </svg>
                    <span class="font-cinzel text-[8px] text-[#C8A96E]/75 uppercase tracking-widest line-clamp-2 leading-tight">{{ $bTitle }}</span>
                </div>
            @endif
        </div>
    </a>

    <!-- Tome Details -->
    <div class="flex-1 min-w-0 flex flex-col justify-between">
        <div>
            <div class="flex items-start justify-between gap-2">
                <a href="{{ $bHref }}" class="font-cinzel text-sm sm:text-base font-semibold text-[#F2E6CE] hover:text-[#E5C98B] transition line-clamp-2 leading-snug">
                    {{ $bTitle }}
                </a>
            </div>
            <p class="text-xs text-[#9E9484] mt-0.5 truncate">{{ $bAuthor }}</p>

            <div class="mt-2 flex flex-wrap items-center gap-2 text-[11px]">
                <span class="uppercase tracking-wider font-cinzel text-[#D95B26]">{{ str_replace('_', ' ', $bStatus) }}</span>
                <span class="text-[#4A3E28]">&bull;</span>
                <span class="text-[#EAE0CE]/80">{{ $bProgress }}% Complete</span>
            </div>
            <div class="text-[11px] text-[#9E9484] mt-0.5">{{ $bVocabCount }} Words Inscribed</div>
        </div>

        <div class="mt-3 flex items-center justify-between gap-2">
            <a href="{{ $bHref }}" class="btn-archive btn-archive-gold !py-1.5 !px-3 !text-[10px]">
                Resume Scriptorium
            </a>
            {{ $slot }}
        </div>
    </div>
</article>
