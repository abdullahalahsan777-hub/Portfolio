<!-- =========================================================================
     DIGITAL DESIGNER & ILLUSTRATOR FOOTER — Dual-Mode Editorial Atelier Layout
     100% Dynamic via SiteSetting & ThemeContent + Material Palette Reactive
     ========================================================================= -->
@php
    $digiBrand = $settings['footer_logo_text'] ?? ($settings['site_logo_text'] ?? ($settings['site_name'] ?? 'Alex Walker'));
    $digiBio = $settings['footer_about_text'] ?? ($settings['footer_bio'] ?? 'Editorial illustration, art direction, and thoughtful botanical-minimalist visual storytelling.');
    $digiEmail = $settings['footer_email'] ?? ($settings['contact_email'] ?? ($settings['email'] ?? 'hello@portfolio.me'));
    $digiPhone = $settings['footer_phone'] ?? ($settings['contact_phone'] ?? ($settings['phone_one'] ?? ''));
    $digiAddress = strip_tags(str_replace(['<br>', '<br/>', '<br />'], ', ', $settings['footer_address'] ?? ($settings['contact_location'] ?? ($settings['location'] ?? ''))));
    $digiQuote = $settings['quote_text'] ?? 'Art washes away from the soul the dust of everyday life.';
    $digiAuthor = $settings['quote_author'] ?? 'Pablo Picasso';
    $digiCopyright = $settings['copyright_text'] ?? ('© ' . date('Y') . ' ' . ($settings['site_title'] ?? $digiBrand) . '. All rights reserved.');
@endphp

