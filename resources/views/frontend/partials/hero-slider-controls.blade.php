@if(($heroSlides ?? collect())->count() > 1)
    <div class="mt-8 pt-5 border-t {{ $dividerClass ?? 'border-white/10' }} flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-2.5">
            @foreach($heroSlides as $sIdx => $sItem)
                <button type="button" data-hero-dot="{{ $sIdx }}"
                    class="hero-slider-dot {{ $dotBg ?? 'bg-white/25' }} {{ $sIdx === 0 ? 'is-active' : '' }}"
                    aria-label="Go to hero slide {{ $sIdx + 1 }}"></button>
            @endforeach
            <span data-hero-counter class="text-[11px] font-mono {{ $counterClass ?? 'text-slate-400' }} ml-2 font-semibold">
                01 / {{ sprintf('%02d', $heroSlides->count()) }}
            </span>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" data-hero-prev aria-label="Previous slide"
                class="hero-slider-arrow w-9 h-9 rounded-full border {{ $btnClass ?? 'border-white/15 bg-white/5 text-white' }} flex items-center justify-center text-xs font-bold shadow-sm">
                &larr;
            </button>
            <button type="button" data-hero-next aria-label="Next slide"
                class="hero-slider-arrow w-9 h-9 rounded-full border {{ $btnClass ?? 'border-white/15 bg-white/5 text-white' }} flex items-center justify-center text-xs font-bold shadow-sm">
                &rarr;
            </button>
        </div>
    </div>
@endif
