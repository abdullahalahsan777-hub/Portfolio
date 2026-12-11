<!-- =========================================================================
     APP & SOFTWARE DEVELOPER HEADER — Dual-Mode Industrial Bracket System
     100% Dynamic via SiteSetting & ThemeContent + Material Palette Reactive
     ========================================================================= -->
@php
    $swEmail = $settings['contact_email'] ?? ($settings['email'] ?? 'hello@portfolio.me');
    $swPhone = $settings['contact_phone'] ?? ($settings['phone_one'] ?? '+1 (555) 382-9012');
    $swCtaText = $settings['hero_cta_text'] ?? ($settings['contact_cta_text'] ?? 'Get In Touch');
    $swCvText = $settings['about_cv_text'] ?? 'DOWNLOAD CV';
    $twoWordLogoImage = $settings['two_word_logo_image'] ?? null;
@endphp

<!-- Industrial Dual-Mode Header Bar -->
<header id="mainHeader" class="sticky top-0 z-50 w-full transition-all duration-300 bg-white/95 dark:bg-[#080808]/95 backdrop-blur-xl border-b border-black/10 dark:border-white/10 shadow-sm dark:shadow-2xl font-['Plus_Jakarta_Sans']">
    <!-- Slim Top System Line -->
    <div class="hidden lg:block border-b border-black/5 dark:border-white/[0.06] bg-slate-50/80 dark:bg-[#0c0c0c] py-1.5 text-[11px] font-mono text-slate-600 dark:text-neutral-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <div class="flex items-center gap-5">
                <a href="mailto:{{ $swEmail }}" class="hover:text-[var(--theme-primary,#ff6b00)] transition-colors">{{ $swEmail }}</a>
                <span class="opacity-30">|</span>
                <a href="tel:{{ preg_replace('/[^\d+]/', '', $swPhone) }}" class="hover:text-[var(--theme-primary,#ff6b00)] transition-colors">{{ $swPhone }}</a>
            </div>
            <div class="flex items-center gap-3">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-black/5 dark:bg-white/10 text-slate-900 dark:text-white font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background-color: var(--theme-primary, #ff6b00);"></span>
                            <span>Admin</span>
                        </a>
                    @endif
                @endauth
                <a href="{{ route('cv.download') }}" download class="font-bold uppercase tracking-wider hover:underline" style="color: var(--theme-primary, #ff6b00);">
                    {{ $swCvText }} &#8595;
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5">
        <div class="flex items-center justify-between gap-4">

            <!-- Bracketed Industrial Engineering Monogram -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group min-w-0">
                <span class="px-2.5 py-1 rounded-lg bg-[var(--theme-primary,#ff6b00)] text-[var(--theme-on-primary,#ffffff)] font-mono font-black text-sm shadow-md shadow-[var(--theme-primary-glow,rgba(255,107,0,0.28))] group-hover:scale-105 transition-transform shrink-0">
                    [{{ strtoupper(substr($settings['logo_word_one'] ?? ($settings['site_logo_text'] ?? 'T'), 0, 1)) }}]
                </span>
                <span class="font-extrabold text-lg sm:text-xl tracking-tight text-slate-900 dark:text-white font-display truncate">
                    @if(!empty($twoWordLogoImage) && file_exists(public_path($twoWordLogoImage)))
                        <img src="{{ asset($twoWordLogoImage) }}" alt="{{ $settings['site_logo_text'] ?? 'Logo' }}" class="h-7 max-w-[160px] object-contain">
                    @elseif(!empty($settings['logo_word_one']) || !empty($settings['logo_word_two']))
                        {{ $settings['logo_word_one'] ?? '' }}<span style="color: var(--theme-primary, #ff6b00);"> {{ $settings['logo_word_two'] ?? '' }}</span>
                    @else
                        {{ $settings['site_logo_text'] ?? 'Tanu' }}
                    @endif
                </span>
            </a>

            <!-- Industrial Bracketed Active Nav -->
            <nav class="hidden lg:flex items-center gap-5 text-xs font-mono font-bold uppercase tracking-wider">
                @php
                    $swLinks = [
                        ['label' => 'Home', 'url' => route('home'), 'active' => request()->routeIs('home')],
                        ['label' => 'About', 'url' => route('about'), 'active' => request()->routeIs('about')],
                        ['label' => 'Services', 'url' => route('home') . '#services', 'active' => false],
                        ['label' => 'Works', 'url' => route('portfolio'), 'active' => request()->routeIs('portfolio')],
                        ['label' => 'Gallery', 'url' => route('gallery'), 'active' => request()->routeIs('gallery')],
                        ['label' => 'Pricing', 'url' => route('home') . '#pricing', 'active' => false],
                        ['label' => 'Blog', 'url' => route('blog'), 'active' => request()->routeIs('blog*')],
                        ['label' => 'FAQ', 'url' => route('faq'), 'active' => request()->routeIs('faq')],
                        ['label' => 'Contact', 'url' => route('contact'), 'active' => request()->routeIs('contact')],
                    ];
                @endphp
                @foreach($swLinks as $item)
                    <a href="{{ $item['url'] }}" class="relative transition-all {{ $item['active'] ? 'nav-link-active text-[var(--theme-primary,#ff6b00)]' : 'text-slate-600 dark:text-neutral-400 hover:text-[var(--theme-primary,#ff6b00)]' }}">
                        {!! $item['active'] ? '<span class="opacity-60">[</span>' . e($item['label']) . '<span class="opacity-60">]</span>' : e($item['label']) !!}
                    </a>
                @endforeach
            </nav>

            <!-- CTA + Mobile Trigger -->
            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                <a href="{{ route('contact') }}" class="theme-action-btn desktop-header-cta group hidden sm:inline-flex items-center gap-2 py-2 px-4 sm:px-5 rounded-xl text-xs font-bold uppercase tracking-wider whitespace-nowrap">
                    <span>{{ $swCtaText }}</span>
                    <span class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                </a>

                <button id="appSoftDevMobileToggle" type="button" class="lg:hidden w-9 h-9 rounded-xl bg-slate-100 dark:bg-[#141414] border border-black/10 dark:border-white/10 text-[var(--theme-primary,#ff6b00)] flex items-center justify-center hover:bg-[var(--theme-primary,#ff6b00)] hover:text-white transition-colors cursor-pointer" title="Toggle Navigation">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                        <rect width="6" height="6" rx="1" x="1" y="1"/>
                        <rect width="6" height="6" rx="1" x="9" y="1"/>
                        <rect width="6" height="6" rx="1" x="1" y="9"/>
                        <rect width="6" height="6" rx="1" x="9" y="9"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="appSoftDevMobileMenu" class="hidden lg:hidden pt-4 pb-4 border-t border-black/5 dark:border-white/10 mt-3 space-y-1 text-xs font-mono font-bold uppercase">
            <div class="mobile-menu-actions font-sans sm:hidden">
                <a href="{{ route('contact') }}" class="mobile-menu-cta rounded-xl">
                    <span>{{ $swCtaText }}</span>
                    <span>&rarr;</span>
                </a>
                <a href="{{ route('cv.download') }}" download class="mobile-menu-cv rounded-xl">
                    <span>{{ $swCvText }}</span>
                    <span>&#8595;</span>
                </a>
            </div>
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('home') ? 'bg-[var(--theme-primary,#ff6b00)]/15 text-[var(--theme-primary,#ff6b00)]' : 'text-slate-700 dark:text-neutral-300' }}">Home</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('about') ? 'bg-[var(--theme-primary,#ff6b00)]/15 text-[var(--theme-primary,#ff6b00)]' : 'text-slate-700 dark:text-neutral-300' }}">About</a>
            <a href="{{ route('home') }}#services" class="block px-3 py-2 rounded-lg text-slate-700 dark:text-neutral-300">Services</a>
            <a href="{{ route('portfolio') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('portfolio') ? 'bg-[var(--theme-primary,#ff6b00)]/15 text-[var(--theme-primary,#ff6b00)]' : 'text-slate-700 dark:text-neutral-300' }}">Works</a>
            <a href="{{ route('gallery') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('gallery') ? 'bg-[var(--theme-primary,#ff6b00)]/15 text-[var(--theme-primary,#ff6b00)]' : 'text-slate-700 dark:text-neutral-300' }}">Gallery</a>
            <a href="{{ route('blog') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('blog*') ? 'bg-[var(--theme-primary,#ff6b00)]/15 text-[var(--theme-primary,#ff6b00)]' : 'text-slate-700 dark:text-neutral-300' }}">Blog</a>
            <a href="{{ route('faq') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('faq') ? 'bg-[var(--theme-primary,#ff6b00)]/15 text-[var(--theme-primary,#ff6b00)]' : 'text-slate-700 dark:text-neutral-300' }}">FAQ</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('contact') ? 'bg-[var(--theme-primary,#ff6b00)]/15 text-[var(--theme-primary,#ff6b00)]' : 'text-slate-700 dark:text-neutral-300' }}">Contact</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <div class="pt-3 border-t border-black/5 dark:border-white/10 mt-2 font-sans">
                        <a href="{{ route('admin.dashboard') }}" class="mobile-menu-admin rounded-xl">
                            <span class="w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #ff6b00);"></span>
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
        const toggleBtn = document.getElementById('appSoftDevMobileToggle');
        const mobileMenu = document.getElementById('appSoftDevMobileMenu');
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
