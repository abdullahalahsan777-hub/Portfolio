<!-- =========================================================================
     LARAVEL DEVELOPER FOOTER — Kinetic Cyber Statement + Water-Reflection Wordmark
     100% Dynamic via SiteSetting & ThemeContent + Material Palette Reactive
     ========================================================================= -->
@php
    $siteName = $settings['footer_logo_text'] ?? ($settings['site_logo_text'] ?? ($settings['site_name'] ?? ($settings['site_title'] ?? 'abdullah ahsan')));
    $siteEmail = $settings['footer_email'] ?? ($settings['contact_email'] ?? ($settings['email'] ?? 'abdullahalahsan@hotmail.com'));
    $sitePhone = $settings['footer_phone'] ?? ($settings['contact_phone'] ?? ($settings['phone_one'] ?? '+8801718926673'));
    $siteLocation = $settings['footer_address'] ?? ($settings['contact_location'] ?? ($settings['location'] ?? ''));
    $siteBio = $settings['footer_about_text'] ?? ($settings['footer_bio'] ?? ($settings['about_software'] ?? 'Full-Stack Laravel architect engineering resilient backends, RESTful APIs, and modern enterprise web systems.'));
    $cleanLocation = strip_tags(str_replace(['<br>', '<br/>', '<br />'], ', ', $siteLocation));
    $larCopyright = $settings['copyright_text'] ?? ('© ' . date('Y') . ' ' . ($settings['site_title'] ?? $siteName) . '. All rights reserved.');
    $larWatermark = $settings['footer_watermark'] ?? $siteName;
@endphp

