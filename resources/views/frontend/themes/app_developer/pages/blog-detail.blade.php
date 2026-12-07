@extends('frontend.layouts.frontend')

@section('content')
<div class="bg-[#070707] text-[#ffffff] min-h-screen selection:bg-[#ff0033] selection:text-white font-['Plus_Jakarta_Sans'] overflow-x-clip">

    <!-- Header Partial (Sticky Navigation) -->
    @include('frontend.themes.app_developer.partials.header')

    <!-- Post Article Header -->
    <section class="py-16 sm:py-24 border-b border-white/5 relative overflow-hidden bg-gradient-to-b from-[#0a0a0a] to-[#070707]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#160507] border border-[#ff0033]/40 text-[#ff0033] text-xs font-mono font-bold uppercase">
                <span>{{ $post['category'] }}</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-black font-['Outfit'] uppercase tracking-tight text-white leading-tight">
                {{ $post['title'] }}
            </h1>
            @php
                $authorAvatar = is_array($post) ? ($post['author_avatar'] ?? null) : ($post->author_avatar ?? null);
            @endphp
            <div class="flex items-center justify-center gap-3 text-xs font-mono text-neutral-400">
                @if(!empty($authorAvatar))
                    <img src="{{ str_starts_with($authorAvatar, 'http') ? $authorAvatar : asset($authorAvatar) }}"
                        alt="{{ $post['author'] ?? 'Alex Rivera' }}"
                        class="w-6 h-6 rounded-full object-cover border border-[#ff0033]/40 shrink-0">
                @endif
                <span>By {{ $post['author'] ?? 'Alex Rivera' }}</span>
                <span>&bull;</span>
                <span>{{ $post['date'] }}</span>
                <span>&bull;</span>
                <span>{{ $post['read_time'] }}</span>
            </div>
        </div>
    </section>

    <!-- Post Body & Image -->
    <article class="py-16 bg-[#0a0a0a]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="rounded-3xl overflow-hidden border border-white/10 shadow-2xl h-80 sm:h-96">
                <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="w-full h-full object-cover">
            </div>

            <div class="prose prose-invert max-w-none text-neutral-300 text-sm sm:text-base leading-relaxed space-y-6">
                <p class="text-lg font-semibold text-white leading-relaxed">
                    {{ $post['excerpt'] }}
                </p>
                <div class="whitespace-pre-line text-neutral-400 leading-loose">
                    {{ $post['content'] }}
                </div>
            </div>

            <div class="pt-8 border-t border-white/5 flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('blog') }}" class="theme-outline-btn group inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-mono font-bold uppercase tracking-wider transition-all duration-300">
                    <span class="transition-transform duration-300 group-hover:-translate-x-1">&larr;</span>
                    <span>Back to all articles</span>
                </a>
                <a href="{{ route('contact') }}" class="theme-action-btn group inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[var(--theme-primary,#ff0033)] text-[var(--theme-on-primary,#ffffff)] text-xs font-bold uppercase tracking-wider active:scale-95 transition-all duration-300">
                    <span>Discuss This Project</span>
                    <span class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                </a>
            </div>
        </div>
    </article>

    <!-- Footer -->
    @include('frontend.themes.app_developer.partials.footer')

</div>
@endsection
