<!-- =========================================================================
     UI/UX DESIGNER FOOTER — Bold Marquee Strip + Modular Obsidian Bento Cards
     100% Dynamic via SiteSetting & ThemeContent + Material Palette Reactive
     ========================================================================= -->
@php
    $uiBrand = $settings['footer_logo_text'] ?? ($settings['site_logo_text'] ?? ($settings['site_name'] ?? 'Portfo.'));
    $uiBio = $settings['footer_about_text'] ?? ($settings['footer_bio'] ?? 'Designing intuitive product experiences, design systems, and research-driven interfaces.');
    $uiEmail = $settings['footer_email'] ?? ($settings['contact_email'] ?? ($settings['email'] ?? 'hello@portfolio.me'));
    $uiPhone = $settings['footer_phone'] ?? ($settings['contact_phone'] ?? ($settings['phone_one'] ?? ''));
    $uiAddress = strip_tags(str_replace(['<br>', '<br/>', '<br />'], ', ', $settings['footer_address'] ?? ($settings['contact_location'] ?? ($settings['location'] ?? ''))));
    $uiMarquee = $settings['marquee_text'] ?? 'USER RESEARCH ✦ PRODUCT DESIGN ✦ INTERACTION SYSTEMS ✦ VISUAL CRAFT ✦ DESIGN OPS';
    $uiCopyright = $settings['copyright_text'] ?? ('© ' . date('Y') . ' ' . ($settings['site_title'] ?? $uiBrand) . '. All rights reserved.');
@endphp