<footer class="relative bg-[#c2c7ce] dark:bg-[#111317] text-[#3a3f4b] dark:text-[#a0a6b2] pt-20 pb-12 overflow-hidden font-['Urbanist'] border-t border-black/10 dark:border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-14">

        <!-- 1. Centered Serif Editorial Statement Card -->
        <div class="illustrator-card rounded-3xl p-8 sm:p-12 text-center space-y-5 max-w-4xl mx-auto">
            <span class="text-[11px] font-mono font-bold uppercase tracking-[0.2em] block" style="color: var(--theme-primary, #e26d9b);">
                {{ $settings['contact_tag'] ?? 'HAVE A SPECIAL ART PROJECT?' }}
            </span>
            <h2 class="text-3xl sm:text-5xl font-serif text-[#111215] dark:text-white leading-tight">
                “{{ $digiQuote }}”
            </h2>
            @if(!empty($digiAuthor))
                <p class="text-xs font-mono opacity-75">— {{ $digiAuthor }}</p>
            @endif
            <div class="pt-3 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('contact') }}" class="theme-action-btn px-7 py-3.5 rounded-full text-xs font-bold uppercase tracking-wider">
                    <span>{{ $settings['contact_cta_text'] ?? "Let's Chat Art" }}</span>
                    <span>&rarr;</span>
                </a>
                <button type="button" onclick="copyFooterEmail('{{ $digiEmail }}', this)"
                    class="px-5 py-3 rounded-full bg-white/70 dark:bg-white/10 border border-black/10 dark:border-white/15 text-xs font-mono text-[#111215] dark:text-white cursor-pointer">
                    <span>{{ $digiEmail }}</span> <span class="copy-badge opacity-70 ml-1">copy</span>
                </button>
            </div>
        </div>

        <!-- 2. Editorial 3-Column Atelier Index -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 pb-10 border-b border-black/10 dark:border-white/10">
            <!-- Atelier Identity -->
            <div class="space-y-4">
                <span class="text-2xl font-serif text-[#111215] dark:text-white block">
                    {{ $digiBrand }}<span style="color: var(--theme-primary, #e26d9b);">.</span>
                </span>
                <p class="text-xs sm:text-sm leading-relaxed">{{ $digiBio }}</p>
                <div class="space-y-1 text-xs font-mono">
                    @if(!empty($digiAddress))<p>{{ $digiAddress }}</p>@endif
                    @if(!empty($digiPhone))<p><a href="tel:{{ preg_replace('/[^\d+]/', '', $digiPhone) }}" class="hover:text-[var(--theme-primary,#e26d9b)]">{{ $digiPhone }}</a></p>@endif
                </div>
            </div>

            <!-- Exhibition & Pages -->
            <div class="space-y-3">
                <h4 class="text-xs font-mono font-bold uppercase tracking-widest text-[#111215] dark:text-white">{{ $settings['footer_about_heading'] ?? 'Atelier Index' }}</h4>
                <ul class="grid grid-cols-2 gap-y-2.5 gap-x-6 text-xs font-semibold uppercase tracking-wider">
                    <li><a href="{{ route('home') }}" class="hover:text-[var(--theme-primary,#e26d9b)] transition-colors">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-[var(--theme-primary,#e26d9b)] transition-colors">About</a></li>
                    <li><a href="{{ route('portfolio') }}" class="hover:text-[var(--theme-primary,#e26d9b)] transition-colors">Works</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-[var(--theme-primary,#e26d9b)] transition-colors">Gallery</a></li>
                    <li><a href="{{ route('blog') }}" class="hover:text-[var(--theme-primary,#e26d9b)] transition-colors">Journal</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-[var(--theme-primary,#e26d9b)] transition-colors">FAQ</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-[var(--theme-primary,#e26d9b)] transition-colors">Contact</a></li>
                    <li><a href="{{ route('cv.download') }}" download class="hover:text-[var(--theme-primary,#e26d9b)] transition-colors">CV PDF</a></li>
                </ul>
            </div>

            <!-- Editorial Newsletter & Socials -->
            <div class="space-y-4">
                <h4 class="text-xs font-mono font-bold uppercase tracking-widest text-[#111215] dark:text-white">{{ $settings['follow_title'] ?? 'Studio Letter' }}</h4>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="relative flex items-center">
                    @csrf
                    <input type="email" name="email" required placeholder="Your email address..."
                        class="w-full pl-4 pr-24 py-3 rounded-full bg-white/80 dark:bg-white/[0.06] border border-black/10 dark:border-white/10 text-xs text-[#111215] dark:text-white focus:outline-none focus:border-[var(--theme-primary,#e26d9b)]">
                    <button type="submit" class="absolute right-1.5 px-4 py-1.5 rounded-full bg-[var(--theme-primary,#e26d9b)] text-[var(--theme-on-primary,#ffffff)] text-[11px] font-bold uppercase cursor-pointer">
                        {{ $settings['newsletter_btn_text'] ?? 'Join' }}
                    </button>
                </form>
                @include('frontend.partials.social-links', [
                    'btnClass' => 'w-9 h-9 rounded-full bg-white/75 dark:bg-white/10 hover:bg-[var(--theme-primary,#e26d9b)] text-[#111215] dark:text-white hover:text-[var(--theme-on-primary,#ffffff)] border border-black/10 dark:border-white/10 flex items-center justify-center transition-all duration-300'
                ])
            </div>
        </div>

        <!-- 3. Atelier Colophon -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-mono">
            <div>{{ $digiCopyright }}</div>
            <div class="flex items-center gap-4">
                @if(!empty($settings['footer_credits']))<span>{{ $settings['footer_credits'] }}</span>@endif
                <a href="#mainContent" onclick="event.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' });" class="hover:text-[var(--theme-primary,#e26d9b)] transition-colors cursor-pointer">Back to top &uarr;</a>
            </div>
        </div>
    </div>

    <a href="#mainContent" id="backToTopBtn" onclick="event.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' });"
        class="fixed right-5 bottom-5 w-11 h-11 rounded-full bg-white/90 dark:bg-[#1e2128] hover:bg-[var(--theme-primary,#e26d9b)] text-[var(--theme-primary,#e26d9b)] hover:text-white border border-black/10 dark:border-white/15 flex items-center justify-center transition-all duration-300 shadow-2xl cursor-pointer z-50 opacity-0 invisible translate-y-4 pointer-events-none"
        title="Back to top" aria-label="Back to top">
        &uarr;
    </a>
</footer>
