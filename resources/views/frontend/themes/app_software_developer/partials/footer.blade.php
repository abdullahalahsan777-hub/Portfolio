<!-- =========================================================================
     APP & SOFTWARE DEVELOPER FOOTER — Dual-Mode Industrial Blueprint Grid
     100% Dynamic via SiteSetting & ThemeContent + Material Palette Reactive
     ========================================================================= -->
@php
    $swBrand = $settings['footer_logo_text'] ?? ($settings['site_logo_text'] ?? ($settings['site_name'] ?? 'Tanu'));
    $swBio = $settings['footer_about_text'] ?? ($settings['footer_bio'] ?? 'Architecting reliable cloud applications, resilient services, and precision user interfaces.');
    $swEmail = $settings['footer_email'] ?? ($settings['contact_email'] ?? ($settings['email'] ?? 'hello@portfolio.me'));
    $swPhone = $settings['footer_phone'] ?? ($settings['contact_phone'] ?? ($settings['phone_one'] ?? ''));
    $swAddress = strip_tags(str_replace(['<br>', '<br/>', '<br />'], ', ', $settings['footer_address'] ?? ($settings['contact_location'] ?? ($settings['location'] ?? ''))));
    $swCopyright = $settings['copyright_text'] ?? ('© ' . date('Y') . ' ' . ($settings['site_title'] ?? $swBrand) . '. All rights reserved.');
@endphp

<footer class="relative bg-slate-100 dark:bg-[#060606] text-slate-600 dark:text-neutral-400 pt-16 pb-10 overflow-hidden font-['Plus_Jakarta_Sans'] border-t border-black/10 dark:border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-12">

        <!-- 1. Bracketed Collaboration Header Bar -->
        <div class="p-7 sm:p-9 rounded-2xl bg-white dark:bg-[#0c0c0c] border border-black/10 dark:border-white/10 flex flex-col lg:flex-row lg:items-center justify-between gap-6 shadow-sm dark:shadow-none">
            <div class="space-y-2 max-w-2xl">
                <span class="badge-bracket-orange">{{ $settings['contact_tag'] ?? 'SYSTEM COLLABORATION' }}</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 dark:text-white font-display tracking-tight">
                    {{ $settings['contact_title'] ?? 'Ready to architect your next software platform?' }}
                </h2>
                @if(!empty($settings['quote_text']))
                    <p class="text-xs font-mono text-slate-500 dark:text-neutral-400">"{{ $settings['quote_text'] }}"</p>
                @endif
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('contact') }}" class="theme-action-btn px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-wider">
                    <span>{{ $settings['contact_cta_text'] ?? 'Initiate Project' }}</span>
                    <span>&rarr;</span>
                </a>
                <button type="button" onclick="copyFooterEmail('{{ $swEmail }}', this)"
                    class="px-4 py-3 rounded-xl bg-slate-100 dark:bg-white/[0.05] border border-black/10 dark:border-white/10 text-xs font-mono text-slate-800 dark:text-neutral-200 cursor-pointer">
                    <span>{{ $swEmail }}</span> <span class="copy-badge opacity-70 ml-1">copy</span>
                </button>
            </div>
        </div>

        <!-- 2. Blueprint 4-Column Structure -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 pb-10 border-b border-black/10 dark:border-white/10">
            <div class="lg:col-span-4 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded bg-[var(--theme-primary,#ff6b00)] text-[var(--theme-on-primary,#ffffff)] font-mono font-black text-xs">[{{ strtoupper(substr($swBrand, 0, 1)) }}]</span>
                    <span class="text-xl font-extrabold text-slate-900 dark:text-white font-display">{{ $swBrand }}</span>
                </div>
                <p class="text-xs sm:text-sm leading-relaxed">{{ $swBio }}</p>
                <div class="space-y-1 text-xs font-mono">
                    @if(!empty($swAddress))<div>[LOC] {{ $swAddress }}</div>@endif
                    @if(!empty($swPhone))<div>[TEL] <a href="tel:{{ preg_replace('/[^\d+]/', '', $swPhone) }}" class="hover:text-[var(--theme-primary,#ff6b00)]">{{ $swPhone }}</a></div>@endif
                </div>
            </div>

            <div class="lg:col-span-2 space-y-3">
                <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-900 dark:text-white">[ Pages ]</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('home') }}" class="hover:text-[var(--theme-primary,#ff6b00)] transition-colors">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-[var(--theme-primary,#ff6b00)] transition-colors">About</a></li>
                    <li><a href="{{ route('portfolio') }}" class="hover:text-[var(--theme-primary,#ff6b00)] transition-colors">Portfolio</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-[var(--theme-primary,#ff6b00)] transition-colors">Gallery</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2 space-y-3">
                <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-900 dark:text-white">[ Resources ]</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('blog') }}" class="hover:text-[var(--theme-primary,#ff6b00)] transition-colors">Articles</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-[var(--theme-primary,#ff6b00)] transition-colors">FAQ</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-[var(--theme-primary,#ff6b00)] transition-colors">Contact</a></li>
                    <li><a href="{{ route('cv.download') }}" download class="hover:text-[var(--theme-primary,#ff6b00)] transition-colors">Download CV</a></li>
                </ul>
            </div>

            <div class="lg:col-span-4 space-y-4">
                <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-slate-900 dark:text-white">[ {{ $settings['follow_title'] ?? 'Engineering Updates' }} ]</h4>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="email" name="email" required placeholder="Email address..."
                        class="flex-1 min-w-0 px-3.5 py-2.5 rounded-xl bg-white dark:bg-[#0c0c0c] border border-black/10 dark:border-white/10 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-[var(--theme-primary,#ff6b00)]">
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-[var(--theme-primary,#ff6b00)] text-[var(--theme-on-primary,#ffffff)] text-xs font-bold uppercase cursor-pointer">
                        {{ $settings['newsletter_btn_text'] ?? 'Join' }}
                    </button>
                </form>
                @include('frontend.partials.social-links', [
                    'btnClass' => 'w-9 h-9 rounded-xl bg-white dark:bg-[#121212] hover:bg-[var(--theme-primary,#ff6b00)] text-slate-700 dark:text-neutral-300 hover:text-[var(--theme-on-primary,#ffffff)] border border-black/10 dark:border-white/10 flex items-center justify-center transition-all'
                ])
            </div>
        </div>

        <!-- 3. Bottom Strip -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-mono">
            <div>{{ $swCopyright }}</div>
            <div class="flex items-center gap-4">
                @if(!empty($settings['footer_credits']))<span>{{ $settings['footer_credits'] }}</span>@endif
                <a href="#mainContent" onclick="event.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' });" class="hover:text-[var(--theme-primary,#ff6b00)] transition-colors cursor-pointer">Back to top &uarr;</a>
            </div>
        </div>
    </div>

    <a href="#mainContent" id="backToTopBtn" onclick="event.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' });"
        class="fixed right-5 bottom-5 w-11 h-11 rounded-xl bg-white dark:bg-[#141414] hover:bg-[var(--theme-primary,#ff6b00)] text-[var(--theme-primary,#ff6b00)] hover:text-white border border-black/10 dark:border-white/15 flex items-center justify-center transition-all duration-300 shadow-2xl cursor-pointer z-50 opacity-0 invisible translate-y-4 pointer-events-none"
        title="Back to top" aria-label="Back to top">
        &uarr;
    </a>
</footer>
