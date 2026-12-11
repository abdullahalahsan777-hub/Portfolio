<!-- =========================================================================
     DIGITAL DESIGNER & ILLUSTRATOR HEADER — Editorial Serif & Frosted Masthead
     Dual-Mode Silver-Stone Light/Dark + 100% Dynamic & Material Palette Reactive
     ========================================================================= -->
@php
    $digiEmail = $settings['contact_email'] ?? ($settings['email'] ?? 'hello@portfolio.me');
    $digiPhone = $settings['contact_phone'] ?? ($settings['phone_one'] ?? '+1 (555) 382-9012');
    $digiCtaText = $settings['hero_cta_text'] ?? ($settings['contact_cta_text'] ?? "Let's Chat");
    $digiCvText = $settings['about_cv_text'] ?? 'DOWNLOAD CV';
    $twoWordLogoImage = $settings['two_word_logo_image'] ?? null;
@endphp

<header id="mainHeader" class="sticky top-0 z-50 w-full transition-all duration-300 bg-[#cfd3d8]/88 dark:bg-[#16181d]/90 backdrop-blur-xl border-b border-black/10 dark:border-white/10 font-['Urbanist']">
    <!-- Delicate Top Editorial Strip -->
    <div class="hidden lg:block border-b border-black/[0.06] dark:border-white/[0.06] py-1.5 text-[11px] text-[#444955] dark:text-[#a0a6b2]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <div class="flex items-center gap-5">
                <a href="mailto:{{ $digiEmail }}" class="hover:text-[var(--theme-primary,#e26d9b)] transition-colors">{{ $digiEmail }}</a>
                <span class="opacity-40">&bull;</span>
                <a href="tel:{{ preg_replace('/[^\d+]/', '', $digiPhone) }}" class="font-mono hover:text-[var(--theme-primary,#e26d9b)] transition-colors">{{ $digiPhone }}</a>
            </div>
            <div class="flex items-center gap-4">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/60 dark:bg-white/10 text-[#111215] dark:text-white font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #e26d9b);"></span>
                            <span>Atelier Admin</span>
                        </a>
                    @endif
                @endauth
                <a href="{{ route('cv.download') }}" download class="font-bold uppercase tracking-wider hover:underline" style="color: var(--theme-primary, #e26d9b);">
                    {{ $digiCvText }} &#8595;
                </a>
            </div>
        </div>
    </div>

    <!-- Main Gallery Masthead: Left Nav | Center Serif Brand | Right Nav + CTA -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5">
        <div class="flex items-center justify-between gap-4">

            <!-- Left Editorial Links (Desktop) -->
            <nav class="hidden lg:flex items-center gap-6 text-[11px] font-bold uppercase tracking-[0.14em]">
                <a href="{{ route('home') }}" class="relative py-1 transition-colors {{ request()->routeIs('home') ? 'nav-link-active text-[var(--theme-primary,#e26d9b)]' : 'text-[#444955] dark:text-[#a0a6b2] hover:text-[var(--theme-primary,#e26d9b)]' }}">
                    Home
                    @if(request()->routeIs('home'))<span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #e26d9b);"></span>@endif
                </a>
                <a href="{{ route('about') }}" class="relative py-1 transition-colors {{ request()->routeIs('about') ? 'nav-link-active text-[var(--theme-primary,#e26d9b)]' : 'text-[#444955] dark:text-[#a0a6b2] hover:text-[var(--theme-primary,#e26d9b)]' }}">
                    About
                    @if(request()->routeIs('about'))<span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #e26d9b);"></span>@endif
                </a>
                <a href="{{ route('portfolio') }}" class="relative py-1 transition-colors {{ request()->routeIs('portfolio') ? 'nav-link-active text-[var(--theme-primary,#e26d9b)]' : 'text-[#444955] dark:text-[#a0a6b2] hover:text-[var(--theme-primary,#e26d9b)]' }}">
                    Works
                    @if(request()->routeIs('portfolio'))<span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #e26d9b);"></span>@endif
                </a>
                <a href="{{ route('gallery') }}" class="relative py-1 transition-colors {{ request()->routeIs('gallery') ? 'nav-link-active text-[var(--theme-primary,#e26d9b)]' : 'text-[#444955] dark:text-[#a0a6b2] hover:text-[var(--theme-primary,#e26d9b)]' }}">
                    Gallery
                    @if(request()->routeIs('gallery'))<span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #e26d9b);"></span>@endif
                </a>
            </nav>

            <!-- Centered Serif Brand Masthead -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group min-w-0">
                <div class="w-9 h-9 rounded-full bg-white/80 dark:bg-white/10 border border-black/10 dark:border-white/15 text-[var(--theme-primary,#e26d9b)] flex items-center justify-center font-serif text-lg font-bold shadow-sm group-hover:scale-105 transition-transform shrink-0">
                    {{ strtoupper(substr($settings['logo_word_one'] ?? ($settings['site_logo_text'] ?? 'A'), 0, 1)) }}
                </div>
                <span class="text-xl sm:text-3xl tracking-wide text-[#111215] dark:text-white font-serif leading-none truncate">
                    @if(!empty($twoWordLogoImage) && file_exists(public_path($twoWordLogoImage)))
                        <img src="{{ asset($twoWordLogoImage) }}" alt="{{ $settings['site_logo_text'] ?? 'Logo' }}" class="h-8 max-w-[160px] object-contain">
                    @elseif(!empty($settings['logo_word_one']) || !empty($settings['logo_word_two']))
                        {{ $settings['logo_word_one'] ?? '' }} <span style="color: var(--theme-primary, #e26d9b);">{{ $settings['logo_word_two'] ?? '' }}</span>
                    @else
                        {{ $settings['site_logo_text'] ?? 'Atelier' }}
                    @endif
                </span>
            </a>

            <!-- Right Editorial Links + Action -->
            <div class="flex items-center gap-5 shrink-0">
                <nav class="hidden lg:flex items-center gap-6 text-[11px] font-bold uppercase tracking-[0.14em]">
                    <a href="{{ route('home') }}#services" class="relative py-1 text-[#444955] dark:text-[#a0a6b2] hover:text-[var(--theme-primary,#e26d9b)] transition-colors">Services</a>
                    <a href="{{ route('blog') }}" class="relative py-1 transition-colors {{ request()->routeIs('blog*') ? 'nav-link-active text-[var(--theme-primary,#e26d9b)]' : 'text-[#444955] dark:text-[#a0a6b2] hover:text-[var(--theme-primary,#e26d9b)]' }}">
                        Blog
                        @if(request()->routeIs('blog*'))<span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #e26d9b);"></span>@endif
                    </a>
                    <a href="{{ route('faq') }}" class="relative py-1 transition-colors {{ request()->routeIs('faq') ? 'nav-link-active text-[var(--theme-primary,#e26d9b)]' : 'text-[#444955] dark:text-[#a0a6b2] hover:text-[var(--theme-primary,#e26d9b)]' }}">
                        FAQ
                        @if(request()->routeIs('faq'))<span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #e26d9b);"></span>@endif
                    </a>
                </nav>

                <a href="{{ route('contact') }}" class="theme-action-btn desktop-header-cta hidden sm:inline-flex items-center gap-2 py-2 px-4 sm:px-5 rounded-full text-[11px] sm:text-xs font-bold uppercase tracking-wider whitespace-nowrap">
                    <span>{{ $digiCtaText }}</span>
                    <span>&rarr;</span>
                </a>

                <button id="digiMobileToggle" type="button" class="lg:hidden w-9 h-9 rounded-full bg-white/70 dark:bg-white/10 border border-black/10 dark:border-white/10 text-[#111215] dark:text-white flex items-center justify-center hover:bg-[var(--theme-primary,#e26d9b)] hover:text-white transition-colors cursor-pointer" title="Toggle Navigation">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                        <rect width="6" height="6" rx="1" x="1" y="1"/>
                        <rect width="6" height="6" rx="1" x="9" y="1"/>
                        <rect width="6" height="6" rx="1" x="1" y="9"/>
                        <rect width="6" height="6" rx="1" x="9" y="9"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="digiMobileMenu" class="hidden lg:hidden pt-4 pb-4 border-t border-black/5 dark:border-white/10 mt-3 space-y-1 text-xs font-bold uppercase tracking-wider">
            <div class="mobile-menu-actions font-sans sm:hidden">
                <a href="{{ route('contact') }}" class="mobile-menu-cta rounded-full">
                    <span>{{ $digiCtaText }}</span>
                    <span>&rarr;</span>
                </a>
                <a href="{{ route('cv.download') }}" download class="mobile-menu-cv rounded-full">
                    <span>{{ $digiCvText }}</span>
                    <span>&#8595;</span>
                </a>
            </div>
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('home') ? 'bg-[var(--theme-primary,#e26d9b)]/15 text-[var(--theme-primary,#e26d9b)]' : 'text-[#111215] dark:text-white' }}">Home</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('about') ? 'bg-[var(--theme-primary,#e26d9b)]/15 text-[var(--theme-primary,#e26d9b)]' : 'text-[#111215] dark:text-white' }}">About</a>
            <a href="{{ route('home') }}#services" class="block px-3 py-2 rounded-lg text-[#111215] dark:text-white">Services</a>
            <a href="{{ route('portfolio') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('portfolio') ? 'bg-[var(--theme-primary,#e26d9b)]/15 text-[var(--theme-primary,#e26d9b)]' : 'text-[#111215] dark:text-white' }}">Works</a>
            <a href="{{ route('gallery') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('gallery') ? 'bg-[var(--theme-primary,#e26d9b)]/15 text-[var(--theme-primary,#e26d9b)]' : 'text-[#111215] dark:text-white' }}">Gallery</a>
            <a href="{{ route('blog') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('blog*') ? 'bg-[var(--theme-primary,#e26d9b)]/15 text-[var(--theme-primary,#e26d9b)]' : 'text-[#111215] dark:text-white' }}">Blog</a>
            <a href="{{ route('faq') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('faq') ? 'bg-[var(--theme-primary,#e26d9b)]/15 text-[var(--theme-primary,#e26d9b)]' : 'text-[#111215] dark:text-white' }}">FAQ</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('contact') ? 'bg-[var(--theme-primary,#e26d9b)]/15 text-[var(--theme-primary,#e26d9b)]' : 'text-[#111215] dark:text-white' }}">Contact</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <div class="pt-3 border-t border-black/5 dark:border-white/10 mt-2 font-sans">
                        <a href="{{ route('admin.dashboard') }}" class="mobile-menu-admin rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #e26d9b);"></span>
                            <span>Admin Panel</span>
                            <span class="opacity-75">&rarr;</span>
                        </a>
                    </div>
                @endif
            @endauth
        </div>
    </div>
</header>

<script>
    (function() {
        const toggleBtn = document.getElementById('digiMobileToggle');
        const mobileMenu = document.getElementById('digiMobileMenu');
        if (toggleBtn && mobileMenu && toggleBtn.dataset.bound !== '1') {
            toggleBtn.dataset.bound = '1';
            toggleBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                mobileMenu.classList.toggle('hidden');
                toggleBtn.setAttribute('aria-expanded', mobileMenu.classList.contains('hidden') ? 'false' : 'true');
            });
            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', function() {
                    mobileMenu.classList.add('hidden');
                    toggleBtn.setAttribute('aria-expanded', 'false');
                });
            });
        }
    })();
</script>
