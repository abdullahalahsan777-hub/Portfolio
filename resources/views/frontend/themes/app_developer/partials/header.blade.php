<!-- =========================================================================
     APP DEVELOPER HEADER — Angular Condensed Bebas Neue Masthead (Crimson Red)
     100% Dynamic via SiteSetting & ThemeContent + Material Palette Reactive
     ========================================================================= -->
@php
    $appEmail = $settings['contact_email'] ?? ($settings['email'] ?? 'hello@portfolio.me');
    $appPhone = $settings['contact_phone'] ?? ($settings['phone_one'] ?? '+1 (555) 382-9012');
    $appTag = strip_tags($settings['hero_tag'] ?? 'MOBILE & FULL-STACK LABS');
    $appCtaText = $settings['hero_cta_text'] ?? ($settings['contact_cta_text'] ?? 'Start App');
    $appCvText = $settings['about_cv_text'] ?? 'DOWNLOAD CV';
    $twoWordLogoImage = $settings['two_word_logo_image'] ?? null;
@endphp

<!-- Crimson Accent Hairline + Compact Studio Strip -->
<div class="h-1 w-full" style="background: linear-gradient(90deg, var(--theme-primary, #ff0033), color-mix(in srgb, var(--theme-primary, #ff0033) 35%, #070707));"></div>
<div class="bg-[#090909] border-b border-white/5 py-2 text-[11px] text-neutral-400 hidden lg:block font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
        <div class="flex items-center gap-6">
            <span class="font-mono uppercase tracking-widest text-[10px] font-bold" style="color: var(--theme-primary, #ff0033);">{{ $appTag }}</span>
            <a href="mailto:{{ $appEmail }}" class="hover:text-white transition-colors">{{ $appEmail }}</a>
            <a href="tel:{{ preg_replace('/[^\d+]/', '', $appPhone) }}" class="font-mono hover:text-white transition-colors">{{ $appPhone }}</a>
        </div>
        <div class="flex items-center gap-4">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-white/10 hover:bg-white/20 text-white font-semibold transition-all">
                        <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background-color: var(--theme-primary, #ff0033);"></span>
                        <span>Admin Panel</span>
                    </a>
                @endif
            @endauth
            <a href="{{ route('cv.download') }}" download class="theme-action-btn inline-flex items-center gap-1.5 px-3 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider">
                <span>{{ $appCvText }}</span>
                <span>&#8595;</span>
            </a>
        </div>
    </div>
</div>

<!-- Bold Condensed Bebas Neue App Developer Navigation -->
<header id="mainHeader" class="sticky top-0 z-50 w-full transition-all duration-300 py-3.5 bg-[#070707]/95 backdrop-blur-xl border-b border-white/10 shadow-2xl font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4">

            <!-- Square Angular Monogram + Bebas Neue Condensed Title -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group min-w-0">
                <div class="w-9 h-9 rounded-md bg-[var(--theme-primary,#ff0033)] text-[var(--theme-on-primary,#ffffff)] flex items-center justify-center font-headline text-2xl tracking-wider shadow-lg shadow-[var(--theme-primary-glow,rgba(255,0,51,0.35))] group-hover:-rotate-3 transition-transform shrink-0">
                    {{ strtoupper(substr($settings['logo_word_one'] ?? ($settings['site_logo_text'] ?? 'A'), 0, 1)) }}
                </div>
                <span class="font-headline text-xl sm:text-3xl tracking-wider sm:tracking-widest text-white uppercase leading-none truncate">
                    @if(!empty($twoWordLogoImage) && file_exists(public_path($twoWordLogoImage)))
                        <img src="{{ asset($twoWordLogoImage) }}" alt="{{ $settings['site_logo_text'] ?? 'Logo' }}" class="h-8 max-w-[160px] object-contain">
                    @elseif(!empty($settings['logo_word_one']) || !empty($settings['logo_word_two']))
                        {{ $settings['logo_word_one'] ?? '' }} <span style="color: var(--theme-primary, #ff0033);">{{ $settings['logo_word_two'] ?? '' }}</span>
                    @else
                        {{ $settings['site_logo_text'] ?? 'Alex' }}
                    @endif
                </span>
            </a>

            <!-- Angular Divider Navigation -->
            <nav class="hidden lg:flex items-center gap-4 text-xs font-bold uppercase tracking-wider font-display">
                @php
                    $appLinks = [
                        ['label' => 'Home', 'url' => route('home'), 'active' => request()->routeIs('home')],
                        ['label' => 'About', 'url' => route('about'), 'active' => request()->routeIs('about')],
                        ['label' => 'Services', 'url' => route('home') . '#services', 'active' => false],
                        ['label' => 'Works', 'url' => route('portfolio'), 'active' => request()->routeIs('portfolio')],
                        ['label' => 'Gallery', 'url' => route('gallery'), 'active' => request()->routeIs('gallery')],
                        ['label' => 'Experience', 'url' => route('home') . '#experience', 'active' => false],
                        ['label' => 'Blog', 'url' => route('blog'), 'active' => request()->routeIs('blog*')],
                        ['label' => 'FAQ', 'url' => route('faq'), 'active' => request()->routeIs('faq')],
                        ['label' => 'Contact', 'url' => route('contact'), 'active' => request()->routeIs('contact')],
                    ];
                @endphp
                @foreach($appLinks as $idx => $item)
                    @if($idx > 0)
                        <span class="text-white/15 font-mono text-[10px]">/</span>
                    @endif
                    <a href="{{ $item['url'] }}" class="relative py-1 transition-colors {{ $item['active'] ? 'nav-link-active text-[var(--theme-primary,#ff0033)]' : 'text-neutral-400 hover:text-[var(--theme-primary,#ff0033)]' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <!-- Sharp Beveled CTA + Mobile Toggle -->
            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                <a href="{{ route('contact') }}" class="theme-action-btn desktop-header-cta group hidden sm:inline-flex items-center gap-2 py-2 px-4 sm:px-5 rounded-md text-xs font-extrabold uppercase tracking-wider whitespace-nowrap">
                    <span>{{ $appCtaText }}</span>
                    <span class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                </a>

                <button id="appDevMobileToggle" type="button" class="lg:hidden w-9 h-9 rounded-md bg-[#141414] border border-white/10 text-[var(--theme-primary,#ff0033)] flex items-center justify-center hover:bg-[var(--theme-primary,#ff0033)] hover:text-white transition-colors cursor-pointer" title="Toggle Navigation">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                        <rect width="6" height="6" x="1" y="1"/>
                        <rect width="6" height="6" x="9" y="1"/>
                        <rect width="6" height="6" x="1" y="9"/>
                        <rect width="6" height="6" x="9" y="9"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="appDevMobileMenu" class="hidden lg:hidden pt-4 pb-4 border-t border-white/10 mt-3 space-y-1 text-xs font-bold uppercase tracking-wider">
            <div class="mobile-menu-actions font-sans sm:hidden">
                <a href="{{ route('contact') }}" class="mobile-menu-cta rounded-md">
                    <span>{{ $appCtaText }}</span>
                    <span>&rarr;</span>
                </a>
                <a href="{{ route('cv.download') }}" download class="mobile-menu-cv rounded-md">
                    <span>{{ $appCvText }}</span>
                    <span>&#8595;</span>
                </a>
            </div>
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('home') ? 'bg-[var(--theme-primary,#ff0033)]/20 text-[var(--theme-primary,#ff0033)]' : 'text-neutral-300 hover:bg-white/5' }}">Home</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('about') ? 'bg-[var(--theme-primary,#ff0033)]/20 text-[var(--theme-primary,#ff0033)]' : 'text-neutral-300 hover:bg-white/5' }}">About</a>
            <a href="{{ route('home') }}#services" class="block px-3 py-2 rounded-md text-neutral-300 hover:bg-white/5">Services</a>
            <a href="{{ route('portfolio') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('portfolio') ? 'bg-[var(--theme-primary,#ff0033)]/20 text-[var(--theme-primary,#ff0033)]' : 'text-neutral-300 hover:bg-white/5' }}">Works</a>
            <a href="{{ route('gallery') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('gallery') ? 'bg-[var(--theme-primary,#ff0033)]/20 text-[var(--theme-primary,#ff0033)]' : 'text-neutral-300 hover:bg-white/5' }}">Gallery</a>
            <a href="{{ route('blog') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('blog*') ? 'bg-[var(--theme-primary,#ff0033)]/20 text-[var(--theme-primary,#ff0033)]' : 'text-neutral-300 hover:bg-white/5' }}">Blog</a>
            <a href="{{ route('faq') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('faq') ? 'bg-[var(--theme-primary,#ff0033)]/20 text-[var(--theme-primary,#ff0033)]' : 'text-neutral-300 hover:bg-white/5' }}">FAQ</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('contact') ? 'bg-[var(--theme-primary,#ff0033)]/20 text-[var(--theme-primary,#ff0033)]' : 'text-neutral-300 hover:bg-white/5' }}">Contact</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <div class="pt-3 border-t border-white/10 mt-2 font-sans">
                        <a href="{{ route('admin.dashboard') }}" class="mobile-menu-admin rounded-md">
                            <span class="w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #ff0033);"></span>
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
        const toggleBtn = document.getElementById('appDevMobileToggle');
        const mobileMenu = document.getElementById('appDevMobileMenu');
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
