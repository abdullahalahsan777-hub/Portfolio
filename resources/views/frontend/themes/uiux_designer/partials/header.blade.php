<!-- =========================================================================
     UI/UX DESIGNER HEADER — Floating Modular Obsidian Dock Architecture
     100% Dynamic via SiteSetting & ThemeContent + Material Palette Reactive
     ========================================================================= -->
@php
    $uiuxEmail = $settings['contact_email'] ?? ($settings['email'] ?? 'hello@portfolio.me');
    $uiuxPhone = $settings['contact_phone'] ?? ($settings['phone_one'] ?? '+1 (555) 382-9012');
    $uiuxCtaText = $settings['hero_cta2_text'] ?? ($settings['contact_cta_text'] ?? "Let's Talk");
    $uiuxCvText = $settings['about_cv_text'] ?? 'DOWNLOAD CV';
    $twoWordLogoImage = $settings['two_word_logo_image'] ?? null;
@endphp

<!-- Top Minimal Utility Ribbon -->
<div class="bg-[#050505] border-b border-white/5 py-1.5 text-[11px] text-neutral-400 hidden lg:block font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
        <div class="flex items-center gap-5 font-mono">
            <a href="mailto:{{ $uiuxEmail }}" class="hover:text-[var(--theme-primary,#ccff00)] transition-colors">{{ $uiuxEmail }}</a>
            <span class="text-white/15">&bull;</span>
            <a href="tel:{{ preg_replace('/[^\d+]/', '', $uiuxPhone) }}" class="hover:text-[var(--theme-primary,#ccff00)] transition-colors">{{ $uiuxPhone }}</a>
        </div>
        <div class="flex items-center gap-3">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-white/5 hover:bg-white/15 text-white border border-white/10 transition-all">
                        <span class="w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #ccff00);"></span>
                        <span>Admin Panel</span>
                    </a>
                @endif
            @endauth
            <a href="{{ route('cv.download') }}" download class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider hover:opacity-80 transition-opacity" style="color: var(--theme-primary, #ccff00);">
                <span>{{ $uiuxCvText }}</span>
                <span>&darr;</span>
            </a>
        </div>
    </div>
</div>

<!-- Sticky Floating Modular Glass Dock Header -->
<header id="mainHeader" class="sticky top-2.5 z-50 w-full px-2.5 sm:px-5 pt-2 transition-all duration-300 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto rounded-2xl bg-[#101010]/92 backdrop-blur-xl border border-white/10 shadow-2xl shadow-black/80 px-3.5 sm:px-6 py-2.5 sm:py-3">
        <div class="flex items-center justify-between gap-3 sm:gap-4">

            <!-- Brand Logo: Star Emblem + Wordmark -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group min-w-0">
                <span class="w-8 h-8 rounded-xl bg-[var(--theme-primary,#ccff00)] text-[var(--theme-on-primary,#080808)] text-lg font-bold font-mono flex items-center justify-center group-hover:rotate-45 transition-transform duration-300 shadow-md shadow-[var(--theme-primary-glow,rgba(204,255,0,0.25))] shrink-0">&#10022;</span>
                <span class="font-extrabold text-lg sm:text-xl tracking-tight text-white font-['Outfit'] truncate">
                    @if(!empty($twoWordLogoImage) && file_exists(public_path($twoWordLogoImage)))
                        <img src="{{ asset($twoWordLogoImage) }}" alt="{{ $settings['site_logo_text'] ?? 'Logo' }}" class="h-7 max-w-[150px] object-contain">
                    @elseif(!empty($settings['logo_word_one']) || !empty($settings['logo_word_two']))
                        {{ $settings['logo_word_one'] ?? 'Portfo' }}<span style="color: var(--theme-primary, #ccff00);">{{ $settings['logo_word_two'] ?? 'lio' }}.</span>
                    @else
                        {{ $settings['site_logo_text'] ?? 'Portfo' }}<span style="color: var(--theme-primary, #ccff00);">.</span>
                    @endif
                </span>
            </a>

            <!-- Desktop Modular Nav with Dot Active Indicator -->
            <nav class="hidden lg:flex items-center gap-5 text-xs font-semibold font-['Outfit']">
                @php
                    $uiLinks = [
                        ['label' => 'Home', 'url' => route('home'), 'active' => request()->routeIs('home')],
                        ['label' => 'About', 'url' => route('about'), 'active' => request()->routeIs('about')],
                        ['label' => 'Services', 'url' => route('home') . '#services', 'active' => false],
                        ['label' => 'Tools', 'url' => route('home') . '#tools', 'active' => false],
                        ['label' => 'Portfolio', 'url' => route('portfolio'), 'active' => request()->routeIs('portfolio')],
                        ['label' => 'Gallery', 'url' => route('gallery'), 'active' => request()->routeIs('gallery')],
                        ['label' => 'Pricing', 'url' => route('home') . '#pricing', 'active' => false],
                        ['label' => 'Blog', 'url' => route('blog'), 'active' => request()->routeIs('blog*')],
                        ['label' => 'FAQ', 'url' => route('faq'), 'active' => request()->routeIs('faq')],
                        ['label' => 'Contact', 'url' => route('contact'), 'active' => request()->routeIs('contact')],
                    ];
                @endphp
                @foreach($uiLinks as $item)
                    <a href="{{ $item['url'] }}" class="relative inline-flex items-center gap-1.5 transition-all {{ $item['active'] ? 'nav-link-active text-[var(--theme-primary,#ccff00)] font-bold' : 'text-neutral-400 hover:text-[var(--theme-primary,#ccff00)]' }}">
                        @if($item['active'])
                            <span class="w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #ccff00);"></span>
                        @endif
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <!-- CTA Button & Mobile Toggle -->
            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('contact') }}" class="uiux-btn-primary desktop-header-cta hidden sm:inline-flex py-2 px-4 sm:px-5 text-[11px] sm:text-xs whitespace-nowrap">
                    <span>{{ $uiuxCtaText }}</span>
                    <span>&#8599;</span>
                </a>

                <button id="uiuxMobileToggle" type="button" class="lg:hidden w-9 h-9 rounded-xl bg-[#181818] border border-white/10 text-[var(--theme-primary,#ccff00)] flex items-center justify-center hover:bg-[var(--theme-primary,#ccff00)] hover:text-[var(--theme-on-primary,#080808)] transition-colors cursor-pointer" title="Toggle Navigation">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                        <rect width="6" height="6" rx="1.5" x="1" y="1"/>
                        <rect width="6" height="6" rx="1.5" x="9" y="1"/>
                        <rect width="6" height="6" rx="1.5" x="1" y="9"/>
                        <rect width="6" height="6" rx="1.5" x="9" y="9"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu inside Floating Dock -->
        <div id="uiuxMobileMenu" class="hidden lg:hidden pt-3 pb-4 border-t border-white/10 mt-3 space-y-1 text-xs font-semibold">
            <div class="mobile-menu-actions sm:hidden">
                <a href="{{ route('contact') }}" class="mobile-menu-cta rounded-full">
                    <span>{{ $uiuxCtaText }}</span>
                    <span>&#8599;</span>
                </a>
                <a href="{{ route('cv.download') }}" download class="mobile-menu-cv rounded-full">
                    <span>{{ $uiuxCvText }}</span>
                    <span>&#8595;</span>
                </a>
            </div>
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-xl {{ request()->routeIs('home') ? 'bg-[var(--theme-primary,#ccff00)]/15 text-[var(--theme-primary,#ccff00)]' : 'text-neutral-300 hover:bg-white/5' }}">Home</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded-xl {{ request()->routeIs('about') ? 'bg-[var(--theme-primary,#ccff00)]/15 text-[var(--theme-primary,#ccff00)]' : 'text-neutral-300 hover:bg-white/5' }}">About</a>
            <a href="{{ route('home') }}#services" class="block px-3 py-2 rounded-xl text-neutral-300 hover:bg-white/5">Services</a>
            <a href="{{ route('portfolio') }}" class="block px-3 py-2 rounded-xl {{ request()->routeIs('portfolio') ? 'bg-[var(--theme-primary,#ccff00)]/15 text-[var(--theme-primary,#ccff00)]' : 'text-neutral-300 hover:bg-white/5' }}">Portfolio</a>
            <a href="{{ route('gallery') }}" class="block px-3 py-2 rounded-xl {{ request()->routeIs('gallery') ? 'bg-[var(--theme-primary,#ccff00)]/15 text-[var(--theme-primary,#ccff00)]' : 'text-neutral-300 hover:bg-white/5' }}">Gallery</a>
            <a href="{{ route('blog') }}" class="block px-3 py-2 rounded-xl {{ request()->routeIs('blog*') ? 'bg-[var(--theme-primary,#ccff00)]/15 text-[var(--theme-primary,#ccff00)]' : 'text-neutral-300 hover:bg-white/5' }}">Blog</a>
            <a href="{{ route('faq') }}" class="block px-3 py-2 rounded-xl {{ request()->routeIs('faq') ? 'bg-[var(--theme-primary,#ccff00)]/15 text-[var(--theme-primary,#ccff00)]' : 'text-neutral-300 hover:bg-white/5' }}">FAQ</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-xl {{ request()->routeIs('contact') ? 'bg-[var(--theme-primary,#ccff00)]/15 text-[var(--theme-primary,#ccff00)]' : 'text-neutral-300 hover:bg-white/5' }}">Contact</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <div class="pt-3 border-t border-white/10 mt-2">
                        <a href="{{ route('admin.dashboard') }}" class="mobile-menu-admin rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #ccff00);"></span>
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
        const toggleBtn = document.getElementById('uiuxMobileToggle');
        const mobileMenu = document.getElementById('uiuxMobileMenu');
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
