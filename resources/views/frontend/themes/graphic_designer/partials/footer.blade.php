<!-- =========================================================================
     GRAPHIC DESIGNER FOOTER — Cosmic Atelier Bento & Creative Watermark Layout
     100% Dynamic via SiteSetting & ThemeContent + Material Palette Reactive
     ========================================================================= -->
@php
    $gdBrand = $settings['footer_logo_text'] ?? ($settings['site_logo_text'] ?? ($settings['site_name'] ?? 'Studio'));
    $gdBio = $settings['footer_about_text'] ?? ($settings['footer_bio'] ?? 'Crafting visual brand identities, tactile packaging systems, and memorable design storytelling.');
    $gdEmail = $settings['footer_email'] ?? ($settings['contact_email'] ?? ($settings['email'] ?? 'hello@portfolio.me'));
    $gdPhone = $settings['footer_phone'] ?? ($settings['contact_phone'] ?? ($settings['phone_one'] ?? ''));
    $gdAddress = strip_tags(str_replace(['<br>', '<br/>', '<br />'], ', ', $settings['footer_address'] ?? ($settings['contact_location'] ?? ($settings['location'] ?? ''))));
    $gdQuote = $settings['quote_text'] ?? 'Design is the silent ambassador of your brand.';
    $gdAuthor = $settings['quote_author'] ?? 'Paul Rand';
    $gdCopyright = $settings['copyright_text'] ?? ('© ' . date('Y') . ' ' . ($settings['site_title'] ?? $gdBrand) . '. All rights reserved.');
@endphp