<footer class="relative bg-[#060606] text-neutral-400 pt-10 pb-10 overflow-hidden font-['Plus_Jakarta_Sans'] border-t border-white/10">

    <!-- 1. Signature Kinetic Accent Ticker Strip -->
    <div class="uiux-footer-marquee w-full overflow-hidden border-y border-white/10 py-3.5 mb-12 bg-[#0d0d0d]">
        <div class="uiux-footer-marquee-track whitespace-nowrap flex items-center gap-8 text-xs font-mono font-bold uppercase tracking-[0.2em]" style="color: var(--theme-primary, #ccff00);">
            <span>{{ $uiMarquee }}</span>
            <span class="opacity-40">&bull;</span>
            <span>{{ $uiMarquee }}</span>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-8">

        <!-- 2. Modular 3-Card Bento Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6">
            <!-- Bento Card 1: Brand & Philosophy (5 cols) -->
            <div class="lg:col-span-5 p-7 sm:p-8 rounded-3xl bg-[#111111] border border-white/10 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <div class="flex items-center gap-2.5">
                        <span class="text-xl font-bold font-mono" style="color: var(--theme-primary, #ccff00);">&#10022;</span>
                        <span class="text-2xl font-extrabold text-white font-['Outfit'] tracking-tight">{{ $uiBrand }}</span>
                    </div>
                    <p class="text-xs sm:text-sm text-neutral-400 leading-relaxed">{{ $uiBio }}</p>
                    @if(!empty($settings['quote_text']))
                        <p class="text-xs italic text-neutral-500 border-l-2 pl-3" style="border-color: var(--theme-primary, #ccff00);">
                            “{{ trim($settings['quote_text'], " \t\n\r\0\x0B\"'“”") }}” @if(!empty($settings['quote_author']))— {{ $settings['quote_author'] }}@endif
                        </p>
                    @endif
                </div>
                <div class="pt-4 border-t border-white/10 flex flex-wrap items-center gap-3 text-xs font-mono">
                    <a href="mailto:{{ $uiEmail }}" class="hover:text-[var(--theme-primary,#ccff00)] transition-colors">{{ $uiEmail }}</a>
                    @if(!empty($uiPhone))<span class="text-white/20">&bull;</span><a href="tel:{{ preg_replace('/[^\d+]/', '', $uiPhone) }}" class="hover:text-[var(--theme-primary,#ccff00)]">{{ $uiPhone }}</a>@endif
                </div>
            </div>

            <!-- Bento Card 2: Quick Sitemap & Location (3 cols) -->
            <div class="lg:col-span-3 p-7 sm:p-8 rounded-3xl bg-[#111111] border border-white/10 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <h4 class="text-xs font-mono font-bold uppercase tracking-widest text-white">{{ $settings['footer_about_heading'] ?? 'Navigation' }}</h4>
                    <ul class="grid grid-cols-2 gap-y-2.5 gap-x-4 text-xs font-semibold">
                        <li><a href="{{ route('home') }}" class="hover:text-[var(--theme-primary,#ccff00)] transition-colors">Home</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-[var(--theme-primary,#ccff00)] transition-colors">About</a></li>
                        <li><a href="{{ route('portfolio') }}" class="hover:text-[var(--theme-primary,#ccff00)] transition-colors">Portfolio</a></li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-[var(--theme-primary,#ccff00)] transition-colors">Gallery</a></li>
                        <li><a href="{{ route('blog') }}" class="hover:text-[var(--theme-primary,#ccff00)] transition-colors">Blog</a></li>
                        <li><a href="{{ route('faq') }}" class="hover:text-[var(--theme-primary,#ccff00)] transition-colors">FAQ</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-[var(--theme-primary,#ccff00)] transition-colors">Contact</a></li>
                        <li><a href="{{ route('cv.download') }}" download class="hover:text-[var(--theme-primary,#ccff00)] transition-colors">Resume</a></li>
                    </ul>
                </div>
                @if(!empty($uiAddress))
                    <div class="pt-4 border-t border-white/10 text-[11px] font-mono text-neutral-500">
                        {{ $uiAddress }}
                    </div>
                @endif
            </div>

            <!-- Bento Card 3: Project Action, Newsletter & Socials (4 cols) -->
            <div class="lg:col-span-4 p-7 sm:p-8 rounded-3xl bg-[#111111] border border-white/10 flex flex-col justify-between space-y-5">
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="text-xs font-mono font-bold uppercase tracking-widest text-white">{{ $settings['follow_title'] ?? 'Design Notes' }}</h4>
                        <a href="{{ route('contact') }}" class="uiux-btn-primary py-1.5 px-4 text-[11px]">{{ $settings['contact_cta_text'] ?? 'Hire Me' }} &#8599;</a>
                    </div>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="relative flex items-center">
                        @csrf
                        <input type="email" name="email" required placeholder="Your email..."
                            class="w-full pl-4 pr-24 py-3 rounded-2xl bg-[#080808] border border-white/10 text-xs text-white placeholder-neutral-500 focus:outline-none focus:border-[var(--theme-primary,#ccff00)]">
                        <button type="submit" class="absolute right-1.5 px-3.5 py-1.5 rounded-xl bg-[var(--theme-primary,#ccff00)] text-[var(--theme-on-primary,#080808)] text-[11px] font-extrabold uppercase cursor-pointer">
                            {{ $settings['newsletter_btn_text'] ?? 'Send' }}
                        </button>
                    </form>
                </div>
                <div>
                    @include('frontend.partials.social-links', [
                        'btnClass' => 'w-9 h-9 rounded-full bg-[#080808] hover:bg-[var(--theme-primary,#ccff00)] text-neutral-300 hover:text-[var(--theme-on-primary,#080808)] border border-white/10 hover:border-[var(--theme-primary,#ccff00)] flex items-center justify-center transition-all duration-300'
                    ])
                </div>
            </div>
        </div>

        <!-- 3. Modular Bottom Bar -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2 text-xs font-mono text-neutral-500">
            <div>{{ $uiCopyright }}</div>
            <div class="flex items-center gap-4">
                @if(!empty($settings['footer_credits']))<span>{{ $settings['footer_credits'] }}</span>@endif
                <a href="#mainContent" onclick="event.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' });" class="hover:text-[var(--theme-primary,#ccff00)] transition-colors cursor-pointer">Scroll to top &uarr;</a>
            </div>
        </div>
    </div>

    <a href="#mainContent" id="backToTopBtn" onclick="event.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' });"
        class="fixed right-5 bottom-5 w-11 h-11 rounded-2xl bg-[#111111] hover:bg-[var(--theme-primary,#ccff00)] text-[var(--theme-primary,#ccff00)] hover:text-[var(--theme-on-primary,#080808)] border border-white/15 flex items-center justify-center transition-all duration-300 shadow-2xl cursor-pointer z-50 opacity-0 invisible translate-y-4 pointer-events-none"
        title="Back to top" aria-label="Back to top">
        &uarr;
    </a>
</footer>
