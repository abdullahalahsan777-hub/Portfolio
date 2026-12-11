@extends('frontend.layouts.frontend')

@section('content')
<div class="bg-[#070707] text-[#ffffff] min-h-screen selection:bg-[#00ff88] selection:text-[#070707] font-['Plus_Jakarta_Sans']">

    <!-- Header Partial (Sticky Navigation) -->
    @include('frontend.themes.developer.partials.header')


    <!-- Page Header -->
    <section class="py-20 border-b border-white/5 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-mono font-bold text-[#00ff88] uppercase tracking-widest block mb-2">// {{ $settings['portfolio_hero_tag'] ?? ($settings['portfolio_tag'] ?? 'SELECTED WORKS') }}</span>
            <h1 class="text-4xl sm:text-6xl font-black font-['Outfit'] uppercase tracking-tight">
                {{ $settings['portfolio_hero_title_line1'] ?? 'PRODUCTION SYSTEMS &' }} <span class="text-[#00ff88]">{{ $settings['portfolio_hero_title_highlight'] ?? 'SOFTWARE' }}</span>
            </h1>
            <p class="text-neutral-400 text-xs sm:text-sm mt-3 max-w-2xl leading-relaxed">
                {{ $settings['portfolio_hero_description'] ?? ($settings['portfolio_subtitle'] ?? 'A showcase of deployed cloud platforms, real-time analytics engines, custom e-commerce applications, and high-load web architectures.') }}
            </p>
        </div>
    </section>

    <!-- Projects Grid (Browser Mockup Cards) -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($projects ?? collect() as $proj)
                    @php
                        $title = is_array($proj) ? ($proj['title'] ?? '') : ($proj->title ?? '');
                        $category = is_array($proj) ? ($proj['category'] ?? '') : ($proj->category ?? 'Web Platform');
                        $img = is_array($proj) ? ($proj['img'] ?? ($proj['image'] ?? '')) : ($proj->image_url ?? ($proj->image ?? ''));
                        $tagsRaw = is_array($proj) ? ($proj['tags'] ?? '') : ($proj->tags ?? '');
                        $tags = is_array($tagsRaw) ? $tagsRaw : array_filter(array_map('trim', explode(',', (string) $tagsRaw)));
                    @endphp
                    <div class="rounded-3xl bg-[#111111] border border-white/10 overflow-hidden hover:border-[#00ff88]/40 transition-all group flex flex-col justify-between">
                        <div>
                            <!-- Mockup Browser Header -->
                            <div class="px-4 py-2.5 bg-[#171717] border-b border-white/5 flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500/80"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500/80"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500/80"></span>
                                <span class="text-[10px] font-mono text-neutral-500 ml-2">{{ $proj->demo_url ?? ($proj->project_url ?? parse_url(config('app.url'), PHP_URL_HOST)) }}</span>
                            </div>
                            <div class="aspect-[16/11] bg-black/50 overflow-hidden relative">
                                <img src="{{ !empty($img) ? (str_starts_with($img, 'http') ? $img : asset($img)) : asset($settings['hero_image'] ?? 'images/themes/developer/workspace_video.jpg') }}"
                                    alt="{{ $title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-6 space-y-3">
                                <span class="text-[10px] font-mono font-bold text-[#00ff88] uppercase">{{ $category }}</span>
                                <h3 class="text-xl font-bold font-['Outfit'] text-white group-hover:text-[#00ff88] transition-colors">{{ $title }}</h3>
                                @if(!empty($tags))
                                    <div class="flex flex-wrap gap-2 pt-1">
                                        @foreach($tags as $tag)
                                            <span class="px-2.5 py-0.5 rounded-md bg-white/5 text-[10px] font-mono text-neutral-400">{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="p-6 pt-0">
                            <a href="{{ $proj->project_url ?? ($proj->demo_url ?? route('contact')) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#00ff88] uppercase tracking-wider hover:underline">
                                <span>{{ $settings['portfolio_cta_text'] ?? 'Request Architecture Tour' }}</span> ➔
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-14 text-xs text-neutral-400 font-mono">No projects found in database.</div>
                @endforelse
            </div>

        </div>
    </section>

    <!-- Footer -->
    @include('frontend.themes.developer.partials.footer')

</div>
@endsection
