@props([
    'vocabulary' => null,
    'word' => '',
    'partOfSpeech' => '',
    'meaning' => '',
    'definition' => '',
    'status' => 'kindled', // fading | learning | kindled | mastered
])

@php
    $vWord = $vocabulary->word ?? $word;
    $vPos = $vocabulary->part_of_speech ?? $partOfSpeech;
    $vMeaning = $vocabulary->meaning ?? $meaning;
    $vDef = $vocabulary->definition ?? $definition;

    $latest = $vocabulary?->latestReview?->result ?? null;
    if ($latest === 'known') {
        $status = 'mastered';
    } elseif ($latest === 'need_practice') {
        $status = 'fading';
    }

    $meta = match ($status) {
        'mastered' => ['label' => 'Mastered', 'pct' => 100, 'text' => 'text-[#EAB308]', 'bar' => 'from-[#A16207] to-[#EAB308]'],
        'fading'   => ['label' => 'Fading',   'pct' => 28,  'text' => 'text-[#4A8FE7]', 'bar' => 'from-[#1E3A8A] to-[#4A8FE7]'],
        'learning' => ['label' => 'Learning', 'pct' => 45,  'text' => 'text-[#10B981]', 'bar' => 'from-[#065F46] to-[#10B981]'],
        default    => ['label' => 'Kindled',  'pct' => 62,  'text' => 'text-[#D95B26]', 'bar' => 'from-[#9A3412] via-[#D95B26] to-[#F59E0B]'],
    };
@endphp

<div {{ $attributes->merge(['class' => 'grimoire-item-card']) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0 flex-1">
            <div class="flex items-baseline gap-2 flex-wrap">
                <span class="font-cinzel text-sm font-bold tracking-wider text-[#F2E6CE] uppercase">{{ $vWord }}</span>
                @if($vPos)
                    <span class="text-[11px] text-[#9E9484] font-mono">[{{ $vPos }}]</span>
                @endif
            </div>
            <p class="text-xs text-[#C8A96E] mt-0.5 truncate">{{ $vMeaning }}</p>
            @if($vDef)
                <p class="text-xs text-[#9E9484] mt-0.5 line-clamp-2">{{ $vDef }}</p>
            @endif
        </div>

        <div class="flex flex-col items-end shrink-0">
            <div class="w-7 h-7 rounded-sm border border-[#4A3E28] bg-[#0E0D10] flex items-center justify-center {{ $meta['text'] }}">
                @if($status === 'mastered')
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z"/></svg>
                @elseif($status === 'fading')
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.5C9.2 6.8 6 10.2 6 14.2a6 6 0 0012 0c0-4-3.2-7.4-6-11.7z"/></svg>
                @else
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 2.5c.3 3.1-1.6 5.2-3.2 6.9-1.1 1.2-2.1 2.4-2.1 4.1a4.8 4.8 0 009.6 0c0-3.4-2.1-6.5-4.3-11z"/></svg>
                @endif
            </div>
            <span class="text-[10px] font-medium mt-1 {{ $meta['text'] }}">{{ $meta['label'] }}</span>
        </div>
    </div>

    <div class="mt-2 h-1 w-full bg-[#09080B] rounded-full overflow-hidden border border-[#4A3E28]/50">
        <div class="h-full bg-gradient-to-r {{ $meta['bar'] }}" style="width: {{ $meta['pct'] }}%"></div>
    </div>
</div>
