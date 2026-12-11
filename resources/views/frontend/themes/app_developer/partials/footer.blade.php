<!-- =========================================================================
     APP DEVELOPER FOOTER — High-Contrast Condensed Bebas Neue Showcase
     100% Dynamic via SiteSetting & ThemeContent + Material Palette Reactive
     ========================================================================= -->
@php
    $appBrand = $settings['footer_logo_text'] ?? ($settings['site_logo_text'] ?? ($settings['site_name'] ?? 'Alex Rivera'));
    $appBio = $settings['footer_about_text'] ?? ($settings['footer_bio'] ?? 'Building native-speed iOS, Android, and full-stack cloud applications engineered for scale.');
    $appEmail = $settings['footer_email'] ?? ($settings['contact_email'] ?? ($settings['email'] ?? 'hello@portfolio.me'));
    $appPhone = $settings['footer_phone'] ?? ($settings['contact_phone'] ?? ($settings['phone_one'] ?? ''));
    $appAddress = strip_tags(str_replace(['<br>', '<br/>', '<br />'], ', ', $settings['footer_address'] ?? ($settings['contact_location'] ?? ($settings['location'] ?? ''))));
    $appCopyright = $settings['copyright_text'] ?? ('© ' . date('Y') . ' ' . ($settings['site_title'] ?? $appBrand) . '. All rights reserved.');
@endphp