<footer class="relative bg-[#090714] text-slate-400 pt-20 pb-10 overflow-hidden font-['Inter'] border-t border-[var(--theme-primary,#7c3aed)]/20">
    <!-- Subtle Cosmic Flower Accent Glow -->
    <div class="absolute -top-28 right-10 w-[420px] h-[420px] rounded-full blur-[160px] opacity-20 pointer-events-none" style="background: var(--theme-primary, #7c3aed);"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-12">

        <!-- 1. Editorial Studio Quote & CTA Banner -->
        <div class="p-8 sm:p-10 rounded-3xl bg-[#130e27]/90 border border-white/10 backdrop-blur-xl flex flex-col lg:flex-row lg:items-center justify-between gap-8 shadow-2xl">
            <div class="space-y-3 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-[11px] font-mono" style="color: var(--theme-primary, #c084fc);">
                    <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background-color: var(--theme-primary, #c084fc);"></span>
                    <span>{{ $settings['contact_tag'] ?? 'CREATIVE COLLABORATION' }}</span>
                </div>
                <blockquote class="text-xl sm:text-3xl font-bold text-white font-['Poppins'] leading-snug tracking-tight">
                    “{{ trim($gdQuote, " \t\n\r\0\x0B\"'“”") }}”
                </blockquote>
                @if(!empty($gdAuthor))
                    <p class="text-xs font-mono text-slate-400">— {{ $gdAuthor }}</p>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row lg:flex-col items-start lg:items-end gap-3 shrink-0">
                <a href="{{ route('contact') }}" class="gd-btn-primary px-7 py-3.5 text-xs uppercase tracking-wider">
                    <span>{{ $settings['contact_cta_text'] ?? 'Start Creative Brief' }}</span>
                    <span>&rarr;</span>
                </a>
                <button type="button" onclick="copyFooterEmail('{{ $gdEmail }}', this)"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/[0.04] hover:bg-white/[0.09] border border-white/10 text-xs font-mono text-slate-300 cursor-pointer transition-all">
                    <span>{{ $gdEmail }}</span>
                    <span class="copy-badge text-[10px] opacity-70">copy</span>
                </button>
            </div>
        </div>

        <!-- 2. Three-Card Studio Atelier Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 pb-10 border-b border-white/[0.08]">
            <!-- Studio Brand Card -->
            <div class="lg:col-span-4 space-y-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-[var(--theme-primary,#7c3aed)] text-[var(--theme-on-primary,#ffffff)] flex items-center justify-center font-bold shadow-md">
                        ✦
                    </div>
                    <span class="text-xl font-bold text-white font-['Poppins']">{{ $gdBrand }}</span>
                </a>
                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">{{ $gdBio }}</p>
                <div class="space-y-1.5 text-xs font-mono text-slate-400 pt-1">
                    @if(!empty($gdAddress))<p><span style="color: var(--theme-primary, #c084fc);">&#9679;</span> {{ $gdAddress }}</p>@endif
                    @if(!empty($gdPhone))<p><a href="tel:{{ preg_replace('/[^\d+]/', '', $gdPhone) }}" class="hover:text-white transition-colors">{{ $gdPhone }}</a></p>@endif
                    @if(!empty($gdEmail))<p><a href="mailto:{{ $gdEmail }}" class="hover:text-white transition-colors">{{ $gdEmail }}</a></p>@endif
                </div>
            </div>

            <!-- Studio Links -->
            <div class="lg:col-span-4 grid grid-cols-2 gap-6">
                <div class="space-y-3">
                    <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-white">{{ $settings['footer_about_heading'] ?? 'Studio' }}</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('home') }}" class="hover:text-[var(--theme-primary,#c084fc)] transition-colors">Home</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-[var(--theme-primary,#c084fc)] transition-colors">About</a></li>
                        <li><a href="{{ route('portfolio') }}" class="hover:text-[var(--theme-primary,#c084fc)] transition-colors">Works</a></li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-[var(--theme-primary,#c084fc)] transition-colors">Gallery</a></li>
                    </ul>
                </div>
                <div class="space-y-3">
                    <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-white">Explore</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('blog') }}" class="hover:text-[var(--theme-primary,#c084fc)] transition-colors">Journal</a></li>
                        <li><a href="{{ route('faq') }}" class="hover:text-[var(--theme-primary,#c084fc)] transition-colors">FAQ</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-[var(--theme-primary,#c084fc)] transition-colors">Contact</a></li>
                        <li><a href="{{ route('cv.download') }}" download class="hover:text-[var(--theme-primary,#c084fc)] transition-colors">Download CV</a></li>
                    </ul>
                </div>
            </div>

            <!-- Journal Newsletter & Social Pills -->
            <div class="lg:col-span-4 space-y-4">
                <h4 class="text-xs font-mono font-bold uppercase tracking-wider text-white">{{ $settings['follow_title'] ?? 'Creative Dispatch' }}</h4>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="relative flex items-center">
                    @csrf
                    <input type="email" name="email" required placeholder="Subscribe with email..."
                        class="w-full pl-4 pr-28 py-3 rounded-full bg-white/[0.04] border border-white/10 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-[var(--theme-primary,#7c3aed)]">
                    <button type="submit"
                        class="absolute right-1.5 px-4 py-1.5 rounded-full bg-[var(--theme-primary,#7c3aed)] text-[var(--theme-on-primary,#ffffff)] text-[11px] font-bold uppercase tracking-wider cursor-pointer hover:opacity-90 transition-opacity">
                        {{ $settings['newsletter_btn_text'] ?? 'Join' }}
                    </button>
                </form>
                <div class="pt-2">
                    @include('frontend.partials.social-links', [
                        'btnClass' => 'w-9 h-9 rounded-full bg-white/[0.05] hover:bg-[var(--theme-primary,#7c3aed)] text-slate-300 hover:text-[var(--theme-on-primary,#ffffff)] border border-white/10 hover:border-[var(--theme-primary,#7c3aed)] flex items-center justify-center transition-all duration-300'
                    ])
                </div>
            </div>
        </div>

        <!-- 3. Faint Studio Watermark + Bottom Colophon -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-mono text-slate-500">
            <div>{{ $gdCopyright }}</div>
            <div class="flex items-center gap-4">
                @if(!empty($settings['footer_credits']))
                    <span>Crafted by <strong class="text-slate-300">{{ $settings['footer_credits'] }}</strong></span>
                @endif
                <a href="#mainContent" onclick="event.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' });"
                    class="hover:text-[var(--theme-primary,#c084fc)] transition-colors cursor-pointer">
                    Back to top &uarr;
                </a>
            </div>
        </div>
    </div>

    <a href="#mainContent" id="backToTopBtn" onclick="event.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' });"
        class="fixed right-5 bottom-5 w-11 h-11 rounded-full bg-[#150f2c] hover:bg-[var(--theme-primary,#7c3aed)] text-[var(--theme-primary,#c084fc)] hover:text-[var(--theme-on-primary,#ffffff)] border border-white/15 flex items-center justify-center transition-all duration-300 shadow-2xl cursor-pointer z-50 opacity-0 invisible translate-y-4 pointer-events-none"
        title="Back to top" aria-label="Back to top">
        &uarr;
    </a>
</footer>