<footer class="relative bg-[#050505] text-[#999999] pt-20 pb-12 overflow-hidden font-['Plus_Jakarta_Sans'] border-t border-white/[0.08]">
    <!-- Ambient Radial Glow -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[850px] h-[350px] bg-[var(--theme-primary,#00e5ff)]/[0.07] rounded-full blur-[170px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-14">

        <!-- 1. Kinetic Hero Statement -->
        <div class="space-y-6">
            <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-white/[0.03] border border-white/10 text-xs font-mono text-neutral-300">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[var(--theme-primary,#00e5ff)] opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-[var(--theme-primary,#00e5ff)]"></span>
                </span>
                <span class="tracking-wide">{{ $settings['about_badge_text'] ?? 'Available for enterprise systems & contracts' }}</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end justify-between">
                <div class="lg:col-span-8 space-y-4">
                    <h2 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight font-['Outfit'] leading-[1.1]">
                        Have an ambitious vision?<br>
                        <span class="laravel-footer-headline text-transparent bg-clip-text">
                            {{ $settings['contact_title'] ?? "Let's build something exceptional." }}
                        </span>
                    </h2>
                    <p class="text-sm sm:text-base text-neutral-400 max-w-2xl leading-relaxed">
                        {{ $settings['contact_subtitle'] ?? $siteBio }}
                    </p>
                </div>

                <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col items-start lg:items-end gap-3.5">
                    <a href="{{ route('contact') }}"
                        class="footer-initiate-btn group inline-flex items-center gap-3 px-8 py-4 rounded-full bg-[var(--theme-primary,#00e5ff)] text-[var(--theme-on-primary,#000000)] font-bold text-xs uppercase tracking-wider transition-all duration-300">
                        <span>{{ $settings['contact_cta_text'] ?? 'Initiate Project' }}</span>
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>

                    <button type="button" onclick="copyFooterEmail('{{ $siteEmail }}', this)"
                        class="group inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-white/[0.03] hover:bg-white/[0.08] border border-white/10 hover:border-[var(--theme-primary,#00e5ff)]/40 text-xs font-mono text-neutral-300 hover:text-white transition-all cursor-pointer">
                        <span>{{ $siteEmail }}</span>
                        <span class="copy-badge ml-1 text-[10px] text-neutral-400 group-hover:text-[var(--theme-primary,#00e5ff)] transition-colors">copy</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- 2. Reflective Brand Watermark Horizon -->
        <div class="py-12 sm:py-16 border-y border-white/[0.08] overflow-hidden select-none pointer-events-none text-center relative bg-gradient-to-b from-transparent via-white/[0.01] to-transparent">
            <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 h-[1px] pointer-events-none"
                style="background: linear-gradient(90deg, transparent, var(--theme-primary, #00e5ff), transparent); opacity: 0.35;"></div>
            <span class="font-['Outfit'] font-black uppercase tracking-[-0.03em] leading-[0.95] inline-block max-w-full truncate px-2 text-white/[0.16] select-none"
                style="font-size: clamp(1.75rem, 7.5vw, 6.2rem); -webkit-box-reflect: below -0.22em linear-gradient(transparent 35%, rgba(255, 255, 255, 0.22));">
                {{ $larWatermark }}
            </span>
        </div>

        <!-- 3. 4-Column Cyber Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8 pb-12 border-b border-white/[0.08]">
            <div class="lg:col-span-4 space-y-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 group">
                    <div class="w-8 h-8 rounded-lg bg-[var(--theme-primary,#00e5ff)] text-[var(--theme-on-primary,#000000)] flex items-center justify-center font-black text-sm shadow-md">
                        &#9672;
                    </div>
                    <span class="text-2xl font-black tracking-tight text-white font-['Outfit'] lowercase">
                        {{ $siteName }}<span class="text-[var(--theme-primary,#00e5ff)] inline-block font-black text-3xl leading-none">.</span>
                    </span>
                </a>
                <p class="text-xs sm:text-sm text-neutral-400 leading-relaxed max-w-sm">{{ $siteBio }}</p>
                <div class="space-y-2 text-xs text-neutral-400 pt-2 font-mono">
                    @if(!empty($cleanLocation))<div class="text-neutral-300">{{ $cleanLocation }}</div>@endif
                    @if(!empty($sitePhone))<div><a href="tel:{{ preg_replace('/[^\d+]/', '', $sitePhone) }}" class="text-neutral-300 hover:text-[var(--theme-primary,#00e5ff)] transition-colors">{{ $sitePhone }}</a></div>@endif
                    @if(!empty($siteEmail))<div><a href="mailto:{{ $siteEmail }}" class="text-neutral-300 hover:text-[var(--theme-primary,#00e5ff)] transition-colors">{{ $siteEmail }}</a></div>@endif
                </div>
            </div>

            <div class="lg:col-span-2 space-y-4">
                <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-white">{{ $settings['footer_about_heading'] ?? 'Sitemap' }}</h4>
                <ul class="space-y-2 text-xs text-neutral-400">
                    <li><a href="{{ route('home') }}" class="hover:text-[var(--theme-primary,#00e5ff)] transition-colors">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-[var(--theme-primary,#00e5ff)] transition-colors">About</a></li>
                    <li><a href="{{ route('portfolio') }}" class="hover:text-[var(--theme-primary,#00e5ff)] transition-colors">Portfolio</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-[var(--theme-primary,#00e5ff)] transition-colors">Gallery</a></li>
                    <li><a href="{{ route('blog') }}" class="hover:text-[var(--theme-primary,#00e5ff)] transition-colors">Articles</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-[var(--theme-primary,#00e5ff)] transition-colors">FAQ</a></li>
                    <li><a href="{{ route('contact') }}" class="text-white hover:text-[var(--theme-primary,#00e5ff)] font-semibold transition-colors">Contact</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2 space-y-4">
                <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-white">Network</h4>
                <ul class="space-y-2 text-xs text-neutral-400">
                    @if(!empty($settings['social_github']))<li><a href="{{ $settings['social_github'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[var(--theme-primary,#00e5ff)]">GitHub</a></li>@endif
                    @if(!empty($settings['social_linkedin']))<li><a href="{{ $settings['social_linkedin'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[var(--theme-primary,#00e5ff)]">LinkedIn</a></li>@endif
                    @if(!empty($settings['social_twitter']))<li><a href="{{ $settings['social_twitter'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[var(--theme-primary,#00e5ff)]">Twitter / X</a></li>@endif
                    @if(!empty($settings['social_behance']))<li><a href="{{ $settings['social_behance'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[var(--theme-primary,#00e5ff)]">Behance</a></li>@endif
                    @if(!empty($settings['social_facebook']))<li><a href="{{ $settings['social_facebook'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[var(--theme-primary,#00e5ff)]">Facebook</a></li>@endif
                </ul>
            </div>

            <div class="lg:col-span-4 space-y-4">
                <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-white">{{ $settings['follow_title'] ?? 'System Dispatch' }}</h4>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="space-y-2 pt-1">
                    @csrf
                    <div class="relative flex items-center">
                        <input type="email" name="email" required placeholder="Enter your email address..."
                            class="w-full pl-4 pr-12 py-3 rounded-xl bg-white/[0.04] border border-white/10 text-xs text-white placeholder-neutral-500 focus:outline-none focus:border-[var(--theme-primary,#00e5ff)]/60 transition-all">
                        <button type="submit"
                            class="absolute right-1.5 w-9 h-9 rounded-lg bg-[var(--theme-primary,#00e5ff)] hover:opacity-90 text-[var(--theme-on-primary,#000000)] flex items-center justify-center transition-transform hover:scale-105 cursor-pointer"
                            title="{{ $settings['newsletter_btn_text'] ?? 'Subscribe' }}">
                            &rarr;
                        </button>
                    </div>
                </form>
                <div class="pt-3 border-t border-white/[0.06]">
                    @include('frontend.partials.social-links')
                </div>
            </div>
        </div>

        <!-- 4. Cyber Colophon Bar -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-mono text-neutral-400 pt-2">
            <div>{{ $larCopyright }}</div>
            <div class="flex items-center gap-2 text-[11px] text-neutral-400">
                <span class="w-1.5 h-1.5 rounded-full bg-[var(--theme-primary,#00e5ff)] animate-pulse"></span>
                <span id="footer-lar-clock" data-clock-label="{{ $cleanLocation ?: 'Local Time' }}">Loading local time...</span>
            </div>
            <div>
                <a href="#mainContent" onclick="event.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' });"
                    class="hover:text-[var(--theme-primary,#00e5ff)] transition-colors cursor-pointer">
                    Back to top &uarr;
                </a>
            </div>
        </div>
    </div>

    <a href="#mainContent" id="backToTopBtn" onclick="event.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' });"
        class="fixed right-4 sm:right-6 md:right-10 bottom-4 sm:bottom-6 md:bottom-10 w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-[#141414] hover:bg-[var(--theme-primary,#00e5ff)] text-[var(--theme-primary,#00e5ff)] hover:text-[var(--theme-on-primary,#000000)] border border-white/15 hover:border-[var(--theme-primary,#00e5ff)] flex items-center justify-center transition-all duration-300 shadow-2xl shadow-black/80 cursor-pointer z-50 opacity-0 invisible translate-y-4 pointer-events-none"
        title="Back to top" aria-label="Back to top">
        &uarr;
    </a>
</footer>