<footer class="relative bg-[#050505] text-neutral-400 pt-20 pb-10 overflow-hidden font-['Plus_Jakarta_Sans'] border-t border-white/10">
    <!-- Top Accent Glow -->
    <div class="absolute top-0 left-0 w-96 h-96 rounded-full blur-[160px] opacity-15 pointer-events-none" style="background: var(--theme-primary, #ff0033);"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-12">

        <!-- 1. Massive Bebas Neue Display Callout -->
        <div class="border-l-4 pl-6 sm:pl-8 py-2 flex flex-col lg:flex-row lg:items-end justify-between gap-8" style="border-color: var(--theme-primary, #ff0033);">
            <div class="space-y-2 max-w-3xl">
                <span class="text-xs font-mono font-bold uppercase tracking-widest" style="color: var(--theme-primary, #ff0033);">
                    {{ $settings['contact_tag'] ?? '// NEXT RELEASE' }}
                </span>
                <h2 class="text-4xl sm:text-6xl lg:text-7xl font-headline uppercase tracking-wider text-white leading-[0.95]">
                    {{ $settings['contact_title'] ?? "LET'S BUILD YOUR NEXT APP" }}
                </h2>
                @if(!empty($settings['quote_text']))
                    <p class="text-xs text-neutral-400 italic pt-1">"{{ $settings['quote_text'] }}" @if(!empty($settings['quote_author']))— {{ $settings['quote_author'] }}@endif</p>
                @endif
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('contact') }}" class="theme-action-btn px-7 py-3.5 rounded-md font-headline text-lg tracking-widest uppercase">
                    {{ $settings['contact_cta_text'] ?? 'LAUNCH PROJECT' }} &rarr;
                </a>
                <button type="button" onclick="copyFooterEmail('{{ $appEmail }}', this)"
                    class="px-4 py-3 rounded-md bg-[#111111] border border-white/10 hover:border-[var(--theme-primary,#ff0033)] text-xs font-mono text-neutral-300 cursor-pointer transition-all">
                    <span>{{ $appEmail }}</span> <span class="copy-badge ml-1 opacity-70">copy</span>
                </button>
            </div>
        </div>

        <!-- 2. Asymmetric 5/7 Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 py-10 border-y border-white/10">
            <!-- Left 5 Cols: Brand & Contact Info -->
            <div class="lg:col-span-5 space-y-4">
                <div class="font-headline text-3xl tracking-widest text-white uppercase">
                    {{ $appBrand }}<span style="color: var(--theme-primary, #ff0033);">.</span>
                </div>
                <p class="text-xs sm:text-sm text-neutral-400 leading-relaxed max-w-md">{{ $appBio }}</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-xs font-mono">
                    @if(!empty($appPhone))
                        <div class="p-3 rounded-md bg-[#0d0d0d] border border-white/5">
                            <span class="text-[10px] text-neutral-500 block uppercase">Direct Line</span>
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $appPhone) }}" class="text-white hover:text-[var(--theme-primary,#ff0033)]">{{ $appPhone }}</a>
                        </div>
                    @endif
                    @if(!empty($appAddress))
                        <div class="p-3 rounded-md bg-[#0d0d0d] border border-white/5">
                            <span class="text-[10px] text-neutral-500 block uppercase">Base</span>
                            <span class="text-white">{{ $appAddress }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right 7 Cols: Directory + Newsletter & Socials -->
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-12 gap-8">
                <div class="sm:col-span-5 space-y-3">
                    <h4 class="text-xs font-mono font-bold uppercase tracking-widest text-white">{{ $settings['footer_about_heading'] ?? 'Directory' }}</h4>
                    <ul class="grid grid-cols-2 gap-2 text-xs font-display font-semibold uppercase tracking-wide">
                        <li><a href="{{ route('home') }}" class="hover:text-[var(--theme-primary,#ff0033)]">Home</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-[var(--theme-primary,#ff0033)]">About</a></li>
                        <li><a href="{{ route('portfolio') }}" class="hover:text-[var(--theme-primary,#ff0033)]">Works</a></li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-[var(--theme-primary,#ff0033)]">Gallery</a></li>
                        <li><a href="{{ route('blog') }}" class="hover:text-[var(--theme-primary,#ff0033)]">Blog</a></li>
                        <li><a href="{{ route('faq') }}" class="hover:text-[var(--theme-primary,#ff0033)]">FAQ</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-[var(--theme-primary,#ff0033)]">Contact</a></li>
                        <li><a href="{{ route('cv.download') }}" download class="hover:text-[var(--theme-primary,#ff0033)]">CV PDF</a></li>
                    </ul>
                </div>

                <div class="sm:col-span-7 space-y-4">
                    <h4 class="text-xs font-mono font-bold uppercase tracking-widest text-white">{{ $settings['follow_title'] ?? 'Release Feed' }}</h4>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="email" name="email" required placeholder="Enter email for updates..."
                            class="flex-1 min-w-0 px-3.5 py-2.5 rounded-md bg-[#0e0e0e] border border-white/10 text-xs text-white placeholder-neutral-600 focus:outline-none focus:border-[var(--theme-primary,#ff0033)]">
                        <button type="submit" class="px-4 py-2.5 rounded-md bg-[var(--theme-primary,#ff0033)] text-[var(--theme-on-primary,#ffffff)] text-xs font-extrabold uppercase tracking-wider cursor-pointer hover:opacity-90">
                            {{ $settings['newsletter_btn_text'] ?? 'Subscribe' }}
                        </button>
                    </form>
                    @include('frontend.partials.social-links', [
                        'btnClass' => 'w-9 h-9 rounded-md bg-[#111111] hover:bg-[var(--theme-primary,#ff0033)] text-neutral-300 hover:text-[var(--theme-on-primary,#ffffff)] border border-white/10 hover:border-[var(--theme-primary,#ff0033)] flex items-center justify-center transition-all'
                    ])
                </div>
            </div>
        </div>

        <!-- 3. Bottom Strip -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-mono text-neutral-500">
            <div>{{ $appCopyright }}</div>
            <div class="flex items-center gap-4">
                @if(!empty($settings['footer_credits']))<span>{{ $settings['footer_credits'] }}</span>@endif
                <a href="#mainContent" onclick="event.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' });" class="hover:text-[var(--theme-primary,#ff0033)] transition-colors cursor-pointer">TOP &uarr;</a>
            </div>
        </div>
    </div>

    <a href="#mainContent" id="backToTopBtn" onclick="event.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' });"
        class="fixed right-5 bottom-5 w-11 h-11 rounded-md bg-[#121212] hover:bg-[var(--theme-primary,#ff0033)] text-[var(--theme-primary,#ff0033)] hover:text-white border border-white/15 flex items-center justify-center transition-all duration-300 shadow-2xl cursor-pointer z-50 opacity-0 invisible translate-y-4 pointer-events-none"
        title="Back to top" aria-label="Back to top">
        &uarr;
    </a>
</footer>
