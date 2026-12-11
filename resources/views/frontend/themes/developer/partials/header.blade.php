<!-- =========================================================================
     DEVELOPER (GLINT) HEADER — Razor Terminal Telemetry Bar + Underline Nav
     100% Dynamic via SiteSetting & ThemeContent + Material Palette Reactive
     ========================================================================= -->
@php
    $devEmail = $settings['contact_email'] ?? ($settings['email'] ?? 'glint.info@gmail.com');
    $devPhone = $settings['contact_phone'] ?? ($settings['phone_one'] ?? '+1 234 567 8900');
    $devTag = strip_tags($settings['hero_tag'] ?? 'SYS.ARCHITECT');
    $devCtaText = $settings['hero_cta_text'] ?? ($settings['contact_cta_text'] ?? "LET'S CHAT");
    $devCvText = $settings['about_cv_text'] ?? 'DOWNLOAD CV';
    $twoWordLogoImage = $settings['two_word_logo_image'] ?? null;
@endphp

<!-- Terminal Telemetry Status Ribbon -->
<div class="bg-[#050505] border-b border-white/[0.07] py-2 text-[11px] font-mono text-neutral-400 hidden lg:block">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
        <div class="flex items-center gap-5">
            <span class="inline-flex items-center gap-2 text-[10px] uppercase tracking-widest px-2.5 py-0.5 rounded bg-white/[0.04] border border-white/10 text-neutral-200">
                <span class="w-1.5 h-1.5 rounded-full animate-pulse" style="background-color: var(--theme-primary, #00ff88);"></span>
                <span>{{ $devTag }}</span>
            </span>
            <a href="mailto:{{ $devEmail }}" class="hover:text-[var(--theme-primary,#00ff88)] transition-colors">{{ $devEmail }}</a>
            <span class="text-white/15">/</span>
            <a href="tel:{{ preg_replace('/[^\d+]/', '', $devPhone) }}" class="hover:text-[var(--theme-primary,#00ff88)] transition-colors">{{ $devPhone }}</a>
        </div>
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-3 pr-4 border-r border-white/10">
                @if(!empty($settings['social_github']))
                    <a href="{{ $settings['social_github'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[var(--theme-primary,#00ff88)] transition-colors">GitHub</a>
                @endif
                @if(!empty($settings['social_linkedin']))
                    <a href="{{ $settings['social_linkedin'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[var(--theme-primary,#00ff88)] transition-colors">LinkedIn</a>
                @endif
                @if(!empty($settings['social_twitter']))
                    <a href="{{ $settings['social_twitter'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-[var(--theme-primary,#00ff88)] transition-colors">Twitter</a>
                @endif
            </div>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-white/5 hover:bg-white/15 text-white border border-white/10 transition-all">
                        <span class="w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #00ff88);"></span>
                        <span>ADMIN</span>
                    </a>
                @endif
            @endauth
            <a href="{{ route('cv.download') }}" download class="theme-action-btn inline-flex items-center gap-1.5 px-3 py-1 rounded-md font-bold text-[10px] uppercase tracking-wider transition-all">
                <span>{{ $devCvText }}</span>
                <span>&darr;</span>
            </a>
        </div>
    </div>
</div>

