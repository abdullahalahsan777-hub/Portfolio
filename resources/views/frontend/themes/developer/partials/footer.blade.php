<!-- =========================================================================
     DEVELOPER (GLINT) FOOTER — Terminal Telemetry Matrix Layout
     100% Dynamic via SiteSetting & ThemeContent + Material Palette Reactive
     ========================================================================= -->
@php
    $devBrand = $settings['footer_logo_text'] ?? ($settings['site_logo_text'] ?? ($settings['site_name'] ?? 'GLINT'));
    $devBio = $settings['footer_about_text'] ?? ($settings['footer_bio'] ?? 'Engineering scalable web platforms, low-latency APIs, and modular digital products.');
    $devEmail = $settings['footer_email'] ?? ($settings['contact_email'] ?? ($settings['email'] ?? 'glint.info@gmail.com'));
    $devPhone = $settings['footer_phone'] ?? ($settings['contact_phone'] ?? ($settings['phone_one'] ?? ''));
    $devAddress = strip_tags(str_replace(['<br>', '<br/>', '<br />'], ', ', $settings['footer_address'] ?? ($settings['contact_location'] ?? ($settings['location'] ?? ''))));
    $devQuote = $settings['quote_text'] ?? 'Failure is the condiment that gives success its flavor.';
    $devAuthor = $settings['quote_author'] ?? 'Truman Capote';
    $devCopyright = $settings['copyright_text'] ?? ('© ' . date('Y') . ' ' . $devBrand . '. All rights reserved.');
@endphp