<!-- Main Sticky Navigation: Sharp Architectural Grid & Active Bottom Accent Bar -->
<header id="mainHeader" class="sticky top-0 z-50 w-full transition-all duration-300 bg-[#070707]/95 backdrop-blur-xl border-b border-white/10 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-[72px]">

            <!-- Brand Cube Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group min-w-0">
                <div class="w-9 h-9 rounded-lg bg-[var(--theme-primary,#00ff88)] text-[var(--theme-on-primary,#070707)] flex items-center justify-center font-black text-base shadow-lg shadow-[var(--theme-primary-glow,rgba(0,255,136,0.3))] group-hover:rotate-6 transition-transform duration-300 font-mono shrink-0">
                    {{ strtoupper(substr($settings['logo_word_one'] ?? ($settings['site_logo_text'] ?? 'G'), 0, 1)) }}
                </div>
                <span class="font-extrabold text-lg sm:text-2xl tracking-[0.12em] sm:tracking-[0.14em] text-white font-['Outfit'] uppercase truncate">
                    @if(!empty($twoWordLogoImage) && file_exists(public_path($twoWordLogoImage)))
                        <img src="{{ asset($twoWordLogoImage) }}" alt="{{ $settings['site_logo_text'] ?? 'Logo' }}" class="h-8 max-w-[160px] object-contain">
                    @elseif(!empty($settings['logo_word_one']) || !empty($settings['logo_word_two']))
                        {{ $settings['logo_word_one'] ?? '' }}<span class="ml-1" style="color: var(--theme-primary, #00ff88)">{{ $settings['logo_word_two'] ?? '' }}.</span>
                    @else
                        {{ $settings['site_logo_text'] ?? 'GLINT' }}<span style="color: var(--theme-primary, #00ff88)">.</span>
                    @endif
                </span>
            </a>

            <!-- Desktop Architectural Underline Links -->
            <nav class="hidden lg:flex items-center h-full gap-6 text-[11px] font-mono font-bold uppercase tracking-[0.14em]">
                @php
                    $devLinks = [
                        ['label' => 'Home', 'url' => route('home'), 'active' => request()->routeIs('home')],
                        ['label' => 'About', 'url' => route('about'), 'active' => request()->routeIs('about')],
                        ['label' => 'Services', 'url' => route('home') . '#services', 'active' => false],
                        ['label' => 'Portfolio', 'url' => route('portfolio'), 'active' => request()->routeIs('portfolio')],
                        ['label' => 'Gallery', 'url' => route('gallery'), 'active' => request()->routeIs('gallery')],
                        ['label' => 'Blog', 'url' => route('blog'), 'active' => request()->routeIs('blog*')],
                        ['label' => 'FAQ', 'url' => route('faq'), 'active' => request()->routeIs('faq')],
                        ['label' => 'Contact', 'url' => route('contact'), 'active' => request()->routeIs('contact')],
                    ];
                @endphp
                @foreach($devLinks as $item)
                    <a href="{{ $item['url'] }}"
                        class="relative h-full inline-flex items-center transition-colors {{ $item['active'] ? 'nav-link-active text-[var(--theme-primary,#00ff88)]' : 'text-neutral-400 hover:text-[var(--theme-primary,#00ff88)]' }}">
                        <span>{{ $item['label'] }}</span>
                        @if($item['active'])
                            <span class="absolute bottom-0 left-0 right-0 h-[2px] rounded-t-full" style="background-color: var(--theme-primary, #00ff88); box-shadow: 0 0 12px var(--theme-primary-glow, rgba(0,255,136,0.6));"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <!-- CTA + Mobile Trigger -->
            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                <a href="{{ route('contact') }}" class="dev-btn-outline desktop-header-cta hidden sm:inline-flex py-2 px-4 sm:px-5 rounded-lg text-[11px] font-mono whitespace-nowrap">
                    <span>{{ $devCtaText }}</span>
                    <span>&rarr;</span>
                </a>

                <button id="devMobileToggle" type="button" class="lg:hidden w-9 h-9 rounded-lg bg-[#141414] border border-white/10 text-[var(--theme-primary,#00ff88)] flex items-center justify-center hover:bg-[var(--theme-primary,#00ff88)] hover:text-[var(--theme-on-primary,#070707)] transition-colors cursor-pointer" title="Toggle Navigation">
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
        <div id="devMobileMenu" class="hidden lg:hidden pt-3 pb-4 border-t border-white/10 space-y-1 font-mono text-xs uppercase tracking-wider">
            <div class="mobile-menu-actions font-sans sm:hidden">
                <a href="{{ route('contact') }}" class="mobile-menu-cta rounded-lg">
                    <span>{{ $devCtaText }}</span>
                    <span>&rarr;</span>
                </a>
                <a href="{{ route('cv.download') }}" download class="mobile-menu-cv rounded-lg">
                    <span>{{ $devCvText }}</span>
                    <span>&#8595;</span>
                </a>
            </div>
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('home') ? 'bg-[var(--theme-primary,#00ff88)]/15 text-[var(--theme-primary,#00ff88)] font-bold' : 'text-neutral-300 hover:bg-white/5' }}">01 / Home</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('about') ? 'bg-[var(--theme-primary,#00ff88)]/15 text-[var(--theme-primary,#00ff88)] font-bold' : 'text-neutral-300 hover:bg-white/5' }}">02 / About</a>
            <a href="{{ route('home') }}#services" class="block px-3 py-2 rounded-lg text-neutral-300 hover:bg-white/5">03 / Services</a>
            <a href="{{ route('portfolio') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('portfolio') ? 'bg-[var(--theme-primary,#00ff88)]/15 text-[var(--theme-primary,#00ff88)] font-bold' : 'text-neutral-300 hover:bg-white/5' }}">04 / Portfolio</a>
            <a href="{{ route('gallery') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('gallery') ? 'bg-[var(--theme-primary,#00ff88)]/15 text-[var(--theme-primary,#00ff88)] font-bold' : 'text-neutral-300 hover:bg-white/5' }}">05 / Gallery</a>
            <a href="{{ route('blog') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('blog*') ? 'bg-[var(--theme-primary,#00ff88)]/15 text-[var(--theme-primary,#00ff88)] font-bold' : 'text-neutral-300 hover:bg-white/5' }}">06 / Blog</a>
            <a href="{{ route('faq') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('faq') ? 'bg-[var(--theme-primary,#00ff88)]/15 text-[var(--theme-primary,#00ff88)] font-bold' : 'text-neutral-300 hover:bg-white/5' }}">07 / FAQ</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('contact') ? 'bg-[var(--theme-primary,#00ff88)]/15 text-[var(--theme-primary,#00ff88)] font-bold' : 'text-neutral-300 hover:bg-white/5' }}">08 / Contact</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <div class="pt-3 border-t border-white/10 mt-2 font-sans">
                        <a href="{{ route('admin.dashboard') }}" class="mobile-menu-admin rounded-lg">
                            <span class="w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary, #00ff88);"></span>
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
        const toggleBtn = document.getElementById('devMobileToggle');
        const mobileMenu = document.getElementById('devMobileMenu');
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