<footer class="relative bg-[#050505] text-neutral-400 pt-16 pb-10 overflow-hidden font-['Plus_Jakarta_Sans'] border-t-2 border-[var(--theme-primary,#00ff88)]/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-12">

        <!-- 1. Terminal Status Bar + Comment Quote -->
        <div class="p-6 sm:p-8 rounded-2xl bg-[#0b0b0b] border border-white/10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-2.5 max-w-2xl">
                <div class="text-[11px] font-mono uppercase tracking-widest flex items-center gap-2" style="color: var(--theme-primary, #00ff88);">
                    <span class="w-2 h-2 rounded-full animate-pulse" style="background-color: var(--theme-primary, #00ff88);"></span>
                    <span>// SYSTEM STATUS: AVAILABLE FOR COLLABORATION</span>
                </div>
                <p class="font-mono text-sm sm:text-base text-neutral-200 leading-relaxed">
                    <span class="text-neutral-500">/*</span> “{{ trim($devQuote, " \t\n\r\0\x0B\"'“”") }}” <span class="text-neutral-500">— {{ $devAuthor }} */</span>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('contact') }}" class="dev-btn-primary rounded-lg px-6 py-3 text-xs">
                    <span>{{ $settings['contact_cta_text'] ?? 'OPEN TICKET' }}</span>
                    <span>&rarr;</span>
                </a>
                <button type="button" onclick="copyFooterEmail('{{ $devEmail }}', this)"
                    class="px-4 py-3 rounded-lg bg-white/[0.04] hover:bg-white/[0.09] border border-white/10 text-xs font-mono text-neutral-300 cursor-pointer transition-all">
                    <span>{{ $devEmail }}</span> <span class="copy-badge opacity-70 ml-1">[copy]</span>
                </button>
            </div>
        </div>

        <!-- 2. 4-Column Razor-Bordered Matrix Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 border border-white/10 rounded-2xl overflow-hidden divide-y md:divide-y-0 lg:divide-x divide-white/10 bg-[#080808]">
            <!-- Col 1: Brand & Contact -->
            <div class="lg:col-span-4 p-7 space-y-4">
                <span class="text-xl font-black tracking-[0.15em] uppercase text-white font-['Outfit'] block">
                    {{ $devBrand }}<span style="color: var(--theme-primary, #00ff88);">.</span>
                </span>
                <p class="text-xs text-neutral-400 leading-relaxed">{{ $devBio }}</p>
                <div class="space-y-1.5 text-[11px] font-mono text-neutral-400 pt-2">
                    @if(!empty($devAddress))<div>LOC: {{ $devAddress }}</div>@endif
                    @if(!empty($devPhone))<div>TEL: <a href="tel:{{ preg_replace('/[^\d+]/', '', $devPhone) }}" class="hover:text-white">{{ $devPhone }}</a></div>@endif
                    @if(!empty($devEmail))<div>MAIL: <a href="mailto:{{ $devEmail }}" class="hover:text-white">{{ $devEmail }}</a></div>@endif
                </div>
            </div>

            <!-- Col 2: Indexed Routes -->
            <div class="lg:col-span-2 p-7 space-y-3">
                <h4 class="text-[11px] font-mono font-bold uppercase tracking-widest text-white">// ROUTES</h4>
                <ul class="dev-footer-routes space-y-2 text-xs font-mono">
                    <li><a href="{{ route('home') }}" class="hover:text-[var(--theme-primary,#00ff88)] transition-colors"><span class="dev-route-idx">01.</span> Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-[var(--theme-primary,#00ff88)] transition-colors"><span class="dev-route-idx">02.</span> About</a></li>
                    <li><a href="{{ route('portfolio') }}" class="hover:text-[var(--theme-primary,#00ff88)] transition-colors"><span class="dev-route-idx">03.</span> Portfolio</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-[var(--theme-primary,#00ff88)] transition-colors"><span class="dev-route-idx">04.</span> Gallery</a></li>
                </ul>
            </div>

            <!-- Col 3: Docs & Channels -->
            <div class="lg:col-span-2 p-7 space-y-3">
                <h4 class="text-[11px] font-mono font-bold uppercase tracking-widest text-white">// {{ strtoupper($settings['footer_about_heading'] ?? 'DOCS') }}</h4>
                <ul class="dev-footer-routes space-y-2 text-xs font-mono">
                    <li><a href="{{ route('blog') }}" class="hover:text-[var(--theme-primary,#00ff88)] transition-colors"><span class="dev-route-idx">05.</span> Articles</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-[var(--theme-primary,#00ff88)] transition-colors"><span class="dev-route-idx">06.</span> FAQ</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-[var(--theme-primary,#00ff88)] transition-colors"><span class="dev-route-idx">07.</span> Contact</a></li>
                    <li><a href="{{ route('cv.download') }}" download class="hover:text-[var(--theme-primary,#00ff88)] transition-colors"><span class="dev-route-idx">08.</span> Resume CV</a></li>
                </ul>
            </div>

            <!-- Col 4: Subscribe & Social -->
            <div class="lg:col-span-4 p-7 space-y-4">
                <h4 class="text-[11px] font-mono font-bold uppercase tracking-widest text-white">// {{ strtoupper($settings['follow_title'] ?? 'CONNECT') }}</h4>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="email" name="email" required placeholder="dev@email.com"
                        class="flex-1 min-w-0 px-3.5 py-2.5 rounded-lg bg-[#050505] border border-white/10 text-xs font-mono text-white placeholder-neutral-600 focus:outline-none focus:border-[var(--theme-primary,#00ff88)]">
                    <button type="submit" class="px-4 py-2.5 rounded-lg bg-[var(--theme-primary,#00ff88)] text-[var(--theme-on-primary,#070707)] font-mono font-bold text-xs uppercase cursor-pointer hover:opacity-90">
                        {{ $settings['newsletter_btn_text'] ?? 'SUB' }}
                    </button>
                </form>
                @include('frontend.partials.social-links', [
                    'btnClass' => 'w-8 h-8 rounded-lg bg-[#121212] hover:bg-[var(--theme-primary,#00ff88)] text-neutral-300 hover:text-[var(--theme-on-primary,#070707)] border border-white/10 hover:border-[var(--theme-primary,#00ff88)] flex items-center justify-center transition-all'
                ])
            </div>
        </div>

        <!-- 3. Bottom Telemetry Colophon -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] font-mono text-neutral-500">
            <div>{{ $devCopyright }}</div>
            <div data-footer-clock data-clock-label="SYS_TIME">Loading local time...</div>
            <a href="#mainContent" onclick="event.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' });"
                class="hover:text-[var(--theme-primary,#00ff88)] transition-colors cursor-pointer">
                TOP &uarr;
            </a>
        </div>
    </div>

    <a href="#mainContent" id="backToTopBtn" onclick="event.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' });"
        class="fixed right-5 bottom-5 w-11 h-11 rounded-lg bg-[#111111] hover:bg-[var(--theme-primary,#00ff88)] text-[var(--theme-primary,#00ff88)] hover:text-[var(--theme-on-primary,#070707)] border border-white/15 flex items-center justify-center transition-all duration-300 shadow-2xl cursor-pointer z-50 opacity-0 invisible translate-y-4 pointer-events-none font-mono"
        title="Back to top" aria-label="Back to top">
        &uarr;
    </a>
</footer>
